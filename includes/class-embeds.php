<?php
/**
 * Contenus externes (YouTube, Vimeo, Dailymotion, Google Maps…) chargés
 * uniquement au clic : aucun cookie ni appel tiers avant l'action de l'internaute.
 *
 * S'applique automatiquement aux blocs « Intégrer » de WordPress (YouTube, Vimeo,
 * Dailymotion) et au bloc « Média externe Trecova ».
 *
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Module intégrations différées.
 */
final class Trecova_Companion_Embeds {

	/**
	 * Fournisseurs reconnus : motif d'hôte => [nom, domaine à afficher].
	 */
	const PROVIDERS = array(
		'youtube'     => array( 'YouTube', 'youtube.com' ),
		'vimeo'       => array( 'Vimeo', 'vimeo.com' ),
		'dailymotion' => array( 'Dailymotion', 'dailymotion.com' ),
		'google'      => array( 'Google Maps', 'google.com' ),
		'openstreetmap' => array( 'OpenStreetMap', 'openstreetmap.org' ),
	);

	/**
	 * Accroches.
	 */
	public static function init() {
		add_action( 'init', function () {
			wp_register_script( 'trecova-embed', TRECOVA_COMPANION_URL . 'assets/embed.js', array(), TRECOVA_COMPANION_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
			wp_register_style( 'trecova-embed', TRECOVA_COMPANION_URL . 'assets/embed.css', array(), TRECOVA_COMPANION_VERSION );
		} );
		add_filter( 'embed_oembed_html', array( __CLASS__, 'filter_oembed' ), 20, 2 );
	}

	/**
	 * Fournisseur d'une URL.
	 *
	 * @param string $url URL.
	 * @return string Clé de PROVIDERS ou ''.
	 */
	public static function provider( $url ) {
		$host = (string) wp_parse_url( $url, PHP_URL_HOST );
		if ( preg_match( '/(^|\.)(youtube\.com|youtube-nocookie\.com|youtu\.be)$/', $host ) ) {
			return 'youtube';
		}
		if ( preg_match( '/(^|\.)vimeo\.com$/', $host ) ) {
			return 'vimeo';
		}
		if ( preg_match( '/(^|\.)(dailymotion\.com|dai\.ly)$/', $host ) ) {
			return 'dailymotion';
		}
		if ( preg_match( '/(^|\.)google\.[a-z.]+$/', $host ) && false !== strpos( $url, '/maps' ) ) {
			return 'google';
		}
		if ( preg_match( '/(^|\.)openstreetmap\.org$/', $host ) ) {
			return 'openstreetmap';
		}
		return '';
	}

	/**
	 * Remplace l'iframe d'un bloc Intégrer par un espace réservé.
	 *
	 * @param string $html HTML oEmbed.
	 * @param string $url  URL d'origine.
	 * @return string
	 */
	public static function filter_oembed( $html, $url ) {
		if ( is_admin() || wp_is_json_request() || ! apply_filters( 'trecova_companion_defer_embeds', true, $url ) ) {
			return $html;
		}
		$provider = self::provider( $url );
		if ( ! $provider || ! preg_match( '/<iframe[^>]+src="([^"]+)"/i', $html, $src ) ) {
			return $html;
		}
		$title = preg_match( '/title="([^"]*)"/i', $html, $t ) ? html_entity_decode( $t[1] ) : '';
		$w     = preg_match( '/width="(\d+)"/i', $html, $mw ) ? (int) $mw[1] : 16;
		$h     = preg_match( '/height="(\d+)"/i', $html, $mh ) ? (int) $mh[1] : 9;
		return self::placeholder( html_entity_decode( $src[1] ), $title, $provider, $w . '/' . $h );
	}

	/**
	 * Convertit une URL de page en URL intégrable (sans cookie quand c'est possible).
	 *
	 * @param string $url URL.
	 * @return string
	 */
	public static function embed_url( $url ) {
		if ( preg_match( '~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([\w-]{11})~', $url, $m ) ) {
			return 'https://www.youtube-nocookie.com/embed/' . $m[1];
		}
		if ( preg_match( '~vimeo\.com/(?:video/)?(\d+)~', $url, $m ) ) {
			return 'https://player.vimeo.com/video/' . $m[1] . '?dnt=1';
		}
		if ( preg_match( '~dailymotion\.com/video/([a-z0-9]+)~i', $url, $m ) ) {
			return 'https://www.dailymotion.com/embed/video/' . $m[1];
		}
		return $url;
	}

	/**
	 * Espace réservé accessible.
	 *
	 * @param string $src      URL de l'iframe.
	 * @param string $title    Titre (obligatoire pour l'iframe — RGAA 2.1).
	 * @param string $provider Clé fournisseur.
	 * @param string $ratio    Ratio CSS (ex. « 16/9 »).
	 * @return string
	 */
	public static function placeholder( $src, $title, $provider, $ratio = '16/9' ) {
		ob_start();
		self::the_placeholder( $src, $title, $provider, $ratio );
		return trim( ob_get_clean() );
	}

	/**
	 * Affiche l'espace réservé (toutes les valeurs sont échappées au moment de l'affichage).
	 *
	 * @param string $src      URL de l'iframe.
	 * @param string $title    Titre.
	 * @param string $provider Clé fournisseur.
	 * @param string $ratio    Ratio CSS.
	 */
	public static function the_placeholder( $src, $title, $provider, $ratio = '16/9' ) {
		wp_enqueue_script( 'trecova-embed' );
		wp_enqueue_style( 'trecova-embed' );

		$src   = self::embed_url( $src );
		$name  = self::PROVIDERS[ $provider ][0] ?? __( 'an external service', 'trecova-companion' );
		$title = $title ? $title : sprintf( /* translators: %s: fournisseur */ __( '%s content', 'trecova-companion' ), $name );
		$is_map = in_array( $provider, array( 'google', 'openstreetmap' ), true );
		$label  = $is_map
			? sprintf( /* translators: %s: titre */ __( 'Show the map “%s”', 'trecova-companion' ), $title )
			: sprintf( /* translators: %s: titre */ __( 'Play the video “%s”', 'trecova-companion' ), $title );

		?>
		<div class="trecova-embed" style="aspect-ratio:<?php echo esc_attr( preg_replace( '~[^0-9/ .]~', '', $ratio ) ); ?>" data-trecova-embed-src="<?php echo esc_url( $src ); ?>" data-trecova-embed-title="<?php echo esc_attr( $title ); ?>">
			<div class="trecova-embed__placeholder">
				<?php trecova_companion_the_icon( $is_map ? 'pin' : 'monitor', 32 ); ?>
				<p class="trecova-embed__notice">
					<?php
					echo esc_html( sprintf(
						/* translators: %s: fournisseur */
						__( 'This content is hosted by %s, which may set cookies and collect data about you. It will only load if you click the button.', 'trecova-companion' ),
						$name
					) );
					?>
				</p>
				<button type="button" class="trecova-embed__btn"><?php echo esc_html( $label ); ?></button>
				<?php if ( Trecova_Companion_Consent::needed() && isset( Trecova_Companion_Consent::purposes()['social'] ) ) : ?>
					<a class="trecova-embed__link" href="#manage-cookies"><?php esc_html_e( 'Allow this content across the site', 'trecova-companion' ); ?></a>
				<?php endif; ?>
				<a class="trecova-embed__link" href="<?php echo esc_url( $src ); ?>" target="_blank" rel="noopener">
					<?php echo esc_html( sprintf( /* translators: %s: fournisseur */ __( 'Open on %s', 'trecova-companion' ), $name ) ); ?>
					<span class="trecova-sr"><?php esc_html_e( '(opens in a new window)', 'trecova-companion' ); ?></span>
				</a>
			</div>
		</div>
		<?php
	}
}
