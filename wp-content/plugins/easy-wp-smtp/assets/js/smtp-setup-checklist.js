/* global easy_wp_smtp, EasyWPSMTP */

/**
 * Easy WP SMTP Setup Checklist.
 *
 * @since 2.16.0
 */

'use strict';

const EasyWPSMTPSetupChecklist = window.EasyWPSMTPSetupChecklist || ( function( document, window, $ ) {

	/**
	 * Public functions and properties.
	 *
	 * @since 2.16.0
	 *
	 * @type {object}
	 */
	const app = {

		/**
		 * Collapsible block selector (checklist sections and promo cards).
		 *
		 * @since 2.16.0
		 *
		 * @type {string}
		 */
		blockSelector: '.esmtp-setup-checklist-section, .esmtp-setup-checklist-promo',

		/**
		 * Block header selector.
		 *
		 * @since 2.16.0
		 *
		 * @type {string}
		 */
		headerSelector: '.esmtp-setup-checklist-section__header, .esmtp-setup-checklist-promo__header',

		/**
		 * Collapse toggle selector.
		 *
		 * @since 2.16.0
		 *
		 * @type {string}
		 */
		toggleSelector: '.esmtp-setup-checklist-section__toggle, .esmtp-setup-checklist-promo__toggle',

		/**
		 * Initialize.
		 *
		 * @since 2.16.0
		 */
		init() {
			$( app.ready );
		},

		/**
		 * Document ready.
		 *
		 * @since 2.16.0
		 */
		ready() {
			app.events();
		},

		/**
		 * Bind events.
		 *
		 * @since 2.16.0
		 */
		events() {
			$( document )
				.on( 'click', app.headerSelector, app.toggleBlock )
				.on( 'click', '.esmtp-setup-checklist-dismiss', app.confirmDismiss )
				.on( 'click', '.js-esmtp-plugin-install, .esmtp-setup-checklist-item__button[data-action="install-plugin"], .esmtp-setup-checklist-item__button[data-action="activate-plugin"]', app.installPlugin )
				.on( 'click', '.esmtp-setup-checklist-item__button[data-action="usage-tracking-optin"]', app.usageTrackingOptin )
				.on( 'click', '.esmtp-setup-checklist-item__button[data-action="subscribe"]', app.subscribeNewsletter );
		},

		/**
		 * Collapse or expand a block when its header is clicked.
		 *
		 * @since 2.16.0
		 */
		toggleBlock() {
			const $header = $( this );
			const $block = $header.closest( app.blockSelector );

			if ( ! $block.length ) {
				return;
			}

			const isCollapsed = $block.toggleClass( 'is-collapsed' ).hasClass( 'is-collapsed' );

			$header
				.find( app.toggleSelector )
				.attr( 'aria-expanded', isCollapsed ? 'false' : 'true' );
		},

		/**
		 * Confirm dismissing the checklist, then dismiss it.
		 *
		 * @since 2.16.0
		 *
		 * @param {Event} event Click event.
		 */
		confirmDismiss( event ) {
			event.preventDefault();

			const strings = ( window.easy_wp_smtp_setup_checklist || {} ).dismiss || {};

			$.confirm( {
				title: strings.title,
				content: strings.content,
				icon: EasyWPSMTP.Admin.Settings.getModalIcon( 'exclamation-triangle-orange' ),
				type: 'orange',
				buttons: {
					confirm: {
						text: strings.confirm,
						btnClass: 'btn-confirm',
						keys: [ 'enter' ],
						action() {
							app.dismiss();
						},
					},
					cancel: {
						text: strings.cancel,
						btnClass: 'btn-cancel',
						keys: [ 'esc' ],
					},
				},
			} );
		},

		/**
		 * Send the dismiss request and redirect on success.
		 *
		 * @since 2.16.0
		 */
		dismiss() {
			const l10n = window.easy_wp_smtp_setup_checklist || {};

			$.post( l10n.ajax_url, {
				action: 'easy_wp_smtp_setup_checklist_dismiss',
				nonce: easy_wp_smtp.nonce,
			} )
				.done( ( response ) => {
					if ( response && response.success && response.data && response.data.redirect_url ) {
						window.location = response.data.redirect_url;

						return;
					}

					app.dismissFailed();
				} )
				.fail( app.dismissFailed );
		},

		/**
		 * Warn the user when the dismiss request fails (nonce, capability, or network).
		 *
		 * @since 2.16.0
		 */
		dismissFailed() {
			const strings = ( window.easy_wp_smtp_setup_checklist || {} ).dismiss || {};

			app.showError( strings.error );
		},

		/**
		 * Install or activate a plugin in place via the checklist's single install endpoint.
		 *
		 * @since 2.16.0
		 *
		 * @param {Event} event Click event.
		 */
		installPlugin( event ) {
			event.preventDefault();

			const $link = $( this );

			if ( EasyWPSMTP.Admin.Settings.pluginInstall.takeManualRoute( $link ) ) {
				return;
			}

			const action = $link.attr( 'data-action' );

			if ( ( action !== 'install-plugin' && action !== 'activate-plugin' ) || $link.hasClass( 'is-loading' ) ) {
				return;
			}

			const l10n = window.easy_wp_smtp_setup_checklist || {};
			const strings = app.getStrings();
			const originalText = $link.text();

			$link
				.addClass( 'is-loading' )
				.text( action === 'activate-plugin' ? strings.activating : strings.installing );

			$.post( l10n.ajax_url, {
				action: 'easy_wp_smtp_setup_checklist_install_plugin',
				nonce: easy_wp_smtp.nonce,
				plugin: $link.attr( 'data-plugin' ) || '',
				source: l10n.source || 'setup_checklist',
			} )
				.done( ( response ) => {
					if ( ! response || ! response.success ) {
						app.installPluginFailed( $link, response, originalText, action );

						return;
					}

					if ( $link.attr( 'data-reload' ) ) {
						window.location.reload();

						return;
					}

					$link.removeClass( 'is-loading' );

					if ( response.data && ! response.data.activated ) {
						app.markInstalledInactive( $link );

						return;
					}

					app.markInstalled( $link );
				} )
				.fail( ( jqXHR ) => app.installPluginFailed( $link, jqXHR && jqXHR.responseJSON, originalText, action ) );
		},

		/**
		 * Revert the link to its original label and surface the error when a request fails.
		 *
		 * @since 2.16.0
		 *
		 * @param {jQuery} $link        The clicked link.
		 * @param {object} response     AJAX error payload, when available.
		 * @param {string} originalText The link label to restore.
		 * @param {string} action       The data-action the link carried.
		 */
		installPluginFailed( $link, response, originalText, action ) {
			const settings  = EasyWPSMTP.Admin.Settings;
			const manualUrl = settings.extractAjaxManualUrl( response );
			const fallback  = settings.pluginInstall.fallbackError( action === 'activate-plugin' );

			$link
				.removeClass( 'is-loading' )
				.text( originalText );

			settings.pluginInstall.offerManualRoute( $link, manualUrl );

			app.showError( settings.extractAjaxError( response, fallback ), manualUrl );
		},

		/**
		 * Swap a promo link into its installed-but-inactive state, which is where an
		 * install by a user who may not activate leaves the plugin.
		 *
		 * @since 2.16.0
		 *
		 * @param {jQuery} $link The link to update.
		 */
		markInstalledInactive( $link ) {
			$link
				.attr( 'data-action', 'activate-plugin' )
				.text( app.getStrings().activate || '' );
		},

		/**
		 * Swap a promo link into its installed state.
		 *
		 * @since 2.16.0
		 *
		 * @param {jQuery} $link The link to update.
		 */
		markInstalled( $link ) {
			const strings = app.getStrings();

			$link
				.addClass( 'is-active' )
				.attr( 'data-action', 'active' )
				.removeAttr( 'data-plugin' )
				.html( ( strings.installed || '' ) + '<i class="esmtp:icon-[fa6-regular--circle-check] esmtp:w-[12px] esmtp:h-[12px]" aria-hidden="true"></i>' );
		},

		/**
		 * Opt into usage tracking from the checklist.
		 *
		 * @since 2.16.0
		 *
		 * @param {Event} event Click event.
		 */
		usageTrackingOptin( event ) {
			event.preventDefault();

			const $button = $( this );

			if ( $button.hasClass( 'easy-wp-smtp-btn--loading' ) ) {
				return;
			}

			$button.addClass( 'easy-wp-smtp-btn--loading' );

			$.post( easy_wp_smtp.ajax_url, {
				action: 'easy_wp_smtp_setup_checklist_usage_tracking_optin',
				nonce: easy_wp_smtp.nonce,
			} )
				.done( ( response ) => {
					if ( ! response || ! response.success ) {
						app.itemActionFailed( $button, response );

						return;
					}

					window.location.reload();
				} )
				.fail( ( jqXHR ) => app.itemActionFailed( $button, jqXHR && jqXHR.responseJSON ) );
		},

		/**
		 * Subscribe to Smart Recommendations from the checklist.
		 *
		 * @since 2.16.0
		 *
		 * @param {Event} event Click event.
		 */
		subscribeNewsletter( event ) {
			event.preventDefault();

			const $button = $( this );

			if ( $button.hasClass( 'easy-wp-smtp-btn--loading' ) ) {
				return;
			}

			const email = $button.closest( '.esmtp-setup-checklist-item' ).find( '.js-esmtp-setup-checklist-newsletter-email' ).val() || '';

			$button.addClass( 'easy-wp-smtp-btn--loading' );

			$.post( easy_wp_smtp.ajax_url, {
				action: 'easy_wp_smtp_setup_checklist_subscribe',
				nonce: easy_wp_smtp.nonce,
				email,
			} )
				.done( ( response ) => {
					if ( ! response || ! response.success ) {
						app.itemActionFailed( $button, response );

						return;
					}

					window.location.reload();
				} )
				.fail( ( jqXHR ) => app.itemActionFailed( $button, jqXHR && jqXHR.responseJSON ) );
		},

		/**
		 * Revert a busy button and surface the error when an item action request fails.
		 *
		 * @since 2.16.0
		 *
		 * @param {jQuery} $button  The clicked button.
		 * @param {object} response AJAX error payload, when available.
		 */
		itemActionFailed( $button, response ) {
			const l10n = window.easy_wp_smtp_setup_checklist || {};

			$button.removeClass( 'easy-wp-smtp-btn--loading' );

			app.showError( EasyWPSMTP.Admin.Settings.extractAjaxError( response, l10n.error ) );
		},

		/**
		 * The localized plugin action strings.
		 *
		 * @since 2.16.0
		 *
		 * @returns {object} Plugin action strings, or an empty object when unavailable.
		 */
		getStrings() {
			return ( window.easy_wp_smtp_setup_checklist || {} ).plugins || {};
		},

		/**
		 * Show the error modal, reusing the main admin module's shared one.
		 *
		 * @since 2.16.0
		 *
		 * @param {string} message   Message to display.
		 * @param {string} manualUrl Optional plugin page to offer as the manual route.
		 */
		showError( message, manualUrl ) {
			EasyWPSMTP.Admin.Settings.pluginInstall.showErrorModal( message, manualUrl );
		},
	};

	return app;
}( document, window, jQuery ) );

EasyWPSMTPSetupChecklist.init();
