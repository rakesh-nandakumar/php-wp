<?php
/**
 * Data Migration Script - Import JSON data to WordPress
 * 
 * This script imports data from the original Next.js JSON files into WordPress
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class RakeshDataMigration {
    
    private $json_data_path;
    
    public function __construct() {
        $this->json_data_path = get_template_directory() . '/../data/';
    }
    
    /**
     * Main migration function
     */
    public function migrate_all_data() {
        $results = array();
        
        try {
            $results['portfolio'] = $this->migrate_portfolio_data();
            $results['about'] = $this->migrate_about_data();
            $results['services'] = $this->migrate_services_data();
            $results['blogs'] = $this->migrate_blog_data();
            
            return $results;
        } catch (Exception $e) {
            return array('error' => $e->getMessage());
        }
    }
    
    /**
     * Migrate portfolio data from portfolio.json
     */
    public function migrate_portfolio_data() {
        $json_file = $this->json_data_path . 'portfolio.json';
        
        if (!file_exists($json_file)) {
            return array('error' => 'Portfolio JSON file not found');
        }
        
        $json_data = file_get_contents($json_file);
        $portfolio_data = json_decode($json_data, true);
        
        if (!$portfolio_data) {
            return array('error' => 'Invalid portfolio JSON data');
        }
        
        $imported = 0;
        $skipped = array();
        
        foreach ($portfolio_data as $item) {
            // Check if portfolio item already exists
            $existing = get_posts(array(
                'post_type' => 'portfolio',
                'title' => $item['title'],
                'post_status' => 'any',
                'numberposts' => 1
            ));
            
            if (!empty($existing)) {
                $skipped[] = $item['title'];
                continue;
            }
            
            // Create portfolio post
            $post_data = array(
                'post_title' => sanitize_text_field($item['title']),
                'post_content' => wp_kses_post($item['longDescription'] ?? ''),
                'post_excerpt' => sanitize_text_field($item['shortDescription'] ?? ''),
                'post_status' => 'publish',
                'post_type' => 'portfolio',
                'post_author' => 1
            );
            
            $post_id = wp_insert_post($post_data);
            
            if ($post_id && !is_wp_error($post_id)) {
                // Set featured image if exists
                if (!empty($item['image'])) {
                    $this->set_featured_image_from_path($post_id, $item['image']);
                }
                
                // Add meta fields
                update_post_meta($post_id, '_portfolio_short_description', sanitize_text_field($item['shortDescription'] ?? ''));
                update_post_meta($post_id, '_portfolio_technologies', sanitize_text_field(implode(', ', $item['technologies'] ?? array())));
                update_post_meta($post_id, '_portfolio_github_link', esc_url_raw($item['githubLink'] ?? ''));
                update_post_meta($post_id, '_portfolio_live_link', esc_url_raw($item['liveLink'] ?? ''));
                update_post_meta($post_id, '_portfolio_featured', $item['featured'] ? '1' : '0');
                update_post_meta($post_id, '_portfolio_status', sanitize_text_field($item['status'] ?? 'completed'));
                update_post_meta($post_id, '_portfolio_type', sanitize_text_field($item['type'] ?? 'personal'));
                
                // Set portfolio category
                if (!empty($item['category'])) {
                    $term = get_term_by('name', $item['category'], 'portfolio_category');
                    if (!$term) {
                        $term = wp_insert_term($item['category'], 'portfolio_category');
                        if (!is_wp_error($term)) {
                            $term_id = $term['term_id'];
                        }
                    } else {
                        $term_id = $term->term_id;
                    }
                    
                    if (isset($term_id)) {
                        wp_set_post_terms($post_id, array($term_id), 'portfolio_category');
                    }
                }
                
                $imported++;
            }
        }
        
        return array(
            'imported' => $imported,
            'skipped' => count($skipped),
            'skipped_titles' => $skipped
        );
    }
    
    /**
     * Migrate about data from about.json
     */
    public function migrate_about_data() {
        $json_file = $this->json_data_path . 'about.json';
        
        if (!file_exists($json_file)) {
            return array('error' => 'About JSON file not found');
        }
        
        $json_data = file_get_contents($json_file);
        $about_data = json_decode($json_data, true);
        
        if (!$about_data) {
            return array('error' => 'Invalid about JSON data');
        }
        
        // Update theme customizer options
        set_theme_mod('site_owner_name', sanitize_text_field($about_data['name'] ?? ''));
        set_theme_mod('professional_titles', sanitize_textarea_field(implode(', ', $about_data['title'] ?? array())));
        set_theme_mod('short_bio', sanitize_textarea_field($about_data['shortBio'] ?? ''));
        set_theme_mod('cv_link', esc_url_raw($about_data['cvLink'] ?? ''));
        
        // Import skills
        $skills_imported = 0;
        if (!empty($about_data['techStack'])) {
            foreach ($about_data['techStack'] as $skill) {
                // Check if skill already exists
                $existing = get_posts(array(
                    'post_type' => 'skill',
                    'title' => $skill['name'],
                    'post_status' => 'any',
                    'numberposts' => 1
                ));
                
                if (empty($existing)) {
                    $post_data = array(
                        'post_title' => sanitize_text_field($skill['name']),
                        'post_content' => wp_kses_post($skill['description'] ?? ''),
                        'post_status' => 'publish',
                        'post_type' => 'skill',
                        'post_author' => 1
                    );
                    
                    $post_id = wp_insert_post($post_data);
                    
                    if ($post_id && !is_wp_error($post_id)) {
                        update_post_meta($post_id, '_skill_level', intval($skill['level'] ?? 85));
                        update_post_meta($post_id, '_skill_years_experience', floatval($skill['yearsOfExperience'] ?? 0));
                        update_post_meta($post_id, '_skill_icon', sanitize_text_field($skill['icon'] ?? ''));
                        
                        // Set skill category
                        if (!empty($skill['category'])) {
                            $term = get_term_by('name', $skill['category'], 'skill_category');
                            if (!$term) {
                                $term = wp_insert_term($skill['category'], 'skill_category');
                                if (!is_wp_error($term)) {
                                    $term_id = $term['term_id'];
                                }
                            } else {
                                $term_id = $term->term_id;
                            }
                            
                            if (isset($term_id)) {
                                wp_set_post_terms($post_id, array($term_id), 'skill_category');
                            }
                        }
                        
                        $skills_imported++;
                    }
                }
            }
        }
        
        // Import experience
        $experience_imported = 0;
        if (!empty($about_data['experience'])) {
            foreach ($about_data['experience'] as $exp) {
                // Check if experience already exists
                $existing = get_posts(array(
                    'post_type' => 'experience',
                    'title' => $exp['title'] . ' at ' . $exp['company'],
                    'post_status' => 'any',
                    'numberposts' => 1
                ));
                
                if (empty($existing)) {
                    $post_data = array(
                        'post_title' => sanitize_text_field($exp['title'] . ' at ' . $exp['company']),
                        'post_content' => wp_kses_post($exp['description'] ?? ''),
                        'post_status' => 'publish',
                        'post_type' => 'experience',
                        'post_author' => 1
                    );
                    
                    $post_id = wp_insert_post($post_data);
                    
                    if ($post_id && !is_wp_error($post_id)) {
                        update_post_meta($post_id, '_experience_company', sanitize_text_field($exp['company'] ?? ''));
                        update_post_meta($post_id, '_experience_year', sanitize_text_field($exp['year'] ?? ''));
                        update_post_meta($post_id, '_experience_current', strpos(strtolower($exp['year'] ?? ''), 'present') !== false ? '1' : '0');
                        
                        $experience_imported++;
                    }
                }
            }
        }
        
        return array(
            'personal_info' => 'updated',
            'skills_imported' => $skills_imported,
            'experience_imported' => $experience_imported
        );
    }
    
    /**
     * Migrate services data from services.json
     */
    public function migrate_services_data() {
        $json_file = $this->json_data_path . 'services.json';
        
        if (!file_exists($json_file)) {
            return array('error' => 'Services JSON file not found');
        }
        
        $json_data = file_get_contents($json_file);
        $services_data = json_decode($json_data, true);
        
        if (!$services_data || !isset($services_data['services'])) {
            return array('error' => 'Invalid services JSON data');
        }
        
        $imported = 0;
        $skipped = array();
        
        foreach ($services_data['services'] as $service) {
            // Check if service already exists
            $existing = get_posts(array(
                'post_type' => 'service',
                'title' => $service['title'],
                'post_status' => 'any',
                'numberposts' => 1
            ));
            
            if (!empty($existing)) {
                $skipped[] = $service['title'];
                continue;
            }
            
            $post_data = array(
                'post_title' => sanitize_text_field($service['title']),
                'post_content' => wp_kses_post($service['description'] ?? ''),
                'post_status' => 'publish',
                'post_type' => 'service',
                'post_author' => 1
            );
            
            $post_id = wp_insert_post($post_data);
            
            if ($post_id && !is_wp_error($post_id)) {
                update_post_meta($post_id, '_service_icon', sanitize_text_field('feather-' . ($service['icon'] ?? 'monitor')));
                $imported++;
            }
        }
        
        return array(
            'imported' => $imported,
            'skipped' => count($skipped),
            'skipped_titles' => $skipped
        );
    }
    
    /**
     * Migrate blog data from blogs.json
     */
    public function migrate_blog_data() {
        $json_file = $this->json_data_path . 'blogs.json';
        
        if (!file_exists($json_file)) {
            return array('error' => 'Blogs JSON file not found');
        }
        
        $json_data = file_get_contents($json_file);
        $blogs_data = json_decode($json_data, true);
        
        if (!$blogs_data) {
            return array('error' => 'Invalid blogs JSON data');
        }
        
        $imported = 0;
        $skipped = array();
        
        foreach ($blogs_data as $blog) {
            // Check if blog post already exists
            $existing = get_posts(array(
                'post_type' => 'post',
                'title' => $blog['title'],
                'post_status' => 'any',
                'numberposts' => 1
            ));
            
            if (!empty($existing)) {
                $skipped[] = $blog['title'];
                continue;
            }
            
            $post_data = array(
                'post_title' => sanitize_text_field($blog['title']),
                'post_content' => wp_kses_post($blog['content'] ?? ''),
                'post_excerpt' => sanitize_text_field($blog['excerpt'] ?? ''),
                'post_status' => 'publish',
                'post_type' => 'post',
                'post_author' => 1,
                'post_date' => date('Y-m-d H:i:s', strtotime($blog['publishDate'] ?? 'now'))
            );
            
            $post_id = wp_insert_post($post_data);
            
            if ($post_id && !is_wp_error($post_id)) {
                // Set featured image if exists
                if (!empty($blog['image'])) {
                    $this->set_featured_image_from_path($post_id, $blog['image']);
                }
                
                // Add custom fields
                update_post_meta($post_id, '_blog_read_time', sanitize_text_field($blog['readTime'] ?? ''));
                update_post_meta($post_id, '_blog_author', sanitize_text_field($blog['author'] ?? ''));
                update_post_meta($post_id, '_blog_featured', $blog['featured'] ? '1' : '0');
                
                // Set categories and tags
                if (!empty($blog['category'])) {
                    $category = get_category_by_slug(sanitize_title($blog['category']));
                    if (!$category) {
                        $category_id = wp_create_category($blog['category']);
                    } else {
                        $category_id = $category->term_id;
                    }
                    wp_set_post_categories($post_id, array($category_id));
                }
                
                if (!empty($blog['tags'])) {
                    wp_set_post_tags($post_id, $blog['tags']);
                }
                
                $imported++;
            }
        }
        
        return array(
            'imported' => $imported,
            'skipped' => count($skipped),
            'skipped_titles' => $skipped
        );
    }
    
    /**
     * Set featured image from file path
     */
    private function set_featured_image_from_path($post_id, $image_path) {
        // Remove leading slash if present
        $image_path = ltrim($image_path, '/');
        
        // Construct full path to image
        $full_path = get_template_directory() . '/../public/' . $image_path;
        
        if (file_exists($full_path)) {
            // Upload image to media library
            $upload_dir = wp_upload_dir();
            $filename = basename($image_path);
            $upload_path = $upload_dir['path'] . '/' . $filename;
            $upload_url = $upload_dir['url'] . '/' . $filename;
            
            // Copy file to uploads directory
            if (copy($full_path, $upload_path)) {
                // Create attachment
                $attachment = array(
                    'guid' => $upload_url,
                    'post_mime_type' => wp_check_filetype($filename)['type'],
                    'post_title' => sanitize_file_name($filename),
                    'post_content' => '',
                    'post_status' => 'inherit'
                );
                
                $attachment_id = wp_insert_attachment($attachment, $upload_path, $post_id);
                
                if ($attachment_id && !is_wp_error($attachment_id)) {
                    // Generate metadata
                    require_once(ABSPATH . 'wp-admin/includes/image.php');
                    $attachment_data = wp_generate_attachment_metadata($attachment_id, $upload_path);
                    wp_update_attachment_metadata($attachment_id, $attachment_data);
                    
                    // Set as featured image
                    set_post_thumbnail($post_id, $attachment_id);
                }
            }
        }
    }
}

