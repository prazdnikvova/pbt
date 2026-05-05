<?php get_header(); ?>

<main class="error-404-page" id="main-content">
  <section class="error-404-page__section" aria-labelledby="error-404-title">
    <div class="container">
      <div class="error-404-page__inner">
        <p class="error-404-page__code" aria-hidden="true">404</p>

        <h1 id="error-404-title" class="error-404-page__title">
          Сторінку не знайдено
        </h1>

        <p class="error-404-page__text">
          Схоже, такої сторінки не існує або її було переміщено. Перейдіть на
          головну сторінку або поверніться назад.
        </p>

        <div class="error-404-page__actions">
          <a class="error-404-page__button error-404-page__button--primary" href="<?php echo esc_url(home_url('/')); ?>">
            На головну
          </a>

          <button
            class="error-404-page__button error-404-page__button--secondary"
            type="button"
            onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href='<?php echo esc_url(home_url('/')); ?>'; }"
          >
            Повернутися назад
          </button>
        </div>

      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
