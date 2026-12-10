<?php
/**
 * Security hardening that belongs to the theme.
 *
 * Server-level rules (security headers, blocking xmlrpc.php, readme.html and
 * license.txt) live in the site's .htaccess, not here.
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

// The site uses no XML-RPC client (Jetpack, mobile app), so turn it off.
add_filter( 'xmlrpc_enabled', '__return_false' );

// Do not print the WordPress version in the page head or feeds.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
