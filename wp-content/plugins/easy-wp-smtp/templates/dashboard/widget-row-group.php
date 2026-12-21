<?php
/**
 * A labelled group of rows: leading icon, title, status subtitle, trailing action.
 *
 * @since 2.16.0
 *
 * @var string $id    Role of the group's connections, sent as the `connection` property: 'primary', 'backup' or 'additional'. Empty prints none.
 * @var string $feature Feature the group's clicks also report, when it is one. Empty prints none.
 * @var string $label Group heading. Empty renders the rows with no heading.
 * @var array  $rows  Rows: icon_html, title, subtitle, status, action (label, url, control), locked.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="esmtp-dashboard-row-group"<?php echo empty( $id ) ? '' : ' data-prop-connection="' . esc_attr( $id ) . '"'; ?><?php echo empty( $feature ) ? '' : ' data-prop-feature="' . esc_attr( $feature ) . '"'; ?>>
	<?php if ( $label !== '' ) : ?>
		<h4 class="esmtp-dashboard-row-group__label"><?php echo esc_html( $label ); ?></h4>
	<?php endif; ?>

	<?php foreach ( $rows as $row ) : ?>
		<?php
		$modifiers = '';

		if ( ! empty( $row['status'] ) ) {
			$modifiers .= ' esmtp-dashboard-row-group__row--' . str_replace( '_', '-', $row['status'] );
		}

		if ( ! empty( $row['locked'] ) ) {
			$modifiers .= ' esmtp-dashboard-row-group__row--locked';
		}
		?>
		<div class="esmtp-dashboard-row-group__row<?php echo esc_attr( $modifiers ); ?>">
			<span class="esmtp-icon-tile esmtp-icon-tile--md esmtp-dashboard-row-group__icon">
				<?php if ( ! empty( $row['locked'] ) ) : ?>
					<i class="esmtp:icon-[fa6-solid--lock] esmtp:w-[16px] esmtp:h-[16px]" aria-hidden="true"></i>
				<?php elseif ( ! empty( $row['icon_html'] ) ) : ?>
					<?php echo wp_kses_post( $row['icon_html'] ); ?>
				<?php else : ?>
					<i class="esmtp:icon-[fa6-solid--plus] esmtp:w-[16px] esmtp:h-[16px]" aria-hidden="true"></i>
				<?php endif; ?>
			</span>

			<span class="esmtp-dashboard-row-group__info">
				<span class="esmtp-dashboard-row-group__title"><?php echo esc_html( $row['title'] ); ?></span>

				<?php if ( $row['subtitle'] !== '' ) : ?>
					<span class="esmtp-dashboard-row-group__subtitle">
						<?php if ( ! empty( $row['status'] ) ) : ?>
							<?php if ( $row['status'] === 'connected' ) : ?>
								<i class="esmtp-dashboard-row-group__status esmtp:icon-[fa6-solid--circle-check] esmtp:w-[14px] esmtp:h-[14px]" aria-hidden="true"></i>
							<?php else : ?>
								<i class="esmtp-dashboard-row-group__status esmtp:icon-[fa6-solid--circle-exclamation] esmtp:w-[14px] esmtp:h-[14px]" aria-hidden="true"></i>
							<?php endif; ?>
						<?php endif; ?>

						<?php echo esc_html( $row['subtitle'] ); ?>
					</span>
				<?php endif; ?>
			</span>

			<?php if ( ! empty( $row['action']['label'] ) ) : ?>
				<a href="<?php echo esc_url( $row['action']['url'] ); ?>" class="esmtp-text-link esmtp-dashboard-row-group__action"<?php echo empty( $row['action']['control'] ) ? '' : ' data-control="' . esc_attr( $row['action']['control'] ) . '"'; ?>>
					<?php echo esc_html( $row['action']['label'] ); ?>
				</a>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</div>
