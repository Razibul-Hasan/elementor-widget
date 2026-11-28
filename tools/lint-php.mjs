/**
 * PHP syntax check, plus WordPress coding standards when Composer packages
 * are installed. Finds PHP in PHP_BINARY, on PATH, or inside Local.
 */
/* eslint-disable no-console */
import { spawnSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';

const root = path.resolve( import.meta.dirname, '..' );
const works = ( bin ) => spawnSync( bin, [ '-v' ] ).status === 0;

function localPhp() {
	const dir = path.join(
		process.env.APPDATA || '',
		'Local/lightning-services'
	);

	if ( ! fs.existsSync( dir ) ) {
		return [];
	}

	// Oldest first: the closest to the plugin's minimum PHP version.
	return fs
		.readdirSync( dir )
		.filter( ( name ) => name.startsWith( 'php-' ) )
		.sort( ( a, b ) => a.localeCompare( b, 'en', { numeric: true } ) )
		.map( ( name ) => path.join( dir, name, 'bin/win64/php.exe' ) );
}

const php = [ process.env.PHP_BINARY, 'php', ...localPhp() ]
	.filter( Boolean )
	.find( works );

if ( ! php ) {
	console.error( 'PHP not found. Set PHP_BINARY to your php executable.' );
	process.exit( 1 );
}

const skip = new Set( [ 'node_modules', 'vendor', 'build' ] );
const files = fs
	.readdirSync( root, { withFileTypes: true } )
	.filter( ( entry ) => ! skip.has( entry.name ) )
	.flatMap( ( entry ) => {
		if ( entry.isFile() ) {
			return [ entry.name ];
		}

		return fs
			.readdirSync( path.join( root, entry.name ), { recursive: true } )
			.map( ( file ) => path.join( entry.name, file ) );
	} )
	.filter( ( file ) => file.endsWith( '.php' ) );

let failed = false;

for ( const file of files ) {
	const result = spawnSync( php, [ '-n', '-l', file ], {
		cwd: root,
		encoding: 'utf8',
	} );

	if ( result.status !== 0 ) {
		failed = true;
		console.error( result.stdout + result.stderr );
	}
}

console.log( `Syntax checked ${ files.length } PHP files with ${ php }` );

const phpcs = path.join( root, 'vendor/squizlabs/php_codesniffer/bin/phpcs' );

if ( fs.existsSync( phpcs ) ) {
	const result = spawnSync( php, [ phpcs ], {
		cwd: root,
		stdio: 'inherit',
	} );
	failed = failed || result.status !== 0;
} else {
	console.log( 'Coding standards skipped: run "composer install" first.' );
}

process.exitCode = failed ? 1 : 0;
