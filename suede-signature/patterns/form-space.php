<?php
/**
 * Title: Space for a form
 * Slug: suede-signature/form-space
 * Categories: contact
 */
?>
<!-- wp:group {"metadata":{"name":"Form goes here"},"className":"signature-form-space","style":{"border":{"width":"1px","style":"dashed"},"dimensions":{"minHeight":"360px"},"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"borderColor":"muted","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group signature-form-space has-border-color has-muted-border-color" style="border-style:dashed;border-width:1px;min-height:360px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:paragraph {"className":"is-style-balanced","style":{"typography":{"textAlign":"center"}},"fontSize":"x-small"} -->
	<p class="has-text-align-center is-style-balanced has-x-small-font-size"><?php esc_html_e( 'Replace this block with your contact form.', 'suede-signature' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
