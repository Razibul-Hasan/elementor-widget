/**
 * Starts a disposable WordPress with Elementor and this plugin.
 *
 * Nothing is saved: every start is a fresh site. Your files are mounted live.
 * Usage: npm run playground [-- --port=9400]
 */
import { spawn } from 'node:child_process';
import path from 'node:path';

const root = path.resolve( import.meta.dirname, '..' );
const cli = path.join(
	root,
	'node_modules/@wp-playground/cli/wp-playground.js'
);

const child = spawn(
	process.execPath,
	[
		cli,
		'server',
		'--mount-dir',
		root,
		'/wordpress/wp-content/plugins/elementor-widget',
		'--blueprint',
		path.join( root, 'tools/blueprint.json' ),
		'--login',
		'--define-bool',
		'WP_DEBUG',
		'true',
		...process.argv.slice( 2 ),
	],
	{ stdio: 'inherit' }
);

child.on( 'exit', ( code ) => {
	process.exitCode = code ?? 1;
} );
