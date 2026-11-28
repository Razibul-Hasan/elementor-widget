/**
 * Browser check against a running "npm run playground".
 *
 * Uses the installed Microsoft Edge; set BROWSER_CHANNEL=chrome for Chrome.
 */
/* eslint-disable no-console */
import assert from 'node:assert/strict';
import { chromium } from 'playwright-core';

const base = process.env.BASE_URL || 'http://127.0.0.1:9400';
const browser = await chromium.launch( {
	channel: process.env.BROWSER_CHANNEL || 'msedge',
} );
const page = await browser.newPage();
const errors = [];

page.on( 'pageerror', ( error ) => errors.push( error.message ) );

try {
	// Front end.
	await page.goto( `${ base }/?pagename=bweew-demo` );
	await page.locator( '.bweew-info-card__title' ).waitFor();

	// Hero.
	const heading = page.locator( 'h1.bweew-hd__title' );
	assert.match( await heading.innerText(), /hosting/ );
	assert.equal( await page.locator( '.bweew-hd__btn' ).count(), 2 );

	assert.deepEqual( errors, [], 'front end JavaScript errors' );
	console.log( 'ok - front end: widgets render' );

	// Elementor editor preview. Playground's default login.
	const bodyClass = await page.locator( 'body' ).getAttribute( 'class' );
	const [ , id ] = bodyClass.match( /page-id-(\d+)/ );

	await page.goto( `${ base }/wp-login.php` );
	await page.locator( '#user_login' ).fill( 'admin' );
	await page.locator( '#user_pass' ).fill( 'password' );
	await page.locator( '#wp-submit' ).click();
	await page.waitForURL( /wp-admin/ );

	await page.goto(
		`${ base }/wp-admin/post.php?post=${ id }&action=elementor`
	);
	const preview = page.frameLocator( '#elementor-preview-iframe' );
	await preview
		.locator( '.bweew-info-card__title' )
		.first()
		.waitFor( { timeout: 90000 } );
	console.log( 'ok - editor: widgets show in the preview' );
} finally {
	if ( errors.length ) {
		console.log( 'Page errors:', errors );
	}
	await browser.close();
}
