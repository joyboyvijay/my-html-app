<?php

/**
* Get started notice
*/

//  Plugin Activation Start
if (!function_exists('movie_rating_blog_is_plugin_installed')) {
    function movie_rating_blog_is_plugin_installed($plugin_slug)
    {
        $plugin_path = WP_PLUGIN_DIR . '/' . $plugin_slug;
        return file_exists($plugin_path);
    }
}
if (!function_exists('movie_rating_blog_is_plugin_activated')) {
    function movie_rating_blog_is_plugin_activated($plugin_slug)
    {
        return is_plugin_active($plugin_slug);
    }
}

// Hook into a custom action when the button is clicked
add_action('wp_ajax_movie_rating_blog_install_and_activate_plugins', 'movie_rating_blog_install_and_activate_plugins');
add_action('wp_ajax_nopriv_movie_rating_blog_install_and_activate_plugins', 'movie_rating_blog_install_and_activate_plugins');
add_action('wp_ajax_movie_rating_blog_rplugin_activation', 'movie_rating_blog_rplugin_activation');
add_action('wp_ajax_nopriv_movie_rating_blog_rplugin_activation', 'movie_rating_blog_rplugin_activation');

// Function to install and activate the plugins

function check_plugin_installed_status($pugin_slug, $plugin_file)
{
    return file_exists(ABSPATH . 'wp-content/plugins/' . $pugin_slug . '/' . $plugin_file) ? true : false;
}

/* Check if plugin is activated */


function check_plugin_active_status($pugin_slug, $plugin_file)
{
    return is_plugin_active($pugin_slug . '/' . $plugin_file) ? true : false;
}

require_once(ABSPATH . 'wp-admin/includes/plugin-install.php');
require_once(ABSPATH . 'wp-admin/includes/file.php');
require_once(ABSPATH . 'wp-admin/includes/misc.php');
require_once(ABSPATH . 'wp-admin/includes/class-wp-upgrader.php');
// Helper function to check if all recommended plugins are installed and activated
function movie_rating_blog_all_plugins_active() {
    $recommended_plugins = array(
        array(
            'name' => __( 'Mosaic Gallery Advanced Gallery', 'movie-rating-blog' ),
            'slug' => 'mosaic-gallery-advanced-gallery',
            'file' => 'mosaic-image-gallery.php'
        ),
        array(
            'name' => __( 'WooCommerce', 'movie-rating-blog' ),
            'slug' => 'woocommerce',
            'file' => 'woocommerce.php'
        )
    );

    foreach ($recommended_plugins as $plugin) {
        $plugin_slug = $plugin['slug'];
        $plugin_file = $plugin['file'];

        // Check if the plugin is active
        if (!is_plugin_active($plugin_slug . '/' . $plugin_file)) {
            return false; // If any plugin is not active, return false
        }
    }

    return true; // All plugins are active
}

class Silent_Skin extends WP_Upgrader_Skin {
    public function header() {}
    public function footer() {}
    public function feedback($string, ...$args) {}
    public function error($errors) {}
    public function before() {}
    public function after() {}
}

