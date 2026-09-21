<?php
/**
 * Bootstraps the plugin.
 *
 * @package Bronto_Elementor_Addons
 */

namespace Bronto_Elementor_Addons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Coordinates plugin services.
 */
class Plugin {
	/**
	 * Plugin instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Settings instance.
	 *
	 * @var Settings
	 */
	private $settings;

	/**
	 * Assets instance.
	 *
	 * @var Assets
	 */
	private $assets;

	/**
	 * Elementor integration instance.
	 *
	 * @var Elementor_Integration|null
	 */
	private $elementor_integration = null;

	/**
	 * Get the singleton instance.
	 *
	 * @return Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Plugin bootstrap.
	 */
	private function __construct() {
		$this->settings = new Settings();
		$this->assets   = new Assets();

		add_action( 'init', array( $this, 'load_textdomain' ) );
		add_action( 'plugins_loaded', array( $this, 'bootstrap_elementor_integration' ) );
	}

	/**
	 * Load translations.
	 *
	 * @return void
	 */
	public function load_textdomain() {
		load_plugin_textdomain( 'bronto-elementor-addons', false, dirname( plugin_basename( BRONTO_ELEMENTOR_ADDONS_FILE ) ) . '/languages' );
	}

	/**
	 * Bootstrap Elementor-specific integration.
	 *
	 * @return void
	 */
	public function bootstrap_elementor_integration() {
		$this->elementor_integration = new Elementor_Integration( $this->settings );
	}
}
