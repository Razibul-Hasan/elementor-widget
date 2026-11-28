<?php
/**
 * BWE Cards widget: service cards, link cards or a feature grid.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Design_Section;

defined( 'ABSPATH' ) || exit;

class Home_Services extends Design_Section {

	protected function slug() {
		return 'home-services';
	}

	public function get_title() {
		return esc_html__( 'BWE Cards', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-apps';
	}

	public function get_keywords() {
		return array( 'bwe', 'cards', 'services', 'features', 'links', 'grid' );
	}

	public function designs() {
		return array(
			'services' => array(
				'label'   => __( '1. Service cards with icons', 'elementor-widget' ),
				'file'    => 'template.html',
				'targets' => array(
					'eyebrow'    => array( 'bwe/services', 'eyebrow' ),
					'title'      => array( 'bwe/services', 'title' ),
					'headingTag' => array( 'bwe/services', 'headingTag' ),
					'intro'      => array( 'bwe/services', 'lead' ),
					'showMore'   => array( 'bwe/services', 'showMore' ),
					'more'       => array( 'bwe/services', 'more' ),
				),
				'child'   => 'bwe/service-tile',
				'map'     => array( 'title' => 'name', 'text' => 'desc', 'tag' => 'tag', 'url' => 'url', 'icon' => 'icon', 'platform' => 'platform' ),
				'items'   => '.bwex-svc__item',
			),
			'links'    => array(
				'label'   => __( '2. Simple link cards', 'elementor-widget' ),
				'file'    => 'design-links.html',
				'targets' => array(
					'eyebrow'    => array( 'bwe/section-head', 'eyebrow' ),
					'title'      => array( 'bwe/section-head', 'title' ),
					'headingTag' => array( 'bwe/section-head', 'headingTag' ),
					'intro'      => array( 'bwe/section-head', 'intro' ),
				),
				'child'   => 'bwe/who-card',
				'map'     => array( 'title' => 'title', 'text' => 'text', 'tag' => 'tag', 'url' => 'url' ),
				'items'   => '.bwex-who__list > li',
			),
			'features' => array(
				'label'   => __( '3. Feature grid (first card large)', 'elementor-widget' ),
				'file'    => 'design-features.html',
				'targets' => array(
					'eyebrow'    => array( 'bwe/why-us', 'eyebrow' ),
					'title'      => array( 'bwe/why-us', 'title' ),
					'headingTag' => array( 'bwe/why-us', 'headingTag' ),
					'intro'      => array( 'bwe/why-us', 'intro' ),
					'showMore'   => array( 'bwe/why-us', 'showAside' ),
					'more'       => array( 'bwe/why-us', 'aside' ),
					'tone'       => array( 'bwe/why-us', 'tone' ),
				),
				'child'   => 'bwe/spec-card',
				'map'     => array( 'title' => 'name', 'text' => 'text', 'tag' => 'chip', 'url' => 'url' ),
				'items'   => '.bwex-spec__list > li',
			),
		);
	}

	public function shared_fields() {
		return array(
			array( 'eyebrow', __( 'Small label above the heading', 'elementor-widget' ), 'text' ),
			array( 'title', __( 'Heading', 'elementor-widget' ), 'area', array( 'description' => __( 'Put *stars* around words to highlight them.', 'elementor-widget' ) ) ),
			array( 'headingTag', __( 'Heading level (for SEO)', 'elementor-widget' ), 'select', array( 'options' => array( '' => __( 'Default', 'elementor-widget' ), 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'div' => __( 'Plain text (no heading)', 'elementor-widget' ) ) ) ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'area' ),
			array( 'showMore', __( 'Show the line under the cards', 'elementor-widget' ), 'switch' ),
			array( 'more', __( 'Line under the cards', 'elementor-widget' ), 'area', array() ),
			array( 'tone', __( 'Background', 'elementor-widget' ), 'select', array( 'options' => array( 'soft' => __( 'Soft gray', 'elementor-widget' ), 'white' => __( 'White', 'elementor-widget' ) ) ) ),
		);
	}

	public function shared_repeater() {
		return array(
			'id'     => 'tiles',
			'label'  => __( 'Cards', 'elementor-widget' ),
			'fields' => array(
				array( 'title', __( 'Card title', 'elementor-widget' ), 'text' ),
				array( 'text', __( 'Card text', 'elementor-widget' ), 'area' ),
				array( 'tag', __( 'Small tag or bottom label', 'elementor-widget' ), 'text' ),
				array( 'url', __( 'Card link', 'elementor-widget' ), 'url' ),
				array( 'icon', __( 'Icon', 'elementor-widget' ), 'select', array( 'options' => array( 'wordpress' => __( 'WordPress', 'elementor-widget' ), 'woocommerce' => __( 'WooCommerce', 'elementor-widget' ), 'gutenberg' => __( 'Blocks', 'elementor-widget' ), 'theme' => __( 'Theme', 'elementor-widget' ), 'apps' => __( 'Apps', 'elementor-widget' ), 'speed' => __( 'Speed', 'elementor-widget' ), 'ai-seo' => __( 'SEO', 'elementor-widget' ), 'redesign' => __( 'Redesign', 'elementor-widget' ), 'maintenance' => __( 'Maintenance', 'elementor-widget' ) ) ) ),
				array( 'platform', __( 'Color group', 'elementor-widget' ), 'select', array( 'options' => array( 'wp' => 'WordPress', 'shopify' => 'Shopify', 'both' => __( 'Both', 'elementor-widget' ) ) ) ),
			),
		);
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', '.bwex-svc-band, section.bwex-who, section.bwex-spec', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-svc__title h2, .bwex-h2 h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-svc__title h2 em, .bwex-h2 h2 em' ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'text', '.bwex-svc__lead p, .bwex-intro p' ),
			array( 'grid', __( 'Card layout (columns and gaps)', 'elementor-widget' ), 'grid', '.bwex-svc .bwex-svc__grid, .bwex-who ol.bwex-who__list, .bwex-spec ul.bwex-spec__list' ),
			array( 'card', __( 'Card box', 'elementor-widget' ), 'box', '.bwex-svc a.bwex-svc__tile, .bwex-who ol.bwex-who__list > li > a, .bwex-spec ul.bwex-spec__list > li' ),
			array( 'card_title', __( 'Card title', 'elementor-widget' ), 'text', '.bwex-svc .bwex-svc__name, .bwex-who .bwex-who__list li a strong, .bwex-spec .bwex-spec__list li .bwex-spec__name' ),
			array( 'card_text', __( 'Card text', 'elementor-widget' ), 'text', '.bwex-svc .bwex-svc__desc, .bwex-who .bwex-who__list li a span, .bwex-spec .bwex-spec__list li .bwex-spec__text' ),
			array( 'card_tag', __( 'Small tag', 'elementor-widget' ), 'text', '.bwex-svc .bwex-svc__tag, .bwex-who .bwex-who__list li a em' ),
			array( 'card_arrow', __( 'Arrow circle', 'elementor-widget' ), 'icon', '.bwex-svc .bwex-svc__arrow' ),
			array( 'more', __( 'Line under the cards', 'elementor-widget' ), 'text', '.bwex-more, .bwex-spec__aside' ),
			array( 'more_link', __( 'Line under the cards: link', 'elementor-widget' ), 'text', '.bwex-more a, .bwex-spec__aside a', array( 'hover' => true ) ),
			array( 'first_card', __( 'First (feature) card box', 'elementor-widget' ), 'box', '.bwex-spec ul.bwex-spec__list > li:first-child' ),
			array( 'chip', __( 'Bottom label', 'elementor-widget' ), 'text', '.bwex-spec .bwex-spec__list li code' ),
		);
	}
}
