<?php

namespace EasyWPSMTP\PartnerPlugins\Plugins;

use EasyWPSMTP\PartnerPlugins\PartnerPlugin;

/**
 * WP Simple Pay.
 *
 * @since 2.16.0
 */
class WPSimplePay extends PartnerPlugin {

	/**
	 * Catalog slug.
	 *
	 * @since 2.16.0
	 */
	const SLUG = 'wp-simple-pay';

	/**
	 * Product name.
	 *
	 * @since 2.16.0
	 */
	const NAME = 'WP Simple Pay';

	/**
	 * Product name of the premium version.
	 *
	 * @since 2.16.0
	 */
	const NAME_PRO = 'WP Simple Pay Pro';

	/**
	 * Free version main file, relative to the plugins directory.
	 *
	 * @since 2.16.0
	 */
	const BASENAME = 'stripe/stripe-checkout.php';

	/**
	 * Premium version main file, relative to the plugins directory.
	 *
	 * @since 2.16.0
	 */
	const BASENAME_PRO = 'wp-simple-pay-pro-3/simple-pay.php';

	/**
	 * Where the free version is downloaded from.
	 *
	 * @since 2.16.0
	 */
	const DOWNLOAD_URL = 'https://downloads.wordpress.org/plugin/stripe.zip';

	/**
	 * Where the premium version is bought.
	 *
	 * @since 2.16.0
	 */
	const UPGRADE_URL = 'https://wpsimplepay.com/?utm_source=WordPress&utm_medium=about&utm_campaign=smtp';
}
