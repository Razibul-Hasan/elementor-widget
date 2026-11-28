/* eslint-disable vitest/no-import-node-test -- these run with node --test. */
import { test } from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { createWidget } from './scaffold.mjs';

const tempRoot = () => fs.mkdtempSync( path.join( os.tmpdir(), 'bweew-' ) );
const read = ( ...parts ) => fs.readFileSync( path.join( ...parts ), 'utf8' );

test( 'creates a PHP-only widget', () => {
	const root = tempRoot();
	const { slug, files } = createWidget( root, 'Pricing  Table!' );

	assert.equal( slug, 'pricing-table' );
	assert.deepEqual( files.sort(), [
		'index.js',
		'style.scss',
		'widget.php',
	] );

	const php = read( root, 'widgets', slug, 'widget.php' );
	assert.match( php, /class Pricing_Table extends Widget_Base/ );
	assert.match( php, /return 'pricing-table';/ );
	assert.doesNotMatch( php, /render_react_root/ );
} );

test( 'creates a React widget', () => {
	const root = tempRoot();
	const { files } = createWidget( root, 'Price Slider', { react: true } );

	assert.ok( files.includes( 'Component.jsx' ) );
	assert.match(
		read( root, 'widgets', 'price-slider', 'widget.php' ),
		/uses_script[\s\S]*render_react_root/
	);
	assert.match(
		read( root, 'widgets', 'price-slider', 'index.js' ),
		/mountWidget\( 'price-slider', Component \)/
	);
} );

test( 'escapes quotes in the title', () => {
	const root = tempRoot();
	createWidget( root, "Editor's Pick" );

	assert.ok(
		read( root, 'widgets', 'editor-s-pick', 'widget.php' ).includes(
			"esc_html__( 'Editor\\'s Pick'"
		)
	);
} );

test( 'never overwrites an existing widget', () => {
	const root = tempRoot();
	createWidget( root, 'Hero' );

	assert.throws( () => createWidget( root, 'hero' ), /already exists/ );
} );

test( 'rejects names that cannot become a PHP class', () => {
	for ( const name of [ '', '!!!', '3 columns', 'list', 'Switch' ] ) {
		assert.throws( () => createWidget( tempRoot(), name ), /name/i, name );
	}
} );
