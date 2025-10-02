<?php
/**
 * Template for displaying the About page
 */

get_header(); ?>

<main id="main" class="site-main">
    
    <!-- About Hero Section -->
    <div class="rn-about-area rn-section-gap section-separator" id="about">
        <div class="container">
            <div class="row row--35 align-items-center">
                <div class="col-lg-5 col-md-12">
                    <div class="thumbnail">
                        <?php 
                        $profile_image = get_theme_mod('profile_image');
                        if ($profile_image) {
                            echo '<img src="' . esc_url($profile_image) . '" alt="' . esc_attr(get_theme_mod('site_owner_name', get_bloginfo('name'))) . '">';
                        } elseif (has_post_thumbnail()) {
                            the_post_thumbnail('large');
                        }
                        ?>
                    </div>
                </div>
                <div class="col-lg-7 col-md-12 mt_md--50 mt_sm--50">
                    <div class="content">
                        <div class="inner">
                            <span class="subtitle"><?php esc_html_e('About Me', 'rakesh-theme'); ?></span>
                            <h2 class="title">
                                <?php esc_html_e("I'm", 'rakesh-theme'); ?> 
                                <?php echo esc_html(get_theme_mod('site_owner_name', get_bloginfo('name'))); ?>
                            </h2>
                            
                            <?php if (have_posts()) : ?>
                                <?php while (have_posts()) : the_post(); ?>
                                    <div class="about-description">
                                        <?php the_content(); ?>
                                    </div>
                                <?php endwhile; ?>
                            <?php else : ?>
                                <div class="about-description">
                                    <p><?php echo esc_html(get_theme_mod('short_bio', 'Professional biography content goes here.')); ?></p>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Personal Information -->
                            <div class="personal-info mt--30">
                                <div class="row">
                                    <?php 
                                    $contact_email = get_theme_mod('contact_email');
                                    $contact_phone = get_theme_mod('contact_phone');
                                    if ($contact_email || $contact_phone) :
                                    ?>
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <div class="info-item">
                                            <h6><?php esc_html_e('Get In Touch', 'rakesh-theme'); ?></h6>
                                            <?php if ($contact_email) : ?>
                                                <p><strong><?php esc_html_e('Email:', 'rakesh-theme'); ?></strong> 
                                                   <a href="mailto:<?php echo esc_attr($contact_email); ?>"><?php echo esc_html($contact_email); ?></a>
                                                </p>
                                            <?php endif; ?>
                                            <?php if ($contact_phone) : ?>
                                                <p><strong><?php esc_html_e('Phone:', 'rakesh-theme'); ?></strong> 
                                                   <a href="tel:<?php echo esc_attr($contact_phone); ?>"><?php echo esc_html($contact_phone); ?></a>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <div class="info-item">
                                            <h6><?php esc_html_e('Professional Focus', 'rakesh-theme'); ?></h6>
                                            <?php 
                                            $titles = get_theme_mod('professional_titles', 'Software Engineer, Technical Consultant, Full Stack Developer, Freelancer');
                                            $titles_array = array_map('trim', explode(',', $titles));
                                            foreach ($titles_array as $title) {
                                                echo '<p>• ' . esc_html($title) . '</p>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Call to Action -->
                            <div class="about-cta mt--50">
                                <?php 
                                $cv_link = get_theme_mod('cv_link');
                                if ($cv_link) : 
                                ?>
                                    <a href="<?php echo esc_url($cv_link); ?>" class="rn-btn btn-small me-3" target="_blank" rel="noopener noreferrer">
                                        <span><?php esc_html_e('Download CV', 'rakesh-theme'); ?></span>
                                    </a>
                                <?php endif; ?>
                                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="rn-btn btn-theme btn-small">
                                    <span><?php esc_html_e('Contact Me', 'rakesh-theme'); ?></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Skills Section -->
    <div class="rn-skill-area rn-section-gap section-separator">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center">
                        <span class="subtitle"><?php esc_html_e('My Skills', 'rakesh-theme'); ?></span>
                        <h2 class="title"><?php esc_html_e('Technologies I Master', 'rakesh-theme'); ?></h2>
                    </div>
                </div>
            </div>
            <div class="row mt--45">
                <?php
                $skills = get_skills();
                if ($skills->have_posts()) {
                    while ($skills->have_posts()) {
                        $skills->the_post();
                        $level = get_post_meta(get_the_ID(), '_skill_level', true) ?: 85;
                        $years = get_post_meta(get_the_ID(), '_skill_years_experience', true);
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
                                            <?php if ($years) : ?>
                                                <span class="years-experience">(<?php echo esc_html($years); ?> years)</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="progress-bar-right">
                                            <span class="percent"><?php echo esc_html($level); ?>%</span>
                                        </div>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" style="width: <?php echo esc_attr($level); ?>%" aria-valuenow="<?php echo esc_attr($level); ?>" aria-valuemin="0" aria-valuemax="100"></div>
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
    </div>

    <!-- Experience Section -->
    <div class="rn-experience-area rn-section-gap section-separator">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center">
                        <span class="subtitle"><?php esc_html_e('My Journey', 'rakesh-theme'); ?></span>
                        <h2 class="title"><?php esc_html_e('Professional Experience', 'rakesh-theme'); ?></h2>
                    </div>
                </div>
            </div>
            <div class="row mt--45">
                <div class="col-lg-12">
                    <div class="experience-timeline">
                        <?php
                        $experience = get_experience_items();
                        if ($experience->have_posts()) {
                            while ($experience->have_posts()) {
                                $experience->the_post();
                                $company = get_post_meta(get_the_ID(), '_experience_company', true);
                                $year = get_post_meta(get_the_ID(), '_experience_year', true);
                                $current = get_post_meta(get_the_ID(), '_experience_current', true);
                                ?>
                                <div class="timeline-item <?php echo $current === '1' ? 'current-position' : ''; ?>">
                                    <div class="timeline-dot"></div>
                                    <div class="timeline-content">
                                        <div class="timeline-header">
                                            <h4 class="position-title"><?php the_title(); ?></h4>
                                            <h5 class="company-name"><?php echo esc_html($company); ?></h5>
                                            <span class="timeline-date"><?php echo esc_html($year); ?></span>
                                            <?php if ($current === '1') : ?>
                                                <span class="current-badge"><?php esc_html_e('Current', 'rakesh-theme'); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="timeline-description">
                                            <?php the_content(); ?>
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
            </div>
        </div>
    </div>

    <!-- Services Section -->
    <div class="rn-service-area rn-section-gap section-separator">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center">
                        <span class="subtitle"><?php esc_html_e('What I Offer', 'rakesh-theme'); ?></span>
                        <h2 class="title"><?php esc_html_e('Services & Expertise', 'rakesh-theme'); ?></h2>
                    </div>
                </div>
            </div>
            <div class="row row--25 mt_md--10 mt_sm--10">
                <?php
                $services = get_services();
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
                                        <h4 class="title"><?php the_title(); ?></h4>
                                        <p class="description"><?php the_content(); ?></p>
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
    </div>

</main><!-- #main -->

<?php get_footer(); ?>