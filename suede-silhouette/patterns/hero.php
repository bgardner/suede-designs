<?php
/**
 * Title: Hero with cover image
 * Slug: suede-silhouette/hero
 * Categories: banner
 */
?>
<!-- wp:cover <?php echo serialize_block_attributes( [
	'url'        => esc_url( get_stylesheet_directory_uri() ) . '/assets/images/isla-monroe-cover.webp',
	'alt'        => __( 'Modern interior design overlooking Laguna Beach', 'suede-silhouette' ),
	'dimRatio'   => 100,
	'focalPoint' => [
		'x' => 0.5,
		'y' => 0.25,
	],
	'minHeight'  => 640,
	'gradient'   => 'fade-down',
	'sizeSlug'   => 'full',
	'metadata'   => [
		'name' => 'Hero',
	],
	'align'      => 'full',
	'style'      => [
		'spacing' => [
			'margin'  => [
				'top' => '0',
			],
			'padding' => [
				'top'    => 'var:preset|spacing|30',
				'right'  => 'var:preset|spacing|30',
				'bottom' => 'var:preset|spacing|30',
				'left'   => 'var:preset|spacing|30',
			],
		],
	],
	'layout'     => [
		'type' => 'constrained',
	],
] ); ?> -->
<div class="wp-block-cover alignfull" style="margin-top:0;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30);min-height:640px"><img class="wp-block-cover__image-background size-full" alt="<?php esc_attr_e( 'Modern interior design overlooking Laguna Beach', 'suede-silhouette' ); ?>" src="<?php echo esc_url( get_stylesheet_directory_uri() ) . '/assets/images/isla-monroe-cover.webp'; ?>" style="object-position:50% 25%" data-object-fit="cover" data-object-position="50% 25%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-down-gradient-background"></span><div class="wp-block-cover__inner-container">
	<!-- wp:group {"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"72px","fontWeight":"300","textAlign":"center","textTransform":"uppercase"}}} -->
		<h1 class="wp-block-heading has-text-align-center" style="font-size:72px;font-weight:300;text-transform:uppercase"><?php esc_html_e( 'The Joy of Coastal Living', 'suede-silhouette' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"is-style-balanced","style":{"spacing":{"margin":{"top":"var:preset|spacing|10"}},"typography":{"lineHeight":"1.5","textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"x-small"} -->
		<p class="has-text-align-center is-style-balanced has-subtle-color has-text-color has-link-color has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--10);line-height:1.5"><?php esc_html_e( 'We create memorable interiors shaped by the timeless beauty and distinctive charm of Laguna Beach.', 'suede-silhouette' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Explore projects', 'suede-silhouette' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
