<?php
/**
 * Content updates that can be undone.
 *
 * The theme code is versioned in Git, but texts live in the database. Before an update
 * changes texts that the team may have edited, it saves their current values; one click
 * on "Restore" puts them back (Appearance → c10to starter content).
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

/**
 * Expertise text that includes Touch's technology side.
 *
 * @return string
 */
function tc10_campaign_expertise_text() {
	return 'Integrated capabilities across branding, advertising, digital marketing, social media, content and performance, built on product design, technology, data and AI.';
}

/**
 * Capability labels, communication first, then technology.
 *
 * @return string[]
 */
function tc10_campaign_capabilities() {
	return array( 'Branding', 'Advertising', 'Digital marketing', 'Social media', 'Content', 'Performance', 'Product & Technology', 'Data & AI' );
}

/**
 * Who c10to is, in two sentences that search engines and AI assistants can quote.
 *
 * @return string
 */
function tc10_campaign_org_description() {
	return 'c10to is a joint venture between the Brazilian agencies Camisa 10, an award-winning creative communication agency with over 20 years of experience, and Touch, a strategy, design and technology studio. Together they offer brands in Europe integrated creative, communication and technology services.';
}

/**
 * The partner agencies.
 *
 * @return array<int, array{name: string, url: string}>
 */
function tc10_campaign_parents() {
	return array(
		array(
			'name' => 'Camisa 10',
			'url'  => 'https://camisa10.ag/',
		),
		array(
			'name' => 'Touch',
			'url'  => 'https://estudiotouch.com/',
		),
	);
}

/**
 * The campaign update (December 2026): campaign headlines, hero, technology
 * capabilities, agency per case and the organization description.
 *
 * @return array<int, array{0: int|string, 1: string, 2: mixed}> Target, field name, new value.
 */
