<?php
/**
 * Starter content: fills the site with the content of the Figma wireframe and the
 * C10 portfolio, in one click (Appearance → c10to starter content).
 *
 * Safe to run more than once: it creates missing pages and cases, and only fills
 * fields that are still empty. It never overwrites what the team has edited.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

/**
 * Homepage content.
 *
 * @return array<string, mixed>
 */
function tc10_starter_home() {
	return array(
		'hero_eyebrow'    => 'Creative Business Collective',
		'hero_title'      => "When Creativity\nMeets Technology.",
		'hero_intro'      => 'Meet C10 and Touch, a group that brings together creativity, technology, and innovation to deliver smart solutions and meaningful results for brands.',
		'hero_link'       => array(
			'title'  => 'View our work',
			'url'    => (string) get_post_type_archive_link( 'case' ),
			'target' => '',
		),
		'why_title'       => 'Why partner with us',
		'why_arguments'   => array(
			array(
				'headline' => 'Experience At The Top.',
				'title'    => 'Senior-Level Involvement',
				'text'  => 'Direct access to the agency’s founders and creative leadership, ensuring senior expertise at every stage of the project.',
			),
			array(
				'headline' => 'Fast Thinking. Faster Acting.',
				'title'    => 'Agility and Flexibility',
				'text'  => 'Faster decision-making, streamlined processes, and the ability to adapt quickly to changing needs and priorities.',
			),
			array(
				'headline' => 'Big Ideas. Smart Investment.',
				'title'    => 'Cost-Effective Excellence',
				'text'  => 'High-quality strategic and creative work with a more efficient cost structure than many large international agencies.',
			),
			array(
				'headline' => 'A Different Way of Seeing.',
				'title'    => 'Fresh Perspectives',
				'text'  => 'A different cultural point of view that brings new ideas, unexpected insights, and creative solutions.',
			),
			array(
				'headline' => 'Creativity in Our DNA.',
				'title'    => 'Strong Creative Culture',
				'text'  => 'Brazil has a vibrant creative industry, recognized worldwide for its originality, resourcefulness, and ability to turn challenges into opportunities.',
			),
			array(
				'headline' => 'Made Around Your Needs.',
				'title'    => 'Tailored Solutions',
				'text'  => 'No one-size-fits-all approach. Every strategy and execution is designed around the client’s specific goals and challenges.',
			),
			array(
				'headline' => 'Closer by Design.',
				'title'    => 'Closer Partnerships',
				'text'  => 'A more personal, collaborative relationship, with direct communication and greater involvement from decision-makers.',
			),
		),
		'expertise_headline' => 'Many Skills. One Vision.',
		'expertise_title' => 'Multidisciplinary Expertise',
		'expertise_text'  => tc10_campaign_expertise_text(),
		'capabilities'    => array_map(
			function ( $label ) {
				return array(
					'label' => $label,
					'image' => '',
					'url'   => '',
				);
			},
			tc10_campaign_capabilities()
		),
		'manifesto_headline' => 'Making More With Less.',
		'manifesto_title' => 'Resourcefulness and Problem-Solving',
		'manifesto_text'  => 'The ability to do more with less, combining strategic thinking, creativity, and efficient resource allocation.',
		'intl_headline'   => 'Brazilian Soul. Global Vision.',
		'intl_title'      => 'International Mindset, Brazilian Creativity',
		'intl_text'       => 'Global ambitions combined with a distinctive creative perspective, cultural versatility, and the ability to connect with diverse audiences.',
		'team_title'      => 'Our team',
		'clients_title'   => 'Clients',
		'clients'         => array_map(
			function ( $name ) {
				return array(
					'name' => $name,
					'logo' => '',
					'url'  => '',
				);
			},
			array( 'Norwegian Seafood', 'Enel', 'Vichy', 'Porto do Açu', 'Silimed', 'Sapore', 'Plastlabor', 'New Technologies Swiss' )
		),
		'insights_show'   => 1,
		'insights_title'  => 'Insights',
	);
}

/**
 * Cases, in the order of the wireframe.
 *
 * @return array<int, array<string, mixed>>
 */
