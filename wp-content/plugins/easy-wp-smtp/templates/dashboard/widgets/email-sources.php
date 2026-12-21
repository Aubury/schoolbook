<?php
/**
 * Email Sources widget body.
 *
 * @since 2.16.0
 *
 * @var string     $variant        Template variant: 'education', 'connect' or 'data'.
 * @var string     $connect_reason Why the 'connect' variant is showing: 'primary_connection' or 'test_email'.
 * @var string     $education_url  Upgrade link for the education variant.
 * @var string     $connect_url    Settings URL, connections tab.
 * @var string     $test_email_url Email test tool URL.
 * @var array|null $config         Donut/table config (Pro, data variant): all (name, total, share), palette, donutTotal.
 * @var callable   $inline_cards   Prints the sending-source suggestion cards (Pro, data variant), shown below the chart.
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
			'title'  => esc_html__( 'See Which Plugins Send Emails', 'easy-wp-smtp' ),
			'text'   => esc_html__( 'Upgrade to Pro to unlock the email log and see exactly where every email comes from.', 'easy-wp-smtp' ),
			'cta'    => [
				'label'        => esc_html__( 'Upgrade to Pro', 'easy-wp-smtp' ),
				'url'          => $education_url,
				'target_blank' => true,
			],
			'teaser' => 'email-sources',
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
			'title'  => esc_html__( 'No Email Source Data Yet', 'easy-wp-smtp' ),
			'text'   => esc_html__( 'Sorry, there\'s not enough email data from this date range to show sources. Once your site sends more emails, sources will show up here.', 'easy-wp-smtp' ),
			'cta'    => $cta,
			'teaser' => 'email-sources',
		],
		true
	);
	?>
<?php else : ?>
	<?php $palette_size = count( $config['palette'] ); ?>
	<?php // JSON_HEX_* so an entity in a source name survives `esc_attr()`'s single encoding as literal text. ?>
	<div class="esmtp-dashboard-email-sources" data-config="<?php echo esc_attr( wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) ); ?>">
		<div class="esmtp-dashboard-widget-email-sources-body">
			<table class="esmtp-dashboard-widget-table esmtp-dashboard-widget-email-sources-table">
				<thead>
					<tr>
						<th class="esmtp-dashboard-widget-email-sources-col-source"><?php echo esc_html__( 'Source', 'easy-wp-smtp' ); ?></th>
						<th class="esmtp-dashboard-widget-email-sources-col-share"><?php echo esc_html__( 'Share', 'easy-wp-smtp' ); ?></th>
						<th class="esmtp-dashboard-widget-email-sources-col-total"><?php echo esc_html__( 'Emails', 'easy-wp-smtp' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $config['all'] as $index => $source ) : ?>
						<?php $color = $config['palette'][ $index % $palette_size ]; ?>
						<tr>
							<td class="esmtp-dashboard-widget-email-sources-col-source">
								<span class="esmtp-dashboard-widget-email-sources-dot" style="background-color: <?php echo esc_attr( $color ); ?>;"></span>
								<?php echo esc_html( $source['name'] ); ?>
							</td>
							<td class="esmtp-dashboard-widget-email-sources-col-share">
								<?php echo esc_html( round( $source['share'] ) . '%' ); ?>
							</td>
							<td class="esmtp-dashboard-widget-email-sources-col-total">
								<?php echo esc_html( number_format_i18n( $source['total'] ) ); ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<div class="esmtp-dashboard-widget-email-sources-chart">
				<div class="esmtp-dashboard-widget-email-sources-chart-canvas">
					<canvas class="esmtp-dashboard-widget-email-sources-donut"></canvas>
					<div class="esmtp-dashboard-widget-email-sources-chart-center">
						<span class="esmtp-dashboard-widget-email-sources-chart-total"></span>
						<span class="esmtp-dashboard-widget-email-sources-chart-caption">
							<?php echo esc_html__( 'Emails', 'easy-wp-smtp' ); ?>
						</span>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php
	if ( is_callable( $inline_cards ?? null ) ) {
		$inline_cards();
	}
	?>
<?php endif; ?>
