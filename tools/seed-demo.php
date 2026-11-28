<?php
/**
 * Playground only: creates a page that shows every widget with its defaults.
 *
 * @package BWE\ElementorWidget
 */

defined( 'ABSPATH' ) || exit;

$bweew_widgets = array();

foreach ( glob( dirname( __DIR__ ) . '/widgets/*/widget.php' ) as $bweew_file ) {
	$bweew_slug      = basename( dirname( $bweew_file ) );
	$bweew_widgets[] = array(
		'id'         => substr( md5( $bweew_slug ), 0, 7 ),
		'elType'     => 'widget',
		'widgetType' => 'bweew-' . $bweew_slug,
		'settings'   => new stdClass(),
		'elements'   => array(),
	);
}

$bweew_data = array();

// One full width container per widget, without padding or gaps.
foreach ( $bweew_widgets as $bweew_index => $bweew_widget ) {
	$bweew_data[] = array(
		'id'       => 'bweew0' . $bweew_index,
		'elType'   => 'container',
		'settings' => array(
			'content_width' => 'full',
			'padding'       => array(
				'unit'     => 'px',
				'top'      => '0',
				'right'    => '0',
				'bottom'   => '0',
				'left'     => '0',
				'isLinked' => true,
			),
		),
		'elements' => array( $bweew_widget ),
	);
}

$bweew_page = wp_insert_post(
	array(
		'post_type'   => 'page',
		'post_status' => 'publish',
		'post_title'  => 'Widget demo',
		'post_name'   => 'bweew-demo',
	)
);

update_post_meta( $bweew_page, '_wp_page_template', 'elementor_canvas' );
update_post_meta( $bweew_page, '_elementor_edit_mode', 'builder' );
update_post_meta( $bweew_page, '_elementor_template_type', 'wp-page' );
update_post_meta( $bweew_page, '_elementor_version', ELEMENTOR_VERSION );
update_post_meta( $bweew_page, '_elementor_data', wp_slash( wp_json_encode( $bweew_data ) ) );
update_option( 'elementor_onboarded', true );
delete_transient( 'elementor_activation_redirect' );
