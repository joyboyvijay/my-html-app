<?php
/**
 * Displays main header
 *
 * @package Cinematic Videos
 */
?>

<?php
$cinematic_videos_sticky_header = get_theme_mod('cinematic_videos_sticky_header');
    $cinematic_videos_data_sticky = "false";
    if ($cinematic_videos_sticky_header) {
    $cinematic_videos_data_sticky = "true";
    }
?>
<div class="main-header text-center text-md-start" data-sticky="<?php echo esc_attr($cinematic_videos_data_sticky); ?>">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-5 col-sm-6 col-12 logo-box align-self-center">
                <div class="navbar-brand ">
                    <?php if ( has_custom_logo() ) : ?>
                        <div class="site-logo"><?php the_custom_logo(); ?></div>
                    <?php endif; ?>
                    <?php $cinematic_videos_blog_info = get_bloginfo( 'name' ); ?>
                        <?php if ( ! empty( $cinematic_videos_blog_info ) ) : ?>
                            <?php if ( is_front_page() && is_home() ) : ?>
                                <?php if( get_theme_mod('cinematic_videos_logo_title_text',true) != ''){ ?>
                                    <h1 class="site-title py-2"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
                                <?php } ?>
                            <?php else : ?>
                                <?php if( get_theme_mod('cinematic_videos_logo_title_text',true) != ''){ ?>
                                    <p class="site-title "><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
                                <?php } ?>
                            <?php endif; ?>
                        <?php endif; ?>
                        <?php
                            $cinematic_videos_description = get_bloginfo( 'description', 'display' );
                            if ( $cinematic_videos_description || is_customize_preview() ) :
                        ?>
                        <?php if( get_theme_mod('cinematic_videos_theme_description',false) != ''){ ?>
                            <p class="site-description pb-2"><?php echo esc_html($cinematic_videos_description); ?></p>
                        <?php } ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6 col-md-1 col-sm-6 col-4 align-self-center">
                <div class="header-box">
                    <?php get_template_part('template-parts/navigation/nav'); ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-8 align-self-center header-btn text-end">
                <?php if( get_theme_mod('cinematic_videos_header_phone_number') != ''){ ?>
                    <div class="head-btn">
                        <a href="tell:<?php echo esc_attr(get_theme_mod('cinematic_videos_header_phone_number')); ?>"><i class="fas fa-phone me-3"></i><?php echo esc_html(get_theme_mod('cinematic_videos_header_phone_number')); ?></a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
