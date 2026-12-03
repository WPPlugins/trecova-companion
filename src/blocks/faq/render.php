<?php
/**
 * Rendu : FAQ Trecova (<details>/<summary> natifs, accessibles sans JavaScript).
 *
 * @var array $attributes
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

$trecova_companion_items = array_values( array_filter( (array) ( $attributes['items'] ?? array() ), function ( $i ) {
	return ! empty( $i['question'] ) && ! empty( $i['answer'] );
} ) );
if ( ! $trecova_companion_items ) {
	return;
}

if ( ! empty( $attributes['schema'] ) ) {
	trecova_companion_schema( array(
		'@type'      => 'FAQPage',
		'mainEntity' => array_map( function ( $i ) {
			return array(
				'@type'          => 'Question',
				'name'           => wp_strip_all_tags( $i['question'] ),
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $i['answer'] ) ),
			);
		}, $trecova_companion_items ),
	) );
}
?>
<div <?php echo wp_kses_data( get_block_wrapper_attributes( array( 'class' => 'trecova-faq' ) ) ); ?>>
	<?php foreach ( $trecova_companion_items as $trecova_companion_i => $trecova_companion_item ) : ?>
		<details class="trecova-faq__item"<?php if ( 0 === $trecova_companion_i && ! empty( $attributes['openFirst'] ) ) : ?> open<?php endif; ?>>
			<summary class="trecova-faq__q"><?php echo esc_html( $trecova_companion_item['question'] ); ?></summary>
			<div class="trecova-faq__a"><?php echo wp_kses_post( wpautop( esc_html( $trecova_companion_item['answer'] ) ) ); ?></div>
		</details>
	<?php endforeach; ?>
</div>
