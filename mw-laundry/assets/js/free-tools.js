(function () {
  'use strict';

  function parseRupiah(val) {
    var clean = String(val || '').replace(/[^\d]/g, '');
    return clean ? parseInt(clean, 10) : 0;
  }

  function formatRupiah(num) {
    var n = Math.round(Number(num) || 0);
    var sign = n < 0 ? '-' : '';
    return sign + Math.abs(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  function bindRupiahInputs(root) {
    var inputs = (root || document).querySelectorAll('[data-mwl-rupiah]');
    inputs.forEach(function (inp) {
      if (inp.dataset.mwlBound) return;
      inp.dataset.mwlBound = '1';
      inp.value = formatRupiah(parseRupiah(inp.value));
      inp.addEventListener('input', function () {
        var digits = parseRupiah(inp.value);
        inp.value = digits ? formatRupiah(digits) : '';
      });
      inp.addEventListener('blur', function () {
        inp.value = formatRupiah(parseRupiah(inp.value));
      });
    });
  }

  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  /* 6-Layer Client-Side Image Sanitizer (Ext, MIME, Size, Magic Bytes, Decode, Canvas CDR Re-encode) */
  function sanitizeLogoFile(file) {
    return new Promise(function (resolve, reject) {
      if (!file) return reject('File tidak ditemukan.');
      var extOk = /\.(png|jpe?g|webp)$/i.test(file.name || '');
      var mimeOk = /^image\/(png|jpeg|webp)$/i.test(file.type || '');
      if (!extOk || !mimeOk) {
        return reject('Format ditolak. Hanya PNG, JPG, atau WebP yang diizinkan.');
      }
      if (file.size > 1024 * 1024) {
        return reject('Ukuran file maksimal 1 MB.');
      }

      var headerReader = new FileReader();
      headerReader.onerror = function () { reject('Gagal membaca file.'); };
      headerReader.onload = function () {
        var bytes = new Uint8Array(headerReader.result);
        var isPng = bytes.length >= 4 && bytes[0] === 0x89 && bytes[1] === 0x50 && bytes[2] === 0x4E && bytes[3] === 0x47;
        var isJpg = bytes.length >= 3 && bytes[0] === 0xFF && bytes[1] === 0xD8 && bytes[2] === 0xFF;
        var isWebp = bytes.length >= 12 && bytes[0] === 0x52 && bytes[1] === 0x49 && bytes[2] === 0x46 && bytes[3] === 0x46 && bytes[8] === 0x57 && bytes[9] === 0x45 && bytes[10] === 0x42 && bytes[11] === 0x50;
        if (!isPng && !isJpg && !isWebp) {
          return reject('Signature file tidak valid (terindikasi bukan gambar asli).');
        }

        var blobUrl = URL.createObjectURL(file);
        var img = new Image();
        img.onload = function () {
          URL.revokeObjectURL(blobUrl);
          if (!img.naturalWidth || !img.naturalHeight || img.naturalWidth > 4096 || img.naturalHeight > 4096) {
            return reject('Dimensi gambar tidak valid (maks 4096x4096px).');
          }
          var maxW = 360;
          var maxH = 140;
          var scale = Math.min(1, maxW / img.naturalWidth, maxH / img.naturalHeight);
          var w = Math.max(1, Math.round(img.naturalWidth * scale));
          var h = Math.max(1, Math.round(img.naturalHeight * scale));
          var canvas = document.createElement('canvas');
          canvas.width = w;
          canvas.height = h;
          var ctx = canvas.getContext('2d');
          ctx.clearRect(0, 0, w, h);
          ctx.drawImage(img, 0, 0, w, h);
          resolve(canvas.toDataURL('image/png'));
        };
        img.onerror = function () {
          URL.revokeObjectURL(blobUrl);
          reject('File gambar rusak atau gagal didekode.');
        };
        img.src = blobUrl;
      };
      headerReader.readAsArrayBuffer(file.slice(0, 16));
    });
  }

  /* =========================================================
   * 1. KALKULATOR HPP & MARGIN LAUNDRY
   * ========================================================= */
  function initHppCalculator() {
    var root = document.getElementById('mwl-hpp-app');
    if (!root) return;
    bindRupiahInputs(root);

    function calc() {
      var deterjen = parseRupiah(document.getElementById('hpp-deterjen').value);
      var parfum = parseRupiah(document.getElementById('hpp-parfum').value);
      var plastik = parseRupiah(document.getElementById('hpp-plastik').value);
      var utilitas = parseRupiah(document.getElementById('hpp-utilitas').value);
      var gaji = parseRupiah(document.getElementById('hpp-gaji').value);
      var sewa = parseRupiah(document.getElementById('hpp-sewa').value);
      var targetKg = Math.max(1, parseFloat(document.getElementById('hpp-kg-bulan').value) || 1);
      var hargaJual = parseRupiah(document.getElementById('hpp-harga-jual').value);

      var biayaVariabelKg = deterjen + parfum + plastik + utilitas;
      var biayaTetapBulan = gaji + sewa;
      var biayaTetapKg = biayaTetapBulan / targetKg;
      var totalHppKg = biayaVariabelKg + biayaTetapKg;
      var marginKg = hargaJual - totalHppKg;
      var marginPct = hargaJual > 0 ? (marginKg / hargaJual) * 100 : 0;
      var labaBulan = marginKg * targetKg;

      var rek35 = Math.ceil((totalHppKg / 0.65) / 500) * 500;
      var rek50 = Math.ceil((totalHppKg / 0.50) / 500) * 500;

      document.getElementById('out-hpp-kg').textContent = 'Rp ' + formatRupiah(totalHppKg);
      document.getElementById('out-hpp-sub').textContent = 'Biaya variabel Rp ' + formatRupiah(biayaVariabelKg) + '/kg + overhead Rp ' + formatRupiah(biayaTetapKg) + '/kg';

      var elMarginKg = document.getElementById('out-margin-kg');
      elMarginKg.textContent = 'Rp ' + formatRupiah(marginKg);
      elMarginKg.className = 'mwl-kpi-box-val ' + (marginKg >= 0 ? 'is-good' : 'is-warn');

      var elMarginPct = document.getElementById('out-margin-pct');
      elMarginPct.textContent = marginPct.toFixed(1) + '%';
      elMarginPct.className = 'mwl-kpi-box-val ' + (marginPct >= 30 ? 'is-good' : 'is-warn');

      var elLaba = document.getElementById('out-laba-bulan');
      elLaba.textContent = 'Rp ' + formatRupiah(labaBulan);
      elLaba.className = 'mwl-kpi-box-val ' + (labaBulan >= 0 ? 'is-good' : 'is-warn');

      document.getElementById('out-omzet-bulan').textContent = 'Rp ' + formatRupiah(hargaJual * targetKg);
      document.getElementById('out-rek-35').textContent = 'Rp ' + formatRupiah(rek35) + ' / kg';
      document.getElementById('out-rek-50').textContent = 'Rp ' + formatRupiah(rek50) + ' / kg';
      document.getElementById('out-overhead-bulan').textContent = 'Rp ' + formatRupiah(biayaTetapBulan);
    }

    root.addEventListener('input', calc);
    calc();
  }

  /* =========================================================
   * 2. GENERATOR NOTA LAUNDRY GRATIS
   * ========================================================= */
  function initNotaGenerator() {
    var root = document.getElementById('mwl-nota-app');
    if (!root) return;
    bindRupiahInputs(root);

    var state = {
      mode: 'thermal',
      logoDataUrl: ''
    };

    var itemsWrap = document.getElementById('nota-items');

    function addItemRow(name, qty, unit, price) {
      var row = document.createElement('div');
      row.className = 'mwl-nota-item-row';
      row.innerHTML =
        '<input type="text" class="mwl-input nota-item-name" placeholder="Nama layanan (mis. Cuci Komplit)" value="' + escapeHtml(name || '') + '">' +
        '<input type="number" step="0.1" min="0.1" class="mwl-input nota-item-qty" value="' + escapeHtml(qty || '1') + '" aria-label="Jumlah">' +
        '<select class="mwl-select nota-item-unit" aria-label="Satuan">' +
          '<option value="kg"' + (unit === 'kg' ? ' selected' : '') + '>kg</option>' +
          '<option value="pcs"' + (unit === 'pcs' ? ' selected' : '') + '>pcs</option>' +
          '<option value="set"' + (unit === 'set' ? ' selected' : '') + '>set</option>' +
        '</select>' +
        '<input type="text" class="mwl-input nota-item-price" data-mwl-rupiah value="' + formatRupiah(price || 0) + '" aria-label="Harga">' +
        '<button type="button" class="mwl-icon-btn nota-item-del" title="Hapus baris" aria-label="Hapus baris">&times;</button>';
      itemsWrap.appendChild(row);
      bindRupiahInputs(row);
      row.querySelector('.nota-item-del').addEventListener('click', function () {
        if (itemsWrap.children.length > 1) {
          row.remove();
          renderNota();
        }
      });
    }

    addItemRow('Cuci Komplit Reguler', '3.5', 'kg', 7000);
    addItemRow('Cuci Bed Cover Besar', '1', 'pcs', 25000);

    document.getElementById('nota-add-item').addEventListener('click', function () {
      addItemRow('Setrika Saja', '2', 'kg', 5000);
      renderNota();
    });

    // Logo upload with 6-layer sanitizer
    var logoInput = document.getElementById('nota-logo-file');
    var logoMsg = document.getElementById('nota-logo-msg');
    if (logoInput) {
      logoInput.addEventListener('change', function () {
        var f = logoInput.files && logoInput.files[0];
        if (!f) return;
        sanitizeLogoFile(f).then(function (dataUrl) {
          state.logoDataUrl = dataUrl;
          logoMsg.textContent = 'Logo aman & siap tampil di nota (terverifikasi 6 lapis).';
          logoMsg.className = 'mwl-upload-msg is-ok';
          renderNota();
        }).catch(function (err) {
          state.logoDataUrl = '';
          logoInput.value = '';
          logoMsg.textContent = String(err);
          logoMsg.className = 'mwl-upload-msg is-err';
          renderNota();
        });
      });
    }

    // Preview mode tabs
    root.querySelectorAll('[data-nota-mode]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.mode = btn.getAttribute('data-nota-mode');
        root.querySelectorAll('[data-nota-mode]').forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
        });
        renderNota();
      });
    });

    function collectData() {
      var rows = [];
      var subtotal = 0;
      itemsWrap.querySelectorAll('.mwl-nota-item-row').forEach(function (r) {
        var n = r.querySelector('.nota-item-name').value.trim() || 'Layanan Laundry';
        var q = Math.max(0, parseFloat(r.querySelector('.nota-item-qty').value) || 0);
        var u = r.querySelector('.nota-item-unit').value;
        var p = parseRupiah(r.querySelector('.nota-item-price').value);
        var line = Math.round(q * p);
        subtotal += line;
        rows.push({ name: n, qty: q, unit: u, price: p, line: line });
      });
      var diskon = parseRupiah(document.getElementById('nota-diskon').value);
      var total = Math.max(0, subtotal - diskon);
      return {
        outlet: document.getElementById('nota-outlet').value.trim() || 'Laundry Bersih Sejahtera',
        alamat: document.getElementById('nota-alamat').value.trim() || 'Jl. Merdeka No. 12, Mataram',
        hpOutlet: document.getElementById('nota-hp-outlet').value.trim() || '0819-3679-0008',
        noNota: document.getElementById('nota-nomor').value.trim() || 'INV-LDR-001',
        pelanggan: document.getElementById('nota-pelanggan').value.trim() || 'Ibu Rina',
        waPelanggan: document.getElementById('nota-wa-pelanggan').value.trim(),
        estimasi: document.getElementById('nota-estimasi').value.trim() || 'Besok, 17:00 WITA',
        status: document.getElementById('nota-status').value,
        catatan: document.getElementById('nota-catatan').value.trim() || 'Terima kasih! Pengambilan wajib menunjukkan nota ini.',
        rows: rows,
        subtotal: subtotal,
        diskon: diskon,
        total: total
      };
    }

    function renderNota() {
      var d = collectData();
      var paper = document.getElementById('nota-preview-paper');
      paper.className = 'mwl-receipt-paper' + (state.mode === 'a4' ? ' is-a4' : '');

      var logoHtml = state.logoDataUrl
        ? '<img src="' + state.logoDataUrl + '" alt="Logo Laundry" class="mwl-receipt-logo">'
        : '';

      var rowsHtml = d.rows.map(function (it) {
        return '<tr><td><strong>' + escapeHtml(it.name) + '</strong><br><span style="color:#64748B;font-size:0.76rem;">' +
          it.qty + ' ' + escapeHtml(it.unit) + ' &times; Rp ' + formatRupiah(it.price) + '</span></td>' +
          '<td>Rp ' + formatRupiah(it.line) + '</td></tr>';
      }).join('');

      var diskonHtml = d.diskon > 0
        ? '<div style="display:flex;justify-content:space-between;font-size:0.84rem;color:#475569;margin-bottom:4px;"><span>Diskon</span><span>- Rp ' + formatRupiah(d.diskon) + '</span></div>'
        : '';

      var statusCls = d.status === 'LUNAS' ? 'mwl-receipt-status' : 'mwl-receipt-status is-unpaid';

      paper.innerHTML =
        '<div class="mwl-receipt-head">' +
          logoHtml +
          '<div style="font-size:1.05rem;font-weight:800;">' + escapeHtml(d.outlet) + '</div>' +
          '<div style="font-size:0.78rem;color:#475569;">' + escapeHtml(d.alamat) + '</div>' +
          '<div style="font-size:0.78rem;color:#475569;">WA: ' + escapeHtml(d.hpOutlet) + '</div>' +
        '</div>' +
        '<div class="mwl-receipt-meta">' +
          '<div><strong>No:</strong> ' + escapeHtml(d.noNota) + '</div>' +
          '<div style="text-align:right;"><strong>Selesai:</strong> ' + escapeHtml(d.estimasi) + '</div>' +
          '<div style="grid-column:1/-1;"><strong>Pelanggan:</strong> ' + escapeHtml(d.pelanggan) + '</div>' +
        '</div>' +
        '<table class="mwl-receipt-table"><thead><tr><th>Layanan</th><th>Subtotal</th></tr></thead><tbody>' + rowsHtml + '</tbody></table>' +
        diskonHtml +
        '<div class="mwl-receipt-total"><span>TOTAL</span><span>Rp ' + formatRupiah(d.total) + '</span></div>' +
        '<div style="text-align:center;"><span class="' + statusCls + '">' + escapeHtml(d.status) + '</span></div>' +
        '<p style="text-align:center;font-size:0.76rem;color:#64748B;margin:12px 0 0;">' + escapeHtml(d.catatan) + '</p>';
    }

    // Print via isolated iframe
    document.getElementById('nota-print-btn').addEventListener('click', function () {
      var paperHtml = document.getElementById('nota-preview-paper').innerHTML;
      var isA4 = state.mode === 'a4';
      var iframe = document.createElement('iframe');
      iframe.style.position = 'fixed';
      iframe.style.right = '0';
      iframe.style.bottom = '0';
      iframe.style.width = '0';
      iframe.style.height = '0';
      iframe.style.border = '0';
      document.body.appendChild(iframe);

      var pageRule = isA4 ? '@page{size:A4 portrait;margin:14mm;}' : '@page{size:80mm auto;margin:4mm;}';
      var doc = iframe.contentWindow.document;
      doc.open();
      doc.write('<!doctype html><html><head><meta charset="utf-8"><title>Nota Laundry</title><style>' +
        pageRule +
        'body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;color:#0B132B;margin:0;padding:8px;font-size:' + (isA4 ? '13px' : '12px') + ';}' +
        '.mwl-receipt-head{text-align:center;border-bottom:1px dashed #94A3B8;padding-bottom:10px;margin-bottom:10px;}' +
        '.mwl-receipt-logo{max-height:48px;max-width:140px;margin:0 auto 6px;display:block;object-fit:contain;}' +
        '.mwl-receipt-meta{display:grid;grid-template-columns:1fr 1fr;gap:4px;font-size:11px;margin-bottom:10px;padding-bottom:8px;border-bottom:1px dashed #94A3B8;}' +
        '.mwl-receipt-table{width:100%;border-collapse:collapse;margin-bottom:10px;}' +
        '.mwl-receipt-table th,.mwl-receipt-table td{padding:5px 2px;border-bottom:1px solid #E2E8F0;text-align:left;}' +
        '.mwl-receipt-table th:last-child,.mwl-receipt-table td:last-child{text-align:right;font-variant-numeric:tabular-nums;}' +
        '.mwl-receipt-total{display:flex;justify-content:space-between;font-weight:800;font-size:14px;padding-top:8px;border-top:1px dashed #64748B;}' +
        '.mwl-receipt-status{display:inline-block;margin-top:8px;padding:3px 10px;border:1px solid #0B132B;border-radius:999px;font-size:11px;font-weight:700;}' +
        '</style></head><body>' + paperHtml + '</body></html>');
      doc.close();
      setTimeout(function () {
        iframe.contentWindow.focus();
        iframe.contentWindow.print();
        setTimeout(function () { iframe.remove(); }, 1200);
      }, 250);
    });

    // Send via WhatsApp
    document.getElementById('nota-wa-btn').addEventListener('click', function () {
      var d = collectData();
      var phone = d.waPelanggan.replace(/[^\d]/g, '');
      if (phone.indexOf('0') === 0) phone = '62' + phone.slice(1);
      var lines = [
        '*NOTA LAUNDRY — ' + d.outlet.toUpperCase() + '*',
        'No. Nota: ' + d.noNota,
        'Pelanggan: ' + d.pelanggan,
        'Estimasi Selesai: ' + d.estimasi,
        '--------------------------------'
      ];
      d.rows.forEach(function (it) {
        lines.push('• ' + it.name + ' (' + it.qty + ' ' + it.unit + ') = Rp ' + formatRupiah(it.line));
      });
      if (d.diskon > 0) lines.push('Diskon: -Rp ' + formatRupiah(d.diskon));
      lines.push('--------------------------------');
      lines.push('*TOTAL: Rp ' + formatRupiah(d.total) + '* (' + d.status + ')');
      lines.push('');
      lines.push(d.catatan);
      var waUrl = 'https://wa.me/' + phone + '?text=' + encodeURIComponent(lines.join('\n'));
      window.open(waUrl, '_blank', 'noopener,noreferrer');
    });

    root.addEventListener('input', renderNota);
    root.addEventListener('change', renderNota);
    renderNota();
  }

  /* =========================================================
   * 3. KALKULATOR MODAL & BEP USAHA LAUNDRY
   * ========================================================= */
  function initBepCalculator() {
    var root = document.getElementById('mwl-bep-app');
    if (!root) return;
    bindRupiahInputs(root);

    function calc() {
      var mesin = parseRupiah(document.getElementById('bep-mesin').value);
      var dryer = parseRupiah(document.getElementById('bep-dryer').value);
      var setrika = parseRupiah(document.getElementById('bep-setrika').value);
      var sewaAwal = parseRupiah(document.getElementById('bep-sewa-awal').value);
      var lain = parseRupiah(document.getElementById('bep-lain').value);

      var kgHari = Math.max(1, parseFloat(document.getElementById('bep-kg-hari').value) || 1);
      var hariBulan = Math.max(1, parseFloat(document.getElementById('bep-hari-bulan').value) || 26);
      var hargaKg = parseRupiah(document.getElementById('bep-harga-kg').value);
      var hppVarKg = parseRupiah(document.getElementById('bep-hpp-var').value);
      var opsTetap = parseRupiah(document.getElementById('bep-ops-tetap').value);

      var totalModal = mesin + dryer + setrika + sewaAwal + lain;
      var kgBulan = kgHari * hariBulan;
      var omzetBulan = kgBulan * hargaKg;
      var marginKontribusiKg = hargaKg - hppVarKg;
      var labaBulan = (kgBulan * marginKontribusiKg) - opsTetap;

      var bepBulan = labaBulan > 0 ? (totalModal / labaBulan) : 0;
      var impasKgBulan = marginKontribusiKg > 0 ? Math.ceil(opsTetap / marginKontribusiKg) : 0;

      document.getElementById('out-bep-bulan').textContent = labaBulan > 0
        ? bepBulan.toFixed(1) + ' Bulan'
        : 'Belum Profit';
      document.getElementById('out-bep-sub').textContent = labaBulan > 0
        ? 'Estimasi balik modal sekitar ' + Math.round(bepBulan * 30) + ' hari operasional.'
        : 'Naikkan target kg/hari atau harga jual agar laba bulanan positif.';

      document.getElementById('out-bep-modal').textContent = 'Rp ' + formatRupiah(totalModal);
      document.getElementById('out-bep-omzet').textContent = 'Rp ' + formatRupiah(omzetBulan);

      var elLaba = document.getElementById('out-bep-laba');
      elLaba.textContent = 'Rp ' + formatRupiah(labaBulan);
      elLaba.className = 'mwl-kpi-box-val ' + (labaBulan > 0 ? 'is-good' : 'is-warn');

      document.getElementById('out-bep-impas').textContent = formatRupiah(impasKgBulan) + ' kg/bln';
      document.getElementById('out-bep-kg-bln').textContent = formatRupiah(kgBulan) + ' kg/bln';
      document.getElementById('out-bep-roi').textContent = totalModal > 0 && labaBulan > 0
        ? (((labaBulan * 12) / totalModal) * 100).toFixed(0) + '% / tahun'
        : '0%';
    }

    root.addEventListener('input', calc);
    calc();
  }

  document.addEventListener('DOMContentLoaded', function () {
    initHppCalculator();
    initNotaGenerator();
    initBepCalculator();
  });
})();
