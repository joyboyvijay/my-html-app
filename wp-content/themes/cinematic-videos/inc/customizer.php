<?php
/**
 * Cinematic Videos Theme Customizer
 *
 * @link: https://developer.wordpress.org/themes/customize-api/customizer-objects/
 *
 * @package Cinematic Videos
 */

if ( ! defined( 'CINEMATIC_VIDEOS_URL' ) ) {
    define( 'CINEMATIC_VIDEOS_URL', esc_url( 'https://www.themagnifico.net/products/cinematic-wordpress-theme', 'cinematic-videos') );
}
if ( ! defined( 'CINEMATIC_VIDEOS_TEXT' ) ) {
    define( 'CINEMATIC_VIDEOS_TEXT', __( 'Cinematic Videos Pro','cinematic-videos' ));
}
if ( ! defined( 'CINEMATIC_VIDEOS_BUY_TEXT' ) ) {
    define( 'CINEMATIC_VIDEOS_BUY_TEXT', __( 'Buy Cinematic Videos Pro','cinematic-videos' ));
}

use WPTRT\Customize\Section\Cinematic_Videos_Button;

add_action( 'customize_register', function( $manager ) {

    $manager->register_section_type( Cinematic_Videos_Button::class );

    $manager->add_section(
        new Cinematic_Videos_Button( $manager, 'cinematic_videos_pro', [
            'title'       => esc_html( CINEMATIC_VIDEOS_TEXT,'cinematic-videos' ),
            'priority'    => 0,
            'button_text' => __( 'GET PREMIUM', 'cinematic-videos' ),
            'button_url'  => esc_url( CINEMATIC_VIDEOS_URL )
        ] )
    );

} );

