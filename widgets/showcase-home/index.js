/**
 * Internal dependencies
 */
import './style.scss';

const still = () =>
	window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

/**
 * Fades parts in as they scroll into view. Without this script they are
 * simply visible.
 *
 * @param {HTMLElement} root Widget element.
 */
function reveal( root ) {
	if ( still() || ! window.IntersectionObserver ) {
		return;
	}

	const observer = new window.IntersectionObserver(
		( entries ) => {
			entries
				.filter( ( entry ) => entry.isIntersecting )
				.forEach( ( entry, index ) => {
					entry.target.style.setProperty(
						'--sch-delay',
						`${ index * 70 }ms`
					);
					entry.target.classList.add( 'is-in' );
					observer.unobserve( entry.target );
				} );
		},
		{ rootMargin: '0px 0px -8% 0px' }
	);

	root.querySelectorAll( '[data-sch-reveal]' ).forEach( ( part ) => {
		part.classList.add( 'is-waiting' );
		observer.observe( part );
	} );
}

/**
 * Cards glow under the pointer and the hero pictures lean towards it.
 *
 * @param {HTMLElement} root Widget element.
 */
function pointer( root ) {
	const stage = root.querySelector( '[data-sch-tilt]' );

	root.addEventListener( 'pointermove', ( event ) => {
		const card = event.target.closest( '[data-sch-glow]' );

		if ( card ) {
			const box = card.getBoundingClientRect();
			card.style.setProperty( '--x', `${ event.clientX - box.left }px` );
			card.style.setProperty( '--y', `${ event.clientY - box.top }px` );
		}

		if ( stage && ! still() ) {
			stage.style.setProperty(
				'--tx',
				( event.clientX / window.innerWidth - 0.5 ).toFixed( 3 )
			);
			stage.style.setProperty(
				'--ty',
				( event.clientY / window.innerHeight - 0.5 ).toFixed( 3 )
			);
		}
	} );
}

/**
 * The YouTube player loads only when a video is clicked.
 *
 * @param {HTMLElement} root Widget element.
 */
function videos( root ) {
	root.addEventListener( 'click', ( event ) => {
		const link = event.target.closest( '[data-sch-video]' );

		if ( ! link ) {
			return;
		}

		event.preventDefault();

		const frame = document.createElement( 'iframe' );
		frame.src = `https://www.youtube-nocookie.com/embed/${ link.dataset.schVideo }?autoplay=1&playsinline=1&rel=0`;
		frame.title = link.querySelector( 'img' ).alt;
		frame.allow = 'autoplay; encrypted-media; picture-in-picture';
		frame.allowFullscreen = true;
		frame.className = 'sch-video__play';
		link.replaceWith( frame );
	} );
}

function start( root ) {
	if ( ! root || root.dataset.schReady ) {
		return;
	}

	root.dataset.schReady = '1';
	reveal( root );
	pointer( root );
	videos( root );
}

document.querySelectorAll( '.sch' ).forEach( start );

// The editor draws a widget again after every change.
window.jQuery?.( window ).on( 'elementor/frontend/init', () => {
	window.elementorFrontend.hooks.addAction(
		'frontend/element_ready/bweew-showcase-home.default',
		( $element ) => start( $element[ 0 ].querySelector( '.sch' ) )
	);
} );
