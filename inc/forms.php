<?php
/**
 * Contact and newsletter forms, without a form plugin.
 *
 * Messages are sent by email to the address set in c10to settings (or the site
 * administrator). Nothing is stored in the database.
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
 * The visitor's address, used only as a key for the submission limit. Behind the
 * Hostinger CDN the visitor's address comes in X-Forwarded-For.
 *
 * @return string
 */
function tc10_form_visitor_ip() {
	$ip = isset( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) : '';
	$ip = trim( explode( ',', $ip )[0] );
	if ( ! $ip && isset( $_SERVER['REMOTE_ADDR'] ) ) {
		$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
	}
	return $ip;
}

/**
 * Checks a submission before it is handled. Cache-safe on purpose: no nonce, because the
 * pages are cached and a stored nonce expires, which made every send fail.
 *
 * - Requests coming from another site are refused (Origin / Referer check).
 * - Honeypot field must be empty.
 * - At most 10 submissions per hour per visitor; logged-in editors are not limited.
 *
 * @return string '' when allowed, otherwise the status key (error|limit).
 */
function tc10_form_check() {
	$home   = wp_parse_url( home_url(), PHP_URL_HOST );
	$origin = isset( $_SERVER['HTTP_ORIGIN'] ) ? wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['HTTP_ORIGIN'] ) ), PHP_URL_HOST ) : '';
	$ref    = wp_get_raw_referer() ? wp_parse_url( wp_get_raw_referer(), PHP_URL_HOST ) : '';
	$from   = $origin ? $origin : $ref;
	if ( $from && preg_replace( '/^www\./', '', strtolower( $from ) ) !== preg_replace( '/^www\./', '', strtolower( (string) $home ) ) ) {
		return 'error';
	}
	if ( ! empty( $_POST['website'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Public form, see above.
		return 'error';
	}
	if ( current_user_can( 'edit_posts' ) ) {
		return '';
	}
	$key = 'tc10_form_' . md5( tc10_form_visitor_ip() );
	$n   = (int) get_transient( $key );
	if ( $n >= 10 ) {
		return 'limit';
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );
	return '';
}

/**
 * Contact form.
 */
function tc10_handle_contact() {
	$check = tc10_form_check();
	if ( $check ) {
		tc10_form_redirect( 'contact-' . $check, 'contact' );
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
	$sent = wp_mail( tc10_form_recipient(), $subject, $body, array( 'Reply-To: ' . trim( $first . ' ' . $last ) . ' <' . $email . '>' ) );

	tc10_form_redirect( $sent ? 'contact-sent' : 'contact-error', 'contact' );
}

/**
 * Newsletter sign-up: emails the request to the team. Connect a mailing service later if needed.
 */
function tc10_handle_newsletter() {
	$check = tc10_form_check();
	if ( $check ) {
		tc10_form_redirect( 'newsletter-' . $check, 'newsletter' );
	}
	$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	if ( ! is_email( $email ) || empty( $_POST['consent'] ) ) {
		tc10_form_redirect( 'newsletter-invalid', 'newsletter' );
	}
	$sent = wp_mail(
		tc10_form_recipient(),
		/* translators: %s: site name. */
		sprintf( __( '[%s] Newsletter sign-up', 'tc10' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ),
		__( 'Email', 'tc10' ) . ': ' . $email . "\n" . __( 'Consent given on', 'tc10' ) . ': ' . wp_date( 'Y-m-d H:i' )
	);
	tc10_form_redirect( $sent ? 'newsletter-sent' : 'newsletter-error', 'newsletter' );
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
		case 'limit':
			return array(
				'type' => 'error',
				'text' => __( 'Too many messages in a short time. Please try again in an hour.', 'tc10' ),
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
