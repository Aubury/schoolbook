/* global easy_wp_smtp_recommendations, easy_wp_smtp */

/**
 * @param easy_wp_smtp_recommendations.plugin_page.activate_now
 * @param easy_wp_smtp_recommendations.plugin_page.activated
 * @param easy_wp_smtp_recommendations.plugin_page.activated_pro
 * @param easy_wp_smtp_recommendations.plugin_page.activating
 * @param easy_wp_smtp_recommendations.plugin_page.installing
 */

'use strict';

const EasyWPSMTPRecommendations = {};

/**
 * Plugin recommendation page.
 *
 * @since 2.15.0
 */
EasyWPSMTPRecommendations.plugin_page = ( function( document, window, $ ) {

	/**
	 * Elements.
	 *
	 * @since 2.15.0
	 *
	 * @type {object}
	 */
	let el = {};

	/**
	 * Public functions and properties.
	 *
	 * @since 2.15.0
	 *
	 * @type {object}
	 */
	const app = {

		/**
		 * Start the engine.
		 *
		 * @since 2.15.0
		 */
		init: () => {
			$( app.ready );
		},

		/**
		 * Document ready.
		 *
		 * @since 2.15.0
		 */
		ready: () => {
			app.initVars();
			app.events();
		},

		/**
		 * Init variables.
		 *
		 * @since 2.15.0
		 */
		initVars: () => {
			el = {
				$stepInstall:    $( 'section.step-install' ),
				$stepInstallNum: $( 'section.step-install .num img' ),
				$stepSetup:      $( 'section.step-setup' ),
				$stepSetupNum:   $( 'section.step-setup .num img' ),
				$stepResult:      $( 'section.step-result' ),
				$stepResultNum:   $( 'section.step-result .num img' ),
			};
		},

		/**
		 * Register JS events.
		 *
		 * @since 2.15.0
		 */
		events: () => {

			// Step the 'Install' button click.
			el.$stepInstall.on( 'click', 'button', app.stepInstallClick );

			// Step 'Setup' button click.
			el.$stepSetup.on( 'click', 'button', app.gotoURL );

			// Step the 'Addon' button click.
			el.$stepResult.on( 'click', 'button', app.gotoURL );
		},

		/**
		 * Step the 'Install' button click.
		 *
		 * @since 2.15.0
		 *
		 * @param {Event} e Event object.
		 */
		stepInstallClick: ( e ) => {
			const $btn = $( e.currentTarget );

			if ( window.EasyWPSMTP.Admin.Settings.pluginInstall.takeManualRoute( $btn ) ) {
				return;
			}

			if ( $btn.hasClass( 'disabled' ) ) {
				return;
			}

			const action = $btn.attr( 'data-action' );
			const originalLabel = $btn.html();

			let task = '';

			switch ( action ) {
				case 'activate':
					task = 'about_plugin_activate';
					$btn.html( easy_wp_smtp_recommendations.plugin_page.activating );
					break;

				case 'install':
					task = 'about_plugin_install';
					$btn.html( easy_wp_smtp_recommendations.plugin_page.installing );
					break;

				default:
					return;
			}

			$btn.addClass( 'disabled' );
			app.showSpinner( el.$stepInstallNum );

			const plugin = $btn.attr( 'data-plugin' );

			const data = {
				action: 'easy_wp_smtp_ajax',
				task,
				nonce : easy_wp_smtp.nonce,
				plugin,
				source: 'recommendations',
			};
			$.post( easy_wp_smtp.ajax_url, data )
				.done( function( res ) {
					app.stepInstallDone( res, $btn, action, originalLabel );
				} )
				.always( function() {
					app.hideSpinner( el.$stepInstallNum );
				} );
		},

		/**
		 * Done part of the step 'Install'.
		 *
		 * @since 2.15.0
		 *
		 * @param {object} res           Result of $.post() query.
		 * @param {jQuery} $btn          Button.
		 * @param {string} action        Action (for more info look at the app.stepInstallClick() function).
		 * @param {string} originalLabel The button label to restore on failure.
		 */
		stepInstallDone: ( res, $btn, action, originalLabel ) => { // eslint-disable-line complexity
			const provider = $btn.data( 'provider' );

			if ( 'install' === action && res.success && ! res.data.is_activated ) {
				$btn
					.removeClass( 'grey disabled' )
					.html( easy_wp_smtp_recommendations.plugin_page.activate_now )
					.attr( 'data-action', 'activate' )
					.attr( 'data-control', 'activate_partner_plugin' )
					.attr( 'data-plugin', res.data.basename );

				return;
			}

			if ( res.success ) {
				el.$stepInstallNum.attr( 'src', el.$stepInstallNum.attr( 'src' ).replace( 'step-1.', 'complete.' ) );
				$btn.addClass( 'grey' ).removeClass( 'button-primary' ).html( easy_wp_smtp_recommendations.plugin_page.activated );
				app.stepInstallPluginStatus( provider );
			} else {
				const settings = window.EasyWPSMTP.Admin.Settings,
					manualUrl = settings.extractAjaxManualUrl( res ),
					fallbackMsg = settings.pluginInstall.fallbackError( 'activate' === action );

				$btn.removeClass( 'grey disabled' ).html( originalLabel );

				settings.pluginInstall.offerManualRoute( $btn, manualUrl );
				settings.pluginInstall.showErrorModal( settings.extractAjaxError( res, fallbackMsg ), manualUrl );
			}
		},

		/**
		 * Callback for step 'Install' completion.
		 *
		 * @since 2.15.0
		 *
		 * @param {string} plugin Plugin name.
		 */
		stepInstallPluginStatus: ( plugin ) => {
			const data = {
				action: 'easy_wp_smtp_page_check_' + plugin + '_status',
				nonce: easy_wp_smtp.nonce,
				provider: plugin,
			};
			$.post( easy_wp_smtp.ajax_url, data ).done( app.stepInstallPluginStatusDone );
		},

		/**
		 * Done part of the callback for step 'Install' completion.
		 *
		 * @since 2.15.0
		 *
		 * @param {object} res Result of $.post() query.
		 */
		stepInstallPluginStatusDone: ( res ) => {
			if ( ! res.success ) {
				return;
			}

			el.$stepSetup.removeClass( 'grey' );
			el.$stepSetupBtn = el.$stepSetup.find( 'button' );

			if ( res.data.setup_status > 0 ) {
				el.$stepSetupNum.attr( 'src', el.$stepSetupNum.attr( 'src' ).replace( 'step-2.svg', 'complete.svg' ) );
				el.$stepResult.removeClass( 'grey' );
				el.$stepResultBtn = el.$stepResult.find( 'button' );

				if ( res.data.license_level === 'pro' && res.data.result_status === true ) {
					el.$stepResultBtn.html( easy_wp_smtp_recommendations.plugin_page.activated_pro );
					el.$stepResultNum.attr( 'src', el.$stepResultNum.attr( 'src' ).replace( 'step-3.svg', 'complete.svg' ) );
				} else {
					el.$stepResultBtn.attr( 'data-url', res.data.step3_button_url );
					el.$stepResultBtn.removeClass( 'grey disabled' ).addClass( 'button-primary' );
				}
			} else {
				el.$stepSetupBtn.removeClass( 'grey disabled' ).addClass( 'button-primary' );
			}
		},

		/**
		 * Go to URL.
		 *
		 * @since 2.15.0
		 *
		 * @param {Event} e Event object.
		 */
		gotoURL: ( e ) => { // eslint-disable-line no-unused-vars
			const $btn = $( e.currentTarget ),
				url = $btn.attr( 'data-url' );

			if ( $btn.hasClass( 'disabled' ) || ! url ) {
				return;
			}

			window.open( url, '_blank' );
		},

		/**
		 * Show spinner.
		 *
		 * @since 2.15.0
		 *
		 * @param {jQuery} $el Element.
		 */
		showSpinner: ( $el ) => {
			$el.siblings( 'i.loader' ).removeClass( 'hidden' );
		},

		/**
		 * Hide spinner.
		 *
		 * @since 2.15.0
		 *
		 * @param {jQuery} $el Element.
		 */
		hideSpinner: ( $el ) => {
			$el.show();
			$el.siblings( 'i.loader' ).addClass( 'hidden' );
		},
	};

	// Provide public access to functions and properties.
	return app;
}( document, window, jQuery ) );

// Initialize.
EasyWPSMTPRecommendations.plugin_page.init();
