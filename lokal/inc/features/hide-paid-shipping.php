<?php
/** Funkcija: kad važi besplatna dostava, plaćena (flat rate) se ne prikazuje. */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( class_exists( 'WooCommerce' ) || defined( 'WC_PLUGIN_FILE' ) ) {
	// Kad važi besplatna dostava, ne prikazuje se i plaćena.
	add_filter( 'woocommerce_package_rates', function ( $rates ) {
		$free = array_filter( $rates, function ( $r ) { return 'free_shipping' === $r->method_id; } );
		if ( ! $free ) return $rates;
		return array_filter( $rates, function ( $r ) { return 'flat_rate' !== $r->method_id; } );
	}, 100 );
}
