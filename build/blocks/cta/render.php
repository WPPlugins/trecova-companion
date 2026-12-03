<?php
/**
 * Rendu : Appel à l'action Trecova.
 *
 * @var array $attributes
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

$trecova_companion_level   = trecova_companion_heading_level( $attributes['headingLevel'] ?? 2, 2 );
$trecova_companion_variant = in_array( $attributes['variant'] ?? 'dark', array( 'dark', 'accent', 'light' ), true ) ? $attributes['variant'] : 'dark';
?>
<aside <?php echo wp_kses_data( get_block_wrapper_attributes( array( 'class' => 'trecova-cta is-' . $trecova_companion_variant, 'aria-label' => wp_strip_all_tags( ( $attributes['title'] ?? '' ) ?: __( 'Call to action', 'trecova-companion' ) ) ) ) ); ?>>
	<div class="trecova-cta__body">
		<?php if ( ! empty( $attributes['title'] ) ) : ?>
			<?php printf( '<h%1$d class="trecova-cta__title">%2$s</h%1$d>', (int) $trecova_companion_level, esc_html( wp_strip_all_tags( $attributes['title'] ) ) ); ?>
		<?php endif; ?>
		<?php if ( ! empty( $attributes['text'] ) ) : ?>
			<p class="trecova-cta__text"><?php trecova_companion_the_inline( $attributes['text'] ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( ! empty( $attributes['buttonUrl'] ) && ! empty( $attributes['buttonText'] ) ) : ?>
		<a class="trecova-cta__btn" href="<?php echo esc_url( $attributes['buttonUrl'] ); ?>"<?php echo ! empty( $attributes['trackConversion'] ) ? ' data-trecova-conversion="cta"' : ''; ?>>
			<?php echo esc_html( $attributes['buttonText'] ); ?> <span aria-hidden="true">→</span>
		</a>
	<?php endif; ?>
</aside>
