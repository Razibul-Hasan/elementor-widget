<?php
/**
 * BWE Call to Action widget.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;

defined( 'ABSPATH' ) || exit;

class Home_Cta extends Home_Section {

	protected function slug() {
		return 'home-cta';
	}

	public function get_title() {
		return esc_html__( 'BWE Call to Action', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-call-to-action';
	}

	public function content() {
		return array(
			'text' => array( __( 'Heading and text', 'elementor-widget' ), array(
					array( 'showEyebrow', __( 'Show the small label', 'elementor-widget' ), 'switch', array( 'bwe/cta', 'showEyebrow', 0 ) ),
					array( 'eyebrow', __( 'Small label above the heading', 'elementor-widget' ), 'text', array( 'bwe/cta', 'eyebrow', 0 ) ),
					array( 'title', __( 'Heading', 'elementor-widget' ), 'area', array( 'bwe/cta', 'title', 0 ), array(
							'description' => __( 'Put *stars* around words to highlight them.', 'elementor-widget' ),
						) ),
					array( 'headingTag', __( 'Heading level (for SEO)', 'elementor-widget' ), 'select', array( 'bwe/cta', 'headingTag', 0 ), array(
							'options' => array(
								'' => __( 'Default', 'elementor-widget' ),
								'h1' => 'H1',
								'h2' => 'H2',
								'h3' => 'H3',
								'div' => __( 'Plain text (no heading)', 'elementor-widget' ),
							),
							'description' => __( 'Use one H1 per page.', 'elementor-widget' ),
						) ),
					array( 'lead', __( 'Text', 'elementor-widget' ), 'area', array( 'bwe/cta', 'lead', 0 ) ),
				) ),
			'buttons' => array( __( 'Buttons', 'elementor-widget' ), array(
					array( 'btn1Text', __( 'Button 1 text', 'elementor-widget' ), 'text', array( 'bwe/cta', 'btn1Text', 0 ) ),
					array( 'btn1Url', __( 'Button 1 link', 'elementor-widget' ), 'url', array( 'bwe/cta', 'btn1Url', 0 ), array( 'newtab' => 'btn1NewTab' ) ),
					array( 'showBtn2', __( 'Show button 2', 'elementor-widget' ), 'switch', array( 'bwe/cta', 'showBtn2', 0 ), array( 'separator' => 'before' ) ),
					array( 'btn2Text', __( 'Button 2 text', 'elementor-widget' ), 'text', array( 'bwe/cta', 'btn2Text', 0 ), array( 'condition' => array( 'showBtn2' => 'yes' ) ) ),
					array( 'btn2Url', __( 'Button 2 link', 'elementor-widget' ), 'url', array( 'bwe/cta', 'btn2Url', 0 ), array( 'newtab' => 'btn2NewTab', 'condition' => array( 'showBtn2' => 'yes' ) ) ),
				) ),
			'bottom' => array( __( 'Chat line and note', 'elementor-widget' ), array(
					array( 'showChat', __( 'Show the chat line', 'elementor-widget' ), 'switch', array( 'bwe/cta', 'showChat', 0 ) ),
					array( 'chat', __( 'Chat line', 'elementor-widget' ), 'area', array( 'bwe/cta', 'chat', 0 ), array( 'condition' => array( 'showChat' => 'yes' ) ) ),
					array( 'showNote', __( 'Show the small note', 'elementor-widget' ), 'switch', array( 'bwe/cta', 'showNote', 0 ) ),
					array( 'note', __( 'Small note', 'elementor-widget' ), 'text', array( 'bwe/cta', 'note', 0 ), array( 'condition' => array( 'showNote' => 'yes' ) ) ),
				) ),
		);
	}

	public function animation_items() {
		return '.bwe-btn';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwe-final' ),
			array( 'panel', __( 'Dark panel', 'elementor-widget' ), 'box', '.bwe-final .bwe-final__box' ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwe-final .bwe-eyebrow' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwe-final .bwe-final__box h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwe-final .bwe-final__box h2 em' ),
			array( 'lead', __( 'Text', 'elementor-widget' ), 'text', '.bwe-final .bwe-lead' ),
			array( 'button1', __( 'Button 1', 'elementor-widget' ), 'button', '.bwe-final .bwe-btn--primary a' ),
			array( 'button2', __( 'Button 2', 'elementor-widget' ), 'button', '.bwe-final .bwe-btn--ghost a' ),
			array( 'chat_box', __( 'Chat line box', 'elementor-widget' ), 'box', '.bwe-final .bwe-final__chat' ),
			array( 'chat', __( 'Chat line text', 'elementor-widget' ), 'text', '.bwe-final .bwe-final__chat, .bwe-final .bwe-final__chat span' ),
			array( 'chat_button', __( 'Chat button', 'elementor-widget' ), 'button', '.bwe-final .bwe-final__chat a' ),
			array( 'note', __( 'Small note', 'elementor-widget' ), 'text', '.bwe-final .bwe-final__note' ),
		);
	}
}
