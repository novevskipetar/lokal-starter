<?php
/** Funkcija: datum dostave (obavezan) i poruka na kartici pri plaćanju. Uključuje se u site-config.php: features.delivery_date. */
if ( ! defined( 'ABSPATH' ) ) exit;
if ( class_exists( 'WooCommerce' ) || defined( 'WC_PLUGIN_FILE' ) ) {
	// Polja na plaćanju: datum dostave (obavezno) i poruka za karticu.
	add_action( 'woocommerce_before_order_notes', function ( $checkout ) {
		echo '<div class="mp-delivery"><h3>' . esc_html( mp_t( 'del_box' ) ) . '</h3><p class="note">' . esc_html( mp_t( 'del_note' ) ) . '</p>';
		woocommerce_form_field( 'cd_delivery_date', array( 'type' => 'date', 'required' => true, 'label' => mp_t( 'del_date' ), 'id' => 'cd_delivery_date' ), $checkout->get_value( 'cd_delivery_date' ) );
		woocommerce_form_field( 'cd_card_message', array( 'type' => 'textarea', 'label' => mp_t( 'card_msg' ), 'placeholder' => mp_t( 'card_ph' ), 'maxlength' => 250 ), $checkout->get_value( 'cd_card_message' ) );
		echo '</div>';
	} );
	add_action( 'woocommerce_after_checkout_validation', function ( $data, $errors ) {
		$d = isset( $_POST['cd_delivery_date'] ) ? sanitize_text_field( wp_unslash( $_POST['cd_delivery_date'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $d ) ) { $errors->add( 'cd_date', mp_t( 'del_req' ) ); return; }
		if ( $d < wp_date( 'Y-m-d' ) ) $errors->add( 'cd_date', mp_t( 'del_past' ) );
	}, 10, 2 );
	add_action( 'woocommerce_checkout_create_order', function ( $order ) {
		// phpcs:disable WordPress.Security.NonceVerification
		if ( ! empty( $_POST['cd_delivery_date'] ) ) $order->update_meta_data( '_cd_delivery_date', sanitize_text_field( wp_unslash( $_POST['cd_delivery_date'] ) ) );
		if ( ! empty( $_POST['cd_card_message'] ) ) $order->update_meta_data( '_cd_card_message', sanitize_textarea_field( wp_unslash( $_POST['cd_card_message'] ) ) );
		// phpcs:enable
	} );
	/** Datum dostave i poruka, za admin, mejlove i stranicu "Hvala". */
	function cd_delivery_rows( $order ) {
		$rows = array();
		$d    = $order->get_meta( '_cd_delivery_date' );
		if ( $d ) $rows[ mp_t( 'del_date' ) ] = date_i18n( get_option( 'date_format' ), strtotime( $d ) );
		$m = $order->get_meta( '_cd_card_message' );
		if ( $m ) $rows[ mp_t( 'card_msg' ) ] = $m;
		return $rows;
	}
	add_action( 'woocommerce_admin_order_data_after_shipping_address', function ( $order ) {
		foreach ( cd_delivery_rows( $order ) as $k => $v ) echo '<p><strong>' . esc_html( $k ) . ':</strong><br>' . nl2br( esc_html( $v ) ) . '</p>';
	} );
	add_filter( 'woocommerce_email_order_meta_fields', function ( $f, $sent, $order ) {
		foreach ( cd_delivery_rows( $order ) as $k => $v ) $f[] = array( 'label' => $k, 'value' => $v );
		return $f;
	}, 10, 3 );
	add_action( 'woocommerce_order_details_after_order_table', function ( $order ) {
		$rows = cd_delivery_rows( $order );
		if ( ! $rows ) return;
		echo '<div class="mp-delivery">';
		foreach ( $rows as $k => $v ) echo '<p><strong>' . esc_html( $k ) . ':</strong> ' . nl2br( esc_html( $v ) ) . '</p>';
		echo '</div>';
	} );
}
