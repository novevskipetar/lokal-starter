<?php
/**
 * __NAZIV__: podešavanja za temu Lokal.
 * Navedi samo ono što se razlikuje; sve ostalo je u lokal/config-defaults.php.
 * Boje: [svetla, tamna]. Proveri kontrast teksta na svakoj pozadini.
 */
return array(
	'colors' => array(
		'bg'      => array( '#faf8f5', '#16181a' ),
		'ink'     => array( '#22262a', '#f1eee9' ),
		'soft'    => array( '#efe6dc', '#2c2722' ),
		'dark'    => array( '#23302b', '#0e1311' ),
		'accent'  => array( '#b5523a', '#e58b74' ),
	),
	'fonts' => array(
		// Oba fonta moraju da imaju ćirilicu (fonts.google.com → Language: Cyrillic).
		'url'  => 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Manrope:wght@400;600;800&display=swap',
		'head' => '"Cormorant Garamond",Georgia,serif',
		'body' => 'Manrope,system-ui,sans-serif',
	),
	'contact' => array(
		'phone'         => '+381600000000',
		'phone_display' => '+381 60 000 0000',
		'email'         => 'info@__SLUG__.rs',
		'street'        => '',
		'city'          => 'Beograd',
	),
	'schema' => array(
		'type'        => 'Store', // Florist, Bakery, BeautySalon, Restaurant, HardwareStore...
		'price_range' => '',
	),
	'shop' => array(
		'featured_sku'  => '',
		'categories'    => array(),
		'shipping_rate' => 350,
	),
	'features' => array(
		'delivery_date' => false,
	),
	'credits' => '',
);
