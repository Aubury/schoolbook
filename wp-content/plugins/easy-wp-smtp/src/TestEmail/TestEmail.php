<?php

namespace EasyWPSMTP\TestEmail;

use ReflectionClass;
use WP_Error;
use EasyWPSMTP\Admin\DomainChecker;
use EasyWPSMTP\Conflicts;
use EasyWPSMTP\ConnectionInterface;
use EasyWPSMTP\EmailSendingDebug;
use EasyWPSMTP\MailCatcherInterface;
use EasyWPSMTP\WP;

/**
 * Class TestEmail.
 *
 * Sends a test email on behalf of any caller (admin test page, setup wizard,
 * future contexts) and exposes the result + diagnostics.
 *
 * @since 2.15.0
 */
class TestEmail {

	/**
	 * Test email sending failed.
	 *
	 * @since 2.15.0
	 *
	 * @const int
	 */
	const FAILED = 0;

	/**
	 * Test email sent successfully.
	 *
	 * @since 2.15.0
	 *
	 * @const int
	 */
	const SUCCESS = 1;

	/**
	 * Test email domain check failed.
	 *
	 * @since 2.15.0
	 *
	 * @const int
	 */
	const FAILED_DOMAIN_CHECK = 2;

	/**
	 * X-Mailer-Type header value for the admin Email Test page.
	 *
	 * @since 2.15.0
	 *
	 * @const string
	 */
	const CONTEXT_ADMIN_TEST = 'EasyWPSMTP/Admin/Test';

	/**
	 * X-Mailer-Type header value for the Setup Wizard configuration check.
	 *
	 * @since 2.15.0
	 *
	 * @const string
	 */
	const CONTEXT_SETUP_WIZARD = 'EasyWPSMTP/Admin/SetupWizard/Test';

	/**
	 * Debug info prefix of a failure record for a test email that bypassed Easy WP SMTP.
	 *
	 * @since 2.16.0
	 *
	 * @const string
	 */
	const MAILER_REPLACED_DEBUG_PREFIX = 'Replaced mailer: ';

	/**
	 * Error key of a failure record for a test email that bypassed Easy WP SMTP.
	 *
	 * @since 2.16.0
	 *
	 * @const string
	 */
	private const MAILER_REPLACED_ERROR_KEY = 'mailer_replaced';

	/**
	 * Caller context. Drives the X-Mailer-Type header read by MailCatcherTrait,
	 * Pro/SmartRouting and Pro/Emails/Logs/Email.
	 *
	 * @since 2.15.0
	 *
	 * @var string
	 */
	private $context = self::CONTEXT_ADMIN_TEST;

	/**
	 * Test email connection. Defaults to the primary connection when not set.
	 *
	 * @since 2.15.0
	 *
	 * @var ConnectionInterface|null
	 */
	private $connection;

	/**
	 * Whether to send as HTML (true) or plain text (false).
	 *
	 * @since 2.15.0
	 *
	 * @var bool
	 */
	private $is_html = true;

	/**
	 * Whether to run the DomainChecker after a successful send.
	 *
	 * @since 2.15.0
	 *
	 * @var bool
	 */
	private $run_domain_check = false;

	/**
	 * Custom subject to send instead of the default test-email subject.
	 *
	 * @since 2.15.0
	 *
	 * @var string
	 */
	private $custom_subject = '';

	/**
	 * Custom body to send instead of the default test-email message.
	 *
	 * @since 2.15.0
	 *
	 * @var string
	 */
	private $custom_message = '';

	/**
	 * Test email result.
	 *
	 * @since 2.15.0
	 *
	 * @var int|null
	 */
	private $result = null;

	/**
	 * Domain Checker API object, populated when domain check is enabled and the send succeeded.
	 *
	 * @since 2.6.0
	 *
	 * @var DomainChecker|null
	 */
	private $domain_checker;

	/**
	 * Set the connection used to send the test email.
	 *
	 * @since 2.15.0
	 *
	 * @param ConnectionInterface $connection Connection object.
	 *
	 * @return self
	 */
	public function with_connection( ConnectionInterface $connection ) {

		$this->connection = $connection;

		return $this;
	}

