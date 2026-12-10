<?php
/**
 * Security hardening that belongs to the theme.
 *
 * Blocking static files (readme.html, license.txt) needs the server's
 * .htaccess, which is not part of the theme.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

/**
 * Block user enumeration: ?author=N and author archives redirect to the home
 * page. Priority 1 runs before WordPress's own canonical redirect, which would
 * otherwise turn ?author=1 into /author/<login>/ and expose the login name.
 */
add_action(
	'template_redirect',
	function () {
		if ( isset( $_GET['author'] ) || is_author() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	},
	1
);

/**
 * Security headers on every response WordPress serves (pages, admin, REST).
 * Static files are served by the web server directly and do not pass here.
 */
add_action(
	'send_headers',
	function () {
		if ( is_ssl() ) {
			header( 'Strict-Transport-Security: max-age=31536000' );
		}
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'X-Content-Type-Options: nosniff' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
		header_remove( 'X-Powered-By' );
	}
);

// The site uses no XML-RPC client (Jetpack, mobile app), so turn it off,
// including the unauthenticated methods (pingbacks, system.multicall).
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );

// Do not print the WordPress version in the page head or feeds.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
