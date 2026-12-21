<?php

namespace EasyWPSMTP\Deprecated;

/**
 * Deprecated EasyWPSMTP\Uploads methods, kept for backward compatibility.
 *
 * @since 2.16.0
 */
trait Uploads {

	/**
	 * Create .htaccess file in the EasyWPSMTP upload directory.
	 *
	 * @since      2.1.0
	 * @deprecated 2.16.0
	 *
	 * @return bool True when the .htaccess file exists, false on failure.
	 */
	public static function create_upload_dir_htaccess_file() {

		_deprecated_function( __CLASS__ . '::' . __FUNCTION__, '2.16.0', '\EasyWPSMTP\Uploads::upload_dir' );

		return false;
	}

	/**
	 * Create index.html file in the specified directory if it doesn't exist.
	 *
	 * @since      2.1.0
	 * @deprecated 2.16.0
	 *
	 * @param string $path Path to the directory.
	 *
	 * @return int|false Number of bytes that were written to the file, or false on failure.
	 */
	public static function create_index_html_file( $path ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found

		_deprecated_function( __CLASS__ . '::' . __FUNCTION__, '2.16.0', '\EasyWPSMTP\Uploads::upload_dir' );

		return false;
	}
}
