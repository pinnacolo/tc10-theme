<?php
/**
 * Page not found.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="section article">
	<div class="container narrow">
		<p class="eyebrow">404</p>
		<h1 class="display display--s"><?php esc_html_e( 'Page not found', 'tc10' ); ?></h1>
		<p class="lead"><?php esc_html_e( 'The page you are looking for has moved or no longer exists.', 'tc10' ); ?></p>
		<p><a class="text-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the homepage', 'tc10' ); ?> <span class="arrow" aria-hidden="true">→</span></a></p>
	</div>
</section>
<?php
get_footer();
