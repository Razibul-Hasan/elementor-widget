<?php
/**
 * A second design for the home page. One widget per section, chosen with "Section".
 *
 * The starting text is in content.json; the Elementor fields are made from it.
 * Markup is in sections/<section>.php.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Plugin;
use BWE\ElementorWidget\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Showcase home sections.
 */
class Showcase_Home extends Widget_Base {

	const FONT = 'bweew-showcase-home-font';

	protected function slug() {
		return 'showcase-home';
	}

	public function get_title() {
		return esc_html__( 'BWE Showcase Home', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-featured-image';
	}

	public function get_categories() {
		return array( Plugin::CATEGORY_HOME );
	}

	public function get_keywords() {
		return array( 'bwe', 'home', 'showcase', 'landing' );
	}

	protected function uses_script() {
		return true;
	}

	public function get_style_depends() {
		if ( ! wp_style_is( self::FONT, 'registered' ) ) {
			wp_register_style( self::FONT, 'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts URL.
		}

		return array_merge( array( self::FONT ), parent::get_style_depends() );
	}

	/**
	 * Starting content of every section.
	 *
	 * @return array
	 */
	private static function content() {
		static $content = null;

		if ( null === $content ) {
			$content = (array) json_decode( (string) file_get_contents( __DIR__ . '/content.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
		}

		return $content;
	}

	/**
	 * "button_url" becomes "Button url".
	 *
	 * @param string $key Field key.
	 * @return string
	 */
	private static function label( $key ) {
		return ucfirst( str_replace( '_', ' ', $key ) );
	}

	/**
	 * The Elementor field for one piece of content.
	 *
	 * @param string $key   Field key.
	 * @param string $value Starting value.
	 * @return array
	 */
	private static function control( $key, $value ) {
		$type = Controls_Manager::TEXT;

		if ( in_array( $key, array( 'answer', 'body' ), true ) ) {
			$type = Controls_Manager::WYSIWYG;
		} elseif ( false !== strpos( $value, "\n" ) || ( strlen( $value ) > 70 && '_url' !== substr( $key, -4 ) ) ) {
			$type = Controls_Manager::TEXTAREA;
		}

		$control = array(
			'label'       => self::label( $key ),
			'type'        => $type,
			'default'     => $value,
			'label_block' => true,
		);

		if ( in_array( $key, array( 'links', 'demos' ), true ) ) {
			$control['description'] = esc_html__( 'One link per line: Label|/address/', 'elementor-widget' );
		}

		return $control;
	}

	protected function register_controls() {
		$content = self::content();
		$options = array();

		foreach ( array_keys( $content ) as $section ) {
			$options[ $section ] = self::label( $section );
		}

		$this->start_controls_section( 'section_choice', array( 'label' => esc_html__( 'Section', 'elementor-widget' ) ) );
		$this->add_control(
			'section',
			array(
				'label'   => esc_html__( 'Section', 'elementor-widget' ),
				'type'    => Controls_Manager::SELECT,
				'options' => $options,
				'default' => 'hero',
			)
		);
		$this->end_controls_section();

		foreach ( $content as $section => $fields ) {
			$this->start_controls_section(
				'section_' . $section,
				array(
					'label'     => esc_html__( 'Content', 'elementor-widget' ),
					'condition' => array( 'section' => $section ),
				)
			);

			foreach ( $fields as $key => $value ) {
				if ( ! is_array( $value ) ) {
					$this->add_control( $section . '__' . $key, self::control( $key, $value ) );
					continue;
				}

				$repeater = new Repeater();

				foreach ( $value[0] as $row_key => $row_value ) {
					$repeater->add_control( $row_key, self::control( $row_key, $row_value ) );
				}

				$title = array_key_exists( 'name', $value[0] ) ? 'name' : (string) key( $value[0] );

				$this->add_control(
					$section . '__' . $key,
					array(
						'label'       => self::label( $key ),
						'type'        => Controls_Manager::REPEATER,
						'fields'      => $repeater->get_controls(),
						'default'     => $value,
						'title_field' => '{{{ ' . $title . ' }}}',
					)
				);
			}

			$this->end_controls_section();
		}

		$this->register_video_slider_controls();
	}

	/**
	 * "Phone slider" panel of the testimonials section.
	 */
	private function register_video_slider_controls() {
		$this->start_controls_section(
			'section_video_slider',
			array(
				'label'     => esc_html__( 'Phone slider', 'elementor-widget' ),
				'condition' => array( 'section' => 'testimonials' ),
			)
		);

		$this->add_control(
			'testimonials_ms_layout',
			array(
				'label'       => esc_html__( 'Videos on phones', 'elementor-widget' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'slider',
				'label_block' => true,
				'options'     => array(
					'slider' => esc_html__( 'Swipe slider', 'elementor-widget' ),
					'list'   => esc_html__( 'Side by side', 'elementor-widget' ),
				),
			)
		);

		$on = array( 'testimonials_ms_layout' => 'slider' );

		$this->add_control(
			'testimonials_ms_width',
			array(
				'label'     => esc_html__( 'Video width on phones (%)', 'elementor-widget' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 78,
				'min'       => 50,
				'max'       => 100,
				'condition' => $on,
			)
		);

		$switches = array(
			'testimonials_ms_tablet' => array( esc_html__( 'Slider on tablets too', 'elementor-widget' ), '' ),
			'testimonials_ms_dots'   => array( esc_html__( 'Show dots', 'elementor-widget' ), 'yes' ),
			'testimonials_ms_arrows' => array( esc_html__( 'Show arrows', 'elementor-widget' ), 'yes' ),
		);

		foreach ( $switches as $id => list( $label, $default ) ) {
			$this->add_control(
				$id,
				array(
					'label'     => $label,
					'type'      => Controls_Manager::SWITCHER,
					'default'   => $default,
					'condition' => $on,
				)
			);
		}

		$this->end_controls_section();
	}

	/**
	 * The video row's slider classes, style and dots/arrows, using the block plugin's slider.
	 * Empty when the slider is off, so the section prints its usual markup.
	 *
	 * @param array $settings Widget settings.
	 * @param int   $count    Number of videos.
	 * @return array{0: string, 1: string, 2: string} [ classes, style value, dots and arrows ]
	 */
	protected function video_slider( array $settings, $count ) {
		if ( $count < 2 || 'list' === ( $settings['testimonials_ms_layout'] ?? 'slider' ) || ! function_exists( 'bwe_gw_slider_list_attrs' ) ) {
			return array( '', '', '' );
		}

		$attributes = array(
			'phoneLayout'  => 'slider',
			'sliderTablet' => ! empty( $settings['testimonials_ms_tablet'] ),
			'slideWidth'   => (int) ( $settings['testimonials_ms_width'] ?? 78 ),
			'sliderDots'   => ! empty( $settings['testimonials_ms_dots'] ?? 'yes' ),
			'sliderArrows' => ! empty( $settings['testimonials_ms_arrows'] ?? 'yes' ),
		);

		// The slider's styles are not loaded by itself on a page with no other slider.
		wp_enqueue_style(
			'bwe-gw-blocks',
			plugins_url( 'assets/css/blocks.css', BWE_GW_DIR . '/bestwebexpert-gutenberg-widget.php' ),
			array(),
			(string) filemtime( BWE_GW_DIR . '/assets/css/blocks.css' )
		);

		list( $classes, $style ) = bwe_gw_slider_list_attrs( $attributes );

		return array( $classes, $style, bwe_gw_slider_nav( $attributes, $count ) );
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$content  = self::content();
		$section  = isset( $content[ $settings['section'] ] ) ? $settings['section'] : 'hero';
		$data     = array();

		foreach ( $content[ $section ] as $key => $value ) {
			$id           = $section . '__' . $key;
			$data[ $key ] = isset( $settings[ $id ] ) ? $settings[ $id ] : $value;
		}

		printf( '<div class="sch sch--%s">', esc_attr( $section ) );
		include __DIR__ . '/sections/' . $section . '.php';
		echo '</div>';
	}

	/**
	 * A site address: "/contact/" becomes the full address, anything else stays.
	 *
	 * @param string $url Address.
	 * @return string Escaped address.
	 */
	protected function url( $url ) {
		$url = (string) $url;

		if ( '/' === substr( $url, 0, 1 ) && '//' !== substr( $url, 0, 2 ) ) {
			$url = home_url( $url );
		}

		return esc_url( $url );
	}

	/**
	 * Rich text with site addresses completed.
	 *
	 * @param string $html Text.
	 * @return string Safe HTML.
	 */
	protected function rich( $html ) {
		return wp_kses_post( str_replace( 'href="/', 'href="' . esc_url( home_url( '/' ) ), (string) $html ) );
	}

	/**
	 * Lines of a text box, each split at "|".
	 *
	 * @param string $text  Text.
	 * @param int    $parts Number of parts every line must have.
	 * @return array[]
	 */
	protected function lines( $text, $parts = 1 ) {
		$lines = array();

		foreach ( preg_split( '/\R/', (string) $text ) as $line ) {
			if ( '' !== trim( $line ) ) {
				$lines[] = array_pad( array_map( 'trim', explode( '|', $line, $parts ) ), $parts, '' );
			}
		}

		return $lines;
	}

	/**
	 * Eyebrow, heading and intro shared by most sections.
	 *
	 * @param array  $data  Section content.
	 * @param string $extra Extra class.
	 */
	protected function head( array $data, $extra = '' ) {
		?>
		<header class="sch-head <?php echo esc_attr( $extra ); ?>" data-sch-reveal>
			<p class="sch-eyebrow"><?php echo esc_html( $data['eyebrow'] ); ?></p>
			<h2 class="sch-h2"><?php echo esc_html( $data['title'] ); ?> <em><?php echo esc_html( $data['highlight'] ); ?></em></h2>
			<?php if ( ! empty( $data['text'] ) ) : ?>
				<p class="sch-intro"><?php echo esc_html( $data['text'] ); ?></p>
			<?php endif; ?>
		</header>
		<?php
	}

	/**
	 * A button.
	 *
	 * @param string $text  Label.
	 * @param string $url   Address.
	 * @param string $style lime, dark or ghost.
	 */
	protected function button( $text, $url, $style = 'lime' ) {
		if ( '' === trim( (string) $text ) ) {
			return;
		}

		printf(
			'<a class="sch-btn sch-btn--%1$s" href="%2$s"><span>%3$s</span><i aria-hidden="true">%4$s</i></a>',
			esc_attr( $style ),
			$this->url( $url ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by url().
			esc_html( $text ),
			$this->icon( 'arrow' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed markup.
		);
	}

	/**
	 * Inline line icon.
	 *
	 * @param string $name Icon name.
	 * @return string
	 */
	protected function icon( $name ) {
		$paths = array(
			'arrow'   => 'M5 12h14M13 6l6 6-6 6',
			'check'   => 'M5 12.5l4.5 4.5L19 7.5',
			'code'    => 'M8 7l-5 5 5 5M16 7l5 5-5 5M14 4l-4 16',
			'cart'    => 'M3 4h2l2.4 11h10.2L20 7H6M9 20h.01M17 20h.01',
			'blocks'  => 'M4 4h7v7H4zM4 13h7v7H4zM13 13h7v7h-7zM14 3h7v7h-7z',
			'palette' => 'M12 3a9 9 0 100 18c1.5 0 2-1 1.5-2s0-2.5 1.5-2.5h3a3 3 0 003-3.5C21 7 17 3 12 3zM7.5 11h.01M10 7.5h.01M15 7.5h.01',
			'plug'    => 'M9 3v5M15 3v5M6 8h12v3a6 6 0 01-12 0zM12 17v4',
			'gauge'   => 'M4 18a9 9 0 1116 0M12 14l4-5',
			'spark'   => 'M12 3l2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2z',
			'refresh' => 'M20 11a8 8 0 00-14.5-4M4 4v4h4M4 13a8 8 0 0014.5 4M20 20v-4h-4',
			'shield'  => 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6zM8.5 12l2.5 2.5 4.5-5',
			'phone'   => 'M7 3h10v18H7zM11 18h2',
			'target'  => 'M12 3a9 9 0 100 18 9 9 0 000-18zM12 8a4 4 0 100 8 4 4 0 000-8zM12 12h.01',
			'pin'     => 'M12 21s7-6.5 7-12a7 7 0 10-14 0c0 5.5 7 12 7 12zM12 7a2 2 0 100 4 2 2 0 000-4z',
			'cup'     => 'M5 8h12v5a6 6 0 01-12 0zM17 9h2a2.5 2.5 0 010 5h-2M5 21h12',
			'heart'   => 'M12 20S4 15 4 9.5A4.2 4.2 0 0112 7a4.2 4.2 0 018 2.5C20 15 12 20 12 20z',
			'rocket'  => 'M12 15l-3-3c1.5-5 5-8.5 11-9-.5 6-4 9.5-9 11zM9 12H5l3-4h4M12 15v4l4-3v-4M6 16l-2 4 4-2',
			'play'    => 'M8 5l11 7-11 7z',
		);

		return sprintf(
			'<svg class="sch-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="%s"/></svg>',
			esc_attr( isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['spark'] )
		);
	}
}
