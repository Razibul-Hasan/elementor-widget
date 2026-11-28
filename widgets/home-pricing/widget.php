<?php
/**
 * BWE Pricing Plans widget.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;

defined( 'ABSPATH' ) || exit;

class Home_Pricing extends Home_Section {

	protected function slug() {
		return 'home-pricing';
	}

	public function get_title() {
		return esc_html__( 'BWE Pricing Plans', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-price-table';
	}

	public function content() {
		return array(
			'text' => array( __( 'Heading and intro', 'elementor-widget' ), array(
					array( 'showEyebrow', __( 'Show the small label', 'elementor-widget' ), 'switch', array( 'bwe/pricing', 'showEyebrow', 0 ) ),
					array( 'eyebrow', __( 'Small label above the heading', 'elementor-widget' ), 'text', array( 'bwe/pricing', 'eyebrow', 0 ) ),
					array( 'title', __( 'Heading', 'elementor-widget' ), 'area', array( 'bwe/pricing', 'title', 0 ), array(
							'description' => __( 'Put *stars* around words to highlight them.', 'elementor-widget' ),
						) ),
					array( 'headingTag', __( 'Heading level (for SEO)', 'elementor-widget' ), 'select', array( 'bwe/pricing', 'headingTag', 0 ), array(
							'options' => array(
								'' => __( 'Default', 'elementor-widget' ),
								'h1' => 'H1',
								'h2' => 'H2',
								'h3' => 'H3',
								'div' => __( 'Plain text (no heading)', 'elementor-widget' ),
							),
							'description' => __( 'Use one H1 per page.', 'elementor-widget' ),
						) ),
					array( 'showIntro', __( 'Show the intro text', 'elementor-widget' ), 'switch', array( 'bwe/pricing', 'showIntro', 0 ) ),
					array( 'intro', __( 'Intro text', 'elementor-widget' ), 'area', array( 'bwe/pricing', 'intro', 0 ) ),
					array( 'split', __( 'Intro beside the heading', 'elementor-widget' ), 'switch', array( 'bwe/pricing', 'split', 0 ) ),
					array( 'more', __( 'Note under the plans (optional)', 'elementor-widget' ), 'area', array( 'bwe/pricing', 'more', 0 ), array( 'separator' => 'before' ) ),
				) ),
			'starting' => array( __( 'Starting prices box', 'elementor-widget' ), array(
					array( 'starting_showLabel', __( 'Show the box title', 'elementor-widget' ), 'switch', array( 'bwe/starting-prices', 'showLabel', 0 ) ),
					array( 'starting_label', __( 'Box title', 'elementor-widget' ), 'text', array( 'bwe/starting-prices', 'label', 0 ) ),
					array( 'starting_showNote', __( 'Show the note', 'elementor-widget' ), 'switch', array( 'bwe/starting-prices', 'showNote', 0 ) ),
					array( 'starting_note', __( 'Note', 'elementor-widget' ), 'area', array( 'bwe/starting-prices', 'note', 0 ) ),
					array( 'showAll', __( 'Show the link', 'elementor-widget' ), 'switch', array( 'bwe/starting-prices', 'showAll', 0 ) ),
					array( 'allText', __( 'Link text', 'elementor-widget' ), 'text', array( 'bwe/starting-prices', 'allText', 0 ) ),
					array( 'allUrl', __( 'Link address', 'elementor-widget' ), 'url', array( 'bwe/starting-prices', 'allUrl', 0 ) ),
				) ),
			'cost' => array( __( 'Cost explainer box', 'elementor-widget' ), array(
					array( 'cost_badge', __( 'Green label above the title', 'elementor-widget' ), 'csstext', array( '.bwex-cost__title::before' ), array(
							'description' => __( 'Leave empty to keep the default. Do not use quote marks.', 'elementor-widget' ),
						) ),
					array( 'cost_hint', __( 'Swipe hint on phones', 'elementor-widget' ), 'csstext', array( '.bwex-cost__title::after' ), array(
							'description' => __( 'Leave empty to keep the default. Do not use quote marks.', 'elementor-widget' ),
						) ),
					array( 'cost_title', __( 'Box heading', 'elementor-widget' ), 'area', array( 'bwe/cost-panel', 'title', 0 ) ),
				) ),
		);
	}

	public function repeaters() {
		return array(
			'plans' => array(
				'label' => __( 'Price plans', 'elementor-widget' ),
				'title' => 'name',
				'child' => 'bwe/price-plan',
				'fields' => array(
					array( 'name', __( 'Plan name', 'elementor-widget' ), 'text', array( 'name' ) ),
					array( 'price', __( 'Price', 'elementor-widget' ), 'text', array( 'price' ), array(
							'description' => __( 'Put <em>…</em> around the small part, such as / project.', 'elementor-widget' ),
						) ),
					array( 'desc', __( 'Short description', 'elementor-widget' ), 'area', array( 'desc' ) ),
					array( 'featured', __( 'Highlight this plan', 'elementor-widget' ), 'switch', array( 'featured' ) ),
					array( 'badge', __( 'Badge on the highlighted plan', 'elementor-widget' ), 'text', array( 'badge' ) ),
					array( 'features', __( 'Features', 'elementor-widget' ), 'list', array( 'core/list', '', 0 ) ),
					array( 'btnText', __( 'Button text', 'elementor-widget' ), 'text', array( 'btnText' ) ),
					array( 'btnUrl', __( 'Button link', 'elementor-widget' ), 'url', array( 'btnUrl' ), array( 'newtab' => 'btnNewTab' ) ),
					array( 'btnStyle', __( 'Button look', 'elementor-widget' ), 'select', array( 'btnStyle' ), array(
							'options' => array(
								'auto' => __( 'Automatic', 'elementor-widget' ),
								'primary' => __( 'Filled', 'elementor-widget' ),
								'plain' => __( 'Outline', 'elementor-widget' ),
							),
						) ),
				),
			),
			'starting' => array(
				'label' => __( 'Starting prices rows', 'elementor-widget' ),
				'title' => 'label',
				'array' => array( 'bwe/starting-prices', 'items' ),
				'fields' => array(
					array( 'label', __( 'Label', 'elementor-widget' ), 'text', array( 'label' ) ),
					array( 'price', __( 'Price', 'elementor-widget' ), 'text', array( 'price' ) ),
					array( 'url', __( 'Link', 'elementor-widget' ), 'url', array( 'url' ) ),
				),
			),
			'costs' => array(
				'label' => __( 'Cost explainer points', 'elementor-widget' ),
				'title' => 'text',
				'array' => array( 'bwe/cost-panel', 'items' ),
				'fields' => array(
					array( 'text', __( 'Text', 'elementor-widget' ), 'area', array( 'text' ), array(
							'description' => __( 'Put <strong>…</strong> around the point title.', 'elementor-widget' ),
						) ),
				),
			),
		);
	}

	public function animation_items() {
		return '.bwex-planw';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-pricing', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-h2 h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-h2 h2 em' ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'text', '.bwex-intro p' ),
			array( 'grid', __( 'Plan layout (columns and gaps)', 'elementor-widget' ), 'grid', '.bwex-plans.bwex-plans' ),
			array( 'card', __( 'Plan box', 'elementor-widget' ), 'box', '.bwex-plan:not(.bwex-plan--featured)' ),
			array( 'featured', __( 'Highlighted plan box', 'elementor-widget' ), 'box', '.bwex-plan.bwex-plan--featured' ),
			array( 'badge', __( 'Badge', 'elementor-widget' ), 'text', '.bwex-plan .bwex-plan__badge' ),
			array( 'plan_name', __( 'Plan name', 'elementor-widget' ), 'text', '.bwex-plan .bwex-h3 h3' ),
			array( 'price', __( 'Price', 'elementor-widget' ), 'text', '.bwex-plan .bwex-plan__price' ),
			array( 'price_small', __( 'Price: small part', 'elementor-widget' ), 'text', '.bwex-plan .bwex-plan__price em' ),
			array( 'desc', __( 'Plan description', 'elementor-widget' ), 'text', '.bwex-plan .bwex-plan__desc' ),
			array( 'features', __( 'Features', 'elementor-widget' ), 'text', '.bwex-plan ul.bwex-checks li' ),
			array( 'button', __( 'Plan button', 'elementor-widget' ), 'button', '.bwex-plan:not(.bwex-plan--featured) .bwe-btn a' ),
			array( 'button_featured', __( 'Highlighted plan button', 'elementor-widget' ), 'button', '.bwex-plan--featured .bwe-btn a' ),
			array( 'start_box', __( 'Starting prices box', 'elementor-widget' ), 'box', '.bwex-pricenote.bwex-pricenote' ),
			array( 'start_title', __( 'Starting prices: title', 'elementor-widget' ), 'text', '.bwex-pricenote .bwex-pricenote__label' ),
			array( 'start_chip', __( 'Starting prices: price tiles', 'elementor-widget' ), 'button', '.bwex-pricenote .bwex-pricenote__list a' ),
			array( 'start_note', __( 'Starting prices: note', 'elementor-widget' ), 'text', '.bwex-pricenote .bwex-pricenote__note' ),
			array( 'start_all', __( 'Starting prices: link button', 'elementor-widget' ), 'button', '.bwex-pricenote .bwex-pricenote__all a' ),
			array( 'cost_box', __( 'Cost explainer box', 'elementor-widget' ), 'box', '.bwex-cost.bwex-cost' ),
			array( 'cost_heading', __( 'Cost explainer: heading', 'elementor-widget' ), 'text', '.bwex-cost .bwex-cost__title h3' ),
			array( 'cost_grid', __( 'Cost explainer: layout', 'elementor-widget' ), 'grid', '.bwex-cost .bwex-cost__grid' ),
			array( 'cost_card', __( 'Cost explainer: point box', 'elementor-widget' ), 'box', '.bwex-cost .bwex-cost__grid > div' ),
			array( 'cost_text', __( 'Cost explainer: point text', 'elementor-widget' ), 'text', '.bwex-cost .bwex-cost__grid p' ),
			array( 'note', __( 'Note under the plans', 'elementor-widget' ), 'text', '.bwex-more' ),
		);
	}
}
