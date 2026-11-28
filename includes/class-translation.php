<?php
/**
 * Translation support.
 *
 * 1. The plugin's own words (panel labels) load from languages/.
 * 2. Widget text is saved with the page, including text left as it was. Elementor normally
 *    leaves defaults out, and translation plugins only see saved text.
 * 3. WPML (and tools that read its Elementor list) are told which settings hold text.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget;

defined( 'ABSPATH' ) || exit;

/**
 * Translation hooks.
 */
class Translation {

	/** Field types that hold words, with the matching WPML editor. */
	const TEXT_TYPES = array(
		'text'  => 'LINE',
		'alt'   => 'LINE',
		'swap'  => 'LINE',
		'area'  => 'AREA',
		'inner' => 'AREA',
		'list'  => 'AREA',
		'lines' => 'AREA',
		'rows'  => 'AREA',
		'rich'  => 'VISUAL',
		'body'  => 'VISUAL',
	);

	/** Settings that look like text but are codes. */
	const NOT_TEXT = array( 'cardId', 'anchor', 'n', 'num', 'form' );

	public static function boot() {
		add_action( 'init', array( __CLASS__, 'load_textdomain' ) );
		add_filter( 'elementor/document/save/data', array( __CLASS__, 'keep_text' ), 10, 1 );
		add_filter( 'wpml_elementor_widgets_to_translate', array( __CLASS__, 'wpml_widgets' ) );
	}

	public static function load_textdomain() {
		load_plugin_textdomain( 'elementor-widget', false, dirname( plugin_basename( BWEEW_PATH . 'elementor-widget.php' ) ) . '/languages' );
	}

	/**
	 * Add the unchanged text to a page as it is saved.
	 *
	 * @param array $data Document data.
	 * @return array
	 */
	public static function keep_text( $data ) {
		if ( ! empty( $data['elements'] ) ) {
			$data['elements'] = self::fill( $data['elements'] );
		}

		return $data;
	}

	private static function fill( array $elements ) {
		foreach ( $elements as &$element ) {
			if ( ! empty( $element['elements'] ) ) {
				$element['elements'] = self::fill( $element['elements'] );
			}

			$widget = isset( $element['widgetType'] ) ? self::section_widget( $element['widgetType'] ) : null;

			if ( ! $widget ) {
				continue;
			}

			$settings = isset( $element['settings'] ) ? (array) $element['settings'] : array();
			$controls = $widget->get_controls();

			foreach ( self::text_settings( $widget ) as $id => $info ) {
				if ( ! isset( $settings[ $id ] ) && isset( $controls[ $id ]['default'] ) && '' !== $controls[ $id ]['default'] && array() !== $controls[ $id ]['default'] ) {
					$value = $controls[ $id ]['default'];

					// Repeater rows need ids of their own.
					if ( is_array( $value ) ) {
						foreach ( $value as $i => &$row ) {
							if ( empty( $row['_id'] ) ) {
								$row['_id'] = substr( md5( $element['id'] . $id . $i ), 0, 7 );
							}
						}
						unset( $row );
					}

					$settings[ $id ] = $value;
				}
			}

			$element['settings'] = $settings;
		}

		return $elements;
	}

	/**
	 * Whether a widget is one of ours that lists its text settings.
	 */
	private static function has_text( $widget ) {
		return $widget instanceof Home_Section || ( $widget instanceof Widget_Base && method_exists( $widget, 'translatable_settings' ) );
	}

	private static function section_widget( $type ) {
		$widget = \Elementor\Plugin::$instance->widgets_manager->get_widget_types( $type );

		return self::has_text( $widget ) ? $widget : null;
	}

	/**
	 * Setting ids that hold words: id => array( label, type, row fields or null ).
	 *
	 * @param Home_Section $widget Widget.
	 * @return array
	 */
	public static function text_settings( Widget_Base $widget ) {
		if ( method_exists( $widget, 'translatable_settings' ) ) {
			return $widget->translatable_settings();
		}

		$settings = array();

		foreach ( $widget->fields() as $field ) {
			if ( isset( self::TEXT_TYPES[ $field[2] ] ) && ! in_array( $field[0], self::NOT_TEXT, true ) ) {
				$settings[ $field[0] ] = array( $field[1], $field[2], null );
			}
		}

		$repeaters = $widget->repeaters() + $widget->extra_repeaters();

		foreach ( $repeaters as $id => $config ) {
			$rows = array();

			foreach ( $config['fields'] as $field ) {
				if ( isset( self::TEXT_TYPES[ $field[2] ] ) && ! in_array( $field[0], self::NOT_TEXT, true ) ) {
					$rows[ $field[0] ] = array( $field[1], $field[2] );
				}
			}

			if ( $rows ) {
				$settings[ $id ] = array( $config['label'], 'repeater', $rows );
			}
		}

		return $settings;
	}

	/**
	 * WPML's list of translatable Elementor settings.
	 *
	 * @param array $widgets Registered widgets.
	 * @return array
	 */
	public static function wpml_widgets( $widgets ) {
		foreach ( \Elementor\Plugin::$instance->widgets_manager->get_widget_types() as $name => $widget ) {
			if ( ! self::has_text( $widget ) ) {
				continue;
			}

			$fields = array();
			$items  = array();

			foreach ( self::text_settings( $widget ) as $id => list( $label, $type, $rows ) ) {
				if ( null === $rows ) {
					$fields[] = array(
						'field'       => $id,
						'type'        => $widget->get_title() . ': ' . $label,
						'editor_type' => self::TEXT_TYPES[ $type ],
					);
					continue;
				}

				foreach ( $rows as $row_id => list( $row_label, $row_type ) ) {
					$items[ $id ][] = array(
						'field'       => $row_id,
						'type'        => $widget->get_title() . ': ' . $label . ', ' . $row_label,
						'editor_type' => self::TEXT_TYPES[ $row_type ],
					);
				}
			}

			$widgets[ $name ] = array(
				'conditions'     => array( 'widgetType' => $name ),
				'fields'         => $fields,
				'fields_in_item' => $items,
			);
		}

		return $widgets;
	}
}
