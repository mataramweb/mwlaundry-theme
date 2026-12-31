/**
 * MW Laundry POS — Blog & Article Interactivity
 * Loaded strictly on blog/archive/search/single views.
 */
(function () {
  'use strict';

  /* 1. Reading Progress Bar */
  var progressBar = document.querySelector('[data-mwl-reading-progress]');
  var articleEl = document.querySelector('[data-mwl-article]');

  if (progressBar && articleEl) {
    var updateProgress = function () {
      var rect = articleEl.getBoundingClientRect();
      var total = Math.max(1, articleEl.offsetHeight - window.innerHeight * 0.65);
      var scrolled = Math.min(total, Math.max(0, -rect.top + 120));
      var pct = Math.min(100, Math.max(0, (scrolled / total) * 100));
      progressBar.style.width = pct.toFixed(1) + '%';
    };

    window.addEventListener('scroll', updateProgress, { passive: true });
    window.addEventListener('resize', updateProgress, { passive: true });
    updateProgress();
  }

  /* 2. Auto Table of Contents (Desktop Sidebar + Mobile Accordion) */
  var proseEl = document.querySelector('[data-mwl-prose]');
  var desktopTocCard = document.querySelector('[data-mwl-toc-desktop]');
  var desktopTocList = document.querySelector('[data-mwl-toc-list="desktop"]');
  var mobileTocWrap = document.querySelector('[data-mwl-toc-mobile]');
  var mobileTocList = document.querySelector('[data-mwl-toc-list="mobile"]');
  var mobileTocBtn = document.querySelector('[data-mwl-toc-toggle]');
  var mobileTocBody = document.querySelector('[data-mwl-toc-body]');

  if (proseEl && (desktopTocList || mobileTocList)) {
    var headings = Array.prototype.slice.call(proseEl.querySelectorAll('h2[id], h3[id]'));

    if (headings.length >= 2) {
      var buildTocItems = function (targetList) {
        if (!targetList) return [];
        var links = [];
        headings.forEach(function (h) {
          var li = document.createElement('li');
          li.className = h.tagName === 'H3' ? 'mwl-toc-item--h3' : 'mwl-toc-item--h2';

          var a = document.createElement('a');
          a.href = '#' + h.id;
          a.textContent = h.textContent.trim();
          li.appendChild(a);
          targetList.appendChild(li);
          links.push(a);
        });
        return links;
      };

      var desktopLinks = buildTocItems(desktopTocList);
      buildTocItems(mobileTocList);

      if (desktopTocCard) {
        desktopTocCard.hidden = false;
      }
      if (mobileTocWrap) {
        mobileTocWrap.classList.add('has-items');
      }

      /* Scroll-spy active heading highlight */
      if ('IntersectionObserver' in window && desktopLinks.length) {
        var linkById = {};
        desktopLinks.forEach(function (a) {
          linkById[a.getAttribute('href').slice(1)] = a;
        });

        var setActive = function (id) {
          desktopLinks.forEach(function (a) {
            a.classList.remove('is-active');
          });
          if (linkById[id]) {
            linkById[id].classList.add('is-active');
          }
        };

        var observer = new IntersectionObserver(
          function (entries) {
            entries.forEach(function (entry) {
              if (entry.isIntersecting) {
                setActive(entry.target.id);
              }
            });
          },
          { rootMargin: '-110px 0px -68% 0px', threshold: 0 }
        );

        headings.forEach(function (h) {
          observer.observe(h);
        });
        setActive(headings[0].id);
      }
    }
  }

  if (mobileTocBtn && mobileTocBody) {
    mobileTocBtn.addEventListener('click', function () {
      var expanded = mobileTocBtn.getAttribute('aria-expanded') === 'true';
      mobileTocBtn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
      mobileTocBody.hidden = expanded;
    });
  }

  /* 3. Copy Link Button with Instant Feedback */
  var copyButtons = document.querySelectorAll('[data-mwl-copy-url]');
  copyButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var url = btn.getAttribute('data-mwl-copy-url') || window.location.href;
      var labelEl = btn.querySelector('[data-mwl-copy-label]');
      var originalText = labelEl ? labelEl.textContent : '';

      var showCopied = function () {
        btn.classList.add('is-copied');
        if (labelEl) labelEl.textContent = 'Tersalin!';
        window.setTimeout(function () {
          btn.classList.remove('is-copied');
          if (labelEl) labelEl.textContent = originalText;
        }, 2000);
      };

      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(showCopied).catch(function () {});
      } else {
        var input = document.createElement('input');
        input.value = url;
        document.body.appendChild(input);
        input.select();
        try {
          document.execCommand('copy');
          showCopied();
        } catch (e) {}
        document.body.removeChild(input);
      }
    });
  });
})();
