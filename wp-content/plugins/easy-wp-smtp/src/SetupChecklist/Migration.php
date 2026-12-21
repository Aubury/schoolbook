<?php

namespace EasyWPSMTP\SetupChecklist;

use EasyWPSMTP\Migrations\MigrationAbstract;

/**
 * Setup Checklist migration class.
 *
 * @since 2.16.0
 */
class Migration extends MigrationAbstract {

	/**
	 * Version of the latest migration for the Setup Checklist.
	 *
	 * @since 2.16.0
	 */
	const DB_VERSION = 1;

	/**
	 * Option key where we save the current Setup Checklist migration version.
	 *
	 * @since 2.16.0
	 */
	const OPTION_NAME = 'easy_wp_smtp_setup_checklist_migration_version';

	/**
	 * Option key where we save any errors during the Setup Checklist migration.
	 *
	 * @since 2.16.0
	 */
	const ERROR_OPTION_NAME = 'easy_wp_smtp_setup_checklist_migration_error';

	/**
	 * Complete the test-email item on a site that was already sending.
	 *
	 * The test-email flag only starts recording with the checklist, so the send
	 * total carries the answer for an existing install. A new install has sent
	 * nothing yet when this runs, so it still gets walked through the step.
	 *
	 * @since 2.16.0
	 */
	protected function migrate_to_1() {

		if ( easy_wp_smtp()->get_reports()->get_total_emails_sent() > 0 ) {
			( new State() )->set_test_email_sent();
		}

		$this->update_db_ver( 1 );
	}
}
