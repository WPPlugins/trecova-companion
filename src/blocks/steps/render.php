<?php
/**
 * Rendu : Étapes Trecova (liste ordonnée).
 *
 * @var array $attributes
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

$trecova_companion_items = array_filter( (array) ( $attributes['items'] ?? array() ), function ( $i ) {
	return ! empty( $i['title'] );
} );
if ( ! $trecova_companion_items ) {
	return;
}
$trecova_companion_level  = trecova_companion_heading_level( $attributes['headingLevel'] ?? 3 );
$trecova_companion_layout = 'vertical' === ( $attributes['layout'] ?? '' ) ? 'vertical' : 'horizontal';
?>
<ol <?php echo wp_kses_data( get_block_wrapper_attributes( array( 'class' => 'trecova-steps is-' . $trecova_companion_layout ) ) ); ?>>
	<?php foreach ( array_values( $trecova_companion_items ) as $trecova_companion_i => $trecova_companion_item ) : ?>
		<li class="trecova-steps__item">
			<span class="trecova-steps__num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $trecova_companion_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
			<?php printf( '<h%1$d class="trecova-steps__title">%2$s</h%1$d>', (int) $trecova_companion_level, esc_html( $trecova_companion_item['title'] ) ); ?>
			<?php if ( ! empty( $trecova_companion_item['text'] ) ) : ?>
				<p class="trecova-steps__text"><?php echo esc_html( $trecova_companion_item['text'] ); ?></p>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ol>
