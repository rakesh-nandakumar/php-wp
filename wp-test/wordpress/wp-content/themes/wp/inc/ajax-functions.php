<?php
/**
 * AJAX functions for theme functionality
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Load more portfolio items via AJAX
 */
function rakesh_load_more_portfolio() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'rakesh_nonce')) {
        wp_die('Security check failed');
    }
    
    $page = intval($_POST['page']);
    $posts_per_page = intval($_POST['posts_per_page']) ?: 6;
    $category = sanitize_text_field($_POST['category']);
    
    $args = array(
        'post_type' => 'portfolio',
        'post_status' => 'publish',
        'posts_per_page' => $posts_per_page,
        'paged' => $page
    );
    
    if ($category && $category !== 'all') {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'portfolio_category',
                'field' => 'slug',
                'terms' => $category
            )
        );
    }
    
    $query = new WP_Query($args);
    
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            
            // Get portfolio data
            $categories = get_the_terms(get_the_ID(), 'portfolio_category');
            $category_classes = '';
            if ($categories && !is_wp_error($categories)) {
                $category_slugs = wp_list_pluck($categories, 'slug');
                $category_classes = implode(' ', $category_slugs);
            }
            
            $featured = get_post_meta(get_the_ID(), '_portfolio_featured', true);
            $status = get_post_meta(get_the_ID(), '_portfolio_status', true);
            $github_link = get_post_meta(get_the_ID(), '_portfolio_github_link', true);
            $live_link = get_post_meta(get_the_ID(), '_portfolio_live_link', true);
            $short_desc = get_post_meta(get_the_ID(), '_portfolio_short_description', true);
            ?>
            <div class="col-lg-4 col-md-6 col-12 mt--50 portfolio-item <?php echo esc_attr($category_classes); ?>">
                <div class="rn-portfolio <?php echo $featured === '1' ? 'featured-portfolio' : ''; ?>">
                    <div class="inner">
                        <div class="thumbnail">
                            <a href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('portfolio-thumbnail'); ?>
                                <?php endif; ?>
                            </a>
                            
                            <?php if ($status) : ?>
                                <div class="portfolio-status">
                                    <span class="status-badge status-<?php echo esc_attr($status); ?>">
                                        <?php echo esc_html(ucfirst($status)); ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($featured === '1') : ?>
                                <div class="featured-badge">
                                    <span><?php esc_html_e('Featured', 'rakesh-theme'); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="content">
                            <div class="category-info">
                                <div class="category-list">
                                    <?php
                                    if ($categories && !is_wp_error($categories)) {
                                        $category_links = array();
                                        foreach ($categories as $category) {
                                            $category_links[] = '<a href="' . esc_url(get_term_link($category)) . '">' . esc_html($category->name) . '</a>';
                                        }
                                        echo implode(', ', $category_links);
                                    }
                                    ?>
                                </div>
                            </div>
                            
                            <h4 class="title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h4>
                            
                            <p class="description">
                                <?php echo esc_html($short_desc ?: wp_trim_words(get_the_content(), 20, '...')); ?>
                            </p>
                            
                            <?php display_portfolio_technologies(get_the_ID()); ?>
                            
                            <div class="portfolio-links mt--20">
                                <a href="<?php the_permalink(); ?>" class="portfolio-link details-link">
                                    <i class="feather-eye"></i> <?php esc_html_e('Details', 'rakesh-theme'); ?>
                                </a>
                                
                                <?php if ($github_link) : ?>
                                    <a href="<?php echo esc_url($github_link); ?>" target="_blank" rel="noopener noreferrer" class="portfolio-link github-link">
                                        <i class="feather-github"></i> <?php esc_html_e('Code', 'rakesh-theme'); ?>
                                    </a>
                                <?php endif; ?>
                                
                                <?php if ($live_link) : ?>
                                    <a href="<?php echo esc_url($live_link); ?>" target="_blank" rel="noopener noreferrer" class="portfolio-link live-link">
                                        <i class="feather-external-link"></i> <?php esc_html_e('Live', 'rakesh-theme'); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        wp_reset_postdata();
    }
    
    wp_die();
}
add_action('wp_ajax_load_more_portfolio', 'rakesh_load_more_portfolio');
add_action('wp_ajax_nopriv_load_more_portfolio', 'rakesh_load_more_portfolio');

