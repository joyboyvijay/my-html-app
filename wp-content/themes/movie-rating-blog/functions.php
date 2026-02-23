<?php

/**
 * Movie Rating Blog functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Movie Rating Blog
 */

define( 'MOVIE_RATING_BLOG_URL', trailingslashit( get_template_directory_uri() ) );

if ( ! function_exists( 'movie_rating_blog_setup' ) ) {

	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function movie_rating_blog_setup() {

		// Add theme support
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'html5', array( 'comment-form', 'comment-list' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'customize-selective-refresh-widgets' );

		require get_template_directory() .'/inc/core/main.php';
	}
}
add_action( 'after_setup_theme', 'movie_rating_blog_setup' );

/**
 * Enqueue scripts and styles
 */
function movie_rating_blog_scripts() {
	$version = wp_get_theme( 'movie-rating-blog' )->get( 'Version' );
	// Stylesheet
	wp_enqueue_style( 'movie-rating-blog-styles', get_theme_file_uri( '/style.css' ), array(), $version );
	wp_enqueue_style( 'animate', get_template_directory_uri() . '/assets/css/animate.css', array(), $version, 'all' );

	if ( file_exists( get_template_directory() . '/assets/css/theme-style.css' ) ) {
		wp_enqueue_style( 'movie-rating-blog-theme-style', get_template_directory_uri() . '/assets/css/theme-style.css',  array(), $version );
	}

	$deps = array( 'movie-rating-blog-animate' );
	global $wp_styles;
	if ( in_array( 'wc-blocks-vendors-style', $wp_styles->queue ) ) {
		$deps[] = 'wc-blocks-vendors-style';
	}

	if (is_rtl()) {
	    wp_enqueue_style( 'rtl-css', get_template_directory_uri() . '/assets/css/rtl.css', 'rtl_css' );
	}

	wp_enqueue_style('owl.carousel-css', get_template_directory_uri() . '/assets/css/owl.carousel.css', array(),'2.3.4');
	wp_enqueue_script('owl-carousel-js', get_template_directory_uri() . '/assets/js/owl.carousel.js', array('jquery'),'2.3.4',true );
	wp_enqueue_script( 'movie-rating-blog-theme-script', get_template_directory_uri() . '/assets/js/theme-script.js', array( 'jquery' ), '', true );

	// Scripts
	$deps = array( 'jquery' );
	wp_enqueue_script( 'animate', get_template_directory_uri() . '/assets/js/animate.min.js', $deps, $version );

}
add_action( 'wp_enqueue_scripts', 'movie_rating_blog_scripts' );

/**
 * Add editor styles
 */
function movie_rating_blog_editor_style() {
    wp_enqueue_style( 'movie-rating-blog-editor-style', get_template_directory_uri() . '/assets/css/editor-style.css', array(), '1.0' );
}
add_action( 'enqueue_block_editor_assets', 'movie_rating_blog_editor_style' );


function movie_rating_blog_enqueue_admin_script($hook) {
    // Enqueue admin JS for notices
    wp_enqueue_script('movie-rating-blog-welcome-notice', get_template_directory_uri() . '/inc/core/movie-rating-blog-welcome-notice.js', array('jquery'), '', true);
    
    // Localize script to pass data to JavaScript
    wp_localize_script('movie-rating-blog-welcome-notice', 'movie_rating_blog_localize', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('movie_rating_blog_welcome_nonce'),
        'dismiss_nonce' => wp_create_nonce('movie_rating_blog_welcome_nonce'), // Nonce for dismissal
        'redirect_url' => admin_url('themes.php?page=movie-rating-blog-guide-page')
    ));
}
add_action('admin_enqueue_scripts', 'movie_rating_blog_enqueue_admin_script');
add_filter( 'woocommerce_enable_setup_wizard', '__return_false' );

/**
 * Enqueue assets scripts for both backend and frontend
 */
function movie_rating_blog_block_assets()
{
    wp_enqueue_style( 'movie-rating-blog-blocks-style', get_template_directory_uri() . '/assets/css/blocks.css' );
}
add_action( 'enqueue_block_assets', 'movie_rating_blog_block_assets' );

/**
 * Load core file
 */
require get_theme_file_path( '/inc/core/init.php' );

/**
 * Tgm
 */
require get_theme_file_path( '/inc/Tgm/tgm.php' );

/**
 * Getstart
 */

load_template( trailingslashit( get_template_directory() ) . '/inc/core/class-upgrade-pro.php' );