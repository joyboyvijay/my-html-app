<?php
/* Add to Dashboard main menu */
function anime_stream_gettingstarted() {
    add_menu_page(
        esc_html__( 'Anime Stream', 'anime-stream' ), // Page title
        esc_html__( 'Anime Stream', 'anime-stream' ), // Menu title
        'manage_options',                            // Capability
        'anime_stream_guide',                        // Menu slug
        'anime_stream_mostrar_guide',                // Callback
        get_template_directory_uri() . '/inc/getstart/images/menu-icon.svg', // Image icon
        59                                           // Position
    );
}
add_action( 'admin_menu', 'anime_stream_gettingstarted' );

// Add a Custom CSS file to WP Admin Area
function anime_stream_admin_theme_style() {
	wp_enqueue_style('anime-stream-custom-admin-style', esc_url(get_template_directory_uri()) . '/inc/getstart/getstart.css');
	wp_enqueue_script('anime-stream-tabs', esc_url(get_template_directory_uri()) . '/inc/getstart/js/tab.js');

	// Admin notice code START
	wp_register_script('anime-stream-notice', esc_url(get_template_directory_uri()) . '/inc/getstart/js/notice.js', array('jquery'), time(), true);
	wp_enqueue_script('anime-stream-notice');
	// Admin notice code END
}
add_action('admin_enqueue_scripts', 'anime_stream_admin_theme_style');

