<?php
/**
 * Expertise page (Branding, Advertising, Digital marketing…), from the Figma page
 * "TC10 — 9 new pages · desktop + mobile".
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$tc10_id       = get_the_ID();
	$tc10_title    = get_the_title();
	$tc10_services = (array) tc10_field( 'expertise_services' );
	$tc10_case     = (int) tc10_field( 'expertise_featured_case' );
	$tc10_case     = $tc10_case && 'publish' === get_post_status( $tc10_case ) ? $tc10_case : 0;
	$tc10_f_title  = (string) tc10_field( 'expertise_featured_title' );
	if ( ! $tc10_f_title && $tc10_case ) {
		$tc10_f_title = get_the_title( $tc10_case );
	}
	// Empty fields of this page follow the featured case (see tc10_case_showcase()).
	$tc10_show   = $tc10_case ? tc10_case_showcase( $tc10_case ) : null;
	$tc10_f_text = (string) tc10_field( 'expertise_featured_text' );
	if ( ! $tc10_f_text && $tc10_show ) {
		$tc10_f_text = $tc10_show['text'];
	}
	$tc10_layout  = (string) tc10_field( 'expertise_row_layout' );
	$tc10_layout  = in_array( $tc10_layout, array( 'pair', 'wide', 'social' ), true ) ? $tc10_layout : 'pair';
	$tc10_related = array_values( array_filter( array_map( 'intval', (array) tc10_field( 'expertise_related' ) ) ) );
	$tc10_related = array_filter(
		$tc10_related,
		function ( $id ) {
			return 'publish' === get_post_status( $id );
		}
	);
	?>

	<section class="page-opening" aria-labelledby="page-title">
		<div class="container">
			<p class="eyebrow eyebrow--muted"><?php echo esc_html( tc10_field( 'expertise_eyebrow' ) ?? __( 'Expertise', 'tc10' ) ); ?></p>
			<h1 class="display display--page" id="page-title"><?php echo esc_html( $tc10_title ); ?></h1>
			<div class="page-opening__summary">
				<?php if ( tc10_field( 'expertise_summary' ) ) : ?>
					<p class="body-l"><?php echo esc_html( tc10_field( 'expertise_summary' ) ); ?></p>
				<?php endif; ?>
				<a class="text-link" href="#contact"><?php esc_html_e( 'Get in touch', 'tc10' ); ?> <span class="arrow" aria-hidden="true">→</span></a>
			</div>
			<?php
			tc10_media_field(
				'expertise_hero',
				null,
				array(
					'label' => (string) tc10_field( 'expertise_hero_label' ),
					'size'  => 'tc10-wide',
					'class' => 'ratio-5x3 page-opening__media',
					'title' => $tc10_title,
				)
			);
			?>
		</div>
	</section>

	<?php if ( tc10_field( 'expertise_pov_title' ) || tc10_field( 'expertise_pov_text' ) ) : ?>
		<section class="page-narrative">
			<div class="container narrow">
				<?php if ( tc10_field( 'expertise_pov_title' ) ) : ?>
					<h2 class="h2 h2--page"><?php echo esc_html( tc10_field( 'expertise_pov_title' ) ); ?></h2>
				<?php endif; ?>
				<?php if ( tc10_field( 'expertise_pov_text' ) ) : ?>
					<p class="body-l"><?php echo esc_html( tc10_field( 'expertise_pov_text' ) ); ?></p>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $tc10_services ) : ?>
		<section class="scope" aria-labelledby="scope-title">
			<div class="container split">
				<div class="scope__aside">
					<p class="eyebrow eyebrow--muted"><?php echo esc_html( tc10_field( 'expertise_scope_eyebrow' ) ?? __( 'Capabilities', 'tc10' ) ); ?></p>
					<h2 class="h2 h2--page" id="scope-title"><?php echo esc_html( tc10_field( 'expertise_scope_title' ) ?? __( 'What we do', 'tc10' ) ); ?></h2>
					<?php if ( tc10_field( 'expertise_scope_intro' ) ) : ?>
						<p class="body-l"><?php echo esc_html( tc10_field( 'expertise_scope_intro' ) ); ?></p>
					<?php endif; ?>
				</div>
				<ul class="scope__list">
					<?php foreach ( $tc10_services as $tc10_service ) : ?>
						<?php
						if ( empty( $tc10_service['title'] ) ) {
							continue;
						}
						?>
						<li class="scope__item">
							<h3 class="h4"><?php echo esc_html( $tc10_service['title'] ); ?></h3>
							<?php if ( ! empty( $tc10_service['text'] ) ) : ?>
								<p class="body-l"><?php echo esc_html( $tc10_service['text'] ); ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $tc10_f_title || $tc10_f_text ) : ?>
		<section class="featured-work" aria-labelledby="featured-title">
			<div class="container narrow featured-work__text">
				<p class="eyebrow eyebrow--muted"><?php echo esc_html( tc10_field( 'expertise_featured_eyebrow' ) ?? __( 'Selected work', 'tc10' ) ); ?></p>
				<h2 class="h2 h2--page" id="featured-title"><?php echo esc_html( $tc10_f_title ); ?></h2>
				<?php if ( $tc10_f_text ) : ?>
					<p class="body-l"><?php echo esc_html( $tc10_f_text ); ?></p>
				<?php endif; ?>
				<?php if ( $tc10_case ) : ?>
					<a class="text-link" href="<?php echo esc_url( get_permalink( $tc10_case ) ); ?>"><?php esc_html_e( 'View case', 'tc10' ); ?> <span class="arrow" aria-hidden="true">→</span><span class="screen-reader-text">: <?php echo esc_html( get_the_title( $tc10_case ) ); ?></span></a>
				<?php endif; ?>
			</div>
			<div class="container featured-work__media">
				<?php
				tc10_media(
					array_merge(
						array(
							'label' => (string) ( tc10_field( 'expertise_featured_label' ) ?? ( $tc10_show['label'] ?? '' ) ),
							'size'  => 'tc10-video',
							'class' => 'ratio-wide',
							'title' => $tc10_f_title,
						),
						(array) ( tc10_media_values( 'expertise_featured' ) ?? ( $tc10_show['main'] ?? array() ) )
					)
				);
				?>
				<div class="media-row media-row--<?php echo esc_attr( $tc10_layout ); ?>">
					<?php
					$tc10_half = '(min-width: 1248px) 592px, (min-width: 768px) calc(50vw - 32px), calc(100vw - 48px)';
					$tc10_slots = array(
						'pair'   => array(
							array( 'expertise_row_one', 'ratio-5x3', 'tc10-half', $tc10_half ),
							array( 'expertise_row_two', 'ratio-5x3', 'tc10-half', $tc10_half ),
						),
						'wide'   => array(
							array( 'expertise_row_one', 'ratio-5x3 media-row__wide', 'tc10-half', '(min-width: 1248px) 800px, (min-width: 768px) 66vw, calc(100vw - 48px)' ),
							array( 'expertise_row_two', 'ratio-4x5 media-row__narrow', 'tc10-portrait', '(min-width: 1248px) 384px, (min-width: 768px) 33vw, calc(100vw - 48px)' ),
						),
						'social' => array(
							array( 'expertise_row_one', 'ratio-vertical', 'tc10-portrait', '(min-width: 1248px) 384px, (min-width: 768px) 33vw, calc(50vw - 30px)' ),
							array( 'expertise_row_two', 'ratio-vertical', 'tc10-portrait', '(min-width: 1248px) 384px, (min-width: 768px) 33vw, calc(50vw - 30px)' ),
						),
					);
					foreach ( $tc10_slots[ $tc10_layout ] as $tc10_i => $tc10_slot ) {
						// Only the side-by-side pair matches the case's image pair.
						$tc10_key  = 0 === $tc10_i ? 'one' : 'two';
						$tc10_from = 'pair' === $tc10_layout && $tc10_show ? $tc10_show : null;
						tc10_media(
							array_merge(
								array(
									'label' => (string) ( tc10_field( $tc10_slot[0] . '_label' ) ?? ( $tc10_from[ $tc10_key . '_label' ] ?? '' ) ),
									'class' => $tc10_slot[1],
									'size'  => $tc10_slot[2],
									'sizes' => $tc10_slot[3],
								),
								(array) ( tc10_media_values( $tc10_slot[0] ) ?? ( $tc10_from[ $tc10_key ] ?? array() ) )
							)
						);
					}
					?>
					<?php if ( 'social' === $tc10_layout && ( tc10_field( 'expertise_row_title' ) || tc10_field( 'expertise_row_text' ) ) ) : ?>
						<div class="media-row__text">
							<?php if ( tc10_field( 'expertise_row_title' ) ) : ?>
								<h3 class="h4"><?php echo esc_html( tc10_field( 'expertise_row_title' ) ); ?></h3>
							<?php endif; ?>
							<?php if ( tc10_field( 'expertise_row_text' ) ) : ?>
								<p class="body-l"><?php echo esc_html( tc10_field( 'expertise_row_text' ) ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="connected" aria-labelledby="connected-title">
		<div class="container">
			<?php if ( $tc10_related ) : ?>
				<h2 class="h2 h2--page" id="connected-title"><?php echo esc_html( tc10_field( 'expertise_related_title' ) ?? __( 'Connected expertise', 'tc10' ) ); ?></h2>
				<div class="connected__list">
					<?php foreach ( $tc10_related as $tc10_rel ) : ?>
						<?php $tc10_rel_title = get_the_title( $tc10_rel ); ?>
						<article class="connected__item">
							<h3 class="h4"><?php echo esc_html( $tc10_rel_title ); ?></h3>
							<?php if ( tc10_field( 'expertise_card_text', $tc10_rel ) ) : ?>
								<p class="body-l"><?php echo esc_html( tc10_field( 'expertise_card_text', $tc10_rel ) ); ?></p>
							<?php endif; ?>
							<a class="text-link" href="<?php echo esc_url( get_permalink( $tc10_rel ) ); ?>">
								<?php
								/* translators: %s: name of an expertise, e.g. Advertising. */
								echo esc_html( sprintf( __( 'Explore %s', 'tc10' ), $tc10_rel_title ) );
								?>
								<span class="arrow" aria-hidden="true">→</span>
							</a>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<a class="text-link connected__back" href="<?php echo esc_url( home_url( '/#expertise' ) ); ?>"><span class="arrow arrow--back" aria-hidden="true">←</span> <?php esc_html_e( 'All expertise', 'tc10' ); ?></a>
		</div>
	</section>

	<?php
endwhile;

get_footer();
