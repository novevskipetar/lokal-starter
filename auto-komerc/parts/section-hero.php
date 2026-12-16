<?php /* Hero: velika fotografija, naslov, dva dugmeta ka stranicama i tri broja. */ ?>
<header class="hero ak-hero" id="top">
<?php $mp_hero = (int) get_option( 'mp_hero_img' ); if ( $mp_hero ) : ?>
<div class="scene photo"><?php echo wp_get_attachment_image( $mp_hero, 'full', false, array( 'alt' => mp_t( 'hero_alt' ), 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ) ); ?></div>
<?php endif; ?>
<div class="hero-copy">
<p class="kicker"><span class="dot" aria-hidden="true"></span><?php mp_e( 'hero_k' ); ?></p>
<h1><?php mp_e( 'hero_t' ); ?></h1>
<p><?php mp_e( 'hero_p' ); ?></p>
<div class="acts">
<a class="btn" href="<?php echo esc_url( mp_nav_url( '/kategorija/automobili/' ) ); ?>"><?php mp_e( 'hero_b1' ); ?><svg width="18" height="18" aria-hidden="true"><use href="#i-arrow"/></svg></a>
<a class="btn ghost" href="<?php echo esc_url( mp_nav_url( '/usluge/' ) ); ?>"><?php mp_e( 'hero_b2' ); ?></a>
</div>
<dl class="stats">
<div><dt>17+</dt><dd><?php mp_e( 'stat1' ); ?></dd></div>
<div><dt><?php echo esc_html( ak_num( 3200 ) ); ?>+</dt><dd><?php mp_e( 'stat2' ); ?></dd></div>
<div><dt><?php echo esc_html( ak_num( 2000 ) ); ?>+</dt><dd><?php mp_e( 'stat3' ); ?></dd></div>
</dl>
</div>
</header>
