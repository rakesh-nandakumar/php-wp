<?php
/**
 * Template functions and utilities
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get portfolio items with various filters
 */
function get_portfolio_items($args = array()) {
    $defaults = array(
        'post_type' => 'portfolio',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC'
    );
    
    $args = wp_parse_args($args, $defaults);
    return new WP_Query($args);
}

/**
 * Get featured portfolio items
 */
function get_featured_portfolio_items($limit = 3) {
    return get_portfolio_items(array(
        'posts_per_page' => $limit,
        'meta_query' => array(
            array(
                'key' => '_portfolio_featured',
                'value' => '1',
                'compare' => '='
            )
        )
    ));
}

/**
 * Get skills with various filters
 */
function get_skills($args = array()) {
    $defaults = array(
        'post_type' => 'skill',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'meta_key' => '_skill_level',
        'orderby' => 'meta_value_num',
        'order' => 'DESC'
    );
    
    $args = wp_parse_args($args, $defaults);
    return new WP_Query($args);
}

/**
 * Get experience items
 */
function get_experience_items($args = array()) {
    $defaults = array(
        'post_type' => 'experience',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC'
    );
    
    $args = wp_parse_args($args, $defaults);
    return new WP_Query($args);
}

/**
 * Get services
 */
function get_services($args = array()) {
    $defaults = array(
        'post_type' => 'service',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'menu_order',
        'order' => 'ASC'
    );
    
    $args = wp_parse_args($args, $defaults);
    return new WP_Query($args);
}

/**
 * Display breadcrumbs
 */
function rakesh_breadcrumb() {
    if (is_front_page()) {
        return;
    }
    
    echo '<div class="breadcrumb-area">';
    echo '<div class="breadcrumb-inner">';
    echo '<ul class="breadcrumb">';
    
    // Home link
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'rakesh-theme') . '</a></li>';
    
    if (is_category()) {
        echo '<li class="current">' . single_cat_title('', false) . '</li>';
    } elseif (is_single()) {
        if (get_post_type() === 'portfolio') {
            echo '<li><a href="' . esc_url(get_post_type_archive_link('portfolio')) . '">' . esc_html__('Portfolio', 'rakesh-theme') . '</a></li>';
        } elseif (get_post_type() === 'post') {
            echo '<li><a href="' . esc_url(get_permalink(get_option('page_for_posts'))) . '">' . esc_html__('Blog', 'rakesh-theme') . '</a></li>';
        }
        echo '<li class="current">' . get_the_title() . '</li>';
    } elseif (is_page()) {
        echo '<li class="current">' . get_the_title() . '</li>';
    } elseif (is_post_type_archive()) {
        echo '<li class="current">' . post_type_archive_title('', false) . '</li>';
    } elseif (is_home()) {
        echo '<li class="current">' . esc_html__('Blog', 'rakesh-theme') . '</li>';
    }
    
    echo '</ul>';
    echo '</div>';
    echo '</div>';
}

/**
 * Get reading time for a post
 */
function get_reading_time($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    // Check if custom reading time is set
    $custom_time = get_post_meta($post_id, '_blog_read_time', true);
    if ($custom_time) {
        return $custom_time;
    }
    
    // Calculate reading time
    $content = get_post_field('post_content', $post_id);
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // Assume 200 words per minute
    
    return $reading_time . ' min read';
}

/**
 * Get social sharing links
 */