	/**
	 * Set the caller context (drives the X-Mailer-Type header).
	 *
	 * @since 2.15.0
	 *
	 * @param string $context One of the CONTEXT_* constants.
	 *
	 * @return self
	 */
	public function with_context( $context ) {

		$this->context = (string) $context;

		return $this;
	}

	/**
	 * Toggle HTML vs plain text body.
	 *
	 * @since 2.15.0
	 *
	 * @param bool $is_html True for HTML, false for plain text.
	 *
	 * @return self
	 */
	public function as_html( $is_html ) {

		$this->is_html = (bool) $is_html;

		return $this;
	}

	/**
	 * Toggle DomainChecker invocation after a successful send.
	 *
	 * @since 2.15.0
	 *
	 * @param bool $run True to run the domain check, false to skip.
	 *
	 * @return self
	 */
	public function with_domain_check( $run ) {

		$this->run_domain_check = (bool) $run;

		return $this;
	}

	/**
	 * Set a custom subject, used instead of the default test-email subject.
	 *
	 * @since 2.15.0
	 *
	 * @param string $subject Custom subject. Empty string keeps the default.
	 *
	 * @return self
	 */
	public function with_custom_subject( $subject ) {

		$this->custom_subject = (string) $subject;

		return $this;
	}

	/**
	 * Set a custom body, used instead of the default test-email message.
	 *
	 * @since 2.15.0
	 *
	 * @param string $message Custom body. Empty string keeps the default.
	 *
	 * @return self
	 */
	public function with_custom_message( $message ) {

		$this->custom_message = (string) $message;

		return $this;
	}

	/**
	 * Whether the send succeeded (with or without domain-check issues).
	 *
	 * @since 2.15.0
	 *
	 * @return bool
	 */
	public function is_successful() {

		return $this->result === self::SUCCESS || $this->result === self::FAILED_DOMAIN_CHECK;
	}

	/**
	 * Get the raw result constant.
	 *
	 * @since 2.15.0
	 *
	 * @return int|null
	 */
	public function get_result() {

		return $this->result;
	}

	/**
	 * Get the context this test email was sent in.
	 *
	 * @since 2.16.0
	 *
	 * @return string
	 */
	public function get_context() {

		return $this->context;
	}

	/**
	 * Whether this test email was sent as HTML.
	 *
	 * @since 2.16.0
	 *
	 * @return bool
	 */
	public function is_html() {

		return (bool) $this->is_html;
	}

	/**
	 * Get the DomainChecker instance populated after a successful send (when enabled).
	 *
	 * @since 2.15.0
	 *
	 * @return DomainChecker|null
	 */
	public function get_domain_checker() {

		return $this->domain_checker;
	}

	/**
	 * Get the connection used for the send.
	 *
	 * @since 2.15.0
	 *
	 * @return ConnectionInterface|null
	 */
	public function get_connection() {

		return $this->connection;
	}

