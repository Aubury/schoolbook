<?php

namespace EasyWPSMTP\SetupChecklist;

use EasyWPSMTP\PartnerPlugins\PartnerPlugin;

/**
 * Promo sections model for the Setup Checklist.
 *
 * @since 2.16.0
 */
class Promos {

	/**
	 * The single upgrade CTA for the Pro-features section.
	 *
	 * @since 2.16.0
	 *
	 * @return array
	 */
	public function upgrade_cta() {

		return [
			'label' => esc_html__( 'Upgrade to Pro', 'easy-wp-smtp' ),
			'url'   => easy_wp_smtp()->get_upgrade_link(
				[
					'medium'  => 'setup-checklist',
					'content' => 'Upgrade to Pro',
				]
			),
			'text'  => esc_html__( 'Plus dozens of other powerful features to keep your WordPress emails hitting the inbox.', 'easy-wp-smtp' ),
			'chip'  => sprintf(
				/* translators: %s: the discount amount, emphasised. */
				esc_html__( '%s for Easy WP SMTP Lite users!', 'easy-wp-smtp' ),
				'<strong class="esmtp-card__footer-chip-amount">' . esc_html__( '$50 OFF', 'easy-wp-smtp' ) . '</strong>'
			),
		];
	}

	/**
	 * Install state of a recommended plugin, including whether it still needs
	 * setting up.
	 *
	 * @since 2.16.0
	 *
	 * @param PartnerPlugin $plugin Partner plugin.
	 *
	 * @return array `state` is one of install, activate, setup or done; `setup_url` is set for setup.
	 */
	public function recommended_plugin_state( PartnerPlugin $plugin ): array {

		$state = $plugin->get_install_state();

		if ( $state === PartnerPlugin::STATE_NOT_INSTALLED ) {
			return [ 'state' => 'install' ];
		}

		if ( $state === PartnerPlugin::STATE_INACTIVE ) {
			return [ 'state' => 'activate' ];
		}

		$setup_url = $plugin->get_setup_url();

		if ( $plugin->is_configured() || $setup_url === '' ) {
			return [ 'state' => 'done' ];
		}

		return [
			'state'     => 'setup',
			'setup_url' => $setup_url,
		];
	}

	/**
	 * Render a promo section header: title, optional subtitle, and collapse toggle.
	 *
	 * @since 2.16.0
	 *
	 * @param string $body_id  ID of the collapsible body the toggle controls.
	 * @param string $title    Promo title.
	 * @param string $subtitle Optional promo subtitle.
	 * @param string $control  Optional action id the header reports when clicked.
	 */
	public function render_header( string $body_id, string $title, string $subtitle = '', string $control = '' ): void {

		?>
		<div class="esmtp-card__head esmtp-setup-checklist-promo__header"<?php echo $control === '' ? '' : ' data-control="' . esc_attr( $control ) . '"'; ?>>
			<h2 class="esmtp-card__title"><?php echo esc_html( $title ); ?></h2>
			<?php if ( $subtitle !== '' ) : ?>
				<span class="esmtp-setup-checklist-promo__subtitle"><?php echo esc_html( $subtitle ); ?></span>
			<?php endif; ?>
			<button type="button" class="esmtp-icon-btn esmtp-setup-checklist-promo__toggle" aria-expanded="true" aria-controls="<?php echo esc_attr( $body_id ); ?>">
				<i class="esmtp-setup-checklist-toggle-icon esmtp:icon-[fa6-solid--chevron-down] esmtp:w-[12px] esmtp:h-[12px]" aria-hidden="true"></i>
				<span class="screen-reader-text"><?php esc_html_e( 'Toggle section', 'easy-wp-smtp' ); ?></span>
			</button>
		</div>
		<?php
	}

	/**
	 * Render the promo footer bar: discount chip + the Upgrade to Pro CTA.
	 *
	 * @since 2.16.0
	 *
	 * @param array $cta CTA data: `label`, `url`, `text` (the helper copy), and `chip`
	 *                   (the Lite discount chip markup).
	 */
	public function render_footer( array $cta ): void {

		$cta_url = $cta['url'] ?? '#';

		easy_wp_smtp_render(
			'card-footer',
			[
				'text' => $cta['text'] ?? '',
				'chip' => $cta['chip'] ?? '',
				'cta'  => [
					'label'        => $cta['label'] ?? '',
					'url'          => $cta_url,
					'target_blank' => wp_parse_url( $cta_url, PHP_URL_HOST ) !== wp_parse_url( admin_url(), PHP_URL_HOST ),
				],
			],
			true
		);
	}
}
