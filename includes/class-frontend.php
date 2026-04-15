<?php
/**
 * Frontend display and logic for Seasonal Popup plugin.
 *
 * @package SeasonalPopup
 * @since   1.0.0
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'Direct access to this file is not allowed.' );
}

/**
 * Class Seasonal_Popup_Frontend
 * Handles frontend popup display and AJAX interactions.
 *
 * @since 1.0.0
 */
class Seasonal_Popup_Frontend {

	/**
	 * Constructor to set up hooks.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_action( 'wp_footer', array( $this, 'render_popup' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		
		// Note: AJAX handlers are now registered in the main plugin file
		// to ensure they work regardless of is_admin() context.
	}

	/**
	 * Enqueue frontend styles and scripts.
	 * 
	 * Fixed in 1.0.1: Combined into single method using wp_enqueue_scripts hook
	 * instead of incorrectly using wp_head for styles.
	 *
	 * @since 1.0.0
	 * @since 1.0.1 Fixed hook usage - now uses wp_enqueue_scripts for both.
	 */
	public function enqueue_assets() {
		// Enqueue styles.
		wp_enqueue_style(
			'seasonal-popup-frontend',
			SEASONAL_POPUP_PLUGIN_URL . 'assets/frontend.css',
			array(),
			SEASONAL_POPUP_VERSION
		);

		// Enqueue scripts.
		wp_enqueue_script(
			'seasonal-popup-frontend',
			SEASONAL_POPUP_PLUGIN_URL . 'assets/frontend.js',
			array(),
			SEASONAL_POPUP_VERSION,
			true
		);

		// Gather popup configuration data.
		$visitor_hash  = $this->get_visitor_hash();
		$current_views = Seasonal_Popup_Database::get_visitor_views( $visitor_hash, 1 );
		$max_views     = absint( get_option( 'seasonal_popup_max_views', 1 ) );
		$trigger_type  = get_option( 'seasonal_popup_trigger_type', 'page_load' );
		$delay         = absint( get_option( 'seasonal_popup_delay_seconds', 3 ) );
		$animation     = get_option( 'seasonal_popup_animation', 'falling' );
		$icon_key      = get_option( 'seasonal_popup_icon', 'star' );
		$icon_data     = Seasonal_Popup_Icons::get_icon_by_key( $icon_key );
		$icon_count    = absint( get_option( 'seasonal_popup_icon_count', 15 ) );

		// Build inline script with popup configuration.
		$config_script = 'var seasonalPopupConfig = ' . wp_json_encode(
			array(
				'triggerType'  => $trigger_type,
				'delaySeconds' => $delay,
				'animation'    => $animation,
				'icon'         => $icon_data['emoji'],
				'iconCount'    => $icon_count,
				'maxViews'     => $max_views,
				'currentViews' => $current_views,
				'nonce'        => wp_create_nonce( 'seasonal_popup_nonce' ),
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			)
		) . ';';

		wp_add_inline_script( 'seasonal-popup-frontend', $config_script, 'before' );
	}

