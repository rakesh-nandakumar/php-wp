<?php
/**
 * Template installer for Client Testimonials Plugin
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class ClientTestimonialsTemplateInstaller {
    
    public function __construct() {
        add_action('admin_notices', array($this, 'template_notice'));
        add_action('wp_ajax_install_testimonial_templates', array($this, 'install_templates'));
    }
    
    /**
     * Show admin notice about template installation
     */
    public function template_notice() {
        $screen = get_current_screen();
        if ($screen->id === 'edit-client_testimonial' || $screen->id === 'client_testimonial') {
            $theme_dir = get_stylesheet_directory();
            $single_template = $theme_dir . '/single-client_testimonial.php';
            $archive_template = $theme_dir . '/archive-client_testimonial.php';
            
            if (!file_exists($single_template) || !file_exists($archive_template)) {
                ?>
                <div class="notice notice-info is-dismissible">
                    <p><strong>Client Testimonials:</strong> For the best experience, install the template files to your theme.</p>
                    <p>
                        <button type="button" class="button button-primary" id="install-testimonial-templates">
                            Install Template Files
                        </button>
                        <span class="spinner" style="float: none; margin-left: 10px;"></span>
                    </p>
                </div>
                
                <script type="text/javascript">
                jQuery(document).ready(function($) {
                    $('#install-testimonial-templates').on('click', function() {
                        var $button = $(this);
                        var $spinner = $button.next('.spinner');
                        
                        $button.prop('disabled', true);
                        $spinner.addClass('is-active');
                        
                        $.ajax({
                            url: ajaxurl,
                            type: 'POST',
                            data: {
                                action: 'install_testimonial_templates',
                                nonce: '<?php echo wp_create_nonce('install_templates'); ?>'
                            },
                            success: function(response) {
                                if (response.success) {
                                    $button.closest('.notice').fadeOut();
                                    // Show success message
                                    $('<div class="notice notice-success is-dismissible"><p>' + response.data + '</p></div>')
                                        .insertAfter('.wrap h1').delay(5000).fadeOut();
                                } else {
                                    alert('Error: ' + response.data);
                                }
                                $button.prop('disabled', false);
                                $spinner.removeClass('is-active');
                            },
                            error: function() {
                                alert('An error occurred while installing templates.');
                                $button.prop('disabled', false);
                                $spinner.removeClass('is-active');
                            }
                        });
                    });
                });
                </script>
                <?php
            }
        }
    }
    
    /**
     * Install template files to active theme
     */
    public function install_templates() {
        // Check nonce
        if (!wp_verify_nonce($_POST['nonce'], 'install_templates')) {
            wp_die('Security check failed');
        }
        
        // Check permissions
        if (!current_user_can('manage_options')) {
            wp_die('Insufficient permissions');
        }
        
        $theme_dir = get_stylesheet_directory();
        $plugin_templates_dir = CLIENT_TESTIMONIALS_PATH . 'templates/';
        
        $templates = array(
            'single-client_testimonial.php',
            'archive-client_testimonial.php'
        );
        
        $installed = array();
        $errors = array();
        
        foreach ($templates as $template) {
            $source = $plugin_templates_dir . $template;
            $destination = $theme_dir . '/' . $template;
            
            if (file_exists($source)) {
                if (copy($source, $destination)) {
                    $installed[] = $template;
                } else {
                    $errors[] = "Failed to copy $template";
                }
            } else {
                $errors[] = "Source template $template not found";
            }
        }
        
        if (!empty($errors)) {
            wp_send_json_error(implode(', ', $errors));
        } else {
            wp_send_json_success('Template files installed successfully: ' . implode(', ', $installed));
        }
    }
}

// Initialize template installer
new ClientTestimonialsTemplateInstaller();