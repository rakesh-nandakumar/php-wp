<?php
/**
 * Template for displaying portfolio archive
 */

get_header(); ?>

<main id="main" class="site-main">
    
    <!-- Portfolio Archive Header -->
    <div class="rn-page-title-area pt--120 pb--190 bg_gradient-portfolio" data-black-overlay="1">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="rn-page-title text-center pt--100">
                        <h2 class="title theme-gradient"><?php esc_html_e('My Portfolio', 'rakesh-theme'); ?></h2>
                        <p><?php esc_html_e('A showcase of my work and projects', 'rakesh-theme'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Portfolio Filter and Grid -->
    <div class="rn-portfolio-area rn-section-gap section-separator bg_color--1">
        <div class="container">
            
            <!-- Portfolio Filter -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="portfolio-filter text-center mb--70">
                        <button data-filter="*" class="filter-button active"><?php esc_html_e('All Projects', 'rakesh-theme'); ?></button>
                        <?php
                        $categories = get_terms(array(
                            'taxonomy' => 'portfolio_category',
                            'hide_empty' => true,
                        ));
                        
                        if ($categories && !is_wp_error($categories)) {
                            foreach ($categories as $category) {
                                echo '<button data-filter=".' . esc_attr($category->slug) . '" class="filter-button">' . esc_html($category->name) . '</button>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
            
            <!-- Portfolio Grid -->
            <div class="row row--25 mt_md--10 mt_sm--10" id="portfolio-grid">
                <?php
                if (have_posts()) {
                    while (have_posts()) {
                        the_post();
                        
                        // Get portfolio categories for filtering
                        $categories = get_the_terms(get_the_ID(), 'portfolio_category');
                        $category_classes = '';
                        if ($categories && !is_wp_error($categories)) {
                            $category_slugs = array();
                            foreach ($categories as $category) {
                                $category_slugs[] = $category->slug;
                            }
                            $category_classes = implode(' ', $category_slugs);
                        }
                        
                        $featured = get_post_meta(get_the_ID(), '_portfolio_featured', true);
                        $status = get_post_meta(get_the_ID(), '_portfolio_status', true);
                        ?>
                        <div class="col-lg-4 col-md-6 col-12 mt--50 mt_md--30 mt_sm--30 portfolio-item <?php echo esc_attr($category_classes); ?>" data-aos="fade-up" data-aos-duration="500" data-aos-delay="100" data-aos-once="true">
                            <div class="rn-portfolio <?php echo $featured === '1' ? 'featured-portfolio' : ''; ?>">
                                <div class="inner">
                                    <div class="thumbnail">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <?php the_post_thumbnail('portfolio-thumbnail'); ?>
                                            <?php else : ?>
                                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/portfolio-placeholder.jpg'); ?>" alt="<?php the_title(); ?>">
                                            <?php endif; ?>
                                        </a>
                                        
                                        <!-- Portfolio Status Badge -->
                                        <?php if ($status) : ?>
                                            <div class="portfolio-status">
                                                <span class="status-badge status-<?php echo esc_attr($status); ?>">
                                                    <?php echo esc_html(ucfirst($status)); ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- Featured Badge -->
                                        <?php if ($featured === '1') : ?>
                                            <div class="featured-badge">
                                                <span><?php esc_html_e('Featured', 'rakesh-theme'); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="content">
                                        <div class="category-info">
                                            <div class="category-list">
                                                <?php
                                                if ($categories && !is_wp_error($categories)) {
                                                    $category_links = array();
                                                    foreach ($categories as $category) {
                                                        $category_links[] = '<a href="' . esc_url(get_term_link($category)) . '">' . esc_html($category->name) . '</a>';
                                                    }
                                                    echo implode(', ', $category_links);
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        
                                        <h4 class="title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h4>
                                        
                                        <p class="description">
                                            <?php 
                                            $short_desc = get_post_meta(get_the_ID(), '_portfolio_short_description', true);
                                            echo esc_html($short_desc ?: wp_trim_words(get_the_content(), 20, '...'));
                                            ?>
                                        </p>
                                        
                                        <!-- Technologies -->
                                        <?php display_portfolio_technologies(get_the_ID()); ?>
                                        
                                        <!-- Project Links -->
                                        <div class="portfolio-links mt--20">
                                            <?php 
                                            $github_link = get_post_meta(get_the_ID(), '_portfolio_github_link', true);
                                            $live_link = get_post_meta(get_the_ID(), '_portfolio_live_link', true);
                                            ?>
                                            
                                            <a href="<?php the_permalink(); ?>" class="portfolio-link details-link">
                                                <i class="feather-eye"></i> <?php esc_html_e('Details', 'rakesh-theme'); ?>
                                            </a>
                                            
                                            <?php if ($github_link) : ?>
                                                <a href="<?php echo esc_url($github_link); ?>" target="_blank" rel="noopener noreferrer" class="portfolio-link github-link">
                                                    <i class="feather-github"></i> <?php esc_html_e('Code', 'rakesh-theme'); ?>
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if ($live_link) : ?>
                                                <a href="<?php echo esc_url($live_link); ?>" target="_blank" rel="noopener noreferrer" class="portfolio-link live-link">
                                                    <i class="feather-external-link"></i> <?php esc_html_e('Live', 'rakesh-theme'); ?>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="col-12">
                        <div class="text-center">
                            <h3><?php esc_html_e('No portfolio items found', 'rakesh-theme'); ?></h3>
                            <p><?php esc_html_e('Please add some portfolio items in the WordPress admin.', 'rakesh-theme'); ?></p>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
            
            <!-- Pagination -->
            <?php if (function_exists('the_posts_pagination')) : ?>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="rn-pagination text-center mt--70">
                            <?php
                            the_posts_pagination(array(
                                'mid_size' => 2,
                                'prev_text' => '<i class="feather-chevron-left"></i>',
                                'next_text' => '<i class="feather-chevron-right"></i>',
                            ));
                            ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

</main><!-- #main -->

<script>
// Portfolio Filter JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-button');
    const portfolioItems = document.querySelectorAll('.portfolio-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Filter portfolio items
            portfolioItems.forEach(item => {
                if (filter === '*' || item.classList.contains(filter.substring(1))) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php get_footer(); ?>