	/**
	 * Send the test email.
	 *
	 * Lifted from TestTab::process_post() with the form-data plumbing replaced by
	 * fluent setters; the wp_mail() / ob_start / DomainChecker block stays identical.
	 *
	 * @since 2.15.0
	 *
	 * @param string $recipient Recipient email address.
	 *
	 * @return int|null Result constant (SUCCESS, FAILED, FAILED_DOMAIN_CHECK), or null when validation failed.
	 */
	public function send( $recipient ) { // phpcs:ignore WPForms.PHP.HooksMethod.InvalidPlaceForAddingHooks, Generic.Metrics.CyclomaticComplexity.MaxExceeded -- Paired add/remove hooks scope the HTML content-type and the wp_mail_failed capture to this single test send.

		$recipient = wp_unslash( $recipient );
		$recipient = WP::is_email( $recipient ) ? $recipient : false;

		if ( empty( $recipient ) ) {
			return null;
		}

		if ( ! $this->connection ) {
			$this->connection = easy_wp_smtp()->get_connections_manager()->get_primary_connection();
		}

		easy_wp_smtp()->get_processor()->get_phpmailer();

		// The plugin mailer clears this too, but only when it runs.
		EmailSendingDebug::clear( $this->connection->get_id() );

		$subject = sprintf(
			/* translators: %1$s - plugin name (Easy WP SMTP), %2$s - email address a test email will be sent to. */
			__( '%1$s: Test email to %2$s', 'easy-wp-smtp' ),
			'Easy WP SMTP',
			$recipient
		);
		$headers = [ 'X-Mailer-Type:' . $this->context ];

		if ( $this->is_html ) {
			add_filter( 'wp_mail_content_type', [ __CLASS__, 'set_test_html_content_type' ] );

			$subject = sprintf(
				/* translators: %1$s - plugin name (Easy WP SMTP), %2$s - email address a test email will be sent to. */
				__( '%1$s: HTML Test email to %2$s', 'easy-wp-smtp' ),
				'Easy WP SMTP',
				$recipient
			);
			$headers[] = 'Content-Type: text/html';
		}

		// A custom subject/body (admin Test Email "custom" option) overrides the defaults.
		if ( $this->custom_subject !== '' ) {
			$subject = $this->custom_subject;
		}

		$message = $this->custom_message !== '' ? $this->custom_message : $this->get_email_message( $this->is_html );

		$wp_mail_error = null;
		$capture_error = static function ( $error ) use ( &$wp_mail_error ) {
			$wp_mail_error = $error;
		};

		add_action( 'wp_mail_failed', $capture_error );

		// Send the test mail.
		$result = wp_mail(
			$recipient,
			$subject,
			$message,
			$headers
		);

		remove_action( 'wp_mail_failed', $capture_error );

		if ( $this->is_html ) {
			remove_filter( 'wp_mail_content_type', [ __CLASS__, 'set_test_html_content_type' ] );
		}

		$foreign_mailer_class = $this->get_replaced_mailer_class();

		$this->record_unrecorded_failure( $result, $foreign_mailer_class, $wp_mail_error );

		/*
		 * Notify a user about the results.
		 */
		if ( $result && empty( $foreign_mailer_class ) ) {
			if ( $this->run_domain_check ) {
				$connection_options = $this->connection->get_options();
				$mailer             = $connection_options->get( 'mail', 'mailer' );
				$email              = $connection_options->get( 'mail', 'from_email' );
				$domain             = '';

				// Add the optional sending domain parameter.
				if ( in_array( $mailer, [ 'mailgun', 'sendinblue', 'sendgrid' ], true ) ) {
					$domain = $connection_options->get( $mailer, 'domain' );
				}

				$this->domain_checker = new DomainChecker( $mailer, $email, $domain, $this->connection );

				// A check that couldn't run says nothing about deliverability, so the send counts as a plain success.
				$this->result = $this->domain_checker->no_issues() || $this->domain_checker->is_unavailable() ? self::SUCCESS : self::FAILED_DOMAIN_CHECK;
			} else {
				$this->result = self::SUCCESS;
			}
		} else {
			$this->result = self::FAILED;
		}

		/**
		 * Fires after a test email has been sent and its result resolved.
		 *
		 * @since 2.16.0
		 *
		 * @param TestEmail $test_email The test email instance, carrying the result.
		 */
		do_action( 'easy_wp_smtp_test_email_send_after', $this ); // phpcs:ignore WPForms.PHP.ValidateHooks.InvalidHookName -- Hook name drops the repeated namespace/class segment per project convention.

		return $this->result;
	}

	/**
	 * Record a failed test email the plugin mailer left no record for.
	 *
	 * @since 2.16.0
	 *
	 * @param bool          $is_sent              Whether wp_mail() reported the email as sent.
	 * @param string        $foreign_mailer_class Class of the object that replaced the plugin mailer, or empty string.
	 * @param WP_Error|null $wp_mail_error        Error passed to `wp_mail_failed` during the send.
	 */
	private function record_unrecorded_failure( $is_sent, $foreign_mailer_class, $wp_mail_error ) {

		if ( ! empty( $foreign_mailer_class ) ) {
			$this->record_failure(
				sprintf(
					/* translators: %s - plugin name, or a description with the PHP class name. */
					__( 'The test email bypassed Easy WP SMTP: %s replaced the WordPress mailer while the email was being sent.', 'easy-wp-smtp' ),
					$this->get_mailer_owner_label( $foreign_mailer_class )
				),
				self::MAILER_REPLACED_ERROR_KEY,
				// Untranslated, so the failure registry can match it on any site language.
				self::MAILER_REPLACED_DEBUG_PREFIX . $foreign_mailer_class
			);
		} elseif ( ! $is_sent && empty( EmailSendingDebug::get( $this->connection->get_id() ) ) ) {
			// The send failed before the plugin mailer ran, so it left no record.
			$this->record_failure(
				$wp_mail_error instanceof WP_Error
					? $wp_mail_error->get_error_message()
					: __( 'wp_mail() returned false (no further detail available).', 'easy-wp-smtp' )
			);
		}
	}

