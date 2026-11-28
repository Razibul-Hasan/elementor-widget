<?php
/**
 * BWE Page Section widget: any free-form section copied from one of the site's pages.
 *
 * It lists what the saved section holds (headings, text, lists, tables, buttons, pictures
 * and cards) as ordinary Elementor fields. One row per part, in page order. It only edits
 * saved sections, so it is not offered in the widget panel.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

class Page_Section extends Home_Section {

	protected function slug() {
		return 'page-section';
	}

	public function get_title() {
		return esc_html__( 'BWE Page Section', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-inner-section';
	}

	public function show_in_panel() {
		return false;
	}

	protected function help_text() {
		return __( 'Edit the words, links and pictures of this section. Each row is one part, in page order. To copy the section, duplicate the widget.', 'elementor-widget' );
	}

	/**
	 * Panels: id => array( label, parts ). A part is block name => array( field id => array( label, type, attribute ) ).
	 *
	 * @return array
	 */
	private function groups() {
		$text    = __( 'Text', 'elementor-widget' );
		$link    = __( 'Link', 'elementor-widget' );
		$title   = __( 'Title', 'elementor-widget' );
		$eyebrow = __( 'Small label above the heading', 'elementor-widget' );
		$picture = array(
			'picture'     => array( __( 'Picture', 'elementor-widget' ), 'picture', '' ),
			'picture_alt' => array( __( 'Picture description (for SEO)', 'elementor-widget' ), 'alt', '' ),
		);

		return array(
			'heads'     => array(
				__( 'Section heading', 'elementor-widget' ),
				array(
					'bwe/section-head' => array(
						'eyebrow' => array( $eyebrow, 'text', 'eyebrow' ),
						'title'   => array( __( 'Heading', 'elementor-widget' ), 'area', 'title' ),
						'intro'   => array( __( 'Intro text', 'elementor-widget' ), 'area', 'intro' ),
					),
				),
			),
			'texts'     => array(
				__( 'Headings and paragraphs', 'elementor-widget' ),
				array(
					'core/heading'   => array( 'text' => array( $text, 'inner', '' ) ),
					'core/paragraph' => array( 'text' => array( $text, 'inner', '' ) ),
				),
			),
			'lists'     => array(
				__( 'Lists', 'elementor-widget' ),
				array( 'core/list' => array( 'items' => array( __( 'List items', 'elementor-widget' ), 'list', '' ) ) ),
			),
			'tables'    => array(
				__( 'Tables', 'elementor-widget' ),
				array( 'core/table' => array( 'cells' => array( __( 'One row per line, cells separated by |', 'elementor-widget' ), 'table', '' ) ) ),
			),
			'buttons'   => array(
				__( 'Buttons', 'elementor-widget' ),
				array(
					'core/button' => array(
						'text' => array( $text, 'text', '' ),
						'url'  => array( $link, 'url', '' ),
					),
				),
			),
			'pictures'  => array(
				__( 'Pictures', 'elementor-widget' ),
				array(
					'core/image' => $picture,
					'bwe/media'  => array(
						'picture'     => $picture['picture'],
						'picture_alt' => array( $picture['picture_alt'][0], 'text', 'alt' ),
					),
				),
			),
			'cards'     => array(
				__( 'Small cards', 'elementor-widget' ),
				array(
					'bwe/who-card' => array(
						'title' => array( $title, 'text', 'title' ),
						'text'  => array( $text, 'area', 'text' ),
						'tag'   => array( __( 'Bottom label', 'elementor-widget' ), 'text', 'tag' ),
						'url'   => array( $link, 'url', 'url' ),
					),
				),
			),
			'platforms' => array(
				__( 'Large cards', 'elementor-widget' ),
				array(
					'bwe/platform-card' => array(
						'chip'     => array( __( 'Small label', 'elementor-widget' ), 'text', 'chip' ),
						'title'    => array( $title, 'text', 'title' ),
						'titleUrl' => array( __( 'Title link', 'elementor-widget' ), 'url', 'titleUrl' ),
						'text'     => array( $text, 'area', 'text' ),
						'price'    => array( __( 'Price line', 'elementor-widget' ), 'text', 'price' ),
						'btnText'  => array( __( 'Button text', 'elementor-widget' ), 'text', 'btnText' ),
						'btnUrl'   => array( __( 'Button link', 'elementor-widget' ), 'url', 'btnUrl' ),
						'imageUrl' => array( __( 'Picture', 'elementor-widget' ), 'image', 'imageUrl' ),
						'imageAlt' => array( $picture['picture_alt'][0], 'text', 'imageAlt' ),
					),
				),
			),
			'plans'     => array(
				__( 'Price plans', 'elementor-widget' ),
				array(
					'bwe/price-plan' => array(
						'name'     => array( __( 'Plan name', 'elementor-widget' ), 'text', 'name' ),
						'price'    => array( __( 'Price', 'elementor-widget' ), 'text', 'price' ),
						'desc'     => array( __( 'Short description', 'elementor-widget' ), 'area', 'desc' ),
						'featured' => array( __( 'Highlight this plan', 'elementor-widget' ), 'switch', 'featured' ),
						'badge'    => array( __( 'Badge on the highlighted plan', 'elementor-widget' ), 'text', 'badge' ),
						'btnText'  => array( __( 'Button text', 'elementor-widget' ), 'text', 'btnText' ),
						'btnUrl'   => array( __( 'Button link', 'elementor-widget' ), 'url', 'btnUrl' ),
					),
				),
			),
		);
	}

	public function content() {
		return array(
			'section' => array(
				__( 'Section', 'elementor-widget' ),
				array(
					array( 'anchor', __( 'Anchor name (for #links)', 'elementor-widget' ), 'text', array( 'bwe/section', 'anchor', 0 ) ),
				),
			),
		);
	}

	public function animation_items() {
		return '';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-section', array( 'content' => '.bwex-wrap' ) ),
			array( 'heading', __( 'Headings', 'elementor-widget' ), 'text', 'section h2, section h3' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', 'section h2 em' ),
			array( 'text', __( 'Text', 'elementor-widget' ), 'text', 'section p, section li' ),
			array( 'link', __( 'Links', 'elementor-widget' ), 'text', 'section p a, section li a', array( 'hover' => true ) ),
			array( 'button', __( 'Buttons', 'elementor-widget' ), 'button', 'section .wp-block-button__link' ),
			array( 'picture', __( 'Pictures', 'elementor-widget' ), 'image', 'section figure img' ),
		);
	}

	private function empty_for( $type ) {
		if ( 'url' === $type ) {
			return array( 'url' => '' );
		}
		if ( 'picture' === $type || 'image' === $type ) {
			return array(
				'id'  => '',
				'url' => '',
			);
		}
		return '';
	}

	/**
	 * Each panel is a list with one row per part of the saved section. Rows cannot be added
	 * or removed: they stand for the parts the design already has.
	 */
	protected function register_extra_controls() {
		foreach ( $this->groups() as $id => list( $label, $parts ) ) {
			$repeater = new Repeater();
			$repeater->add_control( 'ref', array( 'type' => Controls_Manager::HIDDEN, 'default' => '' ) );
			$seen = array();

			foreach ( $parts as $block => $fields ) {
				foreach ( $fields as $field_id => list( $field_label, $type ) ) {
					if ( isset( $seen[ $field_id ] ) ) {
						continue;
					}
					$seen[ $field_id ] = true;

					$args = $this->control_args( $field_label, 'table' === $type ? 'lines' : $type, $this->empty_for( $type ) );
					if ( 'inner' === $type ) {
						$args['rows'] = 3;
					}
					$repeater->add_control( $field_id, $args );
				}
			}

			$first = key( $seen );

			$this->start_controls_section( 'section_' . $id, array( 'label' => $label ) );
			$this->add_control(
				$id,
				array(
					'type'          => Controls_Manager::REPEATER,
					'fields'        => $repeater->get_controls(),
					'default'       => array(),
					'title_field'   => '{{{ String( ' . ( isset( $seen['title'] ) ? 'title' : $first ) . ' && ' . ( isset( $seen['title'] ) ? 'title' : $first ) . '.url === undefined ? ' . ( isset( $seen['title'] ) ? 'title' : $first ) . ' : "' . esc_js( $label ) . '" ).replace( /<[^>]*>/g, "" ).slice( 0, 60 ) }}}',
					'prevent_empty' => false,
					'show_label'    => false,
					'item_actions'  => array(
						'add'       => false,
						'duplicate' => false,
						'remove'    => false,
						'sort'      => false,
					),
				)
			);
			$this->end_controls_section();
		}
	}

	/**
	 * The parts of a panel found in a section, in page order: array( ref => block name ).
	 */
	private function refs( array $blocks, array $parts, array &$counts, array &$found ) {
		foreach ( $blocks as $block ) {
			$name = $block['blockName'];

			if ( isset( $parts[ $name ] ) ) {
				$n                           = isset( $counts[ $name ] ) ? $counts[ $name ] : 0;
				$counts[ $name ]             = $n + 1;
				$found[ $name . '|' . $n ]   = $name;
			}

			$this->refs( $block['innerBlocks'], $parts, $counts, $found );
		}
	}

	private function read_part( $block, $type, $attr ) {
		if ( 'table' === $type ) {
			return implode( "\n", array_map( function ( $row ) { return implode( ' | ', $row ); }, $this->table_rows( $block['innerHTML'] ) ) );
		}

		return $this->read( $block, $type, $attr );
	}

	private function table_rows( $html ) {
		preg_match_all( '#<tr\b[^>]*>(.*?)</tr>#s', $html, $rows );

		return array_map(
			function ( $row ) {
				preg_match_all( '#<(td|th)\b[^>]*>(.*?)</\1>#s', $row, $cells );
				return $cells[2];
			},
			$rows[1]
		);
	}

	private function write_table( array &$block, $value ) {
		if ( trim( str_replace( "\r", '', (string) $value ) ) === $this->read_part( $block, 'table', '' ) ) {
			return;
		}

		$head   = false !== strpos( $block['innerHTML'], '<thead' );
		$header = '';
		$body   = '';
		$first  = true;

		foreach ( preg_split( '/\R/', (string) $value ) as $line ) {
			if ( '' === trim( $line ) ) {
				continue;
			}
			$tag = $head && $first ? 'th' : 'td';
			$row = '';
			foreach ( explode( '|', $line ) as $cell ) {
				$row .= "<{$tag}>" . wp_kses_post( trim( $cell ) ) . "</{$tag}>";
			}
			if ( 'th' === $tag ) {
				$header .= "<tr>{$row}</tr>";
			} else {
				$body .= "<tr>{$row}</tr>";
			}
			$first = false;
		}

		$inside = ( $head ? "<thead>{$header}</thead>" : '' ) . "<tbody>{$body}</tbody>";

		$this->set_html(
			$block,
			preg_replace_callback(
				'#(<table\b[^>]*>).*(</table>)#s',
				function ( $m ) use ( $inside ) {
					return $m[1] . $inside . $m[2];
				},
				$block['innerHTML']
			)
		);
	}

	/**
	 * A list that holds another list is left alone: its lines cannot carry the inner one.
	 */
	private function is_nested_list( array $block ) {
		foreach ( $block['innerBlocks'] as $li ) {
			if ( ! empty( $li['innerBlocks'] ) ) {
				return true;
			}
		}
		return false;
	}

	public function build_blocks( array $settings ) {
		$tree = parent::build_blocks( $settings );

		foreach ( $this->groups() as $id => list( , $parts ) ) {
			if ( empty( $settings[ $id ] ) || ! is_array( $settings[ $id ] ) ) {
				continue;
			}

			foreach ( $settings[ $id ] as $row ) {
				if ( empty( $row['ref'] ) ) {
					continue;
				}

				list( $name, $n ) = array_pad( explode( '|', $row['ref'] ), 2, 0 );

				if ( ! isset( $parts[ $name ] ) ) {
					continue;
				}

				$block = &$this->find_ref( $tree, $name, (int) $n );

				if ( null !== $block && ! ( 'core/list' === $name && $this->is_nested_list( $block ) ) ) {
					foreach ( $parts[ $name ] as $field_id => list( , $type, $attr ) ) {
						if ( ! array_key_exists( $field_id, $row ) ) {
							continue;
						}
						if ( 'table' === $type ) {
							$this->write_table( $block, $row[ $field_id ] );
						} else {
							$value = 'title' === $field_id ? preg_replace( '/(?<![\w*])\*(?=\S)([^*<>]+?)(?<=\S)\*(?![\w*])/u', '<em>$1</em>', $row[ $field_id ] ) : $row[ $field_id ];
							$this->write( $block, $type, $attr, $value );
						}
					}
				}

				unset( $block );
			}
		}

		return $tree;
	}

	public function settings_from_preset( $key, $design = '' ) {
		$settings     = parent::settings_from_preset( $key, $design );
		$this->preset = $key;
		$tree         = $this->template();

		foreach ( $this->groups() as $id => list( , $parts ) ) {
			$counts = array();
			$found  = array();
			$rows   = array();
			$this->refs( $tree, $parts, $counts, $found );

			foreach ( $found as $ref => $name ) {
				list( , $n ) = explode( '|', $ref );
				$block       = $this->find( $tree, $name, (int) $n );

				// A list with a list inside it is not editable here; its inner list is.
				if ( 'core/list' === $name && $this->is_nested_list( $block ) ) {
					continue;
				}

				$row = array(
					'_id' => substr( md5( $key . $ref ), 0, 7 ),
					'ref' => $ref,
				);

				foreach ( $parts[ $name ] as $field_id => list( , $type, $attr ) ) {
					$row[ $field_id ] = $this->read_part( $block, $type, $attr );
				}

				$rows[] = $row;
			}

			$settings[ $id ] = $rows;
		}

		$this->preset = '';

		return $settings;
	}

	public function translatable_settings() {
		$settings = array();

		foreach ( $this->groups() as $id => list( $label, $parts ) ) {
			$fields = array();

			foreach ( $parts as $group ) {
				foreach ( $group as $field_id => list( $field_label, $type ) ) {
					if ( in_array( $type, array( 'text', 'area', 'inner', 'list' ), true ) ) {
						$fields[ $field_id ] = array( $field_label, $type );
					} elseif ( 'table' === $type ) {
						$fields[ $field_id ] = array( $field_label, 'area' );
					}
				}
			}

			if ( $fields ) {
				$settings[ $id ] = array( $label, 'repeater', $fields );
			}
		}

		return $settings;
	}
}
