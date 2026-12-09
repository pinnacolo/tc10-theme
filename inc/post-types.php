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