function get_social_sharing_links($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $post_title = get_the_title($post_id);
    $post_url = get_permalink($post_id);
    $post_excerpt = get_the_excerpt($post_id);
    
    $sharing_links = array(
        'facebook' => array(
            'url' => 'https://www.facebook.com/sharer/sharer.php?u=' . urlencode($post_url),
            'label' => esc_html__('Share on Facebook', 'rakesh-theme'),
            'icon' => 'feather-facebook'
        ),
        'twitter' => array(
            'url' => 'https://twitter.com/intent/tweet?text=' . urlencode($post_title) . '&url=' . urlencode($post_url),
            'label' => esc_html__('Share on Twitter', 'rakesh-theme'),
            'icon' => 'feather-twitter'
        ),
        'linkedin' => array(
            'url' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . urlencode($post_url),
            'label' => esc_html__('Share on LinkedIn', 'rakesh-theme'),
            'icon' => 'feather-linkedin'
        ),
        'email' => array(
            'url' => 'mailto:?subject=' . urlencode($post_title) . '&body=' . urlencode($post_excerpt . ' ' . $post_url),
            'label' => esc_html__('Share via Email', 'rakesh-theme'),
            'icon' => 'feather-mail'
        )
    );
    
    return $sharing_links;
}

/**
 * Display social sharing buttons
 */
function display_social_sharing_buttons($post_id = null) {
    $sharing_links = get_social_sharing_links($post_id);
    
    echo '<div class="social-sharing">';
    echo '<h6>' . esc_html__('Share this post:', 'rakesh-theme') . '</h6>';
    echo '<ul class="social-share">';
    
    foreach ($sharing_links as $network => $link) {
        echo '<li>';
        echo '<a href="' . esc_url($link['url']) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr($link['label']) . '">';
        echo '<i class="' . esc_attr($link['icon']) . '"></i>';
        echo '</a>';
        echo '</li>';
    }
    
    echo '</ul>';
    echo '</div>';
}

/**
 * Get related posts
 */
function get_related_posts($post_id = null, $limit = 3) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $post_type = get_post_type($post_id);
    
    if ($post_type === 'portfolio') {
        // Get related portfolio items by category
        $categories = get_the_terms($post_id, 'portfolio_category');
        if ($categories && !is_wp_error($categories)) {
            $category_ids = wp_list_pluck($categories, 'term_id');
            
            return new WP_Query(array(
                'post_type' => 'portfolio',
                'posts_per_page' => $limit,
                'post__not_in' => array($post_id),
                'tax_query' => array(
                    array(
                        'taxonomy' => 'portfolio_category',
                        'field' => 'term_id',
                        'terms' => $category_ids,
                        'operator' => 'IN'
                    )
                )
            ));
        }
    } elseif ($post_type === 'post') {
        // Get related blog posts by category and tags
        $categories = get_the_category($post_id);
        $tags = get_the_tags($post_id);
        
        $tax_query = array('relation' => 'OR');
        
        if ($categories) {
            $category_ids = wp_list_pluck($categories, 'term_id');
            $tax_query[] = array(
                'taxonomy' => 'category',
                'field' => 'term_id',
                'terms' => $category_ids,
                'operator' => 'IN'
            );
        }
        
        if ($tags) {
            $tag_ids = wp_list_pluck($tags, 'term_id');
            $tax_query[] = array(
                'taxonomy' => 'post_tag',
                'field' => 'term_id',
                'terms' => $tag_ids,
                'operator' => 'IN'
            );
        }
        
        return new WP_Query(array(
            'post_type' => 'post',
            'posts_per_page' => $limit,
            'post__not_in' => array($post_id),
            'tax_query' => $tax_query
        ));
    }
    
    return null;
}

/**
 * Display related posts
 */
function display_related_posts($post_id = null, $limit = 3) {
    $related_posts = get_related_posts($post_id, $limit);
    
    if (!$related_posts || !$related_posts->have_posts()) {
        return;
    }
    
    echo '<div class="related-posts mt--70">';
    echo '<div class="section-title">';
    echo '<h3>' . esc_html__('Related Posts', 'rakesh-theme') . '</h3>';
    echo '</div>';
    echo '<div class="row">';
    
    while ($related_posts->have_posts()) {
        $related_posts->the_post();
        ?>
        <div class="col-lg-4 col-md-6 col-12">
            <div class="related-post-item">
                <div class="thumbnail">
                    <a href="<?php the_permalink(); ?>">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium'); ?>
                        <?php endif; ?>
                    </a>
                </div>
                <div class="content">
                    <h5><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
                    <p><?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?></p>
                </div>
            </div>
        </div>
        <?php
    }
    
    echo '</div>';
    echo '</div>';
    
    wp_reset_postdata();
}

