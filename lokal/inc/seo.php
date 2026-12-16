<?php
/**
 * SEO za sva tri jezika: naslovi, opisi, kanonske adrese, hreflang,
 * Open Graph, strukturirani podaci (schema.org), sitemap.xml i robots.txt.
 * Tekstovi su u strings.php (ključevi seo_*), podaci o radnji u site-config.php (contact, schema).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function mp_og_locale( $code ) {
	return 'en' === $code ? 'en_US' : 'sr_RS';
}

/** Kratak opis za pretraživače (najviše ~155 znakova, ceo poslednji red reči). */
function mp_seo_trim( $s, $max = 155 ) {
	$s = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $s ) ) );
	if ( mb_strlen( $s ) <= $max ) return $s;
	$s = mb_substr( $s, 0, $max - 1 );
	return rtrim( mb_substr( $s, 0, (int) mb_strrpos( $s, ' ' ) ), ' ,.;:–-' ) . '…';
}

/** Podaci o trenutnoj stranici: opis, slika, tip i da li se indeksira. */
function mp_seo() {
	static $d = null;
	if ( null !== $d ) return $d;
	$d   = array( 'desc' => '', 'img' => (int) get_option( 'mp_hero_img' ), 'type' => 'website', 'index' => true, 'product' => null );
	$woo = function_exists( 'is_woocommerce' );
	if ( is_front_page() ) {
		$d['desc'] = mp_t( 'seo_home_d' );
	} elseif ( $woo && is_shop() ) {
		$d['desc'] = mp_t( 'seo_shop_d' );
	} elseif ( $woo && is_product() ) {
		$p = wc_get_product( get_queried_object_id() );
		if ( $p ) {
			$d['product'] = $p;
			$d['type']    = 'product';
			$d['desc']    = mp_seo_trim( $p->get_short_description() . ' ' . $p->get_description() );
			if ( $p->get_image_id() ) $d['img'] = (int) $p->get_image_id();
		}
	} elseif ( $woo && is_product_taxonomy() ) {
		$t         = get_queried_object();
		$d['desc'] = ( $t && $t->description ) ? mp_seo_trim( $t->description ) : mp_t( 'seo_shop_d' );
	} elseif ( is_page() ) {
		// Obične stranice: opis iz teksta seo_<slug>_d u strings.php, ako postoji.
		$k = 'seo_' . get_post_field( 'post_name', get_queried_object_id() ) . '_d';
		if ( mp_t( $k ) !== $k ) $d['desc'] = mp_t( $k );
	}
	if ( is_search() || is_404() || ( $woo && ( is_cart() || is_checkout() || is_account_page() ) ) ) $d['index'] = false;
	return $d;
}

// Naslovi: "<seo_home_t> – <brand>".
add_filter( 'document_title_separator', function () { return '–'; } );
add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_front_page() ) {
		$parts['title'] = mp_t( 'seo_home_t' );
		$parts['site']  = mp_t( 'brand' );
		unset( $parts['tagline'] );
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$parts['title'] = mp_t( 'seo_shop_t' );
	}
	return $parts;
}, 20 );

// Robots: korpa, plaćanje, nalog i pretraga se ne indeksiraju.
add_filter( 'wp_robots', function ( $r ) {
	if ( ! mp_seo()['index'] ) { unset( $r['index'], $r['max-image-preview'] ); $r['noindex'] = true; $r['follow'] = true; }
	return $r;
}, 20 );