// Function to install and activate plugins
function movie_rating_blog_install_and_activate_plugins() {
    if (!current_user_can('manage_options')) {
        return;
    }
    check_ajax_referer('movie_rating_blog_welcome_nonce', 'nonce');

    // Define the recommended plugins
    $recommended_plugins = array(
        array(
            'name' => __( 'Mosaic Gallery Advanced Gallery', 'movie-rating-blog' ),
            'slug' => 'mosaic-gallery-advanced-gallery',
            'file' => 'mosaic-image-gallery.php'
        ),
        array(
            'name' => __( 'WooCommerce', 'movie-rating-blog' ),
            'slug' => 'woocommerce',
            'file' => 'woocommerce.php'
        )
    );

    set_transient('install_and_activate_progress', array(), MINUTE_IN_SECONDS * 10);

    require_once(ABSPATH . 'wp-admin/includes/plugin-install.php');
    require_once(ABSPATH . 'wp-admin/includes/file.php');
    require_once(ABSPATH . 'wp-admin/includes/misc.php');
    require_once(ABSPATH . 'wp-admin/includes/class-wp-upgrader.php');

    foreach ($recommended_plugins as $plugin) {
        $plugin_slug = $plugin['slug'];
        $plugin_file = $plugin['file'];
        $plugin_name = $plugin['name'];

        // Check if the plugin is active
        if (is_plugin_active($plugin_slug . '/' . $plugin_file)) {
            update_install_and_activate_progress($plugin_name, 'Already Active');
            continue;
        }

        // Check if the plugin is installed but not active
        if (is_movie_rating_blog_plugin_installed($plugin_slug)) {
            $activate = activate_plugin($plugin_slug . '/' . $plugin_file);
            if (is_wp_error($activate)) {
                update_install_and_activate_progress($plugin_name, 'Error');
                continue;
            }
            update_install_and_activate_progress($plugin_name, 'Activated');
            continue;
        }

        // Plugin is not installed or activated, proceed with installation
        update_install_and_activate_progress($plugin_name, 'Installing');

        $api = plugins_api('plugin_information', array('slug' => $plugin_slug, 'fields' => array('sections' => false)));
        if (is_wp_error($api)) {
            update_install_and_activate_progress($plugin_name, 'Error');
            continue;
        }

        $upgrader = new Plugin_Upgrader(new Silent_Skin());
        $install = $upgrader->install($api->download_link);

        if ($install) {
            $activate = activate_plugin($plugin_slug . '/' . $plugin_file);
            if (is_wp_error($activate)) {
                update_install_and_activate_progress($plugin_name, 'Error');
                continue;
            }
            update_install_and_activate_progress($plugin_name, 'Activated');
            continue;
        } else {
            update_install_and_activate_progress($plugin_name, 'Error');
        }
    }
    delete_transient('install_and_activate_progress');
    if (ob_get_length()) ob_clean();

    header('Content-Type: application/json; charset=utf-8');
    $redirect_url = admin_url('themes.php?page=movie-rating-blog-guide-page');
    echo json_encode([
        'success' => true,
        'data' => [
            'redirect_url' => $redirect_url,
        ],
    ]);

    wp_die();
}

// Function to check if a plugin is installed
function is_movie_rating_blog_plugin_installed($plugin_slug) {
    $installed_plugins = get_plugins();
    foreach ($installed_plugins as $path => $details) {
        if (strpos($path, $plugin_slug) === 0) {
            return true;
        }
    }
    return false;
}

// Function to update the installation progress
function update_install_and_activate_progress($plugin_name, $status) {
    $progress = get_transient('install_and_activate_progress');
    $progress[] = array('plugin' => $plugin_name, 'status' => $status);
    set_transient('install_and_activate_progress', $progress, MINUTE_IN_SECONDS * 10);
}

// Dismiss function for AJAX request
add_action('wp_ajax_movie_rating_blog_dismissed_notice_handler', 'movie_rating_blog_ajax_notice_dismiss_function');

function movie_rating_blog_ajax_notice_dismiss_function() {
    if (!wp_verify_nonce($_POST['wpnonce'], 'movie_rating_blog_welcome_nonce')) {
        wp_send_json_error('Invalid nonce');
        exit;
    }
    
    if (isset($_POST['type'])) {
        $type = sanitize_text_field(wp_unslash($_POST['type']));
        update_option('dismissed-' . $type, true);
        wp_send_json_success('Notice dismissed');
    } else {
        wp_send_json_error('Type not set');
    }
}
//  Plugin Activation End

function movie_rating_blog_deprecated_hook_admin_notice() {
        // Check if it's been dismissed...
        if ( ! get_option('dismissed-get_started', FALSE ) ) {
        $current_screen = get_current_screen();
			if ($current_screen->id !== 'appearance_page_movie-rating-blog-guide-page') {
         $movie_rating_blog_comments_theme = wp_get_theme(); ?>
            <div class="movie-rating-blog-notice-wrapper updated notice notice-get-started-class is-dismissible notice-info" data-notice="get_started">
			<div class="movie-rating-blog-notice">
				<div class="movie-rating-blog-notice-content">
					<div class="movie-rating-blog-notice-heading">
						<h2><?php esc_html_e('Thanks For Installing ','movie-rating-blog'); ?><?php echo esc_html( $movie_rating_blog_comments_theme ); ?> <?php esc_html_e('Theme','movie-rating-blog'); ?></h2>
					<p><?php 
                    /* translators: %s: theme name */
                    printf(esc_html__("%s is now installed and ready to use. We've provide some links to get you started.", 'movie-rating-blog'), $movie_rating_blog_comments_theme ); ?></p>
					</div>
					<div class="diplay-flex-btn">
						<a class="button button-primary button-primary theme-install" id="install-activate-button" href="#"><?php _e('GET STARTED', 'movie-rating-blog'); ?></a>
						<a class="button button-primary" target="_blank" href="<?php echo esc_url( MOVIE_RATINIG_BLOG_BUY_NOW ); ?>"><?php echo esc_html__('GO TO PREMIUM','movie-rating-blog'); ?></a>
					</div>
				</div>
				<div class="movie-rating-blog-notice-img">
					<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/notification.png'); ?>" alt="<?php esc_attr_e('logo', 'movie-rating-blog'); ?>">
				</div>
			</div>
		</div>
        <?php }
	}
}

