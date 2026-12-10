<?php
/**
 * Template helpers.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prints an inline SVG logo from assets/img.
 *
 * @param string $variant File name without extension (logo-mark, logo-full, logo-stacked…).
 * @param string $class   CSS class.
 */
function tc10_logo( $variant = 'logo-mark', $class = '' ) {
	$file = TC10_DIR . '/assets/img/' . sanitize_file_name( $variant ) . '.svg';
	if ( ! is_readable( $file ) ) {
		return;
	}
	$svg = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$svg = preg_replace( '/<\?xml[^>]*\?>\s*/', '', $svg );
	$svg = preg_replace( '/<title>.*?<\/title>/s', '', $svg );
	$svg = preg_replace( '/\swidth="[^"]*"\sheight="[^"]*"/', '', $svg, 1 );
	$svg = preg_replace( '/<svg /', '<svg class="' . esc_attr( trim( 'logo ' . $class ) ) . '" aria-hidden="true" focusable="false" ', $svg, 1 );
	echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- File shipped with the theme.
}

/**
 * Two-digit number: 1 → 01.
 *
 * @param int $n Number.
 * @return string
 */
function tc10_number( $n ) {
	return sprintf( '%02d', (int) $n );
}

/**
 * Turns a YouTube or Vimeo link into a privacy-friendly embed URL.
 *
 * @param string $url Link to the video page.
 * @return string Empty when the link is not recognised.
 */
