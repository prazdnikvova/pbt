<?php
add_action( 'after_setup_theme', 'blankslate_setup' );
function blankslate_setup() {
load_theme_textdomain( 'pbt', get_template_directory() . '/languages' );
add_theme_support( 'title-tag' );
add_theme_support( 'automatic-feed-links' );
add_theme_support( 'post-thumbnails' );
add_theme_support( 'custom-logo' );
add_theme_support( 'html5', array( 'search-form', 'comment-list', 'comment-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
add_theme_support( 'responsive-embeds' );
add_theme_support( 'align-wide' );
add_theme_support( 'wp-block-styles' );
add_theme_support( 'editor-styles' );
add_editor_style( 'editor-style.css' );
add_theme_support( 'appearance-tools' );
add_theme_support( 'woocommerce' );
global $content_width;
if ( !isset( $content_width ) ) {
$content_width = 1920;
}
register_nav_menus( array( 'main-menu' => esc_html__( 'Main Menu', 'pbt' ) ) );
}
add_action( 'wp_enqueue_scripts', 'blankslate_enqueue' );
function blankslate_enqueue() {
// Шрифт Mulish окремим <link> (був @import у CSS — вантажився ПОСЛІДОВНО
// після theme.css; тепер браузер відкриває з'єднання паралельно, і йому
// допомагає preconnect нижче). ver=null — зовнішній URL, не версіонуємо.
wp_enqueue_style( 'pbt-fonts', 'https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200..1000;1,200..1000&display=swap', array(), null );
// Каркас теми (reset, база, хедер/футер/попап/CF7) — колишній вміст кореневого
// style.css, який тепер тримає лише шапку теми. Позиція в черзі та сама,
// що була в blankslate-style — каскад збережено.
wp_enqueue_style( 'pbt-theme', get_template_directory_uri() . '/assets/css/theme.css', array(), pbt_asset_version( '/assets/css/theme.css' ) );
}

/**
 * Resource hints: preconnect до фонтових доменів (критичні для рендера),
 * dns-prefetch до решти зовнішніх (reCAPTCHA, Clarity — вантажаться пізно).
 */
add_filter( 'wp_resource_hints', 'pbt_resource_hints', 10, 2 );
function pbt_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous', // шрифти тягнуться в CORS-режимі
		);
	}
	if ( 'dns-prefetch' === $relation_type ) {
		$urls[] = 'https://www.google.com';
		$urls[] = 'https://www.gstatic.com';
		$urls[] = 'https://scripts.clarity.ms';
		$urls[] = 'https://www.clarity.ms';
	}
	return $urls;
}
add_action( 'wp_footer', 'blankslate_footer' );
function blankslate_footer() {
?>
<script>
(function() {
const ua = navigator.userAgent.toLowerCase();
const html = document.documentElement;
if (/(iphone|ipod|ipad)/.test(ua)) {
html.classList.add('ios', 'mobile');
}
else if (/android/.test(ua)) {
html.classList.add('android', 'mobile');
}
else {
html.classList.add('desktop');
}
if (/chrome/.test(ua) && !/edg|brave/.test(ua)) {
html.classList.add('chrome');
}
else if (/safari/.test(ua) && !/chrome/.test(ua)) {
html.classList.add('safari');
}
else if (/edg/.test(ua)) {
html.classList.add('edge');
}
else if (/firefox/.test(ua)) {
html.classList.add('firefox');
}
else if (/brave/.test(ua)) {
html.classList.add('brave');
}
else if (/opr|opera/.test(ua)) {
html.classList.add('opera');
}
})();
</script>
<?php
}
add_filter( 'document_title_separator', 'blankslate_document_title_separator' );
function blankslate_document_title_separator( $sep ) {
$sep = esc_html( '|' );
return $sep;
}
add_filter( 'the_title', 'blankslate_title' );
function blankslate_title( $title ) {
if ( $title == '' ) {
return esc_html( '...' );
} else {
return wp_kses_post( $title );
}
}
function blankslate_schema_type() {
$schema = 'https://schema.org/';
if ( is_single() ) {
$type = "Article";
} elseif ( is_author() ) {
$type = 'ProfilePage';
} elseif ( is_search() ) {
$type = 'SearchResultsPage';
} else {
$type = 'WebPage';
}
echo 'itemscope itemtype="' . esc_url( $schema ) . esc_attr( $type ) . '"';
}
add_filter( 'nav_menu_link_attributes', 'blankslate_schema_url', 10 );
function blankslate_schema_url( $atts ) {
$atts['itemprop'] = 'url';
return $atts;
}
if ( !function_exists( 'blankslate_wp_body_open' ) ) {
function blankslate_wp_body_open() {
do_action( 'wp_body_open' );
}
}
add_filter( 'the_content_more_link', 'blankslate_read_more_link' );
function blankslate_read_more_link() {
if ( !is_admin() ) {
return ' <a href="' . esc_url( get_permalink() ) . '" class="more-link">' . sprintf( /* translators: %s: прихований текст «читати далі» */ __( '...%s', 'pbt' ), '<span class="screen-reader-text">  ' . esc_html( get_the_title() ) . '</span>' ) . '</a>';
}
}
add_filter( 'excerpt_more', 'blankslate_excerpt_read_more_link' );
function blankslate_excerpt_read_more_link( $more ) {
if ( !is_admin() ) {
global $post;
return ' <a href="' . esc_url( get_permalink( $post->ID ) ) . '" class="more-link">' . sprintf( /* translators: %s: прихований текст «читати далі» */ __( '...%s', 'pbt' ), '<span class="screen-reader-text">  ' . esc_html( get_the_title() ) . '</span>' ) . '</a>';
}
}
add_filter( 'big_image_size_threshold', '__return_false' );
add_filter( 'intermediate_image_sizes_advanced', 'blankslate_image_insert_override' );
function blankslate_image_insert_override( $sizes ) {
unset( $sizes['medium_large'] );
unset( $sizes['1536x1536'] );
unset( $sizes['2048x2048'] );
return $sizes;
}
add_action( 'widgets_init', 'blankslate_widgets_init' );
function blankslate_widgets_init() {
register_sidebar( array(
'name' => esc_html__( 'Sidebar Widget Area', 'pbt' ),
'id' => 'primary-widget-area',
'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
'after_widget' => '</li>',
'before_title' => '<h3 class="widget-title">',
'after_title' => '</h3>',
) );
}
add_action( 'wp_head', 'blankslate_pingback_header' );
function blankslate_pingback_header() {
if ( is_singular() && pings_open() ) {
printf( '<link rel="pingback" href="%s">' . "\n", esc_url( get_bloginfo( 'pingback_url' ) ) );
}
}
add_action( 'comment_form_before', 'blankslate_enqueue_comment_reply_script' );
function blankslate_enqueue_comment_reply_script() {
if ( get_option( 'thread_comments' ) ) {
wp_enqueue_script( 'comment-reply' );
}
}
function blankslate_custom_pings( $comment ) {
?>
<li <?php comment_class(); ?> id="li-comment-<?php comment_ID(); ?>"><?php comment_author_link(); ?></li>
<?php
}
add_filter( 'get_comments_number', 'blankslate_comment_count', 0 );
function blankslate_comment_count( $count ) {
if ( !is_admin() ) {
global $id;
$get_comments = get_comments( 'status=approve&post_id=' . $id );
$comments_by_type = separate_comments( $get_comments );
return count( $comments_by_type['comment'] );
} else {
return $count;
}
}

