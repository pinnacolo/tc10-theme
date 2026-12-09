<?php
/**
 * Cases listing.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section cases-list" aria-labelledby="cases-title">
	<div class="container">
		<h1 class="display display--m" id="cases-title"><?php echo esc_html( tc10_option( 'cases_title' ) ); ?></h1>
		<?php if ( tc10_option( 'cases_lead' ) ) : ?>
			<p class="lead cases-list__lead"><?php echo esc_html( tc10_option( 'cases_lead' ) ); ?></p>
		<?php endif; ?>
		<?php if ( tc10_option( 'cases_note' ) ) : ?>
			<p class="cases-list__note"><?php echo esc_html( tc10_option( 'cases_note' ) ); ?></p>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="grid-2">
				<?php
				while ( have_posts() ) {
					the_post();
					tc10_case_card( get_the_ID(), 'h2' );
				}
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'mid_size'           => 1,
					'prev_text'          => '<span aria-hidden="true">←</span><span class="screen-reader-text">' . esc_html__( 'Previous page', 'tc10' ) . '</span>',
					'next_text'          => '<span aria-hidden="true">→</span><span class="screen-reader-text">' . esc_html__( 'Next page', 'tc10' ) . '</span>',
					'screen_reader_text' => __( 'Cases pages', 'tc10' ),
					'class'              => 'pagination',
				)
			);
			?>
		<?php else : ?>
			<p><?php esc_html_e( 'No cases yet.', 'tc10' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
