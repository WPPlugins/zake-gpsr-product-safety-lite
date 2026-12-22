<?php
/**
 * Plugin Name:       Zake GPSR Product Safety – Lite
 * Plugin URI:        https://www.zake.pro/gpsr-woocommerce/
 * Description:       Display manufacturer, EU responsible person and safety warnings on WooCommerce product pages using per-product information.
 * Version:           1.0.3
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Zake
 * Author URI:        https://www.zake.pro
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       zake-gpsr-product-safety-lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Zake_Plugin_Editions', false ) ) {
	require_once __DIR__ . '/includes/class-zake-plugin-editions.php';
}
if ( ! Zake_Plugin_Editions::register( 'gpsr', 'lite', __FILE__, defined( 'GPSR_WOO_FILE' ) || defined( 'ZAKE_GPSR_LITE_FILE' ), null, array( 'gpsr_woo_license_check' ) ) ) {
	return;
}

define( 'ZAKE_GPSR_LITE_VERSION', '1.0.3' );
define( 'ZAKE_GPSR_LITE_FILE', __FILE__ );

// Enregistré à l'inclusion : depuis WP 6.7, load_plugin_textdomain() ne fait
// qu'enregistrer le chemin — le chargement réel reste à la demande.
load_plugin_textdomain( 'zake-gpsr-product-safety-lite', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

require_once __DIR__ . '/includes/class-gpsr-lite.php';
add_action( 'init', array( 'Zake_GPSR_Lite', 'boot' ), 30 );
