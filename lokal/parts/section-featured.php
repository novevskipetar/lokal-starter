<?php
/* Izdvojeni proizvod: SKU iz site-config.php (shop.featured_sku). */
$sku      = mp_cfg( 'shop.featured_sku' );
$featured = ( $sku && function_exists( 'wc_get_product_id_by_sku' ) ) ? wc_get_product( wc_get_product_id_by_sku( $sku ) ) : null;
if ( ! $featured ) return;
?>
<section class="band feat" id="<?php echo esc_attr( mp_cfg( 'ids.featured' ) ); ?>">
<div class="wrap">
<?php if ( $featured->get_image_id() ) : ?>
<figure class="photo-frame"><?php echo wp_get_attachment_image( $featured->get_image_id(), 'large', false, array( 'alt' => mp_t( 'feat_alt' ), 'sizes' => '(max-width: 760px) 100vw, 45vw' ) ); ?></figure>
<?php endif; ?>
<div>
<p class="kicker"><?php mp_e( 'feat_k' ); ?></p>
<h2><?php echo esc_html( $featured->get_name() ); ?></h2>
<p><?php mp_e( 'feat_p' ); ?></p>
<dl><dt><?php mp_e( 'd1' ); ?></dt><dd><?php mp_e( 'd1v' ); ?></dd><dt><?php mp_e( 'd2' ); ?></dt><dd><?php mp_e( 'd2v' ); ?></dd><dt><?php mp_e( 'd3' ); ?></dt><dd><?php mp_e( 'd3v' ); ?></dd></dl>
<div class="acts"><span class="price big"><?php echo $featured->get_price_html(); // phpcs:ignore ?></span><?php echo mp_add_btn( $featured ); // phpcs:ignore ?></div>
</div>
</div>
</section>
