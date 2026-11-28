/**
 * BWE Testimonials, minimal designs: videos play in place (YouTube is contacted only after
 * a click, one video at a time) and the name list and centered designs switch customers. The listeners
 * are on the whole page, so widgets redrawn by the Elementor editor work too.
 */
( function () {
	'use strict';

	if ( window.bweewTestimonials ) {
		return;
	}
	window.bweewTestimonials = true;

	/* Put a playing video back to its picture. */
	function stop( frame ) {
		var button = frame.bweewButton;
		var player = frame.querySelector( 'iframe' );

		if ( player && button ) {
			player.replaceWith( button );
			var item = frame.closest( '.bweew-tm__item' );
			if ( item ) {
				item.classList.remove( 'is-playing' );
			}
		}
	}

	function stopAll( root ) {
		root.querySelectorAll( '.bweew-tm__frame' ).forEach( stop );
	}

	function play( button ) {
		var id = button.getAttribute( 'data-bweew-video' );
		var frame = button.closest( '.bweew-tm__frame' );

		if ( ! frame || ! /^[A-Za-z0-9_-]{6,20}$/.test( id ) ) {
			return;
		}

		stopAll( document );

		var player = document.createElement( 'iframe' );
		player.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&playsinline=1&rel=0';
		player.title = button.getAttribute( 'aria-label' );
		player.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
		player.allowFullscreen = true;

		frame.bweewButton = button;
		button.replaceWith( player );

		var item = frame.closest( '.bweew-tm__item' );
		if ( item ) {
			item.classList.add( 'is-playing' );
		}
		player.focus();
	}

	function show( stage, index ) {
		var slides = stage.querySelectorAll( '.bweew-tm__slide' );
		var next = ( index + slides.length ) % slides.length;

		stopAll( stage );
		slides.forEach( function ( slide, i ) {
			slide.classList.toggle( 'is-active', i === next );
		} );
		stage.querySelectorAll( '.bweew-tm__tab' ).forEach( function ( tab, i ) {
			tab.setAttribute( 'aria-pressed', i === next ? 'true' : 'false' );
		} );
	}

	function current( stage ) {
		return Array.prototype.findIndex.call( stage.querySelectorAll( '.bweew-tm__slide' ), function ( slide ) {
			return slide.classList.contains( 'is-active' );
		} );
	}

	/* Without this class every slide is simply listed, so nothing is lost if the script fails. */
	function init( scope ) {
		scope.querySelectorAll( '.bweew-tm__stage' ).forEach( function ( stage ) {
			stage.classList.add( 'is-js' );
		} );
	}

	document.addEventListener( 'click', function ( event ) {
		if ( ! event.target.closest ) {
			return;
		}

		var video = event.target.closest( '[data-bweew-video]' );
		if ( video ) {
			play( video );
			return;
		}

		var tab = event.target.closest( '[data-bweew-slide], [data-bweew-step]' );
		if ( ! tab ) {
			return;
		}

		var stage = tab.closest( '.bweew-tm__stage' );
		if ( ! stage ) {
			return;
		}

		stage.classList.add( 'is-js' );
		show( stage, tab.hasAttribute( 'data-bweew-slide' ) ? Number( tab.getAttribute( 'data-bweew-slide' ) ) : current( stage ) + Number( tab.getAttribute( 'data-bweew-step' ) ) );
	} );

	/* Name list, with a mouse: pointing at a name is enough. A playing video is left alone. */
	document.addEventListener( 'pointerover', function ( event ) {
		if ( 'mouse' !== event.pointerType || ! event.target.closest ) {
			return;
		}

		var row = event.target.closest( '.bweew-tm__row' );
		var stage = row && row.closest( '.bweew-tm__index' );

		if ( stage && ! stage.querySelector( 'iframe' ) && 'true' !== row.getAttribute( 'aria-pressed' ) ) {
			stage.classList.add( 'is-js' );
			show( stage, Number( row.getAttribute( 'data-bweew-slide' ) ) );
		}
	} );

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', function () {
			init( document );
		} );
	} else {
		init( document );
	}

	/* Editor: a changed widget is new HTML. */
	new MutationObserver( function () {
		if ( document.querySelector( '.bweew-tm__stage:not(.is-js)' ) ) {
			init( document );
		}
	} ).observe( document.documentElement, {
		childList: true,
		subtree: true
	} );
}() );
