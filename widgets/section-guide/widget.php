<?php
/**
 * BWE Article Guide (with contents) widget (design taken from page 763).
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;

defined( 'ABSPATH' ) || exit;

class Section_Guide extends Home_Section {

	protected function slug() {
		return 'section-guide';
	}

	public function get_title() {
		return esc_html__( 'BWE Article Guide (with contents)', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-table-of-contents';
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
					array( 'navtitle', __( 'Title of the contents list', 'elementor-widget' ), 'inner', array( 'core/paragraph@guide-with-contents-navtitle--paragraph', '', 0 ) ),
				) ),
		);
	}

	public function repeaters() {
		return array(
			'chapters' => array(
				'label' => __( 'Chapters (the contents list updates itself)', 'elementor-widget' ),
				'title' => 'title',
				'child' => 'core/group@guide-chapter-chapter--group',
				'fields' => array(
					array( 'num', __( 'Chapter number', 'elementor-widget' ), 'inner', array( 'core/paragraph@guide-chapter-num--paragraph', '', 0 ) ),
					array( 'title', __( 'Chapter title', 'elementor-widget' ), 'inner', array( 'core/heading@guide-chapter-title--heading', '', 0 ) ),
					array( 'body', __( 'Chapter text', 'elementor-widget' ), 'body', array( 'core/group@guide-chapter-body--group', '', 0 ) ),
				),
			),
		);
	}

	public function animation_items() {
		return '.bwex-chapter';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-guide', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-h2 h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-h2 h2 em' ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'text', '.bwex-intro p' ),
			array( 'nav', __( 'Contents list box', 'elementor-widget' ), 'box', '.bwex-guide__nav' ),
			array( 'nav_title', __( 'Contents list title', 'elementor-widget' ), 'text', '.bwex-guide .bwex-guide__navtitle' ),
			array( 'nav_link', __( 'Contents list links', 'elementor-widget' ), 'text', '.bwex-guide__nav ol li a', array( 'hover' => true ) ),
			array( 'chapter_num', __( 'Chapter number', 'elementor-widget' ), 'text', '.bwex-guide .bwex-chapter__num' ),
			array( 'chapter_title', __( 'Chapter title', 'elementor-widget' ), 'text', '.bwex-guide .bwex-chapter__title' ),
			array( 'chapter_text', __( 'Chapter text', 'elementor-widget' ), 'text', '.bwex-guide .bwex-chapter p, .bwex-guide .bwex-chapter li' ),
			array( 'chapter_link', __( 'Links in chapters', 'elementor-widget' ), 'text', '.bwex-guide .bwex-chapter p a, .bwex-guide .bwex-chapter li a', array( 'hover' => true ) ),
		);
	}

	/**
	 * The contents list is written from the chapters, and each chapter gets its own anchor.
	 *
	 * @param array $blocks Blocks.
	 * @return array
	 */
	public function build_blocks( array $settings ) {
		$tree  = parent::build_blocks( $settings );
		$list  = &$this->find_ref( $tree, 'core/list@guide-with-contents-toc--list', 0 );
		$used  = array();
		$items = array();

		for ( $i = 0; ; $i++ ) {
			$chapter = &$this->find_ref( $tree, 'core/group@guide-chapter-chapter--group', $i );
			if ( null === $chapter ) {
				break;
			}

			$heading = &$this->find_ref( $chapter['innerBlocks'], 'core/heading', 0 );
			$text    = trim( wp_strip_all_tags( $this->read( $heading, 'inner', '' ) ) );
			$id      = preg_match( '/ id="([^"]*)"/', $heading['innerHTML'], $m ) ? $m[1] : '';

			if ( '' === $id || isset( $used[ $id ] ) || sanitize_title( html_entity_decode( $text ) ) !== $id && isset( $settings['chapters'] ) && ! $this->is_template_heading( $id, $text ) ) {
				$base = sanitize_title( html_entity_decode( $text ) );
				$id   = $base ? $base : 'chapter';
				for ( $n = 2; isset( $used[ $id ] ); $n++ ) {
					$id = $base . '-' . $n;
				}
				$html = preg_replace( '/ id="[^"]*"/', ' id="' . esc_attr( $id ) . '"', $heading['innerHTML'] );
				$this->set_html( $heading, $html );
				$heading['attrs']['anchor'] = $id;
			}

			$used[ $id ] = true;
			$num         = $this->read( $this->find( $chapter['innerBlocks'], 'core/paragraph', 0 ), 'inner', '' );
			$items[]     = $this->leaf( 'core/list-item', sprintf( '<li><a href="#%1$s"><span>%2$s</span>%3$s</a></li>', esc_attr( $id ), esc_html( wp_strip_all_tags( $num ) ), esc_html( html_entity_decode( $text ) ) ) );
			unset( $chapter, $heading );
		}

		if ( null !== $list && isset( $settings['chapters'] ) && $this->chapters_changed( $settings['chapters'] ) ) {
			$this->set_children( $list, $items );
		}

		return $tree;
	}

	/**
	 * Whether the heading is still one of the template's own, with its hand written anchor.
	 */
	private function is_template_heading( $id, $text ) {
		$tree = $this->template();
		for ( $i = 0; ; $i++ ) {
			$heading = $this->find( $tree, 'core/heading@guide-chapter-title--heading', $i );
			if ( null === $heading ) {
				return false;
			}
			if ( false !== strpos( $heading['innerHTML'], ' id="' . $id . '"' ) ) {
				return trim( wp_strip_all_tags( $this->read( $heading, 'inner', '' ) ) ) === $text;
			}
		}
	}

	private function chapters_changed( array $rows ) {
		$tree = $this->template();
		$i    = 0;
		foreach ( array_values( $rows ) as $row ) {
			$num     = $this->find( $tree, 'core/paragraph@guide-chapter-num--paragraph', $i );
			$heading = $this->find( $tree, 'core/heading@guide-chapter-title--heading', $i );
			if ( null === $heading || $this->read( $heading, 'inner', '' ) !== $row['title'] || $this->read( $num, 'inner', '' ) !== $row['num'] ) {
				return true;
			}
			++$i;
		}
		return null !== $this->find( $tree, 'core/heading@guide-chapter-title--heading', $i );
	}
}