add_action( 'admin_notices', 'movie_rating_blog_deprecated_hook_admin_notice' );

// After switching theme, reset dismissed notice option
add_action('after_switch_theme', 'movie_rating_blog_after_switch_theme');
function movie_rating_blog_after_switch_theme() {
    update_option('dismissed-get_started', FALSE);
}

function movie_rating_blog_admin_enqueue_scripts() {
	wp_enqueue_style( 'movie-rating-blog-admin-style', esc_url( get_template_directory_uri() ).'/assets/css/main.css' );
    wp_localize_script( 'movie-rating-blog-admin-script', 'movie_rating_blog_ajax_object',
        array( 'ajax_url' => admin_url( 'admin-ajax.php' ) )
    );
}
add_action( 'admin_enqueue_scripts', 'movie_rating_blog_admin_enqueue_scripts' );

add_action( 'admin_menu', 'movie_rating_blog_getting_started' );
function movie_rating_blog_getting_started() {
	add_theme_page( esc_html__('Get Started', 'movie-rating-blog'), esc_html__('Get Started', 'movie-rating-blog'), 'edit_theme_options', 'movie-rating-blog-guide-page', 'movie_rating_blog_test_guide');
}

if ( ! defined( 'MOVIE_RATINIG_BLOG_DOCS_FREE' ) ) {
define('MOVIE_RATINIG_BLOG_DOCS_FREE',__('https://demo.misbahwp.com/docs/movie-rating-blog-free-docs/','movie-rating-blog'));
}
if ( ! defined( 'MOVIE_RATINIG_BLOG_DOCS_PRO' ) ) {
define('MOVIE_RATINIG_BLOG_DOCS_PRO',__('https://demo.misbahwp.com/docs/movie-rating-blog-pro-docs/','movie-rating-blog'));
}
if ( ! defined( 'MOVIE_RATINIG_BLOG_BUY_NOW' ) ) {
define('MOVIE_RATINIG_BLOG_BUY_NOW',__('https://www.misbahwp.com/products/movie-blog-wordpress-theme','movie-rating-blog'));
}
if ( ! defined( 'MOVIE_RATINIG_BLOG_SUPPORT_FREE' ) ) {
define('MOVIE_RATINIG_BLOG_SUPPORT_FREE',__('https://wordpress.org/support/theme/movie-rating-blog','movie-rating-blog'));
}
if ( ! defined( 'MOVIE_RATINIG_BLOG_REVIEW_FREE' ) ) {
define('MOVIE_RATINIG_BLOG_REVIEW_FREE',__('https://wordpress.org/support/theme/movie-rating-blog/reviews/#new-post','movie-rating-blog'));
}
if ( ! defined( 'MOVIE_RATINIG_BLOG_DEMO_PRO' ) ) {
define('MOVIE_RATINIG_BLOG_DEMO_PRO',__('https://demo.misbahwp.com/movie-rating-blog/','movie-rating-blog'));
}
if( ! defined( 'MOVIE_RATING_BLOG_THEME_BUNDLE' ) ) {
define('MOVIE_RATING_BLOG_THEME_BUNDLE',__('https://www.misbahwp.com/products/wordpress-bundle','movie-rating-blog'));
}

