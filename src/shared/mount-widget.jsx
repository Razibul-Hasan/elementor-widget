/**
 * WordPress dependencies
 */
import { createRoot } from '@wordpress/element';

const roots = new Map();

// The Elementor editor swaps a widget's HTML on every change.
function unmountDetached() {
	roots.forEach( ( root, node ) => {
		if ( ! node.isConnected ) {
			root.unmount();
			roots.delete( node );
		}
	} );
}

function readProps( node ) {
	try {
		return JSON.parse( node.dataset.bweewProps );
	} catch {
		return null;
	}
}

function mountIn( container, slug, Component ) {
	unmountDetached();

	container
		.querySelectorAll( `[data-bweew-widget="${ slug }"]` )
		.forEach( ( node ) => {
			const props = readProps( node );

			// With unreadable props the server-rendered fallback stays.
			if ( roots.has( node ) || ! props ) {
				return;
			}

			const root = createRoot( node );
			root.render( <Component { ...props } /> );
			roots.set( node, root );
		} );
}

/**
 * Mount a React component into every instance of a widget, on the live page
 * and in the Elementor editor preview.
 *
 * @param {string}                        slug      Widget folder name.
 * @param {import('react').ComponentType} Component React component receiving the PHP props.
 */
export function mountWidget( slug, Component ) {
	mountIn( document, slug, Component );

	const listen = () =>
		window.elementorFrontend.hooks.addAction(
			`frontend/element_ready/bweew-${ slug }.default`,
			( $scope ) => mountIn( $scope[ 0 ], slug, Component )
		);

	if ( window.elementorFrontend?.hooks ) {
		listen();
	} else {
		window.jQuery?.( window ).on( 'elementor/frontend/init', listen );
	}
}
