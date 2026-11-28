<?php
/**
 * Plugin bootstrap: finds the widgets and hooks them into Elementor.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget;

defined( 'ABSPATH' ) || exit;

/**
 * Every folder in widgets/ containing a widget.php is a widget.
 */
class Plugin {

	const CATEGORY       = 'bweew';
	const CATEGORY_HOME  = 'bweew-home';
	const CATEGORY_PAGES = 'bweew-pages';
	const CATEGORY_CARDS = 'bweew-cards';
	const PREFIX   = 'bweew-';

	/**
	 * Attach the plugin to WordPress.
	 */
	public function boot() {
		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}

	/**
	 * Register hooks once all plugins are loaded.
	 */
	public function init() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_missing_elementor' ) );
			return;
		}

		add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
		// After other plugins have added theirs.
		add_action( 'elementor/elements/categories_registered', array( $this, 'move_categories_after_general' ), 999 );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ), 5 );
		add_action( 'admin_notices', array( $this, 'notice_missing_build' ) );

		require_once BWEEW_PATH . 'includes/class-home-content.php';
		require_once BWEEW_PATH . 'includes/class-faq-schema.php';
		require_once BWEEW_PATH . 'includes/class-translation.php';
		Home_Content::boot();
		Faq_Schema::boot();
		Translation::boot();
	}

	/**
	 * Slugs of all widgets on disk.
	 *
	 * @return string[]
	 */
	private function widget_slugs() {
		static $slugs = null;

		if ( null === $slugs ) {
			$files = glob( BWEEW_PATH . 'widgets/*/widget.php' );
			$slugs = array_map(
				function ( $file ) {
					return basename( dirname( $file ) );
				},
				$files ? $files : array()
			);
		}

		return $slugs;
	}

	/**
	 * Add our group to the Elementor panel.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 */
	public function register_category( $elements_manager ) {
		$categories = array(
			self::CATEGORY_CARDS => esc_html__( 'BWE Cards (use in any column)', 'elementor-widget' ),
			self::CATEGORY_HOME  => esc_html__( 'BWE Home Sections', 'elementor-widget' ),
			self::CATEGORY_PAGES => esc_html__( 'BWE Page Sections', 'elementor-widget' ),
			self::CATEGORY       => esc_html__( 'BWE Widgets', 'elementor-widget' ),
		);

		foreach ( $categories as $slug => $title ) {
			$elements_manager->add_category( $slug, array( 'title' => $title ) );
		}
	}

	/**
	 * Show our groups straight after "General" in the panel. Elementor can only add a group at
	 * the end, so the list is reordered; if Elementor ever changes how it keeps the list, the
	 * groups simply stay at the end.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 */
	public function move_categories_after_general( $elements_manager ) {
		if ( ! property_exists( $elements_manager, 'categories' ) ) {
			return;
		}

		$property = new \ReflectionProperty( $elements_manager, 'categories' );

		if ( PHP_VERSION_ID < 80100 ) {
			$property->setAccessible( true );
		}

		$all  = (array) $property->getValue( $elements_manager );
		$ours = array_intersect_key( $all, array_flip( array( self::CATEGORY_CARDS, self::CATEGORY_HOME, self::CATEGORY_PAGES, self::CATEGORY ) ) );
		$rest = array_diff_key( $all, $ours );
		$at   = array_search( 'general', array_keys( $rest ), true );

		if ( false === $at || ! $ours ) {
			return;
		}

		$property->setValue(
			$elements_manager,
			array_slice( $rest, 0, $at + 1, true ) + $ours + array_slice( $rest, $at + 1, null, true )
		);
	}

	/**
	 * Load and register each widget. The folder "pricing-table" must define
	 * the class Widgets\Pricing_Table.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public function register_widgets( $widgets_manager ) {
		require_once BWEEW_PATH . 'includes/class-widget-base.php';
		require_once BWEEW_PATH . 'includes/trait-style-controls.php';
		require_once BWEEW_PATH . 'includes/trait-animation-controls.php';
		require_once BWEEW_PATH . 'includes/trait-seo.php';
		require_once BWEEW_PATH . 'includes/trait-product-source.php';
		require_once BWEEW_PATH . 'includes/class-widget-help.php';
		require_once BWEEW_PATH . 'includes/trait-presets.php';
		require_once BWEEW_PATH . 'includes/trait-phone-slider.php';
		require_once BWEEW_PATH . 'includes/class-home-section.php';
		require_once BWEEW_PATH . 'includes/class-design-section.php';

		// The home widgets are drawn by the Gutenberg Widget plugin's blocks.
		$has_blocks = \WP_Block_Type_Registry::get_instance()->is_registered( 'bwe/hero' );

		foreach ( $this->widget_slugs() as $slug ) {
			if ( ! $has_blocks && is_file( BWEEW_PATH . "widgets/{$slug}/template.html" ) ) {
				continue;
			}

			require_once BWEEW_PATH . "widgets/{$slug}/widget.php";

			$class = __NAMESPACE__ . '\\Widgets\\' . str_replace( ' ', '_', ucwords( str_replace( '-', ' ', $slug ) ) );

			if ( class_exists( $class ) ) {
				$widgets_manager->register( new $class() );
			} else {
				_doing_it_wrong( __METHOD__, esc_html( "Widget class {$class} was not found." ), '0.1.0' );
			}
		}
	}

	/**
	 * Register built assets. Elementor enqueues them only on pages that use the widget.
	 */
	public function register_assets() {
		foreach ( $this->widget_slugs() as $slug ) {
			$dir        = "build/widgets/{$slug}/";
			$asset_file = BWEEW_PATH . $dir . 'index.asset.php';

			if ( ! is_readable( $asset_file ) ) {
				continue;
			}

			$asset  = require $asset_file;
			$handle = self::PREFIX . $slug;

			wp_register_script(
				$handle,
				BWEEW_URL . $dir . 'index.js',
				array_merge( $asset['dependencies'], array( 'elementor-frontend' ) ),
				$asset['version'],
				true
			);
			wp_set_script_translations( $handle, 'elementor-widget', BWEEW_PATH . 'languages' );

			if ( is_readable( BWEEW_PATH . $dir . 'style-index.css' ) ) {
				wp_register_style( $handle, BWEEW_URL . $dir . 'style-index.css', array(), $asset['version'] );
				wp_style_add_data( $handle, 'rtl', 'replace' );
			}
		}
	}

	/**
	 * Tell the admin that Elementor is required.
	 */
	public function notice_missing_elementor() {
		$this->notice( __( 'BWE Elementor Widgets needs Elementor to be installed and active.', 'elementor-widget' ) );
	}

	/**
	 * Tell the developer when a widget has not been built yet.
	 */
	public function notice_missing_build() {
		foreach ( $this->widget_slugs() as $slug ) {
			// PHP-only widgets (no index.js) have nothing to build.
			if ( ! glob( BWEEW_PATH . "widgets/{$slug}/index.js*" ) ) {
				continue;
			}

			if ( ! is_readable( BWEEW_PATH . "build/widgets/{$slug}/index.asset.php" ) ) {
				$this->notice( __( 'BWE Elementor Widgets has unbuilt widgets. Run "npm run build" in the plugin folder.', 'elementor-widget' ) );
				return;
			}
		}
	}

	/**
	 * Print a warning notice for users who can manage plugins.
	 *
	 * @param string $message Notice text.
	 */
	private function notice( $message ) {
		if ( current_user_can( 'activate_plugins' ) ) {
			printf( '<div class="notice notice-warning"><p>%s</p></div>', esc_html( $message ) );
		}
	}
}
