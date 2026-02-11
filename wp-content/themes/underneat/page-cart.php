<?php
/**
 * Template Name: Cart Page
 */
get_header();

// Get Cart Data
$cart = function_exists('underneat_get_cart') ? underneat_get_cart() : (isset($_SESSION['underneat_cart']) ? $_SESSION['underneat_cart'] : []);
$subtotal = 0;
?>

<div class="cart-page-wrapper py-5">
    <div class="container">
        <header class="d-flex justify-content-between align-items-center mb-5">
            <h1 class="h3 fw-bold mb-0">Shopping cart items</h1>
            <?php if (!empty($cart)): ?>
                <span class="text-muted"><?php echo array_sum($cart); ?> Items</span>
            <?php endif; ?>
        </header>

        <?php if (!is_user_logged_in()): ?>
            <div class="text-center py-5">
                <div class="mb-4" style="font-size: 3rem;">👤</div>
                <h2 class="h4 mb-3">Please login to see your bag</h2>
                <p class="text-muted mb-4">Your personal cart and wishlist are saved to your account.</p>
                <a href="<?php echo wp_login_url(get_permalink()); ?>"
                    class="btn btn-brand-pink px-5 py-2 rounded-pill">Login / Register</a>
            </div>
        <?php elseif (empty($cart)): ?>
            <div class="text-center py-5">
                <div class="mb-4" style="font-size: 3rem;">🛒</div>
                <h2 class="h4 mb-3">Your cart is empty</h2>
                <p class="text-muted mb-4">Looks like you haven't added anything to your cart yet.</p>
                <a href="<?php echo home_url('/all-products'); ?>" class="btn btn-brand-pink px-5 py-2 rounded-pill">Start
                    Shopping</a>
            </div>
        <?php else: ?>
            <div class="row g-5">
                <!-- Cart Items List -->
                <div class="col-lg-8">
                    <div class="cart-items-list">
                        <?php foreach ($cart as $p_id => $qty):
                            $title = get_the_title($p_id);
                            $price = (float) get_post_meta($p_id, '_price', true);
                            $img = get_the_post_thumbnail_url($p_id, 'thumbnail') ?: 'https://placehold.co/80x100';
                            $line_total = $price * $qty;
                            $subtotal += $line_total;

                            // Metadata
                            $colors = get_post_meta($p_id, '_color_variants', true);
                            $sizes = get_post_meta($p_id, '_size_variants', true);

                            $color_name = !empty($colors) && is_array($colors) ? $colors[0]['name'] : '-';
                            $size_name = !empty($sizes) && is_array($sizes) ? $sizes[0] : '-';
                            ?>
                            <div class="cart-item-card" data-id="<?php echo $p_id; ?>" data-price="<?php echo $price; ?>" data-line-total="<?php echo esc_attr($line_total); ?>">
                                <div class="cart-item-select" style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                                    <input class="cart-item-check" type="checkbox" data-id="<?php echo $p_id; ?>">
                                    <span class="text-muted small">Select</span>
                                </div>
                                <!-- Product Image -->
                                <a href="<?php echo get_permalink($p_id); ?>" class="cart-item-image">
                                    <img src="<?php echo $img; ?>" alt="<?php echo esc_attr($title); ?>">
                                </a>

                                <!-- Product Details -->
                                <div class="cart-item-details">
                                    <div class="cart-item-top">
                                        <div>
                                            <h3 class="cart-item-name"><?php echo $title; ?></h3>
                                            <p class="cart-item-ref">Ref. <?php echo $p_id; ?></p>
                                        </div>
                                        <div class="cart-item-line-total">
                                            ₹<span class="price-total">
                                                <?php echo number_format($line_total); ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="cart-item-meta">
                                        <div class="meta-item">
                                            <span class="meta-label">Color</span>
                                            <span class="meta-value"><?php echo $color_name; ?></span>
                                        </div>
                                        <div class="meta-item">
                                            <span class="meta-label">Size</span>
                                            <span class="meta-value">
                                                <?php echo $size_name; ?>
                                            </span>
                                        </div>
                                        <div class="meta-item">
                                            <span class="meta-label">Price</span>
                                            <span class="meta-value">₹<?php echo number_format($price); ?></span>
                                        </div>
                                    </div>

                                    <div class="cart-item-bottom">
                                        <div class="qty-control d-flex align-items-center border rounded px-2">
                                            <button class="btn btn-link text-dark p-0 btn-qty-minus"
                                                style="width: 28px;">−</button>
                                            <input type="number"
                                                class="form-control border-0 text-center p-0 cart-qty-input mx-1"
                                                value="<?php echo $qty; ?>" min="1"
                                                style="width: 36px; height: 36px; background: transparent;">
                                            <button class="btn btn-link text-dark p-0 btn-qty-plus"
                                                style="width: 28px;">+</button>
                                        </div>

                                        <div class="cart-item-actions">
                                            <button class="btn btn-link text-muted p-0 text-decoration-none btn-remove-cart">
                                                <span>&times;</span> Remove
                                            </button>
                                            <button class="btn btn-link text-muted p-0 text-decoration-none btn-wishlist-cart"
                                                data-product-id="<?php echo $p_id; ?>">
                                                ♡ Wishlist
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class=" col-lg-4">
                    <div class="card border-0 bg-light rounded-3 p-4 sticky-top" style="top: 100px;">
                        <h4 class="h5 fw-bold mb-4">Summary</h4>

                        <?php
                        $shipping_cost = ($subtotal >= 999) ? 0 : 100;
                        $grand_total = $subtotal + $shipping_cost;
                        ?>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Total products:</span>
                            <span class="fw-semibold">₹<span
                                    id="cart-subtotal"><?php echo number_format($subtotal); ?></span></span>
                        </div>

                        <div class="d-flex justify-content-between mb-4">
                            <span class="text-muted">Shipping costs:</span>
                            <span class="fw-semibold" id="cart-shipping">
                                <?php echo $shipping_cost > 0 ? '₹' . number_format($shipping_cost) : 'Free'; ?>
                            </span>
                        </div>

                        <!-- Gift Code Section -->
                        <div class="mb-4">
                            <div class="text-dark text-decoration-none small fw-semibold d-flex align-items-center justify-content-between collapsed"
                                data-bs-toggle="collapse" data-bs-target="#promocode-collapse"><br>
                                Add promocode
                            </div>
                            <div class="collapse mt-2" id="promocode-collapse">
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" placeholder="Enter code">
                                    <button class="btn btn-dark" type="button">Apply</button>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="h6 mb-0">Total:</span>
                            <span class="h4 fw-bold mb-0">₹<span
                                    id="cart-total"><?php echo number_format($grand_total); ?></span></span>
                        </div>

                        <button class="btn btn-brand-pink w-100 py-3 rounded-0 text-uppercase fw-bold letter-spacing-1 mb-4 btn-cart-checkout" type="button">
                            Checkout
                        </button>

                        <div class="d-flex justify-content-between text-muted small mt-2">
                            <div class="d-flex align-items-center gap-2">
                                <span style="font-size: 1.2em;">🛡️</span> Save payment
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span style="font-size: 1.2em;">🚚</span> Free delivery
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span style="font-size: 1.2em;">🔒</span> Full support
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    jQuery(document).ready(function ($) {
        function updateSelectedTotals() {
            let subtotal = 0;
            $('.cart-item-card').each(function () {
                const $card = $(this);
                const checked = $card.find('.cart-item-check').is(':checked');
                if (!checked) return;
                const lineTotal = parseFloat($card.data('line-total')) || 0;
                subtotal += lineTotal;
            });

            const shipping = subtotal >= 999 ? 0 : (subtotal > 0 ? 100 : 0);
            const total = subtotal + shipping;

            $('#cart-subtotal').text(subtotal.toLocaleString('en-IN'));
            $('#cart-shipping').text(shipping > 0 ? ('₹' + shipping.toLocaleString('en-IN')) : (subtotal > 0 ? 'Free' : '₹0'));
            $('#cart-total').text(total.toLocaleString('en-IN'));
        }

        $(document).on('change', '.cart-item-check', function () {
            updateSelectedTotals();
        });

        updateSelectedTotals();

        // Quantity Logic
        $('.btn-qty-minus').on('click', function () {
            const $input = $(this).siblings('.cart-qty-input');
            let val = parseInt($input.val());
            if (val > 1) {
                $input.val(val - 1).trigger('change');
            }
        });

        $('.btn-qty-plus').on('click', function () {
            const $input = $(this).siblings('.cart-qty-input');
            let val = parseInt($input.val());
            $input.val(val + 1).trigger('change');
        });

        // Debounced Update
        let updateTimeout;
        $('.cart-qty-input').on('change', function () {
            const $row = $(this).closest('.cart-item-card');
            const id = $row.data('id');
            const qty = $(this).val();

            clearTimeout(updateTimeout);

            const $priceEl = $row.find('.price-total');
            $priceEl.css('opacity', 0.5);

            updateTimeout = setTimeout(() => {
                $.post(underneat_ajax.ajax_url, {
                    action: 'underneat_update_cart',
                    product_id: id,
                    quantity: qty
                }, function (res) {
                    if (res.success) {
                        location.reload();
                    }
                });
            }, 500);
        });

        // Remove
        $('.btn-remove-cart').on('click', function (e) {
            e.preventDefault();
            if (!confirm('Remove this item?')) return;

            const $row = $(this).closest('.cart-item-card');
            const id = $row.data('id');

            $.post(underneat_ajax.ajax_url, {
                action: 'underneat_remove_from_cart',
                product_id: id
            }, function (res) {
                if (res.success) {
                    $row.fadeOut(300, function () { $(this).remove(); location.reload(); });
                }
            });
        });
    });
</script>

<?php get_footer(); ?>