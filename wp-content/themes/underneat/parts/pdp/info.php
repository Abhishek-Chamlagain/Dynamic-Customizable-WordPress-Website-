<?php
/**
 * PDP Product Info Panel
 */
$p_id = get_the_ID();
$price = get_post_meta($p_id, '_price', true);
$regular_price = get_post_meta($p_id, '_regular_price', true);
$colors = get_post_meta($p_id, '_color_variants', true);
$sizes = get_post_meta($p_id, '_size_variants', true);
?>

<div class="product-info-panel">
    <header class="pdp-header">
        <h1 class="product-title">
            <?php the_title(); ?>
        </h1>
        <div class="pdp-rating">
            <span class="stars">★★★★☆</span>
            <span class="rating-text">4.5 (234 reviews)</span>
        </div>
    </header>

    <div class="pdp-pricing">
        <span class="current-price">₹
            <?php echo number_format($price); ?>
        </span>
        <?php if ($regular_price && $regular_price > $price): ?>
            <del class="original-price">₹
                <?php echo number_format($regular_price); ?>
            </del>
            <span class="discount-badge">
                <?php echo round((($regular_price - $price) / $regular_price) * 100); ?>% OFF
            </span>
        <?php endif; ?>
        <p class="tax-note">Tax included. Shipping calculated at checkout.</p>
    </div>

    <!-- Compression Banner -->
    <div class="compression-banner">
        <div class="banner-icon">📊</div>
        <div class="banner-content">
            <p><strong>Compression level:</strong> Mid</p>
            <p class="banner-desc">Great for: Daily use and special events with flexible shaping.</p>
        </div>
        <a href="#description" class="learn-more">Learn more</a>
    </div>

    <!-- Variant Selectors -->
    <div class="pdp-selectors">
        <?php if ($colors): ?>
            <div class="selector-group">
                <label>Color: <span id="selected-color-name">
                        <?php echo $colors[0]['name']; ?>
                    </span></label>
                <div class="color-swatches">
                    <?php foreach ($colors as $index => $color): ?>
                        <div class="swatch <?php echo $index === 0 ? 'selected' : ''; ?>"
                            style="background: <?php echo $color['hex']; ?>" data-name="<?php echo $color['name']; ?>"
                            title="<?php echo $color['name']; ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($sizes): ?>
            <div class="selector-group">
                <div class="selector-header">

                    <span class="size-guide"><br>📏 Size guide</span>
                </div>
                <div class="size-chips">
                    <?php foreach ($sizes as $index => $size): ?>
                        <div class="size-chip <?php echo $index === 0 ? 'selected' : ''; ?>">
                            <?php echo $size; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p class="model-info">THIS MODEL IS WEARING: XL/XXL</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Quantity & Actions -->
    <div class="pdp-actions">
        <div class="quantity-control">
            <label>Quantity</label>
            <div class="q-btns">
                <button class="q-minus">−</button>
                <span class="q-val">1</span>
                <button class="q-plus">+</button>
            </div>
        </div>
        <br>

        <div class="action-btns">
            <button class="btn-add-to-cart-pdp" data-product-id="<?php echo $p_id; ?>">Add to Cart</button>
            <button class="btn-buy-now">Buy It Now</button>
            <button class="btn-wishlist-pdp <?php echo underneat_is_in_wishlist($p_id) ? 'active' : ''; ?>"
                data-product-id="<?php echo $p_id; ?>">
                <span class="icon-heart">
                    <?php echo underneat_is_in_wishlist($p_id) ? 'In Wishlist' : 'Add to Wishlist'; ?>
                </span>
            </button>
        </div>
    </div>

    <!-- Shipping Info -->
    <div class="shipping-info-grid">
        <div class="shipping-item">
            <span class="icon">🚚</span>
            <div class="text">
                <strong>Free Delivery</strong>
                <p>On orders above ₹999</p>
            </div>
        </div>
        <div class="shipping-item">
            <span class="icon">↩️</span>
            <div class="text">
                <strong>Easy Returns</strong>
                <p>15-day return policy</p>
            </div>
        </div>
    </div>


</div>