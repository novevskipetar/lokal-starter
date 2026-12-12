<?php
/** Samo lokalno: Avast Mail Shield presreće SMTP; koristi se wp-content/mp-local-ca-bundle.crt. */
if ( ! defined( 'ABSPATH' ) ) exit;
add_action( 'phpmailer_init', function ( $mailer ) {
	$ca = WP_CONTENT_DIR . '/mp-local-ca-bundle.crt';
	if ( 'local' !== wp_get_environment_type() && false === strpos( (string) get_option( 'home' ), '.local' ) ) return;
	if ( ! is_readable( $ca ) ) return;
	$mailer->SMTPOptions = array( 'ssl' => array( 'cafile' => $ca, 'verify_peer' => true, 'verify_peer_name' => true ) );
}, 20 );
