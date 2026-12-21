<?php

namespace EasyWPSMTP\SetupChecklist;

use EasyWPSMTP\Admin\Area;
use EasyWPSMTP\Admin\SetupWizard;
use EasyWPSMTP\PartnerPlugins\Catalog;

/**
 * Setup Checklist configuration and data model.
 *
 * @since 2.16.0
 */
class Config {

	/**
	 * Promo helper, source of each recommended plugin's install state.
	 *
	 * @since 2.16.0
	 *
	 * @var Promos
	 */
	private $promos;

	/**
	 * Partner plugin catalog.
	 *
	 * @since 2.16.0
	 *
	 * @var Catalog
	 */
	private $catalog;

	/**
	 * Completion detector, source of the state an item's CTA depends on.
	 *
	 * @since 2.16.0
	 *
	 * @var CompletionDetector
	 */
	private $detector;

	/**
	 * Constructor.
	 *
	 * @since 2.16.0
	 *
	 * @param Promos             $promos   Promo helper.
	 * @param Catalog            $catalog  Partner plugin catalog.
	 * @param CompletionDetector $detector Completion detector.
	 */
	public function __construct( Promos $promos, Catalog $catalog, CompletionDetector $detector ) {

		$this->promos   = $promos;
		$this->catalog  = $catalog;
		$this->detector = $detector;
	}

	/**
	 * "Connect Your Mailer" section ID.
	 *
	 * @since 2.16.0
	 *
	 * @var string
	 */
	const SECTION_CONNECT_MAILER = 'connect_mailer';

	/**
	 * "Improve Your Email Sending Experience" section ID.
	 *
	 * @since 2.16.0
	 *
	 * @var string
	 */
	const SECTION_IMPROVE_SENDING = 'improve_sending';

	/**
	 * Ordered checklist sections, each with its ordered items.
	 *
	 * @since 2.16.0
	 *
	 * @return array
	 */
	public function get_sections() {

		$sections = [
			self::SECTION_CONNECT_MAILER  => [
				'id'    => self::SECTION_CONNECT_MAILER,
				'title' => __( 'Connect Your Mailer', 'easy-wp-smtp' ),
				'order' => 10,
				'items' => $this->get_connect_mailer_items(),
			],
			self::SECTION_IMPROVE_SENDING => [
				'id'    => self::SECTION_IMPROVE_SENDING,
				'title' => __( 'Improve Your Email Sending Experience', 'easy-wp-smtp' ),
				'order' => 30,
				'items' => $this->get_improve_sending_items(),
			],
		];

		/**
		 * Filter the checklist sections before they are ordered.
		 *
		 * @since 2.16.0
		 *
		 * @param array $sections Sections keyed by section ID.
		 */
		$sections = (array) apply_filters( 'easy_wp_smtp_setup_checklist_config_get_sections', $sections ); // phpcs:ignore WPForms.PHP.ValidateHooks.InvalidHookName

		$sections = $this->sort_by_order( $sections );

		foreach ( $sections as $id => $section ) {
			if ( ! empty( $section['items'] ) && is_array( $section['items'] ) ) {
				$sections[ $id ]['items'] = $this->sort_by_order( $section['items'] );
			}
		}

		return $sections;
	}

	/**
	 * Items for the "Connect Your Mailer" section.
	 *
	 * @since 2.16.0
	 *
	 * @return array
	 */
	private function get_connect_mailer_items() {

		return [
			'setup_mailer' => [
				'id'          => 'setup_mailer',
				'section'     => self::SECTION_CONNECT_MAILER,
				'title'       => __( 'Setup Your Mailer', 'easy-wp-smtp' ),
				'description' => __( 'Connect WordPress to mailers like SendLayer, Gmail, Outlook, Amazon SES, and more to start sending emails.', 'easy-wp-smtp' ),
				'order'       => 10,
				'cta'         => [
					'label'      => __( 'Launch Setup Wizard', 'easy-wp-smtp' ),
					'url'        => SetupWizard::get_site_url(),
					'control'    => 'launch_setup_wizard',
					'icon_after' => 'esmtp:icon-[fa6-solid--arrow-right] esmtp:w-[12px] esmtp:h-[12px]',
				],
			],
			'test_email'   => [
				'id'          => 'test_email',
				'section'     => self::SECTION_CONNECT_MAILER,
				'title'       => __( 'Successfully Send a Test Email', 'easy-wp-smtp' ),
				'description' => __( 'Confirm your site can send emails by delivering a test message to your inbox.', 'easy-wp-smtp' ),
				'order'       => 30,
				'cta'         => $this->get_test_email_cta(),
			],
		];
	}

	/**
	 * CTA for the test-email item, inert until a mailer is set up.
	 *
	 * @since 2.16.0
	 *
	 * @return array
	 */
	private function get_test_email_cta() {

		$cta = [
			'label'    => __( 'Test Email', 'easy-wp-smtp' ),
			'modifier' => 'grey',
		];

		if ( ! $this->detector->is_complete( 'setup_mailer' ) ) {
			$cta['disabled'] = true;
			$cta['tooltip']  = __( 'Set up your mailer first. Until then there is no connection to send a test email through.', 'easy-wp-smtp' );

			return $cta;
		}

		$cta['url']     = add_query_arg( 'tab', 'test', easy_wp_smtp()->get_admin()->get_admin_page_url( Area::SLUG . '-tools' ) );
		$cta['control'] = 'send_test_email';

		return $cta;
	}

