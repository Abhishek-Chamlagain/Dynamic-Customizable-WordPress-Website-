<?php
/**
 * Cart Drawer Component (Dynamic)
 */
$cart = function_exists('underneat_get_cart') ? underneat_get_cart() : (isset($_SESSION['underneat_cart']) ? $_SESSION['underneat_cart'] : []);
$cart_count = !empty($cart) && is_array($cart) ? array_sum($cart) : 0;
$subtotal = 0;
?>
<div class="cart-drawer" id="cart-drawer">
    <div class="cart-drawer-overlay"></div>
    <div class="cart-drawer-content">
        <div class="cart-drawer-header">
            <h3>Shopping Cart (<?php echo $cart_count; ?>)</h3>
            <button class="cart-close" id="cart-drawer-close">×</button>
        </div>

        <div class="cart-items">
            <?php if (!is_user_logged_in()): ?>
                <div class="text-center p-5">
                    <div style="font-size: 2.5rem; margin-bottom: 15px;">👤</div>
                    <p class="text-muted">Please login to shop</p>
                    <a href="<?php echo wp_login_url(); ?>" class="btn btn-brand-pink btn-sm rounded-pill px-4">Login</a>
                </div>
            <?php elseif (empty($cart)): ?>
                <div class="text-center p-5">
                    <div style="font-size: 2.5rem; margin-bottom: 15px;">🛒</div>
                    <p class="text-muted">Your cart is empty</p>
                </div>
            <?php else: ?>
                <?php foreach ($cart as $p_id => $qty):
                    $price = (float) get_post_meta($p_id, '_price', true);
                    $title = get_the_title($p_id);
                    $image = get_the_post_thumbnail_url($p_id, 'thumbnail') ?: 'https://placehold.co/80x100?text=Product';

                    $colors = get_post_meta($p_id, '_color_variants', true);
                    $sizes = get_post_meta($p_id, '_size_variants', true);
                    $color_name = !empty($colors) && is_array($colors) ? $colors[0]['name'] : '';
                    $size_name = !empty($sizes) && is_array($sizes) ? $sizes[0] : '';
                    $variant_text = implode(' / ', array_filter([$color_name, $size_name]));
                    $line_total = $price * $qty;
                    $subtotal += $line_total;
                    ?>
                    <div class="cart-item" data-id="<?php echo $p_id; ?>" data-line-total="<?php echo esc_attr($line_total); ?>">
                        <div class="cart-item-check" style="display:flex;align-items:center;justify-content:center;">
                            <input class="drawer-item-check" type="checkbox" data-id="<?php echo $p_id; ?>">
                        </div>
                        <div class="cart-item-img">
                            <img src="<?php echo $image; ?>" alt="<?php echo esc_attr($title); ?>">
                        </div>
                        <div class="cart-item-info">
                            <h4 class="name"><?php echo $title; ?></h4>
                            <?php if ($variant_text): ?>
                                <p class="meta"><?php echo $variant_text; ?></p>
                            <?php endif; ?>
                            <div class="price-qty">
                                <span class="price">₹<?php echo number_format($price, 2); ?></span>
                                <div class="qty-control">
                                    <button class="drawer-qty-minus">-</button>
                                    <span class="val"><?php echo $qty; ?></span>
                                    <button class="drawer-qty-plus">+</button>
                                </div>
                            </div>
                        </div>
                        <button class="remove-item drawer-remove-item">×</button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="cart-drawer-footer">
            <div class="subtotal-row">
                <span>Subtotal</span>
                <strong>₹<span class="drawer-subtotal-val"><?php echo number_format($subtotal, 2); ?></span></strong>
            </div>
            <div class="subtotal-row" style="font-size:14px;">
                <span>Shipping</span>
                <strong class="drawer-shipping-val">₹0</strong>
            </div>
            <div class="subtotal-row" style="font-size:16px;">
                <span>Total</span>
                <strong>₹<span class="drawer-total-val">0</span></strong>
            </div>
            <p class="shipping-note">Shipping & taxes calculated at checkout</p>
            <div class="cart-actions">
                <a href="<?php echo home_url('/cart'); ?>" class="btn-secondary w-100">View Cart</a>
                <button class="btn-primary w-100 btn-cart-checkout" type="button">Checkout</button>
            </div>
        </div>
    </div>
</div>