<?php
/**
 * Rendu : Carte service Trecova.
 *
 * @var array $attributes
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

$trecova_companion_level = trecova_companion_heading_level( $attributes['headingLevel'] ?? 3 );
$trecova_companion_title = wp_strip_all_tags( $attributes['title'] ?? '' );
$trecova_companion_wrap  = get_block_wrapper_attributes( array( 'class' => 'trecova-service is-' . ( 'dark' === ( $attributes['variant'] ?? '' ) ? 'dark' : 'light' ) ) );
?>
<article <?php echo wp_kses_data( $trecova_companion_wrap ); ?>>
	<?php if ( ! empty( $attributes['badge'] ) ) : ?>
		<span class="trecova-service__badge"><?php echo esc_html( $attributes['badge'] ); ?></span>
	<?php endif; ?>
	<span class="trecova-service__icon"><?php trecova_companion_the_icon( $attributes['icon'] ?? '' ); ?></span>
	<?php printf( '<h%1$d class="trecova-service__title">%2$s</h%1$d>', (int) $trecova_companion_level, esc_html( $trecova_companion_title ) ); ?>
	<?php if ( ! empty( $attributes['text'] ) ) : ?>
		<p class="trecova-service__text"><?php trecova_companion_the_inline( $attributes['text'] ); ?></p>
	<?php endif; ?>
	<?php if ( ! empty( $attributes['linkUrl'] ) ) : ?>
		<p class="trecova-service__more">
			<a class="trecova-service__link" href="<?php echo esc_url( $attributes['linkUrl'] ); ?>">
				<?php echo esc_html( $attributes['linkText'] ?: __( 'Learn more', 'trecova-companion' ) ); ?><span class="trecova-sr"> <?php echo esc_html( sprintf( /* translators: %s: titre */ __( ': %s', 'trecova-companion' ), $trecova_companion_title ) ); ?></span>
				<span aria-hidden="true">→</span>
			</a>
		</p>
	<?php endif; ?>
</article>
