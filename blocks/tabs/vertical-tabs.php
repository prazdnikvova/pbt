<section class="ecosystem-tabs" aria-labelledby="ecosystem-tabs-title">
  <div class="container">
    <header class="ecosystem-tabs__header">
      <h2 id="ecosystem-tabs-title" class="ecosystem-tabs__title">
        <?php esc_html_e( 'Наша екосистема', 'pbt' ); ?>      </h2>

      <p class="ecosystem-tabs__intro">
        <?php esc_html_e( 'PBT будує цілісну екосистему рішень для автоматизації та контролю сервісних процесів.', 'pbt' ); ?>        <?php esc_html_e( 'Ми поєднуємо обладнання, програмну платформу та експертний супровід, щоб клієнт', 'pbt' ); ?>        <?php esc_html_e( 'отримував стабільний результат, а не набір окремих компонентів.', 'pbt' ); ?>      </p>
    </header>

    <div class="ecosystem-tabs__items js-ecosystem-tabs">
      <article class="ecosystem-item is-active">
        <button
          class="ecosystem-tab"
          type="button"
          aria-expanded="true"
          aria-controls="ecosystem-panel-1"
        >
          <span class="ecosystem-tab__number">01</span>
          <span class="ecosystem-tab__title"><?php esc_html_e( 'Системи і обладнання', 'pbt' ); ?></span>
        </button>

        <div class="ecosystem-panel" id="ecosystem-panel-1" aria-hidden="false">
          <div class="ecosystem-panel__content">
            <span class="ecosystem-panel__number">01</span>

            <h3 class="ecosystem-panel__title">
              <?php esc_html_e( 'Системи і обладнання', 'pbt' ); ?>            </h3>

            <p class="ecosystem-panel__text">
              <?php esc_html_e( 'Ми постачаємо професійні дозуючі системи, контролери та сенсори,', 'pbt' ); ?>              <?php esc_html_e( 'розроблені для безперервної роботи в умовах високого навантаження.', 'pbt' ); ?>              <?php esc_html_e( 'Обладнання забезпечує точне дозування хімії, стабільну якість', 'pbt' ); ?>              <?php esc_html_e( 'процесів і готовність до підключення до платформи CM2W.', 'pbt' ); ?>            </p>

            <a class="ecosystem-panel__button" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">
              <?php esc_html_e( 'Дивитись каталог', 'pbt' ); ?>            </a>
          </div>

          <figure class="ecosystem-panel__media">
            <img
              class="ecosystem-panel__image"
              src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/04/ecosystem-equipment.webp' ) ); ?>"
              alt="<?php esc_attr_e( 'Дозуюча система та обладнання', 'pbt' ); ?>"
              loading="lazy"
              width="620"
              height="420"
            >
          </figure>
        </div>
      </article>

      <article class="ecosystem-item">
        <button
          class="ecosystem-tab"
          type="button"
          aria-expanded="false"
          aria-controls="ecosystem-panel-2"
        >
          <span class="ecosystem-tab__number">02</span>
          <span class="ecosystem-tab__title"><?php esc_html_e( 'Платформа', 'pbt' ); ?></span>
        </button>

        <div class="ecosystem-panel" id="ecosystem-panel-2" aria-hidden="true">
          <div class="ecosystem-panel__content">
            <span class="ecosystem-panel__number">02</span>

            <h3 class="ecosystem-panel__title">
              <?php esc_html_e( 'Платформа', 'pbt' ); ?>            </h3>

            <p class="ecosystem-panel__text">
              <?php esc_html_e( 'Хмарна платформа CM2W об’єднує всі об’єкти в єдиному інтерфейсі.', 'pbt' ); ?>              <?php esc_html_e( 'Вона забезпечує віддалений контроль, аналітику витрат, аудит подій', 'pbt' ); ?>              <?php esc_html_e( 'і сповіщення в реальному часі.', 'pbt' ); ?>            </p>

            <a class="ecosystem-panel__button" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">
              <?php esc_html_e( 'Дивитись каталог', 'pbt' ); ?>            </a>
          </div>

          <figure class="ecosystem-panel__media">
            <img
              class="ecosystem-panel__image"
              src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/04/ecosystem-platform.webp' ) ); ?>"
              alt="<?php esc_attr_e( 'Платформа CM2W', 'pbt' ); ?>"
              loading="lazy"
              width="620"
              height="420"
            >
          </figure>
        </div>
      </article>

      <article class="ecosystem-item">
        <button
          class="ecosystem-tab"
          type="button"
          aria-expanded="false"
          aria-controls="ecosystem-panel-3"
        >
          <span class="ecosystem-tab__number">03</span>
          <span class="ecosystem-tab__title"><?php esc_html_e( 'Встановлення і обслуговування', 'pbt' ); ?></span>
        </button>

        <div class="ecosystem-panel" id="ecosystem-panel-3" aria-hidden="true">
          <div class="ecosystem-panel__content">
            <span class="ecosystem-panel__number">03</span>

            <h3 class="ecosystem-panel__title">
              <?php esc_html_e( 'Встановлення і обслуговування', 'pbt' ); ?>            </h3>

            <p class="ecosystem-panel__text">
              <?php esc_html_e( 'Ми супроводжуємо клієнта на всіх етапах: від налаштування', 'pbt' ); ?>              <?php esc_html_e( 'обладнання до підтримки після запуску. Навчання персоналу, сервіс', 'pbt' ); ?>              <?php esc_html_e( 'і технічна підтримка — частина нашого підходу.', 'pbt' ); ?>            </p>

            <a class="ecosystem-panel__button" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">
              <?php esc_html_e( 'Дивитись каталог', 'pbt' ); ?>            </a>
          </div>

          <figure class="ecosystem-panel__media">
            <img
              class="ecosystem-panel__image"
              src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/04/ecosystem-service.webp' ) ); ?>"
              alt="<?php esc_attr_e( 'Встановлення і обслуговування систем', 'pbt' ); ?>"
              loading="lazy"
              width="620"
              height="420"
            >
          </figure>
        </div>
      </article>
    </div>
  </div>
</section>
