<?php
/**
 * BWE Text and Picture widget (design taken from page 512).
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;

defined( 'ABSPATH' ) || exit;

class Section_Text_Image extends Home_Section {

	protected function slug() {
		return 'section-text-image';
	}

	public function get_title() {
		return esc_html__( 'BWE Text and Picture', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-image-box';
	}

	public function band() {
		return array( 'elementor elementor-517 bwe-h2x bwe-sec', 'elementor-element elementor-element-1001dd3 e-con-full bwe-home bwex e-flex e-con e-parent' );
	}

	public function content() {
		return array(
			'text' => array( __( 'Text and button', 'elementor-widget' ), array(
					array( 'eyebrow', __( 'Small label above the heading', 'elementor-widget' ), 'inner', array( 'core/paragraph', '', 0 ) ),
					array( 'title', __( 'Heading', 'elementor-widget' ), 'inner', array( 'core/heading', '', 0 ) ),
					array( 'lead', __( 'Text', 'elementor-widget' ), 'inner', array( 'core/paragraph@text-image-lead--paragraph', '', 0 ) ),
					array( 'button_text', __( 'Button text', 'elementor-widget' ), 'text', array( 'core/button', '', 0 ) ),
					array( 'button_url', __( 'Button link', 'elementor-widget' ), 'url', array( 'core/button', '', 0 ) ),
					array( 'anchor', __( 'Anchor name (for #links)', 'elementor-widget' ), 'text', array( 'bwe/section', 'anchor', 0 ), array(
							'description' => __( 'Use a different name for each section on a page.', 'elementor-widget' ),
						) ),
				) ),
			'picture' => array( __( 'Picture', 'elementor-widget' ), array(
					array( 'picture', __( 'Picture', 'elementor-widget' ), 'picture', array( 'core/image', '', 0 ) ),
					array( 'picture_alt', __( 'Picture description (for SEO)', 'elementor-widget' ), 'alt', array( 'core/image', '', 0 ) ),
				) ),
		);
	}

	public function animation_items() {
		return '';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-split', array( 'content' => '.bwex-wrap' ) ),
			array( 'grid', __( 'Columns and gap', 'elementor-widget' ), 'grid', '.bwex-split .bwex-split__grid' ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-split .bwex-eyebrow p, .bwex-split__copy > div:first-child p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-split h2' ),
			array( 'lead', __( 'Text', 'elementor-widget' ), 'text', '.bwex-split .bwex-split__lead' ),
			array( 'button', __( 'Button', 'elementor-widget' ), 'button', '.bwex-split .bwex-btn a' ),
			array( 'picture', __( 'Picture', 'elementor-widget' ), 'image', '.bwex-split .bwex-split__img img' ),
		);
	}
}
