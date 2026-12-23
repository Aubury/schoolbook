<?php
/**
 * Show messages
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/notices/success.php.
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

<?php foreach ( $notices as $notice ) :

    $confirmation_message = __(
        'A confirmation link has been sent to your email address. Please check your inbox.',
        'woocommerce'
    );

    $is_email_confirmation = esc_html($confirmation_message) === ($notice['notice'] ?? '');

    $is_email_confirmation ? $class = 'is_email_confirmation' : $class = '';
/*
 *
 */
    $confirmed_email_massage = __(
        'Your email address has been confirmed.',
        'woocommerce'
    );

    $is_email_confirmed = esc_html($confirmation_message) === ($notice['notice'] ?? '');

    $is_email_confirmed ? $class = 'is_email_confirmed' : $class = '';

    ?>
	<div class="woocommerce-message <?php echo $class; ?>"<?php echo wc_get_notice_data_attr( $notice ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> role="alert">
        <?php if ( $is_email_confirmation  ) : ?>
            <div class="account-confirmation-notice">
                <div class="account-confirmation-notice__text">
                    <strong><?php esc_html_e( 'Посилання для підтвердження було надіслано!', 'any-web-theme' ); ?></strong>
                    <?php esc_html_e( 'Якщо ви не бачите листа, будь ласка, перевірте папку СПАМ — лист міг ненароком потрапити туди.', 'any-web-theme' ); ?>
                </div>

                <img class="account-confirmation-notice__image"
                     src="<?php echo esc_url( get_theme_file_uri( 'assets/image/сонечко.svg' ) ); ?>"
                     alt=""
                     width="50"
                     height="54">
            </div>
        <?php elseif ( $is_email_confirmed ) : ?>
            <?php esc_html_e( 'Вашу електронну адресу підтверджено.', 'any-web-theme' ); ?>
        <?php else : ?>
            <?php echo wc_kses_notice( $notice['notice'] ); ?>
        <?php endif; ?>
	</div>
<?php endforeach; ?>
