<?php
/**
 * BWE Steps widget: numbered steps in a dark row, or a checklist with icons and a button.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Design_Section;

defined( 'ABSPATH' ) || exit;

class Home_Process extends Design_Section {

	protected function slug() {
		return 'home-process';
	}

	public function get_title() {
		return esc_html__( 'BWE Steps', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-number-field';
	}

	public function get_keywords() {
		return array( 'bwe', 'steps', 'process', 'how it works', 'checklist', 'guide' );
	}

	public function designs() {
		return array(
			'row'       => array(
				'label'   => __( '1. Dark row of numbered steps', 'elementor-widget' ),
				'file'    => 'template.html',
				'targets' => array(
					'eyebrow'    => array( 'bwe/process', 'eyebrow' ),
					'title'      => array( 'bwe/process', 'title' ),
					'headingTag' => array( 'bwe/process', 'headingTag' ),
					'intro'      => array( 'bwe/process', 'intro' ),
				),
				'child'   => 'bwe/step',
				'map'     => array( 'n' => 'n', 'title' => 'title', 'text' => 'text' ),
				'items'   => '.bwex-num__item',
			),
			'checklist' => array(
				'label'   => __( '2. Light checklist with icons and a button', 'elementor-widget' ),
				'file'    => 'design-checklist.html',
				'targets' => array(
					'eyebrow' => array( 'bwe/guide', 'eyebrow' ),
					'title'   => array( 'bwe/guide', 'title' ),
					'intro'   => array( 'bwe/guide', 'intro' ),
					'btnText' => array( 'bwe/guide', 'btnText' ),
					'btnUrl'  => array( 'bwe/guide', 'btnUrl' ),
					'note'    => array( 'bwe/guide', 'note' ),
				),
				'child'   => 'bwe/step',
				'map'     => array( 'title' => 'title', 'text' => 'text' ),
				'band'    => array( 'elementor elementor-517 bwe-h2x bwe-sec', 'elementor-element elementor-element-1001dd3 e-con-full bwe-home bwex e-flex e-con e-parent' ),
				'items'   => '.bwex-num__item',
			),
		);
	}

	public function shared_fields() {
		return array(
			array( 'eyebrow', __( 'Small label above the heading', 'elementor-widget' ), 'text' ),
			array( 'title', __( 'Heading', 'elementor-widget' ), 'area', array( 'description' => __( 'Put *stars* around words to highlight them.', 'elementor-widget' ) ) ),
			array( 'headingTag', __( 'Heading level (for SEO)', 'elementor-widget' ), 'select', array( 'options' => array( '' => __( 'Default', 'elementor-widget' ), 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'div' => __( 'Plain text (no heading)', 'elementor-widget' ) ) ) ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'area' ),
			array( 'btnText', __( 'Button text', 'elementor-widget' ), 'text' ),
			array( 'btnUrl', __( 'Button link', 'elementor-widget' ), 'url' ),
			array( 'note', __( 'Note under the button', 'elementor-widget' ), 'area' ),
		);
	}

	public function shared_repeater() {
		return array(
			'id'     => 'steps',
			'label'  => __( 'Steps', 'elementor-widget' ),
			'fields' => array(
				array( 'n', __( 'Step number', 'elementor-widget' ), 'text' ),
				array( 'title', __( 'Step title', 'elementor-widget' ), 'text' ),
				array( 'text', __( 'Step text', 'elementor-widget' ), 'area' ),
			),
		);
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-process, section.bwex-section', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-h2 h2, .bwex-h2 h2, section h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-h2 h2 em, section h2 em' ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'text', '.bwex-intro p' ),
			array( 'grid', __( 'Step layout (columns and gaps)', 'elementor-widget' ), 'grid', '.bwex-process ol.bwex-num, ol.bwex-num' ),
			array( 'card', __( 'Step box', 'elementor-widget' ), 'box', '.bwex-process ol.bwex-num > li.bwex-num__item, ol.bwex-num > li.bwex-num__item' ),
			array( 'number', __( 'Step number', 'elementor-widget' ), 'text', '.bwex-process .bwex-num__item .bwex-num__n' ),
			array( 'step_title', __( 'Step title', 'elementor-widget' ), 'text', '.bwex-process .bwex-num__item .bwex-num__title, .bwex-num__item .bwex-num__title' ),
			array( 'step_text', __( 'Step text', 'elementor-widget' ), 'text', '.bwex-process .bwex-num__item .bwex-num__text p, .bwex-num__item .bwex-num__text p' ),
			array( 'button', __( 'Button', 'elementor-widget' ), 'button', 'section .bwex-btn a' ),
		);
	}
}
