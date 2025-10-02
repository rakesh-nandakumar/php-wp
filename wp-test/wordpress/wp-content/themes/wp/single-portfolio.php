<?php
/**
 * Template for displaying single portfolio items
 */

get_header(); ?>

<main id="main" class="site-main">
    
    <?php while (have_posts()) : the_post(); ?>
    
    <!-- Portfolio Details Section -->
    <div class="rn-portfolio-details ptb--120 bg_color--1">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="inner">
                        <div class="portfolio-content">
                            <!-- Breadcrumb -->
                            <div class="breadcrumb-area">
                                <div class="breadcrumb-inner">
                                    <ul class="breadcrumb">
                                        <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'rakesh-theme'); ?></a></li>
                                        <li><a href="<?php echo esc_url(get_post_type_archive_link('portfolio')); ?>"><?php esc_html_e('Portfolio', 'rakesh-theme'); ?></a></li>
                                        <li class="current"><?php the_title(); ?></li>
                                    </ul>
                                </div>
                            </div>
                            
                            <!-- Portfolio Header -->
                            <div class="portfolio-header">
                                <div class="row align-items-center">
                                    <div class="col-lg-6 col-md-12 col-12">
                                        <div class="thumbnail">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <?php the_post_thumbnail('large', array('class' => 'w-100')); ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-12 mt_md--50 mt_sm--50">
                                        <div class="content">
                                            <div class="inner">
                                                <p class="category">
                                                    <?php
                                                    $categories = get_the_terms(get_the_ID(), 'portfolio_category');
                                                    if ($categories && !is_wp_error($categories)) {
                                                        $category_names = array();
                                                        foreach ($categories as $category) {
                                                            $category_names[] = $category->name;
                                                        }
                                                        echo esc_html(implode(', ', $category_names));
                                                    }
                                                    ?>
                                                </p>
                                                <h1 class="title"><?php the_title(); ?></h1>
                                                <p class="subtitle">
                                                    <?php echo esc_html(get_post_meta(get_the_ID(), '_portfolio_short_description', true)); ?>
                                                </p>
                                                
                                                <!-- Portfolio Meta Information -->
                                                <div class="portfolio-meta mt--40">
                                                    <div class="row">
                                                        <div class="col-lg-6 col-md-6 col-12">
                                                            <div class="single-meta">
                                                                <h6><?php esc_html_e('Status:', 'rakesh-theme'); ?></h6>
                                                                <p><?php echo esc_html(ucfirst(get_post_meta(get_the_ID(), '_portfolio_status', true) ?: 'Completed')); ?></p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-12">
                                                            <div class="single-meta">
                                                                <h6><?php esc_html_e('Type:', 'rakesh-theme'); ?></h6>
                                                                <p><?php echo esc_html(ucfirst(get_post_meta(get_the_ID(), '_portfolio_type', true) ?: 'Personal')); ?></p>
                                                            </div>
                                                        </div>
                                                        <?php 
                                                        $github_link = get_post_meta(get_the_ID(), '_portfolio_github_link', true);
                                                        $live_link = get_post_meta(get_the_ID(), '_portfolio_live_link', true);
                                                        if ($github_link || $live_link) :
                                                        ?>
                                                        <div class="col-lg-12 col-md-12 col-12 mt--20">
                                                            <div class="portfolio-links">
                                                                <?php if ($github_link) : ?>
                                                                    <a href="<?php echo esc_url($github_link); ?>" target="_blank" rel="noopener noreferrer" class="rn-btn btn-small me-3">
                                                                        <i class="feather-github"></i> <?php esc_html_e('View Code', 'rakesh-theme'); ?>
                                                                    </a>
                                                                <?php endif; ?>
                                                                <?php if ($live_link) : ?>
                                                                    <a href="<?php echo esc_url($live_link); ?>" target="_blank" rel="noopener noreferrer" class="rn-btn btn-theme btn-small">
                                                                        <i class="feather-external-link"></i> <?php esc_html_e('Live Demo', 'rakesh-theme'); ?>
                                                                    </a>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                
                                                <!-- Technologies Used -->
                                                <?php 
                                                $technologies = get_portfolio_technologies(get_the_ID());
                                                if (!empty($technologies)) :
                                                ?>
                                                <div class="technologies mt--40">
                                                    <h6><?php esc_html_e('Technologies Used:', 'rakesh-theme'); ?></h6>
                                                    <div class="tech-stack mt--15">
                                                        <?php foreach ($technologies as $tech) : ?>
                                                            <span class="tech-tag"><?php echo esc_html($tech); ?></span>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Portfolio Description -->
                            <div class="portfolio-description mt--70">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="inner">
                                            <h3><?php esc_html_e('Project Description', 'rakesh-theme'); ?></h3>
                                            <div class="portfolio-content">
                                                <?php the_content(); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Portfolio Navigation -->
                            <div class="portfolio-navigation mt--70">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <?php
                                        $prev_post = get_previous_post();
                                        if ($prev_post) :
                                        ?>
                                        <div class="nav-item prev-item">
                                            <a href="<?php echo esc_url(get_permalink($prev_post)); ?>" class="portfolio-nav-link">
                                                <div class="nav-content">
                                                    <span class="nav-label"><?php esc_html_e('Previous Project', 'rakesh-theme'); ?></span>
                                                    <h5 class="nav-title"><?php echo esc_html($prev_post->post_title); ?></h5>
                                                </div>
                                                <div class="nav-arrow">
                                                    <i class="feather-arrow-left"></i>
                                                </div>
                                            </a>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <?php
                                        $next_post = get_next_post();
                                        if ($next_post) :
                                        ?>
                                        <div class="nav-item next-item text-end">
                                            <a href="<?php echo esc_url(get_permalink($next_post)); ?>" class="portfolio-nav-link">
                                                <div class="nav-arrow">
                                                    <i class="feather-arrow-right"></i>
                                                </div>
                                                <div class="nav-content">
                                                    <span class="nav-label"><?php esc_html_e('Next Project', 'rakesh-theme'); ?></span>
                                                    <h5 class="nav-title"><?php echo esc_html($next_post->post_title); ?></h5>
                                                </div>
                                            </a>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php endwhile; ?>

</main><!-- #main -->

<?php get_footer(); ?>