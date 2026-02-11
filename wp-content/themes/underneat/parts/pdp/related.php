<?php
/**
 * PDP Related Products
 */
$current_id = get_the_ID();
$args = [
    'post_type' => 'product',
    'posts_per_page' => 4,
    'post__not_in' => [$current_id],
    'orderby' => 'rand'
];
$related = new WP_Query($args);
?>

<?php if ($related->have_posts()): ?>
    <section class="related-products-section">
        <h2 class="section-title">You May Also Like</h2>
        <p class="section-subtitle">Complete your look</p>

        <div class="grid-layout">
            <?php while ($related->have_posts()):
                $related->the_post();
                $p_id = get_the_ID();
                $price = get_post_meta($p_id, '_price', true);
                $is_best_seller = get_post_meta($p_id, '_is_best_seller', true);
                $colors = get_post_meta($p_id, '_color_variants', true);
                ?>
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <?php if ($is_best_seller === 'yes'): ?>
                            <span class="badge badge-best-seller">Best Seller</span>
                        <?php endif; ?>

                        <a href="<?php the_permalink(); ?>">
                            <?php if (has_post_thumbnail()): ?>
                                <?php the_post_thumbnail('large'); ?>
                            <?php else: ?>
                                <img src="https://placehold.co/600x800?text=UNDERNEAT" alt="<?php the_title(); ?>">
                            <?php endif; ?>
                        </a>
                    </div>

                    <div class="product-info">
                        <h3 class="product-name">
                            <?php the_title(); ?>
                        </h3>
                        <div class="product-price">₹
                            <?php echo number_format($price); ?>
                        </div>

                        <?php if ($colors && is_array($colors)): ?>
                            <div class="color-variants">
                                <?php foreach (array_slice($colors, 0, 3) as $color): ?>
                                    <span class="dot" style="background: <?php echo $color['hex']; ?>"></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
<?php endif;
wp_reset_query(); ?>