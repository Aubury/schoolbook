<?php

namespace EasyWPSMTP\Integrations\EmailDetective;

use EasyWPSMTP\Options;

/**
 * The client_meta payload sent when an Email Detective test is created.
 *
 * @since 2.16.0
 */
class Meta {

	/**
	 * Collect the metadata for the current site.
	 *
	 * @since 2.16.0
	 *
	 * @return array
	 */
	public static function collect() {

		return [
			'mailer'         => (string) Options::init()->get( 'mail', 'mailer' ),
			'plugin'         => 'wp-mail-smtp',
			'plugin_version' => EasyWPSMTP_PLUGIN_VERSION,
			'license_type'   => self::license_type(),
		];
	}

	/**
	 * The license tier.
	 *
	 * @since 2.16.0
	 *
	 * @return string
	 */
	private static function license_type() {

		if ( ! easy_wp_smtp()->is_pro() ) {
			return 'lite';
		}

		// Not Core::get_license_type(): it reports an unregistered Pro build as 'lite'.
		$key  = easy_wp_smtp()->get_license_key();
		$type = strtolower( (string) Options::init()->get( 'license', 'type' ) );

		if ( $key === '' || $type === '' ) {
			return 'paid';
		}

		return $type;
	}
}
