<?php
/**
 * Defines the Linear Image Carousel widget.
 *
 * @package Bronto_Elementor_Addons
 */

namespace Bronto_Elementor_Addons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders a continuously scrolling image carousel.
 */
class Linear_Image_Carousel_Widget extends \Elementor\Widget_Base {
	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'bronto_linear_image_carousel';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Linear Image Carousel', 'bronto-elementor-addons' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-logo';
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
		return array( 'carousel', 'logos', 'brands', 'sponsors', 'marquee' );
	}

	/**
	 * Widget styles.
	 *
	 * @return array<int, string>
	 */
	public function get_style_depends() {
		return array( Assets::LINEAR_IMAGE_CAROUSEL_STYLE );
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
				'label' => esc_html__( 'Items', 'bronto-elementor-addons' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'bronto-elementor-addons' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				),
			)
		);

		$repeater->add_control(
			'caption',
			array(
				'label'       => esc_html__( 'Caption', 'bronto-elementor-addons' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'         => esc_html__( 'Link', 'bronto-elementor-addons' ),
				'type'          => \Elementor\Controls_Manager::URL,
				'placeholder'   => 'https://example.com',
				'show_external' => true,
			)
		);

		$repeater->add_control(
			'custom_alt',
			array(
				'label'       => esc_html__( 'Custom alt text', 'bronto-elementor-addons' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'description' => esc_html__( 'Leave empty to fall back to the media alt text or caption.', 'bronto-elementor-addons' ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Carousel items', 'bronto-elementor-addons' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(),
				'title_field' => '{{{ caption || custom_alt || "Image item" }}}',
			)
		);

		$this->add_control(
			'show_captions',
			array(
				'label'        => esc_html__( 'Show captions', 'bronto-elementor-addons' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'bronto-elementor-addons' ),
				'label_off'    => esc_html__( 'Hide', 'bronto-elementor-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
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
				'default'     => 28,
				'min'         => 6,
				'max'         => 120,
				'step'        => 1,
				'description' => esc_html__( 'Lower values move faster.', 'bronto-elementor-addons' ),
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
			'layout_section',
			array(
				'label' => esc_html__( 'Layout', 'bronto-elementor-addons' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'item_width',
			array(
				'label'          => esc_html__( 'Item width', 'bronto-elementor-addons' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'rem' ),
				'range'          => array(
					'px'  => array(
						'min' => 60,
						'max' => 360,
					),
					'rem' => array(
						'min' => 4,
						'max' => 24,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 180,
				),
				'tablet_default' => array(
					'unit' => 'px',
					'size' => 150,
				),
				'mobile_default' => array(
					'unit' => 'px',
					'size' => 120,
				),
				'selectors'      => array(
					'{{WRAPPER}} .bea-linear-image-carousel' => '--bea-linear-item-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'item_gap',
			array(
				'label'      => esc_html__( 'Gap between items', 'bronto-elementor-addons' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array(
					'px'  => array(
						'min' => 0,
						'max' => 120,
					),
					'rem' => array(
						'min' => 0,
						'max' => 8,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 28,
				),
				'selectors'  => array(
					'{{WRAPPER}} .bea-linear-image-carousel' => '--bea-linear-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_height',
			array(
				'label'          => esc_html__( 'Image height', 'bronto-elementor-addons' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'rem' ),
				'range'          => array(
					'px'  => array(
						'min' => 40,
						'max' => 240,
					),
					'rem' => array(
						'min' => 2,
						'max' => 15,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 84,
				),
				'tablet_default' => array(
					'unit' => 'px',
					'size' => 72,
				),
				'mobile_default' => array(
					'unit' => 'px',
					'size' => 60,
				),
				'selectors'      => array(
					'{{WRAPPER}} .bea-linear-image-carousel' => '--bea-linear-image-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'image_fit',
			array(
				'label'     => esc_html__( 'Image fit', 'bronto-elementor-addons' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'contain',
				'options'   => array(
					'contain' => esc_html__( 'Contain', 'bronto-elementor-addons' ),
					'cover'   => esc_html__( 'Cover', 'bronto-elementor-addons' ),
					'fill'    => esc_html__( 'Fill', 'bronto-elementor-addons' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .bea-linear-image-carousel__image' => 'object-fit: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'caption_section',
			array(
				'label'     => esc_html__( 'Caption', 'bronto-elementor-addons' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_captions' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'caption_gap',
			array(
				'label'      => esc_html__( 'Spacing', 'bronto-elementor-addons' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array(
					'px'  => array(
						'min' => 0,
						'max' => 48,
					),
					'rem' => array(
						'min' => 0,
						'max' => 4,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 12,
				),
				'selectors'  => array(
					'{{WRAPPER}} .bea-linear-image-carousel__media' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'caption_typography',
				'selector' => '{{WRAPPER}} .bea-linear-image-carousel__caption',
			)
		);

		$this->add_control(
			'caption_color',
			array(
				'label'     => esc_html__( 'Color', 'bronto-elementor-addons' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#5f5f5f',
				'selectors' => array(
					'{{WRAPPER}} .bea-linear-image-carousel__caption' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'caption_align',
			array(
				'label'     => esc_html__( 'Alignment', 'bronto-elementor-addons' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'default'   => 'center',
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'bronto-elementor-addons' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'bronto-elementor-addons' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'bronto-elementor-addons' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .bea-linear-image-carousel__caption' => 'text-align: {{VALUE}};',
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
		$settings      = $this->get_settings_for_display();
		$items         = $this->prepare_items( isset( $settings['items'] ) ? $settings['items'] : array() );
		$show_captions = isset( $settings['show_captions'] ) && 'yes' === $settings['show_captions'];

		if ( empty( $items ) ) {
			$this->render_empty_state();
			return;
		}

		$direction = $this->sanitize_direction( isset( $settings['direction'] ) ? $settings['direction'] : 'left' );
		$duration  = $this->sanitize_duration( isset( $settings['duration'] ) ? $settings['duration'] : 28 );
		$cycles    = $this->get_sequence_cycle_count( count( $items ) );

		$this->add_render_attribute(
			'wrapper',
			array(
				'class' => array(
					'bea-linear-image-carousel',
					'is-direction-' . $direction,
				),
				'style' => '--bea-linear-duration:' . $duration . 's;',
			)
		);
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes values registered through its render attribute API.
		echo '<div ' . $this->get_render_attribute_string( 'wrapper' ) . '>';
		?>
			<div class="bea-linear-image-carousel__viewport">
				<div class="bea-linear-image-carousel__track">
					<?php for ( $group_index = 0; $group_index < 2; $group_index++ ) : ?>
						<div class="bea-linear-image-carousel__group" role="list"<?php echo 0 === $group_index ? '' : ' aria-hidden="true"'; ?>>
							<?php for ( $cycle_index = 0; $cycle_index < $cycles; $cycle_index++ ) : ?>
								<?php foreach ( $items as $item_index => $item ) : ?>
									<?php $this->render_item( $item, $show_captions, ( 0 !== $group_index || 0 !== $cycle_index ), $group_index, $cycle_index, $item_index ); ?>
								<?php endforeach; ?>
							<?php endfor; ?>
						</div>
					<?php endfor; ?>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render a placeholder in the editor when no images are configured.
	 *
	 * @return void
	 */
	private function render_empty_state() {
		if ( class_exists( '\\Elementor\\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			echo '<div class="bea-linear-image-carousel__empty">' . esc_html__( 'Add at least one image to display the Linear Image Carousel widget.', 'bronto-elementor-addons' ) . '</div>';
		}
	}

	/**
	 * Sanitize repeater items.
	 *
	 * @param mixed $items Raw item settings.
	 * @return array<int, array<string, mixed>>
	 */
	private function prepare_items( $items ) {
		if ( ! is_array( $items ) ) {
			return array();
		}

		$prepared = array();

		foreach ( $items as $item ) {
			$image = isset( $item['image'] ) && is_array( $item['image'] ) ? $item['image'] : array();
			$id    = isset( $image['id'] ) ? absint( $image['id'] ) : 0;
			$url   = isset( $image['url'] ) ? esc_url_raw( $image['url'] ) : '';

			if ( ! $id && '' === $url ) {
				continue;
			}

			$caption = isset( $item['caption'] ) ? sanitize_text_field( $item['caption'] ) : '';

			$alt = isset( $item['custom_alt'] ) ? sanitize_text_field( $item['custom_alt'] ) : '';
			if ( '' === $alt && $id ) {
				$alt = $this->get_attachment_alt_text( $id );
			}
			if ( '' === $alt ) {
				$alt = $caption;
			}

			$link = isset( $item['link'] ) && is_array( $item['link'] ) ? $item['link'] : array();

			$prepared[] = array(
				'image_id'    => $id,
				'image_url'   => $url,
				'caption'     => $caption,
				'alt'         => $alt,
				'link_url'    => isset( $link['url'] ) ? esc_url_raw( $link['url'] ) : '',
				'is_external' => ! empty( $link['is_external'] ),
				'nofollow'    => ! empty( $link['nofollow'] ),
			);
		}

		return $prepared;
	}

	/**
	 * Render a single carousel item.
	 *
	 * @param array<string, mixed> $item Item settings.
	 * @param bool                 $show_captions Whether captions should be rendered.
	 * @param bool                 $is_clone Whether this item is a duplicated clone.
	 * @param int                  $group_index Group index.
	 * @param int                  $cycle_index Cycle index.
	 * @param int                  $item_index Item index.
	 * @return void
	 */
	private function render_item( array $item, $show_captions, $is_clone, $group_index, $cycle_index, $item_index ) {
		$item_classes = 'bea-linear-image-carousel__item';
		$link_key     = 'item_link_' . $group_index . '_' . $cycle_index . '_' . $item_index;
		$has_link     = ! empty( $item['link_url'] );
		$rel_parts    = array();

		if ( $has_link ) {
			if ( ! empty( $item['is_external'] ) ) {
				$rel_parts[] = 'noopener';
				$rel_parts[] = 'noreferrer';
			}

			if ( ! empty( $item['nofollow'] ) ) {
				$rel_parts[] = 'nofollow';
			}

			$this->add_render_attribute(
				$link_key,
				array(
					'class' => array(
						'bea-linear-image-carousel__media',
						'bea-linear-image-carousel__link',
					),
					'href'  => $item['link_url'],
				)
			);

			if ( ! empty( $rel_parts ) ) {
				$this->add_render_attribute( $link_key, 'rel', implode( ' ', array_unique( $rel_parts ) ) );
			}

			if ( ! empty( $item['is_external'] ) ) {
				$this->add_render_attribute( $link_key, 'target', '_blank' );
			}

			if ( empty( $item['caption'] ) && empty( $item['alt'] ) ) {
				$this->add_render_attribute( $link_key, 'aria-label', esc_html__( 'Carousel image link', 'bronto-elementor-addons' ) );
			}

			if ( $is_clone ) {
				$this->add_render_attribute( $link_key, 'tabindex', '-1' );
			}
		}

		if ( $is_clone ) {
			$item_classes .= ' is-clone';
		}
		?>
		<div class="<?php echo esc_attr( $item_classes ); ?>" role="listitem"<?php echo $is_clone ? ' aria-hidden="true"' : ''; ?>>
			<?php if ( $has_link ) : ?>
				<?php
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes values registered through its render attribute API.
				echo '<a ' . $this->get_render_attribute_string( $link_key ) . '>';
				?>
			<?php else : ?>
				<div class="bea-linear-image-carousel__media">
			<?php endif; ?>
				<span class="bea-linear-image-carousel__image-wrap">
					<?php $this->render_image( $item ); ?>
				</span>
				<?php if ( $show_captions && '' !== $item['caption'] ) : ?>
					<span class="bea-linear-image-carousel__caption"><?php echo esc_html( $item['caption'] ); ?></span>
				<?php endif; ?>
			<?php if ( $has_link ) : ?>
				</a>
			<?php else : ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Render item image markup.
	 *
	 * @param array<string, mixed> $item Item settings.
	 * @return void
	 */
	private function render_image( array $item ) {
		$image_attributes = array(
			'class'    => 'bea-linear-image-carousel__image',
			'alt'      => isset( $item['alt'] ) ? $item['alt'] : '',
			'loading'  => 'lazy',
			'decoding' => 'async',
		);

		if ( ! empty( $item['image_id'] ) ) {
			echo wp_get_attachment_image( $item['image_id'], 'full', false, $image_attributes );
			return;
		}

		echo '<img class="bea-linear-image-carousel__image" src="' . esc_url( $item['image_url'] ) . '" alt="' . esc_attr( $item['alt'] ) . '" loading="lazy" decoding="async" />';
	}

	/**
	 * Get a sensible sequence cycle count.
	 *
	 * @param int $item_count Unique item count.
	 * @return int
	 */
	private function get_sequence_cycle_count( $item_count ) {
		$item_count = max( 1, absint( $item_count ) );

		if ( $item_count >= 8 ) {
			return 1;
		}

		return min( 12, max( 2, (int) ceil( 12 / $item_count ) ) );
	}

	/**
	 * Get attachment caption text.
	 *
	 * @param int $attachment_id Attachment ID.
	 * @return string
	 */
	private function get_attachment_caption_text( $attachment_id ) {
		$caption = wp_get_attachment_caption( $attachment_id );

		if ( is_string( $caption ) && '' !== $caption ) {
			return sanitize_text_field( $caption );
		}

		return '';
	}

	/**
	 * Get attachment alt text with fallbacks.
	 *
	 * @param int $attachment_id Attachment ID.
	 * @return string
	 */
	private function get_attachment_alt_text( $attachment_id ) {
		$attachment_alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
		if ( is_string( $attachment_alt ) && '' !== $attachment_alt ) {
			return sanitize_text_field( $attachment_alt );
		}

		$caption = $this->get_attachment_caption_text( $attachment_id );
		if ( '' !== $caption ) {
			return $caption;
		}

		$title = get_the_title( $attachment_id );
		if ( is_string( $title ) ) {
			return sanitize_text_field( $title );
		}

		return '';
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
		return min( 120, max( 6, absint( $duration ) ) );
	}
}
