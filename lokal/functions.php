<?php
/**
 * Lokal: roditeljska tema za sajtove lokalnih biznisa (WooCommerce, tri jezika:
 * srpski latinica, srpski ćirilica, engleski).
 *
 * Svaki klijent je child tema koja ima samo:
 *   site-config.php  boje, fontovi, kontakt, sekcije naslovne, uključene funkcije
 *   strings.php      tekstovi sajta [latinica, engleski]
 *   style.css        zaglavlje child teme i eventualni dodatni CSS
 *   parts/*.php      (po želji) sopstvena verzija neke sekcije ili ikonica
 *
 * Prefiks mp_ je zadržan zbog postojećih demo sajtova: opcije (mp_hero_img,
 * mp_contact_forms), meta polja (_mp_en_*) i kolačić mp_lang ostaju isti.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
define( 'MP_VER', '1.0.0' );

require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/lang.php';
require __DIR__ . '/inc/theme.php';
require __DIR__ . '/inc/woo.php';
require __DIR__ . '/inc/surecookie.php';
require __DIR__ . '/inc/sureforms.php';
require __DIR__ . '/inc/seo.php';

if ( mp_cfg( 'features.local_mail_fix' ) ) require __DIR__ . '/inc/mail-local.php';
if ( mp_cfg( 'features.demo_card' ) ) require __DIR__ . '/inc/demo-card.php';
if ( mp_cfg( 'features.delivery_date' ) ) require __DIR__ . '/inc/features/delivery-date.php';
if ( mp_cfg( 'features.hide_paid_when_free' ) ) require __DIR__ . '/inc/features/hide-paid-shipping.php';

// Dodatni PHP klijenta (posebna polja, filteri...), ako postoji u child temi.
if ( get_stylesheet_directory() !== get_template_directory() && is_readable( get_stylesheet_directory() . '/site-extra.php' ) ) {
	require get_stylesheet_directory() . '/site-extra.php';
}
