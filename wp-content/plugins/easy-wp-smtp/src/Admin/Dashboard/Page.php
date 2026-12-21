<?php

namespace EasyWPSMTP\Admin\Dashboard;

use EasyWPSMTP\WP;

/**
 * Dashboard admin page controller.
 *
 * @since 2.16.0
 */
class Page {

	/**
	 * Page slug.
	 *
	 * @since 2.16.0
	 */
	const SLUG = 'easy-wp-smtp-dashboard';

	/**
	 * Access resolver.
	 *
	 * @since 2.16.0
	 *
	 * @var AccessResolver
	 */
	private $access_resolver;

	/**
	 * Widget pipeline.
	 *
	 * @since 2.16.0
	 *
	 * @var WidgetPipeline
	 */
	private $widget_pipeline;

	/**
	 * Dashboard statistics.
	 *
	 * @since 2.16.0
	 *
	 * @var Stats
	 */
	private $stats;

	/**
	 * Constructor.
	 *
	 * @since 2.16.0
	 *
	 * @param AccessResolver $access_resolver Access resolver.
	 * @param WidgetPipeline $widget_pipeline Widget pipeline.
	 * @param Stats          $stats           Dashboard statistics.
	 */
	public function __construct( AccessResolver $access_resolver, WidgetPipeline $widget_pipeline, Stats $stats ) {

		$this->access_resolver = $access_resolver;
		$this->widget_pipeline = $widget_pipeline;
		$this->stats           = $stats;
	}

	/**
	 * Register hooks.
	 *
	 * @since 2.16.0
	 */
	public function hooks(): void {

		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );

