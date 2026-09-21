<?php
/**
 * Registers widget assets.
 *
 * @package Bronto_Elementor_Addons
 */

namespace Bronto_Elementor_Addons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers widget-owned frontend assets.
 */
class Assets {
	const ANIMATED_BRANDS_GRID_STYLE  = 'bronto-animated-brands-grid';
	const ANIMATED_BRANDS_GRID_SCRIPT = 'bronto-animated-brands-grid';
	const TEXT_STRIP_MARQUEE_STYLE    = 'bronto-text-strip-marquee';
	const LINEAR_IMAGE_CAROUSEL_STYLE = 'bronto-linear-image-carousel';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register_frontend_assets' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'register_frontend_assets' ) );
		add_action( 'elementor/frontend/after_register_styles', array( $this, 'register_frontend_assets' ) );
		add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register_frontend_assets' ) );
	}

	/**
	 * Register widget-owned styles and scripts without enqueuing them globally.
	 *
	 * @return void
	 */
	public function register_frontend_assets() {
		wp_register_style(
			self::ANIMATED_BRANDS_GRID_STYLE,
			BRONTO_ELEMENTOR_ADDONS_URL . 'assets/css/animated-brands-grid.css',
			array(),
			BRONTO_ELEMENTOR_ADDONS_VERSION
		);

		wp_register_script(
			self::ANIMATED_BRANDS_GRID_SCRIPT,
			BRONTO_ELEMENTOR_ADDONS_URL . 'assets/js/animated-brands-grid.js',
			array(),
			BRONTO_ELEMENTOR_ADDONS_VERSION,
			true
		);

		wp_register_style(
			self::TEXT_STRIP_MARQUEE_STYLE,
			BRONTO_ELEMENTOR_ADDONS_URL . 'assets/css/text-strip-marquee.css',
			array(),
			BRONTO_ELEMENTOR_ADDONS_VERSION
		);

		wp_register_style(
			self::LINEAR_IMAGE_CAROUSEL_STYLE,
			BRONTO_ELEMENTOR_ADDONS_URL . 'assets/css/linear-image-carousel.css',
			array(),
			BRONTO_ELEMENTOR_ADDONS_VERSION
		);
	}
}
