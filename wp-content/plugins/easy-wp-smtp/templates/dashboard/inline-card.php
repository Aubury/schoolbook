<?php
/**
 * A dismissible card rendered inside a host widget's body, under its content. See
 * InlineCards::render_inline_cards().
 *
 * @since 2.16.0
 *
 * @var array $card Resolved card: id, icon, title, text, cta (label, url, target_blank, control),
 *                  feature (optional, the feature the card reports for clicks, in place of its id).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<div class="esmtp-dashboard-notice" data-card-id="<?php echo esc_attr( $card['id'] ); ?>"<?php echo empty( $card['feature'] ) ? '' : ' data-prop-feature="' . esc_attr( $card['feature'] ) . '"'; ?>>
	<div class="esmtp-icon-tile esmtp-icon-tile--tint esmtp-icon-tile--accent esmtp-dashboard-notice__icon">
		<i class="esmtp:icon-[<?php echo esc_attr( $card['icon'] ); ?>] esmtp:text-[20px]" aria-hidden="true"></i>
	</div>

	<div class="esmtp-dashboard-notice__body">
		<p class="esmtp-dashboard-notice__title"><?php echo esc_html( $card['title'] ); ?></p>

		<span class="esmtp-dashboard-notice__message">
			<span class="esmtp-dashboard-notice__text"><?php echo esc_html( $card['text'] ); ?></span>

			<a class="esmtp-text-link esmtp-text-link--arrow esmtp-text-link--xs"
				href="<?php echo esc_url( $card['cta']['url'] ); ?>"
				<?php echo empty( $card['cta']['control'] ) ? '' : 'data-control="' . esc_attr( $card['cta']['control'] ) . '"'; ?>
				<?php echo empty( $card['cta']['target_blank'] ) ? '' : 'target="_blank" rel="noopener noreferrer"'; ?>>
				<span class="esmtp-text-link__label"><?php echo esc_html( $card['cta']['label'] ); ?></span>
				<i class="esmtp-text-link__icon esmtp:icon-[fa6-solid--arrow-right] esmtp:w-[12px] esmtp:h-[12px]" aria-hidden="true"></i>
			</a>
		</span>
	</div>

	<button type="button" class="esmtp-icon-btn esmtp-dashboard-notice__dismiss js-esmtp-dashboard-notice-dismiss" data-control="dismiss_inline_card" aria-label="<?php esc_attr_e( 'Dismiss', 'easy-wp-smtp' ); ?>">
		<i class="esmtp:icon-[fa6-solid--xmark] esmtp:text-[14px]" aria-hidden="true"></i>
	</button>
</div>