/**
 * Версія асета з mtime файлу — правка файлу автоматично пробиває кеш браузера.
 */
function pbt_asset_version( $relative_path ) {
	$file = get_template_directory() . $relative_path;
	return file_exists( $file ) ? (string) filemtime( $file ) : null;
}

/**
 * Мапа «ACF-блок → файл блокового CSS» (assets/css/blocks/<файл>.css).
 * Хендл стилю = 'pbt-' + <файл>. Використовується трьома споживачами:
 * реєстрація (pbt_register_assets), підключення в head через has_block
 * (pbt_enqueue_assets) і страховка enqueue_assets у blocks/acf-blocks.php.
 * Кілька блоків можуть ділити один файл (cta-banner / cta-banner-blue).
 */
function pbt_block_style_map() {
	return array(
		'access-package'          => 'access-package',
		'additions-systems'       => 'additions-systems',
		'addons-list'             => 'addons-list',
		'all-products'            => 'all-products',
		'automation-solutions'    => 'automation-solutions',
		'column-2-text-img'       => 'column-2-text-img',
		'comparison-table'        => 'comparison-table',
		'cooperation-terms'       => 'cooperation-terms',
		'cta-banner'              => 'cta-banner',
		'cta-banner-blue'         => 'cta-banner',
		'educational-videos'      => 'educational-videos',
		'faq-contakt'             => 'faq-contakt',
		'featured-solution-hero'  => 'featured-solution-hero',
		'gallery-pictures-links'  => 'gallery-pictures-links',
		'hero-about-us'           => 'hero-about-us',
		'home-hero'               => 'home-hero',
		'how-we-work'             => 'how-we-work',
		'integration-steps'       => 'integration-steps',
		'list-certificates'       => 'list-certificates',
		'partners-cta-hero'       => 'partners-cta-hero',
		'partnership-advantages'  => 'partnership-advantages',
		'problems-section'        => 'problems-section',
		'product-hero-details'    => 'product-hero-details',
		'quiz'                    => 'quiz',
		'results-metrics'         => 'results-metrics',
		'rows-with-text-pictures' => 'rows-with-text-pictures',
		'scenarios-grid'          => 'scenarios-grid',
		'seo-text'                => 'seo-text',
		'team-section'            => 'team-section',
		'title-column-list-right' => 'title-column-list-right',
		'usage-spheres'           => 'usage-spheres',
		'vertical-tabs'           => 'vertical-tabs',
		'workflow-process'        => 'workflow-process',
	);
}

