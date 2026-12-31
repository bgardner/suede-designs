<?php
/**
 * Title: Search header
 * Slug: suede-ampersand/search-header
 * Inserter: no
 */
?>
<!-- wp:group {"tagName":"header","metadata":{"name":"Search opening"},"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"bottom":"var:preset|spacing|80"}}},"layout":{"type":"default"}} -->
<header class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"accent","fontFamily":"google-sans"} -->
	<p class="is-style-eyebrow has-accent-color has-text-color has-google-sans-font-family"><?php esc_html_e( 'Search', 'suede-ampersand' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:group {"metadata":{"name":"Title measure"},"layout":{"type":"constrained","contentSize":"440px","justifyContent":"left"}} -->
	<div class="wp-block-group">
		<!-- wp:query-title {"type":"search","fontSize":"xxx-large"} /-->
	</div>
	<!-- /wp:group -->
	<!-- wp:search <?php echo serialize_block_attributes( [
		'label'      => __( 'Search', 'suede-ampersand' ),
		'showLabel'  => false,
		'buttonText' => __( 'Search', 'suede-ampersand' ),
	] ); ?> /-->
</header>
<!-- /wp:group -->
