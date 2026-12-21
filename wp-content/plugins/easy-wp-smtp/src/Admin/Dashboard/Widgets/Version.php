<?php

namespace EasyWPSMTP\Admin\Dashboard\Widgets;

use EasyWPSMTP\Admin\Dashboard\WidgetState;

/**
 * The version strip: product name, installed version, and a per-tier action.
 *
 * @since 2.16.0
 */
class Version extends AbstractWidget {

	/**
	 * Column placement: sidebar, topmost.
	 *
	 * @since 2.16.0
	 */
	public const COLUMN = 'sidebar';

	/**
	 * Default sort position within the sidebar.
	 *
	 * @since 2.16.0
	 */
	public const ORDER = 10;

	/**
	 * Get the widget identifier.
	 *
	 * @since 2.16.0
	 *
	 * @return string
	 */
	public function get_id(): string {

		return 'version';
	}

	/**
	 * Get the widget title. Empty: the strip renders the product name in its body,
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

		return new WidgetState( true, $this->access->is_pro() ? 'data' : 'education' );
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

		$license_cta = $this->get_license_cta();

		easy_wp_smtp_render(
			'dashboard/widgets/version',
			[
				'variant'         => $variant,
				'product_name'    => $this->get_product_name( $variant ),
				'version'         => EasyWPSMTP_PLUGIN_VERSION,
				'license_label'   => isset( $license_cta['label'] ) ? $license_cta['label'] : '',
				'license_control' => isset( $license_cta['control'] ) ? $license_cta['control'] : '',
				'license_url'     => isset( $license_cta['url'] ) ? $license_cta['url'] : '',
				'license_notice'  => isset( $license_cta['notice'] ) ? $license_cta['notice'] : '',
				'license_tone'    => isset( $license_cta['tone'] ) ? $license_cta['tone'] : '',
				'update_url'      => $this->get_update_url(),
				'upgrade_url'     => easy_wp_smtp()->get_upgrade_link(
					[
						'medium'  => 'dashboard',
						'content' => 'version-strip-upgrade',
					]
				),
				'whats_new_url'   => easy_wp_smtp()->get_utm_url(
					'https://easywpsmtp.com/docs/view-recent-changes-to-the-easy-wp-smtp-pro-plugin-changelog/',
					[
						'medium'  => 'dashboard',
						'content' => 'version-strip-whats-new',
					]
				),
			],
			true
		);
	}

	/**
	 * The license CTA shown in place of the What's New link. Empty on a tier with no
	 * license to act on.
	 *
	 * @since 2.16.0
	 *
	 * @return array Either empty, or `[ 'label' => string, 'control' => string, 'url' => string, 'notice' => string, 'tone' => string ]`.
	 */
	protected function get_license_cta(): array {

		return [];
	}

	/**
	 * Where the update variant's CTA goes. Empty on a tier with no update to offer.
	 *
	 * @since 2.16.0
	 *
	 * @return string
	 */
	protected function get_update_url(): string {

		return '';
	}

	/**
	 * The displayed product name. Lite and Pro ship different strings, and only Lite
	 * renders the education variant, so the name follows it.
	 *
	 * @since 2.16.0
	 *
	 * @param string $variant Template variant.
	 *
	 * @return string
	 */
	private function get_product_name( string $variant ): string {

		return $variant === 'education'
			? esc_html__( 'Easy WP SMTP Lite', 'easy-wp-smtp' )
			: esc_html__( 'Easy WP SMTP Pro', 'easy-wp-smtp' );
	}
}
