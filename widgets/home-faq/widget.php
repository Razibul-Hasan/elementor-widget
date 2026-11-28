<?php
/**
 * BWE FAQ (questions and answers) widget.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class Home_Faq extends Home_Section {

	protected function slug() {
		return 'home-faq';
	}

	public function get_title() {
		return esc_html__( 'BWE FAQ (questions and answers)', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-help-o';
	}

	public function content() {
		return array(
			'text' => array( __( 'Heading and intro', 'elementor-widget' ), array(
					array( 'showEyebrow', __( 'Show the small label', 'elementor-widget' ), 'switch', array( 'bwe/faq', 'showEyebrow', 0 ) ),
					array( 'eyebrow', __( 'Small label above the heading', 'elementor-widget' ), 'text', array( 'bwe/faq', 'eyebrow', 0 ) ),
					array( 'title', __( 'Heading', 'elementor-widget' ), 'area', array( 'bwe/faq', 'title', 0 ), array(
							'description' => __( 'Put *stars* around words to highlight them.', 'elementor-widget' ),
						) ),
					array( 'headingTag', __( 'Heading level (for SEO)', 'elementor-widget' ), 'select', array( 'bwe/faq', 'headingTag', 0 ), array(
							'options' => array(
								'' => __( 'Default', 'elementor-widget' ),
								'h1' => 'H1',
								'h2' => 'H2',
								'h3' => 'H3',
								'div' => __( 'Plain text (no heading)', 'elementor-widget' ),
							),
							'description' => __( 'Use one H1 per page.', 'elementor-widget' ),
						) ),
					array( 'showIntro', __( 'Show the intro text', 'elementor-widget' ), 'switch', array( 'bwe/faq', 'showIntro', 0 ) ),
					array( 'intro', __( 'Intro text', 'elementor-widget' ), 'area', array( 'bwe/faq', 'intro', 0 ) ),
					array( 'split', __( 'Intro beside the heading', 'elementor-widget' ), 'switch', array( 'bwe/faq', 'split', 0 ) ),
					array( 'showAsk', __( 'Show the button', 'elementor-widget' ), 'switch', array( 'bwe/faq', 'showAsk', 0 ), array( 'separator' => 'before' ) ),
					array( 'askText', __( 'Button text', 'elementor-widget' ), 'text', array( 'bwe/faq', 'askText', 0 ), array( 'condition' => array( 'showAsk' => 'yes' ) ) ),
					array( 'askUrl', __( 'Button link', 'elementor-widget' ), 'url', array( 'bwe/faq', 'askUrl', 0 ), array( 'newtab' => 'askNewTab', 'condition' => array( 'showAsk' => 'yes' ) ) ),
				) ),
			'toggle' => array( __( '"Show more" button', 'elementor-widget' ), array(
					array( 'toggleText', __( 'Text to show more', 'elementor-widget' ), 'text', array( 'bwe/faq', 'toggleText', 0 ), array(
							'description' => __( '{n} is the number of hidden questions. Empty = default.', 'elementor-widget' ),
						) ),
					array( 'lessText', __( 'Text to show fewer', 'elementor-widget' ), 'swap', array( 'data-less="%s"', 'Show fewer questions' ) ),
				) ),
		);
	}

	public function repeaters() {
		return array(
			'questions' => array(
				'label' => __( 'Questions', 'elementor-widget' ),
				'title' => 'question',
				'child' => 'bwe/faq-item',
				'fields' => array(
					array( 'n', __( 'Number', 'elementor-widget' ), 'text', array( 'n' ) ),
					array( 'question', __( 'Question', 'elementor-widget' ), 'text', array( 'question' ) ),
					array( 'answer', __( 'Answer', 'elementor-widget' ), 'rich', array( 'answer' ) ),
					array( 'extra', __( 'Hide until "Show more" is clicked', 'elementor-widget' ), 'switch', array( 'extra' ) ),
				),
			),
		);
	}

	public function animation_items() {
		return '.bwex-faq__item';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-faq-section', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-h2 h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-h2 h2 em' ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'text', '.bwex-intro p' ),
			array( 'layout', __( 'Columns and gap', 'elementor-widget' ), 'grid', '.bwex-faq-section .bwex-faq__grid' ),
			array( 'ask', __( 'Button', 'elementor-widget' ), 'button', '.bwex-faq__intro .bwex-btn a' ),
			array( 'item', __( 'Question box', 'elementor-widget' ), 'box', '.bwex-faq details.bwex-faq__item' ),
			array( 'number', __( 'Number', 'elementor-widget' ), 'text', '.bwex-faq .bwex-faq__n' ),
			array( 'question', __( 'Question', 'elementor-widget' ), 'text', '.bwex-faq .bwex-faq__q' ),
			array( 'icon', __( 'Open / close icon', 'elementor-widget' ), 'icon', '.bwex-faq .bwex-faq__icon' ),
			array( 'answer', __( 'Answer', 'elementor-widget' ), 'text', '.bwex-faq .bwex-faq__a p, .bwex-faq .bwex-faq__a li' ),
			array( 'answer_link', __( 'Links in answers', 'elementor-widget' ), 'text', '.bwex-faq .bwex-faq__a a', array( 'hover' => true ) ),
			array( 'toggle', __( '"Show more" button', 'elementor-widget' ), 'button', 'button.bwex-faq__toggle' ),
		);
	}

	/**
	 * Search engine settings (read by Faq_Schema).
	 */
	protected function register_extra_controls() {
		$this->start_controls_section( 'section_faq_seo', array( 'label' => esc_html__( 'Search engines', 'elementor-widget' ) ) );
		$this->add_control(
			'faq_schema',
			array(
				'label'       => esc_html__( 'Send these questions as FAQ data', 'elementor-widget' ),
				'type'        => Controls_Manager::SWITCHER,
				'default'     => 'yes',
				'description' => esc_html__( 'Skipped when the page already has FAQ data. Turn it off for repeated questions.', 'elementor-widget' ),
			)
		);
		$this->end_controls_section();
	}

	/**
	 * Each FAQ needs its own list id for its "Show more" button. The widget id is used because
	 * the editor redraws one widget at a time and cannot see the others.
	 *
	 * @param array $blocks Blocks.
	 * @return array
	 */
	protected function before_print( array $blocks ) {
		$blocks[0]['attrs']['listId'] = 'bwex-faq-' . $this->get_id();

		return $blocks;
	}
}
