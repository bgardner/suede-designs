<?php
/**
 * Title: Search header
 * Slug: suede-silhouette/search-header
 * Inserter: no
 */
?>
<!-- wp:group {"tagName":"header","metadata":{"name":"Search opening"},"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|100","bottom":"var:preset|spacing|100"}},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained"}} -->
<header class="wp-block-group alignfull has-base-color has-contrast-background-color has-text-color has-background has-link-color" style="margin-top:0;padding-top:var(--wp--preset--spacing--100);padding-bottom:var(--wp--preset--spacing--100)">
	<!-- wp:query-title {"type":"search","style":{"typography":{"textAlign":"center","textTransform":"uppercase"}},"fontSize":"xx-large"} /-->
	<!-- wp:search <?php echo serialize_block_attributes( [
		'label'      => __( 'Search', 'suede-silhouette' ),
		'showLabel'  => false,
		'buttonText' => __( 'Search', 'suede-silhouette' ),
	] ); ?> /-->
</header>
<!-- /wp:group -->
