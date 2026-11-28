<?php
/**
 * BWE Screenshot Tour widget (design taken from page 941).
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;

defined( 'ABSPATH' ) || exit;

class Section_Screenshots extends Home_Section {

	protected function slug() {
		return 'section-screenshots';
	}

	public function get_title() {
		return esc_html__( 'BWE Screenshot Tour', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-slides';
	}

	public function band() {
		return array( 'elementor elementor-517 bwe-h2x bwe-sec', 'elementor-element elementor-element-1001dd3 e-con-full bwe-home bwex e-flex e-con e-parent' );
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
					array( 'anchor', __( 'Anchor name (for #links)', 'elementor-widget' ), 'text', array( 'bwe/section', 'anchor', 0 ), array(
							'description' => __( 'Use a different name for each section on a page.', 'elementor-widget' ),
						) ),
					array( 'bar', __( 'Text in the window bar', 'elementor-widget' ), 'inner', array( 'core/paragraph@screenshot-tour-bar--paragraph', '', 0 ) ),
				) ),
		);
	}

	public function animation_items() {
		return '.bwex-tour__tab';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-tour-section', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-h2 h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-h2 h2 em' ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'text', '.bwex-intro p' ),
			array( 'tab', __( 'Tab box', 'elementor-widget' ), 'box', '.bwex-tour .bwex-tour__tab' ),
			array( 'tab_num', __( 'Tab number', 'elementor-widget' ), 'text', '.bwex-tour .bwex-tour__num' ),
			array( 'tab_name', __( 'Tab name', 'elementor-widget' ), 'text', '.bwex-tour .bwex-tour__name' ),
			array( 'bar', __( 'Window bar text', 'elementor-widget' ), 'text', '.bwex-tour .bwex-tour__bar' ),
			array( 'shot', __( 'Screenshot', 'elementor-widget' ), 'image', '.bwex-tour .bwex-tour__shot img' ),
		);
	}

	/**
	 * One list of screenshots in the panel drives both the tabs and the pictures.
	 */
	protected function register_extra_controls() {
		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'name', array( 'label' => esc_html__( 'Tab name', 'elementor-widget' ), 'type' => \Elementor\Controls_Manager::TEXT, 'label_block' => true ) );
		$repeater->add_control( 'text', array( 'label' => esc_html__( 'Tab description', 'elementor-widget' ), 'type' => \Elementor\Controls_Manager::TEXTAREA ) );
		$repeater->add_control( 'picture', array( 'label' => esc_html__( 'Screenshot', 'elementor-widget' ), 'type' => \Elementor\Controls_Manager::MEDIA ) );
		$repeater->add_control( 'alt', array( 'label' => esc_html__( 'Picture description (for SEO)', 'elementor-widget' ), 'type' => \Elementor\Controls_Manager::TEXT, 'label_block' => true ) );

		$this->start_controls_section( 'section_shots', array( 'label' => esc_html__( 'Screenshots', 'elementor-widget' ) ) );
		$this->add_control(
			'shots',
			array(
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $this->template_shots(),
				'title_field' => '{{{ name }}}',
				'show_label'  => false,
			)
		);
		$this->end_controls_section();
	}

	private function template_shots() {
		$tree = $this->template();
		$rows = array();

		for ( $i = 0; ; $i++ ) {
			$image = $this->find( $tree, 'core/image@screenshot-tour-shot--image', $i );
			if ( null === $image ) {
				return $rows;
			}
			$rows[] = array(
				'name'    => $this->read( $this->find( $tree, 'core/paragraph@screenshot-tour-name--paragraph', $i ), 'inner', '' ),
				'text'    => $this->read( $this->find( $tree, 'core/paragraph@screenshot-tour-text--paragraph', $i ), 'inner', '' ),
				'picture' => $this->read( $image, 'picture', '' ),
				'alt'     => $this->read( $image, 'alt', '' ),
			);
		}
	}

	public function extra_repeaters() {
		return array(
			'shots' => array(
				'label'  => __( 'Screenshots', 'elementor-widget' ),
				'fields' => array(
					array( 'name', __( 'Tab name', 'elementor-widget' ), 'text' ),
					array( 'text', __( 'Tab description', 'elementor-widget' ), 'area' ),
					array( 'alt', __( 'Picture description (for SEO)', 'elementor-widget' ), 'alt' ),
				),
			),
		);
	}

	public function build_blocks( array $settings ) {
		$tree = parent::build_blocks( $settings );

		if ( empty( $settings['shots'] ) ) {
			return $tree;
		}

		$tab_template   = $this->find( $tree, 'core/group@screenshot-tour-tab--group', 0 );
		$image_template = $this->find( $tree, 'core/image@screenshot-tour-shot--image', 0 );
		$old            = $this->template_shots();
		$tabs           = array();
		$images         = array();

		foreach ( array_values( $settings['shots'] ) as $i => $row ) {
			$tab   = $this->find( $tree, 'core/group@screenshot-tour-tab--group', $i );
			$image = $this->find( $tree, 'core/image@screenshot-tour-shot--image', $i );
			$tab   = $tab ? $tab : $tab_template;
			$image = $image ? $image : $image_template;

			if ( ! isset( $old[ $i ] ) ) {
				$num = &$this->find_ref( $tab['innerBlocks'], 'core/paragraph@screenshot-tour-num--paragraph', 0 );
				$this->write( $num, 'inner', '', sprintf( '%02d', $i + 1 ) );
				unset( $num );
			}

			$name = &$this->find_ref( $tab['innerBlocks'], 'core/paragraph@screenshot-tour-name--paragraph', 0 );
			$this->write( $name, 'inner', '', isset( $row['name'] ) ? $row['name'] : '' );
			unset( $name );

			$description = &$this->find_ref( $tab['innerBlocks'], 'core/paragraph@screenshot-tour-text--paragraph', 0 );
			if ( null !== $description ) {
				$this->write( $description, 'inner', '', isset( $row['text'] ) ? $row['text'] : '' );
			}
			unset( $description );

			if ( ! empty( $row['picture']['url'] ) ) {
				$this->write( $image, 'picture', '', $row['picture'] );
			}
			$this->write( $image, 'alt', '', isset( $row['alt'] ) ? $row['alt'] : '' );

			$tabs[]   = $tab;
			$images[] = $image;
		}

		$tab_list = &$this->parent_of( $tree, 'core/group@screenshot-tour-tab--group' );
		if ( null !== $tab_list ) {
			$this->set_children( $tab_list, $tabs );
		}
		unset( $tab_list );

		$frame = &$this->parent_of( $tree, 'core/image@screenshot-tour-shot--image' );
		if ( null !== $frame ) {
			$bar = array_filter( $frame['innerBlocks'], function ( $block ) { return 'core/image' !== $block['blockName']; } );
			$this->set_children( $frame, array_merge( array_values( $bar ), $images ) );
		}

		return $tree;
	}
}
