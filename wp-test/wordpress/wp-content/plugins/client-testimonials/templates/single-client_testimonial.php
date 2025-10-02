<?php
/**
 * Template for displaying single client testimonials
 * This template works even if your theme doesn't support it
 * It will fallback to a basic HTML structure if theme functions aren't available
 */

// Try to use theme header, fallback to basic HTML if not available
if (function_exists('get_header')) {
    get_header();
} else {
    // Basic HTML structure as fallback
    ?>
    <!DOCTYPE html>
    <html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php wp_title(); ?></title>
        <?php wp_head(); ?>
    </head>
    <body <?php body_class(); ?>>
    <?php
}
?>

<div class="testimonial-single-wrapper">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('testimonial-single'); ?>>
                
                <header class="testimonial-header">
                    <h1 class="testimonial-title"><?php the_title(); ?></h1>
                    
                    <?php
                    $client_name = get_post_meta(get_the_ID(), '_client_name', true);
                    $client_position = get_post_meta(get_the_ID(), '_client_position', true);
                    $client_company = get_post_meta(get_the_ID(), '_client_company', true);
                    $rating = get_post_meta(get_the_ID(), '_rating', true);
                    ?>
                    
                    <?php if ($client_name): ?>
                        <div class="testimonial-meta">
                            <h2 class="client-name"><?php echo esc_html($client_name); ?></h2>
                            <?php if ($client_position || $client_company): ?>
                                <p class="client-info">
                                    <?php 
                                    $info = array();
                                    if ($client_position) $info[] = esc_html($client_position);
                                    if ($client_company) $info[] = esc_html($client_company);
                                    echo implode(' at ', $info);
                                    ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </header>

                <div class="testimonial-content-wrapper">
                    <?php if (has_post_thumbnail()): ?>
                        <div class="testimonial-featured-image">
                            <?php the_post_thumbnail('medium', array('class' => 'client-photo-large')); ?>
                        </div>
                    <?php endif; ?>

                    <div class="testimonial-content">
                        <?php the_content(); ?>
                    </div>

                    <?php if ($rating): ?>
                        <div class="testimonial-rating-large">
                            <span class="rating-label">Rating: </span>
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <span class="star <?php echo $i <= intval($rating) ? 'filled' : ''; ?>">★</span>
                            <?php endfor; ?>
                            <span class="rating-text">(<?php echo intval($rating); ?> out of 5 stars)</span>
                        </div>
                    <?php endif; ?>
                </div>

                <footer class="testimonial-footer">
                    <div class="testimonial-navigation">
                        <?php
                        $prev_post = get_previous_post(false, '', 'client_testimonial');
                        $next_post = get_next_post(false, '', 'client_testimonial');
                        ?>
                        
                        <?php if ($prev_post): ?>
                            <div class="nav-previous">
                                <a href="<?php echo get_permalink($prev_post->ID); ?>" rel="prev">
                                    ← Previous Testimonial
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($next_post): ?>
                            <div class="nav-next">
                                <a href="<?php echo get_permalink($next_post->ID); ?>" rel="next">
                                    Next Testimonial →
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="back-to-testimonials">
                        <a href="<?php echo get_post_type_archive_link('client_testimonial'); ?>" class="btn-back">
                            ← View All Testimonials
                        </a>
                    </div>
                </footer>

            </article>
        <?php endwhile; ?>
    </div>
</div>

<style>
.testimonial-single-wrapper {
    padding: 40px 0;
    background: #f8f9fa;
    min-height: 60vh;
}

.testimonial-single {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    max-width: 800px;
    margin: 0 auto;
}

.testimonial-header {
    text-align: center;
    margin-bottom: 30px;
    border-bottom: 2px solid #007cba;
    padding-bottom: 20px;
}

.testimonial-title {
    font-size: 2.5em;
    color: #333;
    margin-bottom: 10px;
}

.client-name {
    font-size: 1.5em;
    color: #007cba;
    margin: 10px 0 5px 0;
}

.client-info {
    color: #666;
    font-style: italic;
}

.testimonial-content-wrapper {
    display: flex;
    gap: 30px;
    align-items: flex-start;
    margin-bottom: 30px;
}

.testimonial-featured-image {
    flex-shrink: 0;
}

.client-photo-large {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #007cba;
}

.testimonial-content {
    flex: 1;
    font-size: 1.1em;
    line-height: 1.8;
    color: #555;
}

.testimonial-rating-large {
    text-align: center;
    margin: 20px 0;
    padding: 15px;
    background: #f0f8ff;
    border-radius: 8px;
}

.testimonial-rating-large .star {
    font-size: 2em;
    color: #ddd;
    margin: 0 3px;
}

.testimonial-rating-large .star.filled {
    color: #ffc107;
}

.rating-label, .rating-text {
    font-weight: 600;
    color: #333;
}

.testimonial-footer {
    border-top: 1px solid #eee;
    padding-top: 20px;
}

.testimonial-navigation {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}

.testimonial-navigation a {
    color: #007cba;
    text-decoration: none;
    font-weight: 600;
    padding: 10px 15px;
    border: 2px solid #007cba;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.testimonial-navigation a:hover {
    background: #007cba;
    color: white;
}

.back-to-testimonials {
    text-align: center;
}

.btn-back {
    display: inline-block;
    background: #007cba;
    color: white;
    padding: 12px 25px;
    text-decoration: none;
    border-radius: 25px;
    font-weight: 600;
    transition: background 0.3s ease;
}

.btn-back:hover {
    background: #005a87;
    color: white;
}

@media (max-width: 768px) {
    .testimonial-single {
        padding: 20px;
        margin: 0 15px;
    }
    
    .testimonial-content-wrapper {
        flex-direction: column;
        text-align: center;
    }
    
    .testimonial-title {
        font-size: 2em;
    }
    
    .client-photo-large {
        width: 120px;
        height: 120px;
        margin: 0 auto;
    }
    
    .testimonial-navigation {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

}

<?php 
// Try to use theme footer, fallback to basic HTML if not available
if (function_exists('get_footer')) {
    get_footer();
} else {
    // Basic HTML structure as fallback
    ?>
    <?php wp_footer(); ?>
    </body>
    </html>
    <?php
}
?>