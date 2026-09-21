<?php
/**
 * Integrates the plugin with Elementor.
 *
 * @package Bronto_Elementor_Addons
 */

namespace Bronto_Elementor_Addons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers Elementor integration hooks.
 */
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
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_widget_category' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
	}

	/**
	 * Show an admin notice if Elementor is unavailable or unsupported.
	 *
	 * @return void
	 */
	public function maybe_render_elementor_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		if ( ! $this->is_elementor_active() ) {
			echo '<div class="notice notice-warning"><p>';
			echo esc_html__( 'Bronto Elementor Addons requires Elementor to be installed and active before its widgets can be used.', 'bronto-elementor-addons' );
			echo '</p></div>';
			return;
		}

		if ( $this->is_elementor_supported() ) {
			return;
		}

		echo '<div class="notice notice-warning"><p>';
		printf(
			/* translators: %s: minimum supported Elementor version. */
			esc_html__( 'Bronto Elementor Addons requires Elementor %s or later before its widgets can be used. Please update Elementor.', 'bronto-elementor-addons' ),
			esc_html( BRONTO_ELEMENTOR_ADDONS_MINIMUM_ELEMENTOR_VERSION )
		);
		echo '</p></div>';
	}

	/**
	 * Register the custom Elementor widget category.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 * @return void
	 */
	public function register_widget_category( $elements_manager ) {
		if ( ! $this->is_elementor_supported() ) {
			return;
		}

		$elements_manager->add_category(
			Widget_Manager::CATEGORY_SLUG,
			array(
				'title' => esc_html( Widget_Manager::CATEGORY_TITLE ),
				'icon'  => 'fa fa-plug',
			)
		);
	}

	/**
	 * Register Elementor widgets when Elementor is available.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 * @return void
	 */
	public function register_widgets( $widgets_manager ) {
		if ( ! $this->is_elementor_supported() ) {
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

	/**
	 * Check whether the active Elementor version meets the plugin baseline.
	 *
	 * @return bool
	 */
	private function is_elementor_supported() {
		if ( ! $this->is_elementor_active() || ! defined( 'ELEMENTOR_VERSION' ) ) {
			return false;
		}

		$elementor_version = constant( 'ELEMENTOR_VERSION' );

		return is_string( $elementor_version ) && version_compare( $elementor_version, BRONTO_ELEMENTOR_ADDONS_MINIMUM_ELEMENTOR_VERSION, '>=' );
	}
}
