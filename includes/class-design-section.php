<?php
/**
 * One widget with several designs of the same kind of content.
 *
 * Each design is a section from the site (its own markup file). The heading fields and the
 * card or step list are shared, so the content stays when the design is switched.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * A widget declares designs(), shared_fields(), shared_repeater() and style_parts().
 */
abstract class Design_Section extends Home_Section {

	/**
	 * Design being printed ('' = the default).
	 *
	 * @var string
	 */
	protected $design = '';

	/**
	 * Designs, default first: key => array(
	 *   'label'   => name in the panel,
	 *   'file'    => markup file in the widget folder,
	 *   'targets' => shared field id => array( block, attribute, n ); fields not listed do not exist in the design,
	 *   'child'   => block name of one card or step,
	 *   'map'     => shared row field id => block attribute,
	 *   'band'    => wrapper classes (optional),
	 *   'items'   => selector of one card or step (for animation)
	 * ).
	 *
	 * @return array
	 */
	abstract public function designs();

	/**
	 * Fields every design may show: array( id, label, type, extra ).
	 *
	 * @return array
	 */
	abstract public function shared_fields();

	/**
	 * The list: array( 'id', 'label', 'fields' => array( array( id, label, type, extra ) ) ).
	 *
	 * @return array
	 */
	abstract public function shared_repeater();

	/**
	 * Key of the design to print.
	 *
	 * @return string
	 */
	private function current() {
		$designs = $this->designs();

		return isset( $designs[ $this->design ] ) ? $this->design : (string) key( $designs );
	}

	private function spec() {
		$designs = $this->designs();

		return $designs[ $this->current() ];
	}

	public function content() {
		return array( 'text' => array( __( 'Heading and intro', 'elementor-widget' ), $this->fields() ) );
	}

	public function fields() {
		$targets = $this->spec()['targets'];
		$fields  = array();

		foreach ( $this->shared_fields() as $field ) {
			list( $id, $label, $type ) = $field;

			if ( isset( $targets[ $id ] ) ) {
				$fields[] = array( $id, $label, $type, $targets[ $id ], isset( $field[3] ) ? $field[3] : array() );
			}
		}

		return $fields;
	}

	public function repeaters() {
		$spec     = $this->spec();
		$repeater = $this->shared_repeater();
		$fields   = array();

		foreach ( $repeater['fields'] as $field ) {
			list( $id, $label, $type ) = $field;

			if ( isset( $spec['map'][ $id ] ) ) {
				$fields[] = array( $id, $label, $type, array( $spec['map'][ $id ] ), isset( $field[3] ) ? $field[3] : array() );
			}
		}

		return array(
			$repeater['id'] => array(
				'label'  => $repeater['label'],
				'title'  => 'title',
				'child'  => $spec['child'],
				'fields' => $fields,
			),
		);
	}

	public function band() {
		$spec = $this->spec();

		return isset( $spec['band'] ) ? $spec['band'] : array();
	}

	public function animation_items() {
		return implode( ', ', array_unique( wp_list_pluck( $this->designs(), 'items' ) ) );
	}

	public function template() {
		static $cache = array();

		if ( '' !== $this->preset ) {
			return $this->preset_blocks();
		}

		$file = $this->slug() . '/' . $this->spec()['file'];

		if ( ! isset( $cache[ $file ] ) ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
			$markup = str_replace( '{{home}}', untrailingslashit( home_url() ), (string) file_get_contents( BWEEW_PATH . "widgets/{$file}" ) );

			$cache[ $file ] = array_values(
				array_filter(
					parse_blocks( $markup ),
					function ( $block ) {
						return ! empty( $block['blockName'] );
					}
				)
			);
		}

		return $cache[ $file ];
	}

	/**
	 * Design keys in which a shared field exists, for its panel condition.
	 */
	private function designs_with( $kind, $id ) {
		$keys = array();

		foreach ( $this->designs() as $key => $spec ) {
			if ( isset( $spec[ $kind ][ $id ] ) ) {
				$keys[] = $key;
			}
		}

		return $keys;
	}

