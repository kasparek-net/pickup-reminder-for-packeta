<?php
/**
 * Pickup reminder e-mail (plain text).
 *
 * @package PickupReminderForPacketa
 *
 * @var WC_Order $order
 * @var array    $parcel
 * @var string   $email_heading
 * @var string   $intro
 * @var string   $additional_content
 * @var bool     $sent_to_admin
 * @var bool     $plain_text
 * @var WC_Email $email
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pickrefo_cod = (float) ( $parcel['cod'] ?? 0 );
if ( $pickrefo_cod <= 0 && 'cod' === $order->get_payment_method() ) {
	$pickrefo_cod = (float) $order->get_total();
}

echo "=================\n" . esc_html( wp_strip_all_tags( $email_heading ) ) . "\n=================\n\n";
echo esc_html( wp_strip_all_tags( $intro ) ) . "\n\n";
echo esc_html__( 'Pick up by', 'pickup-reminder-for-packeta' ) . ': ' . esc_html( Pickrefo_Reminder::format_date( $parcel['stored_until'] ?? '' ) ) . "\n";
$pickrefo_point = trim( ( $parcel['point_name'] ?? '' ) . ', ' . ( $parcel['point_street'] ?? '' ) . ', ' . ( $parcel['point_city'] ?? '' ), ', ' );
if ( '' === $pickrefo_point ) {
	$pickrefo_point = __( 'The courier stored the parcel at a pickup point near your address.', 'pickup-reminder-for-packeta' );
}
echo esc_html__( 'Pickup point', 'pickup-reminder-for-packeta' ) . ': ' . esc_html( $pickrefo_point ) . "\n";
if ( $pickrefo_cod > 0 ) {
	echo esc_html__( 'To pay on pickup', 'pickup-reminder-for-packeta' ) . ': ' . esc_html( wp_strip_all_tags( wc_price( $pickrefo_cod, array( 'currency' => $order->get_currency() ) ) ) ) . "\n";
}
echo esc_html__( 'Parcel number', 'pickup-reminder-for-packeta' ) . ': ' . esc_url( Pickrefo_Reminder::tracking_url( $parcel['packet_id'] ?? '', get_locale() ) ) . "\n\n";

do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core e-mail hook.

if ( $additional_content ) {
	echo "\n" . esc_html( wp_strip_all_tags( wptexturize( $additional_content ) ) ) . "\n";
}
echo "\n----------------------------------------\n\n";
echo wp_kses_post( apply_filters( 'woocommerce_email_footer_text', get_option( 'woocommerce_email_footer_text' ) ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core filter.