// Load the JS and CSS.
add_action( 'customize_controls_enqueue_scripts', function() {

    $version = wp_get_theme()->get( 'Version' );

    wp_enqueue_script(
        'cinematic-videos-customize-section-button',
        get_theme_file_uri( 'vendor/wptrt/customize-section-button/public/js/customize-controls.js' ),
        [ 'customize-controls' ],
        $version,
        true
    );

    wp_enqueue_style(
        'cinematic-videos-customize-section-button',
        get_theme_file_uri( 'vendor/wptrt/customize-section-button/public/css/customize-controls.css' ),
        [ 'customize-controls' ],
        $version
    );

} );

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function cinematic_videos_customize_register($wp_customize){

    // Pro Version
    class Cinematic_Videos_Customize_Pro_Version extends WP_Customize_Control {
        public $type = 'pro_options';

        public function render_content() {
            echo '<span>' . esc_html('For More','cinematic-videos') . ' <strong>' . esc_html($this->label) . '</strong>?</span>';
            echo '<a href="'. esc_url($this->description) .'" target="_blank">';
                echo '<span class="dashicons dashicons-info"></span>';
                echo '<strong> '. esc_html( CINEMATIC_VIDEOS_BUY_TEXT) .'<strong></a>';
            echo '</a>';
        }
    }

    // Custom Controls
    function Cinematic_Videos_sanitize_custom_control( $input ) {
        return $input;
    }

    $wp_customize->get_setting('blogname')->transport = 'postMessage';
    $wp_customize->get_setting('blogdescription')->transport = 'postMessage';

    $wp_customize->add_setting('cinematic_videos_logo_title_text', array(
        'default' => true,
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'cinematic_videos_logo_title_text',array(
        'label'          => __( 'Enable Disable Title', 'cinematic-videos' ),
        'section'        => 'title_tagline',
        'settings'       => 'cinematic_videos_logo_title_text',
        'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('cinematic_videos_theme_description', array(
        'default' => false,
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'cinematic_videos_theme_description',array(
        'label'          => __( 'Enable Disable Tagline', 'cinematic-videos' ),
        'section'        => 'title_tagline',
        'settings'       => 'cinematic_videos_theme_description',
        'type'           => 'checkbox',
    )));

    // Post Layouts Settings
     $wp_customize->add_section('cinematic_videos_post_layouts_settings',array(
        'title' => esc_html__('Post Layouts Settings','cinematic-videos'),
        'priority'   => 30,
    ));

    $wp_customize->add_setting('cinematic_videos_post_layout',array(
        'default' => 'pattern_two_column_right',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices'
    ));
    $wp_customize->add_control(new Cinematic_Videos_Image_Radio_Control($wp_customize, 'cinematic_videos_post_layout', array(
        'type' => 'select',
        'label' => __('Blog Post Layouts','cinematic-videos'),
        'section' => 'cinematic_videos_post_layouts_settings',
        'choices' => array(
            'pattern_one_column' => esc_url(get_template_directory_uri()).'/assets/img/1column.png',
            'pattern_two_column_right' => esc_url(get_template_directory_uri()).'/assets/img/right-sidebar.png',
            'pattern_two_column_left' => esc_url(get_template_directory_uri()).'/assets/img/left-sidebar.png',
            'pattern_three_column' => esc_url(get_template_directory_uri()).'/assets/img/3column.png',
            'pattern_four_column' => esc_url(get_template_directory_uri()).'/assets/img/4column.png',
            'pattern_grid_post' => esc_url(get_template_directory_uri()).'/assets/img/grid.png',
    ))
    ));

    // Pro Version
    $wp_customize->add_setting( 'pro_version_post_layouts_settings', array(
        'sanitize_callback' => 'cinematic_videos_sanitize_custom_control'
    ) );
    $wp_customize->add_control( new Cinematic_Videos_Customize_Pro_Version ( $wp_customize,
            'pro_version_post_layouts_settings', array(
                'section'     => 'cinematic_videos_post_layouts_settings',
                'type'        => 'pro_options',
                'label'       => esc_html__( 'Customizer Options', 'cinematic-videos' ),
                'description' => esc_url( CINEMATIC_VIDEOS_URL ),
                'priority'    => 100
            )
        )
    );

    // General Settings
     $wp_customize->add_section('cinematic_videos_general_settings',array(
        'title' => esc_html__('General Settings','cinematic-videos'),
        'priority'   => 30,
    ));

    $wp_customize->add_setting('cinematic_videos_site_width_layout',array(
        'default' => 'Full Width',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices'
    ));
    $wp_customize->add_control('cinematic_videos_site_width_layout',array(
        'label'       => esc_html__( 'Site Width Layout','cinematic-videos' ),
        'type' => 'radio',
        'section' => 'cinematic_videos_general_settings',
        'choices' => array(
            'Full Width' => __('Full Width','cinematic-videos'),
            'Wide Width' => __('Wide Width','cinematic-videos'),
            'Container Width' => __('Container Width','cinematic-videos')
        ),
    ) );

    $wp_customize->add_setting('cinematic_videos_preloader_hide', array(
        'default' => 0,
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'cinematic_videos_preloader_hide',array(
        'label'          => __( 'Show Theme Preloader', 'cinematic-videos' ),
        'section'        => 'cinematic_videos_general_settings',
        'settings'       => 'cinematic_videos_preloader_hide',
        'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('cinematic_videos_preloader_type',array(
        'default' => 'Preloader 1',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices'
    ));
    $wp_customize->add_control('cinematic_videos_preloader_type',array(
        'type' => 'radio',
        'label' => esc_html__('Preloader Type','cinematic-videos'),
        'section' => 'cinematic_videos_general_settings',
        'choices' => array(
            'Preloader 1' => __('Preloader 1','cinematic-videos'),
            'Preloader 2' => __('Preloader 2','cinematic-videos'),
        ),
    ) );

    $wp_customize->add_setting( 'cinematic_videos_preloader_bg_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cinematic_videos_preloader_bg_color', array(
        'label' => esc_html__('Preloader Background Color','cinematic-videos'),
        'section' => 'cinematic_videos_general_settings',
        'settings' => 'cinematic_videos_preloader_bg_color'
    )));

    $wp_customize->add_setting( 'cinematic_videos_preloader_dot_1_color', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cinematic_videos_preloader_dot_1_color', array(
        'label' => esc_html__('Preloader First Dot Color','cinematic-videos'),
        'section' => 'cinematic_videos_general_settings',
        'settings' => 'cinematic_videos_preloader_dot_1_color',
        'active_callback' => 'cinematic_videos_preloader1'
    )));

    $wp_customize->add_setting( 'cinematic_videos_preloader_dot_2_color', array(
        'default' => '#000000',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cinematic_videos_preloader_dot_2_color', array(
        'label' => esc_html__('Preloader Second Dot Color','cinematic-videos'),
        'section' => 'cinematic_videos_general_settings',
        'settings' => 'cinematic_videos_preloader_dot_2_color',
        'active_callback' => 'cinematic_videos_preloader1'
    )));

    $wp_customize->add_setting( 'cinematic_videos_preloader2_dot_color', array(
        'default' => '#DA0E2B',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cinematic_videos_preloader2_dot_color', array(
        'label' => esc_html__('Preloader Dot Color','cinematic-videos'),
        'section' => 'cinematic_videos_general_settings',
        'settings' => 'cinematic_videos_preloader2_dot_color',
        'active_callback' => 'cinematic_videos_preloader2'
    )));

    $wp_customize->add_setting('cinematic_videos_sticky_header', array(
      'default' => false,
      'sanitize_callback' => 'cinematic_videos_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'cinematic_videos_sticky_header',array(
          'label'          => __( 'Show Sticky Header', 'cinematic-videos' ),
          'section'        => 'cinematic_videos_general_settings',
          'settings'       => 'cinematic_videos_sticky_header',
          'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('cinematic_videos_scroll_hide', array(
        'default' => true,
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'cinematic_videos_scroll_hide',array(
        'label'          => __( 'Show Theme Scroll To Top', 'cinematic-videos' ),
        'section'        => 'cinematic_videos_general_settings',
        'settings'       => 'cinematic_videos_scroll_hide',
        'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('cinematic_videos_scroll_top_position',array(
        'default' => 'Right',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices'
    ));
    $wp_customize->add_control('cinematic_videos_scroll_top_position',array(
        'type' => 'radio',
        'section' => 'cinematic_videos_general_settings',
        'choices' => array(
            'Right' => __('Right','cinematic-videos'),
            'Left' => __('Left','cinematic-videos'),
            'Center' => __('Center','cinematic-videos')
        ),
    ) );

    $wp_customize->add_setting( 'cinematic_videos_scroll_bg_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cinematic_videos_scroll_bg_color', array(
        'label' => esc_html__('Scroll Top Background Color','cinematic-videos'),
        'section' => 'cinematic_videos_general_settings',
        'settings' => 'cinematic_videos_scroll_bg_color'
    )));

    $wp_customize->add_setting( 'cinematic_videos_scroll_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cinematic_videos_scroll_color', array(
        'label' => esc_html__('Scroll Top Color','cinematic-videos'),
        'section' => 'cinematic_videos_general_settings',
        'settings' => 'cinematic_videos_scroll_color'
    )));

    $wp_customize->add_setting('cinematic_videos_scroll_font_size',array(
        'default'   => '16',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_scroll_font_size',array(
        'label' => __('Scroll Top Font Size','cinematic-videos'),
        'description' => __('Put in px','cinematic-videos'),
        'section'   => 'cinematic_videos_general_settings',
        'type'      => 'number'
    ));

    $wp_customize->add_setting('cinematic_videos_scroll_border_radius',array(
        'default'   => '0',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_scroll_border_radius',array(
        'label' => __('Scroll Top Border Radius','cinematic-videos'),
        'description' => __('Put in %','cinematic-videos'),
        'section'   => 'cinematic_videos_general_settings',
        'type'      => 'number'
    ));

    // Product Columns
    $wp_customize->add_setting( 'cinematic_videos_products_per_row' , array(
       'default'           => '3',
       'transport'         => 'refresh',
       'sanitize_callback' => 'cinematic_videos_sanitize_select',
    ) );

    $wp_customize->add_control('cinematic_videos_products_per_row', array(
       'label' => __( 'Product per row', 'cinematic-videos' ),
       'section'  => 'cinematic_videos_general_settings',
       'type'     => 'select',
       'choices'  => array(
           '2' => '2',
           '3' => '3',
           '4' => '4',
       ),
    ) );

    $wp_customize->add_setting('cinematic_videos_product_per_page',array(
        'default'   => '9',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_product_per_page',array(
        'label' => __('Product per page','cinematic-videos'),
        'section'   => 'cinematic_videos_general_settings',
        'type'      => 'number'
    ));

    // Product Columns
    $wp_customize->add_setting('custom_related_products_number_per_row',array(
        'default'           => '3',
        'transport'         => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('custom_related_products_number_per_row',array(
        'label'       => esc_html__('Related Products Column Count', 'cinematic-videos'),
        'section'     => 'cinematic_videos_general_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'step' => 1,
            'min'  => 1,
            'max'  => 4,
        ),
    ));

    // Product Columns
    $wp_customize->add_setting('custom_related_products_number',array(
        'default'           => '3',
        'transport'         => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('custom_related_products_number',array(
        'label'       => esc_html__('Number of Related Products Per Page', 'cinematic-videos'),
        'section'     => 'cinematic_videos_general_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'step' => 1,
            'min'  => 1,
            'max'  => 10,
        ),
    ));

    $wp_customize->add_setting('cinematic_videos_related_product_display_setting', array(
        'default' => true,
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'cinematic_videos_related_product_display_setting',array(
        'label'          => __( 'Show Related Products', 'cinematic-videos' ),
        'section'        => 'cinematic_videos_general_settings',
        'settings'       => 'cinematic_videos_related_product_display_setting',
        'type'           => 'checkbox',
    )));

    //Woocommerce shop page Sidebar
    $wp_customize->add_setting('cinematic_videos_woocommerce_shop_page_sidebar', array(
        'default' => true,
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'cinematic_videos_woocommerce_shop_page_sidebar',array(
        'label'          => __( 'Hide Shop Page Sidebar', 'cinematic-videos' ),
        'section'        => 'cinematic_videos_general_settings',
        'settings'       => 'cinematic_videos_woocommerce_shop_page_sidebar',
        'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('cinematic_videos_shop_page_sidebar_layout',array(
        'default' => 'Right Sidebar',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices'
    ));
    $wp_customize->add_control('cinematic_videos_shop_page_sidebar_layout',array(
        'type' => 'select',
        'label' => __('Woocommerce Shop Page Sidebar','cinematic-videos'),
        'section' => 'cinematic_videos_general_settings',
        'choices' => array(
            'Left Sidebar' => __('Left Sidebar','cinematic-videos'),
            'Right Sidebar' => __('Right Sidebar','cinematic-videos'),
        ),
    ) );

    //Woocommerce Single Product page Sidebar
    $wp_customize->add_setting('cinematic_videos_woocommerce_single_product_page_sidebar', array(
        'default' => true,
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'cinematic_videos_woocommerce_single_product_page_sidebar',array(
        'label'          => __( 'Hide Single Product Page Sidebar', 'cinematic-videos' ),
        'section'        => 'cinematic_videos_general_settings',
        'settings'       => 'cinematic_videos_woocommerce_single_product_page_sidebar',
        'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('cinematic_videos_single_product_sidebar_layout',array(
        'default' => 'Right Sidebar',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices'
    ));
    $wp_customize->add_control('cinematic_videos_single_product_sidebar_layout',array(
        'type' => 'select',
        'label' => __('Woocommerce Single Product Page Sidebar','cinematic-videos'),
        'section' => 'cinematic_videos_general_settings',
        'choices' => array(
            'Left Sidebar' => __('Left Sidebar','cinematic-videos'),
            'Right Sidebar' => __('Right Sidebar','cinematic-videos'),
        ),
    ) );

    // Theme Color
    $wp_customize->add_section('cinematic_videos_color_option',array(
        'title' => esc_html__('Global Settings','cinematic-videos'),
        'priority'   => 28
    ));

    $wp_customize->add_setting( 'cinematic_videos_first_color', array(
        'default' => '#DA0E2B',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cinematic_videos_first_color', array(
        'label' => __('Select Your First Color', 'cinematic-videos'),
        'description' => __('Change the global color of the theme in one click.', 'cinematic-videos'),
        'section' => 'cinematic_videos_color_option',
        'settings' => 'cinematic_videos_first_color',
    )));

    //Typography option
    $cinematic_videos_font_array = array(
        ''                       => 'No Fonts',
        'Abril Fatface'          => 'Abril Fatface',
        'Acme'                   => 'Acme',
        'Anton'                  => 'Anton',
        'Architects Daughter'    => 'Architects Daughter',
        'Arimo'                  => 'Arimo',
        'Arsenal'                => 'Arsenal',
        'Arvo'                   => 'Arvo',
        'Alegreya'               => 'Alegreya',
        'Alfa Slab One'          => 'Alfa Slab One',
        'Averia Serif Libre'     => 'Averia Serif Libre',
        'Bangers'                => 'Bangers',
        'Boogaloo'               => 'Boogaloo',
        'Bad Script'             => 'Bad Script',
        'Bitter'                 => 'Bitter',
        'Bree Serif'             => 'Bree Serif',
        'BenchNine'              => 'BenchNine',
        'Cabin'                  => 'Cabin',
        'Cardo'                  => 'Cardo',
        'Courgette'              => 'Courgette',
        'Cherry Swash'           => 'Cherry Swash',
        'Cormorant Garamond'     => 'Cormorant Garamond',
        'Crimson Text'           => 'Crimson Text',
        'Cuprum'                 => 'Cuprum',
        'Cookie'                 => 'Cookie',
        'Chewy'                  => 'Chewy',
        'Days One'               => 'Days One',
        'Dosis'                  => 'Dosis',
        'Droid Sans'             => 'Droid Sans',
        'Economica'              => 'Economica',
        'Fredoka One'            => 'Fredoka One',
        'Fjalla One'             => 'Fjalla One',
        'Francois One'           => 'Francois One',
        'Frank Ruhl Libre'       => 'Frank Ruhl Libre',
        'Gloria Hallelujah'      => 'Gloria Hallelujah',
        'Great Vibes'            => 'Great Vibes',
        'Handlee'                => 'Handlee',
        'Hammersmith One'        => 'Hammersmith One',
        'Inconsolata'            => 'Inconsolata',
        'Indie Flower'           => 'Indie Flower',
        'IM Fell English SC'     => 'IM Fell English SC',
        'Julius Sans One'        => 'Julius Sans One',
        'Josefin Slab'           => 'Josefin Slab',
        'Josefin Sans'           => 'Josefin Sans',
        'Kanit'                  => 'Kanit',
        'Lobster'                => 'Lobster',
        'Lato'                   => 'Lato',
        'Lora'                   => 'Lora',
        'Libre Baskerville'      => 'Libre Baskerville',
        'Lobster Two'            => 'Lobster Two',
        'Merriweather'           => 'Merriweather',
        'Monda'                  => 'Monda',
        'Montserrat'             => 'Montserrat',
        'Muli'                   => 'Muli',
        'Marck Script'           => 'Marck Script',
        'Noto Serif'             => 'Noto Serif',
        'Open Sans'              => 'Open Sans',
        'Overpass'               => 'Overpass',
        'Overpass Mono'          => 'Overpass Mono',
        'Oxygen'                 => 'Oxygen',
        'Orbitron'               => 'Orbitron',
        'Patua One'              => 'Patua One',
        'Pacifico'               => 'Pacifico',
        'Padauk'                 => 'Padauk',
        'Playball'               => 'Playball',
        'Playfair Display'       => 'Playfair Display',
        'PT Sans'                => 'PT Sans',
        'Philosopher'            => 'Philosopher',
        'Permanent Marker'       => 'Permanent Marker',
        'Poiret One'             => 'Poiret One',
        'Quicksand'              => 'Quicksand',
        'Quattrocento Sans'      => 'Quattrocento Sans',
        'Raleway'                => 'Raleway',
        'Rubik'                  => 'Rubik',
        'Roboto'                 => 'Roboto',
        'Rokkitt'                => 'Rokkitt',
        'Russo One'              => 'Russo One',
        'Righteous'              => 'Righteous',
        'Slabo'                  => 'Slabo',
        'Source Sans Pro'        => 'Source Sans Pro',
        'Shadows Into Light Two' => 'Shadows Into Light Two',
        'Shadows Into Light'     => 'Shadows Into Light',
        'Sacramento'             => 'Sacramento',
        'Shrikhand'              => 'Shrikhand',
        'Tangerine'              => 'Tangerine',
        'Ubuntu'                 => 'Ubuntu',
        'VT323'                  => 'VT323',
        'Varela Round'           => 'Varela Round',
        'Vampiro One'            => 'Vampiro One',
        'Vollkorn'               => 'Vollkorn',
        'Volkhov'                => 'Volkhov',
        'Yanone Kaffeesatz'      => 'Yanone Kaffeesatz'
    );

    // Heading Typography
    $wp_customize->add_setting( 'cinematic_videos_heading_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cinematic_videos_heading_color', array(
        'label' => __('Heading Color', 'cinematic-videos'),
        'section' => 'cinematic_videos_color_option',
        'settings' => 'cinematic_videos_heading_color',
    )));

    $wp_customize->add_setting('cinematic_videos_heading_font_family', array(
        'default'           => '',
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices',
    ));
    $wp_customize->add_control( 'cinematic_videos_heading_font_family', array(
        'section' => 'cinematic_videos_color_option',
        'label'   => __('Heading Fonts', 'cinematic-videos'),
        'type'    => 'select',
        'choices' => $cinematic_videos_font_array,
    ));

    $wp_customize->add_setting('cinematic_videos_heading_font_size',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_heading_font_size',array(
        'label' => esc_html__('Heading Font Size','cinematic-videos'),
        'section' => 'cinematic_videos_color_option',
        'setting' => 'cinematic_videos_heading_font_size',
        'type'  => 'text'
    ));

    // Paragraph Typography
    $wp_customize->add_setting( 'cinematic_videos_paragraph_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cinematic_videos_paragraph_color', array(
        'label' => __('Paragraph Color', 'cinematic-videos'),
        'section' => 'cinematic_videos_color_option',
        'settings' => 'cinematic_videos_paragraph_color',
    )));

    $wp_customize->add_setting('cinematic_videos_paragraph_font_family', array(
        'default'           => '',
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices',
    ));
    $wp_customize->add_control( 'cinematic_videos_paragraph_font_family', array(
        'section' => 'cinematic_videos_color_option',
        'label'   => __('Paragraph Fonts', 'cinematic-videos'),
        'type'    => 'select',
        'choices' => $cinematic_videos_font_array,
    ));

    $wp_customize->add_setting('cinematic_videos_paragraph_font_size',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_paragraph_font_size',array(
        'label' => esc_html__('Paragraph Font Size','cinematic-videos'),
        'section' => 'cinematic_videos_color_option',
        'setting' => 'cinematic_videos_paragraph_font_size',
        'type'  => 'text'
    ));

    // Pro Version
    $wp_customize->add_setting( 'pro_version_color_setting', array(
        'sanitize_callback' => 'cinematic_videos_customize_register'
    ));
    $wp_customize->add_control( new Cinematic_Videos_Customize_Pro_Version ( $wp_customize,'pro_version_color_setting', array(
        'section'     => 'cinematic_videos_color_option',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Customizer Options', 'cinematic-videos' ),
        'description' => esc_url( CINEMATIC_VIDEOS_URL ),
        'priority'    => 100
    )));

    //404 Page Settings
    $wp_customize->add_section('cinematic_videos_404_page_settings',array(
        'title' => esc_html__(' 404 Page Settings','cinematic-videos')
    ));

    $wp_customize->add_setting('cinematic_videos_404_page_main_heading',array(
        'default'           => __( 'Oops! Page Not Found', 'cinematic-videos' ),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_404_page_main_heading',array(
        'label' => esc_html__('404 Main Heading','cinematic-videos'),
        'section' => 'cinematic_videos_404_page_settings',
        'setting' => 'cinematic_videos_404_page_main_heading',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('cinematic_videos_404_page_content_1',array(
        'default'           => __( 'We can’t seem to find the page you’re looking for.', 'cinematic-videos' ),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_404_page_content_1',array(
        'label' => esc_html__('404 Main Content 1','cinematic-videos'),
        'section' => 'cinematic_videos_404_page_settings',
        'setting' => 'cinematic_videos_404_page_content_1',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('cinematic_videos_404_page_text_1',array(
        'default'           => __( 'It looks like nothing was found at this location.', 'cinematic-videos' ),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_404_page_text_1',array(
        'label' => esc_html__('404 Text 1','cinematic-videos'),
        'section' => 'cinematic_videos_404_page_settings',
        'setting' => 'cinematic_videos_404_page_text_1',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('cinematic_videos_404_page_content_2',array(
        'default'           => __( 'Need Help?', 'cinematic-videos' ),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_404_page_content_2',array(
        'label' => esc_html__('404 Main Content 2','cinematic-videos'),
        'section' => 'cinematic_videos_404_page_settings',
        'setting' => 'cinematic_videos_404_page_content_2',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('cinematic_videos_404_page_text_2',array(
        'default'           => __( 'Try searching for what you need below.', 'cinematic-videos' ),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_404_page_text_2',array(
        'label' => esc_html__('404 Text 2','cinematic-videos'),
        'section' => 'cinematic_videos_404_page_settings',
        'setting' => 'cinematic_videos_404_page_text_2',
        'type'  => 'text'
    ));

    // Pro Version
    $wp_customize->add_setting( 'pro_version_404_page_settings', array(
        'sanitize_callback' => 'cinematic_videos_sanitize_custom_control'
    ) );
    $wp_customize->add_control( new Cinematic_Videos_Customize_Pro_Version ( $wp_customize,
            'pro_version_404_page_settings', array(
                'section'     => 'cinematic_videos_404_page_settings',
                'type'        => 'pro_options',
                'label'       => esc_html__( 'Customizer Options', 'cinematic-videos' ),
                'description' => esc_url( CINEMATIC_VIDEOS_URL ),
                'priority'    => 100
            )
        )
    );
    
    // Header
    $wp_customize->add_section('cinematic_videos_header_settings',array(
        'title' => esc_html__('Header Settings','cinematic-videos'),
    ));

    $wp_customize->add_setting('cinematic_videos_header_phone_number',array(
        'default' => '',
        'sanitize_callback' => 'cinematic_videos_sanitize_phone_number'
    ));
    $wp_customize->add_control('cinematic_videos_header_phone_number',array(
        'label' => __('Phone Number','cinematic-videos'),
        'section' => 'cinematic_videos_header_settings',
        'setting' => 'cinematic_videos_header_phone_number',
        'type'  => 'text'
    ));

    // Pro Version
    $wp_customize->add_setting( 'pro_version_header_setting', array(
        'sanitize_callback' => 'cinematic_videos_customize_register'
    ));
    $wp_customize->add_control( new Cinematic_Videos_Customize_Pro_Version ( $wp_customize,'pro_version_header_setting', array(
        'section'     => 'cinematic_videos_header_settings',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Customizer Options', 'cinematic-videos' ),
        'description' => esc_url( CINEMATIC_VIDEOS_URL ),
        'priority'    => 100
    )));

    //Menu Settings
    $wp_customize->add_section('cinematic_videos_menu_settings',array(
        'title' => esc_html__('Menus Settings','cinematic-videos'),
    ));

    $wp_customize->add_setting('cinematic_videos_menu_font_size',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_menu_font_size',array(
        'label' => esc_html__('Menu Font Size','cinematic-videos'),
        'section' => 'cinematic_videos_menu_settings',
        'type'  => 'number'
    ));

    $wp_customize->add_setting('cinematic_videos_nav_menu_text_transform',array(
        'default'=> 'Capitalize',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices'
    ));
    $wp_customize->add_control('cinematic_videos_nav_menu_text_transform',array(
        'type' => 'radio',
        'label' => esc_html__('Menu Text Transform','cinematic-videos'),
        'choices' => array(
            'Uppercase' => __('Uppercase','cinematic-videos'),
            'Capitalize' => __('Capitalize','cinematic-videos'),
            'Lowercase' => __('Lowercase','cinematic-videos'),
        ),
        'section'=> 'cinematic_videos_menu_settings',
    ));

    $wp_customize->add_setting('cinematic_videos_nav_menu_font_weight',array(
        'default'=> '500',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_nav_menu_font_weight',array(
        'type' => 'number',
        'label' => esc_html__('Menu Font Weight','cinematic-videos'),
        'input_attrs' => array(
            'step'             => 100,
            'min'              => 100,
            'max'              => 1000,
        ),
        'section'=> 'cinematic_videos_menu_settings',
    ));

    // Pro Version
    $wp_customize->add_setting( 'pro_version_menu_setting', array(
        'sanitize_callback' => 'cinematic_videos_customize_register'
    ));
    $wp_customize->add_control( new Cinematic_Videos_Customize_Pro_Version ( $wp_customize,'pro_version_menu_setting', array(
        'section'     => 'cinematic_videos_menu_settings',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Customizer Options', 'cinematic-videos' ),
        'description' => esc_url( CINEMATIC_VIDEOS_URL ),
        'priority'    => 100
    )));

    //Slider
    $wp_customize->add_section('cinematic_videos_top_slider',array(
        'title' => esc_html__('Slider Settings','cinematic-videos'),
    ));

    $wp_customize->add_setting('cinematic_videos_slider_section_setting', array(
        'default' => true,
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'cinematic_videos_slider_section_setting',array(
        'label'          => __( 'Show Slider', 'cinematic-videos' ),
        'section'        => 'cinematic_videos_top_slider',
        'settings'       => 'cinematic_videos_slider_section_setting',
        'type'           => 'checkbox',
    )));

    for ( $cinematic_videos_count = 1; $cinematic_videos_count <= 3; $cinematic_videos_count++ ) {

        $wp_customize->add_setting( 'cinematic_videos_top_slider_page' . $cinematic_videos_count, array(
            'default'           => '',
            'sanitize_callback' => 'cinematic_videos_sanitize_dropdown_pages'
        ) );
        $wp_customize->add_control( 'cinematic_videos_top_slider_page' . $cinematic_videos_count, array(
            'label'    => __( 'Select Slide Page', 'cinematic-videos' ),
            'description' => __('Slider image size (1400 x 600)','cinematic-videos'),
            'section'  => 'cinematic_videos_top_slider',
            'type'     => 'dropdown-pages'
        ) );
    }

    $wp_customize->add_setting('cinematic_videos_slider_content_layout',array(
        'default'=> 'Left',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices'
    ));
    $wp_customize->add_control('cinematic_videos_slider_content_layout',array(
        'type' => 'radio',
        'label' => esc_html__('Slider Content Layout','cinematic-videos'),
        'choices' => array(
            'Left' => __('Left','cinematic-videos'),
            'Center' => __('Center','cinematic-videos'),
            'Right' => __('Right','cinematic-videos'),
        ),
        'section'=> 'cinematic_videos_top_slider',
    ));

    $wp_customize->add_setting('cinematic_videos_slider_excerpt_length',array(
        'sanitize_callback' => 'cinematic_videos_sanitize_number_range',
        'default'  => 20,
    ));
    $wp_customize->add_control('cinematic_videos_slider_excerpt_length',array(
        'label'       => esc_html__('Slider Excerpt Length', 'cinematic-videos'),
        'section'     => 'cinematic_videos_top_slider',
        'type'        => 'range',
        'input_attrs' => array(
            'step' => 1,
            'min'  => 1,
            'max'  => 50,
        ),
    ));

    $wp_customize->add_setting('cinematic_videos_banner_counter_number_1',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_banner_counter_number_1',array(
        'label' => esc_html__('Counter Box Heading 1','cinematic-videos'),
        'section' => 'cinematic_videos_top_slider',
        'setting' => 'cinematic_videos_banner_counter_number_1',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('cinematic_videos_banner_counter_text_1',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_banner_counter_text_1',array(
        'label' => esc_html__('Counter Box Content 1','cinematic-videos'),
        'section' => 'cinematic_videos_top_slider',
        'setting' => 'cinematic_videos_banner_counter_text_1',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('cinematic_videos_banner_counter_number_2',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_banner_counter_number_2',array(
        'label' => esc_html__('Counter Box Heading 2','cinematic-videos'),
        'section' => 'cinematic_videos_top_slider',
        'setting' => 'cinematic_videos_banner_counter_number_2',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('cinematic_videos_banner_counter_text_2',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_banner_counter_text_2',array(
        'label' => esc_html__('Counter Box Content 2','cinematic-videos'),
        'section' => 'cinematic_videos_top_slider',
        'setting' => 'cinematic_videos_banner_counter_text_2',
        'type'  => 'text'
    ));

    // Pro Version
    $wp_customize->add_setting( 'pro_version_slider_setting', array(
        'sanitize_callback' => 'cinematic_videos_customize_register'
    ));
    $wp_customize->add_control( new Cinematic_Videos_Customize_Pro_Version ( $wp_customize,'pro_version_slider_setting', array(
        'section'     => 'cinematic_videos_top_slider',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Customizer Options', 'cinematic-videos' ),
        'description' => esc_url( CINEMATIC_VIDEOS_URL ),
        'priority'    => 100
    )));

    // About Us
    $wp_customize->add_section('cinematic_videos_about_us_section',array(
        'title' => esc_html__('About Us Option','cinematic-videos'),
    ));

    $wp_customize->add_setting('cinematic_videos_about_us_section_setting', array(
        'default' => true,
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox'
    ));
    $wp_customize->add_control( new WP_Customize_Control($wp_customize,'cinematic_videos_about_us_section_setting',array(
        'label'          => __( 'Show Slider', 'cinematic-videos' ),
        'section'        => 'cinematic_videos_about_us_section',
        'settings'       => 'cinematic_videos_about_us_section_setting',
        'type'           => 'checkbox',
    )));

    $wp_customize->add_setting('cinematic_videos_about_us_left_image',array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control( new WP_Customize_Image_Control( 
    $wp_customize,'cinematic_videos_about_us_left_image',array(
        'label' => __('About Us Left Image ','cinematic-videos'),
        'section' => 'cinematic_videos_about_us_section',
        'settings' => 'cinematic_videos_about_us_left_image',
    )));

    $wp_customize->add_setting('cinematic_videos_about_us_left_image_content',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_about_us_left_image_content',array(
        'label' => esc_html__('Image Content','cinematic-videos'),
        'section' => 'cinematic_videos_about_us_section',
        'setting' => 'cinematic_videos_about_us_left_image_content',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('cinematic_videos_about_us_short_heading',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_about_us_short_heading',array(
        'label' => esc_html__('Short Heading','cinematic-videos'),
        'section' => 'cinematic_videos_about_us_section',
        'setting' => 'cinematic_videos_about_us_short_heading',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('cinematic_videos_about_us_heading',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_about_us_heading',array(
        'label' => esc_html__('Main Heading','cinematic-videos'),
        'section' => 'cinematic_videos_about_us_section',
        'setting' => 'cinematic_videos_about_us_heading',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('cinematic_videos_about_us_content',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_about_us_content',array(
        'label' => esc_html__('Main Content','cinematic-videos'),
        'section' => 'cinematic_videos_about_us_section',
        'setting' => 'cinematic_videos_about_us_content',
        'type'  => 'text'
    ));

    for ($i=1; $i <= 4; $i++) {

        $wp_customize->add_setting('cinematic_videos_about_us_list_heading'.$i,array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field'
        ));
        $wp_customize->add_control('cinematic_videos_about_us_list_heading'.$i,array(
            'label' => esc_html__('Featured Heading' ,'cinematic-videos').$i,
            'section' => 'cinematic_videos_about_us_section',
            'setting' => 'cinematic_videos_about_us_list_heading'.$i,
            'type'  => 'text'
        ));
    }

    $wp_customize->add_setting('cinematic_videos_about_us_button_text',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_about_us_button_text',array(
        'label' => esc_html__('Button Text','cinematic-videos'),
        'section' => 'cinematic_videos_about_us_section',
        'setting' => 'cinematic_videos_about_us_button_text',
        'type'  => 'text'
    ));

    $wp_customize->add_setting('cinematic_videos_about_us_button_url',array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('cinematic_videos_about_us_button_url',array(
        'label' => esc_html__('Button Url','cinematic-videos'),
        'section' => 'cinematic_videos_about_us_section',
        'setting' => 'cinematic_videos_about_us_button_url',
        'type'  => 'url'
    ));

    // Pro Version
    $wp_customize->add_setting( 'pro_version_about_setting', array(
        'sanitize_callback' => 'cinematic_videos_customize_register'
    ));
    $wp_customize->add_control( new Cinematic_Videos_Customize_Pro_Version ( $wp_customize,'pro_version_about_setting', array(
        'section'     => 'cinematic_videos_about_us_section',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Customizer Options', 'cinematic-videos' ),
        'description' => esc_url( CINEMATIC_VIDEOS_URL ),
        'priority'    => 100
    )));

    // Post Settings
     $wp_customize->add_section('cinematic_videos_post_settings',array(
        'title' => esc_html__('Post Settings','cinematic-videos'),
        'priority'   =>40,
    ));

     $wp_customize->add_setting('cinematic_videos_post_page_title',array(
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('cinematic_videos_post_page_title',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Post Page Title', 'cinematic-videos'),
        'section'     => 'cinematic_videos_post_settings',
        'description' => esc_html__('Check this box to enable title on post page.', 'cinematic-videos'),
    ));

    $wp_customize->add_setting('cinematic_videos_post_page_meta',array(
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('cinematic_videos_post_page_meta',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Post Page Meta', 'cinematic-videos'),
        'section'     => 'cinematic_videos_post_settings',
        'description' => esc_html__('Check this box to enable meta on post page.', 'cinematic-videos'),
    ));

    $wp_customize->add_setting('cinematic_videos_post_page_thumb',array(
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('cinematic_videos_post_page_thumb',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Post Page Thumbnail', 'cinematic-videos'),
        'section'     => 'cinematic_videos_post_settings',
        'description' => esc_html__('Check this box to enable thumbnail on post page.', 'cinematic-videos'),
    ));

    $wp_customize->add_setting( 'cinematic_videos_post_page_image_border_radius', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'cinematic_videos_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'cinematic_videos_post_page_image_border_radius', array(
        'label'       => esc_html__( 'Post Page Image Border Radius','cinematic-videos' ),
        'section'     => 'cinematic_videos_post_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting( 'cinematic_videos_post_page_image_box_shadow', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'cinematic_videos_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'cinematic_videos_post_page_image_box_shadow', array(
        'label'       => esc_html__( 'Post Page Image Box Shadow','cinematic-videos' ),
        'section'     => 'cinematic_videos_post_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting('cinematic_videos_post_page_content',array(
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('cinematic_videos_post_page_content',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Post Page Content', 'cinematic-videos'),
        'section'     => 'cinematic_videos_post_settings',
        'description' => esc_html__('Check this box to enable content on post page.', 'cinematic-videos'),
    ));

    $wp_customize->add_setting('cinematic_videos_post_page_excerpt_length',array(
        'sanitize_callback' => 'cinematic_videos_sanitize_number_range',
        'default'           => 30,
    ));
    $wp_customize->add_control('cinematic_videos_post_page_excerpt_length',array(
        'label'       => esc_html__('Post Page Excerpt Length', 'cinematic-videos'),
        'section'     => 'cinematic_videos_post_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ));

    $wp_customize->add_setting('cinematic_videos_post_page_excerpt_suffix',array(
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => '[...]',
    ));
    $wp_customize->add_control('cinematic_videos_post_page_excerpt_suffix',array(
        'type'        => 'text',
        'label'       => esc_html__('Post Page Excerpt Suffix', 'cinematic-videos'),
        'section'     => 'cinematic_videos_post_settings',
        'description' => esc_html__('For Ex. [...], etc', 'cinematic-videos'),
    ));

    $wp_customize->add_setting('cinematic_videos_post_page_pagination',array(
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('cinematic_videos_post_page_pagination',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Post Page Pagination', 'cinematic-videos'),
        'section'     => 'cinematic_videos_post_settings',
        'description' => esc_html__('Check this box to enable pagination on post page.', 'cinematic-videos'),
    ));

    $wp_customize->add_setting( 'cinematic_videos_blog_pagination_type', array(
        'default'           => 'blog-nav-numbers',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices'
    ));
    $wp_customize->add_control( 'cinematic_videos_blog_pagination_type', array(
        'section' => 'cinematic_videos_post_settings',
        'type' => 'select',
        'label' => __( 'Post Pagination Type', 'cinematic-videos' ),
        'choices' => array(
            'blog-nav-numbers'  => __( 'Numeric', 'cinematic-videos' ),
            'next-prev' => __( 'Older/Newer Posts', 'cinematic-videos' ),
        )
    ));

    $wp_customize->add_setting('cinematic_videos_single_post_thumb',array(
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('cinematic_videos_single_post_thumb',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Single Post Thumbnail', 'cinematic-videos'),
        'section'     => 'cinematic_videos_post_settings',
        'description' => esc_html__('Check this box to enable post thumbnail on single post.', 'cinematic-videos'),
    ));

    // Single Post Page Settings
    $wp_customize->add_setting( 'cinematic_videos_single_post_page_image_border_radius', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'cinematic_videos_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'cinematic_videos_single_post_page_image_border_radius', array(
        'label'       => esc_html__( 'Single Post Page Image Border Radius','cinematic-videos' ),
        'section'     => 'cinematic_videos_post_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting( 'cinematic_videos_single_post_page_image_box_shadow', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'cinematic_videos_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'cinematic_videos_single_post_page_image_box_shadow', array(
        'label'       => esc_html__( 'Single Post Page Image Box Shadow','cinematic-videos' ),
        'section'     => 'cinematic_videos_post_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting('cinematic_videos_single_post_meta',array(
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('cinematic_videos_single_post_meta',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Single Post Meta', 'cinematic-videos'),
        'section'     => 'cinematic_videos_post_settings',
        'description' => esc_html__('Check this box to enable single post meta such as post date, author, category, comment etc.', 'cinematic-videos'),
    ));

    $wp_customize->add_setting('cinematic_videos_single_post_title',array(
            'sanitize_callback' => 'cinematic_videos_sanitize_checkbox',
            'default'           => 1,
    ));
    $wp_customize->add_control('cinematic_videos_single_post_title',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Single Post Title', 'cinematic-videos'),
        'section'     => 'cinematic_videos_post_settings',
        'description' => esc_html__('Check this box to enable title on single post.', 'cinematic-videos'),
    ));

    $wp_customize->add_setting('cinematic_videos_single_post_page_content',array(
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('cinematic_videos_single_post_page_content',array(
        'type'        => 'checkbox',
        'label'       => esc_html__('Enable Single Post Page Content', 'cinematic-videos'),
        'section'     => 'cinematic_videos_post_settings',
        'description' => esc_html__('Check this box to enable content on single post page.', 'cinematic-videos'),
    ));

    $wp_customize->add_setting('cinematic_videos_single_post_navigation_show_hide',array(
        'default' => true,
        'sanitize_callback' => 'cinematic_videos_sanitize_checkbox'
    ));
    $wp_customize->add_control('cinematic_videos_single_post_navigation_show_hide',array(
        'type' => 'checkbox',
        'label' => __('Show / Hide Post Navigation','cinematic-videos'),
        'section' => 'cinematic_videos_post_settings',
    ));

    $wp_customize->add_setting('cinematic_videos_single_post_comment_title',array(
        'default'=> 'Leave a Reply',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_control('cinematic_videos_single_post_comment_title',array(
        'label' => __('Add Comment Title','cinematic-videos'),
        'input_attrs' => array(
        'placeholder' => __( 'Leave a Reply', 'cinematic-videos' ),
        ),
        'section'=> 'cinematic_videos_post_settings',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('cinematic_videos_single_post_comment_btn_text',array(
        'default'=> 'Post Comment',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_control('cinematic_videos_single_post_comment_btn_text',array(
        'label' => __('Add Comment Button Text','cinematic-videos'),
        'input_attrs' => array(
            'placeholder' => __( 'Post Comment', 'cinematic-videos' ),
        ),
        'section'=> 'cinematic_videos_post_settings',
        'type'=> 'text'
    ));

    // Pro Version
    $wp_customize->add_setting( 'pro_version_post_setting', array(
        'sanitize_callback' => 'cinematic_videos_customize_register'
    ));
    $wp_customize->add_control( new Cinematic_Videos_Customize_Pro_Version ( $wp_customize,'pro_version_post_setting', array(
        'section'     => 'cinematic_videos_post_settings',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Customizer Options', 'cinematic-videos' ),
        'description' => esc_url( CINEMATIC_VIDEOS_URL ),
        'priority'    => 100
    )));

    // Page Settings
    $wp_customize->add_section('cinematic_videos_page_settings',array(
        'title' => esc_html__('Page Settings','cinematic-videos'),
        'priority' => 40,
    ));

    $wp_customize->add_setting( 'cinematic_videos_single_page_sidebar_layout', array(
        'default'           => 'No Sidebar',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices'
    ));
    $wp_customize->add_control( 'cinematic_videos_single_page_sidebar_layout', array(
        'section' => 'cinematic_videos_page_settings',
        'type' => 'select',
        'label' => __( 'Single Page Sidebar Position', 'cinematic-videos' ),
        'choices' => array(
            'No Sidebar' => __( 'No Sidebar', 'cinematic-videos' ),
            'Right Side' => __( 'Right Side', 'cinematic-videos' ),
            'Left Side' => __( 'Left Side', 'cinematic-videos' ),
        )
    ));

    // Pro Version
    $wp_customize->add_setting( 'pro_version_page_setting', array(
        'sanitize_callback' => 'cinematic_videos_customize_register'
    ));
    $wp_customize->add_control( new Cinematic_Videos_Customize_Pro_Version ( $wp_customize,'pro_version_page_setting', array(
        'section'     => 'cinematic_videos_page_settings',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Customizer Options', 'cinematic-videos' ),
        'description' => esc_url( CINEMATIC_VIDEOS_URL ),
        'priority'    => 100
    )));
    
    // Footer
    $wp_customize->add_section('cinematic_videos_site_footer_section', array(
        'title' => esc_html__('Footer', 'cinematic-videos'),
    ));

    $wp_customize->add_setting('cinematic_videos_footer_bg_image',array(
        'default'   => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'cinematic_videos_footer_bg_image',array(
        'label' => __('Footer Background Image','cinematic-videos'),
        'section' => 'cinematic_videos_site_footer_section',
        'priority' => 1,
    )));

    $wp_customize->add_setting('cinematic_videos_footer_bg_image_position',array(
        'default'=> 'scroll',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices'
    ));
    $wp_customize->add_control('cinematic_videos_footer_bg_image_position',array(
        'type' => 'select',
        'label' => __('Footer Background Image Position','cinematic-videos'),
        'choices' => array(
            'fixed' => __('fixed','cinematic-videos'),
            'scroll' => __('scroll','cinematic-videos'),
        ),
        'section'=> 'cinematic_videos_site_footer_section',
    ));

    $wp_customize->add_setting('cinematic_videos_footer_widget_heading_alignment',array(
        'default' => 'Left',
        'transport' => 'refresh',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices'
    ));
    $wp_customize->add_control('cinematic_videos_footer_widget_heading_alignment',array(
        'type' => 'select',
        'label' => __('Footer Widget Heading Alignment','cinematic-videos'),
        'section' => 'cinematic_videos_site_footer_section',
        'choices' => array(
            'Left' => __('Left','cinematic-videos'),
            'Center' => __('Center','cinematic-videos'),
            'Right' => __('Right','cinematic-videos')
        ),
    ) );

    $wp_customize->add_setting('cinematic_videos_footer_widget_content_alignment',array(
        'default' => 'Left',
        'transport' => 'refresh',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices'
    ));
    $wp_customize->add_control('cinematic_videos_footer_widget_content_alignment',array(
        'type' => 'select',
        'label' => __('Footer Widget Content Alignment','cinematic-videos'),
        'section' => 'cinematic_videos_site_footer_section',
        'choices' => array(
            'Left' => __('Left','cinematic-videos'),
            'Center' => __('Center','cinematic-videos'),
            'Right' => __('Right','cinematic-videos')
        ),
    ) );

    $wp_customize->add_setting( 'cinematic_videos_footer_bg_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cinematic_videos_footer_bg_color', array(
        'label' => __('Footer Background Color', 'cinematic-videos'),
        'section' => 'cinematic_videos_site_footer_section',
        'settings' => 'cinematic_videos_footer_bg_color',
    )));

    $wp_customize->add_setting( 'cinematic_videos_footer_content_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cinematic_videos_footer_content_color', array(
        'label' => __('Footer Content Color', 'cinematic-videos'),
        'section' => 'cinematic_videos_site_footer_section',
        'settings' => 'cinematic_videos_footer_content_color',
    )));

    $wp_customize->add_setting('cinematic_videos_footer_text_setting', array(
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('cinematic_videos_footer_text_setting', array(
        'label' => __('Replace the footer text', 'cinematic-videos'),
        'section' => 'cinematic_videos_site_footer_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('cinematic_videos_copyright_content_alignment',array(
        'default' => 'Center',
        'transport' => 'refresh',
        'sanitize_callback' => 'cinematic_videos_sanitize_choices'
    ));
    $wp_customize->add_control('cinematic_videos_copyright_content_alignment',array(
        'type' => 'select',
        'label' => __('Copyright Content Alignment','cinematic-videos'),
        'section' => 'cinematic_videos_site_footer_section',
        'choices' => array(
            'Left' => __('Left','cinematic-videos'),
            'Center' => __('Center','cinematic-videos'),
            'Right' => __('Right','cinematic-videos')
        ),
    ) );

    $wp_customize->add_setting( 'cinematic_videos_copyright_text_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cinematic_videos_copyright_text_color', array(
        'label' => __('Copyright Text Color', 'cinematic-videos'),
        'section' => 'cinematic_videos_site_footer_section',
        'settings' => 'cinematic_videos_copyright_text_color',
    )));

    // Pro Version
    $wp_customize->add_setting( 'pro_version_footer_setting', array(
        'sanitize_callback' => 'cinematic_videos_customize_register'
    ));
    $wp_customize->add_control( new Cinematic_Videos_Customize_Pro_Version ( $wp_customize,'pro_version_footer_setting', array(
        'section'     => 'cinematic_videos_site_footer_section',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Customizer Options', 'cinematic-videos' ),
        'description' => esc_url( CINEMATIC_VIDEOS_URL ),
        'priority'    => 100
    )));
}
add_action('customize_register', 'cinematic_videos_customize_register');

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function cinematic_videos_customize_partial_blogname(){
    bloginfo('name');
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function cinematic_videos_customize_partial_blogdescription(){
    bloginfo('description');
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function cinematic_videos_customize_preview_js(){
    wp_enqueue_script('cinematic-videos-customizer', esc_url(get_template_directory_uri()) . '/assets/js/customizer.js', array('customize-preview'), '20151215', true);
}
add_action('customize_preview_init', 'cinematic_videos_customize_preview_js');

/*
** Load dynamic logic for the customizer controls area.
*/
function cinematic_videos_panels_js() {
    wp_enqueue_style( 'cinematic-videos-customizer-layout-css', get_theme_file_uri( '/assets/css/customizer-layout.css' ) );
    wp_enqueue_script( 'cinematic-videos-customize-layout', get_theme_file_uri( '/assets/js/customize-layout.js' ), array(), '1.2', true );
}
add_action( 'customize_controls_enqueue_scripts', 'cinematic_videos_panels_js' );