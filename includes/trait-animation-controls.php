<?php
/**
 * GSAP animation controls for the home section widgets (played by assets/js/home-widgets.js).
 *
 * "Website default" adds nothing, so the section behaves like the home page.
 *
 * @package BWE\ElementorWidget
 */

namespace BWE\ElementorWidget;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the animation panel and turns its settings into data for the script.
 */
trait Animation_Controls {

	/**
	 * Selector for the repeating cards or rows ('' when the section has none).
	 *
	 * @return string
	 */
	public function animation_items() {
		return '';
	}

	protected function register_animation_controls() {
		$this->start_controls_section(
			'section_animation',
			array( 'label' => esc_html__( 'Animation (GSAP)', 'elementor-widget' ) )
		);
		$this->animation_fields();
		$this->end_controls_section();
	}

	/**
	 * The controls inside the panel. The hero replaces these with its own.
	 */
	protected function animation_fields() {
		$custom = array( 'anim_mode' => 'custom' );

		$this->add_control(
			'anim_mode',
			array(
				'label'       => esc_html__( 'Animation', 'elementor-widget' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'options'     => array(
					''       => esc_html__( 'Website default', 'elementor-widget' ),
					'custom' => esc_html__( 'Custom', 'elementor-widget' ),
					'none'   => esc_html__( 'No animation', 'elementor-widget' ),
				),
				'description' => esc_html__( 'The animation replays here each time you change a setting.', 'elementor-widget' ),
			)
		);

		$targets = array(
			'section' => esc_html__( 'The whole section at once', 'elementor-widget' ),
			'parts'   => esc_html__( 'Heading, text and cards in turn', 'elementor-widget' ),
		);
		if ( '' !== $this->animation_items() ) {
			$targets['items'] = esc_html__( 'Only the cards, one by one', 'elementor-widget' );
		}

		$this->anim_select( 'anim_target', esc_html__( 'What moves', 'elementor-widget' ), $targets, 'parts', $custom );
		$this->anim_select(
			'anim_effect',
			esc_html__( 'Effect', 'elementor-widget' ),
			array(
				'fade-up'     => esc_html__( 'Fade up', 'elementor-widget' ),
				'fade-down'   => esc_html__( 'Fade down', 'elementor-widget' ),
				'fade'        => esc_html__( 'Fade in', 'elementor-widget' ),
				'from-left'   => esc_html__( 'Slide in from the left', 'elementor-widget' ),
				'from-right'  => esc_html__( 'Slide in from the right', 'elementor-widget' ),
				'zoom-in'     => esc_html__( 'Zoom in', 'elementor-widget' ),
				'zoom-out'    => esc_html__( 'Zoom out', 'elementor-widget' ),
				'blur'        => esc_html__( 'Blur to sharp', 'elementor-widget' ),
				'flip'        => esc_html__( 'Flip up', 'elementor-widget' ),
				'reveal'      => esc_html__( 'Wipe reveal', 'elementor-widget' ),
			),
			'fade-up',
			$custom
		);

		$this->anim_number( 'anim_duration', esc_html__( 'Speed: seconds each one takes', 'elementor-widget' ), 0.7, 0.1, 4, 0.1, $custom );
		$this->anim_number( 'anim_delay', esc_html__( 'Wait before starting (seconds)', 'elementor-widget' ), 0, 0, 5, 0.1, $custom );
		$this->anim_number(
			'anim_stagger',
			esc_html__( 'Gap between items (seconds)', 'elementor-widget' ),
			0.12,
			0,
			1,
			0.02,
			array(
				'anim_mode'    => 'custom',
				'anim_target!' => 'section',
			)
		);
		$this->anim_number( 'anim_distance', esc_html__( 'Movement distance (pixels)', 'elementor-widget' ), 40, 0, 300, 5, $custom );

		$this->anim_select(
			'anim_ease',
			esc_html__( 'Motion feel', 'elementor-widget' ),
			array(
				'power2.out'    => esc_html__( 'Smooth', 'elementor-widget' ),
				'power4.out'    => esc_html__( 'Fast start, soft stop', 'elementor-widget' ),
				'back.out(1.7)' => esc_html__( 'Small overshoot', 'elementor-widget' ),
				'elastic.out(1, 0.5)' => esc_html__( 'Springy', 'elementor-widget' ),
				'bounce.out'    => esc_html__( 'Bounce', 'elementor-widget' ),
				'none'          => esc_html__( 'Even speed', 'elementor-widget' ),
			),
			'power2.out',
			$custom
		);
		$this->anim_select(
			'anim_start',
			esc_html__( 'Start when the section is', 'elementor-widget' ),
			array(
				'top 95%' => esc_html__( 'Just entering the screen', 'elementor-widget' ),
				'top 80%' => esc_html__( 'A little way in', 'elementor-widget' ),
				'top 60%' => esc_html__( 'Near the middle of the screen', 'elementor-widget' ),
			),
			'top 80%',
			$custom
		);

		$this->anim_switch( 'anim_scrub', esc_html__( 'Move with the scroll bar', 'elementor-widget' ), '', $custom );
		$this->anim_switch(
			'anim_replay',
			esc_html__( 'Play again when scrolled back', 'elementor-widget' ),
			'',
			array(
				'anim_mode'   => 'custom',
				'anim_scrub!' => 'yes',
			)
		);
		$this->anim_switch( 'anim_mobile', esc_html__( 'Animate on phones too', 'elementor-widget' ), 'yes', $custom );

		$this->anim_switch( 'anim_marker', esc_html__( 'Animate the highlighted words', 'elementor-widget' ), 'yes', array( 'anim_mode!' => 'none' ) );
	}

	private function anim_select( $id, $label, array $options, $default, array $condition ) {
		$this->add_control(
			$id,
			array(
				'label'       => $label,
				'type'        => Controls_Manager::SELECT,
				'options'     => $options,
				'default'     => $default,
				'label_block' => true,
				'condition'   => $condition,
			)
		);
	}

	private function anim_number( $id, $label, $default, $min, $max, $step, array $condition ) {
		$this->add_control(
			$id,
			array(
				'label'       => $label,
				'type'        => Controls_Manager::NUMBER,
				'default'     => $default,
				'min'         => $min,
				'max'         => $max,
				'step'        => $step,
				'label_block' => true,
				'condition'   => $condition,
			)
		);
	}

	private function anim_switch( $id, $label, $default, array $condition ) {
		$this->add_control(
			$id,
			array(
				'label'     => $label,
				'type'      => Controls_Manager::SWITCHER,
				'default'   => $default,
				'condition' => $condition,
			)
		);
	}

	/**
	 * Data the script needs, or null when the section should behave like the home page.
	 *
	 * @param array $s Widget settings.
	 * @return array|null
	 */
	protected function animation_data( array $s ) {
		$mode = isset( $s['anim_mode'] ) ? $s['anim_mode'] : '';

		if ( 'none' === $mode ) {
			return array( 'mode' => 'none' );
		}

		$marker = ! isset( $s['anim_marker'] ) || 'yes' === $s['anim_marker'];

		if ( 'custom' !== $mode ) {
			return $marker ? null : array(
				'mode'   => 'default',
				'marker' => false,
			);
		}

		$number = function ( $key, $fallback ) use ( $s ) {
			return isset( $s[ $key ] ) && '' !== $s[ $key ] ? (float) $s[ $key ] : $fallback;
		};

		return array(
			'mode'     => 'custom',
			'target'   => $s['anim_target'],
			'items'    => $this->animation_items(),
			'effect'   => $s['anim_effect'],
			'duration' => $number( 'anim_duration', 0.7 ),
			'delay'    => $number( 'anim_delay', 0 ),
			'stagger'  => $number( 'anim_stagger', 0.12 ),
			'distance' => $number( 'anim_distance', 40 ),
			'ease'     => $s['anim_ease'],
			'start'    => $s['anim_start'],
			'scrub'    => 'yes' === $s['anim_scrub'],
			'replay'   => 'yes' === $s['anim_replay'],
			'mobile'   => 'yes' === $s['anim_mobile'],
			'marker'   => $marker,
		);
	}
}
