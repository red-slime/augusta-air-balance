<?php

add_action( 'after_setup_theme', 'augusta_air_setup' );
add_action( 'wp_enqueue_scripts', 'augusta_air_enqueue_styles' );
add_action( 'wp_enqueue_scripts', 'augusta_air_enqueue_fonts' );
add_action( 'wp_enqueue_scripts', 'augusta_air_enqueue_scripts' );

function augusta_air_setup() {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,500;0,600;0,700;0,800;1,500;1,600;1,700;1,800&display=swap' );
	add_editor_style( 'style.css' );
}

function augusta_air_enqueue_scripts() {
	wp_enqueue_script(
		'augusta-air-header-scroll',
		get_stylesheet_directory_uri() . '/assets/js/header-scroll.js',
		[],
		filemtime( get_stylesheet_directory() . '/assets/js/header-scroll.js' ),
		true
	);
}

function augusta_air_enqueue_styles() {
	wp_enqueue_style(
		'augusta-air-style',
		get_stylesheet_uri(),
		[],
		filemtime( get_stylesheet_directory() . '/style.css' )
	);
}

add_action( 'enqueue_block_editor_assets', 'augusta_air_enqueue_editor_scripts' );
add_filter( 'render_block', 'augusta_air_apply_mix_blend_mode', 10, 2 );
add_filter( 'render_block_core/heading', 'augusta_air_apply_text_shadow', 10, 2 );
add_filter( 'style_loader_tag', 'augusta_air_layer_wp_styles', 10, 4 );
add_action( 'wp_enqueue_scripts', 'augusta_air_layer_global_styles', 999 );

function augusta_air_enqueue_editor_scripts() {
	$deps = [ 'wp-blocks', 'wp-hooks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-compose' ];
	$dir  = get_stylesheet_directory();
	$uri  = get_stylesheet_directory_uri();

	wp_enqueue_script(
		'augusta-air-mix-blend-mode',
		$uri . '/assets/js/editor/mix-blend-mode.js',
		$deps,
		filemtime( $dir . '/assets/js/editor/mix-blend-mode.js' ),
		true
	);

	wp_enqueue_script(
		'augusta-air-text-shadow',
		$uri . '/assets/js/editor/text-shadow.js',
		$deps,
		filemtime( $dir . '/assets/js/editor/text-shadow.js' ),
		true
	);
}

function augusta_air_apply_text_shadow( $block_content, $block ) {
	if ( empty( $block['attrs']['textShadowColor'] ) ) {
		return $block_content;
	}

	$x     = isset( $block['attrs']['textShadowX'] )    ? intval( $block['attrs']['textShadowX'] )    : 2;
	$y     = isset( $block['attrs']['textShadowY'] )    ? intval( $block['attrs']['textShadowY'] )    : 2;
	$blur  = isset( $block['attrs']['textShadowBlur'] ) ? intval( $block['attrs']['textShadowBlur'] ) : 4;
	$color = sanitize_text_field( $block['attrs']['textShadowColor'] );

	if ( preg_match( '/[;<>{}]/', $color ) ) {
		return $block_content;
	}

	$style = sprintf( 'text-shadow:%dpx %dpx %dpx %s;', $x, $y, $blur, $color );

	if ( strpos( $block_content, 'style="' ) !== false ) {
		$block_content = preg_replace( '/style="/', 'style="' . $style, $block_content, 1 );
	} else {
		$block_content = preg_replace( '/^(<\w[^>]*?)(\s*>)/s', '$1 style="' . $style . '"$2', $block_content, 1 );
	}

	return $block_content;
}

function augusta_air_apply_mix_blend_mode( $block_content, $block ) {
	if ( empty( $block['attrs']['mixBlendMode'] ) ) {
		return $block_content;
	}

	$allowed = [
		'normal', 'multiply', 'screen', 'overlay', 'darken', 'lighten',
		'color-dodge', 'color-burn', 'hard-light', 'soft-light',
		'difference', 'exclusion', 'hue', 'saturation', 'color',
		'luminosity', 'plus-darker', 'plus-lighter',
	];

	$value = $block['attrs']['mixBlendMode'];
	if ( ! in_array( $value, $allowed, true ) ) {
		return $block_content;
	}

	$style = 'mix-blend-mode:' . $value . ';';

	if ( preg_match( '/style="/', $block_content ) ) {
		$block_content = preg_replace( '/style="/', 'style="' . $style, $block_content, 1 );
	} else {
		$block_content = preg_replace( '/^(<\w[^>]*?)(\s*>)/s', '$1 style="' . $style . '"$2', $block_content, 1 );
	}

	return $block_content;
}

// Converts WP block library <link> tags to @import layer(wordpress) so they
// sit below the unlayered reset in the cascade.
function augusta_air_layer_wp_styles( $tag, $handle, $href, $media ) {
	static $handles = [ 'wp-block-library', 'wp-block-library-theme' ];
	if ( ! in_array( $handle, $handles, true ) ) {
		return $tag;
	}
	$media_attr = ( $media && 'all' !== $media ) ? " media=\"{$media}\"" : '';
	return "<style{$media_attr}>@import url('{$href}') layer(wordpress);</style>\n";
}

// Wraps theme.json's inline global styles block in @layer wordpress.
// Runs at priority 999 so global styles are already enqueued (priority 10).
function augusta_air_layer_global_styles() {
	$after = wp_styles()->get_data( 'global-styles', 'after' );
	if ( empty( $after ) ) {
		return;
	}
	$css = implode( "\n", (array) $after );
	wp_styles()->add_data( 'global-styles', 'after', [ "@layer wordpress {\n{$css}\n}" ] );
}

add_filter( 'upload_mimes', 'augusta_air_allow_svg' );
add_filter( 'wp_check_filetype_and_ext', 'augusta_air_fix_svg_filetype', 10, 4 );
add_action( 'admin_head', 'augusta_air_svg_media_thumbnails' );

function augusta_air_allow_svg( $mimes ) {
	$mimes['svg']  = 'image/svg+xml';
	$mimes['svgz'] = 'image/svg+xml';
	return $mimes;
}

function augusta_air_fix_svg_filetype( $data, $file, $filename, $mimes ) {
	$ext = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
	if ( 'svg' === $ext || 'svgz' === $ext ) {
		$data['ext']  = $ext;
		$data['type'] = 'image/svg+xml';
	}
	return $data;
}

function augusta_air_svg_media_thumbnails() {
	echo '<style>
		.media-icon img[src$=".svg"],
		img[src$=".svg"].attachment-post-thumbnail {
			width: 100% !important;
			height: auto !important;
		}
	</style>';
}

function augusta_air_enqueue_fonts() {
	wp_enqueue_style(
		'augusta-air-google-fonts',
		'https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,500;0,600;0,700;0,800;1,500;1,600;1,700;1,800&display=swap',
		[],
		null
	);
}
