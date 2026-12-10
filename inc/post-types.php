<?php
/**
 * Content types.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'case',
			array(
				'labels'        => array(
					'name'               => __( 'Cases', 'tc10' ),
					'singular_name'      => __( 'Case', 'tc10' ),
					'add_new'            => __( 'Add case', 'tc10' ),
					'add_new_item'       => __( 'Add new case', 'tc10' ),
					'edit_item'          => __( 'Edit case', 'tc10' ),
					'new_item'           => __( 'New case', 'tc10' ),
					'view_item'          => __( 'View case', 'tc10' ),
					'search_items'       => __( 'Search cases', 'tc10' ),
					'not_found'          => __( 'No cases found', 'tc10' ),
					'not_found_in_trash' => __( 'No cases in the bin', 'tc10' ),
					'all_items'          => __( 'All cases', 'tc10' ),
					'menu_name'          => __( 'Cases', 'tc10' ),
				),
				'public'        => true,
				'has_archive'   => 'cases',
				'rewrite'       => array(
					'slug'       => 'cases',
					'with_front' => false,
				),
				'menu_icon'     => 'dashicons-portfolio',
				'menu_position' => 5,
				'supports'      => array( 'title', 'thumbnail', 'page-attributes', 'revisions' ),
				'show_in_rest'  => true,
			)
		);

		register_post_type(
			'expertise',
			array(
				'labels'        => array(
					'name'               => __( 'Expertise', 'tc10' ),
					'singular_name'      => __( 'Expertise page', 'tc10' ),
					'add_new'            => __( 'Add expertise page', 'tc10' ),
					'add_new_item'       => __( 'Add new expertise page', 'tc10' ),
					'edit_item'          => __( 'Edit expertise page', 'tc10' ),
					'new_item'           => __( 'New expertise page', 'tc10' ),
					'view_item'          => __( 'View expertise page', 'tc10' ),
					'search_items'       => __( 'Search expertise pages', 'tc10' ),
					'not_found'          => __( 'No expertise pages found', 'tc10' ),
					'not_found_in_trash' => __( 'No expertise pages in the bin', 'tc10' ),
					'all_items'          => __( 'All expertise pages', 'tc10' ),
					'menu_name'          => __( 'Expertise', 'tc10' ),
				),
				'public'        => true,
				'has_archive'   => false,
				'rewrite'       => array(
					'slug'       => 'expertise',
					'with_front' => false,
				),
				'menu_icon'     => 'dashicons-lightbulb',
				'menu_position' => 6,
				'supports'      => array( 'title', 'page-attributes', 'revisions' ),
				'show_in_rest'  => true,
			)
		);
	}
);

/**
 * Repairs the permalinks when the addresses of the cases or of the expertise pages are
 * missing from the saved rules.
 *
 * WordPress keeps the address rules in the database. If they are rebuilt while the theme
 * is not loaded (a domain change, a cache or hosting tool), /cases/ and every case page
 * return "not found" until Settings → Permalinks is saved again. That happened on
 * 10/12/2026 after the domain change. This check makes the theme fix it by itself, and
 * also registers new content types after a deploy.
 */
add_action(
	'init',
	function () {
		$rules = get_option( 'rewrite_rules' );
		if ( ! is_array( $rules ) || ! $rules || ! get_option( 'permalink_structure' ) ) {
			return; // Empty rules are rebuilt by WordPress itself; plain links need none.
		}
		$keys = implode( "\n", array_keys( $rules ) );
		foreach ( array( 'cases/', 'expertise/' ) as $base ) {
			if ( false === strpos( $keys, "\n" . $base ) && 0 !== strpos( $keys, $base ) ) {
				flush_rewrite_rules( false );
				return;
			}
		}
	},
	99
);

/**
 * /expertise/ has no listing of its own: it leads to the Expertise section of the homepage.
 */
add_action(
	'template_redirect',
	function () {
		if ( ! is_404() ) {
			return;
		}
		$path = trim( (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( 'expertise' === $path ) {
			wp_safe_redirect( home_url( '/#expertise' ), 301 );
			exit;
		}
	}
);

/**
 * Ten cases per page on the listing (five rows of two, as in the design), ordered by
 * the "Order" field first, then by date.
 */
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'case' ) ) {
			return;
		}
		$query->set( 'posts_per_page', 10 );
		$query->set(
			'orderby',
			array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			)
		);
	}
);

/**
 * Updates the permalinks once after the theme is switched on.
 */
add_action(
	'after_switch_theme',
	function () {
		flush_rewrite_rules();
	}
);
