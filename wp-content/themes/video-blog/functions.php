<?php
	if ( ! function_exists( 'video_blog_setup' ) ) :

	function video_blog_setup() {
		$GLOBALS['content_width'] = apply_filters( 'video_blog_content_width', 640 );
		
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-slider' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'comment-list', 'search-form', 'comment-form', ) );
		add_theme_support( 'custom-logo', array(
			'height'      => 240,
			'width'       => 240,
			'flex-height' => true,
		) );

		add_theme_support( 'custom-background', array(
			'default-color' => 'f1f1f1'
		) );

		/*
		 * This theme styles the visual editor to resemble the theme style,
		 * specifically font, colors, icons, and column width.
		 */
		add_editor_style( array( 'css/editor-style.css', vw_blog_magazine_font_url() ) );

		// Theme Activation Notice
		global $pagenow;

		if (is_admin() && ('themes.php' == $pagenow) && isset( $_GET['activated'] )) {
			add_action('admin_notices', 'video_blog_activation_notice');
		}

	}
	endif;

	add_action( 'after_setup_theme', 'video_blog_setup' );

	// Notice after Theme Activation
	function video_blog_activation_notice() {
		echo '<div class="notice notice-success is-dismissible welcome-notice">';
			echo '<div class="notice-row">';
				echo '<div class="notice-text">';
					echo '<p class="welcome-text1">'. esc_html__( '🎉 Welcome to VW Themes,', 'video-blog' ) .'</p>';
					echo '<p class="welcome-text2">'. esc_html__( 'You are now using the Video Blog theme, a beautifully designed theme to kickstart your website.', 'video-blog' ) .'</p>';
					echo '<p class="welcome-text3">'. esc_html__( 'To help you get started quickly, use the options below:', 'video-blog' ) .'</p>';
					echo '<span class="import-btn"><a href="'. esc_url( admin_url( 'themes.php?page=video_blog_guide' ) ) .'" class="button button-primary">'. esc_html__( 'DEMO IMPORT', 'video-blog' ) .'</a></span>';
					echo '<span class="demo-btn"><a href="'. esc_url( 'https://www.vwthemes.net/vw-video-vlog-pro/' ) .'" class="button button-primary" target=_blank>'. esc_html__( 'VIEW DEMO', 'video-blog' ) .'</a></span>';
					echo '<span class="upgrade-btn"><a href="'. esc_url( 'https://www.vwthemes.com/products/wordpress-video-theme' ) .'" class="button button-primary" target=_blank>'. esc_html__( 'UPGRADE TO PRO', 'video-blog' ) .'</a></span>';
					echo '<span class="bundle-btn"><a href="'. esc_url( 'https://www.vwthemes.com/products/wp-theme-bundle' ) .'" class="button button-primary" target=_blank>'. esc_html__( 'BUNDLE OF 350+ THEMES', 'video-blog' ) .'</a></span>';
				echo '</div>';
				echo '<div class="notice-img1">';
					echo '<img src="' . esc_url( get_template_directory_uri() . '/inc/get-started/images/arrow-notice.png' ) . '" width="180" alt="' . esc_attr__( 'Video Blog theme', 'video-blog' ) . '" />';
				echo '</div>';
				echo '<div class="notice-img2">';
					echo '<img src="' . esc_url( get_template_directory_uri() . '/inc/get-started/images/bundle-notice.png' ) . '" width="180" alt="' . esc_attr__( 'Video Blog theme', 'video-blog' ) . '" />';
				echo '</div>';	
			echo '</div>';	
		echo '</div>';
	}


	add_action( 'wp_enqueue_scripts', 'video_blog_enqueue_styles' );
	function video_blog_enqueue_styles() {
    	$parent_style = 'vw-blog-magazine-basic-style'; // Style handle of parent theme.
    	
		wp_enqueue_style( $parent_style, get_template_directory_uri() . '/style.css' );	
		wp_enqueue_style( 'bootstrap-style', get_template_directory_uri().'/css/bootstrap.css' );	
		wp_enqueue_style( 'video-blog-style', get_stylesheet_uri(), array( $parent_style ) );
		require get_parent_theme_file_path( '/inline-style.php' );
		wp_add_inline_style( 'video-blog-style',$vw_blog_magazine_custom_css );
		require get_theme_file_path( '/inline-style.php' );
		wp_add_inline_style( 'video-blog-style',$vw_blog_magazine_custom_css );
		wp_enqueue_style( 'video-blog-block-style', get_theme_file_uri('/css/blocks.css') );

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}

	/* Theme Widgets Setup */
	function video_blog_widgets_init() {		
		register_sidebar( array(
			'name'          => __( 'Social Icon', 'video-blog' ),
			'description'   => __( 'Appears on topbar', 'video-blog' ),
			'id'            => 'social-icon',
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
	}
	add_action( 'widgets_init', 'video_blog_widgets_init' );

	add_action( 'init', 'video_blog_remove_parent_function');
	function video_blog_remove_parent_function() {
		remove_action( 'admin_notices', 'vw_blog_magazine_activation_notice' );
		remove_action( 'wp_enqueue_scripts', 'vw_blog_magazine_header_style' );
		remove_action( 'admin_menu', 'vw_blog_magazine_gettingstarted' );
		remove_action( 'tgmpa_register', 'vw_blog_magazine_register_recommended_plugins' );
	}

	add_action( 'wp_enqueue_scripts', 'video_blog_header_style' );
	function video_blog_header_style() {
		if ( get_header_image() ) :
		$custom_css = "
	        .top-header{
				background-image:url('".esc_url(get_header_image())."');
				background-position: center top;
				background-size: 100%;
			}";
		   	wp_add_inline_style( 'video-blog-style', $custom_css );
		endif;
	}

	function video_blog_customize_register() {
		global $wp_customize;
		$wp_customize->remove_setting( 'vw_blog_magazine_copyright_background_color' );
		$wp_customize->remove_setting( 'vw_blog_magazine_header_background_color' );

	}
	add_action( 'customize_register', 'video_blog_customize_register', 11 );

	function video_blog_scripts() {	
		wp_enqueue_script( 'video-blog-custom-js ', get_stylesheet_directory_uri() . '/js/custom.js', array('jquery') );
	}
	add_action( 'wp_enqueue_scripts', 'video_blog_scripts' );
	
	function video_blog_customizer ( $wp_customize ) {

		//Header
		$wp_customize->add_section( 'video_blog_button_section' , array(
	    	'title'      => __( 'Header', 'video-blog' ),
			'priority'   => 30,
			'panel' => 'vw_blog_magazine_homepage_panel'
		) );

		$wp_customize->add_setting('video_blog_uplaod_video_text',array(
			'sanitize_callback' => 'sanitize_text_field',
		));
		$wp_customize->add_control('video_blog_uplaod_video_text',array(
			'type'    => 'text',
			'label' => __('Add Video Text','video-blog'),
			'section' => 'video_blog_button_section',
		));

		$wp_customize->add_setting('video_blog_uplaod_video_url',array(
			'sanitize_callback' => 'esc_url_raw',
		));
		$wp_customize->add_control('video_blog_uplaod_video_url',array(
			'type'    => 'url',
			'label' => __('Add Video URL','video-blog'),
			'section' => 'video_blog_button_section',
		));

		//Top Video Section
		$wp_customize->add_section( 'video_blog_video_section' , array(
	    	'title'      => __( 'Top Video Section', 'video-blog' ),
	    	'description' => __('For unlimited videos and more options </br> <a class="go-pro-btn" target="blank" href="https://www.vwthemes.com/products/wordpress-video-theme">GO PRO</a>','video-blog'),
			'priority'   => 60,
			'panel' => 'vw_blog_magazine_homepage_panel'
		) );

		$args = array('numberposts' => -1);
		$post_list = get_posts($args);
		$i = 0;
		$pst[]= 'select';
		foreach($post_list as $post){
			$pst[$post->post_title] = $post->post_title;
		}

		$wp_customize->add_setting('video_blog_top_video_one',array(
			'sanitize_callback' => 'video_blog_sanitize_choices',
		));
		$wp_customize->add_control('video_blog_top_video_one',array(
			'type'    => 'select',
			'choices' => $pst,
			'label' => __('Select Video Post','video-blog'),
			'section' => 'video_blog_video_section',
		));

		$args = array('numberposts' => -1);
		$post_list = get_posts($args);
		$i = 0;
		$pst[]= 'select';
		foreach($post_list as $post){
			$pst[$post->post_title] = $post->post_title;
		}

		$wp_customize->add_setting('video_blog_top_video_two',array(
			'sanitize_callback' => 'video_blog_sanitize_choices',
		));
		$wp_customize->add_control('video_blog_top_video_two',array(
			'type'    => 'select',
			'choices' => $pst,
			'label' => __('Select Video Post','video-blog'),
			'section' => 'video_blog_video_section',
		));

		$args = array('numberposts' => -1);
		$post_list = get_posts($args);
		$i = 0;
		$pst[]= 'select';
		foreach($post_list as $post){
			$pst[$post->post_title] = $post->post_title;
		}

		$wp_customize->add_setting('video_blog_top_video_three',array(
			'sanitize_callback' => 'video_blog_sanitize_choices',
		));
		$wp_customize->add_control('video_blog_top_video_three',array(
			'type'    => 'select',
			'choices' => $pst,
			'label' => __('Select Video Post','video-blog'),
			'section' => 'video_blog_video_section',
		));

		//Playlist Section
	  	$wp_customize->add_section('video_blog_playlist_section',array(
		    'title' => __('Playlist Section','video-blog'),
		    'description' => __('For more options of playlist section </br> <a class="go-pro-btn" target="blank" href="https://www.vwthemes.com/products/wordpress-video-theme">GO PRO</a>','video-blog'),
		    'priority'  => 50,
		    'panel' => 'vw_blog_magazine_homepage_panel',
		));

		$categories = get_categories();
		$cats = array();
		$i = 0;
		$cat_pst1[]= 'select';
		foreach($categories as $category){
			if($i==0){
				$default = $category->slug;
				$i++;
			}
			$cat_pst1[$category->slug] = $category->name;
		}

		$wp_customize->add_setting('video_blog_playlist',array(
		    'default' => 'select',
		    'sanitize_callback' => 'vw_blog_magazine_sanitize_choices',
	  	));
	  	$wp_customize->add_control('video_blog_playlist',array(
		    'type'    => 'select',
		    'choices' => $cat_pst1,
		    'label' => __('Select Category to display most liked playlist','video-blog'),
		    'section' => 'video_blog_playlist_section',
		));

	  	//Color Section
  		$wp_customize->add_setting( 'video_blog_second_color', array(
		    'default' => '',
		    'sanitize_callback' => 'sanitize_hex_color'
	  	));
	  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'video_blog_second_color', array(
	  		'label' => __('Global Color 2', 'video-blog'),
		    'description' => __('It will change the highlight color in one click.', 'video-blog'),
		    'section' => 'vw_blog_magazine_global_typography',
		    'settings' => 'video_blog_second_color',
	  	)));

		// copyright color

	  	$wp_customize->add_setting( 'video_blog_copyright_first_color', array(
		    'default' => '#66de93',
		    'sanitize_callback' => 'sanitize_hex_color',
	  	));
	  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'video_blog_copyright_first_color', array(
	  		'label' => __('Copyright First Color Option', 'video-blog'),
		    'section' => 'vw_blog_magazine_footer_section',
		    'settings' => 'video_blog_copyright_first_color',
	  	)));
 
	  	$wp_customize->add_setting( 'video_blog_copyright_second_color', array(
		    'default' => '#3edbf0',
		    'sanitize_callback' => 'sanitize_hex_color'
	  	));
	  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'video_blog_copyright_second_color', array(
	  		'label' => __('Copyright Second Color Option', 'video-blog'),
		    'section' => 'vw_blog_magazine_footer_section',
		    'settings' => 'video_blog_copyright_second_color',
	  	))); 

	  	// Header color

	  	$wp_customize->add_setting( 'video_blog_header_first_color', array(
		    'default' => '#66de93',
		    'sanitize_callback' => 'sanitize_hex_color',
	  	));
	  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'video_blog_header_first_color', array(
	  		'label' => __('Header First Color Option', 'video-blog'),
		    'section' => 'vw_blog_magazine_left_right',
		    'settings' => 'video_blog_header_first_color',
	  	)));
 
	  	$wp_customize->add_setting( 'video_blog_header_second_color', array(
		    'default' => '#3edbf0',
		    'sanitize_callback' => 'sanitize_hex_color'
	  	));
	  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'video_blog_header_second_color', array(
	  		'label' => __('Header Second Color Option', 'video-blog'),
		    'section' => 'vw_blog_magazine_left_right',
		    'settings' => 'video_blog_header_second_color',
	  	)));
	}
	add_action( 'customize_register', 'video_blog_customizer' );


	function video_blog_sanitize_choices( $input, $setting ) {
	    global $wp_customize; 
	    $control = $wp_customize->get_control( $setting->id ); 
	    if ( array_key_exists( $input, $control->choices ) ) {
	        return $input;
	    } else {
	        return $setting->default;
	    }
	}

	function video_blog_sanitize_dropdown_pages( $page_id, $setting ) {
	  	$page_id = absint( $page_id );
	  	return ( 'publish' == get_post_status( $page_id ) ? $page_id : $setting->default );
	}

