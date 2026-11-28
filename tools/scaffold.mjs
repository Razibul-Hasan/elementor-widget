/**
 * Creates the files for a new widget.
 */
import fs from 'node:fs';
import path from 'node:path';

// Words PHP does not allow as class names.
const RESERVED = new Set(
	`abstract and array as break callable case catch class clone const continue
	declare default die do echo else elseif empty enddeclare endfor endforeach
	endif endswitch endwhile enum eval exit extends false final finally float fn
	for foreach function global goto if implements include instanceof insteadof
	int interface isset iterable list match mixed namespace never new null object
	or parent print private protected public readonly require return self static
	string switch throw trait true try unset use var void while xor yield bool`.split(
		/\s+/
	)
);

const toSlug = ( name ) =>
	name
		.toLowerCase()
		.replace( /[^a-z0-9]+/g, '-' )
		.replace( /^-+|-+$/g, '' );

const toClassName = ( slug ) =>
	slug
		.split( '-' )
		.map( ( part ) => part.charAt( 0 ).toUpperCase() + part.slice( 1 ) )
		.join( '_' );

const phpString = ( value ) =>
	value.replace( /\\/g, '\\\\' ).replace( /'/g, "\\'" );

function widgetPhp( { slug, title, react } ) {
	const usesScript = react
		? `
	protected function uses_script() {
		return true;
	}
`
		: '';

	const render = react
		? `		$this->render_react_root(
			array( 'heading' => $settings['heading'] ),
			function () use ( $settings ) {
				printf( '<div class="bweew-${ slug }"><h3>%s</h3></div>', esc_html( $settings['heading'] ) );
			}
		);`
		: `		printf( '<div class="bweew-${ slug }"><h3>%s</h3></div>', esc_html( $settings['heading'] ) );`;

	return `<?php
/**
 * ${ title.replace( /\*\//g, '' ) } widget.
 *
 * @package BWE\\ElementorWidget
 */

namespace BWE\\ElementorWidget\\Widgets;

use BWE\\ElementorWidget\\Widget_Base;
use Elementor\\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Elementor widget.
 */
class ${ toClassName( slug ) } extends Widget_Base {

	protected function slug() {
		return '${ slug }';
	}
${ usesScript }
	public function get_title() {
		return esc_html__( '${ phpString( title ) }', 'elementor-widget' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'content',
			array( 'label' => esc_html__( 'Content', 'elementor-widget' ) )
		);

		$this->add_control(
			'heading',
			array(
				'label'   => esc_html__( 'Heading', 'elementor-widget' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( '${ phpString( title ) }', 'elementor-widget' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

${ render }
	}
}
`;
}

const reactIndex = ( slug ) => `/**
 * Internal dependencies
 */
import { mountWidget } from '../../src/shared/mount-widget';
import Component from './Component';
import './style.scss';

mountWidget( '${ slug }', Component );
`;

const staticIndex = `/**
 * Internal dependencies
 */
import './style.scss';
`;

const component = ( slug ) => `/**
 * WordPress dependencies
 */
import { useState } from '@wordpress/element';

export default function Component( { heading } ) {
	const [ clicks, setClicks ] = useState( 0 );

	return (
		<div className="bweew-${ slug }">
			<h3>{ heading }</h3>
			<button type="button" onClick={ () => setClicks( clicks + 1 ) }>
				Clicked { clicks } times
			</button>
		</div>
	);
}
`;

/**
 * Write a new widget folder under <root>/widgets.
 *
 * @param {string}  root          Plugin folder.
 * @param {string}  name          Human readable widget name.
 * @param {Object}  options
 * @param {boolean} options.react Whether the widget uses React on the front end.
 * @return {{slug: string, files: string[]}} What was created.
 */
export function createWidget( root, name, { react = false } = {} ) {
	const title = name.trim().replace( /\s+/g, ' ' );
	const slug = toSlug( title );

	if ( ! /^[a-z]/.test( slug ) || RESERVED.has( slug ) ) {
		throw new Error(
			`Invalid widget name "${ name }". Start with a letter and avoid PHP reserved words.`
		);
	}

	const dir = path.join( root, 'widgets', slug );

	if ( fs.existsSync( dir ) ) {
		throw new Error( `Widget "${ slug }" already exists.` );
	}

	const files = {
		'widget.php': widgetPhp( { slug, title, react } ),
		'index.js': react ? reactIndex( slug ) : staticIndex,
		'style.scss': `.bweew-${ slug } {\n\tpadding: 16px;\n}\n`,
		...( react && { 'Component.jsx': component( slug ) } ),
	};

	fs.mkdirSync( dir, { recursive: true } );

	for ( const [ file, contents ] of Object.entries( files ) ) {
		fs.writeFileSync( path.join( dir, file ), contents );
	}

	return { slug, files: Object.keys( files ) };
}
