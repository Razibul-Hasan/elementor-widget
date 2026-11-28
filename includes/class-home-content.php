<?php
/**
 * Makes an Elementor page with "BWE Home" widgets behave like the home page.
 *
 * The Gutenberg Widget plugin decides which styles, scripts, wrappers and schema a page
 * gets by reading its block markup. An Elementor page has none, so this hands it the
 * blocks its widgets will print.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget;

defined( 'ABSPATH' ) || exit;

/**
 * Bridge between Elementor page data and the block based design layer.
 */
class Home_Content {

	const WIDGET_PREFIX = 'bweew-home-';
	const SCRIPT        = 'bweew-home';

	/**
	 * Queue position of the block styles, or false when they were not queued.
	 *
	 * @var int|false
	 */
	private static $block_library_position = false;

	/**
	 * Hook in.
	 */
	public static function boot() {
		// Before the plugin's own readers (priority 4, 5 and 10), which expect block markup.
		add_filter( 'bwe_post_content_expanded', array( __CLASS__, 'expand' ), 3, 2 );
		// After the widget page rule (priority 10), which only knows pages written in blocks.
		add_filter( 'bwe_hf_is_solid', array( __CLASS__, 'header_over_hero' ), 20 );
		add_filter( 'bwe_show_title', array( __CLASS__, 'hide_title_over_hero' ) );
		// After the site's own rule (priority 10), which knows these pages only by their address.
		add_filter( 'theme_mod_bwe_hf_logo_light', array( __CLASS__, 'light_logo_on_copies' ), 20 );
		add_filter( 'bwe_hf_is_transparent', array( __CLASS__, 'transparent_over_hero_designs' ) );
		add_action( 'enqueue_block_assets', array( __CLASS__, 'enqueue_styles' ), 46 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'drop_inner_page_styles' ), 100 );
		// Around Elementor's removal of the block styles (priority 999).
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'remember_block_library' ), 998 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'restore_block_library' ), 1000 );
		// After the site registers GSAP (priority 30).
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_script' ), 31 );
		// After Elementor's preview (priority 999999), which replaces the content and with it the site's wrappers.
		add_filter( 'the_content', array( __CLASS__, 'wrap_preview' ), 1000000 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_editor_extras' ), 32 );
		add_filter( 'elementor/frontend/print_google_fonts', array( __CLASS__, 'skip_unused_fonts' ) );
		add_filter( 'elementor/document/wrapper_attributes', array( __CLASS__, 'full_width_wrapper' ), 10, 2 );
	}

	/**
	 * The animation and editor script. It only depends on handles that exist: WordPress
	 * would silently drop it otherwise.
	 */
	public static function register_script() {
		$file = BWEEW_PATH . 'assets/js/home-widgets.js';

		if ( defined( 'BWE_HOME_DIR' ) ) {
			$vendor = plugins_url( 'assets/home-2/js/vendor/', BWE_HOME_DIR . '/site.php' );
			$libs   = array(
				'bwex-gsap'          => array( 'gsap.min.js', array() ),
				'bwex-scrolltrigger' => array( 'ScrollTrigger.min.js', array( 'bwex-gsap' ) ),
			);

			foreach ( $libs as $handle => list( $name, $needs ) ) {
				if ( ! wp_script_is( $handle, 'registered' ) ) {
					wp_register_script( $handle, $vendor . $name, $needs, '3.12.5', array( 'in_footer' => true, 'strategy' => 'defer' ) );
				}
			}
		}
		$deps = array_filter(
			array( 'bwex-gsap', 'bwex-scrolltrigger', 'bwe-h2x-fx', 'bwe-h2x-motion', 'bwe-h2x-js' ),
			function ( $handle ) {
				return wp_script_is( $handle, 'registered' );
			}
		);

		wp_register_script(
			'bweew-testimonials',
			BWEEW_URL . 'assets/js/testimonials.js',
			array(),
			(string) filemtime( BWEEW_PATH . 'assets/js/testimonials.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_register_style( 'bweew-testimonials', BWEEW_URL . 'assets/css/testimonials.css', array(), (string) filemtime( BWEEW_PATH . 'assets/css/testimonials.css' ) );

		wp_register_script(
			self::SCRIPT,
			BWEEW_URL . 'assets/js/home-widgets.js',
			array_values( $deps ),
			(string) filemtime( $file ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	/**
	 * Elementor loads its default Google fonts on every page it builds. A page made only of
	 * these sections never uses them.
	 *
	 * @param bool $load Whether to load them.
	 * @return bool
	 */
	public static function skip_unused_fonts( $load ) {
		if ( is_admin() || ! is_singular() || ( \Elementor\Plugin::$instance->preview && \Elementor\Plugin::$instance->preview->is_preview_mode() ) ) {
			return $load;
		}

		$post_id = (int) get_queried_object_id();
		$data    = (string) get_post_meta( $post_id, '_elementor_data', true );
		$total   = substr_count( $data, '"elType":"widget"' );

		$heroes = substr_count( $data, '"widgetType":"bweew-hero-designs"' );
		$others = array_filter(
			self::widgets( $post_id ),
			function ( $element ) {
				return 'bweew-hero-designs' !== $element['widgetType'];
			}
		);
		$ours   = $heroes + count( $others );

		return $total && $ours === $total ? false : $load;
	}

	/**
	 * Whether the Elementor editor is previewing this still empty page.
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	private static function is_blank_preview( $post_id ) {
		$preview = \Elementor\Plugin::$instance->preview;

		if ( ! $preview || ! $preview->is_preview_mode( $post_id ) ) {
			return false;
		}

		$data = (string) get_post_meta( $post_id, '_elementor_data', true );

		return '' === $data || '[]' === $data || false !== strpos( $data, '"widgetType":"bweew-hero-designs"' );
	}

	/**
	 * Put the site's page wrappers around the editor preview. Most section CSS is scoped to them.
	 *
	 * @param string $content Content.
	 * @return string
	 */
	public static function wrap_preview( $content ) {
		$preview = \Elementor\Plugin::$instance->preview;

		if ( $preview && $preview->is_preview_mode() && function_exists( 'bwe_gw_widget_page_wrap' ) ) {
			return bwe_gw_widget_page_wrap( $content );
		}

		return $content;
	}

	/**
	 * Whether this page needs the site's design: it uses these widgets, or it is a new page
	 * open in the editor, where the first widget must look right as soon as it is added.
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	private static function uses_design( $post_id ) {
		return self::widgets( $post_id ) || ( did_action( 'elementor/loaded' ) && self::is_blank_preview( $post_id ) );
	}

	/**
	 * Styles the home page gets for being the front page or for its saved block markup.
	 */
	public static function enqueue_styles() {
		if ( is_admin() || ! is_singular() || ! defined( 'BWE_GW_DIR' ) || ! self::uses_design( (int) get_queried_object_id() ) ) {
			return;
		}

		$plugin = BWE_GW_DIR . '/bestwebexpert-gutenberg-widget.php';
		$files  = array(
			'bwe-gw-blocks'         => array( BWE_GW_DIR . '/assets/css/blocks.css', $plugin ),
			'bwe-gw-heading-compat' => array( BWE_GW_DIR . '/assets/css/heading-compat.css', $plugin ),
		);

		if ( defined( 'BWE_HOME_DIR' ) ) {
			$files['bwe-seo'] = array( BWE_HOME_DIR . '/assets/seo.css', BWE_HOME_DIR . '/site.php' );
		}

		foreach ( $files as $handle => list( $path, $base ) ) {
			if ( ! is_file( $path ) ) {
				continue;
			}

			$relative = substr( wp_normalize_path( $path ), strlen( wp_normalize_path( dirname( $base ) ) ) + 1 );
			$deps     = wp_style_is( 'bwe-home', 'registered' ) ? array( 'bwe-home' ) : array();

			wp_enqueue_style( $handle, plugins_url( $relative, $base ), $deps, (string) filemtime( $path ) );
		}

		// Lets an ordinary Elementor container hold these sections without any setup.
		wp_enqueue_style( 'bweew-home-container', BWEEW_URL . 'assets/css/home-container.css', array(), (string) filemtime( BWEEW_PATH . 'assets/css/home-container.css' ) );

	}

	/**
	 * Note where the block styles sit in the queue, so they keep their place in the cascade.
	 */
	public static function remember_block_library() {
		self::$block_library_position = array_search( 'wp-block-library', wp_styles()->queue, true );
	}

	/**
	 * Elementor removes the block styles from its pages, but these widgets print blocks.
	 */
	public static function restore_block_library() {
		if ( false === self::$block_library_position || wp_style_is( 'wp-block-library' ) ) {
			return;
		}

		if ( is_singular() && self::uses_design( (int) get_queried_object_id() ) ) {
			array_splice( wp_styles()->queue, self::$block_library_position, 0, 'wp-block-library' );
		}
	}

	/**
	 * The editor draws widgets after the page has loaded, too late for the scripts the site
	 * loads only when a slider or video is printed.
	 */
	public static function enqueue_editor_extras() {
		$preview = \Elementor\Plugin::$instance->preview;

		if ( ! $preview || ! $preview->is_preview_mode() ) {
			return;
		}

		wp_enqueue_script( self::SCRIPT );
		wp_enqueue_script( 'bwe-gw-mobile-slider' );
		wp_enqueue_script( 'bweew-testimonials' );
		wp_enqueue_script( 'bwe-vt' );
		wp_enqueue_style( 'bwe-vt' );
	}

	/**
	 * The home page does not use the inner pages' chat line style.
	 */
	public static function drop_inner_page_styles() {
		if ( is_singular() && self::uses_design( (int) get_queried_object_id() ) ) {
			wp_dequeue_style( 'bwe-final-chat' );
		}
	}

	/**
	 * Home, Contact and Write for Us use the light logo over their dark hero. Their saved
	 * copies need it too.
	 *
	 * @param mixed $value Logo attachment.
	 * @return mixed
	 */
	public static function light_logo_on_copies( $value ) {
		if ( is_admin() || ! is_singular() || ! wp_attachment_is_image( 1224 ) ) {
			return $value;
		}

		if ( self::is_showcase( (int) get_queried_object_id() ) ) {
			return 1224;
		}

		// By the copy's own address, so it does not depend on the source page still existing.
		if ( in_array( get_post_field( 'post_name', get_queried_object_id() ), array( 'home', 'contact', 'write-for-us' ), true ) ) {
			return 1224;
		}

		return $value;
	}

	/**
	 * Stop the site's widget page CSS boxing Elementor's wrapper to 1200px.
	 *
	 * @param array                         $attributes Wrapper attributes.
	 * @param \Elementor\Core\Base\Document $document   Document being printed.
	 * @return array
	 */
	public static function full_width_wrapper( $attributes, $document ) {
		if ( self::uses_design( $document->get_main_id() ) || self::is_showcase( $document->get_main_id() ) ) {
			$attributes['class'] .= ' alignfull';
			// Its parent wraps on phones, which would let a slider stretch this wrapper past the screen.
			$attributes['style'] = 'width:100%';
		}

		return $attributes;
	}

	/**
	 * Whether a page opens with the Showcase Home hero, which is dark and has its own H1.
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	private static function is_showcase( $post_id ) {
		$first = self::first_widget( $post_id );

		return $first
			&& 'bweew-showcase-home' === $first['widgetType']
			&& 'hero' === ( isset( $first['settings']['section'] ) ? $first['settings']['section'] : 'hero' );
	}

	/**
	 * The home widgets saved on a page, in page order.
	 *
	 * @param int $post_id Post ID.
	 * @return array[] Elementor widget elements.
	 */
	public static function widgets( $post_id ) {
		static $cache = array();

		if ( ! isset( $cache[ $post_id ] ) ) {
			$cache[ $post_id ] = array();

			if ( 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true ) ) {
				$data = json_decode( (string) get_post_meta( $post_id, '_elementor_data', true ), true );
				self::collect( (array) $data, $cache[ $post_id ] );
			}
		}

		return $cache[ $post_id ];
	}

	/**
	 * Whether an Elementor widget type is one of the section widgets (it has a template).
	 *
	 * @param string $type Widget type.
	 * @return bool
	 */
	private static function is_section( $type ) {
		static $known = array();

		if ( ! isset( $known[ $type ] ) ) {
			$known[ $type ] = 0 === strpos( $type, 'bweew-' ) && is_file( BWEEW_PATH . 'widgets/' . basename( substr( $type, 6 ) ) . '/template.html' );
		}

		return $known[ $type ];
	}

	/**
	 * Whether a widget needs the site design: a section widget, or the hero in its Glow design.
	 *
	 * @param array $element Elementor widget element.
	 * @return bool
	 */
	private static function is_section_element( array $element ) {
		if ( 'bweew-hero-designs' === $element['widgetType'] ) {
			return isset( $element['settings']['design'] ) && 'home' === $element['settings']['design'];
		}

		return self::is_section( $element['widgetType'] );
	}

	private static function collect( array $elements, array &$found ) {
		foreach ( $elements as $element ) {
			if ( isset( $element['widgetType'] ) && self::is_section_element( $element ) ) {
				$found[] = $element;
			}
			if ( ! empty( $element['elements'] ) ) {
				self::collect( $element['elements'], $found );
			}
		}
	}

	/**
	 * Block markup for a page built from home widgets.
	 *
	 * @param string   $content Content read so far.
	 * @param \WP_Post $post    Post.
	 * @return string
	 */
	public static function expand( $content, $post = null ) {
		$post = get_post( $post );

		if ( ! $post || ! did_action( 'elementor/loaded' ) ) {
			return $content;
		}

		$widgets = self::widgets( $post->ID );

		// A new page in the editor: load every section's styles, so the first widget added already looks right.
		if ( ! $widgets && self::is_blank_preview( $post->ID ) ) {
			foreach ( glob( BWEEW_PATH . 'widgets/*/template.html' ) as $file ) {
				$widgets[] = array(
					'widgetType' => 'bweew-' . basename( dirname( $file ) ),
					'settings'   => array(),
				);
			}

			$widgets[] = array(
				'widgetType' => 'bweew-hero-designs',
				'settings'   => array( 'design' => 'home' ),
			);
		}

		if ( ! $widgets ) {
			return $content;
		}

		$manager = \Elementor\Plugin::$instance->widgets_manager;
		$blocks  = array();
		$bands   = array();
		$saved   = false;

		foreach ( $widgets as $element ) {
			$widget = $manager->get_widget_types( $element['widgetType'] );

			if ( $widget && method_exists( $widget, 'build_blocks' ) ) {
				$blocks = array_merge( $blocks, $widget->build_blocks( (array) $element['settings'] ) );
				$info    = empty( $element['settings']['bwe_preset'] ) ? null : Home_Section::preset_info( $element['settings']['bwe_preset'] );
				$wrapped = $info ? (array) $info['wraps'] : $widget->band();
				$saved   = $saved || null !== $info;
				$bands   = array_merge( $bands, preg_split( '/\s+/', implode( ' ', $wrapped ), -1, PREG_SPLIT_NO_EMPTY ) );
			}
		}

		if ( ! $blocks ) {
			return $content;
		}

		// The site loads some styles by these class names. "bwe-h2x" is left out: seeing it,
		// the site would skip the wrapper it puts around this page.
		// Saved sections print their source page's own wrappers, so such a page keeps it.
		$bands = array_diff( array_unique( $bands ), $saved ? array( 'alignfull' ) : array( 'bwe-h2x' ) );

		// The page's "Structured data" setting: the site's schema code looks for this marker in the page's text.
		if ( function_exists( 'bwe_gw_page_schemas' ) ) {
			$schemas = bwe_gw_page_schemas();
			$schema  = (string) get_post_meta( $post->ID, 'bwe_page_schema', true );

			if ( isset( $schemas[ $schema ] ) ) {
				$bands[] = $schemas[ $schema ]['marker'];
			}
		}

		return serialize_blocks( $blocks ) . ( $bands ? "\n<!-- bwe-gw-page-layout " . implode( ' ', $bands ) . ' -->' : '' );
	}

	/**
	 * The first widget on an Elementor page.
	 *
	 * @param int $post_id Post ID.
	 * @return array|null Elementor element.
	 */
	public static function first_widget( $post_id ) {
		static $cache = array();

		if ( ! array_key_exists( $post_id, $cache ) ) {
			$cache[ $post_id ] = null;

			if ( 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true ) ) {
				$queue = (array) json_decode( (string) get_post_meta( $post_id, '_elementor_data', true ), true );

				while ( $queue ) {
					$element = array_shift( $queue );

					if ( isset( $element['widgetType'] ) ) {
						$cache[ $post_id ] = $element;
						break;
					}
					if ( ! empty( $element['elements'] ) ) {
						$queue = array_merge( $element['elements'], $queue );
					}
				}
			}
		}

		return $cache[ $post_id ];
	}

	/**
	 * Whether the page opens with a hero, which brings the page's H1.
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	private static function starts_with_hero( $post_id ) {
		$first = self::first_widget( $post_id );

		if ( ! $first ) {
			return false;
		}

		if ( 'bweew-page-hero' === $first['widgetType'] ) {
			return empty( $first['settings']['seo_heading'] ) || 'h1' === $first['settings']['seo_heading'];
		}

		// With the heading set to something else, the theme's title stays the H1.
		return 'bweew-hero-designs' === $first['widgetType']
			&& ( ! isset( $first['settings']['title_tag'] ) || 'h1' === $first['settings']['title_tag'] );
	}

	/**
	 * Whether the menu should float over the page's first widget.
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	private static function hero_takes_header( $post_id ) {
		$first = self::first_widget( $post_id );

		if ( ! $first ) {
			return false;
		}

		if ( 'bweew-hero-designs' !== $first['widgetType'] ) {
			return false;
		}

		$settings = (array) $first['settings'];

		return ( ! isset( $settings['design'] ) || 'offer' !== $settings['design'] )
			&& ( ! isset( $settings['float_header'] ) || 'yes' === $settings['float_header'] );
	}

	/**
	 * Whether a widget is the first one on the page being shown.
	 *
	 * @param string $element_id Widget id.
	 * @return bool
	 */
	public static function is_first_widget( $element_id ) {
		$first = is_singular() ? self::first_widget( (int) get_queried_object_id() ) : null;

		return $first && $first['id'] === $element_id;
	}

	/**
	 * Ask the theme for its see-through header over a Hero Designs widget.
	 *
	 * @param bool $transparent Transparent header.
	 * @return bool
	 */
	public static function transparent_over_hero_designs( $transparent ) {
		if ( ! is_singular() ) {
			return $transparent;
		}

		$post_id = (int) get_queried_object_id();
		$first   = self::first_widget( $post_id );

		if ( self::is_showcase( $post_id ) ) {
			return true;
		}

		return $first && 'bweew-hero-designs' === $first['widgetType'] && self::hero_takes_header( $post_id ) ? true : $transparent;
	}

	/**
	 * The theme's page title would be a second H1 above the hero's.
	 *
	 * @param bool $show Whether the theme prints the title.
	 * @return bool
	 */
	public static function hide_title_over_hero( $show ) {
		if ( ! is_singular() ) {
			return $show;
		}

		$post_id = (int) get_queried_object_id();

		return self::starts_with_hero( $post_id ) || self::is_showcase( $post_id ) ? false : $show;
	}

	/**
	 * Keep the transparent header when the page opens with the home hero.
	 *
	 * @param bool $solid Solid header.
	 * @return bool
	 */
	public static function header_over_hero( $solid ) {
		if ( ! is_singular() ) {
			return $solid;
		}

		$post_id = (int) get_queried_object_id();

		if ( self::hero_takes_header( $post_id ) || self::is_showcase( $post_id ) ) {
			return false;
		}

		// The site's widget page rule looks for a hero block in the page text, which an Elementor page lacks.
		$opening = self::first_widget( $post_id );

		if ( $opening && 'bweew-page-hero' === $opening['widgetType'] && function_exists( 'bwe_gw_is_widget_page' ) && bwe_gw_is_widget_page() ) {
			return false;
		}

		// A light design, or one with floating switched off, needs the solid menu to stay readable.
		$first = self::first_widget( $post_id );

		return $first && 'bweew-hero-designs' === $first['widgetType'] ? true : $solid;
	}
}
