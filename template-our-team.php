<?php
/**
 * Template Name: Our team
 *
 * Our team page, from the Figma page "TC10 — 9 new pages · desktop + mobile".
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$tc10_profiles = array_filter(
		(array) tc10_field( 'team_profiles' ),
		function ( $row ) {
			return ! empty( $row['name'] );
		}
	);
	?>

	<section class="page-opening page-opening--short" aria-labelledby="page-title">
		<div class="container">
			<p class="eyebrow eyebrow--muted"><?php echo esc_html( tc10_field( 'team_eyebrow' ) ?? __( 'About us', 'tc10' ) ); ?></p>
			<h1 class="display display--page" id="page-title"><?php the_title(); ?></h1>
			<div class="page-opening__summary">
				<?php if ( tc10_field( 'team_summary' ) ) : ?>
					<p class="body-l"><?php echo esc_html( tc10_field( 'team_summary' ) ); ?></p>
				<?php endif; ?>
				<a class="text-link" href="#contact"><?php esc_html_e( 'Get in touch', 'tc10' ); ?> <span class="arrow" aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>

	<?php if ( $tc10_profiles ) : ?>
		<section class="team" aria-labelledby="team-title">
			<div class="container">
				<div class="team__head">
					<h2 class="h2 h2--page" id="team-title"><?php echo esc_html( tc10_field( 'team_section_title' ) ?? __( 'Our team', 'tc10' ) ); ?></h2>
					<?php if ( tc10_field( 'team_lead' ) ) : ?>
						<p class="body-l"><?php echo esc_html( tc10_field( 'team_lead' ) ); ?></p>
					<?php endif; ?>
				</div>
				<ul class="team__grid">
					<?php foreach ( $tc10_profiles as $tc10_person ) : ?>
						<li class="profile">
							<?php
							tc10_media(
								array(
									'image' => $tc10_person['portrait'] ?? 0,
									'label' => __( 'Portrait', 'tc10' ),
									'size'  => 'tc10-portrait',
									'sizes' => '(min-width: 1248px) 288px, (min-width: 768px) calc(25vw - 24px), 126px',
									'class' => 'profile__portrait',
								)
							);
							?>
							<div class="profile__text">
								<h3 class="profile__name"><?php echo esc_html( $tc10_person['name'] ); ?></h3>
								<?php if ( ! empty( $tc10_person['role'] ) ) : ?>
									<p class="profile__role"><?php echo esc_html( $tc10_person['role'] ); ?></p>
								<?php endif; ?>
								<?php if ( ! empty( $tc10_person['bio'] ) ) : ?>
									<p class="profile__bio"><?php echo esc_html( $tc10_person['bio'] ); ?></p>
								<?php endif; ?>
								<?php if ( ! empty( $tc10_person['linkedin'] ) ) : ?>
									<a class="profile__link" href="<?php echo esc_url( $tc10_person['linkedin'] ); ?>" rel="noopener" target="_blank">LinkedIn <span class="arrow" aria-hidden="true">→</span><span class="screen-reader-text"> (<?php echo esc_html( $tc10_person['name'] ); ?>, <?php esc_html_e( 'opens in a new tab', 'tc10' ); ?>)</span></a>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<section class="together" aria-labelledby="together-title">
		<div class="container together__grid">
			<?php
			tc10_media_field(
				'team_work_one',
				null,
				array(
					'label' => (string) tc10_field( 'team_work_one_label' ),
					'size'  => 'tc10-half',
					'sizes' => '(min-width: 1248px) 592px, (min-width: 768px) calc(50vw - 32px), calc(100vw - 48px)',
					'class' => 'together__one',
				)
			);
			?>
			<div class="together__text">
				<?php if ( tc10_field( 'team_work_eyebrow' ) ) : ?>
					<p class="eyebrow eyebrow--muted"><?php echo esc_html( tc10_field( 'team_work_eyebrow' ) ); ?></p>
				<?php endif; ?>
				<h2 class="h2 h2--page" id="together-title"><?php echo esc_html( tc10_field( 'team_work_title' ) ?? __( 'Many Skills. One Vision.', 'tc10' ) ); ?></h2>
				<?php if ( tc10_field( 'team_work_text' ) ) : ?>
					<p class="body-l"><?php echo esc_html( tc10_field( 'team_work_text' ) ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( tc10_field( 'team_work_link_text' ) ) : ?>
				<a class="text-link together__link" href="<?php echo esc_url( home_url( '/#expertise' ) ); ?>"><?php echo esc_html( tc10_field( 'team_work_link_text' ) ); ?> <span class="arrow" aria-hidden="true">→</span></a>
			<?php endif; ?>
			<?php
			tc10_media_field(
				'team_work_two',
				null,
				array(
					'label' => (string) tc10_field( 'team_work_two_label' ),
					'size'  => 'tc10-half',
					'sizes' => '(min-width: 1248px) 592px, (min-width: 768px) calc(50vw - 32px), calc(100vw - 48px)',
					'class' => 'together__two',
				)
			);
			?>
		</div>
	</section>

	<?php
endwhile;

get_footer();
