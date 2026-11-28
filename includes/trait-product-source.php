<?php
/**
 * Fill product cards from WooCommerce products.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Controls and block data for product cards that follow the shop.
 */
trait Product_Source {

	/**
	 * The "where do the cards come from" panel.
	 *
	 * @param bool $single One card, or a grid.
	 */
	protected function register_product_controls( $single ) {
		if ( ! function_exists( 'wc_get_products' ) ) {
			return;
		}

		$this->start_controls_section( 'section_woo', array( 'label' => esc_html__( 'WooCommerce products', 'elementor-widget' ) ) );

		$sources = $single
			? array(
				''        => esc_html__( 'My own content', 'elementor-widget' ),
				'product' => esc_html__( 'A shop product', 'elementor-widget' ),
			)
			: array(
				''         => esc_html__( 'My own cards', 'elementor-widget' ),
				'latest'   => esc_html__( 'Newest shop products', 'elementor-widget' ),
				'category' => esc_html__( 'Products from a category', 'elementor-widget' ),
				'product'  => esc_html__( 'Products I pick', 'elementor-widget' ),
			);

		$this->add_control(
			'woo_source',
			array(
				'label'       => $single ? esc_html__( 'Fill this card from', 'elementor-widget' ) : esc_html__( 'Fill the cards from', 'elementor-widget' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'options'     => $sources,
				'label_block' => true,
				'description' => esc_html__( 'Shop products update here automatically when you edit them.', 'elementor-widget' ),
			)
		);
		$this->add_control(
			'woo_products',
			array(
				'label'       => $single ? esc_html__( 'Product', 'elementor-widget' ) : esc_html__( 'Products', 'elementor-widget' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => ! $single,
				'options'     => $this->product_options(),
				'label_block' => true,
				'condition'   => array( 'woo_source' => 'product' ),
			)
		);

		if ( ! $single ) {
			$this->add_control(
				'woo_category',
				array(
					'label'       => esc_html__( 'Category', 'elementor-widget' ),
					'type'        => Controls_Manager::SELECT2,
					'options'     => $this->category_options(),
					'label_block' => true,
					'condition'   => array( 'woo_source' => 'category' ),
				)
			);
			$this->add_control(
				'woo_count',
				array(
					'label'     => esc_html__( 'How many products', 'elementor-widget' ),
					'type'      => Controls_Manager::NUMBER,
					'default'   => 3,
					'min'       => 1,
					'max'       => 12,
					'condition' => array( 'woo_source' => array( 'latest', 'category' ) ),
				)
			);
		}

		$on = array( 'woo_source!' => '' );

		foreach (
			array(
				'woo_show_category' => esc_html__( 'Show the category', 'elementor-widget' ),
				'woo_show_text'     => esc_html__( 'Show the short description', 'elementor-widget' ),
				'woo_show_price'    => esc_html__( 'Show the price', 'elementor-widget' ),
			) as $id => $label
		) {
			$this->add_control(
				$id,
				array(
					'label'     => $label,
					'type'      => Controls_Manager::SWITCHER,
					'default'   => 'yes',
					'condition' => $on,
				)
			);
		}

		$this->add_control(
			'woo_price_label',
			array(
				'label'     => esc_html__( 'Word before the price', 'elementor-widget' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Price', 'elementor-widget' ),
				'condition' => array(
					'woo_source!'    => '',
					'woo_show_price' => 'yes',
				),
			)
		);
		$this->add_control(
			'woo_button',
			array(
				'label'     => esc_html__( 'Button text', 'elementor-widget' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'View product →', 'elementor-widget' ),
				'condition' => $on,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Product names for the pickers. Only the editor needs them, so visitors' page views skip the query.
	 *
	 * @return array
	 */
	private function product_options() {
		static $options = null;

		if ( ! is_admin() ) {
			return array();
		}

		if ( null === $options ) {
			$options = array();
			foreach (
				wc_get_products(
					array(
						'status'  => 'publish',
						'limit'   => 300,
						'orderby' => 'title',
						'order'   => 'ASC',
					)
				) as $product
			) {
				$options[ $product->get_id() ] = $product->get_name();
			}
		}

		return $options;
	}

	private function category_options() {
		if ( ! is_admin() ) {
			return array();
		}

		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
			)
		);

		return is_wp_error( $terms ) ? array() : wp_list_pluck( $terms, 'name', 'slug' );
	}

	/**
	 * The products the settings ask for.
	 *
	 * @param array $s Settings.
	 * @return \WC_Product[]
	 */
	protected function chosen_products( array $s ) {
		$source = isset( $s['woo_source'] ) ? $s['woo_source'] : '';

		if ( '' === $source || ! function_exists( 'wc_get_products' ) ) {
			return array();
		}

		if ( 'product' === $source ) {
			$products = array_filter( array_map( 'wc_get_product', array_filter( (array) ( isset( $s['woo_products'] ) ? $s['woo_products'] : array() ) ) ) );

			return array_values(
				array_filter(
					$products,
					function ( $product ) {
						return 'publish' === $product->get_status();
					}
				)
			);
		}

		$query = array(
			'status'     => 'publish',
			'visibility' => 'catalog',
			'limit'      => isset( $s['woo_count'] ) && $s['woo_count'] ? min( 12, max( 1, (int) $s['woo_count'] ) ) : 3,
			'orderby'    => 'date',
			'order'      => 'DESC',
		);

		if ( 'category' === $source ) {
			if ( empty( $s['woo_category'] ) ) {
				return array();
			}
			$query['category'] = array( $s['woo_category'] );
		}

		return wc_get_products( $query );
	}

	/**
	 * One card block showing a product.
	 *
	 * @param array       $card    Card block to start from.
	 * @param \WC_Product $product Product.
	 * @param array       $s       Settings.
	 * @return array
	 */
	protected function product_card( array $card, $product, array $s ) {
		$show = function ( $id ) use ( $s ) {
			return ! isset( $s[ $id ] ) || 'yes' === $s[ $id ];
		};

		$image = (int) $product->get_image_id();
		$terms = get_the_terms( $product->get_id(), 'product_cat' );
		// The shop's catch-all category says nothing about a product.
		$terms = is_array( $terms ) ? array_values(
			array_filter(
				$terms,
				function ( $term ) {
					return (int) get_option( 'default_product_cat' ) !== (int) $term->term_id;
				}
			)
		) : array();
		$text  = $product->get_short_description() ? $product->get_short_description() : $product->get_description();
		$price = trim( html_entity_decode( wp_strip_all_tags( $product->get_price_html() ), ENT_QUOTES, 'UTF-8' ) );
		$alt   = $image ? (string) get_post_meta( $image, '_wp_attachment_image_alt', true ) : '';

		$card['attrs'] = array_merge(
			$card['attrs'],
			array(
				'art'        => 'image',
				'imageId'    => $image,
				'imageUrl'   => $image ? (string) wp_get_attachment_image_url( $image, 'large' ) : wc_placeholder_img_src( 'large' ),
				'imageAlt'   => '' !== $alt ? $alt : $product->get_name(),
				'name'       => esc_html( $product->get_name() ),
				'tag'        => $show( 'woo_show_category' ) && $terms ? esc_html( $terms[0]->name ) : '',
				'text'       => $show( 'woo_show_text' ) ? esc_html( wp_trim_words( wp_strip_all_tags( strip_shortcodes( $text ) ), 24 ) ) : '',
				'showLinks'  => $show( 'woo_show_price' ) && '' !== $price,
				'linksLabel' => esc_html( isset( $s['woo_price_label'] ) ? $s['woo_price_label'] : __( 'Price', 'elementor-widget' ) ),
				'links'      => '<strong>' . esc_html( $price ) . '</strong>',
				'btnText'    => esc_html( isset( $s['woo_button'] ) ? $s['woo_button'] : __( 'View product →', 'elementor-widget' ) ),
				'btnUrl'     => $product->get_permalink(),
			)
		);

		return $card;
	}
}
