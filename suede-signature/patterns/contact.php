<?php
/**
 * Title: Contact with details and form
 * Slug: suede-signature/contact
 * Categories: contact
 */
?>
<!-- wp:group {"metadata":{"name":"Contact"},"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|shade","width":"1px"}},"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|100","bottom":"var:preset|spacing|100"}},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained","contentSize":"1360px"},"anchor":"contact"} -->
<div class="wp-block-group alignfull has-base-color has-contrast-background-color has-text-color has-background has-link-color" id="contact" style="border-bottom-color:var(--wp--preset--color--shade);border-bottom-width:1px;margin-top:0;padding-top:var(--wp--preset--spacing--100);padding-bottom:var(--wp--preset--spacing--100)">
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|100"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:group {"className":"is-style-fade-in-up","layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-fade-in-up">
				<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"accent"} -->
				<p class="is-style-eyebrow has-accent-color has-text-color"><?php esc_html_e( 'Let’s Talk', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"className":"is-style-balanced","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}},"fontSize":"xxx-large"} -->
				<h2 class="wp-block-heading is-style-balanced has-xxx-large-font-size" style="margin-top:var(--wp--preset--spacing--20)"><?php esc_html_e( 'Find your dream home.', 'suede-signature' ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"x-small"} -->
				<p class="has-subtle-color has-text-color has-link-color has-x-small-font-size"><?php esc_html_e( 'Whether you’re exploring Aspen for the first time or searching for something exceptional, Sienna provides a private consultation tailored to your goals.', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:group {"layout":{"type":"constrained","justifyContent":"left"}} -->
				<div class="wp-block-group">
					<!-- wp:separator {"backgroundColor":"muted"} -->
					<hr class="wp-block-separator has-text-color has-muted-color has-alpha-channel-opacity has-muted-background-color has-background"/>
					<!-- /wp:separator -->
				</div>
				<!-- /wp:group -->
				<!-- wp:pattern {"slug":"suede-signature/contact-details"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:group {"metadata":{"name":"Form panel"},"style":{"border":{"top":{"color":"var:preset|color|accent","width":"2px"},"right":{"color":"var:preset|color|shade","width":"1px"},"bottom":{"color":"var:preset|color|shade","width":"1px"},"left":{"color":"var:preset|color|shade","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|80","bottom":"var:preset|spacing|60","left":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--accent);border-top-width:2px;border-right-color:var(--wp--preset--color--shade);border-right-width:1px;border-bottom-color:var(--wp--preset--color--shade);border-bottom-width:1px;border-left-color:var(--wp--preset--color--shade);border-left-width:1px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--80)">
				<!-- wp:heading {"fontSize":"x-large"} -->
				<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'How can I help you?', 'suede-signature' ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:pattern {"slug":"suede-signature/form-space"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
