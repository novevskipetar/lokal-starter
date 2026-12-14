<?php
/**
 * Podešavanja sajta: config-defaults.php iz roditeljske teme, preko kojih idu
 * vrednosti iz site-config.php child teme.
 *
 * Asocijativni nizovi se spajaju po ključu, a liste (sections, nav, hours...)
 * iz child teme zamenjuju podrazumevane u celini.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function mp_is_list( $a ) {
	return is_array( $a ) && ( array() === $a || array_keys( $a ) === range( 0, count( $a ) - 1 ) );
}
function mp_merge( $base, $over ) {
	foreach ( $over as $k => $v ) {
		if ( is_array( $v ) && ! mp_is_list( $v ) && isset( $base[ $k ] ) && is_array( $base[ $k ] ) && ! mp_is_list( $base[ $k ] ) ) {
			$base[ $k ] = mp_merge( $base[ $k ], $v );
		} else {
			$base[ $k ] = $v;
		}
	}
	return $base;
}

/** Vrednost podešavanja po putanji sa tačkama, npr. mp_cfg( 'contact.email' ). */
function mp_cfg( $path = null, $default = null ) {
	static $c = null;
	if ( null === $c ) {
		$c     = require dirname( __DIR__ ) . '/config-defaults.php';
		$child = get_stylesheet_directory() . '/site-config.php';
		if ( get_stylesheet_directory() !== get_template_directory() && is_readable( $child ) ) $c = mp_merge( $c, require $child );
	}
	if ( null === $path ) return $c;
	$v = $c;
	foreach ( explode( '.', $path ) as $k ) {
		if ( ! is_array( $v ) || ! array_key_exists( $k, $v ) ) return $default;
		$v = $v[ $k ];
	}
	return $v;
}

/** Putanja do fajla: prvo child tema, pa roditeljska. */
function mp_locate( $rel ) {
	$c = get_stylesheet_directory() . '/' . $rel;
	return is_readable( $c ) ? $c : get_template_directory() . '/' . $rel;
}

/** Adresa fajla: prvo child tema, pa roditeljska. */
function mp_locate_uri( $rel ) {
	return is_readable( get_stylesheet_directory() . '/' . $rel ) ? get_stylesheet_directory_uri() . '/' . $rel : get_template_directory_uri() . '/' . $rel;
}
