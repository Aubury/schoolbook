<?php
/**
 * Centered overlay card above an inert teaser.
 *
 * @since 2.16.0
 *
 * @var string $title  Overlay heading.
 * @var string $text   Overlay body copy.
 * @var array  $cta    Button: label, url, style, target_blank, arrow, control.
 * @var string $teaser Teaser template name under `templates/dashboard/teasers/`.
 *                     Empty renders the overlay on its own.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$btn_color  = ( isset( $cta['style'] ) && $cta['style'] === 'secondary' ) ? 'easy-wp-smtp-btn--tertiary' : 'easy-wp-smtp-btn--primary';
$show_arrow = ! empty( $cta['arrow'] );
?>
<div class="esmtp-dashboard-overlay-container">
	<?php if ( $teaser !== '' ) : ?>
		<div class="esmtp-dashboard-teaser" aria-hidden="true" inert>
			<?php easy_wp_smtp_render( 'dashboard/teasers/' . $teaser ); ?>
		</div>
	<?php endif; ?>

	<div class="esmtp-dashboard-overlay">
		<h3 class="esmtp-dashboard-overlay__title"><?php echo esc_html( $title ); ?></h3>
		<p class="esmtp-dashboard-overlay__text"><?php echo esc_html( $text ); ?></p>

		<a href="<?php echo esc_url( $cta['url'] ); ?>"
			class="easy-wp-smtp-btn easy-wp-smtp-btn-md <?php echo esc_attr( $btn_color ); ?>"
			<?php echo empty( $cta['control'] ) ? '' : 'data-control="' . esc_attr( $cta['control'] ) . '"'; ?>
			<?php echo empty( $cta['target_blank'] ) ? '' : 'target="_blank" rel="noopener noreferrer"'; ?>>
			<?php echo esc_html( $cta['label'] ); ?>
			<?php if ( $show_arrow ) : ?>
				<i class="esmtp:icon-[fa6-solid--arrow-right] esmtp:w-[12px] esmtp:h-[12px]" aria-hidden="true"></i>
			<?php endif; ?>
		</a>

		<?php if ( $teaser !== '' ) : ?>
			<p class="esmtp-dashboard-overlay__disclaimer">
				<?php echo esc_html__( 'The data shown behind this popup is for example purposes only. No email data has been recorded.', 'easy-wp-smtp' ); ?>
			</p>
		<?php endif; ?>
	</div>
</div>
