<?php
/* Kategorije sa fotografijama: slugovi iz site-config.php (shop.categories). */
$slugs = (array) mp_cfg( 'shop.categories', array() );
if ( ! $slugs || ! taxonomy_exists( 'product_cat' ) ) return;
$cats = get_terms( array( 'taxonomy' => 'product_cat', 'slug' => $slugs, 'hide_empty' => false, 'orderby' => 'meta_value_num', 'meta_key' => 'order' ) );
if ( ! $cats || is_wp_error( $cats ) ) return;
?>
<section class="band occ" id="<?php echo esc_attr( mp_cfg( 'ids.categories' ) ); ?>">
<div class="wrap">
<div class="shop-head"><h2><?php mp_e( 'occ_t' ); ?></h2><p><?php mp_e( 'occ_p' ); ?></p></div>
<div class="occ-grid">
<?php foreach ( $cats as $t ) : $img = (int) get_term_meta( $t->term_id, 'thumbnail_id', true ); ?>
<a class="occ-card" href="<?php echo esc_url( get_term_link( $t ) ); ?>">
<?php if ( $img ) echo wp_get_attachment_image( $img, 'woocommerce_single', false, array( 'alt' => '', 'sizes' => '(max-width: 760px) 50vw, 25vw' ) ); ?>
<span><b><?php echo esc_html( mp_term_name( $t ) ); ?></b><small><?php mp_e( 'occ_more' ); ?> →</small></span>
</a>
<?php endforeach; ?>
</div>
</div>
</section>
