<?php
/*
Template Name: Product Page
*/

$directory_url = get_template_directory_uri();
?>

<?php get_header(); ?>

<section class="page-breadcrumbs" aria-label="Хлібні крихти">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Хлібні крихти">
      <ol class="breadcrumbs__list">
        <li class="breadcrumbs__item">
          <a class="breadcrumbs__link" href="/">Головна</a>
        </li>
        <li class="breadcrumbs__item">
          <span class="breadcrumbs__current" aria-current="page">
            GOGO Laundry - 1 пральна машини
          </span>
        </li>
      </ol>
    </nav>
  </div>
</section>

<section class="product-hero" aria-labelledby="product-title">
  <div class="container">
    <div class="product-hero__inner">
      <div class="product-hero__media">


        <section class="product-gallery js-product-gallery" aria-label="Галерея товару">
          <div class="product-gallery__layout">

            <div class="product-gallery__main swiper" aria-label="Основні зображення товару">
              <div class="swiper-wrapper">

                <div class="swiper-slide">
                  <div class="product-gallery__frame">
                    <img
                      src="https://pbt.com.ua/wp-content/uploads/2026/03/photo-43.png"
                      alt="Дозуючий насос CM2W, фронтальний вигляд"
                      width="800"
                      height="800"
                      fetchpriority="high"
                      decoding="async"
                    />
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="product-gallery__frame">
                    <img
                      src="https://pbt.com.ua/wp-content/uploads/2026/03/photo-43.png"
                      alt="Дозуючий насос CM2W, нижня частина"
                      width="800"
                      height="800"
                      loading="lazy"
                      decoding="async"
                    />
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="product-gallery__frame">
                    <img
                      src="https://pbt.com.ua/wp-content/uploads/2026/03/photo-43.png"
                      alt="Дозуючий насос CM2W, інший ракурс"
                      width="800"
                      height="800"
                      loading="lazy"
                      decoding="async"
                    />
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="product-gallery__frame product-gallery__frame--video">
                    <iframe width="465" height="465" src="https://www.youtube.com/embed/KMAhuWmXvms?cc_load_policy=1&cc_lang_pref=uk&hl=uk" title="Mini Multi-Washing Dosing System | Industrial IoT Solutions" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                  </div>
                </div>


              </div>
            </div>

            <div class="product-gallery__thumbs swiper" aria-label="Мініатюри слайдів">
              <div class="swiper-wrapper">

                <div class="swiper-slide">
                  <button
                    class="product-gallery__thumb"
                    type="button"
                    data-slide-index="0"
                    aria-label="Відкрити фото 1"
                    aria-pressed="true"
                  >
                    <img
                      src="https://pbt.com.ua/wp-content/uploads/2026/03/photo-43.png"
                      alt=""
                      width="160"
                      height="160"
                      loading="lazy"
                      decoding="async"
                    />
                  </button>
                </div>

                <div class="swiper-slide">
                  <button
                    class="product-gallery__thumb"
                    type="button"
                    data-slide-index="1"
                    aria-label="Відкрити фото 2"
                    aria-pressed="false"
                  >
                    <img
                      src="https://pbt.com.ua/wp-content/uploads/2026/03/photo-43.png"
                      alt=""
                      width="160"
                      height="160"
                      loading="lazy"
                      decoding="async"
                    />
                  </button>
                </div>

                <div class="swiper-slide">
                  <button
                    class="product-gallery__thumb"
                    type="button"
                    data-slide-index="2"
                    aria-label="Відкрити фото 3"
                    aria-pressed="false"
                  >
                    <img
                      src="https://pbt.com.ua/wp-content/uploads/2026/03/photo-43.png"
                      alt=""
                      width="160"
                      height="160"
                      loading="lazy"
                      decoding="async"
                    />
                  </button>
                </div>

                <div class="swiper-slide">
                  <button
                    class="product-gallery__thumb product-gallery__thumb--video"
                    type="button"
                    data-slide-index="3"
                    aria-label="Відкрити відео товару"
                    aria-pressed="false"
                  >
                    <img
                      src="https://pbt.com.ua/wp-content/uploads/2026/03/photo-43.png"
                      alt=""
                      width="160"
                      height="160"
                      loading="lazy"
                      decoding="async"
                    />
                    <span class="product-gallery__play-badge" aria-hidden="true"></span>
                  </button>
                </div>

              </div>
            </div>
          </div>
        </section>


      </div>

      <div class="product-hero__content">
        <header class="product-hero__header">
          <h1 id="product-title">
            GOGO Laundry
          </h1>

          <p>
            GOGO Laundry — компактна дозуюча система для 1 пральної машини та 3
            продуктів. Спеціально розроблена для обслуговування ринку гігієнічних
            засобів промислового призначення, завдяки точному дозуванню та кільком
            режимам роботи.
          </p>
        </header>

        <dl class="product-hero__specs">
          <div class="product-hero__spec">
            <dt class="product-hero__spec-label">Тип помпи</dt>
            <dd class="product-hero__spec-value">Перистальтична помпа KLS</dd>
          </div>

          <div class="product-hero__spec">
            <dt class="product-hero__spec-label">Продуктивність помпи</dt>
            <dd class="product-hero__spec-value">0,3 л/хв</dd>
          </div>

          <div class="product-hero__spec">
            <dt class="product-hero__spec-label">
              Одночасне максимальне завантаження пральних машин
            </dt>
            <dd class="product-hero__spec-value">до 20 кг</dd>
          </div>

          <div class="product-hero__spec">
            <dt class="product-hero__spec-label">Кількість машин</dt>
            <dd class="product-hero__spec-value">1</dd>
          </div>

          <div class="product-hero__spec">
            <dt class="product-hero__spec-label">Кількість засобів</dt>
            <dd class="product-hero__spec-value">3</dd>
          </div>
        </dl>

        <div class="product-hero__purchase">

          <div class="product-hero__price-box">
            <p class="product-hero__price-label">Діапазон цін за конфігураціями</p>
            <p class="product-hero__price">32 000 грн – 76 000 грн</p>
          </div>

          <button class="product-hero__button" type="button">
            Замовити консультацію
          </button>

          <div class="product-hero__text">
            <p>
              Ціни наведені в EUR та мають орієнтовний інформаційний характер. Фінальна вартість розраховується індивідуально залежно від конфігурації, комплектації та умов поставки. Інформація на сайті не є публічною офертою.
            </p>
          </div>
        </div>


        <section class="product-files" aria-labelledby="product-files-title">
          <h2 class="product-files__title" id="product-files-title">
            Файли для завантаження
          </h2>

          <ul class="product-files__list">
            <li class="product-files__item">
              <a class="product-files__link" href="#" download>
                <span class="product-files__meta">
                  <span class="product-files__icon" aria-hidden="true">
                    <img src="<?php echo esc_url( $directory_url . '/assets/icons/fluent_coin-multiple-32-regular.svg' ); ?>" alt="Прайслист">
                  </span>
                  <span class="product-files__name">Прайслист</span>
                </span>
                <span class="product-files__action">Завантажити</span>
              </a>
            </li>

            <li class="product-files__item">
              <a class="product-files__link" href="#" download>
                <span class="product-files__meta">
                  <span class="product-files__icon" aria-hidden="true">
                    <img src="<?php echo esc_url( $directory_url . '/assets/icons/proicons_document.svg' ); ?>" alt="Прайслист">
                  </span>
                  <span class="product-files__name">Технічна документація</span>
                </span>
                <span class="product-files__action">Завантажити</span>
              </a>
            </li>

            <li class="product-files__item">
              <a class="product-files__link" href="#" download>
                <span class="product-files__meta">
                  <span class="product-files__icon" aria-hidden="true">
                    <img src="<?php echo esc_url( $directory_url . '/assets/icons/radix-icons_gear.svg' ); ?>" alt="Прайслист">
                  </span>
                  <span class="product-files__name">Мануал/інструкція</span>
                </span>
                <span class="product-files__action">Завантажити</span>
              </a>
            </li>
          </ul>
        </section>

      </div>
    </div>
  </div>
