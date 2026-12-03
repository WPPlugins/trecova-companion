<?php
/**
 * Gestion des cookies et du consentement (RGPD, recommandations CNIL).
 *
 * Premier écran : finalités détaillées (suivi de navigation, mesure d'audience, publicité
 * personnalisée), nombre de partenaires, trois boutons de même poids : « Tout refuser »,
 * « Personnaliser », « Tout accepter ».
 * Second niveau : choix par finalité (cases décochées par défaut), liste complète des
 * partenaires avec lien vers leur politique de confidentialité, durée de vie des cookies
 * (13 mois max.) et durée de conservation du choix (6 mois).
 * Blocage préalable : aucun script de suivi ne s'exécute avant un consentement explicite
 * pour la finalité concernée.
 *
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Module consentement + SEA.
 */
final class Trecova_Companion_Consent {

	/**
	 * Nom du cookie (strictement nécessaire, exempté de consentement).
	 */
	const COOKIE = 'trecova_companion_consent';

	/**
	 * Accroches.
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'wp_body_open', array( __CLASS__, 'banner' ), 5 );
		add_action( 'wp_footer', array( __CLASS__, 'banner_fallback' ), 1 );
	}

	/**
	 * Finalités soumises à consentement.
	 *
	 * @return array<string,array{label:string,description:string}>
	 */
	public static function purposes() {
		$purposes = array(
			'audience' => array(
				'label'       => __( 'Audience measurement', 'trecova-companion' ),
				'description' => __( 'Traffic statistics and tracking of your browsing on the site (pages viewed, journeys, visit duration) to understand how the site is used and improve it.', 'trecova-companion' ),
			),
			'publicite' => array(
				'label'       => __( 'Personalised advertising', 'trecova-companion' ),
				'description' => __( 'Tracking of your browsing to display targeted or personalised ads on other websites and to measure the effectiveness of our advertising campaigns.', 'trecova-companion' ),
			),
		);
		if ( '1' === (string) Trecova_Companion_Settings::get( 'consent_social', '1' ) ) {
			$purposes['social'] = array(
				'label'       => __( 'Social media and external content', 'trecova-companion' ),
				'description' => __( 'Display of videos, maps and share buttons provided by third-party services, which may track your browsing.', 'trecova-companion' ),
			);
		}
		/**
		 * Finalités du bandeau (clé => libellé, description).
		 */
		return apply_filters( 'trecova_companion_consent_purposes', $purposes );
	}

