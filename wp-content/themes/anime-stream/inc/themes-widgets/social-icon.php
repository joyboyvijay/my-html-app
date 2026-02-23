<?php
/**
 * Custom Social Widget
 */

class Anime_Stream_Social_Widget extends WP_Widget {
	
	function __construct() {
		parent::__construct(
			'Anime_Stream_Social_Widget',
			__('VW Social Icon', 'anime-stream'),
			array( 'description' => __( 'Widget for Social icons section', 'anime-stream' ), ) 
		);
	}

	public function widget( $anime_stream_args, $anime_stream_instance ) { ?>
		<div class="widget">
			<?php
			$anime_stream_title = isset( $anime_stream_instance['title'] ) ? $anime_stream_instance['title'] : '';
			$anime_stream_facebook = isset( $anime_stream_instance['facebook'] ) ? $anime_stream_instance['facebook'] : '';
			$anime_stream_twitter = isset( $anime_stream_instance['twitter'] ) ? $anime_stream_instance['twitter'] : '';
			$anime_stream_instagram = isset( $anime_stream_instance['instagram'] ) ? $anime_stream_instance['instagram'] : '';
			$anime_stream_youtube = isset( $anime_stream_instance['youtube'] ) ? $anime_stream_instance['youtube'] : '';
			$anime_stream_dribbal = isset( $anime_stream_instance['dribbal'] ) ? $anime_stream_instance['dribbal'] : '';
			$anime_stream_linkedin = isset( $anime_stream_instance['linkedin'] ) ? $anime_stream_instance['linkedin'] : '';
			$anime_stream_pinterest = isset( $anime_stream_instance['pinterest'] ) ? $anime_stream_instance['pinterest'] : '';
			$anime_stream_tumblr = isset( $anime_stream_instance['tumblr'] ) ? $anime_stream_instance['tumblr'] : '';
			

	        echo '<div class="custom-social-icons">';

	        if(!empty($anime_stream_title) ){ ?><h3 class="custom_title"><?php echo esc_html($anime_stream_title); ?></h3><?php } ?>
	        <?php if(!empty($anime_stream_facebook) ){ ?><p class="mb-0"><a class="custom_facebook fff" target= "_blank" href="<?php echo esc_url($anime_stream_facebook); ?>"><i class="fab fa-facebook-f"></i><span class="screen-reader-text"><?php esc_html_e( 'Facebook','anime-stream' );?></span></a></p><?php } ?>

	        <?php if(!empty($anime_stream_twitter) ){ ?><p class="mb-0"><a class="custom_twitter" target= "_blank" href="<?php echo esc_url($anime_stream_twitter); ?>"><i class="fa-brands fa-x-twitter"></i><span class="screen-reader-text"><?php esc_html_e( 'Twitter','anime-stream' );?></span></a></p><?php } ?>
	        
	        <?php if(!empty($anime_stream_instagram) ){ ?><p class="mb-0"><a class="custom_instagram" target= "_blank" href="<?php echo esc_url($anime_stream_instagram); ?>"><i class="fab fa-instagram"></i><span class="screen-reader-text"><?php esc_html_e( 'Instagram','anime-stream' );?></span></a></p><?php } ?>

	        <?php if(!empty($anime_stream_youtube) ){ ?><p class="mb-0"><a class="custom_youtube" target= "_blank" href="<?php echo esc_url($anime_stream_youtube); ?>"><i class="fab fa-youtube"></i><span class="screen-reader-text"><?php esc_html_e( 'Youtube','anime-stream' );?></span></a></p><?php } ?>

	        <?php if(!empty($anime_stream_dribbal) ){ ?><p class="mb-0"><a class="custom_dribbal" target= "_blank" href="<?php echo esc_url($anime_stream_dribbal); ?>"><i class="fa-solid fa-basketball"></i><span class="screen-reader-text"><?php esc_html_e( 'Dribbal','anime-stream' );?></span></a></p><?php } ?>

	        <?php if(!empty($anime_stream_linkedin) ){ ?><p class="mb-0"><a class="custom_linkedin" target= "_blank" href="<?php echo esc_url($anime_stream_linkedin); ?>"><i class="fab fa-linkedin-in"></i><span class="screen-reader-text"><?php esc_html_e( 'Linkedin','anime-stream' );?></span></a></p><?php } ?>
	        

	        <?php if(!empty($anime_stream_pinterest) ){ ?><p class="mb-0"><a class="custom_pinterest" target= "_blank" href="<?php echo esc_url($anime_stream_pinterest); ?>"><i class="fab fa-pinterest-p"></i><span class="screen-reader-text"><?php esc_html_e( 'Pinterest','anime-stream' );?></span></a></p><?php } ?>
	        

	        <?php if(!empty($anime_stream_tumblr) ){ ?><p class="mb-0"><a class="custom_tumblr" target= "_blank" href="<?php echo esc_url($anime_stream_tumblr); ?>"><i class="fab fa-tumblr"></i><span class="screen-reader-text"><?php esc_html_e( 'Tumblr','anime-stream' );?></span></a></p><?php } ?>

	        <?php echo '</div>';
			?>
		</div>
		<?php
	}
	
