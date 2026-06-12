<?php
/**
 * The main template file.
 *
 * Falls back to front-page for now.
 *
 * @package FlavorStore
 */

get_header();
?>

<section class="fs-games" style="padding-top:140px;">
    <div class="container">
        <div class="fs-section-header">
            <h2 class="fs-section-header__title">Welcome to <span class="text-gradient">Flavor Store</span></h2>
            <p class="fs-section-header__desc">Please set your homepage to use the static front page in WordPress Settings → Reading.</p>
        </div>
    </div>
</section>

<?php get_footer(); ?>
