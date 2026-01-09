<?php

defined( 'ABSPATH' ) || exit;

/**
 * Plugin Name:         HIde Payment Woocommerce
 * Plugin URI:          https://falahstudio.com
 * Description:         Explore flexible payment visibility settings to match the right methods with the right products
 * Version:             1.0.0
 * Author:              Falah Studio
 * Author URI:          https://falahstudio.com
 * Text Domain:         fs-hide-payment
 * Domain Path:         /languages
 * Requires PHP:        8.0
 * Requires Plugins:    woocommerce, fs-core
 * Requires at least:   5.2
 * Tested up to:        6.8
 * License:             GPLv3 or later
 * License URI:         https://www.gnu.org/licenses/gpl-3.0.html
 *
 * WC requires at least: 8.0
 * WC tested up to: 10.1.0
 * 
 * @package fs-hide-payment
 */

define( 'FSHP_PLUGIN_NAME', 'Falah Studio Hide Payment' );
define( 'FSHP_PLUGIN_SLUG', 'fs-hide-payment' );
define( 'FSHP_PLUGIN_VERSION', '1.0.0' );
define( 'FSHP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FSHP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'FSHP_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

require_once FSHP_PLUGIN_DIR . 'functions.php';

if ( ! function_exists( 'fshp_boot_plugin' ) ) {
	
	function fshp_boot_plugin(): void {

		require_once FSHP_PLUGIN_DIR . 'inc/class-fs-hide-payment.php';
		FS_Hide_Payment::instance();
	}

	add_action( 'plugins_loaded', 'fshp_boot_plugin', 10 );

	function fshp_add_hpos_compatibility(): void {

		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {

			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
				'custom_order_tables',
				__FILE__,
				true
			);
		}
	}

	add_action( 'before_woocommerce_init', 'fshp_add_hpos_compatibility', 10 );
}

if ( ! function_exists( 'fshp_activate_plugin' ) ) {

	function fshp_activate_plugin(): void {

		require_once FSHP_PLUGIN_DIR . 'inc/class-fs-hide-payment-setup.php';
		( new FS_Hide_Payment_Setup() )->activation();
	}

	register_activation_hook( __FILE__, 'fshp_activate_plugin' );

	add_action( 'activated_plugin', function () {

		if ( isset( $_REQUEST[ 'plugin' ] ) && str_contains( $_REQUEST[ 'plugin' ], FSHP_PLUGIN_BASENAME ) ) {

			exit( wp_safe_redirect( admin_url( 'admin.php?page=fs-hide-payment' ) ) );
		}
	} );
}

if ( ! function_exists( 'fshp_deactivate_plugin' ) ) {

	function fshp_deactivate_plugin(): void {
        
		require_once FSHP_PLUGIN_DIR . 'inc/class-fs-hide-payment-setup.php';
		( new FS_Hide_Payment_Setup() )->deactivation();
	}

	register_deactivation_hook( __FILE__, 'fshp_deactivate_plugin' );
}