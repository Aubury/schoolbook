<?php

namespace EasyWPSMTP\Deprecated;

/**
 * Deprecated EasyWPSMTP\WP methods, kept so existing calls do not fail.
 *
 * @since 2.16.0
 */
trait WP {

	/**
	 * Whether the plugin is administered for the whole network instead of per site.
	 *
	 * @since      2.5.0
	 * @deprecated 2.16.0
	 *
	 * @return bool
	 */
	public static function use_global_plugin_settings() {

		_deprecated_function( 'EasyWPSMTP\\WP::use_global_plugin_settings', '2.16.0' );

		/**
		 * Filters whether the plugin is administered for the whole network instead of per site.
		 *
		 * @since 2.16.0
		 *
		 * @param bool $use_global_plugin_settings Whether the plugin is administered network-wide.
		 */
		return (bool) apply_filters( 'easy_wp_smtp_wp_use_global_plugin_settings', false );
	}
}
