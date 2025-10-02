<?php
/**
 * Archive template for client testimonials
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

<div class="testimonials-archive-wrapper">
    <div class="container">
        <header class="archive-header">
            <h1 class="archive-title">Client Testimonials</h1>
            <p class="archive-description">See what our satisfied clients have to say about our services.</p>
        </header>

        <?php if (have_posts()) : ?>
            <div class="testimonials-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <?php
                    $client_name = get_post_meta(get_the_ID(), '_client_name', true);
                    $client_position = get_post_meta(get_the_ID(), '_client_position', true);
                    $client_company = get_post_meta(get_the_ID(), '_client_company', true);
                    $rating = get_post_meta(get_the_ID(), '_rating', true);
                    ?>
                    
                    <article class="testimonial-card">
                        <div class="testimonial-card-inner">
                            <?php if (has_post_thumbnail()): ?>
                                <div class="testimonial-image">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('thumbnail', array('class' => 'client-photo')); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <div class="testimonial-content">
                                <h3 class="testimonial-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>

                                <div class="testimonial-excerpt">
                                    <?php 
                                    $content = get_the_content();
                                    echo wp_trim_words($content, 25, '...');
                                    ?>
                                </div>

                                <?php if ($rating): ?>
                                    <div class="testimonial-rating">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <span class="star <?php echo $i <= intval($rating) ? 'filled' : ''; ?>">★</span>
                                        <?php endfor; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="testimonial-meta">
                                    <?php if ($client_name): ?>
                                        <h4 class="client-name"><?php echo esc_html($client_name); ?></h4>
                                    <?php endif; ?>
                                    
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

                                <div class="testimonial-actions">
                                    <a href="<?php the_permalink(); ?>" class="read-more-btn">Read Full Testimonial</a>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php
            // Pagination
            the_posts_pagination(array(
                'mid_size' => 2,
                'prev_text' => '← Previous',
                'next_text' => 'Next →',
                'class' => 'testimonials-pagination'
            ));
            ?>

        <?php else : ?>
            <div class="no-testimonials">
                <h2>No testimonials found</h2>
                <p>There are no testimonials available at the moment. Please check back later.</p>
            </div>
        <?php endif; ?>

        <div class="archive-actions">
            <a href="<?php echo home_url(); ?>" class="btn-home">← Back to Home</a>
        </div>
    </div>
</div>

<style>
.testimonials-archive-wrapper {
    padding: 40px 0;
    background: #f8f9fa;
    min-height: 70vh;
}

.archive-header {
    text-align: center;
    margin-bottom: 50px;
    padding-bottom: 20px;
    border-bottom: 3px solid #007cba;
}

.archive-title {
    font-size: 3em;
    color: #333;
    margin-bottom: 15px;
}

.archive-description {
    font-size: 1.2em;
    color: #666;
    max-width: 600px;
    margin: 0 auto;
}

.testimonials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 50px;
}

.testimonial-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.testimonial-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.testimonial-card-inner {
    padding: 30px;
    text-align: center;
}

.testimonial-image {
    margin-bottom: 20px;
}

.client-photo {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #007cba;
}

.testimonial-title {
    margin-bottom: 15px;
}

.testimonial-title a {
    color: #333;
    text-decoration: none;
    font-size: 1.3em;
    font-weight: 600;
}

.testimonial-title a:hover {
    color: #007cba;
}

.testimonial-excerpt {
    color: #666;
    line-height: 1.6;
    margin-bottom: 20px;
    font-style: italic;
}

.testimonial-rating {
    margin: 15px 0;
}

.testimonial-rating .star {
    font-size: 1.3em;
    color: #ddd;
    margin: 0 2px;
}

.testimonial-rating .star.filled {
    color: #ffc107;
}

.testimonial-meta {
    margin: 20px 0;
    padding: 15px 0;
    border-top: 1px solid #eee;
}

.client-name {
    color: #007cba;
    margin: 0 0 5px 0;
    font-size: 1.1em;
}

.client-info {
    color: #888;
    font-size: 0.9em;
    margin: 0;
}

.testimonial-actions {
    margin-top: 20px;
}

.read-more-btn {
    display: inline-block;
    background: #007cba;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 25px;
    font-weight: 600;
    transition: background 0.3s ease;
}

.read-more-btn:hover {
    background: #005a87;
    color: white;
}

.testimonials-pagination {
    text-align: center;
    margin: 40px 0;
}

.testimonials-pagination .page-numbers {
    display: inline-block;
    padding: 10px 15px;
    margin: 0 5px;
    background: white;
    color: #007cba;
    text-decoration: none;
    border: 2px solid #007cba;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.testimonials-pagination .page-numbers:hover,
.testimonials-pagination .page-numbers.current {
    background: #007cba;
    color: white;
}

.no-testimonials {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.no-testimonials h2 {
    color: #333;
    margin-bottom: 15px;
}

.no-testimonials p {
    color: #666;
    font-size: 1.1em;
}

.archive-actions {
    text-align: center;
    margin-top: 40px;
}

.btn-home {
    display: inline-block;
    background: #28a745;
    color: white;
    padding: 12px 25px;
    text-decoration: none;
    border-radius: 25px;
    font-weight: 600;
    transition: background 0.3s ease;
}

.btn-home:hover {
    background: #218838;
    color: white;
}

@media (max-width: 768px) {
    .testimonials-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .testimonial-card-inner {
        padding: 20px;
    }
    
    .archive-title {
        font-size: 2.5em;
    }
    
    .archive-description {
        font-size: 1.1em;
    }
}

@media (max-width: 480px) {
    .testimonials-archive-wrapper {
        padding: 20px 0;
    }
    
    .archive-title {
        font-size: 2em;
    }
    
    .testimonial-card-inner {
        padding: 15px;
    }
    
    .testimonials-pagination .page-numbers {
        padding: 8px 12px;
        margin: 0 2px;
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