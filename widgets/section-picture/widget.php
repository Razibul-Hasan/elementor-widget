<?php
/**
 * BWE Large Picture widget (design taken from page 941).
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;

defined( 'ABSPATH' ) || exit;

class Section_Picture extends Home_Section {

	protected function slug() {
		return 'section-picture';
	}

	public function get_title() {
		return esc_html__( 'BWE Large Picture', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-image';
	}

	public function band() {
		return array( 'elementor elementor-517 bwe-h2x bwe-sec', 'elementor-element elementor-element-1001dd3 e-con-full bwe-home bwex e-flex e-con e-parent' );
	}

	public function content() {
		return array(
			'desktop' => array( __( 'Picture for computers and tablets', 'elementor-widget' ), array(
					array( 'desktop', __( 'Picture', 'elementor-widget' ), 'picture', array( 'bwe/media', '', 0 ) ),
					array( 'desktop_alt', __( 'Picture description (for SEO)', 'elementor-widget' ), 'text', array( 'bwe/media', 'alt', 0 ) ),
				) ),
			'phone' => array( __( 'Picture for phones', 'elementor-widget' ), array(
					array( 'phone', __( 'Picture', 'elementor-widget' ), 'picture', array( 'bwe/media', '', 1 ) ),
					array( 'phone_alt', __( 'Picture description (for SEO)', 'elementor-widget' ), 'text', array( 'bwe/media', 'alt', 1 ) ),
					array( 'anchor', __( 'Anchor name (for #links)', 'elementor-widget' ), 'text', array( 'bwe/section', 'anchor', 0 ), array(
							'description' => __( 'Use a different name for each section on a page.', 'elementor-widget' ),
						) ),
				) ),
		);
	}

	public function animation_items() {
		return '';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-media', array( 'content' => '.bwex-wrap' ) ),
			array( 'picture', __( 'Picture', 'elementor-widget' ), 'image', '.bwex-media img' ),
		);
	}
}
