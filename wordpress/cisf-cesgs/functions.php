<?php
/**
 * CISF Academic (CESGS-Inspired) theme functions.
 * 100% portable across Hostinger, Clouden, and standard WordPress PHP/MySQL hosts.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CISF_THEME_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/customizer.php';

/**
 * Core theme supports and navigation menus.
 */
function cisf_theme_setup(): void {
	load_theme_textdomain( 'cisf-cesgs', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 120,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'cisf-card', 720, 450, true );
	add_image_size( 'cisf-hero', 1600, 900, true );

	register_nav_menus(
		array(
			'primary'          => __( 'Primary Navigation', 'cisf-cesgs' ),
			'footer_main'      => __( 'Footer Navigation', 'cisf-cesgs' ),
			'footer_resources' => __( 'Footer Resources', 'cisf-cesgs' ),
		)
	);
}
add_action( 'after_setup_theme', 'cisf_theme_setup' );

/**
 * Enqueue stylesheets and scripts (zero external build step required).
 */
function cisf_enqueue_assets(): void {
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style(
		'cisf-main',
		$theme_uri . '/assets/css/main.css',
		array(),
		CISF_THEME_VERSION
	);

	wp_enqueue_script(
		'cisf-main',
		$theme_uri . '/assets/js/main.js',
		array(),
		CISF_THEME_VERSION,
		true
	);

	if ( is_page_template( 'page-templates/template-statistics.php' ) ) {
		wp_enqueue_script(
			'chartjs',
			'https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js',
			array(),
			'4.4.3',
			true
		);
		wp_enqueue_script(
			'cisf-stats',
			$theme_uri . '/assets/js/stats.js',
			array( 'chartjs' ),
			CISF_THEME_VERSION,
			true
		);
		wp_localize_script(
			'cisf-stats',
			'cisfStatsConfig',
			array(
				'lang' => cisf_current_lang(),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'cisf_enqueue_assets' );

/**
 * Helper: theme asset URI shortcut.
 */
function cisf_asset( string $path ): string {
	return esc_url( get_template_directory_uri() . '/assets/' . ltrim( $path, '/' ) );
}

/**
 * Helper: safe theme mod getter with default.
 */
function cisf_opt( string $key, string $default = '' ): string {
	$val = get_theme_mod( $key, $default );
	return is_string( $val ) && $val !== '' ? $val : $default;
}

/**
 * Helper: get category archive URL by slug safely.
 */
function cisf_cat_url( string $slug ): string {
	$cat = get_category_by_slug( $slug );
	if ( $cat instanceof WP_Term ) {
		return esc_url( get_category_link( $cat->term_id ) );
	}
	return esc_url( home_url( '/category/' . rawurlencode( $slug ) . '/' ) );
}

/**
 * Helper: get page URL by template filename or slug fallback.
 */
function cisf_page_url( string $template, string $fallback_slug ): string {
	$pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template',
			'meta_value' => $template,
			'number'     => 1,
		)
	);
	if ( ! empty( $pages ) ) {
		return esc_url( get_permalink( $pages[0]->ID ) );
	}
	$by_slug = get_page_by_path( $fallback_slug );
	if ( $by_slug instanceof WP_Post ) {
		return esc_url( get_permalink( $by_slug->ID ) );
	}
	return esc_url( home_url( '/' . trim( $fallback_slug, '/' ) . '/' ) );
}

/**
 * Helper: get post count for a category slug (for homepage metrics strip).
 */
function cisf_cat_count( string $slug ): int {
	$cat = get_category_by_slug( $slug );
	return ( $cat instanceof WP_Term ) ? (int) $cat->count : 0;
}

/**
 * Helper: extract featured image, falling back to first <img> inside Blogger HTML content.
 */
function cisf_post_image_url( ?WP_Post $post = null, string $size = 'cisf-card' ): string {
	$post = $post ? $post : get_post();
	if ( ! $post instanceof WP_Post ) {
		return '';
	}

	if ( has_post_thumbnail( $post->ID ) ) {
		$thumb = get_the_post_thumbnail_url( $post->ID, $size );
		if ( $thumb ) {
			return esc_url( $thumb );
		}
	}

	if ( preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $post->post_content, $m ) ) {
		$src = html_entity_decode( $m[1], ENT_QUOTES, 'UTF-8' );
		if ( filter_var( $src, FILTER_VALIDATE_URL ) ) {
			return esc_url( $src );
		}
	}

	return '';
}

/**
 * Helper: clean plain-text excerpt trimmed nicely.
 */
function cisf_clean_excerpt( ?WP_Post $post = null, int $words = 22 ): string {
	$post = $post ? $post : get_post();
	if ( ! $post instanceof WP_Post ) {
		return '';
	}
	$text = $post->post_excerpt ? $post->post_excerpt : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	$text = preg_replace( '/\s+/', ' ', trim( $text ) );
	return wp_trim_words( $text, $words, '…' );
}

/**
 * Helper: estimated reading time in minutes.
 */
function cisf_reading_time( ?WP_Post $post = null ): int {
	$post = $post ? $post : get_post();
	if ( ! $post instanceof WP_Post ) {
		return 1;
	}
	$word_count = str_word_count( wp_strip_all_tags( $post->post_content ) );
	return max( 1, (int) ceil( $word_count / 200 ) );
}

/**
 * Helper: primary category name and URL for a post.
 */
function cisf_primary_category( ?WP_Post $post = null ): array {
	$post = $post ? $post : get_post();
	$cats = $post ? get_the_category( $post->ID ) : array();
	if ( ! empty( $cats ) ) {
		return array(
			'name' => $cats[0]->name,
			'slug' => $cats[0]->slug,
			'url'  => get_category_link( $cats[0]->term_id ),
		);
	}
	return array(
		'name' => 'CISF',
		'slug' => 'general',
		'url'  => home_url( '/' ),
	);
}

/**
 * Filter archive query by year when `?yr=YYYY` is passed.
 */
function cisf_archive_year_filter( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_archive() || $query->is_home() || $query->is_search() ) {
		if ( ! empty( $_GET['yr'] ) ) {
			$yr = absint( $_GET['yr'] );
			if ( $yr >= 2000 && $yr <= 2100 ) {
				$query->set( 'year', $yr );
			}
		}
		if ( ! empty( $_GET['kw'] ) ) {
			$query->set( 's', sanitize_text_field( wp_unslash( $_GET['kw'] ) ) );
		}
	}
}
add_action( 'pre_get_posts', 'cisf_archive_year_filter' );

/**
 * Add favicon fallback using bundled CISF logo if no Site Icon is set.
 */
function cisf_favicon_fallback(): void {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/png" href="' . cisf_asset( 'img/logo_cisf.png' ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'cisf_favicon_fallback' );

/**
 * Lightweight excerpt length tuning.
 */
add_filter(
	'excerpt_length',
	static function (): int {
		return 24;
	}
);
add_filter(
	'excerpt_more',
	static function (): string {
		return '…';
	}
);
