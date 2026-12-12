<?php
/**
 * Kartica proizvoda u prodavnici (isti izgled kao na naslovnoj).
 */
defined( 'ABSPATH' ) || exit;
global $product;
if ( empty( $product ) || ! $product->is_visible() ) return;
echo mp_card( $product, 'li' ); // phpcs:ignore WordPress.Security.EscapeOutput -- mp_card escapes its parts.
