/**
 * PNFPB Wiki Theme – wiki.js
 * TOC generation · accordion nav · mobile menu · live search · copy-code
 */
/* global pnfpbWiki */
(function () {
  'use strict';

  /* ── Helpers ──────────────────────────────────────────────────────────── */
  function qs(sel, ctx) { return (ctx || document).querySelector(sel); }
  function qsa(sel, ctx) { return Array.from((ctx || document).querySelectorAll(sel)); }

  /* ── 1. Accordion sidebar ─────────────────────────────────────────────── */
  function initAccordion() {
    qsa('.wiki-nav-section-toggle').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var section = btn.closest('.wiki-nav-section');
        var list = section.querySelector('.wiki-nav-list');
        var open = section.classList.contains('is-open');
        if (open) {
          section.classList.remove('is-open');
          btn.setAttribute('aria-expanded', 'false');
          list.setAttribute('hidden', '');
        } else {
          section.classList.add('is-open');
          btn.setAttribute('aria-expanded', 'true');
          list.removeAttribute('hidden');
        }
      });
    });
  }

  /* ── 2. Mobile menu ───────────────────────────────────────────────────── */
  function initMobileMenu() {
    var toggle = qs('#wiki-menu-toggle');
    var sidebar = qs('#wiki-sidebar');
    var primaryNav = qs('.wiki-primary-nav');
    if (!toggle) return;

    // Create overlay element (only if sidebar exists)
    var overlay = null;
    if (sidebar) {
      overlay = document.createElement('div');
      overlay.className = 'wiki-sidebar-overlay';
      overlay.setAttribute('aria-hidden', 'true');
      document.body.appendChild(overlay);
    }

    function openMenu() {
      if (sidebar) {
        sidebar.classList.add('is-open');
        if (overlay) overlay.classList.add('is-visible');
      }
      if (primaryNav) primaryNav.classList.add('is-open');
      toggle.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
    }
    function closeMenu() {
      if (sidebar) {
        sidebar.classList.remove('is-open');
        if (overlay) overlay.classList.remove('is-visible');
      }
      if (primaryNav) primaryNav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    }

    function isOpen() {
      return (sidebar && sidebar.classList.contains('is-open')) ||
             (primaryNav && primaryNav.classList.contains('is-open'));
    }

    toggle.addEventListener('click', function () {
      isOpen() ? closeMenu() : openMenu();
    });
    if (overlay) overlay.addEventListener('click', closeMenu);

    // Close on Escape
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && isOpen()) closeMenu();
    });
  }

  /* ── 3. Auto Table of Contents ────────────────────────────────────────── */
  function buildTOC() {
    var placeholder = qs('.wiki-toc-placeholder');
    var article = qs('.wiki-article-body');
    if (!placeholder || !article) return;

    var headings = qsa('h2, h3', article);
    if (headings.length < 3) return; // don't bother for short pages

    var listStack = [];
    var lastLevel = 0;
    var rootOl = document.createElement('ol');

    headings.forEach(function (h, i) {
      // Ensure heading has an id
      if (!h.id) {
        h.id = 'wiki-heading-' + i + '-' + h.textContent.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
      }
      var level = h.tagName === 'H2' ? 2 : 3;
      var li = document.createElement('li');
      if (level === 3) li.className = 'wiki-toc-h3';
      var a = document.createElement('a');
      a.href = '#' + h.id;
      a.textContent = h.textContent;
      li.appendChild(a);

      if (level === 2) {
        rootOl.appendChild(li);
        lastLevel = 2;
        listStack = [rootOl];
      } else {
        // h3 — nest under last h2 li
        if (lastLevel === 2) {
          var subOl = document.createElement('ol');
          var lastLi = rootOl.lastElementChild;
          if (lastLi) {
            lastLi.appendChild(subOl);
            listStack[1] = subOl;
          }
        }
        var target = listStack[1] || rootOl;
        target.appendChild(li);
        lastLevel = 3;
      }
    });

    var toc = document.createElement('div');
    toc.className = 'wiki-toc';
    var title = document.createElement('div');
    title.className = 'wiki-toc-title';
    title.textContent = 'Contents';
    toc.appendChild(title);
    toc.appendChild(rootOl);

    placeholder.parentNode.insertBefore(toc, placeholder.nextSibling);
  }

  /* ── 4. Copy-code buttons ─────────────────────────────────────────────── */
  function initCopyButtons() {
    qsa('pre').forEach(function (pre) {
      var btn = document.createElement('button');
      btn.className = 'wiki-copy-btn';
      btn.textContent = 'Copy';
      btn.setAttribute('type', 'button');
      btn.setAttribute('aria-label', 'Copy code to clipboard');
      pre.style.position = 'relative';
      pre.appendChild(btn);

      btn.addEventListener('click', function () {
        var code = pre.querySelector('code') || pre;
        var text = code.innerText || code.textContent;
        navigator.clipboard.writeText(text).then(function () {
          btn.textContent = 'Copied!';
          btn.classList.add('copied');
          setTimeout(function () {
            btn.textContent = 'Copy';
            btn.classList.remove('copied');
          }, 2000);
        }).catch(function () {
          // Fallback for older browsers
          var ta = document.createElement('textarea');
          ta.value = text;
          ta.style.position = 'fixed';
          ta.style.opacity = '0';
          document.body.appendChild(ta);
          ta.focus();
          ta.select();
          try { document.execCommand('copy'); btn.textContent = 'Copied!'; } catch (e) {}
          document.body.removeChild(ta);
          setTimeout(function () { btn.textContent = 'Copy'; }, 2000);
        });
      });
    });
  }

  /* ── 5. Active nav link ───────────────────────────────────────────────── */
  function highlightActiveLink() {
    var path = window.location.pathname.replace(/\/$/, '') + '/';
    qsa('.wiki-nav-link').forEach(function (a) {
      var href = a.getAttribute('href');
      if (!href) return;
      try {
        var linkPath = new URL(href, window.location.origin).pathname.replace(/\/$/, '') + '/';
        if (linkPath === path) {
          a.classList.add('is-active');
          a.setAttribute('aria-current', 'page');
          // expand parent section
          var section = a.closest('.wiki-nav-section');
          if (section) {
            section.classList.add('is-open');
            var toggle = section.querySelector('.wiki-nav-section-toggle');
            var list = section.querySelector('.wiki-nav-list');
            if (toggle) toggle.setAttribute('aria-expanded', 'true');
            if (list) list.removeAttribute('hidden');
          }
          // scroll link into sidebar view
          setTimeout(function () { a.scrollIntoView({ block: 'nearest' }); }, 50);
        }
      } catch (e) {}
    });
  }

  /* ── 6. Live search ───────────────────────────────────────────────────── */
  function initLiveSearch(inputId, dropdownId) {
    var input = qs('#' + inputId);
    var dropdown = qs('#' + dropdownId);
    if (!input || !dropdown) return;

    var debounceTimer;
    var currentXhr = null;

    input.addEventListener('input', function () {
      clearTimeout(debounceTimer);
      var q = input.value.trim();
      if (q.length < 2) {
        dropdown.innerHTML = '';
        dropdown.classList.remove('is-visible');
        return;
      }
      debounceTimer = setTimeout(function () {
        doSearch(q, input, dropdown);
      }, 220);
    });

    // Close on click outside
    document.addEventListener('click', function (e) {
      if (!input.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.classList.remove('is-visible');
      }
    });
    input.addEventListener('focus', function () {
      if (dropdown.innerHTML) dropdown.classList.add('is-visible');
    });

    // Keyboard navigation
    input.addEventListener('keydown', function (e) {
      var items = qsa('.wiki-live-result-item', dropdown);
      var focused = qs('.wiki-live-result-item:focus', dropdown);
      var idx = items.indexOf(focused);
      if (e.key === 'ArrowDown') {
        e.preventDefault();
        if (idx < items.length - 1) items[idx + 1].focus();
        else if (items.length) items[0].focus();
      } else if (e.key === 'Escape') {
        dropdown.classList.remove('is-visible');
        input.focus();
      }
    });

    function doSearch(q, input, dropdown) {
      if (typeof pnfpbWiki === 'undefined') return;
      if (currentXhr) currentXhr.abort();

      var xhr = new XMLHttpRequest();
      currentXhr = xhr;
      var params = new URLSearchParams({
        action : 'pnfpb_wiki_search',
        nonce  : pnfpbWiki.nonce,
        query  : q,
      });
      xhr.open('POST', pnfpbWiki.ajaxUrl, true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.onload = function () {
        currentXhr = null;
        if (xhr.status !== 200) return;
        try {
          var data = JSON.parse(xhr.responseText);
          if (!data.success || !data.data.length) {
            dropdown.innerHTML = '<div class="wiki-live-result-item" style="pointer-events:none;color:#888">' +
              escHtml(pnfpbWiki.strings.noResults) + '</div>';
            dropdown.classList.add('is-visible');
            return;
          }
          dropdown.innerHTML = '';
          data.data.forEach(function (item) {
            var a = document.createElement('a');
            a.className = 'wiki-live-result-item';
            a.href = item.url;
            a.setAttribute('tabindex', '0');
            a.innerHTML =
              '<span class="wiki-live-result-type">' + escHtml(item.type) + '</span>' +
              '<span class="wiki-live-result-title">' + escHtml(item.title) + '</span>' +
              (item.excerpt ? '<span class="wiki-live-result-excerpt">' + escHtml(item.excerpt) + '</span>' : '');
            dropdown.appendChild(a);
          });
          dropdown.classList.add('is-visible');
        } catch (e) {}
      };
      xhr.onerror = function () { currentXhr = null; };
      xhr.send(params.toString());
    }
  }

  function escHtml(str) {
    var d = document.createElement('div');
    d.textContent = str;
    return d.innerHTML;
  }

  /* ── 7. Smooth anchor scrolling ───────────────────────────────────────── */
  function initSmoothScroll() {
    document.addEventListener('click', function (e) {
      var a = e.target.closest('a[href^="#"]');
      if (!a) return;
      var targetId = a.getAttribute('href').slice(1);
      var target = document.getElementById(targetId);
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      history.replaceState(null, '', '#' + targetId);
    });
  }

  /* ── Boot ─────────────────────────────────────────────────────────────── */
  function init() {
    initAccordion();
    highlightActiveLink();  // must run before accordion auto-open
    initMobileMenu();
    buildTOC();
    initCopyButtons();
    initSmoothScroll();

    // Header search
    initLiveSearch('wiki-header-s', 'wiki-header-search-results');
    // Hero search (front page)
    initLiveSearch('wiki-hero-search-input', 'wiki-search-results-dropdown');
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
