<?php

namespace EasyWPSMTP\Admin;

use EasyWPSMTP\ConnectionInterface;
use EasyWPSMTP\DomainCheckState;
use EasyWPSMTP\Helpers\Helpers;

/**
 * Class for interacting with the Domain Checker API.
 *
 * @since 2.1.0
 */
class DomainChecker {

	/**
	 * The domain checker API endpoint.
	 *
	 * @since 2.1.0
	 */
	const ENDPOINT = 'https://connect.easywpsmtp.com/domain-check/';

	/**
	 * The API results.
	 *
	 * @since 2.1.0
	 *
	 * @var array
	 */
	private $results;

	/**
	 * The plugin mailer slug.
	 *
	 * @since 2.1.0
	 *
	 * @var string
	 */
	protected $mailer;

	/**
	 * The From email address that was checked.
	 *
	 * @since 2.16.0
	 *
	 * @var string
	 */
	protected $from_email;

	/**
	 * The optional sending domain that was checked.
	 *
	 * @since 2.16.0
	 *
	 * @var string
	 */
	protected $sending_domain;

	/**
	 * The connection the check was run for.
	 *
	 * @since 2.16.0
	 *
	 * @var ConnectionInterface
	 */
	protected $connection;

	/**
	 * Verify the domain for the provided mailer and email address and save the API results.
	 *
	 * @since 2.1.0
	 * @since 2.16.0 Added the $connection parameter.
	 *
	 * @param string                   $mailer         The plugin mailer.
	 * @param string                   $email          The email address from which the domain will be extracted.
	 * @param string                   $sending_domain The optional sending domain to check the domain records for.
	 * @param ConnectionInterface|null $connection     The connection being checked. Defaults to the primary one.
	 */
	public function __construct( $mailer, $email, $sending_domain = '', ?ConnectionInterface $connection = null ) {

		$this->mailer         = $mailer;
		$this->from_email     = $email;
		$this->sending_domain = $sending_domain;

		$this->connection = $connection ?? easy_wp_smtp()->get_connections_manager()->get_primary_connection();

		$params = [
			'mailer' => $mailer,
			'email'  => base64_encode( $email ), // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
			'domain' => $sending_domain,
		];

		$response = wp_remote_get(
			add_query_arg( $params, self::ENDPOINT ),
			[
				'user-agent' => Helpers::get_default_user_agent(),
			]
		);

		if ( ! is_wp_error( $response ) && wp_remote_retrieve_response_code( $response ) < 500 ) {
			$this->results = json_decode( wp_remote_retrieve_body( $response ), true );
		}

		if ( ! isset( $this->results['success'] ) ) {
			$this->results = [
				'success'     => false,
				'unavailable' => true,
				'message'     => esc_html__( 'Something went wrong. Please try again later.', 'easy-wp-smtp' ),
				'checks'      => [],
			];
		}

		DomainCheckState::record( $this, $this->connection );
	}

	/**
	 * Simple getter for the API results.
	 *
	 * @since 2.1.0
	 *
	 * @return array
	 */
	public function get_results() {
		return $this->results;
	}

	/**
	 * Simple getter for the checked mailer.
	 *
	 * @since 2.16.0
	 *
	 * @return string
	 */
	public function get_mailer() {

		return $this->mailer;
	}

	/**
	 * Simple getter for the checked From email address.
	 *
	 * @since 2.16.0
	 *
	 * @return string
	 */
	public function get_from_email() {

		return $this->from_email;
	}

	/**
	 * Simple getter for the checked sending domain.
	 *
	 * @since 2.16.0
	 *
	 * @return string
	 */
	public function get_sending_domain() {

		return $this->sending_domain;
	}

	/**
	 * Simple getter for the checked connection.
	 *
	 * @since 2.16.0
	 *
	 * @return ConnectionInterface
	 */
	public function get_connection() {

		return $this->connection;
	}

	/**
	 * Whether the check couldn't run because the API was unreachable or returned an unusable response.
	 *
	 * @since 2.16.0
	 *
	 * @return bool
	 */
	public function is_unavailable() {

		return ! empty( $this->results['unavailable'] );
	}

