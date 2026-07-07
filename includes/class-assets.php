<?php
namespace Bronto_Elementor_Addons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Assets {
	const ANIMATED_BRANDS_GRID_STYLE  = 'bronto-animated-brands-grid';
	const ANIMATED_BRANDS_GRID_SCRIPT = 'bronto-animated-brands-grid';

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
	}
}
