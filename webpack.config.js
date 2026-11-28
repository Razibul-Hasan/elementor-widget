/**
 * Builds every folder in widgets/ that has an index.js or index.jsx.
 *
 * widgets/<slug>/index.js  ->  build/widgets/<slug>/index.js
 * its imported style.scss  ->  build/widgets/<slug>/style-index.css
 */
const fs = require( 'fs' );
const path = require( 'path' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

const widgetsDir = path.resolve( __dirname, 'widgets' );

const entry = Object.fromEntries(
	fs.readdirSync( widgetsDir ).flatMap( ( slug ) => {
		const file = [ 'index.js', 'index.jsx' ]
			.map( ( name ) => path.join( widgetsDir, slug, name ) )
			.find( ( candidate ) => fs.existsSync( candidate ) );

		return file ? [ [ `widgets/${ slug }/index`, file ] ] : [];
	} )
);

module.exports = { ...defaultConfig, entry };
