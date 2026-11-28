<?php
/**
 * Makes an Elementor "v2" copy of every content page.
 *
 * Each top level section of a source page is saved as presets/<page>-<n>.html and becomes one
 * widget on "<Title> v2". Every section's output is compared with the original's.
 *
 * Run:  php tools/build-v2-pages.php            (compare only, writes the saved sections)
 *       php tools/build-v2-pages.php --create   (also create or update the v2 pages)
 *       add --only=830,839 to limit the pages
 *
 * Running --create again replaces the v2 pages' Elementor content with fresh copies.
 *
 * @package BWE\ElementorWidget
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$_SERVER['HTTP_HOST']   = 'bestwebexpert.local';
$_SERVER['REQUEST_URI'] = '/';
require dirname( __DIR__, 4 ) . '/wp-load.php';

$create = in_array( '--create', $argv, true );
$only   = array();
foreach ( $argv as $arg ) {
	if ( 0 === strpos( $arg, '--only=' ) ) {
		$only = array_map( 'intval', explode( ',', substr( $arg, 7 ) ) );
	}
}

$admins = get_users( array( 'role' => 'administrator' ) );
foreach ( $admins as $admin ) {
	if ( user_can( $admin, 'unfiltered_html' ) ) {
		wp_set_current_user( $admin->ID );
		break;
	}
}

// Shop, cart, checkout, account and the blog page work only as themselves. Home (and the older test copy 2419)
// is built only when asked for by id.
$skip = array_filter(
	array(
		(int) get_option( 'woocommerce_shop_page_id' ),
		(int) get_option( 'woocommerce_cart_page_id' ),
		(int) get_option( 'woocommerce_checkout_page_id' ),
		(int) get_option( 'woocommerce_myaccount_page_id' ),
		(int) get_option( 'page_for_posts' ),
		(int) get_option( 'page_on_front' ),
		2419,
	)
);

$map = array(
	'bwe/hero'          => array( 'page-hero', '' ),
	'bwe/why-us'        => array( 'home-services', 'features' ),
	'bwe/services'      => array( 'home-services', 'services' ),
	'bwe/process'       => array( 'home-process', 'row' ),
	'bwe/guide'         => array( 'home-process', 'checklist' ),
	'bwe/pricing'       => array( 'home-pricing', '' ),
	'bwe/faq'           => array( 'home-faq', '' ),
	'bwe/cta'           => array( 'home-cta', '' ),
	'bwe/price-section' => array( 'section-price-list', '' ),
	'bwe/testimonials'  => array( 'home-testimonials', 'video' ),
	'bwe/work'          => array( 'section-portfolio', '' ),
	'bwe/contact-form'  => array( 'section-contact', '' ),
	'bwe/about'         => array( 'section-founder', '' ),
	'bwe/products'      => array( 'home-products', '' ),
	'bwe/section'       => array( 'page-section', '' ),
	'core/group'        => array( 'page-section', '' ),
);

$pages = get_posts(
	array(
		'post_type'   => 'page',
		'post_status' => 'publish',
		'numberposts' => -1,
		'orderby'     => 'ID',
		'order'       => 'ASC',
	)
);

$home       = untrailingslashit( home_url() );
$presets    = BWEEW_PATH . 'presets/';
$index_file = $presets . 'index.json';
$index      = is_file( $index_file ) ? (array) json_decode( (string) file_get_contents( $index_file ), true ) : array();
$manager    = \Elementor\Plugin::$instance->widgets_manager;
$built      = array();
$totals     = array(
	'pages'    => 0,
	'sections' => 0,
	'same'     => 0,
	'differ'   => 0,
);

wp_mkdir_p( $presets );

/** Output with the additions the widgets make on purpose (and per-print ids) taken out. */
function bweew_v2_plain( $html ) {
	$html = preg_replace( '/\s(srcset|sizes|width|height|loading|decoding|fetchpriority)="[^"]*"/', '', $html );
	$html = preg_replace( '/bwex-faq-[a-z0-9]+/', 'bwex-faq', $html );
	$html = preg_replace( '/(wp-container-[a-z-]*?)(is-layout-)?\d+/', '$1', $html );
	$html = preg_replace( '/\sdata-bwe-layout=""/', '', $html );
	return trim( preg_replace( array( '/\s+/', '/> </' ), array( ' ', '><' ), $html ) );
}

