<?php
/**
 * Database management for Seasonal Popup plugin.
 *
 * @package SeasonalPopup
 * @since   1.0.0
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'Direct access to this file is not allowed.' );
}

/**
 * Class Seasonal_Popup_Database
 * Handles database operations for tracking popup views.
 *
 * @since 1.0.0
 */
class Seasonal_Popup_Database {

	/**
	 * Cache group name for this plugin.
	 *
	 * @var string
	 */
	const CACHE_GROUP = 'seasonal_popup';

	/**
	 * Table name suffix (without prefix).
	 *
	 * @var string
	 */
	const TABLE_SUFFIX = 'seasonal_popup_views';

	/**
	 * Create the views table on plugin activation.
	 *
	 * @since 1.0.0
	 */
	public static function create_table() {
		global $wpdb;

		$table_name      = $wpdb->prefix . self::TABLE_SUFFIX;
		$charset_collate = $wpdb->get_charset_collate();

		/*
		 * Build CREATE TABLE statement.
		 * Note: dbDelta() requires a specific format and doesn't use prepare().
		 */
		$sql = 'CREATE TABLE IF NOT EXISTS ' . esc_sql( $table_name ) . " (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			visitor_hash VARCHAR(100) NOT NULL,
			popup_id INT(11) NOT NULL,
			view_count INT(11) NOT NULL DEFAULT 0,
			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
			updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			KEY visitor_hash (visitor_hash),
			KEY popup_id (popup_id)
		) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );

		update_option( 'seasonal_popup_db_version', SEASONAL_POPUP_VERSION );
	}

	/**
	 * Delete the views table on plugin uninstall.
	 *
	 * @since 1.0.0
	 */
	public static function delete_table() {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.SchemaChange,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.NotPrepared
		$wpdb->query( 'DROP TABLE IF EXISTS `' . esc_sql( $wpdb->prefix . self::TABLE_SUFFIX ) . '`' );

		// Clear all cached data for this plugin.
		wp_cache_flush_group( self::CACHE_GROUP );
	}

	/**
	 * Get the number of times a visitor has viewed the popup.
	 *
	 * @since 1.0.0
	 *
	 * @param string $visitor_hash The visitor's hash.
	 * @param int    $popup_id     The popup ID.
	 *
	 * @return int Number of views.
	 */
	public static function get_visitor_views( $visitor_hash, $popup_id ) {
		global $wpdb;

		$visitor_hash = sanitize_text_field( $visitor_hash );
		$popup_id     = absint( $popup_id );

		// Generate cache key.
		$cache_key = 'views_' . md5( $visitor_hash . '_' . $popup_id );

		// Try to get from cache first.
		$cached_result = wp_cache_get( $cache_key, self::CACHE_GROUP );

		if ( false !== $cached_result ) {
			return absint( $cached_result );
		}

		// Query database with inline SQL construction.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$result = $wpdb->get_var(
			$wpdb->prepare(
				'SELECT view_count FROM `' . esc_sql( $wpdb->prefix . self::TABLE_SUFFIX ) . '` WHERE visitor_hash = %s AND popup_id = %d',
				$visitor_hash,
				$popup_id
			)
		);

		$view_count = $result ? absint( $result ) : 0;

		// Store in cache for 1 hour.
		wp_cache_set( $cache_key, $view_count, self::CACHE_GROUP, HOUR_IN_SECONDS );

		return $view_count;
	}

	/**
	 * Record a popup view for a visitor.
	 *
	 * @since 1.0.0
	 *
	 * @param string $visitor_hash The visitor's hash.
	 * @param int    $popup_id     The popup ID.
	 *
	 * @return bool True on success, false on failure.
	 */
	public static function record_view( $visitor_hash, $popup_id ) {
		global $wpdb;

		$visitor_hash = sanitize_text_field( $visitor_hash );
		$popup_id     = absint( $popup_id );

		// Generate cache key for invalidation.
		$cache_key = 'views_' . md5( $visitor_hash . '_' . $popup_id );

		// Check if visitor has existing entry with inline SQL.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$existing = $wpdb->get_row(
			$wpdb->prepare(
				'SELECT id, view_count FROM `' . esc_sql( $wpdb->prefix . self::TABLE_SUFFIX ) . '` WHERE visitor_hash = %s AND popup_id = %d',
				$visitor_hash,
				$popup_id
			)
		);

		if ( $existing ) {
			// Update existing entry with inline SQL.
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			$success = (bool) $wpdb->query(
				$wpdb->prepare(
					'UPDATE `' . esc_sql( $wpdb->prefix . self::TABLE_SUFFIX ) . '` SET view_count = view_count + 1 WHERE id = %d',
					absint( $existing->id )
				)
			);

			if ( $success ) {
				// Update cache with new count.
				wp_cache_set( $cache_key, absint( $existing->view_count ) + 1, self::CACHE_GROUP, HOUR_IN_SECONDS );
			}

			return $success;
		} else {
			// Insert new entry using $wpdb->insert which handles escaping.
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
			$success = (bool) $wpdb->insert(
				$wpdb->prefix . self::TABLE_SUFFIX,
				array(
					'visitor_hash' => $visitor_hash,
					'popup_id'     => $popup_id,
					'view_count'   => 1,
				),
				array( '%s', '%d', '%d' )
			);

			if ( $success ) {
				// Set cache with initial count.
				wp_cache_set( $cache_key, 1, self::CACHE_GROUP, HOUR_IN_SECONDS );
			}

			return $success;
		}
	}
}
