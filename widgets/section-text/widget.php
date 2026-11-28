<?php
/**
 * BWE Text and Table Section widget (design taken from page 941).
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;

defined( 'ABSPATH' ) || exit;

class Section_Text extends Home_Section {

	protected function slug() {
		return 'section-text';
	}

	public function get_title() {
		return esc_html__( 'BWE Text Section', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-text-area';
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
				) ),
			'body' => array( __( 'Page text', 'elementor-widget' ), array(
					array( 'note', __( 'Note under the text', 'elementor-widget' ), 'inner', array( 'core/paragraph@general-note-under-the-section--paragraph', '', 0 ) ),
					array( 'body', __( 'Text, lists and tables', 'elementor-widget' ), 'body', array( 'core/group@long-text-body--group', '', 0 ) ),
				) ),
		);
	}

	public function animation_items() {
		return '';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-section', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-h2 h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-h2 h2 em' ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'text', '.bwex-intro p' ),
			array( 'text', __( 'Text', 'elementor-widget' ), 'text', 'section.bwex-prose p, section.bwex-prose li' ),
			array( 'subheading', __( 'Headings inside the text', 'elementor-widget' ), 'text', 'section.bwex-prose h3, section.bwex-prose h4' ),
			array( 'link', __( 'Links', 'elementor-widget' ), 'text', 'section.bwex-prose a', array( 'hover' => true ) ),
			array( 'table_head', __( 'Table header cells', 'elementor-widget' ), 'box', 'section.bwex-prose table thead th' ),
			array( 'table_cell', __( 'Table cells', 'elementor-widget' ), 'text', 'section.bwex-prose table td' ),
			array( 'note', __( 'Note under the text', 'elementor-widget' ), 'text', 'section.bwex-prose p.bwex-more' ),
		);
	}

	/**
	 * An empty body or note leaves no empty space behind, so this also works as a heading on its own.
	 *
	 * @param array $settings Settings.
	 * @return array
	 */
	public function build_blocks( array $settings ) {
		$tree = parent::build_blocks( $settings );

		foreach (
			array(
				'body' => 'core/group@long-text-body--group',
				'note' => 'core/paragraph@general-note-under-the-section--paragraph',
			) as $id => $name
		) {
			if ( isset( $settings[ $id ] ) && '' === trim( wp_strip_all_tags( $settings[ $id ], true ) ) && false === strpos( $settings[ $id ], '<img' ) ) {
				$parent = &$this->parent_of( $tree, $name );

				if ( null !== $parent ) {
					$this->set_children(
						$parent,
						array_values(
							array_filter(
								$parent['innerBlocks'],
								function ( $block ) use ( $name ) {
									return ! $this->is_named( $block, $name );
								}
							)
						)
					);
				}
				unset( $parent );
			}
		}

		return $tree;
	}
}