	protected function register_controls() {
		$designs      = $this->designs();
		$this->design = '';
		$preset       = $this->preset;
		$this->preset = '';

		$this->start_controls_section( 'section_design', array( 'label' => esc_html__( 'Design', 'elementor-widget' ) ) );
		$this->add_control(
			'bwe_help',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html( $this->help_text() ),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);
		$this->register_preset_control();
		$this->add_control(
			'design',
			array(
				'label'       => esc_html__( 'Choose a design', 'elementor-widget' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => (string) key( $designs ),
				'options'     => wp_list_pluck( $designs, 'label' ),
				'label_block' => true,
				'description' => esc_html__( 'Your heading and list stay when you switch design.', 'elementor-widget' ),
			)
		);
		$this->end_controls_section();

		// Heading fields. Defaults come from the first design that has the field.
		$this->start_controls_section( 'section_text', array( 'label' => esc_html__( 'Heading and intro', 'elementor-widget' ) ) );

		foreach ( $this->shared_fields() as $field ) {
			list( $id, $label, $type ) = $field;
			$extra                     = isset( $field[3] ) ? $field[3] : array();
			$with                      = $this->designs_with( 'targets', $id );

			if ( count( $with ) < count( $designs ) ) {
				$extra['condition'] = array( 'design' => $with );
			}

			$this->design = $with[0];
			$target       = $designs[ $with[0] ]['targets'][ $id ];
			$block        = $this->find( $this->template(), $target[0], isset( $target[2] ) ? $target[2] : 0 );

			$this->add_control( $id, $this->control_args( $label, $type, $this->read( $block, $type, $target[1] ), $extra ) );
		}

		$this->design = '';
		$this->end_controls_section();

		// The list, filled with the default design's own cards.
		$config = $this->repeaters();
		$id     = key( $config );
		$all    = array();

		foreach ( $this->shared_repeater()['fields'] as $field ) {
			$extra = isset( $field[3] ) ? $field[3] : array();
			$with  = $this->designs_with( 'map', $field[0] );

			if ( count( $with ) < count( $designs ) ) {
				$extra['description'] = trim( ( isset( $extra['description'] ) ? $extra['description'] . ' ' : '' ) . sprintf( /* translators: %s: design names. */ __( 'Used by: %s.', 'elementor-widget' ), implode( ', ', array_map( function ( $key ) use ( $designs ) { return $designs[ $key ]['label']; }, $with ) ) ) );
			}

			$all[] = array( $field[0], $field[1], $field[2], array( $field[0] ), $extra );
		}

		$default           = $config[ $id ];
		$default['fields'] = $all;
		$map               = $this->spec()['map'];

		foreach ( $default['fields'] as &$field ) {
			$field[3] = array( isset( $map[ $field[0] ] ) ? $map[ $field[0] ] : $field[0] );
		}
		unset( $field );

		$this->register_repeater( $this->template(), $id, $default );

		if ( self::has_phone_slider( $this->slug() ) ) {
			$this->register_phone_slider_controls();
		}

		$this->register_animation_controls();
		$this->register_style_controls();

		$this->preset = $preset;
	}

	/**
	 * Every shared text setting, whatever the design, for translation.
	 *
	 * @return array
	 */
	public function translatable_settings() {
		$settings = array();

		foreach ( $this->shared_fields() as $field ) {
			if ( isset( Translation::TEXT_TYPES[ $field[2] ] ) ) {
				$settings[ $field[0] ] = array( $field[1], $field[2], null );
			}
		}

		$rows = array();
		foreach ( $this->shared_repeater()['fields'] as $field ) {
			if ( isset( Translation::TEXT_TYPES[ $field[2] ] ) && ! in_array( $field[0], Translation::NOT_TEXT, true ) ) {
				$rows[ $field[0] ] = array( $field[1], $field[2] );
			}
		}

		$repeater                    = $this->shared_repeater();
		$settings[ $repeater['id'] ] = array( $repeater['label'], 'repeater', $rows );

		return $settings;
	}

	/**
	 * Saved settings with the defaults Elementor leaves out filled in. Needed because another
	 * design's markup holds other content than the defaults shown in the panel.
	 */
	private function with_defaults( array $settings ) {
		foreach ( $this->get_controls() as $id => $control ) {
			if ( ! array_key_exists( $id, $settings ) && array_key_exists( 'default', $control ) ) {
				$settings[ $id ] = $control['default'];
			}
		}

		return $settings;
	}

	public function build_blocks( array $settings ) {
		$settings     = $this->with_defaults( $settings );
		$before       = $this->design;
		$this->design = isset( $settings['design'] ) ? (string) $settings['design'] : '';
		$blocks       = parent::build_blocks( $settings );
		$this->design = $before;

		return $blocks;
	}

	protected function section_html( array $settings ) {
		// band() and text swaps must follow the design being printed.
		$this->design = isset( $settings['design'] ) ? (string) $settings['design'] : '';
		$html         = parent::section_html( $settings );
		$this->design = '';

		return $html;
	}
}
