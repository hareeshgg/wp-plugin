<?php
/**
 * Plugin Name: Hareesh Hello World
 * Description: Fully integrated Hello World plugin.
 * Version: 1.0.0
 * Author: Hareesh
 * Text Domain: hareesh-hello-world
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'HAREESH_HW_VERSION', '1.0.0' );
define( 'HAREESH_HW_PATH', plugin_dir_path( __FILE__ ) );
define( 'HAREESH_HW_URL', plugin_dir_url( __FILE__ ) );

/**
 * Activation Hook
 */
function hareesh_hw_activate() {
    add_option( 'hareesh_hw_enabled', 'yes' );
}
register_activation_hook( __FILE__, 'hareesh_hw_activate' );

/**
 * Deactivation Hook
 */
function hareesh_hw_deactivate() {
    delete_transient( 'hareesh_hw_temp' );
}
register_deactivation_hook( __FILE__, 'hareesh_hw_deactivate' );

/**
 * Load plugin files
 */
require_once HAREESH_HW_PATH . 'includes/class-main.php';
require_once HAREESH_HW_PATH . 'admin/class-admin.php';

/**
 * Initialize Plugin
 */
function hareesh_hw_init() {
    new Hareesh_HW_Main();
    if ( is_admin() ) {
        new Hareesh_HW_Admin();
    }
}
add_action( 'plugins_loaded', 'hareesh_hw_init' );

/**
 * Load Text Domain
 */
function hareesh_hw_load_textdomain() {
    load_plugin_textdomain(
        'hareesh-hello-world',
        false,
        dirname( plugin_basename( __FILE__ ) ) . '/languages'
    );
}
add_action( 'plugins_loaded', 'hareesh_hw_load_textdomain' );
