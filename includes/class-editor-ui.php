<?php
/**
 * Confort de l'éditeur : fenêtre « Choisir une composition » plus lisible.
 *
 * Placé dans l'extension et non dans le thème : il s'agit d'une mise en forme de
 * l'interface d'administration (règles WordPress.org : « plugin territory »).
 *
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Mise en forme de l'interface de l'éditeur.
 */
class Trecova_Companion_Editor_UI {

	/**
	 * Branche les actions.
	 */
	public static function init() {
		add_action( 'enqueue_block_editor_assets', array( __CLASS__, 'assets' ) );
	}

	/**
	 * Charge la feuille de style de la fenêtre de choix des compositions.
	 *
	 * Désactivable : add_filter( 'trecova_companion_pattern_chooser_style', '__return_false' );
	 */
	public static function assets() {
		if ( ! apply_filters( 'trecova_companion_pattern_chooser_style', true ) ) {
			return;
		}
		wp_enqueue_style(
			'trecova-companion-editor-ui',
			TRECOVA_COMPANION_URL . 'assets/editor-ui.css',
			array(),
			TRECOVA_COMPANION_VERSION
		);
	}
}
