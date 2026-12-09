<?php
/**
 * Fallback template: article listing (Insights) and anything without a specific template.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section listing">
	<div class="container">
		<h1 class="display display--m">
			<?php
			if ( is_home() && get_option( 'page_for_posts' ) ) {
				echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) );
			} elseif ( is_archive() ) {
				echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
			} elseif ( is_search() ) {
				/* translators: %s: search terms. */
				printf( esc_html__( 'Results for “%s”', 'tc10' ), esc_html( get_search_query() ) );
			} else {
				esc_html_e( 'Insights', 'tc10' );
			}
			?>
		</h1>

		<?php if ( have_posts() ) : ?>
			<div class="grid-3">
				<?php
				while ( have_posts() ) {
					the_post();
					tc10_insight_card( get_the_ID() );
				}
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => '<span aria-hidden="true">←</span><span class="screen-reader-text">' . esc_html__( 'Previous page', 'tc10' ) . '</span>',
					'next_text' => '<span aria-hidden="true">→</span><span class="screen-reader-text">' . esc_html__( 'Next page', 'tc10' ) . '</span>',
					'class'     => 'pagination',
				)
			);
			?>
		<?php else : ?>
			<p class="lead"><?php esc_html_e( 'Nothing here yet.', 'tc10' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
