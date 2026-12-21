<?php
/**
 * Dashboard shared doc-link row: a documentation link that opens in a new tab.
 *
 * @since 2.16.0
 *
 * @var string $label   Link text.
 * @var string $url     Link URL.
 * @var string $control Action id for click attribution. Empty prints none.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<a class="esmtp-muted-link" href="<?php echo esc_url( $url ); ?>"<?php echo empty( $control ) ? '' : ' data-control="' . esc_attr( $control ) . '"'; ?> target="_blank" rel="noopener noreferrer">
	<i class="esmtp:icon-[fa6-regular--file-lines] esmtp:w-[14px] esmtp:h-[14px]" aria-hidden="true"></i>
	<span class="esmtp-muted-link__label"><?php echo esc_html( $label ); ?></span>
</a>
