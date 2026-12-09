<?php
/**
 * Pages (privacy policy, legal notice…) and articles.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article class="section article">
		<div class="container narrow">
			<?php if ( 'post' === get_post_type() ) : ?>
				<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
			<?php endif; ?>
			<h1 class="display display--s"><?php the_title(); ?></h1>
			<?php if ( 'post' === get_post_type() && has_post_thumbnail() ) : ?>
				<div class="article__image"><?php the_post_thumbnail( 'tc10-video', array( 'sizes' => '(min-width: 648px) 600px, calc(100vw - 48px)' ) ); ?></div>
			<?php endif; ?>
			<div class="prose body-m">
				<?php the_content(); ?>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
