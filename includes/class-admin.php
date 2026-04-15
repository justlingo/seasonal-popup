<?php
/**
 * Admin settings page for Seasonal Popup plugin.
 *
 * @package SeasonalPopup
 * @since   1.0.0
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'Direct access to this file is not allowed.' );
}

/**
 * Class Seasonal_Popup_Admin
 * Handles admin settings page and option registration.
 *
 * @since 1.0.0
 */
class Seasonal_Popup_Admin {

	/**
	 * Constructor to set up hooks.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
		// Note: Settings link is added in main plugin file to avoid duplication.
	}

	/**
	 * Add admin menu page.
	 *
	 * @since 1.0.0
	 */
	public function add_admin_menu() {
		add_menu_page(
			__( 'Seasonal Popup', 'seasonal-popup' ),
			__( 'Seasonal Popup', 'seasonal-popup' ),
			'manage_options',
			'seasonal-popup',
			array( $this, 'render_settings_page' ),
			'dashicons-admin-customizer',
			100
		);
	}

	/**
	 * Register plugin settings with proper sanitization.
	 *
	 * @since 1.0.0
	 */
	public function register_settings() {
		// General settings.
		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_enabled',
			array(
				'type'              => 'boolean',
				'sanitize_callback' => array( $this, 'sanitize_checkbox' ),
				'default'           => 0,
			)
		);

