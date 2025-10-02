<?php
/**
 * The main template file for displaying the home page
 */

get_header(); ?>

<main id="main" class="site-main">
    
    <!-- Hero Section -->
    <section class="rn-slider-area hero-section-responsive" id="heroSection" style="
        background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url(<?php echo esc_url(get_theme_mod('hero_background_image', get_template_directory_uri() . '/assets/images/hero.jpg')); ?>);
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        min-height: 100vh;
        position: relative;
    ">
        <div class="slide slider-style-1">
            <div class="container px-3 px-md-4">
                <div class="row align-items-center" style="min-height: 100vh; padding-top: 2rem; padding-bottom: 2rem;">
                    <div class="col-lg-7 col-md-10 col-12">
                        <div class="content">
                            <div class="inner pe-lg-5">
                                <span class="subtitle text-white"><?php esc_html_e('Hey There !', 'rakesh-theme'); ?></span>
                                <h1 class="title text-white">
                                    <?php esc_html_e("I'm", 'rakesh-theme'); ?> 
                                    <span><?php echo esc_html(get_theme_mod('site_owner_name', get_bloginfo('name'))); ?></span>
                                    <br />
                                    <span class="header-caption" id="page-top">
                                        <span class="cd-headline clip is-full-width">
                                            <span><?php esc_html_e('a', 'rakesh-theme'); ?> </span>
                                            <span class="cd-words-wrapper ms-3">
                                                <?php
                                                $titles = get_theme_mod('professional_titles', 'Software Engineer, Technical Consultant, Full Stack Developer, Freelancer');
                                                $titles_array = array_map('trim', explode(',', $titles));
                                                foreach ($titles_array as $index => $title) {
                                                    $class = $index === 0 ? 'is-visible' : 'is-hidden';
                                                    echo '<b class="' . esc_attr($class) . '">' . esc_html($title) . '.</b>';
                                                }
                                                ?>
                                            </span>
                                        </span>
                                    </span>
                                </h1>
                                <div>
                                    <p class="description text-white mb-4">
                                        <?php 
                                        echo esc_html(get_theme_mod('short_bio', 'With over 3+ years of hands-on experience in full-stack development, I bring more than just skills—I bring results.'));
                                        ?>
                                    </p>
                                </div>
                                
                                <!-- Call to Action Buttons -->
                                <div class="hero-cta-buttons pt-15 d-flex flex-column flex-sm-row gap-3">
                                    <?php 
                                    $cv_link = get_theme_mod('cv_link');
                                    if ($cv_link) : 
                                    ?>
                                        <a href="<?php echo esc_url($cv_link); ?>" class="rn-btn btn-small" target="_blank" rel="noopener noreferrer">
                                            <?php esc_html_e('Download CV', 'rakesh-theme'); ?>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?php echo esc_url(home_url('/about')); ?>" class="rn-btn no-shadow btn-theme btn-small" style="border: 1px solid var(--color-primary)">
                                        <?php esc_html_e('Learn More', 'rakesh-theme'); ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-12 col-12 mt_md--50 mt_sm--50">
                        <div class="hero-thumbnail">
                            <div class="thumbnail">
                                <?php 
                                $profile_image = get_theme_mod('profile_image');
                                if ($profile_image) {
                                    echo '<img src="' . esc_url($profile_image) . '" alt="' . esc_attr(get_theme_mod('site_owner_name', get_bloginfo('name'))) . '">';
                                } else {
                                    // Fallback to featured image or default
                                    if (has_post_thumbnail()) {
                                        the_post_thumbnail('large');
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="rn-service-area rn-section-gap section-separator" id="features">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center">
                        <span class="subtitle"><?php esc_html_e('What I Do', 'rakesh-theme'); ?></span>
                        <h2 class="title"><?php esc_html_e('Services I Offer', 'rakesh-theme'); ?></h2>
                    </div>
                </div>
            </div>
            <div class="row row--25 mt_md--10 mt_sm--10">
                <?php
                $services = new WP_Query(array(
                    'post_type' => 'service',
                    'posts_per_page' => 6,
                    'post_status' => 'publish'
                ));
                
                if ($services->have_posts()) {
                    while ($services->have_posts()) {
                        $services->the_post();
                        $icon = get_post_meta(get_the_ID(), '_service_icon', true);
                        ?>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12 mt--50 mt_md--30 mt_sm--30">
                            <div class="rn-service" data-aos="fade-up" data-aos-duration="500" data-aos-delay="100" data-aos-once="true">
                                <div class="inner">
                                    <div class="icon">
                                        <?php if ($icon) : ?>
                                            <i class="<?php echo esc_attr($icon); ?>"></i>
                                        <?php else : ?>
                                            <i class="feather-monitor"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="content">
                                        <h4 class="title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h4>
                                        <p class="description">
                                            <?php 
                                            if (has_excerpt()) {
                                                the_excerpt();
                                            } else {
                                                echo wp_trim_words(get_the_content(), 20, '...');
                                            }
                                            ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    wp_reset_postdata();
                } else {
                    // Fallback content if no services are added yet
                    ?>
                    <div class="col-12">
                        <p class="text-center"><?php esc_html_e('No services added yet. Please add services in the WordPress admin.', 'rakesh-theme'); ?></p>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Skills/Tech Stack Section -->
    <section class="rn-skill-area rn-section-gap section-separator">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center">
                        <span class="subtitle"><?php esc_html_e('My Skills', 'rakesh-theme'); ?></span>
                        <h2 class="title"><?php esc_html_e('Technologies I Work With', 'rakesh-theme'); ?></h2>
                    </div>
                </div>
            </div>
            <div class="row mt--45">
                <?php
                $skills = new WP_Query(array(
                    'post_type' => 'skill',
                    'posts_per_page' => -1,
                    'meta_key' => '_skill_level',
                    'orderby' => 'meta_value_num',
                    'order' => 'DESC',
                    'post_status' => 'publish'
                ));
                
                if ($skills->have_posts()) {
                    while ($skills->have_posts()) {
                        $skills->the_post();
                        $level = get_post_meta(get_the_ID(), '_skill_level', true);
                        $icon = get_post_meta(get_the_ID(), '_skill_icon', true);
                        ?>
                        <div class="col-lg-6 col-md-6 col-12 mt--60">
                            <div class="single-progress-bar">
                                <div class="progress-bar-content">
                                    <div class="progress-bar-top">
                                        <div class="progress-bar-left">
                                            <?php if ($icon) : ?>
                                                <?php if (filter_var($icon, FILTER_VALIDATE_URL)) : ?>
                                                    <img src="<?php echo esc_url($icon); ?>" alt="<?php the_title(); ?>" style="width: 24px; height: 24px; margin-right: 10px;">
                                                <?php else : ?>
                                                    <i class="<?php echo esc_attr($icon); ?>" style="margin-right: 10px;"></i>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                            <h6 class="title"><?php the_title(); ?></h6>
                                        </div>
                                        <div class="progress-bar-right">
                                            <span class="percent"><?php echo esc_html($level ?: '85'); ?>%</span>
                                        </div>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" style="width: <?php echo esc_attr($level ?: '85'); ?>%" aria-valuenow="<?php echo esc_attr($level ?: '85'); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    wp_reset_postdata();
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section class="rn-portfolio-area rn-section-gap section-separator" id="portfolio">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center">
                        <span class="subtitle"><?php esc_html_e('A Selection of my Personal Portfolio Projects', 'rakesh-theme'); ?></span>
                        <h2 class="title"><?php esc_html_e('My Portfolio', 'rakesh-theme'); ?></h2>
                    </div>
                </div>
            </div>
            <div class="row row--25 mt--10 mt_md--10 mt_sm--10">
                <?php
                $portfolio = new WP_Query(array(
                    'post_type' => 'portfolio',
                    'posts_per_page' => 3,
                    'meta_query' => array(
                        array(
                            'key' => '_portfolio_featured',
                            'value' => '1',
                            'compare' => '='
                        )
                    ),
                    'post_status' => 'publish'
                ));
                
                if ($portfolio->have_posts()) {
                    while ($portfolio->have_posts()) {
                        $portfolio->the_post();
                        ?>
                        <div class="col-lg-6 col-xl-4 col-md-6 col-12 mt--50 mt_md--30 mt_sm--30">
                            <div class="rn-portfolio" data-aos="fade-up" data-aos-duration="500" data-aos-delay="100" data-aos-once="true">
                                <div class="inner">
                                    <div class="thumbnail">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <?php the_post_thumbnail('portfolio-thumbnail'); ?>
                                            <?php else : ?>
                                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/portfolio-placeholder.jpg'); ?>" alt="<?php the_title(); ?>">
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                    <div class="content">
                                        <div class="category-info">
                                            <div class="category-list">
                                                <?php
                                                $categories = get_the_terms(get_the_ID(), 'portfolio_category');
                                                if ($categories && !is_wp_error($categories)) {
                                                    foreach ($categories as $category) {
                                                        echo '<a href="' . esc_url(get_term_link($category)) . '">' . esc_html($category->name) . '</a>';
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <h4 class="title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h4>
                                        <p class="description">
                                            <?php echo esc_html(get_post_meta(get_the_ID(), '_portfolio_short_description', true)); ?>
                                        </p>
                                        <?php display_portfolio_technologies(get_the_ID()); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    wp_reset_postdata();
                }
                ?>
            </div>
            <div class="row">
                <div class="col-lg-12 text-center mt--50">
                    <a href="<?php echo esc_url(get_post_type_archive_link('portfolio')); ?>" class="rn-btn border-button btn-small">
                        <?php esc_html_e('Show More Projects', 'rakesh-theme'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="rn-blog-area rn-section-gap section-separator" id="blog">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center">
                        <span class="subtitle"><?php esc_html_e('Latest News', 'rakesh-theme'); ?></span>
                        <h2 class="title"><?php esc_html_e('My Latest Blog', 'rakesh-theme'); ?></h2>
                    </div>
                </div>
            </div>
            <div class="row row--25 mt--30 mt_md--10 mt_sm--10">
                <?php
                $recent_posts = new WP_Query(array(
                    'post_type' => 'post',
                    'posts_per_page' => 3,
                    'post_status' => 'publish'
                ));
                
                if ($recent_posts->have_posts()) {
                    while ($recent_posts->have_posts()) {
                        $recent_posts->the_post();
                        ?>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12 mt--60 mt_md--40 mt_sm--40">
                            <div class="rn-blog" data-aos="fade-up" data-aos-duration="500" data-aos-delay="100" data-aos-once="true">
                                <div class="inner">
                                    <div class="thumbnail">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <?php the_post_thumbnail('blog-featured'); ?>
                                            <?php else : ?>
                                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/blog-placeholder.jpg'); ?>" alt="<?php the_title(); ?>">
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                    <div class="content">
                                        <div class="category-info">
                                            <div class="category-list">
                                                <?php
                                                $categories = get_the_category();
                                                if ($categories) {
                                                    foreach ($categories as $category) {
                                                        echo '<a href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a>';
                                                    }
                                                }
                                                ?>
                                            </div>
                                            <div class="meta">
                                                <span><?php echo get_the_date(); ?></span>
                                            </div>
                                        </div>
                                        <h4 class="title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h4>
                                        <p class="description">
                                            <?php the_excerpt(); ?>
                                        </p>
                                        <a class="read-more-button" href="<?php the_permalink(); ?>">
                                            <i class="feather-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    wp_reset_postdata();
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Contact CTA Section -->
    <section class="rn-cta-section ptb--120 bg_color--1" data-black-overlay="1">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="cta-wrapper text-center">
                        <div class="inner">
                            <span class="subtitle"><?php esc_html_e('Ready to get started?', 'rakesh-theme'); ?></span>
                            <h2 class="title"><?php esc_html_e("Let's work together!", 'rakesh-theme'); ?></h2>
                            <a class="rn-btn" href="<?php echo esc_url(home_url('/contact')); ?>">
                                <span><?php esc_html_e('Contact Me', 'rakesh-theme'); ?></span>
                                <i class="feather-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<?php get_footer(); ?>