	/**
	 * Record a test email failure the plugin mailer did not record, so it reports like any other.
	 *
	 * @since 2.16.0
	 *
	 * @param string $error_message     Human-readable error message.
	 * @param string $error_key         Composite error key, or empty string when none.
	 * @param string $mailer_debug_info Mailer debug info, or empty string when none.
	 */
	private function record_failure( $error_message, $error_key = '', $mailer_debug_info = '' ) {

		$connection_options = $this->connection->get_options();
		$conflicts          = new Conflicts();

		EmailSendingDebug::set(
			$this->connection->get_id(),
			[
				'occurred_at'       => time(),
				'context'           => 'test',
				'status'            => 'failed',
				'mailer'            => $connection_options->get( 'mail', 'mailer' ),
				'error_code'        => '',
				'error_key'         => $error_key,
				'error_message'     => $error_message,
				'debug_event_id'    => false,
				'wp_version'        => get_bloginfo( 'version' ),
				'is_multisite'      => is_multisite(),
				'php_version'       => PHP_VERSION,
				'plugin_version'    => EasyWPSMTP_PLUGIN_VERSION,
				'constants_enabled' => $connection_options->is_const_enabled(),
				'conflicts'         => $conflicts->is_detected() ? $conflicts->get_all_conflict_names() : [],
				'mailer_debug_info' => $mailer_debug_info,
				'smtp_debug_info'   => '',
			]
		);
	}

	/**
	 * Get a readable name for whoever defined a PHP class: the plugin, mu-plugin or theme name, or the class name.
	 *
	 * @since 2.16.0
	 *
	 * @param string $class_name Class name.
	 *
	 * @return string
	 */
	private function get_mailer_owner_label( $class_name ) {

		$initiator = WP::get_initiator( (string) ( new ReflectionClass( $class_name ) )->getFileName() );

		// A plain PHPMailer is defined in WP Core, but it is another plugin or theme that created it.
		if ( ! empty( $initiator['name'] ) && in_array( $initiator['type'], [ 'plugin', 'mu-plugin', 'theme' ], true ) ) {
			return $initiator['name'];
		}

		/* translators: %s - PHP class name. */
		return sprintf( __( 'Another plugin or theme (class %s)', 'easy-wp-smtp' ), $class_name );
	}

	/**
	 * Get the class of the object that replaced the MailCatcher in the global PHPMailer.
	 *
	 * @since 2.16.0
	 *
	 * @return string Empty when the global holds the MailCatcher or no object.
	 */
	private function get_replaced_mailer_class() {

		global $phpmailer;

		if ( ! is_object( $phpmailer ) || $phpmailer instanceof MailCatcherInterface ) {
			return '';
		}

		return get_class( $phpmailer );
	}

	/**
	 * Get the email message that should be sent.
	 *
	 * @since 1.4.0
	 *
	 * @param bool $is_html Whether to send an HTML email or plain text.
	 *
	 * @return string
	 */
	private function get_email_message( $is_html = true ) {

		// Default plain text version of the email.
		$message = self::get_email_message_text();

		if ( $is_html ) {
			$message = $this->get_email_message_html();
		}

		return $message;
	}

