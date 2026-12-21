<?php

namespace EasyWPSMTP\Admin\Pages;

use EasyWPSMTP\Abilities\AbstractWriteAbility;
use EasyWPSMTP\Admin\PageAbstract;
use EasyWPSMTP\Helpers\UI;
use EasyWPSMTP\Options;
use EasyWPSMTP\PartnerPlugins\PartnerPlugin;
use EasyWPSMTP\PartnerPlugins\Plugins\WPVibe;
use EasyWPSMTP\WP;

/**
 * AI MCP tab: 1-click installs the Vibe AI MCP plugin and surfaces the read-only Abilities API.
 *
 * @since 2.15.0
 */
class AiMcpTab extends PageAbstract {

	/**
	 * The partner plugin this tab is about.
	 *
	 * @since 2.16.0
	 *
	 * @var PartnerPlugin|null
	 */
	private $plugin;

	/**
	 * WPVibe plugin basename on wp.org.
	 *
	 * @since 2.15.0
	 */
	const WPVIBE_BASENAME = WPVibe::BASENAME;

	/**
	 * WPVibe wp.org download URL.
	 *
	 * @since 2.15.0
	 */
	const WPVIBE_DOWNLOAD_URL = WPVibe::DOWNLOAD_URL;

	/**
	 * WPVibe top-level admin page slug.
	 *
	 * @since 2.15.0
	 */
	const WPVIBE_PAGE_SLUG = 'vibe-ai';

	/**
	 * Tab slug.
	 *
	 * @since 2.15.0
	 *
	 * @var string
	 */
	protected $slug = 'ai-mcp';

	/**
	 * Tab display priority.
	 *
	 * @since 2.15.0
	 *
	 * @var int
	 */
	protected $priority = 60;

	/**
	 * Link label of a tab.
	 *
	 * @since 2.15.0
	 *
	 * @return string
	 */
	public function get_label() {

		return esc_html__( 'AI MCP', 'easy-wp-smtp' );
	}

	/**
	 * Title of a tab.
	 *
	 * @since 2.15.0
	 *
	 * @return string
	 */
	public function get_title() {

		return $this->get_label();
	}

	/**
	 * Register tab hooks. Runs only when this tab is the current one.
	 *
	 * @since 2.15.0
	 */
	public function hooks() {

		add_action( 'easy_wp_smtp_admin_area_enqueue_assets', [ $this, 'enqueue_assets' ] );
	}

	/**
	 * Enqueue the tab's install/activate script.
	 *
	 * @since 2.15.0
	 */
	public function enqueue_assets() {

		wp_enqueue_script(
			'easy-wp-smtp-ai-mcp',
			easy_wp_smtp()->assets_url . '/js/smtp-ai-mcp' . WP::asset_min() . '.js',
			[ 'jquery', 'easy-wp-smtp-admin' ],
			EasyWPSMTP_PLUGIN_VERSION,
			true
		);
	}

	/**
	 * The WPVibe plugin.
	 *
	 * @since 2.16.0
	 *
	 * @return WPVibe
	 */
	private function get_plugin() {

		if ( $this->plugin === null ) {
			$this->plugin = new WPVibe();
		}

		return $this->plugin;
	}

	/**
	 * Resolve the WPVibe install state: not installed, installed but inactive, or active.
	 *
	 * @since 2.15.0
	 *
	 * @return string One of the PartnerPlugin::STATE_* constants.
	 */
	private function get_wpvibe_state() {

		return $this->get_plugin()->get_install_state();
	}

