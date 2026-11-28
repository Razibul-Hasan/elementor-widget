<?php
/**
 * Phone slider for the section widgets: a card list in the finished section swipes sideways on
 * phones. The slider itself (classes, dots, arrows, script, styles) is the one in the
 * BestWebExpert block plugin (includes/mobile-slider.php); this only applies it to the list,
 * so the saved layouts and the blocks stay as they are.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

trait Phone_Slider {

	/**
	 * Widgets whose sections can hold one of these lists.
	 *
	 * @param string $slug Widget slug.
	 */
	public static function has_phone_slider( $slug ) {
		return in_array( $slug, array( 'home-services', 'home-process', 'home-pricing', 'page-section' ), true );
	}

	/**
	 * The lists that can slide: class on the list => whether it slides unless told otherwise.
	 * Price plans stay stacked, because prices are easier to compare one under the other.
	 *
	 * @return array<string, bool>
	 */
	private static function slider_targets() {
		return array(
			'bwex-svc__grid'  => true,
			'bwex-spec__list' => true,
			'bwex-who__list'  => true,
			'bwex-num--row'   => true,
			'bwex-plans'      => false,
		);
	}

	/**
	 * The panel.
	 */
	protected function register_phone_slider_controls() {
		$this->start_controls_section( 'section_phone_slider', array( 'label' => __( 'Phone slider', 'elementor-widget' ) ) );

		$this->add_control(
			'bwe_ms_layout',
			array(
				'label'       => __( 'Cards on phones', 'elementor-widget' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'label_block' => true,
				'options'     => array(
					''       => __( 'Automatic (price plans stay stacked)', 'elementor-widget' ),
					'slider' => __( 'Swipe slider', 'elementor-widget' ),
					'list'   => __( 'Stacked list', 'elementor-widget' ),
				),
			)
		);

		$on = array( 'bwe_ms_layout!' => 'list' );

		$this->add_control(
			'bwe_ms_tablet',
			array(
				'label'     => __( 'Slider on tablets too', 'elementor-widget' ),
				'type'      => Controls_Manager::SWITCHER,
				'default'   => 'yes',
				'condition' => $on,
			)
		);
		$this->add_control(
			'bwe_ms_width',
			array(
				'label'     => __( 'Card width on phones (%)', 'elementor-widget' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 85,
				'min'       => 50,
				'max'       => 100,
				'condition' => $on,
			)
		);
		foreach ( array(
			'bwe_ms_dots'   => __( 'Show dots', 'elementor-widget' ),
			'bwe_ms_arrows' => __( 'Show arrows', 'elementor-widget' ),
		) as $id => $label ) {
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

		$this->end_controls_section();
	}

	/**
	 * The section HTML with its card lists turned into sliders.
	 *
	 * @param string $html     Section HTML.
	 * @param array  $settings Widget settings.
	 * @return string
	 */
	public static function slider_html( $html, array $settings ) {
		$choice = isset( $settings['bwe_ms_layout'] ) ? (string) $settings['bwe_ms_layout'] : '';

		if ( 'list' === $choice || ! function_exists( 'bwe_gw_slider_list_attrs' ) ) {
			return $html;
		}

		foreach ( self::slider_targets() as $target => $auto ) {
			if ( 'slider' !== $choice && ! $auto ) {
				continue;
			}
			$html = self::slide_lists( $html, $target, $settings );
		}

		return $html;
	}

	/**
	 * Turn every list carrying one class into a slider.
	 *
	 * @param string $html     Section HTML.
	 * @param string $target   Class name.
	 * @param array  $settings Widget settings.
	 * @return string
	 */
	private static function slide_lists( $html, $target, array $settings ) {
		// The class as a whole word inside the opening tag of a list or its wrapper.
		$open  = '#<(ul|ol|div)\b[^>]*\bclass="(?:[^"]*\s)?' . preg_quote( $target, '#' ) . '(?:\s[^"]*)?"[^>]*>#';
		$from  = 0;
		$guard = 0;

		while ( $guard++ < 20 && preg_match( $open, $html, $match, PREG_OFFSET_CAPTURE, $from ) ) {
			list( $tag, $start ) = $match[0];
			$after               = $start + strlen( $tag );
			$list                = self::walk_list( $html, $after );
			$from                = $after;

			// One card has nothing to swipe to.
			if ( null === $list || $list['count'] < 2 ) {
				continue;
			}

			$attributes = array(
				'phoneLayout'  => 'slider',
				'sliderTablet' => ! array_key_exists( 'bwe_ms_tablet', $settings ) || ! empty( $settings['bwe_ms_tablet'] ),
				'slideWidth'   => isset( $settings['bwe_ms_width'] ) ? (int) $settings['bwe_ms_width'] : 85,
				'sliderDots'   => ! array_key_exists( 'bwe_ms_dots', $settings ) || ! empty( $settings['bwe_ms_dots'] ),
				'sliderArrows' => ! array_key_exists( 'bwe_ms_arrows', $settings ) || ! empty( $settings['bwe_ms_arrows'] ),
			);

			list( $classes, $style ) = bwe_gw_slider_list_attrs( $attributes );

			$new = preg_replace( '#\bclass="([^"]*)"#', 'class="$1 ' . esc_attr( $classes ) . '"', $tag, 1 );
			$new = preg_match( '#\sstyle="#', $new )
				? preg_replace( '#(\sstyle="[^"]*?);?"#', '$1;' . esc_attr( $style ) . '"', $new, 1 )
				: substr( $new, 0, -1 ) . ' style="' . esc_attr( $style ) . '">';

			$nav  = bwe_gw_slider_nav( $attributes, $list['count'] );
			$html = substr( $html, 0, $start ) . $new . substr( $html, $after, $list['end'] - $after ) . $nav . substr( $html, $list['end'] );
			$from = $start + strlen( $new );
		}

		return $html;
	}

	/**
	 * Follow the tags from just inside a list to its closing tag.
	 *
	 * @param string $html HTML.
	 * @param int    $from Offset just after the list's opening tag.
	 * @return array|null 'end' => offset after the closing tag, 'count' => direct children.
	 */
	private static function walk_list( $html, $from ) {
		$void  = array( 'area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'source', 'track', 'wbr' );
		$token = '#<!--.*?-->|<(script|style)\b[^>]*>.*?</\1>|<(/?)([a-zA-Z][a-zA-Z0-9-]*)\b(?:"[^"]*"|\'[^\']*\'|[^\'">])*?(/?)>#s';
		$depth = 0;
		$count = 0;

		while ( preg_match( $token, $html, $m, PREG_OFFSET_CAPTURE, $from ) ) {
			$from = $m[0][1] + strlen( $m[0][0] );

			// Comments, scripts and styles are not cards.
			if ( ! isset( $m[3] ) || '' === $m[3][0] ) {
				continue;
			}

			if ( '/' === $m[2][0] ) {
				if ( 0 === $depth ) {
					return array(
						'end'   => $from,
						'count' => $count,
					);
				}
				--$depth;
				continue;
			}

			if ( 0 === $depth ) {
				++$count;
			}
			if ( '/' !== $m[4][0] && ! in_array( strtolower( $m[3][0] ), $void, true ) ) {
				++$depth;
			}
		}

		return null;
	}
}
