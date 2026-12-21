<?php

namespace EasyWPSMTP\Admin\Dashboard\Widgets;

use EasyWPSMTP\Admin\Dashboard\WidgetState;
use EasyWPSMTP\Admin\SetupWizard;

/**
 * Prompts a user with no mailer connected to run the setup wizard.
 *
 * @since 2.16.0
 */
class MailerNotice extends AbstractWidget {

	/**
	 * Column placement.
	 *
	 * @since 2.16.0
	 */
	public const COLUMN = 'main';

	/**
	 * Between the stat cards and the Emails Overview widget.
	 *
	 * @since 2.16.0
	 */
	public const ORDER = 15;

	/**
	 * Get the widget identifier.
	 *
	 * @since 2.16.0
	 *
	 * @return string
	 */
	public function get_id(): string {

		return 'mailer_notice';
	}

	/**
	 * Get the usage tracking section of the widget's controls.
	 *
	 * @since 2.16.0
	 *
	 * @return string
	 */
	protected function get_section(): string {

		return 'setup_mailer_notice';
	}

	/**
	 * Get the widget title. Empty: the card carries its own heading in the body,
	 * not as a widget heading.
	 *
	 * @since 2.16.0
	 *
	 * @return string
	 */
	public function get_title(): string {

		return '';
	}

	/**
	 * Get the widget state.
	 *
	 * @since 2.16.0
	 *
	 * @return WidgetState
	 */
	public function get_state(): WidgetState {

		return new WidgetState( ! $this->is_mailer_configured(), 'data' );
	}

	/**
	 * Print the widget body.
	 *
	 * @since 2.16.0
	 *
	 * @param string $variant Template variant.
	 * @param array  $data    Aggregated data.
	 */
	protected function render_body( string $variant, array $data ) {

		easy_wp_smtp_render(
			'dashboard/widgets/mailer-notice',
			[
				'wizard_url' => SetupWizard::get_site_url(),
			],
			true
		);
	}
}
