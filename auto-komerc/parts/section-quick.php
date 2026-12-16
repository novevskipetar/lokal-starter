<?php /* Tri velika dugmeta: svako vodi na svoju stranicu sajta. */
$ak_q = array(
	array( '/kategorija/automobili/', 'i-car', 'q_cars' ),
	array( '/kategorija/auto-delovi/', 'i-gear', 'q_parts' ),
	array( '/usluge/', 'i-wrench', 'q_serv' ),
);
?>
<section class="quick" aria-label="<?php mp_e( 'menu' ); ?>">
<div class="wrap quick-grid">
<?php foreach ( $ak_q as $i => $q ) : ?>
<a class="q" href="<?php echo esc_url( mp_nav_url( $q[0] ) ); ?>">
<span class="q-n">0<?php echo (int) $i + 1; ?></span>
<svg class="q-ic" aria-hidden="true"><use href="#<?php echo esc_attr( $q[1] ); ?>"/></svg>
<b><?php mp_e( $q[2] . '_t' ); ?></b>
<small><?php mp_e( $q[2] . '_p' ); ?></small>
<svg class="q-go" aria-hidden="true"><use href="#i-arrow"/></svg>
</a>
<?php endforeach; ?>
</div>
</section>
