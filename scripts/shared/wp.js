/**
 * WordPress helpers for the screenshots.
 *
 * They run Playwright against `wp-env` with the fixtures of
 * `@wordpress/e2e-test-utils-playwright`.
 */
const path = require( 'path' );
const { execFileSync } = require( 'child_process' );

const root = path.join( __dirname, '../..' );

/*
 * The build, not the `-dev` source: only `composer build` compiles the
 * Pronamic Forms blocks.
 */
const plugin = 'pronamic-ideal/pronamic-ideal';

// Plugins that stay active, the others in `.wp-env.json` clutter the admin.
const keepActive = [ plugin, 'wp-env-quick-login/pronamic-wp-env-quick-login' ];

/*
 * The seed script is not part of the build, so run it from the `-dev`
 * mapping of the source in `.wp-env.json`.
 */
const seedFile =
	'wp-content/plugins/pronamic-ideal-dev/scripts/screenshots/seed.php';

/**
 * Set the status of a plugin.
 *
 * @param {Object} requestUtils Request utils.
 * @param {string} slug         Plugin, for example `woocommerce/woocommerce`.
 * @param {string} status       Status, `active` or `inactive`.
 * @return {Promise<Object>} Plugin.
 */
function setPluginStatus( requestUtils, slug, status ) {
	return requestUtils.rest( {
		method: 'POST',
		path: `/wp/v2/plugins/${ slug }`,
		data: { status },
	} );
}

/**
 * Activate a plugin, if it is installed.
 *
 * @param {Object} requestUtils Request utils.
 * @param {string} slug         Plugin, for example `woocommerce/woocommerce`.
 * @return {Promise<boolean>} False if the plugin is not installed.
 */
async function activatePlugin( requestUtils, slug ) {
	try {
		await setPluginStatus( requestUtils, slug, 'active' );
	} catch ( error ) {
		if ( 'rest_plugin_not_found' === error.code ) {
			return false;
		}

		throw error;
	}

	return true;
}

/**
 * Deactivate a plugin.
 *
 * @param {Object} requestUtils Request utils.
 * @param {string} slug         Plugin, for example `woocommerce/woocommerce`.
 * @return {Promise<void>}
 */
async function deactivatePlugin( requestUtils, slug ) {
	await setPluginStatus( requestUtils, slug, 'inactive' );
}

/**
 * Deactivate the other plugins and activate the plugin.
 *
 * The other plugins go first: the `-dev` source and the build can't be
 * active at the same time.
 *
 * @param {Object} requestUtils Request utils.
 * @return {Promise<{deactivated: string[], wasActive: boolean}>} What changed, for `restorePlugins()`.
 */
async function isolatePlugin( requestUtils ) {
	const plugins = await requestUtils.rest( {
		path: '/wp/v2/plugins',
		params: { status: 'active' },
	} );

	const active = plugins.map( ( item ) =>
		item.plugin.replace( /\.php$/, '' )
	);

	const deactivated = active.filter(
		( item ) => ! keepActive.includes( item )
	);

	for ( const item of deactivated ) {
		await deactivatePlugin( requestUtils, item );
	}

	const wasActive = active.includes( plugin );

	if ( ! wasActive && ! ( await activatePlugin( requestUtils, plugin ) ) ) {
		throw new Error(
			`Plugin ${ plugin } not found, run \`composer build\` first.`
		);
	}

	return { deactivated, wasActive };
}

/**
 * Restore the plugins that `isolatePlugin()` changed.
 *
 * @param {Object}   requestUtils        Request utils.
 * @param {Object}   changes             Changes of `isolatePlugin()`.
 * @param {string[]} changes.deactivated Deactivated plugins.
 * @param {boolean}  changes.wasActive   Whether the plugin was active.
 * @return {Promise<void>}
 */
async function restorePlugins( requestUtils, { deactivated, wasActive } ) {
	if ( ! wasActive ) {
		await deactivatePlugin( requestUtils, plugin );
	}

	for ( const item of deactivated ) {
		await activatePlugin( requestUtils, item );
	}
}

/**
 * Set the admin language of the current user.
 *
 * @param {Object} requestUtils Request utils.
 * @param {string} locale       Locale, empty for the site language.
 * @return {Promise<void>}
 */