/**
 * Contact form handler
 */
function rakesh_handle_contact_form() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'rakesh_nonce')) {
        wp_send_json_error(array('message' => 'Security check failed'));
    }
    
    // Sanitize form data
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $subject = sanitize_text_field($_POST['subject']);
    $message = sanitize_textarea_field($_POST['message']);
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($message)) {
        wp_send_json_error(array('message' => 'Please fill in all required fields.'));
    }
    
    // Validate email
    if (!is_email($email)) {
        wp_send_json_error(array('message' => 'Please enter a valid email address.'));
    }
    
    // Get admin email
    $admin_email = get_theme_mod('contact_email', get_option('admin_email'));
    $site_name = get_bloginfo('name');
    $owner_name = get_theme_mod('site_owner_name', $site_name);
    
    // Prepare email
    $email_subject = sprintf('[%s] Contact Form: %s', $site_name, $subject ?: 'New Message');
    $email_message = sprintf(
        "New contact form submission:\n\n" .
        "Name: %s\n" .
        "Email: %s\n" .
        "Subject: %s\n\n" .
        "Message:\n%s\n\n" .
        "---\n" .
        "This message was sent from %s (%s)",
        $name,
        $email,
        $subject,
        $message,
        $site_name,
        home_url()
    );
    
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . $site_name . ' <' . get_option('admin_email') . '>',
        'Reply-To: ' . $name . ' <' . $email . '>'
    );
    
    // Send email
    $mail_sent = wp_mail($admin_email, $email_subject, $email_message, $headers);
    
    if ($mail_sent) {
        // Save contact form submission to database (optional)
        $submission_data = array(
            'post_title' => sprintf('Contact from %s - %s', $name, date('Y-m-d H:i:s')),
            'post_content' => $message,
            'post_type' => 'contact_submission',
            'post_status' => 'private',
            'meta_input' => array(
                '_contact_name' => $name,
                '_contact_email' => $email,
                '_contact_subject' => $subject,
                '_contact_ip' => $_SERVER['REMOTE_ADDR'],
                '_contact_user_agent' => $_SERVER['HTTP_USER_AGENT']
            )
        );
        
        wp_insert_post($submission_data);
        
        wp_send_json_success(array(
            'message' => 'Thank you for your message! I will get back to you soon.'
        ));
    } else {
        wp_send_json_error(array(
            'message' => 'Sorry, there was an error sending your message. Please try again later.'
        ));
    }
}
add_action('wp_ajax_contact_form_submit', 'rakesh_handle_contact_form');
add_action('wp_ajax_nopriv_contact_form_submit', 'rakesh_handle_contact_form');

/**
 * Search suggestions via AJAX
 */
function rakesh_search_suggestions() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'rakesh_nonce')) {
        wp_die('Security check failed');
    }
    
    $search_term = sanitize_text_field($_POST['search_term']);
    
    if (strlen($search_term) < 2) {
        wp_send_json_error(array('message' => 'Search term too short'));
    }
    
    // Search in multiple post types
    $results = array();
    
    // Search in posts
    $posts = get_posts(array(
        'post_type' => 'post',
        'post_status' => 'publish',
        's' => $search_term,
        'posts_per_page' => 5
    ));
    
    foreach ($posts as $post) {
        $results[] = array(
            'title' => $post->post_title,
            'url' => get_permalink($post->ID),
            'type' => 'Blog Post',
            'excerpt' => wp_trim_words($post->post_content, 15, '...')
        );
    }
    
    // Search in portfolio
    $portfolio = get_posts(array(
        'post_type' => 'portfolio',
        'post_status' => 'publish',
        's' => $search_term,
        'posts_per_page' => 5
    ));
    
    foreach ($portfolio as $item) {
        $results[] = array(
            'title' => $item->post_title,
            'url' => get_permalink($item->ID),
            'type' => 'Portfolio',
            'excerpt' => get_post_meta($item->ID, '_portfolio_short_description', true)
        );
    }
    
    wp_send_json_success($results);
}
add_action('wp_ajax_search_suggestions', 'rakesh_search_suggestions');
add_action('wp_ajax_nopriv_search_suggestions', 'rakesh_search_suggestions');

