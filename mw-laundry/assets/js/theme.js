(function () {
  'use strict';

  // Majoo-Style Sticky Header Scroll Transition
  var headerEl = document.querySelector('[data-mwl-header]');
  if (headerEl && headerEl.classList.contains('mwl-header--transparent')) {
    var onScroll = function () {
      if (window.scrollY > 36) {
        headerEl.classList.add('is-scrolled');
      } else {
        headerEl.classList.remove('is-scrolled');
      }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // Mobile Drawer Toggle
  var toggleBtn = document.querySelector('.mwl-menu-toggle');
  var drawer = document.getElementById('mwl-mobile-drawer');
  if (toggleBtn && drawer) {
    toggleBtn.addEventListener('click', function () {
      var expanded = toggleBtn.getAttribute('aria-expanded') === 'true';
      toggleBtn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
      drawer.hidden = expanded;
    });

    drawer.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        toggleBtn.setAttribute('aria-expanded', 'false');
        drawer.hidden = true;
      });
    });
  }

  var defaultWipStages = [
    {
      badge: 'Tahap 1 • Kasir Outlet',
      heading: 'Timbang, Foto Kondisi Awal & Cetak Nota QR',
      desc: 'Kasir memilih layanan kiloan/satuan dengan numpad desimal, memilih parfum, mencatat jumlah potong, dan mencetak struk thermal 58mm beserta link tracking WhatsApp.',
      status: 'Diterima (Antrian)',
      rack: 'Keranjang #14'
    },
    {
      badge: 'Tahap 2 • Operator Cuci',
      heading: 'Scan QR Keranjang & Catat Komisi Cuci',
      desc: 'Operator memindai QR keranjang untuk memindahkan status ke Cuci & Kering. Komisi per Kg/Pcs langsung tercatat ke akun operator secara otomatis.',
      status: 'Sedang Dicuci & Dikeringkan',
      rack: 'Mesin Dryer #02'
    },
    {
      badge: 'Tahap 3 • Operator Setrika',
      heading: 'Proses Setrika Uap & Cek Kelengkapan Potong',
      desc: 'Tim setrika memastikan jumlah pakaian sesuai catatan awal kasir sehingga tidak ada item tertinggal atau tertukar antar pelanggan.',
      status: 'Proses Setrika',
      rack: 'Meja Setrika #01'
    },
    {
      badge: 'Tahap 4 • Packing & Rak Wajib',
      heading: 'Pilih Kode Rak Fisik & Picu WhatsApp Siap Ambil',
      desc: 'Sistem mewajibkan pemilihan kode rak sebelum status berubah menjadi Siap Ambil. Begitu rak dikonfirmasi, WhatsApp otomatis terkirim ke pelanggan.',
      status: 'Siap Ambil',
      rack: 'RAK B-04'
    },
    {
      badge: 'Tahap 5 • Meja Pengambilan',
      heading: 'Pelunasan 1-Klik & Serah Terima Cepat',
      desc: 'Kasir cukup scan QR nota untuk melihat kode rak (RAK B-04) dan sisa tagihan. Setelah lunas ke shift aktif, status selesai dan rak kembali kosong.',
      status: 'Selesai Diambil',
      rack: 'Lunas • Shift Pagi'
    }
  ];

  var defaultShowcaseScreens = [
    {
      title: 'Kasir POS Split-Screen di Tablet & Ringkas di Handphone',
      desc: 'Pilih layanan kiloan/satuan, atur parfum, dan cetak struk Bluetooth langsung dari tablet kasir maupun handphone staf.',
      tab: 'tab-kasir.webp',
      hp: 'hp-kasir.webp'
    },
    {
      title: 'Ambil Cucian & Pilih Kode Rak Anti-Tertukar',
      desc: 'Operator wajib memilih rak fisik (A-01, Gantung, Karpet). Saat diambil, kasir langsung melihat kode rak besar dan sisa tagihan.',
      tab: 'tab-rak.webp',
      hp: 'hp-rak.webp'
    },
    {
      title: 'Cetak Struk Thermal 58mm/80mm + QR Tracking Mandiri',
      desc: 'Atur logo outlet, header/footer struk, dan cetak langsung via Bluetooth atau RawBT lengkap dengan QR cek status cucian.',
      tab: 'tab-printer.webp',
      hp: 'hp-nota.webp'
    },
    {
      title: 'Antrean WhatsApp Otomatis & Pengingat H+3 / H+7',
      desc: 'Pantau status terkirim pesan WhatsApp nota, cucian siap diambil, hingga tombol kirim pengingat massal untuk cucian lama di rak.',
      tab: 'tab-wa.webp',
      hp: 'hp-wa.webp'
    },
    {
      title: 'Monitor Nota Transaksi & Scan QR Produksi WIP',
      desc: 'Pantau seluruh nota harian beserta status bayar di tablet, sementara operator scan QR keranjang dari HP untuk lanjut tahap cuci.',
      tab: 'tab-nota.webp',
      hp: 'hp-wip.webp'
    }
  ];

  function queryScoped(root, selector) {
    var list = [];
    if (!root) return list;
    if (root.nodeType === 1 && root.matches && root.matches(selector)) {
      list.push(root);
    }
    if (root.querySelectorAll) {
      var nodes = root.querySelectorAll(selector);
      for (var qi = 0; qi < nodes.length; qi++) {
        list.push(nodes[qi]);
      }
    }
    return list;
  }

  function initMwlInteractive(root) {
    var scope = root || document;

    // 1. Interactive 5-Stage WIP Simulator (Elementor Repeater JSON + Native Fallback)
    queryScoped(scope, '[data-mwl-wip]').forEach(function (wipRoot) {
      if (wipRoot.dataset.mwlBound === '1') return;
      wipRoot.dataset.mwlBound = '1';

      var customStages = null;
      var rawStages = wipRoot.getAttribute('data-wip-stages');
      if (rawStages) {
        try {
          var parsed = JSON.parse(rawStages);
          if (Array.isArray(parsed) && parsed.length > 0) {
            customStages = parsed;
          }
        } catch (e) {
          customStages = null;
        }
      }

      var wipImages = [];
      try {
        wipImages = JSON.parse(wipRoot.getAttribute('data-wip-images') || '[]');
      } catch (e2) {
        wipImages = [];
      }

      var stages = customStages
        ? customStages
        : defaultWipStages.map(function (st, idx) {
            return {
              badge: st.badge,
              heading: st.heading,
              desc: st.desc,
              status: st.status,
              rack: st.rack,
              img: wipImages[idx] || ''
            };
          });

      if (stages.length > 1) {
        setTimeout(function () {
          stages.slice(1).forEach(function (item) {
            if (item && item.img) {
              var pre = new Image();
              pre.src = item.img;
            }
          });
        }, 1200);
      }

      var tabs = wipRoot.querySelectorAll('.mwl-wip-tab');
      var elBadge = wipRoot.querySelector('[data-wip-badge]');
      var elHeading = wipRoot.querySelector('[data-wip-heading]');
      var elDesc = wipRoot.querySelector('[data-wip-desc]');
      var elStatus = wipRoot.querySelector('[data-wip-status]');
      var elRack = wipRoot.querySelector('[data-wip-rack]');
      var elImg = wipRoot.querySelector('[data-wip-img]');

      tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          var idx = parseInt(tab.getAttribute('data-stage'), 10);
          var data = stages[idx];
          if (!data) return;

          tabs.forEach(function (t) {
            t.classList.remove('is-active');
            t.setAttribute('aria-selected', 'false');
          });
          tab.classList.add('is-active');
          tab.setAttribute('aria-selected', 'true');

          if (elBadge) elBadge.textContent = data.badge || '';
          if (elHeading) elHeading.textContent = data.heading || '';
          if (elDesc) elDesc.textContent = data.desc || '';
          if (elStatus) elStatus.textContent = data.status || '';
          if (elRack) elRack.textContent = data.rack || '';
          if (elImg && data.img) {
            elImg.classList.add('is-switching');
            setTimeout(function () {
              elImg.src = data.img;
              elImg.alt = (data.badge || '') + ' — ' + (data.heading || '');
              elImg.classList.remove('is-switching');
            }, 110);
          }
        });
      });

      // Mobile Swipeable Slide Carousel sync (dots <-> scroll-snap slides)
      var carouselWrap = wipRoot.querySelector('[data-mwl-wip-carousel]');
      if (carouselWrap) {
        var track = carouselWrap.querySelector('[data-wip-track]');
        var slides = carouselWrap.querySelectorAll('[data-wip-slide]');
        var dots = carouselWrap.querySelectorAll('[data-wip-dot]');

        var setActiveDot = function (activeIdx) {
          dots.forEach(function (d, i) {
            d.classList.toggle('is-active', i === activeIdx);
          });
        };

        dots.forEach(function (dot) {
          dot.addEventListener('click', function () {
            var idx = parseInt(dot.getAttribute('data-wip-dot'), 10);
            var target = slides[idx];
            if (target && track) {
              track.scrollTo({ left: target.offsetLeft - 4, behavior: 'smooth' });
              setActiveDot(idx);
            }
          });
        });

        if (track && slides.length > 0) {
          var scrollTimer = null;
          track.addEventListener('scroll', function () {
            if (scrollTimer) clearTimeout(scrollTimer);
            scrollTimer = setTimeout(function () {
              var center = track.scrollLeft + track.clientWidth / 2;
              var bestIdx = 0;
              var bestDist = Infinity;
              slides.forEach(function (sl, i) {
                var slCenter = sl.offsetLeft + sl.offsetWidth / 2;
                var dist = Math.abs(slCenter - center);
                if (dist < bestDist) {
                  bestDist = dist;
                  bestIdx = i;
                }
              });
              setActiveDot(bestIdx);
            }, 50);
          }, { passive: true });
        }
      }
    });

    // 1b. Mobile Swipeable Phone Mockup Carousel in Features Showcase (#fitur)
    queryScoped(scope, '[data-mwl-sc-carousel]').forEach(function (scWrap) {
      if (scWrap.dataset.mwlBound === '1') return;
      scWrap.dataset.mwlBound = '1';

      var track = scWrap.querySelector('[data-sc-track]');
      var slides = scWrap.querySelectorAll('[data-sc-slide]');
      var dots = scWrap.querySelectorAll('[data-sc-dot]');

      var setActiveDot = function (activeIdx) {
        dots.forEach(function (d, i) {
          d.classList.toggle('is-active', i === activeIdx);
        });
      };

      dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
          var idx = parseInt(dot.getAttribute('data-sc-dot'), 10);
          var target = slides[idx];
          if (target && track) {
            track.scrollTo({ left: target.offsetLeft - 4, behavior: 'smooth' });
            setActiveDot(idx);
          }
        });
      });

      if (track && slides.length > 0) {
        var timer = null;
        track.addEventListener('scroll', function () {
          if (timer) clearTimeout(timer);
          timer = setTimeout(function () {
            var center = track.scrollLeft + track.clientWidth / 2;
            var bestIdx = 0;
            var bestDist = Infinity;
            slides.forEach(function (sl, i) {
              var slCenter = sl.offsetLeft + sl.offsetWidth / 2;
              var dist = Math.abs(slCenter - center);
              if (dist < bestDist) {
                bestDist = dist;
                bestIdx = i;
              }
            });
            setActiveDot(bestIdx);
          }, 50);
        }, { passive: true });
      }
    });

    // 2. Interactive ALL-IN-ONE Pricing Calculator (Dynamic Elementor Rates + Native Fallback)
    queryScoped(scope, '[data-mwl-pricing-calc]').forEach(function (calc) {
      if (calc.dataset.mwlBound === '1') return;
      calc.dataset.mwlBound = '1';

      var period = 'monthly';
      var outlets = 1;
      var waBase = calc.getAttribute('data-wa') || '6281936790008';
      var monthlyRate = parseInt(calc.getAttribute('data-monthly-rate'), 10) || 99000;
      var yearlyFirst = parseInt(calc.getAttribute('data-yearly-first'), 10) || 990000;
      var yearlyExtra = parseInt(calc.getAttribute('data-yearly-extra'), 10) || 690000;

      var periodBtns = calc.querySelectorAll('[data-period]');
      var stepBtns = calc.querySelectorAll('[data-step]');
      var presetBtns = calc.querySelectorAll('[data-preset]');
      var presetPrices = calc.querySelectorAll('[data-preset-price]');
      var elOutlet = calc.querySelector('[data-outlet-label]');
      var elLabel = calc.querySelector('[data-price-label]');
      var elAmount = calc.querySelector('[data-price-amount]');
      var elUnit = calc.querySelector('[data-price-unit]');
      var elFormula = calc.querySelector('[data-price-formula]');
      var elSavingsBox = calc.querySelector('[data-savings-box]');
      var elSavingsText = calc.querySelector('[data-savings-text]');
      var elSavingsMonthly = calc.querySelector('[data-savings-monthly]');
      var elSwitchYearly = calc.querySelector('[data-switch-yearly]');
      var elWaCta = calc.querySelector('[data-wa-cta]');

      var formatRp = function (num) {
        return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
      };

      var formatShort = function (num) {
        if (num >= 1000000) {
          var jt = (num / 1000000).toFixed(1).replace('.', ',');
          return jt.replace(',0', '') + ' Jt';
        }
        return Math.round(num / 1000) + ' Rb';
      };

      var render = function () {
        var monthlyTotal = outlets * monthlyRate;
        var yearlyTotal = yearlyFirst + Math.max(0, outlets - 1) * yearlyExtra;
        var savings = Math.max(0, monthlyTotal * 12 - yearlyTotal);
        var effMonthly = yearlyTotal / (12 * outlets);

        periodBtns.forEach(function (btn) {
          btn.classList.toggle('is-active', btn.getAttribute('data-period') === period);
        });

        presetBtns.forEach(function (btn) {
          btn.classList.toggle('is-active', parseInt(btn.getAttribute('data-preset'), 10) === outlets);
        });

        presetPrices.forEach(function (el) {
          var n = parseInt(el.getAttribute('data-preset-price'), 10);
          var price = period === 'monthly' ? n * monthlyRate : yearlyFirst + Math.max(0, n - 1) * yearlyExtra;
          el.textContent = formatShort(price);
        });

        if (elOutlet) elOutlet.textContent = outlets + ' Outlet';

        if (period === 'monthly') {
          if (elLabel) elLabel.textContent = 'HARGA ' + outlets + ' OUTLET (BULANAN)';
          if (elAmount) elAmount.textContent = formatRp(monthlyTotal);
          if (elUnit) elUnit.textContent = '/ bulan';
          if (elFormula) elFormula.textContent = outlets + ' cabang × ' + formatRp(monthlyRate) + '/bulan';
          if (elSavingsBox) elSavingsBox.hidden = true;
          if (elSwitchYearly) {
            elSwitchYearly.hidden = savings <= 0;
            elSwitchYearly.textContent = 'Pilih Tahunan Hemat ' + formatRp(savings) + ' →';
          }
          if (elWaCta) {
            var msgM = 'Halo, saya ingin mendaftar MW Laundry POS paket ' + outlets + ' Outlet (Bulanan - ' + formatRp(monthlyTotal) + '/bulan).';
            elWaCta.setAttribute('href', 'https://wa.me/' + waBase + '?text=' + encodeURIComponent(msgM));
          }
        } else {
          if (elLabel) elLabel.textContent = 'HARGA ' + outlets + ' OUTLET (TAHUNAN)';
          if (elAmount) elAmount.textContent = formatRp(yearlyTotal);
          if (elUnit) elUnit.textContent = '/ tahun';
          if (elFormula) {
            elFormula.textContent =
              outlets === 1
                ? 'Outlet ke-1 ' + formatRp(yearlyFirst) + '/tahun'
                : 'Outlet ke-1 ' + formatRp(yearlyFirst) + ' + ' + (outlets - 1) + ' cabang × ' + formatRp(yearlyExtra) + '/thn';
          }
          if (elSavingsBox) elSavingsBox.hidden = savings <= 0;
          if (elSavingsText) elSavingsText.textContent = 'Hemat ' + formatRp(savings) + '/thn';
          if (elSavingsMonthly) elSavingsMonthly.textContent = '~' + formatRp(effMonthly) + '/outlet/bln';
          if (elSwitchYearly) elSwitchYearly.hidden = true;
          if (elWaCta) {
            var msgY = 'Halo, saya ingin mendaftar MW Laundry POS paket ' + outlets + ' Outlet (Tahunan - ' + formatRp(yearlyTotal) + '/tahun).';
            elWaCta.setAttribute('href', 'https://wa.me/' + waBase + '?text=' + encodeURIComponent(msgY));
          }
        }
      };

      periodBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          period = btn.getAttribute('data-period') || 'yearly';
          render();
        });
      });

      stepBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var delta = parseInt(btn.getAttribute('data-step'), 10) || 0;
          outlets = Math.max(1, Math.min(20, outlets + delta));
          render();
        });
      });

      presetBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          outlets = Math.max(1, parseInt(btn.getAttribute('data-preset'), 10) || 1);
          render();
        });
      });

      if (elSwitchYearly) {
        elSwitchYearly.addEventListener('click', function () {
          period = 'yearly';
          render();
        });
      }

      render();
    });

    // 3. Interactive Tablet & Handphone Device Showcase (Elementor Repeater JSON + Native Fallback)
    queryScoped(scope, '[data-mwl-device-showcase]').forEach(function (box) {
      if (box.dataset.mwlBound === '1') return;
      box.dataset.mwlBound = '1';

      var baseUri = box.getAttribute('data-base-uri') || '';
      var customScreens = null;
      var rawScreens = box.getAttribute('data-showcase-screens');
      if (rawScreens) {
        try {
          var parsedSc = JSON.parse(rawScreens);
          if (Array.isArray(parsedSc) && parsedSc.length > 0) {
            customScreens = parsedSc;
          }
        } catch (e3) {
          customScreens = null;
        }
      }

      var screens = customScreens
        ? customScreens
        : defaultShowcaseScreens.map(function (item) {
            return {
              title: item.title,
              desc: item.desc,
              tab_url: baseUri + item.tab,
              hp_url: baseUri + item.hp
            };
          });

      var tabs = box.querySelectorAll('.mwl-showcase-tab');
      var elTitle = box.querySelector('[data-sc-title]');
      var elDesc = box.querySelector('[data-sc-desc]');
      var elTabImg = box.querySelector('[data-sc-tablet]');
      var elHpImg = box.querySelector('[data-sc-phone]');

      tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var idx = parseInt(btn.getAttribute('data-sc-idx'), 10);
          var item = screens[idx];
          if (!item) return;

          tabs.forEach(function (t) {
            t.classList.remove('is-active');
            t.setAttribute('aria-selected', 'false');
          });
          btn.classList.add('is-active');
          btn.setAttribute('aria-selected', 'true');

          if (elTitle) elTitle.textContent = item.title || '';
          if (elDesc) elDesc.textContent = item.desc || '';
          if (elTabImg && item.tab_url) elTabImg.setAttribute('src', item.tab_url);
          if (elHpImg && item.hp_url) elHpImg.setAttribute('src', item.hp_url);
        });
      });
    });

    // 4. Gaya A 58mm Thermal POS Printer Hero Animation (Waveform-Locked to 3.192s Real Audio MP3)
    queryScoped(scope, '[data-mwl-thermal-printer]').forEach(function (printerRoot) {
      if (printerRoot.dataset.mwlBound === '1') return;
      printerRoot.dataset.mwlBound = '1';

      var belt = printerRoot.querySelector('[data-tp-belt]');
      if (!belt) return;

      var machineEl = printerRoot.querySelector('[data-tp-machine]');
      var soundBtn = printerRoot.querySelector('[data-tp-sound-btn]');
      var soundLbl = printerRoot.querySelector('[data-tp-sound-label]');
      var icoMuted = printerRoot.querySelector('[data-tp-ico-muted]');
      var icoLive = printerRoot.querySelector('[data-tp-ico-live]');
      var counterEl = printerRoot.querySelector('[data-tp-counter]');
      var ledPrint = printerRoot.querySelector('[data-tp-led-print]');
      var heatGlow = printerRoot.querySelector('[data-tp-heat-glow]');
      var feedBtn = printerRoot.querySelector('[data-tp-feed-btn]');
      var audioSrc = printerRoot.getAttribute('data-audio-src') || '';
      var soundAllowed = printerRoot.getAttribute('data-sound-ready') !== '0';

      if (!soundAllowed && soundBtn) {
        soundBtn.style.display = 'none';
      }

      var CYCLE_DURATION = 3.192; // Exact duration of thermal-printer.mp3

      var THERMAL_LOGO_MONO =
        '<svg class="mwl-tp-rc-logo" viewBox="0 0 740 164" fill="none" aria-hidden="true">' +
        '<g transform="translate(14, 10)">' +
        '<path d="M22 64 V20 C22 13.37 27.37 8 34 8 H86 C92.63 8 98 13.37 98 20 V64" fill="none" stroke="#0B132B" stroke-width="8" stroke-linejoin="round"/>' +
        '<circle cx="85" cy="23" r="4.8" fill="#0B132B"/>' +
        '<path d="M35 62 V33 H44.5 L60 47.5 L75.5 33 H85 V62 H75.5 V45.5 L60 60 L44.5 45.5 V62 Z" fill="#0B132B"/>' +
        '<rect x="6" y="66" width="108" height="9" rx="4.5" fill="#0B132B"/>' +
        '<path fill-rule="evenodd" d="M18 78 H102 V134 L88 123 L74 134 L60 123 L46 134 L32 123 L18 134 Z M35 84 H44.5 V101.5 L60 86.5 L75.5 101.5 V84 H85 V114 H75.5 L60 98.5 L44.5 114 H35 Z" fill="#0B132B"/>' +
        '</g>' +
        '<g transform="translate(158, 52)">' +
        '<g fill="#0B132B">' +
        '<path d="M0 64 V2 H13.5 L28 36.5 L42.5 2 H56 V64 H44.5 V24.5 L32 53 H24 L11.5 24.5 V64 Z"/>' +
        '<path d="M62 2 H74.5 L83.5 46 L94.5 11 H103.5 L114.5 46 L123.5 2 H136 L121 64 H109.5 L99 30.5 L88.5 64 H77 Z"/>' +
        '</g>' +
        '<g fill="#0B132B" fill-rule="evenodd">' +
        '<path d="M143 2 H155.5 V52.5 H181 V64 H143 Z"/>' +
        '<path d="M217.5 19 H229 V64 H217.5 V58 C213.8 62.3 208.5 65 201.8 65 C189.8 65 181 55.2 181 41.5 C181 27.8 189.8 18 201.8 18 C208.5 18 213.8 20.7 217.5 25 V19 Z M205 54.5 C212.5 54.5 217.8 49.1 217.8 41.5 C217.8 33.9 212.5 28.5 205 28.5 C197.5 28.5 192.5 33.9 192.5 41.5 C192.5 49.1 197.5 54.5 205 54.5 Z"/>' +
        '<path d="M238 19 H249.5 V44.5 C249.5 51.2 253.2 54.5 258.8 54.5 C264.6 54.5 268.8 50.6 268.8 43.2 V19 H280.3 V64 H268.8 V57.8 C265.6 62.4 260.4 65 254.2 65 C244.4 65 238 58.2 238 46.8 V19 Z"/>' +
        '<path d="M290 19 H301.5 V25.2 C304.8 20.6 309.9 18 316.2 18 C326 18 332.5 24.8 332.5 36.2 V64 H321 V38.5 C321 31.8 317.2 28.5 311.5 28.5 C305.7 28.5 301.5 32.4 301.5 39.8 V64 H290 V19 Z"/>' +
        '<path d="M376.5 0 H388 V64 H376.5 V58 C372.8 62.3 367.5 65 360.8 65 C348.8 65 340 55.2 340 41.5 C340 27.8 348.8 18 360.8 18 C367.5 18 372.8 20.7 376.5 25 V0 Z M364 54.5 C371.5 54.5 376.8 49.1 376.8 41.5 C376.8 33.9 371.5 28.5 364 28.5 C356.5 28.5 351.5 33.9 351.5 41.5 C351.5 49.1 356.5 54.5 364 54.5 Z"/>' +
        '<path d="M398 19 H409.5 V26.8 C412.2 21.2 417.2 18.2 423.8 18.2 H426 V29.8 H422.5 C414.5 29.8 409.5 34 409.5 42.8 V64 H398 V19 Z"/>' +
        '<path d="M427 19 H439.5 L451.2 50.5 L462.5 19 H474.8 L451.8 77.5 C449.2 83.8 444.8 86 438.2 86 H433 V76.2 H436.8 C439.8 76.2 441.5 74.8 442.8 71.5 L445.2 65 L427 19 Z"/>' +
        '</g>' +
        '<g transform="translate(482, -8)">' +
        '<rect x="0" y="0" width="84" height="34" rx="17" fill="#0B132B"/>' +
        '<path fill-rule="evenodd" d="M16 8 H25.5 C30.5 8 33.5 10.6 33.5 14.8 C33.5 19 30.5 21.6 25.5 21.6 H20.8 V26.5 H16 V8 Z M20.8 12 V17.6 H25 C27.2 17.6 28.6 16.6 28.6 14.8 C28.6 13 27.2 12 25 12 H20.8 Z" fill="#FFFFFF"/>' +
        '<path fill-rule="evenodd" d="M44.5 7.5 C50.5 7.5 54.6 11.4 54.6 17.2 C54.6 23 50.5 26.9 44.5 26.9 C38.5 26.9 34.4 23 34.4 17.2 C34.4 11.4 38.5 7.5 44.5 7.5 Z M44.5 11.9 C41.2 11.9 39.2 14.1 39.2 17.2 C39.2 20.3 41.2 22.5 44.5 22.5 C47.8 22.5 49.8 20.3 49.8 17.2 C49.8 14.1 47.8 11.9 44.5 11.9 Z" fill="#FFFFFF"/>' +
        '<path d="M56.5 21.3 H61.2 C61.5 22.7 62.8 23.4 64.7 23.4 C66.6 23.4 67.8 22.6 67.8 21.5 C67.8 20.3 66.8 19.7 64.4 19.2 L62.2 18.7 C58.6 17.9 56.9 16.2 56.9 13.4 C56.9 9.8 59.9 7.5 64.4 7.5 C68.9 7.5 71.9 9.8 72.1 13.3 H67.4 C67.1 11.9 66 11.2 64.3 11.2 C62.7 11.2 61.6 11.9 61.6 13 C61.6 14 62.5 14.6 64.7 15.1 L66.9 15.6 C70.8 16.5 72.6 18.2 72.6 21.1 C72.6 24.8 69.5 27.1 64.6 27.1 C59.8 27.1 56.7 24.9 56.5 21.3 Z" fill="#FFFFFF"/>' +
        '</g></g></svg>';

      function pad4(num) {
        var s = String(num);
        while (s.length < 4) s = '0' + s;
        return s;
      }

      function pad2(num) {
        var s = String(num);
        return s.length < 2 ? '0' + s : s;
      }

      function hashMul(a, b) {
        if (typeof Math.imul === 'function') {
          return Math.imul(a, b);
        }
        var ah = (a >>> 16) & 0xffff;
        var al = a & 0xffff;
        var bh = (b >>> 16) & 0xffff;
        var bl = b & 0xffff;
        return (al * bl + (((ah * bl + al * bh) << 16) >>> 0)) | 0;
      }

      function buildQrSvg(seed) {
        var h = 2166136261;
        for (var i = 0; i < seed.length; i++) {
          h ^= seed.charCodeAt(i);
          h = hashMul(h, 16777619);
        }
        var rects = '';
        var finders = [[0, 0], [14, 0], [0, 14]];
        for (var f = 0; f < finders.length; f++) {
          var fx = finders[f][0];
          var fy = finders[f][1];
          rects += '<rect x="' + fx + '" y="' + fy + '" width="7" height="7" fill="#0B132B"/>';
          rects += '<rect x="' + (fx + 1) + '" y="' + (fy + 1) + '" width="5" height="5" fill="#FFF"/>';
          rects += '<rect x="' + (fx + 2) + '" y="' + (fy + 2) + '" width="3" height="3" fill="#0B132B"/>';
        }
        for (var y = 0; y < 21; y++) {
          for (var x = 0; x < 21; x++) {
            if ((x < 8 && y < 8) || (x > 12 && y < 8) || (x < 8 && y > 12)) continue;
            h ^= x * 37 + y * 101;
            h = hashMul(h, 16777619);
            if ((h >>> 3) & 1) {
              rects += '<rect x="' + x + '" y="' + y + '" width="1" height="1" fill="#0B132B"/>';
            }
          }
        }
        return '<svg class="mwl-tp-rc-qr" viewBox="0 0 21 21" shape-rendering="crispEdges">' + rects + '</svg>';
      }

      var ORDERS = [
        {
          outlet: 'CABANG BTN MATARAM',
          customer: 'Kak Nadira Putri',
          service: 'Cuci Komplit Express 1H',
          qty: '4.25 Kg x 10.000',
          subtotal: 'Rp 42.500',
          addon: 'Parfum Sakura · 14 Ptg',
          addonPrice: '',
          total: 'Rp 42.500',
          status: '** LUNAS - QRIS **',
          rack: 'RAK A-03',
          cashier: 'Siti Rahma'
        },
        {
          outlet: 'CABANG KARANG KELOK',
          customer: 'Bpk. Hendra Wijaya',
          service: 'Cuci Komplit Kilat 3 Jam',
          qty: '3.40 Kg x 15.000',
          subtotal: 'Rp 51.000',
          addon: 'Bedcover King (1 Pcs)',
          addonPrice: 'Rp 35.000',
          total: 'Rp 86.000',
          status: '** LUNAS - TUNAI **',
          rack: 'RAK B-04',
          cashier: 'Ayu Lestari'
        },
        {
          outlet: 'CABANG BTN MATARAM',
          customer: 'Ibu Rina Kos Semanggi',
          service: 'Cuci Komplit Reguler 2H',
          qty: '5.60 Kg x 7.000',
          subtotal: 'Rp 39.200',
          addon: 'Parfum Ocean · 19 Ptg',
          addonPrice: '',
          total: 'Rp 39.200',
          status: '** BAYAR SAAT AMBIL **',
          rack: 'RAK C-01',
          cashier: 'Siti Rahma'
        },
        {
          outlet: 'CABANG EXPRESS KOTA',
          customer: 'Hotel Santika #208',
          service: 'Jas / Blazer Dry Clean',
          qty: '2 Pcs x 30.000',
          subtotal: 'Rp 60.000',
          addon: 'Hanger Gantung · Snappy',
          addonPrice: '',
          total: 'Rp 60.000',
          status: '** LUNAS - DEPOSIT **',
          rack: 'GANTUNG-02',
          cashier: 'Rina'
        }
      ];

      var seq = 84;
      function buildReceiptHtml(seqNum) {
        var it = ORDERS[seqNum % ORDERS.length];
        var inv = 'INV-MWL-2612-' + pad4(seqNum);
        var now = new Date();
        var hh = pad2(now.getHours());
        var mm = pad2(now.getMinutes());
        var addonLine = it.addonPrice
          ? '<div class="mwl-tp-rc-row"><span>' + it.addon + '</span><strong>' + it.addonPrice + '</strong></div>'
          : '<div class="mwl-tp-rc-note">' + it.addon + '</div>';

        return (
          '<div class="mwl-tp-receipt">' +
          '<div class="mwl-tp-rc-head">' +
          THERMAL_LOGO_MONO +
          '<div class="mwl-tp-rc-outlet">' + it.outlet + '</div>' +
          '<div class="mwl-tp-rc-sub">Nota Digital &amp; Tracking Cloud</div>' +
          '</div>' +
          '<div class="mwl-tp-rc-dline"></div>' +
          '<div class="mwl-tp-rc-row"><span>No. Nota</span><strong>' + inv + '</strong></div>' +
          '<div class="mwl-tp-rc-row"><span>Pelanggan</span><strong>' + it.customer + '</strong></div>' +
          '<div class="mwl-tp-rc-row"><span>Kasir / Jam</span><span>' + it.cashier + ' · ' + hh + ':' + mm + '</span></div>' +
          '<div class="mwl-tp-rc-line"></div>' +
          '<div class="mwl-tp-rc-bold">' + it.service + '</div>' +
          '<div class="mwl-tp-rc-row"><span>' + it.qty + '</span><strong>' + it.subtotal + '</strong></div>' +
          addonLine +
          '<div class="mwl-tp-rc-line"></div>' +
          '<div class="mwl-tp-rc-total"><span>TOTAL TAGIHAN</span><span>' + it.total + '</span></div>' +
          '<div class="mwl-tp-rc-dline"></div>' +
          '<div class="mwl-tp-rc-foot">' +
          '<div class="mwl-tp-rc-bold">' + it.status + '</div>' +
          '<span class="mwl-tp-rc-rack">LOKASI: [' + it.rack + ']</span>' +
          buildQrSvg(inv) +
          '<div class="mwl-tp-rc-sub">Scan QR Cek Progres Tanpa Login</div>' +
          '<div class="mwl-tp-rc-sub">mwlaundry.id</div>' +
          '</div>' +
          '<div class="mwl-tp-perf"></div>' +
          '</div>'
        );
      }

      // Exact piecewise waveform envelope derived from thermal-printer.mp3 (3.192s)
      function sampleWaveformEnvelope(t) {
        if (t <= 0.35) {
          return { progress: 0, printing: false, surging: false, glow: 0.12 };
        }
        if (t <= 0.62) {
          var u1 = (t - 0.35) / 0.27;
          var s1 = (Math.floor(u1 * 9) + Math.min(1, ((u1 * 9) % 1) * 1.4)) / 9;
          return { progress: 0.11 * s1, printing: true, surging: false, glow: 0.55 };
        }
        if (t <= 0.68) {
          return { progress: 0.11, printing: false, surging: false, glow: 0.16 };
        }
        if (t <= 1.98) {
          var u2 = (t - 0.68) / 1.30;
          var s2 = (Math.floor(u2 * 28) + Math.min(1, ((u2 * 28) % 1) * 1.45)) / 28;
          return { progress: 0.11 + 0.47 * s2, printing: true, surging: false, glow: 0.72 };
        }
        if (t <= 2.26) {
          var u3 = (t - 1.98) / 0.28;
          var fastEase = 1 - Math.pow(1 - u3, 1.2);
          return { progress: 0.58 + 0.26 * fastEase, printing: true, surging: true, glow: 1.0 };
        }
        if (t <= 2.91) {
          var u4 = (t - 2.26) / 0.65;
          var s4 = (Math.floor(u4 * 14) + Math.min(1, ((u4 * 14) % 1) * 1.5)) / 14;
          return { progress: 0.84 + 0.16 * s4, printing: true, surging: false, glow: 0.68 };
        }
        return { progress: 1.0, printing: false, surging: false, glow: 0.12 };
      }

      belt.innerHTML = buildReceiptHtml(seq + 2) + buildReceiptHtml(seq + 1) + buildReceiptHtml(seq);
      belt.classList.add('is-js-driven');
      seq += 3;

      var topCardHeight = 368;
      function measureTopCard() {
        var first = belt.firstElementChild;
        if (first) {
          var h = first.offsetHeight || first.getBoundingClientRect().height;
          if (h > 40) topCardHeight = h;
        }
      }
      measureTopCard();
      window.addEventListener('resize', measureTopCard, { passive: true });
      if (document.fonts && document.fonts.ready && document.fonts.ready.then) {
        document.fonts.ready.then(measureTopCard);
      }

      var printedCount = 1;
      function prependNextReceiptOnBelt() {
        var wrap = document.createElement('div');
        wrap.innerHTML = buildReceiptHtml(seq++);
        var fresh = wrap.firstElementChild;
        if (fresh) {
          belt.insertBefore(fresh, belt.firstElementChild);
        }
        while (belt.children.length > 4) {
          belt.removeChild(belt.lastElementChild);
        }
        measureTopCard();
        printedCount++;
        if (counterEl) counterEl.textContent = String(printedCount);
      }

      // Real HTML5 Audio Master Clock (Mobile iOS Safari & Android Chrome Safe)
      var audio = null;
      if (soundAllowed && audioSrc && typeof Audio !== 'undefined') {
        try {
          audio = new Audio(audioSrc);
          audio.loop = true;
          audio.preload = 'auto';
          audio.volume = 0.82;
          audio.setAttribute('playsinline', '');
          audio.setAttribute('webkit-playsinline', '');
        } catch (errAudio) {
          audio = null;
        }
      }

      var nowMs = function () {
        return typeof performance !== 'undefined' && performance.now ? performance.now() : Date.now();
      };

      var userSoundOn = false;
      var inHeroView = true;
      var virtualT = 0.32;
      var prevAudioT = 0;
      var fastBoostUntil = 0;
      var lastFrameTs = nowMs();

      function syncSoundUi() {
        if (!soundBtn) return;
        soundBtn.classList.toggle('is-live', userSoundOn);
        soundBtn.setAttribute('aria-pressed', userSoundOn ? 'true' : 'false');
        if (soundLbl) {
          soundLbl.textContent = userSoundOn ? 'Suara Printer: ON' : 'Hidupkan Suara Printer';
        }
        if (icoMuted) icoMuted.style.display = userSoundOn ? 'none' : '';
        if (icoLive) icoLive.hidden = !userSoundOn;
      }

      function safeSyncAudioTime(targetTime) {
        if (!audio) return;
        var clamped = Math.min(CYCLE_DURATION - 0.05, Math.max(0, targetTime));
        if (audio.readyState >= 1) {
          try {
            audio.currentTime = clamped;
            prevAudioT = clamped;
          } catch (e) {}
        } else {
          var onMeta = function () {
            audio.removeEventListener('loadedmetadata', onMeta);
            try {
              audio.currentTime = Math.min(CYCLE_DURATION - 0.05, Math.max(0, virtualT));
              prevAudioT = audio.currentTime;
            } catch (e2) {}
          };
          audio.addEventListener('loadedmetadata', onMeta);
        }
      }

      function applyAudioPlaybackState() {
        if (!audio) return;
        var shouldPlay = userSoundOn && inHeroView && !document.hidden;
        if (shouldPlay) {
          if (audio.paused) {
            safeSyncAudioTime(virtualT);
            var playProm = audio.play();
            if (playProm && playProm.catch) {
              playProm.catch(function () {
                userSoundOn = false;
                syncSoundUi();
              });
            }
          }
        } else if (!audio.paused) {
          if (audio.readyState >= 2) {
            virtualT = audio.currentTime || virtualT;
          }
          audio.pause();
        }
      }

      function toggleSound(forceEnable) {
        if (!soundAllowed || !audio) return;
        userSoundOn = typeof forceEnable === 'boolean' ? forceEnable : !userSoundOn;
        syncSoundUi();
        applyAudioPlaybackState();
      }

      if (soundBtn) {
        soundBtn.addEventListener('click', function (ev) {
          ev.stopPropagation();
          toggleSound();
        });
      }

      if (machineEl) {
        machineEl.addEventListener('click', function () {
          if (!userSoundOn) {
            toggleSound(true);
          }
        });
      }

      if (feedBtn) {
        feedBtn.addEventListener('click', function (ev) {
          ev.stopPropagation();
          fastBoostUntil = nowMs() + 850;
          if (!userSoundOn) {
            toggleSound(true);
          }
        });
      }

      document.addEventListener('visibilitychange', function () {
        lastFrameTs = nowMs();
        applyAudioPlaybackState();
      });

      // IntersectionObserver ONLY controls audio auto-mute when scrolled past Hero;
      // NEVER freeze the visual receipt belt on mobile portrait viewports!
      if ('IntersectionObserver' in window) {
        var heroIo = new IntersectionObserver(
          function (entries) {
            entries.forEach(function (entry) {
              inHeroView = entry.isIntersecting;
              applyAudioPlaybackState();
            });
          },
          { threshold: 0.02 }
        );
        heroIo.observe(printerRoot);
      }

      var reducedMotion =
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var raf =
        window.requestAnimationFrame ||
        window.webkitRequestAnimationFrame ||
        function (cb) {
          return setTimeout(function () {
            cb(nowMs());
          }, 16);
        };

      function animateFrame(ts) {
        var now = typeof ts === 'number' ? ts : nowMs();
        var dt = Math.min(0.065, Math.max(0, (now - lastFrameTs) / 1000));
        lastFrameTs = now;

        if (document.hidden) {
          raf(animateFrame);
          return;
        }

        if (topCardHeight <= 40) {
          measureTopCard();
        }

        var isFast = now < fastBoostUntil;
        var activeAudio =
          audio && userSoundOn && !audio.paused && audio.readyState >= 2 && !audio.seeking;

        if (activeAudio) {
          var targetRate = isFast ? 1.65 : 1.0;
          try {
            if (Math.abs(audio.playbackRate - targetRate) > 0.02) {
              audio.playbackRate = targetRate;
            }
          } catch (eRate) {}
          var curT = audio.currentTime || 0;
          // Detect <audio loop> wrap-around from 3.192s -> 0.00s
          if (curT + 0.6 < prevAudioT) {
            prependNextReceiptOnBelt();
          }
          prevAudioT = curT;
          virtualT = curT;
        } else {
          if (audio) {
            try {
              if (audio.playbackRate !== 1.0) audio.playbackRate = 1.0;
            } catch (eRate2) {}
          }
          virtualT += dt * (isFast ? 1.85 : 1.0);
          if (virtualT >= CYCLE_DURATION) {
            virtualT -= CYCLE_DURATION;
            prependNextReceiptOnBelt();
          }
        }

        var env = sampleWaveformEnvelope(virtualT);
        var translateY = (-1 + env.progress) * topCardHeight;
        var xform = 'translate3d(0, ' + translateY.toFixed(2) + 'px, 0)';
        belt.style.webkitTransform = xform;
        belt.style.transform = xform;

        if (ledPrint) {
          ledPrint.style.opacity = env.printing ? '1' : '0.25';
        }
        if (heatGlow) {
          heatGlow.style.opacity = String(env.glow);
        }
        if (machineEl) {
          machineEl.classList.toggle('is-surging', Boolean(env.surging && !reducedMotion));
        }

        raf(animateFrame);
      }

      // Always run the receipt roll animation across ALL mobile phones
      // (including Android Battery Saver / Remove Animations & iOS Reduce Motion)
      raf(function (ts) {
        measureTopCard();
        lastFrameTs = typeof ts === 'number' ? ts : nowMs();
        raf(animateFrame);
      });
    });

    // 5. Hybrid Editorial Reveal (Below-the-fold)
    var reveals = queryScoped(scope, '.mwl-reveal');
    if ('IntersectionObserver' in window && reveals.length > 0) {
      var io = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              io.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.12 }
      );
      reveals.forEach(function (el) {
        io.observe(el);
      });
    } else {
      reveals.forEach(function (el) {
        el.classList.add('is-visible');
      });
    }
  }

  // Run immediately on frontend & initial load (+ DOMContentLoaded / load safety for mobile proxies)
  initMwlInteractive(document);
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      initMwlInteractive(document);
    });
  }
  window.addEventListener('load', function () {
    initMwlInteractive(document);
  });

  // Re-initialize widgets dynamically when edited or dragged in Elementor Live Preview
  var bindElementorPreview = function () {
    if (window.elementorFrontend && window.elementorFrontend.hooks) {
      window.elementorFrontend.hooks.addAction('frontend/element_ready/global', function ($scope) {
        var el = $scope && $scope[0] ? $scope[0] : document;
        initMwlInteractive(el);
      });
    }
  };

  if (window.jQuery) {
    window.jQuery(window).on('elementor/frontend/init', bindElementorPreview);
  } else {
    window.addEventListener('elementor/frontend/init', bindElementorPreview);
  }

  // Interactive Comparison Table: Smooth Desktop Overlay Read More + Mobile/Desktop Floating Tooltip
  var initMwlCompareBoxes = function (root) {
    var scope = root && root.querySelectorAll ? root : document;

    var getTipPopover = function () {
      var el = document.getElementById('mwl-cmp-tip-popover');
      if (!el) {
        el = document.createElement('div');
        el.id = 'mwl-cmp-tip-popover';
        el.className = 'mwl-cmp-tip-popover';
        el.setAttribute('role', 'tooltip');
        el.hidden = true;
        document.body.appendChild(el);
      }
      return el;
    };

    var activeTipBtn = null;
    var hideTip = function () {
      var pop = document.getElementById('mwl-cmp-tip-popover');
      if (pop) pop.hidden = true;
      if (activeTipBtn) {
        activeTipBtn.setAttribute('aria-expanded', 'false');
        activeTipBtn = null;
      }
    };

    var showTip = function (btn) {
      var text = btn.getAttribute('data-mwl-tip') || '';
      if (!text) return;
      var pop = getTipPopover();
      if (activeTipBtn === btn && !pop.hidden) {
        hideTip();
        return;
      }
      hideTip();
      activeTipBtn = btn;
      btn.setAttribute('aria-expanded', 'true');
      pop.textContent = text;
      pop.hidden = false;

      var rect = btn.getBoundingClientRect();
      var popW = pop.offsetWidth || 240;
      var popH = pop.offsetHeight || 54;
      var left = rect.left + rect.width / 2 - popW / 2;
      left = Math.max(12, Math.min(window.innerWidth - popW - 12, left));
      var top = rect.top - popH - 8;
      if (top < 12) top = rect.bottom + 8;
      pop.style.left = left + 'px';
      pop.style.top = top + 'px';
    };

    if (!window.__mwlCmpTipGlobalBound) {
      window.__mwlCmpTipGlobalBound = true;
      document.addEventListener('click', hideTip);
      window.addEventListener('scroll', hideTip, true);
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') hideTip();
      });
    }

    scope.querySelectorAll('[data-mwl-tip]').forEach(function (btn) {
      if (btn.dataset.mwlTipBound === '1') return;
      btn.dataset.mwlTipBound = '1';
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        showTip(btn);
      });
    });

    scope.querySelectorAll('[data-mwl-compare-box]').forEach(function (stage) {
      if (stage.dataset.mwlCmpBound === '1') return;
      stage.dataset.mwlCmpBound = '1';

      var wrap = stage.querySelector('[data-mwl-cmp-wrap]');
      var scroll = stage.querySelector('[data-mwl-cmp-scroll]');
      var toggleBtn = stage.querySelector('[data-mwl-cmp-toggle]');
      var toggleText = stage.querySelector('[data-mwl-cmp-toggle-text]');
      var table = scroll ? scroll.querySelector('table') : null;
      if (!wrap || !scroll || !toggleBtn || !table) return;

      var grid = stage.closest('.mwl-mj-compare-grid');
      var initialRows = parseInt(stage.getAttribute('data-initial-rows'), 10) || 5;
      var expanded = false;
      var initialCollapsedH = 0;
      var t1 = null;
      var t2 = null;

      var clearTimers = function () {
        if (t1) clearTimeout(t1);
        if (t2) clearTimeout(t2);
        t1 = null;
        t2 = null;
      };

      var calcCollapsedHeight = function () {
        var thead = table.querySelector('thead');
        var rows = table.querySelectorAll('tbody tr');
        var h = thead ? thead.offsetHeight : 0;
        var limit = Math.min(initialRows, rows.length);
        for (var i = 0; i < limit; i++) {
          h += rows[i].offsetHeight;
        }
        return Math.max(180, Math.ceil(h));
      };

      var syncCollapsedHeight = function () {
        if (!expanded) {
          initialCollapsedH = calcCollapsedHeight();
          scroll.style.height = initialCollapsedH + 'px';
        }
      };

      syncCollapsedHeight();
      window.addEventListener('resize', function () {
        if (expanded) {
          if (window.innerWidth >= 961 && grid) {
            wrap.style.width = grid.offsetWidth + 'px';
          } else {
            wrap.classList.remove('is-overlay');
            wrap.style.width = '';
            stage.style.minHeight = '';
          }
          scroll.style.height = table.scrollHeight + 'px';
        } else {
          syncCollapsedHeight();
        }
      });

      toggleBtn.addEventListener('click', function () {
        hideTip();
        clearTimers();

        var isDesktop = window.innerWidth >= 961 && Boolean(grid);
        if (!expanded) {
          expanded = true;
          initialCollapsedH = calcCollapsedHeight();
          toggleBtn.setAttribute('aria-expanded', 'true');
          if (toggleText) toggleText.textContent = toggleBtn.getAttribute('data-label-less') || 'Tampilkan Lebih Ringkas';

          if (isDesktop) {
            var startWidth = wrap.offsetWidth;
            var fullWidth = grid.offsetWidth;
            stage.style.minHeight = wrap.offsetHeight + 'px';

            // Stage 1: Lock height strictly at initialCollapsedH while widening smoothly to the left (0px vertical shift)
            scroll.style.height = initialCollapsedH + 'px';
            wrap.style.width = startWidth + 'px';
            wrap.classList.add('is-overlay');
            void wrap.offsetWidth;
            wrap.style.width = fullWidth + 'px';

            // Stage 2: After widening completes, drop smoothly straight downward
            t1 = setTimeout(function () {
              if (!expanded) return;
              scroll.classList.remove('is-collapsed');
              scroll.style.height = table.scrollHeight + 'px';
            }, 290);
          } else {
            scroll.classList.remove('is-collapsed');
            scroll.style.height = table.scrollHeight + 'px';
          }
        } else {
          expanded = false;
          toggleBtn.setAttribute('aria-expanded', 'false');
          if (toggleText) toggleText.textContent = toggleBtn.getAttribute('data-label-more') || 'Lihat Semua Perbandingan';

          var targetH = initialCollapsedH > 0 ? initialCollapsedH : calcCollapsedHeight();
          scroll.style.height = scroll.offsetHeight + 'px';
          void scroll.offsetHeight;
          scroll.classList.add('is-collapsed');
          scroll.style.height = targetH + 'px';

          if (isDesktop && wrap.classList.contains('is-overlay')) {
            var narrowWidth = stage.offsetWidth;
            // Reverse Stage 2: After vertical collapse, narrow smoothly back to right column with height locked
            t1 = setTimeout(function () {
              if (expanded) return;
              wrap.style.width = narrowWidth + 'px';
              t2 = setTimeout(function () {
                if (expanded) return;
                wrap.classList.remove('is-overlay');
                wrap.style.width = '';
                stage.style.minHeight = '';
                initialCollapsedH = calcCollapsedHeight();
                scroll.style.height = initialCollapsedH + 'px';
              }, 300);
            }, 410);
          }
        }
      });
    });
  };
  initMwlCompareBoxes(document);
  window.addEventListener('load', function () {
    initMwlCompareBoxes(document);
  });

  // Dynamic Android & Windows App Download Links + Live Version Sync from app.mwlaundry.id
  var syncMwlAppDownloads = function () {
    var box = document.querySelector('[data-mwl-downloads-api]');
    if (!box || typeof window.fetch !== 'function') return;
    var apiUrl = box.getAttribute('data-mwl-downloads-api');
    if (!apiUrl) return;

    window.fetch(apiUrl, { cache: 'no-store' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (json) {
        var data = json && (json.data || json);
        if (!data) return;
        ['android', 'windows'].forEach(function (platform) {
          var info = data[platform];
          if (!info) return;
          document.querySelectorAll('[data-mwl-dl="' + platform + '"]').forEach(function (link) {
            if (link.getAttribute('data-mwl-store') === 'playstore') {
              if (info.play_store_url) link.setAttribute('href', info.play_store_url);
              return;
            }
            if (info.download_url) link.setAttribute('href', info.download_url);
            if (info.filename) link.setAttribute('title', info.filename + (info.size_mb ? ' (' + info.size_mb + ' MB)' : ''));
          });
          document.querySelectorAll('[data-mwl-dl-ver="' + platform + '"]').forEach(function (badge) {
            if (info.version) badge.textContent = 'v' + String(info.version).replace(/^v/i, '');
          });
        });
      })
      .catch(function () {
        // Fallback direct redirect endpoints remain functional
      });
  };
  syncMwlAppDownloads();

  // Sync Header CTA with cross-subdomain login indicator cookie (`mwl_logged_in=1` set by app.mwlaundry.id)
  var syncMwlLoginCta = function () {
    var loggedIn = /(?:^|;\s*)mwl_logged_in=1(?:;|$)/.test(document.cookie || '');
    document.querySelectorAll('[data-mwl-guest-only]').forEach(function (el) {
      el.hidden = loggedIn;
    });
    document.querySelectorAll('[data-mwl-auth-only]').forEach(function (el) {
      el.hidden = !loggedIn;
    });
  };
  syncMwlLoginCta();
  window.addEventListener('pageshow', syncMwlLoginCta);

  // Promo Pop-Up Banner Modal (Customizer Managed)
  var initMwlPromoPopup = function () {
    var modal = document.querySelector('[data-mwl-popup]');
    if (!modal || modal.dataset.mwlBound === '1') return;
    modal.dataset.mwlBound = '1';

    var delaySec = parseInt(modal.getAttribute('data-delay') || '2', 10);
    if (isNaN(delaySec) || delaySec < 0) delaySec = 2;
    var cooldownHr = parseInt(modal.getAttribute('data-cooldown') || '24', 10);
    if (isNaN(cooldownHr) || cooldownHr < 0) cooldownHr = 24;
    var sig = modal.getAttribute('data-sig') || '';
    var isPreview = modal.getAttribute('data-preview') === '1';
    var storageKey = 'mwl_promo_popup_seen_v1';

    if (!isPreview && cooldownHr > 0) {
      try {
        var raw = window.localStorage.getItem(storageKey);
        if (raw) {
          var saved = JSON.parse(raw);
          if (saved && saved.sig === sig && typeof saved.ts === 'number') {
            var elapsedMs = Date.now() - saved.ts;
            if (elapsedMs < cooldownHr * 3600000) {
              return;
            }
          }
        }
      } catch (e) {
        // Ignore storage restrictions
      }
    }

    var closeTimer = null;
    var isOpen = false;

    var markSeen = function () {
      if (isPreview) return;
      try {
        window.localStorage.setItem(storageKey, JSON.stringify({ sig: sig, ts: Date.now() }));
      } catch (e) {
        // Ignore storage restrictions
      }
    };

    var openPopup = function () {
      if (isOpen) return;
      isOpen = true;
      if (closeTimer) clearTimeout(closeTimer);
      modal.hidden = false;
      document.body.classList.add('mwl-popup-locked');
      window.requestAnimationFrame(function () {
        modal.classList.add('is-open');
      });
      markSeen();
    };

    var closePopup = function () {
      if (!isOpen) return;
      isOpen = false;
      modal.classList.remove('is-open');
      document.body.classList.remove('mwl-popup-locked');
      closeTimer = setTimeout(function () {
        modal.hidden = true;
      }, 230);
    };

    var closeBtn = modal.querySelector('[data-mwl-popup-close]');
    if (closeBtn) {
      closeBtn.addEventListener('click', closePopup);
    }

    var ctaLink = modal.querySelector('[data-mwl-popup-cta]');
    if (ctaLink) {
      ctaLink.addEventListener('click', function () {
        var href = ctaLink.getAttribute('href') || '';
        if (href.charAt(0) === '#') {
          closePopup();
        }
      });
    }

    modal.addEventListener('click', function (e) {
      if (e.target === modal) {
        closePopup();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (isOpen && (e.key === 'Escape' || e.keyCode === 27)) {
        closePopup();
      }
    });

    var waitMs = isPreview ? 350 : delaySec * 1000;
    setTimeout(openPopup, waitMs);
  };
  initMwlPromoPopup();

  // Footer Credit DOM Integrity Guard
  var creditEl = document.getElementById('mwl-credit-wrap');
  if (creditEl && 'MutationObserver' in window) {
    var restoreStyles = function () {
      creditEl.style.setProperty('display', 'inline-flex', 'important');
      creditEl.style.setProperty('visibility', 'visible', 'important');
      creditEl.style.setProperty('opacity', '1', 'important');
    };
    var mo = new MutationObserver(restoreStyles);
    mo.observe(creditEl, { attributes: true, attributeFilter: ['style', 'class', 'hidden'] });
  }

  // WebMCP Agentic Browsing Tools Registration
  if (typeof navigator !== 'undefined' && navigator.modelContext && typeof navigator.modelContext.registerTool === 'function') {
    try {
      navigator.modelContext.registerTool({
        name: 'open_laundry_free_tool',
        description: 'Open one of MW Laundry free business tools: kalkulator-hpp-laundry, generator-nota-laundry, or kalkulator-bep-laundry.',
        inputSchema: {
          type: 'object',
          properties: {
            tool: {
              type: 'string',
              enum: ['kalkulator-hpp-laundry', 'generator-nota-laundry', 'kalkulator-bep-laundry']
            }
          },
          required: ['tool']
        },
        execute: function (args) {
          var slug = (args && args.tool) ? String(args.tool) : 'kalkulator-hpp-laundry';
          var url = window.location.origin + '/' + slug + '/';
          window.location.href = url;
          return { navigated: url };
        }
      });
    } catch (eWebMcp) {
      // Ignore if host browser does not permit registration
    }
  }
})();
