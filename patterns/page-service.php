<?php
/**
 * Composition : page de service complète (proposée à la création d'une page).
 *
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

$trecova_companion_card = function ( $icon, $title, $text ) {
	return '<!-- wp:trecova-blocks/service-card ' . serialize_block_attributes( array( 'icon' => $icon, 'title' => $title, 'text' => $text )) . ' /-->';
};
$trecova_companion_steps = serialize_block_attributes(
	array(
		'align' => 'wide',
		'items' => array(
			array( 'title' => __( 'Listen', 'trecova-companion' ), 'text' => __( 'Understand your business and your constraints.', 'trecova-companion' ) ),
			array( 'title' => __( 'Scope', 'trecova-companion' ), 'text' => __( 'Specifications, schedule and budget agreed together.', 'trecova-companion' ) ),
			array( 'title' => __( 'Build', 'trecova-companion' ), 'text' => __( 'Successive deliveries, adjustments along the way.', 'trecova-companion' ) ),
			array( 'title' => __( 'Support', 'trecova-companion' ), 'text' => __( 'Go-live, training and maintenance.', 'trecova-companion' ) ),
		),
	));
$trecova_companion_faq = serialize_block_attributes(
	array(
		'items' => array(
			array( 'question' => __( 'How long does a typical project take?', 'trecova-companion' ), 'answer' => __( 'It depends on its scope: we agree on a schedule with milestones before work begins.', 'trecova-companion' ) ),
			array( 'question' => __( 'Can you work remotely?', 'trecova-companion' ), 'answer' => __( 'Yes. Most of the work can be done remotely; kick-off workshops preferably take place on site.', 'trecova-companion' ) ),
		),
	));
$trecova_companion_cta = serialize_block_attributes(
	array(
		'align'           => 'wide',
		'trackConversion' => true,
		'title'           => __( 'Let’s talk about your project', 'trecova-companion' ),
		'text'            => __( 'A first conversation with no commitment.', 'trecova-companion' ),
		'buttonText'      => __( 'Get in touch', 'trecova-companion' ),
		'buttonUrl'       => '#contact',
		'style'           => array( 'spacing' => array( 'margin' => array( 'top' => 'var:preset|spacing|60' ) ) ),
	));

// Blocs insérés dans le contenu ci-dessous (attributs sérialisés par serialize_block_attributes()).
$trecova_companion_parts = array(
	'%%TRECOVA_PART_1%%' => $trecova_companion_card( 'search', __( 'Benefit 1', 'trecova-companion' ), __( 'A concrete result for the client.', 'trecova-companion' ) ),
	'%%TRECOVA_PART_2%%' => $trecova_companion_card( 'calendar', __( 'Benefit 2', 'trecova-companion' ), __( 'A concrete result for the client.', 'trecova-companion' ) ),
	'%%TRECOVA_PART_3%%' => $trecova_companion_card( 'shield', __( 'Benefit 3', 'trecova-companion' ), __( 'A concrete result for the client.', 'trecova-companion' ) ),
	'%%TRECOVA_PART_4%%' => $trecova_companion_steps,
	'%%TRECOVA_PART_5%%' => $trecova_companion_faq,
	'%%TRECOVA_PART_6%%' => $trecova_companion_cta,
);

ob_start();
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-trecova-eyebrow"} -->
<p class="is-style-trecova-eyebrow"><?php esc_html_e( 'Service', 'trecova-companion' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'What we do for you', 'trecova-companion' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Describe the service here in two or three sentences: the client’s problem, what you bring, the result achieved.', 'trecova-companion' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"20px","top":"20px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column">%%TRECOVA_PART_1%%</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">%%TRECOVA_PART_2%%</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">%%TRECOVA_PART_3%%</div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'How it works', 'trecova-companion' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:trecova-blocks/steps %%TRECOVA_PART_4%% /--></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Frequently asked questions', 'trecova-companion' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:trecova-blocks/faq %%TRECOVA_PART_5%% /-->

<!-- wp:trecova-blocks/cta %%TRECOVA_PART_6%% /--></section>
<!-- /wp:group -->
<?php
return array(
	'title'       => __( 'Page · Service details', 'trecova-companion' ),
	'description' => __( 'Introduction, benefits, steps, FAQ and call to action.', 'trecova-companion' ),
	'categories'  => array( 'trecova-blocks' ),
	'postTypes'   => array( 'page' ),
	'blockTypes'  => array( 'core/post-content' ),
	'content'     => strtr( ob_get_clean(), $trecova_companion_parts ),
);
