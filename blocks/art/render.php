<?php
/**
 * Cafe art block: prints a drawing from assets/art with its lettering filled in.
 *
 * @package sunflower-cafe
 *
 * @var array $attributes Block attributes.
 */

// Each drawing: description, default lettering, and whether it does something when clicked.
$sunflower_cafe_arts = array(
	'grinder'  => array( __( 'Coffee grinder: show the categories', 'sunflower-cafe' ), array( 'Grind me' ), true ),
	'menu'     => array( __( 'Menu card: read the blog', 'sunflower-cafe' ), array( 'Menu', 'Ruminations', 'Books and films', 'Cities, WordPress', 'Read the blog' ), false ),
	'mugs'     => array( __( 'Three mugs: show my profile links', 'sunflower-cafe' ), array(), true ),
	'moka'     => array( __( 'Moka pot: open the lid for About and Contact', 'sunflower-cafe' ), array( 'Press', 'Down' ), true ),
	'board'    => array( __( 'Photo board: see the photos', 'sunflower-cafe' ), array( 'Photos' ), false ),
	'boat'     => array( __( 'Paper boat: raise the sunflower', 'sunflower-cafe' ), array( 'Cafe' ), true ),
	'espresso' => array( __( 'A broken espresso machine with a loose spring and a sticky note', 'sunflower-cafe' ), array( 'broken', 'down!' ), false ),
	'pirate'   => array( '', array( 'Arr, we are', 'half way there' ), false ),
);

$sunflower_cafe_art = isset( $sunflower_cafe_arts[ $attributes['art'] ] ) ? $attributes['art'] : 'grinder';
list( $sunflower_cafe_label, $sunflower_cafe_default, $sunflower_cafe_acts ) = $sunflower_cafe_arts[ $sunflower_cafe_art ];

$sunflower_cafe_lines = '' !== trim( $attributes['lettering'] ) ? preg_split( '/\R/', trim( $attributes['lettering'] ) ) : $sunflower_cafe_default;
$sunflower_cafe_label = '' !== $attributes['label'] ? $attributes['label'] : $sunflower_cafe_label;

// The drawings ship with the theme, so they are trusted; the lettering is escaped.
$sunflower_cafe_svg = (string) file_get_contents( get_parent_theme_file_path( 'assets/art/' . $sunflower_cafe_art . '.svg' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
$sunflower_cafe_svg = preg_replace_callback(
	'/\{\{(\d)\}\}/',
	static function ( $m ) use ( $sunflower_cafe_lines ) {
		return esc_html( $sunflower_cafe_lines[ (int) $m[1] - 1 ] ?? '' );
	},
	$sunflower_cafe_svg
);

$sunflower_cafe_wrap = get_block_wrapper_attributes( array( 'class' => 'sfc-art sfc-art--' . $sunflower_cafe_art ) );

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped
if ( 'pirate' === $sunflower_cafe_art ) {
	printf(
		'<div %1$s aria-hidden="true"><div class="sfc-sea__wave"></div><div class="sfc-sea__wave sfc-sea__done"></div><div class="sfc-sea__say">%2$s</div><div class="sfc-sea__boat">%3$s</div></div>',
		$sunflower_cafe_wrap,
		implode( '<br>', array_map( 'esc_html', $sunflower_cafe_lines ) ),
		$sunflower_cafe_svg
	);
} elseif ( $attributes['decorative'] ) {
	printf( '<div %1$s aria-hidden="true">%2$s</div>', $sunflower_cafe_wrap, $sunflower_cafe_svg );
} elseif ( '' !== $attributes['url'] ) {
	printf( '<div %1$s><a class="sfc-art__face" href="%2$s" aria-label="%3$s">%4$s</a></div>', $sunflower_cafe_wrap, esc_url( $attributes['url'] ), esc_attr( $sunflower_cafe_label ), $sunflower_cafe_svg );
} elseif ( $sunflower_cafe_acts ) {
	printf( '<div %1$s><button type="button" class="sfc-art__face" aria-label="%2$s">%3$s</button></div>', $sunflower_cafe_wrap, esc_attr( $sunflower_cafe_label ), $sunflower_cafe_svg );
} else {
	printf( '<div %1$s role="img" aria-label="%2$s">%3$s</div>', $sunflower_cafe_wrap, esc_attr( $sunflower_cafe_label ), $sunflower_cafe_svg );
}
// phpcs:enable
