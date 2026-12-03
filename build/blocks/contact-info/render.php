<?php
/**
 * Rendu : Coordonnées Trecova (données issues de Réglages > Trecova).
 *
 * @var array $attributes
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

$trecova_companion_rows = array();
if ( ! empty( $attributes['showPhone'] ) && Trecova_Companion_Settings::get( 'org_phone' ) ) {
	$trecova_companion_rows[] = array( 'phone', __( 'Phone', 'trecova-companion' ), 'tel:' . Trecova_Companion_Settings::get( 'org_phone' ), Trecova_Companion_Settings::get( 'org_phone_display', Trecova_Companion_Settings::get( 'org_phone' ) ) );
}
if ( ! empty( $attributes['showEmail'] ) && Trecova_Companion_Settings::get( 'org_email' ) ) {
	$trecova_companion_rows[] = array( 'mail', __( 'Email', 'trecova-companion' ), 'mailto:' . Trecova_Companion_Settings::get( 'org_email' ), Trecova_Companion_Settings::get( 'org_email' ) );
}
if ( ! empty( $attributes['showAddress'] ) && Trecova_Companion_Settings::get( 'org_city' ) ) {
	$trecova_companion_rows[] = array( 'pin', __( 'Address', 'trecova-companion' ), '', trim( Trecova_Companion_Settings::get( 'org_street' ) . ', ' . Trecova_Companion_Settings::get( 'org_postcode' ) . ' ' . Trecova_Companion_Settings::get( 'org_city' ), ', ' ) );
}
if ( ! $trecova_companion_rows ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p>' . esc_html__( 'Fill in the contact details in Settings > Trecova.', 'trecova-companion' ) . '</p>';
	}
	return;
}
$trecova_companion_layout = 'list' === ( $attributes['layout'] ?? '' ) ? 'list' : 'cards';
?>
<ul <?php echo wp_kses_data( get_block_wrapper_attributes( array( 'class' => 'trecova-contact is-' . $trecova_companion_layout ) ) ); ?>>
	<?php foreach ( $trecova_companion_rows as $trecova_companion_row ) : ?>
		<li class="trecova-contact__row">
			<span class="trecova-contact__icon"><?php trecova_companion_the_icon( $trecova_companion_row[0], 20 ); ?></span>
			<span class="trecova-contact__body">
				<span class="trecova-contact__label"><?php echo esc_html( $trecova_companion_row[1] ); ?></span>
				<?php if ( $trecova_companion_row[2] ) : ?>
					<a class="trecova-contact__value" href="<?php echo esc_url( $trecova_companion_row[2], array( 'tel', 'mailto' ) ); ?>"><?php echo esc_html( $trecova_companion_row[3] ); ?></a>
				<?php else : ?>
					<span class="trecova-contact__value"><?php echo esc_html( $trecova_companion_row[3] ); ?></span>
				<?php endif; ?>
			</span>
		</li>
	<?php endforeach; ?>
</ul>