function tc10_embed_src( $url ) {
	if ( preg_match( '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m ) ) {
		return 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0';
	}
	if ( preg_match( '~vimeo\.com/(?:video/)?(\d+)(?:/([A-Za-z0-9]+))?~', $url, $m ) ) {
		return 'https://player.vimeo.com/video/' . $m[1] . ( ! empty( $m[2] ) ? '?h=' . $m[2] . '&dnt=1' : '?dnt=1' );
	}
	return '';
}

/**
 * Prints a media slot: embedded video, video file, image, or — while nothing is set — a
 * labelled placeholder that keeps the composition of the layout.
 *
 * @param array $args {
 *     @type int    $image Attachment ID.
 *     @type string $video Video file URL.
 *     @type string $embed YouTube or Vimeo link.
 *     @type string $label Placeholder label.
 *     @type string $size  Image size.
 *     @type string $sizes Value for the sizes attribute.
 *     @type string $class Extra CSS class (also sets the aspect ratio, see main.css).
 *     @type string $title Accessible title for embedded players.
 * }
 */
function tc10_media( $args ) {
	$a = wp_parse_args(
		$args,
		array(
			'image' => 0,
			'video' => '',
			'embed' => '',
			'label' => '',
			'size'  => 'large',
			'sizes' => '(min-width: 1248px) 1200px, calc(100vw - 48px)',
			'class' => '',
			'title' => '',
		)
	);

	$class = trim( 'media ' . $a['class'] );
	$embed = $a['embed'] ? tc10_embed_src( $a['embed'] ) : '';

	if ( $embed ) {
		// The player only loads after consent for embedded videos (inc/consent.php, assets/js/consent.js).
		$provider = false !== strpos( $embed, 'vimeo' ) ? 'Vimeo' : 'YouTube';
		printf(
			'<div class="%1$s media--embed"><iframe data-consent-src="%2$s" title="%3$s" loading="lazy" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>'
			. '<div class="embed-consent"><p>%4$s</p><div class="embed-consent__actions"><button type="button" class="button" data-consent-accept="media">%5$s</button>'
			. '<button type="button" class="link-button" data-cc="show-preferencesModal">%6$s</button></div></div></div>',
			esc_attr( $class ),
			esc_url( $embed ),
			esc_attr( $a['title'] ? $a['title'] : __( 'Video', 'tc10' ) ),
			/* translators: %s: YouTube or Vimeo. */
			esc_html( sprintf( __( 'This video is hosted on %s, which may set cookies when it plays.', 'tc10' ), $provider ) ),
			esc_html__( 'Play video', 'tc10' ),
			esc_html__( 'Cookie settings', 'tc10' )
		);
		return;
	}

	if ( $a['video'] ) {
		$poster = $a['image'] ? wp_get_attachment_image_url( (int) $a['image'], $a['size'] ) : '';
		printf(
			'<div class="%1$s media--video"><video src="%2$s" %3$s autoplay muted loop playsinline preload="metadata"></video></div>',
			esc_attr( $class ),
			esc_url( $a['video'] ),
			$poster ? 'poster="' . esc_url( $poster ) . '"' : ''
		);
		return;
	}

	if ( $a['image'] ) {
		echo '<div class="' . esc_attr( $class ) . '">';
		echo wp_get_attachment_image(
			(int) $a['image'],
			$a['size'],
			false,
			array(
				'sizes'   => $a['sizes'],
				'loading' => 'lazy',
			)
		);
		echo '</div>';
		return;
	}

	printf(
		'<div class="%1$s media--placeholder" aria-hidden="true"><span>%2$s</span></div>',
		esc_attr( $class ),
		esc_html( $a['label'] )
	);
}

/**
 * Prints a media slot from a group of fields named {prefix}_image, {prefix}_video, {prefix}_embed.
 *
 * @param string   $prefix  Field prefix.
 * @param int|null $post_id Post ID.
 * @param array    $args    Same as tc10_media().
 */
function tc10_media_field( $prefix, $post_id = null, $args = array() ) {
	tc10_media(
		array_merge(
			$args,
			array(
				'image' => tc10_field( $prefix . '_image', $post_id ),
				'video' => tc10_field( $prefix . '_video', $post_id ),
				'embed' => tc10_field( $prefix . '_embed', $post_id ),
			)
		)
	);
}

/**
 * Case card used on the listing, on the homepage and under "Next up".
 *
 * @param int    $post_id Case ID.
 * @param string $heading Heading tag.
 */
function tc10_case_card( $post_id, $heading = 'h3' ) {
	$title   = get_the_title( $post_id );
	$client  = (string) tc10_field( 'case_client', $post_id );
	$service = (string) tc10_field( 'case_service', $post_id );
	$meta    = implode( ' · ', array_filter( array( 0 === strcasecmp( $client, $title ) ? '' : $client, $service ) ) );
	$image   = get_post_thumbnail_id( $post_id );
	if ( ! $image ) {
		$image = tc10_field( 'case_hero_image', $post_id );
	}
	$tag = in_array( $heading, array( 'h2', 'h3' ), true ) ? $heading : 'h3';
	?>
	<article class="case-card">
		<a class="case-card__link" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
			<?php
			tc10_media(
				array(
					'image' => $image,
					/* translators: %s: client name. */
					'label' => sprintf( __( '%s / project image', 'tc10' ), $client ? $client : $title ),
					'size'  => 'tc10-card',
					'sizes' => '(min-width: 1248px) 592px, (min-width: 768px) calc(50vw - 32px), calc(100vw - 48px)',
					'class' => 'case-card__media',
				)
			);
			?>
			<div class="case-card__caption">
				<div>
					<<?php echo esc_html( $tag ); ?> class="case-card__title"><?php echo esc_html( $title ); ?></<?php echo esc_html( $tag ); ?>>
					<?php if ( $meta ) : ?>
						<p class="case-card__meta"><?php echo esc_html( $meta ); ?></p>
					<?php endif; ?>
				</div>
				<span class="arrow" aria-hidden="true">→</span>
			</div>
		</a>
	</article>
	<?php
}

/**
 * Article card for the Insights area.
 *
 * @param int $post_id Post ID.
 */
function tc10_insight_card( $post_id ) {
	?>
	<article class="insight-card">
		<a class="insight-card__link" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
			<?php
			tc10_media(
				array(
					'image' => get_post_thumbnail_id( $post_id ),
					'label' => __( 'Article image', 'tc10' ),
					'size'  => 'tc10-card',
					'sizes' => '(min-width: 1248px) 392px, (min-width: 768px) calc(33vw - 24px), calc(100vw - 48px)',
					'class' => 'insight-card__media',
				)
			);
			?>
			<div class="insight-card__caption">
				<h3 class="insight-card__title"><?php echo esc_html( get_the_title( $post_id ) ); ?></h3>
				<p class="insight-card__meta"><?php echo esc_html( get_the_date( '', $post_id ) ); ?></p>
			</div>
		</a>
	</article>
	<?php
}

/**
 * Up to two related cases: the ones picked in the case, otherwise the most recent others.
 *
 * @param int $post_id Case ID.
 * @return int[]
 */
function tc10_related_cases( $post_id ) {
	$picked = tc10_field( 'case_related', $post_id );
	$picked = is_array( $picked ) ? array_values( array_filter( array_map( 'intval', $picked ) ) ) : array();
	if ( count( $picked ) >= 2 ) {
		return array_slice( $picked, 0, 2 );
	}
	$more = get_posts(
		array(
			'post_type'      => 'case',
			'posts_per_page' => 2 - count( $picked ),
			'post__not_in'   => array_merge( array( $post_id ), $picked ),
			'fields'         => 'ids',
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);
	return array_merge( $picked, $more );
}

/**
 * Capabilities from the homepage, also used in the footer.
 *
 * @return array<int, array{label: string, image: mixed, url: string}>
 */
function tc10_capabilities() {
	$front = (int) get_option( 'page_on_front' );
	$rows  = $front ? tc10_field( 'capabilities', $front ) : null;
	if ( $front && function_exists( 'pll_get_post' ) ) {
		$translated = pll_get_post( $front );
		if ( $translated ) {
			$rows = tc10_field( 'capabilities', $translated );
		}
	}
	return is_array( $rows ) ? $rows : array();
}

/**
 * Number, label and headline of one of the ten arguments shown as its own section
 * (08 Expertise, 09 Statement, 10 International). With a campaign headline, the label
 * moves next to the number and the headline becomes the title.
 *
 * @param int    $number  Argument number.
 * @param string $prefix  Field prefix (expertise, manifesto, intl).
 * @param string $tag     Heading tag.
 * @param string $class   Heading class.
 * @param string $id      Heading id.
 */
function tc10_numbered_heading( $number, $prefix, $tag = 'h2', $class = 'h2', $id = '' ) {
	$label    = (string) tc10_field( $prefix . '_title' );
	$headline = (string) tc10_field( $prefix . '_headline' );
	$title    = $headline ? $headline : $label;
	echo '<p class="eyebrow eyebrow--number">' . esc_html( tc10_number( $number ) );
	if ( $headline && $label ) {
		echo ' <span class="eyebrow__label">' . esc_html( $label ) . '</span>';
	}
	echo '</p>';
	printf(
		'<%1$s class="%2$s"%3$s>%4$s</%1$s>',
		tag_escape( $tag ),
		esc_attr( $class ),
		$id ? ' id="' . esc_attr( $id ) . '"' : '',
		esc_html( $title )
	);
}

/**
 * Name of the partner agency that did a case.
 *
 * @param int $post_id Case ID.
 * @return string Empty when not set.
 */
function tc10_case_agency( $post_id ) {
	$names = array(
		'camisa10' => 'Camisa 10',
		'touch'    => 'Touch',
		'both'     => 'Camisa 10 & Touch',
	);
	$value = (string) tc10_field( 'case_agency', $post_id );
	return $names[ $value ] ?? '';
}

/**
 * Address of the Our team page (the page that uses the "Our team" template).
 *
 * @return string Empty when there is no such page.
 */
function tc10_team_url() {
	static $url = null;
	if ( null === $url ) {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => 'template-our-team.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		$id  = $pages ? (int) $pages[0] : 0;
		if ( $id && function_exists( 'pll_get_post' ) && pll_get_post( $id ) ) {
			$id = (int) pll_get_post( $id );
		}
		$url = $id ? (string) get_permalink( $id ) : '';
	}
	return $url;
}

/**
 * Social media profiles from c10to settings → Social media.
 *
 * @return array<int, array{network: string, url: string}>
 */
function tc10_social_profiles() {
	$rows = function_exists( 'get_field' ) ? get_field( 'social_links', 'option' ) : array();
	$out  = array();
	foreach ( (array) $rows as $row ) {
		if ( ! empty( $row['url'] ) && ! empty( $row['network'] ) ) {
			$out[] = array(
				'network' => (string) $row['network'],
				'url'     => (string) $row['url'],
			);
		}
	}
	return $out;
}

/**
 * Inline icon of a social network (24 × 24, drawn with the text colour).
 *
 * @param string $network instagram, linkedin, facebook, youtube, tiktok or x.
 * @return string SVG markup.
 */
function tc10_social_icon( $network ) {
	$cut   = 'fill="var(--c-bg)"';
	$icons = array(
		'instagram' => '<rect x="1.5" y="1.5" width="21" height="21" rx="5.5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="4.8" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="17.6" cy="6.4" r="1.3" fill="currentColor"/>',
		'linkedin'  => '<rect x="1" y="1" width="22" height="22" rx="2" fill="currentColor"/><circle cx="7.1" cy="7.1" r="1.75" ' . $cut . '/><rect x="5.6" y="9.7" width="3" height="8.6" ' . $cut . '/><path d="M10.7 9.7h2.9v1.3c.5-.9 1.6-1.5 3-1.5 2.4 0 3.4 1.5 3.4 4.1v4.7h-3v-4.2c0-1.2-.4-1.9-1.4-1.9-1.1 0-1.9.8-1.9 2.1v4h-3z" ' . $cut . '/>',
		'facebook'  => '<circle cx="12" cy="12" r="11" fill="currentColor"/><path d="M13.3 23v-8.4h2.6l.4-3.1h-3v-2c0-.9.3-1.5 1.6-1.5h1.6V5.3c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.3H7.7v3.1h2.6V23z" ' . $cut . '/>',
		'youtube'   => '<rect x="1" y="4" width="22" height="16" rx="4.5" fill="currentColor"/><path d="M10 8.6v6.8l5.8-3.4z" ' . $cut . '/>',
		'tiktok'    => '<path d="M14 2.5v12.3a3.8 3.8 0 1 1-3.8-3.8" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><path d="M14 2.5c.4 2.9 2.4 4.8 5.5 5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>',
		'x'         => '<path d="M3.5 3h4.8l12.2 18h-4.8z" fill="currentColor"/><path d="M19.6 3 13.4 10M4.4 21l6.2-7" stroke="currentColor" stroke-width="1.9"/>',
	);
	if ( ! isset( $icons[ $network ] ) ) {
		return '';
	}
	return '<svg class="social__icon" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false">' . $icons[ $network ] . '</svg>';
}

/**
 * Social media icons of the footer. Nothing is printed while no profile is filled in.
 */
function tc10_social_links() {
	$names    = array(
		'instagram' => 'Instagram',
		'linkedin'  => 'LinkedIn',
		'facebook'  => 'Facebook',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
		'x'         => 'X',
	);
	$profiles = array_filter(
		tc10_social_profiles(),
		function ( $p ) use ( $names ) {
			return isset( $names[ $p['network'] ] );
		}
	);
	if ( ! $profiles ) {
		return;
	}
	echo '<ul class="social" aria-label="' . esc_attr__( 'Social media', 'tc10' ) . '">';
	foreach ( $profiles as $p ) {
		printf(
			'<li><a class="social__link" href="%1$s" rel="noopener me" target="_blank">%2$s<span class="screen-reader-text">%3$s</span></a></li>',
			esc_url( $p['url'] ),
			tc10_social_icon( $p['network'] ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed markup above.
			/* translators: 1: organization name, 2: social network, e.g. Instagram. */
			esc_html( sprintf( __( '%1$s on %2$s (opens in a new tab)', 'tc10' ), tc10_org_name(), $names[ $p['network'] ] ) )
		);
	}
	echo '</ul>';
}

/**
 * Media set on a page through the {prefix}_image / _video / _embed fields.
 *
 * @param string   $prefix  Field prefix.
 * @param int|null $post_id Post ID.
 * @return array{image: mixed, video: mixed, embed: mixed}|null Null when none is set.
 */
function tc10_media_values( $prefix, $post_id = null ) {
	$values = array(
		'image' => tc10_field( $prefix . '_image', $post_id ),
		'video' => tc10_field( $prefix . '_video', $post_id ),
		'embed' => tc10_field( $prefix . '_embed', $post_id ),
	);
	return array_filter( $values ) ? $values : null;
}

/**
 * What an expertise page borrows from its featured case when its own fields are empty:
 * the short summary, the main media (or the featured image) and the two images of the
 * first image pair of the story.
 *
 * @param int $case_id Case ID.
 * @return array{text: string, main: array|null, one: array|null, two: array|null, label: string, one_label: string, two_label: string}
 */
function tc10_case_showcase( $case_id ) {
	$out = array(
		'text'      => (string) tc10_field( 'case_summary', $case_id ),
		'main'      => tc10_media_values( 'case_hero', $case_id ),
		'one'       => null,
		'two'       => null,
		'label'     => '',
		'one_label' => '',
		'two_label' => '',
	);
	if ( ! $out['main'] && get_post_thumbnail_id( $case_id ) ) {
		$out['main'] = array( 'image' => get_post_thumbnail_id( $case_id ) );
	}
	$client = (string) tc10_field( 'case_client', $case_id );
	/* translators: %s: client or case name. */
	$out['label'] = sprintf( __( '%s / key visual or film still', 'tc10' ), $client ? $client : get_the_title( $case_id ) );

	foreach ( (array) tc10_field( 'case_sections', $case_id ) as $section ) {
		if ( 'media_pair' !== ( $section['acf_fc_layout'] ?? '' ) ) {
			continue;
		}
		$one              = array_filter( array( 'image' => $section['large_image'] ?? 0, 'video' => $section['large_video'] ?? '' ) );
		$two              = array_filter( array( 'image' => $section['small_image'] ?? 0, 'video' => $section['small_video'] ?? '' ) );
		$out['one']       = $one ? $one : null;
		$out['two']       = $two ? $two : null;
		$out['one_label'] = (string) ( $section['large_label'] ?? '' );
		$out['two_label'] = (string) ( $section['small_label'] ?? '' );
		break;
	}
	return $out;
}
