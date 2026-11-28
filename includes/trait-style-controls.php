<?php
/**
 * Style tab for the home section widgets: one panel section per visible part.
 *
 * A part is array( id, label, type, selector, extra ). The selector is relative to the widget.
 * Every rule ends in !important because the site's own CSS is very specific; nothing is
 * printed until a control is used.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;

defined( 'ABSPATH' ) || exit;

/**
 * Builds style controls from style_parts().
 */
trait Style_Controls {

	/**
	 * The widget wrapper, weighted to beat the site's most specific !important rules.
	 *
	 * @return string
	 */
	private function wrapper() {
		// The :not(#...) parts add id level weight: some site rules start with an id.
		return 'html body:not(#bweew-a):not(#bweew-b):not(#bweew-c) {{WRAPPER}}';
	}

	protected function register_style_controls() {
		foreach ( $this->style_parts() as $part ) {
			list( $id, $label, $type, $selector ) = $part;
			$extra                                = isset( $part[4] ) ? $part[4] : array();

			$this->start_controls_section(
				'style_' . $id,
				array(
					'label' => $label,
					'tab'   => Controls_Manager::TAB_STYLE,
				)
			);
			$this->{'style_' . $type}( $id, $selector, $extra );
			$this->end_controls_section();
		}
	}

	/**
	 * Prefix every selector in a comma list with the widget wrapper.
	 *
	 * @param string $selector Selector list, without commas inside brackets.
	 * @param string $suffix   Added to each selector, such as ":hover".
	 * @return string
	 */
	private function sel( $selector, $suffix = '' ) {
		$parts = array();

		foreach ( explode( ',', $selector ) as $one ) {
			$parts[] = $this->wrapper() . ' ' . trim( $one ) . $suffix;
		}

		return implode( ', ', $parts );
	}

	/* ---- Single controls ---- */

	private function ctl_color( $id, $label, $selector, $css ) {
		$this->add_control(
			$id,
			array(
				'label'     => $label,
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( $selector => $css ),
			)
		);
	}

	private function ctl_slider( $id, $label, $selector, $css, $max = 200, array $units = array( 'px', 'em', 'rem', '%', 'vw' ), array $args = array() ) {
		$this->add_responsive_control(
			$id,
			array_merge(
				array(
					'label'      => $label,
					'type'       => Controls_Manager::SLIDER,
					'size_units' => $units,
					'range'      => array(
						'px' => array(
							'min' => 0,
							'max' => $max,
						),
					),
					'selectors'  => array( $selector => $css ),
				),
				$args
			)
		);
	}

	private function ctl_box_sides( $id, $label, $selector, $property ) {
		$value = 'border-radius' === $property
			? 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;'
			: $property . '-top: {{TOP}}{{UNIT}} !important; ' . $property . '-right: {{RIGHT}}{{UNIT}} !important; ' . $property . '-bottom: {{BOTTOM}}{{UNIT}} !important; ' . $property . '-left: {{LEFT}}{{UNIT}} !important;';

		$this->add_responsive_control(
			$id,
			array(
				'label'      => $label,
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem', '%' ),
				'selectors'  => array( $selector => $value ),
			)
		);
	}

