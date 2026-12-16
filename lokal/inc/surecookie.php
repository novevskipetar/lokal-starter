<?php
/**
 * Prevod trake za kolačiće (plugin SureCookie) na srpski.
 * Tekstovi su latinicom; za ćirilicu se preslovljavaju, a na engleskom ostaju originalni.
 * PHP tekstovi idu kroz gettext, a tekstovi iz JS-a kroz wp.i18n.setLocaleData.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function mp_cookie_sr() {
	return array(
		// Traka
		'We use cookies to improve your experience. You can change your choice at any time.' => 'Koristimo kolačiće da bi ti sajt bolje radio. Izbor možeš da promeniš kad god želiš.',
		'Accept All'         => 'Prihvati sve',
		'Only Essential'     => 'Samo neophodni',
		'Preferences'        => 'Podešavanja',
		'Decline'            => 'Odbij',
		'Cookie Settings'    => 'Podešavanja kolačića',
		'Cookie Preferences' => 'Podešavanja kolačića',
		'Cookie Consent'     => 'Saglasnost za kolačiće',
		'Banner logo'        => 'Logo',
		'Powered by'         => 'Pokreće',
		'Powered by SureCookie (opens in new tab)' => 'Pokreće SureCookie (otvara se u novoj kartici)',
		// Prozor sa podešavanjima
		'Privacy Preference' => 'Podešavanja privatnosti',
		'We use cookies and similar technologies to help personalize content, tailor and measure ads, and provide a better experience.' => 'Koristimo kolačiće i slične tehnologije da bismo prilagodili sadržaj i poboljšali tvoje iskustvo na sajtu.',
		'This website uses cookies to enhance your browsing experience, personalize content, provide social media features, and analyze our traffic. You can review and manage your cookie settings at any time, or accept all cookies to proceed.' => 'Ovaj sajt koristi kolačiće da bi bolje radio i da bismo prilagodili sadržaj. Podešavanja kolačića možeš da pregledaš i promeniš kad god želiš, ili da prihvatiš sve kolačiće i nastaviš.',
		'Close privacy preferences dialog' => 'Zatvori podešavanja privatnosti',
		'Preference sections' => 'Grupe podešavanja',
		'Confirm My Choices' => 'Sačuvaj moj izbor',
		'Reject All'         => 'Odbij sve',
		'Always Active'      => 'Uvek uključeni',
		'%s: always active, cannot be disabled' => '%s: uvek uključeni, ne mogu da se isključe',
		'View Cookies'       => 'Prikaži kolačiće',
		'%s cookies details' => '%s – detalji',
		'Cookies'            => 'Kolačići',
		'Cookie Policy'      => 'Pravila o kolačićima',
		'Legal information'  => 'Pravne informacije',
		'Name'               => 'Naziv',
		'Provider'           => 'Pružalac',
		'Duration'           => 'Trajanje',
		'Expiry'             => 'Ističe',
		'Session'            => 'Do zatvaranja pregledača',
		'Never'              => 'Nikad',
		'30 days'            => '30 dana',
		'60 days'            => '60 dana',
		'90 days'            => '90 dana',
		'365 days'           => '365 dana',
		'Data recipients'    => 'Primaoci podataka',
		'Transferred outside the EU/EEA' => 'Prenosi se van EU/EEP',
		'Consent Forwarding' => 'Prosleđivanje saglasnosti',
		'Sites that will receive your consent' => 'Sajtovi koji dobijaju tvoju saglasnost',
		'No partner sites configured.' => 'Nema partnerskih sajtova.',
		'%d connected site(s)' => 'Povezanih sajtova: %d',
		// Poruke posle izbora (za čitače ekrana)
		'Preferences saved successfully.' => 'Podešavanja su sačuvana.',
		'All cookies accepted.'           => 'Svi kolačići su prihvaćeni.',
		'Non-essential cookies rejected.' => 'Kolačići koji nisu neophodni su odbijeni.',
		// Grupe kolačića
		'Essential Cookies'     => 'Neophodni kolačići',
		'Required for basic website functionality.' => 'Potrebni su da bi sajt uopšte radio, na primer za korpu.',
		'Functional Cookies'    => 'Funkcionalni kolačići',
		'Enable features like saved preferences and personalized content.' => 'Pamte tvoja podešavanja, na primer izabrani jezik.',
		'Analytics Cookies'     => 'Analitički kolačići',
		'Measure how this site is used, such as which pages are viewed and where visitors arrive from. Also called reach measurement.' => 'Pokazuju kako se sajt koristi, na primer koje stranice se gledaju i odakle posetioci dolaze.',
		'Marketing Cookies'     => 'Marketinški kolačići',
		'Used to show you relevant ads based on your interests.' => 'Služe za prikazivanje oglasa prema tvojim interesovanjima.',
		'Uncategorized Cookies' => 'Ostali kolačići',
		"Cookies that haven't been categorized yet." => 'Kolačići koji još nisu svrstani u grupu.',
		// Blokiran sadržaj
		'This content is currently blocked.' => 'Ovaj sadržaj je trenutno blokiran.',
		'This content is blocked because it would connect to {service}.' => 'Ovaj sadržaj je blokiran jer bi se povezao sa servisom {service}.',
		'Accept & Load'      => 'Prihvati i učitaj',
		'Accept and load %s content' => 'Prihvati i učitaj sadržaj: %s',
	);
}

/** Isti tekstovi sa obraćanjem "vi" (site-config.php: 'address' => 'vi'). */
function mp_cookie_sr_vi() {
	return array(
		'We use cookies to improve your experience. You can change your choice at any time.' => 'Koristimo kolačiće da bi vam sajt bolje radio. Izbor možete da promenite kad god želite.',
		'We use cookies and similar technologies to help personalize content, tailor and measure ads, and provide a better experience.' => 'Koristimo kolačiće i slične tehnologije da bismo prilagodili sadržaj i poboljšali vaše iskustvo na sajtu.',
		'This website uses cookies to enhance your browsing experience, personalize content, provide social media features, and analyze our traffic. You can review and manage your cookie settings at any time, or accept all cookies to proceed.' => 'Ovaj sajt koristi kolačiće da bi bolje radio i da bismo prilagodili sadržaj. Podešavanja kolačića možete da pregledate i promenite kad god želite, ili da prihvatite sve kolačiće i nastavite.',
		'Sites that will receive your consent' => 'Sajtovi koji dobijaju vašu saglasnost',
		'Enable features like saved preferences and personalized content.' => 'Pamte vaša podešavanja, na primer izabrani jezik.',
		'Used to show you relevant ads based on your interests.' => 'Služe za prikazivanje oglasa prema vašim interesovanjima.',
	);
}