// Customizer Pro
load_template( ABSPATH . WPINC . '/class-wp-customize-section.php' );

class Video_Blog_Customize_Section_Pro extends WP_Customize_Section {
	public $type = 'video-blog';
	public $pro_text = '';
	public $pro_url = '';
	public function json() {
		$json = parent::json();
		$json['pro_text'] = $this->pro_text;
		$json['pro_url']  = esc_url( $this->pro_url );
		return $json;
	}
	protected function render_template() { ?>
		<li id="accordion-section-{{ data.id }}" class="accordion-section control-section control-section-{{ data.type }} cannot-expand">
			<h3 class="accordion-section-title">
				{{ data.title }}
				<# if ( data.pro_text && data.pro_url ) { #>
					<a href="{{ data.pro_url }}" class="button button-secondary alignright" target="_blank">{{ data.pro_text }}</a>
				<# } #>
			</h3>
		</li>
	<?php }
}

final class VW_Blog_Magazine_Customize {
	public static function get_instance() {
		static $instance = null;
		if ( is_null( $instance ) ) {
			$instance = new self;
			$instance->setup_actions();
		}
		return $instance;
	}
	private function __construct() {}
	private function setup_actions() {
		// Register panels, sections, settings, controls, and partials.
		add_action( 'customize_register', array( $this, 'sections' ) );
		// Register scripts and styles for the controls.
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'enqueue_control_scripts' ), 0 );
	}
	public function sections( $manager ) {
		// Register custom section types.
		$manager->register_section_type( 'Video_Blog_Customize_Section_Pro' );
		// Register sections.
		$manager->add_section( new Video_Blog_Customize_Section_Pro( $manager, 'video_blog_upgrade_pro_link',
		array(
			'priority'   => 1,
			'title'    => esc_html__( 'VIDEO BLOG PRO', 'video-blog' ),
			'pro_text' => esc_html__( 'UPGRADE PRO', 'video-blog' ),
			'pro_url'  => esc_url('https://www.vwthemes.com/products/wordpress-video-theme'),
		) ) );

		// Register sections.
		$manager->add_section(new Video_Blog_Customize_Section_Pro($manager,'video_blog_get_started_link',array(
			'priority'   => 1,
			'title'    => esc_html__( 'DOCUMENTATION', 'video-blog' ),
			'pro_text' => esc_html__( 'DOCS', 'video-blog' ),
			'pro_url'  => esc_url('https://preview.vwthemesdemo.com/docs/free-video-blog/'),
		)));
	}
	public function enqueue_control_scripts() {
		wp_enqueue_script( 'video-blog-customize-controls', get_stylesheet_directory_uri() . '/js/customize-controls-child.js', array( 'customize-controls' ) );
		wp_enqueue_style( 'video-blog-customize-controls', get_stylesheet_directory_uri() . '/css/customize-controls-child.css' );
		wp_localize_script(
		'video-blog-customize-controls',
		'video_blog_customizer_params',
		array(
			'ajaxurl' =>	admin_url( 'admin-ajax.php' )
		));
	}
}
VW_Blog_Magazine_Customize::get_instance();