function tc10_starter_cases() {
	$text = function ( $heading, $body ) {
		return array(
			'acf_fc_layout' => 'text',
			'heading'       => $heading,
			'body'          => $body,
		);
	};
	$pair = function ( $arrangement, $small, $large ) {
		return array(
			'acf_fc_layout' => 'media_pair',
			'arrangement'   => $arrangement,
			'small_label'   => $small,
			'large_label'   => $large,
		);
	};

	return array(
		array(
			'title'    => 'Father’s Day / World Cup',
			'agency'   => 'camisa10',
			'client'   => 'Norwegian Seafood',
			'service'  => 'Integrated campaign',
			'summary'  => 'Leveraging Haaland’s popularity in Brazil to reinforce the premium positioning of Norwegian Seafood’s cod.',
			'sections' => array(
				$text( 'Connecting tradition with Father’s Day', "The idea was to leverage Haaland’s popularity in Brazil to reinforce the premium positioning of Norwegian Seafood’s cod.\n\nThe headline connects the product’s origin and tradition with Father’s Day, turning the occasion into a new opportunity to drive consumption and build a closer connection with the audience." ),
				$pair( 'small-left', 'Campaign key visual', 'Out-of-home campaign' ),
				$text( 'Taking the campaign beyond the screen', "We partnered with food-focused websites, such as Tudo Gostoso, to share recipes and run campaign banners.\n\nWe created a PR activation on the beach, recreating the traditional Viking rowing ritual on the day of the France vs. Norway match. That same week, we extended the campaign’s reach with a video displayed on a large building facade on Rua Princesa Isabel, in Copacabana.\n\nThe activation generated significant earned media coverage across major outlets, including CazéTV, SporTV, and Globo’s news programs." ),
				$pair( 'small-right', 'Building facade video', 'Viking rowing activation' ),
				$text( 'Food influencers and content', "We partnered with a squad of four food influencers to expand the campaign’s reach and create relevant, authentic content.\n\nEight pieces of content were delivered: four reels, one TikTok, two story packages and one bonus short." ),
				array(
					'acf_fc_layout' => 'highlight',
					'statement'     => '708K+ accounts reached',
					'detail'        => '952K+ views · 6,341 content interactions',
					'label'         => 'Influencer results',
				),
				$pair( 'small-left', 'Social media content', 'Food influencer campaign' ),
				$text( 'Results', 'The campaign exceeded its targets for reach, video views and clicks.' ),
				array(
					'acf_fc_layout' => 'results',
					'heading'       => 'Key results',
					'metrics'       => array(
						array(
							'label'  => 'Reach',
							'value'  => '2.6M',
							'uplift' => '+73%',
							'target' => 'Target: 1.5M',
						),
						array(
							'label'  => 'Video views',
							'value'  => '587,851',
							'uplift' => '+35%',
							'target' => 'Target: 433,333',
						),
						array(
							'label'  => 'Clicks',
							'value'  => '102K',
							'uplift' => '+45%',
							'target' => 'Target: 70K',
						),
					),
					'note'          => '',
				),
			),
		),
		array(
			'title'   => 'Porto do Açu',
			'agency'   => 'touch',
			'client'  => 'Porto do Açu',
			'service' => 'Digital experience',
		),
		array(
			'title'    => 'Ocean Centres',
			'agency'   => 'camisa10',
			'client'   => 'Ocean Centres',
			'service'  => 'Brand and visual identity',
			'summary'  => 'Brand and complete visual identity for a UN Global Compact programme on ocean safety and protection.',
			'sections' => array(
				$text( 'Ocean safety at the heart of ESG', "Ocean Centres is a program developed by the UN Global Compact’s Ocean Stewardship Coalition and the Lloyd’s Register Foundation. The initiative aims to place ocean safety and protection at the heart of corporate ESG practices, supporting businesses, governments, and other stakeholders committed to the growth of ocean economies across the Global South.\n\nCamisa 10 was responsible for developing the program’s brand and complete visual identity." ),
				$pair( 'small-left', 'Logo', 'Visual identity' ),
				$text( 'A symbol of protection', "Incorporating the initials “O” and “C” from Ocean Centres into its design, the logo also evokes a seashell, a symbol of protection, safety, care, and nature.\n\nLocal signatures were created for the regions where projects are developed." ),
			),
		),
		array(
			'title'   => 'Fórmula Enel',
			'agency'   => 'touch',
			'client'  => 'Enel',
			'service' => 'Internal communication / gamification',
		),
		array(
			'title'    => 'Facing The Sun',
			'agency'   => 'camisa10',
			'client'   => 'Vichy',
			'service'  => 'Creative activation',
			'summary'  => 'Customized packaging that showed the effects of UV rays on unprotected skin.',
			'sections' => array(
				$text( 'An experiment in plain sight', "To generate earned media for the launch of Vichy’s Capital Soleil sunscreen, we created customized packaging featuring influencers’ faces. After a week of sun exposure, one side visibly deteriorated, illustrating the effects of UV rays on unprotected skin.\n\nThe influencers shared the experiment widely, boosting the campaign’s visibility and helping establish Capital Soleil as the brand’s leading franchise." ),
				$pair( 'small-right', 'Customized packaging', 'Influencer content' ),
			),
		),
		array(
			'title'   => 'Plastlabor',
			'client'  => 'Plastlabor',
			'service' => 'Identity, communication and website',
		),
		array(
			'title'    => 'Trust Is Everything',
			'agency'   => 'camisa10',
			'client'   => 'Silimed',
			'service'  => 'Integrated campaign',
			'summary'  => 'A 360° campaign built around the concept of “Trust” and female empowerment.',
			'sections' => array(
				$text( 'Trust and female empowerment', "To reinforce Silimed’s market leadership, we developed a 360° campaign built around the concept of “Trust” and female empowerment, featuring a film and social media adaptations.\n\nThe campaign was also tailored to strengthen the brand’s presence in international markets." ),
				$pair( 'small-left', 'Campaign film', 'Social media adaptations' ),
				$text( 'Results', 'Despite using two highly targeted audience segments — surgeons and potential end consumers — we achieved strong results across the platforms and in post-click performance, driving meaningful user engagement on the brand’s website.' ),
				array(
					'acf_fc_layout' => 'results',
					'heading'       => 'Key results',
					'metrics'       => array(
						array(
							'label'  => 'Reach',
							'value'  => '2.9M',
							'uplift' => '',
							'target' => '',
						),
						array(
							'label'  => 'Video views',
							'value'  => '1.6M',
							'uplift' => '',
							'target' => '',
						),
					),
					'note'          => '',
				),
			),
		),
		array(
			'title'   => 'Sapore',
			'agency'   => 'touch',
			'client'  => 'Sapore',
			'service' => 'Corporate website',
		),
		array(
			'title'    => 'New Technologies Swiss',
			'agency'   => 'camisa10',
			'client'   => 'New Technologies Swiss',
			'service'  => 'Brand identity',
			'summary'  => 'A clean, minimalist identity for a Swiss engineering solutions company.',
			'sections' => array(
				$text( 'Precision, in a letter', 'New Technologies Swiss is an engineering solutions company. We developed a clean, minimalist brand identity in which the letter “T” in Technologies also evokes the Swiss flag, a symbol of quality, reliability, and precision.' ),
				$pair( 'small-right', 'Logo', 'Brand applications' ),
			),
		),
		array(
			'title'   => 'Porto de Luanda',
			'agency'   => 'touch',
			'client'  => 'Porto de Luanda',
			'service' => 'Corporate website',
		),
	);
}

