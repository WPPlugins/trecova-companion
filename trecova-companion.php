<?php
/**
 * Plugin Name:       Trecova Companion
 * Description:       Custom Gutenberg blocks, SEO, paid search (Google Ads, Analytics, Tag Manager) and cookie consent management. Works with any theme; designed for the Trecova theme.
 * Version:           2.0.4
 * Requires at least: 6.6
 * Requires PHP:      8.1
 * Author:            Hervé CARROTTE Consulting (H2C)
 * Author URI:        https://www.hcconsulting.fr/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       trecova-companion
 *
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

define( 'TRECOVA_COMPANION_VERSION', '2.0.4' );
define( 'TRECOVA_COMPANION_FILE', __FILE__ );
define( 'TRECOVA_COMPANION_DIR', plugin_dir_path( __FILE__ ) );
define( 'TRECOVA_COMPANION_URL', plugin_dir_url( __FILE__ ) );

require_once TRECOVA_COMPANION_DIR . 'includes/helpers.php';
require_once TRECOVA_COMPANION_DIR . 'includes/class-settings.php';
require_once TRECOVA_COMPANION_DIR . 'includes/class-seo.php';
require_once TRECOVA_COMPANION_DIR . 'includes/class-consent.php';
require_once TRECOVA_COMPANION_DIR . 'includes/class-embeds.php';
require_once TRECOVA_COMPANION_DIR . 'includes/patterns.php';
require_once TRECOVA_COMPANION_DIR . 'includes/class-privacy.php';
require_once TRECOVA_COMPANION_DIR . 'includes/class-editor-ui.php';

/**
 * Enregistre automatiquement chaque bloc compilé dans build/blocks/<nom>/block.json.
 * Ajouter un bloc = ajouter un dossier dans src/blocks puis lancer `npm run build`.
 */
add_action( 'init', function () {
	foreach ( glob( TRECOVA_COMPANION_DIR . 'build/blocks/*/block.json' ) as $block_json ) {
		// Les traductions JavaScript sont branchées par WordPress d'après le « textdomain » de block.json
		// (paquets de langue de translate.wordpress.org).
		register_block_type( dirname( $block_json ) );
	}
} );

/**
 * Catégorie « Trecova » dans l'outil d'insertion de blocs.
 */
add_filter( 'block_categories_all', function ( $categories ) {
	array_unshift( $categories, array( 'slug' => 'trecova-blocks', 'title' => __( 'Trecova', 'trecova-companion' ), 'icon' => null ) );
	return $categories;
} );

/**
 * Styles communs à tous les blocs (classe utilitaire d'accessibilité notamment).
 */
add_action( 'init', function () {
	wp_register_style( 'trecova-companion-common', TRECOVA_COMPANION_URL . 'assets/common.css', array(), TRECOVA_COMPANION_VERSION );
} );
add_action( 'enqueue_block_assets', function () {
	wp_enqueue_style( 'trecova-companion-common' );
} );

add_action( 'plugins_loaded', function () {
	Trecova_Companion_Settings::init();
	Trecova_Companion_SEO::init();
	Trecova_Companion_Consent::init();
	Trecova_Companion_Embeds::init();
	Trecova_Companion_Editor_UI::init();
} );
