<?php
/* Porudžbina i kontakt: dugmad, forma (SureForms, opcija mp_contact_forms), korpa, podaci iz site-config.php. */
$c = mp_cfg( 'contact' );
?>
<section class="band order" id="<?php echo esc_attr( mp_cfg( 'ids.contact' ) ); ?>">
<div class="wrap">
<div>
<h2><?php mp_e( 'order_t' ); ?></h2>
<p><?php mp_e( 'order_p' ); ?></p>
<div class="acts"><a class="btn" href="<?php echo esc_url( mp_url( 'shop' ) ); ?>"><?php mp_e( 'go_shop' ); ?></a><a class="btn ghost" href="<?php echo esc_url( mp_url( 'checkout' ) ); ?>"><?php mp_e( 'checkout' ); ?></a></div>
<?php $mp_form = mp_contact_form_id(); if ( $mp_form ) : ?>
<div class="panel mp-form" id="kontakt"><h3><?php mp_e( 'form_t' ); ?></h3><p><?php mp_e( 'form_p' ); ?></p><?php echo do_shortcode( '[sureforms id="' . $mp_form . '"]' ); // phpcs:ignore ?></div>
<?php endif; ?>
</div>
<div class="side">
<div class="panel"><h3><?php mp_e( 'yours' ); ?></h3><?php echo mp_cart_summary(); // phpcs:ignore ?></div>
<div class="panel contact"><b><?php mp_e( 'brand' ); ?></b><span><?php mp_e( 'c_place' ); ?></span><br><?php echo esc_html( $c['phone_display'] ); ?><br><?php echo esc_html( $c['email'] ); ?><br><span><?php mp_e( 'c_hours' ); ?></span></div>
</div>
</div>
</section>
