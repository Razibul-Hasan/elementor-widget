<?php
/**
 * Info Card widget (PHP only).
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Control_Media;
use Elementor\Group_Control_Typography;
use Elementor\Utils;

defined( 'ABSPATH' ) || exit;

/**
 * Image, title, text and link.
 */
class Info_Card extends Widget_Base {

	protected function slug() {
		return 'info-card';
	}

	public function get_title() {
		return esc_html__( 'Info Card', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-info-box';
	}

	protected function register_controls() {
		$this->start_controls_section(
			'content',
			array( 'label' => esc_html__( 'Content', 'elementor-widget' ) )
		);

		$this->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'elementor-widget' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => Utils::get_placeholder_image_src() ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Title', 'elementor-widget' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Card title', 'elementor-widget' ),
			)
		);

		$this->add_control(
			'description',
			array(
				'label'   => esc_html__( 'Description', 'elementor-widget' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Say something about this card.', 'elementor-widget' ),
			)
		);

		$this->add_control(
			'link',
			array(
				'label' => esc_html__( 'Link', 'elementor-widget' ),
				'type'  => Controls_Manager::URL,
			)
		);

		$this->add_control(
			'link_text',
			array(
				'label'   => esc_html__( 'Link text', 'elementor-widget' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Read more', 'elementor-widget' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style',
			array(
				'label' => esc_html__( 'Title', 'elementor-widget' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Color', 'elementor-widget' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .bweew-info-card__title' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .bweew-info-card__title',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		echo '<div class="bweew-info-card">';

		if ( ! empty( $settings['image']['url'] ) ) {
			printf(
				'<img class="bweew-info-card__image" src="%1$s" alt="%2$s" loading="lazy">',
				esc_url( $settings['image']['url'] ),
				esc_attr( Control_Media::get_image_alt( $settings['image'] ) )
			);
		}

		printf( '<h3 class="bweew-info-card__title">%s</h3>', esc_html( $settings['title'] ) );
		printf( '<p class="bweew-info-card__text">%s</p>', esc_html( $settings['description'] ) );

		if ( ! empty( $settings['link']['url'] ) ) {
			$this->add_link_attributes( 'link', $settings['link'] );
			$this->add_render_attribute( 'link', 'class', 'bweew-info-card__link' );

			echo '<a ';
			$this->print_render_attribute_string( 'link' );
			printf( '>%s</a>', esc_html( $settings['link_text'] ) );
		}

		echo '</div>';
	}
}