</section>

<section class="problems" aria-labelledby="problems-title">
  <div class="container">
    <div class="problems__header">
      <h2 id="problems-title">Які проблеми вирішує</h2>
      <p>
        Система допомагає усунути типові проблеми, пов’язані з ручним або
        неконтрольованим дозуванням, і забезпечує стабільну якість процесів.
      </p>
    </div>

    <ul class="problems__features">
      <li class="problems__feature">
        <span class="problems__feature-icon" aria-hidden="true"></span>
        <p class="problems__feature-text">
          Зменшує неконтрольовану подачу та людський фактор
        </p>
      </li>

      <li class="problems__feature">
        <span class="problems__feature-icon" aria-hidden="true"></span>
        <p class="problems__feature-text">
          Забезпечує однаковий результат у кожному циклі
        </p>
      </li>

      <li class="problems__feature">
        <span class="problems__feature-icon" aria-hidden="true"></span>
        <p class="problems__feature-text">
          Дає повну прозорість роботи обладнання в реальному часі
        </p>
      </li>

      <li class="problems__feature">
        <span class="problems__feature-icon" aria-hidden="true"></span>
        <p class="problems__feature-text">
          Готова до роботи з кількома об’єктами та локаціями
        </p>
      </li>
    </ul>

    <ul class="problems__stats">
      <li class="problems__stat">
        <p class="problems__stat-value">20%</p>
        <p class="problems__stat-text">Скорочення витрат мийних засобів</p>
      </li>

      <li class="problems__stat">
        <p class="problems__stat-value">18%</p>
        <p class="problems__stat-text">Зменшення споживання води</p>
      </li>

      <li class="problems__stat">
        <p class="problems__stat-value">25%</p>
        <p class="problems__stat-text">
          Підвищення стабільності якості прання/миття
        </p>
      </li>

      <li class="problems__stat">
        <p class="problems__stat-value">42%</p>
        <p class="problems__stat-text">Подовження терміну служби обладнання</p>
      </li>
    </ul>
  </div>
