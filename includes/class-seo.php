<?php
/**
 * Référencement naturel : titre et description par contenu, robots, Open Graph,
 * vérification des outils webmaster, données structurées, sitemap.
 *
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Module SEO.
 */
final class Trecova_Companion_SEO {

	/**
	 * Métadonnées enregistrées sur les contenus.
	 */
	const META = array(
		'_trecova_companion_seo_title'       => 'string',
		'_trecova_companion_seo_description' => 'string',
		'_trecova_companion_seo_noindex'     => 'boolean',
		'_trecova_companion_seo_image'       => 'integer',
	);

	/**
	 * Accroches.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_meta' ) );
		add_action( 'enqueue_block_editor_assets', array( __CLASS__, 'editor_assets' ) );

		// Les données structurées des blocs (FAQ, fil d'Ariane) restent actives dans tous les cas.
		add_action( 'wp_footer', array( __CLASS__, 'print_block_schema' ), 99 );

		// Sitemap natif WordPress (/wp-sitemap.xml) : exclusion des contenus « noindex »,
		// suppression du sitemap des auteurs (données personnelles inutiles).
		add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
			return 'users' === $name ? false : $provider;
		}, 10, 2 );
		add_filter( 'wp_sitemaps_posts_query_args', array( __CLASS__, 'sitemap_exclude_noindex' ) );

		if ( self::external_plugin() ) {
			return; // Yoast, SEOPress, Rank Math… gèrent le reste.
		}

		add_filter( 'pre_get_document_title', array( __CLASS__, 'document_title' ) );
		add_filter( 'document_title_separator', function () {
			return '|';
		} );
		add_filter( 'wp_robots', array( __CLASS__, 'robots' ) );
		add_action( 'wp_head', array( __CLASS__, 'head' ), 2 );
	}

	/**
	 * Extension SEO tierce active ?
	 *
	 * @return string Nom de l'extension, ou chaîne vide.
	 */
	public static function external_plugin() {
		$known = array(
			'WPSEO_VERSION'       => 'Yoast SEO',
			'SEOPRESS_VERSION'    => 'SEOPress',
			'RANK_MATH_VERSION'   => 'Rank Math',
			'AIOSEO_VERSION'      => 'All in One SEO',
			'THE_SEO_FRAMEWORK_VERSION' => 'The SEO Framework',
		);
		foreach ( $known as $const => $name ) {
			if ( defined( $const ) ) {
				return $name;
			}
		}
		return (string) apply_filters( 'trecova_companion_external_seo', '' );
	}

	/**
	 * Métadonnées exposées à l'éditeur via l'API REST.
	 */
	public static function register_meta() {
		$types = apply_filters( 'trecova_companion_seo_post_types', array( 'post', 'page' ) );
		foreach ( $types as $type ) {
			foreach ( self::META as $key => $kind ) {
				register_post_meta( $type, $key, array(
					'type'              => $kind,
					'single'            => true,
					'show_in_rest'      => true,
					'default'           => 'boolean' === $kind ? false : ( 'integer' === $kind ? 0 : '' ),
					'sanitize_callback' => 'string' === $kind ? 'sanitize_text_field' : null,
					'auth_callback'     => function () {
						return current_user_can( 'edit_posts' );
					},
				) );
			}
		}
	}

	/**
	 * Panneau « Référencement Trecova » dans la barre latérale de l'éditeur.
	 */
	public static function editor_assets() {
		if ( self::external_plugin() ) {
			return;
		}
		$asset_file = TRECOVA_COMPANION_DIR . 'build/admin/seo-panel.asset.php';
		if ( ! file_exists( $asset_file ) ) {
			return;
		}
		$asset = include $asset_file;
		wp_enqueue_script( 'trecova-seo-panel', TRECOVA_COMPANION_URL . 'build/admin/seo-panel.js', $asset['dependencies'], $asset['version'], true );
		wp_localize_script( 'trecova-seo-panel', 'trecovaSeo', array(
			'siteName'           => get_bloginfo( 'name' ),
			'defaultDescription' => Trecova_Companion_Settings::get( 'seo_description' ),
		) );
		wp_set_script_translations( 'trecova-seo-panel', 'trecova-companion' );
	}

	/**
	 * Contenu courant (page, article) ou null.
	 *
	 * @return WP_Post|null
	 */
	private static function current_post() {
		if ( is_singular() ) {
			return get_queried_object();
		}
		if ( is_home() && get_option( 'page_for_posts' ) ) {
			return get_post( get_option( 'page_for_posts' ) );
		}
		return null;
	}