function movie_rating_blog_test_guide() { ?>
	<?php $movie_rating_blog_theme = wp_get_theme(); ?>

	<div class="wrap" id="main-page">
		<div id="lefty">
			<div id="admin_links">
				<a href="<?php echo esc_url( MOVIE_RATINIG_BLOG_DOCS_FREE ); ?>" target="_blank" class="blue-button-1"><?php esc_html_e( 'Documentation', 'movie-rating-blog' ) ?></a>
				<a href="<?php echo esc_url( admin_url('customize.php') ); ?>" id="customizer" target="_blank"><?php esc_html_e( 'Customize', 'movie-rating-blog' ); ?> </a>
				<a class="blue-button-1" href="<?php echo esc_url( MOVIE_RATINIG_BLOG_SUPPORT_FREE ); ?>" target="_blank" class="btn3"><?php esc_html_e( 'Support', 'movie-rating-blog' ) ?></a>
				<a class="blue-button-2" href="<?php echo esc_url( MOVIE_RATINIG_BLOG_REVIEW_FREE ); ?>" target="_blank" class="btn4"><?php esc_html_e( 'Review', 'movie-rating-blog' ) ?></a>
			</div>
			<div id="description">
				<h3><?php esc_html_e('Welcome! Thank you for choosing ','movie-rating-blog'); ?><?php echo esc_html( $movie_rating_blog_theme ); ?>  <span><?php esc_html_e('Version: ', 'movie-rating-blog'); ?><?php echo esc_html($movie_rating_blog_theme['Version']);?></span></h3>
				<img class="img_responsive" style="width: 100%;" src="<?php echo esc_url( $movie_rating_blog_theme->get_screenshot() ); ?>" />
				<div id="description-insidee">
					<?php
						$movie_rating_blog_theme = wp_get_theme();
						echo wp_kses_post( apply_filters( 'misbah_theme_description', esc_html( $movie_rating_blog_theme->get( 'Description' ) ) ) );
					?>
				</div>
			</div>
		</div>

		<div id="righty">
			<div class="postboxx donate">
				<h3 class="hndle"><?php esc_html_e( 'Upgrade to Premium', 'movie-rating-blog' ); ?></h3>
				<div class="insidee">
					<p><?php esc_html_e('Discover upgraded pro features with premium version click to upgrade.','movie-rating-blog'); ?></p>
					<div id="admin_pro_links">
						<a class="blue-button-2" href="<?php echo esc_url( MOVIE_RATINIG_BLOG_BUY_NOW ); ?>" target="_blank"><?php esc_html_e( 'Go Pro', 'movie-rating-blog' ); ?></a>
						<a class="blue-button-1" href="<?php echo esc_url( MOVIE_RATINIG_BLOG_DEMO_PRO ); ?>" target="_blank"><?php esc_html_e( 'Live Demo', 'movie-rating-blog' ) ?></a>
						<a class="blue-button-2" href="<?php echo esc_url( MOVIE_RATINIG_BLOG_DOCS_PRO ); ?>" target="_blank"><?php esc_html_e( 'Pro Docs', 'movie-rating-blog' ) ?></a>
					</div>
				</div>
				<h3 class="hndle bundle"><?php esc_html_e( 'Get All Themes', 'movie-rating-blog' ); ?></h3>
				<div class="insidee theme-bundle">
					<img width="100%" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/bundle-image.png' ); ?>" alt="<?php esc_attr_e('WordPress Bundle', 'movie-rating-blog'); ?>">
					<p class="offer"><?php esc_html_e('Get 100+ Perfect WordPress Theme In A Single Package at just $89."','movie-rating-blog'); ?></p>
					<p class="coupon"><?php esc_html_e('Get Our Theme Pack of 100+ WordPress Themes At 15% Off','movie-rating-blog'); ?><span class="coupon-code"><?php esc_html_e('"Bundleup15"','movie-rating-blog'); ?></span></p>
					<div id="admin_pro_linkss">
						<a class="blue-button-1" href="<?php echo esc_url( MOVIE_RATING_BLOG_THEME_BUNDLE ); ?>" target="_blank"><?php esc_html_e( 'Buy All Themes - $89', 'movie-rating-blog' ) ?></a>
					</div>
				</div>
				<div class="d-table">
			    <ul class="d-column">
			      <li class="feature"><?php esc_html_e('Features','movie-rating-blog'); ?></li>
			      <li class="free"><?php esc_html_e('Pro','movie-rating-blog'); ?></li>
			      <li class="plus"><?php esc_html_e('Free','movie-rating-blog'); ?></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('24hrs Priority Support','movie-rating-blog'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-yes"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Advance Posttype','movie-rating-blog'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Section Reordering','movie-rating-blog'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Enable / Disable Option','movie-rating-blog'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-yes"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Multiple Sections','movie-rating-blog'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Advance Color Pallete','movie-rating-blog'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Advance Widgets','movie-rating-blog'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-yes"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Page Templates','movie-rating-blog'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Advance Typography','movie-rating-blog'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Section Background Image / Color ','movie-rating-blog'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>
	  		</div>
			</div>
		</div>
	</div>
<?php } ?>