<?php
/**
 * Sobriété RGPD et mode « site privé ».
 *
 * Fonctionnalités déplacées du thème vers l'extension (règles WordPress.org :
 * un thème ne doit pas retirer les éléments non présentationnels de WordPress).
 *
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Nettoyage RGPD et mode privé.
 */
class Trecova_Companion_Privacy {

	/**
	 * Branche les filtres.
	 */
	public static function init() {
		/**
		 * Désactive le nettoyage (émojis, préchargement DNS vers s.w.org, version de WordPress) :
		 *   add_filter( 'trecova_companion_privacy_cleanup', '__return_false' );
		 */
		add_action(
			'init',
			function () {
				if ( apply_filters( 'trecova_companion_privacy_cleanup', true ) ) {
					self::cleanup();
				}
			}
		);
		if ( self::is_private() ) {
			self::private_mode();
		}
	}

	/**
	 * Aucune requête externe ajoutée par WordPress côté visiteur.
	 */
	public static function cleanup() {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter( 'emoji_svg_url', '__return_false' );
		remove_action( 'wp_head', 'wp_generator' );
	}

	/**
	 * Mode privé actif ? Constante à définir dans wp-config.php :
	 *   define( 'TRECOVA_COMPANION_PRIVATE', true );
	 *
	 * @return bool
	 */
	public static function is_private() {
		return (bool) apply_filters( 'trecova_companion_private', defined( 'TRECOVA_COMPANION_PRIVATE' ) && TRECOVA_COMPANION_PRIVATE );
	}

	/**
	 * Site réservé aux utilisateurs connectés, non indexé, API REST et flux fermés.
	 */
	private static function private_mode() {
		add_filter( 'wp_robots', 'wp_robots_no_robots' );
		add_action(
			'send_headers',
			function () {
				header( 'X-Robots-Tag: noindex, nofollow', true );
			}
		);
		add_action(
			'template_redirect',
			function () {
				if ( ! is_user_logged_in() ) {
					auth_redirect();
				}
			}
		);
		add_filter(
			'rest_authentication_errors',
			function ( $result ) {
				if ( empty( $result ) && ! is_user_logged_in() ) {
					return new WP_Error( 'trecova_companion_private', __( 'Private site.', 'trecova-companion' ), array( 'status' => 401 ) );
				}
				return $result;
			}
		);
		foreach ( array( 'do_feed', 'do_feed_rss2', 'do_feed_atom', 'do_feed_rdf', 'do_feed_rss' ) as $feed ) {
			add_action(
				$feed,
				function () {
					if ( ! is_user_logged_in() ) {
						wp_die( esc_html__( 'Private site.', 'trecova-companion' ), '', array( 'response' => 403 ) );
					}
				},
				1
			);
		}
	}
}
Trecova_Companion_Privacy::init();
