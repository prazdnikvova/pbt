<!DOCTYPE html>
<html <?php language_attributes(); ?> <?php blankslate_schema_type(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header id="site-header" role="banner" class="header">

    <div class="container">
      <div class="header__inner">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header__logo" aria-label="Логотип">
          <!-- Постав свій логотип -->
          <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/Leading.png' ) ); ?>" alt="PBT">
        </a>

        <nav class="nav" aria-label="Основна навігація">
          <a class="nav__link" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">Про компанію</a>
          <a class="nav__link" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Каталог</a>
          <a class="nav__link" href="<?php echo esc_url( home_url( '/pro-platformu/' ) ); ?>">Платформа</a>
          <a class="nav__link" href="<?php echo esc_url( home_url( '/paketni-rishennya/' ) ); ?>">Пакети доступу</a>
          <a class="nav__link" href="<?php echo esc_url( home_url( '/partneram/' ) ); ?>">Дистриб'юторам</a>
          <a class="nav__link" href="<?php echo esc_url( home_url( '/contacts/' ) ); ?>">Контакти</a>
        </nav>

        <div class="header__right">
          <a href="tel:+380504110404" class="contact" aria-label="Зв’язатися з нами">
            <span class="contact__icon">
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.3 21 3 13.7 3 4a1 1 0 0 1 1-1h3.49a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.24 1.01l-2.2 2.2Z"/>
              </svg>
            </span>
            <span class="contact__text">
              <span class="contact__label">Зв’яжіться з нами</span>
              <span class="contact__phone">+38 (050) 411-0404</span>
            </span>
          </a>

          <a href="#" class="btn btn--accent btn--mini-off popup-form-open">Консультація</a>

          <a href="tel:+380504110404" class="icon-btn icon-btn--phone" aria-label="Подзвонити">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.3 21 3 13.7 3 4a1 1 0 0 1 1-1h3.49a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.24 1.01l-2.2 2.2Z"/>
            </svg>
          </a>

          <button class="burger" id="burger-btn" aria-label="Відкрити меню" aria-expanded="false">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
              <path d="M4 7h16"></path>
              <path d="M4 12h16"></path>
              <path d="M4 17h16"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>

    <div class="mobile-menu" id="mobile-menu">
      <div class="container">
        <div class="mobile-menu__inner">
          <a class="mobile-menu__link" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">Про компанію</a>
          <a class="mobile-menu__link" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Каталог</a>
          <a class="mobile-menu__link" href="<?php echo esc_url( home_url( '/pro-platformu/' ) ); ?>">Платформа</a>
          <a class="mobile-menu__link" href="<?php echo esc_url( home_url( '/paketni-rishennya/' ) ); ?>">Пакети доступу</a>
          <a class="mobile-menu__link" href="<?php echo esc_url( home_url( '/partneram/' ) ); ?>">Дистриб'юторам</a>
          <a class="mobile-menu__link" href="<?php echo esc_url( home_url( '/contacts/' ) ); ?>">Контакти</a>

          <div class="mobile-menu__bottom">
            <a href="tel:+380504110404" class="contact">
              <span class="contact__icon">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.3 21 3 13.7 3 4a1 1 0 0 1 1-1h3.49a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.24 1.01l-2.2 2.2Z"/>
                </svg>
              </span>
              <span class="contact__text">
                <span class="contact__label">Зв’яжіться з нами</span>
                <span class="contact__phone">+38 (050) 411-0404</span>
              </span>
            </a>

            <a href="#consultation" class="btn btn--accent popup-form-open">Консультація</a>
          </div>
        </div>
      </div>
    </div>

</header>


<main id="content" role="main">