	/**
	 * Output the state-dependent WPVibe CTA button.
	 *
	 * @since 2.15.0
	 *
	 * @param string $state     WPVibe state.
	 * @param string $setup_url WPVibe admin page URL for the active state.
	 */
	private function render_cta_button( $state, $setup_url ) {

		if ( $state === PartnerPlugin::STATE_ACTIVE ) {
			$label = $this->get_plugin()->is_configured()
				? esc_html__( 'Go To WPVibe', 'easy-wp-smtp' )
				: esc_html__( 'Setup AI MCP', 'easy-wp-smtp' );
			?>
			<a
				class="easy-wp-smtp-btn easy-wp-smtp-btn--lg easy-wp-smtp-btn--secondary"
				data-control="set_up_partner_plugin"
				data-prop-plugin="<?php echo esc_attr( $this->get_plugin()->get_slug() ); ?>"
				href="<?php echo esc_url( $setup_url ); ?>"
			><?php echo esc_html( $label ); ?></a>
			<?php

			return;
		}

		$is_installed = $state === PartnerPlugin::STATE_INACTIVE;
		?>
		<button
			type="button"
			class="easy-wp-smtp-btn easy-wp-smtp-btn--lg easy-wp-smtp-btn--green easy-wp-smtp-ai-mcp-wpvibe-button"
			data-action="<?php echo esc_attr( $is_installed ? 'activate' : 'install' ); ?>"
			data-control="<?php echo esc_attr( $is_installed ? 'activate_partner_plugin' : 'install_partner_plugin' ); ?>"
			data-prop-plugin="<?php echo esc_attr( $this->get_plugin()->get_slug() ); ?>"
			data-plugin="<?php echo esc_attr( $is_installed ? $this->get_plugin()->get_basename() : $this->get_plugin()->get_download_url() ); ?>"
		><?php esc_html_e( 'Connect AI MCP', 'easy-wp-smtp' ); ?></button>
		<?php
	}

	/**
	 * Save the write abilities switch from the tab's toggle.
	 *
	 * @since 2.16.0
	 */
	public static function ajax_save_write_enabled() {

		if ( ! current_user_can( easy_wp_smtp()->get_capability_manage_global_options() ) ) {
			wp_send_json_error( esc_html__( 'You don\'t have the capability to perform this action.', 'easy-wp-smtp' ) );
		}

		$options = Options::init();

		if ( $options->is_const_defined( 'general', 'ai_mcp_write_enabled' ) ) {
			wp_send_json_error( esc_html__( 'This setting is set by a constant and can\'t be changed here.', 'easy-wp-smtp' ) );
		}

		$options->set(
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce verified in Area::process_ajax().
			[ 'general' => [ 'ai_mcp_write_enabled' => (bool) absint( wp_unslash( $_POST['enabled'] ?? 0 ) ) ] ],
			false,
			false
		);

		wp_send_json_success( esc_html__( 'Settings were successfully saved.', 'easy-wp-smtp' ) );
	}

	/**
	 * Description of the write access setting.
	 *
	 * @since 2.16.0
	 *
	 * @return string
	 */
	public static function get_write_access_description() {

		return esc_html__( 'Let AI assistants send test emails, manage logs and change settings. Your API keys and passwords are never shared with them.', 'easy-wp-smtp' );
	}