foreach ( $pages as $page ) {
	$wanted = (int) get_option( 'page_on_front' ) === $page->ID && in_array( $page->ID, $only, true );

	if ( ( in_array( $page->ID, $skip, true ) && ! $wanted ) || preg_match( '/-v2$/', $page->post_name ) || ( $only && ! in_array( $page->ID, $only, true ) ) ) {
		continue;
	}

	// An Elementor page has no blocks to copy: building from one would replace saved sections with nothing.
	if ( 'builder' === get_post_meta( $page->ID, '_elementor_edit_mode', true ) ) {
		continue;
	}

	$blocks = array_values(
		array_filter(
			parse_blocks( $page->post_content ),
			function ( $block ) {
				return ! empty( $block['blockName'] ) && ( 'core/paragraph' !== $block['blockName'] || '' !== trim( wp_strip_all_tags( $block['innerHTML'] ) ) );
			}
		)
	);

	$layout_key             = (string) get_post_meta( $page->ID, 'bwe_page_layout', true );
	$layouts                = bwe_gw_page_layouts();
	$layout                 = isset( $layouts[ $layout_key ] ) ? $layouts[ $layout_key ] : null;
	$own_first              = $layout && 'own' === ( isset( $layout['hero'] ) ? $layout['hero'] : '' ) && $blocks && 'bwe/hero' === $blocks[0]['blockName'];
	$elements               = array();
	$GLOBALS['post']        = $page;
	++$totals['pages'];

	echo "\n== {$page->ID} {$page->post_name} [" . ( $layout_key ? $layout_key : 'no layout' ) . "]\n";

	foreach ( $blocks as $i => $block ) {
		$name = $block['blockName'];

		if ( ! isset( $map[ $name ] ) ) {
			echo "  !! no widget for {$name}\n";
			++$totals['differ'];
			continue;
		}

		list( $slug, $design ) = $map[ $name ];

		// Home keeps its service cards inside a group; the cards widget edits them card by card.
		if ( 'core/group' === $name && false !== strpos( serialize_block( $block ), '<!-- wp:bwe/services ' ) ) {
			list( $slug, $design ) = $map['bwe/services'];
		}

		// The wrappers the source page's layout prints around this section.
		$wraps        = array();
		$hero_wrapped = false;

		if ( $layout && ! empty( $layout['bands'] ) ) {
			list( $outer, $inner ) = bwe_gw_band_classes( $name, $page->ID );
			// The structured data marker stays on the source page only.
			$outer        = trim( preg_replace( '/\s*bwe-[a-z]+-schema/', '', $outer ) );
			$wraps        = array( 'alignfull ' . $outer, $inner );
			$hero_wrapped = 'bwe/hero' === $name;
		} elseif ( $layout && ! ( $own_first && 0 === $i ) ) {
			$wraps = array_values( array_filter( array( 'alignfull ' . $layout['outer'], $layout['inner'] ) ) );
			if ( 'bwe/hero' === $name && 'scope' === $layout['hero'] ) {
				$wraps[]      = 'bwe-home bwex bwex-hero-scope';
				$hero_wrapped = true;
			}
		}

		$key    = $page->ID . '-' . ( $i + 1 );
		$markup = str_replace( $home, '{{home}}', serialize_block( $block ) );
		file_put_contents( $presets . $key . '.html', $markup . "\n" );

		$index[ $key ] = array(
			'page'         => $page->post_title,
			'block'        => $name,
			'wraps'        => $wraps,
			'hero_wrapped' => $hero_wrapped,
		);
		file_put_contents( $index_file, wp_json_encode( $index, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . "\n" );

		$elements[] = array(
			'key'    => $key,
			'slug'   => $slug,
			'design' => $design,
			'block'  => $block,
		);
	}

	$built[ $page->ID ] = array( $page, $elements );
}

$totals['sections'] = 0;
$report             = array();

foreach ( $built as $id => list( $page, $items ) ) {
	$GLOBALS['post'] = $page;
	$containers      = array();

	foreach ( $items as $item ) {
		++$totals['sections'];
		$widget = $manager->get_widget_types( 'bweew-' . $item['slug'] );

		if ( ! $widget ) {
			$report[] = "{$item['key']}: widget {$item['slug']} is not registered";
			++$totals['differ'];
			continue;
		}

		$settings = $widget->settings_from_preset( $item['key'], $item['design'] );

		$expected = render_block( $item['block'] );
		// On the source page the layout wraps the hero, so it prints no wrappers of its own.
		$info = \BWE\ElementorWidget\Home_Section::preset_info( $item['key'] );
		if ( $info['hero_wrapped'] ) {
			$drop = function ( $parsed ) {
				unset( $parsed['bweOwnWrap'] );
				return $parsed;
			};
			add_filter( 'render_block_data', $drop, 20 );
			$expected = render_block( $item['block'] );
			remove_filter( 'render_block_data', $drop, 20 );
		}

		$html = '';
		foreach ( $widget->build_blocks( $settings ) as $block ) {
			if ( 'bwe/faq' === $block['blockName'] ) {
				$block['attrs']['listId'] = isset( $item['block']['attrs']['listId'] ) ? $item['block']['attrs']['listId'] : '';
				if ( '' === $block['attrs']['listId'] ) {
					unset( $block['attrs']['listId'] );
				}
			}
			if ( $info['hero_wrapped'] ) {
				add_filter( 'render_block_data', $drop, 20 );
			}
			$html .= render_block( $block );
			if ( $info['hero_wrapped'] ) {
				remove_filter( 'render_block_data', $drop, 20 );
			}
		}

		$a = bweew_v2_plain( $expected );
		$b = bweew_v2_plain( $html );

		if ( $a === $b ) {
			++$totals['same'];
		} else {
			++$totals['differ'];
			for ( $at = 0; $at < strlen( $a ) && $at < strlen( $b ) && $a[ $at ] === $b[ $at ]; $at++ ); // phpcs:ignore Generic.CodeAnalysis.ForLoopWithTestFunctionCall.NotAllowed
			$report[] = "{$item['key']} {$item['slug']} ({$item['block']['blockName']}) differs at {$at} of " . strlen( $a ) . '/' . strlen( $b )
				. "\n    source: " . substr( $a, max( 0, $at - 80 ), 220 )
				. "\n    widget: " . substr( $b, max( 0, $at - 80 ), 220 );
		}

		$containers[] = array(
			'id'       => substr( md5( 'c' . $item['key'] ), 0, 7 ),
			'elType'   => 'container',
			'isInner'  => false,
			'settings' => array(
				'content_width'    => 'full',
				'flex_wrap'        => 'nowrap',
				'flex_wrap_tablet' => 'nowrap',
				'flex_wrap_mobile' => 'nowrap',
				'padding'          => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
				'margin'           => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
				'flex_gap'         => array( 'unit' => 'px', 'size' => 0, 'column' => '0', 'row' => '0', 'isLinked' => true ),
			),
			'elements' => array(
				array(
					'id'         => substr( md5( 'w' . $item['key'] ), 0, 7 ),
					'elType'     => 'widget',
					'widgetType' => 'bweew-' . $item['slug'],
					'settings'   => $settings,
					'elements'   => array(),
				),
			),
		);
	}

	if ( ! $create ) {
		continue;
	}

	$slug     = $page->post_name . '-v2';
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$new_id   = wp_insert_post(
		wp_slash(
			array(
				'ID'           => $existing ? $existing->ID : 0,
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $page->post_title . ' v2',
				'post_name'    => $slug,
				'post_parent'  => $page->post_parent,
				'post_content' => $existing ? $existing->post_content : '',
			)
		),
		true
	);

	if ( is_wp_error( $new_id ) ) {
		$report[] = "{$slug}: " . $new_id->get_error_message();
		continue;
	}

	$meta = array(
		'_elementor_edit_mode'     => 'builder',
		'_elementor_template_type' => 'wp-page',
		'_elementor_version'       => ELEMENTOR_VERSION,
		'_wp_page_template'        => 'default',
		// A copy of a live page must stay out of search results.
		'rank_math_robots'         => array( 'noindex', 'follow' ),
	);

	foreach ( array( '_bwex_transparent_header', '_thumbnail_id', 'rank_math_title', 'rank_math_description' ) as $key ) {
		$value = get_post_meta( $page->ID, $key, true );
		if ( '' !== $value ) {
			$meta[ $key ] = $value;
		}
	}

	foreach ( $meta as $key => $value ) {
		update_post_meta( $new_id, $key, wp_slash( $value ) );
	}

	update_post_meta( $new_id, '_elementor_data', wp_slash( wp_json_encode( $containers ) ) );
	delete_post_meta( $new_id, '_elementor_element_cache' );
	delete_post_meta( $new_id, '_elementor_css' );

	echo "  created {$new_id} /{$slug}/ (" . count( $containers ) . " widgets)\n";
}

echo "\n" . implode( "\n", $report ) . "\n";
echo wp_json_encode( $totals ) . "\n";
