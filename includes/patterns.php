<?php
/**
 * Compositions fournies par l'extension (elles utilisent les blocs Trecova).
 * Chaque fichier de patterns/ renvoie un tableau de propriétés register_block_pattern().
 *
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	if ( ! WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( 'trecova-blocks' ) ) {
		register_block_pattern_category( 'trecova-blocks', array( 'label' => __( 'Trecova', 'trecova-companion' ) ) );
	}
	foreach ( glob( TRECOVA_COMPANION_DIR . 'patterns/*.php' ) as $file ) {
		$pattern = include $file;
		if ( is_array( $pattern ) && ! empty( $pattern['content'] ) ) {
			register_block_pattern( 'trecova-companion/' . basename( $file, '.php' ), $pattern );
		}
	}
}, 20 );