/**
 * Site settings.
 *
 * @return array<string, mixed>
 */
function tc10_starter_options() {
	return array(
		'cases_title'      => 'Discover our work',
		'cases_lead'       => 'Integrated capabilities across branding, advertising, digital marketing, social media, content, and performance.',
		'cases_note'       => 'Explore the cases below.',
		'cases_next_title' => 'Next up',
		'contact_eyebrow'  => 'Contact',
		'contact_title'    => 'Get in touch',
		'contact_consent'  => 'I have read the privacy policy.',
		'newsletter_show'  => 1,
		'org_name'         => 'c10to',
		'org_alternate_names' => 'Touch & Camisa 10, Creative Business Collective',
		'org_description'  => tc10_campaign_org_description(),
		'org_parents'      => tc10_campaign_parents(),
		'org_area_served'  => 'Europe',
	);
}

/**
 * Sets a field only when it is still empty.
 *
 * @param string     $name    Field name.
 * @param mixed      $value   Value.
 * @param int|string $post_id Post ID or 'option'.
 * @return bool True when the field was written.
 */
function tc10_starter_set( $name, $value, $post_id ) {
	$current = get_field( $name, $post_id, false );
	if ( null !== $current && '' !== $current && false !== $current && array() !== $current ) {
		return false;
	}
	update_field( $name, $value, $post_id );
	return true;
}

