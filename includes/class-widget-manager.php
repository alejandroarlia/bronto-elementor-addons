<?php
/**
 * Registers enabled widgets.
 *
 * @package Bronto_Elementor_Addons
 */

namespace Bronto_Elementor_Addons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers widgets allowed by the current settings.
 */
class Widget_Manager {
	const CATEGORY_SLUG  = 'bronto-ar-widgets';
	const CATEGORY_TITLE = 'Bronto.ar Widgets';

	/**
	 * Settings instance.
	 *
	 * @var Settings
	 */
	private $settings;

	/**
	 * Constructor.
	 *
	 * @param Settings $settings Settings helper.
	 */
	public function __construct( Settings $settings ) {
		$this->settings = $settings;
	}

	/**
	 * Register enabled widgets.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 * @return void
	 */
	public function register_widgets( $widgets_manager ) {
		if ( $this->settings->is_widget_enabled( 'animated_brands_grid_enabled' ) ) {
			require_once BRONTO_ELEMENTOR_ADDONS_PATH . 'widgets/class-animated-brands-grid-widget.php';
			$widgets_manager->register( new Animated_Brands_Grid_Widget() );
		}

		if ( $this->settings->is_widget_enabled( 'text_strip_marquee_enabled' ) ) {
			require_once BRONTO_ELEMENTOR_ADDONS_PATH . 'widgets/class-text-strip-marquee-widget.php';
			$widgets_manager->register( new Text_Strip_Marquee_Widget() );
		}

		if ( $this->settings->is_widget_enabled( 'linear_image_carousel_enabled' ) ) {
			require_once BRONTO_ELEMENTOR_ADDONS_PATH . 'widgets/class-linear-image-carousel-widget.php';
			$widgets_manager->register( new Linear_Image_Carousel_Widget() );
		}
	}
}
