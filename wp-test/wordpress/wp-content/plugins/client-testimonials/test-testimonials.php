<?php
/**
 * Testimonials Test Script
 * 
 * Run this file to test if the testimonials plugin is working
 * Access it via: http://localhost/wordpress/wp-content/plugins/client-testimonials/test-testimonials.php
 */

// Include WordPress
require_once('../../../../wp-load.php');

// Check if WordPress is loaded
if (!function_exists('wp_head')) {
    die('WordPress not loaded properly');
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Testimonials Test Page</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .test-section { background: white; padding: 20px; margin: 20px 0; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .test-title { color: #333; border-bottom: 2px solid #007cba; padding-bottom: 10px; }
        .test-result { padding: 10px; margin: 10px 0; border-radius: 3px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .testimonial-preview { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Client Testimonials Plugin Test</h1>
    
    <div class="test-section">
        <h2 class="test-title">1. Plugin Status Check</h2>
        
        <?php
        // Check if plugin is active
        if (class_exists('ClientTestimonials')) {
            echo '<div class="test-result success">✅ Plugin class loaded successfully</div>';
        } else {
            echo '<div class="test-result error">❌ Plugin class not found - Plugin may not be activated</div>';
        }
        
        // Check if post type is registered
        if (post_type_exists('client_testimonial')) {
            echo '<div class="test-result success">✅ Custom post type "client_testimonial" registered</div>';
        } else {
            echo '<div class="test-result error">❌ Custom post type not found</div>';
        }
        
        // Check if shortcode exists
        if (shortcode_exists('testimonials_carousel')) {
            echo '<div class="test-result success">✅ Shortcode [testimonials_carousel] registered</div>';
        } else {
            echo '<div class="test-result error">❌ Shortcode not found</div>';
        }
        ?>
    </div>
    
    <div class="test-section">
        <h2 class="test-title">2. Database Content Check</h2>
        
        <?php
        // Check for testimonials in database
        $testimonials = get_posts(array(
            'post_type' => 'client_testimonial',
            'posts_per_page' => -1,
            'post_status' => 'publish'
        ));
        
        if (count($testimonials) > 0) {
            echo '<div class="test-result success">✅ Found ' . count($testimonials) . ' testimonials in database</div>';
            
            foreach ($testimonials as $testimonial) {
                $client_name = get_post_meta($testimonial->ID, '_client_name', true);
                $rating = get_post_meta($testimonial->ID, '_rating', true);
                
                echo '<div class="testimonial-preview">';
                echo '<strong>' . esc_html($testimonial->post_title) . '</strong><br>';
                echo 'Client: ' . esc_html($client_name) . '<br>';
                echo 'Rating: ' . str_repeat('⭐', intval($rating)) . '<br>';
                echo 'Content: ' . wp_trim_words($testimonial->post_content, 15) . '...';
                echo '</div>';
            }
        } else {
            echo '<div class="test-result error">❌ No testimonials found in database</div>';
            echo '<div class="test-result info">💡 Try activating the plugin to create sample testimonials</div>';
        }
        ?>
    </div>
    
    <div class="test-section">
        <h2 class="test-title">3. Shortcode Test</h2>
        
        <?php
        if (shortcode_exists('testimonials_carousel')) {
            echo '<div class="test-result info">Testing shortcode output:</div>';
            echo '<div style="background: #f9f9f9; padding: 20px; margin: 10px 0; border-radius: 5px;">';
            echo do_shortcode('[testimonials_carousel limit="2"]');
            echo '</div>';
        } else {
            echo '<div class="test-result error">❌ Cannot test shortcode - not registered</div>';
        }
        ?>
    </div>
    
    <div class="test-section">
        <h2 class="test-title">4. File System Check</h2>
        
        <?php
        $plugin_path = WP_PLUGIN_DIR . '/client-testimonials/';
        $required_files = array(
            'client-testimonials.php' => 'Main plugin file',
            'assets/css/testimonials.css' => 'CSS styles',
            'assets/js/testimonials.js' => 'JavaScript file',
            'includes/image-generator.php' => 'Image generator',
            'README.md' => 'Documentation'
        );
        
        foreach ($required_files as $file => $description) {
            if (file_exists($plugin_path . $file)) {
                echo '<div class="test-result success">✅ ' . $description . ' found</div>';
            } else {
                echo '<div class="test-result error">❌ ' . $description . ' missing: ' . $file . '</div>';
            }
        }
        ?>
    </div>
    
    <div class="test-section">
        <h2 class="test-title">5. WordPress Environment</h2>
        
        <?php
        echo '<div class="test-result info">WordPress Version: ' . get_bloginfo('version') . '</div>';
        echo '<div class="test-result info">Active Theme: ' . get_option('stylesheet') . '</div>';
        echo '<div class="test-result info">Site URL: ' . get_site_url() . '</div>';
        echo '<div class="test-result info">Plugin URL: ' . plugin_dir_url(__FILE__) . '</div>';
        ?>
    </div>
    
    <div class="test-section">
        <h2 class="test-title">6. Quick Actions</h2>
        
        <p><strong>Next Steps:</strong></p>
        <ul>
            <li><a href="<?php echo admin_url('plugins.php'); ?>" target="_blank">🔗 Go to Plugins Page</a> - Activate the plugin if needed</li>
            <li><a href="<?php echo admin_url('edit.php?post_type=client_testimonial'); ?>" target="_blank">🔗 Manage Testimonials</a> - Add/edit testimonials</li>
            <li><a href="<?php echo home_url(); ?>" target="_blank">🔗 View Homepage</a> - See carousel in action</li>
            <li><a href="<?php echo home_url('client_testimonial'); ?>" target="_blank">🔗 All Testimonials</a> - View archive page</li>
        </ul>
        
        <p><strong>Test Carousel Manually:</strong></p>
        <textarea readonly style="width: 100%; height: 60px;">[testimonials_carousel limit="4"]</textarea>
        <p><em>Copy this shortcode into any post or page to test the carousel</em></p>
    </div>
    
    <script>
        // Test JavaScript loading
        console.log('Test page loaded successfully');
        
        // Check if jQuery is available
        if (typeof jQuery !== 'undefined') {
            console.log('✅ jQuery is loaded');
        } else {
            console.log('❌ jQuery not found');
        }
        
        // Check if page has testimonials
        if (document.querySelectorAll('.testimonials-carousel').length > 0) {
            console.log('✅ Testimonials carousel found on page');
        } else {
            console.log('ℹ️ No testimonials carousel found (this is normal for test page)');
        }
    </script>
</body>
</html>