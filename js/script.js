/**
 * Centro Salute Roma - Poliambulatorio
 * Single-page site: mobile nav, smooth scroll, header scroll state
 */

(function () {
  'use strict';

  var header = document.getElementById('header');
  var nav = document.getElementById('nav-menu');
  var navToggle = document.querySelector('.nav-toggle');
  // Tutti i link di ancoraggio (#… o index.php#…), non solo href^="#"
  var navLinks = document.querySelectorAll('.nav a[href*="#"]');

  // Scroll: add/remove class on header for shadow
  function onScroll() {
    if (!header) return;
    if (window.scrollY > 20) {
      header.classList.add('is-scrolled');
    } else {
      header.classList.remove('is-scrolled');
    }
  }

  // Mobile nav: open/close
  function toggleNav() {
    if (!nav || !navToggle) return;
    var isOpen = nav.classList.toggle('is-open');
    navToggle.setAttribute('aria-expanded', isOpen);
    document.body.style.overflow = isOpen ? 'hidden' : '';
  }

  function closeNav() {
    if (!nav || !navToggle) return;
    nav.classList.remove('is-open');
    navToggle.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  function isIndexPage() {
    var file = (window.location.pathname.split('/').pop() || '').toLowerCase();
    return file === 'index.php' || file === '';
  }

  // Scroll morbido + URL con hash (es. …/index.php#eventi) così si può copiare il link
  function handleNavClick(e) {
    var href = this.getAttribute('href');
    if (!href || href.indexOf('#') === -1) return;

    var hashPos = href.indexOf('#');
    var pathBefore = href.slice(0, hashPos);
    var hash = href.slice(hashPos);
    if (hash.length < 2) return;

    var onIndex = isIndexPage();

    // index.php#sezione da un’altra pagina: lascia al browser (navigazione piena)
    if ((pathBefore === 'index.php' || pathBefore.endsWith('/index.php')) && !onIndex) {
      return;
    }

    // Solo sulla home gestiamo #sezione e index.php#sezione
    if (pathBefore !== '' && pathBefore !== 'index.php' && !pathBefore.endsWith('/index.php')) {
      return;
    }

    var id = decodeURIComponent(hash.slice(1));
    var target = document.getElementById(id);
    if (!target) return;

    e.preventDefault();
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
    history.replaceState(null, '', window.location.pathname + window.location.search + hash);
    closeNav();
  }

  // Init
  if (navToggle) {
    navToggle.addEventListener('click', toggleNav);
  }

  navLinks.forEach(function (link) {
    link.addEventListener('click', handleNavClick);
  });

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll(); // initial state

  // Apertura diretta tipo /index.php#eventi: riallinea dopo il layout (anche su load).
  function scrollToHashIfPresent() {
    var hash = window.location.hash;
    if (!hash || hash.length < 2) return;
    var id = decodeURIComponent(hash.slice(1));
    if (!id) return;
    var el = document.getElementById(id);
    if (!el) return;
    el.scrollIntoView({ block: 'start', behavior: 'auto' });
  }

  document.addEventListener('DOMContentLoaded', scrollToHashIfPresent);
  window.addEventListener('load', scrollToHashIfPresent);

  // Close nav on resize to desktop (optional)
  window.addEventListener('resize', function () {
    if (window.innerWidth >= 1024) {
      closeNav();
    }
  });

  // Form feedback: show message after redirect from invio.php
  (function () {
    var params = new URLSearchParams(window.location.search);
    var invio = params.get('invio');
    var msg = params.get('msg');
    var el = document.getElementById('form-feedback');
    if (!el || !invio) return;
    if (invio === 'ok') {
      el.textContent = 'Messaggio inviato correttamente. Ti risponderemo al più presto.';
      el.className = 'form-feedback form-feedback--success';
      el.hidden = false;
    } else if (invio === 'errore' && msg) {
      el.textContent = decodeURIComponent(msg);
      el.className = 'form-feedback form-feedback--error';
      el.hidden = false;
    }
    if (invio) {
      history.replaceState(null, '', window.location.pathname + window.location.hash);
    }
  })();

  // Filtro ricerca pagina servizi
  (function () {
    var root = document.querySelector('[data-servizi-filter]');
    if (!root) return;

    var input = root.querySelector('.servizi-search__input');
    var clearBtn = root.querySelector('.servizi-search__clear');
    var status = root.querySelector('[data-servizi-status]');
    var items = root.querySelectorAll('[data-servizi-item]');
    var sections = root.querySelectorAll('[data-servizi-section]');
    if (!input) return;

    function normalize(str) {
      return (str || '')
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '');
    }

    function filter() {
      var query = normalize(input.value.trim());
      var visible = 0;

      items.forEach(function (item) {
        var haystack = normalize(item.getAttribute('data-search') || item.textContent);
        var show = !query || haystack.indexOf(query) !== -1;
        item.hidden = !show;
        if (show) visible += 1;
      });

      sections.forEach(function (section) {
        var sectionItems = section.querySelectorAll('[data-servizi-item]');
        var anyVisible = false;
        sectionItems.forEach(function (item) {
          if (!item.hidden) anyVisible = true;
        });
        section.hidden = query.length > 0 && !anyVisible;
      });

      if (clearBtn) {
        clearBtn.hidden = input.value.length === 0;
      }

      if (!status) return;
      if (!query) {
        status.hidden = true;
        status.textContent = '';
        status.classList.remove('servizi-search__status--empty');
        return;
      }
      status.hidden = false;
      if (visible === 0) {
        status.textContent = 'Nessun servizio trovato. Prova con un altro termine.';
        status.classList.add('servizi-search__status--empty');
      } else {
        status.textContent = visible === 1
          ? '1 servizio trovato'
          : visible + ' servizi trovati';
        status.classList.remove('servizi-search__status--empty');
      }
    }

    input.addEventListener('input', filter);
    if (clearBtn) {
      clearBtn.addEventListener('click', function () {
        input.value = '';
        input.focus();
        filter();
      });
    }
    filter();
  })();

  // Cookie banner: show if consent not yet given
  (function () {
    var COOKIE_CONSENT_KEY = 'centrosaluteroma_cookie_consent';
    var banner = document.getElementById('cookie-banner');
    var acceptBtn = document.getElementById('cookie-accept');

    function hasConsent() {
      try {
        return localStorage.getItem(COOKIE_CONSENT_KEY) === 'true';
      } catch (e) {
        return false;
      }
    }

    function setConsent() {
      try {
        localStorage.setItem(COOKIE_CONSENT_KEY, 'true');
      } catch (e) {}
      if (banner) banner.hidden = true;
    }

    if (banner && !hasConsent()) {
      banner.hidden = false;
    }
    if (acceptBtn) {
      acceptBtn.addEventListener('click', setConsent);
    }
  })();
})();

