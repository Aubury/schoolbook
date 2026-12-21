<?php

namespace EasyWPSMTP\Settings;

/**
 * Settings registry over a fixed list of args.
 *
 * @since 2.16.0
 */
class ArgsRegistry extends Registry {

	/**
	 * Arg definitions, same shape as Registry::get_args().
	 *
	 * @since 2.16.0
	 *
	 * @var array
	 */
	private $args;

	/**
	 * Constructor.
	 *
	 * @since 2.16.0
	 *
	 * @param array $args Arg definitions.
	 */
	public function __construct( array $args ) {

		$this->args = $args;
	}

	/**
	 * Get the arg list.
	 *
	 * @since 2.16.0
	 *
	 * @return array
	 */
	public function get_args() {

		return $this->args;
	}
}
