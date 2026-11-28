/**
 * WordPress dependencies
 */
import { act } from 'react';
import { describe, it, expect, afterEach, beforeAll } from 'vitest';

/**
 * Internal dependencies
 */
import { mountWidget } from './mount-widget';

const Hello = ( { name } ) => <p>Hello { name }</p>;

const markup = ( props ) =>
	`<div data-bweew-widget="hello" data-bweew-props='${ props }'><p>fallback</p></div>`;

describe( 'mountWidget', () => {
	beforeAll( () => {
		global.IS_REACT_ACT_ENVIRONMENT = true;
	} );

	afterEach( () => {
		document.body.innerHTML = '';
		delete window.elementorFrontend;
		delete window.jQuery;
	} );

	it( 'replaces the fallback with the component', () => {
		document.body.innerHTML = markup( '{"name":"Ada"}' );

		act( () => mountWidget( 'hello', Hello ) );

		expect( document.body.textContent ).toBe( 'Hello Ada' );
	} );

	it( 'keeps the fallback when props are unreadable', () => {
		document.body.innerHTML = markup( 'not json' );

		act( () => mountWidget( 'hello', Hello ) );

		expect( document.body.textContent ).toBe( 'fallback' );
	} );

	it( 'mounts widgets Elementor renders after its init event', () => {
		let onInit;
		let onReady;
		window.jQuery = () => ( {
			on: ( event, callback ) => ( onInit = callback ),
		} );

		mountWidget( 'hello', Hello );
		window.elementorFrontend = {
			hooks: {
				addAction: ( name, callback ) => ( onReady = callback ),
			},
		};
		onInit();

		document.body.innerHTML = markup( '{"name":"Grace"}' );
		act( () => onReady( [ document.body ] ) );

		expect( document.body.textContent ).toBe( 'Hello Grace' );
	} );
} );
