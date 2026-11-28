<?php
/**
 * BWE About (text + checklist card) widget.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;

defined( 'ABSPATH' ) || exit;

class Home_About extends Home_Section {

	protected function slug() {
		return 'home-about';
	}

	public function get_title() {
		return esc_html__( 'BWE About (text + checklist card)', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-info-box';
	}

	public function content() {
		return array(
			'text' => array( __( 'Heading and text', 'elementor-widget' ), array(
					array( 'eyebrow', __( 'Small label above the heading', 'elementor-widget' ), 'inner', array( 'core/paragraph', '', 0 ) ),
					array( 'title', __( 'Heading', 'elementor-widget' ), 'inner', array( 'core/heading', '', 0 ) ),
					array( 'lead', __( 'Intro text', 'elementor-widget' ), 'inner', array( 'core/paragraph', '', 1 ) ),
					array( 'text1', __( 'More text: paragraph 1', 'elementor-widget' ), 'inner', array( 'core/paragraph', '', 2 ) ),
					array( 'text2', __( 'More text: paragraph 2', 'elementor-widget' ), 'inner', array( 'core/paragraph', '', 3 ) ),
				) ),
			'card' => array( __( 'Checklist card', 'elementor-widget' ), array(
					array( 'card_title', __( 'Card heading', 'elementor-widget' ), 'inner', array( 'core/heading', '', 1 ) ),
					array( 'checks', __( 'Checklist', 'elementor-widget' ), 'list', array( 'core/list', '', 0 ) ),
					array( 'button_text', __( 'Button text', 'elementor-widget' ), 'text', array( 'core/button', '', 0 ) ),
					array( 'button_url', __( 'Button link', 'elementor-widget' ), 'url', array( 'core/button', '', 0 ) ),
				) ),
		);
	}

	public function animation_items() {
		return '.bwex-checks > li';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-about', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-about__copy .bwex-h2 h2' ),
			array( 'lead', __( 'Intro text', 'elementor-widget' ), 'text', '.bwex-about__lead p' ),
			array( 'text', __( 'More text', 'elementor-widget' ), 'text', '.bwex-about__more p.bwex-about__text' ),
			array( 'text_link', __( 'Links in the text', 'elementor-widget' ), 'text', '.bwex-about__more p.bwex-about__text a', array( 'hover' => true ) ),
			array( 'grid', __( 'Columns and gap', 'elementor-widget' ), 'grid', '.bwex-about .bwex-about__grid' ),
			array( 'card', __( 'Checklist card box', 'elementor-widget' ), 'box', '.bwex-about .bwex-about__card' ),
			array( 'card_title', __( 'Card heading', 'elementor-widget' ), 'text', '.bwex-about__card .bwex-h3 h3' ),
			array( 'checks', __( 'Checklist items', 'elementor-widget' ), 'text', '.bwex-about__card ul.bwex-checks li' ),
			array( 'button', __( 'Button', 'elementor-widget' ), 'button', '.bwex-about__card .bwex-btn a' ),
		);
	}
}
