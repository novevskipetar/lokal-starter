<?php
/* Mreža proizvoda: prvih N po redosledu (shop.products), bez izdvojenog ako je shop.exclude_featured. */
if ( ! function_exists( 'wc_get_products' ) ) return;
$exclude = array();
if ( mp_cfg( 'shop.exclude_featured' ) && mp_cfg( 'shop.featured_sku' ) ) {
	$fid = wc_get_product_id_by_sku( mp_cfg( 'shop.featured_sku' ) );
	if ( $fid ) $exclude[] = $fid;
}
$products = wc_get_products( array( 'limit' => (int) mp_cfg( 'shop.products', 6 ), 'status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC', 'exclude' => $exclude ) );
?>
<section class="band" id="<?php echo esc_attr( mp_cfg( 'ids.products' ) ); ?>">
<div class="wrap">
<div class="shop-head"><h2><?php mp_e( 'shop_t' ); ?></h2><p><?php mp_e( 'shop_p' ); ?> <a href="<?php echo esc_url( mp_url( 'shop' ) ); ?>"><?php mp_e( 'shop_all' ); ?> →</a></p></div>
<div class="grid">
<?php foreach ( $products as $p ) echo mp_card( $p ); // phpcs:ignore ?>
</div>
</div>
</section>
