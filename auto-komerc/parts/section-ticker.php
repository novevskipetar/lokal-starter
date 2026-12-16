<?php /* Traka sa grupama delova koja polako klizi (staje ako posetilac ne želi animacije). */
$ak_t = taxonomy_exists( 'product_cat' ) ? get_terms( array( 'taxonomy' => 'product_cat', 'slug' => (array) mp_cfg( 'shop.categories' ), 'hide_empty' => false, 'orderby' => 'meta_value_num', 'meta_key' => 'order' ) ) : array();
if ( ! $ak_t || is_wp_error( $ak_t ) ) return;
$ak_items = '';
foreach ( $ak_t as $t ) $ak_items .= '<li>' . esc_html( mp_term_name( $t ) ) . '</li>';
?>
<div class="ticker" aria-hidden="true"><ul><?php echo $ak_items . $ak_items; // phpcs:ignore ?></ul></div>
