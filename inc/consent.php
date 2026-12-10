<?php
/**
 * Cookie consent (GDPR / ePrivacy, Spanish LSSI art. 22.2).
 *
 * Uses the open-source CookieConsent v3 library (MIT, assets/vendor/cookieconsent),
 * styled in assets/css/consent.css. Nothing that needs consent loads before the visitor
 * accepts the matching category:
 *
 * - YouTube/Vimeo players (category "media") stay blocked behind a notice; see tc10_media().
 * - Any future script (analytics, pixels) is printed as
 *   <script type="text/plain" data-category="analytics">…</script>
 *   and the category is added with the tc10_consent_categories filter.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

/**
 * Raise this number when the cookies in use change: everyone is asked again.
 */
define( 'TC10_CONSENT_REVISION', 1 );

/**
 * Optional categories shown to visitors. "necessary" is always on.
 *
 * Example, when analytics is added:
 * add_filter( 'tc10_consent_categories', function ( $c ) {
 *     $c['analytics'] = array(
 *         'title'       => 'Analytics',
 *         'description' => 'Help us understand how the site is used.',
 *         'cookies'     => array( array( 'name' => '_ga, _ga_*', 'provider' => 'Google Analytics', 'duration' => '2 years' ) ),
 *     );
 *     return $c;
 * } );
 *
 * @return array
 */
function tc10_consent_categories() {
	$categories = array(
		'media' => array(
			'title'       => __( 'Embedded videos', 'tc10' ),
			'description' => __( 'Some pages show videos hosted on YouTube or Vimeo. When a video loads, these services can set cookies and record that you watched it. Until you allow it, the videos stay blocked.', 'tc10' ),
			'cookies'     => array(
				array(
					'name'     => 'VISITOR_INFO1_LIVE, YSC, VISITOR_PRIVACY_METADATA',
					'provider' => 'YouTube (Google)',
					'duration' => __( 'Session to 6 months', 'tc10' ),
				),
				array(
					'name'     => 'vuid, __cf_bm',
					'provider' => 'Vimeo',
					'duration' => __( '30 minutes to 2 years', 'tc10' ),
				),
			),
		),
	);

	return apply_filters( 'tc10_consent_categories', $categories );
}

/**
 * Settings and texts for assets/js/consent.js.
 *
 * @return array
 */
function tc10_consent_config() {
	$privacy = get_privacy_policy_url();
	$policy  = $privacy
		? sprintf( ' <a href="%s">%s</a>', esc_url( $privacy ), esc_html__( 'Privacy policy', 'tc10' ) )
		: '';

	$headers = array(
		'name'     => __( 'Cookie', 'tc10' ),
		'provider' => __( 'Provider', 'tc10' ),
		'duration' => __( 'Duration', 'tc10' ),
	);

	$sections = array(
		array(
			'title'       => esc_html__( 'Cookie settings', 'tc10' ),
			'description' => esc_html__( 'When you visit a website, it may store or read information on your device, mostly as cookies. Here you choose which ones this site may use. Strictly necessary cookies are always on, because the site needs them to work. You can change your choice at any time from the "Cookie settings" link at the bottom of every page.', 'tc10' ),
		),
		array(
			'title' => esc_html__( 'Manage consent preferences', 'tc10' ),
		),
		array(
			'title'           => esc_html__( 'Strictly necessary', 'tc10' ),
			'description'     => esc_html__( 'Remember your cookie choice. They do not track you.', 'tc10' ),
			'linkedCategory'  => 'necessary',
			'cookieTable'     => array(
				'headers' => $headers,
				'body'    => array(
					array(
						'name'     => 'cc_cookie',
						'provider' => 'c10to.com',
						'duration' => __( '6 months', 'tc10' ),
					),
				),
			),
		),
	);

	$categories = array(
		'necessary' => array(
			'enabled'  => true,
			'readOnly' => true,
		),
	);

	foreach ( tc10_consent_categories() as $key => $cat ) {
		$categories[ $key ] = new stdClass();
		$section            = array(
			'title'          => esc_html( $cat['title'] ),
			'description'    => esc_html( $cat['description'] ),
			'linkedCategory' => $key,
		);
		if ( ! empty( $cat['cookies'] ) ) {
			$section['cookieTable'] = array(
				'headers' => $headers,
				'body'    => $cat['cookies'],
			);
		}
		$sections[] = $section;
	}

	$logo = sprintf( '<img class="cc-logo" src="%s" alt="c10to" width="113" height="20">', esc_url( TC10_URI . '/assets/img/logo-full.svg' ) );

	if ( $privacy ) {
		$sections[] = array(
			'title'       => esc_html__( 'More information', 'tc10' ),
			'description' => sprintf(
				/* translators: %s: link to the privacy policy. */
				esc_html__( 'Read our %s for details on how we handle your data.', 'tc10' ),
				sprintf( '<a href="%s">%s</a>', esc_url( $privacy ), esc_html__( 'privacy policy', 'tc10' ) )
			),
		);
	}

	return array(
		'revision'     => TC10_CONSENT_REVISION,
		'alwaysActive' => __( 'Always active', 'tc10' ),
		'categories' => $categories,
		'texts'      => array(
			'consentModal'     => array(
				'title'              => $logo,
				'description'        => esc_html__( 'We use cookies that are strictly necessary for the site. By clicking "Accept all", you also allow embedded videos from YouTube and Vimeo, which set their own cookies.', 'tc10' ) . $policy,
				'closeIconLabel'     => esc_html__( 'Reject all and close', 'tc10' ),
				'acceptAllBtn'       => esc_html__( 'Accept all', 'tc10' ),
				'acceptNecessaryBtn' => esc_html__( 'Reject all', 'tc10' ),
				'showPreferencesBtn' => esc_html__( 'Cookie settings', 'tc10' ),
			),
			'preferencesModal' => array(
				'title'              => $logo,
				'acceptAllBtn'       => esc_html__( 'Accept all', 'tc10' ),
				'acceptNecessaryBtn' => esc_html__( 'Reject all', 'tc10' ),
				'savePreferencesBtn' => esc_html__( 'Confirm my choices', 'tc10' ),
				'closeIconLabel'     => esc_html__( 'Close', 'tc10' ),
				'serviceCounterLabel' => esc_html__( 'Service|Services', 'tc10' ),
				'sections'           => $sections,
			),
		),
	);
}

/**
 * Library, c10to styles and the configuration.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$vendor = TC10_URI . '/assets/vendor/cookieconsent/';
		$css    = TC10_DIR . '/assets/css/consent.css';
		$js     = TC10_DIR . '/assets/js/consent.js';

		wp_enqueue_style( 'cookieconsent', $vendor . 'cookieconsent.css', array(), '3.3.1' );
		wp_enqueue_style( 'tc10-consent', TC10_URI . '/assets/css/consent.css', array( 'cookieconsent', 'tc10' ), (string) filemtime( $css ) );

		wp_enqueue_script( 'cookieconsent', $vendor . 'cookieconsent.umd.js', array(), '3.3.1', array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_enqueue_script( 'tc10-consent', TC10_URI . '/assets/js/consent.js', array( 'cookieconsent' ), (string) filemtime( $js ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_add_inline_script( 'tc10-consent', 'window.tc10Consent = ' . wp_json_encode( tc10_consent_config() ) . ';', 'before' );
	},
	30
);

/**
 * Link that reopens the settings (footer).
 */
function tc10_consent_link() {
	printf(
		'<button type="button" class="link-button" data-cc="show-preferencesModal">%s</button>',
		esc_html__( 'Cookie settings', 'tc10' )
	);
}
