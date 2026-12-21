<?php
/**
 * Dashboard page shell template.
 *
 * @since 2.16.0
 *
 * @var callable $datepicker      Prints the date-range datepicker. Nothing on Lite.
 * @var callable $top_widgets     Prints the full-width widgets above both columns: the stat cards row.
 * @var callable $main_widgets    Prints the main column widgets.
 * @var callable $sidebar_widgets Prints the sidebar widgets.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="esmtp-dashboard" class="esmtp-dashboard-page">
	<div class="easy-wp-smtp-subheader">
		<div class="easy-wp-smtp-subheader__inner easy-wp-smtp-container">
			<div class="easy-wp-smtp-page-title">
				<span class="page-title">
					<?php esc_html_e( 'Dashboard', 'easy-wp-smtp' ); ?>
				</span>

				<div class="esmtp-dashboard-page__title-actions">
					<?php
					/**
					 * Fires at the start of the Dashboard title bar's actions area.
					 *
					 * @since 2.16.0
					 */
					do_action( 'easy_wp_smtp_admin_dashboard_page_title_actions' );
					?>

					<?php
					if ( is_callable( $datepicker ?? null ) ) {
						$datepicker();
					}
					?>
				</div>
			</div>
		</div>
	</div>

	<div class="easy-wp-smtp-container">
		<div class="easy-wp-smtp-page-content">
			<h1 class="screen-reader-text">
				<?php esc_html_e( 'Dashboard', 'easy-wp-smtp' ); ?>
			</h1>

			<?php
			/**
			 * Fires at the top of the Dashboard page content, above the stat cards.
			 *
			 * @since 2.16.0
			 */
			do_action( 'easy_wp_smtp_admin_dashboard_page_before_widgets' );
			?>

			<div id="esmtp-dashboard-attention"></div>

			<?php
			if ( is_callable( $top_widgets ?? null ) ) {
				$top_widgets();
			}
			?>

			<div class="esmtp-dashboard-columns">
				<div id="esmtp-dashboard-column-main" class="esmtp-dashboard-column-main">
					<?php
					if ( is_callable( $main_widgets ?? null ) ) {
						$main_widgets();
					}
					?>
				</div>
				<div id="esmtp-dashboard-column-sidebar" class="esmtp-dashboard-column-sidebar">
					<?php
					if ( is_callable( $sidebar_widgets ?? null ) ) {
						$sidebar_widgets();
					}
					?>
				</div>
			</div>
		</div>
	</div>
</div>
