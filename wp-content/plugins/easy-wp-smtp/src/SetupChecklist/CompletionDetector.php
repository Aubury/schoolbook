<?php

namespace EasyWPSMTP\SetupChecklist;

use EasyWPSMTP\DomainCheckState;
use EasyWPSMTP\PartnerPlugins\Catalog;
use EasyWPSMTP\UsageTracking\UsageTracking;

/**
 * Setup Checklist completion detector.
 *
 * @since 2.16.0
 */
class CompletionDetector {

	/**
	 * Per-site state store.
	 *
	 * @since 2.16.0
	 *
	 * @var State
	 */
	protected $state;

	/**
	 * Constructor.
	 *
	 * @since 2.16.0
	 *
	 * @param State $state Per-site state store.
	 */
	public function __construct( State $state ) {

		$this->state = $state;
	}

	/**
	 * Whether the given checklist item is complete.
	 *
	 * @since 2.16.0
	 *
	 * @param string $item_id Checklist item ID from {@see Config}.
	 *
	 * @return bool
	 */
	public function is_complete( $item_id ) {

		$checks = $this->get_checks();

		if ( ! isset( $checks[ $item_id ] ) || ! is_callable( $checks[ $item_id ] ) ) {
			return false;
		}

		return (bool) call_user_func( $checks[ $item_id ] );
	}

	/**
	 * Whether the given checklist item applies to this site.
	 *
	 * @since 2.16.0
	 *
	 * @param string $item_id Checklist item ID from {@see Config}.
	 *
	 * @return bool
	 */
	public function is_applicable( $item_id ) {

		$conditions = $this->get_conditions();

		if ( isset( $conditions[ $item_id ] ) && is_callable( $conditions[ $item_id ] ) ) {
			return (bool) call_user_func( $conditions[ $item_id ] );
		}

		return isset( $this->get_checks()[ $item_id ] );
	}

	/**
	 * Completion callbacks keyed by item ID.
	 *
	 * @since 2.16.0
	 *
	 * @return array
	 */
	protected function get_checks() {

		$checks = [
			'setup_mailer'          => [ $this, 'is_mailer_configured' ],
			'test_email'            => [ $this, 'is_test_email_sent' ],
			'domain_setup'          => [ $this, 'is_domain_setup_successful' ],
			'wpvibe'                => [ $this, 'is_wpvibe_configured' ],
			'wpconsent'             => [ $this, 'is_wpconsent_configured' ],
			'smart_recommendations' => [ $this->state, 'is_newsletter_subscribed' ],
			'usage_tracking'        => [ $this, 'is_usage_tracking_enabled' ],
		];

		/**
		 * Filter the checklist completion callbacks.
		 *
		 * @since 2.16.0
		 *
		 * @param array $checks Callbacks keyed by checklist item ID.
		 */
		return (array) apply_filters( 'easy_wp_smtp_setup_checklist_completion_detector_get_checks', $checks ); // phpcs:ignore WPForms.PHP.ValidateHooks.InvalidHookName
	}

	/**
	 * Applicability callbacks keyed by item ID, for conditional items only.
	 *
	 * @since 2.16.0
	 *
	 * @return array
	 */
	protected function get_conditions() {

		$conditions = [
			'domain_setup'   => [ DomainCheckState::class, 'has_issues_history' ],
			'usage_tracking' => [ $this, 'can_opt_into_usage_tracking' ],
		];

		/**
		 * Filter the checklist applicability callbacks.
		 *
		 * @since 2.16.0
		 *
		 * @param array $conditions Callbacks keyed by checklist item ID.
		 */
		return (array) apply_filters( 'easy_wp_smtp_setup_checklist_completion_detector_get_conditions', $conditions ); // phpcs:ignore WPForms.PHP.ValidateHooks.InvalidHookName
	}

	/**
	 * Whether a test email has gone through on a configured mailer.
	 *
	 * @since 2.16.0
	 *
	 * @return bool
	 */
	protected function is_test_email_sent() {

		// The flag is written by any successful send on the primary connection, and the
		// Default (PHP) mailer reports itself complete, so the flag alone means little.
		return $this->is_mailer_configured() && $this->state->is_test_email_sent();
	}

	/**
	 * Whether the primary connection has a real mailer, set up completely.
	 *
	 * @since 2.16.0
	 *
	 * @return bool
	 */
	protected function is_mailer_configured() {

		$connection = easy_wp_smtp()->get_connections_manager()->get_primary_connection();

		if ( in_array( $connection->get_mailer_slug(), [ '', 'mail' ], true ) ) {
			return false;
		}

		$mailer = $connection->get_mailer();

		return ! empty( $mailer ) && $mailer->is_mailer_complete();
	}

	/**
	 * Whether the last domain check came back successful.
	 *
	 * @since 2.16.0
	 *
	 * @return bool
	 */
	protected function is_domain_setup_successful() {

		return DomainCheckState::get_state() === DomainCheckState::CLEAN;
	}

	/**
	 * Whether the WPVibe plugin is active and set up.
	 *
	 * @since 2.16.0
	 *
	 * @return bool
	 */
	protected function is_wpvibe_configured() {

		return $this->is_recommended_plugin_configured( 'wpvibe' );
	}

	/**
	 * Whether the WPConsent plugin is active and set up.
	 *
	 * @since 2.16.0
	 *
	 * @return bool
	 */
	protected function is_wpconsent_configured() {

		return $this->is_recommended_plugin_configured( 'wpconsent' );
	}

	/**
	 * Whether usage tracking is switched on.
	 *
	 * @since 2.16.0
	 *
	 * @return bool
	 */
	protected function is_usage_tracking_enabled() {

		return ( new UsageTracking() )->is_enabled();
	}

	/**
	 * Whether the usage-tracking item should be offered at all.
	 *
	 * @since 2.16.0
	 *
	 * @return bool
	 */
	protected function can_opt_into_usage_tracking() {

		if ( easy_wp_smtp()->is_pro() ) {
			return false;
		}

		return ! $this->state->is_usage_tracking_wizard_optin();
	}

	/**
	 * Whether a partner plugin is active and set up.
	 *
	 * @since 2.16.0
	 *
	 * @param string $slug Catalog slug.
	 *
	 * @return bool
	 */
	protected function is_recommended_plugin_configured( $slug ) {

		$plugin = ( new Catalog() )->get( $slug );

		return $plugin !== null && $plugin->is_configured();
	}
}
