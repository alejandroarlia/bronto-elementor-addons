<?php
/**
 * Manages plugin settings.
 *
 * @package Bronto_Elementor_Addons
 */

namespace Bronto_Elementor_Addons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers and normalizes plugin settings.
 */
class Settings {
	const OPTION_NAME = 'bronto_elementor_addons_settings';

	/**
	 * Default plugin settings.
	 *
	 * @return array<string, int>
	 */
	public static function get_defaults() {
		return array(
			'animated_brands_grid_enabled'  => 1,
			'text_strip_marquee_enabled'    => 1,
			'linear_image_carousel_enabled' => 1,
		);
	}

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_settings_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Register the plugin settings page.
	 *
	 * @return void
	 */
	public function register_settings_page() {
		add_options_page(
			esc_html__( 'Bronto Elementor Addons', 'bronto-elementor-addons' ),
			esc_html__( 'Bronto Elementor Addons', 'bronto-elementor-addons' ),
			'manage_options',
			'bronto-elementor-addons',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Register Settings API fields.
	 *
	 * @return void
	 */
	public function register_settings() {
		register_setting(
			'bronto_elementor_addons',
			self::OPTION_NAME,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
				'default'           => self::get_defaults(),
			)
		);

		add_settings_section(
			'bronto_elementor_addons_widgets',
			esc_html__( 'Widget availability', 'bronto-elementor-addons' ),
			array( $this, 'render_widgets_section' ),
			'bronto-elementor-addons'
		);

		add_settings_field(
			'animated_brands_grid_enabled',
			esc_html__( 'Animated Brands Grid', 'bronto-elementor-addons' ),
			array( $this, 'render_animated_brands_grid_field' ),
			'bronto-elementor-addons',
			'bronto_elementor_addons_widgets'
		);

		add_settings_field(
			'text_strip_marquee_enabled',
			esc_html__( 'Text Strip Marquee', 'bronto-elementor-addons' ),
			array( $this, 'render_text_strip_marquee_field' ),
			'bronto-elementor-addons',
			'bronto_elementor_addons_widgets'
		);

		add_settings_field(
			'linear_image_carousel_enabled',
			esc_html__( 'Linear Image Carousel', 'bronto-elementor-addons' ),
			array( $this, 'render_linear_image_carousel_field' ),
			'bronto-elementor-addons',
			'bronto_elementor_addons_widgets'
		);
	}

	/**
	 * Sanitize settings input.
	 *
	 * @param mixed $input Raw settings.
	 * @return array<string, int>
	 */
	public function sanitize_settings( $input ) {
		$defaults = self::get_defaults();
		$input    = is_array( $input ) ? $input : array();

		return array(
			'animated_brands_grid_enabled'  => empty( $input['animated_brands_grid_enabled'] ) ? 0 : 1,
			'text_strip_marquee_enabled'    => empty( $input['text_strip_marquee_enabled'] ) ? 0 : 1,
			'linear_image_carousel_enabled' => empty( $input['linear_image_carousel_enabled'] ) ? 0 : 1,
		) + $defaults;
	}

	/**
	 * Get merged settings.
	 *
	 * @return array<string, int>
	 */
	public function get_settings() {
		$settings = get_option( self::OPTION_NAME, array() );

		if ( ! is_array( $settings ) ) {
			$settings = array();
		}

		return wp_parse_args( $settings, self::get_defaults() );
	}

	/**
	 * Check whether a widget is enabled.
	 *
	 * @param string $widget_key Widget setting key.
	 * @return bool
	 */
	public function is_widget_enabled( $widget_key ) {
		$settings = $this->get_settings();

		return ! empty( $settings[ $widget_key ] );
	}

	/**
	 * Render section description.
	 *
	 * @return void
	 */
	public function render_widgets_section() {
		echo '<p>' . esc_html__( 'Enable only the Elementor widgets you want to make available site-wide.', 'bronto-elementor-addons' ) . '</p>';
	}

	/**
	 * Render Animated Brands Grid checkbox.
	 *
	 * @return void
	 */
	public function render_animated_brands_grid_field() {
		$settings = $this->get_settings();
		$value    = empty( $settings['animated_brands_grid_enabled'] ) ? 0 : 1;
		?>
		<label for="bronto-animated-brands-grid-enabled">
			<input
				id="bronto-animated-brands-grid-enabled"
				name="<?php echo esc_attr( self::OPTION_NAME ); ?>[animated_brands_grid_enabled]"
				type="checkbox"
				value="1"
				<?php checked( 1, $value ); ?>
			/>
			<?php esc_html_e( 'Register the Animated Brands Grid widget in Elementor.', 'bronto-elementor-addons' ); ?>
		</label>
		<?php
	}

	/**
	 * Render Text Strip Marquee checkbox.
	 *
	 * @return void
	 */
	public function render_text_strip_marquee_field() {
		$settings = $this->get_settings();
		$value    = empty( $settings['text_strip_marquee_enabled'] ) ? 0 : 1;
		?>
		<label for="bronto-text-strip-marquee-enabled">
			<input
				id="bronto-text-strip-marquee-enabled"
				name="<?php echo esc_attr( self::OPTION_NAME ); ?>[text_strip_marquee_enabled]"
				type="checkbox"
				value="1"
				<?php checked( 1, $value ); ?>
			/>
			<?php esc_html_e( 'Register the Text Strip Marquee widget in Elementor.', 'bronto-elementor-addons' ); ?>
		</label>
		<?php
	}

	/**
	 * Render Linear Image Carousel checkbox.
	 *
	 * @return void
	 */
	public function render_linear_image_carousel_field() {
		$settings = $this->get_settings();
		$value    = empty( $settings['linear_image_carousel_enabled'] ) ? 0 : 1;
		?>
		<label for="bronto-linear-image-carousel-enabled">
			<input
				id="bronto-linear-image-carousel-enabled"
				name="<?php echo esc_attr( self::OPTION_NAME ); ?>[linear_image_carousel_enabled]"
				type="checkbox"
				value="1"
				<?php checked( 1, $value ); ?>
			/>
			<?php esc_html_e( 'Register the Linear Image Carousel widget in Elementor.', 'bronto-elementor-addons' ); ?>
		</label>
		<?php
	}

	/**
	 * Render settings page.
	 *
	 * @return void
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'bronto-elementor-addons' ) );
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Bronto Elementor Addons', 'bronto-elementor-addons' ); ?></h1>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'bronto_elementor_addons' );
				do_settings_sections( 'bronto-elementor-addons' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