/** Rečnik za izabrani jezik: null za engleski (ostaje original). */
function mp_cookie_map() {
	static $m = false;
	if ( false !== $m ) return $m;
	if ( ! mp_front() || 'en' === mp_lang() ) return $m = null;
	$m = mp_cookie_sr();
	if ( 'vi' === mp_cfg( 'address' ) ) $m = array_merge( $m, mp_cookie_sr_vi() );
	if ( 'sr-cyrl' === mp_lang() ) $m = array_map( 'mp_l2c', $m );
	return $m;
}

// PHP tekstovi (traka, grupe kolačića, "Pokreće").
add_filter( 'gettext_surecookie', function ( $t, $orig ) {
	$m = mp_cookie_map();
	return ( $m && isset( $m[ $orig ] ) ) ? $m[ $orig ] : $t;
}, 10, 2 );

// JS tekstovi (prozor sa podešavanjima): prevodi za wp.i18n, domen "surecookie".
add_action( 'wp_enqueue_scripts', function () {
	$m = mp_cookie_map();
	if ( ! $m ) return;
	$data = array( '' => array( 'domain' => 'surecookie', 'lang' => 'sr-cyrl' === mp_lang() ? 'sr_RS' : 'sr_RS@latin' ) );
	foreach ( $m as $en => $sr ) $data[ $en ] = array( $sr );
	wp_add_inline_script( 'wp-i18n', 'wp.i18n.setLocaleData(' . wp_json_encode( $data ) . ',"surecookie");', 'after' );
}, 1 );
