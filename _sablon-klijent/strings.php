<?php
/**
 * Podrazumevani tekstovi: [srpski latinicom, engleski]. Ćirilica se pravi automatski.
 * __NAZIV__: popuni sve TODO tekstove. Ključeve koje ne menjaš možeš da obrišeš.
 * Tekstovi sa "TODO" moraju da se napišu za svakog klijenta.
 */
return array(
	// Brend i SEO (obavezno za svakog klijenta)
	'brand'      => array( '__NAZIV__', '__NAZIV__' ),
	'tagline'    => array( 'TODO kratak opis radnje', 'TODO short description' ),
	'seo_home_t' => array( 'TODO naslov za Google (do 60 znakova)', 'TODO Google title' ),
	'seo_home_d' => array( 'TODO opis za Google (do 155 znakova).', 'TODO Google description.' ),
	'seo_shop_t' => array( 'Prodavnica', 'Shop' ),
	'seo_shop_d' => array( 'TODO opis prodavnice za Google.', 'TODO shop description.' ),

	// Meni i zaglavlje
	'menu'      => array( 'Glavni meni', 'Main menu' ),
	'nav_shop'  => array( 'Prodavnica', 'Shop' ),
	'nav_story' => array( 'O nama', 'About us' ),
	'nav_order' => array( 'Poruči', 'Order' ),
	'cart'      => array( 'Korpa', 'Cart' ),
	'lang'      => array( 'Jezik', 'Language' ),

	// Hero
	'hero_t'   => array( 'TODO glavni naslov', 'TODO main headline' ),
	'hero_p'   => array( 'TODO dve rečenice o tome šta radnja nudi i zašto baš ona.', 'TODO two sentences about the shop.' ),
	'hero_b1'  => array( 'Pogledaj ponudu', 'See what we offer' ),
	'hero_b2'  => array( 'O nama', 'About us' ),
	'hero_alt' => array( 'TODO opis naslovne fotografije', 'TODO hero photo description' ),
	'f1'       => array( 'TODO prednost 1', 'TODO benefit 1' ),
	'f2'       => array( 'TODO prednost 2', 'TODO benefit 2' ),
	'f3'       => array( 'TODO prednost 3', 'TODO benefit 3' ),

	// Izdvojeni proizvod
	'feat_k'   => array( 'Preporuka', 'Our pick' ),
	'feat_p'   => array( 'TODO zašto baš ovaj proizvod.', 'TODO why this product.' ),
	'feat_alt' => array( 'TODO opis fotografije proizvoda', 'TODO product photo description' ),
	'd1'       => array( 'TODO', 'TODO' ),
	'd1v'      => array( 'TODO', 'TODO' ),
	'd2'       => array( 'TODO', 'TODO' ),
	'd2v'      => array( 'TODO', 'TODO' ),
	'd3'       => array( 'TODO', 'TODO' ),
	'd3v'      => array( 'TODO', 'TODO' ),

	// Proizvodi i kategorije
	'add'       => array( 'Dodaj u korpu', 'Add to cart' ),
	'added'     => array( 'Dodato u korpu', 'Added to cart' ),
	'shop_t'    => array( 'Iz ponude', 'From our shop' ),
	'shop_p'    => array( 'TODO rečenica o ponudi.', 'TODO a sentence about the range.' ),
	'shop_all'  => array( 'Cela ponuda', 'Everything' ),
	'occ_t'     => array( 'Kategorije', 'Categories' ),
	'occ_p'     => array( 'TODO rečenica o kategorijama.', 'TODO a sentence about categories.' ),
	'occ_more'  => array( 'Pogledaj', 'Browse' ),

	// O nama
	'story_t'   => array( 'TODO naslov priče', 'TODO story title' ),
	'story_p1'  => array( 'TODO prvi pasus: ko ste, od kada, gde.', 'TODO first paragraph.' ),
	'story_p2'  => array( 'TODO drugi pasus: kako radite.', 'TODO second paragraph.' ),
	'story_alt' => array( 'TODO opis fotografije', 'TODO photo description' ),

	// Kako funkcioniše (tri koraka)
	'proc_t' => array( 'Kako funkcioniše', 'How it works' ),
	's1t'    => array( 'Poručiš', 'You order' ),
	's1p'    => array( 'TODO prvi korak.', 'TODO first step.' ),
	's2t'    => array( 'Pripremimo', 'We prepare it' ),
	's2p'    => array( 'TODO drugi korak.', 'TODO second step.' ),
	's3t'    => array( 'Stiže do tebe', 'It arrives' ),
	's3p'    => array( 'TODO treći korak.', 'TODO third step.' ),

	// Porudžbina i kontakt
	'order_t'  => array( 'Poruči', 'Order' ),
	'order_p'  => array( 'TODO kako se poručuje, cena dostave i od koliko je besplatna.', 'TODO how to order, delivery price.' ),
	'go_shop'  => array( 'Idi u prodavnicu', 'Go to the shop' ),
	'checkout' => array( 'Završi porudžbinu', 'Checkout' ),
	'yours'    => array( 'Tvoja korpa', 'Your cart' ),
	'total'    => array( 'Ukupno', 'Total' ),
	'empty'    => array( 'Korpa je prazna.', 'Your cart is empty.' ),
	'form_t'   => array( 'Piši nam', 'Write to us' ),
	'form_p'   => array( 'Pošalji nam poruku i javićemo ti se istog dana.', 'Send us a message and we will reply the same day.' ),
	'c_place'  => array( 'TODO adresa', 'TODO address' ),
	'c_hours'  => array( 'Pon–sub, 9–18 h', 'Mon–Sat 9am–6pm' ),

	// Podnožje
	'photos' => array( 'Fotografije: Unsplash', 'Photos: Unsplash' ),
	'demo'   => array( 'Demo sajt za prezentaciju. Proizvodi, cene i kontakt podaci su primeri.', 'Demo site for presentation. Products, prices and contact details are samples.' ),

	// Funkcija delivery_date
	'del_box'  => array( 'Dostava', 'Delivery' ),
	'del_date' => array( 'Datum dostave', 'Delivery date' ),
	'del_note' => array( 'Izaberi dan kada želiš da porudžbina stigne.', 'Choose the day you want your order to arrive.' ),
	'del_req'  => array( 'Izaberi datum dostave.', 'Please choose a delivery date.' ),
	'del_past' => array( 'Datum dostave ne može biti u prošlosti.', 'The delivery date cannot be in the past.' ),
	'card_msg' => array( 'Poruka na kartici', 'Card message' ),
	'card_ph'  => array( 'Na primer: Srećan rođendan!', 'For example: Happy birthday!' ),
);
