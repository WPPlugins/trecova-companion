<?php
/**
 * Rendu : Chiffre clé Trecova.
 *
 * @var array $attributes
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

if ( empty( $attributes['value'] ) ) {
	return;
}
$trecova_companion_tone = in_array( $attributes['tone'] ?? 'auto', array( 'light', 'dark' ), true ) ? $attributes['tone'] : 'auto';
?>
<p <?php echo wp_kses_data( get_block_wrapper_attributes( array( 'class' => 'trecova-stat is-' . $trecova_companion_tone ) ) ); ?>>
	<strong class="trecova-stat__value"><?php echo esc_html( wp_strip_all_tags( $attributes['value'] ) ); ?></strong>
	<span class="trecova-stat__label"><?php echo esc_html( wp_strip_all_tags( $attributes['label'] ?? '' ) ); ?></span>
</p>
