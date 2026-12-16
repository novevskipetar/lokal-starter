<?php /* Usluge na naslovnoj: prve četiri i dugme ka stranici /usluge/. */ ?>
<section class="band serv">
<div class="wrap">
<div class="shop-head"><div><p class="kicker"><?php mp_e( 'serv_k' ); ?></p><h2><?php mp_e( 'serv_t' ); ?></h2></div><p><?php mp_e( 'serv_p' ); ?></p></div>
<div class="sv-grid">
<?php foreach ( array_slice( ak_services(), 0, 4 ) as $s ) echo ak_service_card( $s ); // phpcs:ignore ?>
</div>
<div class="acts center"><a class="btn" href="<?php echo esc_url( mp_nav_url( '/usluge/' ) ); ?>"><?php mp_e( 'serv_all' ); ?><svg width="18" height="18" aria-hidden="true"><use href="#i-arrow"/></svg></a></div>
</div>
</section>
