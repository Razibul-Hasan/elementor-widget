<?php
/**
 * Base class for the "BWE Home" widgets: one Elementor widget per home page section.
 *
 * Each widget keeps a copy of its home page section in template.html (block markup).
 * The Elementor settings are written into that copy and the Best Web Expert Gutenberg
 * Widget plugin renders it, so markup and styles are the home page's own.
 *
 * A setting is written only when it differs from the template, so an untouched widget
 * prints exactly what the home page prints.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * A widget declares content(), style_parts() and, when it has cards or rows, repeaters().
 *
 * Field: array( id, label, type, target, extra ).
 * Types: text, area, url, switch, select, number, image, inner, list, rich, swap, csstext.
 * Target: array( block name, attribute, n ) for the n-th block of that name, or for core blocks
 * array( block name, '', n ). Inside a repeater: array( attribute ) or array( core block, '', n ).
 * swap: array( pattern with %s, original text ) replaces fixed text in the printed section.
 * csstext: array( selector ) for a label the site's CSS prints.
 * Extra: description, condition, options (select), newtab (attribute set by the link's "new window").
 */
abstract class Home_Section extends Widget_Base {

	use Style_Controls;
	use Animation_Controls;
	use Seo;
	use Presets;
	use Phone_Slider;

	/**
	 * Content panels: id => array( panel title, fields ).
	 *
	 * @return array
	 */
	abstract public function content();

	/**
	 * Visible parts that get a Style tab section.
	 *
	 * @return array
	 */
	public function style_parts() {
		return array();
	}

	/**
	 * Wrapper classes the design's original page printed around it: array( outer, inner ), or none.
	 *
	 * @return array
	 */
	public function band() {
		return array();
	}

	/**
	 * Every field from every content panel.
	 *
	 * @return array
	 */
	public function fields() {
		$fields = array();

		foreach ( $this->content() as $panel ) {
			$fields = array_merge( $fields, $panel[1] );
		}

		return $fields;
	}

	/**
	 * Repeating items: id => array( label, title field, fields, and either
	 * 'child' => block name, or 'array' => array( block name, attribute ) ).
	 *
	 * @return array
	 */
	public function repeaters() {
		return array();
	}

	public function get_icon() {
		return 'eicon-section';
	}

	public function get_style_depends() {
		// The Gutenberg Widget plugin loads the home page styles (see Home_Content).
		return array();
	}

	/**
	 * The output depends on filters that also load scripts, so Elementor must not cache it.
	 *
	 * @return bool
	 */
	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		// Panel defaults always come from the widget's own starting content.
		$preset       = $this->preset;
		$this->preset = '';

		$tree   = $this->template();
		$panels = $this->content();
		$first  = true;

		foreach ( $panels as $panel_id => list( $title, $fields ) ) {
			$this->start_controls_section( 'section_' . $panel_id, array( 'label' => $title ) );

			if ( $first ) {
				$this->register_preset_control();
			}

			if ( $first && '' !== $this->help_text() ) {
				$this->add_control(
					'bwe_help',
					array(
						'type'            => Controls_Manager::RAW_HTML,
						'raw'             => esc_html( $this->help_text() ),
						'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
					)
				);
			}

			foreach ( $fields as $field ) {
				$this->register_field( $tree, $field );
			}

			$this->end_controls_section();

			// The cards are what people edit most, so they come right after the heading.
			if ( $first ) {
				$this->register_cards( $tree );
				$first = false;
			}
		}

		if ( $first ) {
			$this->register_cards( $tree );
		}

		if ( self::has_phone_slider( $this->slug() ) ) {
			$this->register_phone_slider_controls();
		}

		$this->register_seo_controls();
		$this->register_animation_controls();
		$this->register_style_controls();