/**
 * Add admin page for data migration
 */
function rakesh_add_migration_admin_page() {
    add_theme_page(
        'Data Migration',
        'Data Migration',
        'manage_options',
        'rakesh-data-migration',
        'rakesh_migration_admin_page'
    );
}
add_action('admin_menu', 'rakesh_add_migration_admin_page');

/**
 * Admin page callback
 */
function rakesh_migration_admin_page() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Data Migration', 'rakesh-theme'); ?></h1>
        <p><?php esc_html_e('Import data from your Next.js JSON files to WordPress.', 'rakesh-theme'); ?></p>
        
        <?php
        if (isset($_POST['migrate_data']) && wp_verify_nonce($_POST['migration_nonce'], 'rakesh_migrate_data')) {
            $migrator = new RakeshDataMigration();
            $results = $migrator->migrate_all_data();
            
            echo '<div class="notice notice-success"><p><strong>' . esc_html__('Migration Results:', 'rakesh-theme') . '</strong></p>';
            echo '<pre>' . print_r($results, true) . '</pre>';
            echo '</div>';
        }
        ?>
        
        <form method="post" action="">
            <?php wp_nonce_field('rakesh_migrate_data', 'migration_nonce'); ?>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Migration Actions', 'rakesh-theme'); ?></th>
                    <td>
                        <p><?php esc_html_e('This will import data from your JSON files:', 'rakesh-theme'); ?></p>
                        <ul>
                            <li><?php esc_html_e('• Portfolio items from portfolio.json', 'rakesh-theme'); ?></li>
                            <li><?php esc_html_e('• Personal information from about.json', 'rakesh-theme'); ?></li>
                            <li><?php esc_html_e('• Skills and experience from about.json', 'rakesh-theme'); ?></li>
                            <li><?php esc_html_e('• Services from services.json', 'rakesh-theme'); ?></li>
                            <li><?php esc_html_e('• Blog posts from blogs.json', 'rakesh-theme'); ?></li>
                        </ul>
                        <p><strong><?php esc_html_e('Note:', 'rakesh-theme'); ?></strong> <?php esc_html_e('Existing items with the same title will be skipped.', 'rakesh-theme'); ?></p>
                    </td>
                </tr>
            </table>
            
            <?php submit_button(__('Start Migration', 'rakesh-theme'), 'primary', 'migrate_data'); ?>
        </form>
    </div>
    <?php
}

/**
 * Add migration notice to admin
 */
function rakesh_migration_admin_notices() {
    $screen = get_current_screen();
    if ($screen->id === 'appearance_page_rakesh-data-migration') {
        return;
    }
    
    // Check if migration has been run
    $migrated = get_option('rakesh_data_migrated', false);
    if (!$migrated) {
        ?>
        <div class="notice notice-warning is-dismissible">
            <p>
                <?php esc_html_e('Welcome to Rakesh Portfolio Theme! ', 'rakesh-theme'); ?>
                <a href="<?php echo esc_url(admin_url('themes.php?page=rakesh-data-migration')); ?>">
                    <?php esc_html_e('Import your JSON data', 'rakesh-theme'); ?>
                </a>
                <?php esc_html_e(' to get started.', 'rakesh-theme'); ?>
            </p>
        </div>
        <?php
    }
}
add_action('admin_notices', 'rakesh_migration_admin_notices');
?>