	/**
	 * Items for the "Improve Your Email Sending Experience" section.
	 *
	 * @since 2.16.0
	 *
	 * @return array
	 */
	private function get_improve_sending_items() {

		return [
			'domain_setup'          => [
				'id'          => 'domain_setup',
				'section'     => self::SECTION_IMPROVE_SENDING,
				'title'       => __( 'Fix Your Domain Setup', 'easy-wp-smtp' ),
				'description' => __( 'We found issues with your domain\'s email authentication. Fix SPF, DKIM, and DMARC to keep your emails out of spam.', 'easy-wp-smtp' ),
				'order'       => 10,
				'conditional' => true,
				'cta'         => [
					'label'    => __( 'View Domain Report', 'easy-wp-smtp' ),
					'url'      => add_query_arg(
						[
							'tab'        => 'test',
							'auto-start' => 1,
						],
						easy_wp_smtp()->get_admin()->get_admin_page_url( Area::SLUG . '-tools' )
					),
					'modifier' => 'grey',
					'control'  => 'view_domain_check_report',
				],
			],
			'wpvibe'                => [
				'id'          => 'wpvibe',
				'plugin'      => 'wpvibe',
				'section'     => self::SECTION_IMPROVE_SENDING,
				'title'       => __( 'Connect Your AI Assistant', 'easy-wp-smtp' ),
				'description' => __( 'Review email logs and debug sending issues with Claude, ChatGPT, and more via the free WPVibe plugin.', 'easy-wp-smtp' ),
				'order'       => 20,
				'cta'         => $this->plugin_item_cta(
					'wpvibe',
					[
						'install'  => __( 'Install WPVibe', 'easy-wp-smtp' ),
						'activate' => __( 'Activate WPVibe', 'easy-wp-smtp' ),
						'setup'    => __( 'Set Up WPVibe', 'easy-wp-smtp' ),
					]
				),
			],
			'wpconsent'             => [
				'id'          => 'wpconsent',
				'plugin'      => 'wpconsent',
				'section'     => self::SECTION_IMPROVE_SENDING,
				'title'       => __( 'Set Up Privacy Compliance', 'easy-wp-smtp' ),
				'description' => __( 'Improve GDPR, CCPA, and privacy compliance with cookie banner and consent records.', 'easy-wp-smtp' ),
				'order'       => 40,
				'cta'         => $this->plugin_item_cta(
					'wpconsent',
					[
						'install'  => __( 'Install WPConsent', 'easy-wp-smtp' ),
						'activate' => __( 'Activate WPConsent', 'easy-wp-smtp' ),
						'setup'    => __( 'Set Up WPConsent', 'easy-wp-smtp' ),
					]
				),
			],
			'smart_recommendations' => [
				'id'          => 'smart_recommendations',
				'section'     => self::SECTION_IMPROVE_SENDING,
				'title'       => __( 'Smart Recommendations from Easy WP SMTP', 'easy-wp-smtp' ),
				'description' => __( 'Get helpful suggestions from Easy WP SMTP on how to optimize your email deliverability and grow your business.', 'easy-wp-smtp' ),
				'order'       => 50,
				'form'        => 'email',
				'cta'         => [
					'label'    => __( 'Sign Up for Free', 'easy-wp-smtp' ),
					'modifier' => 'grey',
					'action'   => 'subscribe',
					'control'  => 'subscribe_newsletter',
				],
			],
			'usage_tracking'        => [
				'id'          => 'usage_tracking',
				'section'     => self::SECTION_IMPROVE_SENDING,
				'title'       => __( 'Help Improve Easy WP SMTP', 'easy-wp-smtp' ),
				'description' => __( 'Collect non-sensitive information from your website, such as the PHP version and features used, to help us fix bugs faster, make smarter decisions, and build features that actually matter to you.', 'easy-wp-smtp' ),
				'order'       => 60,
				'conditional' => true,
				'learn_more'  => [
					'label' => __( 'Learn More', 'easy-wp-smtp' ),
					'url'   => 'https://easywpsmtp.com/privacy-policy/',
				],
				'cta'         => [
					'label'    => __( 'Count Me In!', 'easy-wp-smtp' ),
					'modifier' => 'grey',
					'action'   => 'usage-tracking-optin',
				],
			],
		];
	}

	/**
	 * CTA for a recommended-plugin item, resolved from the plugin's current
	 * state.
	 *
	 * @since 2.16.0
	 *
	 * @param string $slug   Catalog slug.
	 * @param array  $labels Labels keyed `install`, `activate` and `setup`.
	 *
	 * @return array
	 */
	private function plugin_item_cta( $slug, array $labels ) {

		$plugin = $this->catalog->get( $slug );

		if ( $plugin === null ) {
			return [];
		}

		$state = $this->promos->recommended_plugin_state( $plugin );

		if ( $state['state'] === 'setup' ) {
			return [
				'label'    => $labels['setup'],
				'url'      => $state['setup_url'],
				'modifier' => 'grey',
				'control'  => 'set_up_partner_plugin',
			];
		}

		if ( $state['state'] === 'done' ) {
			return [];
		}

		$is_activate = $state['state'] === 'activate';

		return [
			'label'    => $is_activate ? $labels['activate'] : $labels['install'],
			'modifier' => 'grey',
			'action'   => $is_activate ? 'activate-plugin' : 'install-plugin',
			'plugin'   => $plugin->get_basename(),
			'reload'   => true,
			'control'  => $is_activate ? 'activate_partner_plugin' : 'install_partner_plugin',
		];
	}

	/**
	 * Sort a keyed list of sections or items by their `order` weight, ascending.
	 *
	 * @since 2.16.0
	 *
	 * @param array $entries Keyed list of entries that each carry an `order`.
	 *
	 * @return array
	 */
	private function sort_by_order( array $entries ) {

		uasort(
			$entries,
			static function ( $a, $b ) {

				return ( $a['order'] ?? 0 ) <=> ( $b['order'] ?? 0 );
			}
		);

		return $entries;
	}
}
