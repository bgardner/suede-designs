<?php
/**
 * Title: Footer
 * Slug: suede-ampersand/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Template Types: footer
 */
?>
<!-- wp:group {"metadata":{"name":"Footer"},"align":"full","style":{"spacing":{"margin":{"top":"var:preset|spacing|100"},"padding":{"top":"var:preset|spacing|100","bottom":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|accent"}}}}},"backgroundColor":"contrast","textColor":"subtle","fontSize":"x-small","layout":{"type":"constrained","contentSize":"960px"}} -->
<div class="wp-block-group alignfull has-subtle-color has-contrast-background-color has-text-color has-background has-link-color has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--100);padding-top:var(--wp--preset--spacing--100);padding-bottom:var(--wp--preset--spacing--40)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic","fontWeight":"500","lineHeight":"1"}},"textColor":"base","fontSize":"xx-large","fontFamily":"cormorant"} -->
		<p class="has-base-color has-text-color has-cormorant-font-family has-xx-large-font-size" style="font-style:italic;font-weight:500;line-height:1"><?php esc_html_e( 'Less, but on purpose.', 'suede-ampersand' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><?php esc_html_e( 'A working rule', 'suede-ampersand' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"metadata":{"name":"Ampersand divider"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|30"}},"textColor":"muted","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group has-muted-color has-text-color" style="margin-top:var(--wp--preset--spacing--80);margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:separator {"className":"is-style-wide","style":{"layout":{"selfStretch":"fill","flexSize":null}}} -->
		<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
		<!-- /wp:separator -->
		<!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic","lineHeight":"1"}},"fontSize":"xxx-large","fontFamily":"cormorant"} -->
		<p class="has-cormorant-font-family has-xxx-large-font-size" style="font-style:italic;line-height:1">&amp;</p>
		<!-- /wp:paragraph -->
		<!-- wp:separator {"className":"is-style-wide","style":{"layout":{"selfStretch":"fill","flexSize":null}}} -->
		<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
		<!-- /wp:separator -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"className":"is-style-eyebrow"} -->
			<h2 class="wp-block-heading is-style-eyebrow"><?php esc_html_e( 'Recent essays', 'suede-ampersand' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
			<div class="wp-block-query">
				<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
					<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
					<div class="wp-block-group">
						<!-- wp:post-title {"level":3,"isLink":true,"style":{"typography":{"fontStyle":"italic","fontWeight":"400","lineHeight":"1.3"}},"textColor":"base","fontSize":"base","fontFamily":"eb-garamond"} /-->
						<!-- wp:post-date {"format":"M j","style":{"typography":{"fontWeight":"500","letterSpacing":"0.05em","textTransform":"uppercase","lineHeight":"1.5"}},"textColor":"subtle","fontSize":"xxx-small","fontFamily":"google-sans"} /-->
					</div>
					<!-- /wp:group -->
				<!-- /wp:post-template -->
			</div>
			<!-- /wp:query -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"},"dimensions":{"width":"12rem"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group" style="width:12rem">
			<!-- wp:heading {"className":"is-style-eyebrow"} -->
			<h2 class="wp-block-heading is-style-eyebrow"><?php esc_html_e( 'Topics', 'suede-ampersand' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:terms-query {"termQuery":{"perPage":10,"taxonomy":"category","order":"asc","orderBy":"name","include":[],"hideEmpty":true,"showNested":false,"inherit":false}} -->
			<div class="wp-block-terms-query">
				<!-- wp:term-template {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
					<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
					<div class="wp-block-group">
						<!-- wp:term-name {"isLink":true,"fontSize":"base"} /-->
						<!-- wp:term-count {"bracketType":"none","textColor":"subtle","fontSize":"xxx-small","fontFamily":"google-sans"} /-->
					</div>
					<!-- /wp:group -->
				<!-- /wp:term-template -->
			</div>
			<!-- /wp:terms-query -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"},"dimensions":{"width":"18rem"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group" style="width:18rem">
			<!-- wp:heading {"className":"is-style-eyebrow"} -->
			<h2 class="wp-block-heading is-style-eyebrow"><?php esc_html_e( 'Colophon', 'suede-ampersand' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Written slowly, mostly before the inbox opens. Set in Cormorant and EB Garamond, with Google Sans for the labels. Built on Suede.', 'suede-ampersand' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"metadata":{"name":"Credits"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|100"}},"elements":{"link":{"color":{"text":"var:preset|color|subtle"},":hover":{"color":{"text":"var:preset|color|base"}}}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group has-link-color" style="margin-top:var(--wp--preset--spacing--100)">
		<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","letterSpacing":"0.05em","textTransform":"uppercase","lineHeight":"1.5"}},"fontSize":"xxx-small","fontFamily":"google-sans"} -->
		<p class="has-google-sans-font-family has-xxx-small-font-size" style="font-weight:500;letter-spacing:0.05em;text-transform:uppercase;line-height:1.5">© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?> · <a href="https://briangardner.com/suede/" class="no-underline"><?php esc_html_e( 'Designed with Suede', 'suede-ampersand' ); ?></a></p>
		<!-- /wp:paragraph -->
		<!-- wp:group {"metadata":{"name":"Social"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","letterSpacing":"0.05em","textTransform":"uppercase","lineHeight":"1.5"}},"fontSize":"xxx-small","fontFamily":"google-sans"} -->
			<p class="has-google-sans-font-family has-xxx-small-font-size" style="font-weight:500;letter-spacing:0.05em;text-transform:uppercase;line-height:1.5"><a href="https://www.linkedin.com/" class="no-underline">LinkedIn</a></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","letterSpacing":"0.05em","textTransform":"uppercase","lineHeight":"1.5"}},"fontSize":"xxx-small","fontFamily":"google-sans"} -->
			<p class="has-google-sans-font-family has-xxx-small-font-size" style="font-weight:500;letter-spacing:0.05em;text-transform:uppercase;line-height:1.5"><a href="https://x.com/" class="no-underline">X</a></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","letterSpacing":"0.05em","textTransform":"uppercase","lineHeight":"1.5"}},"fontSize":"xxx-small","fontFamily":"google-sans"} -->
			<p class="has-google-sans-font-family has-xxx-small-font-size" style="font-weight:500;letter-spacing:0.05em;text-transform:uppercase;line-height:1.5"><a href="https://www.instagram.com/" class="no-underline">Instagram</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
