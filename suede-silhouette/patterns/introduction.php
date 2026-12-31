<?php
/**
 * Title: Introduction with portrait
 * Slug: suede-silhouette/introduction
 * Categories: about
 */
?>
<!-- wp:group {"metadata":{"name":"Introduction"},"align":"full","style":{"spacing":{"margin":{"top":"0"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"0"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-zoom"} -->
			<figure class="wp-block-image size-full is-style-zoom"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ) . '/assets/images/isla-monroe.webp'; ?>" alt="<?php esc_attr_e( 'Interior designer Isla Monroe in her Laguna Beach studio', 'suede-silhouette' ); ?>"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:group {"className":"is-style-fade-in-up","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|80","bottom":"var:preset|spacing|40","left":"var:preset|spacing|80"}},"@tablet":{"spacing":{"padding":{"right":"0","left":"0"}}},"@mobile":{"spacing":{"padding":{"right":"0","left":"0"}}}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-fade-in-up" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--80)">
				<!-- wp:heading {"className":"is-style-balanced","style":{"typography":{"fontWeight":"300","textTransform":"uppercase"}},"fontSize":"xx-large"} -->
				<h2 class="wp-block-heading is-style-balanced has-xx-large-font-size" style="font-weight:300;text-transform:uppercase"><?php esc_html_e( 'I’m Isla Monroe', 'suede-silhouette' ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:separator {"backgroundColor":"accent"} -->
				<hr class="wp-block-separator has-text-color has-accent-color has-alpha-channel-opacity has-accent-background-color has-background"/>
				<!-- /wp:separator -->
				<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|muted"}}}},"textColor":"muted","fontSize":"x-small"} -->
				<p class="has-muted-color has-text-color has-link-color has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--40)"><?php esc_html_e( 'I believe that the interior of a home should be as enduring as its architecture. Drawing from a background in spatial design and a deep familiarity with the Southern California coast, I approach each project as a problem of light, material, and human ritual.', 'suede-silhouette' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|muted"}}}},"textColor":"muted","fontSize":"x-small"} -->
				<p class="has-muted-color has-text-color has-link-color has-x-small-font-size"><?php esc_html_e( 'From Laguna Beach to Newport Coast and Santa Barbara, my studio builds strong relationships with craftspeople and suppliers who bring care, patience, and intention to the work they do.', 'suede-silhouette' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-outline"} -->
					<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Let’s design your home', 'suede-silhouette' ); ?></a></div>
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
