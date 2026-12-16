<?php
/**
 * Auto Komerc: dodaci samo za ovaj sajt.
 *  - vozila (kategorija shop.cars_cat): kartice sa podacima, bez korpe, upit umesto kupovine
 *  - grupe delova kao dugmad na stranicama kategorija
 *  - spisak usluga (naslovna i stranica /usluge/)
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* ---------- Vozila ---------- */
function ak_is_car( $p ) {
	static $cache = array();
	$id = is_object( $p ) ? $p->get_id() : (int) $p;
	if ( ! isset( $cache[ $id ] ) ) $cache[ $id ] = has_term( mp_cfg( 'shop.cars_cat' ), 'product_cat', $id );
	return $cache[ $id ];
}
/** Reči iz baze koje imaju engleski par (gorivo, menjač). */
function ak_tr( $s ) {
	$en = array( 'Dizel' => 'Diesel', 'Benzin' => 'Petrol', 'Hibrid' => 'Hybrid', 'Električni' => 'Electric', 'Manuelni' => 'Manual', 'Automatski' => 'Automatic' );
	return 'en' === mp_lang() ? ( isset( $en[ $s ] ) ? $en[ $s ] : $s ) : mp_conv( $s );
}
function ak_num( $n ) { return number_format( (float) $n, 0, '', 'en' === mp_lang() ? ',' : '.' ); }
/** Podaci o vozilu iz meta polja _ak_*: [ključ teksta, vrednost]. */
function ak_car_specs( $id ) {
	$m = function ( $k ) use ( $id ) { return get_post_meta( $id, '_ak_' . $k, true ); };
	$out = array();
	if ( $m( 'year' ) ) $out['car_year'] = $m( 'year' ) . ( 'en' === mp_lang() ? '' : '.' );
	if ( $m( 'km' ) ) $out['car_km'] = ak_num( $m( 'km' ) ) . ' km';
	if ( $m( 'fuel' ) ) $out['car_fuel'] = ak_tr( $m( 'fuel' ) );
	if ( $m( 'gear' ) ) $out['car_gear'] = ak_tr( $m( 'gear' ) );
	if ( $m( 'power' ) ) $out['car_power'] = $m( 'power' ) . ' kW (' . round( $m( 'power' ) * 1.36 ) . ( 'en' === mp_lang() ? ' hp' : ' KS' ) . ')';
	return $out;
}
function ak_car_card( $p, $tag = 'article' ) {
	$link  = esc_url( $p->get_permalink() );
	$s     = ak_car_specs( $p->get_id() );
	$chips = '';
	foreach ( array( 'car_year', 'car_km', 'car_fuel', 'car_gear' ) as $k ) {
		if ( isset( $s[ $k ] ) ) $chips .= '<li>' . esc_html( $s[ $k ] ) . '</li>';
	}
	return '<' . $tag . ' class="card product car">'
		. '<a class="pic" href="' . $link . '" tabindex="-1">'
		. ( $p->get_image_id() ? wp_get_attachment_image( $p->get_image_id(), 'woocommerce_single', false, array( 'alt' => $p->get_name(), 'sizes' => '(max-width: 600px) 100vw, 400px' ) ) : mp_placeholder() ) . '</a>'
		. '<h3><a href="' . $link . '">' . esc_html( $p->get_name() ) . '</a></h3>'
		. ( $chips ? '<ul class="chips">' . $chips . '</ul>' : '' )
		. '<div class="row"><span class="price">' . $p->get_price_html() . '</span><a class="btn ghost" href="' . $link . '">' . esc_html( mp_t( 'car_more' ) ) . '</a></div>'
		. '</' . $tag . '>';
}
// Vozila se ne kupuju preko korpe: cena se prikazuje, a umesto dugmeta ide upit.
add_filter( 'woocommerce_is_purchasable', function ( $ok, $p ) { return ak_is_car( $p ) ? false : $ok; }, 10, 2 );
add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	if ( ! $product || ! ak_is_car( $product ) ) return;
	$specs = ak_car_specs( $product->get_id() );
	echo '<div class="car-specs"><h2>' . esc_html( mp_t( 'car_specs' ) ) . '</h2><dl>';
	foreach ( $specs as $k => $v ) echo '<div><dt>' . esc_html( mp_t( $k ) ) . '</dt><dd>' . esc_html( $v ) . '</dd></div>';
	echo '</dl><p class="note">' . esc_html( mp_t( 'car_note' ) ) . '</p><div class="acts">'
		. '<a class="btn" href="' . esc_url( add_query_arg( 'vozilo', $product->get_id(), home_url( '/kontakt/' ) ) ) . '#upit">' . esc_html( mp_t( 'car_ask' ) ) . '</a>'
		. '<a class="btn ghost" href="tel:' . esc_attr( mp_cfg( 'contact.phone' ) ) . '">' . esc_html( mp_t( 'car_call' ) ) . '</a></div></div>';
}, 25 );

