<?php
/**
 * Email Log widget body.
 *
 * @since 2.16.0
 *
 * @var string $variant        Template variant: 'education', 'connect' or 'data'.
 * @var string $connect_reason Why the 'connect' variant is showing: 'primary_connection' or 'test_email'.
 * @var string $education_url  Upgrade link for the education variant.
 * @var string $connect_url    Settings URL, connections tab.
 * @var string $test_email_url Email test tool URL.
 * @var array  $rows           Log rows (Pro, data variant): subject, subject_attr, recipient,
 *                             mailer, date_sent, status ('sent'|'waiting'|'failed'),
 *                             status_label, edit_url, preview_url. `subject_attr` is the
 *                             subject with its entities double-encoded, because Thickbox
 *                             reads the title attribute back into the DOM as HTML.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php if ( $variant === 'education' ) : ?>
	<?php
	easy_wp_smtp_render(
		'dashboard/widget-overlay',
		[
			'title'  => esc_html__( 'View Email Logs', 'easy-wp-smtp' ),
			'text'   => esc_html__( 'Upgrade to Pro to unlock email logging and see every email your site sends right from your dashboard.', 'easy-wp-smtp' ),
			'cta'    => [
				'label'        => esc_html__( 'Upgrade to Pro', 'easy-wp-smtp' ),
				'url'          => $education_url,
				'target_blank' => true,
			],
			'teaser' => 'email-log',
		],
		true
	);
	?>
<?php elseif ( $variant === 'connect' ) : ?>
	<?php
	if ( $connect_reason === 'test_email' ) {
		$cta = [
			'label'   => esc_html__( 'Send a Test Email', 'easy-wp-smtp' ),
			'url'     => $test_email_url,
			'control' => 'send_test_email',
		];
	} else {
		$cta = [
			'label'   => esc_html__( 'Setup Primary Connection', 'easy-wp-smtp' ),
			'url'     => $connect_url,
			'control' => 'configure_mailer',
		];
	}

	easy_wp_smtp_render(
		'dashboard/widget-overlay',
		[
			'title'  => esc_html__( 'No Emails Logged Yet', 'easy-wp-smtp' ),
			'text'   => esc_html__( 'Once your site starts sending emails, your recent emails will show up here. Send a test email to make sure everything works.', 'easy-wp-smtp' ),
			'cta'    => $cta,
			'teaser' => 'email-log',
		],
		true
	);
	?>
<?php else : ?>
	<div class="esmtp-dashboard-widget-table-scroll">
		<table class="esmtp-dashboard-widget-table esmtp-dashboard-widget-email-log-table">
			<thead>
				<tr>
					<th class="esmtp-dashboard-widget-email-log-col-subject"><?php echo esc_html__( 'Subject', 'easy-wp-smtp' ); ?></th>
					<th class="esmtp-dashboard-widget-email-log-col-recipient"><?php echo esc_html__( 'To', 'easy-wp-smtp' ); ?></th>
					<th class="esmtp-dashboard-widget-email-log-col-mailer"><?php echo esc_html__( 'Mailer', 'easy-wp-smtp' ); ?></th>
					<th class="esmtp-dashboard-widget-email-log-col-date"><?php echo esc_html__( 'Date Sent', 'easy-wp-smtp' ); ?></th>
					<th class="esmtp-dashboard-widget-email-log-col-view"><?php echo esc_html__( 'View', 'easy-wp-smtp' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rows as $row ) : ?>
					<tr>
						<td class="esmtp-dashboard-widget-email-log-col-subject">
							<span class="esmtp-dashboard-widget-email-log-subject">
								<span class="esmtp-dashboard-widget-email-log-status esmtp-dashboard-widget-email-log-status--<?php echo esc_attr( $row['status'] ); ?>"
									title="<?php echo esc_attr( $row['status_label'] ); ?>">
									<?php if ( $row['status'] === 'sent' ) : ?>
										<i class="esmtp:icon-[fa6-solid--circle-check] esmtp:w-[14px] esmtp:h-[14px]" aria-hidden="true"></i>
									<?php else : ?>
										<i class="esmtp:icon-[fa6-solid--circle-exclamation] esmtp:w-[14px] esmtp:h-[14px]" aria-hidden="true"></i>
									<?php endif; ?>
									<span class="screen-reader-text"><?php echo esc_html( $row['status_label'] ); ?></span>
								</span>

								<a href="<?php echo esc_url( $row['edit_url'] ); ?>" title="<?php echo esc_attr( $row['subject'] ); ?>" data-control="view_email_log">
									<?php echo esc_html( $row['subject'] ); ?>
								</a>
							</span>
						</td>
						<td class="esmtp-dashboard-widget-email-log-col-recipient" title="<?php echo esc_attr( $row['recipient'] ); ?>">
							<?php echo esc_html( $row['recipient'] ); ?>
						</td>
						<td class="esmtp-dashboard-widget-email-log-col-mailer"><?php echo esc_html( $row['mailer'] ); ?></td>
						<td class="esmtp-dashboard-widget-email-log-col-date"><?php echo esc_html( $row['date_sent'] ); ?></td>
						<td class="esmtp-dashboard-widget-email-log-col-view">
							<?php if ( ! empty( $row['preview_url'] ) ) : ?>
								<a href="<?php echo esc_url( $row['preview_url'] ); ?>"
									class="thickbox esmtp-dashboard-widget-email-log-view"
									data-control="preview_email"
									title="<?php echo esc_attr( $row['subject_attr'] ); ?>"
									aria-label="<?php echo esc_attr__( 'View email', 'easy-wp-smtp' ); ?>">
									<i class="esmtp:icon-[fa6-solid--eye] esmtp:text-[14px]" aria-hidden="true"></i>
								</a>
							<?php else : ?>
								<?php // No stored content to preview, so the eye opens the log entry, as the Email Log page's own row actions do. ?>
								<a href="<?php echo esc_url( $row['edit_url'] ); ?>"
									class="esmtp-dashboard-widget-email-log-view"
									data-control="view_email_log"
									aria-label="<?php echo esc_attr__( 'View log entry', 'easy-wp-smtp' ); ?>">
									<i class="esmtp:icon-[fa6-solid--eye] esmtp:text-[14px]" aria-hidden="true"></i>
								</a>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
<?php endif; ?>
