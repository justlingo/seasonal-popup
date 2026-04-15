<?php
/**
 * Seasonal Popup Plugin
 *
 * @package     SeasonalPopup
 * @author      JustLingo.com
 * @copyright   2024 JustLingo.com
 * @license     GPL2
 *
 * @wordpress-plugin
 * Plugin Name:       Seasonal Popup
 * Plugin URI:        https://justlingo.com
 * Description:       Create animated seasonal popups with multiple triggers and customizable animations
 * Version:           1.0.1
 * Author:            JustLingo.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       seasonal-popup
 * Domain Path:       /languages
 * Requires at least: 5.0
 * Requires PHP:      7.4
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'Direct access to this file is not allowed.' );
}

// Define plugin constants.
if ( ! defined( 'SEASONAL_POPUP_VERSION' ) ) {
	define( 'SEASONAL_POPUP_VERSION', '1.0.1' );
}

if ( ! defined( 'SEASONAL_POPUP_PLUGIN_DIR' ) ) {
	define( 'SEASONAL_POPUP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'SEASONAL_POPUP_PLUGIN_URL' ) ) {
	define( 'SEASONAL_POPUP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
}

if ( ! defined( 'SEASONAL_POPUP_PLUGIN_FILE' ) ) {
	define( 'SEASONAL_POPUP_PLUGIN_FILE', __FILE__ );
}

/**
 * Add Settings link to plugin action links on Plugins page.
 *
 * @since 1.0.1
 *
 * @param array $links Existing plugin action links.
 * @return array Modified plugin action links with Settings link.
 */
function seasonal_popup_action_links( $links ) {
	$settings_link = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'admin.php?page=seasonal-popup' ) ),
		esc_html__( 'Settings', 'seasonal-popup' )
	);
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'seasonal_popup_action_links' );

// Include required files.
require_once SEASONAL_POPUP_PLUGIN_DIR . 'includes/class-database.php';
require_once SEASONAL_POPUP_PLUGIN_DIR . 'includes/class-icons.php';
require_once SEASONAL_POPUP_PLUGIN_DIR . 'includes/class-admin.php';
require_once SEASONAL_POPUP_PLUGIN_DIR . 'includes/class-frontend.php';

/**
 * Activation hook - create database table.
 *
 * @since 1.0.0
 */
register_activation_hook(
	SEASONAL_POPUP_PLUGIN_FILE,
	array( 'Seasonal_Popup_Database', 'create_table' )
);

/**
 * Uninstall hook - cleanup is handled in uninstall.php.
 *
 * @since 1.0.0
 */
register_uninstall_hook(
	SEASONAL_POPUP_PLUGIN_FILE,
	array( 'Seasonal_Popup_Database', 'delete_table' )
);

/**
 * Register AJAX handlers.
 * 
 * IMPORTANT: AJAX handlers must be registered regardless of is_admin() context
 * because admin-ajax.php runs in admin context even for frontend AJAX calls.
 *
 * @since 1.0.1
 */
function seasonal_popup_register_ajax_handlers() {
	add_action( 'wp_ajax_seasonal_popup_log_view', 'seasonal_popup_ajax_log_view' );
	add_action( 'wp_ajax_nopriv_seasonal_popup_log_view', 'seasonal_popup_ajax_log_view' );
}
add_action( 'init', 'seasonal_popup_register_ajax_handlers' );

/**
 * AJAX handler for logging popup views.
 * 
 * Moved to main plugin file to ensure it's always available.
 *
 * @since 1.0.1
 */
function seasonal_popup_ajax_log_view() {
	// Verify nonce for security.
	check_ajax_referer( 'seasonal_popup_nonce', 'nonce' );

	// Generate visitor hash from IP + User Agent.
	$ip = '';
	if ( isset( $_SERVER['HTTP_CLIENT_IP'] ) ) {
		$ip = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CLIENT_IP'] ) );
	} elseif ( isset( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
		$ip = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) );
	} elseif ( isset( $_SERVER['REMOTE_ADDR'] ) ) {
		$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
	}

	$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) 
		? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) 
		: '';

	$visitor_hash = hash( 'sha256', $ip . $user_agent );
	$popup_id     = 1; // Single popup for now.

	// Record the view in database.
	$result = Seasonal_Popup_Database::record_view( $visitor_hash, $popup_id );

	if ( $result ) {
		wp_send_json_success( array( 'recorded' => true ) );
	} else {
		wp_send_json_error( array( 'message' => 'Failed to record view' ) );
	}
}

/**
 * Initialize the plugin on plugins_loaded hook.
 *
 * @since 1.0.0
 */
function seasonal_popup_initialize() {
	// Initialize admin class for admin pages.
	if ( is_admin() ) {
		new Seasonal_Popup_Admin();
	}
	
	// Initialize frontend class for non-admin pages.
	// Note: AJAX handlers are registered separately in seasonal_popup_register_ajax_handlers()
	if ( ! is_admin() ) {
		new Seasonal_Popup_Frontend();
	}
}
add_action( 'plugins_loaded', 'seasonal_popup_initialize' );
