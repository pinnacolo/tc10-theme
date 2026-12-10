<?php
/**
 * Search engines, link previews and AI assistants: meta description, Open Graph,
 * structured data (JSON-LD) and sitemap tweaks.
 *
 * If an SEO plugin (Yoast, Rank Math, SEOPress, AIOSEO) is activated later, the theme
 * steps aside and lets the plugin print these tags, except the FAQ structured data,
 * which comes from the theme's own fields.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether an SEO plugin is handling the meta tags.
 *
 * @return bool
 */
function tc10_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Plain text, trimmed to a length that fits in search results.
 *
 * @param string $text  Text or HTML.
 * @param int    $limit Maximum characters.
 * @return string
 */
function tc10_seo_clean( $text, $limit = 160 ) {
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $text ) ) );
	if ( mb_strlen( $text ) <= $limit ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $limit - 1 );
	$cut = preg_replace( '/\s+\S*$/u', '', $cut );
	return rtrim( $cut, ' ,.;:—-' ) . '…';
}

/**
 * Organization name used in structured data.
 *
 * @return string
 */
function tc10_org_name() {
	$name = function_exists( 'get_field' ) ? (string) get_field( 'org_name', 'option' ) : '';
	return $name ? $name : wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
}

/**
 * Description of the current page.
 *
 * @return string
 */
function tc10_seo_description() {
	$org = function_exists( 'get_field' ) ? (string) get_field( 'org_description', 'option' ) : '';

	if ( is_front_page() ) {
		$text = tc10_field( 'seo_description' );
		$text = $text ? $text : $org;
		$text = $text ? $text : tc10_field( 'expertise_text' );
		$text = $text ? $text : tc10_field( 'hero_intro' );
	} elseif ( is_singular( 'case' ) ) {
		$text = tc10_field( 'seo_description' );
		$text = $text ? $text : tc10_field( 'case_summary' );
		if ( ! $text ) {
			foreach ( (array) tc10_field( 'case_sections' ) as $section ) {
				if ( 'text' === ( $section['acf_fc_layout'] ?? '' ) && ! empty( $section['body'] ) ) {
					$text = $section['body'];
					break;
				}
			}
		}
	} elseif ( is_singular( 'expertise' ) ) {
		$text = tc10_field( 'seo_description' );
		$text = $text ? $text : tc10_field( 'expertise_summary' );
	} elseif ( is_page_template( 'template-our-team.php' ) ) {
		$text = tc10_field( 'seo_description' );
		$text = $text ? $text : tc10_field( 'team_summary' );
	} elseif ( is_post_type_archive( 'case' ) ) {
		$text = tc10_option( 'cases_lead' );
	} elseif ( is_singular() ) {
		$post = get_post();
		$text = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( strip_shortcodes( (string) $post->post_content ), 40, '' );
	} else {
		$text = $org;
	}

	$text = $text ? $text : $org;
	$text = $text ? $text : get_bloginfo( 'description' );
	return tc10_seo_clean( (string) $text );
}

/**
 * Image for link previews: chosen image, then the page's main image, then the default.
 *
 * @return array{url: string, width: int, height: int}
 */
function tc10_seo_image() {
	$id = 0;
	if ( is_front_page() || is_singular( array( 'case', 'expertise' ) ) || is_page_template( 'template-our-team.php' ) ) {
		$id = (int) tc10_field( 'seo_image' );
	}
	if ( ! $id && is_singular( 'expertise' ) ) {
		$id = (int) tc10_field( 'expertise_hero_image' );
	}
	if ( ! $id && is_singular() && has_post_thumbnail() ) {
		$id = (int) get_post_thumbnail_id();
	}
	if ( ! $id && is_front_page() ) {
		$id = (int) tc10_field( 'hero_media_image' );
	}
	if ( ! $id && is_singular( 'case' ) ) {
		$id = (int) tc10_field( 'case_hero_image' );
	}
	if ( ! $id && function_exists( 'get_field' ) ) {
		$id = (int) get_field( 'org_default_image', 'option' );
	}
	if ( $id ) {
		$src = wp_get_attachment_image_src( $id, 'tc10-video' );
		if ( $src ) {
			return array(
				'url'    => $src[0],
				'width'  => (int) $src[1],
				'height' => (int) $src[2],
			);
		}
	}
	return array(
		'url'    => TC10_URI . '/assets/img/og-default.png',
		'width'  => 1200,
		'height' => 630,
	);
}

/**
 * Meta description, Open Graph and Twitter tags.
 */
add_action(
	'wp_head',
	function () {
		if ( tc10_seo_plugin_active() || is_404() ) {
			return;
		}
		$description = tc10_seo_description();
		$image       = tc10_seo_image();
		$title       = wp_get_document_title();
		$url         = is_singular() ? get_permalink() : ( is_post_type_archive( 'case' ) ? get_post_type_archive_link( 'case' ) : home_url( add_query_arg( array() ) ) );

		if ( $description ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
		}
		$tags = array(
			'og:type'        => is_singular( array( 'post' ) ) ? 'article' : 'website',
			'og:site_name'   => tc10_org_name(),
			'og:title'       => $title,
			'og:description' => $description,
			'og:url'         => $url,
			'og:locale'      => str_replace( '-', '_', get_bloginfo( 'language' ) ),
			'og:image'       => $image['url'],
			'og:image:width' => $image['width'],
			'og:image:height' => $image['height'],
		);
		foreach ( $tags as $property => $content ) {
			if ( '' !== (string) $content ) {
				printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( (string) $content ) );
			}
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	},
	2
);

