<?php
/**
 * Rendu : Vidéo ou carte avec consentement Trecova.
 *
 * @var array $attributes
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

$trecova_companion_url      = esc_url_raw( $attributes['url'] ?? '' );
$trecova_companion_provider = $trecova_companion_url ? Trecova_Companion_Embeds::provider( $trecova_companion_url ) : '';
if ( ! $trecova_companion_provider ) {
	return;
}
?>
<figure <?php echo wp_kses_data( get_block_wrapper_attributes( array( 'class' => 'trecova-external' ) ) ); ?>>
	<?php Trecova_Companion_Embeds::the_placeholder( $trecova_companion_url, $attributes['title'] ?? '', $trecova_companion_provider, $attributes['ratio'] ?? '16/9' ); ?>
	<?php if ( ! empty( $attributes['caption'] ) ) : ?>
		<figcaption class="wp-element-caption"><?php trecova_companion_the_inline( $attributes['caption'] ); ?></figcaption>
	<?php endif; ?>
</figure>
