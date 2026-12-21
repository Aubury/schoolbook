<?php
/**
 * Dashboard stat card.
 *
 * @since 2.16.0
 *
 * @var array $card Card data: id, label, value, delta, locked, icon, tone.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$modifier     = $card['locked'] ? ' esmtp-dashboard-stat-card--locked' : '';
$upgrade_link = easy_wp_smtp()->get_upgrade_link(
	[
		'medium'  => 'dashboard',
		'content' => 'stat-card-' . $card['id'],
	]
);
?>
<div class="esmtp-dashboard-stat-card<?php echo esc_attr( $modifier ); ?>" data-card="<?php echo esc_attr( $card['id'] ); ?>">
	<span class="esmtp-dashboard-stat-card__icon esmtp-dashboard-stat-card__icon--<?php echo esc_attr( $card['tone'] ); ?>">
		<i class="esmtp:icon-[<?php echo esc_attr( $card['icon'] ); ?>] esmtp:w-[18px] esmtp:h-[18px]" aria-hidden="true"></i>
	</span>

	<span class="esmtp-dashboard-stat-card__body">
		<span class="esmtp-dashboard-stat-card__label"><?php echo esc_html( $card['label'] ); ?></span>

		<?php if ( $card['locked'] ) : ?>
			<span class="esmtp-dashboard-stat-card__value-row">
				<span class="esmtp-dashboard-stat-card__value-wrap" aria-hidden="true">
					<span class="esmtp-dashboard-stat-card__value esmtp-dashboard-stat-card__value--locked" style="filter: blur( <?php echo esc_attr( $card['teaser_blur'] ); ?>px );">
						<?php echo esc_html( number_format_i18n( $card['teaser_value'] ) ); ?>
					</span>
					<i class="esmtp-dashboard-stat-card__lock esmtp:icon-[fa6-solid--lock] esmtp:w-[14px] esmtp:h-[14px]"></i>
				</span>

				<a href="<?php echo esc_url( $upgrade_link ); ?>" class="esmtp-text-link esmtp-text-link--xs esmtp-dashboard-stat-card__unlock" target="_blank" rel="noopener noreferrer">
					<?php echo esc_html__( 'Upgrade to Unlock', 'easy-wp-smtp' ); ?>
				</a>
			</span>
		<?php else : ?>
			<span class="esmtp-dashboard-stat-card__value"><?php echo esc_html( number_format_i18n( $card['value'] ) ); ?></span>
		<?php endif; ?>
	</span>

	<?php if ( ! $card['locked'] && $card['delta'] !== null ) : ?>
		<?php $direction = $card['delta'] >= 0 ? 'up' : 'down'; ?>
		<span class="esmtp-dashboard-stat-card__delta">
			<?php if ( $direction === 'up' ) : ?>
				<i class="esmtp:icon-[fa6-solid--chevron-up] esmtp:text-[11px]" aria-hidden="true"></i>
			<?php else : ?>
				<i class="esmtp:icon-[fa6-solid--chevron-down] esmtp:text-[11px]" aria-hidden="true"></i>
			<?php endif; ?>
			<?php
			echo esc_html(
				sprintf(
					/* translators: %s: percent change against the previous week, a whole number. */
					__( '%s%%', 'easy-wp-smtp' ),
					number_format_i18n( round( abs( $card['delta'] ) ) )
				)
			);
			?>
		</span>
	<?php endif; ?>
</div>
