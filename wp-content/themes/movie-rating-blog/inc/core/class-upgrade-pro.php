<?php
/**
 * Singleton class for handling the theme's customizer integration.
 *
 * @since  1.0.0
 * @access public
 */
final class Movie_Rating_Blog_Customize {

	/**
	 * Returns the instance.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return object
	 */
	public static function get_instance() {

		static $instance = null;

		if ( is_null( $instance ) ) {
			$instance = new self;
			$instance->setup_actions();
		}

		return $instance;
	}

	/**
	 * Constructor method.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function __construct() {}

	/**
	 * Sets up initial actions.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function setup_actions() {

		// Register panels, sections, settings, controls, and partials.
		add_action( 'customize_register', array( $this, 'sections' ) );

		// Register scripts and styles for the controls.
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'enqueue_control_scripts' ), 0 );
	}

	/**
	 * Sets up the customizer sections.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  object  $manager
	 * @return void
	*/
	public function sections( $manager ) {

		// Load custom sections.
		load_template( trailingslashit( get_template_directory() ) . '/inc/core/upgrade-pro.php' );

		// Register custom section types.
		$manager->register_section_type( 'Movie_Rating_Blog_Customize_Section_Pro' );

		// Add the PRO Upgrade section.
		$manager->add_section(
		    new Movie_Rating_Blog_Customize_Section_Pro(
		        $manager,
		        'movie_rating_blog_upgrade_pro',
		        array(
		            'title'         => esc_html__( 'Movie Rating Blog PRO', 'movie-rating-blog' ),
		            'pro_text'      => esc_html__( 'Movie Rating PRO', 'movie-rating-blog' ),
		            'pro_url'       => esc_url( MOVIE_RATINIG_BLOG_BUY_NOW ),
		            'demo_text'     => esc_html__( 'Demo', 'movie-rating-blog' ),
		            'demo_url'      => esc_url( MOVIE_RATINIG_BLOG_DEMO_PRO ),
		            'support_text'  => esc_html__( 'Support', 'movie-rating-blog' ),
		            'support_url'   => esc_url( MOVIE_RATINIG_BLOG_SUPPORT_FREE ),
		            'bundle_text'   => esc_html__( 'Get All Themes', 'movie-rating-blog' ),
		            'bundle_url'    => esc_url( MOVIE_RATING_BLOG_THEME_BUNDLE ),
		            'lite_doc_text' => esc_html__( 'Lite Doc', 'movie-rating-blog' ),
		            'lite_doc_url'  => esc_url( MOVIE_RATINIG_BLOG_DOCS_FREE ),
		            'review_text'   => esc_html__( 'Review', 'movie-rating-blog' ),
		            'review_url'    => esc_url( MOVIE_RATINIG_BLOG_REVIEW_FREE ),
		            'priority'      => 1,
		        )
		    )
		);

	}

	/**
	 * Loads theme customizer CSS.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enqueue_control_scripts() {

		wp_enqueue_script(
			'movie-rating-blog-customize-controls',
			trailingslashit( get_template_directory_uri() ) . '/assets/js/customize-controls.js',
			array( 'customize-controls' )
		);

		wp_enqueue_style(
			'movie-rating-blog-customize-controls',
			trailingslashit( get_template_directory_uri() ) . '/assets/css/customize-controls.css'
		);
	}
}

// Doing this customizer thang!
Movie_Rating_Blog_Customize::get_instance();
