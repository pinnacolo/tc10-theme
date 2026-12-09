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
		printf(
			'<div class="%1$s media--embed"><iframe src="%2$s" title="%3$s" loading="lazy" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe></div>',
			esc_attr( $class ),
			esc_url( $embed ),
			esc_attr( $a['title'] ? $a['title'] : __( 'Video', 'tc10' ) )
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
