<?php
/**
 * Page de réglages « Réglages > Trecova » : organisation, SEO, SEA, consentement.
 *
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Réglages centralisés (une seule option « trecova_companion_settings »).
 */
final class Trecova_Companion_Settings {

	const OPTION = 'trecova_companion_settings';

	/**
	 * Définition des champs : clé => [section, libellé, type, aide].
	 *
	 * @return array
	 */
	public static function fields() {
		return array(
			// Organisation — réutilisée par le bloc Coordonnées et les données structurées.
			'org_name'           => array( 'org', __( 'Company name', 'trecova-companion' ), 'text', '' ),
			'org_legal'          => array( 'org', __( 'Short legal notice', 'trecova-companion' ), 'text', __( 'E.g. Sole trader · Company no. 123 456 789', 'trecova-companion' ) ),
			'org_phone'          => array( 'org', __( 'Phone (international format)', 'trecova-companion' ), 'tel', __( 'E.g. +33123456789', 'trecova-companion' ) ),
			'org_phone_display'  => array( 'org', __( 'Phone (as displayed)', 'trecova-companion' ), 'text', __( 'E.g. +33 (0)1 23 45 67 89', 'trecova-companion' ) ),
			'org_email'          => array( 'org', __( 'Contact email', 'trecova-companion' ), 'email', '' ),
			'org_street'         => array( 'org', __( 'Address (street)', 'trecova-companion' ), 'text', '' ),
			'org_postcode'       => array( 'org', __( 'Postcode', 'trecova-companion' ), 'text', '' ),
			'org_city'           => array( 'org', __( 'City', 'trecova-companion' ), 'text', '' ),
			'org_area'           => array( 'org', __( 'Area served', 'trecova-companion' ), 'text', __( 'E.g. Greater London', 'trecova-companion' ) ),
			'org_logo'           => array( 'org', __( 'Logo URL (square, 512 px min.)', 'trecova-companion' ), 'url', '' ),
			// SEO.
			'seo_description'    => array( 'seo', __( 'Default description', 'trecova-companion' ), 'textarea', __( 'Used when a page has no description of its own (150–160 characters).', 'trecova-companion' ) ),
			'seo_image'          => array( 'seo', __( 'Default share image (URL, 1200×630)', 'trecova-companion' ), 'url', '' ),
			'seo_gsc'            => array( 'seo', __( 'Google Search Console verification code', 'trecova-companion' ), 'text', __( '“content” value of the google-site-verification meta tag.', 'trecova-companion' ) ),
			'seo_bing'           => array( 'seo', __( 'Bing Webmaster Tools verification code', 'trecova-companion' ), 'text', '' ),
			// SEA / mesure.
			'gtm_id'             => array( 'sea', __( 'Google Tag Manager (GTM-XXXXXXX)', 'trecova-companion' ), 'text', '' ),
			'ga4_id'             => array( 'sea', __( 'Google Analytics 4 (G-XXXXXXXXXX)', 'trecova-companion' ), 'text', __( 'Not needed if GA4 is already set up in Tag Manager.', 'trecova-companion' ) ),
			'ads_id'             => array( 'sea', __( 'Google Ads (AW-XXXXXXXXX)', 'trecova-companion' ), 'text', '' ),
			'ads_label'          => array( 'sea', __( 'Google Ads conversion label “Contact request”', 'trecova-companion' ), 'text', __( 'Fired when a form is submitted and when the phone number or email address is clicked.', 'trecova-companion' ) ),
			'meta_pixel_id'      => array( 'sea', __( 'Meta Pixel (Facebook / Instagram)', 'trecova-companion' ), 'text', __( 'Numeric pixel ID. Only loaded if the “Personalised advertising” purpose is accepted.', 'trecova-companion' ) ),
			// Consentement.
			'consent_policy_url' => array( 'consent', __( 'Cookie policy URL', 'trecova-companion' ), 'url', '' ),
			'consent_text'       => array( 'consent', __( 'Banner text (first screen)', 'trecova-companion' ), 'textarea', __( 'Leave empty for the default text, which mentions browsing tracking, audience measurement and personalised advertising.', 'trecova-companion' ) ),
			'consent_social'     => array( 'consent', __( 'Include the “Social media and external content” purpose', 'trecova-companion' ), 'checkbox', __( 'YouTube / Vimeo videos, Google Maps, share buttons. If the visitor accepts, this content is displayed without an extra click.', 'trecova-companion' ) ),
			'consent_partners'   => array( 'consent', __( 'Additional partners', 'trecova-companion' ), 'textarea', __( 'One partner per line: Name | purpose (audience, advertising or social) | privacy policy URL | cookies set | lifetime. E.g. LinkedIn Ireland | advertising | https://www.linkedin.com/legal/privacy-policy | li_sugr, bcookie | 13 months. The tools filled in above are added automatically.', 'trecova-companion' ) ),
			'consent_cookie_months' => array( 'consent', __( 'Maximum lifetime of analytics and advertising cookies (months)', 'trecova-companion' ), 'number', __( 'The French data protection authority (CNIL) recommends 13 months at most. Applied to Google Analytics and Google Ads.', 'trecova-companion' ) ),
			'consent_choice_months' => array( 'consent', __( 'Retention period of the visitor\'s choice (months)', 'trecova-companion' ), 'number', __( 'Usually 6 months: the banner then reappears.', 'trecova-companion' ) ),
		);
	}