</section>

<section class="products" id="products">
  <div class="container">
    <h2 class="products__title">Наша продукція</h2>

    <div class="products__grid">
      <article class="product-card">
        <div class="product-card__image-wrap">
          <img src="http://pbt.com.ua/wp-content/uploads/2026/03/photo-41.png" alt="GOGO Laundry" class="product-card__image">
        </div>

        <div class="product-card__content">
          <h3 class="product-card__title">GOGO Laundry</h3>

          <p class="product-card__text">
            Багатофункціональний контролер з точним дозуванням та кількома
            режимами роботи для задоволення різних промислових потреб.
          </p>

          <ul class="product-card__list">
            <li>1 машина</li>
            <li>3 засоби</li>
          </ul>

        </div>
      </article>

      <article class="product-card">
        <div class="product-card__image-wrap">
          <img src="http://pbt.com.ua/wp-content/uploads/2026/03/photo-42.png" alt="Mini Multi System (MMS)" class="product-card__image">
        </div>

        <div class="product-card__content">
          <h3 class="product-card__title">Mini Multi System (MMS)</h3>

          <p class="product-card__text">
            Єдиний контролер для пралень, який забезпечує точне дозування для
            кожної пральної установки та швидкої реакції у разі збою.
          </p>

          <ul class="product-card__list">
            <li>1–2 машини</li>
            <li>3–8 засобів</li>
          </ul>

        </div>
      </article>

      <article class="product-card">
        <div class="product-card__image-wrap">
          <img src="http://pbt.com.ua/wp-content/uploads/2026/03/photo-43.png" alt="Multi System (MS)" class="product-card__image">
        </div>

        <div class="product-card__content">
          <h3 class="product-card__title">Multi System (MS )</h3>

          <p class="product-card__text">
            Спеціально розроблений для промислового прання та є частиною нашого
            готового IoT-рішення із запатентованою технологією.
          </p>

          <ul class="product-card__list">
            <li>2–5 машин</li>
            <li>3–8 засобів</li>
          </ul>

        </div>
      </article>

      <article class="product-card">
        <div class="product-card__image-wrap">
          <img src="http://pbt.com.ua/wp-content/uploads/2026/03/photo-44.png" alt="Dosing system (CTDS)" class="product-card__image">
        </div>

        <div class="product-card__content">
          <h3 class="product-card__title">Dosing system (CTDS)</h3>

          <p class="product-card__text">
            Централізована система тунельного дозування, що забезпечує надійне
            та точне дозування хімікатів для максимальної ефективності.
          </p>

          <ul class="product-card__list">
            <li>6–10 машин</li>
            <li>6–10 засобів</li>
          </ul>

        </div>
      </article>

      <article class="product-card">
        <div class="product-card__image-wrap">
          <img src="http://pbt.com.ua/wp-content/uploads/2026/03/photo-45.png" alt="Multi Channel System" class="product-card__image">
        </div>

        <div class="product-card__content">
          <h3 class="product-card__title">Multi Channel System</h3>

          <p class="product-card__text">
            Забезпечує гнучку, та оптимізовану організацію прозорих операційних
            процесів на вашому об’єкті.
          </p>

          <ul class="product-card__list">
            <li>10+ машин</li>
            <li>3–8 засобів</li>
            <li>2–3 канали дозування</li>
          </ul>

        </div>
      </article>
    </div>
  </div>
