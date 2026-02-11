<?php
/**
 * Product Card Component
 * @var $p_id int
 */
$p_id = $args['id'] ?? get_the_ID();
$price = get_post_meta($p_id, '_price', true);
$regular_price = get_post_meta($p_id, '_regular_price', true);
$colors = get_post_meta($p_id, '_color_variants', true);
$sizes = get_post_meta($p_id, '_size_variants', true);
$is_best_seller = get_post_meta($p_id, '_is_best_seller', true);
?>
<div class="product-card">
    <div class="product-image-wrapper">
        <?php if ($is_best_seller === 'yes'): ?>
            <span class="badge badge-best-seller">Best Seller</span>
        <?php endif; ?>

        <?php if ($regular_price && $regular_price > $price): ?>
            <span class="badge badge-sale">SALE</span>
        <?php endif; ?>

        <a href="<?php echo get_permalink($p_id); ?>">
            <?php if (has_post_thumbnail($p_id)): ?>
                <?php echo get_the_post_thumbnail($p_id, 'large'); ?>
            <?php else: ?>
                <img src="https://placehold.co/600x800?text=UNDERNEAT" alt="<?php echo get_the_title($p_id); ?>">
            <?php endif; ?>
        </a>

        <div class="quick-view-overlay">
            <button class="btn-quick-view" data-product-id="<?php echo $p_id; ?>">Quick View</button>
        </div>

        <button class="wishlist-btn <?php echo underneat_is_in_wishlist($p_id) ? 'active' : ''; ?>"
            data-product-id="<?php echo $p_id; ?>" aria-label="Toggle Wishlist">
            <span class="icon-heart-outline">♡</span>
            <span class="icon-heart-filled">♥</span>
        </button>
    </div>

    <div class="product-info">
        <h3 class="product-name">
            <?php echo get_the_title($p_id); ?>
        </h3>
        <div class="product-price">
            <?php if ($regular_price && $regular_price > $price): ?>
                <span class="sale-price">₹
                    <?php echo number_format($price); ?>
                </span>
                <del class="regular-price">₹
                    <?php echo number_format($regular_price); ?>
                </del>
            <?php else: ?>
                ₹
                <?php echo number_format($price ?: 0); ?>
            <?php endif; ?>
        </div>

        <?php if ($colors && is_array($colors)): ?>
            <div class="color-variants">
                <?php foreach ($colors as $color): ?>
                    <span class="dot" title="<?php echo esc_attr($color['name']); ?>"
                        style="background: <?php echo esc_attr($color['hex']); ?>"></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php
        if ($sizes):
            if (!is_array($sizes)) {
                $sizes = explode(',', $sizes);
            }
            ?>
            <div class="size-indicators">
                <?php foreach (array_slice($sizes, 0, 4) as $size): ?>
                    <span>
                        <?php echo esc_html(trim($size)); ?>
                    </span>
                <?php endforeach; ?>
                <?php if (count($sizes) > 4): ?>
                    <span class="more">+
                        <?php echo count($sizes) - 4; ?>
                    </span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="product-actions">
            <button class="btn-add-to-cart-grid" data-product-id="<?php echo $p_id; ?>">Add to Cart</button>
            <button
                class="btn-wishlist-pdp btn-wishlist-grid <?php echo underneat_is_in_wishlist($p_id) ? 'active' : ''; ?>"
                data-product-id="<?php echo $p_id; ?>">
                <span class="icon-heart">
                    <?php echo underneat_is_in_wishlist($p_id) ? '♥' : '♡'; ?>
                </span>
                Add to Wishlist
            </button>
        </div>
    </div>
</div>