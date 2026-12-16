<?php /* Izdvojena vozila iz kategorije shop.cars_cat. */
if ( ! function_exists( 'wc_get_products' ) ) return;
$ak_cars = wc_get_products( array( 'category' => array( mp_cfg( 'shop.cars_cat' ) ), 'limit' => (int) mp_cfg( 'shop.cars_home', 6 ), 'status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC' ) );
if ( ! $ak_cars ) return;
?>
<section class="band" id="automobili">
<div class="wrap">
<div class="shop-head"><div><p class="kicker"><?php mp_e( 'cars_k' ); ?></p><h2><?php mp_e( 'cars_t' ); ?></h2></div><p><?php mp_e( 'cars_p' ); ?> <a href="<?php echo esc_url( mp_nav_url( '/kategorija/automobili/' ) ); ?>"><?php mp_e( 'cars_all' ); ?> →</a></p></div>
<div class="grid cars">
<?php foreach ( $ak_cars as $p ) echo ak_car_card( $p ); // phpcs:ignore ?>
</div>
</div>
</section>
