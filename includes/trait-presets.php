<?php
/**
 * Saved sections: a section widget can start from a section copied from one of the site's
 * pages (presets/<key>.html) instead of its own starting content. The panel fields stay the
 * same; only what differs from the saved section is written into it, so an untouched widget
 * prints exactly what the source page prints.
 *
 * presets/index.json holds, per key, the wrapper classes the source page printed around it.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

trait Presets {

	/**
	 * Key of the saved section in use ('' = the widget's own starting content).
	 *
	 * @var string
	 */
	protected $preset = '';

	/**
	 * Take the saved section named in the settings.
	 *
	 * @param array $settings Widget settings.
	 */
	protected function use_preset( array $settings ) {
		$key = isset( $settings['bwe_preset'] ) ? (string) $settings['bwe_preset'] : '';

		$this->preset = '' !== $key && null !== self::preset_info( $key ) ? $key : '';
	}

	/**
	 * What index.json says about a saved section.
	 *
	 * @param string $key Preset key.
	 * @return array|null
	 */
	public static function preset_info( $key ) {
		static $index = null;

		if ( null === $index ) {
			$file = BWEEW_PATH . 'presets/index.json';
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
			$index = is_file( $file ) ? (array) json_decode( (string) file_get_contents( $file ), true ) : array();
		}

		return isset( $index[ $key ] ) ? $index[ $key ] : null;
	}

	/**
	 * The saved section's blocks.
	 *
	 * @return array Parsed blocks.
	 */
	protected function preset_blocks() {
		static $cache = array();

		if ( ! isset( $cache[ $this->preset ] ) ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file; the key was checked against index.json.
			$markup = (string) file_get_contents( BWEEW_PATH . "presets/{$this->preset}.html" );
			$markup = str_replace( '{{home}}', untrailingslashit( home_url() ), $markup );

			$cache[ $this->preset ] = array_values(
				array_filter(
					parse_blocks( $markup ),
					function ( $block ) {
						return ! empty( $block['blockName'] );
					}
				)
			);
		}

		return $cache[ $this->preset ];
	}

	/**
	 * The hidden field that remembers the saved section. Call inside an open panel.
	 */
	protected function register_preset_control() {
		$this->add_control(
			'bwe_preset',
			array(
				'type'    => Controls_Manager::HIDDEN,
				'default' => '',
			)
		);
	}

	/**
	 * Put the saved section's wrappers around its HTML.
	 *
	 * @param string $html Section HTML.
	 * @return string
	 */
	protected function preset_wrap( $html ) {
		$info = self::preset_info( $this->preset );

		foreach ( array_reverse( (array) $info['wraps'] ) as $classes ) {
			$html = sprintf( '<div class="wp-block-group %s">%s</div>', esc_attr( $classes ), $html );
		}

		return $html;
	}

	/**
	 * Render a block, leaving out the hero's own wrappers when the saved wrappers include them.
	 *
	 * @param array $block Parsed block.
	 * @return string
	 */
	protected function preset_render_block( array $block ) {
		$info = '' !== $this->preset ? self::preset_info( $this->preset ) : null;

		if ( empty( $info['hero_wrapped'] ) ) {
			return render_block( $block );
		}

		$drop = function ( $parsed ) {
			if ( isset( $parsed['blockName'] ) && 'bwe/hero' === $parsed['blockName'] ) {
				unset( $parsed['bweOwnWrap'] );
			}
			return $parsed;
		};

		add_filter( 'render_block_data', $drop, 20 );
		$html = render_block( $block );
		remove_filter( 'render_block_data', $drop, 20 );

		return $html;
	}

	/**
	 * The settings that describe a saved section: every field and card read from it.
	 *
	 * @param string $key    Preset key.
	 * @param string $design Design, for widgets with several.
	 * @return array
	 */
	public function settings_from_preset( $key, $design = '' ) {
		$this->get_controls();

		$this->preset = $key;
		if ( property_exists( $this, 'design' ) ) {
			$this->design = $design;
		}

		$tree     = $this->template();
		$settings = array( 'bwe_preset' => $key );

		if ( '' !== $design ) {
			$settings['design'] = $design;
		}

		foreach ( $this->fields() as $field ) {
			list( $id, , $type, $target ) = $field;
			$extra                        = isset( $field[4] ) ? $field[4] : array();

			if ( 'swap' === $type ) {
				$settings[ $id ] = $target[1];
				continue;
			}
			if ( 'csstext' === $type ) {
				$settings[ $id ] = '';
				continue;
			}

			$block = $this->find( $tree, $target[0], isset( $target[2] ) ? $target[2] : 0 );
			$value = $this->read( $block, $type, $target[1] );

			if ( 'url' === $type && ! empty( $extra['newtab'] ) && null !== $block && $this->attr( $block, $extra['newtab'] ) ) {
				$value['is_external'] = 'on';
			}

			$settings[ $id ] = $value;
		}

		foreach ( $this->repeaters() as $id => $config ) {
			$rows = array();

			foreach ( $this->items( $tree, $config ) as $index => $item ) {
				$row = array(
					'_id' => substr( md5( $key . $id . $index ), 0, 7 ),
					'tpl' => (string) $index,
				);

				foreach ( $config['fields'] as $field ) {
					$row[ $field[0] ] = $this->read_item( $item, $config, $field );

					if ( ! empty( $field[4]['newtab'] ) && isset( $item['blockName'] ) && $this->attr( $item, $field[4]['newtab'] ) ) {
						$row[ $field[0] ]['is_external'] = 'on';
					}
				}

				$rows[] = $row;
			}

			$settings[ $id ] = $rows;
		}

		$this->preset = '';
		if ( property_exists( $this, 'design' ) ) {
			$this->design = '';
		}

		return $settings;
	}
}
