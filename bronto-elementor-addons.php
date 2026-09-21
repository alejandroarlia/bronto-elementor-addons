<?php
/**
 * Plugin Name: Bronto Elementor Addons
 * Plugin URI: https://bronto.ar/
 * Description: Elementor addon widgets for Bronto websites.
 * Version: 1.0.1
 * Author: bronto.ar
 * Author URI: https://bronto.ar/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: bronto-elementor-addons
 * Requires at least: 6.5
 * Requires PHP: 8.0
 * Requires Plugins: elementor
 *
 * @package Bronto_Elementor_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BRONTO_ELEMENTOR_ADDONS_VERSION', '1.0.1' );
define( 'BRONTO_ELEMENTOR_ADDONS_MINIMUM_ELEMENTOR_VERSION', '3.20.0' );
define( 'BRONTO_ELEMENTOR_ADDONS_FILE', __FILE__ );
define( 'BRONTO_ELEMENTOR_ADDONS_PATH', plugin_dir_path( __FILE__ ) );
define( 'BRONTO_ELEMENTOR_ADDONS_URL', plugin_dir_url( __FILE__ ) );

require_once BRONTO_ELEMENTOR_ADDONS_PATH . 'includes/class-plugin.php';
require_once BRONTO_ELEMENTOR_ADDONS_PATH . 'includes/class-settings.php';
require_once BRONTO_ELEMENTOR_ADDONS_PATH . 'includes/class-assets.php';
require_once BRONTO_ELEMENTOR_ADDONS_PATH . 'includes/class-elementor-integration.php';
require_once BRONTO_ELEMENTOR_ADDONS_PATH . 'includes/class-widget-manager.php';

Bronto_Elementor_Addons\Plugin::instance();
