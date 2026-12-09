<?php
/**
 * Contact and newsletter forms, without a form plugin.
 *
 * Messages are sent by email to the address set in c10to settings (or the site
 * administrator) and a copy is kept in the admin under Messages (inc/messages.php).
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_post_nopriv_tc10_contact', 'tc10_handle_contact' );
add_action( 'admin_post_tc10_contact', 'tc10_handle_contact' );
add_action( 'admin_post_nopriv_tc10_newsletter', 'tc10_handle_newsletter' );
add_action( 'admin_post_tc10_newsletter', 'tc10_handle_newsletter' );

/**
 * Address that receives the forms.
 *
 * @return string
 */
function tc10_form_recipient() {
	$email = function_exists( 'get_field' ) ? (string) get_field( 'contact_recipient', 'option' ) : '';
	return is_email( $email ) ? $email : (string) get_option( 'admin_email' );
}

/**
 * Sends the visitor back to the page with a status, to the form anchor.
 *
 * @param string $status Status key.
 * @param string $anchor Anchor of the form.
 */
function tc10_form_redirect( $status, $anchor ) {
	$back = wp_get_referer();
	$back = $back ? $back : home_url( '/' );
	$back = remove_query_arg( 'tc10', $back );
	$back = preg_replace( '/#.*$/', '', $back );
	wp_safe_redirect( add_query_arg( 'tc10', $status, $back ) . '#' . $anchor );
	exit;
}

/**
 * Basic abuse protection: honeypot field and at most 5 submissions per hour per visitor.
 *
 * @return bool True when the submission looks legitimate.
 */
function tc10_form_is_allowed() {
	if ( ! empty( $_POST['website'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Checked by the caller.
		return false;
	}
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'tc10_form_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) {
		return false;
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );
	return true;
}

/**
 * Contact form.
 */
function tc10_handle_contact() {
	if ( ! isset( $_POST['tc10_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['tc10_nonce'] ) ), 'tc10_contact' ) ) {
		tc10_form_redirect( 'contact-error', 'contact' );
	}
	if ( ! tc10_form_is_allowed() ) {
		tc10_form_redirect( 'contact-error', 'contact' );
	}

	$first   = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
	$last    = sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$company = sanitize_text_field( wp_unslash( $_POST['company'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	$consent = ! empty( $_POST['consent'] );

	if ( ! $first || ! is_email( $email ) || ! $message || ! $consent ) {
		tc10_form_redirect( 'contact-invalid', 'contact' );
	}

	$subject = sprintf(
		/* translators: 1: site name, 2: sender name. */
		__( '[%1$s] New message from %2$s', 'tc10' ),
		wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
		trim( $first . ' ' . $last )
	);
	$body = implode(
		"\n",
		array(
			__( 'Name', 'tc10' ) . ': ' . trim( $first . ' ' . $last ),
			__( 'Email', 'tc10' ) . ': ' . $email,
			__( 'Company', 'tc10' ) . ': ' . $company,
			__( 'Page', 'tc10' ) . ': ' . esc_url_raw( (string) wp_get_referer() ),
			'',
			$message,
		)
	);
	$name       = trim( $first . ' ' . $last );
	$message_id = tc10_store_message(
		'contact',
		$company ? $name . ' — ' . $company : $name,
		$message,
		array(
			'email'   => $email,
			'company' => $company,
			'page'    => esc_url_raw( (string) wp_get_referer() ),
		)
	);
	$sent = tc10_send_and_record( $message_id, tc10_form_recipient(), $subject, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );

	// The visitor's message is safe once it is stored, even if the email failed.
	tc10_form_redirect( ( $sent || $message_id ) ? 'contact-sent' : 'contact-error', 'contact' );
}

/**
 * Newsletter sign-up: emails the request to the team. Connect a mailing service later if needed.
 */
function tc10_handle_newsletter() {
	if ( ! isset( $_POST['tc10_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['tc10_nonce'] ) ), 'tc10_newsletter' ) ) {
		tc10_form_redirect( 'newsletter-error', 'newsletter' );
	}
	if ( ! tc10_form_is_allowed() ) {
		tc10_form_redirect( 'newsletter-error', 'newsletter' );
	}
	$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	if ( ! is_email( $email ) || empty( $_POST['consent'] ) ) {
		tc10_form_redirect( 'newsletter-invalid', 'newsletter' );
	}
	$message_id = tc10_store_message( 'newsletter', $email, __( 'Newsletter sign-up', 'tc10' ), array( 'email' => $email ) );
	$sent       = tc10_send_and_record(
		$message_id,
		tc10_form_recipient(),
		/* translators: %s: site name. */
		sprintf( __( '[%s] Newsletter sign-up', 'tc10' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ),
		__( 'Email', 'tc10' ) . ': ' . $email . "\n" . __( 'Consent given on', 'tc10' ) . ': ' . wp_date( 'Y-m-d H:i' )
	);
	tc10_form_redirect( ( $sent || $message_id ) ? 'newsletter-sent' : 'newsletter-error', 'newsletter' );
}

/**
 * Status message to show above a form, if any.
 *
 * @param string $form contact|newsletter.
 * @return array{type: string, text: string}|null
 */
function tc10_form_status( $form ) {
	$status = isset( $_GET['tc10'] ) ? sanitize_key( wp_unslash( $_GET['tc10'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
	if ( 0 !== strpos( $status, $form . '-' ) ) {
		return null;
	}
	switch ( substr( $status, strlen( $form ) + 1 ) ) {
		case 'sent':
			return array(
				'type' => 'success',
				'text' => tc10_option( $form . '_success' ),
			);
		case 'invalid':
			return array(
				'type' => 'error',
				'text' => __( 'Please fill in the required fields and accept the privacy policy.', 'tc10' ),
			);
		default:
			return array(
				'type' => 'error',
				'text' => __( 'Sorry, the message could not be sent. Please try again later.', 'tc10' ),
			);
	}
}
