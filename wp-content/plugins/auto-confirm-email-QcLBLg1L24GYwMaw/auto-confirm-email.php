<?php
/**
 * Plugin Name: Auto Confirm Customer Email
 * Description: Подтверждает email по ссылке из письма без пароля, если пользователь уже вошёл в этот аккаунт.
 */

use Automattic\WooCommerce\Internal\CustomerEmailVerification\VerificationController;

defined( 'ABSPATH' ) || exit;

// Приоритет 5: раньше, чем WooCommerce покажет форму с паролем (приоритет 10).
add_action( 'template_redirect', function () {
	if ( ! isset( $_GET['wc_verify_email_key'], $_GET['wc_verify_email_user'] )
		|| ! is_string( $_GET['wc_verify_email_key'] )
		|| ! is_string( $_GET['wc_verify_email_user'] )
		|| ! class_exists( VerificationController::class ) ) {
		return;
	}

	$user_id = absint( wp_unslash( $_GET['wc_verify_email_user'] ) );
	$key     = sanitize_text_field( wp_unslash( $_GET['wc_verify_email_key'] ) );

	// Только если открыт именно тот аккаунт, для которого выдана ссылка.
	if ( ! $user_id || get_current_user_id() !== $user_id ) {
		return;
	}

	// Ключ и срок его действия проверяет сам WooCommerce.
	if ( wc_get_container()->get( VerificationController::class )->process_verification( $user_id, $key ) ) {
		nocache_headers();
		wp_safe_redirect( add_query_arg( 'wc_verify_notice', 'confirmed', wc_get_account_endpoint_url( 'orders' ) ) );
		exit;
	}
}, 5 );
