<?php
/**
 * Plugin Name: Pickup Reminder for Packeta
 * Plugin URI: https://github.com/kasparek-net/pickup-reminder-for-packeta
 * Description: E-mails customers before the last day their Packeta (Zásilkovna) parcel can be picked up, so fewer cash-on-delivery parcels come back. Uses the parcel status and storage date synced by the official Packeta plugin.
 * Version: 1.0.4
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce, packeta
 * Author: Jakub Kašpárek
 * Author URI: https://github.com/kasparek-net
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: pickup-reminder-for-packeta
 * WC requires at least: 8.0
 * WC tested up to: 11.3
 *
 * @package PickupReminderForPacketa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PICKREFO_VERSION', '1.0.4' );
define( 'PICKREFO_PLUGIN_FILE', __FILE__ );
define( 'PICKREFO_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

require_once PICKREFO_PLUGIN_PATH . 'includes/class-pickrefo-settings.php';
require_once PICKREFO_PLUGIN_PATH . 'includes/class-pickrefo-reminder.php';
require_once PICKREFO_PLUGIN_PATH . 'includes/class-pickrefo-admin.php';

register_deactivation_hook( __FILE__, array( 'Pickrefo_Reminder', 'unschedule' ) );

add_action( 'before_woocommerce_init', function () {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
} );

add_action( 'plugins_loaded', function () {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	Pickrefo_Reminder::init();
	if ( is_admin() ) {
		Pickrefo_Admin::init();
	}
} );

add_filter( 'woocommerce_email_classes', function ( $emails ) {
	require_once PICKREFO_PLUGIN_PATH . 'includes/class-pickrefo-email.php';
	$emails['Pickrefo_Email'] = new Pickrefo_Email();
	return $emails;
} );

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), function ( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=pickup-reminder-for-packeta' ) ) . '">' . esc_html__( 'Settings', 'pickup-reminder-for-packeta' ) . '</a>' );
	return $links;
} );
