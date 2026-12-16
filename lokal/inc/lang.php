<?php
/** Jezički motor: tri jezika (latinica, ćirilica, engleski), adrese /cir/ i /en/, preslovljavanje. */
if ( ! defined( 'ABSPATH' ) ) exit;
/* ---------------------------------------------------------------
 * Jezik: ?lang=sr-cyrl|sr-latn|en, pamti se u kolačiću mp_lang.
 * Sadržaj se piše latinicom; ćirilica se dobija preslovljavanjem,
 * a engleski iz rečnika teme i polja _mp_en_* na proizvodima.
 * ------------------------------------------------------------- */
function mp_langs() { return array( 'sr-cyrl' => 'Ћир', 'sr-latn' => 'Lat', 'en' => 'EN' ); }

/*
 * Svaki jezik ima svoju adresu (zbog pretraživača):
 *   latinica  /proizvod/bagremov-med/
 *   ćirilica  /cir/proizvod/bagremov-med/
 *   engleski  /en/proizvod/bagremov-med/
 * Prefiks se skida pre nego što WordPress pročita adresu, a home_url() ga dodaje
 * u sve linkove, pa posetilac ostaje na izabranom jeziku.
 */
function mp_prefixes() { return array( 'sr-cyrl' => 'cir', 'en' => 'en' ); }
function mp_home_path() { return rtrim( (string) wp_parse_url( get_option( 'home' ), PHP_URL_PATH ), '/' ); }

$GLOBALS['mp_url_lang'] = null;
$GLOBALS['mp_path']     = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
if ( ! is_admin() && isset( $_SERVER['REQUEST_URI'] ) ) {
	$mp_uri = (string) $_SERVER['REQUEST_URI'];
	foreach ( mp_prefixes() as $mp_code => $mp_pre ) {
		$mp_base = mp_home_path() . '/' . $mp_pre;
		if ( $mp_uri === $mp_base || 0 === strpos( $mp_uri, $mp_base . '/' ) || 0 === strpos( $mp_uri, $mp_base . '?' ) ) {
			$mp_rest                 = substr( $mp_uri, strlen( $mp_base ) );
			$GLOBALS['mp_url_lang']  = $mp_code;
			$GLOBALS['mp_orig_uri']  = $mp_uri;
			$GLOBALS['mp_path']      = mp_home_path() . ( '' === $mp_rest || '?' === $mp_rest[0] ? '/' . $mp_rest : $mp_rest );
			$_SERVER['REQUEST_URI']  = $GLOBALS['mp_path'];
			break;
		}
	}
}
// Posle čitanja adrese vraćamo pravu, da se WordPress ne bi preusmeravao u krug.
add_action( 'parse_request', function () {
	if ( isset( $GLOBALS['mp_orig_uri'] ) ) $_SERVER['REQUEST_URI'] = $GLOBALS['mp_orig_uri'];
}, 0 );

function mp_lang() {
	static $l = null;
	if ( null !== $l ) return $l;
	if ( $GLOBALS['mp_url_lang'] ) return $l = $GLOBALS['mp_url_lang'];
	// Pozadinski zahtevi bez prefiksa (admin-ajax i sl.) uzimaju jezik iz kolačića.
	$uri = $GLOBALS['mp_path'];
	$bg  = wp_doing_ajax() || isset( $_GET['wc-ajax'] ) || isset( $_GET['rest_route'] ) || false !== strpos( $uri, '/wp-json/' );
	$ok  = array_keys( mp_langs() );
	if ( $bg && isset( $_COOKIE['mp_lang'] ) && in_array( $_COOKIE['mp_lang'], $ok, true ) ) return $l = $_COOKIE['mp_lang'];
	return $l = 'sr-latn';
}
function mp_front() { return ! is_admin() || wp_doing_ajax(); }

/** Adresa iste stranice na drugom jeziku (bez upita ?...). */
function mp_lang_url( $code, $path = null ) {
	if ( null === $path ) $path = strtok( $GLOBALS['mp_path'], '?' );
	$hp   = mp_home_path();
	$path = '/' . ltrim( (string) substr( $path, strlen( $hp ) ), '/' );
	$pre  = mp_prefixes();
	return untrailingslashit( get_option( 'home' ) ) . ( isset( $pre[ $code ] ) ? '/' . $pre[ $code ] : '' ) . $path;
}

