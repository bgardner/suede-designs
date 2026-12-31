<?php
/**
 * Title: Search results
 * Slug: suede-ampersand/search-results
 * Inserter: no
 */
?>
<!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true}} -->
<div class="wp-block-query">
	<!-- wp:post-template {"className":"ampersand-entries","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:post-terms {"term":"category","style":{"typography":{"fontWeight":"500","letterSpacing":"0.05em","textTransform":"uppercase","lineHeight":"1.5"}},"textColor":"accent","fontSize":"xx-small","fontFamily":"google-sans"} /-->
			<!-- wp:post-title {"isLink":true,"className":"is-style-balanced"} /-->
			<!-- wp:post-excerpt {"moreText":"","excerptLength":32,"textColor":"muted"} /-->
			<!-- wp:post-date {"style":{"typography":{"fontWeight":"500","letterSpacing":"0.05em","textTransform":"uppercase","lineHeight":"1.5"}},"textColor":"muted","fontSize":"xxx-small","fontFamily":"google-sans"} /-->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->
	<!-- wp:query-pagination {"style":{"spacing":{"margin":{"top":"var:preset|spacing|80"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
		<!-- wp:query-pagination-previous <?php echo serialize_block_attributes( [
			'label' => __( 'Newer', 'suede-ampersand' ),
		] ); ?> /-->
		<!-- wp:query-pagination-next <?php echo serialize_block_attributes( [
			'label' => __( 'Older', 'suede-ampersand' ),
		] ); ?> /-->
	<!-- /wp:query-pagination -->
	<!-- wp:query-no-results -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'No essays match that search.', 'suede-ampersand' ); ?></p>
		<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
