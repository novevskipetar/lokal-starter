<?php
/**
 * Prevod poruka kontakt forme (plugin SureForms) na srpski.
 * Same forme (natpisi, dugme, zahvalnica) postoje u tri verzije, po jedna za svaki jezik:
 * njihovi ID-jevi su u opciji mp_contact_forms. Ovde se prevode samo opšte poruke plugina.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function mp_forms_sr() {
	return array(
		'This field is required.'      => 'Ovo polje je obavezno.',
		'Value needs to be unique.'    => 'Ova vrednost je već uneta.',
		'Enter a valid email address.' => 'Upiši ispravnu imejl adresu.',
		'Enter a valid phone number.'  => 'Upiši ispravan broj telefona.',
		'Enter a valid URL.'           => 'Upiši ispravnu adresu sajta.',
		'Please enter at least %s characters.' => 'Upiši najmanje %s znakova.',
		'The part before @ may not exceed %s characters.' => 'Deo pre @ može da ima najviše %s znakova.',
		'The part after @ may not exceed %s characters.'  => 'Deo posle @ može da ima najviše %s znakova.',
		'There was an error trying to submit your form. Please try again.' => 'Poruka nije poslata. Pokušaj ponovo.',
		'An error occurred while submitting your form. Please try again.'  => 'Poruka nije poslata. Pokušaj ponovo.',
		'This form could not be submitted. Please refresh the page and try again.' => 'Poruka nije poslata. Osveži stranicu i pokušaj ponovo.',
		'Please verify that you are not a robot.' => 'Potvrdi da nisi robot.',
		'Security verification failed. Please refresh the page and try again.' => 'Provera nije uspela. Osveži stranicu i pokušaj ponovo.',
		'Select an option' => 'vi' === mp_cfg( 'address' ) ? 'Izaberite' : 'Izaberi',
	);
}

function mp_forms_map() {
	static $m = false;
	if ( false !== $m ) return $m;
	if ( ! mp_front() || 'en' === mp_lang() ) return $m = null;
	$m = mp_forms_sr();
	if ( 'sr-cyrl' === mp_lang() ) $m = array_map( 'mp_l2c', $m );
	return $m;
}

// PHP poruke (provera polja na serveru i u stranici).
add_filter( 'gettext_sureforms', function ( $t, $orig ) {
	$m = mp_forms_map();
	return ( $m && isset( $m[ $orig ] ) ) ? $m[ $orig ] : $t;
}, 10, 2 );

// JS poruke pri slanju (wp.i18n, domen "sureforms").
add_action( 'wp_enqueue_scripts', function () {
	$m = mp_forms_map();
	if ( ! $m ) return;
	$data = array( '' => array( 'domain' => 'sureforms' ) );
	foreach ( $m as $en => $sr ) $data[ $en ] = array( $sr );
	wp_add_inline_script( 'wp-i18n', 'wp.i18n.setLocaleData(' . wp_json_encode( $data ) . ',"sureforms");', 'after' );
}, 1 );

// Polje za telefon: nazivi zemalja na srpskom (SureForms nema srpski prevod).
// Nazive pravi pregledač (Intl.DisplayNames), a tekstove pretrage dajemo mi.
add_action( 'wp_footer', function () {
	$lang = mp_front() ? mp_lang() : 'en';
	if ( 'en' === $lang || ! wp_script_is( 'srfm-phone-intl-input-deps', 'enqueued' ) ) return;
	$t = array(
		'selectedCountryAriaLabel' => 'Izabrana zemlja',
		'noCountrySelected'        => 'Zemlja nije izabrana',
		'countryListAriaLabel'     => 'Lista zemalja',
		'searchPlaceholder'        => 'Pretraži',
		'zeroSearchResults'        => 'Nema rezultata',
		'oneSearchResult'          => '1 rezultat',
		'multipleSearchResults'    => 'rezultata',
	);
	if ( 'sr-cyrl' === $lang ) $t = array_map( 'mp_l2c', $t );
	$t['multipleSearchResults'] = '${count} ' . $t['multipleSearchResults'];
	$locale = 'sr-cyrl' === $lang ? 'sr-Cyrl-RS' : 'sr-Latn-RS';
	$js = '(function(){var t=' . wp_json_encode( $t ) . ',o={};'
		. 'try{var d=new Intl.DisplayNames(["' . $locale . '"],{type:"region"}),c=window.intlTelInput&&intlTelInput.getCountryData?intlTelInput.getCountryData():[];'
		. 'c.forEach(function(x){var n=d.of(x.iso2.toUpperCase());if(n&&n.toUpperCase()!==x.iso2.toUpperCase())o[x.iso2]=n;});}catch(e){}'
		. 'window.intlTelInputI18n=Object.assign(o,t);})();';
	wp_add_inline_script( 'srfm-phone-intl-input-deps', $js, 'after' );
}, 5 );