// Svi linkovi na sajtu dobijaju prefiks izabranog jezika.
add_filter( 'home_url', function ( $url ) {
	if ( is_admin() && ! wp_doing_ajax() ) return $url;
	$pre = mp_prefixes();
	$l   = mp_lang();
	if ( ! isset( $pre[ $l ] ) ) return $url;
	$base = untrailingslashit( set_url_scheme( get_option( 'home' ), wp_parse_url( $url, PHP_URL_SCHEME ) ) );
	if ( 0 !== strpos( $url, $base ) ) return $url;
	$rest = substr( $url, strlen( $base ) );
	if ( 0 === strpos( $rest, '/' . $pre[ $l ] . '/' ) || '/' . $pre[ $l ] === $rest ) return $url;
	return $base . '/' . $pre[ $l ] . ( '' === $rest ? '' : ( '/' === $rest[0] ? $rest : '/' . $rest ) );
}, 10, 1 );

add_action( 'init', function () {
	if ( is_admin() ) return;
	// Stari linkovi ?lang=xx vode na novu adresu tog jezika.
	if ( isset( $_GET['lang'] ) && isset( mp_langs()[ $_GET['lang'] ] ) ) {
		wp_safe_redirect( mp_lang_url( $_GET['lang'], strtok( $GLOBALS['mp_path'], '?' ) ), 301 );
		exit;
	}
	// Kolačić pamti jezik za pozadinske zahteve (korpa, forme).
	$bg = wp_doing_ajax() || isset( $_GET['wc-ajax'] ) || false !== strpos( $GLOBALS['mp_path'], '/wp-json/' );
	if ( ! $bg && ( ! isset( $_COOKIE['mp_lang'] ) || $_COOKIE['mp_lang'] !== mp_lang() ) ) {
		setcookie( 'mp_lang', mp_lang(), time() + YEAR_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN );
	}
}, 1 );

// Engleski: WordPress i WooCommerce prelaze na en_US.
add_action( 'after_setup_theme', function () {
	if ( mp_front() && 'en' === mp_lang() ) switch_to_locale( 'en_US' );
}, 1 );

function mp_l2c( $s ) {
	static $m = null;
	if ( null === $m ) {
		$m = array( 'Lj' => 'Љ', 'LJ' => 'Љ', 'lj' => 'љ', 'Nj' => 'Њ', 'NJ' => 'Њ', 'nj' => 'њ', 'Dž' => 'Џ', 'DŽ' => 'Џ', 'dž' => 'џ' );
		$a = preg_split( '//u', 'abvgdđežzijklmnoprstćufhcčšABVGDĐEŽZIJKLMNOPRSTĆUFHCČŠ', -1, PREG_SPLIT_NO_EMPTY );
		$b = preg_split( '//u', 'абвгдђежзијклмнопрстћуфхцчшАБВГДЂЕЖЗИЈКЛМНОПРСТЋУФХЦЧШ', -1, PREG_SPLIT_NO_EMPTY );
		foreach ( $a as $i => $c ) $m[ $c ] = $b[ $i ];
	}
	return mp_protected( $s, $m );
}
function mp_c2l( $s ) {
	static $m = null;
	if ( null === $m ) {
		$m = array( 'Љ' => 'Lj', 'љ' => 'lj', 'Њ' => 'Nj', 'њ' => 'nj', 'Џ' => 'Dž', 'џ' => 'dž' );
		$a = preg_split( '//u', 'абвгдђежзијклмнопрстћуфхцчшАБВГДЂЕЖЗИЈКЛМНОПРСТЋУФХЦЧШ', -1, PREG_SPLIT_NO_EMPTY );
		$b = preg_split( '//u', 'abvgdđežzijklmnoprstćufhcčšABVGDĐEŽZIJKLMNOPRSTĆUFHCČŠ', -1, PREG_SPLIT_NO_EMPTY );
		foreach ( $a as $i => $c ) if ( ! isset( $m[ $c ] ) ) $m[ $c ] = $b[ $i ];
	}
	return strtr( $s, $m );
}
// Ne dira HTML oznake, entitete, mejlove ni linkove. Strane reči (sa q, w, x, y) i reči iz
// site-config.php 'keep_latin' (marke, modeli, oznake) ostaju latinicom i na ćirilici.
function mp_protected( $s, $map ) {
	static $re = null;
	if ( null === $re ) {
		$words = array_map( function ( $w ) { return preg_quote( $w, '/' ); }, (array) mp_cfg( 'keep_latin', array() ) );
		usort( $words, function ( $a, $b ) { return strlen( $b ) - strlen( $a ); } );
		$re = '/(<[^>]*>|\[[^\]]*\]|&[#a-zA-Z0-9]+;|[\w.+-]+@[\w-]+\.[\w.-]+|https?:\/\/\S+|www\.\S+|%[0-9]?\$?[sd]|\b\w*[qwxyQWXY]\w*\b'
			. ( $words ? '|(?<!\w)(?:' . implode( '|', $words ) . ')(?!\w)' : '' ) . ')/u';
	}
	$p = preg_split( $re, (string) $s, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $p as $i => &$x ) if ( 0 === $i % 2 ) $x = strtr( $x, $map );
	return implode( '', $p );
}
/** Latinični tekst prikazan na izabranom jeziku (bez engleskog prevoda). */
function mp_conv( $s ) { return 'sr-cyrl' === mp_lang() ? mp_l2c( $s ) : $s; }