remove_action( 'wp_head', 'rel_canonical' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

add_action( 'wp_head', function () {
	if ( is_admin() ) return;
	$d     = mp_seo();
	$title = wp_get_document_title();
	$url   = mp_lang_url( mp_lang() );
	$out   = array();
	if ( $d['desc'] ) $out[] = '<meta name="description" content="' . esc_attr( $d['desc'] ) . '">';
	if ( $d['index'] ) {
		$paged = (int) get_query_var( 'paged' );
		$out[] = '<link rel="canonical" href="' . esc_url( $url ) . '">';
		if ( $paged < 2 ) {
			foreach ( array_keys( mp_langs() ) as $code ) {
				$out[] = '<link rel="alternate" hreflang="' . esc_attr( mp_hreflang( $code ) ) . '" href="' . esc_url( mp_lang_url( $code ) ) . '">';
			}
			$out[] = '<link rel="alternate" hreflang="x-default" href="' . esc_url( mp_lang_url( 'sr-latn' ) ) . '">';
		}
	}
	// Open Graph (Facebook, Viber, WhatsApp…) i X/Twitter.
	$out[] = '<meta property="og:site_name" content="' . esc_attr( mp_t( 'brand' ) ) . '">';
	$out[] = '<meta property="og:locale" content="' . esc_attr( mp_og_locale( mp_lang() ) ) . '">';
	$out[] = '<meta property="og:locale:alternate" content="' . esc_attr( 'en' === mp_lang() ? 'sr_RS' : 'en_US' ) . '">';
	$out[] = '<meta property="og:type" content="' . esc_attr( $d['type'] ) . '">';
	$out[] = '<meta property="og:title" content="' . esc_attr( $title ) . '">';
	if ( $d['desc'] ) $out[] = '<meta property="og:description" content="' . esc_attr( $d['desc'] ) . '">';
	$out[] = '<meta property="og:url" content="' . esc_url( $url ) . '">';
	if ( $d['img'] && ( $img = wp_get_attachment_image_src( $d['img'], 'large' ) ) ) {
		$out[] = '<meta property="og:image" content="' . esc_url( $img[0] ) . '">';
		$out[] = '<meta property="og:image:width" content="' . (int) $img[1] . '">';
		$out[] = '<meta property="og:image:height" content="' . (int) $img[2] . '">';
	}
	if ( $d['product'] ) {
		$out[] = '<meta property="product:price:amount" content="' . esc_attr( $d['product']->get_price() ) . '">';
		$out[] = '<meta property="product:price:currency" content="' . esc_attr( get_woocommerce_currency() ) . '">';
	}
	$out[] = '<meta name="twitter:card" content="summary_large_image">';
	echo "\n" . implode( "\n", $out ) . "\n";

	// Strukturirani podaci za početnu: prodavnica i sajt.
	if ( is_front_page() ) {
		$home  = mp_lang_url( mp_lang(), mp_home_path() . '/' );
		$root  = mp_lang_url( 'sr-latn', mp_home_path() . '/' );
		$img   = $d['img'] ? wp_get_attachment_image_url( $d['img'], 'large' ) : '';
		$graph = array(
			mp_store_schema( $root, $home, $img ),
			array(
				'@type'      => 'WebSite',
				'@id'        => $root . '#website',
				'name'       => mp_t( 'brand' ),
				'url'        => $home,
				'inLanguage' => mp_hreflang( mp_lang() ),
				'publisher'  => array( '@id' => $root . '#store' ),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
	}
}, 2 );

/** Radnja za schema.org, iz site-config.php (contact, schema). */
function mp_store_schema( $root, $home, $img ) {
	$c     = mp_cfg( 'contact' );
	$sc    = mp_cfg( 'schema' );
	$addr  = array( '@type' => 'PostalAddress', 'addressCountry' => 'RS' );
	if ( ! empty( $c['street'] ) ) $addr['streetAddress'] = $c['street'];
	if ( ! empty( $c['city'] ) ) $addr['addressLocality'] = $c['city'];
	$hours = array();
	foreach ( (array) $sc['hours'] as $h ) {
		$hours[] = array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $h['days'], 'opens' => $h['opens'], 'closes' => $h['closes'] );
	}
	return array_filter( array(
		'@type'                     => $sc['type'],
		'@id'                       => $root . '#store',
		'name'                      => mp_t( 'brand' ),
		'description'               => mp_t( 'seo_home_d' ),
		'url'                       => $home,
		'image'                     => $img,
		'telephone'                 => $c['phone'],
		'email'                     => $c['email'],
		'priceRange'                => $sc['price_range'],
		'currenciesAccepted'        => 'RSD',
		'paymentAccepted'           => $sc['payment'],
		'address'                   => $addr,
		'areaServed'                => $sc['area'],
		'openingHoursSpecification' => $hours,
	) );
}

// WooCommerce schema za proizvod: adresa na izabranom jeziku i oznaka zemlje isporuke.
add_filter( 'woocommerce_structured_data_product', function ( $m, $p ) {
	$m['url'] = get_permalink( $p->get_id() ); // već sadrži prefiks jezika
	$m['inLanguage'] = mp_hreflang( mp_lang() );
	if ( ! empty( $m['offers'][0] ) ) {
		$m['offers'][0]['url'] = $m['url'];
		$m['offers'][0]['shippingDetails'] = array(
			'@type'               => 'OfferShippingDetails',
			'shippingRate'        => array( '@type' => 'MonetaryAmount', 'value' => 0 + mp_cfg( 'shop.shipping_rate', 0 ), 'currency' => get_woocommerce_currency() ),
			'shippingDestination' => array( '@type' => 'DefinedRegion', 'addressCountry' => 'RS' ),
		);
	}
	return $m;
}, 10, 2 );

/* ---------------------------------------------------------------
 * sitemap.xml sa sve tri jezičke verzije svake stranice, i robots.txt
 * ------------------------------------------------------------- */
add_filter( 'wp_sitemaps_enabled', '__return_false' );

function mp_sitemap_paths() {
	$hp    = mp_home_path();
	$items = array( array( $hp . '/', get_post_modified_time( 'c', true, (int) get_option( 'page_on_front' ) ) ) );
	if ( function_exists( 'wc_get_page_id' ) ) {
		$shop    = wc_get_page_id( 'shop' );
		$items[] = array( wp_parse_url( get_permalink( $shop ), PHP_URL_PATH ), get_post_modified_time( 'c', true, $shop ) );
		foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true ) ) as $t ) {
			$items[] = array( wp_parse_url( get_term_link( $t ), PHP_URL_PATH ), '' );
		}
		foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'visibility' => 'catalog' ) ) as $p ) {
			$items[] = array( wp_parse_url( get_permalink( $p->get_id() ), PHP_URL_PATH ), get_post_modified_time( 'c', true, $p->get_id() ) );
		}
	}
	// Obične stranice iz site-config.php ('sitemap_pages': slugovi).
	foreach ( (array) mp_cfg( 'sitemap_pages', array() ) as $slug ) {
		$pg = get_page_by_path( $slug );
		if ( $pg && 'publish' === $pg->post_status ) $items[] = array( wp_parse_url( get_permalink( $pg ), PHP_URL_PATH ), get_post_modified_time( 'c', true, $pg ) );
	}
	// Linkovi iz get_permalink() već imaju prefiks jezika ako nije latinica: skidamo ga.
	$pre = mp_prefixes();
	foreach ( $items as &$it ) {
		foreach ( $pre as $p ) {
			if ( 0 === strpos( $it[0], $hp . '/' . $p . '/' ) ) $it[0] = $hp . substr( $it[0], strlen( $hp . '/' . $p ) );
		}
	}
	return $items;
}

