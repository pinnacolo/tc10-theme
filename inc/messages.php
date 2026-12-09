<?php
/**
 * Copy of every form submission in the admin (Messages), so no contact is lost when
 * an email does not arrive. Each message shows whether the email was handed over or
 * failed, with the error. Private: not visible on the site, not in search or sitemaps.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'tc10_message',
			array(
				'labels'              => array(
					'name'               => __( 'Messages', 'tc10' ),
					'singular_name'      => __( 'Message', 'tc10' ),
					'edit_item'          => __( 'Message', 'tc10' ),
					'search_items'       => __( 'Search messages', 'tc10' ),
					'not_found'          => __( 'No messages yet', 'tc10' ),
					'not_found_in_trash' => __( 'No messages in the bin', 'tc10' ),
					'all_items'          => __( 'All messages', 'tc10' ),
					'menu_name'          => __( 'Messages', 'tc10' ),
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_rest'        => false,
				'show_in_nav_menus'   => false,
				'menu_icon'           => 'dashicons-email-alt',
				'menu_position'       => 25,
				'supports'            => array( 'title', 'editor' ),
				'capability_type'     => 'post',
				'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'        => true,
				'rewrite'             => false,
				'query_var'           => false,
			)
		);
	}
);

/**
 * Saves a submission as a private message.
 *
 * @param string $type    contact|newsletter.
 * @param string $title   Title shown in the list.
 * @param string $content Full text of the submission.
 * @param array  $meta    Extra fields (email, company, page).
 * @return int Message ID, 0 on failure.
 */
function tc10_store_message( $type, $title, $content, $meta = array() ) {
	$id = wp_insert_post(
		array(
			'post_type'    => 'tc10_message',
			'post_status'  => 'private',
			'post_title'   => $title,
			'post_content' => $content,
		)
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	update_post_meta( $id, '_tc10_type', $type );
	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, '_tc10_' . $key, $value );
	}
	return (int) $id;
}

/**
 * Sends an email and records the result on the message.
 *
 * @param int    $message_id Message ID (0 to skip recording).
 * @param string $to         Recipient.
 * @param string $subject    Subject.
 * @param string $body       Body.
 * @param array  $headers    Headers.
 * @return bool Whether WordPress handed the email over for delivery.
 */
function tc10_send_and_record( $message_id, $to, $subject, $body, $headers = array() ) {
	$error   = '';
	$catcher = function ( $wp_error ) use ( &$error ) {
		$error = $wp_error->get_error_message();
	};
	add_action( 'wp_mail_failed', $catcher );
	$sent = wp_mail( $to, $subject, $body, $headers );
	remove_action( 'wp_mail_failed', $catcher );

	if ( $message_id ) {
		update_post_meta( $message_id, '_tc10_mail_to', $to );
		update_post_meta( $message_id, '_tc10_mail_status', $sent ? 'sent' : 'failed' );
		update_post_meta( $message_id, '_tc10_mail_error', $error );
	}
	return (bool) $sent;
}

/**
 * Columns in the Messages list.
 */
add_filter(
	'manage_tc10_message_posts_columns',
	function ( $columns ) {
		return array(
			'cb'           => $columns['cb'],
			'title'        => __( 'From', 'tc10' ),
			'tc10_type'    => __( 'Form', 'tc10' ),
			'tc10_email'   => __( 'Email', 'tc10' ),
			'tc10_company' => __( 'Company', 'tc10' ),
			'tc10_mail'    => __( 'Email delivery', 'tc10' ),
			'date'         => $columns['date'],
		);
	}
);

add_action(
	'manage_tc10_message_posts_custom_column',
	function ( $column, $post_id ) {
		switch ( $column ) {
			case 'tc10_type':
				echo 'newsletter' === get_post_meta( $post_id, '_tc10_type', true ) ? esc_html__( 'Newsletter', 'tc10' ) : esc_html__( 'Contact', 'tc10' );
				break;
			case 'tc10_email':
				$email = (string) get_post_meta( $post_id, '_tc10_email', true );
				echo $email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : '—';
				break;
			case 'tc10_company':
				$company = (string) get_post_meta( $post_id, '_tc10_company', true );
				echo esc_html( $company ? $company : '—' );
				break;
			case 'tc10_mail':
				$status = (string) get_post_meta( $post_id, '_tc10_mail_status', true );
				$to     = (string) get_post_meta( $post_id, '_tc10_mail_to', true );
				if ( 'sent' === $status ) {
					/* translators: %s: recipient email. */
					echo esc_html( sprintf( __( 'Handed over to %s', 'tc10' ), $to ) );
				} elseif ( 'failed' === $status ) {
					echo '<strong style="color:#b32d2e">' . esc_html__( 'Failed', 'tc10' ) . '</strong>';
					$error = (string) get_post_meta( $post_id, '_tc10_mail_error', true );
					if ( $error ) {
						echo '<br><small>' . esc_html( $error ) . '</small>';
					}
				} else {
					echo '—';
				}
				break;
		}
	},
	10,
	2
);

/**
 * Details box on a single message.
 */
add_action(
	'add_meta_boxes_tc10_message',
	function () {
		add_meta_box(
			'tc10_message_details',
			__( 'Details', 'tc10' ),
			function ( $post ) {
				$rows = array(
					__( 'Email', 'tc10' )          => get_post_meta( $post->ID, '_tc10_email', true ),
					__( 'Company', 'tc10' )        => get_post_meta( $post->ID, '_tc10_company', true ),
					__( 'Page', 'tc10' )           => get_post_meta( $post->ID, '_tc10_page', true ),
					__( 'Sent to', 'tc10' )        => get_post_meta( $post->ID, '_tc10_mail_to', true ),
					__( 'Email delivery', 'tc10' ) => get_post_meta( $post->ID, '_tc10_mail_status', true ),
					__( 'Error', 'tc10' )          => get_post_meta( $post->ID, '_tc10_mail_error', true ),
				);
				echo '<table class="widefat striped"><tbody>';
				foreach ( $rows as $label => $value ) {
					if ( '' === (string) $value ) {
						continue;
					}
					echo '<tr><th style="width:9em">' . esc_html( $label ) . '</th><td>' . esc_html( $value ) . '</td></tr>';
				}
				echo '</tbody></table>';
			},
			'tc10_message',
			'side'
		);
	}
);

/**
 * Explains on the Messages screen what "handed over" means and how to make delivery reliable.
 */
add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || 'tc10_message' !== $screen->post_type ) {
			return;
		}
		echo '<div class="notice notice-info"><p>' . esc_html__( 'Every contact and newsletter submission is kept here. "Handed over" means WordPress passed the email to the server; it can still be blocked or land in spam if the site sends without SMTP. Set up SMTP (for example with the free FluentSMTP or WP Mail SMTP plugin) for reliable delivery.', 'tc10' ) . '</p></div>';
	}
);
