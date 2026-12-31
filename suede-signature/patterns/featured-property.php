<?php
/**
 * Title: Featured property
 * Slug: suede-signature/featured-property
 * Categories: featured
 */
?>
<!-- wp:group {"metadata":{"name":"Featured property"},"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|shade","width":"1px"}},"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|100","bottom":"var:preset|spacing|100"},"blockGap":"var:preset|spacing|60"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-contrast-background-color has-text-color has-background has-link-color" style="border-bottom-color:var(--wp--preset--color--shade);border-bottom-width:1px;margin-top:0;padding-top:var(--wp--preset--spacing--100);padding-bottom:var(--wp--preset--spacing--100)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:separator {"backgroundColor":"accent"} -->
		<hr class="wp-block-separator has-text-color has-accent-color has-alpha-channel-opacity has-accent-background-color has-background"/>
		<!-- /wp:separator -->
		<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"base"} -->
		<p class="is-style-eyebrow has-base-color has-text-color"><?php esc_html_e( 'Featured Property', 'suede-signature' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|100"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
			<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-zoom"} -->
			<figure class="wp-block-image size-full is-style-zoom"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ) . '/assets/images/aspen-mountain-home-2.webp'; ?>" alt="<?php esc_attr_e( 'Mountain home in Aspen, Colorado', 'suede-signature' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
			<!-- wp:group {"className":"is-style-fade-in-up","layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-fade-in-up">
				<!-- wp:heading {"className":"is-style-balanced","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}},"fontSize":"xxx-large"} -->
				<h2 class="wp-block-heading is-style-balanced has-xxx-large-font-size" style="margin-top:var(--wp--preset--spacing--20)"><?php esc_html_e( 'Snowmass Luxury Estate', 'suede-signature' ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"accent","fontSize":"medium"} -->
				<p class="has-accent-color has-text-color has-medium-font-size"><?php esc_html_e( '$8,500,000', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle"} -->
				<p class="has-subtle-color has-text-color has-link-color"><?php esc_html_e( 'A contemporary mountain retreat designed to embrace its natural surroundings. Steel, stone, and walls of glass frame sweeping alpine views, creating a home where architecture and landscape exist in quiet harmony.', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-outline"} -->
					<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Schedule a showing', 'suede-signature' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