	/**
	 * Registre des partenaires : outils configurés + partenaires déclarés manuellement.
	 *
	 * @return array<int,array{company:string,service:string,purpose:string,policy:string,cookies:string,duration:string}>
	 */
	public static function partners() {
		$months   = (int) Trecova_Companion_Settings::get( 'consent_cookie_months', 13 );
		$duration = sprintf( /* translators: %d: mois */ _n( '%d month maximum', '%d months maximum', $months, 'trecova-companion' ), $months );
		$google   = 'Google Ireland Limited';
		$gpolicy  = 'https://policies.google.com/privacy?hl=fr';
		$list     = array();

		if ( Trecova_Companion_Settings::get( 'ga4_id' ) || Trecova_Companion_Settings::get( 'gtm_id' ) ) {
			$list[] = array( 'company' => $google, 'service' => 'Google Analytics 4', 'purpose' => 'audience', 'policy' => $gpolicy, 'cookies' => '_ga, _ga_*', 'duration' => $duration );
		}
		if ( Trecova_Companion_Settings::get( 'ads_id' ) || Trecova_Companion_Settings::get( 'gtm_id' ) ) {
			$list[] = array( 'company' => $google, 'service' => 'Google Ads', 'purpose' => 'publicite', 'policy' => $gpolicy, 'cookies' => '_gcl_au, IDE, test_cookie', 'duration' => $duration );
		}
		if ( Trecova_Companion_Settings::get( 'meta_pixel_id' ) ) {
			$list[] = array( 'company' => 'Meta Platforms Ireland Limited', 'service' => __( 'Meta Pixel (Facebook, Instagram)', 'trecova-companion' ), 'purpose' => 'publicite', 'policy' => 'https://www.facebook.com/privacy/policy/', 'cookies' => '_fbp, fr', 'duration' => sprintf( /* translators: %d: mois */ __( '%d month maximum', 'trecova-companion' ), min( 3, $months ) ) );
		}

		$purposes = self::purposes();
		if ( isset( $purposes['social'] ) ) {
			$list[] = array( 'company' => $google, 'service' => 'YouTube', 'purpose' => 'social', 'policy' => $gpolicy, 'cookies' => 'VISITOR_INFO1_LIVE, YSC', 'duration' => __( '6 months maximum', 'trecova-companion' ) );
			$list[] = array( 'company' => $google, 'service' => 'Google Maps', 'purpose' => 'social', 'policy' => $gpolicy, 'cookies' => 'NID', 'duration' => __( '6 months maximum', 'trecova-companion' ) );
			$list[] = array( 'company' => 'Vimeo, Inc.', 'service' => 'Vimeo', 'purpose' => 'social', 'policy' => 'https://vimeo.com/privacy', 'cookies' => __( 'none in “do not track” mode, otherwise vuid', 'trecova-companion' ), 'duration' => __( '13 months maximum', 'trecova-companion' ) );
		}

		// Partenaires déclarés dans les réglages : « Nom | finalité | URL | cookies | durée ».
		$aliases = array( 'audience' => 'audience', 'analytics' => 'audience', 'mesure' => 'audience', 'publicite' => 'publicite', 'publicité' => 'publicite', 'advertising' => 'publicite', 'ads' => 'publicite', 'pub' => 'publicite', 'social' => 'social', 'reseaux' => 'social', 'réseaux' => 'social' );
		foreach ( preg_split( '/\r?\n/', (string) Trecova_Companion_Settings::get( 'consent_partners' ) ) as $line ) {
			$cols = array_map( 'trim', explode( '|', $line ) );
			if ( count( $cols ) < 3 || '' === $cols[0] ) {
				continue;
			}
			$purpose = $aliases[ strtolower( $cols[1] ) ] ?? '';
			if ( ! isset( $purposes[ $purpose ] ) ) {
				continue;
			}
			$list[] = array(
				'company'  => $cols[0],
				'service'  => $cols[0],
				'purpose'  => $purpose,
				'policy'   => esc_url_raw( $cols[2] ),
				'cookies'  => $cols[3] ?? '',
				'duration' => $cols[4] ?? $duration,
			);
		}

		/**
		 * Liste des partenaires affichée dans le bandeau et le bloc « Liste des cookies ».
		 */
		return apply_filters( 'trecova_companion_consent_partners', $list );
	}

	/**
	 * Nombre d'entreprises distinctes ayant accès aux données.
	 *
	 * @return int
	 */
	public static function partner_count() {
		return count( array_unique( wp_list_pluck( self::partners(), 'company' ) ) );
	}

	/**
	 * Un bandeau est-il nécessaire ? (au moins un traceur soumis à consentement)
	 *
	 * @return bool
	 */
	public static function needed() {
		$trackers = array_filter( self::partners(), function ( $p ) {
			return 'social' !== $p['purpose'];
		} );
		return (bool) apply_filters( 'trecova_companion_consent_needed', (bool) $trackers );
	}

	/**
	 * Version de la configuration : si les finalités ou partenaires changent,
	 * le consentement est redemandé.
	 *
	 * @return string
	 */
	public static function version() {
		return substr( md5( wp_json_encode( array( array_keys( self::purposes() ), wp_list_pluck( self::partners(), 'service' ) ) ) ), 0, 8 );
	}

	/**
	 * Durée de conservation du choix, en jours.
	 *
	 * @return int
	 */
	public static function choice_days() {
		$months = (int) Trecova_Companion_Settings::get( 'consent_choice_months', 6 );
		return (int) apply_filters( 'trecova_companion_consent_days', max( 1, min( 13, $months ) ) * 30 + (int) floor( $months / 2 ) );
	}

