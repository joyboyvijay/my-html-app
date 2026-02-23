<?php
/**
 * Block Patterns
 *
 * @since 1.0.0
 */

/**
 * Registers pattern categories for Movie Rating Blog
 *
 * @since 1.0.0
 *
 * @return void
 */
function movie_rating_blog_register_pattern_category() {
	$block_pattern_categories = array(
		'banner'      => array( 'label' => __( 'Movie Rating Blog Patterns', 'movie-rating-blog' ) ),
		'product'  => array( 'label' => __( 'Product', 'movie-rating-blog' ) ),
	);

	$block_pattern_categories = apply_filters( 'movie_rating_blog_block_pattern_categories', $block_pattern_categories );

	foreach ( $block_pattern_categories as $name => $properties ) {
		if ( ! WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( $name ) ) {
			register_block_pattern_category( $name, $properties ); // phpcs:ignore WPThemeReview.PluginTerritory.ForbiddenFunctions.editor_blocks_register_block_pattern_category
		}		
	}
}
add_action( 'init', 'movie_rating_blog_register_pattern_category', 9 );