	/**
	 * Check if popup should be displayed on current page.
	 *
	 * @since 1.0.0
	 *
	 * @return bool True if popup should show, false otherwise.
	 */
	public function should_show_popup() {
		$enabled = get_option( 'seasonal_popup_enabled', 0 );
		if ( ! $enabled ) {
			return false;
		}

		// Check if on specific pages.
		$show_pages = get_option( 'seasonal_popup_show_pages', 'all' );
		
		// Default to 'all' if not set properly.
		if ( empty( $show_pages ) ) {
			$show_pages = 'all';
		}

		if ( 'specific' === $show_pages ) {
			$page_list = get_option( 'seasonal_popup_page_list', '' );
			
			// If page list is empty, don't show (no pages specified).
			if ( empty( $page_list ) ) {
				return false;
			}
			
			// Get current page/post ID (works outside the loop).
			$current_id = 0;
			if ( is_singular() ) {
				$current_id = get_queried_object_id();
			}
			
			// Parse page list.
			$page_ids = array_map( 'absint', array_filter( array_map( 'trim', explode( ',', $page_list ) ) ) );
			
			// If current page not in list, don't show.
			if ( ! in_array( $current_id, $page_ids, true ) ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Generate a unique visitor hash based on IP and user agent.
	 *
	 * @since 1.0.0
	 *
	 * @return string SHA256 hash of visitor identifier.
	 */
	public function get_visitor_hash() {
		// Get visitor IP address with proper fallback chain.
		$ip = '';
		if ( isset( $_SERVER['HTTP_CLIENT_IP'] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CLIENT_IP'] ) );
		} elseif ( isset( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) );
		} elseif ( isset( $_SERVER['REMOTE_ADDR'] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
		}

		// Get user agent.
		$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) 
			? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) 
			: '';

		// Create hash from IP and user agent.
		return hash( 'sha256', $ip . $user_agent );
	}

	/**
	 * Render popup HTML on frontend.
	 *
	 * @since 1.0.0
	 */
	public function render_popup() {
		// Check max views FIRST before anything else.
		$visitor_hash  = $this->get_visitor_hash();
		$current_views = Seasonal_Popup_Database::get_visitor_views( $visitor_hash, 1 );
		$max_views     = absint( get_option( 'seasonal_popup_max_views', 1 ) );

		// If visitor exceeded max views, don't render anything.
		if ( $current_views >= $max_views ) {
			return;
		}

		if ( ! $this->should_show_popup() ) {
			return;
		}

		// Get all popup settings.
		$icon_key     = get_option( 'seasonal_popup_icon', 'star' );
		$icon_data    = Seasonal_Popup_Icons::get_icon_by_key( $icon_key );
		$animation    = get_option( 'seasonal_popup_animation', 'falling' );
		$icon_count   = absint( get_option( 'seasonal_popup_icon_count', 15 ) );
		$headline     = get_option( 'seasonal_popup_headline', __( 'Welcome!', 'seasonal-popup' ) );
		$text         = get_option( 'seasonal_popup_text', __( 'Check out our latest offer', 'seasonal-popup' ) );
		$image_url    = get_option( 'seasonal_popup_image_url', '' );
		$button_text  = get_option( 'seasonal_popup_button_text', '' );
		$button_url   = get_option( 'seasonal_popup_button_url', '' );
		$show_email   = get_option( 'seasonal_popup_show_email_field', 0 );
		$trigger_type = get_option( 'seasonal_popup_trigger_type', 'page_load' );
		$delay        = absint( get_option( 'seasonal_popup_delay_seconds', 3 ) );
		$bg_color     = get_option( 'seasonal_popup_bg_color', '#ffffff' );
		$text_color   = get_option( 'seasonal_popup_text_color', '#000000' );
		$button_color = get_option( 'seasonal_popup_button_color', '#0073aa' );

		// Allow links in text content with proper HTML.
		// This allowlist matches the admin sanitize_popup_text() method.
		$allowed_html = array(
			'a'      => array(
				'href'   => true,
				'title'  => true,
				'target' => true,
				'rel'    => true,
				'class'  => true,
			),
			'br'     => array(),
			'em'     => array(),
			'strong' => array(),
			'b'      => array(),
			'i'      => array(),
			'p'      => array(
				'class' => true,
				'style' => true,
			),
			'span'   => array(
				'class' => true,
				'style' => true,
			),
			'ul'     => array(
				'class' => true,
			),
			'ol'     => array(
				'class' => true,
			),
			'li'     => array(
				'class' => true,
			),
		);

		// Output popup HTML.
		?>
		<!-- Full-page falling animation container (for all animations) -->
		<div id="seasonal-popup-full-animation" class="seasonal-popup-full-animation" data-animation="<?php echo esc_attr( $animation ); ?>"></div>

		<!-- Popup overlay and content -->
		<div id="seasonal-popup-overlay" class="seasonal-popup-overlay" style="display: none;">
			<div class="seasonal-popup-container" style="background-color: <?php echo esc_attr( $bg_color ); ?>; color: <?php echo esc_attr( $text_color ); ?>">

				<!-- Close Button -->
				<button type="button" class="seasonal-popup-close" onclick="seasonalPopupClose()" aria-label="<?php esc_attr_e( 'Close popup', 'seasonal-popup' ); ?>">&times;</button>

				<!-- Content -->
				<?php if ( $image_url ) : ?>
					<div class="seasonal-popup-image">
						<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php esc_attr_e( 'Popup background', 'seasonal-popup' ); ?>" />
					</div>
				<?php endif; ?>

				<h2 class="seasonal-popup-headline"><?php echo esc_html( $headline ); ?></h2>

				<div class="seasonal-popup-text"><?php echo wp_kses( $text, $allowed_html ); ?></div>

				<?php if ( $show_email ) : ?>
					<div class="seasonal-popup-email-field">
						<input
							type="email"
							id="seasonal-popup-email"
							placeholder="<?php esc_attr_e( 'Enter your email...', 'seasonal-popup' ); ?>"
							class="seasonal-popup-input"
						/>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $button_text ) && ! empty( $button_url ) ) : ?>
					<div class="seasonal-popup-button-container">
						<a href="<?php echo esc_url( $button_url ); ?>" 
						   class="seasonal-popup-button"
						   style="background-color: <?php echo esc_attr( $button_color ); ?>;">
							<?php echo esc_html( $button_text ); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
