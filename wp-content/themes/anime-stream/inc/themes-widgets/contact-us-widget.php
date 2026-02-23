<?php
/**
 * Custom Contact us Widget
 */

class Anime_Stream_Contact_Widget extends WP_Widget {
	function __construct() {
		parent::__construct(
			'Anime_Stream_Contact_Widget', 
			__('VW Contact us', 'anime-stream'),
			array( 'description' => __( 'Widget for contact us section in sidebar', 'anime-stream' ), ) 
		);
	}
	
	public function widget( $anime_stream_args, $anime_stream_instance ) {
		?>
		<aside class="widget">
			<?php
			$anime_stream_title = isset( $anime_stream_instance['title'] ) ? $anime_stream_instance['title'] : '';
			$anime_stream_phone = isset( $anime_stream_instance['phone'] ) ? $anime_stream_instance['phone'] : '';
			$anime_stream_email = isset( $anime_stream_instance['email'] ) ? $anime_stream_instance['email'] : '';
			$anime_stream_address = isset( $anime_stream_instance['address'] ) ? $anime_stream_instance['address'] : '';
			$anime_stream_timing = isset( $anime_stream_instance['timing'] ) ? $anime_stream_instance['timing'] : '';
			$anime_stream_longitude = isset( $anime_stream_instance['longitude'] ) ? $anime_stream_instance['longitude'] : '';
			$anime_stream_latitude = isset( $anime_stream_instance['latitude'] ) ? $anime_stream_instance['latitude'] : '';
			$anime_stream_contact_form = isset( $anime_stream_instance['contact_form'] ) ? $anime_stream_instance['contact_form'] : '';

	        echo '<div class="custom-contact-us">';
	        if(!empty($anime_stream_title) ){ ?><h3 class="custom_title1"><?php echo esc_html($anime_stream_title); ?></h3><?php } ?>
		        <?php if(!empty($anime_stream_phone) ){ ?>
		        	<div class="row contact-detail">
		        		<div class="col-lg-2 col-md-2 align-self-center">
		        			<span class="custom_details"><i class="fa-solid fa-phone-volume me-2"></i></span>
		        		</div>
		        		<div class="col-lg-10 col-md-10 align-self-center">
		        			<span class="contact-title"><?php echo esc_html('Contact', 'anime-stream'); ?></span><span class="custom_desc"><?php echo esc_html($anime_stream_phone); ?></span>
		        		</div>		        		
		        	</div>
		        <?php } ?>
		        <?php if(!empty($anime_stream_email) ){ ?>
		        	<div class="row contact-detail">
		        		<div class="col-lg-2 col-md-2 align-self-center">
		        			<span class="custom_details"><i class="fa-regular fa-envelope me-2"></i></span>
		        		</div>
		        		<div class="col-lg-10 col-md-10 align-self-center">
		        			<span class="contact-title"><?php echo esc_html('Mail Address', 'anime-stream'); ?></span><span class="custom_desc"><?php echo esc_html($anime_stream_email); ?></span>
		        		</div>
		        	</div>
		        <?php } ?>
		        <?php if(!empty($anime_stream_address) ){ ?>
		        	<div class="row contact-detail">
		        		<div class="col-lg-2 col-md-2 align-self-center">
		        			<span class="custom_details"><i class="fa-solid fa-location-dot me-2"></i></span>
		        		</div>
			        	<div class="col-lg-10 col-md-10 align-self-center">
			        		<span class="contact-title"><?php echo esc_html('Location', 'anime-stream'); ?></span><span class="custom_desc"><?php echo esc_html($anime_stream_address); ?></span>
			        	</div>
			        </div>
			    <?php } ?> 
		        <?php if(!empty($anime_stream_timing) ){ ?><p><span class="custom_details"><?php esc_html_e('Opening Time: ','anime-stream'); ?></span><span class="custom_desc"><?php echo esc_html($anime_stream_timing); ?></span></p><?php } ?>
		        <?php if(!empty($anime_stream_longitude) ){ ?><embed width="100%" height="200px" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?q=<?php echo esc_html($anime_stream_longitude); ?>,<?php echo esc_html($anime_stream_latitude); ?>&hl=es;z=14&amp;output=embed"></embed><?php } ?>
		        <?php if(!empty($anime_stream_contact_form) ){ ?><?php echo do_shortcode($anime_stream_contact_form); ?><?php } ?>
	        <?php echo '</div>';
			?>
		</aside>
		<?php
	}
	
	// Widget Backend 
	public function form( $anime_stream_instance ) {

		$anime_stream_title= ''; $anime_stream_phone= ''; $anime_stream_email = ''; $anime_stream_address = ''; $anime_stream_timing = ''; $anime_stream_longitude = ''; $anime_stream_latitude = ''; $anime_stream_contact_form = ''; 
		
		$anime_stream_title = isset( $anime_stream_instance['title'] ) ? $anime_stream_instance['title'] : '';
		$anime_stream_phone = isset( $anime_stream_instance['phone'] ) ? $anime_stream_instance['phone'] : '';
		$anime_stream_email = isset( $anime_stream_instance['email'] ) ? $anime_stream_instance['email'] : '';
		$anime_stream_address = isset( $anime_stream_instance['address'] ) ? $anime_stream_instance['address'] : '';
		$anime_stream_timing = isset( $anime_stream_instance['timing'] ) ? $anime_stream_instance['timing'] : '';
		$anime_stream_longitude = isset( $anime_stream_instance['longitude'] ) ? $anime_stream_instance['longitude'] : '';
		$anime_stream_latitude = isset( $anime_stream_instance['latitude'] ) ? $anime_stream_instance['latitude'] : '';
		$anime_stream_contact_form = isset( $anime_stream_instance['contact_form'] ) ? $anime_stream_instance['contact_form'] : '';
		
		?>

		<p>
        	<label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:','anime-stream'); ?></label>
        	<input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($anime_stream_title); ?>">
    	</p>
    	<p>
        	<label for="<?php echo esc_attr($this->get_field_id('phone')); ?>"><?php esc_html_e('Phone Number:','anime-stream'); ?></label>
        	<input class="widefat" id="<?php echo esc_attr($this->get_field_id('phone')); ?>" name="<?php echo esc_attr($this->get_field_name('phone')); ?>" type="text" value="<?php echo esc_attr($anime_stream_phone); ?>">
    	</p>
    	<p>
        	<label for="<?php echo esc_attr($this->get_field_id('email')); ?>"><?php esc_html_e('Email id:','anime-stream'); ?></label>
        	<input class="widefat" id="<?php echo esc_attr($this->get_field_id('email')); ?>" name="<?php echo esc_attr($this->get_field_name('email')); ?>" type="text" value="<?php echo esc_attr($anime_stream_email); ?>">
    	</p>
    	<p>
        	<label for="<?php echo esc_attr($this->get_field_id('address')); ?>"><?php esc_html_e('Address:','anime-stream'); ?></label>
        	<input class="widefat" id="<?php echo esc_attr($this->get_field_id('address')); ?>" name="<?php echo esc_attr($this->get_field_name('address')); ?>" type="text" value="<?php echo esc_attr($anime_stream_address); ?>">
    	</p>
    	<p>
        	<label for="<?php echo esc_attr($this->get_field_id('timing')); ?>"><?php esc_html_e('Opening Time:','anime-stream'); ?></label>
        	<input class="widefat" id="<?php echo esc_attr($this->get_field_id('timing')); ?>" name="<?php echo esc_attr($this->get_field_name('timing')); ?>" type="text" value="<?php echo esc_attr($anime_stream_timing); ?>">
    	</p>
    	<p>
        	<label for="<?php echo esc_attr($this->get_field_id('longitude')); ?>"><?php esc_html_e('Longitude:','anime-stream'); ?></label>
        	<input class="widefat" id="<?php echo esc_attr($this->get_field_id('longitude')); ?>" name="<?php echo esc_attr($this->get_field_name('longitude')); ?>" type="text" value="<?php echo esc_attr($anime_stream_longitude); ?>">
    	</p>
    	<p>
        	<label for="<?php echo esc_attr($this->get_field_id('latitude')); ?>"><?php esc_html_e('Latitude:','anime-stream'); ?></label>
        	<input class="widefat" id="<?php echo esc_attr($this->get_field_id('latitude')); ?>" name="<?php echo esc_attr($this->get_field_name('latitude')); ?>" type="text" value="<?php echo esc_attr($anime_stream_latitude); ?>">
    	</p>
    	<p>
        	<label for="<?php echo esc_attr($this->get_field_id('contact_form')); ?>"><?php esc_html_e('Contact Form Shortcode:','anime-stream'); ?></label>
        	<input class="widefat" id="<?php echo esc_attr($this->get_field_id('contact_form')); ?>" name="<?php echo esc_attr($this->get_field_name('contact_form')); ?>" type="text" value="<?php echo esc_attr($anime_stream_contact_form); ?>">
    	</p>
		
		<?php 
	}
	
	// Updating widget replacing old instances with new
	public function update( $anime_stream_new_instance, $anime_stream_old_instance ) {
		$anime_stream_instance = array();	
		$anime_stream_instance['title'] = (!empty($anime_stream_new_instance['title']) ) ? strip_tags($anime_stream_new_instance['title']) : '';
		$anime_stream_instance['phone'] = (!empty($anime_stream_new_instance['phone']) ) ? anime_stream_sanitize_phone_number($anime_stream_new_instance['phone']) : '';
		$anime_stream_instance['email'] = (!empty($anime_stream_new_instance['email']) ) ? sanitize_email($anime_stream_new_instance['email']) : '';
		$anime_stream_instance['address'] = (!empty($anime_stream_new_instance['address']) ) ? strip_tags($anime_stream_new_instance['address']) : '';
		$anime_stream_instance['timing'] = (!empty($anime_stream_new_instance['timing']) ) ? strip_tags($anime_stream_new_instance['timing']) : '';
		$anime_stream_instance['longitude'] = (!empty($anime_stream_new_instance['longitude']) ) ? strip_tags($anime_stream_new_instance['longitude']) : '';
		$anime_stream_instance['latitude'] = (!empty($anime_stream_new_instance['latitude']) ) ? strip_tags($anime_stream_new_instance['latitude']) : '';
		$anime_stream_instance['contact_form'] = (!empty($anime_stream_new_instance['contact_form']) ) ? strip_tags($anime_stream_new_instance['contact_form']) : '';
        
		return $anime_stream_instance;
	}
}
// Register and load the widget
function anime_stream_contact_custom_load_widget() {
	register_widget( 'Anime_Stream_Contact_Widget' );
}
add_action( 'widgets_init', 'anime_stream_contact_custom_load_widget' );