<?php
/**
 * Composition : page d'atterrissage pour campagne Google Ads.
 * À utiliser avec le modèle « pleine largeur sans titre » et, si besoin,
 * l'option « Masquer cette page des moteurs de recherche ».
 *
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

$trecova_companion_stat = function ( $value, $label ) {
	return '<!-- wp:trecova-blocks/stat ' . serialize_block_attributes( array( 'value' => $value, 'label' => $label, 'tone' => 'light' )) . ' /-->';
};
$trecova_companion_card = function ( $icon, $title, $text ) {
	return '<!-- wp:trecova-blocks/service-card ' . serialize_block_attributes( array( 'icon' => $icon, 'title' => $title, 'text' => $text )) . ' /-->';
};

// Blocs insérés dans le contenu ci-dessous (attributs sérialisés par serialize_block_attributes()).
$trecova_companion_parts = array(
	'%%TRECOVA_PART_1%%' => $trecova_companion_stat( __( '10+', 'trecova-companion' ), __( 'years of experience', 'trecova-companion' ) ) . "\n\n" . $trecova_companion_stat( __( '100%', 'trecova-companion' ), __( 'tailor-made', 'trecova-companion' ) ) . "\n\n" . $trecova_companion_stat( __( '1', 'trecova-companion' ), __( 'single point of contact', 'trecova-companion' ) ),
	'%%TRECOVA_PART_2%%' => $trecova_companion_card( 'search', __( 'A clarified need', 'trecova-companion' ), __( 'Specifications written with you.', 'trecova-companion' ) ),
	'%%TRECOVA_PART_3%%' => $trecova_companion_card( 'code', __( 'A tailor-made tool', 'trecova-companion' ), __( 'Developed, tested and documented.', 'trecova-companion' ) ),
	'%%TRECOVA_PART_4%%' => $trecova_companion_card( 'tools', __( 'Long-term support', 'trecova-companion' ), __( 'Maintenance and training included.', 'trecova-companion' ) ),
);

ob_start();
?>
<!-- wp:group {"tagName":"section","align":"full","className":"trecova-hero","backgroundColor":"ink","textColor":"white","style":{"spacing":{"padding":{"top":"88px","bottom":"96px"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull trecova-hero has-white-color has-ink-background-color has-text-color has-background" style="padding-top:88px;padding-bottom:96px"><!-- wp:paragraph {"className":"is-style-trecova-eyebrow"} -->
<p class="is-style-trecova-eyebrow"><?php esc_html_e( 'Your area', 'trecova-companion' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Your business application, tailor-made.', 'trecova-companion' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large","style":{"color":{"text":"#ffffffd9"}}} -->
<p class="has-text-color has-large-font-size" style="color:#ffffffd9"><?php esc_html_e( 'Repeat the promise of your Google Ads ad here, word for word: it improves the quality score and lowers the cost per click.', 'trecova-companion' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-trecova-arrow"} -->
<div class="wp-block-button is-style-trecova-arrow"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Book a meeting', 'trecova-companion' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"40px"},"blockGap":"36px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group" style="margin-top:40px">%%TRECOVA_PART_1%%</div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'What you get', 'trecova-companion' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column">%%TRECOVA_PART_2%%</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">%%TRECOVA_PART_3%%</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">%%TRECOVA_PART_4%%</div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"contact","align":"full","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section id="contact" class="wp-block-group alignfull has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Let’s talk about your project', 'trecova-companion' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Insert your contact form block here: submitting it counts as a Google Ads conversion (if the visitor has accepted cookies).', 'trecova-companion' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:trecova-blocks/contact-info {"layout":"list"} /--></section>
<!-- /wp:group -->
<?php
return array(
	'title'       => __( 'Page · Ad landing page (Google Ads)', 'trecova-companion' ),
	'description' => __( 'Landing page for a Google Ads campaign: promise, proof, benefits, contact.', 'trecova-companion' ),
	'categories'  => array( 'trecova-blocks' ),
	'postTypes'   => array( 'page' ),
	'blockTypes'  => array( 'core/post-content' ),
	'content'     => strtr( ob_get_clean(), $trecova_companion_parts ),
);
