<?php
/**
 * Case page.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$tc10_id       = get_the_ID();
	$tc10_client   = tc10_field( 'case_client' );
	$tc10_sections = tc10_field( 'case_sections' );
	$tc10_sections = is_array( $tc10_sections ) ? $tc10_sections : array();
	$tc10_archive  = get_post_type_archive_link( 'case' );
	?>

	<section class="section case-hero" aria-labelledby="case-title">
		<div class="container">
			<p class="eyebrow">
				<a href="<?php echo esc_url( (string) $tc10_archive ); ?>"><?php esc_html_e( 'Cases', 'tc10' ); ?></a>
				<?php if ( $tc10_client ) : ?>
					<span aria-hidden="true">/</span> <?php echo esc_html( $tc10_client ); ?>
				<?php endif; ?>
			</p>
			<h1 class="display case-hero__title" id="case-title"><?php the_title(); ?></h1>
			<?php if ( $tc10_client && 0 !== strcasecmp( $tc10_client, get_the_title() ) ) : ?>
				<p class="case-hero__client"><?php echo esc_html( $tc10_client ); ?></p>
			<?php endif; ?>
			<?php if ( tc10_case_agency( $tc10_id ) ) : ?>
				<?php /* translators: %s: agency name. */ ?>
				<p class="case-hero__credit"><?php echo esc_html( sprintf( __( 'Work by %s', 'tc10' ), tc10_case_agency( $tc10_id ) ) ); ?></p>
			<?php endif; ?>
			<?php
			tc10_media_field(
				'case_hero',
				$tc10_id,
				array(
					'label' => __( 'Campaign film / video', 'tc10' ),
					'size'  => 'tc10-video',
					'class' => 'case-hero__media ratio-16x9',
					'title' => get_the_title(),
				)
			);
			?>
		</div>
	</section>

	<?php
	foreach ( $tc10_sections as $tc10_section ) :
		switch ( $tc10_section['acf_fc_layout'] ?? '' ) :
			case 'text':
				?>
				<section class="section case-text">
					<div class="container narrow">
						<?php if ( ! empty( $tc10_section['heading'] ) ) : ?>
							<h2 class="h3"><?php echo esc_html( $tc10_section['heading'] ); ?></h2>
						<?php endif; ?>
						<div class="body-l prose"><?php echo wp_kses_post( (string) $tc10_section['body'] ); ?></div>
					</div>
				</section>
				<?php
				break;

			case 'media_pair':
				$tc10_small_left = 'small-right' !== ( $tc10_section['arrangement'] ?? 'small-left' );
				?>
				<section class="section case-pair">
					<div class="container media-pair<?php echo $tc10_small_left ? '' : ' media-pair--reverse'; ?>">
						<?php
						tc10_media(
							array(
								'image' => $tc10_section['small_image'] ?? 0,
								'video' => $tc10_section['small_video'] ?? '',
								'label' => $tc10_section['small_label'] ?? '',
								'size'  => 'tc10-half',
								'sizes' => '(min-width: 1248px) 365px, 30vw',
								'class' => 'media-pair__small',
							)
						);
						tc10_media(
							array(
								'image' => $tc10_section['large_image'] ?? 0,
								'video' => $tc10_section['large_video'] ?? '',
								'label' => $tc10_section['large_label'] ?? '',
								'size'  => 'tc10-half',
								'sizes' => '(min-width: 1248px) 552px, 46vw',
								'class' => 'media-pair__large',
							)
						);
						?>
					</div>
				</section>
				<?php
				break;

			case 'highlight':
				?>
				<section class="section case-highlight">
					<div class="container narrow">
						<p class="case-highlight__statement"><?php echo esc_html( $tc10_section['statement'] ?? '' ); ?></p>
						<?php if ( ! empty( $tc10_section['detail'] ) ) : ?>
							<p class="case-highlight__detail"><?php echo esc_html( $tc10_section['detail'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $tc10_section['label'] ) ) : ?>
							<p class="eyebrow"><?php echo esc_html( $tc10_section['label'] ); ?></p>
						<?php endif; ?>
					</div>
				</section>
				<?php
				break;

			case 'results':
				$tc10_metrics = is_array( $tc10_section['metrics'] ?? null ) ? $tc10_section['metrics'] : array();
				?>
				<section class="section case-results">
					<div class="container narrow">
						<?php if ( ! empty( $tc10_section['heading'] ) ) : ?>
							<h2 class="h3"><?php echo esc_html( $tc10_section['heading'] ); ?></h2>
						<?php endif; ?>
						<dl class="metrics">
							<?php foreach ( $tc10_metrics as $tc10_metric ) : ?>
								<div class="metric">
									<dt class="metric__label"><?php echo esc_html( $tc10_metric['label'] ); ?></dt>
									<dd class="metric__value"><?php echo esc_html( $tc10_metric['value'] ); ?></dd>
									<?php if ( ! empty( $tc10_metric['uplift'] ) ) : ?>
										<dd class="metric__uplift"><?php echo esc_html( $tc10_metric['uplift'] ); ?></dd>
									<?php endif; ?>
									<?php if ( ! empty( $tc10_metric['target'] ) ) : ?>
										<dd class="metric__target"><?php echo esc_html( $tc10_metric['target'] ); ?></dd>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</dl>
						<?php if ( ! empty( $tc10_section['note'] ) ) : ?>
							<p class="metrics__note"><?php echo esc_html( $tc10_section['note'] ); ?></p>
						<?php endif; ?>
					</div>
				</section>
				<?php
				break;
		endswitch;
	endforeach;

	$tc10_related = tc10_related_cases( $tc10_id );
	?>

	<?php get_template_part( 'template-parts/contact' ); ?>

	<?php if ( $tc10_related ) : ?>
		<section class="section next-up" aria-labelledby="next-title">
			<div class="container">
				<h2 class="h3" id="next-title"><?php echo esc_html( tc10_option( 'cases_next_title' ) ); ?></h2>
				<div class="grid-2">
					<?php
					foreach ( $tc10_related as $tc10_rel ) {
						tc10_case_card( $tc10_rel );
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer( null, array( 'contact' => false ) );