/** Tekst iz baze (latinica) sa engleskom zamenom iz rečnika mp_en_map(). */
function mp_x( $s ) {
	if ( 'en' === mp_lang() ) { $m = mp_en_map(); return isset( $m[ $s ] ) ? $m[ $s ] : $s; }
	return mp_conv( $s );
}
function mp_en_map() {
	return (array) mp_cfg( 'en_map', array() ) + array(
		'Plaćanje pouzećem' => 'Cash on delivery',
		'Plaćate kuriru gotovinom pri preuzimanju paketa.' => 'Pay the courier in cash when the parcel arrives.',
		'Dostava kurirom' => 'Courier delivery',
		'Dostava po Beogradu' => 'Delivery in Belgrade',
		'Lično preuzimanje u radnji' => 'Pick up at the shop',
		'Besplatna dostava' => 'Free delivery',
		'Srbija' => 'Serbia',
	);
}

// WordPress i WooCommerce prevodi za sr_RS su ćirilični: za latinicu ih preslovljavamo.
if ( mp_front() && 'sr-latn' === mp_lang() ) {
	$mp_gt = function ( $t ) { return mp_c2l( $t ); };
	add_filter( 'gettext', $mp_gt, 99 );
	add_filter( 'ngettext', $mp_gt, 99 );
	add_filter( 'gettext_with_context', $mp_gt, 99 );
	add_filter( 'ngettext_with_context', $mp_gt, 99 );
}

function mp_hreflang( $code ) {
	$m = array( 'sr-cyrl' => 'sr-Cyrl', 'sr-latn' => 'sr-Latn', 'en' => 'en' );
	return $m[ $code ];
}
add_filter( 'language_attributes', function ( $out ) {
	if ( is_admin() ) return $out;
	return 'lang="' . mp_hreflang( mp_lang() ) . '"';
} );

/* Tekstovi teme: [latinica, engleski]. Ćirilica se pravi iz latinice.
 * Podrazumevani su u inc/strings.php, a child tema ih menja u svom strings.php. */
function mp_t( $k ) {
	static $T = null;
	if ( null === $T ) {
		$T     = require __DIR__ . '/strings.php';
		$child = get_stylesheet_directory() . '/strings.php';
		if ( get_stylesheet_directory() !== get_template_directory() && is_readable( $child ) ) $T = array_merge( $T, require $child );
	}
	if ( ! isset( $T[ $k ] ) ) return $k;
	return 'en' === mp_lang() ? $T[ $k ][1] : mp_conv( $T[ $k ][0] );
}
function mp_e( $k ) { echo esc_html( mp_t( $k ) ); }