/* ---------- Grupe delova kao dugmad (stranice kategorija) ---------- */
add_action( 'woocommerce_archive_description', function () {
	if ( ! is_product_category() ) return;
	$parts = get_term_by( 'slug', mp_cfg( 'shop.parts_cat' ), 'product_cat' );
	$cur   = get_queried_object();
	if ( ! $parts || ! $cur || ( $cur->term_id !== $parts->term_id && $cur->parent !== $parts->term_id ) ) return;
	$kids = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $parts->term_id, 'hide_empty' => false, 'orderby' => 'meta_value_num', 'meta_key' => 'order' ) );
	echo '<nav class="subcats" aria-label="' . esc_attr( mp_t( 'subcats' ) ) . '">';
	echo '<a href="' . esc_url( get_term_link( $parts ) ) . '"' . ( $cur->term_id === $parts->term_id ? ' aria-current="page"' : '' ) . '>' . esc_html( mp_t( 'all_parts' ) ) . '</a>';
	foreach ( $kids as $k ) {
		echo '<a href="' . esc_url( get_term_link( $k ) ) . '"' . ( $cur->term_id === $k->term_id ? ' aria-current="page"' : '' ) . '>' . esc_html( mp_term_name( $k ) ) . '</a>';
	}
	echo '</nav>';
}, 20 );
// Na stranicama kategorija ne prikazujemo WooCommerce kućice podkategorija (imamo dugmad iznad).
add_filter( 'option_woocommerce_category_archive_display', function () { return ''; } );
add_filter( 'loop_shop_per_page', function () { return 24; } );

/* ---------- Usluge ---------- */
/** [ikonica, ključ teksta (sv1 → sv1t/sv1p), cena (ključ teksta ili '')] */
function ak_services() {
	return array(
		array( 'i-lease', 'sv1', 'sv_free' ),
		array( 'i-swap', 'sv2', 'sv_free' ),
		array( 'i-tyre', 'sv3', 'sv3price' ),
		array( 'i-radio', 'sv4', 'sv4price' ),
		array( 'i-diag', 'sv5', 'sv5price' ),
		array( 'i-doc', 'sv6', '' ),
		array( 'i-shield', 'sv7', '' ),
		array( 'i-truck', 'sv8', '' ),
	);
}
function ak_service_card( $s, $with_price = false ) {
	list( $icon, $k, $price ) = $s;
	$pr = '';
	if ( $with_price && $price ) {
		$pr = '<span class="sv-price">' . ( 'sv_free' === $price ? '' : esc_html( mp_t( 'price_from' ) ) . ' ' ) . '<b>' . esc_html( mp_t( $price ) ) . '</b></span>';
	}
	return '<article class="sv"><svg class="sv-ic" aria-hidden="true"><use href="#' . esc_attr( $icon ) . '"/></svg><h3>' . esc_html( mp_t( $k . 't' ) ) . '</h3><p>' . esc_html( mp_t( $k . 'p' ) ) . '</p>' . $pr . '</article>';
}

/** Vozilo iz upita (?vozilo=ID) za stranicu kontakta. */
function ak_enquiry_car() {
	$id = isset( $_GET['vozilo'] ) ? absint( $_GET['vozilo'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$p  = $id && function_exists( 'wc_get_product' ) ? wc_get_product( $id ) : null;
	return ( $p && 'publish' === $p->get_status() && ak_is_car( $p ) ) ? $p : null;
}
// Stranica sa ?vozilo= je ista stranica: kanonska adresa ostaje bez upita i ne indeksira se posebno.
add_filter( 'wp_robots', function ( $r ) {
	if ( isset( $_GET['vozilo'] ) ) $r['noindex'] = true; // phpcs:ignore WordPress.Security.NonceVerification
	return $r;
}, 20 );

/** Da li je stavka menija trenutna stranica (za aria-current). */
function ak_nav_current( $target ) {
	if ( '/' !== substr( $target, 0, 1 ) ) return false;
	$path = trailingslashit( strtok( $GLOBALS['mp_path'], '?' ) );
	$t    = mp_home_path() . $target;
	if ( $path === $t ) return true;
	// Proizvod ili podkategorija pripada stavci "Automobili" / "Auto delovi".
	if ( function_exists( 'is_product' ) && ( is_product() || is_product_category() ) ) {
		$slug = basename( untrailingslashit( $target ) );
		if ( is_product() ) return has_term( $slug, 'product_cat', get_queried_object_id() ) || ( ( $par = get_term_by( 'slug', $slug, 'product_cat' ) ) && array_intersect( wp_get_post_terms( get_queried_object_id(), 'product_cat', array( 'fields' => 'ids' ) ), get_term_children( $par->term_id, 'product_cat' ) ) );
		$cur = get_queried_object();
		$par = get_term_by( 'slug', $slug, 'product_cat' );
		return $par && $cur && $cur->parent === $par->term_id;
	}
	return false;
}