	/**
	 * Output the write abilities toggle.
	 *
	 * @since 2.16.0
	 */
	private function render_write_toggle() {

		$options         = Options::init();
		$is_write_forced = $options->is_const_defined( 'general', 'ai_mcp_write_enabled' );
		?>
		<div class="esmtp:flex esmtp:flex-col esmtp:items-center esmtp:gap-[5px] esmtp-reset">
			<div class="esmtp:flex esmtp:items-center esmtp:justify-center esmtp:gap-2.5 esmtp-reset">
				<?php
				UI::toggle(
					[
						'name'     => 'easy-wp-smtp[general][ai_mcp_write_enabled]',
						'id'       => 'easy-wp-smtp-ai-mcp-write-enabled',
						'class'    => 'js-easy-wp-smtp-ai-mcp-write-toggle',
						'value'    => '1',
						'label'    => [],
						'checked'  => AbstractWriteAbility::is_write_enabled(),
						'disabled' => $is_write_forced,
					]
				);
				?>
				<label for="easy-wp-smtp-ai-mcp-write-enabled" class="esmtp:text-[var(--esmtp-text-primary,#09092c)] esmtp:text-sm esmtp:font-medium esmtp:leading-5 esmtp-reset">
					<?php esc_html_e( 'Allow MCP write access', 'easy-wp-smtp' ); ?>
				</label>
			</div>

			<?php if ( $is_write_forced ) : ?>
				<p class="esmtp:text-center esmtp:text-[var(--esmtp-text-tertiary,#6F6F84)] esmtp:text-xs esmtp:font-normal esmtp:leading-4 esmtp-reset">
					<?php echo wp_kses_post( $options->get_const_set_message( 'EASY_WP_SMTP_AI_MCP_WRITE_ENABLED' ) ); ?>
				</p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Output HTML of the tab.
	 *
	 * @since 2.15.0
	 */
	public function display() {

		$state  = $this->get_wpvibe_state();
		$is_pro = easy_wp_smtp()->is_pro();

		$docs_url = easy_wp_smtp()->get_utm_url(
			'https://easywpsmtp.com/docs/using-easywpsmtp-with-ai-assistants/',
			[
				'medium'  => 'ai-mcp',
				'content' => 'Learn more about Abilities API',
			]
		);

		$upgrade_url = easy_wp_smtp()->get_upgrade_link(
			[
				'medium'  => 'ai-mcp',
				'content' => 'Upgrade to Pro',
			]
		);

		// Icon and tile classes are literal so the Tailwind scanner can generate the utilities.
		// Each bullet maps its text to whether it needs Pro.
		$cards = [
			[
				'icon'    => 'esmtp:icon-[fa6-solid--list] esmtp:text-[var(--esmtp-brand-primary,#211fa6)]',
				'tile'    => 'esmtp:bg-[var(--esmtp-color-primary-5,#f8f8fc)]',
				'title'   => esc_html__( 'Email Logs', 'easy-wp-smtp' ),
				'bullets' => [
					esc_html__( 'Browse and filter logged emails by status, mailer, date, recipient', 'easy-wp-smtp' ) => true,
					esc_html__( "Get a single email's full details and content", 'easy-wp-smtp' ) => true,
					esc_html__( 'Resend emails, recheck delivery status, and delete logs', 'easy-wp-smtp' ) => true,
				],
			],
			[
				'icon'    => 'esmtp:icon-[fa6-solid--chart-line] esmtp:text-[var(--esmtp-brand-primary,#211fa6)]',
				'tile'    => 'esmtp:bg-[var(--esmtp-color-primary-5,#f8f8fc)]',
				'title'   => esc_html__( 'Stats & Debugging', 'easy-wp-smtp' ),
				'bullets' => [
					esc_html__( 'List recorded send errors and debug entries', 'easy-wp-smtp' ) => false,
					esc_html__( 'See aggregate sending stats for any period or date range', 'easy-wp-smtp' ) => true,
					esc_html__( 'Scope stats to a single mailer and check the success rate', 'easy-wp-smtp' ) => true,
				],
			],
			[
				'icon'    => 'esmtp:icon-[fa6-solid--gear] esmtp:text-[var(--esmtp-brand-primary,#211fa6)]',
				'tile'    => 'esmtp:bg-[var(--esmtp-color-primary-5,#f8f8fc)]',
				'title'   => esc_html__( 'Mailer Settings', 'easy-wp-smtp' ),
				'bullets' => [
					esc_html__( 'Send a test email', 'easy-wp-smtp' ) => false,
					esc_html__( 'Change mailer settings', 'easy-wp-smtp' ) => false,
					esc_html__( 'Manage additional connections and the backup connection', 'easy-wp-smtp' ) => true,
					esc_html__( 'Manage Smart Routing rules and alerts', 'easy-wp-smtp' ) => true,
				],
			],
		];

		?>
		<div class="esmtp:w-full esmtp:max-w-[700px] esmtp:mx-auto esmtp:flex esmtp:flex-col esmtp:items-center esmtp:gap-[50px] esmtp-reset">
			<div class="esmtp:w-full esmtp:flex esmtp:flex-col esmtp:items-center esmtp-reset">

				<img
					class="esmtp:relative esmtp:max-w-full esmtp:object-contain esmtp-reset"
					src="<?php echo esc_url( easy_wp_smtp()->assets_url . '/images/ai-mcp/hero-illustration.svg' ); ?>"
					alt=""
					role="presentation"
				>

				<div class="esmtp:w-full esmtp:rounded-md esmtp:shadow-[0px_2px_4px_0px_rgba(0,0,0,0.07)] esmtp:outline esmtp:outline-1 esmtp:outline-offset-[-1px] esmtp:outline-[var(--esmtp-surface-divider,#eeeef1)] esmtp:flex esmtp:flex-col esmtp:items-start esmtp:overflow-hidden esmtp-reset">

					<section class="esmtp:w-full esmtp:px-5 esmtp:py-[30px] esmtp:bg-[var(--esmtp-surface-background-white,#ffffff)] esmtp:shadow-[0px_2px_4px_0px_rgba(0,0,0,0.07)] esmtp:flex esmtp:flex-col esmtp:justify-center esmtp:items-center esmtp:gap-[15px] esmtp-reset">
						<p class="esmtp:w-full esmtp:text-center esmtp:text-[var(--esmtp-text-tertiary,#6F6F84)] esmtp:text-[length:var(--esmtp-typography-font-size-12,12px)] esmtp:font-medium esmtp:uppercase esmtp:leading-[17px] esmtp-reset">
							<?php esc_html_e( 'WordPress Abilities API + Easy WP SMTP', 'easy-wp-smtp' ); ?>
						</p>
						<h2 class="esmtp:w-full esmtp:text-center esmtp:text-[var(--esmtp-text-primary,#09092c)] esmtp:text-2xl esmtp:font-medium esmtp:leading-[29.30px] esmtp-reset">
							<?php esc_html_e( 'Use Easy WP SMTP With Your Favorite AI', 'easy-wp-smtp' ); ?>
						</h2>
						<p class="esmtp:w-full esmtp:max-w-[506px] esmtp:text-center esmtp:text-[var(--esmtp-text-secondary,#3a3a56)] esmtp:text-base esmtp:font-normal esmtp:leading-[22px] esmtp-reset">
							<?php
							echo wp_kses(
								sprintf(
									/* translators: %s - Abilities API documentation link. */
									__( 'Connect your WordPress site and Easy WP SMTP to AI assistants like Claude, ChatGPT, Cursor, and more. %s', 'easy-wp-smtp' ),
									sprintf(
										'<a href="%1$s" data-control="open_doc" data-prop-doc="abilities_api" target="_blank" rel="noopener noreferrer" class="esmtp:text-[var(--esmtp-text-link,#056aab)] esmtp:underline">%2$s</a>',
										esc_url( $docs_url ),
										esc_html__( 'Learn more about Abilities API', 'easy-wp-smtp' )
									)
								),
								[
									'a' => [
										'href'          => [],
										'target'        => [],
										'rel'           => [],
										'class'         => [],
										'data-control'  => [],
										'data-prop-doc' => [],
									],
								]
							);
							?>
						</p>

						<?php if ( $state === PartnerPlugin::STATE_ACTIVE ) : ?>
							<?php $this->render_write_toggle(); ?>
						<?php endif; ?>

						<?php $this->render_cta_button( $state, $this->get_plugin()->get_setup_url() ); ?>

						<?php if ( $state !== PartnerPlugin::STATE_ACTIVE ) : ?>
							<p class="esmtp:text-center esmtp:text-[var(--esmtp-text-icon,#6f6f84)] esmtp:text-xs esmtp:font-normal esmtp:leading-4 esmtp-reset">
								<?php
								echo wp_kses(
									sprintf(
										/* translators: %s - WPVibe.ai link. */
										__( 'Connecting AI MCP will install and activate our free sister plugin %s', 'easy-wp-smtp' ),
										sprintf(
											'<a href="%s" target="_blank" rel="noopener noreferrer" class="esmtp:text-[var(--esmtp-text-icon,#6f6f84)] esmtp:underline">WPVibe.ai</a>',
											esc_url( 'https://wpvibe.ai/?utm_source=easywpsmtpplugin&utm_medium=link&utm_campaign=ai-mcp-page' )
										)
									),
									[
										'a' => [
											'href'   => [],
											'target' => [],
											'rel'    => [],
											'class'  => [],
										],
									]
								);
								?>
							</p>
						<?php endif; ?>
					</section>

					<section class="esmtp:w-full esmtp:px-5 esmtp:py-[30px] esmtp:bg-[var(--esmtp-surface-background-light,#f7f7f7)] esmtp:flex esmtp:flex-col esmtp:justify-center esmtp:items-center esmtp:gap-[25px] esmtp-reset">
						<div class="esmtp:w-full esmtp:flex esmtp:flex-col esmtp:items-center esmtp:gap-2.5 esmtp-reset">
							<h3 class="esmtp:w-full esmtp:text-center esmtp:text-[var(--esmtp-text-primary,#09092c)] esmtp:text-base esmtp:font-medium esmtp:leading-5 esmtp-reset">
								<?php esc_html_e( 'Everything Easy WP SMTP Can Do With AI', 'easy-wp-smtp' ); ?>
							</h3>

							<?php if ( ! $is_pro ) : ?>
								<p class="esmtp:w-full esmtp:text-center esmtp:text-[var(--esmtp-text-tertiary,#6F6F84)] esmtp:text-xs esmtp:leading-[16.8px] esmtp-reset">
									<?php esc_html_e( 'Get the most out of AI MCP by upgrading to Pro and unlocking all of its abilities.', 'easy-wp-smtp' ); ?>
									<a
										href="<?php echo esc_url( $upgrade_url ); ?>"
										target="_blank"
										rel="noopener noreferrer"
										class="esmtp:text-[var(--esmtp-text-link,#056aab)] esmtp:font-medium esmtp:underline esmtp-reset"
									><?php esc_html_e( 'Upgrade to Pro', 'easy-wp-smtp' ); ?></a>
								</p>
							<?php endif; ?>
						</div>

						<div class="esmtp:self-stretch esmtp:grid esmtp:grid-cols-3 esmtp:items-start esmtp:gap-[15px] esmtp:max-tablet:grid-cols-1 esmtp-reset">
							<?php foreach ( $cards as $card ) : ?>
								<article class="esmtp:flex-1 esmtp:self-stretch esmtp:p-[15px] esmtp:bg-[var(--esmtp-surface-background-white,#ffffff)] esmtp:rounded-md esmtp:outline esmtp:outline-1 esmtp:outline-offset-[-1px] esmtp:outline-[var(--esmtp-surface-divider,#eeeef1)] esmtp:flex esmtp:flex-col esmtp:items-end esmtp:gap-2.5 esmtp:overflow-hidden esmtp-reset">
									<header class="esmtp:self-stretch esmtp:flex esmtp:justify-between esmtp:items-center esmtp:gap-2.5 esmtp-reset">
										<h4 class="esmtp:flex esmtp:items-center esmtp:gap-2.5 esmtp:text-[var(--esmtp-text-primary,#09092c)] esmtp:text-sm esmtp:font-medium esmtp:leading-[17.09px] esmtp-reset">
											<?php echo esc_html( $card['title'] ); ?>
										</h4>
										<span class="esmtp:size-8 esmtp:shrink-0 esmtp:flex esmtp:items-center esmtp:justify-center esmtp:rounded-sm esmtp:overflow-hidden <?php echo esc_attr( $card['tile'] ); ?> esmtp-reset" aria-hidden="true">
											<span class="esmtp:size-4 <?php echo esc_attr( $card['icon'] ); ?> esmtp-reset"></span>
										</span>
									</header>

									<ul class="esmtp:self-stretch esmtp:flex esmtp:flex-col esmtp:items-start esmtp:gap-2.5 esmtp-reset">
										<?php foreach ( $card['bullets'] as $bullet => $is_pro_bullet ) : ?>
											<?php $this->render_card_bullet( $bullet, $is_pro_bullet && ! $is_pro ); ?>
										<?php endforeach; ?>
									</ul>
								</article>
							<?php endforeach; ?>
						</div>

					</section>

				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render one ability card bullet, with a lock in place of the check when it needs Pro.
	 *
	 * @since 2.16.0
	 *
	 * @param string $text      Bullet text, already escaped at definition.
	 * @param bool   $is_locked Whether the bullet needs Pro on this site.
	 */
	private function render_card_bullet( string $text, bool $is_locked ) {

		?>
		<li class="esmtp:self-stretch esmtp:flex esmtp:items-start esmtp:gap-[5px] esmtp-reset">
			<span class="esmtp:w-[11px] esmtp:pt-[3px] esmtp:shrink-0 esmtp:flex esmtp:flex-col esmtp:justify-center esmtp:items-center esmtp:gap-2.5 esmtp-reset" aria-hidden="true">
				<?php if ( $is_locked ) : ?>
					<span class="esmtp:size-3 esmtp:icon-[fa6-solid--lock] esmtp:text-[var(--esmtp-text-icon,#6f6f84)] esmtp-reset"></span>
				<?php else : ?>
					<span class="esmtp:size-3 esmtp:icon-[fa6-solid--check] esmtp:text-[var(--esmtp-text-success,#008a20)] esmtp-reset"></span>
				<?php endif; ?>
			</span>
			<span class="esmtp:flex-1 esmtp:text-[var(--esmtp-text-tertiary,#6F6F84)] esmtp:text-xs esmtp:font-normal esmtp:leading-[16.8px] esmtp-reset">
				<?php echo esc_html( $text ); ?>
				<?php if ( $is_locked ) : ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Pro feature', 'easy-wp-smtp' ); ?></span>
				<?php endif; ?>
			</span>
		</li>
		<?php
	}
}
