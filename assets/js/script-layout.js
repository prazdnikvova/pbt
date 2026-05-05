/**
 * Глобальний layout-скрипт: мобільне меню, стан хедера, плавний скрол до якорів,
 * акордеон футера, текстовий блок «читати більше», попап консультації.
 * Vanilla-порт колишніх інлайн-скриптів із footer.php (без jQuery).
 */
(function () {
  'use strict';

  /* --- Слайд-хелпери (заміна jQuery slideDown/slideUp/slideToggle) --- */

  function clearSlideProps(el) {
    ['height', 'overflow', 'transition'].forEach(function (prop) {
      el.style.removeProperty(prop);
    });
  }

  function slideDown(el, duration, done) {
    window.clearTimeout(el._pbtSlideTimer);
    el.style.removeProperty('display');
    var display = window.getComputedStyle(el).display;
    if (display === 'none') display = 'block';
    el.style.display = display;
    var target = el.scrollHeight;
    el.style.overflow = 'hidden';
    el.style.height = '0px';
    void el.offsetHeight; // reflow
    el.style.transition = 'height ' + duration + 'ms ease';
    el.style.height = target + 'px';
    el._pbtSlideTimer = window.setTimeout(function () {
      clearSlideProps(el);
      if (done) done();
    }, duration);
  }

  function slideUp(el, duration, done) {
    window.clearTimeout(el._pbtSlideTimer);
    el.style.overflow = 'hidden';
    el.style.height = el.scrollHeight + 'px';
    void el.offsetHeight; // reflow
    el.style.transition = 'height ' + duration + 'ms ease';
    el.style.height = '0px';
    el._pbtSlideTimer = window.setTimeout(function () {
      el.style.display = 'none';
      clearSlideProps(el);
      if (done) done();
    }, duration);
  }

  function slideToggle(el, duration, done) {
    if (window.getComputedStyle(el).display === 'none') {
      slideDown(el, duration, done);
    } else {
      slideUp(el, duration, done);
    }
  }

  // Спільні хелпери для інших скриптів теми (script-faq.js тощо)
  window.pbtSlide = { down: slideDown, up: slideUp, toggle: slideToggle };

  /* --- Мобільне меню, хедер, якорі --- */

  function initMenu() {
    var burger = document.getElementById('burger-btn');
    var menu = document.getElementById('mobile-menu');
    var header = document.getElementById('site-header');
    var MOBILE_BREAKPOINT = 991;

    if (!burger || !menu) return;

    function isOpen() {
      return menu.classList.contains('is-open');
    }

    function openMenu() {
      burger.setAttribute('aria-expanded', 'true');
      burger.setAttribute('aria-label', 'Закрити меню');
      burger.classList.add('is-active');
      menu.classList.add('is-open');
      slideDown(menu, 250);
      document.body.classList.add('menu-open');
    }

    function closeMenu() {
      burger.setAttribute('aria-expanded', 'false');
      burger.setAttribute('aria-label', 'Відкрити меню');
      burger.classList.remove('is-active');
      slideUp(menu, 250, function () {
        menu.classList.remove('is-open');
      });
      document.body.classList.remove('menu-open');
    }

    burger.addEventListener('click', function () {
      if (isOpen()) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    menu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', closeMenu);
    });

    document.addEventListener('click', function (e) {
      if (isOpen() && !e.target.closest('#burger-btn, #mobile-menu')) {
        closeMenu();
      }
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth > MOBILE_BREAKPOINT && isOpen()) {
        closeMenu();
      }
    });

    if (header) {
      window.addEventListener('scroll', function () {
        header.classList.toggle('is-scrolled', window.scrollY > 10);
      }, { passive: true });
    }

    // Плавний скрол до якорів з відступом під фіксований хедер
    document.addEventListener('click', function (e) {
      var link = e.target.closest('a[href*="#"]');

      if (!link) return;

      var href = link.getAttribute('href');

      if (!href || href === '#') return;

      var url = new URL(link.href, window.location.origin);
      var isSamePage =
        url.pathname === window.location.pathname &&
        url.hostname === window.location.hostname;

      if (!isSamePage || !url.hash) return;

      var targetId = decodeURIComponent(url.hash.substring(1));
      var targetEl = document.getElementById(targetId);

      if (!targetEl) return;

      e.preventDefault();

      var offset = 130;
      var targetTop = Math.max(
        0,
        targetEl.getBoundingClientRect().top + window.scrollY - offset
      );

      if (isOpen()) closeMenu();

      window.scrollTo({ top: targetTop, behavior: 'smooth' });
      history.replaceState(null, '', url.hash);
    });
  }

  /* --- Акордеон меню футера (мобільний) --- */

  function initFooterAccordion() {
    var menus = document.querySelectorAll('.footer-menu');

    if (!menus.length) return;

    var FOOTER_BREAKPOINT = 767;

    function setState() {
      var isMobile = window.innerWidth <= FOOTER_BREAKPOINT;

      menus.forEach(function (menuEl) {
        var body = menuEl.querySelector('.footer-menu__body');
        var toggle = menuEl.querySelector('.footer-menu__toggle');

        if (!body || !toggle) return;

        if (isMobile) {
          var open = menuEl.classList.contains('is-open');
          body.style.display = open ? 'block' : 'none';
          toggle.setAttribute('aria-expanded', String(open));
        } else {
          menuEl.classList.add('is-open');
          body.style.display = 'block';
          toggle.setAttribute('aria-expanded', 'true');
        }
      });
    }

    menus.forEach(function (menuEl) {
      menuEl.classList.remove('is-open');
    });
    setState();

    menus.forEach(function (menuEl) {
      var toggle = menuEl.querySelector('.footer-menu__toggle');
      var body = menuEl.querySelector('.footer-menu__body');

      if (!toggle || !body) return;

      toggle.addEventListener('click', function () {
        if (window.innerWidth > FOOTER_BREAKPOINT) return;

        menuEl.classList.toggle('is-open');
        slideToggle(body, 200);
        toggle.setAttribute(
          'aria-expanded',
          menuEl.classList.contains('is-open') ? 'true' : 'false'
        );
      });
    });

    var resizeTimer;

    window.addEventListener('resize', function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(setState, 100);
    });
  }

  /* --- Текстовий блок з обмеженням висоти («Читати більше» / «Приховати») --- */

  function initTextInfoBlocks() {
    document.querySelectorAll('.text-info-block').forEach(function (block) {
      var content = block.querySelector('.text-info-block__content');
      var text = block.querySelector('.text-info-block__text');
      var btn = block.querySelector('.text-info-block__btn');

      if (!content || !text || !btn) return;

      function getCollapsedHeight() {
        var lineHeight = parseFloat(window.getComputedStyle(text).lineHeight) || 27;
        var lines = window.innerWidth <= 767 ? 4 : 3;
        return Math.round(lineHeight * lines);
      }

      function setInitialState() {
        var collapsedHeight = getCollapsedHeight();
        var fullHeight = text.scrollHeight;

        if (fullHeight <= collapsedHeight + 4) {
          text.style.maxHeight = 'none';
          btn.style.display = 'none';
          content.classList.remove('is-collapsed', 'is-open');
          return;
        }

        content.classList.add('is-collapsed');
        content.classList.remove('is-open');
        text.style.transition = 'max-height 300ms ease';
        text.style.maxHeight = collapsedHeight + 'px';
        btn.textContent = 'Читати більше';
        btn.style.display = '';
      }

      setInitialState();

      btn.addEventListener('click', function (e) {
        e.preventDefault();

        var collapsedHeight = getCollapsedHeight();
        var fullHeight = text.scrollHeight;

        if (content.classList.contains('is-open')) {
          content.classList.remove('is-open');
          content.classList.add('is-collapsed');
          text.style.maxHeight = collapsedHeight + 'px';
          btn.textContent = 'Читати більше';
        } else {
          content.classList.remove('is-collapsed');
          content.classList.add('is-open');
          text.style.maxHeight = fullHeight + 'px';
          btn.textContent = 'Приховати';
        }
      });

      window.addEventListener('resize', function () {
        var collapsedHeight = getCollapsedHeight();
        var fullHeight = text.scrollHeight;

        if (content.classList.contains('is-open')) {
          text.style.maxHeight = fullHeight + 'px';
        } else if (btn.style.display !== 'none') {
          text.style.maxHeight = collapsedHeight + 'px';
        }
      });
    });
  }

  /* --- Попап консультації --- */

  function initContactPopup() {
    var popup = document.getElementById('contactPopup');

    if (!popup) return;

    function openPopup() {
      popup.classList.add('is-active');
      popup.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    }

    function closePopup() {
      popup.classList.remove('is-active');
      popup.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }

    document.addEventListener('click', function (e) {
      if (e.target.closest('.popup-form-open')) {
        e.preventDefault();
        openPopup();
        return;
      }

      if (e.target.closest('.contact-popup__close')) {
        e.preventDefault();
        closePopup();
        return;
      }

      if (e.target.closest('.contact-popup__overlay')) {
        closePopup();
      }
    });

    document.addEventListener('mousedown', function (e) {
      if (!popup.classList.contains('is-active')) return;

      if (
        !e.target.closest('.contact-popup__dialog') &&
        !e.target.closest('.popup-form-open')
      ) {
        closePopup();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && popup.classList.contains('is-active')) {
        closePopup();
      }
    });

    // Автозакриття після успішної відправки CF7
    document.addEventListener('wpcf7mailsent', function () {
      if (popup.classList.contains('is-active')) {
        setTimeout(closePopup, 1200);
      }
    }, false);
  }

  document.addEventListener('DOMContentLoaded', function () {
    initMenu();
    initFooterAccordion();
    initTextInfoBlocks();
    initContactPopup();
  });
})();