/**
 * Реєстрація всіх скриптів/стилів теми (на init — доступно і фронту, і редактору).
 * Скрипти блоків НЕ підключаються тут — їх вмикає сам блок через enqueue_assets
 * (див. blocks/acf-blocks.php), тож на сторінку їде лише те, що на ній реально є.
 */
function pbt_register_assets() {
	$dir    = get_template_directory_uri();
	$footer = array( 'in_footer' => true, 'strategy' => 'defer' );

	// Вендори (тільки для галереї товару)
	wp_register_style( 'pbt-swiper', $dir . '/assets/swiper/swiper-bundle.min.css', array(), pbt_asset_version( '/assets/swiper/swiper-bundle.min.css' ) );
	wp_register_script( 'pbt-swiper', $dir . '/assets/swiper/swiper-bundle.min.js', array(), pbt_asset_version( '/assets/swiper/swiper-bundle.min.js' ), $footer );
	wp_register_style( 'pbt-glightbox', $dir . '/assets/glightbox/glightbox.min.css', array(), pbt_asset_version( '/assets/glightbox/glightbox.min.css' ) );
	wp_register_script( 'pbt-glightbox', $dir . '/assets/glightbox/glightbox.min.js', array(), pbt_asset_version( '/assets/glightbox/glightbox.min.js' ), $footer );

	// Глобальні скрипти
	wp_register_script( 'pbt-layout', $dir . '/assets/js/script-layout.js', array(), pbt_asset_version( '/assets/js/script-layout.js' ), $footer );
	wp_register_script( 'pbt-tracking', $dir . '/assets/js/script-tracking.js', array(), pbt_asset_version( '/assets/js/script-tracking.js' ), $footer );

	// Скрипти блоків (вмикаються блоками)
	wp_register_script( 'pbt-slider', $dir . '/assets/js/script-slider.js', array( 'pbt-swiper', 'pbt-glightbox' ), pbt_asset_version( '/assets/js/script-slider.js' ), $footer );
	wp_register_script( 'pbt-quiz', $dir . '/assets/js/script-quiz.js', array(), pbt_asset_version( '/assets/js/script-quiz.js' ), $footer );
	wp_register_script( 'pbt-faq', $dir . '/assets/js/script-faq.js', array( 'pbt-layout' ), pbt_asset_version( '/assets/js/script-faq.js' ), $footer );
	wp_register_script( 'pbt-seo-text', $dir . '/assets/js/script-seo-text.js', array(), pbt_asset_version( '/assets/js/script-seo-text.js' ), $footer );
	wp_register_script( 'pbt-home-hero', $dir . '/assets/js/script-home-hero.js', array(), pbt_asset_version( '/assets/js/script-home-hero.js' ), $footer );
	wp_register_script( 'pbt-ecosystem', $dir . '/assets/js/script-ecosystem.js', array(), pbt_asset_version( '/assets/js/script-ecosystem.js' ), $footer );
	wp_register_script( 'pbt-plans-table', $dir . '/assets/js/script-plans-table.js', array(), pbt_asset_version( '/assets/js/script-plans-table.js' ), $footer );

	// Блокові стилі (assets/css/blocks/*.css) — вмикаються через has_block у head
	// або страховкою enqueue_assets самого блока (тоді у footer).
	foreach ( array_unique( pbt_block_style_map() ) as $file ) {
		$deps = 'product-hero-details' === $file ? array( 'pbt-swiper', 'pbt-glightbox' ) : array();
		wp_register_style( 'pbt-' . $file, $dir . '/assets/css/blocks/' . $file . '.css', $deps, pbt_asset_version( '/assets/css/blocks/' . $file . '.css' ) );
	}

	// Стилі шаблонів (не блоки)
	wp_register_style( 'pbt-404', $dir . '/assets/css/404.css', array(), pbt_asset_version( '/assets/css/404.css' ) );
	wp_register_style( 'pbt-page-contacts', $dir . '/assets/css/page-contacts.css', array(), pbt_asset_version( '/assets/css/page-contacts.css' ) );
}
add_action( 'init', 'pbt_register_assets' );

