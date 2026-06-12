<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Buy premium gaming accounts — Clash of Clans, Clash Royale, Call of Duty Mobile, Brawl Stars, Dota2, Fortnite.">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'flavor-dark' ); ?>>
<?php wp_body_open(); ?>

<!-- ============  HEADER / NAVBAR  ============ -->
<header class="fs-header" id="fsHeader">
    <div class="fs-header__inner container">
        <!-- Logo -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fs-header__logo" aria-label="Home">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <span class="fs-header__logo-icon"><i class="fas fa-gamepad"></i></span>
                <span class="fs-header__logo-text">
                    <span class="text-gradient">Flavor</span> Store
                </span>
            <?php endif; ?>
        </a>

        <!-- Navigation -->
        <nav class="fs-header__nav" id="fsNav" aria-label="Primary Navigation">
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'fs-header__menu',
                    'fallback_cb'    => false,
                ) );
            } else {
            ?>
            <ul class="fs-header__menu">
                <li class="current-menu-item"><a href="#hero">Home</a></li>
                <li><a href="#games">Games</a></li>
                <li><a href="#deals">Hot Deals</a></li>
                <li><a href="#features">Why Us</a></li>
                <li><a href="#testimonials">Reviews</a></li>
                <li><a href="#faq">FAQ</a></li>
            </ul>
            <?php } ?>
        </nav>

        <!-- Header Actions -->
        <div class="fs-header__actions">
            <a href="#" class="fs-btn fs-btn--sm fs-btn--outline" aria-label="Search">
                <i class="fas fa-search"></i>
            </a>
            <a href="#" class="fs-btn fs-btn--sm fs-btn--primary">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count">0</span>
            </a>
            <a href="#" class="fs-btn fs-btn--sm fs-btn--gradient">
                <i class="fas fa-user"></i> Login
            </a>
            <!-- Mobile toggle -->
            <button class="fs-header__toggle" id="fsToggle" aria-label="Toggle Menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<main class="fs-main">
