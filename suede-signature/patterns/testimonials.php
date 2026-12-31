<?php
/**
 * Title: Testimonials with cover image
 * Slug: suede-signature/testimonials
 * Categories: testimonials
 */
?>
<!-- wp:cover <?php echo serialize_block_attributes( [
	'url'        => esc_url( get_stylesheet_directory_uri() ) . '/assets/images/aspen-mountain-home.webp',
	'alt'        => __( 'Mountain home in Aspen, Colorado', 'suede-signature' ),
	'dimRatio'   => 100,
	'focalPoint' => [
		'x' => 0.5,
		'y' => 0.5,
	],
	'minHeight'  => 640,
	'gradient'   => 'fade-down',
	'sizeSlug'   => 'full',
	'metadata'   => [
		'name' => 'Testimonials',
	],
	'align'      => 'full',
	'style'      => [
		'spacing' => [
			'margin'   => [
				'top' => '0',
			],
			'padding'  => [
				'top'    => 'var:preset|spacing|100',
				'bottom' => 'var:preset|spacing|100',
			],
			'blockGap' => 'var:preset|spacing|80',
		],
	],
	'layout'     => [
		'type' => 'constrained',
	],
] ); ?> -->
<div class="wp-block-cover alignfull" style="margin-top:0;padding-top:var(--wp--preset--spacing--100);padding-bottom:var(--wp--preset--spacing--100);min-height:640px"><img class="wp-block-cover__image-background size-full" alt="<?php esc_attr_e( 'Mountain home in Aspen, Colorado', 'suede-signature' ); ?>" src="<?php echo esc_url( get_stylesheet_directory_uri() ) . '/assets/images/aspen-mountain-home.webp'; ?>" style="object-position:50% 50%" data-object-fit="cover" data-object-position="50% 50%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-down-gradient-background"></span><div class="wp-block-cover__inner-container">
	<!-- wp:paragraph {"className":"is-style-eyebrow","style":{"typography":{"textAlign":"center"}},"textColor":"accent","fontSize":"x-small"} -->
	<p class="has-text-align-center is-style-eyebrow has-accent-color has-text-color has-x-small-font-size"><?php esc_html_e( 'For the Record', 'suede-signature' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"className":"is-style-balanced","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}},"typography":{"textAlign":"center"}},"fontSize":"xxx-large"} -->
	<h2 class="wp-block-heading has-text-align-center is-style-balanced has-xxx-large-font-size" style="margin-top:var(--wp--preset--spacing--20)"><?php esc_html_e( 'Results speak.', 'suede-signature' ); ?><br><?php esc_html_e( 'Reputation endures.', 'suede-signature' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:group {"align":"wide","layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"540px"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"250px"}} -->
		<div class="wp-block-group">
			<!-- wp:group {"className":"is-style-fade-in-up","style":{"border":{"width":"1px"},"color":{"background":"#00000080"},"spacing":{"blockGap":"0","padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|40","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40"}}},"borderColor":"shade","layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-fade-in-up has-border-color has-shade-border-color has-background" style="border-width:1px;background-color:#00000080;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700","lineHeight":"1","textAlign":"center"}},"textColor":"accent","fontSize":"xxx-large","fontFamily":"bodoni-moda"} -->
				<p class="has-text-align-center has-accent-color has-text-color has-bodoni-moda-font-family has-xxx-large-font-size" style="font-style:normal;font-weight:700;line-height:1">“</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"xx-small"} -->
				<p class="has-text-align-center has-subtle-color has-text-color has-link-color has-xx-small-font-size"><?php esc_html_e( 'Sienna understood exactly what we were looking for. Her deep knowledge of Aspen and calm guidance made our home buying experience feel effortless.', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|accent"}}}},"textColor":"accent","fontSize":"x-small"} -->
				<p class="has-text-align-center has-accent-color has-text-color has-link-color has-x-small-font-size">—</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"xx-small"} -->
				<p class="has-text-align-center has-subtle-color has-text-color has-link-color has-xx-small-font-size"><strong><?php esc_html_e( 'Zach & Sarah Marley', 'suede-signature' ); ?></strong><br><?php esc_html_e( 'Snowmass Homeowners', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"className":"is-style-fade-in-up","style":{"border":{"width":"1px"},"color":{"background":"#00000080"},"spacing":{"blockGap":"0","padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|40","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40"}}},"borderColor":"shade","layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-fade-in-up has-border-color has-shade-border-color has-background" style="border-width:1px;background-color:#00000080;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700","lineHeight":"1","textAlign":"center"}},"textColor":"accent","fontSize":"xxx-large","fontFamily":"bodoni-moda"} -->
				<p class="has-text-align-center has-accent-color has-text-color has-bodoni-moda-font-family has-xxx-large-font-size" style="font-style:normal;font-weight:700;line-height:1">“</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"xx-small"} -->
				<p class="has-text-align-center has-subtle-color has-text-color has-link-color has-xx-small-font-size"><?php esc_html_e( 'From our first conversation to closing day, Sienna made our search feel remarkably seamless. Her knowledge and thoughtful guidance were supremely invaluable.', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|accent"}}}},"textColor":"accent","fontSize":"x-small"} -->
				<p class="has-text-align-center has-accent-color has-text-color has-link-color has-x-small-font-size">—</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"xx-small"} -->
				<p class="has-text-align-center has-subtle-color has-text-color has-link-color has-xx-small-font-size"><strong><?php esc_html_e( 'Ben & Autumn Taylor', 'suede-signature' ); ?></strong><br><?php esc_html_e( 'Aspen Highlands Residents', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"250px"}} -->
		<div class="wp-block-group">
			<!-- wp:group {"className":"is-style-fade-in-up","style":{"border":{"width":"1px"},"color":{"background":"#00000080"},"spacing":{"blockGap":"0","padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|40","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40"}}},"borderColor":"shade","layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-fade-in-up has-border-color has-shade-border-color has-background" style="border-width:1px;background-color:#00000080;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700","lineHeight":"1","textAlign":"center"}},"textColor":"accent","fontSize":"xxx-large","fontFamily":"bodoni-moda"} -->
				<p class="has-text-align-center has-accent-color has-text-color has-bodoni-moda-font-family has-xxx-large-font-size" style="font-style:normal;font-weight:700;line-height:1">“</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"xx-small"} -->
				<p class="has-text-align-center has-subtle-color has-text-color has-link-color has-xx-small-font-size"><?php esc_html_e( 'Sienna handled every detail with professionalism and discretion. We felt informed, protected, and confident throughout each step of the home search process.', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|accent"}}}},"textColor":"accent","fontSize":"x-small"} -->
				<p class="has-text-align-center has-accent-color has-text-color has-link-color has-x-small-font-size">—</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"xx-small"} -->
				<p class="has-text-align-center has-subtle-color has-text-color has-link-color has-xx-small-font-size"><strong><?php esc_html_e( 'Antonio & Jennifer Kayne', 'suede-signature' ); ?></strong><br><?php esc_html_e( 'Starwood Homeowners', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"className":"is-style-fade-in-up","style":{"border":{"width":"1px"},"color":{"background":"#00000080"},"spacing":{"blockGap":"0","padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|40","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40"}}},"borderColor":"shade","layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-fade-in-up has-border-color has-shade-border-color has-background" style="border-width:1px;background-color:#00000080;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700","lineHeight":"1","textAlign":"center"}},"textColor":"accent","fontSize":"xxx-large","fontFamily":"bodoni-moda"} -->
				<p class="has-text-align-center has-accent-color has-text-color has-bodoni-moda-font-family has-xxx-large-font-size" style="font-style:normal;font-weight:700;line-height:1">“</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"xx-small"} -->
				<p class="has-text-align-center has-subtle-color has-text-color has-link-color has-xx-small-font-size"><?php esc_html_e( 'We were searching for a second home that felt right for our family, and Sienna understood our priorities. The entire experience exceeded expectations.', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|accent"}}}},"textColor":"accent","fontSize":"x-small"} -->
				<p class="has-text-align-center has-accent-color has-text-color has-link-color has-x-small-font-size">—</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|subtle"}}}},"textColor":"subtle","fontSize":"xx-small"} -->
				<p class="has-text-align-center has-subtle-color has-text-color has-link-color has-xx-small-font-size"><strong><?php esc_html_e( 'Kevin & Caroline Whitaker', 'suede-signature' ); ?></strong><br><?php esc_html_e( 'Red Mountain Residents', 'suede-signature' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