	private function ctl_align( $id, $selector ) {
		$this->add_responsive_control(
			$id,
			array(
				'label'     => esc_html__( 'Text alignment', 'elementor-widget' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'elementor-widget' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'elementor-widget' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'elementor-widget' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors' => array( $selector => 'text-align: {{VALUE}} !important;' ),
			)
		);
	}

	private function ctl_typography( $id, $selector ) {
		$size = '{{SIZE}}{{UNIT}} !important;';

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'           => $id,
				'label'          => esc_html__( 'Font', 'elementor-widget' ),
				'selector'       => $selector,
				'fields_options' => array(
					'font_family'     => array( 'selectors' => array( '{{SELECTOR}}' => 'font-family: "{{VALUE}}", sans-serif !important;' ) ),
					'font_size'       => array( 'selectors' => array( '{{SELECTOR}}' => 'font-size: ' . $size ) ),
					'font_weight'     => array( 'selectors' => array( '{{SELECTOR}}' => 'font-weight: {{VALUE}} !important;' ) ),
					'text_transform'  => array( 'selectors' => array( '{{SELECTOR}}' => 'text-transform: {{VALUE}} !important;' ) ),
					'font_style'      => array( 'selectors' => array( '{{SELECTOR}}' => 'font-style: {{VALUE}} !important;' ) ),
					'text_decoration' => array( 'selectors' => array( '{{SELECTOR}}' => 'text-decoration: {{VALUE}} !important;' ) ),
					'line_height'     => array( 'selectors' => array( '{{SELECTOR}}' => 'line-height: ' . $size ) ),
					'letter_spacing'  => array( 'selectors' => array( '{{SELECTOR}}' => 'letter-spacing: ' . $size ) ),
					'word_spacing'    => array( 'selectors' => array( '{{SELECTOR}}' => 'word-spacing: ' . $size ) ),
				),
			)
		);
	}

	private function ctl_border( $id, $selector ) {
		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'           => $id,
				'selector'       => $selector,
				'fields_options' => array(
					'border' => array( 'selectors' => array( '{{SELECTOR}}' => 'border-style: {{VALUE}} !important;' ) ),
					'width'  => array( 'selectors' => array( '{{SELECTOR}}' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;' ) ),
					'color'  => array( 'selectors' => array( '{{SELECTOR}}' => 'border-color: {{VALUE}} !important;' ) ),
				),
			)
		);
	}

	private function ctl_shadow( $id, $selector ) {
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'           => $id,
				'selector'       => $selector,
				'fields_options' => array(
					'box_shadow' => array( 'selectors' => array( '{{SELECTOR}}' => 'box-shadow: {{HORIZONTAL}}px {{VERTICAL}}px {{BLUR}}px {{SPREAD}}px {{COLOR}} {{box_shadow_position.VALUE}} !important;' ) ),
				),
			)
		);
	}

	private function ctl_background( $id, $label, $selector ) {
		// Also clears the site's gradient, which would otherwise cover the color.
		$this->ctl_color( $id, $label, $selector, 'background-color: {{VALUE}} !important; background-image: none !important;' );
	}

	/* ---- Part types ---- */

	/** Whole section: background, spacing, width. */
	protected function style_section( $id, $selector, array $extra ) {
		$box = $this->sel( $selector );

		$this->ctl_background( $id . '_bg', esc_html__( 'Background color', 'elementor-widget' ), $box );
		$this->add_responsive_control(
			$id . '_bg_image',
			array(
				'label'     => esc_html__( 'Background image', 'elementor-widget' ),
				'type'      => Controls_Manager::MEDIA,
				'selectors' => array( $box => 'background-image: url("{{URL}}") !important; background-size: cover !important; background-position: center !important;' ),
			)
		);
		$this->ctl_box_sides( $id . '_padding', esc_html__( 'Inner space (padding)', 'elementor-widget' ), $box, 'padding' );
		$this->ctl_box_sides( $id . '_margin', esc_html__( 'Outer space (margin)', 'elementor-widget' ), $box, 'margin' );
		$this->ctl_slider( $id . '_min_height', esc_html__( 'Minimum height', 'elementor-widget' ), $box, 'min-height: {{SIZE}}{{UNIT}} !important;', 1200, array( 'px', 'vh' ) );

		if ( ! empty( $extra['content'] ) ) {
			$this->ctl_slider( $id . '_width', esc_html__( 'Content width', 'elementor-widget' ), $this->sel( $extra['content'] ), 'width: 100% !important; max-width: {{SIZE}}{{UNIT}} !important; margin-left: auto !important; margin-right: auto !important;', 1800, array( 'px', '%', 'vw' ) );
		}

		$this->ctl_color( $id . '_border_color', esc_html__( 'Border line color', 'elementor-widget' ), $box, 'border-color: {{VALUE}} !important;' );
	}

	/** Any piece of text. */
	protected function style_text( $id, $selector, array $extra ) {
		$text = $this->sel( $selector );

		// The fill and outline colors cover headings and numbers the site draws as outlines.
		$this->ctl_color( $id . '_color', esc_html__( 'Text color', 'elementor-widget' ), $text, 'color: {{VALUE}} !important; -webkit-text-fill-color: {{VALUE}} !important; -webkit-text-stroke-color: {{VALUE}} !important;' );
		if ( ! empty( $extra['hover'] ) ) {
			$this->ctl_color( $id . '_hover', esc_html__( 'Color on mouse over', 'elementor-widget' ), $this->sel( $selector, ':hover' ), 'color: {{VALUE}} !important;' );
		}
		$this->ctl_typography( $id . '_font', $text );
		$this->ctl_align( $id . '_align', $text );
		$this->ctl_slider( $id . '_width', esc_html__( 'Maximum width', 'elementor-widget' ), $text, 'max-width: {{SIZE}}{{UNIT}} !important;', 1400, array( 'px', '%', 'em' ) );
		$this->ctl_slider( $id . '_space', esc_html__( 'Space below', 'elementor-widget' ), $text, 'margin-bottom: {{SIZE}}{{UNIT}} !important;', 120 );
	}

	/** A card or panel. */
	protected function style_box( $id, $selector, array $extra ) {
		$box = $this->sel( $selector );

		$this->ctl_box_sides( $id . '_padding', esc_html__( 'Inner space (padding)', 'elementor-widget' ), $box, 'padding' );
		$this->ctl_box_sides( $id . '_radius', esc_html__( 'Rounded corners', 'elementor-widget' ), $box, 'border-radius' );

		$this->start_controls_tabs( $id . '_tabs' );

		$states = array(
			'normal' => array( esc_html__( 'Normal', 'elementor-widget' ), $box ),
			'hover'  => array( esc_html__( 'Mouse over', 'elementor-widget' ), $this->sel( $selector, ':hover' ) ),
		);

		foreach ( $states as $state => list( $label, $target ) ) {
			$this->start_controls_tab( "{$id}_{$state}", array( 'label' => $label ) );
			$this->ctl_background( "{$id}_{$state}_bg", esc_html__( 'Background color', 'elementor-widget' ), $target );
			if ( 'normal' === $state ) {
				$this->ctl_border( "{$id}_{$state}_border", $target );
			} else {
				$this->ctl_color( "{$id}_{$state}_border_color", esc_html__( 'Border color', 'elementor-widget' ), $target, 'border-color: {{VALUE}} !important;' );
				// "translate" does not clash with the GSAP animations, which use "transform".
				$this->ctl_slider( "{$id}_lift", esc_html__( 'Move up on mouse over', 'elementor-widget' ), $target, 'translate: 0 -{{SIZE}}{{UNIT}};', 30, array( 'px' ) );
			}
			$this->ctl_shadow( "{$id}_{$state}_shadow", $target );
			$this->end_controls_tab();
		}

		$this->end_controls_tabs();
	}

	/** Buttons and button-like links. */
	protected function style_button( $id, $selector, array $extra ) {
		$button = $this->sel( $selector );

		$this->ctl_typography( $id . '_font', $this->sel( $selector ) );
		$this->ctl_box_sides( $id . '_padding', esc_html__( 'Inner space (padding)', 'elementor-widget' ), $button, 'padding' );
		$this->ctl_box_sides( $id . '_radius', esc_html__( 'Rounded corners', 'elementor-widget' ), $button, 'border-radius' );
		$this->ctl_slider( $id . '_height', esc_html__( 'Button height', 'elementor-widget' ), $button, 'min-height: {{SIZE}}{{UNIT}} !important;', 90, array( 'px' ) );
		$this->ctl_slider( $id . '_min_width', esc_html__( 'Button width', 'elementor-widget' ), $button, 'min-width: {{SIZE}}{{UNIT}} !important; justify-content: center;', 600, array( 'px', '%' ) );

		$this->start_controls_tabs( $id . '_tabs' );

		$states = array(
			'normal' => array( esc_html__( 'Normal', 'elementor-widget' ), $button ),
			'hover'  => array( esc_html__( 'Mouse over', 'elementor-widget' ), $this->sel( $selector, ':hover' ) . ', ' . $this->sel( $selector, ':focus-visible' ) ),
		);

		foreach ( $states as $state => list( $label, $target ) ) {
			// Inner spans (Elementor style buttons) follow the button's text color.
			$inner = implode( ', ', array_map( function ( $one ) { return trim( $one ) . ' span'; }, explode( ',', $target ) ) );

			$this->start_controls_tab( "{$id}_{$state}", array( 'label' => $label ) );
			$this->ctl_color( "{$id}_{$state}_color", esc_html__( 'Text color', 'elementor-widget' ), $target . ', ' . $inner, 'color: {{VALUE}} !important;' );
			$this->ctl_background( "{$id}_{$state}_bg", esc_html__( 'Background color', 'elementor-widget' ), $target );
			if ( 'normal' === $state ) {
				$this->ctl_border( "{$id}_{$state}_border", $target );
			} else {
				$this->ctl_color( "{$id}_{$state}_border_color", esc_html__( 'Border color', 'elementor-widget' ), $target, 'border-color: {{VALUE}} !important;' );
			}
			$this->ctl_shadow( "{$id}_{$state}_shadow", $target );
			$this->end_controls_tab();
		}

		$this->end_controls_tabs();
	}

	/** Card layout: columns and gap. */
	protected function style_grid( $id, $selector, array $extra ) {
		$grid = $this->sel( $selector );

		if ( ! isset( $extra['columns'] ) || $extra['columns'] ) {
			$options = array( '' => esc_html__( 'Default', 'elementor-widget' ) );
			for ( $i = 1; $i <= 6; $i++ ) {
				$options[ (string) $i ] = (string) $i;
			}

			$this->add_responsive_control(
				$id . '_columns',
				array(
					'label'       => esc_html__( 'Columns', 'elementor-widget' ),
					'type'        => Controls_Manager::SELECT,
					'options'     => $options,
					'default'     => '',
					'description' => esc_html__( 'Set it for each screen size with the device icon. A swipe slider ignores columns.', 'elementor-widget' ),
					'selectors'   => array(
						// Some rows are flex boxes; they become a grid once a column count is chosen.
						$grid                   => ( empty( $extra['force_grid'] ) ? '' : 'display: grid !important; ' ) . 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr)) !important;',
						$this->sel( $selector, ' > *' ) => 'grid-column: auto !important; grid-row: auto !important;',
					),
				)
			);
		}

		$this->ctl_slider( $id . '_column_gap', esc_html__( 'Space between columns', 'elementor-widget' ), $grid, 'column-gap: {{SIZE}}{{UNIT}} !important;', 120 );
		$this->ctl_slider( $id . '_row_gap', esc_html__( 'Space between rows', 'elementor-widget' ), $grid, 'row-gap: {{SIZE}}{{UNIT}} !important;', 120 );
	}

	/** Pictures and videos. */
	protected function style_image( $id, $selector, array $extra ) {
		$image = $this->sel( $selector );

		$this->ctl_slider( $id . '_height', esc_html__( 'Height', 'elementor-widget' ), $image, 'height: {{SIZE}}{{UNIT}} !important; aspect-ratio: auto !important; object-fit: cover;', 800, array( 'px', 'vh' ) );
		$this->ctl_slider( $id . '_width', esc_html__( 'Maximum width', 'elementor-widget' ), $image, 'max-width: {{SIZE}}{{UNIT}} !important;', 1200, array( 'px', '%' ) );
		$this->ctl_box_sides( $id . '_radius', esc_html__( 'Rounded corners', 'elementor-widget' ), $image, 'border-radius' );
		$this->ctl_border( $id . '_border', $image );
		$this->ctl_shadow( $id . '_shadow', $image );
	}

	/** The highlighted words inside a heading. */
	protected function style_highlight( $id, $selector, array $extra ) {
		$words = $this->sel( $selector );

		$this->ctl_color( $id . '_color', esc_html__( 'Text color', 'elementor-widget' ), $words, 'color: {{VALUE}} !important;' );
		$this->add_control(
			$id . '_style',
			array(
				'label'                => esc_html__( 'Marker style', 'elementor-widget' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => '',
				'options'              => array(
					''          => esc_html__( 'Default', 'elementor-widget' ),
					'highlight' => esc_html__( 'Highlighter', 'elementor-widget' ),
					'underline' => esc_html__( 'Underline', 'elementor-widget' ),
					'none'      => esc_html__( 'None', 'elementor-widget' ),
				),
				'selectors_dictionary' => array(
					'highlight' => 'background: linear-gradient(transparent 62%, var(--bweew-mark, #c8ff3d) 62%, var(--bweew-mark, #c8ff3d) 94%, transparent 94%) !important;',
					'underline' => 'background: linear-gradient(var(--bweew-mark, #c8ff3d), var(--bweew-mark, #c8ff3d)) 0 96% / 100% .09em no-repeat !important;',
					'none'      => 'background: none !important;',
				),
				'selectors'            => array( $words => '{{VALUE}}' ),
			)
		);
		$this->add_control(
			$id . '_mark',
			array(
				'label'     => esc_html__( 'Marker color', 'elementor-widget' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( $words => '--bweew-mark: {{VALUE}};' ),
				'condition' => array( $id . '_style' => array( 'highlight', 'underline' ) ),
			)
		);
		$this->ctl_typography( $id . '_font', $words );
	}

	/** The home hero draws its underline as a separate line. */
	protected function style_underline( $id, $selector, array $extra ) {
		$words = $this->sel( $selector );
		$line  = $this->sel( $selector, '::after' );

		$this->ctl_color( $id . '_color', esc_html__( 'Text color', 'elementor-widget' ), $words, 'color: {{VALUE}} !important;' );
		$this->ctl_color( $id . '_line', esc_html__( 'Underline color', 'elementor-widget' ), $line, 'background: {{VALUE}} !important; box-shadow: none !important;' );
		$this->ctl_slider( $id . '_thickness', esc_html__( 'Underline thickness', 'elementor-widget' ), $line, 'height: {{SIZE}}{{UNIT}} !important;', 30, array( 'px', 'em' ) );
		$this->ctl_typography( $id . '_font', $words );
	}

	/** Small round or square icons and markers. */
	protected function style_icon( $id, $selector, array $extra ) {
		$icon = $this->sel( $selector );

		$this->ctl_color( $id . '_color', esc_html__( 'Color', 'elementor-widget' ), $icon, 'color: {{VALUE}} !important;' );
		$this->ctl_background( $id . '_bg', esc_html__( 'Background color', 'elementor-widget' ), $icon );
		$this->ctl_slider( $id . '_size', esc_html__( 'Size', 'elementor-widget' ), $icon, 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;', 96, array( 'px' ) );
		$this->ctl_box_sides( $id . '_radius', esc_html__( 'Rounded corners', 'elementor-widget' ), $icon, 'border-radius' );
	}
}
