<?php
/**
 * Plugin Name: Smart Lead Manager
 * Plugin URI:  https://github.com/YOUR_USERNAME/lead-manager
 * Description: Captures leads from frontend forms, stores them as CPT, and sends data to CRM via background tasks.
 * Version:     1.0.0
 * Author:      alex_dev
 * Author URI:  https://github.com/YOUR_USERNAME
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: lead-manager
 * Domain Path: /languages
 *
 * @package Lead_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'LEAD_MANAGER_VERSION', '1.0.0' );
define( 'LEAD_MANAGER_DIR', plugin_dir_path( __FILE__ ) );
define( 'LEAD_MANAGER_URL', plugin_dir_url( __FILE__ ) );

/**
 * Autoloader for plugin classes.
 *
 * @param string $class_name Class name to load.
 */
function lead_manager_autoloader( string $class_name ): void {
    $prefix = 'Lead_Manager_';

    if ( strpos( $class_name, $prefix ) !== 0 ) {
        return;
    }

    $relative = substr( $class_name, strlen( $prefix ) );
    $file     = LEAD_MANAGER_DIR . 'includes/class-' . strtolower( str_replace( '_', '-', $relative ) ) . '.php';

    if ( file_exists( $file ) ) {
        require_once $file;
    }
}
spl_autoload_register( 'lead_manager_autoloader' );

/**
 * Initialize the plugin.
 */
function lead_manager_init(): void {
    new Lead_Manager_CPT();
    new Lead_Manager_API();
    new Lead_Manager_Shortcode();
    new Lead_Manager_Scheduler();
}
add_action( 'plugins_loaded', 'lead_manager_init' );
