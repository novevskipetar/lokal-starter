<?php
/** Stranica /o-nama/: priča, brojevi, vrednosti, istorijat i kontakt. */
get_header();
?>
<header class="page-hero">
<div class="wrap">
<p class="kicker"><?php mp_e( 'story_k' ); ?></p>
<h1><?php mp_e( 'about_t' ); ?></h1>
<p><?php mp_e( 'about_p' ); ?></p>
<dl class="stats">
<div><dt>17+</dt><dd><?php mp_e( 'stat1' ); ?></dd></div>
<div><dt><?php echo esc_html( ak_num( 3200 ) ); ?>+</dt><dd><?php mp_e( 'stat2' ); ?></dd></div>
<div><dt><?php echo esc_html( ak_num( 2000 ) ); ?>+</dt><dd><?php mp_e( 'stat3' ); ?></dd></div>
</dl>
</div>
</header>
<?php get_template_part( 'parts/section', 'story' ); ?>
<section class="band">
<div class="wrap">
<h2><?php mp_e( 'val_t' ); ?></h2>
<div class="sv-grid values">
<?php
foreach ( array( array( 'i-lease', 'v1' ), array( 'i-car', 'v2' ), array( 'i-shield', 'v3' ), array( 'i-wrench', 'v4' ) ) as $v ) {
	echo '<article class="sv"><svg class="sv-ic" aria-hidden="true"><use href="#' . esc_attr( $v[0] ) . '"/></svg><h3>' . esc_html( mp_t( $v[1] . 't' ) ) . '</h3><p>' . esc_html( mp_t( $v[1] . 'p' ) ) . '</p></article>';
}
?>
</div>
</div>
</section>
<section class="band tl-band">
<div class="wrap">
<h2><?php mp_e( 'tl_t' ); ?></h2>
<ol class="timeline">
<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
<li><b><?php mp_e( "tl{$i}y" ); ?></b><p><?php mp_e( "tl{$i}" ); ?></p></li>
<?php endfor; ?>
</ol>
</div>
</section>
<?php
get_template_part( 'parts/section', 'contact' );
get_footer();