/* Video: il lettore YouTube si carica solo al clic; senza JS il link apre YouTube */
(function () {
  document.querySelectorAll('[data-youtube]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      if (e.ctrlKey || e.metaKey || e.shiftKey) return;
      e.preventDefault();
      var frame = document.createElement('iframe');
      frame.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(link.dataset.youtube) + '?autoplay=1&rel=0';
      frame.title = link.dataset.title;
      frame.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
      frame.allowFullscreen = true;
      frame.referrerPolicy = 'strict-origin-when-cross-origin';
      link.replaceWith(frame);
      frame.focus();
    });
  });
})();

/* Comparsa durante lo scorrimento: nasconde solo ciò che è ancora sotto la schermata */
(function () {
  if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var blocks = document.querySelectorAll([
    '.section__title', '.section__intro', '.section__cta', '.prose > p', '.direttore',
    '.card', '.event-card', '.orari-block', '.dove-siamo__info', '.dove-siamo__mappa',
    '.contatti-info', '.contatti-grid .form', '.cta',
    '.branche-page__intro', '.branche-card', '.branche-list__item',
    '.branca-doctor', '.branca-methods li', '.branca-equipment li', '.branca-media__item',
    '.gc-h2', '.gc-story__text p', '.gc-path li', '.gc-fields > div', '.gc-videos__group', '.gc-video'
  ].join(','));

  var observer = new IntersectionObserver(function (entries) {
    var step = 0;
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      var el = entry.target;
      observer.unobserve(el);
      el.style.setProperty('--ritardo', Math.min(step++, 6) * 80 + 'ms');
      el.classList.add('si-mostra');
      el.classList.remove('da-mostrare');
      // A fine animazione l'elemento torna com'era, così gli effetti al passaggio del mouse funzionano
      setTimeout(function () {
        el.classList.remove('si-mostra');
        el.style.removeProperty('--ritardo');
      }, 2600);
    });
  }, { rootMargin: '0px 0px -8% 0px' });

  var below = Array.prototype.filter.call(blocks, function (el) {
    return el.getBoundingClientRect().top > window.innerHeight;
  });
  below.forEach(function (el) {
    el.classList.add('da-mostrare');
    observer.observe(el);
  });
})();

/* Home: evidenzia nel menu la sezione che si sta leggendo */
(function () {
  if (!('IntersectionObserver' in window)) return;
  var links = {};
  document.querySelectorAll('.nav a[href^="#"]').forEach(function (link) {
    links[link.getAttribute('href').slice(1)] = link;
  });
  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      links[entry.target.id].classList.toggle('is-current', entry.isIntersecting);
    });
  }, { rootMargin: '-45% 0px -55% 0px' });
  Object.keys(links).forEach(function (id) {
    var section = document.getElementById(id);
    if (section) observer.observe(section);
  });
})();
