<?php
/**
 * BWE Portfolio Grid widget (design taken from page 841).
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;

defined( 'ABSPATH' ) || exit;

class Section_Portfolio extends Home_Section {

	protected function slug() {
		return 'section-portfolio';
	}

	public function get_title() {
		return esc_html__( 'BWE Portfolio Grid', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-gallery-justified';
	}

	public function band() {
		return array( 'elementor elementor-517 bwe-h2x bwe-sec', 'elementor-element elementor-element-1001dd3 e-con-full bwe-home bwex e-flex e-con e-parent' );
	}

	public function content() {
		return array(
			'text' => array( __( 'Heading and intro', 'elementor-widget' ), array(
					array( 'showEyebrow', __( 'Show the small label', 'elementor-widget' ), 'switch', array( 'bwe/work', 'showEyebrow', 0 ) ),
					array( 'eyebrow', __( 'Small label above the heading', 'elementor-widget' ), 'text', array( 'bwe/work', 'eyebrow', 0 ) ),
					array( 'title', __( 'Heading', 'elementor-widget' ), 'area', array( 'bwe/work', 'title', 0 ), array(
							'description' => __( 'Put *stars* around words to highlight them.', 'elementor-widget' ),
						) ),
					array( 'headingTag', __( 'Heading level (for SEO)', 'elementor-widget' ), 'select', array( 'bwe/work', 'headingTag', 0 ), array(
							'options' => array(
								'' => __( 'Default', 'elementor-widget' ),
								'h1' => 'H1',
								'h2' => 'H2',
								'h3' => 'H3',
								'div' => __( 'Plain text (no heading)', 'elementor-widget' ),
							),
							'description' => __( 'Use one H1 per page.', 'elementor-widget' ),
						) ),
					array( 'showIntro', __( 'Show the intro text', 'elementor-widget' ), 'switch', array( 'bwe/work', 'showIntro', 0 ) ),
					array( 'intro', __( 'Intro text', 'elementor-widget' ), 'area', array( 'bwe/work', 'intro', 0 ) ),
					array( 'split', __( 'Intro beside the heading', 'elementor-widget' ), 'switch', array( 'bwe/work', 'split', 0 ) ),
				) ),
		);
	}

	public function repeaters() {
		return array(
			'projects' => array(
				'label' => __( 'Projects', 'elementor-widget' ),
				'title' => 'title',
				'child' => 'bwe/work-item',
				'fields' => array(
					array( 'num', __( 'Number', 'elementor-widget' ), 'text', array( 'num' ) ),
					array( 'title', __( 'Project name', 'elementor-widget' ), 'text', array( 'title' ) ),
					array( 'tag', __( 'Small tag', 'elementor-widget' ), 'text', array( 'tag' ) ),
					array( 'text', __( 'Description', 'elementor-widget' ), 'area', array( 'text' ) ),
					array( 'url', __( 'Project link', 'elementor-widget' ), 'url', array( 'url' ), array( 'newtab' => 'newTab' ) ),
					array( 'imageUrl', __( 'Screenshot', 'elementor-widget' ), 'image', array( 'imageUrl' ) ),
					array( 'imageAlt', __( 'Picture description (for SEO)', 'elementor-widget' ), 'text', array( 'imageAlt' ) ),
				),
			),
		);
	}

	public function animation_items() {
		return '.bwex-work__item';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-sites-section, section.bwex-section', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-h2 h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-h2 h2 em' ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'text', '.bwex-intro p' ),
			array( 'grid', __( 'Project layout (columns and gaps)', 'elementor-widget' ), 'grid', '.bwex-work__grid', array( 'force_grid' => true ) ),
			array( 'card', __( 'Project box', 'elementor-widget' ), 'box', '.bwex-work__grid > .bwex-work__item' ),
			array( 'image', __( 'Screenshot', 'elementor-widget' ), 'image', '.bwex-work__shot img' ),
			array( 'name', __( 'Project name', 'elementor-widget' ), 'text', '.bwex-work__item .bwex-work__title, .bwex-work__item .bwex-work__title a' ),
			array( 'number', __( 'Project number', 'elementor-widget' ), 'text', '.bwex-work__item .bwex-work__num' ),
			array( 'tag', __( 'Small tag', 'elementor-widget' ), 'text', '.bwex-work__item .bwex-work__tag' ),
			array( 'desc', __( 'Description', 'elementor-widget' ), 'text', '.bwex-work__item .bwex-work__text' ),
		);
	}
}
