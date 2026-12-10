<?php
/**
 * Theme setup, assets and menus.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'tc10', TC10_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );

		register_nav_menus(
			array(
				'primary' => __( 'Main navigation', 'tc10' ),
				'footer'  => __( 'Footer — Explore', 'tc10' ),
			)
		);

		// Sizes follow the 1200px grid of the design, at 2x for high-density screens.
		add_image_size( 'tc10-wide', 2400, 1440, true );   // Hero 1200 × 720.
		add_image_size( 'tc10-video', 2400, 1350, true );  // 16:9 media 1200 × 675.
		add_image_size( 'tc10-card', 1184, 666, true );    // Case card 592 × 333.
		add_image_size( 'tc10-tile', 512, 532, true );     // Capability tile 256 × 266.
		add_image_size( 'tc10-half', 1170, 784, true );    // Editorial image 585 × 392.
		add_image_size( 'tc10-portrait', 810, 1060, true ); // Portrait 405 × 530.
		add_image_size( 'tc10-logo', 268, 188, false );    // Client logo 134 × 94.
	}
);

/**
 * Styles and scripts.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$css = TC10_DIR . '/assets/css/main.css';
		$js  = TC10_DIR . '/assets/js/main.js';

		wp_enqueue_style( 'tc10', TC10_URI . '/assets/css/main.css', array(), (string) filemtime( $css ) );
		wp_enqueue_script(
			'tc10',
			TC10_URI . '/assets/js/main.js',
			array(),
			(string) filemtime( $js ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		// The theme does not use block styles on the front end, except in posts and pages.
		if ( ! is_singular( array( 'post', 'page' ) ) || is_front_page() ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'global-styles' );
			wp_dequeue_style( 'classic-theme-styles' );
		}
	},
	20
);

/**
 * Preload the self-hosted font (no requests to Google: GDPR-friendly).
 */
add_action(
	'wp_head',
	function () {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( TC10_URI . '/assets/fonts/inter-latin-wght-normal.woff2' )
		);
	},
	1
);

/**
 * Turns on the scroll reveal animations before the page paints, unless the visitor asked
 * for reduced motion. Without JavaScript nothing is hidden.
 */
add_action(
	'wp_head',
	function () {
		echo "<script>if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches){document.documentElement.classList.add('has-reveal');}</script>\n";
	},
	0
);

/**
 * Remove emoji scripts: not needed and they slow the page down.
 */
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
	}
);

/**
 * Default links when no menu has been assigned yet, following the design.
 *
 * @return array<int, array{label: string, url: string}>
 */
function tc10_default_nav_items() {
	$home  = home_url( '/' );
	$items = array(
		array(
			'label' => __( 'Why partner with us', 'tc10' ),
			'url'   => $home . '#why',
		),
		array(
			'label' => __( 'Expertise', 'tc10' ),
			'url'   => $home . '#expertise',
		),
		array(
			'label' => __( 'Cases', 'tc10' ),
			'url'   => (string) get_post_type_archive_link( 'case' ),
		),
		array(
			'label' => __( 'About us', 'tc10' ),
			'url'   => $home . '#about',
		),
		tc10_team_url() ? array(
			'label' => __( 'Our team', 'tc10' ),
			'url'   => tc10_team_url(),
		) : null,
	);
	return array_values( array_filter( $items ) );
}

/**
 * Prints a menu location, or the default links when the location is empty.
 *
 * @param string $location Menu location.
 * @param string $class    CSS class for the list.
 * @param array  $extra    Extra default items appended to the fallback.
 */
function tc10_nav( $location, $class, $extra = array() ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => $class,
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		return;
	}
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( array_merge( tc10_default_nav_items(), $extra ) as $item ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $item['url'] ), esc_html( $item['label'] ) );
	}
	echo '</ul>';
}

/**
 * Body classes.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'tc10';
		return $classes;
	}
);
