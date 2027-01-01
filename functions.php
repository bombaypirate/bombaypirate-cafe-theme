<?php
/**
 * bombaypirate-cafe-theme: theme setup.
 *
 * @package bombaypirate-cafe-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Editor styles. */
function bombaypirate_cafe_setup() {
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'style.css', 'assets/editor.css' ) );
}
add_action( 'after_setup_theme', 'bombaypirate_cafe_setup' );

/** Front-end stylesheet and script. */
function bombaypirate_cafe_enqueue() {
	$version = wp_get_theme( get_template() )->get( 'Version' );
	wp_enqueue_style( 'bombaypirate-cafe-theme', get_parent_theme_file_uri( 'style.css' ), array(), $version );
	wp_enqueue_script(
		'bombaypirate-cafe-theme',
		get_parent_theme_file_uri( 'assets/js/cafe.js' ),
		array(),
		$version,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_add_inline_script(
		'bombaypirate-cafe-theme',
		'window.bombaypirateCafe = ' . wp_json_encode( array( 'close' => __( 'Close', 'bombaypirate-cafe-theme' ) ) ) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'bombaypirate_cafe_enqueue' );

/** The Cafe art block, block styles and the pattern category. */
function bombaypirate_cafe_init() {
	register_block_type( get_parent_theme_file_path( 'blocks/art' ) );

	$styles = array(
		array( 'core/group', 'folded-sheet', __( 'Folded sheet', 'bombaypirate-cafe-theme' ) ),
		array( 'core/group', 'ledger', __( 'Ledger', 'bombaypirate-cafe-theme' ) ),
		array( 'core/post-template', 'ledger', __( 'Ledger', 'bombaypirate-cafe-theme' ) ),
	);
	foreach ( $styles as $style ) {
		register_block_style(
			$style[0],
			array(
				'name'  => $style[1],
				'label' => $style[2],
			)
		);
	}

	register_block_pattern_category( 'bombaypirate-cafe-theme', array( 'label' => __( 'BombayPirate Cafe', 'bombaypirate-cafe-theme' ) ) );
}
add_action( 'init', 'bombaypirate_cafe_init', 5 );

/**
 * Link to a category by its slug, for use in patterns.
 *
 * @param string $slug Category slug.
 * @return string URL.
 */
function bombaypirate_cafe_category_url( $slug ) {
	$term = get_category_by_slug( $slug );
	$link = $term ? get_category_link( $term ) : '';
	return $link ? $link : home_url( '/category/' . $slug . '/' );
}