async function setUserLocale( requestUtils, locale ) {
	await requestUtils.rest( {
		method: 'POST',
		path: '/wp/v2/users/me',
		data: { locale },
	} );
}

/**
 * Run the seed script with WP-CLI in `wp-env`.
 *
 * @param {...string} args Command and part, see `scripts/screenshots/seed.php`.
 * @return {string} Output.
 */
function seed( ...args ) {
	return execFileSync(
		'npx',
		[ 'wp-env', 'run', 'cli', 'wp', 'eval-file', seedFile, ...args ],
		{
			cwd: root,
			encoding: 'utf8',
			maxBuffer: 64 * 1024 * 1024,
			stdio: [ 'ignore', 'pipe', 'pipe' ],
		}
	);
}

/**
 * Seed state: the site URL and the IDs and URLs of the demo data.
 *
 * @return {Object} State.
 */
function seedState() {
	// PHP notices and the `wp-env` status lines surround the JSON.
	const line = seed( 'state' )
		.split( '\n' )
		.find( ( item ) => /^\{.*\}$/.test( item.trim() ) );

	if ( undefined === line ) {
		throw new Error( 'No seed state, is `wp-env` running?' );
	}

	return JSON.parse( line );
}

/**
 * CSS that hides the admin bar in the fullscreen editor.
 *
 * WordPress 7.1 keeps the admin bar visible in fullscreen mode.
 */
const hideAdminBarCss = `
	#wpadminbar { display: none !important; }
	html.wp-toolbar { padding-top: 0 !important; }
	.interface-interface-skeleton { top: 0 !important; }
`;

/**
 * Open the editor in fullscreen mode.
 *
 * @param {Object}      fixtures        Test fixtures.
 * @param {Object}      fixtures.admin  Admin utils.
 * @param {Object}      fixtures.editor Editor utils.
 * @param {Object}      fixtures.page   Page.
 * @param {number|null} postId          Post ID, `null` for a new post.
 * @param {Object}      corePreferences Editor preferences, e.g. `fixedToolbar`.
 * @return {Promise<void>}
 */
async function openEditor(
	{ admin, editor, page },
	postId,
	corePreferences = {}
) {
	if ( null === postId ) {
		await admin.createNewPost( { fullscreenMode: true } );
	} else {
		await admin.editPost( postId );
		await editor.setPreferences( 'core/edit-post', {
			fullscreenMode: true,
		} );
	}

	await editor.setPreferences( 'core', {
		fixedToolbar: false,
		...corePreferences,
	} );

	await page.addStyleTag( { content: hideAdminBarCss } );
}

/**
 * Give fonts and previews a moment to finish rendering.
 *
 * @param {import('@playwright/test').Page} page Page.
 * @return {Promise<void>}
 */
async function settle( page ) {
	await page.evaluate( () => document.fonts.ready );
	await page.waitForTimeout( 1000 );
}

/**
 * Hide admin notices and pointers.
 *
 * The license notice of Pronamic Pay has no `notice` class and the tour
 * shows pointers in the first day after the installation.
 *
 * @param {import('@playwright/test').Page} page Page.
 * @return {Promise<void>}
 */
async function hideNotices( page ) {
	await page.addStyleTag( {
		content: `
			#wpbody-content :is( .notice, div.error, div.updated, .update-nag ),
			.wp-pointer {
				display: none !important;
			}
		`,
	} );
}

/**
 * Remove rows from a list table.
 *
 * For the configurations, payments and subscriptions that were already in
 * the `wp-env` site.
 *
 * @param {import('@playwright/test').Page} page    Page.
 * @param {number[]}                        postIds Post IDs.
 * @return {Promise<void>}
 */
async function removeRows( page, postIds ) {
	await page.evaluate( ( ids ) => {
		for ( const id of ids ) {
			document.getElementById( `post-${ id }` )?.remove();
		}
	}, postIds );
}

module.exports = {
	plugin,
	activatePlugin,
	deactivatePlugin,
	isolatePlugin,
	restorePlugins,
	setUserLocale,
	seed,
	seedState,
	hideAdminBarCss,
	openEditor,
	settle,
	hideNotices,
	removeRows,
};
