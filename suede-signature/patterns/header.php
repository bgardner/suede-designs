<?php
/**
 * Title: Header
 * Slug: suede-signature/header
 * Categories: header
 * Block Types: core/template-part/header
 * Template Types: header
 */
?>
<!-- wp:group {"metadata":{"name":"Header"},"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-contrast-background-color has-text-color has-background has-link-color" style="margin-top:0;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:site-title {"level":0,"style":{"typography":{"letterSpacing":"0.05em","textTransform":"uppercase"}},"fontSize":"x-small"} /-->
			<!-- wp:separator {"backgroundColor":"accent"} -->
			<hr class="wp-block-separator has-text-color has-accent-color has-alpha-channel-opacity has-accent-background-color has-background"/>
			<!-- /wp:separator -->
		</div>
		<!-- /wp:group -->
		<!-- wp:navigation {"overlay":"navigation-overlay","layout":{"type":"flex"}} -->
			<!-- wp:navigation-link <?php echo serialize_block_attributes( [
				'label' => __( 'About', 'suede-signature' ),
				'url'   => esc_url( home_url( '/#about' ) ),
				'kind'  => 'custom',
			] ); ?> /-->
			<!-- wp:navigation-submenu <?php echo serialize_block_attributes( [
				'label' => __( 'Communities', 'suede-signature' ),
				'url'   => esc_url( home_url( '/#communities' ) ),
				'kind'  => 'custom',
			] ); ?> -->
				<!-- wp:navigation-link <?php echo serialize_block_attributes( [
					'label' => __( 'Aspen Highlands', 'suede-signature' ),
					'url'   => esc_url( home_url( '/#aspen-highlands' ) ),
					'kind'  => 'custom',
				] ); ?> /-->
				<!-- wp:navigation-link <?php echo serialize_block_attributes( [
					'label' => __( 'Snowmass Village', 'suede-signature' ),
					'url'   => esc_url( home_url( '/#snowmass-village' ) ),
					'kind'  => 'custom',
				] ); ?> /-->
				<!-- wp:navigation-link <?php echo serialize_block_attributes( [
					'label' => __( 'Red Mountain', 'suede-signature' ),
					'url'   => esc_url( home_url( '/#red-mountain' ) ),
					'kind'  => 'custom',
				] ); ?> /-->
			<!-- /wp:navigation-submenu -->
			<?php if ( suede_signature_insights_url() ) : ?>
			<!-- wp:navigation-link <?php echo serialize_block_attributes( [
				'label' => __( 'Insights', 'suede-signature' ),
				'url'   => esc_url( suede_signature_insights_url() ),
				'kind'  => 'custom',
			] ); ?> /-->
			<?php endif; ?>
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-outline","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-small","right":"var:preset|spacing|small","bottom":"var:preset|spacing|x-small","left":"var:preset|spacing|small"}}},"fontSize":"xxx-small"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-xxx-small-font-size has-custom-font-size wp-element-button" href="#contact" style="padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--small);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--small)"><?php esc_html_e( 'Work with me', 'suede-signature' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		<!-- /wp:navigation -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
