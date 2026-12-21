<?php

namespace EasyWPSMTP\Helpers;

/**
 * Describes a stored secret without revealing it.
 *
 * @since 2.16.0
 */
class SecretHint {

	/**
	 * Minimum secret length for which the last characters are revealed.
	 *
	 * @since 2.16.0
	 *
	 * @var int
	 */
	private const MIN_LENGTH_FOR_LAST_CHARS = 12;

	/**
	 * Report whether a secret is stored, with its length and last four characters as hints when allowed.
	 *
	 * @since 2.16.0
	 *
	 * @param string $value      Secret value.
	 * @param bool   $allow_hint Whether the length and last characters may be revealed.
	 *
	 * @return array{is_set: bool, last_chars: string, length: int}
	 */
	public static function describe( $value, $allow_hint ) {

		$value  = (string) $value;
		$length = $allow_hint ? mb_strlen( $value ) : 0;

		return [
			'is_set'     => $value !== '',
			'last_chars' => $length >= self::MIN_LENGTH_FOR_LAST_CHARS ? mb_substr( $value, -4 ) : '',
			'length'     => $length,
		];
	}
}