// wp_loaded: tada su WooCommerce kategorije i proizvodi već registrovani.
add_action( 'wp_loaded', function () {
	if ( is_admin() ) return;
	$path = strtok( $GLOBALS['mp_path'], '?' );
	if ( mp_home_path() . '/sitemap.xml' !== $path ) return;
	header( 'Content-Type: application/xml; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex' );
	echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
	foreach ( mp_sitemap_paths() as $it ) {
		foreach ( array_keys( mp_langs() ) as $code ) {
			echo "<url><loc>" . esc_url( mp_lang_url( $code, $it[0] ) ) . "</loc>";
			if ( $it[1] ) echo '<lastmod>' . esc_html( $it[1] ) . '</lastmod>';
			foreach ( array_keys( mp_langs() ) as $alt ) {
				echo '<xhtml:link rel="alternate" hreflang="' . esc_attr( mp_hreflang( $alt ) ) . '" href="' . esc_url( mp_lang_url( $alt, $it[0] ) ) . '"/>';
			}
			echo '<xhtml:link rel="alternate" hreflang="x-default" href="' . esc_url( mp_lang_url( 'sr-latn', $it[0] ) ) . '"/>';
			echo "</url>\n";
		}
	}
	echo '</urlset>';
	exit;
} );

add_filter( 'robots_txt', function ( $out, $public ) {
	if ( ! $public ) return $out;
	$lines = array();
	foreach ( array( '', '/cir', '/en' ) as $p ) {
		foreach ( (array) mp_cfg( 'robots_pages', array() ) as $page ) $lines[] = 'Disallow: ' . mp_home_path() . $p . '/' . $page . '/';
	}
	$lines[] = 'Disallow: /*?orderby=';
	return rtrim( $out ) . "\n" . implode( "\n", $lines ) . "\n\nSitemap: " . untrailingslashit( get_option( 'home' ) ) . "/sitemap.xml\n";
}, 20, 2 );