	/**
	 * Get the HTML prepared message for test email.
	 *
	 * @since 1.4.0
	 *
	 * @return string
	 */
	private function get_email_message_html() {

		ob_start();
		?>
		<!doctype html>
		<html lang="en">
		<head>
			<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
			<meta http-equiv="X-UA-Compatible" content="IE=edge">
			<meta name="viewport" content="width=device-width">
			<title><?php esc_html_e( 'Easy WP SMTP Test Email', 'easy-wp-smtp' ); ?></title>
			<style type="text/css">@media only screen and (max-width: 599px) {table.body .container {width: 95% !important;}.header {padding: 30px 15px 30px 15px !important;}.content, .education-main {padding: 40px 30px !important;} .education-footer {padding: 20px 30px !important;}.guaranty-badge {display: none !important;}.education-footer p {text-align: left !important;}}</style>
		</head>
		<body style="height: 100% !important; width: 100% !important; min-width: 100%; -moz-box-sizing: border-box; -webkit-box-sizing: border-box; box-sizing: border-box; -webkit-font-smoothing: antialiased !important; -moz-osx-font-smoothing: grayscale !important; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #3A3A56; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; padding: 0; margin: 0; Margin: 0; font-size: 14px; mso-line-height-rule: exactly; line-height: 140%; background-color: #F2F2F4; text-align: center;">
		<table border="0" cellpadding="0" cellspacing="0" width="100%" height="100%" class="body" style="border-collapse: collapse; border-spacing: 0; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; height: 100% !important; width: 100% !important; min-width: 100%; -moz-box-sizing: border-box; -webkit-box-sizing: border-box; box-sizing: border-box; -webkit-font-smoothing: antialiased !important; -moz-osx-font-smoothing: grayscale !important; background-color: #F2F2F4; color: #3A3A56; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; padding: 0; margin: 0; Margin: 0; text-align: left; font-size: 14px; mso-line-height-rule: exactly; line-height: 140%;">
			<tr style="padding: 0; vertical-align: top; text-align: left;">
				<td align="center" valign="top" class="body-inner easy-wp-smtp" style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #3A3A56; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; padding: 0; margin: 0; Margin: 0; font-size: 14px; mso-line-height-rule: exactly; line-height: 140%; text-align: center;">
					<!-- Container -->
					<table border="0" cellpadding="0" cellspacing="0" class="container" style="border-collapse: collapse; border-spacing: 0; padding: 0; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; width: 600px; margin: 0 auto 30px auto; Margin: 0 auto 30px auto; text-align: inherit;">
						<!-- Header -->
						<tr style="padding: 0; vertical-align: top; text-align: left;">
							<td align="center" valign="middle" class="header" style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #3A3A56; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; margin: 0; Margin: 0; font-size: 14px; mso-line-height-rule: exactly; line-height: 140%; text-align: center; padding: 30px 30px 30px 30px;">
								<img src="<?php echo esc_url( easy_wp_smtp()->plugin_url . '/assets/images/email/easy-wp-smtp.png' ); ?>" width="308" alt="<?php esc_attr_e( 'Easy WP SMTP Logo', 'easy-wp-smtp' ); ?>" style="outline: none; text-decoration: none; max-width: 100%; clear: both; -ms-interpolation-mode: bicubic; display: inline-block !important; width: 308px;">
							</td>
						</tr>
						<!-- Content -->
						<tr style="padding: 0; vertical-align: top; text-align: left;">
							<td align="left" valign="top" class="content" style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #3A3A56; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; margin: 0; Margin: 0; text-align: left; font-size: 14px; mso-line-height-rule: exactly; line-height: 140%; background-color: #ffffff; padding-top: 60px;padding-bottom: 60px;padding-left: 60px;padding-right: 60px;">
								<div class="success" style="text-align: center;">
									<p class="check" style="-ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #3A3A56; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; padding: 0; font-size: 14px; mso-line-height-rule: exactly; line-height: 140%; margin: 0 auto 40px auto; Margin: 0 auto 40px auto; text-align: center;">
										<img src="<?php echo esc_url( easy_wp_smtp()->plugin_url . '/assets/images/email/icon-check.png' ); ?>" width="64" alt="<?php esc_attr_e( 'Success', 'easy-wp-smtp' ); ?>" style="outline: none; text-decoration: none; max-width: 100%; clear: both; -ms-interpolation-mode: bicubic; display: block; margin: 0 auto 0 auto; Margin: 0 auto 0 auto; width: 64px;">
									</p>
									<p class="text-extra-large text-center congrats" style="-ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #09092C; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; padding: 0; mso-line-height-rule: exactly; line-height: 140%; font-size: 20px; text-align: center; margin: 0 0 40px 0; Margin: 0 0 40px 0;">
										<?php esc_html_e( 'Congrats, test email was sent successfully!', 'easy-wp-smtp' ); ?>
									</p>
									<p class="text-large" style="-ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #3A3A56; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; padding: 0; text-align: left; mso-line-height-rule: exactly; line-height: 140%; margin: 0 0 40px 0; Margin: 0 0 40px 0; font-size: 16px;">
										<?php esc_html_e( 'Thank you for using Easy WP SMTP. We\'re on a mission to make sure your emails actually get delivered.', 'easy-wp-smtp' ); ?>
									</p>
									<p style="-ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #6F6F84; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; padding: 0; text-align: left; font-size: 14px; mso-line-height-rule: exactly; line-height: 140%; margin: 0 0 0px 0; Margin: 0 0 0px 0;">
										<strong>Syed Balkhi</strong><br>
										<?php
										echo esc_html(
											sprintf(
												/* translators: %s - company name (SendLayer). */
												__( 'CEO, %s', 'easy-wp-smtp' ),
												'SendLayer'
											)
										);
										?>
									</p>
								</div>
							</td>
						</tr>

						<?php if ( ! easy_wp_smtp()->is_pro() ) : ?>
							<tr style="padding: 0; vertical-align: top; text-align: left;">
								<td align="left" valign="top" class="education-main" style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #444; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; margin: 0; Margin: 0; font-size: 14px; mso-line-height-rule: exactly; line-height: 140%; background-color: #DBEDE6; text-align: left !important; padding-top: 60px;padding-bottom: 60px;padding-left: 60px;padding-right: 60px;">
									<h6 style="padding: 0; color: #02150D; word-wrap: normal; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: bold; mso-line-height-rule: exactly; line-height: 130%; font-size: 17px; text-align: left; margin: 0 0 20px 0; Margin: 0 0 20px 0;">
										<?php esc_html_e( 'Unlock Powerful Features with Easy WP SMTP Pro', 'easy-wp-smtp' ); ?>
									</h6>

									<table style="border-collapse: collapse; border-spacing: 0; padding: 0; vertical-align: top; text-align: left; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; width: 100% !important;">
										<tr style="padding: 0; vertical-align: top; text-align: left;">
											<td style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #444; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; margin: 0; Margin: 0; mso-line-height-rule: exactly; text-align: left; padding: 0 0 0 0; line-height: 100%;width: 67%;">
												<table style="border-collapse: collapse; border-spacing: 0; padding: 0; vertical-align: top; text-align: left; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; width: 100% !important; margin-bottom: 5px;">
													<tr style="padding: 0; vertical-align: top; text-align: left;">
														<td style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #444; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; margin: 0; Margin: 0; mso-line-height-rule: exactly; text-align: left; line-height: 140%; padding-bottom: 15px; padding-top: 0; padding-right: 10px;padding-left: 0; width: 16px;">
															<img src="<?php echo esc_url( easy_wp_smtp()->plugin_url . '/assets/images/email/check.png' ); ?>" width="16" alt="<?php esc_attr_e( 'Check', 'easy-wp-smtp' ); ?>" style="outline: none; text-decoration: none; max-width: 100%; clear: both; -ms-interpolation-mode: bicubic; width: 16px; vertical-align: middle;">
														</td>
														<td style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #444; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; margin: 0; Margin: 0; mso-line-height-rule: exactly; text-align: left; line-height: 140%; padding-bottom: 15px; padding-top: 0; padding-right: 0;padding-left: 0;font-size: 15px;">
															<?php esc_html_e( 'Detailed Email Logs', 'easy-wp-smtp' ); ?>
														</td>
													</tr>
													<tr style="padding: 0; vertical-align: top; text-align: left;">
														<td style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #444; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; margin: 0; Margin: 0; mso-line-height-rule: exactly; text-align: left; line-height: 140%; padding-bottom: 15px; padding-top: 0; padding-right: 10px;padding-left: 0;width: 16px;">
															<img src="<?php echo esc_url( easy_wp_smtp()->plugin_url . '/assets/images/email/check.png' ); ?>" width="16" alt="<?php esc_attr_e( 'Check', 'easy-wp-smtp' ); ?>" style="outline: none; text-decoration: none; max-width: 100%; clear: both; -ms-interpolation-mode: bicubic; width: 16px;vertical-align: middle;">
														</td>
														<td style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #444; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; margin: 0; Margin: 0; mso-line-height-rule: exactly; text-align: left; line-height: 140%; padding-bottom: 15px; padding-top: 0; padding-right: 0;padding-left: 0;font-size: 15px;">
															<?php esc_html_e( 'Complete Email Reports', 'easy-wp-smtp' ); ?>
														</td>
													</tr>
													<tr style="padding: 0; vertical-align: top; text-align: left;">
														<td style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #444; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; margin: 0; Margin: 0; mso-line-height-rule: exactly; text-align: left; line-height: 140%; padding-bottom: 15px; padding-top: 0; padding-right: 10px;padding-left: 0;width: 16px;">
															<img src="<?php echo esc_url( easy_wp_smtp()->plugin_url . '/assets/images/email/check.png' ); ?>" width="16" alt="<?php esc_attr_e( 'Check', 'easy-wp-smtp' ); ?>" style="outline: none; text-decoration: none; max-width: 100%; clear: both; -ms-interpolation-mode: bicubic; width: 16px;vertical-align: middle;">
														</td>
														<td style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #444; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; margin: 0; Margin: 0; mso-line-height-rule: exactly; text-align: left; line-height: 140%; padding-bottom: 15px; padding-top: 0; padding-right: 0;padding-left: 0;font-size: 15px;">
															<?php esc_html_e( 'Enhanced Weekly Email Summary', 'easy-wp-smtp' ); ?>
														</td>
													</tr>
												</table>

												<table class="button" style="border-collapse: collapse; border-spacing: 0; padding: 0; vertical-align: top; text-align: left; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; width: 100%; max-width: 202px;">
													<tr style="padding: 0; vertical-align: top; text-align: left;">
														<td class="button-inner" style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #444; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; margin: 0; Margin: 0; text-align: left; font-size: 14px; mso-line-height-rule: exactly; line-height: 100%; padding: 0 0 0 0;">
															<table style="border-collapse: collapse; border-spacing: 0; padding: 0; vertical-align: top; text-align: left; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; width: 100% !important;">
																<tr style="padding: 0; vertical-align: top; text-align: left;">
																	<td style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; padding: 0; margin: 0; Margin: 0; font-size: 16px; text-align: center; color: #ffffff; background: #0F8A56; border-radius: 4px; mso-line-height-rule: exactly; line-height: 100%;">
																		<a href="<?php echo esc_url( easy_wp_smtp()->get_upgrade_link( 'email-test' ) ); ?>" style="-ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; margin: 0; Margin: 0; font-family: Helvetica, Arial, sans-serif; font-weight: bold; color: #ffffff; text-decoration: none; display: inline-block; border: 0 solid #0F8A56; mso-line-height-rule: exactly; line-height: 100%; padding: 12px 20px 12px 20px; font-size: 16px; text-align: center; width: 100%; padding-left: 0; padding-right: 0;">
																			<?php esc_html_e( 'Upgrade to Pro Today', 'easy-wp-smtp' ); ?>
																		</a>
																	</td>
																</tr>
															</table>
														</td>
													</tr>
												</table>
											</td>

											<td class="guaranty-badge" align="right" style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #444; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; margin: 0; Margin: 0; mso-line-height-rule: exactly; text-align: right; padding: 0 0 0 0; line-height: 140%; width: 33%;">
												<img src="<?php echo esc_url( easy_wp_smtp()->plugin_url . '/assets/images/email/14days-badge.png' ); ?>" width="155" alt="<?php esc_attr_e( 'Check', 'easy-wp-smtp' ); ?>" style="outline: none; text-decoration: none; max-width: 100%; clear: both; -ms-interpolation-mode: bicubic; width: 155px;">
											</td>
										</tr>
									</table>
								</td>
							</tr>

							<tr style="padding: 0; vertical-align: top; text-align: left;">
								<td align="left" valign="top" class="education-footer" style="word-wrap: break-word; -webkit-hyphens: auto; -moz-hyphens: auto; hyphens: auto; border-collapse: collapse !important; vertical-align: top; mso-table-lspace: 0pt; mso-table-rspace: 0pt; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #444; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; margin: 0; Margin: 0; font-size: 14px; mso-line-height-rule: exactly; line-height: 140%; background-color: #B7DCCC; text-align: left !important; padding-top: 20px;padding-bottom: 20px;padding-left: 55px;padding-right: 55px;">
									<p class="text-large last" style="-ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; color: #042315; font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; font-weight: normal; padding: 0; mso-line-height-rule: exactly; line-height: 140%; font-size: 14px; text-align: center; margin: 0 0 0 0; Margin: 0 0 0 0;">
										<?php
										echo wp_kses(
											sprintf(
												/* translators: %s - discount, e.g. "save 50% today". */
												esc_html__( 'Upgrade to the Pro and %s, automatically applied at checkout.', 'easy-wp-smtp' ),
												'<span style="font-weight:bold;color:#0B613C;text-transform: uppercase;">' . esc_html__( 'save 50% today', 'easy-wp-smtp' ) . '</span>'
											),
											[ 'span' => [ 'style' => [] ] ]
										);
										?>
									</p>
								</td>
							</tr>
						<?php endif; ?>
					</table>
				</td>
			</tr>
		</table>
		</body>
		</html>

		<?php
		$message = ob_get_clean();

		return $message;
	}