		// Content settings.
		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_headline',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => __( 'Welcome!', 'seasonal-popup' ),
			)
		);

		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_text',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, 'sanitize_popup_text' ),
				'default'           => __( 'Check out our latest offer', 'seasonal-popup' ),
			)
		);

		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_image_url',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'esc_url_raw',
				'default'           => '',
			)
		);

		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_button_text',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => __( 'Learn More', 'seasonal-popup' ),
			)
		);

		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_button_url',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'esc_url_raw',
				'default'           => '',
			)
		);

		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_show_email_field',
			array(
				'type'              => 'boolean',
				'sanitize_callback' => array( $this, 'sanitize_checkbox' ),
				'default'           => 0,
			)
		);

		// Appearance settings.
		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_icon',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_key',
				'default'           => 'star',
			)
		);

		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_animation',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_key',
				'default'           => 'falling',
			)
		);

		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_bg_color',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_hex_color',
				'default'           => '#ffffff',
			)
		);

		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_text_color',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_hex_color',
				'default'           => '#000000',
			)
		);

		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_button_color',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_hex_color',
				'default'           => '#0073aa',
			)
		);

		// Animation settings.
		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_icon_count',
			array(
				'type'              => 'integer',
				'sanitize_callback' => array( $this, 'sanitize_icon_count' ),
				'default'           => 15,
			)
		);

		// Trigger settings.
		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_trigger_type',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, 'sanitize_trigger_type' ),
				'default'           => 'page_load',
			)
		);

		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_delay_seconds',
			array(
				'type'              => 'integer',
				'sanitize_callback' => 'absint',
				'default'           => 3,
			)
		);

		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_max_views',
			array(
				'type'              => 'integer',
				'sanitize_callback' => array( $this, 'sanitize_max_views' ),
				'default'           => 1,
			)
		);

		// Display settings.
		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_show_pages',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, 'sanitize_show_pages' ),
				'default'           => 'all',
			)
		);

		register_setting(
			'seasonal_popup_settings',
			'seasonal_popup_page_list',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, 'sanitize_page_list' ),
				'default'           => '',
			)
		);
	}

	/**
	 * Sanitize checkbox value.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed $value The checkbox value.
	 *
	 * @return int 0 or 1.
	 */
	public function sanitize_checkbox( $value ) {
		return $value ? 1 : 0;
	}

	/**
	 * Sanitize icon count value.
	 *
	 * @since 1.0.0
	 *
	 * @param int $value The icon count value.
	 *
	 * @return int Validated icon count (10-50).
	 */
	public function sanitize_icon_count( $value ) {
		$value = absint( $value );
		if ( $value < 10 ) {
			$value = 10;
		} elseif ( $value > 50 ) {
			$value = 50;
		}
		return $value;
	}

	/**
	 * Sanitize trigger type.
	 *
	 * @since 1.0.0
	 *
	 * @param string $value The trigger type.
	 *
	 * @return string Validated trigger type.
	 */
	public function sanitize_trigger_type( $value ) {
		$valid_types = array( 'page_load', 'exit_intent', 'after_delay' );
		return in_array( $value, $valid_types, true ) ? $value : 'page_load';
	}

	/**
	 * Sanitize max views value.
	 *
	 * @since 1.0.0
	 *
	 * @param int $value The max views value.
	 *
	 * @return int Validated max views (minimum 1).
	 */
	public function sanitize_max_views( $value ) {
		$value = absint( $value );
		return $value > 0 ? $value : 1;
	}

	/**
	 * Sanitize show pages setting.
	 *
	 * @since 1.0.0
	 *
	 * @param string $value The show pages value.
	 *
	 * @return string Validated value.
	 */
	public function sanitize_show_pages( $value ) {
		$valid_values = array( 'all', 'specific' );
		return in_array( $value, $valid_values, true ) ? $value : 'all';
	}

	/**
	 * Sanitize page list.
	 *
	 * @since 1.0.0
	 *
	 * @param string $value The page list value.
	 *
	 * @return string Sanitized page list.
	 */
	public function sanitize_page_list( $value ) {
		$pages = explode( ',', $value );
		$pages = array_map( 'absint', $pages );
		$pages = array_filter( $pages );
		return implode( ',', $pages );
	}

	/**
	 * Sanitize popup text content while preserving allowed HTML.
	 *
	 * Uses an explicit allowlist that matches the frontend output to ensure
	 * links with href attributes and basic formatting are preserved.
	 *
	 * @since 1.0.1
	 *
	 * @param string $value The popup text value.
	 *
	 * @return string Sanitized popup text with allowed HTML preserved.
	 */
	public function sanitize_popup_text( $value ) {
		// Define explicit allowed HTML - matches frontend render_popup() output.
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

		// Apply kses with explicit allowlist.
		return wp_kses( $value, $allowed_html );
	}

	/**
	 * Enqueue admin scripts and styles.
	 *
	 * @since 1.0.0
	 *
	 * @param string $hook The current admin page hook.
	 */
	public function enqueue_admin_scripts( $hook ) {
		if ( 'toplevel_page_seasonal-popup' !== $hook ) {
			return;
		}

		wp_enqueue_media();

		wp_enqueue_script(
			'seasonal-popup-admin',
			SEASONAL_POPUP_PLUGIN_URL . 'assets/admin.js',
			array( 'jquery' ),
			SEASONAL_POPUP_VERSION,
			true
		);

		// Add inline script for page list toggle functionality.
		$inline_script = "
			jQuery(document).ready(function($) {
				$('#seasonal_popup_show_pages').on('change', function() {
					if ($(this).val() === 'specific') {
						$('#page-list-row').show();
					} else {
						$('#page-list-row').hide();
					}
				});
			});
		";
		wp_add_inline_script( 'seasonal-popup-admin', $inline_script );
	}

	/**
	 * Render the admin settings page.
	 *
	 * @since 1.0.0
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'seasonal-popup' ) );
		}

		$icons      = Seasonal_Popup_Icons::get_all_icons();
		$animations = Seasonal_Popup_Icons::get_animations();

		// Get all options with defaults.
		$enabled      = get_option( 'seasonal_popup_enabled', 0 );
		$icon         = get_option( 'seasonal_popup_icon', 'star' );
		$animation    = get_option( 'seasonal_popup_animation', 'falling' );
		$icon_count   = get_option( 'seasonal_popup_icon_count', 15 );
		$headline     = get_option( 'seasonal_popup_headline', __( 'Welcome!', 'seasonal-popup' ) );
		$text         = get_option( 'seasonal_popup_text', __( 'Check out our latest offer', 'seasonal-popup' ) );
		$image_url    = get_option( 'seasonal_popup_image_url', '' );
		$button_text  = get_option( 'seasonal_popup_button_text', '' );
		$button_url   = get_option( 'seasonal_popup_button_url', '' );
		$show_email   = get_option( 'seasonal_popup_show_email_field', 0 );
		$trigger_type = get_option( 'seasonal_popup_trigger_type', 'page_load' );
		$delay        = get_option( 'seasonal_popup_delay_seconds', 3 );
		$max_views    = get_option( 'seasonal_popup_max_views', 1 );
		$show_pages   = get_option( 'seasonal_popup_show_pages', 'all' );
		$page_list    = get_option( 'seasonal_popup_page_list', '' );
		$bg_color     = get_option( 'seasonal_popup_bg_color', '#ffffff' );
		$text_color   = get_option( 'seasonal_popup_text_color', '#000000' );
		$button_color = get_option( 'seasonal_popup_button_color', '#0073aa' );
		?>

		<div class="wrap">
			<h1><?php esc_html_e( 'Seasonal Popup Settings', 'seasonal-popup' ); ?></h1>

			<form method="post" action="options.php">
				<?php settings_fields( 'seasonal_popup_settings' ); ?>

				<!-- Enable/Disable -->
				<h2><?php esc_html_e( 'Enable / Disable', 'seasonal-popup' ); ?></h2>
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="seasonal_popup_enabled">
								<?php esc_html_e( 'Enable Popup', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<!-- Hidden field ensures unchecked state sends 0 -->
							<input type="hidden" name="seasonal_popup_enabled" value="0" />
							<input
								type="checkbox"
								id="seasonal_popup_enabled"
								name="seasonal_popup_enabled"
								value="1"
								<?php checked( $enabled, 1 ); ?>
							/>
							<p class="description">
								<?php esc_html_e( 'Check to enable the seasonal popup on your site', 'seasonal-popup' ); ?>
							</p>
						</td>
					</tr>
				</table>

				<!-- Content Settings -->
				<h2><?php esc_html_e( 'Popup Content', 'seasonal-popup' ); ?></h2>
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="seasonal_popup_headline">
								<?php esc_html_e( 'Headline', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<input
								type="text"
								id="seasonal_popup_headline"
								name="seasonal_popup_headline"
								value="<?php echo esc_attr( $headline ); ?>"
								class="regular-text"
							/>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="seasonal_popup_text">
								<?php esc_html_e( 'Text', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<textarea
								id="seasonal_popup_text"
								name="seasonal_popup_text"
								class="large-text"
								rows="4"
							><?php echo esc_textarea( $text ); ?></textarea>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="seasonal_popup_image_url">
								<?php esc_html_e( 'Background Image URL', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<input
								type="text"
								id="seasonal_popup_image_url"
								name="seasonal_popup_image_url"
								value="<?php echo esc_attr( $image_url ); ?>"
								class="regular-text"
							/>
							<button type="button" class="button" id="upload-image-btn">
								<?php esc_html_e( 'Upload Image', 'seasonal-popup' ); ?>
							</button>
							<?php if ( $image_url ) : ?>
								<div style="margin-top: 10px;">
									<img src="<?php echo esc_url( $image_url ); ?>" style="max-width: 200px; height: auto;" alt="" />
								</div>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="seasonal_popup_button_text">
								<?php esc_html_e( 'Button Text', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<input
								type="text"
								id="seasonal_popup_button_text"
								name="seasonal_popup_button_text"
								value="<?php echo esc_attr( $button_text ); ?>"
								class="regular-text"
							/>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="seasonal_popup_button_url">
								<?php esc_html_e( 'Button URL', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<input
								type="url"
								id="seasonal_popup_button_url"
								name="seasonal_popup_button_url"
								value="<?php echo esc_attr( $button_url ); ?>"
								class="regular-text"
							/>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="seasonal_popup_show_email_field">
								<?php esc_html_e( 'Show Email Field', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<!-- Hidden field ensures unchecked state sends 0 -->
							<input type="hidden" name="seasonal_popup_show_email_field" value="0" />
							<input
								type="checkbox"
								id="seasonal_popup_show_email_field"
								name="seasonal_popup_show_email_field"
								value="1"
								<?php checked( $show_email, 1 ); ?>
							/>
							<p class="description">
								<?php esc_html_e( 'Add an email input field to the popup', 'seasonal-popup' ); ?>
							</p>
						</td>
					</tr>
				</table>

				<!-- Appearance & Animation -->
				<h2><?php esc_html_e( 'Appearance & Animation', 'seasonal-popup' ); ?></h2>
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="seasonal_popup_icon">
								<?php esc_html_e( 'Seasonal Icon', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<select id="seasonal_popup_icon" name="seasonal_popup_icon">
								<?php foreach ( $icons as $key => $icon_data ) : ?>
									<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $icon, $key ); ?>>
										<?php
										echo esc_html(
											$icon_data['emoji'] . ' - ' . $icon_data['name'] . ' (' . $icon_data['category'] . ')'
										);
										?>
									</option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="seasonal_popup_animation">
								<?php esc_html_e( 'Animation', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<select id="seasonal_popup_animation" name="seasonal_popup_animation">
								<?php foreach ( $animations as $key => $anim ) : ?>
									<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $animation, $key ); ?>>
										<?php echo esc_html( $anim['name'] . ' - ' . $anim['description'] ); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="seasonal_popup_icon_count">
								<?php esc_html_e( 'Number of Animated Icons', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<input
								type="number"
								id="seasonal_popup_icon_count"
								name="seasonal_popup_icon_count"
								value="<?php echo esc_attr( $icon_count ); ?>"
								min="10"
								max="50"
								class="small-text"
							/>
							<p class="description">
								<?php esc_html_e( 'Number of icons visible at any given time (10-50). Higher = more animated icons continuously falling/sliding.', 'seasonal-popup' ); ?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="seasonal_popup_bg_color">
								<?php esc_html_e( 'Background Color', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<input
								type="color"
								id="seasonal_popup_bg_color"
								name="seasonal_popup_bg_color"
								value="<?php echo esc_attr( $bg_color ); ?>"
							/>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="seasonal_popup_text_color">
								<?php esc_html_e( 'Text Color', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<input
								type="color"
								id="seasonal_popup_text_color"
								name="seasonal_popup_text_color"
								value="<?php echo esc_attr( $text_color ); ?>"
							/>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="seasonal_popup_button_color">
								<?php esc_html_e( 'Button Color', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<input
								type="color"
								id="seasonal_popup_button_color"
								name="seasonal_popup_button_color"
								value="<?php echo esc_attr( $button_color ); ?>"
							/>
						</td>
					</tr>
				</table>

				<!-- Trigger Settings -->
				<h2><?php esc_html_e( 'Trigger Settings', 'seasonal-popup' ); ?></h2>
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="seasonal_popup_trigger_type">
								<?php esc_html_e( 'Trigger Type', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<select id="seasonal_popup_trigger_type" name="seasonal_popup_trigger_type">
								<option value="page_load" <?php selected( $trigger_type, 'page_load' ); ?>>
									<?php esc_html_e( 'Page Load', 'seasonal-popup' ); ?>
								</option>
								<option value="exit_intent" <?php selected( $trigger_type, 'exit_intent' ); ?>>
									<?php esc_html_e( 'Exit Intent', 'seasonal-popup' ); ?>
								</option>
								<option value="after_delay" <?php selected( $trigger_type, 'after_delay' ); ?>>
									<?php esc_html_e( 'After Delay', 'seasonal-popup' ); ?>
								</option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="seasonal_popup_delay_seconds">
								<?php esc_html_e( 'Delay (seconds)', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<input
								type="number"
								id="seasonal_popup_delay_seconds"
								name="seasonal_popup_delay_seconds"
								value="<?php echo esc_attr( $delay ); ?>"
								min="0"
								class="small-text"
							/>
							<p class="description">
								<?php esc_html_e( 'Only used if trigger type is "After Delay"', 'seasonal-popup' ); ?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="seasonal_popup_max_views">
								<?php esc_html_e( 'Max Views Per Visitor', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<input
								type="number"
								id="seasonal_popup_max_views"
								name="seasonal_popup_max_views"
								value="<?php echo esc_attr( $max_views ); ?>"
								min="1"
								class="small-text"
							/>
							<p class="description">
								<?php esc_html_e( 'How many times the popup shows to one visitor', 'seasonal-popup' ); ?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="seasonal_popup_show_pages">
								<?php esc_html_e( 'Show On', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<select id="seasonal_popup_show_pages" name="seasonal_popup_show_pages">
								<option value="all" <?php selected( $show_pages, 'all' ); ?>>
									<?php esc_html_e( 'All Pages', 'seasonal-popup' ); ?>
								</option>
								<option value="specific" <?php selected( $show_pages, 'specific' ); ?>>
									<?php esc_html_e( 'Specific Pages', 'seasonal-popup' ); ?>
								</option>
							</select>
						</td>
					</tr>
					<tr id="page-list-row" style="display: <?php echo 'specific' === $show_pages ? 'table-row' : 'none'; ?>;">
						<th scope="row">
							<label for="seasonal_popup_page_list">
								<?php esc_html_e( 'Page IDs (comma-separated)', 'seasonal-popup' ); ?>
							</label>
						</th>
						<td>
							<input
								type="text"
								id="seasonal_popup_page_list"
								name="seasonal_popup_page_list"
								value="<?php echo esc_attr( $page_list ); ?>"
								class="regular-text"
							/>
							<p class="description">
								<?php esc_html_e( 'Enter page IDs separated by commas (e.g., 1,5,23)', 'seasonal-popup' ); ?>
							</p>
						</td>
					</tr>
				</table>

				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
