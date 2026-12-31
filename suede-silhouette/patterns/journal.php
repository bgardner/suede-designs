<?php
/**
 * Title: Journal entries
 * Slug: suede-silhouette/journal
 * Categories: posts
 */
?>
<!-- wp:group {"metadata":{"name":"Journal"},"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"bottom":"var:preset|spacing|100"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;padding-bottom:var(--wp--preset--spacing--100)">
	<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|surface","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|100","bottom":"var:preset|spacing|60"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--surface);border-top-width:1px;padding-top:var(--wp--preset--spacing--100);padding-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:heading {"className":"is-style-balanced","style":{"typography":{"fontWeight":"300","textTransform":"uppercase"}},"fontSize":"xx-large"} -->
		<h2 class="wp-block-heading is-style-balanced has-xx-large-font-size" style="font-weight:300;text-transform:uppercase"><?php esc_html_e( 'From the Journal', 'suede-silhouette' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-outline","style":{"spacing":{"padding":{"top":"var:preset|spacing|small","right":"var:preset|spacing|medium","bottom":"var:preset|spacing|small","left":"var:preset|spacing|medium"}}}} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#" style="padding-top:var(--wp--preset--spacing--small);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--small);padding-left:var(--wp--preset--spacing--medium)"><?php esc_html_e( 'View all entries', 'suede-silhouette' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
	<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide"} -->
	<div class="wp-block-query alignwide">
		<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3}} -->
			<!-- wp:group {"tagName":"article","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
			<article class="wp-block-group">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"is-style-zoom"} /-->
				<!-- wp:group {"style":{"spacing":{"blockGap":"15px"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group">
					<!-- wp:post-title {"level":3,"isLink":true,"style":{"typography":{"letterSpacing":"-0.01em"}},"fontSize":"large"} /-->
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
		<!-- wp:query-no-results -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'No entries here yet.', 'suede-silhouette' ); ?></p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
