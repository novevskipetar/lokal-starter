<?php
/** Osnova teme: fontovi, stilovi, naslovi, prevod sadržaja iz baze, datumi. */
if ( ! defined( 'ABSPATH' ) ) exit;
/* ---------------------------------------------------------------
 * Tema
 * ------------------------------------------------------------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	// Lokalni fontovi (fonts.local, fajl u child ili roditeljskoj temi) imaju prednost nad Google adresom:
	// ne šalju podatke Google-u i traka za kolačiće ih ne blokira.
	$local = mp_cfg( 'fonts.local' );
	if ( $local && is_readable( mp_locate( $local ) ) ) {
		wp_enqueue_style( 'mp-fonts', mp_locate_uri( $local ), array(), MP_VER );
	} elseif ( mp_cfg( 'fonts.url' ) ) {
		wp_enqueue_style( 'mp-fonts', mp_cfg( 'fonts.url' ), array(), null );
	}
	$deps = class_exists( 'WooCommerce' ) ? array( 'woocommerce-general' ) : array();
	wp_enqueue_style( 'mp-style', get_template_directory_uri() . '/style.css', $deps, MP_VER );
	wp_add_inline_style( 'mp-style', mp_css_vars() );
	if ( get_stylesheet_directory() !== get_template_directory() ) {
		wp_enqueue_style( 'mp-child', get_stylesheet_uri(), array( 'mp-style' ), wp_get_theme()->get( 'Version' ) );
	}
	wp_enqueue_script( 'mp-main', get_template_directory_uri() . '/assets/main.js', array( 'jquery' ), MP_VER, true );
	if ( class_exists( 'WooCommerce' ) ) wp_enqueue_script( 'wc-cart-fragments' );
} );

add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_singular() && 'en' === mp_lang() ) {
		$en = get_post_meta( get_queried_object_id(), '_mp_en_name', true );
		if ( $en ) $parts['title'] = $en;
	}
	if ( isset( $parts['site'] ) ) $parts['site'] = mp_t( 'brand' );
	if ( isset( $parts['tagline'] ) ) $parts['tagline'] = mp_t( 'tagline' );
	return array_map( 'mp_conv', $parts );
} );

// SEO dodaci (npr. SureRank) prave svoj naslov taba: i njega prilagođavamo pismu.
foreach ( array( 'pre_get_document_title', 'document_title' ) as $mp_h ) {
	add_filter( $mp_h, function ( $t ) { return '' === $t ? $t : mp_conv( $t ); }, 999 );
}

// WooCommerce pamti sadržaj korpe u browseru; kad se promeni jezik, briše se ta kopija.
add_action( 'wp_head', function () {
	echo "<script>try{var l='" . esc_js( mp_lang() ) . "';if(sessionStorage.getItem('mp_lang')!==l){Object.keys(sessionStorage).forEach(function(k){if(k.indexOf('wc_')===0)sessionStorage.removeItem(k)});sessionStorage.setItem('mp_lang',l)}}catch(e){}</script>\n";
}, 1 );

/** Prevod naslova/opisa iz baze: engleski iz meta polja, ćirilica preslovljavanjem. */
function mp_ptext( $val, $id, $key ) {
	if ( 'en' === mp_lang() ) { $en = get_post_meta( $id, $key, true ); return $en ? $en : $val; }
	return mp_conv( $val );
}
add_filter( 'the_title', function ( $t, $id = 0 ) {
	return ( mp_front() && $id ) ? mp_ptext( $t, $id, '_mp_en_name' ) : $t;
}, 10, 2 );
add_filter( 'the_content', function ( $c ) {
	if ( ! mp_front() ) return $c;
	if ( 'en' === mp_lang() && in_the_loop() ) { $en = get_post_meta( get_the_ID(), '_mp_en_desc', true ); if ( $en ) return wpautop( $en ); }
	return mp_conv( $c );
}, 5 );
// Datumi: srpski redosled ("12. decembar 2026."), na latinici bez ćiriličnih meseci.
add_filter( 'option_date_format', function ( $f ) {
	if ( ! mp_front() ) return $f;
	return 'en' === mp_lang() ? 'F j, Y' : 'j. F Y.';
} );
add_filter( 'date_i18n', function ( $d ) {
	return ( mp_front() && 'sr-latn' === mp_lang() ) ? mp_c2l( $d ) : $d;
} );

/** Boje i fontovi iz site-config.php kao CSS promenljive (:root). */
function mp_css_vars() {
	$out = array();
	foreach ( (array) mp_cfg( 'colors', array() ) as $k => $v ) {
		$name  = '--' . str_replace( '_', '-', $k );
		$out[] = $name . ':' . ( is_array( $v ) ? 'light-dark(' . $v[0] . ',' . $v[1] . ')' : $v );
	}
	$out[] = '--font-head:' . mp_cfg( 'fonts.head' );
	$out[] = '--font-body:' . mp_cfg( 'fonts.body' );
	$out[] = '--head-weight:' . (int) mp_cfg( 'fonts.head_weight', 600 );
	$out[] = '--bullet:"' . str_replace( '"', '', (string) mp_cfg( 'fonts.bullet', '•' ) ) . '"';
	return ':root{' . implode( ';', $out ) . '}';
}

/** Adresa za stavku menija: 'shop', 'cart', 'checkout', sidro '#id' na naslovnoj ili putanja '/usluge/' (dobija prefiks jezika). */
function mp_nav_url( $target ) {
	if ( '#' === substr( $target, 0, 1 ) ) return home_url( '/' ) . $target;
	if ( '/' === substr( $target, 0, 1 ) ) return home_url( $target );
	return mp_url( $target );
}
