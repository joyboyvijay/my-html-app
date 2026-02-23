<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Cinematic Videos
 */

$cinematic_videos_post_page_title =  get_theme_mod( 'cinematic_videos_post_page_title', 1 );
$cinematic_videos_post_page_content =  get_theme_mod( 'cinematic_videos_post_page_content', 1 );
?>

<?php
  $cinematic_videos_content = apply_filters( 'the_content', get_the_content() );
  $cinematic_videos_audio = false;

  // Only get audio from the content if a playlist isn't present.
  if ( false === strpos( $cinematic_videos_content, 'wp-playlist-script' ) ) {
    $cinematic_videos_audio = get_media_embedded_in_content( $cinematic_videos_content, array( 'audio' ) );
  }
?>
    <article id="post-<?php the_ID(); ?>" <?php post_class('article-box'); ?>>
      <?php
        if ( ! is_single() ) {
          // If not a single post, highlight the audio file.
          if ( ! empty( $cinematic_videos_audio ) ) {
            foreach ( $cinematic_videos_audio as $cinematic_videos_audio_html ) {
              echo '<div class="entry-audio">';
                echo $cinematic_videos_audio_html;
              echo '</div><!-- .entry-audio -->';
            }
          };
        };
      ?>
      <div class="serv-cont">
        <div class="meta-info-box my-2">
          <span class="entry-author"><?php esc_html_e('BY','cinematic-videos'); ?> <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' )) ); ?>"><?php the_author(); ?></a></span>
          <?php if ($cinematic_videos_post_page_title == 1 ) {?>
            <?php the_title('<h3 class="entry-title pb-3"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h3>');?>
          <?php }?>
          <?php if ($cinematic_videos_post_page_content == 1 ) {?>
            <p><?php echo wp_trim_words( get_the_content(), esc_attr(get_theme_mod('cinematic_videos_post_page_excerpt_length', 30)) ); ?><?php echo esc_html(get_theme_mod('cinematic_videos_post_page_excerpt_suffix','[...]')); ?></p>
          <?php }?>
          <a href="<?php the_permalink(); ?>" class="btn-text"><?php esc_html_e('Read More','cinematic-videos'); ?></a>
        </div>
      </div>
    </article>