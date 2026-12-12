<?php /* Hero: naslov, dva dugmeta, tri prednosti i fotografija iz opcije mp_hero_img. */ ?>
<header class="hero" id="top">
<div class="hero-copy">
<h1><?php mp_e( 'hero_t' ); ?></h1>
<p><?php mp_e( 'hero_p' ); ?></p>
<div class="acts"><a class="btn" href="<?php echo esc_url( mp_url( 'shop' ) ); ?>"><?php mp_e( 'hero_b1' ); ?></a><a class="btn ghost" href="<?php echo esc_attr( mp_cfg( 'hero_secondary', '#prica' ) ); ?>"><?php mp_e( 'hero_b2' ); ?></a></div>
<ul class="facts"><li><?php mp_e( 'f1' ); ?></li><li><?php mp_e( 'f2' ); ?></li><li><?php mp_e( 'f3' ); ?></li></ul>
</div>
<?php $mp_hero = (int) get_option( 'mp_hero_img' ); if ( $mp_hero ) : ?>
<div class="scene photo"><?php echo wp_get_attachment_image( $mp_hero, 'full', false, array( 'alt' => mp_t( 'hero_alt' ), 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ) ); ?></div>
<?php endif; ?>
</header>