		// The stat cards and the widget grid use the whole screen, like Email Log and Reports.
		add_filter(
			'easy_wp_smtp_admin_area_full_width_page',
			function ( $is_full_width ) {
				return $is_full_width || easy_wp_smtp()->get_admin()->is_admin_page( 'dashboard' );
			}
		);
	}

	/**
	 * Get the Dashboard page URL.
	 *
	 * @since 2.16.0
	 *
	 * @return string
	 */
	public static function get_url(): string {

		return easy_wp_smtp()->get_admin()->get_admin_page_url( self::SLUG );
	}

	/**
	 * Enqueue Dashboard page assets.
	 *
	 * @since 2.16.0
	 */
	public function enqueue_assets(): void {

		if ( ! easy_wp_smtp()->get_admin()->is_admin_page( 'dashboard' ) ) {
			return;
		}

		$min = WP::asset_min();

		wp_enqueue_style(
			'easy-wp-smtp-dashboard',
			easy_wp_smtp()->assets_url . '/css/smtp-dashboard.min.css',
			[ 'easy-wp-smtp-admin' ],
			EasyWPSMTP_PLUGIN_VERSION
		);

		wp_enqueue_script(
			'easy-wp-smtp-chartjs',
			easy_wp_smtp()->assets_url . '/js/vendor/chart.min.js',
			[ 'moment' ],
			'4.4.9',
			true
		);

		wp_enqueue_script(
			'easy-wp-smtp-dashboard',
			easy_wp_smtp()->assets_url . "/js/smtp-dashboard-page{$min}.js",
			$this->get_script_dependencies(),
			EasyWPSMTP_PLUGIN_VERSION,
			true
		);

		wp_localize_script(
			'easy-wp-smtp-dashboard',
			'easy_wp_smtp_dashboard',
			$this->get_localized_data()
		);

		// The Growth Tools widget's install CTA reuses the Setup Checklist's own install transport.
		wp_enqueue_script(
			'easy-wp-smtp-setup-checklist',
			easy_wp_smtp()->assets_url . "/js/smtp-setup-checklist{$min}.js",
			[ 'jquery', 'easy-wp-smtp-admin' ],
			EasyWPSMTP_PLUGIN_VERSION,
			true
		);

		wp_localize_script(
			'easy-wp-smtp-setup-checklist',
			'easy_wp_smtp_setup_checklist',
			[
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'source'   => 'dashboard',
				'plugins'  => [
					'installing' => esc_html__( 'Installing…', 'easy-wp-smtp' ),
					'activating' => esc_html__( 'Activating…', 'easy-wp-smtp' ),
					'activate'   => esc_html__( 'Activate', 'easy-wp-smtp' ),
					'installed'  => esc_html__( 'Installed', 'easy-wp-smtp' ),
				],
			]
		);
	}

	/**
	 * Get the Dashboard script dependencies. The Pro subclass adds flatpickr.
	 *
	 * @since 2.16.0
	 *
	 * @return array
	 */
	protected function get_script_dependencies(): array {

		return [ 'jquery', 'easy-wp-smtp-chartjs' ];
	}

	/**
	 * Get the data localized for the Dashboard page script.
	 *
	 * @since 2.16.0
	 *
	 * @return array
	 */
	protected function get_localized_data(): array {

		return [
			'modules' => [
				[
					'name' => 'widgetSettings',
					'path' => $this->get_module_url( 'smtp-dashboard-widget-settings' ),
				],
				[
					'name' => 'statCards',
					'path' => $this->get_module_url( 'smtp-dashboard-widget-stat-cards' ),
				],
				[
					'name' => 'emailsOverview',
					'path' => $this->get_module_url( 'smtp-dashboard-widget-emails-overview' ),
				],
				[
					'name' => 'emailSources',
					'path' => $this->get_module_url( 'smtp-dashboard-widget-email-sources' ),
				],
				[
					'name' => 'emailLog',
					'path' => $this->get_module_url( 'smtp-dashboard-widget-email-log' ),
				],
			],
			'i18n'    => [
				'sent'   => esc_html__( 'Sent', 'easy-wp-smtp' ),
				'failed' => esc_html__( 'Failed', 'easy-wp-smtp' ),
			],
		];
	}

	/**
	 * URL for one dynamically imported dashboard module, version-stamped: nothing else
	 * appends the plugin version to a file reached by `import()`.
	 *
	 * @since 2.16.0
	 *
	 * @param string $handle Module file name, without the `.min` suffix or extension.
	 *
	 * @return string
	 */
	private function get_module_url( string $handle ): string {

		return add_query_arg(
			'ver',
			EasyWPSMTP_PLUGIN_VERSION,
			easy_wp_smtp()->assets_url . '/js/' . $handle . WP::asset_min() . '.js'
		);
	}

	/**
	 * Print the date-range datepicker. Nothing on Lite; the Pro subclass overrides this.
	 *
	 * @since 2.16.0
	 */
	protected function render_datepicker(): void {
	}

	/**
	 * The date range the first paint is scoped to, or null for the whole trailing series.
	 * An overriding tier must return the same range its AJAX re-render sends.
	 *
	 * @since 2.16.0
	 *
	 * @return array|null `[ from, to ]`, both `Y-m-d`.
	 */
	protected function get_initial_date_range(): ?array {

		return null;
	}

	/**
	 * Render the Dashboard page.
	 *
	 * @since 2.16.0
	 */
	public function output(): void {

		$access = $this->access_resolver->get_context();
		$range  = $this->get_initial_date_range();

		$data = [
			'stat_totals'           => $this->stats->get_stat_totals( $range ),
			'stat_deltas'           => $this->stats->get_stat_deltas( $range ),
			'chart_series'          => $this->stats->get_series( $range ),
			'has_high_failure_rate' => $this->stats->has_high_failure_rate(),
			'recent_failed_count'   => $this->stats->get_recent_failed_count(),
			'date_range'            => $range,
		];

		$this->widget_pipeline->init( $access );

		$view = [
			'datepicker'      => fn() => $this->render_datepicker(),
			'top_widgets'     => fn() => $this->widget_pipeline->render_column( 'top', $data ),
			'main_widgets'    => fn() => $this->widget_pipeline->render_column( 'main', $data ),
			'sidebar_widgets' => fn() => $this->widget_pipeline->render_column( 'sidebar', $data ),
		];

		echo '<div class="wrap easy-wp-smtp-page" id="easy-wp-smtp">';
		easy_wp_smtp_render( 'dashboard/page', $view, true );
		echo '</div>';
	}
}
