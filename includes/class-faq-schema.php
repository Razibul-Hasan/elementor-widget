<?php
/**
 * FAQPage structured data for pages that use the FAQ widget.
 *
 * One FAQPage per page holds the questions of every FAQ widget on it. Nothing is added
 * when the page already has FAQ data from the site or from Rank Math.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget;

defined( 'ABSPATH' ) || exit;

/**
 * Adds the schema through Rank Math when it is active, otherwise in the footer.
 */
class Faq_Schema {

	public static function boot() {
		// Last, so any FAQ data added by others is already there.
		add_filter( 'rank_math/json_ld', array( __CLASS__, 'add_to_rank_math' ), 999 );
		add_action( 'wp_footer', array( __CLASS__, 'print_without_rank_math' ), 40 );
	}

	/**
	 * Questions and answers of the page's FAQ widgets that have the switch on.
	 *
	 * @param int $post_id Post ID.
	 * @return array Schema "Question" entries.
	 */
	public static function questions( $post_id ) {
		$entries = array();

		foreach ( Home_Content::widgets( $post_id ) as $element ) {
			$settings = (array) $element['settings'];

			if ( 'bweew-home-faq' !== $element['widgetType'] || ( isset( $settings['faq_schema'] ) && 'yes' !== $settings['faq_schema'] ) ) {
				continue;
			}

			$widget = \Elementor\Plugin::$instance->widgets_manager->get_widget_types( $element['widgetType'] );

			foreach ( $widget ? $widget->build_blocks( $settings ) : array() as $block ) {
				foreach ( $block['innerBlocks'] as $item ) {
					$question = isset( $item['attrs']['question'] ) ? trim( wp_strip_all_tags( $item['attrs']['question'] ) ) : '';
					$answer   = '';

					foreach ( $item['innerBlocks'] as $part ) {
						$answer .= trim( render_block( $part ) );
					}

					$answer = trim( wp_kses( $answer, array_fill_keys( array( 'p', 'ul', 'ol', 'li', 'br', 'strong', 'em' ), array() ) + array( 'a' => array( 'href' => true ) ) ) );

					if ( '' !== $question && '' !== $answer ) {
						// The same question twice is not valid in one FAQPage.
						$entries[ $question ] = array(
							'@type'          => 'Question',
							'name'           => html_entity_decode( $question, ENT_QUOTES, 'UTF-8' ),
							'acceptedAnswer' => array(
								'@type' => 'Answer',
								'text'  => $answer,
							),
						);
					}
				}
			}
		}

		return array_values( $entries );
	}

	/**
	 * Whether a schema graph already describes a FAQ.
	 *
	 * @param mixed $data Graph.
	 * @return bool
	 */
	private static function has_faq( $data ) {
		return false !== strpos( (string) wp_json_encode( $data ), '"FAQPage"' );
	}

	/**
	 * The site collects every question on the page, so two copies of a FAQ list each question
	 * twice. A FAQPage may hold a question only once.
	 *
	 * @param array $data Schema graph.
	 * @return array
	 */
	private static function without_repeats( array $data ) {
		foreach ( $data as &$node ) {
			if ( is_array( $node ) && isset( $node['mainEntity'][0]['@type'] ) && 'Question' === $node['mainEntity'][0]['@type'] ) {
				$unique = array();
				foreach ( $node['mainEntity'] as $question ) {
					$unique[ $question['name'] ] = $question;
				}
				$node['mainEntity'] = array_values( $unique );
			}
		}

		return $data;
	}

	public static function add_to_rank_math( $data ) {
		if ( is_singular() && Home_Content::widgets( (int) get_queried_object_id() ) ) {
			$data = self::without_repeats( $data );
		}

		if ( is_singular() && ! self::has_faq( $data ) ) {
			$questions = self::questions( (int) get_queried_object_id() );

			if ( $questions ) {
				$data['bweewFaq'] = array(
					'@type'      => 'FAQPage',
					'@id'        => get_permalink() . '#bwe-faq',
					'mainEntity' => $questions,
				);
			}
		}

		return $data;
	}

	public static function print_without_rank_math() {
		if ( class_exists( 'RankMath' ) || ! is_singular() ) {
			return;
		}

		$questions = self::questions( (int) get_queried_object_id() );

		if ( $questions ) {
			printf(
				'<script type="application/ld+json">%s</script>',
				wp_json_encode( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON with HTML characters encoded.
					array(
						'@context'   => 'https://schema.org',
						'@type'      => 'FAQPage',
						'mainEntity' => $questions,
					),
					JSON_HEX_TAG | JSON_HEX_AMP
				)
			);
		}
	}
}