	/**
	 * Valeurs par défaut (reprises du site actuel).
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'org_name'          => get_bloginfo( 'name' ),
			'org_legal'         => '',
			'org_phone'         => '',
			'org_phone_display' => '',
			'org_email'         => get_option( 'admin_email' ),
			'org_street'        => '',
			'org_postcode'      => '',
			'org_city'          => '',
			'org_area'          => '',
			'org_logo'          => '',
			'consent_social'    => '1',
			'consent_cookie_months' => '13',
			'consent_choice_months' => '6',
		);
	}

	/**
	 * Lecture d'un réglage.
	 *
	 * @param string $key Clé.
	 * @param mixed  $fallback Valeur si vide.
	 * @return mixed
	 */
	public static function get( $key, $fallback = '' ) {
		$all = wp_parse_args( (array) get_option( self::OPTION, array() ), self::defaults() );
		return ( isset( $all[ $key ] ) && '' !== $all[ $key ] ) ? $all[ $key ] : $fallback;
	}

	/**
	 * Accroches.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( TRECOVA_COMPANION_FILE ), function ( $links ) {
			array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=trecova-companion' ) ) . '">' . esc_html__( 'Settings', 'trecova-companion' ) . '</a>' );
			return $links;
		} );
	}

	/**
	 * Entrée de menu.
	 */
	public static function menu() {
		add_options_page( __( 'Trecova', 'trecova-companion' ), __( 'Trecova', 'trecova-companion' ), 'manage_options', 'trecova-companion', array( __CLASS__, 'page' ) );
	}

	/**
	 * Déclaration Settings API.
	 */
	public static function register() {
		register_setting( 'trecova-companion', self::OPTION, array( 'type' => 'array', 'sanitize_callback' => array( __CLASS__, 'sanitize' ), 'default' => array() ) );

		$sections = array(
			'org'     => array( __( 'Organisation', 'trecova-companion' ), __( 'Contact details displayed by the “Trecova Contact details” block and reused in structured data (local SEO).', 'trecova-companion' ) ),
			'seo'     => array( __( 'Search engine optimisation (SEO)', 'trecova-companion' ), __( 'Title and description are set page by page in the editor (“Trecova SEO” panel).', 'trecova-companion' ) ),
			'sea'     => array( __( 'Advertising and audience measurement', 'trecova-companion' ), __( 'These tools set cookies: they are only loaded after the visitor consents in the cookie banner.', 'trecova-companion' ) ),
			'consent' => array( __( 'Consent (GDPR)', 'trecova-companion' ), __( 'The banner appears as soon as a tool above or an additional partner is declared. No tracking script runs before the visitor consents. The partner list shown in the banner and by the “Cookie list” block is built from these settings.', 'trecova-companion' ) ),
		);
		foreach ( $sections as $id => $s ) {
			add_settings_section( 'trecova_companion_' . $id, $s[0], function () use ( $s ) {
				echo '<p>' . esc_html( $s[1] ) . '</p>';
			}, 'trecova-companion' );
		}

		foreach ( self::fields() as $key => $f ) {
			add_settings_field(
				$key,
				'<label for="trecova-' . esc_attr( $key ) . '">' . esc_html( $f[1] ) . '</label>',
				array( __CLASS__, 'field' ),
				'trecova-companion',
				'trecova_companion_' . $f[0],
				array( 'key' => $key, 'type' => $f[2], 'help' => $f[3] )
			);
		}
	}

