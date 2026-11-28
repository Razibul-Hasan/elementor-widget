<?php
/**
 * Shared behaviour for every widget in this plugin.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget;

defined( 'ABSPATH' ) || exit;

/**
 * Extend this and implement slug(), get_title(), register_controls() and render().
 */
abstract class Widget_Base extends \Elementor\Widget_Base {

	/**
	 * Folder name of the widget inside widgets/.
	 *
	 * @return string
	 */
	abstract protected function slug();

	/**
	 * Return true when the widget needs its JavaScript on the page.
	 *
	 * @return bool
	 */
	protected function uses_script() {
		return false;
	}

	/**
	 * Unique Elementor widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return Plugin::PREFIX . $this->slug();
	}

	/**
	 * Panel category.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( Plugin::CATEGORY );
	}

	/**
	 * Panel icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-code';
	}

	/**
	 * Stylesheet handles.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( Plugin::PREFIX . $this->slug() );
	}

	/**
	 * Script handles.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return $this->uses_script() ? array( Plugin::PREFIX . $this->slug() ) : array();
	}

	/**
	 * Print the element React mounts into.
	 *
	 * The fallback is the server-rendered HTML that visitors and search engines
	 * get before React replaces it. Props are public: never pass secrets.
	 *
	 * @param array    $props    Data handed to the React component.
	 * @param callable $fallback Echoes the fallback HTML, escaped.
	 */
	protected function render_react_root( array $props, callable $fallback ) {
		$json = wp_json_encode( $props, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );

		printf(
			'<div data-bweew-widget="%1$s" data-bweew-props="%2$s">',
			esc_attr( $this->slug() ),
			esc_attr( $json )
		);
		$fallback();
		echo '</div>';
	}
}
