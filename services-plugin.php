<?php
/**
 * Plugin Name: Services Manager
 * Plugin URI: https://example.com/services-manager
 * Description: Manage services with custom fields including featured image, title, description, price, and discount status
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL-2.0+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: services-manager
 * Domain Path: /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Define plugin constants
define( 'SERVICES_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SERVICES_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'SERVICES_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Include necessary files
require_once SERVICES_PLUGIN_DIR . 'includes/class-services-post-type.php';
require_once SERVICES_PLUGIN_DIR . 'includes/class-services-meta-boxes.php';
require_once SERVICES_PLUGIN_DIR . 'includes/class-services-admin.php';

// Initialize plugin on WordPress hooks
add_action( 'init', array( 'Services_Post_Type', 'register_custom_post_type' ) );
add_action( 'add_meta_boxes', array( 'Services_Meta_Boxes', 'add_service_meta_boxes' ) );
add_action( 'save_post_service', array( 'Services_Meta_Boxes', 'save_service_meta' ) );
add_action( 'admin_menu', array( 'Services_Admin', 'add_admin_icon' ) );
add_action( 'admin_enqueue_scripts', array( 'Services_Admin', 'enqueue_admin_styles' ) );

// Activation and deactivation hooks
register_activation_hook( __FILE__, array( 'Services_Post_Type', 'on_activate' ) );
register_deactivation_hook( __FILE__, array( 'Services_Post_Type', 'on_deactivate' ) );
