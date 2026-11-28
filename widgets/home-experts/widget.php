<?php
/**
 * BWE Image Cards (2–3 columns) widget.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;

defined( 'ABSPATH' ) || exit;

class Home_Experts extends Home_Section {

	protected function slug() {
		return 'home-experts';
	}

	public function get_title() {
		return esc_html__( 'BWE Image Cards (2–3 columns)', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-image-box';
	}

	public function content() {
		return array(
			'text' => array( __( 'Heading and intro', 'elementor-widget' ), array(
					array( 'eyebrow', __( 'Small label above the heading', 'elementor-widget' ), 'text', array( 'bwe/section-head', 'eyebrow', 0 ) ),
					array( 'title', __( 'Heading', 'elementor-widget' ), 'area', array( 'bwe/section-head', 'title', 0 ), array(
							'description' => __( 'Put *stars* around words to highlight them.', 'elementor-widget' ),
						) ),
					array( 'headingTag', __( 'Heading level (for SEO)', 'elementor-widget' ), 'select', array( 'bwe/section-head', 'headingTag', 0 ), array(
							'options' => array(
								'' => __( 'Default', 'elementor-widget' ),
								'h1' => 'H1',
								'h2' => 'H2',
								'h3' => 'H3',
								'div' => __( 'Plain text (no heading)', 'elementor-widget' ),
							),
							'description' => __( 'Use one H1 per page.', 'elementor-widget' ),
						) ),
					array( 'intro', __( 'Intro text', 'elementor-widget' ), 'area', array( 'bwe/section-head', 'intro', 0 ) ),
				) ),
		);
	}

	public function repeaters() {
		return array(
			'cards' => array(
				'label' => __( 'Cards', 'elementor-widget' ),
				'title' => 'title',
				'child' => 'bwe/platform-card',
				'fields' => array(
					array( 'imageUrl', __( 'Picture', 'elementor-widget' ), 'image', array( 'imageUrl' ) ),
					array( 'imageAlt', __( 'Picture description (for SEO)', 'elementor-widget' ), 'text', array( 'imageAlt' ) ),
					array( 'badge', __( 'Corner badge (optional)', 'elementor-widget' ), 'text', array( 'badge' ) ),
					array( 'chip', __( 'Small label', 'elementor-widget' ), 'text', array( 'chip' ) ),
					array( 'title', __( 'Card title', 'elementor-widget' ), 'text', array( 'title' ) ),
					array( 'titleUrl', __( 'Title link', 'elementor-widget' ), 'url', array( 'titleUrl' ) ),
					array( 'text', __( 'Card text', 'elementor-widget' ), 'area', array( 'text' ) ),
					array( 'checks', __( 'Checklist', 'elementor-widget' ), 'list', array( 'core/list', '', 0 ) ),
					array( 'price', __( 'Price line', 'elementor-widget' ), 'text', array( 'price' ) ),
					array( 'btnText', __( 'Button text', 'elementor-widget' ), 'text', array( 'btnText' ) ),
					array( 'btnUrl', __( 'Button link', 'elementor-widget' ), 'url', array( 'btnUrl' ), array( 'newtab' => 'btnNewTab' ) ),
				),
			),
		);
	}

	public function animation_items() {
		return '.bwex-platw';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-services', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-h2 h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-h2 h2 em' ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'text', '.bwex-intro p' ),
			array( 'grid', __( 'Card layout (columns and gaps)', 'elementor-widget' ), 'grid', '.bwex-plats.bwex-plats' ),
			array( 'card', __( 'Card box', 'elementor-widget' ), 'box', '.bwex-plat' ),
			array( 'image', __( 'Picture', 'elementor-widget' ), 'image', '.bwex-plat .bwex-plat__img img' ),
			array( 'chip', __( 'Small label on card', 'elementor-widget' ), 'text', '.bwex-plat .bwex-plat__chip' ),
			array( 'card_title', __( 'Card title', 'elementor-widget' ), 'text', '.bwex-plat .bwex-h3 h3, .bwex-plat .bwex-h3 h3 a' ),
			array( 'card_text', __( 'Card text', 'elementor-widget' ), 'text', '.bwex-plat .bwex-plat__text p' ),
			array( 'checks', __( 'Checklist items', 'elementor-widget' ), 'text', '.bwex-plat ul.bwex-checks li, .bwex-plat ul.bwex-checks li a' ),
			array( 'price', __( 'Price line', 'elementor-widget' ), 'text', '.bwex-plat .bwex-plat__price' ),
			array( 'button', __( 'Card button', 'elementor-widget' ), 'button', '.bwex-plat .bwex-plat__foot .bwex-btn a' ),
		);
	}
}
