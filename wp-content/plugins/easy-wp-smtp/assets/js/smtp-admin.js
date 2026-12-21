/* globals easy_wp_smtp, jconfirm, ajaxurl */
'use strict';

var EasyWPSMTP = window.EasyWPSMTP || {};
EasyWPSMTP.Admin = EasyWPSMTP.Admin || {};

/**
 * Easy WP SMTP Admin area module.
 *
 * @since 2.0.0
 */
EasyWPSMTP.Admin.Settings = EasyWPSMTP.Admin.Settings || ( function( document, window, $ ) {

	/**
	 * Public functions and properties.
	 *
	 * @since 2.0.0
	 *
	 * @type {object}
	 */
	var app = {

		/**
		 * State attribute showing if one of the plugin settings
		 * changed and was not yet saved.
		 *
		 * @since 2.0.0
		 *
		 * @type {boolean}
		 */
		pluginSettingsChanged: false,

		/**
		 * Start the engine. DOM is not ready yet, use only to init something.
		 *
		 * @since 2.0.0
		 */
		init: function() {

			// Do that when DOM is ready.
			$( app.ready );
		},

		/**
		 * DOM is fully loaded.
		 *
		 * @since 2.0.0
		 */
		ready: function() {

			app.pageHolder = $( '.easy-wp-smtp-tab-settings' );

			app.settingsForm = $( '.easy-wp-smtp-connection-settings-form' );

			// If there are screen options we have to move them.
			if( $( '#screen-meta-links' ).length > 0 ) {
				$( '#screen-meta-links, #screen-meta' ).prependTo( '#easy-wp-smtp-header-temp' );
				$( '#screen-meta-links' ).show();
			}

			app.bindActions();
			var removableQueryParams = [ 'sendlayer_quick_connect_result', 'sendlayer_quick_connect_disconnect_result', 'easy_wp_smtp_upgraded', 'success' ];

			if ( ! $( '.easy-wp-smtp-tab-tools-debug-events' ).length ) {
				removableQueryParams.push( 'debug_event_id' );
			}

			app.cleanQueryParams( removableQueryParams );

			app.setJQueryConfirmDefaults();

			app.upgradeModal.init();

			// Clear Debug Log handler.
			$( '#easy-wp-smtp-clean-debug-log' ).click( function( e ) {
				e.preventDefault();

				var $btn = $( this );

				$.confirm( {
					backgroundDismiss: false,
					escapeKey: true,
					animationBounce: 1,
					type: 'orange',
					icon: app.getModalIcon( 'exclamation-triangle-orange' ),
					title: easy_wp_smtp.heads_up_title,
					content: easy_wp_smtp.clear_debug_log,
					buttons: {
						confirm: {
							text: easy_wp_smtp.yes_text,
							btnClass: 'btn-confirm',
							keys: [ 'enter' ],
							action: function() {
								$btn.addClass( 'easy-wp-smtp-btn--loading' );

								jQuery.ajax( {
									url: ajaxurl,
									type: "post",
									data: {action: "swpsmtp_clear_log", nonce: easy_wp_smtp.nonce}
								} ).done( function( data ) {
									var message, icon, type;

									if ( data === '1' ) {
										message = easy_wp_smtp.debug_log_cleared;
										icon = 'check-circle-green';
										type = 'green';
									} else {
										message = easy_wp_smtp.error_occurred + ' ' + data;
										icon = 'times-circle-red';
										type = 'red';
									}

									app.displayAlertModal( message, icon, type );
									$btn.removeClass( 'easy-wp-smtp-btn--loading' );
								} );
							}
						},
						cancel: {
							text: easy_wp_smtp.cancel_text,
							btnClass: 'btn-cancel',
						}
					}
				} );
			} );
		},

		/**
		 * Process all generic actions/events, mostly custom that were fired by our API.
		 *
		 * @since 2.0.0
		 */
		bindActions: function() {

			app.mailers.sendlayer.bindActions();
			app.mailers.smtp.bindActions();
			app.triggerExitNotice();
			app.beforeSaveChecks();

			// Open/close meta box.
			$( '.easy-wp-smtp-meta-box__header' ).on( 'click', function( e ) {

				// Prevent meta box close/open if link or button was clicked.
				if ( e.target.tagName === 'A' || e.target.tagName === 'BUTTON' ) {
					return;
				}

				$( this ).closest( '.easy-wp-smtp-meta-box' ).toggleClass( 'easy-wp-smtp-meta-box--closed' );
			} );

			// Hide all mailers options and display for a currently clicked one.
			$( '.easy-wp-smtp-mailers-picker__input', app.settingsForm ).on( 'change', function() {
				$( '.easy-wp-smtp-mailer-options', app.settingsForm ).removeClass( 'easy-wp-smtp-mailer-options--active' );
				$( '.easy-wp-smtp-mailer-options[data-mailer="' + $( this ).val() + '"]', app.settingsForm ).addClass( 'easy-wp-smtp-mailer-options--active' );
			} );

			// Display education modal for mailer if it's disabled.
			$( '.easy-wp-smtp-mailers-picker__mailer--disabled', app.settingsForm ).on( 'click', function() {
				var $input = $( this ).prev( '.easy-wp-smtp-mailers-picker__input' );

				if ( $input.hasClass( 'easy-wp-smtp-educate' ) ) {
					app.education.upgradeMailer( $input );
				}
			} );

			// Register change event to show/hide plugin supported settings for currently selected mailer.
			$( '.easy-wp-smtp-mailers-picker__input', app.settingsForm ).on( 'change', this.processMailerSettingsOnChange );

			// Show/hide advanced settings.
			$( '#easy-wp-smtp-setting-advanced', app.settingsForm ).on( 'change', function() {
				$( this ).closest( '.easy-wp-smtp-row' ).nextAll( '.easy-wp-smtp-row' )[ $( this ).is( ':checked' ) ? 'removeClass' : 'addClass' ]( 'easy-wp-smtp-hidden' );
			} );

			// Update custom test email fields.
			$( '#easy-wp-smtp-setting-test_email_custom' ).on( 'change', function() {
				// Show/hide custom test email fields.
				$( '#easy-wp-smtp-setting-row-test_email_subject, #easy-wp-smtp-setting-row-test_email_message' ).toggle( $( this ).is( ':checked' ) );

				// Add/remove custom test email fields required prop.
				$( '#easy-wp-smtp-setting-test_email_subject, #easy-wp-smtp-setting-test_email_message' ).prop( 'required', $( this ).is( ':checked' ) );

				$( '#easy-wp-smtp-setting-test_email_html' ).prop( 'disabled', $( this ).is( ':checked' ) );

				var $html_email = $( '#easy-wp-smtp-setting-test_email_html' );

				if ( $( this ).is( ':checked' ) ) {
					$html_email.data( 'value', $html_email.is( ':checked' ) );
					$html_email.prop( 'checked', false ).prop( 'disabled', true );
				} else {
					$html_email.prop( 'checked', $html_email.data( 'value' ) ).prop( 'disabled', false );
				}
			} );

			// Dismiss Pro banner at the bottom of the page.
			$( '.js-easy-wp-smtp-pro-banner-dismiss', app.pageHolder ).on( 'click', function(e) {
				e.preventDefault();

				$.ajax( {
					url: ajaxurl,
					dataType: 'json',
					type: 'POST',
					data: {
						action: 'easy_wp_smtp_ajax',
						task: 'pro_banner_dismiss',
						nonce: easy_wp_smtp.nonce
					}
				} )
					.always( function() {
						$( '.easy-wp-smtp-pro-banner', app.pageHolder ).fadeOut( 'fast' );
					} );
			} );

			// Dissmis educational notices for certain mailers.
			$( '.js-easy-wp-smtp-mailer-notice-dismiss', app.settingsForm ).on( 'click', function( e ) {
				e.preventDefault();

				var $btn = $( this ),
					$notice = $btn.parents( '.easy-wp-smtp-notice' );

				if ( $btn.hasClass( 'disabled' ) ) {
					return false;
				}

				$.ajax( {
					url: ajaxurl,
					dataType: 'json',
					type: 'POST',
					data: {
						action: 'easy_wp_smtp_ajax',
						nonce: easy_wp_smtp.nonce,
						task: 'notice_dismiss',
						notice: $notice.data( 'notice' ),
						mailer: $notice.data( 'mailer' )
					},
					beforeSend: function() {
						$btn.addClass( 'disabled' );
					}
				} )
					.always( function() {
						$notice.fadeOut( 'fast', function() {
							$btn.removeClass( 'disabled' );
						} );
					} );
			} );

			// Show/hide debug output.
			$( '.easy-wp-smtp-test-email-debug .easy-wp-smtp-error-log-toggle' ).on( 'click', function( e ) {
				e.preventDefault();

				$( '.easy-wp-smtp-test-email-debug .easy-wp-smtp-error-log' ).slideToggle();
			} );

			// Copy debug output to clipboard.
			$( '.easy-wp-smtp-test-email-debug .easy-wp-smtp-error-log-copy' ).on( 'click', function( e ) {
				e.preventDefault();

				var $self = $( this );

				// Get error log.
				var $content = $( '.easy-wp-smtp-test-email-debug .easy-wp-smtp-error-log' );

				// Copy to clipboard.
				if ( ! $content.is( ':visible' ) ) {
					$content.addClass( 'easy-wp-smtp-error-log-selection' );
				}
				var range = document.createRange();
				range.selectNode( $content[ 0 ] );
				window.getSelection().removeAllRanges();
				window.getSelection().addRange( range );
				document.execCommand( 'Copy' );
				window.getSelection().removeAllRanges();
				$content.removeClass( 'easy-wp-smtp-error-log-selection' );

				$self.addClass( 'easy-wp-smtp-error-log-copy-copied' );

				setTimeout(
					function() {
						$self.removeClass( 'easy-wp-smtp-error-log-copy-copied' );
					},
					1500
				);
			} );

			// Remove mailer connection.
			$( '.js-easy-wp-smtp-provider-remove', app.settingsForm ).on( 'click', function() {
				return confirm( easy_wp_smtp.text_provider_remove );
			} );

			// Copy input text to clipboard.
			$( '.easy-wp-smtp-setting-copy', app.settingsForm ).on( 'click', function( e ) {
				e.preventDefault();

				var target = $( '#' + $( this ).data( 'source_id' ) ).get( 0 );

				target.select();
				document.execCommand( 'Copy' );

				wp.a11y.speak( easy_wp_smtp.a11y.url_copied );

				var $copyIcon = $( this ).find( 'svg:first-child' ),
					$checkIcon = $( this ).find( 'svg:last-child' );

				$copyIcon.hide();

				$checkIcon
					.show()
					.fadeOut( 1000, 'swing', function() {
						$copyIcon.fadeIn( 200 );
					} );
			} );

			// Disable multiple click on the Email Test tab submit button and display a loader icon.
			$( '.easy-wp-smtp-tab-tools-test #easy-wp-smtp-email-test-form' ).on( 'submit', function() {
				var $button = $( this ).find( '.easy-wp-smtp-btn' );

				$button.attr( 'disabled', true );
				$button.addClass( 'easy-wp-smtp-btn--loading' );
			} );

			// Enable/disable domain check sub options.
			$( '#easy-wp-smtp-setting-domain_check' ).on( 'change', function() {
				$( '#easy-wp-smtp-setting-domain_check_allowed_domains, #easy-wp-smtp-setting-domain_check_do_not_send' ).prop( 'disabled', ! $( this ).is( ':checked' ) )
			} );

			// Obfuscated fields
			$( '.easy-wp-smtp-btn[data-clear-field]' ).on( 'click', function( e ) {
				var $button = $( this );
				var fieldId = $button.attr( 'data-clear-field' );
				var $field = $( `#${fieldId}` );

				$field.prop( 'disabled', false );
				$field.attr( 'name', $field.attr( 'data-name' ) );
				$field.removeAttr( 'value' );
				$field.focus();
				$button.remove();
			} );

			$( '#easy-wp-smtp-setting-rate_limit-lite' ).on( 'click', function( e ) {
				e.preventDefault();

				app.education.rateLimitUpgrade();
			} );

			// Confirm before enabling the "Hide Email Delivery Errors" option.
			$( '#easy-wp-smtp-setting-email_delivery_errors_hidden' ).on( 'change', app.confirmHideDeliveryErrors );

			// Banner: toggle the inline error-log panel.
			$( document ).on(
				'click',
				'.esmtp-email-sending-errors-banner__error-log-toggle',
				function( e ) {
					e.preventDefault();

					var $btn   = $( this );
					var $panel = $btn.closest( '.esmtp-email-sending-errors-banner' )
						.find( '.esmtp-email-sending-errors-banner__error-log' );

					if ( ! $panel.length ) {
						return;
					}

					var showLabel = $btn.data( 'show-label' );
					var hideLabel = $btn.data( 'hide-label' );
					var isHidden  = $panel.prop( 'hidden' ) || ! $panel.is( ':visible' );

					if ( isHidden ) {
						$panel.prop( 'hidden', false ).hide().slideDown( 200 );
						$btn.text( hideLabel ).attr( 'aria-expanded', 'true' );
					} else {
						$panel.slideUp( 200, function() {
							$panel.prop( 'hidden', true );
						} );
						$btn.text( showLabel ).attr( 'aria-expanded', 'false' );
					}
				}
			);

			// Banner: copy the inline error-log panel contents to clipboard.
			$( document ).on(
				'click',
				'.esmtp-email-sending-errors-error-log__copy-icon',
				function( e ) {
					e.preventDefault();

					var $btn     = $( this );
					var $panel   = $btn.closest( '.esmtp-email-sending-errors-banner__error-log' );
					var $glyph   = $btn.find( '.esmtp-email-sending-errors-error-log__copy-glyph' );
					var $tooltip = $panel.find( '.esmtp-email-sending-errors-error-log__copy-tooltip' );

					if ( ! $panel.length ) {
						return;
					}

					var $content = $panel.clone();
					$content.find( '.esmtp-email-sending-errors-error-log__copy-icon, .esmtp-email-sending-errors-error-log__copy-tooltip' ).remove();
					$content.find( 'br' ).replaceWith( '\n' );
					var text = $content.text().trim();

					// The glyph's icon class is swapped rather than a second span revealed:
					// the Iconify utility's own `display` sits in a layer, and a layered
					// `!important` outranks an unlayered one, so `hidden` cannot hide it.
					// Tailwind scans this file, so both classes stay whole literals.
					var copyClass = 'esmtp:icon-[fa6-regular--copy]';
					var doneClass = 'esmtp:icon-[fa6-solid--check] esmtp:text-success';

					var afterCopy = function() {
						$glyph.removeClass( copyClass ).addClass( doneClass );
						$tooltip.prop( 'hidden', false );
						wp.a11y.speak( $tooltip.text() );

						setTimeout(
							function() {
								$glyph.removeClass( doneClass ).addClass( copyClass );
								$tooltip.prop( 'hidden', true );
							},
							2000
						);
					};

					var copyViaExecCommand = function() {
						var $tmp = $( '<textarea>' )
							.val( text )
							.css( { position: 'fixed', left: '-9999px', top: 0 } )
							.appendTo( 'body' );
						$tmp[ 0 ].select();
						try {
							document.execCommand( 'copy' );
						} catch ( err ) {

							// Best-effort fallback; failure leaves the clipboard untouched.
						}
						$tmp.remove();
					};

					if ( navigator.clipboard && navigator.clipboard.writeText ) {
						navigator.clipboard.writeText( text ).then( afterCopy, function() {
							copyViaExecCommand();
							afterCopy();
						} );
					} else {
						copyViaExecCommand();
						afterCopy();
					}
				}
			);

			// Dismiss email-sending-errors banner.
			$( document ).on(
				'click',
				'.esmtp-email-sending-errors-banner__dismiss',
				function( e ) {
					e.preventDefault();

					var $el          = $( this ).closest( '[data-connection-id]' );
					var connectionId = $el.data( 'connection-id' );

					if ( ! connectionId ) {
						return;
					}

					$.post( easy_wp_smtp.ajax_url, {
						action:        'easy_wp_smtp_email_sending_errors_dismiss',
						nonce:         easy_wp_smtp.nonce,
						connection_id: connectionId
					} ).done( function( res ) {
						if ( res && res.success ) {
							$el.slideUp( 200, function() {
								$el.remove();
							} );
							return;
						}
						app.pluginInstall.showErrorModal( app.extractAjaxError( res, easy_wp_smtp.dismiss_error ) );
					} ).fail( function( xhr ) {
						var res = xhr && xhr.responseJSON ? xhr.responseJSON : null;
						app.pluginInstall.showErrorModal( app.extractAjaxError( res, easy_wp_smtp.dismiss_error ) );
					} );
				}
			);

			// Dismiss one-liner: WP's is-dismissible handles slideUp; we fire the AJAX clear.
			$( document ).on(
				'click',
				'.esmtp-email-sending-errors-one-liner .notice-dismiss',
				function() {
					var $el          = $( this ).closest( '[data-connection-id]' );
					var connectionId = $el.data( 'connection-id' );

					if ( ! connectionId ) {
						return;
					}

					$.post( easy_wp_smtp.ajax_url, {
						action:        'easy_wp_smtp_email_sending_errors_dismiss',
						nonce:         easy_wp_smtp.nonce,
						connection_id: connectionId
					} ).done( function( res ) {
						if ( res && res.success ) {
							return;
						}
						app.pluginInstall.showErrorModal( app.extractAjaxError( res, easy_wp_smtp.dismiss_error ) );
					} ).fail( function( xhr ) {
						var res = xhr && xhr.responseJSON ? xhr.responseJSON : null;
						app.pluginInstall.showErrorModal( app.extractAjaxError( res, easy_wp_smtp.dismiss_error ) );
					} );
				}
			);

			// Per-session dismiss for the test-success banner. DOM removal
			// only, no AJAX; banner is regenerated on each successful test send.
			$( document ).on(
				'click',
				'.esmtp-test-email-success-banner__dismiss',
				function( e ) {
					e.preventDefault();

					$( this ).closest( '.esmtp-test-email-success-banner' ).slideUp( 200, function() {
						$( this ).remove();
					} );
				}
			);

			// Generic plugin install/activate for any opt-in button. Mirrors
			// the About Us page's AJAX flow but works on any markup that
			// carries .js-easy-wp-smtp-plugin-install-btn + status-* class +
			// data-plugin (zip URL initially, swapped to basename after
			// install so a follow-up activate click reuses the same attribute).
			$( document ).on( 'click', '.js-easy-wp-smtp-plugin-install-btn', app.handlePluginInstallBtnClick );

			// Text-link variant of the install/activate flow used by the Pro Tip
			// strip. Same backend as the button handler; different DOM mutations
			// (inline loader + full strip-content swap on success).
			$( document ).on( 'click', '.js-easy-wp-smtp-plugin-install-link', app.handlePluginInstallLinkClick );
		},

		/**
		 * Handle a click on a generic plugin install/activate button.
		 *
		 * @since 2.15.0
		 *
		 * @param {object} e jQuery click event.
		 */
		handlePluginInstallBtnClick: function( e ) {

			e.preventDefault();

			var $btn = $( this );

			if ( app.pluginInstall.takeManualRoute( $btn ) ) {
				return;
			}

			// After install+activate the same button doubles as a Setup Now CTA:
			// clicking navigates to the plugin's settings page (status-active +
			// data-settings-url). Keeps a single element and one event hook.
			if ( $btn.hasClass( 'status-active' ) ) {
				var settingsUrl = $btn.attr( 'data-settings-url' );

				if ( settingsUrl ) {
					window.location.href = settingsUrl;
				}

				return;
			}

			if ( $btn.hasClass( 'easy-wp-smtp-btn--loading' ) || $btn.prop( 'disabled' ) ) {
				return;
			}

			var task;
			if ( $btn.hasClass( 'status-download' ) ) {
				task = 'about_plugin_install';
			} else if ( $btn.hasClass( 'status-inactive' ) ) {
				task = 'about_plugin_activate';
			} else {
				return;
			}

			var originalLabel = $btn.html();
			var strings       = easy_wp_smtp.plugin_install;

			$btn.addClass( 'easy-wp-smtp-btn--loading' );
			$btn.prop( 'disabled', true );
			$btn.text( strings.processing );

			app.pluginInstall.installPlugin( {
				plugin: $btn.attr( 'data-plugin' ),
				task:   task,
				source: 'test_email_banner',
				onSuccess: function( res ) {

					if ( task === 'about_plugin_install' && res.data && res.data.basename ) {
						$btn.attr( 'data-plugin', res.data.basename );
					}

					// Flash a transient confirmation beside the button (About Us
					// pattern). Backend returns a localized msg for both
					// install-only and install+activate outcomes. .html()
					// (matches About Us) so HTML entities from esc_html__ —
					// `&amp;` for the `&` in "installed & activated" — decode
					// instead of rendering as literal `&amp;`.
					if ( res.data && res.data.msg ) {
						var $actions = $btn.closest( '.esmtp-test-email-success-banner__card-actions' );
						var $msg     = $( '<p class="esmtp-test-email-success-banner__card-msg" />' ).html( res.data.msg );

						$actions.find( '.esmtp-test-email-success-banner__card-msg' ).remove();
						$actions.append( $msg );

						setTimeout( function() {
							$msg.fadeOut( 200, function() {
								$( this ).remove();
							} );
						}, 3000 );
					}

					// Install succeeded but silent activation failed (host may
					// allow install_plugins without activate_plugins).
					if ( task === 'about_plugin_install' && res.data && res.data.is_activated === false ) {
						$btn
							.removeClass( 'easy-wp-smtp-btn--loading status-download' )
							.addClass( 'status-inactive' )
							.attr( 'data-control', 'activate_partner_plugin' )
							.prop( 'disabled', false )
							.text( strings.activate );

						return;
					}

					// Activate task lands here too — install-with-activation and
					// standalone activate transition the same way: the button
					// becomes a Setup Now CTA. status-active here means
					// "installed + click navigates to settings" — the click
					// handler reads data-settings-url and changes location.
					var settingsUrl = $btn.attr( 'data-settings-url' );

					$btn
						.removeClass( 'easy-wp-smtp-btn--loading status-download status-inactive' )
						.addClass( 'status-active' );

					if ( settingsUrl ) {
						$btn
							.attr( 'data-control', 'set_up_partner_plugin' )
							.prop( 'disabled', false )
							.text( strings.setup_now );

						return;
					}

					// Fallback: catalog entry without a settings page URL — leave
					// the button in a disabled "Installed" state.
					$btn
						.prop( 'disabled', true )
						.text( strings.installed );
				},
				onError: function( message, res ) {
					var manualUrl = app.extractAjaxManualUrl( res );

					$btn.removeClass( 'easy-wp-smtp-btn--loading' );
					$btn.prop( 'disabled', false );
					$btn.html( originalLabel );
					app.pluginInstall.offerManualRoute( $btn, manualUrl );
					app.pluginInstall.showErrorModal( message, manualUrl );
				},
			} );
		},

		/**
		 * Handle a click on a Pro-Tip-strip install/activate text-link. Same
		 * backend as the button handler; different DOM mutations — inline
		 * loader beside the link during install, and on success the initial
		 * strip content is swapped for the pre-rendered success span.
		 *
		 * @since 2.15.0
		 *
		 * @param {object} e jQuery click event.
		 */
		handlePluginInstallLinkClick: function( e ) {

			e.preventDefault();

			var $link = $( this );

			if ( app.pluginInstall.takeManualRoute( $link ) ) {
				return;
			}

			if ( $link.hasClass( 'easy-wp-smtp-link-loading' ) || $link.hasClass( 'status-active' ) ) {
				return;
			}

			var task;
			if ( $link.hasClass( 'status-download' ) ) {
				task = 'about_plugin_install';
			} else if ( $link.hasClass( 'status-inactive' ) ) {
				task = 'about_plugin_activate';
			} else {
				return;
			}

			var $strip        = $link.closest( '.esmtp-test-email-pro-tip-strip' );
			var originalLabel = $link.html();
			var strings       = easy_wp_smtp.plugin_install;
			var $loader       = $( '<span class="esmtp-test-email-pro-tip-strip__loader easy-wp-smtp-loading-spin easy-wp-smtp-loading-sm" aria-hidden="true"></span>' );

			$link.addClass( 'easy-wp-smtp-link-loading' );
			$link.css( 'pointer-events', 'none' );
			$link.after( $loader );

			app.pluginInstall.installPlugin( {
				plugin: $link.attr( 'data-plugin' ),
				task:   task,
				source: 'test_email_pro_tip',
				onSuccess: function( res ) {

					if ( task === 'about_plugin_install' && res.data && res.data.basename ) {
						$link.attr( 'data-plugin', res.data.basename );
					}

					// Install succeeded but activation didn't — transition the
					// link to status-inactive so the user can retry activate.
					if ( task === 'about_plugin_install' && res.data && res.data.is_activated === false ) {
						$loader.remove();

						var activateLabel = strings.activate_with_name.replace( '%s', $link.data( 'plugin-name' ) || '' );

						$link
							.removeClass( 'easy-wp-smtp-link-loading status-download' )
							.addClass( 'status-inactive' )
							.attr( 'data-control', 'activate_partner_plugin' )
							.css( 'pointer-events', '' )
							.text( activateLabel );

						return;
					}

					// Activate task lands here too — caller's onSuccess treats
					// install-with-activation and standalone activate the same:
					// hide the initial span, reveal the pre-rendered success span.
					$loader.remove();
					$link.removeClass( 'easy-wp-smtp-link-loading' );
					$link.css( 'pointer-events', '' );

					$strip.find( '.esmtp-test-email-pro-tip-strip__initial' ).attr( 'hidden', true );
					$strip.find( '.esmtp-test-email-pro-tip-strip__success' ).removeAttr( 'hidden' );
				},
				onError: function( message, res ) {
					var manualUrl = app.extractAjaxManualUrl( res );

					$loader.remove();
					$link.removeClass( 'easy-wp-smtp-link-loading' );
					$link.css( 'pointer-events', '' );
					$link.html( originalLabel );
					app.pluginInstall.offerManualRoute( $link, manualUrl );
					app.pluginInstall.showErrorModal( message, manualUrl );
				},
			} );
		},

		education: {

			upgradeMailer: function( $input ) {

				app.upgradeModal.open(
					easy_wp_smtp.education.upgrade_title.replace( /%name%/g, $input.data( 'title' ) ),
					easy_wp_smtp.education.upgrade_content.replace( /%name%/g, $input.data( 'title' ) ),
					$input.val()
				);
			},

			rateLimitUpgrade: function() {

				app.upgradeModal.open(
					easy_wp_smtp.education.rate_limit.upgrade_title,
					easy_wp_smtp.education.rate_limit.upgrade_content,
					'rate-limit-setting'
				);
			},
		},

		/**
		 * The upgrade modal card: an upsell that switches in place to a license-key screen
		 * and hands the key to the upgrade service.
		 *
		 * @since 2.16.0
		 */
		upgradeModal: {

			/**
			 * Bind the settings page's license key form and welcome anyone whose upgrade
			 * just finished.
			 *
			 * @since 2.16.0
			 */
			init: function() {

				app.upgradeModal.bindSettingsLicenseKeyForm();

				if ( easy_wp_smtp.upgrade_success_modal.is_upgraded ) {
					app.upgradeModal.openSuccessModal();
				}
			},

			/**
			 * Clone the modal markup and open it as a jQuery-confirm dialog.
			 *
			 * @since 2.16.0
			 *
			 * @param {string} title      Feature heading, %name% already resolved by the caller.
			 * @param {string} content    Feature body copy, %name% already resolved by the caller.
			 * @param {string} utmContent utm_content value for the Upgrade to Pro link.
			 */
			open: function( title, content, utmContent ) {

				var $modal = $( '.esmtp-upgrade-modal-source .esmtp-upgrade-modal' ).clone();

				// The modal is only rendered for users who may install plugins, so there
				// is nothing to open for anyone else.
				if ( ! $modal.length ) {
					return;
				}

				// The source markup keeps the static id, so a second open would leave two
				// elements sharing it and break aria-describedby resolution.
				$modal.find( '.js-easy-wp-smtp-upgrade-modal-error' ).attr( 'id', 'easy-wp-smtp-upgrade-modal-license-key-error-' + $.now() );

				// Scoped to the upsell screen: the license screen carries a heading and
				// body of its own under the same classes, and those are fixed copy.
				// .html(), not .text(): these are plugin-authored strings, already
				// esc_html__()/wp_kses()'d in PHP, and some carry markup like <br>.
				var $upsellScreen = $modal.find( '[data-screen="default"]' );

				$upsellScreen.find( '.esmtp-license-key-card__title' ).html( title );
				$upsellScreen.find( '.esmtp-license-key-card__body' ).html( content );

				app.upgradeModal.bindModalActions( $modal, utmContent );

				$.alert( {
					title: false,
					closeIcon: true,
					buttons: false,
					backgroundDismiss: true,
					escapeKey: true,
					boxWidth: '550px',
					content: $modal,
					onOpenBefore: function() {
						this.$body.addClass( 'easy-wp-smtp-license-key-card-dialog' );
					}
				} );
			},

			/**
			 * Show one of the card's screens and hide the other.
			 *
			 * @since 2.16.0
			 *
			 * @param {jQuery} $modal The modal currently shown in the dialog.
			 * @param {string} screen Either default or already-purchased.
			 */
			setScreen: function( $modal, screen ) {

				var $screens = $modal.find( '[data-screen]' );

				$screens.prop( 'hidden', true );
				$screens.filter( '[data-screen="' + screen + '"]' ).prop( 'hidden', false );
			},

			/**
			 * Name the feature that opened the modal in the purchase link's utm_content.
			 * It is rendered server-side, where which feature is being upsold is not yet
			 * known, so every mailer would otherwise report the same source.
			 *
			 * @since 2.16.0
			 *
			 * @param {jQuery} $modal     The modal currently shown in the dialog.
			 * @param {string} utmContent utm_content value identifying the feature.
			 */
			tagPurchaseLink: function( $modal, utmContent ) {

				var $purchase = $modal.find( '.js-easy-wp-smtp-upgrade-modal-purchase' );

				if ( ! $purchase.length ) {
					return;
				}

				var url = new URL( $purchase.attr( 'href' ) );

				url.searchParams.set( 'utm_content', 'Upgrade Modal - Purchase Here - ' + utmContent );

				$purchase.attr( 'href', url.toString() );
			},

			/**
			 * Show or clear the message rejecting the license key.
			 *
			 * @since 2.16.0
			 *
			 * @param {jQuery} $modal  The modal currently shown in the dialog.
			 * @param {string} message The message, or an empty string to clear it.
			 */
			setLicenseKeyError: function( $modal, message ) {

				var $error      = $modal.find( '.js-easy-wp-smtp-upgrade-modal-error' ),
					$licenseKey = $modal.find( '.js-easy-wp-smtp-upgrade-modal-license' );

				// The CSS hides the region while it is :empty, so writing the text is also
				// what reveals it; a role="alert" written to while hidden is not announced.
				$error.text( message );

				if ( message ) {
					$licenseKey.attr( 'aria-invalid', 'true' ).attr( 'aria-describedby', $error.attr( 'id' ) );
					return;
				}

				$licenseKey.removeAttr( 'aria-invalid' ).removeAttr( 'aria-describedby' );
			},

			/**
			 * Bind the modal's own triggers.
			 *
			 * @since 2.16.0
			 *
			 * @param {jQuery} $modal     The modal currently shown in the dialog.
			 * @param {string} utmContent utm_content value for the Upgrade to Pro link.
			 */
			bindModalActions: function( $modal, utmContent ) {

				$modal.find( '.js-easy-wp-smtp-upgrade-modal-upgrade' ).on( 'click', function() {

					var appendChar = /(\?)/.test( easy_wp_smtp.education.upgrade_url ) ? '&' : '?',
						upgradeURL = easy_wp_smtp.education.upgrade_url + appendChar + 'utm_content=' + encodeURIComponent( utmContent );

					window.open( upgradeURL, '_blank' );
				} );

				app.upgradeModal.tagPurchaseLink( $modal, utmContent );

				$modal.find( '.js-easy-wp-smtp-upgrade-modal-already-purchased' ).on( 'click', function() {

					app.upgradeModal.setScreen( $modal, 'already-purchased' );
					$modal.find( '.js-easy-wp-smtp-upgrade-modal-license' ).trigger( 'focus' );
				} );

				$modal.find( '.js-easy-wp-smtp-upgrade-modal-connect' ).on( 'click', function() {

					app.upgradeModal.submitModalLicenseKey( $modal );
				} );

				// There is no <form> here - one would submit the surrounding settings
				// page - so Enter on the license field needs its own submit binding.
				$modal.find( '.js-easy-wp-smtp-upgrade-modal-license' ).on( 'keydown', function( e ) {

					if ( e.key === 'Enter' ) {
						e.preventDefault();
						app.upgradeModal.submitModalLicenseKey( $modal );
					}
				} );
			},

			/**
			 * Post a license key to the upgrade endpoint and follow where it points.
			 *
			 * @since 2.16.0
			 *
			 * @param {string}   licenseKey        The key to validate and upgrade with.
			 * @param {Function} onFailureCallback Receives the message to show the reader.
			 */
			requestUpgradeUrl: function( licenseKey, onFailureCallback ) {

				$.post( easy_wp_smtp.ajax_url, {
					action:   'easy_wp_smtp_connect_url',
					nonce:    easy_wp_smtp.nonce,
					key:      licenseKey,
					redirect: window.location.href,
				} )
					.done( function( response ) {

						if ( response.success ) {
							window.location.href = response.data.url;
							return;
						}

						onFailureCallback( app.extractAjaxError( response, easy_wp_smtp.generic_error ) );
					} )
					.fail( function() {

						onFailureCallback( easy_wp_smtp.server_error );
					} );
			},

			/**
			 * Submit the license key typed into the modal, reporting failures inline.
			 *
			 * @since 2.16.0
			 *
			 * @param {jQuery} $modal The modal currently shown in the dialog.
			 */
			submitModalLicenseKey: function( $modal ) {

				var $submitButton = $modal.find( '.js-easy-wp-smtp-upgrade-modal-connect' );

				// The loading class hides pointer events but not the Enter key binding on
				// the license field, so a second Enter would otherwise re-submit.
				if ( $submitButton.hasClass( 'easy-wp-smtp-btn--loading' ) ) {
					return;
				}

				app.upgradeModal.setLicenseKeyError( $modal, '' );
				$submitButton.addClass( 'easy-wp-smtp-btn--loading' );

				app.upgradeModal.requestUpgradeUrl(
					$modal.find( '.js-easy-wp-smtp-upgrade-modal-license' ).val(),
					function( message ) {

						app.upgradeModal.setLicenseKeyError( $modal, message );
						$submitButton.removeClass( 'easy-wp-smtp-btn--loading' );
					}
				);
			},

			/**
			 * Submit the license key typed on the settings page, reporting failures in a
			 * dialog. The settings page has no modal of its own to write an error into.
			 *
			 * @since 2.16.0
			 */
			bindSettingsLicenseKeyForm: function() {

				$( document ).on( 'click', '#easy-wp-smtp-setting-upgrade-license-button', function() {

					var $submitButton = $( this );

					// The loading class hides pointer events but not keyboard activation,
					// so a focused button would still re-submit on a second Enter.
					if ( $submitButton.hasClass( 'easy-wp-smtp-btn--loading' ) ) {
						return;
					}

					$submitButton.addClass( 'easy-wp-smtp-btn--loading' );

					app.upgradeModal.requestUpgradeUrl(
						$( '#easy-wp-smtp-setting-upgrade-license-key' ).val(),
						function( message ) {

							$submitButton.removeClass( 'easy-wp-smtp-btn--loading' );
							app.pluginInstall.showErrorModal( message );
						}
					);
				} );
			},

			/**
			 * Welcome a reader whose upgrade has just finished.
			 *
			 * @since 2.16.0
			 */
			openSuccessModal: function() {

				var strings = easy_wp_smtp.upgrade_success_modal;

				$.alert( {
					title: strings.title,
					content: strings.content,
					icon: app.getModalIcon( 'check-circle-green' ),
					type: 'green',
					boxWidth: '450px',
					buttons: {
						confirm: {
							text: strings.button,
							btnClass: 'btn-confirm',
							keys: [ 'enter' ]
						}
					}
				} );
			},
		},

		/**
		 * Individual mailers specific js code.
		 *
		 * @since 2.0.0
		 */
		mailers: {
			sendlayer: {

				/**
				 * Show a SendLayer connect error modal with message and optional error code.
				 *
				 * @since 2.14.0
				 *
				 * @param {string} message   The error message to display.
				 * @param {string} errorCode The dot-notation error code (optional).
				 */
				showConnectError: function( message, errorCode ) {

					var content = '<p>' + $( '<span>' ).text( message ).html() + '</p>';

					if ( errorCode ) {
						content += '<div class="easy-wp-smtp-error-code-box">' +
							'<code>' + $( '<span>' ).text( errorCode ).html() + '</code>' +
							'<button type="button" class="easy-wp-smtp-error-code-box__copy" title="' + easy_wp_smtp.copy_text + '">' +
								'<svg class="easy-wp-smtp-error-code-box__icon-copy" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M433.941 65.941l-51.882-51.882A48 48 0 0 0 348.118 0H176c-26.51 0-48 21.49-48 48v48H48c-26.51 0-48 21.49-48 48v320c0 26.51 21.49 48 48 48h224c26.51 0 48-21.49 48-48v-48h80c26.51 0 48-21.49 48-48V99.882a48 48 0 0 0-14.059-33.941zM266 464H54a6 6 0 0 1-6-6V150a6 6 0 0 1 6-6h74v224c0 26.51 21.49 48 48 48h96v42a6 6 0 0 1-6 6zm128-96H182a6 6 0 0 1-6-6V54a6 6 0 0 1 6-6h106v88c0 13.255 10.745 24 24 24h88v202a6 6 0 0 1-6 6zm6-256h-64V48h9.632c1.591 0 3.117.632 4.243 1.757l48.368 48.368a6 6 0 0 1 1.757 4.243V112z"/></svg>' +
								'<svg class="easy-wp-smtp-error-code-box__icon-check" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="display:none;"><path fill="#0f8a56" d="M256 512c141.4 0 256-114.6 256-256S397.4 0 256 0S0 114.6 0 256S114.6 512 256 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg>' +
							'</button>' +
						'</div>';
					}

					$.alert( {
						backgroundDismiss: true,
						escapeKey: true,
						animationBounce: 1,
						type: 'red',
						closeIcon: true,
						icon: app.getModalIcon( 'times-circle-red' ),
						title: easy_wp_smtp.sendlayer.error_title,
						content: content,
						boxWidth: '450px',
						buttons: {
							confirm: {
								text: easy_wp_smtp.ok_text,
								btnClass: 'easy-wp-smtp-btn easy-wp-smtp-btn-md',
								keys: [ 'enter' ]
							}
						},
						onOpenBefore: function() {
							this.$body.on( 'click', '.easy-wp-smtp-error-code-box__copy', function() {
								var $btn   = $( this );
								var code   = $btn.siblings( 'code' ).text();

								if ( navigator.clipboard ) {
									void navigator.clipboard.writeText( code ).then( function() {
										wp.a11y.speak( easy_wp_smtp.a11y.error_code_copied );
									} );
								}

								$btn.find( '.easy-wp-smtp-error-code-box__icon-copy' ).hide();
								$btn.find( '.easy-wp-smtp-error-code-box__icon-check' ).show();

								setTimeout( function() {
									$btn.find( '.easy-wp-smtp-error-code-box__icon-check' ).hide();
									$btn.find( '.easy-wp-smtp-error-code-box__icon-copy' ).show();
								}, 2000 );
							} );
						}
					} );
				},

				/**
				 * Start the connect flow via AJAX and handle errors with the modal.
				 *
				 * @since 2.14.0
				 *
				 * @param {Object}   connectArgs Extra arguments to pass to the connect endpoint (e.g. { utm_content: '...' }).
				 * @param {Function} onDone      Callback when the request completes (success or error).
				 */
				doConnect: function( connectArgs, onDone ) {

					var self = this;
					var returnUrl    = $( '#easy-wp-smtp-sendlayer-quick-connect-return-url' ).val() || easy_wp_smtp.sendlayer.return_url;
					var connectionId = $( '#easy-wp-smtp-sendlayer-quick-connect-connection-id' ).val() || '';

					$.post( ajaxurl, {
						action: 'easy_wp_smtp_sendlayer_connect',
						nonce: easy_wp_smtp.sendlayer.connect_nonce,
						return_url: returnUrl,
						connection_id: connectionId,
						connect_args: connectArgs || {},
					}, function( response ) {
						if ( response.success && response.data.redirect_url ) {

							// The return trip saves the SendLayer mailer itself, so an unsaved mailer switch is not lost.
							app.pluginSettingsChanged = false;
							window.location.href = response.data.redirect_url;
						} else {
							var message   = response.data && response.data.message ? response.data.message : easy_wp_smtp.generic_error;
							var errorCode = response.data && response.data.error_code ? response.data.error_code : '';
							self.showConnectError( message, errorCode );
							if ( onDone ) {
								onDone();
							}
						}
					} ).fail( function() {
						self.showConnectError( easy_wp_smtp.server_error, 'plugin.init_connect.ajax_failed' );
						if ( onDone ) {
							onDone();
						}
					} );
				},

				/**
				 * Bind SendLayer-specific UI actions.
				 *
				 * @since 2.14.0
				 */
				bindActions: function() {

					var self = this;

					// Quick Connect button.
					$( '#easy-wp-smtp-sendlayer-connect-btn' ).on( 'click', function( e ) {
						e.preventDefault();

						var $btn = $( this );
						$btn.addClass( 'easy-wp-smtp-btn--loading' );

						self.doConnect( { utm_content: 'Plugin Settings - Quick Connect' }, function() {
							$btn.removeClass( 'easy-wp-smtp-btn--loading' );
						} );
					} );

					// Change domain link (same flow as Quick Connect).
					$( '#easy-wp-smtp-sendlayer-change-domain' ).on( 'click', function( e ) {
						e.preventDefault();

						var $link = $( this );
						var originalText = $link.text();
						$link.text( easy_wp_smtp.connecting );

						self.doConnect( { utm_content: 'Plugin Settings - Quick Connect Change Domain' }, function() {
							$link.text( originalText );
						} );
					} );

					// Show API key field and remove the toggle link.
					$( '#easy-wp-smtp-sendlayer-show-api-key' ).on( 'click', function( e ) {
						e.preventDefault();
						$( this ).closest( '.easy-wp-smtp-setting-row' ).remove();
						$( '#easy-wp-smtp-setting-row-sendlayer-api_key' ).show();
					} );

					// SendLayer education banner: Setup button (same flow as Quick Connect).
					$( '#easy-wp-smtp-sendlayer-education-connect-btn' ).on( 'click', function( e ) {
						e.preventDefault();

						var $btn = $( this );
						$btn.addClass( 'easy-wp-smtp-btn--loading' );

						self.doConnect( { utm_content: 'Plugin Settings - Quick Connect Education' }, function() {
							$btn.removeClass( 'easy-wp-smtp-btn--loading' );
						} );
					} );

					// SendLayer Quick Connect button, forwarding an optional per-button data-mode.
					$( document ).on( 'click', '.js-easy-wp-smtp-sendlayer-quick-connect-btn', function( e ) {
						e.preventDefault();

						var $btn = $( this );

						if ( $btn.hasClass( 'easy-wp-smtp-btn--loading' ) ) {
							return;
						}

						$btn.addClass( 'easy-wp-smtp-btn--loading' );

						var connectArgs = {
							utm_content: $btn.data( 'utm-content' ), // eslint-disable-line camelcase
						};

						var btnMode = $btn.data( 'mode' );

						if ( btnMode ) {
							connectArgs.mode = btnMode;
						}

						self.doConnect( connectArgs, function() {
							$btn.removeClass( 'easy-wp-smtp-btn--loading' );
						} );
					} );

					// Inline SendLayer Quick Connect link (same flow as Quick Connect).
					$( document ).on( 'click', '.js-easy-wp-smtp-sendlayer-quick-connect-link', function( e ) {
						e.preventDefault();

						var $link = $( this );

						if ( $link.next( '.easy-wp-smtp-inline-loader' ).length ) {
							return;
						}

						var $loader = $( '<span class="easy-wp-smtp-inline-loader" aria-hidden="true"></span>' );
						$link.after( $loader );

						self.doConnect( { utm_content: 'Email Sending Errors Banner - Quick Connect' }, function() { // eslint-disable-line camelcase
							$loader.remove();
						} );
					} );

					// SendLayer education banner: Dismiss.
					$( '.js-easy-wp-smtp-sendlayer-education-dismiss' ).on( 'click', function( e ) {
						e.preventDefault();

						var $banner = $( this ).closest( '.easy-wp-smtp-sendlayer-education' );

						$banner.fadeOut( 200 );

						$.post( ajaxurl, {
							action: 'easy_wp_smtp_ajax',
							task: 'notice_dismiss',
							notice: 'sendlayer_education',
							nonce: easy_wp_smtp.nonce,
						} );
					} );
				}
			},
			smtp: {
				bindActions: function() {

					// Hide SMTP-specific user/pass when Auth disabled.
					$( '#easy-wp-smtp-setting-smtp-auth' ).on( 'change', function() {
						$( '#easy-wp-smtp-setting-row-smtp-user, #easy-wp-smtp-setting-row-smtp-pass' ).toggleClass( 'easy-wp-smtp-hidden' );
					} );

					// Port default values based on encryption type.
					$( '#easy-wp-smtp-setting-row-smtp-encryption input' ).on( 'change', function() {

						var $input = $( this ),
							$smtpPort = $( '#easy-wp-smtp-setting-smtp-port', app.settingsForm );

						if ( 'tls' === $input.val() ) {
							$smtpPort.val( '587' );
							$( '#easy-wp-smtp-setting-row-smtp-autotls' ).addClass( 'easy-wp-smtp-hidden' );
						} else if ( 'ssl' === $input.val() ) {
							$smtpPort.val( '465' );
							$( '#easy-wp-smtp-setting-row-smtp-autotls' ).removeClass( 'easy-wp-smtp-hidden' );
						} else {
							$smtpPort.val( '25' );
							$( '#easy-wp-smtp-setting-row-smtp-autotls' ).removeClass( 'easy-wp-smtp-hidden' );
						}
					} );
				}
			}
		},

		/**
		 * Plugin install/activate utilities. Shared by the tile-button and
		 * Pro-Tip-strip handlers; the handlers own DOM mutation, these
		 * helpers only normalize the AJAX roundtrip and error UI.
		 *
		 * @since 2.15.0
		 */
		pluginInstall: {

			/**
			 * The message to show when a failed request carried none of its own.
			 *
			 * @since 2.16.0
			 *
			 * @param {boolean} isActivate Whether the request was an activation.
			 *
			 * @returns {string} The localized fallback message.
			 */
			fallbackError: function( isActivate ) {

				return isActivate ? easy_wp_smtp.plugin_install.error_activate : easy_wp_smtp.plugin_install.error;
			},

			/**
			 * POST to the shared About-tab plugin install/activate AJAX
			 * endpoint and dispatch to caller-supplied success/error
			 * callbacks.
			 *
			 * @since 2.15.0
			 *
			 * @param {object}   options          Options.
			 * @param {string}   options.plugin   data-plugin value to send.
			 * @param {string}   options.task     'about_plugin_install' or 'about_plugin_activate'.
			 * @param {string}   options.source   Screen slug that triggered the install.
			 * @param {Function} options.onSuccess Receives the parsed response.
			 * @param {Function} options.onError   Receives (message, rawResponse|null).
			 */
			installPlugin: function( options ) {

				var fallback = app.pluginInstall.fallbackError( options.task === 'about_plugin_activate' );

				$.post( easy_wp_smtp.ajax_url, {
					action: 'easy_wp_smtp_ajax',
					task:   options.task,
					nonce:  easy_wp_smtp.nonce,
					plugin: options.plugin,
					source: options.source || 'unknown',
				} ).done( function( res ) {
					if ( res && res.success ) {
						options.onSuccess( res );
						return;
					}
					options.onError( app.extractAjaxError( res, fallback ), res );
				} ).fail( function( xhr ) {
					var res = xhr && xhr.responseJSON ? xhr.responseJSON : null;
					options.onError( app.extractAjaxError( res, fallback ), res );
				} );
			},

			/**
			 * Point a refused CTA at the plugin's own page, so a second click leaves
			 * wp-admin instead of repeating a request the user may not make.
			 *
			 * @since 2.16.0
			 *
			 * @param {object} $cta      The CTA that was refused.
			 * @param {string} manualUrl The plugin's own page, when the refusal offered one.
			 */
			offerManualRoute: function( $cta, manualUrl ) {

				if ( ! manualUrl ) {
					return;
				}

				$cta
					.attr( 'data-manual-url', manualUrl )
					.text( easy_wp_smtp.plugin_install.manual_btn );
			},

			/**
			 * Follow a CTA already pointed at the plugin's own page.
			 *
			 * @since 2.16.0
			 *
			 * @param {object} $cta The clicked CTA.
			 *
			 * @returns {boolean} Whether the click was handled here.
			 */
			takeManualRoute: function( $cta ) {

				var manualUrl = $cta.attr( 'data-manual-url' );

				if ( ! manualUrl ) {
					return false;
				}

				window.open( manualUrl, '_blank', 'noopener,noreferrer' );

				return true;
			},

			/**
			 * Show a jconfirm error modal for a plugin install/activate
			 * failure.
			 *
			 * @since 2.15.0
			 *
			 * @param {string} message   The localized error message body.
			 * @param {string} manualUrl Optional plugin page to offer as the manual route.
			 */
			showErrorModal: function( message, manualUrl ) {

				var strings = easy_wp_smtp.plugin_install;
				var content = $( '<div />' ).append( $( '<p />' ).text( message ) );

				if ( manualUrl ) {
					content.append(
						$( '<p />' ).append(
							$( '<a target="_blank" rel="noopener noreferrer" />' )
								.attr( 'href', manualUrl )
								.text( strings.manual_link )
						)
					);
				}

				$.confirm( {
					backgroundDismiss: false,
					escapeKey:         true,
					animationBounce:   1,
					closeIcon:         true,
					type:              'red',
					title:             strings.error_title,
					content:           content,
					buttons: {
						confirm: {
							text:     strings.btn_ok,
							btnClass: 'btn-confirm',
							keys:     [ 'enter' ],
						},
					},
				} );
			},
		},

		/**
		 * Extract a user-facing message from a wp_send_json_error() response.
		 *
		 * Covers the standard shape `{ success: false, data: 'message' }`
		 * (plain string from `wp_send_json_error( $message )`). Empty or
		 * non-string payloads (network failures, WP_Error arrays whose codes
		 * are usually cryptic) fall back to the caller-supplied default.
		 *
		 * @since 2.15.0
		 *
		 * @param {object|null} response       Parsed AJAX response, or null on network failure.
		 * @param {string}      defaultMessage Fallback when the response has no usable message.
		 *
		 * @returns {string} The extracted message, or the default when none is usable.
		 */
		extractAjaxError: function( response, defaultMessage ) {

			var data = response ? response.data : null;

			if ( typeof data === 'string' && data.length ) {
				return data;
			}

			return ( data && data.message ) || defaultMessage;
		},

		/**
		 * Extract the manual-install URL a refused request offers.
		 *
		 * @since 2.16.0
		 *
		 * @param {object|null} response Parsed AJAX response, or null on network failure.
		 *
		 * @returns {string} The plugin's own page, or an empty string when none was sent.
		 */
		extractAjaxManualUrl: function( response ) {

			return ( response && response.data && response.data.manual_url ) || '';
		},

		/**
		 * Confirm before hiding email delivery errors.
		 *
		 * This toggle shows the errors when on, so disabling it suppresses
		 * the warnings that surface failed email delivery and requires
		 * explicit confirmation. Cancelling reverts the toggle to its
		 * previous (checked) state. Turning the option on is never prompted.
		 *
		 * @since 2.15.0
		 *
		 * @param {Event} e The change event.
		 */
		confirmHideDeliveryErrors: function( e ) {

			var $toggle = $( e.target );

			// Only confirm when the errors are being hidden (toggle turned off).
			if ( $toggle.prop( 'checked' ) ) {
				return;
			}

			var strings = easy_wp_smtp.hide_delivery_errors;

			$.confirm( {
				backgroundDismiss: false,
				escapeKey:         true,
				animationBounce:   1,
				type:              'orange',
				icon:              app.getModalIcon( 'exclamation-triangle-orange' ),
				title:             strings.title,
				content:           strings.content,
				boxWidth:          '550px',
				buttons: {
					confirm: {
						text:     strings.confirm_button,
						btnClass: 'btn-confirm',
						keys:     [ 'enter' ],
					},
					cancel: {
						text:     strings.cancel_button,
						btnClass: 'btn-cancel',
						action: function() {
							$toggle.prop( 'checked', true );
						},
					},
				},
			} );
		},

		/**
		 * Exit notice JS code when plugin settings are not saved.
		 *
		 * @since 2.0.0
		 */
		triggerExitNotice: function() {

			var $settingPages = $( '.easy-wp-smtp-page-general' );

			// Display an exit notice, if settings are not saved.
			$( window ).on( 'beforeunload', function() {
				if ( app.pluginSettingsChanged ) {
					return easy_wp_smtp.text_settings_not_saved;
				}
			} );

			// Set settings changed attribute, if any input was changed.
			$( ':input:not( .js-easy-wp-smtp-license-key, .easy-wp-smtp-not-form-input, #easy-wp-smtp-setting-outlook-one_click_setup_enabled )', $settingPages ).on( 'change', function() {
				app.pluginSettingsChanged = true;
			} );

			// Clear the settings changed attribute, if the settings are about to be saved.
			$( 'form', $settingPages ).on( 'submit', function() {
				app.pluginSettingsChanged = false;
			} );
		},

		/**
		 * Perform any checks before the settings are saved.
		 *
		 * Checks:
		 * - warn users if they try to save the settings with the default (PHP) mailer selected.
		 *
		 * @since 2.0.0
		 */
		beforeSaveChecks: function() {

			app.settingsForm.on( 'submit', function() {
				if ( $( '.easy-wp-smtp-mailers-picker__input:checked', app.settingsForm ).val() === 'mail' ) {
					var $thisForm = $( this );

					$.alert( {
						backgroundDismiss: false,
						escapeKey: false,
						animationBounce: 1,
						type: 'orange',
						icon: app.getModalIcon( 'exclamation-triangle-orange' ),
						title: easy_wp_smtp.default_mailer_notice.title,
						content: easy_wp_smtp.default_mailer_notice.content,
						boxWidth: '550px',
						buttons: {
							confirm: {
								text: easy_wp_smtp.default_mailer_notice.save_button,
								btnClass: 'btn-confirm',
								keys: [ 'enter' ],
								action: function() {
									$thisForm.off( 'submit' ).trigger( 'submit' );
								}
							},
							cancel: {
								text: easy_wp_smtp.default_mailer_notice.cancel_button,
								btnClass: 'btn-cancel',
							},
						}
					} );

					return false;
				}
			} );
		},

		/**
		 * On change callback for showing/hiding plugin supported settings for currently selected mailer.
		 *
		 * @since 2.0.0
		 */
		processMailerSettingsOnChange: function() {

			var selectedMailer = $( this ).val();
			var mailerSupportedSettings = easy_wp_smtp.all_mailers_supports[ selectedMailer ];

			for ( var setting in mailerSupportedSettings ) {
				// eslint-disable-next-line no-prototype-builtins
				if ( mailerSupportedSettings.hasOwnProperty( setting ) ) {
					$( '.js-easy-wp-smtp-setting-' + setting, app.settingsForm ).toggle( mailerSupportedSettings[ setting ] );
				}
			}

			// Special case: "from email" (group settings).
			var $mainSettingInGroup = $( '.js-easy-wp-smtp-setting-from_email' );
			var $quickConnectFromEmail = $( '#easy-wp-smtp-setting-row-sendlayer-quick-connect-from_email' );
			var isQuickConnectActive = selectedMailer === 'sendlayer' && $quickConnectFromEmail.length > 0;

			$mainSettingInGroup.closest( '.easy-wp-smtp-setting-row' ).toggle(
				! isQuickConnectActive && ( mailerSupportedSettings[ 'from_email' ] || mailerSupportedSettings[ 'from_email_force' ] )
			);

			// Toggle quick connect From Email field and disable inputs when hidden
			// to prevent split fields from being submitted for other mailers.
			$quickConnectFromEmail.toggle( isQuickConnectActive );
			$quickConnectFromEmail.find( 'input' ).prop( 'disabled', ! isQuickConnectActive );

			// Special case: "from name" (group settings).
			$mainSettingInGroup = $( '.js-easy-wp-smtp-setting-from_name' );

			$mainSettingInGroup.closest( '.easy-wp-smtp-setting-row' ).toggle(
				mailerSupportedSettings[ 'from_name' ] || mailerSupportedSettings[ 'from_name_force' ]
			);

			// Special case: "return path" (group settings).
			$mainSettingInGroup = $( '.js-easy-wp-smtp-setting-return-path' );

			$mainSettingInGroup.closest( '.easy-wp-smtp-setting-row' ).toggle(
				!!mailerSupportedSettings[ 'return_path' ]
			);
		},

		/**
		 * Set jQuery-Confirm default options.
		 *
		 * @since 2.0.0
		 */
		setJQueryConfirmDefaults: function() {

			jconfirm.defaults = {
				typeAnimated: false,
				draggable: false,
				animateFromElement: false,
				theme: 'modern',
				boxWidth: '450px',
				useBootstrap: false
			};
		},

		/**
		 * Display the modal with provided text and icon.
		 *
		 * @since 2.0.0
		 *
		 * @param {string}   message        The message to be displayed in the modal.
		 * @param {string}   icon           The icon name from /assets/images/icons/ to be used in modal.
		 * @param {string}   type           The type of the message (red, green, orange, blue, purple, dark).
		 * @param {Function} actionCallback The action callback function.
		 */
		displayAlertModal: function( message, icon, type, actionCallback = undefined ) {

			type = type || 'default';
			actionCallback = actionCallback || function() {
			};

			$.alert( {
				backgroundDismiss: true,
				escapeKey: true,
				animationBounce: 1,
				type: type,
				closeIcon: true,
				title: false,
				icon: icon ? app.getModalIcon( icon ) : '',
				content: message,
				buttons: {
					confirm: {
						text: easy_wp_smtp.ok_text,
						btnClass: 'easy-wp-smtp-btn easy-wp-smtp-btn-md',
						keys: [ 'enter' ],
						action: actionCallback
					}
				}
			} );
		},

		/**
		 * Remove transient query params from the URL without a page reload.
		 *
		 * Useful for cleaning up one-time result params after they have been
		 * read and rendered on the current page load.
		 *
		 * @since 2.14.0
		 *
		 * @param {string[]} params List of query parameter names to remove.
		 */
		cleanQueryParams: function( params ) {

			try {
				var url   = new URL( window.location.href );
				var dirty = false;

				params.forEach( function( param ) {
					if ( url.searchParams.has( param ) ) {
						url.searchParams.delete( param );
						dirty = true;
					}
				} );

				if ( dirty ) {
					window.history.replaceState( {}, document.title, url.toString() );
				}
			} catch ( e ) {}
		},

		/**
		 * Returns prepared modal icon.
		 *
		 * @since 2.0.0
		 *
		 * @param {string} icon The icon name from /assets/images/icons/ to be used in modal.
		 *
		 * @returns {string} Modal icon HTML.
		 */
		getModalIcon: function( icon ) {

			return '"></i><img src="' + easy_wp_smtp.plugin_url + '/assets/images/icons/' + icon + '.svg" alt=""><i class="';
		},
	};

	// Provide access to public functions/properties.
	return app;
}( document, window, jQuery ) );

// Initialize.
EasyWPSMTP.Admin.Settings.init();
