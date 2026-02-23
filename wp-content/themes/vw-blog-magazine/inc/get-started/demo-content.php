<div class="theme-offer">
	<?php 
        // Check if the demo import has been completed
        $vw_blog_magazine_demo_import_completed = get_option('vw_blog_magazine_demo_import_completed', false);

        // If the demo import is completed, display the "View Site" button
        if ($vw_blog_magazine_demo_import_completed) {
        echo '<p class="notice-text">' . esc_html__('Your demo import has been completed successfully.', 'vw-blog-magazine') . '</p>';
        echo '<span><a href="' . esc_url(home_url()) . '" class="button button-primary site-btn" target="_blank">' . esc_html__('View Site', 'vw-blog-magazine') . '</a></span>';
        }

		//POST and update the customizer and other related data
        if (isset($_POST['submit'])) {

            // ------- Create Nav Menu --------
            $vw_blog_magazine_menuname = 'Main Menus';
            $vw_blog_magazine_bpmenulocation = 'primary';
            $vw_blog_magazine_menu_exists = wp_get_nav_menu_object($vw_blog_magazine_menuname);

            if (!$vw_blog_magazine_menu_exists) {
                $vw_blog_magazine_menu_id = wp_create_nav_menu($vw_blog_magazine_menuname);

                // Create Home Page
                $vw_blog_magazine_home_title = 'Home';
                $vw_blog_magazine_home = array(
                    'post_type' => 'page',
                    'post_title' => $vw_blog_magazine_home_title,
                    'post_content' => '',
                    'post_status' => 'publish',
                    'post_author' => 1,
                    'post_slug' => 'home'
                );
                $vw_blog_magazine_home_id = wp_insert_post($vw_blog_magazine_home);
                // Assign Home Page Template
                add_post_meta($vw_blog_magazine_home_id, '_wp_page_template', 'page-template/custom-home-page.php');
                // Update options to set Home Page as the front page
                update_option('page_on_front', $vw_blog_magazine_home_id);
                update_option('show_on_front', 'page');
                // Add Home Page to Menu
                wp_update_nav_menu_item($vw_blog_magazine_menu_id, 0, array(
                    'menu-item-title' => __('Home', 'vw-blog-magazine'),
                    'menu-item-classes' => 'home',
                    'menu-item-url' => home_url('/'),
                    'menu-item-status' => 'publish',
                    'menu-item-object-id' => $vw_blog_magazine_home_id,
                    'menu-item-object' => 'page',
                    'menu-item-type' => 'post_type'
                ));

                // Create Pages Page with Dummy Content
                $vw_blog_magazine_pages_title = 'Pages';
                $vw_blog_magazine_pages_content = '
                <p>Explore all the pages we have on our website. Find information about our services, company, and more.</p>

                 Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960 with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.<br> 

                  All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.';
                $vw_blog_magazine_pages = array(
                    'post_type' => 'page',
                    'post_title' => $vw_blog_magazine_pages_title,
                    'post_content' => $vw_blog_magazine_pages_content,
                    'post_status' => 'publish',
                    'post_author' => 1,
                    'post_slug' => 'pages'
                );
                $vw_blog_magazine_pages_id = wp_insert_post($vw_blog_magazine_pages);
                // Add Pages Page to Menu
                wp_update_nav_menu_item($vw_blog_magazine_menu_id, 0, array(
                    'menu-item-title' => __('Pages', 'vw-blog-magazine'),
                    'menu-item-classes' => 'pages',
                    'menu-item-url' => home_url('/pages/'),
                    'menu-item-status' => 'publish',
                    'menu-item-object-id' => $vw_blog_magazine_pages_id,
                    'menu-item-object' => 'page',
                    'menu-item-type' => 'post_type'
                ));

                // Create About Us Page with Dummy Content
                $vw_blog_magazine_about_title = 'About Us';
                $vw_blog_magazine_about_content = 'GIRL FASHION LIFESTYLE...<br>

                         Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960 with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.<br> 

                            There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which dont look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isnt anything embarrassing hidden in the middle of text.<br> 

                            All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.';
                $vw_blog_magazine_about = array(
                    'post_type' => 'page',
                    'post_title' => $vw_blog_magazine_about_title,
                    'post_content' => $vw_blog_magazine_about_content,
                    'post_status' => 'publish',
                    'post_author' => 1,
                    'post_slug' => 'about-us'
                );
                $vw_blog_magazine_about_id = wp_insert_post($vw_blog_magazine_about);
                // Add About Us Page to Menu
                wp_update_nav_menu_item($vw_blog_magazine_menu_id, 0, array(
                    'menu-item-title' => __('About Us', 'vw-blog-magazine'),
                    'menu-item-classes' => 'about-us',
                    'menu-item-url' => home_url('/about-us/'),
                    'menu-item-status' => 'publish',
                    'menu-item-object-id' => $vw_blog_magazine_about_id,
                    'menu-item-object' => 'page',
                    'menu-item-type' => 'post_type'
                ));

                // Set the menu location if it's not already set
                if (!has_nav_menu($vw_blog_magazine_bpmenulocation)) {
                    $locations = get_theme_mod('nav_menu_locations'); // Use 'nav_menu_locations' to get locations array
                    if (empty($locations)) {
                        $locations = array();
                    }
                    $locations[$vw_blog_magazine_bpmenulocation] = $vw_blog_magazine_menu_id;
                    set_theme_mod('nav_menu_locations', $locations);
                }               
        }

         
            // Set the demo import completion flag
    		update_option('vw_blog_magazine_demo_import_completed', true);
    		// Display success message and "View Site" button
    		echo '<p class="notice-text">' . esc_html__('Your demo import has been completed successfully.', 'vw-blog-magazine') . '</p>';
    		echo '<span><a href="' . esc_url(home_url()) . '" class="button button-primary site-btn" target="_blank">' . esc_html__('View Site', 'vw-blog-magazine') . '</a></span>';
            //end 
           

            //Category Settings //
            set_theme_mod( 'vw_blog_magazine_category', 'category1');
 
            // Define post category names and post titles
            $vw_blog_magazine_category_names = array('category1', 'category2');
            $vw_blog_magazine_title_array = array(
                array("FOOD", "LIFESTYLE", "TRAVEL"),
                array("LIFESTYLE", "FOOD", "TRAVEL")
            );

            foreach ($vw_blog_magazine_category_names as $vw_blog_magazine_index => $vw_blog_magazine_category_name) {
                // Create or retrieve the post category term ID
                $vw_blog_magazine_term = term_exists($vw_blog_magazine_category_name, 'category');
                if ($vw_blog_magazine_term === 0 || $vw_blog_magazine_term === null) {
                    // If the term does not exist, create it
                    $vw_blog_magazine_term = wp_insert_term($vw_blog_magazine_category_name, 'category');
                }
                if (is_wp_error($vw_blog_magazine_term)) {
                    error_log('Error creating category: ' . $vw_blog_magazine_term->get_error_message());
                    continue; // Skip to the next iteration if category creation fails
                }

                for ($vw_blog_magazine_i = 0; $vw_blog_magazine_i < 3; $vw_blog_magazine_i++) {
                    // Create post content
                    $vw_blog_magazine_title = $vw_blog_magazine_title_array[$vw_blog_magazine_index][$vw_blog_magazine_i];
                    $vw_blog_magazine_content = 'Te Obtinuit ut adepto satis somno aliisque deliciae.';

                    // Create post post object
                    $vw_blog_magazine_my_post = array(
                        'post_title'    => wp_strip_all_tags($vw_blog_magazine_title),
                        'post_content'  => $vw_blog_magazine_content,
                        'post_status'   => 'publish',
                        'post_type'     => 'post', // Post type set to 'post'
                    );

                    // Insert the post into the database
                    $vw_blog_magazine_post_id = wp_insert_post($vw_blog_magazine_my_post);

                    update_post_meta($vw_blog_magazine_post_id, 'vw_blog_magazine_expertise', "OUR EXPERTISE");

                    if (is_wp_error($vw_blog_magazine_post_id)) {
                        error_log('Error creating post: ' . $vw_blog_magazine_post_id->get_error_message());
                        continue; // Skip to the next post if creation fails
                    }

                    // Assign the category to the post
                    wp_set_post_categories($vw_blog_magazine_post_id, array((int)$vw_blog_magazine_term['term_id']));

                    // Handle the featured image using media_sideload_image
                    $vw_blog_magazine_image_url = get_template_directory_uri() . '/images/cat' . ($vw_blog_magazine_i + 1) . '.png';
                    $vw_blog_magazine_image_id = media_sideload_image($vw_blog_magazine_image_url, $vw_blog_magazine_post_id, null, 'id');

                    if (is_wp_error($vw_blog_magazine_image_id)) {
                        error_log('Error downloading image: ' . $vw_blog_magazine_image_id->get_error_message());
                        continue; // Skip to the next post if image download fails
                    }
                    // Assign featured image to post
                    set_post_thumbnail($vw_blog_magazine_post_id, $vw_blog_magazine_image_id);
                }
            } 

            //Category2 Settings //
            set_theme_mod( 'vw_blog_magazine_section_two', 'Postcategory1');
 
            // Define post category names and post titles
            $vw_blog_magazine_category_names = array('Postcategory1', 'Postcategory2');
            $vw_blog_magazine_title_array = array(
                array("GIRL FASHION LIFESTYLE", "GIRL FASHION LIFESTYLE"),
                array("GIRL FASHION LIFESTYLE", "GIRL FASHION LIFESTYLE")
            );

            foreach ($vw_blog_magazine_category_names as $vw_blog_magazine_index => $vw_blog_magazine_category_name) {
                // Create or retrieve the post category term ID
                $vw_blog_magazine_term = term_exists($vw_blog_magazine_category_name, 'category');
                if ($vw_blog_magazine_term === 0 || $vw_blog_magazine_term === null) {
                    // If the term does not exist, create it
                    $vw_blog_magazine_term = wp_insert_term($vw_blog_magazine_category_name, 'category');
                }
                if (is_wp_error($vw_blog_magazine_term)) {
                    error_log('Error creating category: ' . $vw_blog_magazine_term->get_error_message());
                    continue; // Skip to the next iteration if category creation fails
                }

                for ($vw_blog_magazine_i = 0; $vw_blog_magazine_i < 2; $vw_blog_magazine_i++) {
                    // Create post content
                    $vw_blog_magazine_title = $vw_blog_magazine_title_array[$vw_blog_magazine_index][$vw_blog_magazine_i];
                    $vw_blog_magazine_content = ' Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500, when an unknown printer took a galley of type and scrambled it to make a type specimen book.';

                    // Create post post object
                    $vw_blog_magazine_my_post = array(
                        'post_title'    => wp_strip_all_tags($vw_blog_magazine_title),
                        'post_content'  => $vw_blog_magazine_content,
                        'post_status'   => 'publish',
                        'post_type'     => 'post', // Post type set to 'post'
                    );

                    // Insert the post into the database
                    $vw_blog_magazine_post_id = wp_insert_post($vw_blog_magazine_my_post);

                    update_post_meta($vw_blog_magazine_post_id, 'vw_blog_magazine_expertise', "OUR EXPERTISE");

                    if (is_wp_error($vw_blog_magazine_post_id)) {
                        error_log('Error creating post: ' . $vw_blog_magazine_post_id->get_error_message());
                        continue; // Skip to the next post if creation fails
                    }

                    // Assign the category to the post
                    wp_set_post_categories($vw_blog_magazine_post_id, array((int)$vw_blog_magazine_term['term_id']));

                    // Handle the featured image using media_sideload_image
                    $vw_blog_magazine_image_url = get_template_directory_uri() . '/images/post' . ($vw_blog_magazine_i + 1) . '.png';
                    $vw_blog_magazine_image_id = media_sideload_image($vw_blog_magazine_image_url, $vw_blog_magazine_post_id, null, 'id');

                    if (is_wp_error($vw_blog_magazine_image_id)) {
                        error_log('Error downloading image: ' . $vw_blog_magazine_image_id->get_error_message());
                        continue; // Skip to the next post if image download fails
                    }
                    // Assign featured image to post
                    set_post_thumbnail($vw_blog_magazine_post_id, $vw_blog_magazine_image_id);
                }
            } 


            //Copyright Text
            set_theme_mod( 'vw_blog_magazine_footer_text', 'By VWThemes' );  
     
        }
    ?>


    <form action="<?php echo esc_url(home_url()); ?>/wp-admin/themes.php?page=vw_blog_magazine_guide" method="POST" onsubmit="return validate(this);">
         <?php if (!get_option('vw_blog_magazine_demo_import_completed')) : ?>
             <form method="post">
             <p><?php esc_html_e('Please back up your website if it’s already live with data. This importer will overwrite your existing settings with the new customizer values for Makeup Artist','vw-blog-magazine'); ?></p>
                 <input class= "run-import" type="submit" name="submit" value="<?php esc_attr_e('Run Importer','vw-blog-magazine'); ?>" class="button button-primary button-large">
             </form>
         <?php endif; ?>
     </form>
    <script type="text/javascript">
        function validate(valid) {
                if(confirm("Do you really want to import the theme demo content?")){
                    document.forms[0].submit();
                }
            else {
                    return false;
            }
        }
    </script>
</div>

