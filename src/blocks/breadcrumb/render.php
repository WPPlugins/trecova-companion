<?php
/**
 * Rendu : Fil d'Ariane Trecova.
 *
 * @var array $attributes
 * @package Trecova_Companion
 */

defined( 'ABSPATH' ) || exit;

if ( is_front_page() ) {
	return;
}

$trecova_companion_crumbs = array( array( ( $attributes['homeLabel'] ?? '' ) ?: __( 'Home', 'trecova-companion' ), home_url( '/' ) ) );

if ( is_singular() ) {
	$trecova_companion_post = get_queried_object();
	if ( 'post' === $trecova_companion_post->post_type && get_option( 'page_for_posts' ) ) {
		$trecova_companion_blog     = (int) get_option( 'page_for_posts' );
		$trecova_companion_crumbs[] = array( get_the_title( $trecova_companion_blog ), get_permalink( $trecova_companion_blog ) );
	}
	foreach ( array_reverse( get_post_ancestors( $trecova_companion_post ) ) as $trecova_companion_ancestor ) {
		$trecova_companion_crumbs[] = array( get_the_title( $trecova_companion_ancestor ), get_permalink( $trecova_companion_ancestor ) );
	}
	$trecova_companion_crumbs[] = array( get_the_title( $trecova_companion_post ), get_permalink( $trecova_companion_post ) );
} elseif ( is_home() ) {
	$trecova_companion_crumbs[] = array( get_the_title( (int) get_option( 'page_for_posts' ) ) ?: __( 'News', 'trecova-companion' ), '' );
} elseif ( is_search() ) {
	/* translators: %s: recherche */
	$trecova_companion_crumbs[] = array( sprintf( __( 'Search: %s', 'trecova-companion' ), get_search_query() ), '' );
} elseif ( is_404() ) {
	$trecova_companion_crumbs[] = array( __( 'Page not found', 'trecova-companion' ), '' );
} elseif ( is_archive() ) {
	$trecova_companion_crumbs[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
}

$trecova_companion_crumbs = apply_filters( 'trecova_companion_breadcrumb', $trecova_companion_crumbs );
if ( count( $trecova_companion_crumbs ) < 2 ) {
	return;
}

$trecova_companion_list = array();
foreach ( $trecova_companion_crumbs as $trecova_companion_pos => $trecova_companion_c ) {
	$trecova_companion_item = array( '@type' => 'ListItem', 'position' => $trecova_companion_pos + 1, 'name' => wp_strip_all_tags( $trecova_companion_c[0] ) );
	if ( $trecova_companion_c[1] ) {
		$trecova_companion_item['item'] = $trecova_companion_c[1];
	}
	$trecova_companion_list[] = $trecova_companion_item;
}
trecova_companion_schema( array( '@type' => 'BreadcrumbList', 'itemListElement' => $trecova_companion_list ) );

$trecova_companion_last = count( $trecova_companion_crumbs ) - 1;
$trecova_companion_tone = 'dark' === ( $attributes['tone'] ?? '' ) ? 'dark' : 'light';
?>
<nav <?php echo wp_kses_data( get_block_wrapper_attributes( array( 'class' => 'trecova-breadcrumb is-' . $trecova_companion_tone, 'aria-label' => __( 'Breadcrumb', 'trecova-companion' ) ) ) ); ?>>
	<ol>
		<?php foreach ( $trecova_companion_crumbs as $trecova_companion_pos => $trecova_companion_c ) : ?>
			<li>
				<?php if ( $trecova_companion_pos === $trecova_companion_last ) : ?>
					<span aria-current="page"><?php echo esc_html( wp_strip_all_tags( $trecova_companion_c[0] ) ); ?></span>
				<?php elseif ( $trecova_companion_c[1] ) : ?>
					<a href="<?php echo esc_url( $trecova_companion_c[1] ); ?>"><?php echo esc_html( wp_strip_all_tags( $trecova_companion_c[0] ) ); ?></a>
				<?php else : ?>
					<span><?php echo esc_html( wp_strip_all_tags( $trecova_companion_c[0] ) ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
