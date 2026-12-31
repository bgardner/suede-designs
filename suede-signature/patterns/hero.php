<?php
/**
 * Title: Hero with oversized name
 * Slug: suede-signature/hero
 * Categories: banner
 */
?>
<!-- wp:cover <?php echo serialize_block_attributes( [
	'url'             => esc_url( get_stylesheet_directory_uri() ) . '/assets/images/aspen-mountain-home.webp',
	'alt'             => __( 'Mountain home in Aspen, Colorado', 'suede-signature' ),
	'dimRatio'        => 100,
	'focalPoint'      => [
		'x' => 0.5,
		'y' => 0,
	],
	'gradient'        => 'fade-down',
	'contentPosition' => 'top center',
	'sizeSlug'        => 'full',
	'metadata'        => [
		'name' => 'Hero',
	],
	'align'           => 'full',
	'style'           => [
		'spacing' => [
			'margin'   => [
				'top' => '0',
			],
			'padding'  => [
				'top' => 'var:preset|spacing|30',
			],
			'blockGap' => 'var:preset|spacing|40',
		],
	],
	'layout'          => [
		'type' => 'constrained',
	],
] ); ?> -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-top-center" style="margin-top:0;padding-top:var(--wp--preset--spacing--30)"><img class="wp-block-cover__image-background size-full" alt="<?php esc_attr_e( 'Mountain home in Aspen, Colorado', 'suede-signature' ); ?>" src="<?php echo esc_url( get_stylesheet_directory_uri() ) . '/assets/images/aspen-mountain-home.webp'; ?>" style="object-position:50% 0%" data-object-fit="cover" data-object-position="50% 0%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-down-gradient-background"></span><div class="wp-block-cover__inner-container">
	<!-- wp:group {"align":"wide","className":"is-style-fade-in-up","style":{"spacing":{"blockGap":"var:preset|spacing|10","margin":{"top":"0"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide is-style-fade-in-up" style="margin-top:0">
		<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"208px","fontStyle":"normal","fontWeight":"900","letterSpacing":"-0.02em","textTransform":"uppercase"}}} -->
		<h1 class="wp-block-heading" style="font-size:208px;font-style:normal;font-weight:900;letter-spacing:-0.02em;text-transform:uppercase"><?php esc_html_e( 'Sienna', 'suede-signature' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
		<div class="wp-block-group">
			<!-- wp:separator {"backgroundColor":"accent"} -->
			<hr class="wp-block-separator has-text-color has-accent-color has-alpha-channel-opacity has-accent-background-color has-background"/>
			<!-- /wp:separator -->
			<!-- wp:paragraph {"className":"is-style-eyebrow","style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|accent"}}}},"textColor":"accent"} -->
			<p class="has-text-align-center is-style-eyebrow has-accent-color has-text-color has-link-color"><?php esc_html_e( 'Aspen, Colorado', 'suede-signature' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:separator {"backgroundColor":"accent"} -->
			<hr class="wp-block-separator has-text-color has-accent-color has-alpha-channel-opacity has-accent-background-color has-background"/>
			<!-- /wp:separator -->
		</div>
		<!-- /wp:group -->
		<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"208px","fontStyle":"normal","fontWeight":"900","letterSpacing":"-0.02em","textAlign":"right","textTransform":"uppercase"}}} -->
		<h1 class="wp-block-heading has-text-align-right" style="font-size:208px;font-style:normal;font-weight:900;letter-spacing:-0.02em;text-transform:uppercase"><?php esc_html_e( 'Vale', 'suede-signature' ); ?></h1>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"is-style-eyebrow","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","right":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|accent"}}}},"backgroundColor":"contrast","textColor":"subtle","fontSize":"xxx-small"} -->
		<p class="is-style-eyebrow has-subtle-color has-contrast-background-color has-text-color has-background has-link-color has-xxx-small-font-size" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20)"><?php esc_html_e( 'Luxury Real Estate', 'suede-signature' ); ?> · <a href="#aspen-highlands"><?php esc_html_e( 'Aspen Highlands', 'suede-signature' ); ?></a> · <a href="#snowmass-village"><?php esc_html_e( 'Snowmass', 'suede-signature' ); ?></a> · <a href="#red-mountain"><?php esc_html_e( 'Red Mountain', 'suede-signature' ); ?></a></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"style":{":hover":{"color":{"text":"var:preset|color|base"}}}} -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Find your dream home', 'suede-signature' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
