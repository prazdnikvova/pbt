</main>


<footer id="footer" class="site-footer" role="contentinfo">




    <div class="container">
      <div class="site-footer__top">
        <div class="site-footer__brand">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-footer__logo" aria-label="Pro Business Technologies">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/logo-f.png' ) ); ?>" alt="Pro Business Technologies" loading="lazy">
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
              <li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">Про компанію</a></li>
              <li><a href="<?php echo esc_url( home_url( '/contacts/' ) ); ?>">Контакти</a></li>
              <li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Каталог</a></li>
              <li><a href="<?php echo esc_url( home_url( '/pro-platformu/' ) ); ?>">Платформа</a></li>
              <li><a href="<?php echo esc_url( home_url( '/paketni-rishennya/' ) ); ?>">Пакетні рішення</a></li>
              <li><a href="<?php echo esc_url( home_url( '/partneram/' ) ); ?>">Дистриб'юторам</a></li>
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
              <li><a href="<?php echo esc_url( home_url( '/products/gogo-laundry-dosing-system/' ) ); ?>">GOGO Laundry</a></li>
              <li><a href="<?php echo esc_url( home_url( '/products/mini-multysystem/' ) ); ?>">Mini MultySystem (MMS)</a></li>
              <li><a href="<?php echo esc_url( home_url( '/products/multi-system-ms/' ) ); ?>">Multi System (MS )</a></li>
              <li><a href="<?php echo esc_url( home_url( '/products/ctds-industrial-dosing-system/' ) ); ?>">Dosyng system (CTDS)</a></li>
              <li><a href="<?php echo esc_url( home_url( '/products/multi-channel-system/' ) ); ?>">Multi Channel System</a></li>
              <li><a href="<?php echo esc_url( home_url( '/products/tunnel-dosing-system/' ) ); ?>">Tunel Dosing System</a></li>
            </ul>
          </div>
        </div>

        <div class="footer-contacts">
          <div class="footer-title">Контактні дані</div>

          <ul class="footer-contact-list">
            <li>
              <span class="footer-contact-list__icon">
                <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/tdesign_location-filled.png' ) ); ?>" alt="" aria-hidden="true" loading="lazy">
              </span>
              <span>м. Київ, вул. Олекси Тихого, 94</span>
            </li>

            <li>
              <span class="footer-contact-list__icon">
                <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/fluent_phone-16-filled.png' ) ); ?>" alt="" aria-hidden="true" loading="lazy">
              </span>
              <a href="tel:+380504110404">+38 (050) 411-0404</a>
            </li>

            <li>
              <span class="footer-contact-list__icon">
                <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/ic_round-mail.png' ) ); ?>" alt="" aria-hidden="true" loading="lazy">
              </span>
              <a href="mailto:info@pbt.com.ua">info@pbt.com.ua</a>
            </li>
          </ul>

          <div class="footer-socials">
            <a href="#" aria-label="Telegram">
              <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/ic_baseline-telegram-w.png' ) ); ?>" alt="" aria-hidden="true" loading="lazy">
            </a>
          </div>
        </div>




      </div>

      <div class="site-footer__bottom">
        <div class="site-footer__copyright">
          © Pro Business Technologies 2026
        </div>

        <div class="site-footer__bottom-links">
          <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Політика Конфіденційності</a>
          <a href="<?php echo esc_url( home_url( '/umovy-korystuvannya-sajtom/' ) ); ?>">Правила користування</a>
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

</body>
</html>
