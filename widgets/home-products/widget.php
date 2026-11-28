<?php
/**
 * BWE Product Cards widget.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;
use BWE\ElementorWidget\Product_Source;

defined( 'ABSPATH' ) || exit;

class Home_Products extends Home_Section {

	protected function slug() {
		return 'home-products';
	}

	public function get_title() {
		return esc_html__( 'BWE Product Cards', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-products';
	}

	public function content() {
		return array(
			'text' => array( __( 'Heading and intro', 'elementor-widget' ), array(
					array( 'showEyebrow', __( 'Show the small label', 'elementor-widget' ), 'switch', array( 'bwe/products', 'showEyebrow', 0 ) ),
					array( 'eyebrow', __( 'Small label above the heading', 'elementor-widget' ), 'text', array( 'bwe/products', 'eyebrow', 0 ) ),
					array( 'title', __( 'Heading', 'elementor-widget' ), 'area', array( 'bwe/products', 'title', 0 ), array(
							'description' => __( 'Put *stars* around words to highlight them.', 'elementor-widget' ),
						) ),
					array( 'headingTag', __( 'Heading level (for SEO)', 'elementor-widget' ), 'select', array( 'bwe/products', 'headingTag', 0 ), array(
							'options' => array(
								'' => __( 'Default', 'elementor-widget' ),
								'h1' => 'H1',
								'h2' => 'H2',
								'h3' => 'H3',
								'div' => __( 'Plain text (no heading)', 'elementor-widget' ),
							),
							'description' => __( 'Use one H1 per page.', 'elementor-widget' ),
						) ),
					array( 'showIntro', __( 'Show the intro text', 'elementor-widget' ), 'switch', array( 'bwe/products', 'showIntro', 0 ) ),
					array( 'intro', __( 'Intro text', 'elementor-widget' ), 'area', array( 'bwe/products', 'intro', 0 ) ),
					array( 'split', __( 'Intro beside the heading', 'elementor-widget' ), 'switch', array( 'bwe/products', 'split', 0 ) ),
					array( 'showMore', __( 'Show the line under the cards', 'elementor-widget' ), 'switch', array( 'bwe/products', 'showMore', 0 ), array( 'separator' => 'before' ) ),
					array( 'more', __( 'Line under the cards', 'elementor-widget' ), 'area', array( 'bwe/products', 'more', 0 ), array( 'condition' => array( 'showMore' => 'yes' ) ) ),
				) ),
			'slider' => array( __( 'Slider and phone layout', 'elementor-widget' ), array(
					array( 'phoneLayout', __( 'Cards on phones', 'elementor-widget' ), 'select', array( 'bwe/products', 'phoneLayout', 0 ), array(
							'options' => array(
								'list' => __( 'Stacked list', 'elementor-widget' ),
								'slider' => __( 'Swipe slider', 'elementor-widget' ),
							),
						) ),
					array( 'sliderTablet', __( 'Slider on tablets too', 'elementor-widget' ), 'switch', array( 'bwe/products', 'sliderTablet', 0 ), array( 'condition' => array( 'phoneLayout' => 'slider' ) ) ),
					array( 'slideWidth', __( 'Card width on phones (%)', 'elementor-widget' ), 'number', array( 'bwe/products', 'slideWidth', 0 ), array( 'condition' => array( 'phoneLayout' => 'slider' ), 'min' => 50, 'max' => 100 ) ),
					array( 'sliderDots', __( 'Show dots', 'elementor-widget' ), 'switch', array( 'bwe/products', 'sliderDots', 0 ) ),
					array( 'sliderArrows', __( 'Show arrows', 'elementor-widget' ), 'switch', array( 'bwe/products', 'sliderArrows', 0 ) ),
				) ),
			'art_reels' => array( __( 'Wording in the video reels artwork', 'elementor-widget' ), array(
					array( 'art_reels_product', __( 'Product name', 'elementor-widget' ), 'swap', array( '<span>%s<b>', 'Shirt' ) ),
					array( 'art_reels_price', __( 'Product price', 'elementor-widget' ), 'swap', array( '<b>%s</b>', '$49' ) ),
					array( 'art_reels_button', __( 'Button', 'elementor-widget' ), 'swap', array( '<strong>%s</strong>', 'Add' ) ),
				) ),
			'art_boxes' => array( __( 'Wording in the bundle box artwork', 'elementor-widget' ), array(
					array( 'art_boxes_title', __( 'Box title', 'elementor-widget' ), 'swap', array( '>%s<', 'Build your box' ) ),
					array( 'art_boxes_msg', __( 'Message 1', 'elementor-widget' ), 'swap', array( '>%s<', 'Add 4 items to save 15%' ) ),
					array( 'art_boxes_done', __( 'Message 2', 'elementor-widget' ), 'swap', array( '>%s<', '✓ Bundle price unlocked · −15%' ) ),
				) ),
			'art_lift' => array( __( 'Wording in the migration artwork', 'elementor-widget' ), array(
					array( 'art_lift_from', __( 'Old address', 'elementor-widget' ), 'swap', array( '>%s<', 'old-host.com' ) ),
					array( 'art_lift_to', __( 'New address', 'elementor-widget' ), 'swap', array( '>%s<', 'new-host.com' ) ),
					array( 'art_lift_step1', __( 'Step 1', 'elementor-widget' ), 'swap', array( '>%s<', 'Database' ) ),
					array( 'art_lift_step2', __( 'Step 2', 'elementor-widget' ), 'swap', array( '>%s<', 'Files' ) ),
					array( 'art_lift_step3', __( 'Step 3', 'elementor-widget' ), 'swap', array( '>%s<', 'URLs' ) ),
					array( 'art_lift_busy', __( 'Progress message', 'elementor-widget' ), 'swap', array( '>%s<b', 'Migrating… ' ) ),
					array( 'art_lift_done', __( 'Finished message', 'elementor-widget' ), 'swap', array( '>%s<', '✓ Site moved · 0 downtime' ) ),
				) ),
		);
	}

	public function repeaters() {
		return array(
			'cards' => array(
				'label' => __( 'Products', 'elementor-widget' ),
				'title' => 'name',
				'child' => 'bwe/product-card',
				'fields' => array(
					array( 'name', __( 'Product name', 'elementor-widget' ), 'text', array( 'name' ) ),
					array( 'tag', __( 'Small label', 'elementor-widget' ), 'text', array( 'tag' ) ),
					array( 'text', __( 'Description', 'elementor-widget' ), 'area', array( 'text' ) ),
					array( 'imageUrl', __( 'Picture', 'elementor-widget' ), 'image', array( 'imageUrl' ), array(
							'description' => __( 'Choosing a picture replaces any built-in artwork.', 'elementor-widget' ),
						) ),
					array( 'imageAlt', __( 'Picture description (for SEO)', 'elementor-widget' ), 'text', array( 'imageAlt' ) ),
					array( 'art', __( 'Picture type', 'elementor-widget' ), 'select', array( 'art' ), array(
							'options' => array(
								'' => __( 'No picture', 'elementor-widget' ),
								'image' => __( 'My picture', 'elementor-widget' ),
								'reels' => __( 'Built-in artwork: video reels', 'elementor-widget' ),
								'boxes' => __( 'Built-in artwork: bundle box', 'elementor-widget' ),
								'lift' => __( 'Built-in artwork: migration', 'elementor-widget' ),
							),
						) ),
					array( 'showLinks', __( 'Show the links row', 'elementor-widget' ), 'switch', array( 'showLinks' ) ),
					array( 'linksLabel', __( 'Links row label', 'elementor-widget' ), 'text', array( 'linksLabel' ) ),
					array( 'links', __( 'Links', 'elementor-widget' ), 'area', array( 'links' ) ),
					array( 'btnText', __( 'Button text', 'elementor-widget' ), 'text', array( 'btnText' ) ),
					array( 'btnUrl', __( 'Button link', 'elementor-widget' ), 'url', array( 'btnUrl' ) ),
				),
			),
		);
	}

	public function animation_items() {
		return '.bwex-card';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-work', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-h2 h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-h2 h2 em' ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'text', '.bwex-intro p' ),
			array( 'grid', __( 'Card layout (columns and gaps)', 'elementor-widget' ), 'grid', '.bwex-work .bwex-cards.bwex-cards' ),
			array( 'card', __( 'Card box', 'elementor-widget' ), 'box', '.bwex-work article.bwex-card' ),
			array( 'art', __( 'Picture area', 'elementor-widget' ), 'image', '.bwex-work .bwex-card .bwe-work__art' ),
			array( 'card_tag', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-work .bwex-card__tag' ),
			array( 'card_title', __( 'Product name', 'elementor-widget' ), 'text', '.bwex-work .bwex-card__title' ),
			array( 'card_text', __( 'Description', 'elementor-widget' ), 'text', '.bwex-work .bwex-card__text p' ),
			array( 'card_links', __( 'Links', 'elementor-widget' ), 'text', '.bwex-work .bwex-card__links a', array( 'hover' => true ) ),
			array( 'button', __( 'Card button', 'elementor-widget' ), 'button', '.bwex-work a.bwex-card__btn' ),
			array( 'arrows', __( 'Slider arrows', 'elementor-widget' ), 'button', '.bwe-ms__nav button.bwe-ms__arrow' ),
			array( 'more', __( 'Line under the cards', 'elementor-widget' ), 'text', '.bwex-more' ),
			array( 'more_link', __( 'Line under the cards: link', 'elementor-widget' ), 'text', '.bwex-more a', array( 'hover' => true ) ),
		);
	}

	use Product_Source;

	protected function register_extra_controls() {
		$this->register_product_controls( false );
	}

	/**
	 * With a shop source, the cards are the products.
	 *
	 * @param array $settings Settings.
	 * @return array
	 */
	public function build_blocks( array $settings ) {
		$tree = parent::build_blocks( $settings );

		if ( empty( $settings['woo_source'] ) ) {
			return $tree;
		}

		$template = $this->find( $this->template(), 'bwe/product-card', 0 );
		$cards    = array();

		foreach ( $this->chosen_products( $settings ) as $product ) {
			$cards[] = $this->product_card( $template, $product, $settings );
		}

		$grid = &$this->parent_of( $tree, 'bwe/product-card' );

		if ( null !== $grid ) {
			$this->set_children( $grid, $cards );
		} else {
			// Every own card was removed: the cards go straight into the section.
			$this->set_children( $tree[0], $cards );
		}

		return $tree;
	}
}