	/**
	 * Rendu d'un champ (libellé associé, aide reliée par aria-describedby).
	 *
	 * @param array $args Arguments.
	 */
	/**
	 * Affiche l'attribut aria-describedby quand le champ a une aide.
	 *
	 * @param string $help_id Identifiant du texte d'aide ('' = aucun).
	 */
	private static function describedby( $help_id ) {
		if ( $help_id ) {
			echo ' aria-describedby="' . esc_attr( $help_id ) . '"';
		}
	}

	public static function field( $args ) {
		$key   = $args['key'];
		$id    = 'trecova-' . $key;
		$name  = self::OPTION . '[' . $key . ']';
		$value = self::get( $key );
		$help  = $args['help'] ? $id . '-help' : '';

		if ( 'textarea' === $args['type'] ) {
			?>
			<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="<?php echo esc_attr( 'consent_partners' === $key ? '6' : '3' ); ?>" class="large-text"<?php self::describedby( $help ); ?>><?php echo esc_textarea( $value ); ?></textarea>
			<?php
		} elseif ( 'checkbox' === $args['type'] ) {
			?>
			<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="0"><input type="checkbox" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1"<?php checked( '1', (string) $value ); ?><?php self::describedby( $help ); ?>>
			<?php
		} elseif ( 'number' === $args['type'] ) {
			?>
			<input type="number" min="1" max="13" step="1" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" class="small-text"<?php self::describedby( $help ); ?>>
			<?php
		} else {
			?>
			<input type="<?php echo esc_attr( $args['type'] ); ?>" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" class="regular-text"<?php self::describedby( $help ); ?>>
			<?php
		}
		if ( $args['help'] ) {
			printf( '<p class="description" id="%s-help">%s</p>', esc_attr( $id ), esc_html( $args['help'] ) );
		}
	}

	/**
	 * Nettoyage des valeurs.
	 *
	 * @param array $input Valeurs postées.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$out = array();
		foreach ( self::fields() as $key => $f ) {
			$v = isset( $input[ $key ] ) ? wp_unslash( $input[ $key ] ) : '';
			switch ( $f[2] ) {
				case 'url':
					$out[ $key ] = esc_url_raw( trim( $v ) );
					break;
				case 'email':
					$out[ $key ] = sanitize_email( $v );
					break;
				case 'textarea':
					$out[ $key ] = sanitize_textarea_field( $v );
					break;
				case 'checkbox':
					$out[ $key ] = '1' === (string) $v ? '1' : '0';
					break;
				case 'number':
					$out[ $key ] = (string) max( 1, min( 13, (int) $v ) );
					break;
				case 'tel':
					$out[ $key ] = preg_replace( '/[^0-9+]/', '', $v );
					break;
				default:
					$out[ $key ] = sanitize_text_field( $v );
			}
		}
		// Identifiants Google : format strict, sinon vidés.
		$patterns = array( 'gtm_id' => '/^GTM-[A-Z0-9]+$/', 'ga4_id' => '/^G-[A-Z0-9]+$/', 'ads_id' => '/^AW-[0-9]+$/', 'meta_pixel_id' => '/^[0-9]{6,20}$/' );
		foreach ( $patterns as $key => $re ) {
			$out[ $key ] = strtoupper( $out[ $key ] );
			if ( '' !== $out[ $key ] && ! preg_match( $re, $out[ $key ] ) ) {
				add_settings_error( self::OPTION, $key, sprintf( /* translators: %s: champ */ __( 'Invalid ID ignored: %s', 'trecova-companion' ), self::fields()[ $key ][1] ) );
				$out[ $key ] = '';
			}
		}
		return $out;
	}

	/**
	 * Page de réglages.
	 */
	public static function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo '<div class="wrap"><h1 style="display:flex;align-items:center;gap:12px"><img src="' . esc_url( TRECOVA_COMPANION_URL . 'assets/trecova-symbol.svg' ) . '" alt="" width="32" height="32"> '
			. esc_html__( 'Trecova settings', 'trecova-companion' ) . '</h1>';
		if ( Trecova_Companion_SEO::external_plugin() ) {
			echo '<div class="notice notice-info inline"><p>' . esc_html( sprintf( /* translators: %s: extension */ __( 'The %s plugin is active: the Trecova Companion SEO module steps aside to avoid duplicates (tags, sitemap). Structured data from the FAQ and Breadcrumb blocks stays active.', 'trecova-companion' ), Trecova_Companion_SEO::external_plugin() ) ) . '</p></div>';
		}
		echo '<form method="post" action="options.php">';
		settings_fields( 'trecova-companion' );
		do_settings_sections( 'trecova-companion' );
		submit_button();
		echo '</form></div>';
	}
}
