<?php
/**
 * Title: Index header
 * Slug: suede-ampersand/index-header
 * Inserter: no
 */
?>
<!-- wp:group {"tagName":"header","metadata":{"name":"Journal opening"},"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"bottom":"var:preset|spacing|80"}}},"layout":{"type":"default"}} -->
<header class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"accent","fontFamily":"google-sans"} -->
	<p class="is-style-eyebrow has-accent-color has-text-color has-google-sans-font-family"><?php esc_html_e( 'The journal', 'suede-ampersand' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:group {"metadata":{"name":"Title measure"},"layout":{"type":"constrained","contentSize":"440px","justifyContent":"left"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":1,"className":"is-style-balanced","fontSize":"xxx-large"} -->
		<h1 class="wp-block-heading is-style-balanced has-xxx-large-font-size"><?php esc_html_e( 'Essays on work, attention, and a quieter life', 'suede-ampersand' ); ?></h1>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->
</header>
<!-- /wp:group -->