function video_blog_init_setup() {
	/* Plugin Activation */
	require get_theme_file_path('/inc/getstart/plugin-activation.php');

	/* Getstart */
	require get_theme_file_path('/inc/getstart/getstart.php');

	/* Block Pattern */
	require get_theme_file_path('/inc/block-patterns/block-patterns.php');

	/* Tgm */
	require get_theme_file_path('/inc/tgm/tgm.php');

	define('VIDEO_BLOG_FREE_THEME_DOC',__('https://preview.vwthemesdemo.com/docs/free-video-blog/','video-blog'));
	define('VIDEO_BLOG_SUPPORT',__('https://wordpress.org/support/theme/video-blog/','video-blog'));
	define('VIDEO_BLOG_REVIEW',__('https://wordpress.org/support/theme/video-blog/reviews','video-blog'));
	define('VIDEO_BLOG_BUY_NOW',__('https://www.vwthemes.com/products/wordpress-video-theme','video-blog'));
	define('VIDEO_BLOG_LIVE_DEMO',__('https://www.vwthemes.net/vw-video-vlog-pro/','video-blog'));
	define('VIDEO_BLOG_PRO_DOC',__('https://preview.vwthemesdemo.com/docs/vw-video-vlog-pro/','video-blog'));
	define('VIDEO_BLOG_FAQ',__('https://www.vwthemes.com/faqs/','video-blog'));
	define('VIDEO_BLOG_CONTACT',__('https://www.vwthemes.com/contact/','video-blog'));
	define('VIDEO_BLOG_CHILD_THEME',__('https://developer.wordpress.org/themes/advanced-topics/child-themes/','video-blog'));
	define('VIDEO_BLOG_CREDIT',__('https://www.vwthemes.com/products/free-video-blog-wordpress-theme','video-blog'));

	define('VIDEO_BLOG_THEME_BUNDLE_BUY_NOW',__('https://www.vwthemes.com/products/wp-theme-bundle','video-blog'));
	define('VIDEO_BLOG_THEME_BUNDLE_DOC',__('https://preview.vwthemesdemo.com/docs/theme-bundle/','video-blog'));

	if ( ! function_exists( 'video_blog_credit' ) ) {
		function video_blog_credit(){
			echo "<a href=".esc_url(VIDEO_BLOG_CREDIT)." target='_blank'>".esc_html__('Video Blog WordPress Theme','video-blog')."</a>";
		}
	}

	if ( ! defined( 'VW_BLOG_MAGAZINE_GO_PRO' ) ) {
		define( 'VW_BLOG_MAGAZINE_GO_PRO', 'https://www.vwthemes.com/products/wordpress-video-theme');
	}

	if ( ! defined( 'VW_BLOG_MAGAZINE_GETSTARTED_URL' ) ) {
	define( 'VW_BLOG_MAGAZINE_GETSTARTED_URL', 'themes.php?page=video_blog_guide');
	}
}
add_action( 'after_setup_theme', 'video_blog_init_setup' );	
