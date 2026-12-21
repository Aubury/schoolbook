<?php
/**
 * Growth Tools widget body: a two-column grid of bordered plugin tiles, each with a
 * brand icon, a name, a description and an in-place Install / Activate / Installed CTA.
 *
 * @since 2.16.0
 *
 * @var array $tiles Growth-tool tiles: each with `plugin`, `image`, `title`, `description`,
 *                   `link_text`, `link_url`, `link_action`, `link_plugin`.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="esmtp-dashboard-growth-tools">
	<?php foreach ( $tiles as $tile ) : ?>
		<div class="esmtp-dashboard-growth-tool" data-prop-plugin="<?php echo esc_attr( $tile['plugin'] ?? '' ); ?>">
			<div class="esmtp-dashboard-growth-tool__head">
				<span class="esmtp-icon-tile esmtp-icon-tile--sm esmtp-dashboard-growth-tool__icon">
					<img src="<?php echo esc_url( easy_wp_smtp()->assets_url . '/images/' . $tile['image'] ); ?>" alt="" width="24" height="24">
				</span>
				<span class="esmtp-dashboard-growth-tool__name"><?php echo esc_html( $tile['title'] ); ?></span>
			</div>

			<p class="esmtp-dashboard-growth-tool__desc"><?php echo esc_html( $tile['description'] ); ?></p>

			<?php
			easy_wp_smtp_render(
				'promo-link',
				[
					'base_class' => 'esmtp-dashboard-growth-tool__cta easy-wp-smtp-btn easy-wp-smtp-btn--sm easy-wp-smtp-btn--tertiary',
					'text'       => $tile['link_text'] ?? '',
					'url'        => $tile['link_url'] ?? '#',
					'action'     => $tile['link_action'] ?? '',
					'plugin'     => $tile['link_plugin'] ?? '',
				],
				true
			);
			?>
		</div>
	<?php endforeach; ?>
</div>