/**
 * Structured data (schema.org JSON-LD), so search engines and AI assistants read who
 * c10to is, what each case is about and the answers in the FAQ without guessing.
 */
add_action(
	'wp_head',
	function () {
		if ( is_404() ) {
			return;
		}
		$home  = home_url( '/' );
		$org   = $home . '#organization';
		$graph = array();

		if ( ! tc10_seo_plugin_active() ) {
			$opt     = function_exists( 'get_field' );
			$alt     = $opt ? array_filter( array_map( 'trim', explode( ',', (string) get_field( 'org_alternate_names', 'option' ) ) ) ) : array();
			$same_as = array();
			foreach ( ( $opt ? (array) get_field( 'org_same_as', 'option' ) : array() ) as $row ) {
				if ( ! empty( $row['url'] ) ) {
					$same_as[] = $row['url'];
				}
			}
			$same_as = array_values( array_unique( array_merge( $same_as, wp_list_pluck( tc10_social_profiles(), 'url' ) ) ) );
			$knows = array_values( array_filter( wp_list_pluck( tc10_capabilities(), 'label' ) ) );

			$parents = array();
			foreach ( ( $opt ? (array) get_field( 'org_parents', 'option' ) : array() ) as $row ) {
				if ( ! empty( $row['name'] ) ) {
					$parents[] = array_filter(
						array(
							'@type' => 'Organization',
							'name'  => $row['name'],
							'url'   => $row['url'] ?? '',
						)
					);
				}
			}

			$graph[] = array_filter(
				array(
					'@type'         => 'Organization',
					'@id'           => $org,
					'name'          => tc10_org_name(),
					'alternateName' => array_values( $alt ),
					'url'           => $home,
					'logo'          => array(
						'@type'  => 'ImageObject',
						'url'    => TC10_URI . '/assets/img/logo-512.png',
						'width'  => 512,
						'height' => 512,
					),
					'description'   => $opt ? tc10_seo_clean( (string) get_field( 'org_description', 'option' ), 500 ) : '',
					'areaServed'    => $opt ? (string) get_field( 'org_area_served', 'option' ) : '',
					'knowsAbout'    => $knows,
					'sameAs'        => $same_as,
					'parentOrganization' => $parents,
				)
			);
			$graph[] = array(
				'@type'      => 'WebSite',
				'@id'        => $home . '#website',
				'url'        => $home,
				'name'       => tc10_org_name(),
				'publisher'  => array( '@id' => $org ),
				'inLanguage' => get_bloginfo( 'language' ),
			);

			if ( is_singular( 'case' ) ) {
				$client  = (string) tc10_field( 'case_client' );
				$image   = tc10_seo_image();
				$graph[] = array_filter(
					array(
						'@type'       => 'CreativeWork',
						'@id'         => get_permalink() . '#work',
						'name'        => wp_strip_all_tags( get_the_title() ),
						'url'         => get_permalink(),
						'description' => tc10_seo_description(),
						'genre'       => (string) tc10_field( 'case_service' ),
						'image'       => $image['url'],
						'creator'     => array_values(
							array_filter(
								array(
									array( '@id' => $org ),
									tc10_case_agency( get_the_ID() ) ? array(
										'@type' => 'Organization',
										'name'  => tc10_case_agency( get_the_ID() ),
									) : null,
								)
							)
						),
						'about'       => $client ? array(
							'@type' => 'Organization',
							'name'  => $client,
						) : null,
						'inLanguage'  => get_bloginfo( 'language' ),
					)
				);
				$graph[] = array(
					'@type'           => 'BreadcrumbList',
					'itemListElement' => array(
						array(
							'@type'    => 'ListItem',
							'position' => 1,
							'name'     => tc10_org_name(),
							'item'     => $home,
						),
						array(
							'@type'    => 'ListItem',
							'position' => 2,
							'name'     => tc10_option( 'cases_title' ),
							'item'     => get_post_type_archive_link( 'case' ),
						),
						array(
							'@type'    => 'ListItem',
							'position' => 3,
							'name'     => wp_strip_all_tags( get_the_title() ),
						),
					),
				);
			}
		}

		if ( is_front_page() ) {
			$questions = array();
			foreach ( (array) tc10_field( 'faq' ) as $row ) {
				if ( ! empty( $row['question'] ) && ! empty( $row['answer'] ) ) {
					$questions[] = array(
						'@type'          => 'Question',
						'name'           => wp_strip_all_tags( $row['question'] ),
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => trim( wp_strip_all_tags( $row['answer'] ) ),
						),
					);
				}
			}
			if ( $questions ) {
				$graph[] = array(
					'@type'      => 'FAQPage',
					'@id'        => $home . '#faq',
					'mainEntity' => $questions,
				);
			}
		}

		if ( $graph ) {
			echo '<script type="application/ld+json">' . wp_json_encode(
				array(
					'@context' => 'https://schema.org',
					'@graph'   => $graph,
				),
				JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
			) . "</script>\n";
		}
	},
	3
);

/**
 * The sitemap (/wp-sitemap.xml) lists pages, cases and articles, but not user
 * profiles, which would expose login names.
 */
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);
