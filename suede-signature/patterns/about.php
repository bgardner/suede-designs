<?php
/**
 * Title: About with portrait
 * Slug: suede-signature/about
 * Categories: about
 */
?>
<!-- wp:group {"metadata":{"name":"About"},"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|shade","width":"1px"}},"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|100","bottom":"var:preset|spacing|100"}},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained","contentSize":"1200px","wideSize":"1200px"},"anchor":"about"} -->
<div class="wp-block-group alignfull has-base-color has-contrast-background-color has-text-color has-background has-link-color" id="about" style="border-bottom-color:var(--wp--preset--color--shade);border-bottom-width:1px;margin-top:0;padding-top:var(--wp--preset--spacing--100);padding-bottom:var(--wp--preset--spacing--100)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|100"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:group {"className":"is-style-fade-in-up","layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-fade-in-up">
				<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"accent"} -->
				<p class="is-style-eyebrow has-accent-color has-text-color"><?php esc_html_e( 'About Sienna', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"className":"is-style-balanced","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}},"fontSize":"xxx-large"} -->
				<h2 class="wp-block-heading is-style-balanced has-xxx-large-font-size" style="margin-top:var(--wp--preset--spacing--20)"><?php esc_html_e( 'A trained eye for Aspen, Colorado', 'suede-signature' ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:group {"layout":{"type":"constrained","justifyContent":"left"}} -->
				<div class="wp-block-group">
					<!-- wp:separator {"backgroundColor":"accent"} -->
					<hr class="wp-block-separator has-text-color has-accent-color has-alpha-channel-opacity has-accent-background-color has-background"/>
					<!-- /wp:separator -->
				</div>
				<!-- /wp:group -->
				<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle"} -->
				<p class="has-subtle-color has-text-color has-link-color"><?php esc_html_e( 'Sienna Vale doesn’t simply serve Aspen — she lives it. From the slopes of Aspen Highlands to the quiet beauty of Snowmass Village, her knowledge is shaped by years rooted in landscape and the people who call it home.', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle"} -->
				<p class="has-subtle-color has-text-color has-link-color"><?php esc_html_e( 'Clients come to Sienna for her market insight and stay for her integrity. Every transaction is handled with the discretion and personal attention that a boutique practice demands — no hand-offs, no assistants running the show, and no corporate layers between you and the expertise you deserve.', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-outline"} -->
					<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Find your dream home', 'suede-signature' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-zoom"} -->
			<figure class="wp-block-image size-full is-style-zoom"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ) . '/assets/images/sienna-vale.webp'; ?>" alt="<?php esc_attr_e( 'Sienna Vale, Aspen Real Estate Agent', 'suede-signature' ); ?>"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
