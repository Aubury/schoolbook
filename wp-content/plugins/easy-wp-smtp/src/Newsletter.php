<?php

namespace EasyWPSMTP;

use EasyWPSMTP\Helpers\Helpers;

/**
 * Subscribing to the Easy WP SMTP newsletter.
 *
 * @since 2.16.0
 */
class Newsletter {

	/**
	 * Subscription endpoint URL.
	 *
	 * @since 2.16.0
	 *
	 * @var string
	 */
	private const ENDPOINT = 'https://connect.easywpsmtp.com/subscribe/drip/';

	/**
	 * Subscribe an email address to the newsletter.
	 *
	 * @since 2.16.0
	 *
	 * @param string $email Email address to subscribe.
	 */
	public function subscribe( $email ) {

		$body = [
			'email' => base64_encode( $email ), // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
		];

		$wpforms_version_type = $this->get_wpforms_version_type();

		if ( ! empty( $wpforms_version_type ) ) {
			$body['wpforms_version_type'] = $wpforms_version_type;
		}

		wp_remote_post(
			self::ENDPOINT,
			[
				'user-agent' => Helpers::get_default_user_agent(),
				'body'       => $body,
			]
		);

		/**
		 * Fires after an email address has been submitted to the newsletter.
		 *
		 * @since 2.16.0
		 *
		 * @param string $email The submitted email address.
		 */
		do_action( 'easy_wp_smtp_newsletter_subscribe_after', $email ); // phpcs:ignore WPForms.PHP.ValidateHooks.InvalidHookName
	}

	/**
	 * Get the WPForms version type if it's installed.
	 *
	 * @since 2.16.0
	 *
	 * @return false|string Return `false` if WPForms is not installed, otherwise return either `lite` or `pro`.
	 */
	private function get_wpforms_version_type() {

		if ( ! function_exists( 'wpforms' ) ) {
			return false;
		}

		if ( method_exists( wpforms(), 'is_pro' ) ) {
			$is_wpforms_pro = wpforms()->is_pro();
		} else {
			$is_wpforms_pro = wpforms()->pro;
		}

		return $is_wpforms_pro ? 'pro' : 'lite';
	}
}
