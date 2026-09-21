<?php
/**
 * Defines the Text Strip Marquee widget.
 *
 * @package Bronto_Elementor_Addons
 */

namespace Bronto_Elementor_Addons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders a continuous text marquee.
 */
class Text_Strip_Marquee_Widget extends \Elementor\Widget_Base {
	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'bronto_text_strip_marquee';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Text Strip Marquee', 'bronto-elementor-addons' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-animation-text';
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
		return array( 'marquee', 'ticker', 'text', 'strip', 'highlight' );
	}

	/**
	 * Widget styles.
	 *
	 * @return array<int, string>
	 */
	public function get_style_depends() {
		return array( Assets::TEXT_STRIP_MARQUEE_STYLE );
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
				'label' => esc_html__( 'Content', 'bronto-elementor-addons' ),
			)
		);

		$this->add_control(
			'regular_text',
			array(
				'label'       => esc_html__( 'Regular text', 'bronto-elementor-addons' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'UPCOMING EVENTS', 'bronto-elementor-addons' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'highlight_text',
			array(
				'label'       => esc_html__( 'Highlighted text', 'bronto-elementor-addons' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'BRONTO.AR', 'bronto-elementor-addons' ),
				'label_block' => true,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register behavior controls.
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
			'direction',
			array(
				'label'   => esc_html__( 'Direction', 'bronto-elementor-addons' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'left',
				'options' => array(
					'left'  => esc_html__( 'Left', 'bronto-elementor-addons' ),
					'right' => esc_html__( 'Right', 'bronto-elementor-addons' ),
				),
			)
		);

		$this->add_control(
			'duration',
			array(
				'label'       => esc_html__( 'Duration (s)', 'bronto-elementor-addons' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 18,
				'min'         => 4,
				'max'         => 120,
				'step'        => 1,
				'description' => esc_html__( 'Lower values move faster.', 'bronto-elementor-addons' ),
			)
		);

		$this->add_control(
			'item_gap',
			array(
				'label'      => esc_html__( 'Gap between items', 'bronto-elementor-addons' ),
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
					'size' => 40,
				),
			)
		);

		$this->add_control(
			'rotation',
			array(
				'label'       => esc_html__( 'Tilt angle (deg)', 'bronto-elementor-addons' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => -6,
				'min'         => -25,
				'max'         => 25,
				'step'        => 1,
				'description' => esc_html__( 'Safely capped to keep the strip close to horizontal.', 'bronto-elementor-addons' ),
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

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'item_typography',
				'selector' => '{{WRAPPER}} .bea-text-strip-marquee__item',
			)
		);

		$this->add_control(
			'text_color',
			array(
				'label'     => esc_html__( 'Text color', 'bronto-elementor-addons' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#f7f3ea',
				'selectors' => array(
					'{{WRAPPER}} .bea-text-strip-marquee__text' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'highlight_color',
			array(
				'label'     => esc_html__( 'Highlight color', 'bronto-elementor-addons' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#f0d06b',
				'selectors' => array(
					'{{WRAPPER}} .bea-text-strip-marquee__highlight' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'background_color',
			array(
				'label'     => esc_html__( 'Background color', 'bronto-elementor-addons' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#131313',
				'selectors' => array(
					'{{WRAPPER}} .bea-text-strip-marquee__inner' => 'background-color: {{VALUE}};',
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
		$settings       = $this->get_settings_for_display();
		$regular_text   = isset( $settings['regular_text'] ) ? sanitize_text_field( $settings['regular_text'] ) : '';
		$highlight_text = isset( $settings['highlight_text'] ) ? sanitize_text_field( $settings['highlight_text'] ) : '';

		if ( '' === $regular_text && '' === $highlight_text ) {
			$this->render_empty_state();
			return;
		}

		$direction        = $this->sanitize_direction( isset( $settings['direction'] ) ? $settings['direction'] : 'left' );
		$duration         = $this->sanitize_duration( isset( $settings['duration'] ) ? $settings['duration'] : 18 );
		$rotation         = $this->sanitize_rotation( isset( $settings['rotation'] ) ? $settings['rotation'] : -6 );
		$gap              = $this->get_gap_css_value( isset( $settings['item_gap'] ) ? $settings['item_gap'] : array() );
		$repetition_count = $this->get_repetition_count( $regular_text, $highlight_text );
		$accessible_text  = trim( implode( ' ', array_filter( array( $regular_text, $highlight_text ) ) ) );

		$this->add_render_attribute(
			'wrapper',
			array(
				'class' => array(
					'bea-text-strip-marquee',
					'is-direction-' . $direction,
				),
				'style' => '--bea-marquee-duration:' . $duration . 's;--bea-marquee-gap:' . $gap . ';--bea-marquee-rotation:' . $rotation . 'deg;',
			)
		);
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes values registered through its render attribute API.
		echo '<div ' . $this->get_render_attribute_string( 'wrapper' ) . '>';
		?>
			<?php if ( '' !== $accessible_text ) : ?>
				<span class="bea-visually-hidden"><?php echo esc_html( $accessible_text ); ?></span>
			<?php endif; ?>
			<div class="bea-text-strip-marquee__inner" aria-hidden="true">
				<div class="bea-text-strip-marquee__track">
					<?php for ( $group_index = 0; $group_index < 2; $group_index++ ) : ?>
						<div class="bea-text-strip-marquee__group">
							<?php $this->render_sequence_items( $repetition_count, $regular_text, $highlight_text ); ?>
						</div>
					<?php endfor; ?>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render a placeholder in the editor when no text is configured.
	 *
	 * @return void
	 */
	private function render_empty_state() {
		if ( class_exists( '\\Elementor\\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			echo '<div class="bea-text-strip-marquee__empty">' . esc_html__( 'Add regular or highlighted text to display the Text Strip Marquee widget.', 'bronto-elementor-addons' ) . '</div>';
		}
	}

	/**
	 * Render repeated marquee items.
	 *
	 * @param int    $repetition_count Number of items to render.
	 * @param string $regular_text Regular text.
	 * @param string $highlight_text Highlighted text.
	 * @return void
	 */
	private function render_sequence_items( $repetition_count, $regular_text, $highlight_text ) {
		for ( $index = 0; $index < $repetition_count; $index++ ) {
			echo '<span class="bea-text-strip-marquee__item">';

			if ( '' !== $regular_text ) {
				echo '<span class="bea-text-strip-marquee__text">' . esc_html( $regular_text ) . '</span>';
			}

			if ( '' !== $highlight_text ) {
				echo '<span class="bea-text-strip-marquee__highlight">' . esc_html( $highlight_text ) . '</span>';
			}

			echo '</span>';
		}
	}

	/**
	 * Sanitize direction values.
	 *
	 * @param mixed $direction Raw direction.
	 * @return string
	 */
	private function sanitize_direction( $direction ) {
		return in_array( $direction, array( 'left', 'right' ), true ) ? $direction : 'left';
	}

	/**
	 * Sanitize duration values.
	 *
	 * @param mixed $duration Raw duration.
	 * @return int
	 */
	private function sanitize_duration( $duration ) {
		return min( 120, max( 4, absint( $duration ) ) );
	}

	/**
	 * Sanitize rotation values.
	 *
	 * @param mixed $rotation Raw rotation.
	 * @return int
	 */
	private function sanitize_rotation( $rotation ) {
		$rotation = is_numeric( $rotation ) ? (int) $rotation : -6;

		return min( 25, max( -25, $rotation ) );
	}

	/**
	 * Convert the gap control to a safe CSS value.
	 *
	 * @param mixed $gap_setting Gap control value.
	 * @return string
	 */
	private function get_gap_css_value( $gap_setting ) {
		if ( ! is_array( $gap_setting ) ) {
			return '40px';
		}

		$unit = isset( $gap_setting['unit'] ) && in_array( $gap_setting['unit'], array( 'px', 'rem' ), true ) ? $gap_setting['unit'] : 'px';
		$size = isset( $gap_setting['size'] ) && is_numeric( $gap_setting['size'] ) ? (float) $gap_setting['size'] : 40.0;

		if ( 'rem' === $unit ) {
			$size = min( 10, max( 0, $size ) );
		} else {
			$size = min( 160, max( 0, $size ) );
		}

		return $this->format_decimal( $size ) . $unit;
	}

	/**
	 * Calculate a safe number of repeated items for the marquee loop.
	 *
	 * @param string $regular_text Regular text.
	 * @param string $highlight_text Highlighted text.
	 * @return int
	 */
	private function get_repetition_count( $regular_text, $highlight_text ) {
		$phrase = trim( $regular_text . ' ' . $highlight_text );
		$length = function_exists( 'mb_strlen' ) ? mb_strlen( $phrase ) : strlen( $phrase );
		$length = max( 1, absint( $length ) );

		return min( 18, max( 6, (int) ceil( 180 / $length ) ) );
	}

	/**
	 * Format decimal values for CSS custom properties.
	 *
	 * @param float $value Numeric CSS value.
	 * @return string
	 */
	private function format_decimal( $value ) {
		$formatted = number_format( $value, 2, '.', '' );
		$formatted = rtrim( rtrim( $formatted, '0' ), '.' );

		return '' === $formatted ? '0' : $formatted;
	}
}