	/**
	 * Scripts et styles.
	 */
	public static function assets() {
		if ( ! self::needed() ) {
			return;
		}
		wp_enqueue_style( 'trecova-consent', TRECOVA_COMPANION_URL . 'assets/consent.css', array(), TRECOVA_COMPANION_VERSION );
		wp_enqueue_script( 'trecova-consent', TRECOVA_COMPANION_URL . 'assets/consent.js', array(), TRECOVA_COMPANION_VERSION, array( 'strategy' => 'defer', 'in_footer' => false ) );
		wp_localize_script( 'trecova-consent', 'trecovaConsent', array(
			'gtm'          => Trecova_Companion_Settings::get( 'gtm_id' ),
			'ga4'          => Trecova_Companion_Settings::get( 'ga4_id' ),
			'ads'          => Trecova_Companion_Settings::get( 'ads_id' ),
			'adsLabel'     => Trecova_Companion_Settings::get( 'ads_label' ),
			'metaPixel'    => Trecova_Companion_Settings::get( 'meta_pixel_id' ),
			'purposes'     => array_keys( self::purposes() ),
			'version'      => self::version(),
			'days'         => self::choice_days(),
			'cookieMonths' => (int) Trecova_Companion_Settings::get( 'consent_cookie_months', 13 ),
			'secure'       => is_ssl(),
			'i18n'         => array(
				'saved'   => __( 'Your choices have been saved.', 'trecova-companion' ),
				'refused' => __( 'You have refused optional cookies.', 'trecova-companion' ),
				'all'     => __( 'You have accepted all cookies.', 'trecova-companion' ),
			),
		) );
	}

	/**
	 * Impression unique du bandeau (wp_body_open, sinon en pied de page pour les thèmes
	 * qui n'appellent pas wp_body_open).
	 */
	public static function banner_fallback() {
		if ( ! did_action( 'wp_body_open' ) ) {
			self::banner();
		}
	}

	/**
	 * Durées en clair.
	 *
	 * @return array{cookies:string,choice:string}
	 */
	private static function durations() {
		$c = (int) Trecova_Companion_Settings::get( 'consent_cookie_months', 13 );
		$k = (int) Trecova_Companion_Settings::get( 'consent_choice_months', 6 );
		return array(
			/* translators: %d: mois */
			'cookies' => sprintf( __( 'Audience measurement and advertising cookies have a maximum lifetime of %d months.', 'trecova-companion' ), $c ),
			/* translators: %d: mois */
			'choice'  => sprintf( __( 'Your choice is kept for %d months, after which we will ask you again. You can change it at any time using the “Manage cookies” link at the bottom of every page.', 'trecova-companion' ), $k ),
		);
	}

	/**
	 * Tableau des partenaires (réutilisé par le bloc « Liste des cookies »).
	 *
	 * @param string|null $purpose Filtrer sur une finalité.
	 * @param string      $heading_id Identifiant du titre qui décrit le tableau.
	 * @return string
	 */
	public static function the_partners_table( $purpose = null, $heading_id = '' ) {
		self::render_partners_table( $purpose, $heading_id );
	}

	/**
	 * Tableau des partenaires, sous forme de chaîne (pour les usages internes).
	 *
	 * @param string|null $purpose    Finalité (null = toutes).
	 * @param string      $heading_id Identifiant du titre qui nomme le tableau.
	 * @return string
	 */
	public static function partners_table( $purpose = null, $heading_id = '' ) {
		ob_start();
		self::render_partners_table( $purpose, $heading_id );
		return ob_get_clean();
	}

	/**
	 * Affiche le tableau des partenaires (toutes les valeurs sont échappées au moment de l'affichage).
	 *
	 * @param string|null $purpose    Finalité (null = toutes).
	 * @param string      $heading_id Identifiant du titre qui nomme le tableau.
	 */
	private static function render_partners_table( $purpose = null, $heading_id = '' ) {
		$rows = array_filter( self::partners(), function ( $p ) use ( $purpose ) {
			return null === $purpose || $p['purpose'] === $purpose;
		} );
		if ( ! $rows ) {
			echo '<p class="trecova-consent__empty">' . esc_html__( 'No partner for this purpose.', 'trecova-companion' ) . '</p>';
			return;
		}
		$purposes = self::purposes();
		?>
		<div class="trecova-consent__table-wrap" tabindex="0" role="region"<?php if ( $heading_id ) : ?> aria-labelledby="<?php echo esc_attr( $heading_id ); ?>"<?php else : ?> aria-label="<?php esc_attr_e( 'Partners', 'trecova-companion' ); ?>"<?php endif; ?>>
			<table class="trecova-consent__table">
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e( 'Partner', 'trecova-companion' ); ?></th>
						<?php if ( null === $purpose ) : ?><th scope="col"><?php esc_html_e( 'Purpose', 'trecova-companion' ); ?></th><?php endif; ?>
						<th scope="col"><?php esc_html_e( 'Cookies', 'trecova-companion' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Lifetime', 'trecova-companion' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Privacy policy', 'trecova-companion' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $rows as $p ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $p['service'] ); ?><?php if ( $p['service'] !== $p['company'] ) : ?><span class="trecova-consent__company"><?php echo esc_html( $p['company'] ); ?></span><?php endif; ?></th>
							<?php if ( null === $purpose ) : ?><td data-label="<?php esc_attr_e( 'Purpose', 'trecova-companion' ); ?>"><?php echo esc_html( $purposes[ $p['purpose'] ]['label'] ?? $p['purpose'] ); ?></td><?php endif; ?>
							<td data-label="<?php esc_attr_e( 'Cookies', 'trecova-companion' ); ?>"><?php echo esc_html( $p['cookies'] ?: '—' ); ?></td>
							<td data-label="<?php esc_attr_e( 'Lifetime', 'trecova-companion' ); ?>"><?php echo esc_html( $p['duration'] ); ?></td>
							<td data-label="<?php esc_attr_e( 'Privacy policy', 'trecova-companion' ); ?>">
								<?php if ( $p['policy'] ) : ?>
									<a href="<?php echo esc_url( $p['policy'] ); ?>" target="_blank" rel="noopener">
										<?php echo esc_html( sprintf( /* translators: %s: partenaire */ __( '%s privacy policy', 'trecova-companion' ), $p['company'] ) ); ?><span class="trecova-sr"> <?php esc_html_e( '(opens in a new window)', 'trecova-companion' ); ?></span>
									</a>
								<?php else : ?>—<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php
	}

