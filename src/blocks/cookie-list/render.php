<?php
/**
 * Rendu : Liste des cookies Trecova (même registre que le bandeau : toujours cohérent).
 *
 * @var array $attributes
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

wp_enqueue_style( 'trecova-consent', TRECOVA_COMPANION_URL . 'assets/consent.css', array(), TRECOVA_COMPANION_VERSION );

$trecova_companion_level    = trecova_companion_heading_level( $attributes['headingLevel'] ?? 2, 2 );
$trecova_companion_purposes = Trecova_Companion_Consent::purposes();
$trecova_companion_count    = Trecova_Companion_Consent::partner_count();
$trecova_companion_cookie_m = (int) Trecova_Companion_Settings::get( 'consent_cookie_months', 13 );
$trecova_companion_choice_m = (int) Trecova_Companion_Settings::get( 'consent_choice_months', 6 );
?>
<div <?php echo wp_kses_data( get_block_wrapper_attributes( array( 'class' => 'trecova-cookie-list' ) ) ); ?>>
	<p>
		<?php
		echo esc_html( sprintf(
			/* translators: 1: nombre de partenaires, 2: mois, 3: mois */
			__( 'Third-party partners: %1$d. Maximum lifetime of analytics and advertising cookies: %2$d months. Retention period of your choice: %3$d months.', 'trecova-companion' ),
			$trecova_companion_count,
			$trecova_companion_cookie_m,
			$trecova_companion_choice_m
		) );
		?>
	</p>

	<?php printf( '<h%1$d id="trecova-cl-necessary">%2$s</h%1$d>', (int) $trecova_companion_level, esc_html__( 'Strictly necessary cookies', 'trecova-companion' ) ); ?>
	<p>
		<?php
		echo esc_html( sprintf(
			/* translators: %d: mois */
			__( 'trecova_companion_consent: stores your choices (%d months). Set by this site without consent because it is essential.', 'trecova-companion' ),
			$trecova_companion_choice_m
		) );
		?>
	</p>

	<?php foreach ( $trecova_companion_purposes as $trecova_companion_key => $trecova_companion_p ) : ?>
		<?php printf( '<h%1$d id="trecova-cl-%3$s">%2$s</h%1$d>', (int) $trecova_companion_level, esc_html( $trecova_companion_p['label'] ), esc_attr( $trecova_companion_key ) ); ?>
		<p><?php echo esc_html( $trecova_companion_p['description'] ); ?></p>
		<?php Trecova_Companion_Consent::the_partners_table( $trecova_companion_key, 'trecova-cl-' . $trecova_companion_key ); ?>
	<?php endforeach; ?>

	<?php if ( ! empty( $attributes['showButton'] ) && Trecova_Companion_Consent::needed() ) : ?>
		<p class="trecova-cookie-list__manage"><a class="wp-element-button" href="#manage-cookies"><?php esc_html_e( 'Change my choices', 'trecova-companion' ); ?></a></p>
	<?php endif; ?>
</div>
