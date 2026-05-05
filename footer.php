</main>


<footer id="footer" class="site-footer" role="contentinfo">




    <div class="container">
      <div class="site-footer__top">
        <div class="site-footer__brand">
          <a href="https://pbt.com.ua/" class="site-footer__logo" aria-label="Pro Business Technologies">
            <img src="https://pbt.com.ua/wp-content/uploads/2026/03/logo-f.png" alt="Pro Business Technologies">
          </a>

          <p class="site-footer__about">
            Українська B2B-компанія. Обладнання, платформа та експертна підтримка
            для керованої автоматизації бізнес-процесів
          </p>
        </div>

        <div class="footer-menu">
          <button class="footer-menu__toggle" type="button" aria-expanded="false">
            <span>Компанія</span>
            <span class="footer-menu__arrow">
              <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
          </button>

          <div class="footer-menu__body">
            <ul class="footer-menu__list">
              <li><a href="https://pbt.com.ua/about-us/">Про компанію</a></li>
              <li><a href="https://pbt.com.ua/contacts/">Контакти</a></li>
              <li><a href="https://pbt.com.ua/products/">Каталог</a></li>
              <li><a href="https://pbt.com.ua/pro-platformu/">Платформа</a></li>
              <li><a href="https://pbt.com.ua/paketni-rishennya/">Пакетні рішення</a></li>
            </ul>
          </div>
        </div>

        <div class="footer-menu">
          <button class="footer-menu__toggle" type="button" aria-expanded="false">
            <span>Дозуючі системи</span>
            <span class="footer-menu__arrow">
              <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
          </button>

          <div class="footer-menu__body">
            <ul class="footer-menu__list">
              <li><a href="https://pbt.com.ua/products/gogo-laundry-dosing-system/">GOGO Laundry</a></li>
              <li><a href="https://pbt.com.ua/products/mini-multysystem/">Mini MultySystem (MMS)</a></li>
              <li><a href="https://pbt.com.ua/products/multi-system-ms/">Multi System (MS )</a></li>
              <li><a href="https://pbt.com.ua/products/ctds-industrial-dosing-system/">Dosyng system (CTDS)</a></li>
              <li><a href="https://pbt.com.ua/products/multi-channel-system/">Multi Channel System</a></li>
              <li><a href="https://pbt.com.ua/products/tunnel-dosing-system/">Tunel Dosing System</a></li>
            </ul>
          </div>
        </div>

        <div class="footer-contacts">
          <div class="footer-title">Контактні дані</div>

          <ul class="footer-contact-list">
            <li>
              <span class="footer-contact-list__icon">
                <img src="https://pbt.com.ua/wp-content/uploads/2026/03/tdesign_location-filled.png" alt="" aria-hidden="true">
              </span>
              <span>м. Київ, вул. Олекси Тихого, 94</span>
            </li>

            <li>
              <span class="footer-contact-list__icon">
                <img src="https://pbt.com.ua/wp-content/uploads/2026/03/fluent_phone-16-filled.png" alt="" aria-hidden="true">
              </span>
              <a href="tel:+380504110404">+38 (050) 411-0404</a>
            </li>

            <li>
              <span class="footer-contact-list__icon">
                <img src="https://pbt.com.ua/wp-content/uploads/2026/03/ic_round-mail.png" alt="" aria-hidden="true">
              </span>
              <a href="mailto:info@pbt.com.ua">info@pbt.com.ua</a>
            </li>
          </ul>

          <div class="footer-socials">
            <a href="#" aria-label="Telegram">
              <img src="https://pbt.com.ua/wp-content/uploads/2026/03/ic_baseline-telegram-w.png" alt="" aria-hidden="true">
            </a>
          </div>
        </div>





      </div>

      <div class="site-footer__bottom">
        <div class="site-footer__copyright">
          © Pro Business Technologies 2026
        </div>

        <div class="site-footer__bottom-links">
          <a href="https://pbt.com.ua/privacy-policy/">Політика Конфіденційності</a>
          <a href="https://pbt.com.ua/umovy-korystuvannya-sajtom/">Правила користування</a>
        </div>
      </div>
    </div>



</footer>


