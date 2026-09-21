<?php
namespace Bronto_Elementor_Addons\Tests\Unit;

use Bronto_Elementor_Addons\Settings;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for settings normalization without WordPress or a database.
 */
class SettingsTest extends TestCase {
	/**
	 * Reset deterministic option storage between tests.
	 *
	 * @return void
	 */
	protected function setUp(): void {
		$GLOBALS['bronto_elementor_addons_test_options'] = array();
	}

	/**
	 * @return void
	 */
	public function test_defaults_enable_all_widgets() {
		$this->assertSame(
			array(
				'animated_brands_grid_enabled'  => 1,
				'text_strip_marquee_enabled'    => 1,
				'linear_image_carousel_enabled' => 1,
			),
			Settings::get_defaults()
		);
	}

	/**
	 * @return void
	 */
	public function test_invalid_input_normalizes_to_disabled_checkboxes() {
		$settings = new Settings();

		$this->assertSame(
			array(
				'animated_brands_grid_enabled'  => 0,
				'text_strip_marquee_enabled'    => 0,
				'linear_image_carousel_enabled' => 0,
			),
			$settings->sanitize_settings( 'not-an-array' )
		);
	}

	/**
	 * @return void
	 */
	public function test_checkbox_values_normalize_to_enabled_or_disabled_integers() {
		$settings = new Settings();

		$this->assertSame(
			array(
				'animated_brands_grid_enabled'  => 1,
				'text_strip_marquee_enabled'    => 0,
				'linear_image_carousel_enabled' => 0,
			),
			$settings->sanitize_settings(
				array(
					'animated_brands_grid_enabled'  => '1',
					'text_strip_marquee_enabled'    => '0',
					'linear_image_carousel_enabled' => '',
				)
			)
		);
	}

	/**
	 * @return void
	 */
	public function test_stored_settings_override_defaults_and_preserve_unknown_values() {
		$GLOBALS['bronto_elementor_addons_test_options'][ Settings::OPTION_NAME ] = array(
			'text_strip_marquee_enabled' => 0,
			'future_setting'             => 'preserved',
		);
		$settings = new Settings();

		$this->assertSame(
			array(
				'animated_brands_grid_enabled'  => 1,
				'text_strip_marquee_enabled'    => 0,
				'linear_image_carousel_enabled' => 1,
				'future_setting'                => 'preserved',
			),
			$settings->get_settings()
		);
	}
}
