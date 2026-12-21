<?php
/**
 * Version strip body.
 *
 * @since 2.16.0
 *
 * @var string $variant        Template variant: 'data' (Pro), 'update' (Pro, a newer version
 *                             is waiting), 'license' (Pro, the license needs attention) or
 *                             'education' (Lite).
 * @var string $product_name   Displayed product name.
 * @var string $version        Installed plugin version.
 * @var string $license_label  License CTA label (license variant).
 * @var string $license_control License CTA action id: 'activate_license', 'renew_license' or 'manage_license' (license variant).
 * @var string $license_url    License CTA URL (license variant).
 * @var string $license_notice What the license state means for the site, as escaped markup
 *                             (license variant).
 * @var string $license_tone   Severity of that state: 'error' or 'warning' (license variant).
 * @var string $update_url     Plugin update link (update variant).
 * @var string $upgrade_url    Upgrade link (Lite).
 * @var string $whats_new_url  Changelog documentation URL (Pro).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cta_color = $license_tone === 'error' ? 'easy-wp-smtp-btn--red' : 'easy-wp-smtp-btn--primary';
?>
<div class="esmtp-dashboard-version">
	<div class="esmtp-dashboard-version__row">
		<span class="esmtp-dashboard-version__label">
			<?php if ( $variant === 'license' ) : ?>
				<i class="esmtp-dashboard-version__alert esmtp:icon-[fa6-solid--circle-exclamation] esmtp:w-[16px] esmtp:h-[16px]" aria-hidden="true"></i>
			<?php elseif ( $variant !== 'education' ) : ?>
				<i class="esmtp-dashboard-version__crown esmtp:icon-[fa6-solid--crown] esmtp:w-[16px] esmtp:h-[16px]" aria-hidden="true"></i>
			<?php endif; ?>

			<span class="esmtp-dashboard-version__name"><?php echo esc_html( $product_name ); ?></span>
			<span class="esmtp-dashboard-version__number"><?php echo esc_html( $version ); ?></span>
		</span>

		<?php if ( $variant === 'data' ) : ?>
			<a href="<?php echo esc_url( $whats_new_url ); ?>" class="esmtp-text-link esmtp-dashboard-version__link"
				data-control="open_changelog" target="_blank" rel="noopener noreferrer">
				<?php echo esc_html__( "What's New", 'easy-wp-smtp' ); ?>
			</a>
		<?php elseif ( $variant === 'update' ) : ?>
			<a href="<?php echo esc_url( $update_url ); ?>"
				class="easy-wp-smtp-btn easy-wp-smtp-btn--sm easy-wp-smtp-btn--primary esmtp-dashboard-version__cta"
				data-control="update_plugin">
				<?php echo esc_html__( 'Update Now', 'easy-wp-smtp' ); ?>
			</a>
		<?php elseif ( $variant === 'license' ) : ?>
			<a href="<?php echo esc_url( $license_url ); ?>"
				class="easy-wp-smtp-btn easy-wp-smtp-btn--sm <?php echo esc_attr( $cta_color ); ?> esmtp-dashboard-version__cta"
				<?php echo empty( $license_control ) ? '' : 'data-control="' . esc_attr( $license_control ) . '"'; ?>>
				<?php echo esc_html( $license_label ); ?>
			</a>
		<?php else : ?>
			<a href="<?php echo esc_url( $upgrade_url ); ?>"
				class="easy-wp-smtp-btn easy-wp-smtp-btn--sm easy-wp-smtp-btn--primary esmtp-dashboard-version__cta"
				target="_blank" rel="noopener noreferrer">
				<?php echo esc_html__( 'Upgrade to Pro', 'easy-wp-smtp' ); ?>
			</a>
		<?php endif; ?>
	</div>

	<?php if ( $variant === 'license' && $license_notice !== '' ) : ?>
		<p class="esmtp-dashboard-version__notice">
			<?php echo wp_kses_post( $license_notice ); ?>
		</p>
	<?php endif; ?>
</div>
