/**
 * Usage: npm run new-widget -- "Pricing Table" [--react]
 */
/* eslint-disable no-console */
import path from 'node:path';
import { createWidget } from './scaffold.mjs';

const args = process.argv.slice( 2 );
const react = args.includes( '--react' );
const name = args.filter( ( arg ) => ! arg.startsWith( '--' ) ).join( ' ' );
const root = path.resolve( import.meta.dirname, '..' );

try {
	const { slug, files } = createWidget( root, name, { react } );

	console.log( `Created widgets/${ slug }/ (${ files.join( ', ' ) })` );
	console.log( 'Restart "npm start" (or run "npm run build") to build it.' );
} catch ( error ) {
	console.error( error.message );
	console.error( 'Usage: npm run new-widget -- "Pricing Table" [--react]' );
	process.exitCode = 1;
}
