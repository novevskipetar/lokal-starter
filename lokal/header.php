<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs><?php get_template_part( 'parts/icons' ); ?></defs></svg>
<nav class="topnav" aria-label="<?php mp_e( 'menu' ); ?>">
<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><svg width="30" height="30" aria-hidden="true"><use href="#lk-icon"/></svg><span><?php mp_e( 'brand' ); ?></span></a>
<div class="links">
<?php foreach ( (array) mp_cfg( 'nav', array() ) as $mp_item ) : ?>
<a href="<?php echo esc_url( mp_nav_url( $mp_item[1] ) ); ?>"><?php mp_e( $mp_item[0] ); ?></a>
<?php endforeach; ?>
</div>
<div class="lang" role="group" aria-label="<?php mp_e( 'lang' ); ?>">
<?php foreach ( mp_langs() as $code => $label ) : ?>
<a href="<?php echo esc_url( mp_lang_url( $code ) ); ?>" hreflang="<?php echo esc_attr( mp_hreflang( $code ) ); ?>"<?php echo mp_lang() === $code ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $label ); ?></a>
<?php endforeach; ?>
</div>
<a class="cartbtn" href="<?php echo esc_url( mp_url( 'cart' ) ); ?>"><span><?php mp_e( 'cart' ); ?></span><b id="mp-count"><?php echo (int) mp_cart_count(); ?></b></a>
</nav>
