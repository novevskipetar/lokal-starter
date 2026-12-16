<?php
/**
 * Auto Komerc: podešavanja za temu Lokal.
 * Moderan, tamni izgled: grafit + limeta. Sajt je uvek taman (color-scheme: dark u style.css),
 * pa su boje date kao jedna vrednost.
 */
return array(
	'colors' => array(
		'bg'         => '#0c0d0f',
		'ink'        => '#f2f3f5',
		'muted'      => '#a1a7af',
		'soft'       => '#16181c',
		'onsoft'     => '#f2f3f5',
		'dark'       => '#070809',
		'ondark'     => '#f2f3f5',
		'accent'     => '#c8f031',
		'accent2'    => '#8b939c',
		'card'       => '#131518',
		'line'       => '#25282d',
		'btn'        => '#c8f031',
		'onbtn'      => '#0c0d0f',
		'hero_bg'    => '#0c0d0f',
		'hero_ink'   => '#ffffff',
		'hero_shade' => '8,9,10',
		'hero_mark'  => '#c8f031',
	),
	'fonts' => array(
		'url'         => 'https://fonts.googleapis.com/css2?family=Unbounded:wght@500;700;800&family=Manrope:wght@400;500;700;800&display=swap',
		'head'        => 'Unbounded,"Arial Black",system-ui,sans-serif',
		'body'        => 'Manrope,system-ui,sans-serif',
		'head_weight' => 700,
		'bullet'      => '—',
	),
	'contact' => array(
		'phone'         => '+381641234567',
		'phone_display' => '+381 64 123 4567',
		'email'         => 'prodaja@auto-komerc.rs',
		'street'        => 'Autoput za Zagreb 22',
		'city'          => 'Beograd',
	),
	'schema' => array(
		'type'        => 'AutoDealer',
		'price_range' => '3.490–2.390.000 RSD',
		'payment'     => 'Cash, Credit Card',
		'hours'       => array(
			array( 'days' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ), 'opens' => '08:00', 'closes' => '19:00' ),
			array( 'days' => array( 'Saturday' ), 'opens' => '09:00', 'closes' => '15:00' ),
		),
	),
	'shop' => array(
		'featured_sku'  => '',
		'categories'    => array( 'gume', 'felne', 'menjaci', 'auto-radio', 'akumulatori', 'svetla', 'dodatna-oprema' ),
		'shipping_rate' => 450,
		'cars_cat'      => 'automobili',  // kategorija vozila: kartice sa podacima, bez korpe
		'parts_cat'     => 'auto-delovi', // nadkategorija delova i opreme
		'cars_home'     => 6,
	),
	// Naslovna: hero, tri velika dugmeta ka stranicama, traka, vozila, delovi, usluge, o nama, kontakt.
	'sections' => array( 'hero', 'quick', 'ticker', 'cars', 'categories', 'services', 'story', 'contact' ),
	'ids' => array(
		'categories' => 'delovi',
		'story'      => 'o-nama',
		'contact'    => 'kontakt',
	),
	'nav' => array(
		array( 'nav_cars', '/kategorija/automobili/' ),
		array( 'nav_parts', '/kategorija/auto-delovi/' ),
		array( 'nav_services', '/usluge/' ),
		array( 'nav_about', '/o-nama/' ),
		array( 'nav_contact', '/kontakt/' ),
	),
	'features' => array(
		'delivery_date' => false,
	),
	'en_map' => array(
		'Dostava kurirom'           => 'Courier delivery',
		'Preuzimanje u salonu'      => 'Pick up at the showroom',
		'Plaćanje pouzećem'         => 'Cash on delivery',
		'Platite gotovinom prilikom preuzimanja.' => 'Pay in cash when you receive the parcel.',
	),
	'sitemap_pages' => array( 'o-nama', 'usluge', 'kontakt' ),
	'address'       => 'vi', // sajt se obraća kupcu sa "vi", i u traci za kolačiće
	// Marke, modeli i tehničke oznake ostaju latinicom i na ćirilici (reči sa q/w/x/y ostaju same).
	'keep_latin' => array(
		'Škoda', 'Octavia', 'Golf', 'Audi', 'A4', 'Avant', 'C-HR', 'C-ENTER', 'BMW', '320d', 'Touring', 'Renault', 'Clio', 'TCe', 'Zen', 'Life', 'Seat', 'Polo', 'Corsa', 'Megane', 'Logan', 'Sandero', 'Dacia', 'VW',
		'Michelin', 'Continental', 'TS 870', 'Vector', '4Seasons', '3PMSF', 'R15', 'R16', 'R17', '91V',
		'TDI', 'TSI', 'dCi', 'DSG', 'DQ200', 'S tronic', 'S line', 'Matrix LED', 'LED', 'App-Connect', 'B47', 'Head-up', 'Safety Sense',
		'Unsplash', 'Android Auto', 'Android', 'Bluetooth', 'USB', 'GPS', 'HD', '1DIN', 'H7', '6000K', 'Ah', 'kW', '5x112', '4x100',
	),
	'credits'       => 'Noel Wangler, Dextar Studio, Olivie Zemanova, Autotrader UK, Alexandr Bendus, Bornil Amin, Zion C, Samy Mounichy, Robert Laursoo, Shadrach Warid, Tuccera LLC, Jimmy Nilsson Masth, Luca Nicoletti, Alok Sharma, Ammar Devedžić, Luca Freddi, Brock Wegner, Frank Albrecht, Dominik Garbera, Wesley Tingey, Alex Gorin, Jack Lucas Smith, Olav Tvedt, Ildar Garifullin, Arteum.ro, mintosko, Jorge Segura',
);
