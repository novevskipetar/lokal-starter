<?php /* Kontakt: podaci, dugmad i forma za upit (SureForms, opcija mp_contact_forms). */
$c   = mp_cfg( 'contact' );
$car = function_exists( 'ak_enquiry_car' ) ? ak_enquiry_car() : null;
?>
<section class="band order" id="<?php echo esc_attr( mp_cfg( 'ids.contact' ) ); ?>">
<div class="wrap">
<div>
<p class="kicker"><?php mp_e( 'order_k' ); ?></p>
<h2><?php mp_e( 'order_t' ); ?></h2>
<p><?php mp_e( 'order_p' ); ?></p>
<ul class="c-list">
<li><svg aria-hidden="true"><use href="#i-pin"/></svg><div><small><?php mp_e( 'c_addr_l' ); ?></small><a href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo rawurlencode( $c['street'] . ', ' . $c['city'] ); ?>" target="_blank" rel="noopener"><?php mp_e( 'c_place' ); ?></a></div></li>
<li><svg aria-hidden="true"><use href="#i-phone"/></svg><div><small><?php mp_e( 'c_tel_l' ); ?></small><a href="tel:<?php echo esc_attr( $c['phone'] ); ?>"><?php echo esc_html( $c['phone_display'] ); ?></a></div></li>
<li><svg aria-hidden="true"><use href="#i-mail"/></svg><div><small><?php mp_e( 'c_mail_l' ); ?></small><a href="mailto:<?php echo esc_attr( $c['email'] ); ?>"><?php echo esc_html( $c['email'] ); ?></a></div></li>
<li><svg aria-hidden="true"><use href="#i-clock"/></svg><div><small><?php mp_e( 'c_hours_l' ); ?></small><span><?php mp_e( 'c_hours' ); ?></span></div></li>
</ul>
</div>
<div class="panel mp-form" id="upit">
<h3><?php mp_e( 'form_t' ); ?></h3>
<?php if ( $car ) : ?>
<div class="enq-car"><?php if ( $car->get_image_id() ) echo wp_get_attachment_image( $car->get_image_id(), 'thumbnail', false, array( 'alt' => '' ) ); ?><div><b><?php echo esc_html( $car->get_name() ); ?></b><span><?php echo $car->get_price_html(); // phpcs:ignore ?></span></div></div>
<?php endif; ?>
<p><?php mp_e( 'form_p' ); ?></p>
<?php $mp_form = mp_contact_form_id(); if ( $mp_form ) echo do_shortcode( '[sureforms id="' . $mp_form . '"]' ); // phpcs:ignore ?>
<?php if ( $car ) : ?>
<script>document.addEventListener('DOMContentLoaded',function(){var t=document.querySelector('#upit textarea');if(t&&!t.value){t.value=<?php echo wp_json_encode( ( 'en' === mp_lang() ? 'I am interested in: ' : mp_conv( 'Zanima me vozilo: ' ) ) . $car->get_name() . ' (' . $car->get_sku() . ")\n" ); ?>;}});</script>
<?php endif; ?>
</div>
</div>
</section>
