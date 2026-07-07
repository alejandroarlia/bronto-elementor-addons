<?php
namespace Bronto_Elementor_Addons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Widget_Manager {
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
	}
}
