<?php
/**
 * Contact area, shown above the footer on every page.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

$tc10_status  = tc10_form_status( 'contact' );
$tc10_privacy = get_privacy_policy_url();
?>
<section class="section contact" id="contact" aria-labelledby="contact-title">
	<div class="contact__inner">
		<p class="eyebrow"><?php echo esc_html( tc10_option( 'contact_eyebrow' ) ); ?></p>
		<h2 class="contact__title" id="contact-title"><?php echo esc_html( tc10_option( 'contact_title' ) ); ?></h2>

		<?php if ( $tc10_status ) : ?>
			<p class="form-status form-status--<?php echo esc_attr( $tc10_status['type'] ); ?>" role="status"><?php echo esc_html( $tc10_status['text'] ); ?></p>
		<?php endif; ?>

		<form class="form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="tc10_contact">
			<?php wp_nonce_field( 'tc10_contact', 'tc10_nonce' ); ?>
			<div class="form__honeypot" aria-hidden="true">
				<label for="contact-website">Website</label>
				<input type="text" id="contact-website" name="website" tabindex="-1" autocomplete="off">
			</div>

			<div class="form__row">
				<p class="field">
					<label for="contact-first"><?php esc_html_e( 'First name', 'tc10' ); ?></label>
					<input type="text" id="contact-first" name="first_name" autocomplete="given-name" required>
				</p>
				<p class="field">
					<label for="contact-last"><?php esc_html_e( 'Last name', 'tc10' ); ?></label>
					<input type="text" id="contact-last" name="last_name" autocomplete="family-name">
				</p>
			</div>
			<p class="field">
				<label for="contact-email"><?php esc_html_e( 'Email', 'tc10' ); ?></label>
				<input type="email" id="contact-email" name="email" autocomplete="email" required>
			</p>
			<p class="field">
				<label for="contact-company"><?php esc_html_e( 'Company', 'tc10' ); ?></label>
				<input type="text" id="contact-company" name="company" autocomplete="organization">
			</p>
			<p class="field">
				<label for="contact-message"><?php esc_html_e( 'Message', 'tc10' ); ?></label>
				<textarea id="contact-message" name="message" rows="5" required></textarea>
			</p>
			<p class="check">
				<input type="checkbox" id="contact-consent" name="consent" value="1" required>
				<label for="contact-consent">
					<?php
					$tc10_consent = esc_html( tc10_option( 'contact_consent' ) );
					echo $tc10_privacy ? '<a href="' . esc_url( $tc10_privacy ) . '">' . $tc10_consent . '</a>' : $tc10_consent; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
					?>
				</label>
			</p>
			<?php tc10_turnstile_widget(); ?>
			<button class="button" type="submit"><?php esc_html_e( 'Submit', 'tc10' ); ?></button>
		</form>
	</div>
</section>
