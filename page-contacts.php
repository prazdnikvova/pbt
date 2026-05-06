<?php
/*
Template Name: Contacts Page
*/
?>

<?php get_header(); ?>

<section class="contacts-page-block">
  <div class="container">
    <div class="contacts-page-block__inner">
      <div class="contacts-page-block__info">
        <h1 class="contacts-page-block__title">Наші контакти</h1>

        <p class="contacts-page-block__text">
          Ми відкриті до співпраці та завжди на зв’язку з нашими клієнтами й
          партнерами. Звертайтесь до нас, якщо вам потрібна консультація, підбір
          рішення або детальніша інформація про впровадження та можливості
          платформи. Наша команда допоможе зорієнтуватися в рішеннях, відповість
          на запитання та підкаже оптимальний сценарій для вашого бізнесу.
        </p>

        <ul class="contacts-page-block__list">
          <li class="contacts-page-block__item">
            <span class="contacts-page-block__icon">
              <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/tdesign_location-filled.png' ) ); ?>" alt="" aria-hidden="true" loading="lazy">
            </span>
            <span>м. Київ, вул. Олекси Тихого, 94</span>
          </li>

          <li class="contacts-page-block__item">
            <span class="contacts-page-block__icon">
              <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/fluent_phone-16-filled.png' ) ); ?>" alt="" aria-hidden="true" loading="lazy">
            </span>
            <a href="tel:+380504110404">+38 (050) 411-0404</a>
          </li>

          <li class="contacts-page-block__item">
            <span class="contacts-page-block__icon">
              <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/ic_round-mail.png' ) ); ?>" alt="" aria-hidden="true" loading="lazy">
            </span>
            <a href="mailto:info@pbt.com.ua">info@pbt.com.ua</a>
          </li>
        </ul>
      </div>

      <div class="contacts-page-block__form-box">
        <h2 class="contacts-page-block__form-title">Форма зворотного зв’язку</h2>

        <p class="contacts-page-block__form-subtitle">
          Заповність форму і ми зв’яжимось з вами найближчим часом
        </p>

        <?php echo do_shortcode('[contact-form-7 id="b149f15" title="Контакти"]'); ?>
      </div>
    </div>
  </div>
</section>

<section class="contacts-map">
  <div class="container">
    <div class="contacts-map__frame">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2540.4183471375513!2d30.419695176829247!3d50.451933987256496!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40d4cc4082827d07%3A0x8d1bd63cdba62268!2z0LLRg9C70LjRhtGPINCe0LvQtdC60YHQuCDQotC40YXQvtCz0L4sIDk0LCDQmtC40ZfQsiwg0KPQutGA0LDRl9C90LAsIDAyMDAw!5e0!3m2!1suk!2sde!4v1773184174347!5m2!1suk!2sde"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        title="Карта розташування Pro Business Technologies">
      </iframe>
    </div>
  </div>
</section>

<section class="dealer-cta">
  <div class="container">
    <div class="dealer-cta__box">
      <div class="dealer-cta__content">
        <h2 class="dealer-cta__title">
          Приєднуйся до нашої<br>
          партнерської мережі
        </h2>

        <p class="dealer-cta__text">
            Ми допоможемо підібрати оптимальну конфігурацію обладнання та платформи, впровадити рішення під ваші задачі й забезпечити стабільний результат.
        </p>

        <div class="dealer-cta__actions">
          <a href="#" class="dealer-cta__btn dealer-cta__btn--primary popup-form-open">
            Дізнатись більше
          </a>

          <a href="#" class="dealer-cta__btn dealer-cta__btn--secondary popup-form-open">
            Стати партнером
          </a>
        </div>
      </div>
    </div>
  </div>
</section>


<?php get_footer(); ?>
