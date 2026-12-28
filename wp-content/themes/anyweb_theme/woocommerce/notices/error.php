<?php
/**
 * Show error messages
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/notices/error.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $notices ) {
	return;
}

?>

<ul class="woocommerce-error" role="alert">
	<?php foreach ( $notices as $notice ) :

        $expired_message = __(
            'This confirmation link is invalid or has expired. Please request a new one.',
            'woocommerce'
        );

        $is_expired = esc_html($expired_message) === ($notice['notice'] ?? '');

        $is_expired ? $class = 'is_expired' : $class = '';

        ?>

        <?php if ( $is_expired  ) : ?>
            <div class="account-confirmation-notice">
                <div class="account-confirmation-notice__text">
                    <?php echo wc_kses_notice( $notice['notice'] ); ?>
                </div>

                <a class="confirm-email__btn" href="<?php echo esc_url( my_confirm_resend_url() ); ?>">
                    Надіслати ще раз
                </a>
            </div>
        <?php else : ?>
            <li<?php echo wc_get_notice_data_attr( $notice ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                <?php echo wc_kses_notice( $notice['notice'] ); ?>
            </li>
        <?php endif; ?>
	<?php endforeach; ?>
</ul>
