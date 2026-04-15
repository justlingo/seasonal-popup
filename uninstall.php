<?php
/**
 * Uninstall Seasonal Popup Plugin.
 *
 * Deletes all plugin data and database tables when the plugin is uninstalled.
 *
 * @package SeasonalPopup
 * @since   1.0.0
 */

// If uninstall not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Define version constant needed by database class.
if ( ! defined( 'SEASONAL_POPUP_VERSION' ) ) {
	define( 'SEASONAL_POPUP_VERSION', '1.0.1' );
}

require_once dirname( __FILE__ ) . '/includes/class-database.php';

// Delete all plugin options.
$seasonal_popup_options_to_delete = array(
	'seasonal_popup_enabled',
	'seasonal_popup_icon',
	'seasonal_popup_animation',
	'seasonal_popup_icon_count',
	'seasonal_popup_headline',
	'seasonal_popup_text',
	'seasonal_popup_image_url',
	'seasonal_popup_button_text',
	'seasonal_popup_button_url',
	'seasonal_popup_show_email_field',
	'seasonal_popup_trigger_type',
	'seasonal_popup_delay_seconds',
	'seasonal_popup_max_views',
	'seasonal_popup_show_pages',
	'seasonal_popup_page_list',
	'seasonal_popup_bg_color',
	'seasonal_popup_text_color',
	'seasonal_popup_button_color',
	'seasonal_popup_db_version',
);

foreach ( $seasonal_popup_options_to_delete as $seasonal_popup_option ) {
	delete_option( $seasonal_popup_option );
}

// Delete database table.
Seasonal_Popup_Database::delete_table();
