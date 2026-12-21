<?php

namespace EasyWPSMTP\Providers\Mail;

use EasyWPSMTP\Providers\MailerAbstract;

/**
 * Class Mailer inherits everything from parent abstract class.
 * This file is required for a proper work of Loader and \ReflectionClass.
 *
 * @package EasyWPSMTP\Providers\Mail
 */
class Mailer extends MailerAbstract {

	/**
	 * @inheritdoc
	 */
	public function get_debug_info() {

		$mail_text = array();

		$mail_text[] = '<br><strong>' . esc_html__( 'Server:', 'easy-wp-smtp' ) . '</strong>';

		$disabled_functions = ini_get( 'disable_functions' );
		$disabled           = (array) explode( ',', trim( $disabled_functions ) );

		$mail_text[] = '<strong>PHP.mail():</strong> ' . ( in_array( 'mail', $disabled, true ) || ! function_exists( 'mail' ) ? esc_html__( 'No', 'easy-wp-smtp' ) : esc_html__( 'Yes', 'easy-wp-smtp' ) );

		if ( function_exists( 'apache_get_modules' ) ) {
			$modules     = apache_get_modules();
			$mail_text[] = '<strong>Apache.mod_security:</strong> ' . ( in_array( 'mod_security', $modules, true ) || in_array( 'mod_security2', $modules, true ) ? esc_html__( 'Yes', 'easy-wp-smtp' ) : esc_html__( 'No', 'easy-wp-smtp' ) );
		}
		if ( function_exists( 'selinux_is_enabled' ) ) {
			$mail_text[] = '<strong>OS.SELinux:</strong> ' . ( selinux_is_enabled() ? esc_html__( 'Yes', 'easy-wp-smtp' ) : esc_html__( 'No', 'easy-wp-smtp' ) );
		}
		if ( function_exists( 'grsecurity_is_enabled' ) ) {
			$mail_text[] = '<strong>OS.grsecurity:</strong> ' . ( grsecurity_is_enabled() ? esc_html__( 'Yes', 'easy-wp-smtp' ) : esc_html__( 'No', 'easy-wp-smtp' ) );
		}

		return implode( '<br>', $mail_text );
	}

	/**
	 * @inheritdoc
	 */
	public function is_mailer_complete() {

		return true;
	}
}
