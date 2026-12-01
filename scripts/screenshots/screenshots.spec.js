/**
 * Screenshots for wordpress.org, the README and marketing.
 *
 * The numbers match the `== Screenshots ==` section in `readme.txt`. The raw
 * screenshots go to `build/screenshots`, `frame.js` frames them into
 * `.wordpress-org`. The demo data comes from `seed.php`.
 */
const fs = require( 'fs' );
const path = require( 'path' );
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );
const {
	activatePlugin,
	deactivatePlugin,
	isolatePlugin,
	restorePlugins,
	setUserLocale,
	seed,
	seedState,
	openEditor,
	settle,
	hideNotices,
	removeRows,
} = require( '../shared/wp' );

const root = path.join( __dirname, '../..' );

const screenshotPath = ( number ) =>
	path.join( root, 'build/screenshots', `screenshot-${ number }.png` );

const readContent = ( file ) =>
	fs.readFileSync( path.join( __dirname, 'content', file ), 'utf8' );

// Logged out, so without the admin bar.
const loggedOut = { storageState: { cookies: [], origins: [] } };

/**
 * Pronamic Forms pattern content in English.
 *
 * The blocks of a `wp:pattern` reference can't be selected in the editor,
 * and WordPress translates registered patterns to the site language. So read
 * the pattern file and keep the English source strings.
 *
 * @param {string} slug Pattern slug, without `pronamic/`.
 * @return {string} Block markup.
 */
function patternContent( slug ) {
	const file = path.join(
		root,
		'packages/pronamic/wp-pronamic-forms/patterns',
		`${ slug }.php`
	);

	const content = fs
		.readFileSync( file, 'utf8' )
		.replace( /^<\?php[\s\S]*?\?>\s*/, '' )
		.replace(
			/<\?php (?:\\?esc_html_e|echo \\?esc_html_x)\( '((?:[^'\\]|\\.)*)'.*?\?>/g,
			( match, text ) => text.replace( /\\'/g, "'" )
		);

	if ( content.includes( '<?php' ) ) {
		throw new Error( `Unsupported PHP in ${ file }.` );
	}

	return content;
}

/**
 * Screenshot of the content of a frontend page, with some space around it.
 *
 * @param {import('@playwright/test').Page} page   Page.
 * @param {number}                          number Screenshot number.
 * @return {Promise<void>}
 */
async function screenshotContent( page, number ) {
	await page.addStyleTag( {
		content: `.wp-block-post-content { padding-block: 48px; }`,
	} );

	await settle( page );

	await page
		.locator( '.wp-block-post-content' )
		.screenshot( { path: screenshotPath( number ) } );
}

