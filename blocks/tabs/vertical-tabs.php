<section class="ecosystem-tabs" aria-labelledby="ecosystem-tabs-title">
  <div class="container">
    <header class="ecosystem-tabs__header">
      <h2 id="ecosystem-tabs-title" class="ecosystem-tabs__title">
        Наша екосистема
      </h2>

      <p class="ecosystem-tabs__intro">
        PBT будує цілісну екосистему рішень для автоматизації та контролю сервісних процесів.
        Ми поєднуємо обладнання, програмну платформу та експертний супровід, щоб клієнт
        отримував стабільний результат, а не набір окремих компонентів.
      </p>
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
          <span class="ecosystem-tab__title">Системи і обладнання</span>
        </button>

        <div class="ecosystem-panel" id="ecosystem-panel-1" aria-hidden="false">
          <div class="ecosystem-panel__content">
            <span class="ecosystem-panel__number">01</span>

            <h3 class="ecosystem-panel__title">
              Системи і обладнання
            </h3>

            <p class="ecosystem-panel__text">
              Ми постачаємо професійні дозуючі системи, контролери та сенсори,
              розроблені для безперервної роботи в умовах високого навантаження.
              Обладнання забезпечує точне дозування хімії, стабільну якість
              процесів і готовність до підключення до платформи CM2W.
            </p>

            <a class="ecosystem-panel__button" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">
              Дивитись каталог
            </a>
          </div>

          <figure class="ecosystem-panel__media">
            <img
              class="ecosystem-panel__image"
              src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/04/ecosystem-equipment.webp' ) ); ?>"
              alt="Дозуюча система та обладнання"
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
          <span class="ecosystem-tab__title">Платформа</span>
        </button>

        <div class="ecosystem-panel" id="ecosystem-panel-2" aria-hidden="true">
          <div class="ecosystem-panel__content">
            <span class="ecosystem-panel__number">02</span>

            <h3 class="ecosystem-panel__title">
              Платформа
            </h3>

            <p class="ecosystem-panel__text">
              Хмарна платформа CM2W об’єднує всі об’єкти в єдиному інтерфейсі.
              Вона забезпечує віддалений контроль, аналітику витрат, аудит подій
              і сповіщення в реальному часі.
            </p>

            <a class="ecosystem-panel__button" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">
              Дивитись каталог
            </a>
          </div>

          <figure class="ecosystem-panel__media">
            <img
              class="ecosystem-panel__image"
              src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/04/ecosystem-platform.webp' ) ); ?>"
              alt="Платформа CM2W"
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
          <span class="ecosystem-tab__title">Встановлення і обслуговування</span>
        </button>

        <div class="ecosystem-panel" id="ecosystem-panel-3" aria-hidden="true">
          <div class="ecosystem-panel__content">
            <span class="ecosystem-panel__number">03</span>

            <h3 class="ecosystem-panel__title">
              Встановлення і обслуговування
            </h3>

            <p class="ecosystem-panel__text">
              Ми супроводжуємо клієнта на всіх етапах: від налаштування
              обладнання до підтримки після запуску. Навчання персоналу, сервіс
              і технічна підтримка — частина нашого підходу.
            </p>

            <a class="ecosystem-panel__button" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">
              Дивитись каталог
            </a>
          </div>

          <figure class="ecosystem-panel__media">
            <img
              class="ecosystem-panel__image"
              src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/04/ecosystem-service.webp' ) ); ?>"
              alt="Встановлення і обслуговування систем"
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
