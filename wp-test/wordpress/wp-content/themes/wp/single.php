<?php
/**
 * Template for displaying single blog posts
 */

get_header(); ?>

<main id="main" class="site-main">
    
    <?php while (have_posts()) : the_post(); ?>
    
    <!-- Blog Post Header -->
    <div class="rn-page-title-area pt--120 pb--190 bg_gradient-blog" data-black-overlay="1">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <?php rakesh_breadcrumb(); ?>
                    <div class="rn-page-title text-center pt--100">
                        <h1 class="title theme-gradient"><?php the_title(); ?></h1>
                        <div class="blog-meta">
                            <div class="author-meta">
                                <span><?php esc_html_e('By', 'rakesh-theme'); ?> <?php the_author(); ?></span>
                                <span class="separator">•</span>
                                <span><?php echo get_the_date(); ?></span>
                                <span class="separator">•</span>
                                <span><?php echo get_reading_time(); ?></span>
                            </div>
                            <div class="category-meta">
                                <?php
                                $categories = get_the_category();
                                if ($categories) {
                                    foreach ($categories as $category) {
                                        echo '<a href="' . esc_url(get_category_link($category->term_id)) . '" class="category-link">' . esc_html($category->name) . '</a>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Blog Post Content -->
    <div class="rn-blog-details ptb--120 bg_color--1">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="inner">
                        <!-- Featured Image -->
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="blog-featured-image mb--60">
                                <?php the_post_thumbnail('large', array('class' => 'w-100')); ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Blog Content -->
                        <div class="blog-content">
                            <?php the_content(); ?>
                            
                            <?php
                            wp_link_pages(array(
                                'before' => '<div class="page-links">' . esc_html__('Pages:', 'rakesh-theme'),
                                'after'  => '</div>',
                            ));
                            ?>
                        </div>
                        
                        <!-- Tags -->
                        <?php
                        $tags = get_the_tags();
                        if ($tags) :
                        ?>
                            <div class="blog-tags mt--60">
                                <h6><?php esc_html_e('Tags:', 'rakesh-theme'); ?></h6>
                                <div class="tag-list">
                                    <?php foreach ($tags as $tag) : ?>
                                        <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" class="tag-link">
                                            <?php echo esc_html($tag->name); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Social Sharing -->
                        <div class="blog-sharing mt--60">
                            <?php display_social_sharing_buttons(); ?>
                        </div>
                        
                        <!-- Author Bio -->
                        <?php
                        $author_bio = get_the_author_meta('description');
                        if ($author_bio) :
                        ?>
                            <div class="author-bio mt--70">
                                <div class="author-info">
                                    <div class="author-avatar">
                                        <?php echo get_avatar(get_the_author_meta('ID'), 80); ?>
                                    </div>
                                    <div class="author-content">
                                        <h5><?php esc_html_e('About', 'rakesh-theme'); ?> <?php the_author(); ?></h5>
                                        <p><?php echo esc_html($author_bio); ?></p>
                                        <div class="author-social">
                                            <?php
                                            $author_website = get_the_author_meta('user_url');
                                            if ($author_website) {
                                                echo '<a href="' . esc_url($author_website) . '" target="_blank" rel="noopener noreferrer"><i class="feather-globe"></i></a>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Post Navigation -->
                        <div class="blog-navigation mt--70">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-12">
                                    <?php
                                    $prev_post = get_previous_post();
                                    if ($prev_post) :
                                    ?>
                                    <div class="nav-item prev-item">
                                        <a href="<?php echo esc_url(get_permalink($prev_post)); ?>" class="blog-nav-link">
                                            <div class="nav-content">
                                                <span class="nav-label"><?php esc_html_e('Previous Post', 'rakesh-theme'); ?></span>
                                                <h6 class="nav-title"><?php echo esc_html($prev_post->post_title); ?></h6>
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
                                        <a href="<?php echo esc_url(get_permalink($next_post)); ?>" class="blog-nav-link">
                                            <div class="nav-arrow">
                                                <i class="feather-arrow-right"></i>
                                            </div>
                                            <div class="nav-content">
                                                <span class="nav-label"><?php esc_html_e('Next Post', 'rakesh-theme'); ?></span>
                                                <h6 class="nav-title"><?php echo esc_html($next_post->post_title); ?></h6>
                                            </div>
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Related Posts -->
                        <?php display_related_posts(); ?>
                        
                        <!-- Comments -->
                        <?php
                        if (comments_open() || get_comments_number()) :
                            comments_template();
                        endif;
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php endwhile; ?>

</main><!-- #main -->

<?php get_footer(); ?>