<?php
/**
 * Title: 404 page
 * Slug: suede-silhouette/404
 * Inserter: no
 */
?>
<!-- wp:group {"tagName":"header","metadata":{"name":"404 opening"},"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|100","bottom":"var:preset|spacing|100"}},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained"}} -->
<header class="wp-block-group alignfull has-base-color has-contrast-background-color has-text-color has-background has-link-color" style="margin-top:0;padding-top:var(--wp--preset--spacing--100);padding-bottom:var(--wp--preset--spacing--100)">
	<!-- wp:heading {"level":1,"className":"is-style-balanced","style":{"typography":{"textAlign":"center","textTransform":"uppercase"}},"fontSize":"xx-large"} -->
	<h1 class="wp-block-heading has-text-align-center is-style-balanced has-xx-large-font-size" style="text-transform:uppercase"><?php esc_html_e( 'This page isn’t here', 'suede-silhouette' ); ?></h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"className":"is-style-balanced","style":{"typography":{"textAlign":"center"}},"textColor":"subtle","fontSize":"x-small"} -->
	<p class="has-text-align-center is-style-balanced has-subtle-color has-text-color has-x-small-font-size"><?php esc_html_e( 'It may have moved, or it never existed. Try a search, or start again from the menu above.', 'suede-silhouette' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:search <?php echo serialize_block_attributes( [
		'label'      => __( 'Search', 'suede-silhouette' ),
		'showLabel'  => false,
		'buttonText' => __( 'Search', 'suede-silhouette' ),
	] ); ?> /-->
</header>
<!-- /wp:group -->
