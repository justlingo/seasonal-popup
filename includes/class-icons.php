<?php
/**
 * Icon definitions and animation types for Seasonal Popup.
 *
 * @package SeasonalPopup
 * @since   1.0.0
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'Direct access to this file is not allowed.' );
}

/**
 * Class Seasonal_Popup_Icons
 * Manages seasonal icons and animation definitions.
 *
 * @since 1.0.0
 */
class Seasonal_Popup_Icons {

	/**
	 * Get all available seasonal icons.
	 *
	 * @since 1.0.0
	 *
	 * @return array Array of icon definitions with name, emoji, and category.
	 */
	public static function get_all_icons() {
		return apply_filters(
			'seasonal_popup_icons',
			array(
				// Winter.
				'snow'            => array(
					'name'     => __( 'Snowflake', 'seasonal-popup' ),
					'emoji'    => '❄️',
					'category' => 'winter',
				),
				'snowflake2'      => array(
					'name'     => __( 'Snowflake Variant', 'seasonal-popup' ),
					'emoji'    => '❅',
					'category' => 'winter',
				),
				'snowman'         => array(
					'name'     => __( 'Snowman', 'seasonal-popup' ),
					'emoji'    => '⛄',
					'category' => 'winter',
				),
				'christmas_tree'  => array(
					'name'     => __( 'Christmas Tree', 'seasonal-popup' ),
					'emoji'    => '🎄',
					'category' => 'winter',
				),
				'santa'           => array(
					'name'     => __( 'Santa', 'seasonal-popup' ),
					'emoji'    => '🎅',
					'category' => 'winter',
				),
				'gift'            => array(
					'name'     => __( 'Gift', 'seasonal-popup' ),
					'emoji'    => '🎁',
					'category' => 'winter',
				),
				'candy_cane'      => array(
					'name'     => __( 'Candy Cane', 'seasonal-popup' ),
					'emoji'    => '🍭',
					'category' => 'winter',
				),

				// Spring.
				'flower'          => array(
					'name'     => __( 'Flower', 'seasonal-popup' ),
					'emoji'    => '🌸',
					'category' => 'spring',
				),
				'cherry_blossom'  => array(
					'name'     => __( 'Cherry Blossom', 'seasonal-popup' ),
					'emoji'    => '🌺',
					'category' => 'spring',
				),
				'tulip'           => array(
					'name'     => __( 'Tulip', 'seasonal-popup' ),
					'emoji'    => '🌷',
					'category' => 'spring',
				),
				'bee'             => array(
					'name'     => __( 'Bee', 'seasonal-popup' ),
					'emoji'    => '🐝',
					'category' => 'spring',
				),
				'butterfly'       => array(
					'name'     => __( 'Butterfly', 'seasonal-popup' ),
					'emoji'    => '🦋',
					'category' => 'spring',
				),
				'rainbow'         => array(
					'name'     => __( 'Rainbow', 'seasonal-popup' ),
					'emoji'    => '🌈',
					'category' => 'spring',
				),
				'egg'             => array(
					'name'     => __( 'Easter Egg', 'seasonal-popup' ),
					'emoji'    => '🥚',
					'category' => 'spring',
				),

				// Summer.
				'sun'             => array(
					'name'     => __( 'Sun', 'seasonal-popup' ),
					'emoji'    => '☀️',
					'category' => 'summer',
				),
				'ice_cream'       => array(
					'name'     => __( 'Ice Cream', 'seasonal-popup' ),
					'emoji'    => '🍦',
					'category' => 'summer',
				),
				'watermelon'      => array(
					'name'     => __( 'Watermelon', 'seasonal-popup' ),
					'emoji'    => '🍉',
					'category' => 'summer',
				),
				'surfboard'       => array(
					'name'     => __( 'Surfboard', 'seasonal-popup' ),
					'emoji'    => '🏄',
					'category' => 'summer',
				),
				'beach_ball'      => array(
					'name'     => __( 'Beach Ball', 'seasonal-popup' ),
					'emoji'    => '🏐',
					'category' => 'summer',
				),
				'fireworks'       => array(
					'name'     => __( 'Fireworks', 'seasonal-popup' ),
					'emoji'    => '🎆',
					'category' => 'summer',
				),
				'confetti'        => array(
					'name'     => __( 'Confetti Ball', 'seasonal-popup' ),
					'emoji'    => '🎊',
					'category' => 'summer',
				),

				// Fall/Autumn.
				'fall_leaf'       => array(
					'name'     => __( 'Fall Leaf', 'seasonal-popup' ),
					'emoji'    => '🍂',
					'category' => 'autumn',
				),
				'pumpkin'         => array(
					'name'     => __( 'Pumpkin', 'seasonal-popup' ),
					'emoji'    => '🎃',
					'category' => 'autumn',
				),
				'ghost'           => array(
					'name'     => __( 'Ghost', 'seasonal-popup' ),
					'emoji'    => '👻',
					'category' => 'autumn',
				),
				'candy'           => array(
					'name'     => __( 'Candy', 'seasonal-popup' ),
					'emoji'    => '🍬',
					'category' => 'autumn',
				),
				'apple'           => array(
					'name'     => __( 'Apple', 'seasonal-popup' ),
					'emoji'    => '🍎',
					'category' => 'autumn',
				),

				// General/Valentine's.
				'heart'           => array(
					'name'     => __( 'Heart', 'seasonal-popup' ),
					'emoji'    => '❤️',
					'category' => 'general',
				),
				'heart_pink'      => array(
					'name'     => __( 'Pink Heart', 'seasonal-popup' ),
					'emoji'    => '💗',
					'category' => 'general',
				),
				'star'            => array(
					'name'     => __( 'Star', 'seasonal-popup' ),
					'emoji'    => '⭐',
					'category' => 'general',
				),
				'sparkles'        => array(
					'name'     => __( 'Sparkles', 'seasonal-popup' ),
					'emoji'    => '✨',
					'category' => 'general',
				),
			)
		);
	}

	/**
	 * Get a single icon by key.
	 *
	 * @since 1.0.0
	 *
	 * @param string $key The icon key.
	 *
	 * @return array Icon definition array.
	 */
	public static function get_icon_by_key( $key ) {
		$icons = self::get_all_icons();
		$key   = sanitize_key( $key );

		return isset( $icons[ $key ] ) ? $icons[ $key ] : $icons['star'];
	}

	/**
	 * Get all available animations.
	 *
	 * @since 1.0.0
	 *
	 * @return array Array of animation definitions.
	 */
	public static function get_animations() {
		return apply_filters(
			'seasonal_popup_animations',
			array(
				'falling'     => array(
					'name'        => __( 'Falling', 'seasonal-popup' ),
					'description' => __( 'Icons fall from top with wobble', 'seasonal-popup' ),
				),
				'fade_in'     => array(
					'name'        => __( 'Fade In', 'seasonal-popup' ),
					'description' => __( 'Smooth fade in effect', 'seasonal-popup' ),
				),
				'slide_left'  => array(
					'name'        => __( 'Slide from Left', 'seasonal-popup' ),
					'description' => __( 'Slides in from left side', 'seasonal-popup' ),
				),
				'slide_right' => array(
					'name'        => __( 'Slide from Right', 'seasonal-popup' ),
					'description' => __( 'Slides in from right side', 'seasonal-popup' ),
				),
				'scale_up'    => array(
					'name'        => __( 'Scale Up', 'seasonal-popup' ),
					'description' => __( 'Grows from small to large', 'seasonal-popup' ),
				),
			)
		);
	}
}
