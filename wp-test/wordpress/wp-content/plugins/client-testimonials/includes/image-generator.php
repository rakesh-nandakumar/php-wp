<?php
/**
 * Image Generator for Sample Testimonials

 */

// Security check - no direct access
if (!defined('ABSPATH')) {
    exit; // WordPress not loaded, bail out
}

function generate_client_images() {
    // Professional headshots from Unsplash - free to use
    // These URLs are cropped to 150x150 for consistency
    $clients = array(
        array(
            'name' => 'John Smith',
            'image_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&h=150&fit=crop&crop=face'
        ),
        array(
            'name' => 'Sarah Johnson',
            'image_url' => 'https://images.unsplash.com/photo-1494790108755-2616b612b955?w=150&h=150&fit=crop&crop=face'
        ),
        array(
            'name' => 'Michael Brown',
            'image_url' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150&h=150&fit=crop&crop=face'
        ),
        array(
            'name' => 'Emily Davis',
            'image_url' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150&h=150&fit=crop&crop=face'
        )
    );
    
    return $clients;
}

// Function to attach images to testimonials
function attach_client_images_to_testimonials() {
    $clients = generate_client_images();
    
    // Get all testimonials
    $testimonials = get_posts(array(
        'post_type' => 'client_testimonial',
        'posts_per_page' => -1,
        'post_status' => 'publish'
    ));
    
    foreach ($testimonials as $index => $testimonial) {
        if (isset($clients[$index]) && !has_post_thumbnail($testimonial->ID)) {
            $client = $clients[$index];
            
            // Download and attach image
            $image_url = $client['image_url'];
            $image_data = file_get_contents($image_url);
            
            // Check if we successfully downloaded the image
            if ($image_data !== false) {
                $upload_dir = wp_upload_dir();
                $filename = sanitize_file_name($client['name']) . '.jpg';
                $file_path = $upload_dir['path'] . '/' . $filename;
                
                // Save image to WordPress uploads folder
                file_put_contents($file_path, $image_data);
                
                $attachment = array(
                    'guid' => $upload_dir['url'] . '/' . basename($filename),
                    'post_mime_type' => 'image/jpeg',
                    'post_title' => $client['name'],
                    'post_content' => '',
                    'post_status' => 'inherit'
                );
                
                $attach_id = wp_insert_attachment($attachment, $file_path, $testimonial->ID);
                
                if ($attach_id) {
                    require_once(ABSPATH . 'wp-admin/includes/image.php');
                    $attach_data = wp_generate_attachment_metadata($attach_id, $file_path);
                    wp_update_attachment_metadata($attach_id, $attach_data);
                    set_post_thumbnail($testimonial->ID, $attach_id);
                }
            }
        }
    }
}

// Hook to run after plugin activation
add_action('wp_loaded', function() {
    if (get_option('client_testimonials_images_attached') !== 'yes') {
        attach_client_images_to_testimonials();
        update_option('client_testimonials_images_attached', 'yes');
    }
});