/**
 * Creates or completes the homepage, the cases and the settings.
 *
 * @return array{created: int, filled: int}
 */
function tc10_import_starter_content() {
	$created = 0;
	$filled  = 0;

	// Cases first, so the homepage link to the listing resolves.
	foreach ( tc10_starter_cases() as $i => $case ) {
		$existing = get_posts(
			array(
				'post_type'   => 'case',
				'title'       => $case['title'],
				'post_status' => 'any',
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		$id       = $existing ? (int) $existing[0] : 0;
		if ( ! $id ) {
			$id = (int) wp_insert_post(
				array(
					'post_type'   => 'case',
					'post_title'  => $case['title'],
					'post_status' => 'publish',
					'menu_order'  => $i,
				)
			);
			++$created;
		}
		if ( ! $id ) {
			continue;
		}
		$fields = array(
			'case_client'   => $case['client'],
			'case_service'  => $case['service'],
			'case_agency'   => $case['agency'] ?? '',
			'case_summary'  => $case['summary'] ?? '',
			'case_sections' => $case['sections'] ?? array(),
		);
		foreach ( $fields as $name => $value ) {
			if ( $value && tc10_starter_set( $name, $value, $id ) ) {
				++$filled;
			}
		}
	}

	// Homepage.
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home || 'page' !== get_option( 'show_on_front' ) ) {
		$home = (int) wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_title'  => 'Home',
				'post_status' => 'publish',
			)
		);
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
		++$created;
	}
	foreach ( tc10_starter_home() as $name => $value ) {
		if ( tc10_starter_set( $name, $value, $home ) ) {
			++$filled;
		}
	}

	// Articles page for Insights, when there is none.
	if ( ! get_option( 'page_for_posts' ) ) {
		$blog = (int) wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_title'  => 'Insights',
				'post_status' => 'publish',
			)
		);
		update_option( 'page_for_posts', $blog );
		++$created;
	}

	$pages    = tc10_import_starter_pages( $home );
	$created += $pages['created'];
	$filled  += $pages['filled'];

	foreach ( tc10_starter_options() as $name => $value ) {
		if ( tc10_starter_set( $name, $value, 'option' ) ) {
			++$filled;
		}
	}

	flush_rewrite_rules();

	return array(
		'created' => $created,
		'filled'  => $filled,
	);
}

/**
 * Creates or completes the expertise pages and the Our team page, and links the
 * capabilities of the homepage to the expertise pages.
 *
 * @param int $home Homepage ID.
 * @return array{created: int, filled: int}
 */