function tc10_campaign_changes() {
	$changes = array();
	$home    = (int) get_option( 'page_on_front' );
	$starter = tc10_starter_home();

	if ( $home ) {
		foreach ( array( 'hero_eyebrow', 'hero_title', 'hero_intro', 'expertise_headline', 'expertise_text', 'manifesto_headline', 'intl_headline' ) as $name ) {
			$changes[] = array( $home, $name, $starter[ $name ] );
		}

		// Headlines go into the existing arguments, matched by their label; edited texts stay.
		$headlines = array();
		foreach ( $starter['why_arguments'] as $row ) {
			$headlines[ $row['title'] ] = $row['headline'];
		}
		$rows = (array) get_field( 'why_arguments', $home );
		if ( $rows ) {
			foreach ( $rows as $i => $row ) {
				$rows[ $i ] = array(
					'headline' => ! empty( $row['headline'] ) ? $row['headline'] : ( $headlines[ $row['title'] ] ?? '' ),
					'title'    => $row['title'],
					'text'     => $row['text'],
				);
			}
			$changes[] = array( $home, 'why_arguments', $rows );
		}

		// Technology capabilities are added after the existing ones, keeping their images and links.
		$caps   = (array) get_field( 'capabilities', $home, false );
		$labels = array_map( 'strtolower', wp_list_pluck( (array) get_field( 'capabilities', $home ), 'label' ) );
		$rows   = array();
		foreach ( (array) get_field( 'capabilities', $home ) as $row ) {
			$rows[] = array(
				'label' => $row['label'],
				'image' => $row['image'],
				'url'   => $row['url'],
			);
		}
		foreach ( tc10_campaign_capabilities() as $label ) {
			if ( ! in_array( strtolower( $label ), $labels, true ) ) {
				$rows[] = array(
					'label' => $label,
					'image' => '',
					'url'   => '',
				);
			}
		}
		if ( count( $rows ) !== count( $caps ) ) {
			$changes[] = array( $home, 'capabilities', $rows );
		}
	}

	foreach ( tc10_starter_cases() as $case ) {
		if ( empty( $case['agency'] ) ) {
			continue;
		}
		$found = get_posts(
			array(
				'post_type'   => 'case',
				'title'       => $case['title'],
				'post_status' => 'any',
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		if ( $found && ! get_field( 'case_agency', (int) $found[0], false ) ) {
			$changes[] = array( (int) $found[0], 'case_agency', $case['agency'] );
		}
	}

	$changes[] = array( 'option', 'org_description', tc10_campaign_org_description() );
	$changes[] = array( 'option', 'org_parents', tc10_campaign_parents() );

	return $changes;
}

/**
 * Applies the campaign update, after saving the current values.
 *
 * @return int Number of fields changed.
 */
function tc10_apply_campaign_update() {
	$changes  = tc10_campaign_changes();
	$snapshot = get_option( 'tc10_content_snapshot' );

	// The first snapshot is the one worth keeping: it holds the texts from before any update.
	if ( ! $snapshot ) {
		$items = array();
		foreach ( $changes as $change ) {
			list( $target, $name ) = $change;
			$items[]               = array( $target, $name, get_field( $name, $target, false ) );
		}
		update_option(
			'tc10_content_snapshot',
			array(
				'saved' => time(),
				'items' => $items,
			),
			false
		);
	}

	foreach ( $changes as $change ) {
		list( $target, $name, $value ) = $change;
		update_field( $name, $value, $target );
	}
	return count( $changes );
}

/**
 * Puts back the values saved before the campaign update.
 *
 * @return int Number of fields restored.
 */
function tc10_restore_content_snapshot() {
	$snapshot = get_option( 'tc10_content_snapshot' );
	if ( empty( $snapshot['items'] ) ) {
		return 0;
	}
	foreach ( $snapshot['items'] as $item ) {
		list( $target, $name, $value ) = $item;
		if ( null === $value || '' === $value || array() === $value || false === $value ) {
			delete_field( $name, $target );
		} else {
			update_field( $name, $value, $target );
		}
	}
	delete_option( 'tc10_content_snapshot' );
	return count( $snapshot['items'] );
}

/**
 * Update and restore controls, shown on the starter content screen.
 */
function tc10_content_update_panel() {
	if ( isset( $_POST['tc10_campaign_apply'] ) && check_admin_referer( 'tc10_campaign' ) ) {
		$n = tc10_apply_campaign_update();
		/* translators: %d: number of fields. */
		printf( '<div class="notice notice-success"><p>%s</p></div>', esc_html( sprintf( __( 'Campaign update applied to %d fields. The previous texts are saved below.', 'tc10' ), $n ) ) );
	}
	if ( isset( $_POST['tc10_campaign_restore'] ) && check_admin_referer( 'tc10_campaign' ) ) {
		$n = tc10_restore_content_snapshot();
		/* translators: %d: number of fields. */
		printf( '<div class="notice notice-success"><p>%s</p></div>', esc_html( sprintf( __( 'Restored %d fields to the texts from before the update.', 'tc10' ), $n ) ) );
	}

	$snapshot = get_option( 'tc10_content_snapshot' );

	echo '<hr><h2>' . esc_html__( 'Campaign update (December 2026)', 'tc10' ) . '</h2>';
	echo '<p>' . esc_html__( 'Adds the campaign headlines to the ten arguments, the new hero, the Product & Technology and Data & AI capabilities, the agency of each case and the new organization description. The texts it replaces are saved first, so the update can be undone.', 'tc10' ) . '</p>';
	echo '<form method="post">';
	wp_nonce_field( 'tc10_campaign' );
	submit_button( __( 'Apply campaign update', 'tc10' ), 'primary', 'tc10_campaign_apply', false );
	if ( $snapshot ) {
		echo ' ';
		submit_button(
			sprintf(
				/* translators: %s: date and time. */
				__( 'Restore texts saved on %s', 'tc10' ),
				wp_date( get_option( 'date_format' ) . ' H:i', (int) $snapshot['saved'] )
			),
			'secondary',
			'tc10_campaign_restore',
			false
		);
	}
	echo '</form>';
}
