<?php
/**
 * The no-mailer prompt.
 *
 * @since 2.16.0
 *
 * @var string $wizard_url Setup wizard entry point.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="esmtp-dashboard-mailer-notice">
	<h3 class="esmtp-dashboard-mailer-notice__title">
		<i class="esmtp-dashboard-mailer-notice__icon esmtp:icon-[fa6-solid--circle-exclamation] esmtp:w-[16px] esmtp:h-[16px]" aria-hidden="true"></i>
		<?php echo esc_html__( 'Setup Your Mailer', 'easy-wp-smtp' ); ?>
	</h3>

	<p class="esmtp-dashboard-mailer-notice__text">
		<?php echo esc_html__( 'Connect WordPress to mailers like SendLayer, Gmail, Outlook, Amazon SES, and more to start sending emails', 'easy-wp-smtp' ); ?>
	</p>

	<a href="<?php echo esc_url( $wizard_url ); ?>" class="easy-wp-smtp-btn easy-wp-smtp-btn-md easy-wp-smtp-btn--primary" data-control="launch_setup_wizard">
		<?php echo esc_html__( 'Launch Setup Wizard', 'easy-wp-smtp' ); ?>
		<i class="esmtp:icon-[fa6-solid--arrow-right] esmtp:w-[12px] esmtp:h-[12px]" aria-hidden="true"></i>
	</a>
</div>
