<?php

namespace EasyWPSMTP\Providers\Preflight;

/**
 * A read-only check that establishes whether one mailer configuration could send.
 *
 * @since 2.16.0
 */
interface PreflightInterface {

	/**
	 * Run the check.
	 *
	 * @since 2.16.0
	 *
	 * @param array $config Mailer options keyed by the wizard's field names.
	 *
	 * @return Findings
	 */
	public function run( $config );
}
