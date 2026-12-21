<?php
/**
 * Dashboard "Getting Started" sidebar widget body.
 *
 * @since 2.16.0
 *
 * @var array $links    Documentation links: each item has `label`, `url`, `id` and `control`.
 * @var array $view_all "View All Documentation" link: `label`, `url` and `control`.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

easy_wp_smtp_render( 'dashboard/doc-list', [ 'links' => $links ], true );
?>
<div class="esmtp-dashboard-getting-started-footer">
	<a class="esmtp-text-link esmtp-text-link--arrow esmtp-text-link--md" href="<?php echo esc_url( $view_all['url'] ); ?>"<?php echo empty( $view_all['control'] ) ? '' : ' data-control="' . esc_attr( $view_all['control'] ) . '"'; ?> target="_blank" rel="noopener noreferrer">
		<span class="esmtp-text-link__label"><?php echo esc_html( $view_all['label'] ); ?></span>
		<i class="esmtp-text-link__icon esmtp:icon-[fa6-solid--arrow-right] esmtp:w-[14px] esmtp:h-[14px]" aria-hidden="true"></i>
	</a>
</div>
