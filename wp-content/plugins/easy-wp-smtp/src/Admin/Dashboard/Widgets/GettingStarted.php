<?php

namespace EasyWPSMTP\Admin\Dashboard\Widgets;

use EasyWPSMTP\Admin\Dashboard\WidgetState;

/**
 * "Getting Started" sidebar widget.
 *
 * @since 2.16.0
 */
class GettingStarted extends AbstractWidget {

	/**
	 * Column placement.
	 *
	 * @since 2.16.0
	 */
	public const COLUMN = 'sidebar';

	/**
	 * Default sort position within the sidebar (last).
	 *
	 * @since 2.16.0
	 */
	public const ORDER = 40;

	/**
	 * Get the widget identifier.
	 *
	 * @since 2.16.0
	 *
	 * @return string
	 */
	public function get_id(): string {

		return 'getting_started';
	}

	/**
	 * Get the widget title.
	 *
	 * @since 2.16.0
	 *
	 * @return string
	 */
	public function get_title(): string {

		return esc_html__( 'Getting Started', 'easy-wp-smtp' );
	}

	/**
	 * Get the widget state.
	 *
	 * @since 2.16.0
	 *
	 * @return WidgetState
	 */
	public function get_state(): WidgetState {

		return new WidgetState( true, 'data' );
	}

	/**
	 * Render the widget body.
	 *
	 * @since 2.16.0
	 *
	 * @param string $variant Template variant.
	 * @param array  $data    Aggregated data.
	 */
	protected function render_body( string $variant, array $data ) {

		easy_wp_smtp_render(
			'dashboard/sidebar/getting-started',
			[
				'links'    => $this->get_links(),
				'view_all' => [
					'label'   => esc_html__( 'View All Documentation', 'easy-wp-smtp' ),
					'control' => 'open_all_docs',
					'url'     => easy_wp_smtp()->get_utm_url(
						'https://easywpsmtp.com/docs/',
						[
							'medium'  => 'dashboard',
							'content' => 'View All Documentation',
						]
					),
				],
			],
			true
		);
	}

	/**
	 * Documentation links for new users.
	 *
	 * @since 2.16.0
	 *
	 * @return array
	 */
	protected function get_links(): array {

		return [
			[
				'id'      => 'mailer_setup',
				'control' => 'open_doc',
				'label'   => esc_html__( 'Setting Up Your Mailer (Complete Guide)', 'easy-wp-smtp' ),
				'url'     => easy_wp_smtp()->get_utm_url(
					'https://easywpsmtp.com/docs/a-complete-guide-to-easy-wp-smtp-mailers/',
					[
						'medium'  => 'dashboard',
						'content' => 'Setting Up Your Mailer (Complete Guide)',
					]
				),
			],
			[
				'id'      => 'test_email',
				'control' => 'open_doc',
				'label'   => esc_html__( 'Sending a Test Email', 'easy-wp-smtp' ),
				'url'     => easy_wp_smtp()->get_utm_url(
					'https://easywpsmtp.com/docs/sending-a-test-email/',
					[
						'medium'  => 'dashboard',
						'content' => 'Sending a Test Email',
					]
				),
			],
			[
				'id'      => 'email_logging',
				'feature' => 'email_logging',
				'control' => 'open_doc',
				'label'   => esc_html__( 'Enabling Email Logging', 'easy-wp-smtp' ),
				'url'     => easy_wp_smtp()->get_utm_url(
					'https://easywpsmtp.com/docs/how-to-set-up-email-logging/',
					[
						'medium'  => 'dashboard',
						'content' => 'Enabling Email Logging',
					]
				),
			],
			[
				'id'      => 'email_reports',
				'feature' => 'email_reports',
				'control' => 'open_doc',
				'label'   => esc_html__( 'Understanding Email Reports', 'easy-wp-smtp' ),
				'url'     => easy_wp_smtp()->get_utm_url(
					'https://easywpsmtp.com/docs/using-email-reports/',
					[
						'medium'  => 'dashboard',
						'content' => 'Understanding Email Reports',
					]
				),
			],
			[
				'id'      => 'ai_assistants',
				'control' => 'open_doc',
				'label'   => esc_html__( 'Using Easy WP SMTP with AI Assistants', 'easy-wp-smtp' ),
				'url'     => easy_wp_smtp()->get_utm_url(
					'https://easywpsmtp.com/docs/using-easywpsmtp-with-ai-assistants/',
					[
						'medium'  => 'dashboard',
						'content' => 'Using Easy WP SMTP with AI Assistants',
					]
				),
			],
		];
	}
}