		$this->preset = $preset;
	}

	private function register_cards( array $tree ) {
		foreach ( $this->repeaters() as $id => $config ) {
			$this->register_repeater( $tree, $id, $config );
		}

		$this->register_extra_controls();
	}

	/**
	 * Repeaters a widget builds itself, described like repeaters() for translation.
	 *
	 * @return array
	 */
	public function extra_repeaters() {
		return array();
	}

	/**
	 * One or two sentences shown at the top of the panel.
	 *
	 * @return string
	 */
	protected function help_text() {
		return Widget_Help::text( $this->slug() );
	}

	public function get_categories() {
		return array( 0 === strpos( $this->slug(), 'home-' ) ? Plugin::CATEGORY_HOME : Plugin::CATEGORY_PAGES );
	}

	public function get_keywords() {
		$words = preg_split( '/[^a-z]+/', strtolower( $this->get_title() ), -1, PREG_SPLIT_NO_EMPTY );

		return array_merge( array( 'bwe', 'section' ), $words );
	}

	/**
	 * For a widget that needs a panel the field list cannot describe.
	 */
	protected function register_extra_controls() {}

	/**
	 * One content control.
	 *
	 * @param array $tree  Template blocks.
	 * @param array $field Field definition.
	 */
	private function register_field( array $tree, array $field ) {
		list( $id, $label, $type, $target ) = $field;
		$extra                              = isset( $field[4] ) ? $field[4] : array();

		if ( 'swap' === $type ) {
			$this->add_control( $id, $this->control_args( $label, 'text', $target[1], $extra ) );
			return;
		}

		if ( 'csstext' === $type ) {
			$args              = $this->control_args( $label, 'text', '', $extra );
			$args['selectors'] = array( $this->sel( $target[0] ) => 'content: "{{VALUE}}" !important;' );
			$this->add_control( $id, $args );
			return;
		}

		$block   = $this->find( $tree, $target[0], isset( $target[2] ) ? $target[2] : 0 );
		$default = $this->read( $block, $type, $target[1] );

		if ( 'url' === $type && ! empty( $extra['newtab'] ) && null !== $block && $this->attr( $block, $extra['newtab'] ) ) {
			$default['is_external'] = 'on';
		}

		$this->add_control( $id, $this->control_args( $label, $type, $default, $extra ) );
	}

	/**
	 * One repeater section, filled with the home page's items.
	 *
	 * @param array  $tree   Template blocks.
	 * @param string $id     Control id.
	 * @param array  $config Repeater definition.
	 */
	protected function register_repeater( array $tree, $id, array $config ) {
		$repeater = new Repeater();

		// Which home page item a row started from; it keeps that item's layout settings when reordered.
		$repeater->add_control(
			'tpl',
			array(
				'type'    => Controls_Manager::HIDDEN,
				'default' => '',
			)
		);

		foreach ( $config['fields'] as $field ) {
			list( $field_id, $label, $type ) = $field;
			$extra = isset( $field[4] ) ? $field[4] : array();
			$args = $this->control_args( $label, $type, $this->empty_value( $type ), $extra );

			if ( in_array( $type, array( 'text', 'area', 'inner' ), true ) && ! isset( $extra['placeholder'] ) ) {
				$args['placeholder'] = wp_strip_all_tags( $label );
			}

			$repeater->add_control( $field_id, $args );
		}

		$rows = array();

		foreach ( $this->items( $tree, $config ) as $index => $item ) {
			$row = array( 'tpl' => (string) $index );

			foreach ( $config['fields'] as $field ) {
				$row[ $field[0] ] = $this->read_item( $item, $config, $field );

				if ( ! empty( $field[4]['newtab'] ) && isset( $item['blockName'] ) && $this->attr( $item, $field[4]['newtab'] ) ) {
					$row[ $field[0] ]['is_external'] = 'on';
				}
			}

			$rows[] = $row;
		}

		$this->start_controls_section( 'section_' . $id, array( 'label' => $config['label'] ) );
		$this->add_control(
			$id,
			array(
				'label'         => $config['label'],
				'type'          => Controls_Manager::REPEATER,
				'fields'        => $repeater->get_controls(),
				'default'       => $rows,
				'title_field'   => '{{{ ( ' . $config['title'] . ' || "" ).replace( /<[^>]*>/g, "" ) }}}',
				'prevent_empty' => false,
				'show_label'    => false,
			)
		);
		$this->end_controls_section();
	}

	/**
	 * Elementor control definition for a field type.
	 *
	 * @param string $label   Label.
	 * @param string $type    Field type.
	 * @param mixed  $default Default value.
	 * @param array  $extra   Description, condition, options, newtab.
	 * @return array
	 */
	protected function control_args( $label, $type, $default, array $extra = array() ) {
		$map = array(
			'text'   => Controls_Manager::TEXT,
			'area'   => Controls_Manager::TEXTAREA,
			'inner'  => Controls_Manager::TEXTAREA,
			'list'   => Controls_Manager::TEXTAREA,
			'url'    => Controls_Manager::URL,
			'switch' => Controls_Manager::SWITCHER,
			'select' => Controls_Manager::SELECT,
			'number' => Controls_Manager::NUMBER,
			'image'  => Controls_Manager::MEDIA,
			'rich'    => Controls_Manager::WYSIWYG,
			'body'    => Controls_Manager::WYSIWYG,
			'picture' => Controls_Manager::MEDIA,
			'alt'     => Controls_Manager::TEXT,
			'lines'   => Controls_Manager::TEXTAREA,
			'rows'    => Controls_Manager::TEXTAREA,
		);

		$args = array(
			'label'   => $label,
			'type'    => $map[ $type ],
			'default' => $default,
		);

		if ( 'switch' !== $type && 'number' !== $type ) {
			$args['label_block'] = true;
		}
		if ( 'lines' === $type || 'rows' === $type ) {
			$args['rows'] = 8;
		}
		if ( 'rows' === $type ) {
			$args['description'] = esc_html__( 'One price per line: Service | Time | Price | Unit', 'elementor-widget' );
		}
		if ( 'list' === $type ) {
			$args['rows']        = 8;
			$args['description'] = esc_html__( 'One item per line. Links are allowed.', 'elementor-widget' );
		}
		if ( 'url' === $type ) {
			$args['options'] = empty( $extra['newtab'] ) ? array( 'nofollow' ) : array( 'is_external', 'nofollow' );
		}

		foreach ( array( 'description', 'condition', 'options', 'separator', 'min', 'max' ) as $key ) {
			if ( isset( $extra[ $key ] ) ) {
				$args[ $key ] = $extra[ $key ];
			}
		}

		return $args;
	}

	/**
	 * Value a new, empty repeater row starts with.
	 *
	 * @param string $type Field type.
	 * @return mixed
	 */
	private function empty_value( $type ) {
		if ( 'url' === $type ) {
			return array( 'url' => '' );
		}
		if ( 'image' === $type || 'picture' === $type ) {
			return array(
				'id'  => '',
				'url' => '',
			);
		}
		return '';
	}

	/**
	 * The widget's home page section.
	 *
	 * @return array Parsed blocks.
	 */
	public function template() {
		static $cache = array();

		if ( '' !== $this->preset ) {
			return $this->preset_blocks();
		}

		$slug = $this->slug();

		if ( ! isset( $cache[ $slug ] ) ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
			$markup = (string) file_get_contents( BWEEW_PATH . "widgets/{$slug}/template.html" );
			$markup = str_replace( '{{home}}', untrailingslashit( home_url() ), $markup );

			$cache[ $slug ] = array_values(
				array_filter(
					parse_blocks( $markup ),
					function ( $block ) {
						return ! empty( $block['blockName'] );
					}
				)
			);
		}

		return $cache[ $slug ];
	}

	/**
	 * The section with the given settings written into it.
	 *
	 * @param array $settings Elementor settings; missing keys keep the template's content.
	 * @return array Parsed blocks.
	 */
	public function build_blocks( array $settings ) {
		$this->use_preset( $settings );

		$tree = $this->template();

		foreach ( $this->fields() as $field ) {
			list( $id, , $type, $target ) = $field;

			if ( 'swap' === $type || 'csstext' === $type || ! array_key_exists( $id, $settings ) ) {
				continue;
			}

			$block = &$this->find_ref( $tree, $target[0], isset( $target[2] ) ? $target[2] : 0 );

			if ( null !== $block ) {
				$value = 'title' === $id ? $this->starred_words( $settings[ $id ] ) : $settings[ $id ];
				$this->write( $block, $type, $target[1], $value );

				if ( ! empty( $field[4]['newtab'] ) ) {
					$this->write_new_tab( $block, $field[4]['newtab'], $settings[ $id ] );
				}
			}

			unset( $block );
		}

		foreach ( $this->repeaters() as $id => $config ) {
			if ( isset( $settings[ $id ] ) && is_array( $settings[ $id ] ) ) {
				$this->write_items( $tree, $config, array_values( $settings[ $id ] ) );
			}
		}

		return $tree;
	}

	/**
	 * Turn *words* into highlighted words.
	 *
	 * @param string $text Heading.
	 * @return string
	 */
	private function starred_words( $text ) {
		return preg_replace( '/(?<![\w*])\*(?=\S)([^*<>]+?)(?<=\S)\*(?![\w*])/u', '<em>$1</em>', (string) $text );
	}

	/**
	 * Replace a repeater's items with the given rows.
	 *
	 * @param array $tree   Blocks, changed in place.
	 * @param array $config Repeater definition.
	 * @param array $rows   Repeater rows.
	 */
	private function write_items( array &$tree, array $config, array $rows ) {
		$templates = $this->items( $tree, $config );

		if ( ! $templates ) {
			if ( ! isset( $config['array'] ) || ! $rows ) {
				return;
			}
			$templates = array( array() );
		}

		$items = array();

		foreach ( $rows as $row ) {
			$tpl  = isset( $row['tpl'] ) && '' !== $row['tpl'] ? (int) $row['tpl'] : -1;
			$item = isset( $templates[ $tpl ] ) ? $templates[ $tpl ] : end( $templates );

			foreach ( $config['fields'] as $field ) {
				list( $field_id, , $type ) = $field;

				$value  = array_key_exists( $field_id, $row ) ? $row[ $field_id ] : $this->empty_value( $type );
				$target = isset( $field[3] ) ? $field[3] : array( $field_id );

				if ( isset( $config['array'] ) ) {
					$item[ $target[0] ] = 'url' === $type ? $this->url_of( $value ) : (string) $value;
				} elseif ( 'rows' === $type ) {
					$this->write_price_rows( $item, (string) $value );
				} elseif ( 0 === strpos( $target[0], 'core/' ) ) {
					$block = &$this->find_ref( $item['innerBlocks'], $target[0], isset( $target[2] ) ? $target[2] : 0 );
					if ( null !== $block ) {
						$this->write( $block, $type, '', $value );
					}
					unset( $block );
				} elseif ( 'answer' === $target[0] ) {
					if ( $this->normalize( $value ) !== $this->normalize( $this->inner_html( $item ) ) ) {
						$this->set_children( $item, $this->html_to_blocks( (string) $value ) );
					}
				} else {
					$this->write( $item, $type, $target[0], $value );

					if ( ! empty( $field[4]['newtab'] ) ) {
						$this->write_new_tab( $item, $field[4]['newtab'], $value );
					}
				}
			}

			$items[] = $item;
		}

		if ( isset( $config['array'] ) ) {
			$block = &$this->find_ref( $tree, $config['array'][0], 0 );
			if ( null !== $block ) {
				$block['attrs'][ $config['array'][1] ] = $items;
			}
			return;
		}

		$parent = &$this->parent_of( $tree, $config['child'] );

		if ( null !== $parent ) {
			$this->set_children( $parent, $items );
		}
	}

	/**
	 * The template's items for a repeater.
	 *
	 * @param array $tree   Blocks.
	 * @param array $config Repeater definition.
	 * @return array
	 */
	protected function items( array $tree, array $config ) {
		if ( isset( $config['array'] ) ) {
			$block = $this->find( $tree, $config['array'][0], 0 );
			return isset( $block['attrs'][ $config['array'][1] ] ) ? array_values( $block['attrs'][ $config['array'][1] ] ) : array();
		}

		$parent = $this->parent_of( $tree, $config['child'] );

		if ( null === $parent ) {
			return array();
		}

		return array_values(
			array_filter(
				$parent['innerBlocks'],
				function ( $block ) use ( $config ) {
					return $this->is_named( $block, $config['child'] );
				}
			)
		);
	}

	/**
	 * One field of one template item, as an Elementor value.
	 *
	 * @param array $item   Block or array row.
	 * @param array $config Repeater definition.
	 * @param array $field  Field definition.
	 * @return mixed
	 */
	protected function read_item( array $item, array $config, array $field ) {
		list( $field_id, , $type ) = $field;
		$target = isset( $field[3] ) ? $field[3] : array( $field_id );

		if ( isset( $config['array'] ) ) {
			$value = isset( $item[ $target[0] ] ) ? $item[ $target[0] ] : '';
			return 'url' === $type ? array( 'url' => $value ) : $value;
		}
		if ( 'rows' === $type ) {
			return $this->read_price_rows( $item );
		}
		if ( 0 === strpos( $target[0], 'core/' ) ) {
			return $this->read( $this->find( $item['innerBlocks'], $target[0], isset( $target[2] ) ? $target[2] : 0 ), $type, '' );
		}
		if ( 'answer' === $target[0] ) {
			return $this->inner_html( $item );
		}

		return $this->read( $item, $type, $target[0] );
	}

	/**
	 * Read a block attribute or core block content.
	 *
	 * @param array|null $block Block.
	 * @param string     $type  Field type.
	 * @param string     $attr  Attribute name ('' for core block content).
	 * @return mixed
	 */
	protected function read( $block, $type, $attr ) {
		if ( null === $block ) {
			return $this->empty_value( $type );
		}

		if ( 'body' === $type ) {
			return $this->inner_html( $block );
		}

		if ( 'picture' === $type && 'bwe/media' === $block['blockName'] ) {
			$id  = (int) $this->attr( $block, 'id' );
			$url = (string) $this->attr( $block, 'url' );
			return array(
				'id'  => $id ? $id : '',
				'url' => '' !== $url || ! $id ? $url : (string) wp_get_attachment_url( $id ),
			);
		}

		if ( 'picture' === $type ) {
			$src = preg_match( '#<img [^>]*src="([^"]*)"#', $block['innerHTML'], $m ) ? html_entity_decode( $m[1] ) : '';
			return array(
				'id'  => isset( $block['attrs']['id'] ) ? $block['attrs']['id'] : '',
				'url' => $src,
			);
		}

		if ( 'alt' === $type ) {
			return preg_match( '#<img [^>]*alt="([^"]*)"#', $block['innerHTML'], $m ) ? html_entity_decode( $m[1] ) : '';
		}

		if ( 'lines' === $type ) {
			return implode( "\n", (array) $this->attr( $block, $attr ) );
		}

		if ( 'list' === $type ) {
			$lines = array();
			foreach ( $block['innerBlocks'] as $li ) {
				$lines[] = trim( preg_replace( '#^\s*<li[^>]*>|</li>\s*$#', '', $li['innerHTML'] ) );
			}
			return implode( "\n", $lines );
		}

		if ( 'inner' === $type ) {
			return preg_match( '#^\s*<[^>]+>(.*)</[a-z0-9]+>\s*$#s', $block['innerHTML'], $m ) ? $m[1] : '';
		}

		if ( 'core/button' === $block['blockName'] ) {
			if ( ! preg_match( '#<a [^>]*href="([^"]*)"[^>]*>(.*?)</a>#s', $block['innerHTML'], $m ) ) {
				return $this->empty_value( $type );
			}
			return 'url' === $type ? array( 'url' => html_entity_decode( $m[1] ) ) : $m[2];
		}

		$value = $this->attr( $block, $attr );

		if ( 'switch' === $type ) {
			return $value ? 'yes' : '';
		}
		if ( 'url' === $type ) {
			return array( 'url' => (string) $value );
		}
		if ( 'image' === $type ) {
			return array(
				'id'  => (int) $this->attr( $block, 'imageId' ) ? (int) $this->attr( $block, 'imageId' ) : '',
				'url' => (string) $this->attr( $block, 'imageUrl' ),
			);
		}

		return (string) $value;
	}

	/**
	 * Write a value into a block when it differs from what the block already has.
	 *
	 * @param array  $block Block, changed in place.
	 * @param string $type  Field type.
	 * @param string $attr  Attribute name ('' for core block content).
	 * @param mixed  $value Elementor value.
	 */
	protected function write( array &$block, $type, $attr, $value ) {
		$old = $this->read( $block, $type, $attr );

		if ( 'url' === $type || 'picture' === $type ) {
			if ( $this->url_of( $value ) === $this->url_of( $old ) ) {
				return;
			}
		} elseif ( 'image' === $type ) {
			if ( $this->url_of( $value ) === $this->url_of( $old ) ) {
				return;
			}
		} elseif ( $this->normalize( $value ) === $this->normalize( $old ) ) {
			return;
		}

		if ( 'body' === $type ) {
			$this->set_children( $block, $this->html_to_blocks( (string) $value ) );
			return;
		}

		if ( 'picture' === $type && 'bwe/media' === $block['blockName'] ) {
			$block['attrs']['id']  = isset( $value['id'] ) ? (int) $value['id'] : 0;
			$block['attrs']['url'] = $this->url_of( $value );
			return;
		}

		if ( 'picture' === $type ) {
			$this->write_picture( $block, $value );
			return;
		}

		if ( 'alt' === $type ) {
			$this->set_html( $block, preg_replace_callback( '#(<img [^>]*alt=")[^"]*(")#', function ( $m ) use ( $value ) { return $m[1] . esc_attr( (string) $value ) . $m[2]; }, $block['innerHTML'] ) );
			return;
		}

		if ( 'lines' === $type ) {
			$block['attrs'][ $attr ] = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $value ) ), 'strlen' ) );
			return;
		}

		if ( 'list' === $type ) {
			$items = array();
			foreach ( preg_split( '/\R/', (string) $value ) as $line ) {
				if ( '' !== trim( $line ) ) {
					$items[] = $this->leaf( 'core/list-item', '<li>' . wp_kses_post( trim( $line ) ) . '</li>' );
				}
			}
			$this->set_children( $block, $items );
		} elseif ( 'inner' === $type ) {
			$html = preg_replace_callback(
				'#^(\s*<[^>]+>).*(</[a-z0-9]+>\s*)$#s',
				function ( $m ) use ( $value ) {
					return $m[1] . wp_kses_post( (string) $value ) . $m[2];
				},
				$block['innerHTML']
			);
			$this->set_html( $block, $html );
		} elseif ( 'core/button' === $block['blockName'] ) {
			$html = preg_replace_callback(
				'#(<a [^>]*href=")([^"]*)("[^>]*>)(.*?)(</a>)#s',
				function ( $m ) use ( $type, $value ) {
					return 'url' === $type
						? $m[1] . esc_url( $this->url_of( $value ) ) . $m[3] . $m[4] . $m[5]
						: $m[1] . $m[2] . $m[3] . wp_kses_post( (string) $value ) . $m[5];
				},
				$block['innerHTML']
			);
			$this->set_html( $block, $html );
		} elseif ( 'switch' === $type ) {
			$block['attrs'][ $attr ] = 'yes' === $value;
		} elseif ( 'url' === $type ) {
			$block['attrs'][ $attr ] = $this->url_of( $value );
		} elseif ( 'number' === $type ) {
			$block['attrs'][ $attr ] = (float) $value;
		} elseif ( 'image' === $type ) {
			$block['attrs']['imageId']  = isset( $value['id'] ) ? (int) $value['id'] : 0;
			$block['attrs']['imageUrl'] = $this->url_of( $value );

			// A product card prints a picture only when its artwork is set to "image".
			if ( 'bwe/product-card' === $block['blockName'] && '' !== $block['attrs']['imageUrl'] ) {
				$block['attrs']['art'] = 'image';
			}
		} else {
			$block['attrs'][ $attr ] = (string) $value;
		}
	}

	/**
	 * A new picture in a saved image block: its address, size classes and full size link.
	 *
	 * @param array $block Image block, changed in place.
	 * @param array $value Media control value.
	 */
	private function write_picture( array &$block, $value ) {
		$url = esc_url( $this->url_of( $value ) );
		$id  = isset( $value['id'] ) ? (int) $value['id'] : 0;

		$html = preg_replace( '#(<img [^>]*src=")[^"]*(")#', '${1}' . $url . '${2}', $block['innerHTML'] );
		$html = preg_replace( '#\s(srcset|sizes|width|height)="[^"]*"#', '', $html );
		$html = preg_replace( '#wp-image-\d+#', 'wp-image-' . $id, $html );
		$html = preg_replace( '#(<a [^>]*href=")[^"]*\.(?:png|jpe?g|webp|gif)(")#i', '${1}' . $url . '${2}', $html );

		$block['attrs']['id'] = $id;
		$this->set_html( $block, $html );
	}

	/**
	 * A price card's rows as one line each: service | time | price | unit.
	 *
	 * @param array $card Price card block.
	 * @return string
	 */
	private function read_price_rows( array $card ) {
		$lines = array();
		$list  = $this->find( $card['innerBlocks'], 'bwe/price-list', 0 );

		foreach ( $list ? $list['innerBlocks'] : array() as $row ) {
			$cells = array();
			foreach ( array( 'service', 'note', 'amount', 'unit' ) as $key ) {
				$cells[] = (string) $this->attr( $row, $key );
			}
			$lines[] = implode( ' | ', $cells );
		}

		return implode( "\n", $lines );
	}

	private function write_price_rows( array &$card, $text ) {
		if ( $this->normalize( $text ) === $this->normalize( $this->read_price_rows( $card ) ) ) {
			return;
		}

		$list = &$this->find_ref( $card['innerBlocks'], 'bwe/price-list', 0 );

		if ( null === $list || ! $list['innerBlocks'] ) {
			return;
		}

		$template = $list['innerBlocks'][0];
		$rows     = array();

		foreach ( preg_split( '/\R/', $text ) as $line ) {
			if ( '' === trim( $line ) ) {
				continue;
			}
			$cells = array_map( 'trim', explode( '|', $line ) );
			$row   = $template;
			foreach ( array( 'service', 'note', 'amount', 'unit' ) as $i => $key ) {
				$row['attrs'][ $key ] = isset( $cells[ $i ] ) ? $cells[ $i ] : '';
			}
			$rows[] = $row;
		}

		$this->set_children( $list, $rows );
	}

	/**
	 * The link control's "Open in new window" box.
	 *
	 * @param array  $block Block, changed in place.
	 * @param string $attr  Attribute name.
	 * @param mixed  $value Link value.
	 */
	private function write_new_tab( array &$block, $attr, $value ) {
		$wanted = ! empty( $value['is_external'] );

		if ( $wanted !== (bool) $this->attr( $block, $attr ) ) {
			$block['attrs'][ $attr ] = $wanted;
		}
	}

	/**
	 * Block attribute, falling back to the default in block.json.
	 *
	 * @param array  $block Block.
	 * @param string $attr  Attribute name.
	 * @return mixed
	 */
	protected function attr( array $block, $attr ) {
		if ( array_key_exists( $attr, $block['attrs'] ) ) {
			return $block['attrs'][ $attr ];
		}

		$type = \WP_Block_Type_Registry::get_instance()->get_registered( $block['blockName'] );

		return isset( $type->attributes[ $attr ]['default'] ) ? $type->attributes[ $attr ]['default'] : '';
	}

	private function url_of( $value ) {
		return isset( $value['url'] ) ? (string) $value['url'] : '';
	}

	/**
	 * Compare text without the line ending and spacing differences editors introduce.
	 *
	 * @param mixed $value Text.
	 * @return string
	 */
	private function normalize( $value ) {
		return trim( preg_replace( array( '/\r\n?/', '/>\s+</' ), array( "\n", '><' ), (string) $value ) );
	}

	protected function leaf( $name, $html ) {
		return array(
			'blockName'    => $name,
			'attrs'        => array(),
			'innerBlocks'  => array(),
			'innerHTML'    => $html,
			'innerContent' => array( $html ),
		);
	}

	protected function set_html( array &$block, $html ) {
		$block['innerHTML']    = $html;
		$block['innerContent'] = array( $html );
	}

	/**
	 * Replace a block's inner blocks, keeping its own opening and closing markup.
	 *
	 * @param array $block    Block, changed in place.
	 * @param array $children New inner blocks.
	 */
	protected function set_children( array &$block, array $children ) {
		$content = $block['innerContent'];
		$slots   = array_keys( $content, null, true );
		$before  = $slots ? array_slice( $content, 0, reset( $slots ) ) : array_slice( $content, 0, 1 );
		$after   = $slots ? array_slice( $content, end( $slots ) + 1 ) : array_slice( $content, 1 );

		// An empty list is saved as one string: split it at the closing tag.
		if ( ! $slots && 1 === count( $content ) && preg_match( '#^(.*)(</[a-z0-9]+>\s*)$#s', (string) $content[0], $m ) ) {
			$before = array( $m[1] );
			$after  = array( $m[2] );
		}

		$block['innerBlocks']  = $children;
		$block['innerContent'] = array_merge( $before, array_fill( 0, count( $children ), null ), $after );
	}

	/**
	 * A FAQ answer's blocks as editable HTML.
	 *
	 * @param array $item FAQ item block.
	 * @return string
	 */
	private function inner_html( array $item ) {
		$html = '';

		foreach ( $item['innerBlocks'] as $child ) {
			$html .= trim( render_block( $child ) ) . "\n";
		}

		return trim( preg_replace( '/ (class|data-[a-z-]+)="[^"]*"/', '', $html ) );
	}

	/**
	 * Editor HTML back to paragraph and list blocks (the FAQ schema reads those).
	 *
	 * @param string $html Answer HTML.
	 * @return array
	 */
	private function html_to_blocks( $html ) {
		$html = trim( wp_kses_post( $html ) );

		if ( ! preg_match( '#<(p|ul|ol)[\s>]#', $html ) ) {
			$html = trim( wpautop( $html ) );
		}

		preg_match_all( '#<(p|ul|ol|h[2-6]|blockquote|table)\b[^>]*>.*?</\1>#s', $html, $matches, PREG_SET_ORDER );

		$blocks = array();

		foreach ( $matches as $match ) {
			if ( 'table' === $match[1] ) {
				$blocks[] = $this->leaf( 'core/html', "\n" . '<figure class="wp-block-table bwe-table">' . $match[0] . "</figure>\n" );
				continue;
			}

			if ( 'ul' !== $match[1] && 'ol' !== $match[1] ) {
				$blocks[] = $this->leaf( 'core/paragraph', "\n" . $match[0] . "\n" );
				continue;
			}

			preg_match_all( '#<li\b[^>]*>.*?</li>#s', $match[0], $items );

			$list = array(
				'blockName'    => 'core/list',
				'attrs'        => 'ol' === $match[1] ? array( 'ordered' => true ) : array(),
				'innerBlocks'  => array(),
				'innerHTML'    => '<' . $match[1] . ' class="wp-block-list"></' . $match[1] . '>',
				'innerContent' => array( '<' . $match[1] . ' class="wp-block-list">', '</' . $match[1] . '>' ),
			);

			$children = array();
			foreach ( $items[0] as $li ) {
				$children[] = $this->leaf( 'core/list-item', $li );
			}

			$list['innerContent'] = array_merge( array( $list['innerContent'][0] ), array_fill( 0, count( $children ), null ), array( $list['innerContent'][1] ) );
			$list['innerBlocks']  = $children;
			$blocks[]             = $list;
		}

		return $blocks;
	}

	/**
	 * Whether a block has a name, optionally with a section part: "core/group@part".
	 *
	 * @param array  $block Block.
	 * @param string $name  Name.
	 * @return bool
	 */
	protected function is_named( array $block, $name ) {
		$parts = explode( '@', $name );

		if ( $parts[0] !== $block['blockName'] ) {
			return false;
		}

		return ! isset( $parts[1] ) || ( isset( $block['attrs']['bwePart'] ) && $block['attrs']['bwePart'] === $parts[1] );
	}

	/**
	 * The n-th block with a name, in reading order.
	 *
	 * @param array  $blocks Blocks.
	 * @param string $name   Block name.
	 * @param int    $n      Zero-based position.
	 * @return array|null
	 */
	protected function find( array $blocks, $name, $n ) {
		$found = $this->find_ref( $blocks, $name, $n );
		return $found;
	}

	protected function &find_ref( array &$blocks, $name, $n ) {
		$none = null;

		foreach ( $blocks as &$block ) {
			if ( $this->is_named( $block, $name ) ) {
				if ( 0 === $n ) {
					return $block;
				}
				--$n;
			}

			$count = $this->count_named( $block['innerBlocks'], $name );

			if ( $n < $count ) {
				$found = &$this->find_ref( $block['innerBlocks'], $name, $n );
				return $found;
			}

			$n -= $count;
		}

		return $none;
	}

	private function count_named( array $blocks, $name ) {
		$count = 0;

		foreach ( $blocks as $block ) {
			$count += ( $this->is_named( $block, $name ) ? 1 : 0 ) + $this->count_named( $block['innerBlocks'], $name );
		}

		return $count;
	}

	protected function &parent_of( array &$blocks, $child ) {
		$none = null;

		foreach ( $blocks as &$block ) {
			foreach ( $block['innerBlocks'] as $inner ) {
				if ( $this->is_named( $inner, $child ) ) {
					return $block;
				}
			}

			$found = &$this->parent_of( $block['innerBlocks'], $child );

			if ( null !== $found ) {
				return $found;
			}

			unset( $found );
		}

		return $none;
	}

	/**
	 * Write the user's own wording over fixed text (artwork, script labels).
	 *
	 * @param string $html     Printed section.
	 * @param array  $settings Settings.
	 * @return string
	 */
	public function apply_text_swaps( $html, array $settings ) {
		foreach ( $this->fields() as $field ) {
			list( $id, , $type, $target ) = $field;

			if ( 'swap' !== $type || ! isset( $settings[ $id ] ) || $settings[ $id ] === $target[1] ) {
				continue;
			}

			$html = str_replace(
				sprintf( $target[0], $target[1] ),
				sprintf( $target[0], esc_html( $settings[ $id ] ) ),
				$html
			);
		}

		return $html;
	}

	/**
	 * Last changes to the blocks before printing, such as keeping ids unique.
	 *
	 * @param array $blocks Blocks.
	 * @return array
	 */
	protected function before_print( array $blocks ) {
		return $blocks;
	}

	/**
	 * The section's printed HTML.
	 *
	 * @param array $settings Settings.
	 * @return string
	 */
	protected function section_html( array $settings ) {
		$html = '';

		foreach ( $this->before_print( $this->build_blocks( $settings ) ) as $block ) {
			$html .= $this->preset_render_block( $block );
		}

		$html = $this->apply_seo( $this->apply_text_swaps( $html, $settings ), $settings );

		if ( self::has_phone_slider( $this->slug() ) ) {
			$html = self::slider_html( $html, $settings );
		}

		if ( '' !== $this->preset ) {
			// The source page's text goes through WordPress's curly quotes; widget output does not by itself.
			return $this->preset_wrap( wp_filter_content_tags( wptexturize( $html ) ) );
		}

		$band = $this->band();

		if ( $band ) {
			$html = sprintf( '<div class="wp-block-group %s"><div class="wp-block-group %s">%s</div></div>', esc_attr( $band[0] ), esc_attr( $band[1] ), $html );
		}

		return $html;
	}

	/**
	 * In the editor, videos are drawn by an admin request, where the site skips its play button picture.
	 *
	 * @param string $html Section HTML.
	 * @return string
	 */
	private function editor_videos( $html ) {
		if ( ! function_exists( 'bwe_vt_youtube_id' ) ) {
			return $html;
		}

		// The admin request prints either the plain address or WordPress's YouTube player.
		return preg_replace_callback(
			'#<figure class="wp-block-embed[^"]*bwex-vt__video[^"]*">(.*?)</figure>#s',
			function ( $m ) {
				$id = bwe_vt_youtube_id( $m[1] );

				return $id ? sprintf( '<figure class="bwex-vt__video"><button type="button" class="bwex-yt" data-yt="%1$s"><img src="https://i.ytimg.com/vi/%1$s/oardefault.jpg" data-fb="https://i.ytimg.com/vi/%1$s/hqdefault.jpg" onload="if(this.naturalWidth&lt;=120)this.onerror()" onerror="this.onload=this.onerror=null;this.src=this.dataset.fb" alt=""><span class="bwex-yt__play" aria-hidden="true"></span></button></figure>', esc_attr( $id ) ) : $m[0];
			},
			$html
		);
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$editing  = \Elementor\Plugin::$instance->editor->is_edit_mode() || \Elementor\Plugin::$instance->preview->is_preview_mode();
		$html     = $this->section_html( $settings );

		if ( $editing ) {
			// The editor adds widgets after page load, so scripts that reveal hidden parts may not run there.
			$html = $this->editor_videos( str_replace( ' data-bwex-pre="1"', '', $html ) );
		}

		$animation = $this->animation_data( $settings );

		if ( null !== $animation ) {
			wp_enqueue_script( Home_Content::SCRIPT );
			$html = sprintf( '<div class="bweew-anim" data-bweew-anim="%s">%s</div>', esc_attr( wp_json_encode( $animation ) ), $html );
		}

		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the block renderers.
	}
}
