<?php
//about theme info
add_action( 'admin_menu', 'vw_blog_magazine_gettingstarted' );
function vw_blog_magazine_gettingstarted() {
	add_theme_page( esc_html__('About VW Blog Magazine', 'vw-blog-magazine'), esc_html__('Theme Demo Import', 'vw-blog-magazine'), 'edit_theme_options', 'vw_blog_magazine_guide', 'vw_blog_magazine_mostrar_guide');
}

// Add a Custom CSS file to WP Admin Area
function vw_blog_magazine_admin_theme_style() {
   wp_enqueue_style('vw-blog-magazine-custom-admin-style', esc_url(get_template_directory_uri()) . '/inc/get-started/get-started.css');
   wp_enqueue_script('vw-blog-magazine-tabs', esc_url(get_template_directory_uri()) . '/inc/getstarted/js/tab.js');
}
add_action('admin_enqueue_scripts', 'vw_blog_magazine_admin_theme_style');

//guidline for about theme
function vw_blog_magazine_mostrar_guide() { 
	//custom function about theme customizer
	$vw_blog_magazine_return = add_query_arg( array()) ;
	$vw_blog_magazine_theme = wp_get_theme( 'vw-blog-magazine' );
?>

<div class="wrap getting-started">
		<div class="getting-started__header">
	    	<div>
                <h2 class="tgmpa-notice-warning"></h2>
            </div>
			<div class="row">
				<div class="col-md-5 intro">
					<div class="pad-box">
						<h2><?php esc_html_e( 'Welcome to VW Blog Magazine ', 'vw-blog-magazine' ); ?></h2>
						
						<p class="version"><?php esc_html_e( 'Version', 'vw-blog-magazine' ); ?>: <?php echo esc_html($vw_blog_magazine_theme['Version']);?></p>
						<span class="intro__version"><?php esc_html_e( 'Congratulations! You are about to use the most easy to use and flexible WordPress theme.', 'vw-blog-magazine' ); ?>	
						</span>
    					
						<div class="powered-by">
							<p><strong><?php esc_html_e( 'Click the below run importer button to import demo content', 'vw-blog-magazine' ); ?></strong></p>
							<div class="demo-content">
							    <?php
							      /* Get Started. */
							      require get_parent_theme_file_path( '/inc/get-started/demo-content.php' );
							    ?>
							</div>  
						</div>
					</div>
				</div>
				<div class="col-md-7">
					<div class="pro-links">
				    	<a href="<?php echo esc_url( VW_BLOG_MAGAZINE_LIVE_DEMO ); ?>" target="_blank"><?php esc_html_e('Live Demo', 'vw-blog-magazine'); ?></a>
						<a href="<?php echo esc_url( VW_BLOG_MAGAZINE_BUY_NOW ); ?>" target="_blank"><?php esc_html_e('Buy Pro', 'vw-blog-magazine'); ?></a>
						<a href="<?php echo esc_url( VW_BLOG_MAGAZINE_PRO_DOC ); ?>" target="_blank"><?php esc_html_e('Pro Documentation', 'vw-blog-magazine'); ?></a>
					</div>
					<div class="install-plugins">
						<img src="<?php echo esc_url(get_template_directory_uri() . '/inc/get-started/images/vw-blog.png'); ?>" alt="" />
					</div>
				</div>
			</div>
			<h2 class="tg-docs-section intruction-title" id="section-4"><?php esc_html_e( '1) Setup VW Blog Magazine Theme', 'vw-blog-magazine' ); ?></h2>
			<div class="row">
				<div class="theme-instruction-block col-md-7">
					<div class="pad-box">
	                    <p><?php esc_html_e( 'VW Blog Magazine is an elegant, clean and sophisticated responsive WordPress theme dedicated to couples for designing beautiful engagement and wedding websites. It can also be used for anniversaries, birthday parties, showcase your romantic journey, wedding album, destination wedding, wedding website, Wedding Catering, Wedding DJ Service, Wedding Floral Service, couple, nuptial ceremony, marriage service, marriage rites, wedding planner, event coordination, bridal services, wedding photography, nuptial events, holy matrimony, bride, florist, invitation, wedding location, wedding flowers, wedding atelier, wedding planners, wedding band, Wedding Makeup Artist, Wedding Tent House, Honeymoon Planning, marriage, wedding dress shop, wedding photography, wedding planner, wedding theme, girlie, feminine blogs, Wedding Venue wedding gallery, family functions, wedding bands or for art and design website. You can design a portfolio out of it to make your journey of love all the more memorable with showcase of wedding events, party schedules, ceremony details and rsvp . It is a feature-rich theme with gorgeous layout. The very base of the theme is built on Bootstrap framework which makes the theme very handy and east to use. It is mobile-friendly, it has Four Columns layout and it is cross-browser compatible. It facilitates you to invite guests in your native language as it is translation ready, WPML compatible and has RTL Language Support. The theme is customizable to give it a personalized touch. You can use banners and sliders to make the site more impressive. It has user-friendly interface for smooth navigation. It is made SEO-friendly to get higher rank for your site. With social media icons, you can reach your friends and relatives in just few clicks. The theme is optimized for faster speed to give good user experience. It has various sections and custom post types to organise your content in variety of ways.', 'vw-blog-magazine' ); ?><p><br>
						<ol>
							<li><?php esc_html_e( 'Start','vw-blog-magazine'); ?> <a target="_blank" href="<?php echo esc_url( admin_url('customize.php') ); ?>"><?php esc_html_e( 'Customizing','vw-blog-magazine'); ?></a> <?php esc_html_e( 'your website.','vw-blog-magazine'); ?> </li>
							<li><?php esc_html_e( 'VW Blog Magazine','vw-blog-magazine'); ?> <a target="_blank" href="<?php echo esc_url( VW_BLOG_MAGAZINE_FREE_THEME_DOC ); ?>"><?php esc_html_e( 'Documentation','vw-blog-magazine'); ?></a> </li>
						</ol>
                    </div>
              	</div>
				<div class="col-md-5">
					<div class="pad-box">
              			<img class="logo" src="<?php echo esc_url(get_template_directory_uri()); ?>/screenshot.png" alt="" />
              		 </div> 
              	</div>
            </div>
			<div class="col-md-12 text-block">
					<h2 class="dashboard-install-title"><?php esc_html_e( '2) Premium Theme Information.','vw-blog-magazine'); ?></h2>
					<div class="row">
						<div class="col-md-7">
							<img src="<?php echo esc_url(get_template_directory_uri() . '/inc/get-started/images/responsive1.png'); ?>" alt="">
							<div class="pad-box">
								<h3><?php esc_html_e( 'Pro Theme Description','vw-blog-magazine'); ?></h3>
	                    		<p class="pad-box-p"><?php esc_html_e( 'This aesthetically polished, clean, stunning and elegant premium WordPress wedding theme is an absolute beauty to work on. The theme is built for couples to design a beautiful site for their engagement and wedding although it can also be used for other functions like birthday parties, anniversaries and family gatherings. You can either use it to invite people or craft a beautiful portfolio out of it to show memorable journey of your love to family and friends. Built to design wedding website, it does not require any coding knowledge and couples with no programming background can use it as efficiently as webmasters can. This premium wedding theme caters hassle-free navigation giving a good user experience. Its interface is very much interactive. The use of warm colors and stylish fonts along with beautiful images will excite viewers to come to your function with full enthusiasm.', 'vw-blog-magazine' ); ?><p>
	                    	</div>
						</div>
						<div class="col-md-5 install-plugin-right">
							<div class="pad-box">								
								<h3><?php esc_html_e( 'Pro Theme Features','vw-blog-magazine'); ?></h3>
								<div class="dashboard-install-benefit">
									<ul>
										<li><?php esc_html_e( 'Theme options using customizer API','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Responsive design','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Favicon, logo, title, and tagline customization','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Advanced color options and color pallets','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( '100+ font family options','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'RTL & translation ready','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Simple menu option','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Support to add custom CSS/JS','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'SEO friendly','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Pagination option','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Compatible with different WordPress famous plugins like contact form 7','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Enable-Disable options on all sections','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Well sanitized as per WordPress standards.','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Responsive Layout for All Devices','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Footer customization options','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Fully integrated with the latest font awesome','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Background image option','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Custom Page Templates','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Featured product images, HD images, and video display','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Make posts about the firms news, events, achievements, and so on.','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Allow To Set Site Title, Tagline, Logo','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Left and right sidebar','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Sticky post & comment threads','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Parallax image-background section','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Custom backgrounds, colors, headers, logo & menu','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Customizable home page','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Full-Width template','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Footer widgets & editor style','vw-blog-magazine'); ?></li>
										<li><?php esc_html_e( 'Gallery, banner & post type plugin functionality','vw-blog-magazine'); ?></li>			
										<li><?php esc_html_e( 'Woo Commerce compatible','vw-blog-magazine'); ?></li>	
										<li><?php esc_html_e( 'Multiple inner page templates','vw-blog-magazine'); ?></li>			
										<li><?php esc_html_e( 'Advance social media feature','vw-blog-magazine'); ?></li>				
									</ul>
								</div>
							</div>
						</div>
				</div>
			</div>
		</div>
		<div class="dashboard__blocks">
			<div class="row">
				<div class="col-md-3">
					<h3><?php esc_html_e( 'Get Support','vw-blog-magazine'); ?></h3>
					<ol>
						<li><a target="_blank" href="<?php echo esc_url( VW_BLOG_MAGAZINE_SUPPORT ); ?>"><?php esc_html_e( 'Free Theme Support','vw-blog-magazine'); ?></a></li>
						<li><a target="_blank" href="<?php echo esc_url( VW_BLOG_MAGAZINE_PRO_SUPPORT ); ?>"><?php esc_html_e( 'Premium Theme Support','vw-blog-magazine'); ?></a></li>
					</ol>
				</div>

				<div class="col-md-3">
					<h3><?php esc_html_e( 'Getting Started','vw-blog-magazine'); ?></h3>
					<ol>
						<li><?php esc_html_e( 'Start','vw-blog-magazine'); ?> <a target="_blank" href="<?php echo esc_url( admin_url('customize.php') ); ?>"><?php esc_html_e( 'Customizing','vw-blog-magazine'); ?></a> <?php esc_html_e( 'your website.','vw-blog-magazine'); ?> </li>
					</ol>
				</div>
				<div class="col-md-3">
					<h3><?php esc_html_e( 'Help Docs','vw-blog-magazine'); ?></h3>
					<ol>
						<li><a target="_blank" href="<?php echo esc_url( VW_BLOG_MAGAZINE_FREE_THEME_DOC ); ?>"><?php esc_html_e( 'Free Theme Documentation','vw-blog-magazine'); ?></a></li>
						<li><a target="_blank" href="<?php echo esc_url( VW_BLOG_MAGAZINE_PRO_DOC ); ?>"><?php esc_html_e( 'Premium Theme Documentation','vw-blog-magazine'); ?></a></li>
					</ol>
				</div>
				<div class="col-md-3">
					<h3><?php esc_html_e( 'Buy Premium','vw-blog-magazine'); ?></h3>
					<ol>
						<a href="<?php echo esc_url( VW_BLOG_MAGAZINE_BUY_NOW ); ?>" target="_blank"><?php esc_html_e('Buy Pro', 'vw-blog-magazine'); ?></a>
					</ol>
				</div>
			</div>
		</div>
</div>
<?php } ?>