<?php
/**
 * Contact area and site footer.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

$tc10_newsletter = tc10_option( 'newsletter_show' );
$tc10_nl_status  = tc10_form_status( 'newsletter' );
$tc10_legal      = tc10_option( 'legal_notice_page' );
$tc10_privacy    = get_privacy_policy_url();
?>
<?php
// Case pages place the contact area before "Next up", so they switch it off here.
if ( ! isset( $args['contact'] ) || false !== $args['contact'] ) {
	get_template_part( 'template-parts/contact' );
}
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="site-footer__brand">
			<a class="site-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php tc10_logo( 'logo-full' ); ?>
				<span class="screen-reader-text"><?php bloginfo( 'name' ); ?></span>
			</a>
			<?php tc10_social_links(); ?>
		</div>

		<div class="site-footer__columns">
			<?php $tc10_caps = tc10_capabilities(); ?>
			<?php if ( $tc10_caps ) : ?>
				<div class="site-footer__col">
					<h2 class="eyebrow"><?php esc_html_e( 'Expertise', 'tc10' ); ?></h2>
					<ul class="site-footer__list">
						<?php foreach ( $tc10_caps as $tc10_cap ) : ?>
							<li>
								<?php if ( ! empty( $tc10_cap['url'] ) ) : ?>
									<a href="<?php echo esc_url( $tc10_cap['url'] ); ?>"><?php echo esc_html( $tc10_cap['label'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $tc10_cap['label'] ); ?>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<div class="site-footer__col">
				<h2 class="eyebrow"><?php esc_html_e( 'Explore', 'tc10' ); ?></h2>
				<?php
				tc10_nav(
					'footer',
					'site-footer__list',
					array_filter(
						array(
							tc10_team_url() ? array(
								'label' => __( 'Our team', 'tc10' ),
								'url'   => tc10_team_url(),
							) : null,
							array(
								'label' => __( 'Contact', 'tc10' ),
								'url'   => '#contact',
							),
						)
					)
				);
				?>
			</div>

			<?php if ( $tc10_newsletter ) : ?>
				<div class="site-footer__col site-footer__newsletter" id="newsletter">
					<h2 class="eyebrow"><?php esc_html_e( 'Newsletter', 'tc10' ); ?></h2>
					<?php if ( $tc10_nl_status ) : ?>
						<p class="form-status form-status--<?php echo esc_attr( $tc10_nl_status['type'] ); ?>" role="status"><?php echo esc_html( $tc10_nl_status['text'] ); ?></p>
					<?php endif; ?>
					<form class="form form--light" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
						<input type="hidden" name="action" value="tc10_newsletter">
						<?php wp_nonce_field( 'tc10_newsletter', 'tc10_nonce' ); ?>
						<div class="form__honeypot" aria-hidden="true">
							<label for="newsletter-website">Website</label>
							<input type="text" id="newsletter-website" name="website" tabindex="-1" autocomplete="off">
						</div>
						<p class="field">
							<label for="newsletter-email"><?php esc_html_e( 'Email', 'tc10' ); ?></label>
							<input type="email" id="newsletter-email" name="email" autocomplete="email" required>
						</p>
						<p class="check">
							<input type="checkbox" id="newsletter-consent" name="consent" value="1" required>
							<label for="newsletter-consent"><?php echo esc_html( tc10_option( 'newsletter_consent' ) ); ?></label>
						</p>
						<button class="button" type="submit"><?php esc_html_e( 'Subscribe', 'tc10' ); ?></button>
					</form>
				</div>
			<?php endif; ?>
		</div>

		<div class="site-footer__legal">
			<?php if ( $tc10_privacy ) : ?>
				<a href="<?php echo esc_url( $tc10_privacy ); ?>"><?php esc_html_e( 'Privacy policy', 'tc10' ); ?></a>
			<?php endif; ?>
			<?php if ( $tc10_legal ) : ?>
				<a href="<?php echo esc_url( $tc10_legal ); ?>"><?php esc_html_e( 'Legal notice', 'tc10' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
