<?php
/**
 * Title: Archive header
 * Slug: suede-ampersand/archive-header
 * Inserter: no
 */
?>
<!-- wp:group {"tagName":"header","metadata":{"name":"Archive opening"},"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"bottom":"var:preset|spacing|80"}}},"layout":{"type":"default"}} -->
<header class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"accent","fontFamily":"google-sans"} -->
	<p class="is-style-eyebrow has-accent-color has-text-color has-google-sans-font-family"><?php esc_html_e( 'Archive', 'suede-ampersand' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:group {"metadata":{"name":"Title measure"},"layout":{"type":"constrained","contentSize":"440px","justifyContent":"left"}} -->
	<div class="wp-block-group">
		<!-- wp:query-title {"type":"archive","showPrefix":false,"fontSize":"xxx-large"} /-->
	</div>
	<!-- /wp:group -->
	<!-- wp:term-description {"textColor":"muted"} /-->
</header>
<!-- /wp:group -->
