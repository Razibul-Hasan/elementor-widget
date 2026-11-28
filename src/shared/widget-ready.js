/**
 * Run plain JavaScript once on every instance of a widget, on the live page
 * and in the Elementor editor preview.
 *
 * @param {string}                  slug     Widget folder name.
 * @param {string}                  selector Root element of the widget.
 * @param {(node: Element) => void} setup    Called once per root element.
 */
export function onWidgetReady( slug, selector, setup ) {
	const done = new WeakSet();

	const run = ( container ) =>
		container.querySelectorAll( selector ).forEach( ( node ) => {
			if ( ! done.has( node ) ) {
				done.add( node );
				setup( node );
			}
		} );

	run( document );

	const listen = () =>
		window.elementorFrontend.hooks.addAction(
			`frontend/element_ready/bweew-${ slug }.default`,
			( $scope ) => run( $scope[ 0 ] )
		);

	if ( window.elementorFrontend?.hooks ) {
		listen();
	} else {
		window.jQuery?.( window ).on( 'elementor/frontend/init', listen );
	}
}
