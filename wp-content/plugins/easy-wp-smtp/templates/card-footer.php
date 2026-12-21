<?php
/**
 * Card footer: helper text at one edge, the actions at the other.
 *
 * @since 2.16.0
 *
 * @var string $text Helper text. Empty renders the actions alone, at the trailing edge.
 * @var array  $cta  Button: label, url, style ('primary'|'secondary'), target_blank, arrow, control.
 * @var string $chip Optional chip markup shown before the button, with its own leading glyph.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$btn_color  = ( isset( $cta['style'] ) && $cta['style'] === 'secondary' ) ? 'easy-wp-smtp-btn--tertiary' : 'easy-wp-smtp-btn--primary';
$show_arrow = ! isset( $cta['arrow'] ) || (bool) $cta['arrow'];
?>
<div class="esmtp-card__footer">
	<?php if ( $text !== '' ) : ?>
		<p class="esmtp-card__footer-text"><?php echo esc_html( $text ); ?></p>
	<?php endif; ?>

	<div class="esmtp-card__footer-actions">
		<?php if ( ! empty( $chip ) ) : ?>
			<span class="esmtp-card__footer-chip">
				<i class="esmtp-card__footer-chip-icon esmtp:icon-[custom--badge-percent] esmtp:w-[16px] esmtp:h-[16px]" aria-hidden="true"></i>
				<?php echo wp_kses_post( $chip ); ?>
			</span>
		<?php endif; ?>

		<a href="<?php echo esc_url( $cta['url'] ); ?>"
			class="easy-wp-smtp-btn easy-wp-smtp-btn-md <?php echo esc_attr( $btn_color ); ?> esmtp-card__footer-cta"
			<?php echo empty( $cta['control'] ) ? '' : 'data-control="' . esc_attr( $cta['control'] ) . '"'; ?>
			<?php echo empty( $cta['target_blank'] ) ? '' : 'target="_blank" rel="noopener noreferrer"'; ?>>
			<?php echo esc_html( $cta['label'] ); ?>
			<?php if ( $show_arrow ) : ?>
				<i class="esmtp:icon-[fa6-solid--arrow-right] esmtp:w-[12px] esmtp:h-[12px]" aria-hidden="true"></i>
			<?php endif; ?>
		</a>
	</div>
</div>
