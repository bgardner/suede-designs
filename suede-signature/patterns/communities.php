<?php
/**
 * Title: Communities with image cards
 * Slug: suede-signature/communities
 * Categories: featured
 */
?>
<!-- wp:group {"metadata":{"name":"Communities"},"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|shade","width":"1px"}},"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|100","bottom":"var:preset|spacing|100"},"blockGap":"var:preset|spacing|80"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained"},"anchor":"communities"} -->
<div class="wp-block-group alignfull has-base-color has-contrast-background-color has-text-color has-background has-link-color" id="communities" style="border-bottom-color:var(--wp--preset--color--shade);border-bottom-width:1px;margin-top:0;padding-top:var(--wp--preset--spacing--100);padding-bottom:var(--wp--preset--spacing--100)">
	<!-- wp:paragraph {"className":"is-style-eyebrow","style":{"typography":{"textAlign":"center"}},"textColor":"accent","fontSize":"x-small"} -->
	<p class="has-text-align-center is-style-eyebrow has-accent-color has-text-color has-x-small-font-size"><?php esc_html_e( 'Communities', 'suede-signature' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"align":"wide","className":"is-style-balanced","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}},"typography":{"textAlign":"center"}},"fontSize":"xxx-large"} -->
	<h2 class="wp-block-heading alignwide has-text-align-center is-style-balanced has-xxx-large-font-size" style="margin-top:var(--wp--preset--spacing--20)"><?php esc_html_e( 'Where Aspen, Colorado', 'suede-signature' ); ?><br><?php esc_html_e( 'becomes home.', 'suede-signature' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:cover <?php echo serialize_block_attributes( [
				'url'             => esc_url( get_stylesheet_directory_uri() ) . '/assets/images/aspen-neighborhood-1.webp',
				'alt'             => __( 'Aspen Highlands neighborhood', 'suede-signature' ),
				'dimRatio'        => 0,
				'minHeight'       => 480,
				'contentPosition' => 'bottom left',
				'isDark'          => false,
				'sizeSlug'        => 'full',
				'anchor'          => 'aspen-highlands',
				'className'       => 'is-style-zoom',
				'style'           => [
					'spacing' => [
						'padding'  => [
							'top'    => 'var:preset|spacing|20',
							'right'  => 'var:preset|spacing|20',
							'bottom' => 'var:preset|spacing|20',
							'left'   => 'var:preset|spacing|20',
						],
						'blockGap' => 'var:preset|spacing|10',
					],
				],
				'layout'          => [
					'type' => 'default',
				],
			] ); ?> -->
			<div class="wp-block-cover is-light has-custom-content-position is-position-bottom-left is-style-zoom" id="aspen-highlands" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20);min-height:480px"><img class="wp-block-cover__image-background size-full" alt="<?php esc_attr_e( 'Aspen Highlands neighborhood', 'suede-signature' ); ?>" src="<?php echo esc_url( get_stylesheet_directory_uri() ) . '/assets/images/aspen-neighborhood-1.webp'; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">
				<!-- wp:group {"style":{"color":{"background":"#000000cc"},"spacing":{"blockGap":"5px","padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"layout":{"type":"default"}} -->
				<div class="wp-block-group has-background" style="background-color:#000000cc;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
					<!-- wp:heading {"level":3,"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"textColor":"base","fontSize":"medium"} -->
					<h3 class="wp-block-heading has-text-align-center has-base-color has-text-color has-link-color has-medium-font-size"><a href="#" class="no-underline"><?php esc_html_e( 'Aspen Highlands', 'suede-signature' ); ?></a></h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|accent"}}}},"textColor":"accent","fontSize":"small"} -->
					<p class="has-text-align-center has-accent-color has-text-color has-link-color has-small-font-size">—</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.5","textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"xx-small"} -->
					<p class="has-text-align-center has-subtle-color has-text-color has-link-color has-xx-small-font-size" style="line-height:1.5"><?php esc_html_e( 'Refined mountain living where Aspen Highlands frames every sunrise and evening glow.', 'suede-signature' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div></div>
			<!-- /wp:cover -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:cover <?php echo serialize_block_attributes( [
				'url'             => esc_url( get_stylesheet_directory_uri() ) . '/assets/images/aspen-neighborhood-2.webp',
				'alt'             => __( 'Snowmass neighborhood', 'suede-signature' ),
				'dimRatio'        => 0,
				'minHeight'       => 480,
				'contentPosition' => 'bottom left',
				'isDark'          => false,
				'sizeSlug'        => 'full',
				'anchor'          => 'snowmass-village',
				'className'       => 'is-style-zoom',
				'style'           => [
					'spacing' => [
						'padding'  => [
							'top'    => 'var:preset|spacing|20',
							'right'  => 'var:preset|spacing|20',
							'bottom' => 'var:preset|spacing|20',
							'left'   => 'var:preset|spacing|20',
						],
						'blockGap' => 'var:preset|spacing|10',
					],
				],
				'layout'          => [
					'type' => 'default',
				],
			] ); ?> -->
			<div class="wp-block-cover is-light has-custom-content-position is-position-bottom-left is-style-zoom" id="snowmass-village" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20);min-height:480px"><img class="wp-block-cover__image-background size-full" alt="<?php esc_attr_e( 'Snowmass neighborhood', 'suede-signature' ); ?>" src="<?php echo esc_url( get_stylesheet_directory_uri() ) . '/assets/images/aspen-neighborhood-2.webp'; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">
				<!-- wp:group {"style":{"color":{"background":"#000000cc"},"spacing":{"blockGap":"5px","padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"layout":{"type":"default"}} -->
				<div class="wp-block-group has-background" style="background-color:#000000cc;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
					<!-- wp:heading {"level":3,"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"textColor":"base","fontSize":"medium"} -->
					<h3 class="wp-block-heading has-text-align-center has-base-color has-text-color has-link-color has-medium-font-size"><a href="#" class="no-underline"><?php esc_html_e( 'Snowmass Village', 'suede-signature' ); ?></a></h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|accent"}}}},"textColor":"accent","fontSize":"small"} -->
					<p class="has-text-align-center has-accent-color has-text-color has-link-color has-small-font-size">—</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.5","textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"xx-small"} -->
					<p class="has-text-align-center has-subtle-color has-text-color has-link-color has-xx-small-font-size" style="line-height:1.5"><?php esc_html_e( 'A quieter side of Aspen defined by mountain serenity and beauty in every season.', 'suede-signature' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div></div>
			<!-- /wp:cover -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:cover <?php echo serialize_block_attributes( [
				'url'             => esc_url( get_stylesheet_directory_uri() ) . '/assets/images/aspen-neighborhood-3.webp',
				'alt'             => __( 'Red Mountain neighborhood', 'suede-signature' ),
				'dimRatio'        => 0,
				'minHeight'       => 480,
				'contentPosition' => 'bottom left',
				'isDark'          => false,
				'sizeSlug'        => 'full',
				'anchor'          => 'red-mountain',
				'className'       => 'is-style-zoom',
				'style'           => [
					'spacing' => [
						'padding'  => [
							'top'    => 'var:preset|spacing|20',
							'right'  => 'var:preset|spacing|20',
							'bottom' => 'var:preset|spacing|20',
							'left'   => 'var:preset|spacing|20',
						],
						'blockGap' => 'var:preset|spacing|10',
					],
				],
				'layout'          => [
					'type' => 'default',
				],
			] ); ?> -->
			<div class="wp-block-cover is-light has-custom-content-position is-position-bottom-left is-style-zoom" id="red-mountain" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20);min-height:480px"><img class="wp-block-cover__image-background size-full" alt="<?php esc_attr_e( 'Red Mountain neighborhood', 'suede-signature' ); ?>" src="<?php echo esc_url( get_stylesheet_directory_uri() ) . '/assets/images/aspen-neighborhood-3.webp'; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">
				<!-- wp:group {"style":{"color":{"background":"#000000cc"},"spacing":{"blockGap":"5px","padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"layout":{"type":"default"}} -->
				<div class="wp-block-group has-background" style="background-color:#000000cc;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
					<!-- wp:heading {"level":3,"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"textColor":"base","fontSize":"medium"} -->
					<h3 class="wp-block-heading has-text-align-center has-base-color has-text-color has-link-color has-medium-font-size"><a href="#" class="no-underline"><?php esc_html_e( 'Red Mountain', 'suede-signature' ); ?></a></h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|accent"}}}},"textColor":"accent","fontSize":"small"} -->
					<p class="has-text-align-center has-accent-color has-text-color has-link-color has-small-font-size">—</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.5","textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"xx-small"} -->
					<p class="has-text-align-center has-subtle-color has-text-color has-link-color has-xx-small-font-size" style="line-height:1.5"><?php esc_html_e( 'One of Aspen’s most coveted addresses, where modern architecture exists in tranquility.', 'suede-signature' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div></div>
			<!-- /wp:cover -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
