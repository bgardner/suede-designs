<?php
/**
 * Title: Feature with text right
 * Slug: suede-silhouette/approach
 * Categories: banner
 */
?>
<!-- wp:cover <?php echo serialize_block_attributes( [
	'url'       => esc_url( get_stylesheet_directory_uri() ) . '/assets/images/isla-monroe-design-samples.webp',
	'alt'       => __( 'Isla Monroe arranging material samples for a Laguna Beach interior design project', 'suede-silhouette' ),
	'dimRatio'  => 100,
	'minHeight' => 600,
	'gradient'  => 'fade-left',
	'sizeSlug'  => 'full',
	'metadata'  => [
		'name' => 'Approach',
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
<div class="wp-block-cover alignfull" style="margin-top:0;min-height:600px"><img class="wp-block-cover__image-background size-full" alt="<?php esc_attr_e( 'Isla Monroe arranging material samples for a Laguna Beach interior design project', 'suede-silhouette' ); ?>" src="<?php echo esc_url( get_stylesheet_directory_uri() ) . '/assets/images/isla-monroe-design-samples.webp'; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-left-gradient-background"></span><div class="wp-block-cover__inner-container">
	<!-- wp:group {"layout":{"type":"constrained","justifyContent":"right"}} -->
	<div class="wp-block-group">
		<!-- wp:group {"className":"is-style-fade-in-up","layout":{"type":"constrained","contentSize":"480px"}} -->
		<div class="wp-block-group is-style-fade-in-up">
			<!-- wp:heading {"className":"is-style-balanced","style":{"typography":{"fontWeight":"300","textTransform":"uppercase"}},"fontSize":"xx-large"} -->
			<h2 class="wp-block-heading is-style-balanced has-xx-large-font-size" style="font-weight:300;text-transform:uppercase"><?php esc_html_e( 'Designed for the Way You Live', 'suede-silhouette' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:group {"layout":{"type":"constrained","justifyContent":"left"}} -->
			<div class="wp-block-group">
				<!-- wp:separator {"backgroundColor":"accent"} -->
				<hr class="wp-block-separator has-text-color has-accent-color has-alpha-channel-opacity has-accent-background-color has-background"/>
				<!-- /wp:separator -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"className":"is-style-balanced","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"x-small"} -->
			<p class="is-style-balanced has-subtle-color has-text-color has-link-color has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--40)"><?php esc_html_e( 'Every detail begins with you. Our team translates your vision into materials, textures, and spaces that feel distinctly yours and reflect the way you live.', 'suede-silhouette' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Work with us', 'suede-silhouette' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
