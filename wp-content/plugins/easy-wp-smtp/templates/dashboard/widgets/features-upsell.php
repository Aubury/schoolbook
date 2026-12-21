<?php
/**
 * Features widget body: a grid of the shared feature tiles.
 *
 * @since 2.16.0
 *
 * @var array $tiles Feature tiles: icon, title, description, and (Pro only) link_text/link_url.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="esmtp-dashboard-features-upsell-grid">
	<?php foreach ( $tiles as $tile ) : ?>
		<?php easy_wp_smtp_render( 'feature-tile', [ 'tile' => $tile ], true ); ?>
	<?php endforeach; ?>
</div>
