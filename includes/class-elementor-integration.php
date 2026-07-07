<?php
namespace Bronto_Elementor_Addons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Elementor_Integration {
	/**
	 * Settings instance.
	 *
	 * @var Settings
	 */
	private $settings;

	/**
	 * Widget manager instance.
	 *
	 * @var Widget_Manager|null
	 */
	private $widget_manager = null;

	/**
	 * Constructor.
	 *
	 * @param Settings $settings Settings helper.
	 */
	public function __construct( Settings $settings ) {
		$this->settings = $settings;

		add_action( 'admin_notices', array( $this, 'maybe_render_elementor_notice' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
	}

	/**
	 * Show an admin notice if Elementor is unavailable.
	 *
	 * @return void
	 */
	public function maybe_render_elementor_notice() {
		if ( $this->is_elementor_active() ) {
			return;
		}

		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		echo '<div class="notice notice-warning"><p>';
		echo esc_html__( 'Bronto Elementor Addons requires Elementor to be installed and active before its widgets can be used.', 'bronto-elementor-addons' );
		echo '</p></div>';
	}

	/**
	 * Register Elementor widgets when Elementor is available.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 * @return void
	 */
	public function register_widgets( $widgets_manager ) {
		if ( ! $this->is_elementor_active() ) {
			return;
		}

		if ( null === $this->widget_manager ) {
			$this->widget_manager = new Widget_Manager( $this->settings );
		}

		$this->widget_manager->register_widgets( $widgets_manager );
	}

	/**
	 * Check whether Elementor is active.
	 *
	 * @return bool
	 */
	private function is_elementor_active() {
		return did_action( 'elementor/loaded' ) && class_exists( '\\Elementor\\Plugin' );
	}
}
