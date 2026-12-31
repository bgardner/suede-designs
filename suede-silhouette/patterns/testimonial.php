<?php
/**
 * Title: Testimonial with image
 * Slug: suede-silhouette/testimonial
 * Categories: testimonials
 */
?>
<!-- wp:group {"metadata":{"name":"Testimonial"},"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|100","bottom":"var:preset|spacing|100"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;padding-top:var(--wp--preset--spacing--100);padding-bottom:var(--wp--preset--spacing--100)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|80"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-zoom"} -->
			<figure class="wp-block-image size-full is-style-zoom"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ) . '/assets/images/isla-monroe-cover.webp'; ?>" alt="<?php esc_attr_e( 'Modern interior design overlooking Laguna Beach', 'suede-silhouette' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:group {"className":"is-style-fade-in-up","layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-fade-in-up">
				<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"accent"} -->
				<p class="is-style-eyebrow has-accent-color has-text-color"><?php esc_html_e( 'In their words', 'suede-silhouette' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}},"typography":{"fontStyle":"italic","lineHeight":"1.2"}},"fontSize":"xx-large","fontFamily":"cormorant-garamond"} -->
				<p class="has-cormorant-garamond-font-family has-xx-large-font-size" style="margin-top:var(--wp--preset--spacing--20);font-style:italic;line-height:1.2"><?php esc_html_e( '“Isla understood how we wanted to live before we knew how to explain it. Our home now feels welcoming and entirely our own.”', 'suede-silhouette' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
				<div class="wp-block-group">
					<!-- wp:separator {"className":"is-style-short","backgroundColor":"accent"} -->
					<hr class="wp-block-separator has-text-color has-accent-color has-alpha-channel-opacity has-accent-background-color has-background is-style-short"/>
					<!-- /wp:separator -->
					<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"muted","fontSize":"xxx-small"} -->
					<p class="is-style-eyebrow has-muted-color has-text-color has-xxx-small-font-size"><?php esc_html_e( 'Claire Dunnaway · Oceanside Residence', 'suede-silhouette' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