/**
 * Get portfolio filter terms
 */
function get_portfolio_filter_terms() {
    return get_terms(array(
        'taxonomy' => 'portfolio_category',
        'hide_empty' => true,
        'orderby' => 'count',
        'order' => 'DESC'
    ));
}

/**
 * Format skill level as progress bar
 */
function format_skill_progress($level, $skill_name = '') {
    $level = intval($level);
    if ($level < 0) $level = 0;
    if ($level > 100) $level = 100;
    
    return array(
        'percentage' => $level,
        'width_style' => 'width: ' . $level . '%',
        'aria_value' => $level,
        'display_text' => $level . '%'
    );
}

/**
 * Get portfolio statistics
 */
function get_portfolio_statistics() {
    $stats = array();
    
    // Total projects
    $total_projects = wp_count_posts('portfolio');
    $stats['total_projects'] = $total_projects->publish;
    
    // Completed projects
    $completed = new WP_Query(array(
        'post_type' => 'portfolio',
        'meta_query' => array(
            array(
                'key' => '_portfolio_status',
                'value' => 'completed',
                'compare' => '='
            )
        ),
        'fields' => 'ids'
    ));
    $stats['completed_projects'] = $completed->found_posts;
    
    // Ongoing projects
    $ongoing = new WP_Query(array(
        'post_type' => 'portfolio',
        'meta_query' => array(
            array(
                'key' => '_portfolio_status',
                'value' => 'ongoing',
                'compare' => '='
            )
        ),
        'fields' => 'ids'
    ));
    $stats['ongoing_projects'] = $ongoing->found_posts;
    
    // Featured projects
    $featured = new WP_Query(array(
        'post_type' => 'portfolio',
        'meta_query' => array(
            array(
                'key' => '_portfolio_featured',
                'value' => '1',
                'compare' => '='
            )
        ),
        'fields' => 'ids'
    ));
    $stats['featured_projects'] = $featured->found_posts;
    
    return $stats;
}

/**
 * Custom pagination for portfolio and blog
 */
function rakesh_pagination($query = null) {
    global $wp_query;
    
    if (!$query) {
        $query = $wp_query;
    }
    
    $total_pages = $query->max_num_pages;
    
    if ($total_pages > 1) {
        $current_page = max(1, get_query_var('paged'));
        
        echo '<div class="rn-pagination">';
        echo '<nav aria-label="' . esc_attr__('Pagination Navigation', 'rakesh-theme') . '">';
        
        echo paginate_links(array(
            'base' => get_pagenum_link(1) . '%_%',
            'format' => 'page/%#%/',
            'current' => $current_page,
            'total' => $total_pages,
            'prev_text' => '<i class="feather-chevron-left"></i>',
            'next_text' => '<i class="feather-chevron-right"></i>',
            'mid_size' => 2,
            'type' => 'list'
        ));
        
        echo '</nav>';
        echo '</div>';
    }
}

/**
 * Enqueue additional scripts for specific templates
 */
function rakesh_conditional_scripts() {
    if (is_post_type_archive('portfolio') || is_tax('portfolio_category')) {
        wp_enqueue_script('isotope', 'https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js', array('jquery'), '3.0.6', true);
        wp_enqueue_script('rakesh-portfolio-filter', get_template_directory_uri() . '/assets/js/portfolio-filter.js', array('jquery', 'isotope'), '1.0.0', true);
    }
    
    if (is_singular('portfolio') || is_singular('post')) {
        wp_enqueue_script('rakesh-single-post', get_template_directory_uri() . '/assets/js/single-post.js', array('jquery'), '1.0.0', true);
    }
}
add_action('wp_enqueue_scripts', 'rakesh_conditional_scripts');
?>