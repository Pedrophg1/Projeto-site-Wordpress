<?php
/**
 * Plugin Name: CODISE Local Classic Editor
 * Description: Forces the classic editor locally to avoid block editor React errors on this legacy WordPress snapshot.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'use_block_editor_for_post', '__return_false', 100 );
add_filter( 'use_block_editor_for_post_type', '__return_false', 100 );
add_filter( 'gutenberg_can_edit_post', '__return_false', 100 );
add_filter( 'gutenberg_can_edit_post_type', '__return_false', 100 );