/**
 * Get portfolio filter results via AJAX
 */
function rakesh_filter_portfolio() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'rakesh_nonce')) {
        wp_die('Security check failed');
    }
    
    $category = sanitize_text_field($_POST['category']);
    $posts_per_page = intval($_POST['posts_per_page']) ?: 12;
    
    $args = array(
        'post_type' => 'portfolio',
        'post_status' => 'publish',
        'posts_per_page' => $posts_per_page,
        'orderby' => 'date',
        'order' => 'DESC'
    );
    
    if ($category && $category !== 'all') {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'portfolio_category',
                'field' => 'slug',
                'terms' => $category
            )
        );
    }
    
    $query = new WP_Query($args);
    
    ob_start();
    
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            
            // Use the same template as archive-portfolio.php
            get_template_part('template-parts/content', 'portfolio-item');
        }
        wp_reset_postdata();
    } else {
        echo '<div class="col-12 text-center"><p>' . esc_html__('No portfolio items found.', 'rakesh-theme') . '</p></div>';
    }
    
    $content = ob_get_clean();
    
    wp_send_json_success(array(
        'content' => $content,
        'found_posts' => $query->found_posts,
        'max_pages' => $query->max_num_pages
    ));
}
add_action('wp_ajax_filter_portfolio', 'rakesh_filter_portfolio');
add_action('wp_ajax_nopriv_filter_portfolio', 'rakesh_filter_portfolio');

/**
 * Like/Unlike post functionality
 */
function rakesh_toggle_post_like() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'rakesh_nonce')) {
        wp_die('Security check failed');
    }
    
    $post_id = intval($_POST['post_id']);
    $user_ip = $_SERVER['REMOTE_ADDR'];
    
    if (!$post_id) {
        wp_send_json_error(array('message' => 'Invalid post ID'));
    }
    
    // Get current likes
    $likes = get_post_meta($post_id, '_post_likes', true) ?: array();
    $like_count = intval(get_post_meta($post_id, '_post_like_count', true));
    
    // Check if user already liked
    $user_liked = in_array($user_ip, $likes);
    
    if ($user_liked) {
        // Unlike
        $likes = array_diff($likes, array($user_ip));
        $like_count = max(0, $like_count - 1);
        $action = 'unliked';
    } else {
        // Like
        $likes[] = $user_ip;
        $like_count++;
        $action = 'liked';
    }
    
    // Update meta
    update_post_meta($post_id, '_post_likes', $likes);
    update_post_meta($post_id, '_post_like_count', $like_count);
    
    wp_send_json_success(array(
        'action' => $action,
        'like_count' => $like_count,
        'message' => $action === 'liked' ? 'Post liked!' : 'Post unliked!'
    ));
}
add_action('wp_ajax_toggle_post_like', 'rakesh_toggle_post_like');
add_action('wp_ajax_nopriv_toggle_post_like', 'rakesh_toggle_post_like');

/**
 * Register contact submission post type for storing form submissions
 */
function rakesh_register_contact_submission_post_type() {
    register_post_type('contact_submission', array(
        'labels' => array(
            'name' => __('Contact Submissions', 'rakesh-theme'),
            'singular_name' => __('Contact Submission', 'rakesh-theme'),
            'menu_name' => __('Contact Forms', 'rakesh-theme'),
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'capability_type' => 'post',
        'supports' => array('title', 'editor', 'custom-fields'),
        'menu_icon' => 'dashicons-email-alt',
    ));
}
add_action('init', 'rakesh_register_contact_submission_post_type');
?>