function pbt_enqueue_assets() {
	$dir = get_template_directory_uri();

	// Базові стилі (глобальні): типографіка, контейнер, крихти, visually-hidden.
	// Каркас (хедер/футер/попап/CF7) — у кореневому style.css (blankslate-style).
	wp_enqueue_style( 'style-new', $dir . '/assets/css/style.css', array(), pbt_asset_version( '/assets/css/style.css' ) );

	// Блокові стилі — у head для блоків, що реально є в контенті сторінки (без FOUC).
	// Якщо блок відрендериться поза контентом (шаблон/віджет), його підхопить
	// страховка enqueue_assets у blocks/acf-blocks.php (стиль поїде у footer).
	if ( is_singular() ) {
		foreach ( pbt_block_style_map() as $block => $file ) {
			if ( has_block( 'acf/' . $block ) ) {
				wp_enqueue_style( 'pbt-' . $file );
			}
		}
	}

	if ( is_404() ) {
		wp_enqueue_style( 'pbt-404' );
	}

	if ( is_page_template( 'page-contacts.php' ) ) {
		wp_enqueue_style( 'pbt-page-contacts' );
	}

	// Стилі галереї — заздалегідь (у head) на сторінках товарів, щоб уникнути FOUC
	// (дублює deps pbt-product-hero-details — лишаємо як явний намір).
	if ( is_singular( array( 'products', 'additional-product' ) ) ) {
		wp_enqueue_style( 'pbt-swiper' );
		wp_enqueue_style( 'pbt-glightbox' );
	}

	// Глобальні скрипти
	wp_enqueue_script( 'pbt-layout' );
	wp_enqueue_script( 'pbt-tracking' );
}
add_action( 'wp_enqueue_scripts', 'pbt_enqueue_assets' );

/**
 * reCAPTCHA v3 (CF7) — 420КБ на кожній сторінці, найважчий ресурс (~50% трансферу).
 * Форма (попап «Консультація») є на всіх сторінках, тому dequeue по сторінках не можна —
 * натомість відкладаємо google api.js до першої взаємодії (pointerdown/keydown/scroll/
 * touchstart): сабмітнути форму без взаємодії неможливо, тож токен встигає згенеруватись.
 * Відкладається ЛИШЕ api.js (src → data-pbt-delay-src). CF7-шний wpcf7-recaptcha
 * НЕ чіпаємо: він увесь у DOMContentLoaded і при довантаженні після події просто
 * не стартував би. Замість цього перед ним іде офіційний stub grecaptcha.ready
 * (чергує колбеки в ___grecaptcha_cfg.fns — api.js виконає їх після завантаження).
 */
add_filter( 'script_loader_tag', 'pbt_delay_recaptcha_tag', 10, 2 );
function pbt_delay_recaptcha_tag( $tag, $handle ) {
	if ( 'google-recaptcha' === $handle ) {
		$tag = str_replace( ' src=', ' data-pbt-delay-src=', $tag );
	}
	return $tag;
}

add_action( 'wp_enqueue_scripts', 'pbt_recaptcha_ready_stub', 20 );
function pbt_recaptcha_ready_stub() {
	if ( ! wp_script_is( 'wpcf7-recaptcha', 'registered' ) && ! wp_script_is( 'wpcf7-recaptcha', 'enqueued' ) ) {
		return;
	}
	// Колбеки чергуються в ___grecaptcha_cfg.fns — api.js виконує їх після завантаження.
	// Перевірка саме grecaptcha.execute: сніпет з доки Google перевіряє typeof grecaptcha
	// і бачить власний stub, через що колбек стартує зарано.
	wp_add_inline_script(
		'wpcf7-recaptcha',
		"if(typeof grecaptcha==='undefined'||typeof grecaptcha.execute==='undefined'){window.___grecaptcha_cfg=window.___grecaptcha_cfg||{};window.___grecaptcha_cfg.fns=window.___grecaptcha_cfg.fns||[];window.grecaptcha=window.grecaptcha||{};window.grecaptcha.ready=function(cb){if(window.grecaptcha.execute){cb();}else{window.___grecaptcha_cfg.fns.push(cb);}};}",
		'before'
	);
}

add_action( 'wp_footer', 'pbt_delay_recaptcha_loader', 99 );
function pbt_delay_recaptcha_loader() {
	?>
<script>
(function(){
	var fired = false;
	var events = ['pointerdown','keydown','scroll','touchstart'];
	function load(){
		if (fired) return;
		fired = true;
		events.forEach(function(e){ window.removeEventListener(e, load, {passive:true}); });
		document.querySelectorAll('script[data-pbt-delay-src]').forEach(function(stub){
			var s = document.createElement('script');
			s.src = stub.getAttribute('data-pbt-delay-src');
			document.body.appendChild(s);
		});
	}
	events.forEach(function(e){ window.addEventListener(e, load, {passive:true}); });
})();
</script>
	<?php
}

require_once get_template_directory() . '/blocks/acf-blocks.php';
require_once get_template_directory() . '/breadcrumbs.php';
require_once get_template_directory() . '/inc/security.php';
