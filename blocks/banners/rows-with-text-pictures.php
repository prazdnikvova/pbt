<section class="platform-features margin-120" aria-labelledby="platform-features-title">
  <div class="container">
    <header class="platform-features__header">
      <h2 id="platform-features-title" class="platform-features__title">
        <?php esc_html_e( 'Платформа, яка робить дозування керованим і вимірюваним', 'pbt' ); ?>      </h2>

      <p class="platform-features__intro">
        <?php esc_html_e( 'CM2W — Це веб-платформа з простим інтерфейсом, яка збирає дані в реальному часі з підключених дозуючих систем і відображає їх у вигляді зрозумілої інформаційної панелі та звітів. Вона створена для задач, де важливі дисципліна процесу, контроль витрат миючих засобів та стабільна якість процесу.', 'pbt' ); ?>      </p>
    </header>

    <div class="platform-features__list">
      <article class="platform-feature">
        <div class="platform-feature__content">
          <h3 class="platform-feature__title"><?php esc_html_e( 'Керування та налаштування', 'pbt' ); ?></h3>

          <ul class="platform-feature__checks">
            <li>
              <strong><?php esc_html_e( 'Віддалена конфігурація:', 'pbt' ); ?></strong>              <span><?php esc_html_e( 'Змінюйте налаштування дозування та програми дистанційно — без виїзду на об’єкт.', 'pbt' ); ?></span>
            </li>
            <li>
              <strong><?php esc_html_e( 'Схематичні налаштування:', 'pbt' ); ?></strong>              <span><?php esc_html_e( 'Платформа дозволяє візуально налаштовувати логіку й схеми, зміни синхронізуються та застосовуються одразу.', 'pbt' ); ?></span>
            </li>
            <li>
              <strong><?php esc_html_e( 'Налаштування за шаблоном:', 'pbt' ); ?></strong>              <span><?php esc_html_e( 'Використовуйте готові шаблони, щоб уніфікувати налаштування та швидше запускати нові об’єкти.', 'pbt' ); ?></span>
            </li>
            <li>
              <strong><?php esc_html_e( 'Постійний зв’язок і підтримка:', 'pbt' ); ?></strong>              <span><?php esc_html_e( 'Платформа працює онлайн безперервно та забезпечує оперативну підтримку в режимі 24/7.', 'pbt' ); ?></span>
            </li>
          </ul>
        </div>

        <figure class="platform-feature__media">
          <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/05/cm2w-keruvannya-ta-nalashtuvannya.webp' ) ); ?>" alt="<?php esc_attr_e( 'Схема керування дозуванням у платформі CM2W', 'pbt' ); ?>" loading="lazy">
        </figure>
      </article>

      <article class="platform-feature platform-feature--reverse">
        <div class="platform-feature__content">
          <h3 class="platform-feature__title"><?php esc_html_e( 'Моніторинг і звітність', 'pbt' ); ?></h3>

          <p class="platform-feature__text"> 
            <?php esc_html_e( 'Платформа робить дані “відчутними”: не просто показує цифри, а допомагає швидко зрозуміти, що відбувається на об’єкті, і приймати рішення на основі фактів.', 'pbt' ); ?></br>          </p>

          <ul class="platform-feature__checks">
            <li>
              <strong><?php esc_html_e( 'Контроль продуктивності (flow rate та error tracking):', 'pbt' ); ?></strong>              <span><?php esc_html_e( 'Відстеження подачі засобів для прання, щоб вчасно помічати відхилення та не допускати зривів процесу.', 'pbt' ); ?></span>
            </li>
			  <li>
              <strong><?php esc_html_e( 'Детальні звіти:', 'pbt' ); ?></strong>              <span><?php esc_html_e( 'Автоматичні регулярні звіти на рівні пристрію, об’єкту, організації. Контроль споживання, залишків та збереження історичних даних.', 'pbt' ); ?></span>
            </li>
			  <li>
              <strong><?php esc_html_e( 'Налаштовувані інформаційні панелі:', 'pbt' ); ?></strong>              <span><?php esc_html_e( 'Дашборд з віджетами що показує активність, витрати, потоки, помилки, програми, час роботи.', 'pbt' ); ?></span>
            </li>
			  <li>
              <strong><?php esc_html_e( 'Передача даних та інтеграції:', 'pbt' ); ?></strong>              <span><?php esc_html_e( 'Можливість інтеграцій з зовнішніми системами через API/обмін даними.', 'pbt' ); ?></span>
            </li>
          </ul>
        </div>

        <figure class="platform-feature__media">
          <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/04/platform-reports.webp' ) ); ?>" alt="<?php esc_attr_e( 'Звіти та графіки у платформі CM2W', 'pbt' ); ?>" loading="lazy">
        </figure>
      </article>

      <article class="platform-feature">
        <div class="platform-feature__content">
          <h3 class="platform-feature__title"><?php esc_html_e( 'Сповіщення, які не губляться (PNF)', 'pbt' ); ?></h3>
          <p class="platform-feature__text">
			  <?php echo wp_kses( __( '<strong>PNF (Progressive Notification Filter)</strong> — це розумний фільтр сповіщень, який відсіює другорядні повідомлення і надсилає важливі попередження саме тим людям, які відповідають за їх вирішення (наприклад, сервісу чи керівнику об’єкта). Це скорочує час реакції, допомагає швидше усувати проблеми та працювати на випередження, запобігаючи збоям.', 'pbt' ), array( 'strong' => array() ) ); ?>
          </p>
        </div>

        <figure class="platform-feature__media">
          <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/04/platform-notifications.webp' ) ); ?>" alt="<?php esc_attr_e( 'Налаштування сповіщень у платформі CM2W', 'pbt' ); ?>" loading="lazy">
        </figure>
      </article>

      <article class="platform-feature platform-feature--reverse">
        <div class="platform-feature__content">
          <h3 class="platform-feature__title"><?php esc_html_e( 'Структура доступів і масштабування для мережі', 'pbt' ); ?></h3>
          <p class="platform-feature__text">
            <?php esc_html_e( 'Платформа підтримує зручну систему ролей і прав доступу: ви можете розділити користувачів та їхні права за компанією, філіями та окремими об’єктами. Це дозволяє керувати програмами й налаштуваннями та переглядати звіти на потрібному рівні — від одного об’єкта до всієї мережі.', 'pbt' ); ?>          </p>
        </div>

        <figure class="platform-feature__media">
          <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/04/platform-access.webp' ) ); ?>" alt="<?php esc_attr_e( 'Структура доступів у платформі CM2W', 'pbt' ); ?>" loading="lazy">
        </figure>
      </article>

      <article class="platform-feature">
        <div class="platform-feature__content">
          <h3 class="platform-feature__title"><?php esc_html_e( 'Сенсори та KPI: не тільки “скільки хімії”, а й “чому так”', 'pbt' ); ?></h3>
          <p class="platform-feature__text">
            <?php esc_html_e( 'CM2W передбачає підключення сенсорів для контролю важливих KPI: температура, pH, провідність, вода/енергія, рівень продукту (level alarm) — дані з них використовуються для моніторингу та планування ресурсів.', 'pbt' ); ?>          </p>
        </div>

        <figure class="platform-feature__media">
          <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/04/platform-kpi.webp' ) ); ?>" alt="<?php esc_attr_e( 'KPI та аналітика витрат у платформі CM2W', 'pbt' ); ?>" loading="lazy">
        </figure>
      </article>

      <article class="platform-feature platform-feature--reverse">
        <div class="platform-feature__content">
          <h3 class="platform-feature__title"><?php esc_html_e( 'Надійність і безпека', 'pbt' ); ?></h3>
          <p class="platform-feature__text">
           <?php esc_html_e( 'Платформа використовує окрему (виділену) серверну інфраструктуру: дані, пристрої та користувачі ізольовані в межах вашої організації.', 'pbt' ); ?>          </p>
        </div>

        <figure class="platform-feature__media">
          <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/04/platform-security.webp' ) ); ?>" alt="<?php esc_attr_e( 'Контроль подій і безпеки у платформі CM2W', 'pbt' ); ?>" loading="lazy">
        </figure>
      </article>
    </div>
  </div>
</section>
