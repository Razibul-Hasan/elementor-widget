<?php
/**
 * The short "what is this for" note at the top of each section widget's panel.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget;

defined( 'ABSPATH' ) || exit;

/**
 * Help texts by widget folder.
 */
class Widget_Help {

	/**
	 * Help for a widget.
	 *
	 * @param string $slug Widget folder.
	 * @return string
	 */
	public static function text( $slug ) {
		$help = array(
			'home-services'        => __( 'Cards in a grid: services with icons, simple links, or features.', 'elementor-widget' ),
			'home-experts'         => __( 'Large cards with a picture, checklist, price and button.', 'elementor-widget' ),
			'home-testimonials'    => __( 'Customer videos and written reviews in four designs.', 'elementor-widget' ),
			'home-pricing'         => __( 'Price plans, a starting prices box and a cost explainer.', 'elementor-widget' ),
			'home-process'         => __( 'Numbered steps or a checklist. Add, remove and reorder them under "Steps".', 'elementor-widget' ),
			'home-products'        => __( 'A grid of product cards. Make your own, or show WooCommerce products.', 'elementor-widget' ),
			'home-about'           => __( 'Text about your business beside a checklist card.', 'elementor-widget' ),
			'home-faq'             => __( 'Questions and answers. Search engines receive them as FAQ data.', 'elementor-widget' ),
			'home-cta'             => __( 'The closing invitation to contact you.', 'elementor-widget' ),
			'section-text'         => __( 'A heading with free text: paragraphs, lists and tables. Leave the text empty for a heading alone.', 'elementor-widget' ),
			'section-guide'        => __( 'A long article in chapters. The contents list updates itself.', 'elementor-widget' ),
			'section-text-image'   => __( 'Text and a button beside a picture.', 'elementor-widget' ),
			'section-picture'      => __( 'One wide picture, with a separate one for phones.', 'elementor-widget' ),
			'section-screenshots'  => __( 'Tabs that switch between screenshots.', 'elementor-widget' ),
			'section-price-list'   => __( 'Boxes with price tables. Type one price per line.', 'elementor-widget' ),
			'section-contact'      => __( 'A contact form with a heading. Paste a form shortcode.', 'elementor-widget' ),
			'section-portfolio'    => __( 'Your projects with screenshots and links.', 'elementor-widget' ),
			'section-founder'      => __( 'Introduce a person, with a contact card.', 'elementor-widget' ),
			'section-product-card' => __( 'One product card for any column. Fill it yourself or from a shop product. To show several, place one in each column.', 'elementor-widget' ),
		);

		return isset( $help[ $slug ] ) ? $help[ $slug ] : '';
	}
}
