<?php
/**
 * Template for displaying the Contact page
 */

get_header(); ?>

<main id="main" class="site-main">
    
    <!-- Contact Page Header -->
    <div class="rn-page-title-area pt--120 pb--190 bg_gradient-contact" data-black-overlay="1">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <?php rakesh_breadcrumb(); ?>
                    <div class="rn-page-title text-center pt--100">
                        <h1 class="title theme-gradient"><?php esc_html_e('Contact Me', 'rakesh-theme'); ?></h1>
                        <p><?php esc_html_e("Let's discuss your next project", 'rakesh-theme'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Content -->
    <div class="rn-contact-area ptb--120 bg_color--1">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <?php if (have_posts()) : ?>
                        <?php while (have_posts()) : the_post(); ?>
                            <div class="contact-content mb--60">
                                <?php the_content(); ?>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="row row--35 align-items-start">
                <div class="col-lg-6 order-2 order-lg-1">
                    <div class="contact-form-wrapper">
                        <div class="introduce">
                            <h3 class="title"><?php esc_html_e('Get In Touch', 'rakesh-theme'); ?></h3>
                            <p class="description">
                                <?php esc_html_e('Have a project in mind or want to discuss potential opportunities? I\'d love to hear from you. Send me a message and I\'ll get back to you as soon as possible.', 'rakesh-theme'); ?>
                            </p>
                        </div>
                        
                        <div class="contact-form">
                            <form id="contact-form" class="rn-contact-form" method="post">
                                <div class="form-group">
                                    <input 
                                        type="text" 
                                        id="contact-name" 
                                        name="contact_name" 
                                        placeholder="<?php esc_attr_e('Your Name *', 'rakesh-theme'); ?>" 
                                        required
                                    >
                                </div>
                                
                                <div class="form-group">
                                    <input 
                                        type="email" 
                                        id="contact-email" 
                                        name="contact_email" 
                                        placeholder="<?php esc_attr_e('Your Email *', 'rakesh-theme'); ?>" 
                                        required
                                    >
                                </div>
                                
                                <div class="form-group">
                                    <input 
                                        type="text" 
                                        id="contact-subject" 
                                        name="contact_subject" 
                                        placeholder="<?php esc_attr_e('Subject', 'rakesh-theme'); ?>"
                                    >
                                </div>
                                
                                <div class="form-group">
                                    <textarea 
                                        id="contact-message" 
                                        name="contact_message" 
                                        placeholder="<?php esc_attr_e('Your Message *', 'rakesh-theme'); ?>" 
                                        rows="6" 
                                        required
                                    ></textarea>
                                </div>
                                
                                <div class="form-group mb--0">
                                    <button type="submit" class="rn-btn btn-theme">
                                        <span><?php esc_html_e('Send Message', 'rakesh-theme'); ?></span>
                                        <i class="feather-arrow-right"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 order-1 order-lg-2">
                    <div class="contact-info-wrapper">
                        <h3 class="title"><?php esc_html_e('Contact Information', 'rakesh-theme'); ?></h3>
                        
                        <div class="contact-info">
                            <?php 
                            $contact_email = get_theme_mod('contact_email');
                            if ($contact_email) :
                            ?>
                                <div class="contact-info-item">
                                    <div class="icon">
                                        <i class="feather-mail"></i>
                                    </div>
                                    <div class="content">
                                        <h5><?php esc_html_e('Email Address', 'rakesh-theme'); ?></h5>
                                        <p><a href="mailto:<?php echo esc_attr($contact_email); ?>"><?php echo esc_html($contact_email); ?></a></p>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php 
                            $contact_phone = get_theme_mod('contact_phone');
                            if ($contact_phone) :
                            ?>
                                <div class="contact-info-item">
                                    <div class="icon">
                                        <i class="feather-phone"></i>
                                    </div>
                                    <div class="content">
                                        <h5><?php esc_html_e('Phone Number', 'rakesh-theme'); ?></h5>
                                        <p><a href="tel:<?php echo esc_attr($contact_phone); ?>"><?php echo esc_html($contact_phone); ?></a></p>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="contact-info-item">
                                <div class="icon">
                                    <i class="feather-clock"></i>
                                </div>
                                <div class="content">
                                    <h5><?php esc_html_e('Response Time', 'rakesh-theme'); ?></h5>
                                    <p><?php esc_html_e('Within 24 hours', 'rakesh-theme'); ?></p>
                                </div>
                            </div>
                            
                            <div class="contact-info-item">
                                <div class="icon">
                                    <i class="feather-globe"></i>
                                </div>
                                <div class="content">
                                    <h5><?php esc_html_e('Time Zone', 'rakesh-theme'); ?></h5>
                                    <p><?php echo esc_html(wp_timezone_string()); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Social Media Links -->
                        <div class="social-share-wrapper mt--40">
                            <h5><?php esc_html_e('Follow Me', 'rakesh-theme'); ?></h5>
                            <ul class="social-share d-flex liststyle">
                                <?php
                                $social_links = array(
                                    'linkedin' => array('icon' => 'feather-linkedin', 'label' => 'LinkedIn'),
                                    'github' => array('icon' => 'feather-github', 'label' => 'GitHub'),
                                    'twitter' => array('icon' => 'feather-twitter', 'label' => 'Twitter'),
                                    'instagram' => array('icon' => 'feather-instagram', 'label' => 'Instagram'),
                                );
                                
                                foreach ($social_links as $key => $social) {
                                    $url = get_theme_mod("social_{$key}");
                                    if ($url) {
                                        echo '<li><a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr($social['label']) . '"><i class="' . esc_attr($social['icon']) . '"></i></a></li>';
                                    }
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section (Optional) -->
    <div class="rn-faq-area rn-section-gap section-separator">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center">
                        <span class="subtitle"><?php esc_html_e('Have Questions?', 'rakesh-theme'); ?></span>
                        <h2 class="title"><?php esc_html_e('Frequently Asked Questions', 'rakesh-theme'); ?></h2>
                    </div>
                </div>
            </div>
            <div class="row mt--45">
                <div class="col-lg-8 offset-lg-2">
                    <div class="rn-accordion">
                        
                        <div class="accordion-item">
                            <div class="accordion-header">
                                <h5><?php esc_html_e('What types of projects do you work on?', 'rakesh-theme'); ?></h5>
                                <i class="feather-plus"></i>
                            </div>
                            <div class="accordion-content">
                                <p><?php esc_html_e('I work on a wide range of projects including web applications, mobile apps, enterprise solutions, and technical consulting. My expertise spans full-stack development with modern technologies.', 'rakesh-theme'); ?></p>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <div class="accordion-header">
                                <h5><?php esc_html_e('What is your typical project timeline?', 'rakesh-theme'); ?></h5>
                                <i class="feather-plus"></i>
                            </div>
                            <div class="accordion-content">
                                <p><?php esc_html_e('Project timelines vary depending on complexity and scope. Simple websites typically take 2-4 weeks, while complex applications can take 2-6 months. I provide detailed timeline estimates after project discussion.', 'rakesh-theme'); ?></p>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <div class="accordion-header">
                                <h5><?php esc_html_e('Do you offer ongoing support and maintenance?', 'rakesh-theme'); ?></h5>
                                <i class="feather-plus"></i>
                            </div>
                            <div class="accordion-content">
                                <p><?php esc_html_e('Yes, I offer comprehensive support and maintenance packages including bug fixes, security updates, performance optimization, and feature enhancements to keep your project running smoothly.', 'rakesh-theme'); ?></p>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <div class="accordion-header">
                                <h5><?php esc_html_e('How do you handle project communication?', 'rakesh-theme'); ?></h5>
                                <i class="feather-plus"></i>
                            </div>
                            <div class="accordion-content">
                                <p><?php esc_html_e('I believe in transparent communication throughout the project lifecycle. I provide regular updates, use project management tools, and am available for scheduled calls and meetings to discuss progress and address any concerns.', 'rakesh-theme'); ?></p>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

</main><!-- #main -->

<style>
/* Contact Form Styles */
.contact-form .form-group {
    margin-bottom: 20px;
}

.contact-form input[type="text"],
.contact-form input[type="email"],
.contact-form textarea {
    width: 100%;
    padding: 15px 20px;
    border: 1px solid #e0e0e0;
    border-radius: 6px;
    font-size: 16px;
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.contact-form input:focus,
.contact-form textarea:focus {
    outline: none;
    border-color: var(--color-primary);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(var(--color-primary-rgb), 0.1);
}

.contact-info-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 30px;
}

.contact-info-item .icon {
    width: 50px;
    height: 50px;
    background: var(--color-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    flex-shrink: 0;
}

.contact-info-item .icon i {
    color: white;
    font-size: 18px;
}

.contact-info-item .content h5 {
    margin-bottom: 5px;
    color: var(--color-heading);
}

.contact-info-item .content p {
    margin: 0;
    color: var(--color-body);
}

.contact-info-item .content a {
    color: var(--color-primary);
    text-decoration: none;
}

.contact-info-item .content a:hover {
    text-decoration: underline;
}

/* Accordion Styles */
.accordion-item {
    border: 1px solid #e0e0e0;
    border-radius: 6px;
    margin-bottom: 15px;
    overflow: hidden;
}

.accordion-header {
    padding: 20px;
    background: #f8f9fa;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: background 0.3s ease;
}

.accordion-header:hover {
    background: #e9ecef;
}

.accordion-header h5 {
    margin: 0;
    color: var(--color-heading);
}

.accordion-content {
    padding: 0 20px;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease, padding 0.3s ease;
}

.accordion-item.active .accordion-content {
    padding: 20px;
    max-height: 200px;
}

.accordion-item.active .accordion-header i {
    transform: rotate(45deg);
}

/* Notification Styles */
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #fff;
    border-left: 4px solid var(--color-primary);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    border-radius: 6px;
    padding: 15px 20px;
    max-width: 400px;
    z-index: 10000;
    transform: translateX(100%);
    transition: transform 0.3s ease;
}

.notification.show {
    transform: translateX(0);
}

.notification.notification-success {
    border-left-color: #28a745;
}

.notification.notification-error {
    border-left-color: #dc3545;
}

.notification-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.notification-close {
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    margin-left: 15px;
    color: #999;
}

.notification-close:hover {
    color: #333;
}
</style>

<script>
// FAQ Accordion functionality
document.addEventListener('DOMContentLoaded', function() {
    const accordionHeaders = document.querySelectorAll('.accordion-header');
    
    accordionHeaders.forEach(header => {
        header.addEventListener('click', function() {
            const accordionItem = this.parentElement;
            const isActive = accordionItem.classList.contains('active');
            
            // Close all accordion items
            document.querySelectorAll('.accordion-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Open clicked item if it wasn't active
            if (!isActive) {
                accordionItem.classList.add('active');
            }
        });
    });
});
</script>

<?php get_footer(); ?>