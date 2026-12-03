<?php
/**
 * Fonctions utilitaires partagées par les blocs.
 *
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Jeu d'icônes SVG (trait 2 px, 24×24). Toujours décoratives :
 * aria-hidden + focusable=false (RGAA 1.1 / 1.2).
 *
 * @return array<string,string> slug => contenu SVG interne.
 */
function trecova_companion_icons() {
	$icons = array(
		'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'calendar' => '<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M8 2v4M16 2v4M3 10h18M8 15h3"/>',
		'users'    => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.5 3.4-5.5 6.5-5.5s5.7 2 6.5 5.5"/><circle cx="17.5" cy="9" r="2.5"/><path d="M17 14.5c2.4.2 4 1.8 4.5 4.5"/>',
		'code'     => '<path d="m8 7-5 5 5 5M16 7l5 5-5 5M13.5 4l-3 16"/>',
		'tools'    => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/>',
		'monitor'  => '<rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/>',
		'shield'   => '<path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
		'chart'    => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
		'cloud'    => '<path d="M7 18a5 5 0 1 1 .9-9.9A6 6 0 0 1 19 10a4 4 0 0 1 0 8z"/>',
		'lock'     => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
		'phone'    => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'pin'      => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'check'    => '<path d="m5 12 5 5L20 7"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
	);
	/**
	 * Permet à un thème enfant ou une extension d'ajouter des icônes.
	 *
	 * @param array $icons slug => contenu SVG (chemins dans une viewBox 24×24).
	 */
	return apply_filters( 'trecova_companion_icons', $icons );
}

/**
 * Balises et attributs SVG autorisés pour les icônes (liste d'autorisation pour wp_kses).
 *
 * @return array
 */
function trecova_companion_svg_allowed_html() {
	$shape = array(
		'd'               => true,
		'cx'              => true,
		'cy'              => true,
		'r'               => true,
		'rx'              => true,
		'ry'              => true,
		'x'               => true,
		'y'               => true,
		'x1'              => true,
		'y1'              => true,
		'x2'              => true,
		'y2'              => true,
		'width'           => true,
		'height'          => true,
		'points'          => true,
		'fill'            => true,
		'stroke'          => true,
		'stroke-width'    => true,
		'stroke-linecap'  => true,
		'stroke-linejoin' => true,
		'transform'       => true,
		'opacity'         => true,
	);
	return array(
		'svg'      => array(
			'class'           => true,
			'width'           => true,
			'height'          => true,
			'viewbox'         => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'aria-hidden'     => true,
			'focusable'       => true,
			'xmlns'           => true,
		),
		'g'        => $shape,
		'path'     => $shape,
		'circle'   => $shape,
		'ellipse'  => $shape,
		'rect'     => $shape,
		'line'     => $shape,
		'polyline' => $shape,
		'polygon'  => $shape,
	);
}

/**
 * Balises de mise en forme autorisées dans les textes RichText des blocs.
 *
 * @return array
 */
function trecova_companion_inline_allowed_html() {
	return array(
		'strong' => array(),
		'em'     => array(),
		'br'     => array(),
		'a'      => array( 'href' => true, 'target' => true, 'rel' => true ),
		'span'   => array( 'class' => true, 'lang' => true ),
		'code'   => array(),
		'mark'   => array( 'class' => true ),
	);
}

/**
 * Affiche une icône SVG décorative, nettoyée par liste d'autorisation au moment de l'affichage.
 *
 * @param string $name Slug de l'icône.
 * @param int    $size Taille en pixels.
 */
function trecova_companion_the_icon( $name, $size = 24 ) {
	echo wp_kses( trecova_companion_icon( $name, $size ), trecova_companion_svg_allowed_html() );
}

/**
 * Affiche un texte RichText, nettoyé au moment de l'affichage.
 *
 * @param string $html HTML.
 */
function trecova_companion_the_inline( $html ) {
	echo wp_kses( (string) $html, trecova_companion_inline_allowed_html() );
}

/**
 * Rend une icône SVG décorative.
 *
 * @param string $name  Slug de l'icône.
 * @param int    $size  Taille en pixels.
 * @return string
 */
function trecova_companion_icon( $name, $size = 24 ) {
	$icons = trecova_companion_icons();
	if ( empty( $icons[ $name ] ) ) {
		return '';
	}
	// Les icônes sont filtrables : leur contenu est nettoyé par liste d'autorisation SVG.
	return wp_kses(
		sprintf(
			'<svg class="trecova-svg" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
			(int) $size,
			(string) $icons[ $name ]
		),
		trecova_companion_svg_allowed_html()
	);
}

/**
 * Niveau de titre borné entre 2 et 6 (RGAA 9.1 : hiérarchie cohérente).
 *
 * @param mixed $level Niveau demandé.
 * @param int   $fallback Niveau par défaut.
 * @return int
 */
function trecova_companion_heading_level( $level, $fallback = 3 ) {
	$level = (int) $level;
	return ( $level >= 2 && $level <= 6 ) ? $level : $fallback;
}

/**
 * Nettoie le HTML issu d'un RichText (balises de mise en forme seulement).
 *
 * @param string $html HTML.
 * @return string
 */
function trecova_companion_inline( $html ) {
	return wp_kses( (string) $html, trecova_companion_inline_allowed_html() );
}

/**
 * Données structurées JSON-LD collectées pendant le rendu (FAQ, fil d'Ariane…)
 * puis imprimées en pied de page par Trecova_Companion_SEO.
 *
 * @param array|null $item Élément à ajouter ; null pour lire la pile.
 * @return array
 */
function trecova_companion_schema( $item = null ) {
	static $stack = array();
	if ( null !== $item ) {
		$stack[] = $item;
	}
	return $stack;
}
