<?php
/**
 * Title: Footer
 * Slug: suede-silhouette/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Template Types: footer
 */
?>
<!-- wp:group {"metadata":{"name":"Footer"},"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|100"},"blockGap":"var:preset|spacing|80"},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|base"}}}}},"backgroundColor":"contrast","textColor":"base","fontSize":"xx-small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-contrast-background-color has-text-color has-background has-link-color has-xx-small-font-size" style="margin-top:0;padding-top:var(--wp--preset--spacing--100)">
	<!-- wp:paragraph {"align":"wide","className":"is-style-eyebrow","textColor":"accent","fontSize":"xxx-small"} -->
	<p class="alignwide is-style-eyebrow has-accent-color has-text-color has-xxx-small-font-size"><?php esc_html_e( 'Design a life you love', 'suede-silhouette' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:group {"metadata":{"name":"Invitation"},"align":"wide","style":{"border":{"bottom":{"color":"var:preset|color|shade","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|10"},"padding":{"bottom":"var:preset|spacing|100"}}},"layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide" style="border-bottom-color:var(--wp--preset--color--shade);border-bottom-width:1px;margin-top:var(--wp--preset--spacing--10);padding-bottom:var(--wp--preset--spacing--100)">
		<!-- wp:paragraph {"className":"is-style-balanced","style":{"typography":{"fontWeight":"300","lineHeight":"1","textTransform":"uppercase"}},"fontSize":"xxx-large","fontFamily":"cormorant-garamond"} -->
		<p class="is-style-balanced has-cormorant-garamond-font-family has-xxx-large-font-size" style="font-weight:300;line-height:1;text-transform:uppercase"><?php esc_html_e( 'Let’s begin', 'suede-silhouette' ); ?><br><?php esc_html_e( 'with your home', 'suede-silhouette' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Start your project', 'suede-silhouette' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"metadata":{"name":"Details"},"align":"wide","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"style":{"layout":{"selfStretch":"fixed","flexSize":"640px"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:columns -->
			<div class="wp-block-columns">
				<!-- wp:column {"width":"60%","style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
				<div class="wp-block-column" style="flex-basis:60%">
					<!-- wp:heading {"className":"is-style-eyebrow","fontSize":"xxx-small"} -->
					<h2 class="wp-block-heading is-style-eyebrow has-xxx-small-font-size"><?php esc_html_e( 'Studio', 'suede-silhouette' ); ?></h2>
					<!-- /wp:heading -->
					<!-- wp:group {"style":{"spacing":{"blockGap":"0"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","layout":{"type":"default"}} -->
					<div class="wp-block-group has-subtle-color has-text-color has-link-color">
						<!-- wp:paragraph -->
						<p><?php esc_html_e( '1989 Sunset Boulevard', 'suede-silhouette' ); ?></p>
						<!-- /wp:paragraph -->
						<!-- wp:paragraph -->
						<p><?php esc_html_e( 'Laguna Beach, CA 96251', 'suede-silhouette' ); ?></p>
						<!-- /wp:paragraph -->
						<!-- wp:paragraph -->
						<p><?php esc_html_e( 'By appointment, Mon – Fri', 'suede-silhouette' ); ?></p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:column -->
				<!-- wp:column {"width":"40%","style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
				<div class="wp-block-column" style="flex-basis:40%">
					<!-- wp:heading {"className":"is-style-eyebrow","fontSize":"xxx-small"} -->
					<h2 class="wp-block-heading is-style-eyebrow has-xxx-small-font-size"><?php esc_html_e( 'Explore', 'suede-silhouette' ); ?></h2>
					<!-- /wp:heading -->
					<!-- wp:columns {"isStackedOnMobile":false} -->
					<div class="wp-block-columns is-not-stacked-on-mobile">
						<!-- wp:column -->
						<div class="wp-block-column">
							<!-- wp:group {"style":{"spacing":{"blockGap":"0"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","layout":{"type":"default"}} -->
							<div class="wp-block-group has-subtle-color has-text-color has-link-color">
								<!-- wp:paragraph -->
								<p><a href="#" class="no-underline"><?php esc_html_e( 'Studio', 'suede-silhouette' ); ?></a></p>
								<!-- /wp:paragraph -->
								<!-- wp:paragraph -->
								<p><a href="#" class="no-underline"><?php esc_html_e( 'Projects', 'suede-silhouette' ); ?></a></p>
								<!-- /wp:paragraph -->
								<!-- wp:paragraph -->
								<p><a href="#" class="no-underline"><?php esc_html_e( 'Services', 'suede-silhouette' ); ?></a></p>
								<!-- /wp:paragraph -->
							</div>
							<!-- /wp:group -->
						</div>
						<!-- /wp:column -->
						<!-- wp:column -->
						<div class="wp-block-column">
							<!-- wp:group {"style":{"spacing":{"blockGap":"0"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","layout":{"type":"default"}} -->
							<div class="wp-block-group has-subtle-color has-text-color has-link-color">
								<!-- wp:paragraph -->
								<p><a href="#" class="no-underline"><?php esc_html_e( 'Gallery', 'suede-silhouette' ); ?></a></p>
								<!-- /wp:paragraph -->
								<!-- wp:paragraph -->
								<p><a href="#" class="no-underline"><?php esc_html_e( 'Journal', 'suede-silhouette' ); ?></a></p>
								<!-- /wp:paragraph -->
								<!-- wp:paragraph -->
								<p><a href="#" class="no-underline"><?php esc_html_e( 'Inquire', 'suede-silhouette' ); ?></a></p>
								<!-- /wp:paragraph -->
							</div>
							<!-- /wp:group -->
						</div>
						<!-- /wp:column -->
					</div>
					<!-- /wp:columns -->
				</div>
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"},"typography":{"lineHeight":"1"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group" style="line-height:1">
			<!-- wp:heading {"className":"is-style-eyebrow","fontSize":"xxx-small"} -->
			<h2 class="wp-block-heading is-style-eyebrow has-xxx-small-font-size"><?php esc_html_e( 'Connect', 'suede-silhouette' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:social-links {"iconColor":"base","iconColorValue":"#ffffff","openInNewTab":true,"size":"has-small-icon-size","className":"is-style-outline"} -->
			<ul class="wp-block-social-links has-small-icon-size has-icon-color is-style-outline">
				<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /-->
				<!-- wp:social-link {"url":"https://www.linkedin.com/","service":"linkedin"} /-->
				<!-- wp:social-link {"url":"https://www.pinterest.com/","service":"pinterest"} /-->
				<!-- wp:social-link {"url":"https://www.facebook.com/","service":"facebook"} /-->
			</ul>
			<!-- /wp:social-links -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"metadata":{"name":"Wordmark"},"align":"wide","style":{"border":{"bottom":{"color":"var:preset|color|shade","width":"1px"}},"spacing":{"padding":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide" style="border-bottom-color:var(--wp--preset--color--shade);border-bottom-width:1px;padding-bottom:var(--wp--preset--spacing--40)">
		<!-- wp:paragraph {"fitText":true,"style":{"typography":{"lineHeight":"1","textAlign":"center","textTransform":"uppercase"}},"textColor":"shade","fontFamily":"cormorant-garamond"} -->
		<p class="has-text-align-center has-fit-text has-shade-color has-text-color has-cormorant-garamond-font-family" style="line-height:1;text-transform:uppercase"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"metadata":{"name":"Credits"},"align":"wide","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|subtle"},":hover":{"color":{"text":"var:preset|color|base"}}}}},"textColor":"subtle","layout":{"type":"flex","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide has-subtle-color has-text-color has-link-color" style="margin-top:0;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
		<!-- wp:paragraph -->
		<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'suede-silhouette' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph -->
		<p><a href="https://briangardner.com/suede/" target="_blank" rel="noreferrer noopener" class="no-underline"><?php esc_html_e( 'Designed with Suede.', 'suede-silhouette' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