</section>


<section class="addons" aria-labelledby="addons-title">
  <div class="container">
    <div class="addons__inner">
      <div class="addons__intro">
        <h2 id="addons-title">Опції та додаткові модулі</h2>
        <p>
          За потреби систему можна розширити опціями, які підсилюють контроль
          процесу :
        </p>
      </div>

      <ul class="addons__list">
        <li class="addons__item">
          <article class="addons-card">
            <div class="addons-card__image">
              <img
                src="http://pbt.com.ua/wp-content/uploads/2026/03/photo-45.png"
                alt="Air Flush — подача засобів повітрям"
              >
            </div>

            <div class="addons-card__content">
              <h3 class="addons-card__title">
                Air Flush (подача засобів повітрям)
              </h3>

              <p class="addons-card__text">
                Забезпечує швидку та стабільну подачу прального засобу з
                віддалених точок дозування.
              </p>

              <a class="addons-card__link" href="#">
                Дивитись деталі
              </a>
            </div>
          </article>
        </li>

        <li class="addons__item">
          <article class="addons-card">
            <div class="addons-card__image">
              <img
                src="http://pbt.com.ua/wp-content/uploads/2026/03/photo-45.png"
                alt="Контроль температури води в пральних машинах"
              >
            </div>

            <div class="addons-card__content">
              <h3 class="addons-card__title">
                Контроль температури води в пральних машинах
              </h3>

              <p class="addons-card__text">
                Відстеження температури для дотримання технології прання.
              </p>

              <a class="addons-card__link" href="#">
                Дивитись деталі
              </a>
            </div>
          </article>
        </li>

        <li class="addons__item">
          <article class="addons-card">
            <div class="addons-card__image">
              <img
                src="http://pbt.com.ua/wp-content/uploads/2026/03/photo-45.png"
                alt="Датчик рівня прального засобу"
              >
            </div>

            <div class="addons-card__content">
              <h3 class="addons-card__title">
                Датчик рівня прального засобу
              </h3>

              <p class="addons-card__text">
                Показує фактичний рівень/залишок продукту.
              </p>

              <a class="addons-card__link" href="#">
                Дивитись деталі
              </a>
            </div>
          </article>
        </li>

        <li class="addons__item">
          <article class="addons-card">
            <div class="addons-card__image">
              <img
                src="http://pbt.com.ua/wp-content/uploads/2026/03/photo-45.png"
                alt="Захисна шафа-кабінет для розміщення системи"
              >
            </div>

            <div class="addons-card__content">
              <h3 class="addons-card__title">
                Захисна шафа-кабінет для розміщення системи
              </h3>

              <a class="addons-card__link" href="#">
                Дивитись деталі
              </a>
            </div>
          </article>
        </li>
      </ul>
    </div>
  </div>
</section>


<section class="integration" aria-labelledby="integration-title">
  <div class="container">
    <div class="integration__header">
      <h2 id="integration-title">Як інтегрується з платформою</h2>
      <p>
        Обладнання легко інтегрується з платформою CM2W та готове до роботи в
        єдиній системі контролю й аналітики.
      </p>
    </div>

    <ol class="integration__list">
      <li class="integration__item">
        <article class="integration-card">
          <p class="integration-card__step" aria-label="Крок 01">
            <span class="integration-card__step-label">Крок</span>
            <span class="integration-card__step-number">01</span>
          </p>

          <h4>
            Купівля та встановлення обладнання
          </h4>
        </article>
      </li>

      <li class="integration__item">
        <article class="integration-card">
          <p class="integration-card__step" aria-label="Крок 02">
            <span class="integration-card__step-label">Крок</span>
            <span class="integration-card__step-number">02</span>
          </p>

          <h4>
            Підключення і наналаштування
          </h4>
        </article>
      </li>

      <li class="integration__item">
        <article class="integration-card">
          <p class="integration-card__step" aria-label="Крок 03">
            <span class="integration-card__step-label">Крок</span>
            <span class="integration-card__step-number">03</span>
          </p>

          <h4>
            Синхронізація з платформою
          </h4>
        </article>
      </li>

      <li class="integration__item">
        <article class="integration-card">
          <p class="integration-card__step" aria-label="Крок 04">
            <span class="integration-card__step-label">Крок</span>
            <span class="integration-card__step-number">04</span>
          </p>

          <h4>
            Створення акаунту і доступ до платформи
          </h4>
        </article>
      </li>
    </ol>
  </div>
