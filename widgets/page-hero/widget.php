<?php
/**
 * BWE Page Hero widget: the top section of the site's inner pages.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;

defined( 'ABSPATH' ) || exit;

class Page_Hero extends Home_Section {

	protected function slug() {
		return 'page-hero';
	}

	public function get_title() {
		return esc_html__( 'BWE Page Hero (inner pages)', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-header';
	}

	protected function help_text() {
		return __( 'The top of an inner page: heading, text, two buttons and optional jump links. Use it once, as the first widget.', 'elementor-widget' );
	}

	public function content() {
		return array(
			'text'    => array(
				__( 'Heading and text', 'elementor-widget' ),
				array(
					array( 'kicker', __( 'Small line above the heading', 'elementor-widget' ), 'text', array( 'bwe/hero', 'kicker', 0 ) ),
					array( 'title', __( 'Heading', 'elementor-widget' ), 'area', array( 'bwe/hero', 'title', 0 ), array( 'description' => __( 'Put *stars* around words to highlight them.', 'elementor-widget' ) ) ),
					array( 'lead', __( 'Text under the heading', 'elementor-widget' ), 'area', array( 'bwe/hero', 'lead', 0 ) ),
				),
			),
			'buttons' => array(
				__( 'Buttons', 'elementor-widget' ),
				array(
					array( 'btn1Text', __( 'Button 1 text', 'elementor-widget' ), 'text', array( 'bwe/hero', 'btn1Text', 0 ) ),
					array( 'btn1Url', __( 'Button 1 link', 'elementor-widget' ), 'url', array( 'bwe/hero', 'btn1Url', 0 ), array( 'newtab' => 'btn1NewTab' ) ),
					array( 'showBtn2', __( 'Show button 2', 'elementor-widget' ), 'switch', array( 'bwe/hero', 'showBtn2', 0 ), array( 'separator' => 'before' ) ),
					array( 'btn2Text', __( 'Button 2 text', 'elementor-widget' ), 'text', array( 'bwe/hero', 'btn2Text', 0 ), array( 'condition' => array( 'showBtn2' => 'yes' ) ) ),
					array( 'btn2Url', __( 'Button 2 link', 'elementor-widget' ), 'url', array( 'bwe/hero', 'btn2Url', 0 ), array( 'newtab' => 'btn2NewTab', 'condition' => array( 'showBtn2' => 'yes' ) ) ),
				),
			),
			'scroll'  => array(
				__( 'Scroll hint', 'elementor-widget' ),
				array(
					array( 'showScroll', __( 'Show the scroll-down hint', 'elementor-widget' ), 'switch', array( 'bwe/hero', 'showScroll', 0 ) ),
					array( 'scrollText', __( 'Hint text', 'elementor-widget' ), 'text', array( 'bwe/hero', 'scrollText', 0 ) ),
					array( 'scrollUrl', __( 'Where it scrolls to', 'elementor-widget' ), 'text', array( 'bwe/hero', 'scrollUrl', 0 ) ),
				),
			),
		);
	}

	public function repeaters() {
		return array(
			'facts'     => array(
				'label'  => __( 'Short facts under the buttons', 'elementor-widget' ),
				'title'  => 'text',
				'array'  => array( 'bwe/hero', 'facts' ),
				'fields' => array(
					array( 'text', __( 'Fact', 'elementor-widget' ), 'text', array( 'text' ) ),
				),
			),
			'jumpLinks' => array(
				'label'  => __( 'Numbered jump links', 'elementor-widget' ),
				'title'  => 'label',
				'array'  => array( 'bwe/hero', 'jumpLinks' ),
				'fields' => array(
					array( 'label', __( 'Label', 'elementor-widget' ), 'text', array( 'label' ) ),
					array( 'url', __( 'Link', 'elementor-widget' ), 'url', array( 'url' ) ),
				),
			),
		);
	}

	public function animation_items() {
		return '';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-hero' ),
			array( 'kicker', __( 'Small line above the heading', 'elementor-widget' ), 'text', '.bwex-hero__kicker' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-hero h1' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-hero h1 em' ),
			array( 'lead', __( 'Text under the heading', 'elementor-widget' ), 'text', '.bwex-hero .bwe-hero__lead' ),
			array( 'button', __( 'Buttons', 'elementor-widget' ), 'button', '.bwex-hero .bwe-btn' ),
		);
	}
}