test.describe( 'Screenshots', () => {
	const pages = {};

	let state = {};

	let pluginChanges = null;

	test.beforeAll( async ( { requestUtils, baseURL } ) => {
		/*
		 * `wp-env` of this project and the site of `WP_BASE_URL` must be
		 * the same site, before anything is changed.
		 */
		const { home } = seedState();

		if ( new URL( home ).origin !== new URL( baseURL ).origin ) {
			throw new Error(
				`\`wp-env\` runs on ${ home }, but \`WP_BASE_URL\` is ${ baseURL }. Run \`WP_BASE_URL=${ home } npm run screenshots\`.`
			);
		}

		pluginChanges = await isolatePlugin( requestUtils );

		seed( 'seed', 'core' );

		state = seedState();

		// Screenshots in English, `.wp-env.json` sets the site to Dutch.
		await setUserLocale( requestUtils, 'en_US' );

		// No starter patterns modal for new posts and pages.
		await requestUtils.setPreferences( 'core', {
			enableChoosePatternModal: false,
		} );

		const content = readContent( 'payment-form.html' ).replace(
			/<!-- wp:pattern \{"slug":"pronamic\/([^"]+)"\} \/-->/g,
			( match, slug ) => patternContent( slug )
		);

		pages.form = await requestUtils.createPage( {
			title: 'Order your bookcase',
			content,
			status: 'publish',
		} );
	} );

	test.afterAll( async ( { requestUtils } ) => {
		for ( const page of Object.values( pages ) ) {
			await requestUtils.rest( {
				method: 'DELETE',
				path: `/wp/v2/pages/${ page.id }`,
				params: { force: true },
			} );
		}

		seed( 'clean', 'all' );

		if ( null !== pluginChanges ) {
			await restorePlugins( requestUtils, pluginChanges );
		}

		// Back to the site language.
		await setUserLocale( requestUtils, '' );

		await requestUtils.setPreferences( 'core', {
			enableChoosePatternModal: true,
		} );
	} );

	test( '1. Payments overview', async ( { admin, page } ) => {
		await admin.visitAdminPage( 'edit.php', 'post_type=pronamic_payment' );
		await hideNotices( page );
		await removeRows( page, state.core.foreign );
		await settle( page );

		await page.screenshot( { path: screenshotPath( 1 ) } );
	} );

	test( '2. Payment details', async ( { admin, page } ) => {
		await admin.visitAdminPage(
			'post.php',
			`post=${ state.core.payment_id }&action=edit`
		);
		await hideNotices( page );
		await settle( page );

		await page.screenshot( { path: screenshotPath( 2 ) } );
	} );

	test( '3. Subscriptions overview', async ( { admin, page } ) => {
		await admin.visitAdminPage(
			'edit.php',
			'post_type=pronamic_pay_subscr'
		);
		await hideNotices( page );
		await removeRows( page, state.core.foreign );
		await settle( page );

		await page.screenshot( { path: screenshotPath( 3 ) } );
	} );

	test( '4. Subscription details', async ( { admin, page } ) => {
		await admin.visitAdminPage(
			'post.php',
			`post=${ state.core.subscription_id }&action=edit`
		);
		await hideNotices( page );

		// Down to the phases and the payments.
		await page
			.locator( '#pronamic_subscription_phases' )
			.evaluate( ( element ) =>
				window.scrollBy(
					0,
					element.getBoundingClientRect().top - 32 - 20
				)
			);

		await settle( page );

		await page.screenshot( { path: screenshotPath( 4 ) } );
	} );

	test( '5. Payment gateway configurations', async ( { admin, page } ) => {
		await admin.visitAdminPage( 'edit.php', 'post_type=pronamic_gateway' );
		await hideNotices( page );
		await removeRows( page, state.core.foreign );
		await settle( page );

		await page.screenshot( { path: screenshotPath( 5 ) } );
	} );

	test( '6. Mollie configuration with API key', async ( { admin, page } ) => {
		await admin.visitAdminPage(
			'post.php',
			`post=${ state.core.config_id }&action=edit`
		);
		await hideNotices( page );

		const apiKey = page.locator(
			'[name="_pronamic_gateway_mollie_api_key"]'
		);

		// Mask the API key, like a password field, without saving it.
		await apiKey.fill( 'test_' + '•'.repeat( 30 ) );

		// Without the focus outline.
		await apiKey.blur();

		await settle( page );

		await page.screenshot( { path: screenshotPath( 6 ) } );
	} );

	test( '7. Settings', async ( { admin, page } ) => {
		await admin.visitAdminPage( 'admin.php', 'page=pronamic_pay_settings' );
		await hideNotices( page );

		// `.wp-env.json` defines `PRONAMIC_PAY_DEBUG`, a live site does not.
		await page
			.locator( '#pronamic_pay_debug_mode' )
			.evaluate( ( element ) => {
				element.checked = false;
				element.disabled = false;
			} );

		await settle( page );

		await page.screenshot( { path: screenshotPath( 7 ) } );
	} );

	test( '8. Reports', async ( { admin, page } ) => {
		await admin.visitAdminPage( 'admin.php', 'page=pronamic_pay_reports' );
		await hideNotices( page );

		await expect( page.locator( '#chart1 canvas' ).first() ).toBeVisible();

		// No chart tooltip.
		await page.mouse.move( 700, 780 );

		await settle( page );

		await page.screenshot( { path: screenshotPath( 8 ) } );
	} );

	test( '9. Payment form in the block editor', async ( {
		admin,
		editor,
		page,
	} ) => {
		await openEditor( { admin, editor, page }, pages.form.id, {
			fixedToolbar: true,
		} );

		await editor.selectBlocks(
			editor.canvas
				.getByRole( 'document', {
					name: 'Block: Multiple-choice option',
				} )
				.first()
		);

		await editor.openDocumentSettingsSidebar();

		await settle( page );

		await page.screenshot( { path: screenshotPath( 9 ) } );
	} );

	test.describe( 'Frontend', () => {
		test.use( loggedOut );

		test( '10. Payment form on the frontend', async ( { page } ) => {
			await page.goto( pages.form.link );

			await page.getByLabel( /Doors/ ).check();
			await page.getByLabel( /Wheels/ ).check();

			await screenshotContent( page, 10 );
		} );
	} );

	test.describe( 'WooCommerce', () => {
		test.use( loggedOut );

		test.beforeAll( async ( { requestUtils } ) => {
			await activatePlugin( requestUtils, 'woocommerce/woocommerce' );

			seed( 'seed', 'woocommerce' );

			state = seedState();
		} );

		test.afterAll( async ( { requestUtils } ) => {
			seed( 'clean', 'woocommerce' );

			await deactivatePlugin( requestUtils, 'woocommerce/woocommerce' );
		} );

		test( '11. WooCommerce checkout', async ( { page, baseURL } ) => {
			test.skip(
				! state.woocommerce.checkout_block,
				'The WooCommerce checkout page has no checkout block.'
			);

			await page.goto(
				new URL(
					`?add-to-cart=${ state.woocommerce.product_id }`,
					baseURL
				).href
			);

			await page.goto( state.woocommerce.checkout_url );

			const paymentMethod = page.getByRole( 'radio', { name: /iDEAL/ } );

			await expect( paymentMethod ).toBeVisible();

			// Without the "added to your cart" notice.
			await page.addStyleTag( {
				content: `
					.wc-block-components-notices,
					.woocommerce-notices-wrapper {
						display: none !important;
					}
				`,
			} );

			await page
				.getByLabel( 'Email address' )
				.fill( 'sanne.devries@example.com' );
			await page.getByLabel( 'First name' ).fill( 'Sanne' );
			await page.getByLabel( 'Last name' ).fill( 'de Vries' );
			await page
				.getByLabel( 'Address', { exact: true } )
				.fill( 'Voorbeeldstraat 12' );
			await page.getByLabel( 'Postal code' ).fill( '1234 AB' );
			await page.getByLabel( 'City' ).fill( 'Amsterdam' );

			// Without the focus outline.
			await page.getByLabel( 'City' ).blur();

			await paymentMethod.check();

			// Down to the payment methods.
			await page
				.locator( '.wc-block-checkout__payment-method' )
				.evaluate( ( element ) =>
					element.scrollIntoView( { block: 'center' } )
				);

			await settle( page );

			await page.screenshot( { path: screenshotPath( 11 ) } );
		} );
	} );

	test.describe( 'Gravity Forms', () => {
		let available = false;

		const skipReason =
			'Gravity Forms is not installed in `wp-env`, it comes from the private `pronamic/gravityforms` repository. Screenshots 12 and 13 are skipped.';

		test.beforeAll( async ( { requestUtils } ) => {
			available = await activatePlugin(
				requestUtils,
				'gravityforms/gravityforms'
			);

			if ( ! available ) {
				return;
			}

			seed( 'seed', 'gravityforms' );

			state = seedState();
		} );

		test.afterAll( async ( { requestUtils } ) => {
			if ( ! available ) {
				return;
			}

			seed( 'clean', 'gravityforms' );

			await deactivatePlugin( requestUtils, 'gravityforms/gravityforms' );
		} );

		test( '12. Gravity Forms payment feed', async ( { page, baseURL } ) => {
			test.skip( ! available, skipReason );

			const { form_id: formId, feed_id: feedId } = state.gravityforms;

			const url = new URL(
				`wp-admin/admin.php?page=gf_edit_forms&view=settings&subview=pronamic_pay&id=${ formId }&fid=${ feedId }`,
				baseURL
			).href;

			/*
			 * `wp-env` displays PHP notices. On this page the payment method
			 * field loads its feeds, and with that translations, before
			 * `init`. Remove that notice from the start of the response, it
			 * also puts the browser in quirks mode. For the same reason not
			 * with `admin.visitAdminPage()`, that fails on PHP notices.
			 */
			await page.route( url, async ( route ) => {
				const response = await route.fetch();

				const body = await response.text();

				await route.fulfill( {
					response,
					body: body.slice(
						Math.max( 0, body.indexOf( '<!DOCTYPE' ) )
					),
				} );
			} );

			await page.goto( url );
			await hideNotices( page );

			// Gravity Forms moves the admin menu down for its hidden notice bar.
			await page.addStyleTag( {
				content: `
					#adminmenuback,
					#adminmenuwrap {
						margin-top: 0 !important;
					}
				`,
			} );

			await settle( page );

			await page.screenshot( { path: screenshotPath( 12 ) } );
		} );

		test.describe( 'Frontend', () => {
			test.use( loggedOut );

			test( '13. Gravity Forms form', async ( { page } ) => {
				test.skip( ! available, skipReason );

				await page.goto( state.gravityforms.page_url );

				await screenshotContent( page, 13 );
			} );
		} );
	} );
} );
