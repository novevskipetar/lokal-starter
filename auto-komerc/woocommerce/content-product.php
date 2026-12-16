<?php
/**
 * Kartica u prodavnici: vozila imaju svoju karticu (podaci, bez korpe), delovi standardnu.
 */
defined( 'ABSPATH' ) || exit;
global $product;
if ( empty( $product ) || ! $product->is_visible() ) return;
echo ak_is_car( $product ) ? ak_car_card( $product, 'li' ) : mp_card( $product, 'li' ); // phpcs:ignore WordPress.Security.EscapeOutput -- obe funkcije escape-uju delove.
