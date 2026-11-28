<?php
/**
 * BWE Contact Form Section widget (design taken from page 1115).
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;

defined( 'ABSPATH' ) || exit;

class Section_Contact extends Home_Section {

	protected function slug() {
		return 'section-contact';
	}

	public function get_title() {
		return esc_html__( 'BWE Contact Form Section', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	public function band() {
		return array( 'elementor elementor-517 bwe-h2x bwe-wfu', 'elementor-element elementor-element-1001dd3 e-con-full bwe-home bwex e-flex e-con e-parent' );
	}

	public function content() {
		return array(
			'text' => array( __( 'Heading and intro', 'elementor-widget' ), array(
					array( 'showEyebrow', __( 'Show the small label', 'elementor-widget' ), 'switch', array( 'bwe/contact-form', 'showEyebrow', 0 ) ),
					array( 'eyebrow', __( 'Small label above the heading', 'elementor-widget' ), 'text', array( 'bwe/contact-form', 'eyebrow', 0 ) ),
					array( 'title', __( 'Heading', 'elementor-widget' ), 'area', array( 'bwe/contact-form', 'title', 0 ), array(
							'description' => __( 'Put *stars* around words to highlight them.', 'elementor-widget' ),
						) ),
					array( 'headingTag', __( 'Heading level (for SEO)', 'elementor-widget' ), 'select', array( 'bwe/contact-form', 'headingTag', 0 ), array(
							'options' => array(
								'' => __( 'Default', 'elementor-widget' ),
								'h1' => 'H1',
								'h2' => 'H2',
								'h3' => 'H3',
								'div' => __( 'Plain text (no heading)', 'elementor-widget' ),
							),
							'description' => __( 'Use one H1 per page.', 'elementor-widget' ),
						) ),
					array( 'showIntro', __( 'Show the intro text', 'elementor-widget' ), 'switch', array( 'bwe/contact-form', 'showIntro', 0 ) ),
					array( 'intro', __( 'Intro text', 'elementor-widget' ), 'area', array( 'bwe/contact-form', 'intro', 0 ) ),
					array( 'split', __( 'Intro beside the heading', 'elementor-widget' ), 'switch', array( 'bwe/contact-form', 'split', 0 ) ),
				) ),
			'form' => array( __( 'Form', 'elementor-widget' ), array(
					array( 'form', __( 'Form shortcode', 'elementor-widget' ), 'text', array( 'bwe/contact-form', 'form', 0 ), array(
							'description' => __( 'Paste the shortcode of any Contact Form 7 form.', 'elementor-widget' ),
						) ),
					array( 'note', __( 'Note under the intro', 'elementor-widget' ), 'area', array( 'bwe/contact-form', 'note', 0 ) ),
				) ),
		);
	}

	public function animation_items() {
		return '';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-wfu-form', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-h2 h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-h2 h2 em' ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'text', '.bwex-intro p' ),
			array( 'card', __( 'Form box', 'elementor-widget' ), 'box', '.bwe-form-card' ),
			array( 'label', __( 'Field labels', 'elementor-widget' ), 'text', '.bwe-form-card label' ),
			array( 'submit', __( 'Send button', 'elementor-widget' ), 'button', '.bwe-form-card input[type=submit]' ),
			array( 'note', __( 'Note', 'elementor-widget' ), 'text', '.bwex-wfu-form p:has(> a[href^="mailto"])' ),
		);
	}
}
