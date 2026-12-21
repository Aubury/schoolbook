<?php

namespace EasyWPSMTP\PartnerPlugins\Plugins;

use EasyWPSMTP\PartnerPlugins\PartnerPlugin;

/**
 * TrustPulse.
 *
 * @since 2.16.0
 */
class TrustPulse extends PartnerPlugin {

	/**
	 * Catalog slug.
	 *
	 * @since 2.16.0
	 */
	const SLUG = 'trustpulse';

	/**
	 * Product name.
	 *
	 * @since 2.16.0
	 */
	const NAME = 'TrustPulse';

	/**
	 * Free version main file, relative to the plugins directory.
	 *
	 * @since 2.16.0
	 */
	const BASENAME = 'trustpulse-api/trustpulse.php';

	/**
	 * Where the free version is downloaded from.
	 *
	 * @since 2.16.0
	 */
	const DOWNLOAD_URL = 'https://downloads.wordpress.org/plugin/trustpulse-api.zip';
}
