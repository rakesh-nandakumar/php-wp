<?php
/**
 * Theme functions and definitions
 * 
 * Sets up theme supports, custom post types, custom fields, and other functionality
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme setup
function rakesh_theme_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('custom-logo');
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    
    // Add custom image sizes
    add_image_size('portfolio-thumbnail', 400, 300, true);
    add_image_size('blog-featured', 800, 400, true);
    add_image_size('hero-image', 1920, 1080, true);
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'rakesh-theme'),
        'footer' => __('Footer Menu', 'rakesh-theme'),
    ));
}
add_action('after_setup_theme', 'rakesh_theme_setup');

// Enqueue scripts and styles
function rakesh_theme_scripts() {
    // Main stylesheet
    wp_enqueue_style('rakesh-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Font Awesome for icons
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');
    
    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    
    // Theme JavaScript
    wp_enqueue_script('rakesh-theme-js', get_template_directory_uri() . '/assets/js/theme.js', array('jquery'), '1.0.0', true);
    
    // Localize script for AJAX
    wp_localize_script('rakesh-theme-js', 'ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('rakesh_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'rakesh_theme_scripts');

// Register Custom Post Types
function rakesh_register_post_types() {
    
    // Portfolio Post Type
    register_post_type('portfolio', array(
        'labels' => array(
            'name' => __('Portfolio', 'rakesh-theme'),
            'singular_name' => __('Portfolio Item', 'rakesh-theme'),
            'menu_name' => __('Portfolio', 'rakesh-theme'),
            'name_admin_bar' => __('Portfolio Item', 'rakesh-theme'),
            'add_new' => __('Add New', 'rakesh-theme'),
            'add_new_item' => __('Add New Portfolio Item', 'rakesh-theme'),
            'new_item' => __('New Portfolio Item', 'rakesh-theme'),
            'edit_item' => __('Edit Portfolio Item', 'rakesh-theme'),
            'view_item' => __('View Portfolio Item', 'rakesh-theme'),
            'all_items' => __('All Portfolio Items', 'rakesh-theme'),
            'search_items' => __('Search Portfolio Items', 'rakesh-theme'),
            'not_found' => __('No portfolio items found.', 'rakesh-theme'),
            'not_found_in_trash' => __('No portfolio items found in Trash.', 'rakesh-theme')
        ),
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'portfolio'),
        'capability_type' => 'post',
        'has_archive' => true,
        'hierarchical' => false,
        'menu_position' => 20,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'),
        'show_in_rest' => true,
    ));
    
    // Skills Post Type
    register_post_type('skill', array(
        'labels' => array(
            'name' => __('Skills', 'rakesh-theme'),
            'singular_name' => __('Skill', 'rakesh-theme'),
            'menu_name' => __('Skills', 'rakesh-theme'),
            'add_new_item' => __('Add New Skill', 'rakesh-theme'),
            'edit_item' => __('Edit Skill', 'rakesh-theme'),
            'view_item' => __('View Skill', 'rakesh-theme'),
            'all_items' => __('All Skills', 'rakesh-theme'),
        ),
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'menu_icon' => 'dashicons-awards',
        'show_in_rest' => true,
    ));
    
    // Experience Post Type
    register_post_type('experience', array(
        'labels' => array(
            'name' => __('Experience', 'rakesh-theme'),
            'singular_name' => __('Experience', 'rakesh-theme'),
            'add_new_item' => __('Add New Experience', 'rakesh-theme'),
            'edit_item' => __('Edit Experience', 'rakesh-theme'),
        ),
        'public' => true,
        'show_ui' => true,
        'supports' => array('title', 'editor', 'custom-fields'),
        'menu_icon' => 'dashicons-businessman',
        'show_in_rest' => true,
    ));
    
    // Services Post Type
    register_post_type('service', array(
        'labels' => array(
            'name' => __('Services', 'rakesh-theme'),
            'singular_name' => __('Service', 'rakesh-theme'),
            'add_new_item' => __('Add New Service', 'rakesh-theme'),
            'edit_item' => __('Edit Service', 'rakesh-theme'),
        ),
        'public' => true,
        'show_ui' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'menu_icon' => 'dashicons-admin-tools',
        'show_in_rest' => true,
    ));
}
add_action('init', 'rakesh_register_post_types');

// Register taxonomies
function rakesh_register_taxonomies() {
    // Portfolio categories
    register_taxonomy('portfolio_category', 'portfolio', array(
        'hierarchical' => true,
        'labels' => array(
            'name' => __('Portfolio Categories', 'rakesh-theme'),
            'singular_name' => __('Portfolio Category', 'rakesh-theme'),
        ),
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'portfolio-category'),
        'show_in_rest' => true,
    ));
    
    // Skill categories
    register_taxonomy('skill_category', 'skill', array(
        'hierarchical' => true,
        'labels' => array(
            'name' => __('Skill Categories', 'rakesh-theme'),
            'singular_name' => __('Skill Category', 'rakesh-theme'),
        ),
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
    ));
}
add_action('init', 'rakesh_register_taxonomies');

// Add custom fields meta boxes
function rakesh_add_meta_boxes() {
    // Portfolio meta box
    add_meta_box(
        'portfolio_details',
        __('Portfolio Details', 'rakesh-theme'),
        'rakesh_portfolio_meta_box_callback',
        'portfolio',
        'normal',
        'high'
    );
    
    // Skills meta box
    add_meta_box(
        'skill_details',
        __('Skill Details', 'rakesh-theme'),
        'rakesh_skill_meta_box_callback',
        'skill',
        'normal',
        'high'
    );
    
    // Experience meta box
    add_meta_box(
        'experience_details',
        __('Experience Details', 'rakesh-theme'),
        'rakesh_experience_meta_box_callback',
        'experience',
        'normal',
        'high'
    );
    
    // Service meta box
    add_meta_box(
        'service_details',
        __('Service Details', 'rakesh-theme'),
        'rakesh_service_meta_box_callback',
        'service',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'rakesh_add_meta_boxes');

// Portfolio meta box callback
function rakesh_portfolio_meta_box_callback($post) {
    wp_nonce_field('rakesh_save_portfolio_meta', 'rakesh_portfolio_meta_nonce');
    
    $short_description = get_post_meta($post->ID, '_portfolio_short_description', true);
    $technologies = get_post_meta($post->ID, '_portfolio_technologies', true);
    $github_link = get_post_meta($post->ID, '_portfolio_github_link', true);
    $live_link = get_post_meta($post->ID, '_portfolio_live_link', true);
    $featured = get_post_meta($post->ID, '_portfolio_featured', true);
    $status = get_post_meta($post->ID, '_portfolio_status', true);
    $project_type = get_post_meta($post->ID, '_portfolio_type', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="portfolio_short_description"><?php _e('Short Description', 'rakesh-theme'); ?></label></th>
            <td><textarea id="portfolio_short_description" name="portfolio_short_description" rows="3" style="width:100%"><?php echo esc_textarea($short_description); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="portfolio_technologies"><?php _e('Technologies (comma separated)', 'rakesh-theme'); ?></label></th>
            <td><input type="text" id="portfolio_technologies" name="portfolio_technologies" value="<?php echo esc_attr($technologies); ?>" style="width:100%" /></td>
        </tr>
        <tr>
            <th><label for="portfolio_github_link"><?php _e('GitHub Link', 'rakesh-theme'); ?></label></th>
            <td><input type="url" id="portfolio_github_link" name="portfolio_github_link" value="<?php echo esc_url($github_link); ?>" style="width:100%" /></td>
        </tr>
        <tr>
            <th><label for="portfolio_live_link"><?php _e('Live Link', 'rakesh-theme'); ?></label></th>
            <td><input type="url" id="portfolio_live_link" name="portfolio_live_link" value="<?php echo esc_url($live_link); ?>" style="width:100%" /></td>
        </tr>
        <tr>
            <th><label for="portfolio_status"><?php _e('Status', 'rakesh-theme'); ?></label></th>
            <td>
                <select id="portfolio_status" name="portfolio_status">
                    <option value="completed" <?php selected($status, 'completed'); ?>><?php _e('Completed', 'rakesh-theme'); ?></option>
                    <option value="ongoing" <?php selected($status, 'ongoing'); ?>><?php _e('Ongoing', 'rakesh-theme'); ?></option>
                    <option value="planned" <?php selected($status, 'planned'); ?>><?php _e('Planned', 'rakesh-theme'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="portfolio_type"><?php _e('Project Type', 'rakesh-theme'); ?></label></th>
            <td>
                <select id="portfolio_type" name="portfolio_type">
                    <option value="work" <?php selected($project_type, 'work'); ?>><?php _e('Work', 'rakesh-theme'); ?></option>
                    <option value="personal" <?php selected($project_type, 'personal'); ?>><?php _e('Personal', 'rakesh-theme'); ?></option>
                    <option value="freelance" <?php selected($project_type, 'freelance'); ?>><?php _e('Freelance', 'rakesh-theme'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="portfolio_featured"><?php _e('Featured Project', 'rakesh-theme'); ?></label></th>
            <td><input type="checkbox" id="portfolio_featured" name="portfolio_featured" value="1" <?php checked($featured, '1'); ?> /></td>
        </tr>
    </table>
    <?php
}

// Skills meta box callback
function rakesh_skill_meta_box_callback($post) {
    wp_nonce_field('rakesh_save_skill_meta', 'rakesh_skill_meta_nonce');
    
    $level = get_post_meta($post->ID, '_skill_level', true);
    $years_experience = get_post_meta($post->ID, '_skill_years_experience', true);
    $icon = get_post_meta($post->ID, '_skill_icon', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="skill_level"><?php _e('Skill Level (%)', 'rakesh-theme'); ?></label></th>
            <td><input type="number" id="skill_level" name="skill_level" value="<?php echo esc_attr($level); ?>" min="0" max="100" /></td>
        </tr>
        <tr>
            <th><label for="skill_years_experience"><?php _e('Years of Experience', 'rakesh-theme'); ?></label></th>
            <td><input type="number" id="skill_years_experience" name="skill_years_experience" value="<?php echo esc_attr($years_experience); ?>" min="0" step="0.5" /></td>
        </tr>
        <tr>
            <th><label for="skill_icon"><?php _e('Icon URL or Font Awesome Class', 'rakesh-theme'); ?></label></th>
            <td><input type="text" id="skill_icon" name="skill_icon" value="<?php echo esc_attr($icon); ?>" style="width:100%" /></td>
        </tr>
    </table>
    <?php
}

// Experience meta box callback
function rakesh_experience_meta_box_callback($post) {
    wp_nonce_field('rakesh_save_experience_meta', 'rakesh_experience_meta_nonce');
    
    $company = get_post_meta($post->ID, '_experience_company', true);
    $year = get_post_meta($post->ID, '_experience_year', true);
    $current = get_post_meta($post->ID, '_experience_current', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="experience_company"><?php _e('Company', 'rakesh-theme'); ?></label></th>
            <td><input type="text" id="experience_company" name="experience_company" value="<?php echo esc_attr($company); ?>" style="width:100%" /></td>
        </tr>
        <tr>
            <th><label for="experience_year"><?php _e('Year/Period', 'rakesh-theme'); ?></label></th>
            <td><input type="text" id="experience_year" name="experience_year" value="<?php echo esc_attr($year); ?>" style="width:100%" /></td>
        </tr>
        <tr>
            <th><label for="experience_current"><?php _e('Current Position', 'rakesh-theme'); ?></label></th>
            <td><input type="checkbox" id="experience_current" name="experience_current" value="1" <?php checked($current, '1'); ?> /></td>
        </tr>
    </table>
    <?php
}

// Service meta box callback
function rakesh_service_meta_box_callback($post) {
    wp_nonce_field('rakesh_save_service_meta', 'rakesh_service_meta_nonce');
    
    $icon = get_post_meta($post->ID, '_service_icon', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="service_icon"><?php _e('Icon (Font Awesome class)', 'rakesh-theme'); ?></label></th>
            <td><input type="text" id="service_icon" name="service_icon" value="<?php echo esc_attr($icon); ?>" style="width:100%" placeholder="e.g., fas fa-laptop-code" /></td>
        </tr>
    </table>
    <?php
}

// Save meta box data
function rakesh_save_meta_boxes($post_id) {
    // Portfolio meta
    if (isset($_POST['rakesh_portfolio_meta_nonce']) && wp_verify_nonce($_POST['rakesh_portfolio_meta_nonce'], 'rakesh_save_portfolio_meta')) {
        if (isset($_POST['portfolio_short_description'])) {
            update_post_meta($post_id, '_portfolio_short_description', sanitize_textarea_field($_POST['portfolio_short_description']));
        }
        if (isset($_POST['portfolio_technologies'])) {
            update_post_meta($post_id, '_portfolio_technologies', sanitize_text_field($_POST['portfolio_technologies']));
        }
        if (isset($_POST['portfolio_github_link'])) {
            update_post_meta($post_id, '_portfolio_github_link', esc_url_raw($_POST['portfolio_github_link']));
        }
        if (isset($_POST['portfolio_live_link'])) {
            update_post_meta($post_id, '_portfolio_live_link', esc_url_raw($_POST['portfolio_live_link']));
        }
        if (isset($_POST['portfolio_status'])) {
            update_post_meta($post_id, '_portfolio_status', sanitize_text_field($_POST['portfolio_status']));
        }
        if (isset($_POST['portfolio_type'])) {
            update_post_meta($post_id, '_portfolio_type', sanitize_text_field($_POST['portfolio_type']));
        }
        update_post_meta($post_id, '_portfolio_featured', isset($_POST['portfolio_featured']) ? '1' : '0');
    }
    
    // Skill meta
    if (isset($_POST['rakesh_skill_meta_nonce']) && wp_verify_nonce($_POST['rakesh_skill_meta_nonce'], 'rakesh_save_skill_meta')) {
        if (isset($_POST['skill_level'])) {
            update_post_meta($post_id, '_skill_level', intval($_POST['skill_level']));
        }
        if (isset($_POST['skill_years_experience'])) {
            update_post_meta($post_id, '_skill_years_experience', floatval($_POST['skill_years_experience']));
        }
        if (isset($_POST['skill_icon'])) {
            update_post_meta($post_id, '_skill_icon', sanitize_text_field($_POST['skill_icon']));
        }
    }
    
    // Experience meta
    if (isset($_POST['rakesh_experience_meta_nonce']) && wp_verify_nonce($_POST['rakesh_experience_meta_nonce'], 'rakesh_save_experience_meta')) {
        if (isset($_POST['experience_company'])) {
            update_post_meta($post_id, '_experience_company', sanitize_text_field($_POST['experience_company']));
        }
        if (isset($_POST['experience_year'])) {
            update_post_meta($post_id, '_experience_year', sanitize_text_field($_POST['experience_year']));
        }
        update_post_meta($post_id, '_experience_current', isset($_POST['experience_current']) ? '1' : '0');
    }
    
    // Service meta
    if (isset($_POST['rakesh_service_meta_nonce']) && wp_verify_nonce($_POST['rakesh_service_meta_nonce'], 'rakesh_save_service_meta')) {
        if (isset($_POST['service_icon'])) {
            update_post_meta($post_id, '_service_icon', sanitize_text_field($_POST['service_icon']));
        }
    }
}
add_action('save_post', 'rakesh_save_meta_boxes');

// Add theme customizer options
function rakesh_customize_register($wp_customize) {
    // Personal Information Section
    $wp_customize->add_section('personal_info', array(
        'title' => __('Personal Information', 'rakesh-theme'),
        'priority' => 30,
    ));
    
    // Name
    $wp_customize->add_setting('site_owner_name', array(
        'default' => 'Rakesh Nandakumar',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('site_owner_name', array(
        'label' => __('Your Name', 'rakesh-theme'),
        'section' => 'personal_info',
        'type' => 'text',
    ));
    
    // Professional Titles
    $wp_customize->add_setting('professional_titles', array(
        'default' => 'Software Engineer, Technical Consultant, Full Stack Developer, Freelancer',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('professional_titles', array(
        'label' => __('Professional Titles (comma separated)', 'rakesh-theme'),
        'section' => 'personal_info',
        'type' => 'textarea',
    ));
    
    // Short Bio
    $wp_customize->add_setting('short_bio', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('short_bio', array(
        'label' => __('Short Bio', 'rakesh-theme'),
        'section' => 'personal_info',
        'type' => 'textarea',
    ));
    
    // CV Link
    $wp_customize->add_setting('cv_link', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('cv_link', array(
        'label' => __('CV/Resume Link', 'rakesh-theme'),
        'section' => 'personal_info',
        'type' => 'url',
    ));
    
    // Contact Information Section
    $wp_customize->add_section('contact_info', array(
        'title' => __('Contact Information', 'rakesh-theme'),
        'priority' => 35,
    ));
    
    // Email
    $wp_customize->add_setting('contact_email', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('contact_email', array(
        'label' => __('Email Address', 'rakesh-theme'),
        'section' => 'contact_info',
        'type' => 'email',
    ));
    
    // Phone
    $wp_customize->add_setting('contact_phone', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('contact_phone', array(
        'label' => __('Phone Number', 'rakesh-theme'),
        'section' => 'contact_info',
        'type' => 'text',
    ));
    
    // Social Media Links
    $social_networks = array(
        'linkedin' => 'LinkedIn',
        'github' => 'GitHub',
        'twitter' => 'Twitter',
        'instagram' => 'Instagram',
    );
    
    foreach ($social_networks as $key => $label) {
        $wp_customize->add_setting("social_{$key}", array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("social_{$key}", array(
            'label' => sprintf(__('%s URL', 'rakesh-theme'), $label),
            'section' => 'contact_info',
            'type' => 'url',
        ));
    }
}
add_action('customize_register', 'rakesh_customize_register');

// Widget areas
function rakesh_widgets_init() {
    register_sidebar(array(
        'name' => __('Footer Widget 1', 'rakesh-theme'),
        'id' => 'footer-1',
        'description' => __('Add widgets here to appear in your footer.', 'rakesh-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
    
    register_sidebar(array(
        'name' => __('Footer Widget 2', 'rakesh-theme'),
        'id' => 'footer-2',
        'description' => __('Add widgets here to appear in your footer.', 'rakesh-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
    
    register_sidebar(array(
        'name' => __('Footer Widget 3', 'rakesh-theme'),
        'id' => 'footer-3',
        'description' => __('Add widgets here to appear in your footer.', 'rakesh-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'rakesh_widgets_init');

// Helper functions
function get_portfolio_technologies($post_id) {
    $technologies = get_post_meta($post_id, '_portfolio_technologies', true);
    if (empty($technologies)) {
        return array();
    }
    return array_map('trim', explode(',', $technologies));
}

function display_portfolio_technologies($post_id) {
    $technologies = get_portfolio_technologies($post_id);
    if (!empty($technologies)) {
        echo '<div class="tech-stack">';
        foreach ($technologies as $tech) {
            echo '<span class="tech-tag">' . esc_html($tech) . '</span>';
        }
        echo '</div>';
    }
}

// Custom excerpt length
function rakesh_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'rakesh_excerpt_length');

// Custom excerpt more
function rakesh_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'rakesh_excerpt_more');

// Add body classes
function rakesh_body_classes($classes) {
    // Add class if it's a portfolio item
    if (is_singular('portfolio')) {
        $classes[] = 'single-portfolio';
    }
    
    // Add class for custom post types
    if (is_post_type_archive()) {
        $classes[] = 'archive-' . get_post_type();
    }
    
    return $classes;
}
add_filter('body_class', 'rakesh_body_classes');

// Flush rewrite rules on theme activation
function rakesh_theme_activation() {
    rakesh_register_post_types();
    rakesh_register_taxonomies();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'rakesh_theme_activation');

// Include additional functions
require_once get_template_directory() . '/inc/template-functions.php';
require_once get_template_directory() . '/inc/ajax-functions.php';
require_once get_template_directory() . '/inc/data-migration.php';
?>