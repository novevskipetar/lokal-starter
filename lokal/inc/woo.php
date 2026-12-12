<?php
/** WooCommerce: prevodi, kartice proizvoda, sažetak korpe, kategorije na tri jezika. */
if ( ! defined( 'ABSPATH' ) ) exit;
/* ---------------------------------------------------------------
 * WooCommerce
 * ------------------------------------------------------------- */
if ( class_exists( 'WooCommerce' ) || defined( 'WC_PLUGIN_FILE' ) ) {
	foreach ( array(
		'woocommerce_product_get_name'              => '_mp_en_name',
		'woocommerce_product_get_short_description' => '_mp_en_short',
		'woocommerce_product_get_description'       => '_mp_en_desc',
	) as $hook => $key ) {
		add_filter( $hook, function ( $v, $p ) use ( $key ) { return mp_front() ? mp_ptext( $v, $p->get_id(), $key ) : $v; }, 10, 2 );
	}
	add_filter( 'woocommerce_short_description', function ( $s ) {
		global $product;
		return ( mp_front() && $product ) ? mp_ptext( $s, $product->get_id(), '_mp_en_short' ) : $s;
	}, 5 );
	add_filter( 'woocommerce_page_title', function ( $t ) { return mp_ptext( $t, wc_get_page_id( 'shop' ), '_mp_en_name' ); } );
	add_filter( 'woocommerce_currency_symbol', function ( $s, $c ) {
		if ( 'RSD' !== $c || ! mp_front() ) return $s;
		return 'en' === mp_lang() ? 'RSD' : mp_conv( 'din.' );
	}, 10, 2 );
	add_filter( 'wc_get_price_thousand_separator', function ( $s ) { return ( mp_front() && 'en' === mp_lang() ) ? ',' : $s; } );
	add_filter( 'woocommerce_gateway_title', 'mp_x' );
	add_filter( 'woocommerce_gateway_description', 'mp_x' );
	add_filter( 'woocommerce_shipping_rate_label', 'mp_x' );
	foreach ( array( 'checkout', 'registration' ) as $mp_k ) {
		add_filter( "option_woocommerce_{$mp_k}_privacy_policy_text", function () {
			return 'en' === mp_lang()
				? 'Your personal data will be used to process your order and for other purposes described in our [privacy_policy].'
				: mp_conv( 'Vaše lične podatke koristimo za obradu porudžbine i u druge svrhe opisane u našoj [privacy_policy].' );
		} );
	}

	// Broj u korpi i sažetak korpe se osvežavaju posle dodavanja (AJAX).
	add_filter( 'woocommerce_add_to_cart_fragments', function ( $f ) {
		$f['b#mp-count'] = '<b id="mp-count">' . (int) WC()->cart->get_cart_contents_count() . '</b>';
		$f['div#mp-sum'] = mp_cart_summary();
		return $f;
	} );
	add_filter( 'woocommerce_show_page_title', '__return_true' );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	add_filter( 'loop_shop_columns', function () { return 3; } );
}

/** Ikonica sajta (#lk-icon iz parts/icons.php) kao zamena kad proizvod nema fotografiju. */
function mp_placeholder() {
	return '<span class="ph"><svg viewBox="0 0 40 40" aria-hidden="true"><use href="#lk-icon" x="0" y="0" width="40" height="40"/></svg></span>';
}
/** Naziv kategorije na izabranom jeziku (engleski iz term meta _mp_en_name). */
function mp_term_name( $t ) {
	if ( 'en' === mp_lang() ) { $en = get_term_meta( $t->term_id, '_mp_en_name', true ); if ( $en ) return $en; }
	return mp_conv( $t->name );
}
function mp_add_btn( $p, $label = null ) {
	return sprintf(
		'<a href="%s" data-quantity="1" class="btn button add_to_cart_button ajax_add_to_cart" data-product_id="%d" data-product_sku="%s" rel="nofollow">%s</a>',
		esc_url( $p->add_to_cart_url() ), $p->get_id(), esc_attr( $p->get_sku() ), esc_html( $label ? $label : mp_t( 'add' ) )
	);
}
function mp_card( $p, $tag = 'article' ) {
	$link = esc_url( $p->get_permalink() );
	$w    = get_post_meta( $p->get_id(), '_mp_w', true );
	return '<' . $tag . ' class="card product">'
		. '<a class="pic" href="' . $link . '" tabindex="-1">'
		. ( $p->get_image_id() ? wp_get_attachment_image( $p->get_image_id(), 'woocommerce_single', false, array( 'alt' => $p->get_name(), 'sizes' => '(max-width: 600px) 100vw, 400px' ) ) : mp_placeholder() ) . '</a>'
		. '<h3><a href="' . $link . '">' . esc_html( $p->get_name() ) . '</a></h3>'
		. ( $w ? '<span class="w">' . esc_html( 'en' === mp_lang() && ( $we = get_post_meta( $p->get_id(), '_mp_en_w', true ) ) ? $we : mp_conv( $w ) ) . '</span>' : '' )
		. '<p>' . esc_html( wp_strip_all_tags( $p->get_short_description() ) ) . '</p>'
		. '<div class="row"><span class="price">' . $p->get_price_html() . '</span>' . mp_add_btn( $p ) . '</div>'
		. '</' . $tag . '>';
}
function mp_cart_summary() {
	$out = '<div id="mp-sum">';
	if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
		$out .= '<ul><li>' . esc_html( mp_t( 'empty' ) ) . '</li></ul>';
	} else {
		$out .= '<ul>';
		foreach ( WC()->cart->get_cart() as $item ) {
			$out .= '<li><span>' . (int) $item['quantity'] . ' × ' . esc_html( $item['data']->get_name() ) . '</span><span>' . wc_price( $item['line_total'] ) . '</span></li>';
		}
		$out .= '</ul><div class="tot"><span>' . esc_html( mp_t( 'total' ) ) . '</span><b>' . WC()->cart->get_cart_subtotal() . '</b></div>';
	}
	return $out . '</div>';
}
function mp_cart_count() { return function_exists( 'WC' ) && WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0; }
function mp_url( $page ) {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( $page ) : home_url( '/' );
}

/** ID kontakt forme (SureForms) za izabrani jezik; forme su u opciji mp_contact_forms. */
function mp_contact_form_id() {
	$ids = get_option( 'mp_contact_forms', array() );
	return isset( $ids[ mp_lang() ] ) ? (int) $ids[ mp_lang() ] : 0;
}

// Nazivi i opisi kategorija na izabranom jeziku (engleski iz term meta _mp_en_name / _mp_en_desc).
add_filter( 'get_term', function ( $t ) {
	if ( ! mp_front() || is_admin() && ! wp_doing_ajax() || ! is_object( $t ) || 'product_cat' !== $t->taxonomy ) return $t;
	$t = clone $t;
	$t->name = mp_term_name( $t );
	if ( $t->description ) {
		$en = 'en' === mp_lang() ? get_term_meta( $t->term_id, '_mp_en_desc', true ) : '';
		$t->description = $en ? $en : mp_conv( $t->description );
	}
	return $t;
} );
