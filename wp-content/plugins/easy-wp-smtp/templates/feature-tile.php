<?php
/**
 * A feature tile: leading icon, title, description, and an optional CTA link. Shared by
 * the Setup Checklist promo grids and the Dashboard's features and growth-tools widgets.
 *
 * @since 2.16.0
 *
 * @var array $tile Tile parts. `icon` is an Iconify class list for the glyph, `image` a
 *                  brand-mark filename under `assets/images/` for a partner plugin, and
 *                  the `link_*` keys the optional CTA: `link_text` (empty renders none),
 *                  `link_url`, `link_action`, `link_plugin`, `link_control`. `slug` names the tile for click
 *                  attribution, or `plugin` the partner plugin it recommends.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// A tile source fills in only the keys its own surface needs, so default the rest here
// rather than at each of them.
$tile = wp_parse_args(
	$tile,
	[
		'slug'         => '',
		'plugin'       => '',
		'icon'         => '',
		'image'        => '',
		'title'        => '',
		'description'  => '',
		'link_text'    => '',
		'link_url'     => '#',
		'link_action'  => '',
		'link_plugin'  => '',
		'link_control' => '',
	]
);

$icon_classes = [ 'esmtp-icon-tile' ];

// A brand mark gets the large framed tile; a glyph gets the tinted one.
if ( $tile['image'] !== '' ) {
	array_push( $icon_classes, 'esmtp-icon-tile--lg', 'esmtp-icon-tile--framed' );
} else {
	array_push( $icon_classes, 'esmtp-icon-tile--tint', 'esmtp-icon-tile--accent' );
}

$tile_feature = str_replace( '-', '_', $tile['slug'] );
?>
<div class="esmtp-feature-tile"<?php echo $tile_feature === '' ? '' : ' data-prop-feature="' . esc_attr( $tile_feature ) . '"'; ?><?php echo $tile['plugin'] === '' ? '' : ' data-prop-plugin="' . esc_attr( $tile['plugin'] ) . '"'; ?>>
	<span class="<?php echo esc_attr( implode( ' ', $icon_classes ) ); ?>">
		<?php if ( $tile['image'] !== '' ) : ?>
			<img src="<?php echo esc_url( easy_wp_smtp()->assets_url . '/images/' . $tile['image'] ); ?>" alt="" width="40" height="40">
		<?php else : ?>
			<i class="<?php echo esc_attr( $tile['icon'] ); ?>" aria-hidden="true"></i>
		<?php endif; ?>
	</span>
	<div class="esmtp-feature-tile__body">
		<h3 class="esmtp-feature-tile__title"><?php echo esc_html( $tile['title'] ); ?></h3>
		<div class="esmtp-feature-tile__content">
			<p class="esmtp-feature-tile__desc"><?php echo esc_html( $tile['description'] ); ?></p>

			<?php if ( $tile['link_text'] !== '' ) : ?>
				<?php
				easy_wp_smtp_render(
					'promo-link',
					[
						'base_class' => 'esmtp-text-link esmtp-feature-tile__link',
						'text'       => $tile['link_text'],
						'url'        => $tile['link_url'],
						'action'     => $tile['link_action'],
						'plugin'     => $tile['link_plugin'],
						'control'    => $tile['link_control'],
					],
					true
				);
				?>
			<?php endif; ?>
		</div>
	</div>
</div>
