<?php
/** Cvetna dolina: podešavanja za temu Lokal (navodi se samo ono što se razlikuje od config-defaults.php). */
return array(
	'colors' => array(
		'bg'         => array( '#fbf7f2', '#141a16' ),
		'ink'        => array( '#1f3a2c', '#f2ece4' ),
		'muted'      => array( '#5d6b60', '#b9c2b8' ),
		'soft'       => array( '#f5e1dc', '#3a2a2c' ),
		'onsoft'     => array( '#3a1f25', '#f8e6e2' ),
		'dark'       => array( '#1f3a2c', '#0d1410' ),
		'ondark'     => '#f3eee6',
		'accent'     => array( '#b4455a', '#e88a9a' ),
		'accent2'    => array( '#7d9a7a', '#9fbb9b' ),
		'card'       => array( '#ffffff', '#1d2520' ),
		'line'       => array( '#eadfd5', '#2f3a33' ),
		'btn'        => array( '#1f3a2c', '#f2ece4' ),
		'onbtn'      => array( '#fbf7f2', '#1f3a2c' ),
		'hero_mark'  => '#f0a8b4',
	),
	'fonts' => array( 'bullet' => '✿' ), // fontovi su u assets/fonts
	'contact' => array(
		'phone'         => '+381635550147',
		'phone_display' => '+381 63 555 0147',
		'email'         => 'zdravo@cvetnadolina.rs',
		'street'        => 'Njegoševa 12',
		'city'          => 'Beograd',
	),
	'schema' => array(
		'type'        => 'Florist',
		'price_range' => '2500–6900 RSD',
		'hours'       => array(
			array( 'days' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ), 'opens' => '08:00', 'closes' => '20:00' ),
			array( 'days' => array( 'Sunday' ), 'opens' => '09:00', 'closes' => '14:00' ),
		),
	),
	'shop' => array(
		'featured_sku'  => 'CD-BOZURI',
		'categories'    => array( 'rodjendan', 'vencanja', 'ispracaj', 'dekoracije' ),
		'shipping_rate' => 400,
	),
	'ids' => array( 'featured' => 'buket-nedelje', 'products' => 'buketi', 'categories' => 'prilike' ),
	'nav' => array(
		array( 'nav_shop', 'shop' ),
		array( 'nav_occ', '#prilike' ),
		array( 'nav_story', '#prica' ),
		array( 'nav_order', '#porudzbina' ),
	),
	'hero_secondary' => '#prilike',
	'features' => array( 'delivery_date' => true ),
	'en_map' => array(
		'Dostava po Beogradu'        => 'Delivery in Belgrade',
		'Lično preuzimanje u radnji' => 'Pick up at the shop',
	),
	'credits' => 'Roman Kraft, Oxana Melis, Keenan Beasley, Daria Gudoshnikova, Evelien Van Den Brink, Farrinni, Ellie Ellien, Tom The Photographer, Yx W, Shardayyy Photography',
);