//guidline for about theme
function anime_stream_mostrar_guide() { 
	//custom function about theme customizer
	$anime_stream_return = add_query_arg( array()) ;
	$anime_stream_theme = wp_get_theme( 'anime-stream' );
?>

<div class="wrapper-info">
	<div class="tab-sec">
    	
    	<div class="tab">
    		<button class="tablinks" onclick="anime_stream_open_tab(event, 'theme_offer')"><?php esc_html_e( 'Demo Import', 'anime-stream' ); ?></button>
			<button class="tablinks" onclick="anime_stream_open_tab(event, 'lite_theme')"><?php esc_html_e( 'Setup With Customizer', 'anime-stream' ); ?></button>
			<button class="tablinks" onclick="anime_stream_open_tab(event, 'theme_pro')"><?php esc_html_e( 'Get Premium', 'anime-stream' ); ?></button>
  			<button class="tablinks" onclick="anime_stream_open_tab(event, 'free_pro')"><?php esc_html_e( 'Free VS Premium', 'anime-stream' ); ?></button>
  			<button class="tablinks" onclick="anime_stream_open_tab(event, 'get_bundle')"><?php esc_html_e( 'WP Theme Bundle', 'anime-stream' ); ?></button>
		</div>

		<?php 
			$anime_stream_plugin_custom_css = '';
			if(class_exists('Ibtana_Visual_Editor_Menu_Class')){
				$anime_stream_plugin_custom_css ='display: block';
			}
		?>

		<div id="theme_offer" class="tabcontent open">
			<div class="demo-content">
				<div class="demo-text">
					<?php 
					/* Get Started. */ 
					require get_parent_theme_file_path( '/inc/getstart/demo-content.php' );
				 	?>
				</div>
				
			 	<img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/responsive.png" alt="" class="resp-img" />
			</div> 	
		</div>
		<div id="lite_theme" class="tabcontent">
			<div class="lite-theme-tab" style="<?php echo esc_attr($anime_stream_plugin_custom_css); ?>">
				<h3><?php esc_html_e( 'Anime Stream', 'anime-stream' ); ?></h3>
				<hr class="h3hr">
				<p><?php esc_html_e('The Anime Stream theme is a dynamic and feature-rich template designed specifically for anime enthusiasts, anime bloggers, anime fans, anime reviewers, anime content creators, and streaming website owners who want to build a high-quality anime streaming platform. Perfect for fans who want to watch anime online, this theme offers a sleek and modern design that caters to all major anime genres including shonen, shojo, romance, horror, action, fantasy, and slice of life. Whether you’re showcasing anime trailers, streaming anime episodes, embedding anime videos, or creating a comprehensive anime watch list, this theme adapts perfectly to your content. Built for anime websites, it integrates seamlessly with plugins like WPStream, VdoCipher, and VideoPress, giving users the ability to embed subbed anime, English dubbed anime, anime movies, anime TV shows, or even 4K anime streams with ease. Anime bloggers and reviewers can also benefit from SEO-optimized layouts, anime rating systems, review sections, anime grids, and support for video plugins that enhance engagement. This makes it an excellent Crunchyroll alternative or companion to platforms like Funimation, HIDIVE, or Netflix anime. Its visual appeal lies in its dark-themed layout, anime-inspired typography, hover effects, and playlist-style video organization, making it ideal for a professional anime streaming website. Whether you’re building an anime database, launching an anime fan site, anime archive, anime watch hub, or managing anime forums and communities, this theme provides everything needed to run a smooth, engaging, and visually rich anime streaming platform.','anime-stream'); ?></p>
				<div class="lite-info">
					<div class="col-left-inner">
				  		<h4><?php esc_html_e( 'Theme Documentation', 'anime-stream' ); ?></h4>
						<p><?php esc_html_e( 'If you need any assistance regarding setting up and configuring the Theme, our documentation is there.', 'anime-stream' ); ?></p>
						<div class="info-link">
							<a href="<?php echo esc_url( ANIME_STREAM_FREE_THEME_DOC ); ?>" target="_blank"> <?php esc_html_e( 'Documentation', 'anime-stream' ); ?></a>
						</div>
						<hr>
						<h4><?php esc_html_e('Theme Customizer', 'anime-stream'); ?></h4>
						<p> <?php esc_html_e('To begin customizing your website, start by clicking "Customize".', 'anime-stream'); ?></p>
						<div class="info-link">
							<a target="_blank" href="<?php echo esc_url( admin_url('customize.php') ); ?>"><?php esc_html_e('Customizing', 'anime-stream'); ?></a>
						</div>
						<hr>
						<h4><?php esc_html_e('Having Trouble, Need Support?', 'anime-stream'); ?></h4>
						<p> <?php esc_html_e('Our dedicated team is well prepared to help you out in case of queries and doubts regarding our theme.', 'anime-stream'); ?></p>
						<div class="info-link">
							<a href="<?php echo esc_url( ANIME_STREAM_SUPPORT ); ?>" target="_blank"><?php esc_html_e('Support Forum', 'anime-stream'); ?></a>
						</div>
						<hr>
						<h4><?php esc_html_e('Reviews & Testimonials', 'anime-stream'); ?></h4>
						<p> <?php esc_html_e('All the features and aspects of this WordPress Theme are phenomenal. I\'d recommend this theme to all.', 'anime-stream'); ?></p>
						<div class="info-link">
							<a href="<?php echo esc_url( ANIME_STREAM_REVIEW ); ?>" target="_blank"><?php esc_html_e('Reviews', 'anime-stream'); ?></a>
						</div>

						<div class="link-customizer">
							<h4><?php esc_html_e( 'Link to customizer', 'anime-stream' ); ?></h4>
							<div class="first-row">
								<div class="row-box">
									<div class="row-box1">
										<span class="dashicons dashicons-buddicons-buddypress-logo"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[control]=custom_logo') ); ?>" target="_blank"><?php esc_html_e('Upload your logo','anime-stream'); ?></a>
									</div>
									<div class="row-box2">
										<span class="dashicons dashicons-category"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[section]=anime_stream_top_bar') ); ?>" target="_blank"><?php esc_html_e('Header','anime-stream'); ?></a>
									</div>
								</div>

								<div class="row-box">
									<div class="row-box1">
										<span class="dashicons dashicons-slides"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[section]=anime_stream_slider_section') ); ?>" target="_blank"><?php esc_html_e('Slider Settings','anime-stream'); ?></a>
									</div>
									<div class="row-box2">
										<span class="dashicons dashicons-category"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[section]=anime_stream_top_charts_section') ); ?>" target="_blank"><?php esc_html_e('Top Charts Section','anime-stream'); ?></a>
									</div>
								</div>
							
								<div class="row-box">
									<div class="row-box1">
										<span class="dashicons dashicons-category"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[section]=anime_stream_right_sidebar_section') ); ?>" target="_blank"><?php esc_html_e('Right Sidebar Section','anime-stream'); ?></a>
									</div>
									<div class="row-box2">
										<span class="dashicons dashicons-menu"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[panel]=nav_menus') ); ?>" target="_blank"><?php esc_html_e('Menus','anime-stream'); ?></a>
									</div>
								</div>
								
								<div class="row-box">
									<div class="row-box1">
										<span class="dashicons dashicons-admin-generic"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[section]=anime_stream_left_right') ); ?>" target="_blank"><?php esc_html_e('General Settings','anime-stream'); ?></a>
									</div>
									<div class="row-box2">
										<span class="dashicons dashicons-format-gallery"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[section]=anime_stream_post_settings') ); ?>" target="_blank"><?php esc_html_e('Post settings','anime-stream'); ?></a>
									</div>
								</div>

								<div class="row-box">
									<div class="row-box1">
										<span class="dashicons dashicons-screenoptions"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[panel]=widgets') ); ?>" target="_blank"><?php esc_html_e('Footer Widget','anime-stream'); ?></a>
									</div>
									<div class="row-box2">
										<span class="dashicons dashicons-text-page"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[section]=anime_stream_footer') ); ?>" target="_blank"><?php esc_html_e('Footer Text','anime-stream'); ?></a>
									</div>
								</div>
							</div>
						</div>
				  	</div>
					<div class="col-right-inner">
						<h4 class="page-template"><?php esc_html_e('How to set up Home Page Template','anime-stream'); ?></h4>
						<p><?php esc_html_e('Follow these instructions to setup Home page.','anime-stream'); ?></p>
	                  	<p><span class="strong"><?php esc_html_e('1. Create a new page :','anime-stream'); ?></span><?php esc_html_e(' Go to ','anime-stream'); ?>
						  	<b><?php esc_html_e(' Dashboard >> Pages >> Add New Page','anime-stream'); ?></b></p>
	                  	<p><?php esc_html_e('Name it as "Home" then select the template "Custom Home Page".','anime-stream'); ?></p>
	                  	<img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/home-page-template.png" alt="" />
	                  	<p><span class="strong"><?php esc_html_e('2. Set the front page:','anime-stream'); ?></span><?php esc_html_e(' Go to ','anime-stream'); ?>
						  	<b><?php esc_html_e(' Settings >> Reading ','anime-stream'); ?></b></p>
					  	<p><?php esc_html_e('Select the option of Static Page, now select the page you created to be the homepage, while another page to be your default page.','anime-stream'); ?></p>
	                  	<img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/set-front-page.png" alt="" />
	                  	<p><?php esc_html_e(' Once you are done with setup, then follow the','anime-stream'); ?> <a class="doc-links" href="<?php echo esc_url( ANIME_STREAM_FREE_THEME_DOC ); ?>" target="_blank"><?php esc_html_e('Documentation','anime-stream'); ?></a></p>
				  	</div>

				</div>
			  	
			</div>
		</div>

		<div id="theme_pro" class="tabcontent">		  	
			<div class="pro-info">
				<div class="col-left-pro">
					<h3><?php esc_html_e( 'Premium Theme Information', 'anime-stream' ); ?></h3>
					<hr class="h3hr">
			    	<p><?php esc_html_e('The Anime WordPress Theme is a professionally designed, responsive theme crafted specifically for anime fans, content creators, and streaming platforms. Whether you\'re managing an anime blog, anime fan site, or launching a full-fledged anime streaming platform, this theme provides an elegant and functional foundation. It supports HD and 4K anime stream capabilities with built-in anime video plugin compatibility for seamless playback of subbed anime, dubbed anime, and anime with subtitles. The layout is retina-ready, mobile-optimized, and designed to attract viewers interested in watching anime online, anime movies, or the latest episodes. You can also organize anime content by genres like shonen, shojo, slice of life, and action anime. Perfect for sites looking to stream anime legally, the theme also integrates well with Crunchyroll alternatives like HIDIVE, Funimation, and Netflix Anime. With interactive elements like anime forums, live chat, and rating modules, it’s more than just a theme it’s your complete anime streaming ecosystem.','anime-stream'); ?></p>
			    	<div class="pro-links">
				    	<a href="<?php echo esc_url( ANIME_STREAM_LIVE_DEMO ); ?>" target="_blank" class="demo-btn"><?php esc_html_e('Live Demo', 'anime-stream'); ?></a>
						<a href="<?php echo esc_url( ANIME_STREAM_BUY_NOW ); ?>" target="_blank" class="prem-btn"><?php esc_html_e('Buy Premium', 'anime-stream'); ?></a>
						<a href="<?php echo esc_url( ANIME_STREAM_PRO_DOC ); ?>" target="_blank" class="doc-btn"><?php esc_html_e('Documentation', 'anime-stream'); ?></a>
					</div>
			    </div>
			    <div class="col-right-pro scroll-image-wrapper">
			    	<img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/pro-theme.jpg" alt="" class="pro-img" />		    	
			    </div>
			</div>		    
		</div>

		<div id="free_pro" class="tabcontent">
		  	<div class="featurebox">
			    <h3><?php esc_html_e( 'Theme Features', 'anime-stream' ); ?></h3>
				<hr class="h3hr">
				<div class="table-image">
					<table class="tablebox">
						<thead>
							<tr>
								<th><?php esc_html_e('Features', 'anime-stream'); ?></th>
								<th><?php esc_html_e('Free Themes', 'anime-stream'); ?></th>
								<th><?php esc_html_e('Premium Themes', 'anime-stream'); ?></th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td><?php esc_html_e('Theme Customization', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Responsive Design', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Logo Upload', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Social Media Links', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Banner Settings', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Template Pages', 'anime-stream'); ?></td>
								<td class="table-img"><?php esc_html_e('3', 'anime-stream'); ?></td>
								<td class="table-img"><?php esc_html_e('10', 'anime-stream'); ?></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Home Page Template', 'anime-stream'); ?></td>
								<td class="table-img"><?php esc_html_e('1', 'anime-stream'); ?></td>
								<td class="table-img"><?php esc_html_e('1', 'anime-stream'); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Theme sections', 'anime-stream'); ?></td>
								<td class="table-img"><?php esc_html_e('2', 'anime-stream'); ?></td>
								<td class="table-img"><?php esc_html_e('13', 'anime-stream'); ?></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Contact us Page Template / Support Templates', 'anime-stream'); ?></td>
								<td class="table-img">0</td>
								<td class="table-img"><?php esc_html_e('1', 'anime-stream'); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Blog Templates & Layout', 'anime-stream'); ?></td>
								<td class="table-img">0</td>
								<td class="table-img"><?php esc_html_e('3(Full width/Left/Right Sidebar)', 'anime-stream'); ?></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Page Templates & Layout', 'anime-stream'); ?></td>
								<td class="table-img">0</td>
								<td class="table-img"><?php esc_html_e('3(Left/Right Sidebar)', 'anime-stream'); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Color Pallete For Particular Sections', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Global Color Option', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Section Reordering', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Demo Importer', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Allow To Set Site Title, Tagline, Logo', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Enable Disable Options On All Sections, Logo', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Full Documentation', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Latest WordPress Compatibility', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Support 3rd Party Plugins', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Secure and Optimized Code', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Exclusive Functionalities', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Section Enable / Disable', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Section Google Font Choices', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Video Gallery', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Simple & Mega Menu Option', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Support to add custom CSS / JS ', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Shortcodes', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Custom Background, Colors, Header, Logo & Menu', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Premium Membership', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Budget Friendly Value', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Priority Error Fixing', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Custom Feature Addition', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('All Access Theme Pass', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Seamless Customer Support', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Anime Stream ', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Detail Services', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('About Business Page', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Team Member Page', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Project Description Page', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Support Page', 'anime-stream'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td></td>
								<td class="table-img"></td>
								<td class="update-link"><a href="<?php echo esc_url( ANIME_STREAM_BUY_NOW ); ?>" target="_blank"><?php esc_html_e('Upgrade to Pro', 'anime-stream'); ?></a></td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>

		<div id="get_bundle" class="tabcontent">	
			<div class="bundle-info">
				<div class="col-left-pro">
			   		<h3><?php esc_html_e( 'WP Theme Bundle', 'anime-stream' ); ?></h3>
			   		<hr class="h3hr">
			    	<p><?php esc_html_e('Enhance your website effortlessly with our WP Theme Bundle. Get access to 400+ premium WordPress themes and 5+ powerful plugins, all designed to meet diverse business needs. Enjoy seamless integration with any plugins, ultimate customization flexibility, and regular updates to keep your site current and secure. Plus, benefit from our dedicated customer support, ensuring a smooth and professional web experience.','anime-stream'); ?></p>
			    	<div class="feature">
			    		<h4><?php esc_html_e( 'Features:', 'anime-stream' ); ?></h4>
			    		<p><img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/tick.png" alt="" /><?php esc_html_e('400+ Premium Themes & 5+ Plugins.', 'anime-stream'); ?></p>
			    		<p><img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/tick.png" alt="" /><?php esc_html_e('Seamless Integration.', 'anime-stream'); ?></p>
			    		<p><img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/tick.png" alt="" /><?php esc_html_e('Customization Flexibility.', 'anime-stream'); ?></p>
			    		<p><img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/tick.png" alt="" /><?php esc_html_e('Regular Updates.', 'anime-stream'); ?></p>
			    		<p><img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/tick.png" alt="" /><?php esc_html_e('Dedicated Support.', 'anime-stream'); ?></p>
			    	</div>
			    	<p><?php esc_html_e('Upgrade now and give your website the professional edge it deserves, all at an unbeatable price of $99!', 'anime-stream'); ?></p>
			    	<div class="pro-links">
						<a href="<?php echo esc_url( ANIME_STREAM_THEME_BUNDLE_BUY_NOW ); ?>" target="_blank" class="bundle-buy"><?php esc_html_e('Get Bundle', 'anime-stream'); ?></a>
						<a href="<?php echo esc_url( ANIME_STREAM_THEME_BUNDLE_DOC ); ?>" target="_blank" class="bundle-doc"><?php esc_html_e('Documentation', 'anime-stream'); ?></a>
					</div>
			   	</div>
			   	<div class="col-right-pro scroll-image-wrapper">
			    	<img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/bundle.jpg" alt="" />
			   	</div>
			</div>	  	
		   			    
		</div>
	</div>
	<div class="coupen-code-section">
		<div class="sshot-section">
			<div class="sshot-inner">
				<h2><?php esc_html_e( 'Welcome To Anime Stream,', 'anime-stream' ); ?> </h2>
				<div class="on-pro">
					<span class="version"><?php esc_html_e( 'Version', 'anime-stream' ); ?>: <?php echo esc_html($anime_stream_theme['Version']);?></span>
					<span class="coupon-code"><?php esc_html_e('Get 20% Of On Pro Theme-Use Code: ','anime-stream'); ?><span class="code-highlight"><?php esc_html_e('VWPRO20','anime-stream'); ?></span>
				</div>
		    	<p><?php esc_html_e('All Our Wordpress Themes Are Modern, Minimalist, 100% Responsive, Seo-Friendly,Feature-Rich, And Multipurpose That Best Suit Designers, Bloggers And Other Professionals Who Are Working In The Creative Fields.','anime-stream'); ?></p>
		    	<div class="btn-section">
			    	<div class="proo-links">
				    	<a href="<?php echo esc_url( ANIME_STREAM_LIVE_DEMO ); ?>" target="_blank" class="demo-btn"><?php esc_html_e('Live Demo', 'anime-stream'); ?></a>
						<a href="<?php echo esc_url( ANIME_STREAM_BUY_NOW ); ?>" target="_blank" class="prem-btn"><?php esc_html_e('Buy Premium', 'anime-stream'); ?></a>
						<a href="<?php echo esc_url( ANIME_STREAM_PRO_DOC ); ?>" target="_blank" class="doc-btn"><?php esc_html_e('Documentation', 'anime-stream'); ?></a>						
					</div>
			    </div>
			</div>
	    	<div class="bundle-banner">
	    		<div class="bundle-img">
	    			<img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/bundle-notice.png" alt="" />
	    		</div>
	    		<div class="bundle-text">
		  			<h2><?php esc_html_e('WP THEME BUNDLE','anime-stream'); ?></h2>
					<h4><?php esc_html_e('Get Access to 400+ Premium WordPress Themes At Just $99','anime-stream'); ?></h4>
					<div class="bundle-button">
			  			<a href="<?php echo esc_url( 'https://www.vwthemes.com/discount/FREEBREF?redirect=/products/wp-theme-bundle'); ?>" target="_blank"><?php esc_html_e('Get 10% OFF On Bundle', 'anime-stream'); ?></a>
			  		</div>
		  		</div>
		  		
	    	</div>
	    </div>
	    <div class="coupen-section">
	    	<div class="logo-section">
			  	<img src="<?php echo esc_url(get_template_directory_uri()); ?>/screenshot.png" alt="" />
		  	</div>
		  	<div class="logo-right">	
		  		<div class="logo-text">
		  			<h2><?php esc_html_e('GET PRO','anime-stream'); ?></h2>
					<h4><?php esc_html_e('20% Off','anime-stream'); ?></h4>
		  		</div>						
			</div>
	    </div>
	</div>
      
</div>

<?php } ?>