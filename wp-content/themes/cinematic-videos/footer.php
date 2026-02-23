<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Cinematic Videos
 */
?>

		<footer id="colophon" class="site-footer border-top">
		    <div class="container">
		    	<div class="footer-column">
		    		<div class="row">
		    			<div class="col-lg-3 col-md-3 col-sm-6 col-12">
				          	<?php if (is_active_sidebar('cinematic-videos-footer1')) : ?>
		                        <?php dynamic_sidebar('cinematic-videos-footer1'); ?>
		                    <?php else : ?>
		                        <aside id="search" class="widget" role="complementary" aria-label="firstsidebar">
		                            <h5 class="widget-title"><?php esc_html_e( 'About Us', 'cinematic-videos' ); ?></h5>
		                            <div class="textwidget">
		                            	<p><?php esc_html_e( 'Nam malesuada nulla nisi, ut faucibus magna congue nec. Ut libero tortor, tempus at auctor in, molestie at nisi. In enim ligula, consequat eu feugiat a.', 'cinematic-videos' ); ?></p>
		                            </div>
		                        </aside>
		                    <?php endif; ?>
				        </div>
				        <div class="col-lg-3 col-md-3 col-sm-6 col-12">
				            <?php if (is_active_sidebar('cinematic-videos-footer2')) : ?>
		                        <?php dynamic_sidebar('cinematic-videos-footer2'); ?>
		                    <?php else : ?>
		                        <aside id="pages" class="widget">
		                            <h5 class="widget-title"><?php esc_html_e( 'Useful Links', 'cinematic-videos' ); ?></h5>
		                            <ul class="mt-4">
		                            	<li><?php esc_html_e( 'Home', 'cinematic-videos' ); ?></li>
		                            	<li><?php esc_html_e( 'Tournaments', 'cinematic-videos' ); ?></li>
		                            	<li><?php esc_html_e( 'Reviews', 'cinematic-videos' ); ?></li>
		                            	<li><?php esc_html_e( 'About Us', 'cinematic-videos' ); ?></li>
		                            </ul>
		                        </aside>
		                    <?php endif; ?>
				        </div>
				        <div class="col-lg-3 col-md-3 col-sm-6 col-12">
				            <?php if (is_active_sidebar('cinematic-videos-footer3')) : ?>
		                        <?php dynamic_sidebar('cinematic-videos-footer3'); ?>
		                    <?php else : ?>
		                        <aside id="pages" class="widget">
		                            <h5 class="widget-title"><?php esc_html_e( 'Information', 'cinematic-videos' ); ?></h5>
		                            <ul class="mt-4">
		                            	<li><?php esc_html_e( 'FAQ', 'cinematic-videos' ); ?></li>
		                            	<li><?php esc_html_e( 'Site Maps', 'cinematic-videos' ); ?></li>
		                            	<li><?php esc_html_e( 'Privacy Policy', 'cinematic-videos' ); ?></li>
		                            	<li><?php esc_html_e( 'Contact Us', 'cinematic-videos' ); ?></li>
		                            </ul>
		                        </aside>
		                    <?php endif; ?>
				        </div>
				        <div class="col-lg-3 col-md-3 col-sm-6 col-12">
				            <?php if (is_active_sidebar('cinematic-videos-footer4')) : ?>
		                        <?php dynamic_sidebar('cinematic-videos-footer4'); ?>
		                    <?php else : ?>
		                        <aside id="pages" class="widget">
		                            <h5 class="widget-title"><?php esc_html_e( 'Get In Touch', 'cinematic-videos' ); ?></h5>
		                            <ul class="mt-4">
		                            	<li><?php esc_html_e( 'Via Carlo Montù 78', 'cinematic-videos' ); ?><br><?php esc_html_e( '22021 Bellagio CO, Italy', 'cinematic-videos' ); ?></li>
		                            	<li><?php esc_html_e( '+11 6254 7855', 'cinematic-videos' ); ?></li>
		                            	<li><?php esc_html_e( 'support@example.com', 'cinematic-videos' ); ?></li>
		                            </ul>
		                        </aside>
		                    <?php endif; ?>
				        </div>
				    </div>
				</div>
		    	<?php if (get_theme_mod('cinematic_videos_show_hide_copyright', true)) {?>
			        <div class="site-info">
			            <div class="footer-menu-left">
			            	<?php  if( ! get_theme_mod('cinematic_videos_footer_text_setting') ){ ?>
							    <a target="_blank" href="<?php echo esc_url('https://wordpress.org/', 'cinematic-videos' ); ?>">
									<?php
									/* translators: %s: CMS name, i.e. WordPress. */
									printf( esc_html__( 'Proudly powered by %s', 'cinematic-videos' ), 'WordPress' );
									?>
							    </a>
							    <span class="sep me-1"> | </span>

							    <span>
							    	<a target="_blank" href="<?php echo esc_url( 'https://www.themagnifico.net/products/free-video-wordpress-theme'); ?>">
						              	<?php
						                /* translators: 1: Theme name,  */
						                printf( esc_html__( ' %1$s ', 'cinematic-videos' ),'Cinematic WordPress Theme' );
						              	?>
					              	</a>
						          	<?php
						              /* translators: 1: Theme author. */
						              printf( esc_html__( 'by %1$s.', 'cinematic-videos' ),'TheMagnifico'  );
						            ?>
			        			</span>
							<?php }?>
							<?php echo esc_html(get_theme_mod('cinematic_videos_footer_text_setting')); ?>
			            </div>
			        </div>
				<?php } ?>
			    <?php if (get_theme_mod('cinematic_videos_scroll_hide', true)) {?>
			    	<a id="button"><?php esc_html_e('TOP','cinematic-videos'); ?></a>
			    <?php } ?>
		    </div>
		</footer>
	</div>
</div>

<?php wp_footer(); ?>

</body>
</html>