<div class="contact-popup" id="contactPopup" aria-hidden="true">
  <div class="contact-popup__overlay"></div>

  <div class="contact-popup__dialog" role="dialog" aria-modal="true" aria-labelledby="contactPopupTitle">
    <button class="contact-popup__close" type="button" aria-label="Закрити">
      <span>Закрити</span>
      <span class="contact-popup__close-icon">×</span>
    </button>

    <div class="contact-popup__content">
      <div class="contact-popup__title" id="contactPopupTitle">
        Форма зворотнього зв’язку
      </div>

      <p class="contact-popup__subtitle">
        Заповність форму і ми зв’яжимося з вами найближчим часом:
      </p>

      <div class="contact-popup__form">
        <?php echo do_shortcode('[contact-form-7 id="e1594fb" title="Вспливаюча форма"]'); ?>
      </div>
    </div>
  </div>
</div>

<?php wp_footer(); ?>

<script>
jQuery(function ($) {
  const $burger = $('#burger-btn');
  const $menu = $('#mobile-menu');
  const $header = $('#site-header');
  const mobileBreakpoint = 991;

  function openMenu() {
    $burger
      .attr('aria-expanded', 'true')
      .attr('aria-label', 'Закрити меню')
      .addClass('is-active');

    $menu
      .stop(true, true)
      .slideDown(250)
      .addClass('is-open');

    $('body').addClass('menu-open');
  }

  function closeMenu() {
    $burger
      .attr('aria-expanded', 'false')
      .attr('aria-label', 'Відкрити меню')
      .removeClass('is-active');

    $menu
      .stop(true, true)
      .slideUp(250, function () {
        $menu.removeClass('is-open');
      });

    $('body').removeClass('menu-open');
  }

  function toggleMenu() {
    if ($menu.hasClass('is-open')) {
      closeMenu();
    } else {
      openMenu();
    }
  }

  $burger.on('click', function () {
    toggleMenu();
  });

  $menu.find('a').on('click', function () {
    closeMenu();
  });

  $(document).on('click', function (e) {
    if (
      $menu.hasClass('is-open') &&
      !$(e.target).closest('#burger-btn, #mobile-menu').length
    ) {
      closeMenu();
    }
  });

  $(window).on('resize', function () {
    if ($(window).width() > mobileBreakpoint) {
      closeMenu();
    }
  });

  $(window).on('scroll', function () {
    if ($(window).scrollTop() > 10) {
      $header.addClass('is-scrolled');
    } else {
      $header.removeClass('is-scrolled');
    }
  });

  // Плавний скрол до якорів з відступом 200px
  $('a[href*="#"]').on('click', function (e) {
    const href = $(this).attr('href');

    if (!href || href === '#') return;

    const url = new URL(this.href, window.location.origin);
    const isSamePage =
      url.pathname === window.location.pathname &&
      url.hostname === window.location.hostname;

    if (!isSamePage || !url.hash) return;

    const targetId = decodeURIComponent(url.hash.substring(1));
    const targetEl = document.getElementById(targetId);

    if (!targetEl) return;

    e.preventDefault();

    const offset = 130;
    const targetTop = Math.max(0, $(targetEl).offset().top - offset);

    closeMenu();

    $('html, body').stop().animate(
      {
        scrollTop: targetTop
      },
      500
    );

    history.replaceState(null, null, url.hash);
  });
});
</script>

<script>
  jQuery(document).ready(function($) {
    $('.faq-item__head').on('click', function () {
      const $item = $(this).closest('.faq-item');
      const $body = $item.find('.faq-item__body');

      if ($item.hasClass('is-open')) {
        $item.removeClass('is-open');
        $body.slideUp(200);
        $item.find('.faq-item__icon').text('+');
      } else {
        $('.faq-item').removeClass('is-open');
        $('.faq-item__body').slideUp(200);
        $('.faq-item__icon').text('+');

        $item.addClass('is-open');
        $body.slideDown(200);
        $item.find('.faq-item__icon').text('×');
      }
    });
  });
</script>