function tc10_import_starter_pages( $home ) {
	$created = 0;
	$filled  = 0;
	$ids     = array();

	foreach ( tc10_starter_expertise() as $page ) {
		$found = get_posts(
			array(
				'post_type'   => 'expertise',
				'name'        => $page['slug'],
				'post_status' => 'any',
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		$id    = $found ? (int) $found[0] : 0;
		if ( ! $id ) {
			$id = (int) wp_insert_post(
				array(
					'post_type'   => 'expertise',
					'post_title'  => $page['title'],
					'post_name'   => $page['slug'],
					'post_status' => 'publish',
					'menu_order'  => $page['order'],
				)
			);
			++$created;
		}
		if ( $id ) {
			$ids[ $page['slug'] ] = $id;
		}
	}

	// Fields after every page exists, so the links between them resolve.
	foreach ( tc10_starter_expertise() as $page ) {
		$id = $ids[ $page['slug'] ] ?? 0;
		if ( ! $id ) {
			continue;
		}
		$fields = $page['fields'];
		if ( $page['case'] ) {
			$case = get_page_by_path( $page['case'], OBJECT, 'case' );
			if ( $case ) {
				$fields['expertise_featured_case'] = $case->ID;
			}
		}
		$fields['expertise_related'] = array_values( array_filter( array_map( fn( $slug ) => $ids[ $slug ] ?? 0, $page['related'] ) ) );
		foreach ( $fields as $name => $value ) {
			if ( $value && tc10_starter_set( $name, $value, $id ) ) {
				++$filled;
			}
		}
	}

	// Our team.
	$team  = tc10_starter_team();
	$found = get_posts(
		array(
			'post_type'   => 'page',
			'post_status' => 'any',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'  => 'template-our-team.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	$id    = $found ? (int) $found[0] : 0;
	if ( ! $id ) {
		$id = (int) wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_title'  => $team['title'],
				'post_name'   => 'our-team',
				'post_status' => 'publish',
				'meta_input'  => array( '_wp_page_template' => 'template-our-team.php' ),
			)
		);
		++$created;
	}
	if ( $id ) {
		foreach ( $team['fields'] as $name => $value ) {
			if ( $value && tc10_starter_set( $name, $value, $id ) ) {
				++$filled;
			}
		}
	}

	// Capability tiles without a link point to the expertise page of the same name.
	$rows = $home ? get_field( 'capabilities', $home, false ) : null;
	if ( is_array( $rows ) && $rows ) {
		$by_title = array();
		foreach ( $ids as $page_id ) {
			$by_title[ strtolower( (string) get_post_field( 'post_title', $page_id ) ) ] = $page_id;
		}
		$changed = false;
		$caps    = get_field( 'capabilities', $home );
		foreach ( (array) $caps as $i => $cap ) {
			$key = strtolower( trim( (string) ( $cap['label'] ?? '' ) ) );
			if ( empty( $cap['url'] ) && isset( $by_title[ $key ] ) ) {
				$caps[ $i ]['url'] = get_permalink( $by_title[ $key ] );
				$changed           = true;
				++$filled;
			}
		}
		if ( $changed ) {
			update_field( 'capabilities', $caps, $home );
		}
	}

	return array(
		'created' => $created,
		'filled'  => $filled,
	);
}

/**
 * Admin screen: Appearance → c10to starter content.
 */
add_action(
	'admin_menu',
	function () {
		add_theme_page(
			__( 'c10to starter content', 'tc10' ),
			__( 'c10to starter content', 'tc10' ),
			'edit_theme_options',
			'tc10-starter',
			'tc10_starter_screen'
		);
	}
);

/**
 * Renders the starter content screen and runs the import.
 */
function tc10_starter_screen() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>' . esc_html__( 'c10to starter content', 'tc10' ) . '</h1>';

	if ( ! function_exists( 'update_field' ) ) {
		echo '<div class="notice notice-error"><p>' . esc_html__( 'Activate the Secure Custom Fields plugin first.', 'tc10' ) . '</p></div></div>';
		return;
	}

	if ( isset( $_POST['tc10_import'] ) && check_admin_referer( 'tc10_import' ) ) {
		$result = tc10_import_starter_content();
		printf(
			'<div class="notice notice-success"><p>%s</p></div>',
			esc_html(
				sprintf(
					/* translators: 1: items created, 2: fields filled. */
					__( 'Done: %1$d items created and %2$d fields filled.', 'tc10' ),
					$result['created'],
					$result['filled']
				)
			)
		);
	}

	echo '<p>' . esc_html__( 'Creates the homepage, the ten cases from the wireframe, the eight expertise pages, the Our team page and the site settings, with the texts from the Figma file and the portfolio. Fields that already have content are never changed, so it is safe to run again.', 'tc10' ) . '</p>';
	echo '<form method="post">';
	wp_nonce_field( 'tc10_import' );
	submit_button( __( 'Import starter content', 'tc10' ), 'primary', 'tc10_import' );
	echo '</form>';
	tc10_content_update_panel();
	echo '</div>';
}
