<?php
/**
*/

// Security first - no direct access allowed
if (!defined('ABSPATH')) {
    exit; // Better safe than sorry!
}

// Define plugin constants
define('CLIENT_TESTIMONIALS_URL', plugin_dir_url(__FILE__));
define('CLIENT_TESTIMONIALS_PATH', plugin_dir_path(__FILE__));

// Include image generator
require_once CLIENT_TESTIMONIALS_PATH . 'includes/image-generator.php';

// Include template installer
require_once CLIENT_TESTIMONIALS_PATH . 'includes/template-installer.php';

class ClientTestimonials {
    
    public function __init() {
        // Hook into WordPress init - this runs after WP is loaded
        add_action('init', array($this, 'register_post_type'));
        
        // Load our CSS and JS files
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        
        // Add custom fields to testimonial edit page
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post', array($this, 'save_meta_boxes'));
        
        // Register our shortcode - users can use [testimonials_carousel]
        add_shortcode('testimonials_carousel', array($this, 'testimonials_carousel_shortcode'));
        
        // Handle template loading for single testimonials and archive
        add_filter('template_include', array($this, 'testimonial_template_include'));
        
        // Add admin notice for permalink information
        add_action('admin_notices', array($this, 'permalink_admin_notice'));
        
        // Automatically add carousel to homepage - might move this to admin option later
        add_action('wp_head', array($this, 'add_carousel_to_homepage'));
    }
    
    /**
     * Register the Client Testimonials custom post type
     * Note: I spent way too much time on these labels, but they're important for UX
     */
    public function register_post_type() {
        // Define all the labels - WordPress needs a lot of them!
        $labels = array(
            'name'                  => 'Client Testimonials',
            'singular_name'         => 'Client Testimonial',
            'menu_name'             => 'Testimonials', // This appears in admin menu
            'name_admin_bar'        => 'Testimonial',
            'archives'              => 'Testimonial Archives',
            'attributes'            => 'Testimonial Attributes',
            'parent_item_colon'     => 'Parent Testimonial:',
            'all_items'             => 'All Testimonials',
            'add_new_item'          => 'Add New Testimonial',
            'add_new'               => 'Add New',
            'new_item'              => 'New Testimonial',
            'edit_item'             => 'Edit Testimonial',
            'update_item'           => 'Update Testimonial',
            'view_item'             => 'View Testimonial',
            'view_items'            => 'View Testimonials',
            'search_items'          => 'Search Testimonial',
            'not_found'             => 'Not found',
            'not_found_in_trash'    => 'Not found in Trash',
            'featured_image'        => 'Featured Image',
            'set_featured_image'    => 'Set featured image',
            'remove_featured_image' => 'Remove featured image',
            'use_featured_image'    => 'Use as featured image',
            'insert_into_item'      => 'Insert into testimonial',
            'uploaded_to_this_item' => 'Uploaded to this testimonial',
            'items_list'            => 'Testimonials list',
            'items_list_navigation' => 'Testimonials list navigation',
            'filter_items_list'     => 'Filter testimonials list',
        );
        
        // Post type arguments - lots of options here
        $args = array(
            'label'                 => 'Client Testimonial',
            'description'           => 'Client testimonials and reviews',
            'labels'                => $labels,
            'supports'              => array('title', 'editor', 'thumbnail'), // Basic WordPress features we want
            'hierarchical'          => false, // Not like pages, more like posts
            'public'                => true, // Visible on frontend
            'show_ui'               => true, // Show in admin
            'show_in_menu'          => true,
            'menu_position'         => 20, // Position in admin menu (after Pages)
            'menu_icon'             => 'dashicons-format-quote', // Nice quote icon
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => true, // Allow in navigation menus
            'can_export'            => true, // Allow export
            'has_archive'           => true, // Create archive page
            'exclude_from_search'   => false, // Include in search results
            'publicly_queryable'    => true, // Allow individual post queries
            'capability_type'       => 'post', // Same permissions as posts
            'show_in_rest'          => true, // Enable Gutenberg editor
            'rewrite'               => array( // Custom URL structure
                'slug' => 'client_testimonial',
                'with_front' => false
            )
        );
        
        register_post_type('client_testimonial', $args);
    }
    
