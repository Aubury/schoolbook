<?php

namespace EasyWPSMTP\Admin;

/**
 * The Pro feature list shared by the admin surfaces that promote it.
 *
 * @since 2.16.0
 */
class ProFeatures {

	/**
	 * Render-ready tiles for the Pro feature grid. Each tile's `slug` names the feature
	 * for a caller that decorates them further.
	 *
	 * @since 2.16.0
	 *
	 * @return array<int, array>
	 */
	public function get_tiles(): array {

		return [
			[
				'slug'        => 'email-logging',
				'icon'        => 'esmtp:icon-[fa6-solid--list-check] esmtp:w-[20px] esmtp:h-[20px]',
				'title'       => __( 'Email Logging', 'easy-wp-smtp' ),
				'description' => __( 'Log, track, and resend any email your site sends.', 'easy-wp-smtp' ),
			],
			[
				'slug'        => 'email-alerts',
				'icon'        => 'esmtp:icon-[fa6-solid--comments] esmtp:w-[20px] esmtp:h-[20px]',
				'title'       => __( 'Email Failure Alerts', 'easy-wp-smtp' ),
				'description' => __( 'Instant failure alerts via email, Slack, SMS, and more.', 'easy-wp-smtp' ),
			],
			[
				'slug'        => 'backup-connections',
				'icon'        => 'esmtp:icon-[fa6-solid--paper-plane] esmtp:w-[20px] esmtp:h-[20px]',
				'title'       => __( 'Backup Connections', 'easy-wp-smtp' ),
				'description' => __( 'Never miss an email with an automatic backup mailer.', 'easy-wp-smtp' ),
			],
			[
				'slug'        => 'one-click-setup',
				'icon'        => 'esmtp:icon-[fa6-solid--hand-pointer] esmtp:w-[20px] esmtp:h-[20px]',
				'title'       => __( 'One-Click Mailer Setups', 'easy-wp-smtp' ),
				'description' => __( 'Easily configure your Gmail and Outlook mailers.', 'easy-wp-smtp' ),
			],
			[
				'slug'        => 'advanced-mailers',
				'icon'        => 'esmtp:icon-[fa6-solid--medal] esmtp:w-[20px] esmtp:h-[20px]',
				'title'       => __( 'Advanced Mailers', 'easy-wp-smtp' ),
				'description' => __( 'Unlock Amazon SES, Microsoft 365, and Zoho.', 'easy-wp-smtp' ),
			],
			[
				'slug'        => 'email-reports',
				'icon'        => 'esmtp:icon-[fa6-solid--chart-bar] esmtp:w-[20px] esmtp:h-[20px]',
				'title'       => __( 'Email Reports', 'easy-wp-smtp' ),
				'description' => __( 'Track opens, clicks, and weekly deliverability stats.', 'easy-wp-smtp' ),
			],
			[
				'slug'        => 'open-click-tracking',
				'icon'        => 'esmtp:icon-[fa6-solid--envelope-open-text] esmtp:w-[20px] esmtp:h-[20px]',
				'title'       => __( 'Open & Click Tracking', 'easy-wp-smtp' ),
				'description' => __( 'See when emails are opened and links are clicked.', 'easy-wp-smtp' ),
			],
			[
				'slug'        => 'wp-notifications',
				'icon'        => 'esmtp:icon-[fa6-solid--bell-slash] esmtp:w-[20px] esmtp:h-[20px]',
				'title'       => __( 'Manage WordPress Notifications', 'easy-wp-smtp' ),
				'description' => __( 'Silence default WordPress emails you don\'t need.', 'easy-wp-smtp' ),
			],
			[
				'slug'        => 'smart-routing',
				'icon'        => 'esmtp:icon-[fa6-solid--sitemap] esmtp:w-[20px] esmtp:h-[20px]',
				'title'       => __( 'Smart Routing', 'easy-wp-smtp' ),
				'description' => __( 'Send each email type through the mailer you choose.', 'easy-wp-smtp' ),
			],
			[
				'slug'        => 'rate-limiting',
				'icon'        => 'esmtp:icon-[fa6-solid--gauge-high] esmtp:w-[20px] esmtp:h-[20px]',
				'title'       => __( 'Rate Limiting', 'easy-wp-smtp' ),
				'description' => __( 'Control how many emails your site sends per interval.', 'easy-wp-smtp' ),
			],
			[
				'slug'        => 'log-export',
				'icon'        => 'esmtp:icon-[fa6-solid--file-export] esmtp:w-[20px] esmtp:h-[20px]',
				'title'       => __( 'Export Email Logs', 'easy-wp-smtp' ),
				'description' => __( 'Download your email logs in CSV, Excel, or EML.', 'easy-wp-smtp' ),
			],
			[
				'slug'        => 'priority-support',
				'icon'        => 'esmtp:icon-[fa6-solid--headset] esmtp:w-[20px] esmtp:h-[20px]',
				'title'       => __( 'Priority Support', 'easy-wp-smtp' ),
				'description' => __( 'Get help from our email deliverability experts.', 'easy-wp-smtp' ),
			],
			[
				'slug'        => 'multisite',
				'icon'        => 'esmtp:icon-[fa6-solid--globe] esmtp:w-[20px] esmtp:h-[20px]',
				'title'       => __( 'Multisite Support', 'easy-wp-smtp' ),
				'description' => __( 'Manage email settings across your network.', 'easy-wp-smtp' ),
			],
		];
	}
}
