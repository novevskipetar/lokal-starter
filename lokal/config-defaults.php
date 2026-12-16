<?php
/**
 * Podrazumevana podešavanja. Child tema u site-config.php navodi samo ono što menja.
 * Boje: [svetla tema, tamna tema] ili jedna vrednost za obe.
 */
return array(
	'colors' => array(
		'bg'         => array( '#faf8f5', '#16181a' ), // pozadina
		'ink'        => array( '#22262a', '#f1eee9' ), // tekst
		'muted'      => array( '#5f666c', '#b4b9bd' ), // sporedni tekst
		'soft'       => array( '#efe6dc', '#2c2722' ), // svetla traka (izdvojeno, porudžbina)
		'onsoft'     => array( '#2b2118', '#f3e9de' ), // tekst na svetloj traci
		'dark'       => array( '#23302b', '#0e1311' ), // tamna traka (priča, podnožje)
		'ondark'     => '#f3efe8',                     // tekst na tamnoj traci
		'accent'     => array( '#b5523a', '#e58b74' ), // naglasak: korpa, linkovi, ikone
		'accent2'    => array( '#6f8f7b', '#9dbba8' ), // drugi naglasak: sitne oznake
		'card'       => array( '#ffffff', '#1f2224' ),
		'line'       => array( '#e6ddd3', '#33373a' ),
		'btn'        => array( '#23302b', '#f1eee9' ),
		'onbtn'      => array( '#faf8f5', '#23302b' ),
		'hero_bg'    => '#2a2420',                     // dok se slika ne učita
		'hero_ink'   => '#fbf4ec',                     // tekst preko slike
		'hero_shade' => '20,26,22',                    // RGB senke preko slike
		'hero_mark'  => '#f0b8a8',                     // znak ispred činjenica u hero-u
	),
	'fonts'  => array(
		// Preporučeno: lokalni fontovi (deploy/tools/fetch_fonts.py → <tema>/assets/fonts). Ako fajl postoji, url se ne koristi.
		'local'       => 'assets/fonts/fonts.css',
		'url'         => 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;800&display=swap',
		'head'        => '"Cormorant Garamond",Georgia,serif',
		'body'        => 'Manrope,system-ui,sans-serif',
		'head_weight' => 600,
		'bullet'      => '•', // znak ispred činjenica u hero-u
	),
	'contact' => array(
		'phone'         => '+381600000000',
		'phone_display' => '+381 60 000 0000',
		'email'         => 'info@primer.rs',
		'street'        => '',
		'city'          => 'Beograd',
	),
	'schema' => array(
		'type'        => 'Store', // schema.org: Store, Florist, Bakery, BeautySalon, Restaurant...
		'price_range' => '',
		'payment'     => 'Cash',
		'area'        => array( '@type' => 'City', 'name' => 'Belgrade' ),
		'hours'       => array(
			array( 'days' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ), 'opens' => '09:00', 'closes' => '18:00' ),
		),
	),
	'shop' => array(
		'featured_sku'     => '',      // SKU proizvoda u sekciji "izdvojeno"
		'exclude_featured' => true,    // izdvojeni se ne ponavlja u mreži proizvoda
		'products'         => 6,       // broj proizvoda na naslovnoj
		'categories'       => array(), // slugovi kategorija za sekciju kategorija
		'shipping_rate'    => 0,       // cena dostave (za schema.org)
	),
	// Redosled sekcija naslovne; svaka je parts/section-<ime>.php (child može da je zameni).
	'sections' => array( 'hero', 'featured', 'products', 'categories', 'story', 'steps', 'contact' ),
	// HTML id svake sekcije (za linkove iz menija).
	'ids' => array(
		'featured'   => 'izdvojeno',
		'products'   => 'proizvodi',
		'categories' => 'kategorije',
		'story'      => 'prica',
		'steps'      => 'kako',
		'contact'    => 'porudzbina',
	),
	// Meni: [ključ teksta, cilj]. Cilj je 'shop', 'cart', 'checkout', sidro '#id' ili putanja '/usluge/'.
	'nav' => array(
		array( 'nav_shop', 'shop' ),
		array( 'nav_story', '#prica' ),
		array( 'nav_order', '#porudzbina' ),
	),
	'hero_secondary' => '#prica', // cilj drugog dugmeta u hero-u
	'features' => array(
		'demo_card'           => true,  // DEMO plaćanje karticom; isključiti za pravi sajt
		'demo_notice'         => true,  // napomena "demo sajt" u podnožju
		'delivery_date'       => false, // datum dostave i poruka na kartici pri plaćanju
		'hide_paid_when_free' => true,  // kad važi besplatna dostava, sakrij plaćenu
		'local_mail_fix'      => true,  // Avast sertifikat za SMTP, samo na .local
	),
	// Engleski za tekstove iz baze (načini plaćanja, dostave).
	'en_map' => array(),
	'credits' => '', // imena fotografa (Unsplash)
	'robots_pages' => array( 'korpa', 'placanje', 'moj-nalog' ),
	'address'       => 'ti', // obraćanje u tekstovima engine-a (kolačići, forme, kartica): 'ti' ili 'vi'
	'keep_latin'    => array(), // reči koje na ćirilici ostaju latinicom (marke, modeli); reči sa q/w/x/y ostaju same od sebe
	'sitemap_pages' => array(), // slugovi običnih stranica za sitemap.xml (npr. 'o-nama', 'usluge')
);
