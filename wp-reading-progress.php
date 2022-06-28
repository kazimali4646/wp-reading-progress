<?php
/**
 * Plugin Name:       WP Reading Progress
 * Description:       A reading progress bar and estimated reading time for posts.
 * Version:           1.0.2
 * Requires at least: 5.6
 * Requires PHP:      7.4
 * Author:            Kazim Ali
 * License:           GPL-2.0-or-later
 * Text Domain:       wp-reading-progress
 */

defined( 'ABSPATH' ) || exit;

define( 'WPRP_VERSION', '1.0.2' );

/**
 * Words per minute used for the estimate. Filterable.
 */
function wprp_wpm() {
	return (int) apply_filters( 'wprp_words_per_minute', 220 );
}

/**
 * Estimated reading time in minutes for a post.
 */
function wprp_reading_time( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return 0;
	}
	$text  = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	$words = count( preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY ) );
	// Images take time too: roughly 10 seconds each.
	$images = substr_count( strtolower( $post->post_content ), '<img' );
	return max( 1, (int) ceil( $words / wprp_wpm() + ( $images * 10 ) / 60 ) );
}

function wprp_reading_time_html( $post = null ) {
	$mins = wprp_reading_time( $post );
	/* translators: %d: minutes */
	$label = sprintf( _n( '%d min read', '%d min read', $mins, 'wp-reading-progress' ), $mins );
	return '<span class="wprp-time">' . esc_html( $label ) . '</span>';
}

/**
 * [reading_time] shortcode.
 */
add_shortcode( 'reading_time', function () {
	return wprp_reading_time_html();
} );

/**
 * Show reading time above single post content.
 */
add_filter( 'the_content', function ( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	if ( ! apply_filters( 'wprp_auto_insert_time', true ) ) {
		return $content;
	}
	return '<p class="wprp-meta">' . wprp_reading_time_html() . '</p>' . $content;
} );

/**
 * Progress bar on single posts.
 */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	$url = plugin_dir_url( __FILE__ );
	wp_enqueue_style( 'wprp', $url . 'assets/progress.css', array(), WPRP_VERSION );
	wp_enqueue_script( 'wprp', $url . 'assets/progress.js', array(), WPRP_VERSION, true );
	wp_localize_script( 'wprp', 'wprpSettings', array(
		'target' => apply_filters( 'wprp_content_selector', '.entry-content, .post-content, article' ),
	) );
} );

add_action( 'wp_body_open', function () {
	if ( is_singular( 'post' ) ) {
		echo '<div class="wprp-bar" role="progressbar" aria-label="' . esc_attr__( 'Reading progress', 'wp-reading-progress' ) . '" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><span></span></div>';
	}
} );
