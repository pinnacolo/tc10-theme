<?php
/**
 * Secure Custom Fields integration: field groups stored in the theme, settings page and helpers.
 *
 * Field groups live in /acf-json, so they are versioned with the theme in Git.
 * When a field group is edited in the admin, SCF writes the change back to that folder.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

/**
 * Where SCF saves and reads the field groups.
 */
add_filter(
	'acf/settings/save_json',
	function () {
		return TC10_DIR . '/acf-json';
	}
);
add_filter(
	'acf/settings/load_json',
	function ( $paths ) {
		$paths[] = TC10_DIR . '/acf-json';
		return $paths;
	}
);

/**
 * Site settings page (Appearance-level content shared by every page).
 */
add_action(
	'acf/init',
	function () {
		if ( function_exists( 'acf_add_options_page' ) ) {
			acf_add_options_page(
				array(
					'page_title' => __( 'c10to settings', 'tc10' ),
					'menu_title' => __( 'c10to settings', 'tc10' ),
					'menu_slug'  => 'tc10-settings',
					'capability' => 'edit_theme_options',
					'icon_url'   => 'dashicons-admin-site-alt3',
					'position'   => 59,
					'redirect'   => false,
				)
			);
		}
	}
);

/**
 * The homepage and the cases are built only from fields, so they open in the classic
 * edit screen, where the fields take the whole page instead of a collapsed panel.
 */
add_filter(
	'use_block_editor_for_post',
	function ( $use, $post ) {
		if ( ! $post ) {
			return $use;
		}
		if ( in_array( $post->post_type, array( 'case', 'expertise' ), true ) || 'template-our-team.php' === get_page_template_slug( $post ) ) {
			return false;
		}
		$front = (int) get_option( 'page_on_front' );
		$ids   = array( $front );
		if ( $front && function_exists( 'pll_get_post_translations' ) ) {
			$ids = array_merge( $ids, array_values( pll_get_post_translations( $front ) ) );
		}
		return in_array( (int) $post->ID, array_map( 'intval', $ids ), true ) ? false : $use;
	},
	10,
	2
);
add_filter(
	'use_block_editor_for_post_type',
	function ( $use, $post_type ) {
		return in_array( $post_type, array( 'case', 'expertise' ), true ) ? false : $use;
	},
	10,
	2
);

/**
 * Warns administrators when Secure Custom Fields is not active.
 */
add_action(
	'admin_notices',
	function () {
		if ( function_exists( 'get_field' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( 'The c10to theme needs the free Secure Custom Fields plugin (Plugins → Add New → “Secure Custom Fields”) to edit the site content.', 'tc10' )
		);
	}
);

/**
 * Reads a field of a post (or of the current post).
 *
 * @param string   $name    Field name.
 * @param int|null $post_id Post ID. Defaults to the current post.
 * @return mixed Null when the field is empty or SCF is not active.
 */
function tc10_field( $name, $post_id = null ) {
	if ( ! function_exists( 'get_field' ) ) {
		return null;
	}
	$value = get_field( $name, $post_id ? $post_id : false );
	if ( '' === $value || false === $value || array() === $value ) {
		return null;
	}
	return $value;
}

/**
 * Option names that hold text shown to visitors. With Polylang, they appear in
 * Languages → Translations, so each language can have its own wording.
 *
 * @return string[]
 */
function tc10_translatable_options() {
	return array( 'cases_title', 'cases_lead', 'cases_note', 'cases_next_title', 'contact_eyebrow', 'contact_title', 'contact_consent', 'contact_success', 'newsletter_consent', 'newsletter_success' );
}

/**
 * Default wording of the settings, used until they are filled in.
 *
 * @param string $name Option name.
 * @return mixed
 */
function tc10_option_default( $name ) {
	$defaults = array(
		'cases_title'        => __( 'Discover our work', 'tc10' ),
		'cases_lead'         => '',
		'cases_note'         => __( 'Explore the cases below.', 'tc10' ),
		'cases_next_title'   => __( 'Next up', 'tc10' ),
		'contact_eyebrow'    => __( 'Contact', 'tc10' ),
		'contact_title'      => __( 'Get in touch', 'tc10' ),
		'contact_consent'    => __( 'I have read the privacy policy.', 'tc10' ),
		'contact_success'    => __( 'Thank you. We will get back to you soon.', 'tc10' ),
		'newsletter_consent' => __( 'I agree to receive the newsletter and can unsubscribe at any time.', 'tc10' ),
		'newsletter_success' => __( 'Thank you for subscribing.', 'tc10' ),
		'newsletter_show'    => true,
	);
	return $defaults[ $name ] ?? '';
}

/**
 * Reads a site setting, translated by Polylang when it is active.
 *
 * @param string $name Option name.
 * @return mixed
 */
function tc10_option( $name ) {
	$value = function_exists( 'get_field' ) ? get_field( $name, 'option' ) : null;
	if ( null === $value || '' === $value ) {
		return tc10_option_default( $name );
	}
	if ( is_string( $value ) && function_exists( 'pll__' ) && in_array( $name, tc10_translatable_options(), true ) ) {
		return pll__( $value );
	}
	return $value;
}

/**
 * Registers the settings wording with Polylang (Languages → Translations).
 */
add_action(
	'admin_init',
	function () {
		if ( ! function_exists( 'pll_register_string' ) || ! function_exists( 'get_field' ) ) {
			return;
		}
		foreach ( tc10_translatable_options() as $name ) {
			$value = get_field( $name, 'option' );
			if ( is_string( $value ) && '' !== $value ) {
				pll_register_string( $name, $value, 'c10to', strlen( $value ) > 80 );
			}
		}
	}
);
