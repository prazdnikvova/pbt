<?php
/**
 * Безпека (план 02): user enumeration, заголовки, витік версії.
 *
 * ⚠️ Заголовки з PHP НЕ покривають кешовані хіти WPFC на проді (Apache віддає
 * HTML з .htaccess-rewrite повз PHP) — при деплої продублювати заголовки
 * в .htaccess (готовий блок — Documents\work\pbt\плани робіт\02-security.md).
 * На локалці (nginx) WPFC віддає кеш через PHP, тому тут заголовки є скрізь.
 */

/**
 * 1. REST: /wp-json/wp/v2/users* тільки для залогінених.
 * Анонімам — 404 (rest_no_route), як ніби ендпоінта не існує.
 */
add_filter( 'rest_endpoints', 'pbt_close_rest_users' );
function pbt_close_rest_users( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
}

/**
 * 2. Author enumeration: ?author=N і /author/<login>/ → 404.
 * Блог не використовується, авторських архівів на сайті нема.
 */
add_action( 'template_redirect', 'pbt_block_author_pages', 0 );
function pbt_block_author_pages() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- лише читання ознаки enumeration-спроби, не обробка форми
	if ( is_author() || ( ! is_admin() && isset( $_GET['author'] ) ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}

// Не дати canonical-редіректу перетворити ?author=N на /author/<login>/
add_filter( 'redirect_canonical', 'pbt_no_author_canonical' );
function pbt_no_author_canonical( $redirect_url ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- лише читання ознаки enumeration-спроби, не обробка форми
	if ( isset( $_GET['author'] ) || false !== strpos( (string) $redirect_url, '/author/' ) ) {
		return false;
	}
	return $redirect_url;
}

// Сховати логіни і з sitemap авторів WP-ядра (Yoast свій, але про всяк)
add_filter( 'wp_sitemaps_add_provider', 'pbt_drop_users_sitemap', 10, 2 );
function pbt_drop_users_sitemap( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}

/**
 * 3. Заголовки безпеки.
 * CSP свідомо нема — тільки через Report-Only з моніторингом (план 02, ризики).
 * HSTS: рік, без includeSubDomains (не інвентаризовані субдомени mirohost).
 */
add_action( 'send_headers', 'pbt_security_headers' );
function pbt_security_headers() {
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000' );
	}
}

/**
 * 4. Витік версії WP: прибрати generator з head/RSS.
 * (readme.html — серверне питання: видалити/заблокувати на проді при деплої.)
 */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
