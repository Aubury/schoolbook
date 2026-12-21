<?php

namespace EasyWPSMTP\PartnerPlugins\Plugins;

use EasyWPSMTP\PartnerPlugins\PartnerPlugin;

/**
 * Charitable.
 *
 * @since 2.16.0
 */
class Charitable extends PartnerPlugin {

	/**
	 * Catalog slug.
	 *
	 * @since 2.16.0
	 */
	const SLUG = 'wp-charitable';

	/**
	 * Product name.
	 *
	 * @since 2.16.0
	 */
	const NAME = 'Charitable';

	/**
	 * Free version main file, relative to the plugins directory.
	 *
	 * @since 2.16.0
	 */
	const BASENAME = 'charitable/charitable.php';

	/**
	 * Where the free version is downloaded from.
	 *
	 * @since 2.16.0
	 */
	const DOWNLOAD_URL = 'https://downloads.wordpress.org/plugin/charitable.zip';
}