</section>


<section class="scenarios" aria-labelledby="scenarios-title">
  <div class="container">
    <h2 id="scenarios-title">Сценарії використання</h2>

    <ul class="scenarios__list">
      <li class="scenarios__item">
        <article class="scenario-card">
          <div class="scenario-card__image">
            <img
              src="http://pbt.com.ua/wp-content/uploads/2026/03/photo-45.png"
              alt="Пральні машини в пральні"
            >
          </div>

          <div class="scenario-card__content">
            <h3 class="scenario-card__title">Пральні та хімчистки</h3>
            <p class="scenario-card__text">
              Точне дозування для стабільної якості прання та контролю витрат.
            </p>
          </div>
        </article>
      </li>

      <li class="scenarios__item">
        <article class="scenario-card">
          <div class="scenario-card__image">
            <img
              src="http://pbt.com.ua/wp-content/uploads/2026/03/photo-45.png"
              alt="Інтер’єр закладу HoReCa"
            >
          </div>

          <div class="scenario-card__content">
            <h3 class="scenario-card__title">HoReCa</h3>
            <p class="scenario-card__text">
              Контроль миючих процесів і дотримання стандартів гігієни.
            </p>
          </div>
        </article>
      </li>

      <li class="scenarios__item">
        <article class="scenario-card">
          <div class="scenario-card__image">
            <img
              src="http://pbt.com.ua/wp-content/uploads/2026/03/photo-45.png"
              alt="Автомобіль на мийці"
            >
          </div>

          <div class="scenario-card__content">
            <h3 class="scenario-card__title">Клінінгові компанії</h3>
            <p class="scenario-card__text">
              Прозорий облік використання хімії на об’єктах клієнтів.
            </p>
          </div>
        </article>
      </li>

      <li class="scenarios__item">
        <article class="scenario-card">
          <div class="scenario-card__image">
            <img
              src="http://pbt.com.ua/wp-content/uploads/2026/03/photo-45.png"
              alt="Промислове обладнання"
            >
          </div>

          <div class="scenario-card__content">
            <h3 class="scenario-card__title">Промислові комплекси</h3>
            <p class="scenario-card__text">
              Прозорий облік використання хімії на об’єктах клієнтів.
            </p>
          </div>
        </article>
      </li>
    </ul>
  </div>
</section>



<section class="expert-cta">
  <div class="container">
    <div class="expert-cta__box">
      <div class="expert-cta__content">
        <h2 class="expert-cta__title">
          Експертні рішення для<br>
          вашого проєкту
        </h2>

        <p class="expert-cta__text">
          Ми допоможемо підібрати оптимальну конфігурацію обладнання та
          платформи, впровадити рішення під ваші задачі й забезпечити
          стабільний результат.
        </p>

        <a href="#" class="expert-cta__btn popup-form-open">Зв’язатись з експертом</a>
      </div>
    </div>
  </div>
</section>




<section class="text-info-block">
  <div class="container">
    <div class="text-info-block__content">
      <h2 class="text-info-block__title">
        Працюємо для вас та вашої автоматизації
      </h2>

      <p class="text-info-block__text">
        Lorem ipsum dolor sit amet consectetur. Dolor morbi bibendum aliquam
        sagittis eu urna at nisi ac. Lobortis in sagittis lectus consectetur
        massa ac. Nunc tempus orci ac massa posuere urna eget id malesuada.
        Natoque vitae duis viverra diam tempus rhoncus eu. Sed curabitur sed
        sit aliquam cursus. Sed enim sapien velit vel gravida. Euismod iaculis
        eget amet mauris. Et dignissim vel eget sapien massa augue platea
        netus. Et pulvinar eu hendrerit fermentum aliquet tristique diam id.
        Tristique morbi nec sit dignissim tempor pharetra mauris convallis.
        Lorem ullamcorper parturient nunc mattis sed eleifend morbi…
      </p>

      <a href="#" class="text-info-block__btn">Читати більше</a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
