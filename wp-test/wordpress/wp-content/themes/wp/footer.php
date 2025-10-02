    </div><!-- #content -->

    <footer id="colophon" class="site-footer rn-footer-area footer-style-2 bg_color--1 mt--100 mt_md--50 mt_sm--50">
        <div class="footer-wrapper">
            <div class="container">
                <div class="row align-items-end row--0">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <div class="footer-left">
                            <div class="inner">
                                <span><?php esc_html_e('FIND WITH ME', 'rakesh-theme'); ?></span>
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
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <div class="footer-right">
                            <div class="inner">
                                <span><?php esc_html_e('BEST SKILL ON', 'rakesh-theme'); ?></span>
                                <ul class="social-share d-flex liststyle">
                                    <?php
                                    // Display top skills from the Skills post type
                                    $top_skills = new WP_Query(array(
                                        'post_type' => 'skill',
                                        'posts_per_page' => 3,
                                        'meta_key' => '_skill_level',
                                        'orderby' => 'meta_value_num',
                                        'order' => 'DESC',
                                        'post_status' => 'publish'
                                    ));
                                    
                                    if ($top_skills->have_posts()) {
                                        while ($top_skills->have_posts()) {
                                            $top_skills->the_post();
                                            $icon = get_post_meta(get_the_ID(), '_skill_icon', true);
                                            if ($icon) {
                                                // Check if it's a URL or font awesome class
                                                if (filter_var($icon, FILTER_VALIDATE_URL)) {
                                                    echo '<li><a href="#"><img src="' . esc_url($icon) . '" alt="' . esc_attr(get_the_title()) . '" style="width: 20px; height: 20px;"></a></li>';
                                                } else {
                                                    echo '<li><a href="#" title="' . esc_attr(get_the_title()) . '"><i class="' . esc_attr($icon) . '"></i></a></li>';
                                                }
                                            }
                                        }
                                        wp_reset_postdata();
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Footer Widgets -->
                <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3')) : ?>
                <div class="footer-widgets mt--50">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <?php if (is_active_sidebar('footer-1')) : ?>
                                <?php dynamic_sidebar('footer-1'); ?>
                            <?php endif; ?>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <?php if (is_active_sidebar('footer-2')) : ?>
                                <?php dynamic_sidebar('footer-2'); ?>
                            <?php endif; ?>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <?php if (is_active_sidebar('footer-3')) : ?>
                                <?php dynamic_sidebar('footer-3'); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Copyright -->
                <div class="copyright-area copyright-style-one pt--40">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="inner text-center">
                                <p>
                                    <?php
                                    printf(
                                        esc_html__('Copyright © %1$s %2$s. All rights reserved.', 'rakesh-theme'),
                                        date('Y'),
                                        get_theme_mod('site_owner_name', get_bloginfo('name'))
                                    );
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer><!-- #colophon -->
</div><!-- #page -->

<!-- Chat Button (if enabled) -->
<div class="rn-popup-mobile-menu">
    <!-- Chat functionality can be added here -->
</div>

<?php wp_footer(); ?>

</body>
</html>