    /**
     * Load CSS and JavaScript files
     * Using CDN for Slick carousel - faster than hosting locally
     */
    public function enqueue_scripts() {
        // Load Slick Carousel from CDN (reliable and fast)
        wp_enqueue_style('slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css');
        wp_enqueue_style('slick-theme-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css');
        
        // Load Slick JS - make sure jQuery loads first
        wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), '1.8.1', true);
        
        // Our custom styles and scripts
        wp_enqueue_style('testimonials-style', CLIENT_TESTIMONIALS_URL . 'assets/css/testimonials.css');
        wp_enqueue_script('testimonials-script', CLIENT_TESTIMONIALS_URL . 'assets/js/testimonials.js', array('jquery', 'slick-js'), '1.0.0', true);
    }
    
    /**
     * Add meta boxes for additional fields
     */
    public function add_meta_boxes() {
        add_meta_box(
            'testimonial_details',
            'Testimonial Details',
            array($this, 'testimonial_details_callback'),
            'client_testimonial',
            'normal',
            'high'
        );
    }
    
    /**
     * Meta box callback function
     * This creates the form fields for additional testimonial data
     */
    public function testimonial_details_callback($post) {
        // Security nonce - prevents CSRF attacks
        wp_nonce_field('testimonial_details_nonce', 'testimonial_details_nonce');
        
        // Get current values from database (if editing existing testimonial)
        $client_name = get_post_meta($post->ID, '_client_name', true);
        $client_position = get_post_meta($post->ID, '_client_position', true);
        $client_company = get_post_meta($post->ID, '_client_company', true);  
        $rating = get_post_meta($post->ID, '_rating', true);
        
        ?>
        <table class="form-table">
            <tr>
                <th><label for="client_name">Client Name</label></th>
                <td><input type="text" id="client_name" name="client_name" value="<?php echo esc_attr($client_name); ?>" style="width: 100%;" /></td>
            </tr>
            <tr>
                <th><label for="client_position">Client Position</label></th>
                <td><input type="text" id="client_position" name="client_position" value="<?php echo esc_attr($client_position); ?>" style="width: 100%;" /></td>
            </tr>
            <tr>
                <th><label for="client_company">Client Company</label></th>
                <td><input type="text" id="client_company" name="client_company" value="<?php echo esc_attr($client_company); ?>" style="width: 100%;" /></td>
            </tr>
            <tr>
                <th><label for="rating">Rating (1-5)</label></th>
                <td>
                    <select id="rating" name="rating">
                        <option value="">Select Rating</option>
                        <?php 
                        // Loop through 1-5 for star ratings
                        for($i = 1; $i <= 5; $i++): 
                            $star_text = $i > 1 ? 's' : ''; // plural handling
                        ?>
                            <option value="<?php echo $i; ?>" <?php selected($rating, $i); ?>><?php echo $i; ?> Star<?php echo $star_text; ?></option>
                        <?php endfor; ?>
                    </select>
                </td>
            </tr>
        </table>
        <?php
    }
    
    /**
     * Save meta box data when testimonial is saved
     * This runs when user clicks "Publish" or "Update"
     */
    public function save_meta_boxes($post_id) {
        // Security check - verify nonce is valid
        if (!isset($_POST['testimonial_details_nonce']) || !wp_verify_nonce($_POST['testimonial_details_nonce'], 'testimonial_details_nonce')) {
            return; // Invalid nonce, bail out
        }
        
        // Permission check - make sure user can edit this post
        if (!current_user_can('edit_post', $post_id)) {
            return; // User doesn't have permission
        }
        
        // Save fields
        if (isset($_POST['client_name'])) {
            update_post_meta($post_id, '_client_name', sanitize_text_field($_POST['client_name']));
        }
        
        if (isset($_POST['client_position'])) {
            update_post_meta($post_id, '_client_position', sanitize_text_field($_POST['client_position']));
        }
        
        if (isset($_POST['client_company'])) {
            update_post_meta($post_id, '_client_company', sanitize_text_field($_POST['client_company']));
        }
        
        if (isset($_POST['rating'])) {
            update_post_meta($post_id, '_rating', sanitize_text_field($_POST['rating']));
        }
    }
    
    /**
     * Shortcode handler for [testimonials_carousel]
     * Usage: [testimonials_carousel limit="4" orderby="date" order="DESC"]
     */
    public function testimonials_carousel_shortcode($atts) {
        // Parse shortcode attributes with defaults
        $atts = shortcode_atts(array(
            'limit' => 4, // Default to 4 testimonials
            'orderby' => 'date', // Order by publication date
            'order' => 'DESC' // Newest first
        ), $atts);
        
        // Build query arguments
        $args = array(
            'post_type' => 'client_testimonial',
            'posts_per_page' => intval($atts['limit']), // Convert to integer for security
            'orderby' => sanitize_text_field($atts['orderby']), // Sanitize for security
            'order' => sanitize_text_field($atts['order']),
            'post_status' => 'publish' // Only show published testimonials
        );
        
        $testimonials = new WP_Query($args);
        
        if (!$testimonials->have_posts()) {
            return '<p>No testimonials found.</p>';
        }
        
        ob_start();
        ?>
        <div class="testimonials-carousel-wrapper">
            <div class="testimonials-carousel">
                <?php while ($testimonials->have_posts()) : $testimonials->the_post(); ?>
                    <?php
                    $client_name = get_post_meta(get_the_ID(), '_client_name', true);
                    $client_position = get_post_meta(get_the_ID(), '_client_position', true);
                    $client_company = get_post_meta(get_the_ID(), '_client_company', true);
                    $rating = get_post_meta(get_the_ID(), '_rating', true);
                    ?>
                    <div class="testimonial-slide">
                        <div class="testimonial-content">
                            <?php if (has_post_thumbnail()): ?>
                                <div class="testimonial-image">
                                    <?php the_post_thumbnail('thumbnail', array('class' => 'client-photo')); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="testimonial-text">
                                <div class="testimonial-quote">
                                    <?php echo wp_kses_post(get_the_content()); ?>
                                </div>
                                
                                <?php if ($rating): ?>
                                    <div class="testimonial-rating">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <span class="star <?php echo $i <= intval($rating) ? 'filled' : ''; ?>">★</span>
                                        <?php endfor; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="testimonial-author">
                                    <?php if ($client_name): ?>
                                        <h4 class="client-name"><?php echo esc_html($client_name); ?></h4>
                                    <?php endif; ?>
                                    
                                    <?php if ($client_position || $client_company): ?>
                                        <p class="client-details">
                                            <?php 
                                            $details = array();
                                            if ($client_position) $details[] = esc_html($client_position);
                                            if ($client_company) $details[] = esc_html($client_company);
                                            echo implode(', ', $details);
                                            ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php
        wp_reset_postdata();
        return ob_get_clean();
    }
    
    /**
     * Handle template loading for testimonials
     * This ensures single testimonial pages and archive pages work properly
     */
    public function testimonial_template_include($template) {
        // Check if we're viewing a testimonial
        if (is_singular('client_testimonial')) {
            // Try to find template in theme first
            $theme_template = locate_template('single-client_testimonial.php');
            if ($theme_template) {
                return $theme_template;
            }
            // Fallback to plugin template
            $plugin_template = CLIENT_TESTIMONIALS_PATH . 'templates/single-client_testimonial.php';
            if (file_exists($plugin_template)) {
                return $plugin_template;
            }
        }
        
        // Check if we're viewing testimonials archive
        if (is_post_type_archive('client_testimonial')) {
            // Try to find template in theme first
            $theme_template = locate_template('archive-client_testimonial.php');
            if ($theme_template) {
                return $theme_template;
            }
            // Fallback to plugin template
            $plugin_template = CLIENT_TESTIMONIALS_PATH . 'templates/archive-client_testimonial.php';
            if (file_exists($plugin_template)) {
                return $plugin_template;
            }
        }
        
        // Return original template if no custom template found
        return $template;
    }
    
    /**
     * Show admin notice about testimonial URLs
     * This helps users understand how the testimonial pages work
     */
    public function permalink_admin_notice() {
        $screen = get_current_screen();
        
        // Only show on testimonials pages and once per session
        if ($screen && $screen->post_type === 'client_testimonial' && !get_transient('testimonials_permalink_notice_shown')) {
            ?>
            <div class="notice notice-info is-dismissible">
                <p><strong>Testimonials Plugin:</strong> Individual testimonial pages are now available!</p>
                <ul>
                    <li>• <strong>Single Testimonial:</strong> <code><?php echo home_url('/client_testimonial/testimonial-title/'); ?></code></li>
                    <li>• <strong>All Testimonials:</strong> <code><?php echo home_url('/client_testimonial/'); ?></code></li>
                    <li>• <strong>Homepage Carousel:</strong> Automatically displays latest 4 testimonials</li>
                </ul>
                <p><em>Note: If URLs don't work, go to Settings → Permalinks and click "Save Changes" to refresh URL structure.</em></p>
            </div>
            <?php
            
            // Set transient so notice shows only once per day
            set_transient('testimonials_permalink_notice_shown', true, DAY_IN_SECONDS);
        }
    }
    
    /**
     * Add carousel to homepage automatically
     */
    public function add_carousel_to_homepage() {
        if (is_front_page() || is_home()) {
            add_action('wp_footer', array($this, 'output_homepage_carousel'));
        }
    }
    
    /**
     * Output carousel on homepage
     */
    public function output_homepage_carousel() {
        echo '<div id="homepage-testimonials-section">';
        echo '<div class="container">';
        echo '<h2 class="testimonials-title">What Our Clients Say</h2>';
        echo do_shortcode('[testimonials_carousel limit="4"]');
        echo '</div>';
        echo '</div>';
    }
}

