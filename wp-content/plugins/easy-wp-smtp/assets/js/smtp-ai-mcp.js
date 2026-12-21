'use strict';

var EasyWPSMTP = window.EasyWPSMTP || {};
EasyWPSMTP.Admin = EasyWPSMTP.Admin || {};

/**
 * Easy WP SMTP Admin area AI MCP module.
 *
 * @since 2.15.0
 */
EasyWPSMTP.Admin.AiMcp = EasyWPSMTP.Admin.AiMcp || ( function( document, window, $ ) {

	/**
	 * Public functions and properties.
	 *
	 * @since 2.15.0
	 *
	 * @type {object}
	 */
	var app = {

		/**
		 * Start the engine. DOM is not ready yet, use only to init something.
		 *
		 * @since 2.15.0
		 */
		init: function() {

			$( app.ready );
		},

		/**
		 * DOM is fully loaded.
		 *
		 * @since 2.15.0
		 */
		ready: function() {

			app.events();
		},

		/**
		 * Bind events.
		 *
		 * @since 2.15.0
		 */
		events: function() {

			$( document )
				.on( 'click', '.easy-wp-smtp-ai-mcp-wpvibe-button[data-action="install"]', app.onInstallClick )
				.on( 'click', '.easy-wp-smtp-ai-mcp-wpvibe-button[data-action="activate"]', app.onActivateClick )
				.on( 'change', '.js-easy-wp-smtp-ai-mcp-write-toggle', app.onWriteToggleChange );
		},

		/**
		 * POST to the Easy WP SMTP admin-ajax dispatcher with the nonce attached.
		 *
		 * @since 2.15.0
		 *
		 * @param {object} extra Task-specific fields merged into the request.
		 *
		 * @returns {object} The jQuery jqXHR promise.
		 */
		post: function( extra ) {

			var data = $.extend( {
				action: 'easy_wp_smtp_ajax',
				nonce: window.easy_wp_smtp.nonce,
			}, extra || {} );

			return $.post( window.easy_wp_smtp.ajax_url, data );
		},

		/**
		 * Write access toggle: save the new state, reverting the toggle if the save fails.
		 *
		 * @since 2.16.0
		 *
		 * @param {object} event The change event.
		 */
		onWriteToggleChange: function( event ) {

			var $toggle   = $( event.currentTarget );
			var isEnabled = $toggle.is( ':checked' );
			var settings  = EasyWPSMTP.Admin.Settings;

			$toggle.prop( 'disabled', true );

			app.post( { task: 'ai_mcp_write_toggle', enabled: isEnabled ? 1 : 0 } )
				.done( function( response ) {

					if ( response && response.success ) {
						return;
					}

					$toggle.prop( 'checked', ! isEnabled );
					settings.pluginInstall.showErrorModal( settings.extractAjaxError( response, window.easy_wp_smtp.ai_mcp_write_save_error ) );
				} )
				.fail( function( xhr ) {

					$toggle.prop( 'checked', ! isEnabled );
					settings.pluginInstall.showErrorModal( settings.extractAjaxError( xhr ? xhr.responseJSON : null, window.easy_wp_smtp.ai_mcp_write_save_error ) );
				} )
				.always( function() {

					$toggle.prop( 'disabled', false );
				} );
		},

		/**
		 * Install button: install & activate WPVibe, then reload.
		 *
		 * @since 2.15.0
		 *
		 * @param {object} event The click event.
		 */
		onInstallClick: function( event ) {

			event.preventDefault();

			app.runInstallerTask( $( event.currentTarget ), 'about_plugin_install', 'ai_mcp' );
		},

		/**
		 * Activate button: activate WPVibe, then reload.
		 *
		 * @since 2.15.0
		 *
		 * @param {object} event The click event.
		 */
		onActivateClick: function( event ) {

			event.preventDefault();

			app.runInstallerTask( $( event.currentTarget ), 'about_plugin_activate', 'ai_mcp' );
		},

		/**
		 * Run an install/activate task, then reload on success or surface an
		 * inline error on failure. A reload lets PHP re-render the next state's
		 * CTA. WP returns logical failures with HTTP 200 + success:false, so a
		 * failed task lands in .done and must be checked explicitly.
		 *
		 * @since 2.15.0
		 *
		 * @param {object} $button Button element that was clicked.
		 * @param {string} task    AJAX task — install or activate.
		 * @param {string} source  Originating screen sent with the request.
		 */
		runInstallerTask: function( $button, task, source ) {

			if ( EasyWPSMTP.Admin.Settings.pluginInstall.takeManualRoute( $button ) ) {
				return;
			}

			app.setLoading( $button );

			app.post( { task: task, plugin: $button.data( 'plugin' ), source: source } )
				.done( function( response ) {

					if ( response && response.success ) {
						window.location.reload();
						return;
					}

					// Install partially succeeded (installed but activation failed):
					// the plugin state changed, so reload to render the activate CTA.
					if ( task === 'about_plugin_install' && response && response.data && response.data.basename ) {
						window.location.reload();
						return;
					}

					app.showError( $button, response, task );
				} )
				.fail( function( xhr ) {

					app.showError( $button, xhr ? xhr.responseJSON : null, task );
				} );
		},

		/**
		 * Show the loading spinner on the button.
		 *
		 * @since 2.15.0
		 *
		 * @param {object} $button Button element.
		 */
		setLoading: function( $button ) {

			$button
				.addClass( 'easy-wp-smtp-btn--loading' )
				.prop( 'disabled', true );
		},

		/**
		 * Restore the button to its initial state and explain what went wrong.
		 *
		 * @since 2.15.0
		 *
		 * @param {object}      $button  Button element.
		 * @param {object|null} response AJAX error payload, when available.
		 * @param {string}      task     AJAX task that failed.
		 */
		showError: function( $button, response, task ) {

			$button
				.removeClass( 'easy-wp-smtp-btn--loading' )
				.prop( 'disabled', false );

			var settings  = EasyWPSMTP.Admin.Settings;
			var manualUrl = settings.extractAjaxManualUrl( response );

			settings.pluginInstall.offerManualRoute( $button, manualUrl );

			settings.pluginInstall.showErrorModal(
				settings.extractAjaxError( response, settings.pluginInstall.fallbackError( task === 'about_plugin_activate' ) ),
				manualUrl
			);
		},
	};

	return app;
}( document, window, jQuery ) );

EasyWPSMTP.Admin.AiMcp.init();
