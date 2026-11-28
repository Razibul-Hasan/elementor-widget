<?php
/**
 * SEO for the section widgets: sized and lazy pictures, link "nofollow", heading level.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Works on the printed HTML, so it covers every section the same way.
 */
trait Seo {

	/**
	 * Whether the widget's pictures are at the top of a page and must load at once.
	 *
	 * @return bool
	 */
	protected function loads_eagerly() {
		// The first section is usually on screen at once; waiting to load its picture slows the page.
		$widgets = is_singular() ? Home_Content::widgets( (int) get_queried_object_id() ) : array();

		return $widgets && $widgets[0]['id'] === $this->get_id();
	}

	/**
	 * "SEO" panel for sections that have no heading level field of their own.
	 */
	protected function register_seo_controls() {
		foreach ( $this->fields() as $field ) {
			if ( 'headingTag' === $field[0] ) {
				return;
			}
		}

		$this->start_controls_section( 'section_seo', array( 'label' => esc_html__( 'SEO', 'elementor-widget' ) ) );
		$this->add_control(
			'seo_heading',
			array(
				'label'       => esc_html__( 'Main heading level', 'elementor-widget' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'options'     => array(
					''    => esc_html__( 'Default', 'elementor-widget' ),
					'h1'  => 'H1',
					'h2'  => 'H2',
					'h3'  => 'H3',
					'div' => esc_html__( 'Plain text (no heading)', 'elementor-widget' ),
				),
				'label_block' => true,
				'description' => esc_html__( 'Use one H1 per page.', 'elementor-widget' ),
			)
		);
		$this->end_controls_section();
	}

	/**
	 * All SEO changes to a section's HTML.
	 *
	 * @param string $html     Section HTML.
	 * @param array  $settings Settings.
	 * @return string
	 */
	protected function apply_seo( $html, array $settings ) {
		if ( ! empty( $settings['seo_heading'] ) ) {
			$html = $this->retag_first_heading( $html, $settings['seo_heading'] );
		}

		$html = $this->add_nofollow( $html, $settings );

		// A saved section's pictures get what WordPress gave them on the source page, so they keep their size.
		if ( ! empty( $settings['bwe_preset'] ) ) {
			return $html;
		}

		return preg_replace_callback(
			'/<img\b[^>]*>/',
			function ( $match ) {
				return $this->complete_image( $match[0] );
			},
			$html
		);
	}

	/**
	 * Give the first heading another level. Its classes stay, so it looks the same.
	 */
	private function retag_first_heading( $html, $tag ) {
		if ( ! in_array( $tag, array( 'h1', 'h2', 'h3', 'div' ), true ) ) {
			return $html;
		}

		return preg_replace( '#<(h[1-6])(\b[^>]*)>(.*?)</\1>#s', '<' . $tag . '$2>$3</' . $tag . '>', $html, 1 );
	}

	/**
	 * Links whose "Add nofollow" box is ticked.
	 *
	 * @param string $html     HTML.
	 * @param array  $settings Settings, possibly with repeater rows.
	 * @return string
	 */
	private function add_nofollow( $html, array $settings ) {
		$urls = array();

		array_walk(
			$settings,
			function ( $value ) use ( &$urls ) {
				$candidates = isset( $value['url'] ) ? array( $value ) : array();

				// Repeater rows.
				if ( is_array( $value ) && isset( $value[0] ) ) {
					foreach ( $value as $row ) {
						foreach ( (array) $row as $cell ) {
							$candidates[] = $cell;
						}
					}
				}

				foreach ( $candidates as $link ) {
					if ( is_array( $link ) && ! empty( $link['url'] ) && ! empty( $link['nofollow'] ) ) {
						$urls[ esc_url( $link['url'] ) ] = true;
					}
				}
			}
		);

		if ( ! $urls ) {
			return $html;
		}

		return preg_replace_callback(
			'/<a\b[^>]*>/',
			function ( $match ) use ( $urls ) {
				$tag = $match[0];

				if ( ! preg_match( '/\shref="([^"]*)"/', $tag, $href ) || ! isset( $urls[ $href[1] ] ) ) {
					return $tag;
				}

				if ( preg_match( '/\srel="([^"]*)"/', $tag, $rel ) ) {
					return str_replace( $rel[0], ' rel="' . trim( $rel[1] . ' nofollow' ) . '"', $tag );
				}

				return str_replace( '<a', '<a rel="nofollow"', $tag );
			},
			$html
		);
	}

	/**
	 * Add what a library picture is missing: size (no page jumps), smaller copies for phones,
	 * lazy loading and its library description.
	 *
	 * @param string $img Image tag.
	 * @return string
	 */
	private function complete_image( $img ) {
		static $ids = array();

		if ( ! preg_match( '/\ssrc="([^"]+)"/', $img, $src ) ) {
			return $img;
		}

		if ( preg_match( '/\bwp-image-(\d+)/', $img, $class ) && (int) $class[1] ) {
			$id = (int) $class[1];
		} else {
			if ( ! isset( $ids[ $src[1] ] ) ) {
				$found = 0;
				if ( 0 === strpos( $src[1], content_url() ) ) {
					$found = attachment_url_to_postid( $src[1] );
					// A resized copy ("-1024x768") is looked up by its original's address.
					if ( ! $found ) {
						$found = attachment_url_to_postid( preg_replace( '/-\d+x\d+(?=\.\w+$)/', '', $src[1] ) );
					}
				}
				$ids[ $src[1] ] = $found;
			}
			$id = $ids[ $src[1] ];
		}

		$add = '';

		if ( ! $id && false !== strpos( $src[1], '/woocommerce/assets/images/placeholder' ) && ! preg_match( '/\swidth="/', $img ) ) {
			$add .= ' width="1200" height="1200"';
		}

		if ( $id && ! preg_match( '/\swidth="/', $img ) ) {
			$meta = wp_get_attachment_metadata( $id );
			$size = $meta ? wp_image_src_get_dimensions( html_entity_decode( $src[1] ), $meta, $id ) : false;

			if ( $size ) {
				$add .= sprintf( ' width="%d" height="%d"', $size[0], $size[1] );

				if ( ! preg_match( '/\ssrcset="/', $img ) ) {
					$srcset = wp_calculate_image_srcset( $size, html_entity_decode( $src[1] ), $meta, $id );
					if ( $srcset ) {
						$add .= sprintf( ' srcset="%s" sizes="(max-width: %2$dpx) 100vw, %2$dpx"', esc_attr( $srcset ), $size[0] );
					}
				}
			}
		}

		if ( $id && ! preg_match( '/\salt="[^"]+"/', $img ) ) {
			$alt = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
			if ( '' !== $alt ) {
				$img  = preg_replace( '/\salt=""/', '', $img );
				$add .= ' alt="' . esc_attr( $alt ) . '"';
			}
		}

		if ( ! $this->loads_eagerly() && ! preg_match( '/\sloading="/', $img ) ) {
			$add .= ' loading="lazy" decoding="async"';
		}

		return $add ? preg_replace( '/^<img/', '<img' . str_replace( array( '\\', '$' ), array( '\\\\', '\$' ), $add ), $img ) : $img;
	}
}