// Initialize the plugin
$client_testimonials = new ClientTestimonials();
$client_testimonials->__init();

// Create sample testimonials on plugin activation
register_activation_hook(__FILE__, 'create_sample_testimonials');

// Flush rewrite rules on activation and deactivation to ensure URLs work
register_activation_hook(__FILE__, 'flush_rewrite_rules');
register_deactivation_hook(__FILE__, 'flush_rewrite_rules');

function create_sample_testimonials() {
    // Create some realistic sample testimonials for demo purposes
    // These will be automatically created when plugin is first activated
    $sample_testimonials = array(
        array(
            'title' => 'Excellent Service',
            'content' => 'Working with this team has been absolutely fantastic. They delivered beyond our expectations and provided exceptional support throughout the entire project. Highly recommended!',
            'client_name' => 'John Smith',
            'client_position' => 'CEO',
            'client_company' => 'Tech Solutions Inc.',
            'rating' => 5
        ),
        array(
            'title' => 'Outstanding Results',
            'content' => 'The quality of work and attention to detail was remarkable. Our website traffic increased by 300% within the first month. Professional, reliable, and results-driven!',
            'client_name' => 'Sarah Johnson',
            'client_position' => 'Marketing Director',
            'client_company' => 'Digital Marketing Pro',
            'rating' => 5
        ),
        array(
            'title' => 'Great Experience',
            'content' => 'From start to finish, the process was smooth and efficient. The team was responsive, creative, and delivered exactly what we needed. Will definitely work with them again.',
            'client_name' => 'Michael Brown',
            'client_position' => 'Founder',
            'client_company' => 'StartUp Ventures',
            'rating' => 4
        ),
        array(
            'title' => 'Highly Professional',
            'content' => 'Impressed by their professionalism and expertise. They understood our requirements perfectly and delivered a solution that exceeded our expectations. Top-notch service!',
            'client_name' => 'Emily Davis',
            'client_position' => 'Project Manager',
            'client_company' => 'Innovation Labs',
            'rating' => 5
        )
    );
    
    // Loop through each sample testimonial and create it
    foreach ($sample_testimonials as $testimonial) {
        // Check if this testimonial already exists (avoid duplicates)
        $existing = get_posts(array(
            'post_type' => 'client_testimonial',
            'title' => $testimonial['title'],
            'post_status' => 'any', // Check all statuses
            'numberposts' => 1
        ));
        
        // Only create if it doesn't exist already
        if (empty($existing)) {
            $post_id = wp_insert_post(array(
                'post_title' => $testimonial['title'],
                'post_content' => $testimonial['content'],
                'post_type' => 'client_testimonial',
                'post_status' => 'publish'
            ));
            
            if ($post_id) {
                update_post_meta($post_id, '_client_name', $testimonial['client_name']);
                update_post_meta($post_id, '_client_position', $testimonial['client_position']);
                update_post_meta($post_id, '_client_company', $testimonial['client_company']);
                update_post_meta($post_id, '_rating', $testimonial['rating']);
            }
        }
    }
}