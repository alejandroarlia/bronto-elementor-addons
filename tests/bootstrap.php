<?php
/**
 * Bootstrap for isolated unit tests.
 *
 * These tests use deterministic WordPress function stubs and do not load
 * WordPress, Elementor, or a database.
 */

define( 'ABSPATH', __DIR__ . '/' );

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

$GLOBALS['bronto_elementor_addons_test_options'] = array();
$GLOBALS['bronto_elementor_addons_test_actions'] = array();
$GLOBALS['bronto_elementor_addons_test_capabilities'] = array(
	'activate_plugins' => true,
);
$GLOBALS['bronto_elementor_addons_test_did_actions'] = array();

function add_action( $hook_name ) {
	$GLOBALS['bronto_elementor_addons_test_actions'][] = $hook_name;
}

function current_user_can( $capability ) {
	return ! empty( $GLOBALS['bronto_elementor_addons_test_capabilities'][ $capability ] );
}

function did_action( $hook_name ) {
	return empty( $GLOBALS['bronto_elementor_addons_test_did_actions'][ $hook_name ] )
		? 0
		: $GLOBALS['bronto_elementor_addons_test_did_actions'][ $hook_name ];
}

function esc_html( $text ) {
	return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}

function esc_html__( $text ) {
	return esc_html( $text );
}

function plugin_dir_path( $file ) {
	return dirname( $file ) . '/';
}

function plugin_dir_url() {
	return '';
}

function get_option( $option, $default = false ) {
	return isset( $GLOBALS['bronto_elementor_addons_test_options'][ $option ] )
		? $GLOBALS['bronto_elementor_addons_test_options'][ $option ]
		: $default;
}

function wp_parse_args( $args, $defaults = array() ) {
	return array_merge( $defaults, $args );
}

require_once dirname( __DIR__ ) . '/bronto-elementor-addons.php';