	/**
	 * Check if the domain checker has found any errors.
	 *
	 * @since 2.1.0
	 *
	 * @return bool
	 */
	public function has_errors() {

		// A check that didn't run found nothing wrong with the domain.
		if ( $this->is_unavailable() ) {
			return false;
		}

		if ( empty( $this->results['success'] ) ) {
			return true;
		}

		if ( empty( $this->results['checks'] ) ) {
			return false;
		}

		$has_error = false;

		foreach ( $this->results['checks'] as $check ) {
			if ( $check['state'] === 'error' ) {
				$has_error = true;
				break;
			}
		}

		return $has_error;
	}

	/**
	 * Check if the domain checker has not found any errors or warnings.
	 *
	 * @since 2.1.0
	 *
	 * @return bool
	 */
	public function no_issues() {

		if ( empty( $this->results['success'] ) ) {
			return false;
		}

		if ( empty( $this->results['checks'] ) ) {
			return true;
		}

		$no_issues = true;

		foreach ( $this->results['checks'] as $check ) {
			if ( in_array( $check['state'], [ 'error', 'warning' ], true ) ) {
				$no_issues = false;
				break;
			}
		}

		return $no_issues;
	}

	/**
	 * Check if the domain checker support mailer.
	 *
	 * @since 2.1.0
	 *
	 * @return bool
	 */
	public function is_supported_mailer() {

		return self::is_mailer_supported( $this->mailer );
	}

	/**
	 * Check if the domain checker supports a mailer.
	 *
	 * @since 2.16.0
	 *
	 * @param string $mailer The plugin mailer slug.
	 *
	 * @return bool
	 */
	private static function is_mailer_supported( $mailer ) {

		return ! in_array( $mailer, [ 'mail' ], true );
	}

	/**
	 * Get the domain checker results html.
	 *
	 * @since 2.1.0
	 *
	 * @return string
	 */
	public function get_results_html() {

		return self::render_results( $this->get_results(), $this->mailer );
	}

	/**
	 * Get the HTML for domain check results.
	 *
	 * @since 2.16.0
	 *
	 * @param array  $results Domain check API results.
	 * @param string $mailer  The plugin mailer slug the check ran for.
	 *
	 * @return string
	 */
	public static function render_results( $results, $mailer ) {

		$allowed_html = [
			'b' => [],
			'i' => [],
			'a' => [
				'href'   => [],
				'target' => [],
				'rel'    => [],
			],
		];

		$icons = [
			'error'   => 'times-circle-red',
			'success' => 'check-circle-green',
			'warning' => 'exclamation-triangle-orange',
		];

		ob_start();
		?>
		<div id="easy-wp-smtp-domain-check-details">
			<h2><?php esc_html_e( 'Domain Check Results', 'easy-wp-smtp' ); ?></h2>

			<?php if ( empty( $results['success'] ) && ! empty( $results['message'] ) ) : ?>
				<div class="easy-wp-smtp-notice notice-inline <?php echo self::is_mailer_supported( $mailer ) ? 'notice-error' : 'notice-warning'; ?>">
					<p><?php echo wp_kses( $results['message'], $allowed_html ); ?></p>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $results['checks'] ) ) : ?>
				<div class="easy-wp-smtp-domain-check-details-check-list">
					<?php foreach ( $results['checks'] as $check ) : ?>
						<div class="easy-wp-smtp-domain-check-details-check-list-item">
							<img src="<?php echo esc_url( easy_wp_smtp()->assets_url . '/images/icons/' . esc_attr( isset( $icons[ $check['state'] ] ) ? $icons[ $check['state'] ] : 'exclamation-triangle-orange' ) . '.svg' ); ?>" class="easy-wp-smtp-domain-check-details-check-list-item-icon" alt="<?php printf( /* translators: %s - item state name. */ esc_attr__( '%s icon', 'easy-wp-smtp' ), esc_attr( $check['state'] ) ); ?>">
							<div class="easy-wp-smtp-domain-check-details-check-list-item-content">
								<h3><?php echo esc_html( $check['type'] ); ?></h3>
								<p><?php echo wp_kses( $check['message'], $allowed_html ); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}
}