	/**
	 * Titre de la balise <title>.
	 *
	 * @param string $title Titre proposé.
	 * @return string
	 */
	public static function document_title( $title ) {
		$post = self::current_post();
		if ( $post ) {
			$custom = get_post_meta( $post->ID, '_trecova_companion_seo_title', true );
			if ( $custom ) {
				return wp_strip_all_tags( $custom );
			}
		}
		return $title;
	}

	/**
	 * Description de la page.
	 *
	 * @return string
	 */
	public static function description() {
		$post = self::current_post();
		$desc = '';
		if ( $post ) {
			$desc = get_post_meta( $post->ID, '_trecova_companion_seo_description', true );
			if ( ! $desc && has_excerpt( $post ) ) {
				$desc = get_the_excerpt( $post );
			}
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$desc = term_description();
		}
		if ( ! $desc ) {
			$desc = Trecova_Companion_Settings::get( 'seo_description', get_bloginfo( 'description' ) );
		}
		$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $desc ) ) );
		return mb_strlen( $desc ) > 160 ? rtrim( mb_substr( $desc, 0, 157 ) ) . '…' : $desc;
	}

	/**
	 * Directives robots.
	 *
	 * @param array $robots Directives.
	 * @return array
	 */
	public static function robots( $robots ) {
		$post = self::current_post();
		if ( ( $post && get_post_meta( $post->ID, '_trecova_companion_seo_noindex', true ) ) || is_search() || is_404() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		} else {
			$robots['max-image-preview'] = 'large';
		}
		return $robots;
	}

	/**
	 * Image de partage.
	 *
	 * @return array{url:string,alt:string}|null
	 */
	private static function share_image() {
		$post = self::current_post();
		$id   = 0;
		if ( $post ) {
			$id = (int) get_post_meta( $post->ID, '_trecova_companion_seo_image', true );
			if ( ! $id ) {
				$id = (int) get_post_thumbnail_id( $post );
			}
		}
		if ( $id ) {
			$src = wp_get_attachment_image_src( $id, 'large' );
			if ( $src ) {
				return array( 'url' => $src[0], 'alt' => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
			}
		}
		$default = Trecova_Companion_Settings::get( 'seo_image' );
		return $default ? array( 'url' => $default, 'alt' => '' ) : null;
	}

	/**
	 * Balises dans <head>.
	 */
	public static function head() {
		$desc  = self::description();
		$title = wp_get_document_title();
		$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
		$image = self::share_image();

		$tags = array();
		if ( $desc ) {
			$tags[] = array( 'name', 'description', $desc );
		}
		if ( Trecova_Companion_Settings::get( 'seo_gsc' ) ) {
			$tags[] = array( 'name', 'google-site-verification', Trecova_Companion_Settings::get( 'seo_gsc' ) );
		}
		if ( Trecova_Companion_Settings::get( 'seo_bing' ) ) {
			$tags[] = array( 'name', 'msvalidate.01', Trecova_Companion_Settings::get( 'seo_bing' ) );
		}
		$tags[] = array( 'property', 'og:locale', str_replace( '-', '_', get_bloginfo( 'language' ) ) );
		$tags[] = array( 'property', 'og:site_name', get_bloginfo( 'name' ) );
		$tags[] = array( 'property', 'og:type', is_singular( 'post' ) ? 'article' : 'website' );
		$tags[] = array( 'property', 'og:title', $title );
		$tags[] = array( 'property', 'og:url', $url );
		if ( $desc ) {
			$tags[] = array( 'property', 'og:description', $desc );
		}
		if ( $image ) {
			$tags[] = array( 'property', 'og:image', $image['url'] );
			if ( $image['alt'] ) {
				$tags[] = array( 'property', 'og:image:alt', $image['alt'] );
			}
		}
		$tags[] = array( 'name', 'twitter:card', $image ? 'summary_large_image' : 'summary' );

		echo "\n<!-- Trecova Companion : SEO -->\n";
		foreach ( $tags as $t ) {
			printf( '<meta %s="%s" content="%s">' . "\n", esc_attr( $t[0] ), esc_attr( $t[1] ), esc_attr( $t[2] ) );
		}
		if ( ! is_singular() && ! is_front_page() ) {
			// WordPress ne produit la balise canonique que sur les contenus.
			printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
		}
		self::print_json( self::page_schema() );
	}

	/**
	 * Données structurées de la page (organisation, site, article).
	 *
	 * @return array
	 */
	private static function page_schema() {
		$graph = array();
		$org   = self::organization();

		if ( is_front_page() ) {
			$graph[] = $org;
			$graph[] = array(
				'@type'     => 'WebSite',
				'@id'       => home_url( '/#website' ),
				'url'       => home_url( '/' ),
				'name'      => get_bloginfo( 'name' ),
				'publisher' => array( '@id' => $org['@id'] ),
				'inLanguage' => get_bloginfo( 'language' ),
			);
		} elseif ( is_singular( 'post' ) ) {
			$post    = get_queried_object();
			$article = array(
				'@type'            => 'BlogPosting',
				'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
				'datePublished'    => get_the_date( DATE_W3C, $post ),
				'dateModified'     => get_the_modified_date( DATE_W3C, $post ),
				'mainEntityOfPage' => get_permalink( $post ),
				'author'           => array( '@id' => $org['@id'] ),
				'publisher'        => array( '@id' => $org['@id'] ),
				'description'      => self::description(),
				'inLanguage'       => get_bloginfo( 'language' ),
			);
			$image = self::share_image();
			if ( $image ) {
				$article['image'] = $image['url'];
			}
			$graph[] = $org;
			$graph[] = $article;
		}

		return apply_filters( 'trecova_companion_schema_graph', $graph );
	}

	/**
	 * Entreprise (ProfessionalService = LocalBusiness) pour le référencement local.
	 *
	 * @return array
	 */
	public static function organization() {
		$org = array(
			'@type' => 'ProfessionalService',
			'@id'   => home_url( '/#organization' ),
			'name'  => Trecova_Companion_Settings::get( 'org_name', get_bloginfo( 'name' ) ),
			'url'   => home_url( '/' ),
		);
		$map = array(
			'org_phone' => 'telephone',
			'org_email' => 'email',
			'org_logo'  => 'logo',
			'org_area'  => 'areaServed',
		);
		foreach ( $map as $key => $prop ) {
			if ( Trecova_Companion_Settings::get( $key ) ) {
				$org[ $prop ] = Trecova_Companion_Settings::get( $key );
			}
		}
		if ( Trecova_Companion_Settings::get( 'org_logo' ) ) {
			$org['image'] = Trecova_Companion_Settings::get( 'org_logo' );
		}
		if ( Trecova_Companion_Settings::get( 'org_city' ) ) {
			$org['address'] = array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => Trecova_Companion_Settings::get( 'org_street' ),
				'postalCode'      => Trecova_Companion_Settings::get( 'org_postcode' ),
				'addressLocality' => Trecova_Companion_Settings::get( 'org_city' ),
				'addressCountry'  => 'FR',
			);
		}
		return $org;
	}

	/**
	 * Données structurées collectées par les blocs.
	 */
	public static function print_block_schema() {
		$items = trecova_companion_schema();
		if ( ! $items ) {
			return;
		}
		// Une seule FAQPage par page : fusion des questions.
		$faq   = array();
		$other = array();
		foreach ( $items as $item ) {
			if ( isset( $item['@type'] ) && 'FAQPage' === $item['@type'] ) {
				$faq = array_merge( $faq, $item['mainEntity'] );
			} else {
				$other[] = $item;
			}
		}
		if ( $faq ) {
			$other[] = array( '@type' => 'FAQPage', 'mainEntity' => $faq );
		}
		self::print_json( $other );
	}

	/**
	 * Impression JSON-LD.
	 *
	 * @param array $graph Nœuds.
	 */
	private static function print_json( $graph ) {
		if ( ! $graph ) {
			return;
		}
		$data = array( '@context' => 'https://schema.org', '@graph' => array_values( $graph ) );
		echo '<script type="application/ld+json">' . wp_json_encode( $data ) . "</script>\n";
	}

	/**
	 * Exclut du sitemap les contenus marqués « noindex ».
	 *
	 * @param array $args Arguments WP_Query.
	 * @return array
	 */
	public static function sitemap_exclude_noindex( $args ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			'relation' => 'OR',
			array( 'key' => '_trecova_companion_seo_noindex', 'compare' => 'NOT EXISTS' ),
			array( 'key' => '_trecova_companion_seo_noindex', 'value' => '1', 'compare' => '!=' ),
		);
		return $args;
	}
}
