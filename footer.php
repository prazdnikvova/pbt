</main>


<footer id="footer" class="site-footer" role="contentinfo">




    <div class="container">
      <div class="site-footer__top">
        <div class="site-footer__brand">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-footer__logo" aria-label="Pro Business Technologies">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/logo-f.png' ) ); ?>" alt="Pro Business Technologies" loading="lazy">
          </a>

          <p class="site-footer__about">
            <?php esc_html_e( 'Українська B2B-компанія. Обладнання, платформа та експертна підтримка для керованої автоматизації бізнес-процесів', 'pbt' ); ?>
          </p>
        </div>

        <div class="footer-menu">
          <button class="footer-menu__toggle" type="button" aria-expanded="false">
            <span><?php esc_html_e( 'Компанія', 'pbt' ); ?></span>
            <span class="footer-menu__arrow">
              <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
          </button>

          <div class="footer-menu__body">
            <ul class="footer-menu__list">
              <li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'Про компанію', 'pbt' ); ?></a></li>
              <li><a href="<?php echo esc_url( home_url( '/contacts/' ) ); ?>"><?php esc_html_e( 'Контакти', 'pbt' ); ?></a></li>
              <li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Каталог', 'pbt' ); ?></a></li>
              <li><a href="<?php echo esc_url( home_url( '/pro-platformu/' ) ); ?>"><?php esc_html_e( 'Платформа', 'pbt' ); ?></a></li>
              <li><a href="<?php echo esc_url( home_url( '/paketni-rishennya/' ) ); ?>"><?php esc_html_e( 'Пакетні рішення', 'pbt' ); ?></a></li>
              <li><a href="<?php echo esc_url( home_url( '/partneram/' ) ); ?>"><?php esc_html_e( "Дистриб'юторам", 'pbt' ); ?></a></li>
            </ul>
          </div>
        </div>

        <div class="footer-menu">
          <button class="footer-menu__toggle" type="button" aria-expanded="false">
            <span><?php esc_html_e( 'Дозуючі системи', 'pbt' ); ?></span>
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
          <div class="footer-title"><?php esc_html_e( 'Контактні дані', 'pbt' ); ?></div>

          <ul class="footer-contact-list">
            <li>
              <span class="footer-contact-list__icon">
                <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/tdesign_location-filled.png' ) ); ?>" alt="" aria-hidden="true" loading="lazy">
              </span>
              <span><?php esc_html_e( 'м. Київ, вул. Олекси Тихого, 94', 'pbt' ); ?></span>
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
          <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Політика Конфіденційності', 'pbt' ); ?></a>
          <a href="<?php echo esc_url( home_url( '/umovy-korystuvannya-sajtom/' ) ); ?>"><?php esc_html_e( 'Правила користування', 'pbt' ); ?></a>
        </div>
      </div>
    </div>



</footer>


<div class="contact-popup" id="contactPopup" aria-hidden="true">
  <div class="contact-popup__overlay"></div>

  <div class="contact-popup__dialog" role="dialog" aria-modal="true" aria-labelledby="contactPopupTitle">
    <button class="contact-popup__close" type="button" aria-label="<?php esc_attr_e( 'Закрити', 'pbt' ); ?>">
      <span><?php esc_html_e( 'Закрити', 'pbt' ); ?></span>
      <span class="contact-popup__close-icon">×</span>
    </button>

    <div class="contact-popup__content">
      <div class="contact-popup__title" id="contactPopupTitle">
        <?php esc_html_e( 'Форма зворотнього зв’язку', 'pbt' ); ?>
      </div>

      <p class="contact-popup__subtitle">
        <?php esc_html_e( 'Заповність форму і ми зв’яжимося з вами найближчим часом:', 'pbt' ); ?>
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