	// Widget Backend 
	public function form( $anime_stream_instance ) {

		$anime_stream_title= ''; $anime_stream_facebook = ''; $anime_stream_twitter = ''; $anime_stream_linkedin = '';  $anime_stream_pinterest = '';$anime_stream_tumblr = ''; $anime_stream_instagram = ''; $anime_stream_youtube = ''; 

		$anime_stream_title = isset( $anime_stream_instance['title'] ) ? $anime_stream_instance['title'] : '';
		$anime_stream_facebook = isset( $anime_stream_instance['facebook'] ) ? $anime_stream_instance['facebook'] : '';
		$anime_stream_instagram = isset( $anime_stream_instance['instagram'] ) ? $anime_stream_instance['instagram'] : '';
		$anime_stream_twitter = isset( $anime_stream_instance['twitter'] ) ? $anime_stream_instance['twitter'] : '';
		$anime_stream_youtube = isset( $anime_stream_instance['youtube'] ) ? $anime_stream_instance['youtube'] : '';
		$anime_stream_dribbal = isset( $anime_stream_instance['dribbal'] ) ? $anime_stream_instance['dribbal'] : '';
		$anime_stream_linkedin = isset( $anime_stream_instance['linkedin'] ) ? $anime_stream_instance['linkedin'] : '';
		$anime_stream_pinterest = isset( $anime_stream_instance['pinterest'] ) ? $anime_stream_instance['pinterest'] : '';
		$anime_stream_tumblr = isset( $anime_stream_instance['tumblr'] ) ? $anime_stream_instance['tumblr'] : '';
		
		?>
		<p>
        <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:','anime-stream'); ?></label>
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($anime_stream_title); ?>">
    	</p>
		<p>
		<label for="<?php echo esc_attr($this->get_field_id('facebook')); ?>"><?php esc_html_e('Facebook:','anime-stream'); ?></label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('facebook')); ?>" name="<?php echo esc_attr($this->get_field_name('facebook')); ?>" type="text" value="<?php echo esc_attr($anime_stream_facebook); ?>">
		</p>
		<p>
		<label for="<?php echo esc_attr($this->get_field_id('twitter')); ?>"><?php esc_html_e('Twitter:','anime-stream'); ?></label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('twitter')); ?>" name="<?php echo esc_attr($this->get_field_name('twitter')); ?>" type="text" value="<?php echo esc_attr($anime_stream_twitter); ?>">
		</p>
		<p>
		<label for="<?php echo esc_attr($this->get_field_id('instagram')); ?>"><?php esc_html_e('Instagram:','anime-stream'); ?></label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('instagram')); ?>" name="<?php echo esc_attr($this->get_field_name('instagram')); ?>" type="text" value="<?php echo esc_attr($anime_stream_instagram); ?>">
		</p>
		<p>
		<label for="<?php echo esc_attr($this->get_field_id('youtube')); ?>"><?php esc_html_e('Youtube:','anime-stream'); ?></label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('youtube')); ?>" name="<?php echo esc_attr($this->get_field_name('youtube')); ?>" type="text" value="<?php echo esc_attr($anime_stream_youtube); ?>">
		</p>
		<label for="<?php echo esc_attr($this->get_field_id('dribbal')); ?>"><?php esc_html_e('Dribbal:','anime-stream'); ?></label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('dribbal')); ?>" name="<?php echo esc_attr($this->get_field_name('dribbal')); ?>" type="text" value="<?php echo esc_attr($anime_stream_dribbal); ?>">
		</p>

		<label for="<?php echo esc_attr($this->get_field_id('linkedin')); ?>"><?php esc_html_e('Linkedin:','anime-stream'); ?></label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('linkedin')); ?>" name="<?php echo esc_attr($this->get_field_name('linkedin')); ?>" type="text" value="<?php echo esc_attr($anime_stream_linkedin); ?>">
		</p>
		<p>
		
		<label for="<?php echo esc_attr($this->get_field_id('pinterest')); ?>"><?php esc_html_e('Pinterest:','anime-stream'); ?></label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('pinterest')); ?>" name="<?php echo esc_attr($this->get_field_name('pinterest')); ?>" type="text" value="<?php echo esc_attr($anime_stream_pinterest); ?>">
		</p>
		<p>
		<label for="<?php echo esc_attr($this->get_field_id('tumblr')); ?>"><?php esc_html_e('Tumblr:','anime-stream'); ?></label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('tumblr')); ?>" name="<?php echo esc_attr($this->get_field_name('tumblr')); ?>" type="text" value="<?php echo esc_attr($anime_stream_tumblr); ?>">
		</p>
		<p>
		
		<?php 
	}
	
	public function update( $anime_stream_new_instance, $anime_stream_old_instance ) {
		$anime_stream_instance = array();
		$anime_stream_instance['title'] = (!empty($anime_stream_new_instance['title']) ) ? strip_tags($anime_stream_new_instance['title']) : '';	
        $anime_stream_instance['facebook'] = (!empty($anime_stream_new_instance['facebook']) ) ? esc_url_raw($anime_stream_new_instance['facebook']) : '';
        $anime_stream_instance['twitter'] = (!empty($anime_stream_new_instance['twitter']) ) ? esc_url_raw($anime_stream_new_instance['twitter']) : '';
        $anime_stream_instance['instagram'] = (!empty($anime_stream_new_instance['instagram']) ) ? esc_url_raw($anime_stream_new_instance['instagram']) : '';
        $anime_stream_instance['youtube'] = (!empty($anime_stream_new_instance['youtube']) ) ? esc_url_raw($anime_stream_new_instance['youtube']) : '';
        $anime_stream_instance['dribbal'] = (!empty($anime_stream_new_instance['dribbal']) ) ? esc_url_raw($anime_stream_new_instance['dribbal']) : '';
        $anime_stream_instance['linkedin'] = (!empty($anime_stream_new_instance['linkedin']) ) ? esc_url_raw($anime_stream_new_instance['linkedin']) : '';
        $anime_stream_instance['pinterest'] = (!empty($anime_stream_new_instance['pinterest']) ) ? esc_url_raw($anime_stream_new_instance['pinterest']) : '';
        $anime_stream_instance['tumblr'] = (!empty($anime_stream_new_instance['tumblr']) ) ? esc_url_raw($anime_stream_new_instance['tumblr']) : '';
		return $anime_stream_instance;
	}
}

function anime_stream_custom_load_widget() {
	register_widget( 'Anime_Stream_Social_Widget' );
}
add_action( 'widgets_init', 'anime_stream_custom_load_widget' );