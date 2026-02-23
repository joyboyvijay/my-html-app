<?php
/**
 * Displays featured image header
 *
 * @package Cinematic Videos
 */
?>

<div class="featured-header-image">
    <img src="<?php the_post_thumbnail_url( 'cinematic-videos-featured-header-image' ); ?>">
    <div class="bg-gradient">
        <header class="entry-header centered">
            <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
        </header>
    </div>
</div>