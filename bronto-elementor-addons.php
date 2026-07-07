<?php
/**
 * Plugin Name: Bronto Elementor Addons
 * Description: Elementor addon widgets for Bronto websites.
 * Version: 1.0.0
 * Author: Bronto
 * Text Domain: bronto-elementor-addons
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BRONTO_ELEMENTOR_ADDONS_VERSION', '1.0.0' );
define( 'BRONTO_ELEMENTOR_ADDONS_FILE', __FILE__ );
define( 'BRONTO_ELEMENTOR_ADDONS_PATH', plugin_dir_path( __FILE__ ) );
define( 'BRONTO_ELEMENTOR_ADDONS_URL', plugin_dir_url( __FILE__ ) );

require_once BRONTO_ELEMENTOR_ADDONS_PATH . 'includes/class-plugin.php';
require_once BRONTO_ELEMENTOR_ADDONS_PATH . 'includes/class-settings.php';
require_once BRONTO_ELEMENTOR_ADDONS_PATH . 'includes/class-assets.php';
require_once BRONTO_ELEMENTOR_ADDONS_PATH . 'includes/class-elementor-integration.php';
require_once BRONTO_ELEMENTOR_ADDONS_PATH . 'includes/class-widget-manager.php';

Bronto_Elementor_Addons\Plugin::instance();
