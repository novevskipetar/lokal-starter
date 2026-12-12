<?php
/* Tri koraka. Podrazumevano sa brojevima; child tema može da stavi svoje ikonice (parts/section-steps.php). */
?>
<section class="band" id="<?php echo esc_attr( mp_cfg( 'ids.steps' ) ); ?>">
<div class="wrap">
<h2><?php mp_e( 'proc_t' ); ?></h2>
<div class="steps">
<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
<div class="step"><span class="num" aria-hidden="true"><?php echo (int) $i; ?></span><div><h3><?php mp_e( "s{$i}t" ); ?></h3><p><?php mp_e( "s{$i}p" ); ?></p></div></div>
<?php endfor; ?>
</div>
</div>
</section>
