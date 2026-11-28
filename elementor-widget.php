<?php
/**
 * Plugin Name:       BWE Elementor Widgets
 * Description:       Custom Elementor widgets built with PHP and React.
 * Version:           0.1.0
 * Requires at least: 6.6
 * Requires PHP:      7.4
 * Requires Plugins:  elementor
 * Author:            BestWebExpert
 * License:           GPL-2.0-or-later
 * Text Domain:       elementor-widget
 * Domain Path:       /languages
 *
 * @package BWE\ElementorWidget
 */

defined( 'ABSPATH' ) || exit;

define( 'BWEEW_PATH', plugin_dir_path( __FILE__ ) );
define( 'BWEEW_URL', plugin_dir_url( __FILE__ ) );

require_once BWEEW_PATH . 'includes/class-plugin.php';

( new \BWE\ElementorWidget\Plugin() )->boot();
