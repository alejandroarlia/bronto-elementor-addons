<?php
namespace Bronto_Elementor_Addons\Tests\Unit;

use Bronto_Elementor_Addons\Elementor_Integration;
use Bronto_Elementor_Addons\Settings;
use PHPUnit\Framework\TestCase;

/**
 * Isolated compatibility tests using deterministic stubs only.
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class ElementorIntegrationCompatibilityTest extends TestCase {
	/**
	 * Reset deterministic WordPress stub state between tests.
	 *
	 * @return void
	 */
	protected function setUp(): void {
		$GLOBALS['bronto_elementor_addons_test_actions']      = array();
		$GLOBALS['bronto_elementor_addons_test_capabilities'] = array(
			'activate_plugins' => true,
		);
		$GLOBALS['bronto_elementor_addons_test_did_actions']  = array();
	}

	/**
	 * @return void
	 */
	public function test_inactive_elementor_shows_the_existing_notice_and_skips_registration() {
		$widget_manager   = $this->create_widget_manager();
		$integration      = $this->create_integration( $widget_manager );
		$category_manager = $this->create_category_manager();

		ob_start();
		$integration->maybe_render_elementor_notice();
		$notice = ob_get_clean();
		$integration->register_widget_category( $category_manager );
		$integration->register_widgets( $widget_manager );

		$this->assertStringContainsString(
			'Bronto Elementor Addons requires Elementor to be installed and active',
			$notice
		);
		$this->assertSame( array(), $category_manager->categories );
		$this->assertFalse( $widget_manager->registered );
	}

	/**
	 * @return void
	 */
	public function test_outdated_elementor_shows_a_version_notice_and_skips_registration() {
		$this->activate_elementor( '3.19.9' );
		$widget_manager   = $this->create_widget_manager();
		$integration      = $this->create_integration( $widget_manager );
		$category_manager = $this->create_category_manager();

		ob_start();
		$integration->maybe_render_elementor_notice();
		$notice = ob_get_clean();
		$integration->register_widget_category( $category_manager );
		$integration->register_widgets( $widget_manager );

		$this->assertStringContainsString(
			'Bronto Elementor Addons requires Elementor 3.20.0 or later',
			$notice
		);
		$this->assertSame( array(), $category_manager->categories );
		$this->assertFalse( $widget_manager->registered );
	}

	/**
	 * @return void
	 */
	public function test_supported_elementor_registers_categories_and_widgets() {
		$this->activate_elementor( '3.20.0' );
		$widget_manager   = $this->create_widget_manager();
		$integration      = $this->create_integration( $widget_manager );
		$category_manager = $this->create_category_manager();

		ob_start();
		$integration->maybe_render_elementor_notice();
		$notice = ob_get_clean();
		$integration->register_widget_category( $category_manager );
		$integration->register_widgets( $widget_manager );

		$this->assertSame( '', $notice );
		$this->assertCount( 1, $category_manager->categories );
		$this->assertTrue( $widget_manager->registered );
	}

	/**
	 * @return void
	 */
	public function test_missing_elementor_version_fails_safely_and_skips_registration() {
		$this->activate_elementor();
		$widget_manager   = $this->create_widget_manager();
		$integration      = $this->create_integration( $widget_manager );
		$category_manager = $this->create_category_manager();

		ob_start();
		$integration->maybe_render_elementor_notice();
		$notice = ob_get_clean();
		$integration->register_widget_category( $category_manager );
		$integration->register_widgets( $widget_manager );

		$this->assertStringContainsString(
			'Bronto Elementor Addons requires Elementor 3.20.0 or later',
			$notice
		);
		$this->assertSame( array(), $category_manager->categories );
		$this->assertFalse( $widget_manager->registered );
	}

	/**
	 * @param object $widget_manager Widget manager test double.
	 * @return Elementor_Integration
	 */
	private function create_integration( $widget_manager ) {
		$integration = new Elementor_Integration( new Settings() );
		$property = new \ReflectionProperty( Elementor_Integration::class, 'widget_manager' );
		$property->setValue( $integration, $widget_manager );

		return $integration;
	}

	/**
	 * @return object
	 */
	private function create_widget_manager() {
		return new class() {
			/**
			 * @var bool
			 */
			public $registered = false;

			/**
			 * @return void
			 */
			public function register_widgets() {
				$this->registered = true;
			}
		};
	}

	/**
	 * @return object
	 */
	private function create_category_manager() {
		return new class() {
			/**
			 * @var array<int, array{0: string, 1: array<string, string>}>
			 */
			public $categories = array();

			/**
			 * @param string               $slug Category slug.
			 * @param array<string, string> $args Category arguments.
			 * @return void
			 */
			public function add_category( $slug, $args ) {
				$this->categories[] = array( $slug, $args );
			}
		};
	}

	/**
	 * @param string|null $version Elementor version, or null when unavailable.
	 * @return void
	 */
	private function activate_elementor( $version = null ) {
		eval( 'namespace Elementor; class Plugin {}' );
		$GLOBALS['bronto_elementor_addons_test_did_actions']['elementor/loaded'] = 1;

		if ( null !== $version ) {
			define( 'ELEMENTOR_VERSION', $version );
		}
	}
}
