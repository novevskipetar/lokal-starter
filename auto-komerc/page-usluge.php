<?php
/** Stranica /usluge/: sve usluge sa cenama, koraci kupovine vozila i kontakt. */
get_header();
?>
<header class="page-hero">
<div class="wrap">
<p class="kicker"><?php mp_e( 'serv_page_k' ); ?></p>
<h1><?php mp_e( 'serv_page_t' ); ?></h1>
<p><?php mp_e( 'serv_page_p' ); ?></p>
<div class="acts"><a class="btn" href="<?php echo esc_url( mp_nav_url( '/kontakt/' ) ); ?>#upit"><?php mp_e( 'serv_book' ); ?><svg width="18" height="18" aria-hidden="true"><use href="#i-arrow"/></svg></a><a class="btn ghost" href="tel:<?php echo esc_attr( mp_cfg( 'contact.phone' ) ); ?>"><?php echo esc_html( mp_cfg( 'contact.phone_display' ) ); ?></a></div>
</div>
</header>
<section class="band serv">
<div class="wrap">
<div class="sv-grid">
<?php foreach ( ak_services() as $s ) echo ak_service_card( $s, true ); // phpcs:ignore ?>
</div>
</div>
</section>
<?php
get_template_part( 'parts/section', 'steps' );
get_template_part( 'parts/section', 'contact' );
get_footer();
