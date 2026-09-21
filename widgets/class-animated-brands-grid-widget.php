<?php
/**
 * Defines the Animated Brands Grid widget.
 *
 * @package Bronto_Elementor_Addons
 */

namespace Bronto_Elementor_Addons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders an animated grid of brand logos.
 */
class Animated_Brands_Grid_Widget extends \Elementor\Widget_Base {
	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'bronto_animated_brands_grid';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Animated Brands Grid', 'bronto-elementor-addons' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	/**
	 * Widget categories.
	 *
	 * @return array<int, string>
	 */
	public function get_categories() {
		return array( Widget_Manager::CATEGORY_SLUG );
	}

	/**
	 * Widget keywords.
	 *
	 * @return array<int, string>
	 */
	public function get_keywords() {
		return array( 'brands', 'logos', 'clients', 'grid', 'animated' );
	}

	/**
	 * Widget styles.
	 *
	 * @return array<int, string>
	 */
	public function get_style_depends() {
		return array( Assets::ANIMATED_BRANDS_GRID_STYLE );
	}

	/**
	 * Widget scripts.
	 *
	 * @return array<int, string>
	 */
	public function get_script_depends() {
		return array( Assets::ANIMATED_BRANDS_GRID_SCRIPT );
	}

	/**
	 * Register Elementor controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->register_content_controls();
		$this->register_behavior_controls();
		$this->register_style_controls();
	}

	/**
	 * Register content controls.
	 *
	 * @return void
	 */
	private function register_content_controls() {
		$this->start_controls_section(
			'content_section',
			array(
				'label' => esc_html__( 'Logos', 'bronto-elementor-addons' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'logo_image',
			array(
				'label'   => esc_html__( 'Logo image', 'bronto-elementor-addons' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				),
			)
		);

		$repeater->add_control(
			'logo_alt',
			array(
				'label'       => esc_html__( 'Alt text', 'bronto-elementor-addons' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Brand logo', 'bronto-elementor-addons' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'logo_link',
			array(
				'label'         => esc_html__( 'Link', 'bronto-elementor-addons' ),
				'type'          => \Elementor\Controls_Manager::URL,
				'placeholder'   => 'https://example.com',
				'show_external' => true,
			)
		);

		$this->add_control(
			'logos',
			array(
				'label'       => esc_html__( 'Logos', 'bronto-elementor-addons' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(),
				'title_field' => '{{{ logo_alt }}}',
			)
		);

		$this->add_responsive_control(
			'visible_items',
			array(
				'label'          => esc_html__( 'Visible logos', 'bronto-elementor-addons' ),
				'type'           => \Elementor\Controls_Manager::NUMBER,
				'default'        => 8,
				'tablet_default' => 6,
				'mobile_default' => 4,
				'min'            => 1,
				'max'            => 24,
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'bronto-elementor-addons' ),
				'type'           => \Elementor\Controls_Manager::NUMBER,
				'default'        => 4,
				'tablet_default' => 3,
				'mobile_default' => 2,
				'min'            => 1,
				'max'            => 8,
				'selectors'      => array(
					'{{WRAPPER}} .bea-animated-brands-grid__inner' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
				),
			)
		);

		$this->add_responsive_control(
			'rows',
			array(
				'label'          => esc_html__( 'Rows', 'bronto-elementor-addons' ),
				'type'           => \Elementor\Controls_Manager::NUMBER,
				'default'        => 2,
				'tablet_default' => 2,
				'mobile_default' => 2,
				'min'            => 1,
				'max'            => 8,
				'description'    => esc_html__( 'Use rows and columns together to define the visible grid layout for each breakpoint.', 'bronto-elementor-addons' ),
				'selectors'      => array(
					'{{WRAPPER}} .bea-animated-brands-grid__inner' => 'grid-template-rows: repeat({{VALUE}}, minmax(0, auto));',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register animation controls.
	 *
	 * @return void
	 */
	private function register_behavior_controls() {
		$this->start_controls_section(
			'behavior_section',
			array(
				'label' => esc_html__( 'Behavior', 'bronto-elementor-addons' ),
			)
		);

		$this->add_control(
			'swap_order',
			array(
				'label'   => esc_html__( 'Swap order', 'bronto-elementor-addons' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'random',
				'options' => array(
					'random'     => esc_html__( 'Random', 'bronto-elementor-addons' ),
					'sequential' => esc_html__( 'Sequential', 'bronto-elementor-addons' ),
				),
			)
		);

		$this->add_control(
			'swap_interval',
			array(
				'label'       => esc_html__( 'Swap interval (ms)', 'bronto-elementor-addons' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 2000,
				'min'         => 500,
				'step'        => 100,
				'description' => esc_html__( 'How often a visible logo is replaced by a hidden one.', 'bronto-elementor-addons' ),
			)
		);

		$this->add_control(
			'fade_duration',
			array(
				'label'       => esc_html__( 'Fade duration (ms)', 'bronto-elementor-addons' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 500,
				'min'         => 100,
				'step'        => 50,
				'description' => esc_html__( 'Duration for fade-out and fade-in transitions.', 'bronto-elementor-addons' ),
			)
		);

		$this->add_control(
			'pause_outside_viewport',
			array(
				'label'        => esc_html__( 'Pause outside viewport', 'bronto-elementor-addons' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'bronto-elementor-addons' ),
				'label_off'    => esc_html__( 'No', 'bronto-elementor-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register style controls.
	 *
	 * @return void
	 */
	private function register_style_controls() {
		$this->start_controls_section(
			'style_section',
			array(
				'label' => esc_html__( 'Style', 'bronto-elementor-addons' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'column_gap',
			array(
				'label'      => esc_html__( 'Horizontal gap', 'bronto-elementor-addons' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array(
					'px'  => array(
						'min' => 0,
						'max' => 160,
					),
					'rem' => array(
						'min' => 0,
						'max' => 10,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 32,
				),
				'selectors'  => array(
					'{{WRAPPER}} .bea-animated-brands-grid__inner' => 'column-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'row_gap',
			array(
				'label'      => esc_html__( 'Vertical gap', 'bronto-elementor-addons' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array(
					'px'  => array(
						'min' => 0,
						'max' => 160,
					),
					'rem' => array(
						'min' => 0,
						'max' => 10,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 32,
				),
				'selectors'  => array(
					'{{WRAPPER}} .bea-animated-brands-grid__inner' => 'row-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'max_logo_width',
			array(
				'label'      => esc_html__( 'Max logo width', 'bronto-elementor-addons' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 40,
						'max' => 400,
					),
					'%'  => array(
						'min' => 20,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 220,
				),
				'selectors'  => array(
					'{{WRAPPER}} .bea-animated-brands-grid__image' => 'max-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'logo_opacity',
			array(
				'label'     => esc_html__( 'Logo opacity', 'bronto-elementor-addons' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 1,
				'min'       => 0.1,
				'max'       => 1,
				'step'      => 0.05,
				'selectors' => array(
					'{{WRAPPER}} .bea-animated-brands-grid__item' => 'opacity: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'hover_opacity',
			array(
				'label'     => esc_html__( 'Hover opacity', 'bronto-elementor-addons' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 1,
				'min'       => 0.1,
				'max'       => 1,
				'step'      => 0.05,
				'selectors' => array(
					'{{WRAPPER}} .bea-animated-brands-grid__item:hover' => 'opacity: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$logos    = $this->prepare_logos( isset( $settings['logos'] ) ? $settings['logos'] : array() );

		if ( empty( $logos ) ) {
			$this->render_empty_state();
			return;
		}

		$visible_desktop = $this->get_responsive_setting_value( $settings, 'visible_items', 'desktop', 8 );
		$visible_tablet  = $this->get_responsive_setting_value( $settings, 'visible_items', 'tablet', min( $visible_desktop, 6 ) );
		$visible_mobile  = $this->get_responsive_setting_value( $settings, 'visible_items', 'mobile', min( $visible_tablet, 4 ) );
		$columns_desktop = $this->get_responsive_setting_value( $settings, 'columns', 'desktop', 4 );
		$columns_tablet  = $this->get_responsive_setting_value( $settings, 'columns', 'tablet', 3 );
		$columns_mobile  = $this->get_responsive_setting_value( $settings, 'columns', 'mobile', 2 );
		$rows_desktop    = $this->get_responsive_setting_value( $settings, 'rows', 'desktop', 2 );
		$rows_tablet     = $this->get_responsive_setting_value( $settings, 'rows', 'tablet', 2 );
		$rows_mobile     = $this->get_responsive_setting_value( $settings, 'rows', 'mobile', 2 );
		$swap_order      = ( isset( $settings['swap_order'] ) && in_array( $settings['swap_order'], array( 'random', 'sequential' ), true ) ) ? $settings['swap_order'] : 'random';
		$swap_interval   = max( 500, absint( isset( $settings['swap_interval'] ) ? $settings['swap_interval'] : 2000 ) );
		$fade_duration   = max( 100, absint( isset( $settings['fade_duration'] ) ? $settings['fade_duration'] : 500 ) );
		$pause_mode      = ( isset( $settings['pause_outside_viewport'] ) && 'yes' === $settings['pause_outside_viewport'] ) ? 'yes' : 'no';

		$this->add_render_attribute(
			'wrapper',
			array(
				'class'                       => 'bea-animated-brands-grid',
				'data-visible-desktop'        => (string) $visible_desktop,
				'data-visible-tablet'         => (string) $visible_tablet,
				'data-visible-mobile'         => (string) $visible_mobile,
				'data-columns-desktop'        => (string) $columns_desktop,
				'data-columns-tablet'         => (string) $columns_tablet,
				'data-columns-mobile'         => (string) $columns_mobile,
				'data-rows-desktop'           => (string) $rows_desktop,
				'data-rows-tablet'            => (string) $rows_tablet,
				'data-rows-mobile'            => (string) $rows_mobile,
				'data-swap-order'             => $swap_order,
				'data-swap-interval'          => (string) $swap_interval,
				'data-fade-duration'          => (string) $fade_duration,
				'data-pause-outside-viewport' => $pause_mode,
				'style'                       => '--bea-fade-duration:' . $fade_duration . 'ms;',
			)
		);
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes values registered through its render attribute API.
		echo '<div ' . $this->get_render_attribute_string( 'wrapper' ) . '>';
		?>
			<div class="bea-animated-brands-grid__inner" role="list">
				<?php foreach ( $logos as $index => $logo ) : ?>
					<div class="bea-animated-brands-grid__item" role="listitem" data-logo-index="<?php echo esc_attr( (string) $index ); ?>">
						<?php $this->render_logo_media( $logo, $index ); ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Render a placeholder in the editor when no logos are configured.
	 *
	 * @return void
	 */
	private function render_empty_state() {
		if ( class_exists( '\\Elementor\\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			echo '<div class="bea-animated-brands-grid__empty">' . esc_html__( 'Add at least one logo to display the Animated Brands Grid widget.', 'bronto-elementor-addons' ) . '</div>';
		}
	}

	/**
	 * Sanitize logo items.
	 *
	 * @param mixed $logos Raw logo settings.
	 * @return array<int, array<string, mixed>>
	 */
	private function prepare_logos( $logos ) {
		if ( ! is_array( $logos ) ) {
			return array();
		}

		$prepared = array();

		foreach ( $logos as $logo ) {
			$image = isset( $logo['logo_image'] ) && is_array( $logo['logo_image'] ) ? $logo['logo_image'] : array();
			$url   = isset( $image['url'] ) ? esc_url_raw( $image['url'] ) : '';
			$id    = isset( $image['id'] ) ? absint( $image['id'] ) : 0;

			if ( ! $id && '' === $url ) {
				continue;
			}

			$alt = isset( $logo['logo_alt'] ) ? sanitize_text_field( $logo['logo_alt'] ) : '';

			if ( '' === $alt && $id ) {
				$attachment_alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
				$alt            = is_string( $attachment_alt ) ? sanitize_text_field( $attachment_alt ) : '';
			}

			$link = isset( $logo['logo_link'] ) && is_array( $logo['logo_link'] ) ? $logo['logo_link'] : array();

			$prepared[] = array(
				'image_id'    => $id,
				'image_url'   => $url,
				'alt'         => $alt,
				'link_url'    => isset( $link['url'] ) ? esc_url_raw( $link['url'] ) : '',
				'is_external' => ! empty( $link['is_external'] ),
				'nofollow'    => ! empty( $link['nofollow'] ),
			);
		}

		return $prepared;
	}

	/**
	 * Render a single logo.
	 *
	 * @param array<string, mixed> $logo Logo settings.
	 * @param int                  $index Logo index.
	 * @return void
	 */
	private function render_logo_media( array $logo, $index ) {
		$link_key = 'logo_link_' . $index;
		$has_link = ! empty( $logo['link_url'] );

		if ( $has_link ) {
			$this->add_render_attribute(
				$link_key,
				array(
					'class' => 'bea-animated-brands-grid__media',
					'href'  => $logo['link_url'],
				)
			);

			if ( ! empty( $logo['is_external'] ) ) {
				$this->add_render_attribute( $link_key, 'target', '_blank' );
				$this->add_render_attribute( $link_key, 'rel', 'noopener noreferrer' );
			}

			if ( ! empty( $logo['nofollow'] ) ) {
				$this->add_render_attribute( $link_key, 'rel', 'nofollow' );
			}
		} else {
			echo '<div class="bea-animated-brands-grid__media">';
		}

		if ( $has_link ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes values registered through its render attribute API.
			echo '<a ' . $this->get_render_attribute_string( $link_key ) . '>';
		}

		if ( ! empty( $logo['image_id'] ) ) {
			echo wp_get_attachment_image(
				$logo['image_id'],
				'full',
				false,
				array(
					'class'   => 'bea-animated-brands-grid__image',
					'alt'     => $logo['alt'],
					'loading' => 'lazy',
				)
			);
		} else {
			echo '<img class="bea-animated-brands-grid__image" src="' . esc_url( $logo['image_url'] ) . '" alt="' . esc_attr( $logo['alt'] ) . '" loading="lazy" />';
		}

		if ( $has_link ) {
			echo '</a>';
		} else {
			echo '</div>';
		}
	}

	/**
	 * Read responsive setting values.
	 *
	 * @param array<string, mixed> $settings Widget settings.
	 * @param string               $base_key Base setting key.
	 * @param string               $device Device name.
	 * @param int                  $default_value Default value.
	 * @return int
	 */
	private function get_responsive_setting_value( array $settings, $base_key, $device, $default_value ) {
		$map = array(
			'desktop' => $base_key,
			'tablet'  => $base_key . '_tablet',
			'mobile'  => $base_key . '_mobile',
		);

		$key = isset( $map[ $device ] ) ? $map[ $device ] : $base_key;

		if ( ! isset( $settings[ $key ] ) || '' === $settings[ $key ] || null === $settings[ $key ] ) {
			return max( 1, absint( $default_value ) );
		}

		return max( 1, absint( $settings[ $key ] ) );
	}
}
