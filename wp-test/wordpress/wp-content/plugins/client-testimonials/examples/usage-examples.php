<?php
/**
 * Demonstration script for Client Testimonials Plugin
 * 
 * This file shows different ways you can use the testimonials
 * Copy any of these functions to your theme's functions.php file
 * or create your own variations based on these examples
 * 
 * Note: Some of these are just examples - don't use all of them at once!
 */

// Add testimonials to homepage content (alternative method)
function add_testimonials_to_homepage_content($content) {
    if (is_front_page() && is_main_query()) {
        $testimonials_html = do_shortcode('[testimonials_carousel limit="4"]');
        $content .= '<div class="homepage-testimonials-wrapper">' . $testimonials_html . '</div>';
    }
    return $content;
}
// Uncomment to use this method instead of automatic insertion
// add_filter('the_content', 'add_testimonials_to_homepage_content');

// Add testimonials widget to sidebar
function register_testimonials_widget() {
    register_sidebar(array(
        'name' => 'Testimonials Sidebar',
        'id' => 'testimonials-sidebar',
        'description' => 'Sidebar for testimonials',
        'before_widget' => '<div class="testimonials-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'register_testimonials_widget');

// Custom function to get testimonials data
function get_client_testimonials($args = array()) {
    $defaults = array(
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'meta_query' => array()
    );
    
    $args = wp_parse_args($args, $defaults);
    $args['post_type'] = 'client_testimonial';
    $args['post_status'] = 'publish';
    
    return new WP_Query($args);
}

// Get testimonials by rating
function get_testimonials_by_rating($rating = 5, $limit = 4) {
    return get_client_testimonials(array(
        'posts_per_page' => $limit,
        'meta_query' => array(
            array(
                'key' => '_rating',
                'value' => $rating,
                'compare' => '='
            )
        )
    ));
}

// Get testimonials by company
function get_testimonials_by_company($company, $limit = 4) {
    return get_client_testimonials(array(
        'posts_per_page' => $limit,
        'meta_query' => array(
            array(
                'key' => '_client_company',
                'value' => $company,
                'compare' => 'LIKE'
            )
        )
    ));
}

// Display testimonials in different layouts
function display_testimonials_grid($limit = 6) {
    $testimonials = get_client_testimonials(array('posts_per_page' => $limit));
    
    if (!$testimonials->have_posts()) {
        return '<p>No testimonials found.</p>';
    }
    
    ob_start();
    ?>
    <div class="testimonials-grid-layout">
        <?php while ($testimonials->have_posts()) : $testimonials->the_post(); ?>
            <div class="testimonial-grid-item">
                <div class="testimonial-content">
                    <?php if (has_post_thumbnail()): ?>
                        <div class="testimonial-avatar">
                            <?php the_post_thumbnail('thumbnail'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="testimonial-text">
                        <blockquote><?php echo wp_trim_words(get_the_content(), 20); ?></blockquote>
                        
                        <div class="testimonial-author">
                            <?php 
                            $client_name = get_post_meta(get_the_ID(), '_client_name', true);
                            $rating = get_post_meta(get_the_ID(), '_rating', true);
                            ?>
                            
                            <?php if ($client_name): ?>
                                <cite><?php echo esc_html($client_name); ?></cite>
                            <?php endif; ?>
                            
                            <?php if ($rating): ?>
                                <div class="rating">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <span class="star <?php echo $i <= intval($rating) ? 'filled' : ''; ?>">★</span>
                                    <?php endfor; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    
    <style>
    .testimonials-grid-layout {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin: 20px 0;
    }
    
    .testimonial-grid-item {
        background: #f9f9f9;
        padding: 20px;
        border-radius: 10px;
        border-left: 4px solid #007cba;
    }
    
    .testimonial-avatar img {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        float: left;
        margin-right: 15px;
    }
    
    .testimonial-text blockquote {
        font-style: italic;
        margin: 0 0 15px 0;
        color: #555;
    }
    
    .testimonial-author {
        clear: both;
        text-align: right;
        font-size: 0.9em;
    }
    
    .testimonial-author cite {
        font-weight: bold;
        color: #007cba;
    }
    
    .rating .star {
        color: #ddd;
        font-size: 1.2em;
    }
    
    .rating .star.filled {
        color: #ffc107;
    }
    </style>
    <?php
    wp_reset_postdata();
    return ob_get_clean();
}

// Shortcode for grid layout
add_shortcode('testimonials_grid', function($atts) {
    $atts = shortcode_atts(array(
        'limit' => 6
    ), $atts);
    
    return display_testimonials_grid(intval($atts['limit']));
});

// Add testimonials to footer
function add_testimonials_to_footer() {
    if (is_front_page()) {
        echo '<div class="footer-testimonials">';
        echo '<div class="container">';
        echo '<h3>Customer Reviews</h3>';
        echo do_shortcode('[testimonials_carousel limit="3"]');
        echo '</div>';
        echo '</div>';
    }
}
// Uncomment to add testimonials to footer
// add_action('wp_footer', 'add_testimonials_to_footer');

// AJAX handler for loading more testimonials
function load_more_testimonials() {
    $page = intval($_POST['page']);
    $per_page = intval($_POST['per_page']);
    
    $testimonials = get_client_testimonials(array(
        'posts_per_page' => $per_page,
        'paged' => $page
    ));
    
    if ($testimonials->have_posts()) {
        while ($testimonials->have_posts()) {
            $testimonials->the_post();
            // Output testimonial HTML
            include(locate_template('template-parts/testimonial-item.php'));
        }
    }
    
    wp_reset_postdata();
    wp_die();
}
add_action('wp_ajax_load_more_testimonials', 'load_more_testimonials');
add_action('wp_ajax_nopriv_load_more_testimonials', 'load_more_testimonials');

// Custom REST API endpoint for testimonials
function register_testimonials_rest_route() {
    register_rest_route('testimonials/v1', '/latest', array(
        'methods' => 'GET',
        'callback' => 'get_latest_testimonials_rest',
        'permission_callback' => '__return_true'
    ));
}
add_action('rest_api_init', 'register_testimonials_rest_route');

function get_latest_testimonials_rest($request) {
    $limit = $request->get_param('limit') ?: 4;
    
    $testimonials = get_client_testimonials(array(
        'posts_per_page' => $limit
    ));
    
    $data = array();
    
    if ($testimonials->have_posts()) {
        while ($testimonials->have_posts()) {
            $testimonials->the_post();
            
            $data[] = array(
                'id' => get_the_ID(),
                'title' => get_the_title(),
                'content' => get_the_content(),
                'client_name' => get_post_meta(get_the_ID(), '_client_name', true),
                'client_position' => get_post_meta(get_the_ID(), '_client_position', true),
                'client_company' => get_post_meta(get_the_ID(), '_client_company', true),
                'rating' => get_post_meta(get_the_ID(), '_rating', true),
                'featured_image' => get_the_post_thumbnail_url(get_the_ID(), 'thumbnail'),
                'permalink' => get_permalink()
            );
        }
    }
    
    wp_reset_postdata();
    
    return new WP_REST_Response($data, 200);
}

// Usage examples:

/* 
SHORTCODE EXAMPLES:

1. Basic carousel (default 4 items):
[testimonials_carousel]

2. Custom limit:
[testimonials_carousel limit="6"]

3. Grid layout:
[testimonials_grid limit="8"]

4. Order by title:
[testimonials_carousel orderby="title" order="ASC"]

PHP EXAMPLES:

1. Get 5-star testimonials:
$five_star = get_testimonials_by_rating(5, 6);

2. Get testimonials from specific company:
$company_testimonials = get_testimonials_by_company('Tech Solutions', 3);

3. Display grid layout:
echo display_testimonials_grid(9);

4. Custom query:
$recent = get_client_testimonials(array(
    'posts_per_page' => 8,
    'orderby' => 'date',
    'order' => 'DESC'
));

REST API EXAMPLES:

Get latest testimonials:
GET /wp-json/testimonials/v1/latest
GET /wp-json/testimonials/v1/latest?limit=6

JAVASCRIPT EXAMPLE:

fetch('/wp-json/testimonials/v1/latest?limit=5')
    .then(response => response.json())
    .then(testimonials => {
        console.log(testimonials);
        // Use testimonials data
    });

*/