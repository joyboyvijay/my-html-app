<?php
/**
 * Custom About us Widget
 */

class Anime_Stream_About_Widget extends WP_Widget {
	function __construct() {
		parent::__construct(
			'Anime_Stream_About_Widget',
			__('VW About us', 'anime-stream'),
			array( 'description' => __( 'Widget for about us section in sidebar', 'anime-stream' ), ) 
		);
	}
	
	public function widget( $anime_stream_args, $anime_stream_instance ) {
		?>
		<aside class="widget">
			<?php
			$anime_stream_title = isset( $anime_stream_instance['title'] ) ? $anime_stream_instance['title'] : '';
			$anime_stream_author = isset( $anime_stream_instance['author'] ) ? $anime_stream_instance['author'] : '';
			$anime_stream_designation = isset( $anime_stream_instance['designation'] ) ? $anime_stream_instance['designation'] : '';
			$anime_stream_description = isset( $anime_stream_instance['description'] ) ? $anime_stream_instance['description'] : '';
			$anime_stream_read_more_url = isset( $anime_stream_instance['read_more_url'] ) ? $anime_stream_instance['read_more_url'] : '';
			$anime_stream_read_more_text = isset( $anime_stream_instance['read_more_text'] ) ? $anime_stream_instance['read_more_text'] : '';
			$anime_stream_upload_image = isset( $anime_stream_instance['upload_image'] ) ? $anime_stream_instance['upload_image'] : '';

	        echo '<div class="custom-about-us">';
	        if(!empty($anime_stream_title) ){ ?><h3 class="custom_title"><?php echo esc_html($anime_stream_title); ?></h3><?php } ?>
		        <?php if($anime_stream_upload_image): ?>
	      			<img src="<?php echo esc_url($anime_stream_upload_image); ?>" alt="">
				<?php endif; ?>
				<?php if(!empty($anime_stream_author) ){ ?><p class="custom_author"><?php echo esc_html($anime_stream_author); ?></p><?php } ?>
				<?php if(!empty($anime_stream_designation) ){ ?><p class="custom_designation"><?php echo esc_html($anime_stream_designation); ?></p><?php } ?>
		        <?php if(!empty($anime_stream_description) ){ ?><p class="custom_desc"><?php echo esc_html($anime_stream_description); ?></p><?php } ?>
		        <?php if(!empty($anime_stream_read_more_url) ){ ?><div class="more-button"><a class="custom_read_more" href="<?php echo esc_url($anime_stream_read_more_url); ?>"><?php if(!empty($anime_stream_read_more_text) ){ ?><?php echo esc_html($anime_stream_read_more_text); ?><?php } ?></a></div><?php } ?>
	        <?php echo '</div>';
			?>
		</aside>
		<?php
	}
	