<script>
  jQuery(document).ready(function($) {
    function setFooterAccordionState() {
      if ($(window).width() <= 767) {
        $('.footer-menu').each(function () {
          const $menu = $(this);
          const $body = $menu.find('.footer-menu__body');
          const $toggle = $menu.find('.footer-menu__toggle');

          if ($menu.hasClass('is-open')) {
            $body.show();
            $toggle.attr('aria-expanded', 'true');
          } else {
            $body.hide();
            $toggle.attr('aria-expanded', 'false');
          }
        });
      } else {
        $('.footer-menu').each(function () {
          const $menu = $(this);
          const $body = $menu.find('.footer-menu__body');
          const $toggle = $menu.find('.footer-menu__toggle');

          $menu.addClass('is-open');
          $body.show();
          $toggle.attr('aria-expanded', 'true');
        });
      }
    }

    $('.footer-menu').removeClass('is-open');
    setFooterAccordionState();

    $('.footer-menu__toggle').on('click', function () {
      if ($(window).width() > 767) return;

      const $menu = $(this).closest('.footer-menu');
      const $body = $menu.find('.footer-menu__body');

      $menu.toggleClass('is-open');
      $body.stop(true, true).slideToggle(200);

      const expanded = $menu.hasClass('is-open');
      $(this).attr('aria-expanded', expanded ? 'true' : 'false');
    });

    let footerResizeTimer;

    $(window).on('resize', function () {
      clearTimeout(footerResizeTimer);

      footerResizeTimer = setTimeout(function () {
        setFooterAccordionState();
      }, 100);
    });
  });
</script>

<script>
jQuery(function ($) {
  $('.text-info-block').each(function () {
    const $block = $(this);
    const $content = $block.find('.text-info-block__content');
    const $text = $block.find('.text-info-block__text');
    const $btn = $block.find('.text-info-block__btn');

    function getCollapsedHeight() {
      const lineHeight = parseFloat($text.css('line-height')) || 27;
      const lines = window.innerWidth <= 767 ? 4 : 3;
      return Math.round(lineHeight * lines);
    }

    function setInitialState() {
      const collapsedHeight = getCollapsedHeight();
      const fullHeight = $text.prop('scrollHeight');

      if (fullHeight <= collapsedHeight + 4) {
        $text.css('max-height', 'none');
        $btn.hide();
        $content.removeClass('is-collapsed is-open');
        return;
      }

      $content.addClass('is-collapsed').removeClass('is-open');
      $text.css('max-height', collapsedHeight);
      $btn.text('Читати більше').show();
    }

    setInitialState();

    $btn.on('click', function (e) {
      e.preventDefault();

      const collapsedHeight = getCollapsedHeight();
      const fullHeight = $text.prop('scrollHeight');

      if ($content.hasClass('is-open')) {
        $content.removeClass('is-open').addClass('is-collapsed');
        $text.stop().animate(
          { maxHeight: collapsedHeight },
          300
        );
        $btn.text('Читати більше');
      } else {
        $content.removeClass('is-collapsed').addClass('is-open');
        $text.stop().animate(
          { maxHeight: fullHeight },
          300
        );
        $btn.text('Приховати');
      }
    });

    $(window).on('resize', function () {
      const collapsedHeight = getCollapsedHeight();
      const fullHeight = $text.prop('scrollHeight');

      if ($content.hasClass('is-open')) {
        $text.css('max-height', fullHeight);
      } else if ($btn.is(':visible')) {
        $text.css('max-height', collapsedHeight);
      }
    });
  });
});
</script>

<script>
  jQuery(function ($) {

    const $popup = $('#contactPopup');
    const $dialog = $popup.find('.contact-popup__dialog');

    function openPopup() {
      $popup.addClass('is-active').attr('aria-hidden', 'false');
      $('body').css('overflow', 'hidden');
    }

    function closePopup() {
      $popup.removeClass('is-active').attr('aria-hidden', 'true');
      $('body').css('overflow', '');
    }

    $(document).on('click', '.popup-form-open', function (e) {
      e.preventDefault();
      openPopup();
    });

    /* Закриття по кнопці */
    $(document).on('click', '.contact-popup__close', function (e) {
      e.preventDefault();
      closePopup();
    });

    /* Закриття по кліку на фон */
    $(document).on('click', '.contact-popup__overlay', function () {
      closePopup();
    });

    /* Закриття по кліку поза вікном */
    $(document).on('mousedown', function (e) {
      if (!$popup.hasClass('is-active')) return;

      if (!$(e.target).closest('.contact-popup__dialog').length && !$(e.target).closest('.poap.form.open, .popup-form-open').length) {
        closePopup();
      }
    });

    /* Esc */
    $(document).on('keydown', function (e) {
      if (e.key === 'Escape' && $popup.hasClass('is-active')) {
        closePopup();
      }
    });

    /* Автозакриття після успішної відправки CF7 */
    document.addEventListener('wpcf7mailsent', function (event) {
      if ($popup.hasClass('is-active')) {
        setTimeout(function () {
          closePopup();
        }, 1200);
      }
    }, false);
  });
</script>

</body>
</html>
