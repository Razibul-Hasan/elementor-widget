<?php
/**
 * BWE Price List widget (design taken from page 839).
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;

defined( 'ABSPATH' ) || exit;

class Section_Price_List extends Home_Section {

	protected function slug() {
		return 'section-price-list';
	}

	public function get_title() {
		return esc_html__( 'BWE Price List', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-price-list';
	}

	public function band() {
		return array( 'elementor elementor-517 bwe-h2x bwe-prx', 'elementor-element elementor-element-1001dd3 e-con-full bwe-home bwex e-flex e-con e-parent' );
	}

	public function content() {
		return array(
			'text' => array( __( 'Heading and intro', 'elementor-widget' ), array(
					array( 'showEyebrow', __( 'Show the small label', 'elementor-widget' ), 'switch', array( 'bwe/price-section', 'showEyebrow', 0 ) ),
					array( 'eyebrow', __( 'Small label above the heading', 'elementor-widget' ), 'text', array( 'bwe/price-section', 'eyebrow', 0 ) ),
					array( 'title', __( 'Heading', 'elementor-widget' ), 'area', array( 'bwe/price-section', 'title', 0 ), array(
							'description' => __( 'Put *stars* around words to highlight them.', 'elementor-widget' ),
						) ),
					array( 'headingTag', __( 'Heading level (for SEO)', 'elementor-widget' ), 'select', array( 'bwe/price-section', 'headingTag', 0 ), array(
							'options' => array(
								'' => __( 'Default', 'elementor-widget' ),
								'h1' => 'H1',
								'h2' => 'H2',
								'h3' => 'H3',
								'div' => __( 'Plain text (no heading)', 'elementor-widget' ),
							),
							'description' => __( 'Use one H1 per page.', 'elementor-widget' ),
						) ),
					array( 'showIntro', __( 'Show the intro text', 'elementor-widget' ), 'switch', array( 'bwe/price-section', 'showIntro', 0 ) ),
					array( 'intro', __( 'Intro text', 'elementor-widget' ), 'area', array( 'bwe/price-section', 'intro', 0 ) ),
					array( 'split', __( 'Intro beside the heading', 'elementor-widget' ), 'switch', array( 'bwe/price-section', 'split', 0 ) ),
				) ),
		);
	}

	public function repeaters() {
		return array(
			'cards' => array(
				'label' => __( 'Price boxes', 'elementor-widget' ),
				'title' => 'title',
				'child' => 'bwe/price-card',
				'fields' => array(
					array( 'chip', __( 'Small label', 'elementor-widget' ), 'text', array( 'chip' ) ),
					array( 'title', __( 'Title', 'elementor-widget' ), 'text', array( 'title' ) ),
					array( 'titleUrl', __( 'Title link', 'elementor-widget' ), 'url', array( 'titleUrl' ) ),
					array( 'text', __( 'Text', 'elementor-widget' ), 'area', array( 'text' ) ),
					array( 'rows', __( 'Prices', 'elementor-widget' ), 'rows', array( 'rows' ) ),
					array( 'price', __( 'Bottom price line', 'elementor-widget' ), 'text', array( 'price' ) ),
					array( 'btnText', __( 'Button text', 'elementor-widget' ), 'text', array( 'btnText' ) ),
					array( 'btnUrl', __( 'Button link', 'elementor-widget' ), 'url', array( 'btnUrl' ), array( 'newtab' => 'btnNewTab' ) ),
					array( 'cardId', __( 'Anchor name (for #links)', 'elementor-widget' ), 'text', array( 'cardId' ) ),
				),
			),
		);
	}

	public function animation_items() {
		return '.bwex-plist > li, .bwex-planw';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-section', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-h2 h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-h2 h2 em' ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'text', '.bwex-intro p' ),
			array( 'grid', __( 'Box layout (columns and gaps)', 'elementor-widget' ), 'grid', '.bwex-plats' ),
			array( 'card', __( 'Price box', 'elementor-widget' ), 'box', '.bwex-plat' ),
			array( 'chip', __( 'Small label on box', 'elementor-widget' ), 'text', '.bwex-plat .bwex-plat__chip' ),
			array( 'card_title', __( 'Box title', 'elementor-widget' ), 'text', '.bwex-plat h3, .bwex-plat h3 a' ),
			array( 'card_text', __( 'Box text', 'elementor-widget' ), 'text', '.bwex-plat .bwex-plat__text p' ),
			array( 'row', __( 'Price rows', 'elementor-widget' ), 'text', '.bwex-plat li, .bwex-plat li span, .bwex-plat li a' ),
			array( 'amount', __( 'Amounts', 'elementor-widget' ), 'text', '.bwex-plat li strong' ),
			array( 'price', __( 'Bottom price line', 'elementor-widget' ), 'text', '.bwex-plat .bwex-plat__price' ),
			array( 'button', __( 'Button', 'elementor-widget' ), 'button', '.bwex-plat .bwex-plat__foot a' ),
		);
	}
}