	/**
	 * Bandeau (premier écran) + interface de personnalisation (second niveau).
	 */
	public static function banner() {
		static $printed = false;
		if ( $printed || ! self::needed() ) {
			return;
		}
		$printed  = true;
		$purposes = self::purposes();
		$count    = self::partner_count();
		$policy   = Trecova_Companion_Settings::get( 'consent_policy_url' );
		$dur      = self::durations();
		$text     = Trecova_Companion_Settings::get(
			'consent_text',
			sprintf(
				/* translators: %s: nom du site */
				__( 'With your consent, %s and its partners use cookies and trackers to track your browsing, measure the site\'s audience and display targeted or personalised ads. You can accept, refuse or choose purpose by purpose. Refusing has no effect on your access to the site.', 'trecova-companion' ),
				Trecova_Companion_Settings::get( 'org_name', get_bloginfo( 'name' ) )
			)
		);
		?>
		<section id="trecova-consent" class="trecova-consent" aria-labelledby="trecova-consent-title" hidden>
			<div class="trecova-consent__inner">
				<h2 id="trecova-consent-title" class="trecova-consent__title" tabindex="-1"><?php esc_html_e( 'Your cookie choices', 'trecova-companion' ); ?></h2>
				<p class="trecova-consent__text"><?php echo esc_html( $text ); ?></p>
				<ul class="trecova-consent__purposes">
					<?php foreach ( $purposes as $p ) : ?>
						<li><?php echo esc_html( $p['label'] ); ?></li>
					<?php endforeach; ?>
				</ul>
				<p class="trecova-consent__partners">
					<?php
					echo esc_html( sprintf(
						/* translators: %d: nombre de partenaires */
						_n( '%d third-party partner may access your browsing data.', '%d third-party partners may access your browsing data.', $count, 'trecova-companion' ),
						$count
					) );
					?>
					<button type="button" class="trecova-consent__linkbtn" data-trecova-consent-action="customize"><?php esc_html_e( 'See the list', 'trecova-companion' ); ?></button>
					<?php if ( $policy ) : ?>
						· <a href="<?php echo esc_url( $policy ); ?>"><?php esc_html_e( 'Cookie policy', 'trecova-companion' ); ?></a>
					<?php endif; ?>
				</p>
				<div class="trecova-consent__actions">
					<button type="button" class="trecova-consent__btn" data-trecova-consent-action="deny"><?php esc_html_e( 'Reject all', 'trecova-companion' ); ?></button>
					<button type="button" class="trecova-consent__btn" data-trecova-consent-action="customize" aria-haspopup="dialog"><?php esc_html_e( 'Customise', 'trecova-companion' ); ?></button>
					<button type="button" class="trecova-consent__btn" data-trecova-consent-action="accept"><?php esc_html_e( 'Accept all', 'trecova-companion' ); ?></button>
				</div>
			</div>
		</section>

		<div id="trecova-consent-prefs" class="trecova-consent-prefs" role="dialog" aria-modal="true" aria-labelledby="trecova-consent-prefs-title" aria-describedby="trecova-consent-prefs-desc" hidden>
			<div class="trecova-consent-prefs__panel">
				<div class="trecova-consent-prefs__head">
					<h2 id="trecova-consent-prefs-title" class="trecova-consent__title"><?php esc_html_e( 'Customise my choices', 'trecova-companion' ); ?></h2>
					<button type="button" class="trecova-consent-prefs__close" data-trecova-consent-action="close">
						<span aria-hidden="true">×</span><span class="trecova-sr"><?php esc_html_e( 'Close without saving', 'trecova-companion' ); ?></span>
					</button>
				</div>
				<div class="trecova-consent-prefs__body">
					<p id="trecova-consent-prefs-desc"><?php esc_html_e( 'Turn each purpose on or off. Optional purposes are off by default.', 'trecova-companion' ); ?></p>

					<div class="trecova-consent-prefs__purpose">
						<div class="trecova-consent-prefs__row">
							<h3 class="trecova-consent-prefs__label"><?php esc_html_e( 'Strictly necessary cookies', 'trecova-companion' ); ?></h3>
							<span class="trecova-consent-prefs__always"><?php esc_html_e( 'Always active', 'trecova-companion' ); ?></span>
						</div>
						<p class="trecova-consent-prefs__desc"><?php esc_html_e( 'Essential for the site to work and to remember your choices (trecova_companion_consent cookie). They do not require your consent.', 'trecova-companion' ); ?></p>
					</div>

					<?php foreach ( $purposes as $key => $p ) : ?>
						<div class="trecova-consent-prefs__purpose">
							<div class="trecova-consent-prefs__row">
								<h3 class="trecova-consent-prefs__label" id="trecova-purpose-<?php echo esc_attr( $key ); ?>-title"><?php echo esc_html( $p['label'] ); ?></h3>
								<span class="trecova-switch">
									<input type="checkbox" role="switch" id="trecova-purpose-<?php echo esc_attr( $key ); ?>" data-trecova-purpose="<?php echo esc_attr( $key ); ?>" aria-describedby="trecova-purpose-<?php echo esc_attr( $key ); ?>-desc">
									<label for="trecova-purpose-<?php echo esc_attr( $key ); ?>"><span class="trecova-sr"><?php echo esc_html( $p['label'] ); ?></span><span class="trecova-switch__state" aria-hidden="true"></span></label>
								</span>
							</div>
							<p class="trecova-consent-prefs__desc" id="trecova-purpose-<?php echo esc_attr( $key ); ?>-desc"><?php echo esc_html( $p['description'] ); ?></p>
							<details class="trecova-consent-prefs__partners">
								<summary>
									<?php
									$n = count( array_filter( self::partners(), function ( $x ) use ( $key ) {
										return $x['purpose'] === $key;
									} ) );
									/* translators: %d: nombre */
									echo esc_html( sprintf( _n( 'See partner (%d)', 'See partners (%d)', $n, 'trecova-companion' ), $n ) );
									?>
								</summary>
								<?php self::the_partners_table( $key, 'trecova-purpose-' . $key . '-title' ); ?>
							</details>
						</div>
					<?php endforeach; ?>

					<div class="trecova-consent-prefs__durations">
						<h3 class="trecova-consent-prefs__label"><?php esc_html_e( 'Retention periods', 'trecova-companion' ); ?></h3>
						<p><?php echo esc_html( $dur['cookies'] ); ?></p>
						<p><?php echo esc_html( $dur['choice'] ); ?></p>
						<?php if ( $policy ) : ?>
							<p><a href="<?php echo esc_url( $policy ); ?>"><?php esc_html_e( 'Read the full cookie policy', 'trecova-companion' ); ?></a></p>
						<?php endif; ?>
					</div>
				</div>
				<div class="trecova-consent__actions trecova-consent-prefs__foot">
					<button type="button" class="trecova-consent__btn" data-trecova-consent-action="deny"><?php esc_html_e( 'Reject all', 'trecova-companion' ); ?></button>
					<button type="button" class="trecova-consent__btn" data-trecova-consent-action="save"><?php esc_html_e( 'Save my choices', 'trecova-companion' ); ?></button>
					<button type="button" class="trecova-consent__btn" data-trecova-consent-action="accept"><?php esc_html_e( 'Accept all', 'trecova-companion' ); ?></button>
				</div>
			</div>
		</div>
		<p id="trecova-consent-status" class="trecova-sr" role="status" aria-live="polite"></p>
		<?php
	}
}
