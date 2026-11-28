<?php
/**
 * The one BWE hero, with five designs: glow (the home page's), guide, centered,
 * text and picture, offer box.
 *
 * All designs share the same text and buttons, so switching design keeps the content.
 * The glow design is printed by the site's own hero block (home.html holds its starting
 * markup), so it looks and animates exactly like the home page. The others are printed here.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget\Widgets;

use BWE\ElementorWidget\Animation_Controls;
use BWE\ElementorWidget\Home_Content;
use BWE\ElementorWidget\Seo;
use BWE\ElementorWidget\Style_Controls;
use BWE\ElementorWidget\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Hero designs.
 */
class Hero_Designs extends Widget_Base {

	use Style_Controls;
	use Animation_Controls;
	use Seo;

	const FONT = 'bweew-hero-designs-font';

	protected function slug() {
		return 'hero-designs';
	}

	public function get_title() {
		return esc_html__( 'BWE Hero', 'elementor-widget' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	public function get_categories() {
		return array( \BWE\ElementorWidget\Plugin::CATEGORY_PAGES );
	}

	public function get_keywords() {
		return array( 'bwe', 'hero', 'banner', 'header', 'guide', 'offer' );
	}

	public function get_style_depends() {
		if ( ! wp_style_is( self::FONT, 'registered' ) ) {
			// Inter for Latin letters, Noto Sans Bengali for Bangla.
			wp_register_style( self::FONT, 'https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Noto+Sans+Bengali:wght@400;600;700;800&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts URL.
		}

		return array_merge( array( self::FONT ), parent::get_style_depends() );
	}

	/** Repeating parts the animation can bring in one by one. */
	public function animation_items() {
		return '.bweew-hd__part';
	}

	protected function register_controls() {
		$this->design_controls();
		$this->text_controls();
		$this->button_controls();
		$this->side_controls();
		$this->proof_controls();
		$this->extra_link_controls();
		$this->register_animation_controls();
		$this->register_glow_animation_controls();
		$this->register_style_controls();
	}

	private function open_panel( $id, $label, array $condition = array() ) {
		$args = array( 'label' => $label );

		if ( $condition ) {
			$args['condition'] = $condition;
		}

		$this->start_controls_section( $id, $args );
	}

	private function field( $id, $label, $type, $default, array $more = array() ) {
		$this->add_control(
			$id,
			array_merge(
				array(
					'label'       => $label,
					'type'        => $type,
					'default'     => $default,
					'label_block' => Controls_Manager::SWITCHER !== $type,
				),
				$more
			)
		);
	}

	private function design_controls() {
		$this->open_panel( 'section_design', esc_html__( 'Design', 'elementor-widget' ) );

		$this->field(
			'design',
			esc_html__( 'Choose a design', 'elementor-widget' ),
			Controls_Manager::SELECT,
			'guide',
			array(
				'options'     => array(
					'home'     => esc_html__( '1. Glow: home page style, animated', 'elementor-widget' ),
					'guide'    => esc_html__( '2. Guide: left text, dark grid', 'elementor-widget' ),
					'centered' => esc_html__( '3. Centered, dark grid', 'elementor-widget' ),
					'split'    => esc_html__( '4. Text and picture', 'elementor-widget' ),
					'offer'    => esc_html__( '5. Light with offer box', 'elementor-widget' ),
				),
				'description' => esc_html__( 'Your text stays when you switch design. Use this widget once, at the top of a page.', 'elementor-widget' ),
			)
		);
		$this->field( 'grid_lines', esc_html__( 'Background grid lines', 'elementor-widget' ), Controls_Manager::SWITCHER, 'yes', array( 'condition' => array( 'design!' => 'home' ) ) );
		$this->field(
			'float_header',
			esc_html__( 'Menu floats over a dark design', 'elementor-widget' ),
			Controls_Manager::SWITCHER,
			'yes',
			array(
				'condition'   => array( 'design!' => 'offer' ),
				'description' => esc_html__( 'Works when this is the first widget on the page. Seen on the live page after saving.', 'elementor-widget' ),
			)
		);

		$this->end_controls_section();
	}

	private function text_controls() {
		$this->open_panel( 'section_text', esc_html__( 'Heading and text', 'elementor-widget' ) );

		$this->field( 'show_crumbs', esc_html__( 'Show the "Home / Page" path', 'elementor-widget' ), Controls_Manager::SWITCHER, 'yes', array( 'condition' => array( 'design!' => 'home' ) ) );
		$this->field( 'crumb_home', esc_html__( 'Word for Home', 'elementor-widget' ), Controls_Manager::TEXT, __( 'Home', 'elementor-widget' ), array( 'condition' => array( 'show_crumbs' => 'yes', 'design!' => 'home' ) ) );
		$this->field(
			'crumb_page',
			esc_html__( 'Name of this page in the path', 'elementor-widget' ),
			Controls_Manager::TEXT,
			'',
			array(
				'condition'   => array(
					'show_crumbs' => 'yes',
					'design!'     => 'home',
				),
				'placeholder' => esc_html__( 'Empty = the page title', 'elementor-widget' ),
			)
		);
		$this->field( 'eyebrow', esc_html__( 'Small line above the heading', 'elementor-widget' ), Controls_Manager::TEXT, __( 'Step by step guide', 'elementor-widget' ), array( 'separator' => 'before' ) );
		$this->field( 'title', esc_html__( 'Heading', 'elementor-widget' ), Controls_Manager::TEXTAREA, __( 'How to buy the right hosting for your website', 'elementor-widget' ), array( 'description' => esc_html__( 'Put *stars* around words to highlight them.', 'elementor-widget' ) ) );
		$this->field(
			'title_tag',
			esc_html__( 'Heading level (for SEO)', 'elementor-widget' ),
			Controls_Manager::SELECT,
			'h1',
			array(
				'options'     => array(
					'h1'  => 'H1',
					'h2'  => 'H2',
					'div' => esc_html__( 'Plain text (no heading)', 'elementor-widget' ),
				),
				'description' => esc_html__( 'Use one H1 per page.', 'elementor-widget' ),
			)
		);
		$this->field( 'lead', esc_html__( 'Text under the heading', 'elementor-widget' ), Controls_Manager::TEXTAREA, __( 'Which plan to choose, how to pay and how to set up your website, explained in simple steps.', 'elementor-widget' ), array( 'rows' => 5 ) );

		$this->end_controls_section();
	}

	private function button_controls() {
		$this->open_panel( 'section_buttons', esc_html__( 'Buttons', 'elementor-widget' ) );
		$this->add_control(
			'buttons_note',
			array(
				'type'      => Controls_Manager::RAW_HTML,
				'raw'       => esc_html__( 'The Glow design shows the first two buttons: the first filled, the second plain.', 'elementor-widget' ),
				'condition' => array( 'design' => 'home' ),
			)
		);

		$button = new Repeater();
		$button->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Button text', 'elementor-widget' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			)
		);
		$button->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link', 'elementor-widget' ),
				'type'        => Controls_Manager::URL,
				'label_block' => true,
				'description' => esc_html__( 'Open the gear icon for "new window" and "nofollow". Use nofollow for paid or partner links.', 'elementor-widget' ),
			)
		);
		$button->add_control(
			'kind',
			array(
				'label'   => esc_html__( 'Look', 'elementor-widget' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'filled',
				'options' => array(
					'filled'  => esc_html__( 'Filled', 'elementor-widget' ),
					'outline' => esc_html__( 'Outline', 'elementor-widget' ),
				),
			)
		);

		$this->add_control(
			'buttons',
			array(
				'type'          => Controls_Manager::REPEATER,
				'fields'        => $button->get_controls(),
				'title_field'   => '{{{ text }}}',
				'prevent_empty' => false,
				'show_label'    => false,
				'default'       => array(
					array(
						'_id'  => 'bwehd01',
						'text' => __( 'Get started', 'elementor-widget' ),
						'link' => array( 'url' => home_url( '/contact/' ) ),
						'kind' => 'filled',
					),
					array(
						'_id'  => 'bwehd02',
						'text' => __( 'Ask a question', 'elementor-widget' ),
						'link' => array( 'url' => home_url( '/contact/' ) ),
						'kind' => 'outline',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	private function side_controls() {
		$this->open_panel( 'section_picture', esc_html__( 'Picture', 'elementor-widget' ), array( 'design' => 'split' ) );
		$this->field( 'image', esc_html__( 'Picture', 'elementor-widget' ), Controls_Manager::MEDIA, array( 'url' => \Elementor\Utils::get_placeholder_image_src() ) );
		$this->field( 'image_alt', esc_html__( 'Picture description (for SEO)', 'elementor-widget' ), Controls_Manager::TEXT, '', array( 'placeholder' => esc_html__( 'Empty = description from the media library', 'elementor-widget' ) ) );
		$this->end_controls_section();

		$this->open_panel( 'section_offer', esc_html__( 'Offer box', 'elementor-widget' ), array( 'design' => 'offer' ) );
		$this->field( 'offer_title', esc_html__( 'Offer name', 'elementor-widget' ), Controls_Manager::TEXT, __( 'Starter setup', 'elementor-widget' ) );
		$this->field( 'offer_price', esc_html__( 'Price', 'elementor-widget' ), Controls_Manager::TEXT, __( 'Ask for a quote', 'elementor-widget' ) );
		$this->field( 'offer_note', esc_html__( 'Line under the price', 'elementor-widget' ), Controls_Manager::TEXT, __( 'You get the price in writing before work starts.', 'elementor-widget' ) );
		$this->field( 'offer_list', esc_html__( 'What is included (one per line)', 'elementor-widget' ), Controls_Manager::TEXTAREA, __( "Help choosing a plan\nWordPress setup\nSecurity and backup basics\nA short walkthrough", 'elementor-widget' ), array( 'rows' => 6 ) );
		$this->field( 'offer_button', esc_html__( 'Button text', 'elementor-widget' ), Controls_Manager::TEXT, __( 'Choose this offer', 'elementor-widget' ) );
		$this->field( 'offer_link', esc_html__( 'Button link', 'elementor-widget' ), Controls_Manager::URL, array( 'url' => home_url( '/contact/' ) ) );
		$this->end_controls_section();
	}

	private function proof_controls() {
		$this->open_panel( 'section_proof', esc_html__( 'Trust line under the buttons', 'elementor-widget' ) );
		$this->field( 'proof_strong', esc_html__( 'Bold start, such as a rating', 'elementor-widget' ), Controls_Manager::TEXT, '', array( 'description' => esc_html__( 'Only show ratings and numbers you can back up.', 'elementor-widget' ) ) );
		$this->field( 'proof_items', esc_html__( 'Short facts (one per line)', 'elementor-widget' ), Controls_Manager::TEXTAREA, __( "Fixed written quote\nDirect developer contact", 'elementor-widget' ), array( 'rows' => 4 ) );
		$this->end_controls_section();
	}

	private function extra_link_controls() {
		$this->open_panel( 'section_jump', esc_html__( 'Jump links and scroll hint', 'elementor-widget' ) );

		$link = new Repeater();
		$link->add_control(
			'label',
			array(
				'label'       => esc_html__( 'Label', 'elementor-widget' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			)
		);
		$link->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link', 'elementor-widget' ),
				'type'        => Controls_Manager::URL,
				'label_block' => true,
			)
		);
		$this->add_control(
			'jump_links',
			array(
				'label'         => esc_html__( 'Numbered jump links', 'elementor-widget' ),
				'type'          => Controls_Manager::REPEATER,
				'fields'        => $link->get_controls(),
				'title_field'   => '{{{ label }}}',
				'prevent_empty' => false,
				'default'       => array(),
			)
		);

		$glow = array( 'design' => 'home' );
		$on   = array(
			'design'      => 'home',
			'show_scroll' => 'yes',
		);

		$this->field( 'show_scroll', esc_html__( 'Show the scroll-down hint', 'elementor-widget' ), Controls_Manager::SWITCHER, 'yes', array( 'condition' => $glow, 'separator' => 'before' ) );
		$this->field( 'scroll_text', esc_html__( 'Hint text', 'elementor-widget' ), Controls_Manager::TEXT, __( 'Scroll', 'elementor-widget' ), array( 'condition' => $on ) );
		$this->field( 'scroll_link', esc_html__( 'Where it scrolls to', 'elementor-widget' ), Controls_Manager::URL, array( 'url' => '#services' ), array( 'condition' => $on ) );

		$this->end_controls_section();
	}

	/**
	 * The GSAP panel, for the designs this widget prints itself.
	 */
	protected function register_animation_controls() {
		$this->open_panel( 'section_animation', esc_html__( 'Animation (GSAP)', 'elementor-widget' ), array( 'design!' => 'home' ) );
		$this->animation_fields();
		$this->end_controls_section();
	}

	/**
	 * The Glow design has the home page's own entrance animation.
	 */
	private function register_glow_animation_controls() {
		$this->open_panel( 'section_glow_animation', esc_html__( 'Entrance animation', 'elementor-widget' ), array( 'design' => 'home' ) );

		$on = array( 'animate' => 'yes' );

		$this->field( 'animate', esc_html__( 'Entrance animation', 'elementor-widget' ), Controls_Manager::SWITCHER, 'yes' );
		$this->field(
			'hero_words',
			esc_html__( 'How the heading words appear', 'elementor-widget' ),
			Controls_Manager::SELECT,
			'rise',
			array(
				'options'   => array(
					'rise' => esc_html__( 'Rise up', 'elementor-widget' ),
					'fade' => esc_html__( 'Fade in', 'elementor-widget' ),
					'blur' => esc_html__( 'Blur to sharp', 'elementor-widget' ),
					''     => esc_html__( 'No word animation', 'elementor-widget' ),
				),
				'condition' => $on,
			)
		);

		foreach (
			array(
				'hero_speed'   => array( esc_html__( 'Speed (1 = normal, 2 = twice as fast)', 'elementor-widget' ), 1, 0.25, 3, 0.05 ),
				'hero_delay'   => array( esc_html__( 'Wait before starting (seconds)', 'elementor-widget' ), 0, 0, 2, 0.1 ),
				'hero_stagger' => array( esc_html__( 'Gap between words (seconds)', 'elementor-widget' ), 0.055, 0, 0.2, 0.005 ),
			) as $id => list( $label, $default, $min, $max, $step )
		) {
			$this->field( $id, $label, Controls_Manager::NUMBER, $default, compact( 'min', 'max', 'step' ) + array( 'condition' => $on ) );
		}

		foreach (
			array(
				'hero_line'    => esc_html__( 'Draw the underline', 'elementor-widget' ),
				'hero_lead'    => esc_html__( 'Animate the text', 'elementor-widget' ),
				'hero_btns'    => esc_html__( 'Animate the buttons', 'elementor-widget' ),
				'hero_cue'     => esc_html__( 'Animate the scroll hint', 'elementor-widget' ),
				'hero_pointer' => esc_html__( 'Background light follows the mouse', 'elementor-widget' ),
				'hero_fade'    => esc_html__( 'Text drifts away on scroll', 'elementor-widget' ),
			) as $id => $label
		) {
			$this->field( $id, $label, Controls_Manager::SWITCHER, 'yes', array( 'condition' => $on ) );
		}

		$this->end_controls_section();
	}

	/**
	 * Settings that differ from the home page's, for the site's hero script.
	 *
	 * @param array $s Settings.
	 * @return array
	 */
	private function hero_overrides( array $s ) {
		if ( 'yes' !== $s['animate'] ) {
			return array(
				'on'      => false,
				'pointer' => 0,
				'fade'    => false,
				'swell'   => 0,
			);
		}

		$set = array();

		foreach ( array( 'speed' => 1.0, 'delay' => 0.0, 'stagger' => 0.055 ) as $key => $default ) {
			if ( '' !== $s[ "hero_$key" ] && abs( (float) $s[ "hero_$key" ] - $default ) > 0.0001 ) {
				$set[ $key ] = (float) $s[ "hero_$key" ];
			}
		}
		if ( 'rise' !== $s['hero_words'] ) {
			$set['words'] = $s['hero_words'];
		}
		foreach ( array( 'line', 'lead', 'btns', 'cue' ) as $key ) {
			if ( 'yes' !== $s[ "hero_$key" ] ) {
				$set[ $key ] = false;
			}
		}
		if ( 'yes' !== $s['hero_pointer'] ) {
			$set['pointer'] = 0;
		}
		if ( 'yes' !== $s['hero_fade'] ) {
			$set['fade'] = false;
		}

		return $set;
	}

	/**
	 * Saved settings with the defaults Elementor leaves out filled in.
	 *
	 * @param array $settings Saved settings.
	 * @return array
	 */
	private function with_defaults( array $settings ) {
		foreach ( $this->get_controls() as $id => $control ) {
			if ( ! array_key_exists( $id, $settings ) && array_key_exists( 'default', $control ) ) {
				$settings[ $id ] = $control['default'];
			}
		}

		return $settings;
	}

	private function starred( $title ) {
		return preg_replace( '/(?<![\w*])\*(?=\S)([^*<>]+?)(?<=\S)\*(?![\w*])/u', '<em>$1</em>', (string) $title );
	}

	private function buttons_with_text( array $s ) {
		return array_values(
			array_filter(
				(array) $s['buttons'],
				function ( $button ) {
					return ! empty( $button['text'] );
				}
			)
		);
	}

	/**
	 * Wrappers the site's own page layouts would add (none: the page wrapper is enough).
	 *
	 * @return array
	 */
	public function band() {
		return array();
	}

	/**
	 * The Glow design as the site's hero block. Also read by Home_Content, which gives the
	 * page the home page's styles and scripts.
	 *
	 * @param array $settings Settings.
	 * @return array Parsed blocks.
	 */
	public function build_blocks( array $settings ) {
		$s = $this->with_defaults( $settings );

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
		$markup = str_replace( '{{home}}', untrailingslashit( home_url() ), (string) file_get_contents( BWEEW_PATH . 'widgets/hero-designs/home.html' ) );
		$block  = parse_blocks( trim( $markup ) )[0];
		$type   = \WP_Block_Type_Registry::get_instance()->get_registered( 'bwe/hero' );

		// An attribute is written only when it differs, so the home page's content prints its exact markup.
		$set = function ( $attr, $value ) use ( &$block, $type ) {
			$current = array_key_exists( $attr, $block['attrs'] )
				? $block['attrs'][ $attr ]
				: ( isset( $type->attributes[ $attr ]['default'] ) ? $type->attributes[ $attr ]['default'] : '' );

			if ( $current !== $value ) {
				$block['attrs'][ $attr ] = $value;
			}
		};

		$set( 'kicker', trim( (string) $s['eyebrow'] ) );
		$set( 'title', $this->starred( $s['title'] ) );
		$set( 'lead', (string) $s['lead'] );

		$buttons = $this->buttons_with_text( $s );

		foreach ( array( 1, 2 ) as $n ) {
			$button = isset( $buttons[ $n - 1 ] ) ? $buttons[ $n - 1 ] : null;

			$set( "btn{$n}Text", $button ? (string) $button['text'] : '' );

			if ( $button ) {
				$set( "btn{$n}Url", isset( $button['link']['url'] ) ? (string) $button['link']['url'] : '' );
				$set( "btn{$n}NewTab", ! empty( $button['link']['is_external'] ) );
			}
		}
		$set( 'showBtn2', isset( $buttons[1] ) );

		$facts = array_merge( array_filter( array( trim( (string) $s['proof_strong'] ) ), 'strlen' ), $this->lines( $s['proof_items'] ) );
		$set(
			'facts',
			array_map(
				function ( $fact ) {
					return array( 'text' => esc_html( $fact ) );
				},
				$facts
			)
		);

		$jump = array();
		foreach ( (array) $s['jump_links'] as $row ) {
			if ( ! empty( $row['label'] ) ) {
				$jump[] = array(
					'label' => $row['label'],
					'url'   => isset( $row['link']['url'] ) ? $row['link']['url'] : '',
				);
			}
		}
		$set( 'jumpLinks', $jump );

		$set( 'showScroll', 'yes' === $s['show_scroll'] );
		$set( 'scrollText', (string) $s['scroll_text'] );
		$set( 'scrollUrl', isset( $s['scroll_link']['url'] ) ? (string) $s['scroll_link']['url'] : '' );

		if ( in_array( $s['title_tag'], array( 'h2', 'div' ), true ) ) {
			$set( 'headingTag', $s['title_tag'] );
		}
		if ( 'yes' !== $s['animate'] ) {
			$set( 'animate', false );
		}

		return array( $block );
	}

	private function render_glow( array $s ) {
		$overrides = $this->hero_overrides( $s );
		$filter    = function ( $values ) use ( $overrides ) {
			return array_merge( $values, $overrides );
		};

		add_filter( 'bwe_h2x_hero_settings', $filter, 20 );
		$html = render_block( $this->build_blocks( $s )[0] );
		remove_filter( 'bwe_h2x_hero_settings', $filter, 20 );

		$editing = \Elementor\Plugin::$instance->editor->is_edit_mode() || \Elementor\Plugin::$instance->preview->is_preview_mode();

		// Without the script (editor, or animation off) nothing would reveal the pre-hidden parts.
		if ( $editing || isset( $overrides['on'] ) ) {
			$html = str_replace( ' data-bwex-pre="1"', '', $html );
		}

		echo $this->add_nofollow( $html, $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the block renderer.
	}

	/** The Glow design's pictures and filters need a fresh print on every view. */
	protected function is_dynamic_content(): bool {
		return true;
	}

	public function style_parts() {
		return array(
			array( 'box', __( 'Background and spacing', 'elementor-widget' ), 'section', '.bweew-hd, section.bwe-hero', array( 'content' => '.bweew-hd__inner, .bwe-hero__copy' ) ),
			array( 'crumbs', __( 'Page path', 'elementor-widget' ), 'text', '.bweew-hd .bweew-hd__crumbs, .bweew-hd .bweew-hd__crumbs a' ),
			array( 'eyebrow', __( 'Small line above', 'elementor-widget' ), 'text', '.bweew-hd .bweew-hd__eyebrow, .bwe-hero .bwe-kicker' ),
			array( 'heading', __( 'Heading', 'elementor-widget' ), 'text', '.bweew-hd .bweew-hd__title, .bwe-hero .bwe-hero__title' ),
			array( 'highlight', __( 'Highlighted words', 'elementor-widget' ), 'highlight', '.bweew-hd .bweew-hd__title em' ),
			array( 'underline', __( 'Underlined words (Glow design)', 'elementor-widget' ), 'underline', '.bwe-hero .bwe-hero__title em' ),
			array( 'lead', __( 'Text under the heading', 'elementor-widget' ), 'text', '.bweew-hd .bweew-hd__lead, .bwe-hero .bwe-lead' ),
			array( 'filled', __( 'Filled button', 'elementor-widget' ), 'button', '.bweew-hd .bweew-hd__actions a.bweew-hd__btn--filled, .bwe-hero .bwe-btn--primary a' ),
			array( 'outline', __( 'Outline button', 'elementor-widget' ), 'button', '.bweew-hd .bweew-hd__actions a.bweew-hd__btn--outline, .bwe-hero .bwex-hero__btn2 a' ),
			array( 'buttons_gap', __( 'Space between buttons', 'elementor-widget' ), 'grid', '.bweew-hd .bweew-hd__actions, .bwe-hero .bwe-actions', array( 'columns' => false ) ),
			array( 'proof', __( 'Trust line', 'elementor-widget' ), 'text', '.bweew-hd .bweew-hd__proof, .bwe-hero .bwex-hero__meta' ),
			array( 'jump', __( 'Jump links', 'elementor-widget' ), 'text', '.bweew-hd .bweew-hd__jump a, .bwe-hero .bwex-jump a', array( 'hover' => true ) ),
			array( 'cue', __( 'Scroll hint (Glow design)', 'elementor-widget' ), 'text', '.bwe-hero a.bwex-scroll', array( 'hover' => true ) ),
			array( 'picture', __( 'Picture (picture design)', 'elementor-widget' ), 'image', '.bweew-hd .bweew-hd__media img' ),
			array( 'offer_box', __( 'Offer box (offer design)', 'elementor-widget' ), 'box', '.bweew-hd .bweew-hd__offer' ),
			array( 'offer_price_text', __( 'Offer price (offer design)', 'elementor-widget' ), 'text', '.bweew-hd .bweew-hd__price' ),
			array( 'offer_button_style', __( 'Offer button (offer design)', 'elementor-widget' ), 'button', '.bweew-hd .bweew-hd__offer a.bweew-hd__btn' ),
		);
	}

	/**
	 * Settings that hold words, for Translation (same shape as its section widget list).
	 *
	 * @return array
	 */
	public function translatable_settings() {
		$settings = array();

		foreach (
			array(
				'crumb_home'   => 'text',
				'crumb_page'   => 'text',
				'eyebrow'      => 'text',
				'title'        => 'area',
				'lead'         => 'area',
				'image_alt'    => 'text',
				'offer_title'  => 'text',
				'offer_price'  => 'text',
				'offer_note'   => 'text',
				'offer_list'   => 'area',
				'offer_button' => 'text',
				'proof_strong' => 'text',
				'proof_items'  => 'area',
				'scroll_text'  => 'text',
			) as $id => $type
		) {
			$settings[ $id ] = array( $id, $type, null );
		}

		$settings['buttons']    = array( __( 'Buttons', 'elementor-widget' ), 'repeater', array( 'text' => array( __( 'Button text', 'elementor-widget' ), 'text' ) ) );
		$settings['jump_links'] = array( __( 'Numbered jump links', 'elementor-widget' ), 'repeater', array( 'label' => array( __( 'Label', 'elementor-widget' ), 'text' ) ) );

		return $settings;
	}

	/**
	 * Non empty lines of a text area.
	 *
	 * @param string $text Text.
	 * @return string[]
	 */
	private function lines( $text ) {
		return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $text ) ), 'strlen' ) );
	}

	/**
	 * A link that carries the "new window", "nofollow" and custom attribute choices.
	 */
	private function print_link( $key, $link, $text, $classes ) {
		$this->add_render_attribute( $key, 'class', $classes );

		if ( ! empty( $link['url'] ) ) {
			$this->add_link_attributes( $key, $link );
		}

		echo '<a ';
		$this->print_render_attribute_string( $key );
		echo '>' . esc_html( $text ) . '</a>';
	}

	private function print_crumbs( array $s ) {
		if ( 'yes' !== $s['show_crumbs'] ) {
			return;
		}

		$page = '' !== trim( $s['crumb_page'] ) ? $s['crumb_page'] : get_the_title( get_queried_object_id() ? get_queried_object_id() : get_the_ID() );

		printf(
			'<nav class="bweew-hd__crumbs bweew-hd__part" aria-label="%1$s"><a href="%2$s">%3$s</a><span aria-hidden="true"> / </span><span aria-current="page">%4$s</span></nav>',
			esc_attr__( 'Breadcrumb', 'elementor-widget' ),
			esc_url( home_url( '/' ) ),
			esc_html( $s['crumb_home'] ),
			esc_html( wp_strip_all_tags( $page ) )
		);
	}

	private function print_side( array $s, $design ) {
		if ( 'split' === $design && ! empty( $s['image']['url'] ) ) {
			// The hero is on screen first, so its picture loads at once and with priority.
			$attributes = array(
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'sizes'         => '(max-width: 900px) 100vw, 560px',
			);
			if ( '' !== trim( $s['image_alt'] ) ) {
				$attributes['alt'] = $s['image_alt'];
			}

			echo '<div class="bweew-hd__media bweew-hd__part">';
			if ( ! empty( $s['image']['id'] ) && wp_attachment_is_image( $s['image']['id'] ) ) {
				echo wp_get_attachment_image( $s['image']['id'], 'large', false, $attributes );
			} else {
				printf( '<img src="%1$s" alt="%2$s" width="1200" height="900">', esc_url( $s['image']['url'] ), esc_attr( $s['image_alt'] ) );
			}
			echo '</div>';
		}

		if ( 'offer' !== $design ) {
			return;
		}

		echo '<div class="bweew-hd__offer bweew-hd__part">';

		foreach (
			array(
				'offer_title' => 'bweew-hd__offer-name',
				'offer_price' => 'bweew-hd__price',
				'offer_note'  => 'bweew-hd__offer-note',
			) as $id => $class
		) {
			if ( '' !== trim( $s[ $id ] ) ) {
				printf( '<p class="%1$s">%2$s</p>', esc_attr( $class ), esc_html( $s[ $id ] ) );
			}
		}

		$items = $this->lines( $s['offer_list'] );
		if ( $items ) {
			echo '<ul class="bweew-hd__list">';
			foreach ( $items as $item ) {
				echo '<li>' . esc_html( $item ) . '</li>';
			}
			echo '</ul>';
		}

		if ( '' !== trim( $s['offer_button'] ) ) {
			$this->print_link( 'offer', $s['offer_link'], $s['offer_button'], array( 'bweew-hd__btn', 'bweew-hd__btn--filled' ) );
		}

		echo '</div>';
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		if ( 'home' === $s['design'] ) {
			$this->render_glow( $s );
			return;
		}

		$design = in_array( $s['design'], array( 'guide', 'centered', 'split', 'offer' ), true ) ? $s['design'] : 'guide';
		$tag    = in_array( $s['title_tag'], array( 'h1', 'h2', 'div' ), true ) ? $s['title_tag'] : 'h1';
		$title  = $this->starred( $s['title'] );

		$classes = array( 'bweew-hd', 'bweew-hd--' . $design );
		if ( 'yes' === $s['grid_lines'] ) {
			$classes[] = 'bweew-hd--grid';
		}
		// Judged from the settings being printed too: in the editor they may not be saved yet.
		if ( 'offer' !== $design && 'yes' === $s['float_header'] && Home_Content::is_first_widget( $this->get_id() ) && function_exists( 'bwe_hf_is_transparent' ) && bwe_hf_is_transparent() ) {
			$classes[] = 'bweew-hd--under-header';
		}

		$animation = $this->animation_data( $s );
		if ( null !== $animation ) {
			wp_enqueue_script( Home_Content::SCRIPT );
			printf( '<div class="bweew-anim" data-bweew-anim="%s">', esc_attr( wp_json_encode( $animation ) ) );
		}

		echo '<section class="' . esc_attr( implode( ' ', $classes ) ) . '"><div class="bweew-hd__inner"><div class="bweew-hd__text">';

		$this->print_crumbs( $s );

		if ( '' !== trim( $s['eyebrow'] ) ) {
			echo '<p class="bweew-hd__eyebrow bweew-hd__part">' . esc_html( $s['eyebrow'] ) . '</p>';
		}
		if ( '' !== trim( $s['title'] ) ) {
			printf(
				'<%1$s class="bweew-hd__title bweew-hd__part">%2$s</%1$s>',
				tag_escape( $tag ),
				wp_kses_post( $title )
			);
		}
		if ( '' !== trim( $s['lead'] ) ) {
			echo '<p class="bweew-hd__lead bweew-hd__part">' . wp_kses_post( $s['lead'] ) . '</p>';
		}

		$buttons = $this->buttons_with_text( $s );

		if ( $buttons ) {
			echo '<div class="bweew-hd__actions bweew-hd__part">';
			foreach ( $buttons as $i => $button ) {
				$kind = isset( $button['kind'] ) && 'outline' === $button['kind'] ? 'outline' : 'filled';
				$this->print_link( 'button' . $i, isset( $button['link'] ) ? $button['link'] : array(), $button['text'], array( 'bweew-hd__btn', 'bweew-hd__btn--' . $kind ) );
			}
			echo '</div>';
		}

		$facts = $this->lines( $s['proof_items'] );

		if ( '' !== trim( $s['proof_strong'] ) || $facts ) {
			echo '<ul class="bweew-hd__proof bweew-hd__part">';
			if ( '' !== trim( $s['proof_strong'] ) ) {
				echo '<li><strong>' . esc_html( $s['proof_strong'] ) . '</strong></li>';
			}
			foreach ( $facts as $fact ) {
				echo '<li>' . esc_html( $fact ) . '</li>';
			}
			echo '</ul>';
		}

		$jump = array_values(
			array_filter(
				(array) $s['jump_links'],
				function ( $row ) {
					return ! empty( $row['label'] );
				}
			)
		);

		if ( $jump ) {
			echo '<nav class="bweew-hd__jump bweew-hd__part">';
			foreach ( $jump as $i => $row ) {
				$key = 'jump' . $i;
				if ( ! empty( $row['link']['url'] ) ) {
					$this->add_link_attributes( $key, $row['link'] );
				}
				echo '<a ';
				$this->print_render_attribute_string( $key );
				printf( '><span>%1$02d</span> %2$s</a>', (int) $i + 1, esc_html( $row['label'] ) );
			}
			echo '</nav>';
		}

		echo '</div>';
		$this->print_side( $s, $design );
		echo '</div></section>';

		if ( null !== $animation ) {
			echo '</div>';
		}
	}
}
