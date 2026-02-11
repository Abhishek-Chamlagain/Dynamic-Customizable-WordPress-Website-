<?php
/**
 * Single Product Template (Native)
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container">
        <?php if (have_posts()):
            while (have_posts()):
                the_post();
                $p_id = get_the_ID();
                $price = get_post_meta($p_id, '_price', true);
                $regular_price = get_post_meta($p_id, '_regular_price', true);
                $colors = get_post_meta($p_id, '_color_variants', true);
                $sizes = get_post_meta($p_id, '_size_variants', true);
                $is_best_seller = get_post_meta($p_id, '_is_best_seller', true);
                $is_new = get_post_meta($p_id, '_is_new_arrival', true);
                ?>
                <div class="pdp-layout">
                    <!-- Left: Image Gallery -->
                    <div class="pdp-gallery-col">
                        <?php get_template_part('parts/pdp/gallery'); ?>
                    </div>

                    <!-- Right: Product Info -->
                    <div class="pdp-info-col">
                        <?php get_template_part('parts/pdp/info'); ?>
                    </div>
                </div>

                <!-- Full Width Content: Tabs & Related -->
                <div class="pdp-content-bottom">
                    <?php get_template_part('parts/pdp/tabs'); ?>
                    <?php get_template_part('parts/pdp/related'); ?>
                </div>

            <?php endwhile; endif; ?>
    </div>
</main>

<?php get_footer(); ?>