	/**
	 * Get the plain text prepared message for test email.
	 *
	 * @since 1.4.0
	 * @since 1.5.0 Display an upsell to Easy WP SMTP Pro if free version installed.
	 * @since 2.6.0 Change visibility, so it can be used elsewhere.
	 *
	 * @return string
	 */
	public static function get_email_message_text() {

		$intro = __( 'Congrats, test email was sent successfully!', 'easy-wp-smtp' ) . "\n\n";

		$signature = '- Syed Balkhi' . "\n" .
			sprintf(
				/* translators: %s - company name (SendLayer). */
				__( 'CEO, %s', 'easy-wp-smtp' ),
				'SendLayer'
			);

		if ( easy_wp_smtp()->is_pro() ) {
			// Easy WP SMTP Pro paid installed.
			return $intro .
				__( 'Thank you for using Easy WP SMTP. We\'re on a mission to make sure your emails actually get delivered.', 'easy-wp-smtp' ) . "\n\n" .
				$signature;
		}

		// Free Easy WP SMTP is installed.
		$features = [
			__( 'Log all emails and export your email logs in different formats', 'easy-wp-smtp' ),
			__( 'Send emails with Amazon SES / Microsoft 365/ Zoho Mail', 'easy-wp-smtp' ),
			__( 'Track opens and clicks to measure engagement', 'easy-wp-smtp' ),
			__( 'Resend failed emails from your email log', 'easy-wp-smtp' ),
			__( 'Create email reports and graphs', 'easy-wp-smtp' ),
			__( 'Get help from our world-class support team', 'easy-wp-smtp' ),
		];

		return $intro .
			__( 'Thank you for trying out Easy WP SMTP. We are on a mission to make sure your emails actually get delivered.', 'easy-wp-smtp' ) . "\n\n" .
			__( 'If you find this free plugin useful, please consider giving Easy WP SMTP Pro a try!', 'easy-wp-smtp' ) . "\n\n" .
			'https://easywpsmtp.com/lite-upgrade/' . "\n\n" .
			__( 'Unlock These Powerful Features with Easy WP SMTP Pro:', 'easy-wp-smtp' ) . "\n\n" .
			'+ ' . implode( "\n+ ", $features ) . "\n\n" .
			$signature;
	}

	/**
	 * Set the HTML content type for a test email.
	 *
	 * @since 1.4.0
	 *
	 * @return string
	 */
	public static function set_test_html_content_type() {

		return 'text/html';
	}
}
