<?php
/**
 * BWE About a Person widget (design taken from page 521).
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;

defined( 'ABSPATH' ) || exit;

class Section_Founder extends Home_Section {

	protected function slug() {
		return 'section-founder';
	}

	public function get_title() {
		return esc_html__( 'BWE About a Person', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-person';
	}

	public function band() {
		return array( 'bwe-wfu bwe-ctx', 'bwe-home bwex' );
	}

	public function content() {
		return array(
			'text' => array( __( 'Heading and text', 'elementor-widget' ), array(
					array( 'eyebrow', __( 'Small label above the heading', 'elementor-widget' ), 'text', array( 'bwe/about', 'eyebrow', 0 ) ),
					array( 'title', __( 'Heading', 'elementor-widget' ), 'area', array( 'bwe/about', 'title', 0 ), array(
							'description' => __( 'Put *stars* around words to highlight them.', 'elementor-widget' ),
						) ),
					array( 'headingTag', __( 'Heading level (for SEO)', 'elementor-widget' ), 'select', array( 'bwe/about', 'headingTag', 0 ), array(
							'options' => array(
								'' => __( 'Default', 'elementor-widget' ),
								'h1' => 'H1',
								'h2' => 'H2',
								'h3' => 'H3',
								'div' => __( 'Plain text (no heading)', 'elementor-widget' ),
							),
							'description' => __( 'Use one H1 per page.', 'elementor-widget' ),
						) ),
					array( 'lead', __( 'Intro text', 'elementor-widget' ), 'area', array( 'bwe/about', 'lead', 0 ) ),
					array( 'more', __( 'More paragraphs (one per line)', 'elementor-widget' ), 'lines', array( 'bwe/about', 'more', 0 ) ),
				) ),
			'card' => array( __( 'Contact card', 'elementor-widget' ), array(
					array( 'cardTitle', __( 'Card heading', 'elementor-widget' ), 'text', array( 'bwe/about', 'cardTitle', 0 ) ),
					array( 'checks', __( 'List', 'elementor-widget' ), 'list', array( 'core/list', '', 0 ) ),
					array( 'btnText', __( 'Button text', 'elementor-widget' ), 'text', array( 'bwe/about', 'btnText', 0 ) ),
					array( 'btnUrl', __( 'Button link', 'elementor-widget' ), 'url', array( 'bwe/about', 'btnUrl', 0 ), array( 'newtab' => 'btnNewTab' ) ),
				) ),
		);
	}

	public function animation_items() {
		return '.bwex-checks > li';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-about', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-about .bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-about__copy h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-about__copy h2 em' ),
			array( 'lead', __( 'Text', 'elementor-widget' ), 'text', '.bwex-about__copy p:not(.wp-block-button p)' ),
			array( 'grid', __( 'Columns and gap', 'elementor-widget' ), 'grid', '.bwex-about .bwex-about__grid' ),
			array( 'card', __( 'Card box', 'elementor-widget' ), 'box', '.bwex-about .bwex-about__card' ),
			array( 'card_title', __( 'Card heading', 'elementor-widget' ), 'text', '.bwex-about__card h3' ),
			array( 'checks', __( 'List items', 'elementor-widget' ), 'text', '.bwex-about__card ul li, .bwex-about__card ul li a' ),
			array( 'button', __( 'Button', 'elementor-widget' ), 'button', '.bwex-about__card .wp-block-button a, .bwex-about__card .bwex-btn a' ),
		);
	}
}
