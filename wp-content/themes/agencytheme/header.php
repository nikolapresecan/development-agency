<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?> | <?php is_front_page() ? bloginfo('description') : wp_title(''); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    
    <?php if ( ! is_page_template('page-zaposlenici.php') && ! is_page_template('page-prijave_natjecaja.php') && ! is_page_template('page-zaposlenici-dokumenti.php')) : ?>
        <nav class="navbar navbar-light" style="background-color: #d4af37; min-height: 30px; padding-top: 0; padding-bottom: 0;">
            <ul class="nav ml-auto" style="margin-left: auto;">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo esc_url( site_url('/prijava/') ); ?>" style="color: #000; padding-top: 0; padding-bottom: 0;">Prijava</a>
                </li>
            </ul> 
        </nav>
    
        <div class="image">
            <img src="<?php echo get_template_directory_uri(); ?>/images/slika6.jpg" alt="Image1">
        </div>

        <header class="sticky-navbar">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a class="navbar-brand"><?php bloginfo('name'); ?></a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary-menu',
                        'container' => false,
                        'menu_class' => 'navbar-nav ml-auto',
                        'walker' => new WP_Bootstrap_Navwalker(),
                        'depth' => 2,
                    ));
                    ?>
                </div>
            </nav>
        </header>
    <?php endif; ?>