<?php
/**
 * BWE Product Card widget.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;
use BWE\ElementorWidget\Product_Source;

defined( 'ABSPATH' ) || exit;

class Section_Product_Card extends Home_Section {

	protected function slug() {
		return 'section-product-card';
	}

	public function get_title() {
		return esc_html__( 'BWE Product Card', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-single-product';
	}

	public function content() {
		return array(
			'card' => array( __( 'Card content', 'elementor-widget' ), array(
					array( 'name', __( 'Product name', 'elementor-widget' ), 'text', array( 'bwe/product-card', 'name', 0 ) ),
					array( 'tag', __( 'Small label', 'elementor-widget' ), 'text', array( 'bwe/product-card', 'tag', 0 ) ),
					array( 'text', __( 'Description', 'elementor-widget' ), 'area', array( 'bwe/product-card', 'text', 0 ) ),
					array( 'headingTag', __( 'Product name: heading level (for SEO)', 'elementor-widget' ), 'select', array( 'bwe/product-card', 'headingTag', 0 ), array(
							'options' => array(
								'' => __( 'Default', 'elementor-widget' ),
								'h1' => 'H1',
								'h2' => 'H2',
								'h3' => 'H3',
								'div' => __( 'Plain text (no heading)', 'elementor-widget' ),
							),
						) ),
				) ),
			'picture' => array( __( 'Picture', 'elementor-widget' ), array(
					array( 'imageUrl', __( 'Picture', 'elementor-widget' ), 'image', array( 'bwe/product-card', 'imageUrl', 0 ) ),
					array( 'imageAlt', __( 'Picture description (for SEO)', 'elementor-widget' ), 'text', array( 'bwe/product-card', 'imageAlt', 0 ) ),
					array( 'imageFit', __( 'How the picture fits', 'elementor-widget' ), 'select', array( 'bwe/product-card', 'imageFit', 0 ), array(
							'options' => array(
								'cover' => __( 'Fill the area', 'elementor-widget' ),
								'contain' => __( 'Show the whole picture', 'elementor-widget' ),
							),
						) ),
				) ),
			'bottom' => array( __( 'Price, links and button', 'elementor-widget' ), array(
					array( 'showLinks', __( 'Show the price or links row', 'elementor-widget' ), 'switch', array( 'bwe/product-card', 'showLinks', 0 ) ),
					array( 'linksLabel', __( 'Row label', 'elementor-widget' ), 'text', array( 'bwe/product-card', 'linksLabel', 0 ), array( 'condition' => array( 'showLinks' => 'yes' ) ) ),
					array( 'links', __( 'Price or links', 'elementor-widget' ), 'area', array( 'bwe/product-card', 'links', 0 ), array( 'condition' => array( 'showLinks' => 'yes' ) ) ),
					array( 'btnText', __( 'Button text', 'elementor-widget' ), 'text', array( 'bwe/product-card', 'btnText', 0 ) ),
					array( 'btnUrl', __( 'Button link', 'elementor-widget' ), 'url', array( 'bwe/product-card', 'btnUrl', 0 ) ),
				) ),
		);
	}

	public function band() {
		return array( 'bwex-card-single', 'bwex-work bwex-cards bwex-cards--single' );
	}

	public function animation_items() {
		return '';
	}

	public function style_parts() {
		return array(
			array( 'card', __( 'Card box', 'elementor-widget' ), 'box', '.bwex-card-single article.bwex-card' ),
			array( 'art', __( 'Picture area', 'elementor-widget' ), 'image', '.bwex-card-single .bwex-card .bwe-work__art' ),
			array( 'card_tag', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-card-single .bwex-card__tag' ),
			array( 'card_title', __( 'Product name', 'elementor-widget' ), 'text', '.bwex-card-single .bwex-card__title' ),
			array( 'card_text', __( 'Description', 'elementor-widget' ), 'text', '.bwex-card-single .bwex-card__text p' ),
			array( 'card_links', __( 'Price or links row', 'elementor-widget' ), 'text', '.bwex-card-single .bwex-card__links, .bwex-card-single .bwex-card__links a, .bwex-card-single .bwex-card__links strong' ),
			array( 'button', __( 'Button', 'elementor-widget' ), 'button', '.bwex-card-single a.bwex-card__btn' ),
		);
	}

	use Product_Source;

	public function get_categories() {
		return array( \BWE\ElementorWidget\Plugin::CATEGORY_CARDS );
	}

	protected function register_extra_controls() {
		$this->register_product_controls( true );
	}

	public function build_blocks( array $settings ) {
		$tree = parent::build_blocks( $settings );

		if ( ! empty( $settings['woo_source'] ) ) {
			$products = $this->chosen_products( $settings );

			if ( $products ) {
				$tree[0] = $this->product_card( $tree[0], $products[0], $settings );
			}
		}

		return $tree;
	}
}
