/**
 * BWE Home widgets: the "Animation (GSAP)" settings, and restarting the site's
 * scripts when the Elementor editor redraws a widget. Plain script, no build step.
 */
( function () {
	'use strict';

	var ATTR = 'data-bweew-anim';
	var PARTS = '.bwex-eyebrow, .bwex-cta__eyebrow, h2, .bwex-intro, .bwex-svc__lead, .bwex-about__lead, .bwex-about__more, .bwe-lead, .bwe-actions, .bwe-final__chat, .bwe-final__note, .bwex-about__card, .bwex-pricenote, .bwex-cost, .bwex-more, .bwex-spec__foot, .bweew-hd__part';
	var reduced = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var running = new WeakMap();

	function options( box ) {
		try {
			return JSON.parse( box.getAttribute( ATTR ) );
		} catch ( e ) {
			return null;
		}
	}

	function editing() {
		return !! ( window.elementorFrontend && window.elementorFrontend.isEditMode && window.elementorFrontend.isEditMode() );
	}

	function fromVars( o ) {
		var d = o.distance;
		var effects = {
			'fade-up': { autoAlpha: 0, y: d },
			'fade-down': { autoAlpha: 0, y: -d },
			fade: { autoAlpha: 0 },
			'from-left': { autoAlpha: 0, x: -d },
			'from-right': { autoAlpha: 0, x: d },
			'zoom-in': { autoAlpha: 0, scale: 0.85 },
			'zoom-out': { autoAlpha: 0, scale: 1.12 },
			blur: { autoAlpha: 0, filter: 'blur(14px)' },
			flip: { autoAlpha: 0, rotationX: -70, y: d, transformPerspective: 900, transformOrigin: '50% 100%' },
			reveal: { clipPath: 'inset(0 0 100% 0)' }
		};

		return Object.assign( {}, effects[ o.effect ] || effects[ 'fade-up' ] );
	}

	/* Elements that are not already inside another one in the list, in page order. */
	function outermost( list ) {
		return list.filter( function ( el ) {
			return ! list.some( function ( other ) {
				return other !== el && other.contains( el );
			} );
		} );
	}

	function targets( box, o ) {
		var items = o.items ? Array.prototype.slice.call( box.querySelectorAll( o.items ) ) : [];

		if ( 'items' === o.target && items.length ) {
			return items;
		}
		if ( 'parts' === o.target ) {
			var all = Array.prototype.slice.call( box.querySelectorAll( PARTS + ( o.items ? ', ' + o.items : '' ) ) );
			if ( all.length ) {
				return outermost( all );
			}
		}

		return Array.prototype.slice.call( box.children );
	}

	/* The home page's own entrance classes would fight a custom or switched-off animation. */
	function quietDefaults( box ) {
		box.querySelectorAll( '.bwex-reveal' ).forEach( function ( el ) {
			el.classList.remove( 'bwex-reveal' );
		} );
	}

	/* Show the highlighted words at once instead of sweeping the marker in. */
	function stillMarker( box ) {
		box.querySelectorAll( 'h1 em, h2 em' ).forEach( function ( em ) {
			if ( window.gsap ) {
				window.gsap.killTweensOf( em );
			}
			em.style.setProperty( '--bwex-mark', '100%' );
			em.style.animation = 'none';
		} );
	}

	function stop( box ) {
		var old = running.get( box );
		if ( old ) {
			old.revert();
			running.delete( box );
		}
	}

	function play( box ) {
		var o = options( box );
		if ( ! o ) {
			return;
		}

		if ( 'default' !== o.mode ) {
			quietDefaults( box );
		}
		if ( 'none' === o.mode || false === o.marker ) {
			stillMarker( box );
		}

		stop( box );

		if ( 'custom' !== o.mode || reduced || ! window.gsap || ! window.ScrollTrigger ) {
			return;
		}
		if ( ! o.mobile && window.matchMedia( '(max-width: 767px)' ).matches ) {
			return;
		}

		window.gsap.registerPlugin( window.ScrollTrigger );

		running.set( box, window.gsap.context( function () {
			var vars = {
				duration: o.duration,
				delay: o.delay,
				ease: o.ease,
				stagger: o.stagger,
				scrollTrigger: {
					trigger: box,
					start: o.start,
					toggleActions: o.replay ? 'play none none reverse' : 'play none none none',
					once: ! o.replay && ! o.scrub
				}
			};
			var to = { autoAlpha: 1, x: 0, y: 0, scale: 1, rotationX: 0 };
			var from = fromVars( o );

			if ( o.scrub ) {
				vars.scrollTrigger.scrub = true;
				vars.scrollTrigger.end = 'top 20%';
				vars.ease = 'none';
				delete vars.delay;
			}

			// Animate to the natural state, then hand the element back to the stylesheet.
			Object.keys( from ).forEach( function ( key ) {
				if ( key in to ) {
					vars[ key ] = to[ key ];
				}
			} );
			if ( from.filter ) {
				vars.filter = 'blur(0px)';
			}
			if ( from.clipPath ) {
				vars.clipPath = 'inset(0 0 0% 0)';
			}
			if ( ! o.scrub && ! o.replay ) {
				vars.clearProps = 'transform,filter,clipPath,opacity,visibility';
			}

			window.gsap.fromTo( targets( box, o ), from, vars );
		}, box ) );
	}

	function run( scope ) {
		var boxes = Array.prototype.slice.call( scope.querySelectorAll( '[' + ATTR + ']' ) );
		boxes.forEach( play );
		if ( boxes.length && window.ScrollTrigger ) {
			window.ScrollTrigger.refresh();
		}
	}

	// This script loads after the site's own, so its DOMContentLoaded work is already queued ahead of ours.
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', function () {
			run( document );
		} );
	} else {
		run( document );
	}

	/* The site's screenshot tour script runs once at page load, so redrawn tours are wired here. */
	function editorTour( scope ) {
		scope.querySelectorAll( '.bwex-tour' ).forEach( function ( tour ) {
			var tabs = tour.querySelectorAll( '.bwex-tour__tab' );
			var shots = tour.querySelectorAll( '.bwex-tour__shot' );
			if ( tour.classList.contains( 'is-js' ) || ! tabs.length || ! shots.length ) {
				return;
			}
			tour.classList.add( 'is-js' );
			function pick( i ) {
				[ tabs, shots ].forEach( function ( list ) {
					list.forEach( function ( el, n ) {
						el.classList.toggle( 'is-active', n === i );
					} );
				} );
			}
			tabs.forEach( function ( tab, i ) {
				tab.addEventListener( 'click', function () {
					pick( i );
				} );
			} );
			pick( 0 );
		} );
	}

	/* Editor: a changed widget is new HTML, so start its scripts again. */
	function editorHooks() {
		if ( ! editing() ) {
			return;
		}
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/global', function ( $el ) {
			var el = $el && $el[ 0 ];
			if ( ! el || ! /elementor-widget-bweew-(home-|section-|hero-designs)/.test( String( el.className ) ) ) {
				return;
			}
			if ( window.bwexInit ) {
				window.bwexInit( el );
			}
			if ( window.bweMsInit ) {
				window.bweMsInit( el );
			}
			editorTour( el );
			run( el );
		} );
	}

	if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
		editorHooks();
	} else if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/frontend/init', editorHooks );
	}
}() );