	// Widget Backend 
	public function form( $anime_stream_instance ) {	

		$anime_stream_title= ''; $anime_stream_author = ''; $anime_stream_designation = ''; $anime_stream_description= ''; $anime_stream_read_more_text = ''; $anime_stream_read_more_url = ''; $anime_stream_upload_image = '';

		$anime_stream_title = isset( $anime_stream_instance['title'] ) ? $anime_stream_instance['title'] : '';
		$anime_stream_author = isset( $anime_stream_instance['author'] ) ? $anime_stream_instance['author'] : '';
		$anime_stream_designation = isset( $anime_stream_instance['designation'] ) ? $anime_stream_instance['designation'] : '';
		$anime_stream_description = isset( $anime_stream_instance['description'] ) ? $anime_stream_instance['description'] : '';
		$anime_stream_read_more_url = isset( $anime_stream_instance['read_more_url'] ) ? $anime_stream_instance['read_more_url'] : '';
		$anime_stream_read_more_text = isset( $anime_stream_instance['read_more_text'] ) ? $anime_stream_instance['read_more_text'] : '';
		$anime_stream_upload_image = isset( $anime_stream_instance['upload_image'] ) ? $anime_stream_instance['upload_image'] : '';
	?>
		<p>
        <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:','anime-stream'); ?></label>
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($anime_stream_title); ?>">
    	</p>
    	<p>
        <label for="<?php echo esc_attr($this->get_field_id('author')); ?>"><?php esc_html_e('Author Name:','anime-stream'); ?></label>
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id('author')); ?>" name="<?php echo esc_attr($this->get_field_name('author')); ?>" type="text" value="<?php echo esc_attr($anime_stream_author); ?>">
    	</p>
    	<p>
        <label for="<?php echo esc_attr($this->get_field_id('designation')); ?>"><?php esc_html_e('Designation:','anime-stream'); ?></label>
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id('designation')); ?>" name="<?php echo esc_attr($this->get_field_name('designation')); ?>" type="text" value="<?php echo esc_attr($anime_stream_designation); ?>">
    	</p>
    	<p>
        <label for="<?php echo esc_attr($this->get_field_id('description')); ?>"><?php esc_html_e('Description:','anime-stream'); ?></label>
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id('description')); ?>" name="<?php echo esc_attr($this->get_field_name('description')); ?>" type="text" value="<?php echo esc_attr($anime_stream_description); ?>">
    	</p>
    	<p>
		<label for="<?php echo esc_attr($this->get_field_id('read_more_text')); ?>"><?php esc_html_e('Button Text:','anime-stream'); ?></label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('read_more_text')); ?>" name="<?php echo esc_attr($this->get_field_name('read_more_text')); ?>" type="text" value="<?php echo esc_attr($anime_stream_read_more_text); ?>">
		</p>
		<p>
		<label for="<?php echo esc_attr($this->get_field_id('read_more_url')); ?>"><?php esc_html_e('Button Url:','anime-stream'); ?></label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('read_more_url')); ?>" name="<?php echo esc_attr($this->get_field_name('read_more_url')); ?>" type="text" value="<?php echo esc_attr($anime_stream_read_more_url); ?>">
		</p>
		<p>
		<label for="<?php echo esc_attr($this->get_field_id( 'upload_image' )); ?>"><?php esc_html_e( 'Image Url:','anime-stream'); ?></label>
		<?php
			if ( $anime_stream_upload_image != '' ) :
			echo '<img class="custom_media_image" src="' . esc_url($anime_stream_upload_image) . '" style="margin:10px 0;padding:0;max-width:100%;float:left;display:inline-block" /><br />';
			endif;
		?>
		<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'upload_image' ) ); ?>" name="<?php echo esc_attr($this->get_field_name( 'upload_image' )); ?>" type="text" value="<?php echo esc_url( $anime_stream_upload_image ); ?>" />
	   	</p>
		<?php 
	}
	
	// Updating widget replacing old instances with new
	public function update( $anime_stream_new_instance, $anime_stream_old_instance ) {
		$anime_stream_instance = array();	
		$anime_stream_instance['title'] = (!empty($anime_stream_new_instance['title']) ) ? strip_tags($anime_stream_new_instance['title']) : '';
		$anime_stream_instance['author'] = ( ! empty( $anime_stream_new_instance['author'] ) ) ? strip_tags($anime_stream_new_instance['author']) : '';
		$anime_stream_instance['designation'] = ( ! empty( $anime_stream_new_instance['designation'] ) ) ? strip_tags($anime_stream_new_instance['designation']) : '';
		$anime_stream_instance['description'] = (!empty($anime_stream_new_instance['description']) ) ? strip_tags($anime_stream_new_instance['description']) : '';
        $anime_stream_instance['read_more_text'] = (!empty($anime_stream_new_instance['read_more_text']) ) ? strip_tags($anime_stream_new_instance['read_more_text']) : '';
        $anime_stream_instance['read_more_url'] = (!empty($anime_stream_new_instance['read_more_url']) ) ? esc_url_raw($anime_stream_new_instance['read_more_url']) : '';
        $anime_stream_instance['upload_image'] = ( ! empty( $anime_stream_new_instance['upload_image'] ) ) ? strip_tags($anime_stream_new_instance['upload_image']) : '';

		return $anime_stream_instance;
	}
}
// Register and load the widget
function anime_stream_about_custom_load_widget() {
	register_widget( 'Anime_Stream_About_Widget' );
}
add_action( 'widgets_init', 'anime_stream_about_custom_load_widget' );