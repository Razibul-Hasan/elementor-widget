<?php
/**
 * BWE Video Testimonials widget.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Home_Section;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class Home_Testimonials extends Home_Section {

	protected function slug() {
		return 'home-testimonials';
	}

	public function get_title() {
		return esc_html__( 'BWE Testimonials', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-testimonial';
	}

	public function content() {
		return array(
			'text' => array( __( 'Heading and intro', 'elementor-widget' ), array(
					array( 'showEyebrow', __( 'Show the small label', 'elementor-widget' ), 'switch', array( 'bwe/testimonials', 'showEyebrow', 0 ) ),
					array( 'eyebrow', __( 'Small label above the heading', 'elementor-widget' ), 'text', array( 'bwe/testimonials', 'eyebrow', 0 ) ),
					array( 'title', __( 'Heading', 'elementor-widget' ), 'area', array( 'bwe/testimonials', 'title', 0 ), array(
							'description' => __( 'Put *stars* around words to highlight them.', 'elementor-widget' ),
						) ),
					array( 'headingTag', __( 'Heading level (for SEO)', 'elementor-widget' ), 'select', array( 'bwe/testimonials', 'headingTag', 0 ), array(
							'options' => array(
								'' => __( 'Default', 'elementor-widget' ),
								'h1' => 'H1',
								'h2' => 'H2',
								'h3' => 'H3',
								'div' => __( 'Plain text (no heading)', 'elementor-widget' ),
							),
							'description' => __( 'Use one H1 per page.', 'elementor-widget' ),
						) ),
					array( 'showIntro', __( 'Show the intro text', 'elementor-widget' ), 'switch', array( 'bwe/testimonials', 'showIntro', 0 ) ),
					array( 'intro', __( 'Intro text', 'elementor-widget' ), 'area', array( 'bwe/testimonials', 'intro', 0 ) ),
					array( 'split', __( 'Intro beside the heading', 'elementor-widget' ), 'switch', array( 'bwe/testimonials', 'split', 0 ) ),
					array( 'showMore', __( 'Show the review links line', 'elementor-widget' ), 'switch', array( 'bwe/testimonials', 'showMore', 0 ), array( 'separator' => 'before' ) ),
					array( 'more', __( 'Review links line', 'elementor-widget' ), 'area', array( 'bwe/testimonials', 'more', 0 ), array( 'condition' => array( 'showMore' => 'yes' ) ) ),
				) ),
			'slider' => array( __( 'Slider and phone layout', 'elementor-widget' ), array(
					array( 'phoneLayout', __( 'Cards on phones', 'elementor-widget' ), 'select', array( 'bwe/testimonials', 'phoneLayout', 0 ), array(
							'options' => array(
								'list' => __( 'Stacked list', 'elementor-widget' ),
								'slider' => __( 'Swipe slider', 'elementor-widget' ),
							),
						) ),
					array( 'sliderTablet', __( 'Slider on tablets too', 'elementor-widget' ), 'switch', array( 'bwe/testimonials', 'sliderTablet', 0 ), array( 'condition' => array( 'phoneLayout' => 'slider' ) ) ),
					array( 'slideWidth', __( 'Card width on phones (%)', 'elementor-widget' ), 'number', array( 'bwe/testimonials', 'slideWidth', 0 ), array( 'condition' => array( 'phoneLayout' => 'slider' ), 'min' => 50, 'max' => 100 ) ),
					array( 'sliderDots', __( 'Show dots', 'elementor-widget' ), 'switch', array( 'bwe/testimonials', 'sliderDots', 0 ) ),
					array( 'sliderArrows', __( 'Show arrows', 'elementor-widget' ), 'switch', array( 'bwe/testimonials', 'sliderArrows', 0 ) ),
					array( 'desktopSlider', __( 'Slider on computers when cards do not fit', 'elementor-widget' ), 'switch', array( 'bwe/testimonials', 'desktopSlider', 0 ) ),
					array( 'desktopSlides', __( 'Cards in view on computers', 'elementor-widget' ), 'number', array( 'bwe/testimonials', 'desktopSlides', 0 ), array( 'condition' => array( 'desktopSlider' => 'yes' ), 'min' => 2, 'max' => 4 ) ),
				) ),
		);
	}

	public function repeaters() {
		return array(
			'videos' => array(
				'label'  => __( 'Testimonials', 'elementor-widget' ),
				'title'  => 'who',
				'child'  => 'bwe/video-card',
				'fields' => array(
					array( 'url', __( 'YouTube video (optional)', 'elementor-widget' ), 'url', array( 'url' ), array( 'description' => __( 'Paste any YouTube link.', 'elementor-widget' ) ) ),
					array( 'who', __( 'Name and business', 'elementor-widget' ), 'area', array( 'who' ), array( 'description' => __( 'Put <strong>…</strong> around the name.', 'elementor-widget' ) ) ),
					array( 'quote', __( 'Their words', 'elementor-widget' ), 'area', array( 'quote' ), array( 'description' => __( 'Shown in the three minimal designs. Use only what the customer really said.', 'elementor-widget' ) ) ),
					array( 'rating', __( 'Star rating', 'elementor-widget' ), 'select', array( 'rating' ), array( 'options' => array( '' => __( 'No stars', 'elementor-widget' ), '5' => '5', '4' => '4', '3' => '3' ), 'description' => __( 'Only choose a rating the customer really gave.', 'elementor-widget' ) ) ),
					array( 'photo', __( 'Photo (optional)', 'elementor-widget' ), 'image', array( 'photo' ) ),
					array( 'source', __( 'Where the review is from', 'elementor-widget' ), 'text', array( 'source' ), array( 'description' => __( 'For example the name of a review site.', 'elementor-widget' ) ) ),
					array( 'source_url', __( 'Link to the review', 'elementor-widget' ), 'url', array( 'source_url' ) ),
				),
			),
		);
	}

	public function animation_items() {
		return '.bwex-vt, .bweew-tm__item';
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Section background and spacing', 'elementor-widget' ), 'section', 'section.bwex-proof', array( 'content' => '.bwex-wrap' ) ),
			array( 'eyebrow', __( 'Small label', 'elementor-widget' ), 'text', '.bwex-eyebrow p' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bwex-h2 h2' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bwex-h2 h2 em' ),
			array( 'intro', __( 'Intro text', 'elementor-widget' ), 'text', '.bwex-intro p' ),
			array( 'grid', __( 'Video layout (gaps)', 'elementor-widget' ), 'grid', '.bwex-quotes', array( 'columns' => false ) ),
			array( 'video', __( 'Video picture', 'elementor-widget' ), 'image', '.bwex-vt figure.bwex-vt__video' ),
			array( 'who', __( 'Name line', 'elementor-widget' ), 'text', '.bwex-vt .bwex-vt__who' ),
			array( 'who_link', __( 'Name line: link', 'elementor-widget' ), 'text', '.bwex-vt .bwex-vt__who a', array( 'hover' => true ) ),
			array( 'arrows', __( 'Slider arrows', 'elementor-widget' ), 'button', '.bwe-ms__nav button.bwe-ms__arrow' ),
			array( 'more', __( 'Review links line', 'elementor-widget' ), 'text', '.bwex-more' ),
			array( 'more_link', __( 'Review links line: link', 'elementor-widget' ), 'text', '.bwex-more a', array( 'hover' => true ) ),
			array( 'tm_bg', __( 'Background (minimal designs)', 'elementor-widget' ), 'section', '.bweew-tm', array( 'content' => '.bweew-tm__wrap' ) ),
			array( 'tm_label', __( 'Small label (minimal designs)', 'elementor-widget' ), 'text', '.bweew-tm .bweew-tm__eyebrow' ),
			array( 'tm_title', __( 'Heading (minimal designs)', 'elementor-widget' ), 'text', '.bweew-tm .bweew-tm__title' ),
			array( 'tm_intro', __( 'Intro text (minimal designs)', 'elementor-widget' ), 'text', '.bweew-tm .bweew-tm__intro' ),
			array( 'tm_card', __( 'Customer card (minimal designs)', 'elementor-widget' ), 'box', '.bweew-tm .bweew-tm__item' ),
			array( 'tm_quote', __( 'Their words', 'elementor-widget' ), 'text', '.bweew-tm .bweew-tm__quote p' ),
			array( 'tm_stars', __( 'Stars', 'elementor-widget' ), 'text', '.bweew-tm .bweew-tm__stars' ),
			array( 'tm_person', __( 'Name and business (minimal designs)', 'elementor-widget' ), 'text', '.bweew-tm .bweew-tm__who, .bweew-tm .bweew-tm__who strong' ),
			array( 'tm_play', __( 'Play button (minimal designs)', 'elementor-widget' ), 'icon', '.bweew-tm .bweew-tm__icon' ),
		);
	}

	public function get_style_depends() {
		$styles = array( 'bweew-testimonials' );

		// The site's play button styles, for videos in any design.
		if ( wp_style_is( 'bwe-vt', 'registered' ) ) {
			$styles[] = 'bwe-vt';
		}

		return $styles;
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_design', array( 'label' => esc_html__( 'Design', 'elementor-widget' ) ) );
		$this->add_control(
			'design',
			array(
				'label'       => esc_html__( 'Choose a design', 'elementor-widget' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'video',
				'label_block' => true,
				'options'     => array(
					'video'   => esc_html__( '1. Video testimonials (original)', 'elementor-widget' ),
					'list'    => esc_html__( '2. Minimal name list', 'elementor-widget' ),
					'gallery' => esc_html__( '3. Minimal quiet gallery', 'elementor-widget' ),
					'focus'   => esc_html__( '4. Minimal centered focus', 'elementor-widget' ),
				),
				'description' => esc_html__( 'Your testimonials stay when you switch design. The video design shows the video and name only.', 'elementor-widget' ),
			)
		);
		$this->end_controls_section();

		parent::register_controls();

		// Slider settings only do something in the video design.
		$this->update_control( 'section_slider', array( 'condition' => array( 'design' => 'video' ) ) );
		foreach ( $this->content()['slider'][1] as $field ) {
			$condition = isset( $field[4]['condition'] ) ? $field[4]['condition'] : array();
			$this->update_control( $field[0], array( 'condition' => $condition + array( 'design' => 'video' ) ) );
		}
	}

	/**
	 * The design to print. Designs that were removed show as the closest current one.
	 */
	private function design_of( array $settings ) {
		$design  = isset( $settings['design'] ) ? $settings['design'] : 'video';
		$removed = array(
			'cards'     => 'gallery',
			'reels'     => 'gallery',
			'spotlight' => 'focus',
			'stage'     => 'focus',
			'stack'     => 'list',
		);
		$design  = isset( $removed[ $design ] ) ? $removed[ $design ] : $design;

		return in_array( $design, array( 'list', 'gallery', 'focus' ), true ) ? $design : 'video';
	}

	/**
	 * The video design is the site's own section; the three minimal designs are printed here.
	 *
	 * @param array $settings Settings.
	 * @return string
	 */
	protected function section_html( array $settings ) {
		$design = $this->design_of( $settings );

		if ( 'video' === $design ) {
			return parent::section_html( $settings );
		}

		$reviews = array_values(
			array_filter(
				(array) $settings['videos'],
				function ( $row ) {
					return $this->has( $row, 'quote' ) || $this->has( $row, 'who' ) || ! empty( $row['url']['url'] );
				}
			)
		);

		wp_enqueue_script( 'bweew-testimonials' );

		$html = '<section id="testimonials" class="bwex-section bweew-tm bweew-tm--' . esc_attr( $design ) . '"><div class="bweew-tm__wrap">' . $this->heading_html( $settings );

		if ( $reviews ) {
			$method = $design . '_html';
			$html  .= $this->$method( $reviews );
		}

		if ( ( ! isset( $settings['showMore'] ) || 'yes' === $settings['showMore'] ) && $this->has( $settings, 'more' ) ) {
			$html .= '<p class="bweew-tm__more">' . wp_kses_post( $settings['more'] ) . '</p>';
		}

		return $this->apply_seo( $html . '</div></section>', $settings );
	}

	/* ---- The three layouts ---- */

	/** Large names on one side; the chosen customer's video and words on the other. */
	private function list_html( array $reviews ) {
		$rows   = '';
		$slides = '';

		foreach ( $reviews as $i => $row ) {
			$id    = 'bweew-list-' . $this->get_id() . '-' . $i;
			$frame = $this->frame_html( $row );
			$name  = $this->customer_name( $row );
			// The business, as plain text: a link cannot sit inside the row's button.
			$about = $this->has( $row, 'who' ) && preg_match( '#<strong>#', $row['who'] )
				? trim( wp_strip_all_tags( preg_replace( '#^\s*<strong>.*?</strong>#s', '', $row['who'] ) ) )
				: '';

			$rows .= sprintf(
				'<li><button type="button" class="bweew-tm__tab bweew-tm__row" data-bweew-slide="%1$d" aria-controls="%2$s" aria-pressed="%3$s"><span class="bweew-tm__row-name">%4$s</span>%5$s</button></li>',
				$i,
				esc_attr( $id ),
				0 === $i ? 'true' : 'false',
				/* translators: %d: review number. */
				esc_html( $name ? $name : sprintf( __( 'Review %d', 'elementor-widget' ), $i + 1 ) ),
				'' !== $about ? '<span class="bweew-tm__row-about">' . esc_html( html_entity_decode( $about, ENT_QUOTES, 'UTF-8' ) ) . '</span>' : ''
			);

			$slides .= '<div class="bweew-tm__item bweew-tm__slide' . ( 0 === $i ? ' is-active' : '' ) . '" id="' . esc_attr( $id ) . '">'
				// The row already shows who it is: say it again only under a quote or a source.
				. $frame . $this->stars_html( $row ) . $this->quote_html( $row ) . ( $this->has( $row, 'quote' ) || $this->has( $row, 'source' ) || ! empty( $row['source_url']['url'] ) ? $this->person_html( $row ) : '' ) . '</div>';
		}

		return '<div class="bweew-tm__stage bweew-tm__index"><ul class="bweew-tm__rows">' . $rows . '</ul><div class="bweew-tm__slides">' . $slides . '</div></div>';
	}

	/** Frameless videos with the words underneath. */
	private function gallery_html( array $reviews ) {
		$html = '<ul class="bweew-tm__gallery">';

		foreach ( $reviews as $row ) {
			$frame = $this->frame_html( $row );
			$html .= '<li class="bweew-tm__item bweew-tm__shot' . ( $frame ? '' : ' bweew-tm__shot--words' ) . '">' . $frame
				. '<div class="bweew-tm__caption">' . $this->stars_html( $row ) . $this->quote_html( $row ) . $this->person_html( $row ) . '</div></li>';
		}

		return $html . '</ul>';
	}

	/** One customer in the middle; the names underneath switch. */
	private function focus_html( array $reviews ) {
		$id     = 'bweew-focus-' . $this->get_id();
		$slides = '';
		$tabs   = '';

		foreach ( $reviews as $i => $row ) {
			$frame   = $this->frame_html( $row );
			$slides .= '<div class="bweew-tm__item bweew-tm__slide' . ( 0 === $i ? ' is-active' : '' ) . '" id="' . esc_attr( $id . '-' . $i ) . '">'
				. $frame . '<div class="bweew-tm__body">' . $this->story_html( $row ) . '</div></div>';

			$name  = $this->customer_name( $row );
			$tabs .= sprintf(
				'<button type="button" class="bweew-tm__tab" data-bweew-slide="%1$d" aria-controls="%2$s-%1$d" aria-pressed="%3$s">%4$s</button>',
				$i,
				esc_attr( $id ),
				0 === $i ? 'true' : 'false',
				/* translators: %d: review number. */
				esc_html( $name ? $name : sprintf( __( 'Review %d', 'elementor-widget' ), $i + 1 ) )
			);
		}

		return '<div class="bweew-tm__stage bweew-tm__focus"><div class="bweew-tm__slides">' . $slides . '</div>'
			. ( count( $reviews ) > 1 ? '<div class="bweew-tm__tabs">' . $tabs . '</div>' : '' ) . '</div>';
	}

	/* ---- Parts ---- */

	/**
	 * Stars, words and person for the large layouts. With no written words yet, the
	 * customer's name becomes the big line, so the card never looks half empty.
	 */
	private function story_html( array $row ) {
		if ( $this->has( $row, 'quote' ) ) {
			$length = function_exists( 'mb_strlen' ) ? mb_strlen( wp_strip_all_tags( $row['quote'] ) ) : strlen( wp_strip_all_tags( $row['quote'] ) );
			$quote  = $this->quote_html( $row );

			if ( $length > 220 ) {
				$quote = str_replace( 'class="bweew-tm__quote"', 'class="bweew-tm__quote bweew-tm__quote--long"', $quote );
			}

			return $this->stars_html( $row ) . $quote . $this->person_html( $row );
		}

		$name = $this->customer_name( $row );
		$rest = trim( preg_replace( '#^\s*<strong>.*?</strong>#s', '', (string) ( isset( $row['who'] ) ? $row['who'] : '' ) ) );

		if ( '' === $name || ! preg_match( '#<strong>#', (string) $row['who'] ) ) {
			return $this->stars_html( $row ) . $this->person_html( $row );
		}

		$rest = preg_replace( '#\s*·\s*#u', '<br>', $rest, 1 );

		return $this->stars_html( $row ) . '<p class="bweew-tm__name">' . esc_html( $name ) . '</p>'
			. $this->person_html( array_merge( $row, array( 'who' => $rest ) ) );
	}

	private function has( array $row, $key ) {
		return isset( $row[ $key ] ) && '' !== trim( (string) $row[ $key ] );
	}

	/** The heading, with the same words and *highlight* shortcut as the rest of the site. */
	private function heading_html( array $s ) {
		$shown = function ( $switch ) use ( $s ) {
			return ! isset( $s[ $switch ] ) || 'yes' === $s[ $switch ];
		};
		$tag   = ! empty( $s['headingTag'] ) && in_array( $s['headingTag'], array( 'h1', 'h2', 'h3', 'div' ), true ) ? $s['headingTag'] : 'h2';
		$title = preg_replace( '/(?<![\w*])\*(?=\S)([^*<>]+?)(?<=\S)\*(?![\w*])/u', '<em>$1</em>', (string) $s['title'] );

		$html = '<header class="bweew-tm__head' . ( $shown( 'split' ) ? ' bweew-tm__head--split' : '' ) . '"><div>';

		if ( $shown( 'showEyebrow' ) && $this->has( $s, 'eyebrow' ) ) {
			$html .= '<p class="bweew-tm__eyebrow">' . wp_kses_post( $s['eyebrow'] ) . '</p>';
		}

		$html .= '<' . $tag . ' class="bweew-tm__title">' . wp_kses_post( $title ) . '</' . $tag . '></div>';

		if ( $shown( 'showIntro' ) && $this->has( $s, 'intro' ) ) {
			$html .= '<p class="bweew-tm__intro">' . wp_kses_post( $s['intro'] ) . '</p>';
		}

		return $html . '</header>';
	}

	private function youtube_id( array $row ) {
		return ! empty( $row['url']['url'] ) && function_exists( 'bwe_vt_youtube_id' ) ? (string) bwe_vt_youtube_id( $row['url']['url'] ) : '';
	}

	private function customer_name( array $row ) {
		if ( ! $this->has( $row, 'who' ) ) {
			return '';
		}

		return trim( wp_strip_all_tags( preg_match( '#<strong>(.*?)</strong>#s', $row['who'], $m ) ? $m[1] : $row['who'] ) );
	}

	/**
	 * An upright picture: the video (plays in place; YouTube loads only after a click),
	 * else the photo, else nothing.
	 */
	private function frame_html( array $row ) {
		$name = $this->customer_name( $row );
		$id   = $this->youtube_id( $row );

		if ( $id ) {
			/* translators: %s: customer name. */
			$label = $name ? sprintf( __( 'Play video testimonial from %s', 'elementor-widget' ), $name ) : __( 'Play video testimonial', 'elementor-widget' );

			return sprintf(
				'<div class="bweew-tm__frame"><button type="button" class="bweew-tm__play" data-bweew-video="%1$s" aria-label="%2$s"><img src="https://i.ytimg.com/vi/%1$s/oardefault.jpg" data-fb="https://i.ytimg.com/vi/%1$s/oar2.jpg https://i.ytimg.com/vi/%1$s/hqdefault.jpg" onload="if(this.naturalWidth&lt;=120)this.onerror()" onerror="var f=this.dataset.fb.split(/ /),u=f.shift();this.dataset.fb=f.join(String.fromCharCode(32));if(u){this.src=u}else{this.onload=this.onerror=null}" alt="" width="1080" height="1920" loading="lazy" decoding="async"><span class="bweew-tm__icon" aria-hidden="true"></span></button></div>',
				esc_attr( $id ),
				esc_attr( $label )
			);
		}

		if ( empty( $row['photo']['url'] ) ) {
			return '';
		}

		$image = ! empty( $row['photo']['id'] ) && wp_attachment_is_image( $row['photo']['id'] )
			? wp_get_attachment_image(
				$row['photo']['id'],
				'large',
				false,
				array(
					'alt'     => $name,
					'loading' => 'lazy',
				)
			)
			: sprintf( '<img src="%1$s" alt="%2$s" width="720" height="1280" loading="lazy">', esc_url( $row['photo']['url'] ), esc_attr( $name ) );

		return '<div class="bweew-tm__frame">' . $image . '</div>';
	}

	private function stars_html( array $row ) {
		$rating = isset( $row['rating'] ) ? (int) $row['rating'] : 0;

		if ( $rating < 1 || $rating > 5 ) {
			return '';
		}

		/* translators: %d: number of stars. */
		return '<p class="bweew-tm__stars" role="img" aria-label="' . esc_attr( sprintf( __( 'Rated %d out of 5', 'elementor-widget' ), $rating ) ) . '">' . str_repeat( '★', $rating ) . ( $rating < 5 ? '<span>' . str_repeat( '★', 5 - $rating ) . '</span>' : '' ) . '</p>';
	}

	private function quote_html( array $row ) {
		return $this->has( $row, 'quote' ) ? '<blockquote class="bweew-tm__quote">' . wp_kses_post( wpautop( trim( $row['quote'] ) ) ) . '</blockquote>' : '';
	}

	private function person_html( array $row ) {
		$photo = '';

		// A small round photo, when the large picture is the video.
		if ( ! empty( $row['photo']['url'] ) && $this->youtube_id( $row ) ) {
			$photo = sprintf(
				'<img class="bweew-tm__photo" src="%1$s" alt="%2$s" width="52" height="52" loading="lazy">',
				esc_url( ! empty( $row['photo']['id'] ) && wp_attachment_is_image( $row['photo']['id'] ) ? wp_get_attachment_image_url( $row['photo']['id'], 'thumbnail' ) : $row['photo']['url'] ),
				esc_attr( $this->customer_name( $row ) )
			);
		}

		$source = '';

		if ( $this->has( $row, 'source' ) || ! empty( $row['source_url']['url'] ) ) {
			$text = $this->has( $row, 'source' ) ? esc_html( $row['source'] ) : esc_html__( 'Read the review', 'elementor-widget' );

			if ( ! empty( $row['source_url']['url'] ) ) {
				// "nofollow" is added by apply_seo() for every ticked link.
				$text = '<a href="' . esc_url( $row['source_url']['url'] ) . '" target="_blank" rel="noopener">' . $text . '</a>';
			}

			$source = '<span class="bweew-tm__source">' . $text . '</span>';
		}

		$who = $this->has( $row, 'who' ) ? wp_kses_post( $row['who'] ) : '';

		if ( '' === $photo . $who . $source ) {
			return '';
		}

		return '<div class="bweew-tm__person">' . $photo . '<div class="bweew-tm__who">' . $who . $source . '</div></div>';
	}
}
