<?php
/**
 * Title: Feature with text left
 * Slug: suede-silhouette/studio
 * Categories: banner
 */
?>
<!-- wp:cover <?php echo serialize_block_attributes( [
	'url'       => esc_url( get_stylesheet_directory_uri() ) . '/assets/images/isla-monroe-design-studio.webp',
	'alt'       => __( 'Isla Monroe working in her Laguna Beach interior design studio', 'suede-silhouette' ),
	'dimRatio'  => 100,
	'minHeight' => 600,
	'gradient'  => 'fade-right',
	'sizeSlug'  => 'full',
	'metadata'  => [
		'name' => 'Studio',
	],
	'align'     => 'full',
	'style'     => [
		'spacing' => [
			'margin' => [
				'top' => '0',
			],
		],
	],
	'layout'    => [
		'type'        => 'constrained',
		'contentSize' => '1280px',
	],
] ); ?> -->
<div class="wp-block-cover alignfull" style="margin-top:0;min-height:600px"><img class="wp-block-cover__image-background size-full" alt="<?php esc_attr_e( 'Isla Monroe working in her Laguna Beach interior design studio', 'suede-silhouette' ); ?>" src="<?php echo esc_url( get_stylesheet_directory_uri() ) . '/assets/images/isla-monroe-design-studio.webp'; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-right-gradient-background"></span><div class="wp-block-cover__inner-container">
	<!-- wp:group {"layout":{"type":"constrained","justifyContent":"left"}} -->
	<div class="wp-block-group">
		<!-- wp:group {"className":"is-style-fade-in-up","layout":{"type":"constrained","contentSize":"480px"}} -->
		<div class="wp-block-group is-style-fade-in-up">
			<!-- wp:heading {"className":"is-style-balanced","style":{"typography":{"fontWeight":"300","textTransform":"uppercase"}},"fontSize":"xx-large"} -->
			<h2 class="wp-block-heading is-style-balanced has-xx-large-font-size" style="font-weight:300;text-transform:uppercase"><?php esc_html_e( 'Inside Our Design Studio', 'suede-silhouette' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:group {"layout":{"type":"constrained","justifyContent":"left"}} -->
			<div class="wp-block-group">
				<!-- wp:separator {"backgroundColor":"accent"} -->
				<hr class="wp-block-separator has-text-color has-accent-color has-alpha-channel-opacity has-accent-background-color has-background"/>
				<!-- /wp:separator -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"className":"is-style-balanced","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"x-small"} -->
			<p class="is-style-balanced has-subtle-color has-text-color has-link-color has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--40)"><?php esc_html_e( 'A home takes shape slowly here, through materials thoughtfully gathered, drawings meticulously studied, and conversations that bring creative ideas to life.', 'suede-silhouette' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Get a fresh look', 'suede-silhouette' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
