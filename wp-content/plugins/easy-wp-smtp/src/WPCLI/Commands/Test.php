<?php

namespace EasyWPSMTP\WPCLI\Commands;

use WP_CLI;
use EasyWPSMTP\EmailSendingDebug;
use EasyWPSMTP\Helpers\EmailAddress;
use EasyWPSMTP\Options;
use EasyWPSMTP\TestEmail\TestEmail;

/**
 * Send a test email via the currently configured mailer.
 *
 * @since 2.15.0
 */
class Test {

	/**
	 * Send a test email via the currently configured mailer.
	 *
	 * ## OPTIONS
	 *
	 * <recipient>
	 * : Email address to send the test message to.
	 *
	 * [--plain]
	 * : Send as plain text instead of HTML.
	 *
	 * ## EXAMPLES
	 *
	 *     wp easy-wp-smtp test you@example.com
	 *     wp easy-wp-smtp test you@example.com --plain
	 *
	 * @since 2.15.0
	 *
	 * @param array $args       Positional args.
	 * @param array $assoc_args Associative args.
	 *
	 * @return void
	 */
	public function __invoke( $args, $assoc_args ) {

		$recipient = EmailAddress::get_valid_ascii_email( $args[0] ?? null );

		if ( ! $recipient ) {
			WP_CLI::error( __( 'Pass a valid recipient: wp easy-wp-smtp test <recipient>', 'easy-wp-smtp' ) );
		}

		$mailer = Options::init()->get( 'mail', 'mailer' );

		if ( $mailer === '' || $mailer === 'mail' ) {
			WP_CLI::error( __( 'No mailer is configured. Run `wp easy-wp-smtp setup ...` first.', 'easy-wp-smtp' ) );
		}

		$test = ( new TestEmail() )->as_html( ! isset( $assoc_args['plain'] ) );

		$test->send( $recipient );

		if ( $test->is_successful() ) {
			WP_CLI::success(
				sprintf(
					/* translators: %1$s is the recipient email address. %2$s is the mailer slug (e.g. smtp, sendgrid). Recipient and mailer slug are not translated. */
					__( 'Test email sent to %1$s via mailer "%2$s".', 'easy-wp-smtp' ),
					$recipient,
					$mailer
				)
			);

			return;
		}

		$record = EmailSendingDebug::get( $test->get_connection()->get_id() );

		WP_CLI::error(
			sprintf(
				/* translators: %s is the underlying error message returned by wp_mail() / the mailer (already localized or quoted verbatim from the mailer response). */
				__( 'Test email failed: %s', 'easy-wp-smtp' ),
				! empty( $record['error_message'] ) ? $record['error_message'] : __( 'wp_mail() returned false (no further detail available).', 'easy-wp-smtp' )
			)
		);
	}
}
