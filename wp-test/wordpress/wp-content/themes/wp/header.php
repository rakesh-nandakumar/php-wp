<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#content"><?php esc_html_e('Skip to content', 'rakesh-theme'); ?></a>

    <header id="masthead" class="site-header">
        <div class="header-wrap">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="header-left">
                            <?php if (has_custom_logo()) : ?>
                                <div class="site-logo">
                                    <?php the_custom_logo(); ?>
                                </div>
                            <?php else : ?>
                                <div class="site-branding">
                                    <h1 class="site-title">
                                        <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                                            <?php 
                                            $owner_name = get_theme_mod('site_owner_name', get_bloginfo('name'));
                                            echo esc_html($owner_name);
                                            ?>
                                        </a>
                                    </h1>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-lg-8 d-none d-lg-block">
                        <div class="header-center">
                            <nav id="site-navigation" class="main-navigation">
                                <?php
                                wp_nav_menu(array(
                                    'theme_location' => 'primary',
                                    'menu_id'        => 'primary-menu',
                                    'menu_class'     => 'mainmenu',
                                    'container'      => false,
                                    'fallback_cb'    => 'rakesh_default_menu',
                                ));
                                ?>
                            </nav><!-- #site-navigation -->
                        </div>
                    </div>
                    
                    <div class="col-lg-2 col-md-8 col-6">
                        <div class="header-right">
                            <?php 
                            $cv_link = get_theme_mod('cv_link', '/cv.pdf');
                            if ($cv_link) : 
                            ?>
                                <div class="header-btn">
                                    <a class="rn-btn btn-small" href="<?php echo esc_url($cv_link); ?>" target="_blank">
                                        <span><?php esc_html_e('Download CV', 'rakesh-theme'); ?></span>
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Mobile Menu Toggle -->
                            <div class="hamberger-menu d-block d-lg-none">
                                <i id="menuBtn" class="feather-menu"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div class="popup-mobile-menu">
            <div class="inner">
                <div class="header-top">
                    <div class="logo">
                        <h3>
                            <a href="<?php echo esc_url(home_url('/')); ?>">
                                <?php echo esc_html(get_theme_mod('site_owner_name', get_bloginfo('name'))); ?>
                            </a>
                        </h3>
                    </div>
                    <div class="close-menu">
                        <button class="close-button">
                            <i class="feather-x"></i>
                        </button>
                    </div>
                </div>
                
                <div class="content">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_class'     => 'mainmenu-nav',
                        'container'      => false,
                        'fallback_cb'    => 'rakesh_mobile_default_menu',
                    ));
                    ?>
                </div>
            </div>
        </div>
    </header><!-- #masthead -->

    <div id="content" class="site-content">

<?php
// Default menu fallback for desktop
function rakesh_default_menu() {
    ?>
    <ul id="primary-menu" class="mainmenu">
        <li class="<?php echo is_home() ? 'current-menu-item' : ''; ?>">
            <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'rakesh-theme'); ?></a>
        </li>
        <li class="<?php echo is_page('about') ? 'current-menu-item' : ''; ?>">
            <a href="<?php echo esc_url(home_url('/about')); ?>"><?php esc_html_e('About', 'rakesh-theme'); ?></a>
        </li>
        <li class="<?php echo is_post_type_archive('portfolio') || is_singular('portfolio') ? 'current-menu-item' : ''; ?>">
            <a href="<?php echo esc_url(get_post_type_archive_link('portfolio')); ?>"><?php esc_html_e('Portfolio', 'rakesh-theme'); ?></a>
        </li>
        <li class="<?php echo is_home() || is_category() || is_single() ? 'current-menu-item' : ''; ?>">
            <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>"><?php esc_html_e('Blog', 'rakesh-theme'); ?></a>
        </li>
        <li class="<?php echo is_page('contact') ? 'current-menu-item' : ''; ?>">
            <a href="<?php echo esc_url(home_url('/contact')); ?>"><?php esc_html_e('Contact', 'rakesh-theme'); ?></a>
        </li>
    </ul>
    <?php
}

// Default menu fallback for mobile
function rakesh_mobile_default_menu() {
    ?>
    <ul class="mainmenu-nav">
        <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'rakesh-theme'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/about')); ?>"><?php esc_html_e('About', 'rakesh-theme'); ?></a></li>
        <li><a href="<?php echo esc_url(get_post_type_archive_link('portfolio')); ?>"><?php esc_html_e('Portfolio', 'rakesh-theme'); ?></a></li>
        <li><a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>"><?php esc_html_e('Blog', 'rakesh-theme'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/contact')); ?>"><?php esc_html_e('Contact', 'rakesh-theme'); ?></a></li>
    </ul>
    <?php
}
?>