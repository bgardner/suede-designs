<?php
/**
 * Title: Grid of posts
 * Slug: suede-silhouette/posts
 * Inserter: no
 */
?>
<!-- wp:query {"queryId":0,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide"} -->
<div class="wp-block-query alignwide">
	<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3}} -->
		<!-- wp:group {"tagName":"article","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
		<article class="wp-block-group">
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"is-style-zoom"} /-->
			<!-- wp:group {"style":{"spacing":{"blockGap":"15px"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:post-title {"isLink":true,"style":{"typography":{"letterSpacing":"-0.01em"}},"fontSize":"large"} /-->
				<!-- wp:post-excerpt <?php echo serialize_block_attributes( [
					'moreText'      => __( 'Read more →', 'suede-silhouette' ),
					'excerptLength' => 20,
					'style'         => [
						'elements'   => [
							'link' => [
								'color' => [
									'text' => 'var:preset|color|muted',
								],
							],
						],
						'typography' => [
							'lineHeight' => '1.6',
						],
					],
					'textColor'     => 'muted',
					'fontSize'      => 'x-small',
				] ); ?> /-->
			</div>
			<!-- /wp:group -->
		</article>
		<!-- /wp:group -->
	<!-- /wp:post-template -->
	<!-- wp:query-pagination {"style":{"spacing":{"margin":{"top":"var:preset|spacing|80"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
		<!-- wp:query-pagination-previous <?php echo serialize_block_attributes( [
			'label' => __( 'Newer', 'suede-silhouette' ),
		] ); ?> /-->
		<!-- wp:query-pagination-next <?php echo serialize_block_attributes( [
			'label' => __( 'Older', 'suede-silhouette' ),
		] ); ?> /-->
	<!-- /wp:query-pagination -->
	<!-- wp:query-no-results -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'No entries found.', 'suede-silhouette' ); ?></p>
		<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
