<?php
/**
 * UNDERNEAT Theme Functions
 */

if (!defined('ABSPATH')) {
    exit;
}

// Include Design Tokens
require_once get_template_directory() . '/inc/design-tokens.php';
// Include Custom Post Types
require_once get_template_directory() . '/inc/post-types.php';
// Include Seeder
require_once get_template_directory() . '/inc/seeder.php';
// Include Shortcodes
require_once get_template_directory() . '/inc/shortcodes.php';
// Include Blog Data
require_once get_template_directory() . '/inc/blog-posts-data.php';

/**
 * Theme Setup
 */
function underneat_setup()
{
    // Theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

    // Register Navigation Menus
    register_nav_menus([
        'primary' => __('Primary Menu', 'underneat'),
        'top' => __('Top Menu (Unde-Club/Cart)', 'underneat'),
        'footer' => __('Footer Menu', 'underneat'),
    ]);
}
add_action('after_setup_theme', 'underneat_setup');

/**
 * Enqueue Styles and Scripts
 */
function underneat_scripts()
{
    // Google Fonts
    wp_enqueue_style('underneat-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap', [], null);

    // Theme Bundle JS
    $js_file = get_template_directory() . '/assets/js/theme-bundle.js';
    $js_ver = file_exists($js_file) ? filemtime($js_file) : '1.0.0';
    wp_enqueue_script('underneat-js', get_template_directory_uri() . '/assets/js/theme-bundle.js', ['jquery'], $js_ver, true);

    $checkout_url = function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/checkout');

    wp_localize_script('underneat-js', 'underneat_ajax', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'home_url' => home_url(),
        'checkout_url' => $checkout_url,
        'is_logged_in' => is_user_logged_in() ? '1' : '0',
        'checkout_shipping_nonce' => wp_create_nonce('underneat_set_checkout_shipping'),
        'cod_place_order_nonce' => wp_create_nonce('underneat_cod_place_order'),
    ]);

    // Main Stylesheet
    wp_enqueue_style('underneat-main', get_template_directory_uri() . '/assets/css/main.css', [], time());

    // Render CSS Variables in-line
    $css_vars = underneat_generate_css_vars();
    wp_add_inline_style('underneat-main', $css_vars);
}
add_action('wp_enqueue_scripts', 'underneat_scripts');

function underneat_render_checkout_shipping_modal()
{
    if (!is_user_logged_in()) {
        return;
    }

    $user_id = get_current_user_id();
    $ship_first_name = get_user_meta($user_id, 'shipping_first_name', true) ?: '';
    $ship_last_name = get_user_meta($user_id, 'shipping_last_name', true) ?: '';
    $ship_phone = get_user_meta($user_id, 'shipping_phone', true) ?: '';
    $pan_no = get_user_meta($user_id, 'shipping_pan_no', true) ?: '';
    $ship_address_1 = get_user_meta($user_id, 'shipping_address_1', true) ?: '';
    $ship_address_2 = get_user_meta($user_id, 'shipping_address_2', true) ?: '';
    $ship_city = get_user_meta($user_id, 'shipping_city', true) ?: '';
    $ship_state = get_user_meta($user_id, 'shipping_state', true) ?: '';
    $ship_postcode = get_user_meta($user_id, 'shipping_postcode', true) ?: '';
    $ship_country = get_user_meta($user_id, 'shipping_country', true) ?: '';

    $default_name = trim($ship_first_name . ' ' . $ship_last_name);
    $default_name = $default_name !== '' ? $default_name : 'Not set';

    $default_line = trim($ship_address_1 . ' ' . $ship_address_2);
    $default_city = trim($ship_city . ' ' . $ship_state . ' ' . $ship_postcode);
    $default_country = $ship_country;
    ?>
    <div id="underneat-checkout-shipping-modal" style="display:none;position:fixed;inset:0;z-index:99999;">
        <div class="underneat-modal-overlay" style="position:absolute;inset:0;background:rgba(0,0,0,0.5);"></div>
        <div class="underneat-modal-dialog" style="position:relative;max-width:720px;margin:6vh auto;background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.25);">
            <div style="padding:18px 22px;border-bottom:1px solid #eee;display:flex;align-items:center;justify-content:space-between;gap:12px;">
                <div style="font-size:18px;font-weight:700;">Shipping Address</div>
                <button type="button" class="underneat-modal-close" style="border:none;background:transparent;font-size:22px;line-height:1;">×</button>
            </div>

            <div style="padding:18px 22px;">
                <div id="underneat-checkout-shipping-msg" style="margin-bottom:12px;"></div>

                <div style="display:flex;gap:16px;flex-wrap:wrap;">
                    <label style="flex:1;min-width:260px;border:1px solid #eee;border-radius:12px;padding:14px;cursor:pointer;">
                        <div style="display:flex;align-items:flex-start;gap:10px;">
                            <input type="radio" name="underneat_shipping_mode" value="default" checked>
                            <div>
                                <div style="font-weight:700;margin-bottom:4px;">Use default address</div>
                                <div style="color:#666;font-size:13px;">
                                    <?php echo esc_html($default_name); ?><br>
                                    <?php echo esc_html(trim($default_line)); ?><br>
                                    <?php echo esc_html(trim($default_city)); ?><br>
                                    <?php echo esc_html($default_country); ?>
                                </div>
                            </div>
                        </div>
                    </label>

                    <label style="flex:1;min-width:260px;border:1px solid #eee;border-radius:12px;padding:14px;cursor:pointer;">
                        <div style="display:flex;align-items:flex-start;gap:10px;">
                            <input type="radio" name="underneat_shipping_mode" value="custom">
                            <div>
                                <div style="font-weight:700;margin-bottom:4px;">Use new address</div>
                                <div style="color:#666;font-size:13px;">Enter a different shipping address for this order.</div>
                            </div>
                        </div>
                    </label>
                </div>

                <form id="underneat-checkout-shipping-form" style="margin-top:16px;display:none;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input class="form-control" type="text" name="shipping_first_name" value="<?php echo esc_attr($ship_first_name); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input class="form-control" type="text" name="shipping_last_name" value="<?php echo esc_attr($ship_last_name); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input class="form-control" type="text" name="shipping_phone" value="<?php echo esc_attr($ship_phone); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">PAN No</label>
                            <input class="form-control" type="text" name="shipping_pan_no" value="<?php echo esc_attr($pan_no); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address Line 1</label>
                            <input class="form-control" type="text" name="shipping_address_1" value="<?php echo esc_attr($ship_address_1); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address Line 2</label>
                            <input class="form-control" type="text" name="shipping_address_2" value="<?php echo esc_attr($ship_address_2); ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">City</label>
                            <input class="form-control" type="text" name="shipping_city" value="<?php echo esc_attr($ship_city); ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">State</label>
                            <input class="form-control" type="text" name="shipping_state" value="<?php echo esc_attr($ship_state); ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Postal Code</label>
                            <input class="form-control" type="text" name="shipping_postcode" value="<?php echo esc_attr($ship_postcode); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Country</label>
                            <input class="form-control" type="text" name="shipping_country" value="<?php echo esc_attr($ship_country); ?>">
                        </div>
                    </div>
                </form>
            </div>

            <div style="padding:18px 22px;border-top:1px solid #eee;display:flex;justify-content:flex-end;gap:12px;">
                <button type="button" class="btn btn-outline-secondary underneat-modal-cancel">Cancel</button>
                <button type="button" class="btn btn-brand-pink underneat-modal-continue">Continue to Checkout</button>
            </div>
        </div>
    </div>
    <?php
}
add_action('wp_footer', 'underneat_render_checkout_shipping_modal');

function underneat_render_payment_selection_modal()
{
    if (!is_user_logged_in()) {
        return;
    }

    if (locate_template('parts/modals/payment-selection.php')) {
        get_template_part('parts/modals/payment-selection');
    }
}
add_action('wp_footer', 'underneat_render_payment_selection_modal');

function underneat_render_payment_success_modal()
{
    if (!is_user_logged_in()) {
        return;
    }
    ?>
    <div id="underneat-payment-success-modal" style="display:none;">
        <div class="underneat-success-overlay"></div>
        <div class="underneat-success-dialog">
            <div class="underneat-success-icon">✓</div>
            <div class="underneat-success-title">Payment Successful</div>
            <div class="underneat-success-sub" id="underneat-success-sub">Your order has been placed successfully.</div>
            <div class="underneat-success-actions">
                <a class="btn btn-secondary underneat-success-continue" href="<?php echo esc_url(home_url('/cart')); ?>">Continue Shopping</a>
                <a class="btn btn-primary underneat-success-orders" href="<?php echo esc_url(home_url('/my-account/orders')); ?>">View Orders</a>
            </div>
        </div>
    </div>
    <?php
}
add_action('wp_footer', 'underneat_render_payment_success_modal');

function underneat_ajax_cod_place_order()
{
    check_ajax_referer('underneat_cod_place_order', 'nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'You must be logged in.']);
    }

    $raw_ids = isset($_POST['product_ids']) ? (array) $_POST['product_ids'] : [];
    $product_ids = array_values(array_filter(array_map('absint', $raw_ids)));

    if (empty($product_ids)) {
        wp_send_json_error(['message' => 'Please select at least one item.']);
    }

    $cart = function_exists('underneat_get_cart') ? underneat_get_cart() : [];
    if (empty($cart) || !is_array($cart)) {
        wp_send_json_error(['message' => 'Cart is empty.']);
    }

    $user_id = get_current_user_id();
    $user = wp_get_current_user();

    $mode = get_user_meta($user_id, '_underneat_checkout_shipping_mode', true);
    $custom = get_user_meta($user_id, '_underneat_checkout_shipping_custom', true);
    $custom = is_array($custom) ? $custom : [];

    $shipping = [];
    if ($mode === 'custom') {
        $shipping = [
            'first_name' => sanitize_text_field($custom['first_name'] ?? ''),
            'last_name' => sanitize_text_field($custom['last_name'] ?? ''),
            'address_1' => sanitize_text_field($custom['address_1'] ?? ''),
            'address_2' => sanitize_text_field($custom['address_2'] ?? ''),
            'city' => sanitize_text_field($custom['city'] ?? ''),
            'state' => sanitize_text_field($custom['state'] ?? ''),
            'postcode' => sanitize_text_field($custom['postcode'] ?? ''),
            'country' => sanitize_text_field($custom['country'] ?? ''),
            'phone' => sanitize_text_field($custom['phone'] ?? ''),
        ];
    } else {
        $shipping = [
            'first_name' => get_user_meta($user_id, 'shipping_first_name', true),
            'last_name' => get_user_meta($user_id, 'shipping_last_name', true),
            'address_1' => get_user_meta($user_id, 'shipping_address_1', true),
            'address_2' => get_user_meta($user_id, 'shipping_address_2', true),
            'city' => get_user_meta($user_id, 'shipping_city', true),
            'state' => get_user_meta($user_id, 'shipping_state', true),
            'postcode' => get_user_meta($user_id, 'shipping_postcode', true),
            'country' => get_user_meta($user_id, 'shipping_country', true),
            'phone' => get_user_meta($user_id, 'shipping_phone', true),
        ];
    }

    $billing = [
        'first_name' => $shipping['first_name'] ?? ($user->first_name ?? ''),
        'last_name' => $shipping['last_name'] ?? ($user->last_name ?? ''),
        'email' => $user->user_email,
        'phone' => $shipping['phone'] ?? '',
        'address_1' => $shipping['address_1'] ?? '',
        'address_2' => $shipping['address_2'] ?? '',
        'city' => $shipping['city'] ?? '',
        'state' => $shipping['state'] ?? '',
        'postcode' => $shipping['postcode'] ?? '',
        'country' => $shipping['country'] ?? '',
    ];

    $woocommerce_available = function_exists('wc_create_order') && function_exists('wc_get_product') && class_exists('WC_Order_Item_Shipping');

    if (!$woocommerce_available) {
        $subtotal = 0;
        $items = [];
        $removed_ids = [];

        foreach ($product_ids as $pid) {
            if (!isset($cart[$pid])) {
                continue;
            }
            $qty = absint($cart[$pid]);
            if ($qty < 1) {
                continue;
            }

            $unit_price = (float) get_post_meta($pid, '_price', true);
            $line_total = $unit_price * $qty;
            $subtotal += $line_total;

            $colors = get_post_meta($pid, '_color_variants', true);
            $sizes = get_post_meta($pid, '_size_variants', true);
            $color_name = (!empty($colors) && is_array($colors) && !empty($colors[0]['name'])) ? $colors[0]['name'] : '';
            $size_name = (!empty($sizes) && is_array($sizes) && !empty($sizes[0])) ? $sizes[0] : '';

            $items[] = [
                'product_id' => $pid,
                'name' => get_the_title($pid),
                'qty' => $qty,
                'unit_price' => $unit_price,
                'line_total' => $line_total,
                'color' => $color_name,
                'size' => $size_name,
                'thumb' => get_the_post_thumbnail_url($pid, 'thumbnail'),
                'url' => get_permalink($pid),
            ];
            $removed_ids[] = $pid;
        }

        if (empty($items)) {
            wp_send_json_error(['message' => 'Selected items are not available in cart.']);
        }

        $shipping_cost = ($subtotal >= 999) ? 0 : 100;
        $total = $subtotal + $shipping_cost;
        $order_number = 'UN-' . date('Ymd-His') . '-' . wp_rand(100, 999);

        $order_data = [
            'order_number' => $order_number,
            'created' => current_time('mysql'),
            'status' => 'processing',
            'payment_method' => 'cod',
            'payment_method_title' => 'Cash on Delivery',
            'subtotal' => $subtotal,
            'shipping' => $shipping_cost,
            'total' => $total,
            'billing' => $billing,
            'shipping_address' => $shipping,
            'items' => $items,
        ];

        $prev = get_user_meta($user_id, '_underneat_previous_orders', true);
        if (!is_array($prev)) {
            $prev = [];
        }
        array_unshift($prev, $order_data);
        update_user_meta($user_id, '_underneat_previous_orders', $prev);

        foreach ($removed_ids as $pid) {
            unset($cart[$pid]);
        }
        if (function_exists('underneat_set_cart')) {
            underneat_set_cart($cart);
        }

        wp_send_json_success([
            'order_id' => 0,
            'order_number' => $order_number,
            'removed_ids' => $removed_ids,
        ]);
    }

    try {
        $order = wc_create_order(['customer_id' => $user_id]);

        $subtotal = 0;
        $added_ids = [];
        foreach ($product_ids as $pid) {
            if (!isset($cart[$pid])) {
                continue;
            }
            $qty = absint($cart[$pid]);
            if ($qty < 1) {
                continue;
            }

            $product = wc_get_product($pid);
            $unit_price = (float) get_post_meta($pid, '_price', true);
            if ($product && $unit_price <= 0) {
                $unit_price = (float) $product->get_price();
            }
            if ($unit_price <= 0) {
                $unit_price = 0;
            }

            if ($product) {
                $order->add_product($product, $qty);
            } else {
                $item = new WC_Order_Item_Product();
                $item->set_product_id($pid);
                $item->set_name(get_the_title($pid));
                $item->set_quantity($qty);
                $item->set_subtotal($unit_price * $qty);
                $item->set_total($unit_price * $qty);
                $order->add_item($item);
            }

            $subtotal += $unit_price * $qty;
            $added_ids[] = $pid;
        }

        if (empty($added_ids)) {
            wp_send_json_error(['message' => 'Selected items are not available in cart.']);
        }

        $shipping_cost = ($subtotal >= 999) ? 0 : 100;

        $shipping_item = new WC_Order_Item_Shipping();
        $shipping_item->set_method_title('Shipping');
        $shipping_item->set_method_id('underneat_flat');
        $shipping_item->set_total((float) $shipping_cost);
        $order->add_item($shipping_item);

        $order->set_address($billing, 'billing');
        $order->set_address($shipping, 'shipping');

        $order->set_payment_method('cod');
        $order->set_payment_method_title('Cash on Delivery');
        $order->calculate_totals();
        $order->update_status('processing', 'COD order placed via Underneat cart flow.');

        foreach ($added_ids as $pid) {
            unset($cart[$pid]);
        }
        if (function_exists('underneat_set_cart')) {
            underneat_set_cart($cart);
        }

        wp_send_json_success([
            'order_id' => $order->get_id(),
            'order_number' => $order->get_order_number(),
            'removed_ids' => $added_ids,
        ]);
    } catch (Exception $e) {
        error_log('underneat_cod_place_order error: ' . $e->getMessage());
        wp_send_json_error(['message' => 'Unable to place order. Please try again.']);
    }
}
add_action('wp_ajax_underneat_cod_place_order', 'underneat_ajax_cod_place_order');

/**
 * Helper: Rank an array of post objects based on a query
 */
function underneat_rank_posts_array($posts, $query, $as_objects = false)
{
    if (empty($posts))
        return [];

    $query = strtolower(sanitize_text_field($query));
    $ranked = [];

    foreach ($posts as $post) {
        $id = is_object($post) ? $post->ID : ($post['id'] ?? 0);
        $title = is_object($post) ? $post->post_title : ($post['title'] ?? '');
        $title_lower = strtolower($title);
        $score = 0;

        if (!empty($query)) {
            if ($title_lower === $query) {
                $score = 100;
            } elseif (strpos($title_lower, $query) === 0) {
                $score = 90;
            } elseif (strpos($title_lower, $query) !== false) {
                $score = 80;
            } else {
                $query_words = explode(' ', $query);
                $title_words = explode(' ', $title_lower);
                $matches = 0;
                foreach ($query_words as $qw) {
                    if (strlen($qw) < 2)
                        continue;
                    foreach ($title_words as $tw) {
                        if (strpos($tw, $qw) !== false) {
                            $matches++;
                            break;
                        }
                    }
                }
                if (count($query_words) > 0) {
                    $score = ($matches / count($query_words)) * 70;
                }
            }
        }

        $price = get_post_meta($id, '_price', true);
        $regular_price = get_post_meta($id, '_regular_price', true);

        $item = [
            'id' => $id,
            'title' => $title,
            'url' => get_permalink($id),
            'image' => get_the_post_thumbnail_url($id, 'large') ?: 'https://placehold.co/600x800?text=Product',
            'thumb' => get_the_post_thumbnail_url($id, 'thumbnail') ?: 'https://placehold.co/50x50?text=Product',
            'price' => number_format((float) $price),
            'regular_price' => $regular_price ? number_format((float) $regular_price) : '',
            'on_sale' => ($regular_price && $regular_price > $price),
            'score' => $score
        ];

        if ($as_objects && is_object($post)) {
            $post->relevance_score = $score;
            $ranked[] = $post;
        } else {
            $ranked[] = $item;
        }
    }

    usort($ranked, function ($a, $b) use ($as_objects) {
        $scoreA = $as_objects ? ($a->relevance_score ?? 0) : ($a['score'] ?? 0);
        $scoreB = $as_objects ? ($b->relevance_score ?? 0) : ($b['score'] ?? 0);
        return $scoreB <=> $scoreA;
    });

    return $ranked;
}

/**
 * Helper: Get Ranked Search Results
 */
function underneat_get_ranked_search_results($query)
{
    // Fetch all products to rank
    $args = [
        'post_type' => 'product',
        'posts_per_page' => -1,
        'post_status' => 'publish',
    ];

    $all_products = new WP_Query($args);
    $results = underneat_rank_posts_array($all_products->posts, $query, false);
    wp_reset_postdata();

    return $results;
}

/**
 * AJAX Search Handler
 */
function underneat_ajax_search()
{
    $query = $_POST['query'] ?? '';
    $results = underneat_get_ranked_search_results($query);

    // Filter out only those with some relevance if query is not empty for autocomplete
    if (!empty($query)) {
        $results = array_filter($results, function ($item) {
            return $item['score'] > 0;
        });
    }

    // Return Top 10 for autocomplete
    wp_send_json_success(array_slice($results, 0, 10));
}
add_action('wp_ajax_underneat_search', 'underneat_ajax_search');
add_action('wp_ajax_nopriv_underneat_search', 'underneat_ajax_search');

/**
 * AJAX Contact Form Handler
 */
function underneat_handle_contact_form()
{
    // Verify required fields
    if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['message'])) {
        wp_send_json_error(['message' => 'Please fill in all required fields.']);
    }

    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $phone = sanitize_text_field($_POST['phone'] ?? '');
    $subject = sanitize_text_field($_POST['subject'] ?? 'New Contact Inquiry');
    $message = sanitize_textarea_field($_POST['message']);

    // Simulate slight delay for premium feel
    usleep(800000);

    wp_send_json_success([
        'message' => "Thank you, $name! Your message regarding '$subject' has been received. Our team will contact you at $email shortly.",
    ]);
}
add_action('wp_ajax_underneat_contact', 'underneat_handle_contact_form');
add_action('wp_ajax_nopriv_underneat_contact', 'underneat_handle_contact_form');

/**
 * AJAX Return Request Handler
 */
function underneat_handle_return_request()
{
    // Verify required fields
    if (empty($_POST['order_id']) || empty($_POST['product_name']) || empty($_POST['purchase_date']) || empty($_POST['reason'])) {
        wp_send_json_error(['message' => 'Please fill in all required fields.']);
    }

    $order_id = sanitize_text_field($_POST['order_id']);
    $product_name = sanitize_text_field($_POST['product_name']);
    $purchase_date = sanitize_text_field($_POST['purchase_date']);
    $phone = sanitize_text_field($_POST['phone_number']);
    $reason = sanitize_text_field($_POST['reason']);
    $description = sanitize_textarea_field($_POST['problem_description'] ?? '');

    // Simulate delay
    usleep(800000);

    wp_send_json_success([
        'message' => "Return request for order $order_id received successfully! We will contact you at $phone shortly.",
    ]);
}
add_action('wp_ajax_underneat_return_request', 'underneat_handle_return_request');
add_action('wp_ajax_nopriv_underneat_return_request', 'underneat_handle_return_request');

/**
 * AJAX Handler: Get Ranked Search Grid HTML
 */
function underneat_ajax_search_grid()
{
    $query = $_POST['query'] ?? '';
    $results = underneat_get_ranked_search_results($query);

    if (empty($results)) {
        echo '<div class="empty-state"><span class="icon">🔍</span><h2>No products found</h2><p>Try adjusting your search terms.</p></div>';
        wp_die();
    }

    foreach ($results as $item) {
        get_template_part('parts/product-card', null, ['id' => $item['id']]);
    }
    wp_die();
}
add_action('wp_ajax_underneat_search_grid', 'underneat_ajax_search_grid');
add_action('wp_ajax_nopriv_underneat_search_grid', 'underneat_ajax_search_grid');

/**
 * Breadcrumb Navigation Helper
 */
function underneat_breadcrumbs()
{
    if (is_front_page())
        return;

    echo '<nav class="breadcrumb-nav">';
    echo '<div class="container">';
    echo '<a href="' . home_url() . '">Home</a>';
    echo '<span class="separator">></span>';

    if (is_page()) {
        echo '<span class="current">' . get_the_title() . '</span>';
    }
    echo '</div>';
    echo '</nav>';
}

/**
 * Programmatically create required pages
 */
function underneat_create_pages()
{
    $pages = [
        'kushas-top-picks' => [
            'title' => "Underwoman's Top Picks",
            'template' => 'page-collection.php'
        ],
        'valentine-collection' => [
            'title' => 'Valentine Collection',
            'template' => 'page-collection.php'
        ],
        'new-arrivals' => [
            'title' => 'New Arrivals',
            'template' => 'page-collection.php'
        ],
        'all-products' => [
            'title' => 'All Shapewear',
            'template' => 'page-collection.php'
        ],
        'blogs' => [
            'title' => 'Blogs',
            'template' => 'page-blogs.php'
        ],
        'contact' => [
            'title' => 'Contact Us',
            'template' => 'page-contact.php'
        ],
        'my-account' => [
            'title' => 'My Account',
            'template' => 'page-account.php'
        ],
        'wishlist' => [
            'title' => 'My Wishlist',
        ],
        'cart' => [
            'title' => 'Shopping Cart',
            'template' => 'page-cart.php'
        ],
        'terms' => [
            'title' => 'Terms and Conditions',
            'content' => '<h2>1. Acceptance of Terms</h2><p>By accessing and using this website, you accept and agree to be bound by the terms and provision of this agreement.</p><h2>2. Use License</h2><p>Permission is granted to temporarily download one copy of the materials on UnderNeat\'s website for personal, non-commercial transitory viewing only.</p>'
        ],
        'privacy-policy' => [
            'title' => 'Privacy Policy',
            'content' => '<p>The domain <a href="http://www.underneat.in">http://www.underneat.in</a>, including any associated web pages (the “Website”), is owned and operated by Underneat Clothing Private Limited (hereinafter referred to as “Underneat,” “we,” “us,” or “our”). Our registered office is located at 17,18, Udyog Vihar Phase 1, Sector 20, Gurugram, Haryana 122016.</p><p>Underneat is committed to addressing privacy concerns on the Internet and considers it essential to inform visitors (“you” or “your”) about how we collect, use, and safeguard their information when they interact with the Website. Please review this Privacy Policy, including any amendments or updated versions (the “Privacy Policy”). If you have any questions or concerns regarding this Privacy Policy, feel free to contact us at customercare@underneat.in .</p><h2>Applicability:</h2><p>This Privacy Policy applies exclusively to this Website and takes effect immediately. By visiting or using the Website, you agree to be bound by its terms.</p><p>It governs your use of the Website, including registration, transactions, accessing blogs, or any interaction with Underneat. This Privacy Policy does not extend to entities or individuals not managed, owned, or employed by Underneat.</p><h2>Collection of Information:</h2><p>You can browse our Website without revealing personally identifiable information. However, our servers may collect non-personal data such as IP address, browser type, visit duration, and pages viewed.</p><p>We may request personal information like name, address, contact details, email, payment details, etc., in specific scenarios, including:</p><ul><li>Providing feedback or inquiries about our products.</li><li>Seeking consultations or subscribing to updates and newsletters.</li><li>Placing orders, creating or updating an account, or requesting refunds.</li><li>Participating in surveys or engaging with our services.</li></ul><p>This information helps us enhance your experience and process your requests effectively.</p><h2>Consent and Use of Information:</h2><p>Providing your personal or non-personal information on the Website is entirely voluntary and done with your full consent. By accessing the Website or sharing your information, you authorize Underneat to collect, store, analyze, and share your data, including sensitive personal information, with third parties (e.g., consultants or advisors) for lawful purposes or to comply with applicable laws.</p><p>Underneat is not obligated to verify the authenticity of the information provided and will not be responsible for its accuracy. You may withdraw your consent at any time by emailing us. However, continued access to certain services may require your consent to use the information.</p><h2>Use of Information:</h2><p>We collect data such as visit frequency, pages viewed, and purchase preferences to enhance your shopping experience, improve Website functionality, optimize logistics, and provide personalized services. Personal information may be shared with trusted third parties, such as courier services for deliveries, suppliers, or software providers, solely for fulfilling your requests or improving our services. We may also disclose information to comply with legal requirements or protect our rights and interests.</p><h2>Cookies:</h2><p>Cookies help us personalize your experience by storing your preferences and enhancing your interaction with the Website. They are secure and do not store personal data. You may disable cookies via your browser settings, but this may limit Website functionality. We may also use analytics tools, like Google Analytics, for similar purposes.</p><h2>Security:</h2><p>We implement robust measures to safeguard your data, but 100% security cannot be guaranteed. Use shared networks cautiously, log out after each session, and avoid sharing your credentials. Payment-related data is encrypted via secure gateways, to which we have no access.</p><h2>Third-Party Links:</h2><p>Our Website may link to third-party sites. We are not responsible for their content or privacy practices. Use discretion while accessing these links.</p><h2>Children’s Privacy:</h2><p>The Website is intended for users aged 18 and above. Parents can use online parental controls to prevent unauthorized access by minors.</p><h2>Applicable Law & Jurisdiction:</h2><p>This Privacy Policy is governed by Indian laws, and disputes fall under the jurisdiction of courts in Gurgaon.</p><h2>Grievances:</h2><p>For questions or concerns, contact us at customercare@underneat.in .</p><h2>Miscellaneous:</h2><p>In case of conflicts, the decision of Underneat is final. By accessing the Website, you agree to the Terms and Conditions and this Privacy Policy.</p>'
        ],
        'about' => [
            'title' => 'About Us',
            'template' => 'page-about.php'
        ],
    ];

    $created = false;
    foreach ($pages as $slug => $data) {
        $page_check = get_page_by_path($slug);

        if (!isset($page_check->ID)) {
            $page_id = wp_insert_post([
                'post_type' => 'page',
                'post_title' => $data['title'],
                'post_content' => isset($data['content']) ? $data['content'] : '',
                'post_name' => $slug,
                'post_status' => 'publish',
            ]);
            $created = true;
        } else {
            $page_id = $page_check->ID;
            // Force title, content or status update if it doesn't match
            if ($page_check->post_title !== $data['title'] || $page_check->post_status !== 'publish' || (isset($data['content']) && $page_check->post_content !== $data['content'])) {
                wp_update_post([
                    'ID' => $page_id,
                    'post_title' => $data['title'],
                    'post_status' => 'publish',
                    'post_content' => isset($data['content']) ? $data['content'] : $page_check->post_content,
                ]);
            }
        }

        if ($page_id && !empty($data['template'])) {
            update_post_meta($page_id, '_wp_page_template', $data['template']);
        }
    }

    if ($created) {
        flush_rewrite_rules();
    }
}
/**
 * Fail-safe: FORCE blog template using an early redirect hook
 * Now supports single blog post detail slugs.
 */
function underneat_force_account_template()
{
    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';

    if (strpos($uri, '/my-account/') !== false || $uri === '/my-account') {
        if (!is_user_logged_in()) {
            wp_redirect(wp_login_url());
            exit;
        }

        $path = trim(parse_url($uri, PHP_URL_PATH), '/');
        $parts = explode('/', $path);

        if (count($parts) > 1 && $parts[0] === 'my-account') {
            set_query_var('underneat_account_section', $parts[1]);
        } else {
            set_query_var('underneat_account_section', 'profile');
        }

        include get_template_directory() . '/page-account.php';
        exit;
    }
}
add_action('template_redirect', 'underneat_force_account_template', 5);

function underneat_force_blog_template()
{
    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';

    // Check for /blogs/ or variants
    if (is_page(['blog', 'blogs', 'our-story']) || strpos($uri, '/blogs') !== false) {
        if (!is_admin()) {
            // Check if there is a sub-slug (e.g. /blogs/valentines-styling-guide)
            $path = trim(parse_url($uri, PHP_URL_PATH), '/');
            $parts = explode('/', $path);

            // If the URL has more than 1 part (e.g. 'blogs/something')
            if (count($parts) > 1 && $parts[0] === 'blogs') {
                set_query_var('underneat_blog_slug', $parts[1]);
            }

            include get_template_directory() . '/page-blogs.php';
            exit;
        }
    }
}
add_action('template_redirect', 'underneat_force_blog_template', 5);

/**
 * Force Cart Page Template
 */
function underneat_force_cart_template()
{
    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';

    if (is_page('cart') || $uri === '/cart' || $uri === '/cart/') {
        if (!is_admin()) {
            include get_template_directory() . '/page-cart.php';
            exit;
        }
    }
}
add_action('template_redirect', 'underneat_force_cart_template', 5);

/**
 * Force Legal Pages Template (Terms & Privacy)
 */
function underneat_force_legal_template()
{
    if (is_admin())
        return;

    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';

    if (strpos($uri, '/terms') !== false || strpos($uri, '/privacy-policy') !== false) {
        global $post;
        include get_template_directory() . '/page.php';
        exit;
    }
}
add_action('template_redirect', 'underneat_force_legal_template', 5);

/**
 * Force About Page Template
 */
function underneat_force_about_template()
{
    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';

    if (is_page('about') || $uri === '/about' || $uri === '/about/') {
        if (!is_admin()) {
            include get_template_directory() . '/page-about.php';
            exit;
        }
    }
}
add_action('template_redirect', 'underneat_force_about_template', 5);

add_action('init', 'underneat_create_pages');

/**
 * Create Support Pages if they don't exist
 */
function underneat_create_support_pages()
{
    $support_pages = [
        'size-guide' => [
            'title' => 'Size Guide',
            'template' => 'page-size-guide.php'
        ],
        'shipping-returns' => [
            'title' => 'Shipping & Returns',
            'template' => 'page-shipping-returns.php'
        ],
    ];

    foreach ($support_pages as $slug => $data) {
        $page_check = get_page_by_path($slug);
        if (!isset($page_check->ID)) {
            $page_id = wp_insert_post([
                'post_type' => 'page',
                'post_title' => $data['title'],
                'post_content' => '',
                'post_name' => $slug,
                'post_status' => 'publish',
            ]);
            if ($page_id && !empty($data['template'])) {
                update_post_meta($page_id, '_wp_page_template', $data['template']);
            }
        }
    }
}
add_action('init', 'underneat_create_support_pages', 20);


/**
 * Custom Logo Support with styling requirements
 */
function underneat_custom_logo_setup()
{
    add_theme_support('custom-logo', [
        'height' => 100,
        'width' => 400,
        'flex-height' => true,
        'flex-width' => true,
    ]);
}
add_action('after_setup_theme', 'underneat_custom_logo_setup');

/**
 * AJAX Handler: Update User Profile
 */
function underneat_ajax_update_profile()
{
    check_ajax_referer('underneat_update_profile', 'profile_nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error('You must be logged in.');
    }

    $user_id = get_current_user_id();
    $first_name = sanitize_text_field($_POST['first_name']);
    $last_name = sanitize_text_field($_POST['last_name']);
    $user_email = sanitize_email($_POST['user_email']);
    $location = sanitize_text_field($_POST['location']);
    $contact_no = sanitize_text_field($_POST['contact_no']);

    $updated = wp_update_user([
        'ID' => $user_id,
        'first_name' => $first_name,
        'last_name' => $last_name,
        'user_email' => $user_email
    ]);

    if (is_wp_error($updated)) {
        wp_send_json_error($updated->get_error_message());
    }

    update_user_meta($user_id, 'user_location', $location);
    update_user_meta($user_id, 'user_contact_no', $contact_no);

    wp_send_json_success();
}
add_action('wp_ajax_underneat_update_profile', 'underneat_ajax_update_profile');

function underneat_ajax_update_shipping()
{
    check_ajax_referer('underneat_update_shipping', 'shipping_nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error('You must be logged in.');
    }

    $user_id = get_current_user_id();

    $shipping_first_name = sanitize_text_field($_POST['shipping_first_name'] ?? '');
    $shipping_last_name = sanitize_text_field($_POST['shipping_last_name'] ?? '');
    $shipping_phone = sanitize_text_field($_POST['shipping_phone'] ?? '');
    $shipping_pan_no = sanitize_text_field($_POST['shipping_pan_no'] ?? '');
    $shipping_address_1 = sanitize_text_field($_POST['shipping_address_1'] ?? '');
    $shipping_address_2 = sanitize_text_field($_POST['shipping_address_2'] ?? '');
    $shipping_city = sanitize_text_field($_POST['shipping_city'] ?? '');
    $shipping_state = sanitize_text_field($_POST['shipping_state'] ?? '');
    $shipping_postcode = sanitize_text_field($_POST['shipping_postcode'] ?? '');
    $shipping_country = sanitize_text_field($_POST['shipping_country'] ?? '');

    update_user_meta($user_id, 'shipping_first_name', $shipping_first_name);
    update_user_meta($user_id, 'shipping_last_name', $shipping_last_name);
    update_user_meta($user_id, 'shipping_phone', $shipping_phone);
    update_user_meta($user_id, 'shipping_pan_no', $shipping_pan_no);
    update_user_meta($user_id, 'shipping_address_1', $shipping_address_1);
    update_user_meta($user_id, 'shipping_address_2', $shipping_address_2);
    update_user_meta($user_id, 'shipping_city', $shipping_city);
    update_user_meta($user_id, 'shipping_state', $shipping_state);
    update_user_meta($user_id, 'shipping_postcode', $shipping_postcode);
    update_user_meta($user_id, 'shipping_country', $shipping_country);

    wp_send_json_success();
}
add_action('wp_ajax_underneat_update_shipping', 'underneat_ajax_update_shipping');

function underneat_ajax_set_checkout_shipping_address()
{
    check_ajax_referer('underneat_set_checkout_shipping', 'nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'You must be logged in.']);
    }

    $user_id = get_current_user_id();
    $mode = sanitize_text_field($_POST['mode'] ?? 'default');

    if ($mode !== 'default' && $mode !== 'custom') {
        wp_send_json_error(['message' => 'Invalid mode.']);
    }

    if ($mode === 'default') {
        update_user_meta($user_id, '_underneat_checkout_shipping_mode', 'default');
        delete_user_meta($user_id, '_underneat_checkout_shipping_custom');
        wp_send_json_success();
    }

    $custom = [
        'shipping_first_name' => sanitize_text_field($_POST['shipping_first_name'] ?? ''),
        'shipping_last_name' => sanitize_text_field($_POST['shipping_last_name'] ?? ''),
        'shipping_phone' => sanitize_text_field($_POST['shipping_phone'] ?? ''),
        'shipping_pan_no' => sanitize_text_field($_POST['shipping_pan_no'] ?? ''),
        'shipping_address_1' => sanitize_text_field($_POST['shipping_address_1'] ?? ''),
        'shipping_address_2' => sanitize_text_field($_POST['shipping_address_2'] ?? ''),
        'shipping_city' => sanitize_text_field($_POST['shipping_city'] ?? ''),
        'shipping_state' => sanitize_text_field($_POST['shipping_state'] ?? ''),
        'shipping_postcode' => sanitize_text_field($_POST['shipping_postcode'] ?? ''),
        'shipping_country' => sanitize_text_field($_POST['shipping_country'] ?? ''),
    ];

    update_user_meta($user_id, '_underneat_checkout_shipping_mode', 'custom');
    update_user_meta($user_id, '_underneat_checkout_shipping_custom', $custom);
    wp_send_json_success();
}
add_action('wp_ajax_underneat_set_checkout_shipping', 'underneat_ajax_set_checkout_shipping_address');

/**
 * AJAX Handler: Toggle Wishlist
 */
function underneat_ajax_toggle_wishlist()
{
    $product_id = intval($_POST['product_id']);
    if (!$product_id) {
        wp_send_json_error(['message' => 'Invalid product.']);
    }

    if (!is_user_logged_in()) {
        wp_send_json_error([
            'message' => 'Please login to add items to wishlist',
            'code' => 'auth_required'
        ]);
    }

    $user_id = get_current_user_id();
    $wishlist = get_user_meta($user_id, '_user_wishlist', true);
    if (!is_array($wishlist)) {
        $wishlist = [];
    }

    $key = array_search($product_id, $wishlist);
    $added = false;

    if ($key !== false) {
        unset($wishlist[$key]);
    } else {
        $wishlist[] = $product_id;
        $added = true;
    }

    update_user_meta($user_id, '_user_wishlist', array_values($wishlist));

    wp_send_json_success([
        'added' => $added,
        'count' => count($wishlist),
        'message' => $added ? 'Added to Wishlist!' : 'Removed from Wishlist'
    ]);
}
add_action('wp_ajax_underneat_toggle_wishlist', 'underneat_ajax_toggle_wishlist');
add_action('wp_ajax_nopriv_underneat_toggle_wishlist', 'underneat_ajax_toggle_wishlist');

/**
 * AJAX Handler: Get Wishlist Count
 */
function underneat_ajax_get_wishlist_count()
{
    wp_send_json_success([
        'count' => underneat_get_wishlist_count()
    ]);
}
add_action('wp_ajax_underneat_get_wishlist_count', 'underneat_ajax_get_wishlist_count');
add_action('wp_ajax_nopriv_underneat_get_wishlist_count', 'underneat_ajax_get_wishlist_count');

/**
 * AJAX Handler: Get Full Wishlist Details
 */
function underneat_ajax_get_wishlist_details()
{
    if (!is_user_logged_in()) {
        wp_send_json_success([]);
        return;
    }

    $product_ids = isset($_POST['product_ids']) ? array_filter(array_map('intval', (array) $_POST['product_ids'])) : [];

    // If no IDs provided (or only 0s), fetch from user meta
    if (empty($product_ids)) {
        $product_ids = get_user_meta(get_current_user_id(), '_user_wishlist', true);
    }

    if (!is_array($product_ids) || empty($product_ids)) {
        wp_send_json_success([]);
    }

    $results = [];
    foreach ($product_ids as $p_id) {
        $post = get_post($p_id);
        if (!$post || $post->post_type !== 'product')
            continue;

        $price = get_post_meta($p_id, '_price', true);
        $stock_status = get_post_meta($p_id, '_stock_status', true); // WooCommerce standard or custom
        // Fallback for custom seeder if not using WC meta
        if (empty($stock_status)) {
            $stock_status = 'instock'; // Assume available in custom mockup
        }

        $results[] = [
            'id' => $p_id,
            'title' => get_the_title($p_id),
            'price' => number_format($price),
            'image' => get_the_post_thumbnail_url($p_id, 'thumbnail') ?: 'https://placehold.co/60x60?text=Product',
            'url' => get_permalink($p_id),
            'stock_status' => $stock_status === 'instock' ? 'In Stock' : 'Out of Stock',
            'stock_class' => $stock_status === 'instock' ? 'text-success' : 'text-danger',
            'variant' => 'Standard Size' // Mocked variant for now
        ];
    }

    wp_send_json_success($results);
}
add_action('wp_ajax_underneat_get_wishlist_details', 'underneat_ajax_get_wishlist_details');
add_action('wp_ajax_nopriv_underneat_get_wishlist_details', 'underneat_ajax_get_wishlist_details');

/**
 * AJAX Handler: Sync Guest Wishlist to User Meta
 */
function underneat_ajax_sync_wishlist()
{
    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'Auth required']);
    }

    $product_ids = isset($_POST['product_ids']) ? array_map('intval', (array) $_POST['product_ids']) : [];
    if (empty($product_ids)) {
        wp_send_json_success(['message' => 'Nothing to sync']);
    }

    $user_id = get_current_user_id();
    $wishlist = get_user_meta($user_id, '_user_wishlist', true);
    if (!is_array($wishlist)) {
        $wishlist = [];
    }

    // Merge and unique
    foreach ($product_ids as $p_id) {
        if (!in_array($p_id, $wishlist)) {
            $wishlist[] = $p_id;
        }
    }

    update_user_meta($user_id, '_user_wishlist', array_values($wishlist));

    wp_send_json_success([
        'count' => count($wishlist),
        'message' => 'Wishlist synced successfully'
    ]);
}
add_action('wp_ajax_underneat_sync_wishlist', 'underneat_ajax_sync_wishlist');

/**
 * Helper: Get Wishlist Count
 */
function underneat_get_wishlist_count()
{
    if (!is_user_logged_in()) {
        return 0;
    }
    $wishlist = get_user_meta(get_current_user_id(), '_user_wishlist', true);
    return is_array($wishlist) ? count($wishlist) : 0;
}

/**
 * Helper: Is Product in Wishlist
 */
function underneat_is_in_wishlist($product_id)
{
    if (!is_user_logged_in()) {
        return false;
    }
    $wishlist = get_user_meta(get_current_user_id(), '_user_wishlist', true);
    return is_array($wishlist) && in_array($product_id, $wishlist);
}

function underneat_get_previous_orders_dropdown_html($limit = 3)
{
    if (!is_user_logged_in()) {
        return '';
    }

    $orders = [];
    $woocommerce_available = function_exists('wc_get_orders') && function_exists('wc_format_datetime');

    if ($woocommerce_available) {
        $orders = wc_get_orders([
            'customer_id' => get_current_user_id(),
            'status' => ['processing', 'completed'],
            'orderby' => 'date',
            'order' => 'DESC',
            'limit' => absint($limit),
            'return' => 'objects',
        ]);
    }

    ob_start();
    ?>
    <div class="underclub-previous-orders">
        <div class="underclub-previous-orders-title">Previous Buy Orders</div>
        <?php if (!$woocommerce_available) : ?>
            <div class="underclub-previous-orders-empty">Orders not available (WooCommerce is not active).</div>
        <?php elseif (empty($orders)) : ?>
            <div class="underclub-previous-orders-empty">No confirmed orders yet.</div>
        <?php else : ?>
            <div class="underclub-previous-orders-list">
                <?php foreach ($orders as $order) : ?>
                    <div class="underclub-order">
                        <div class="underclub-order-meta">
                            <span class="underclub-order-number"><?php echo esc_html('#' . $order->get_order_number()); ?></span>
                            <span class="underclub-order-date"><?php echo esc_html(wc_format_datetime($order->get_date_created())); ?></span>
                        </div>
                        <div class="underclub-order-items">
                            <?php foreach ($order->get_items() as $item) :
                                $product = $item->get_product();
                                $product_id = $product ? $product->get_id() : 0;
                                $product_name = $item->get_name();
                                $qty = $item->get_quantity();
                                $url = $product_id ? get_permalink($product_id) : '';
                                ?>
                                <div class="underclub-order-item">
                                    <?php if (!empty($url)) : ?>
                                        <a class="underclub-order-item-link" href="<?php echo esc_url($url); ?>">
                                            <?php echo esc_html($product_name); ?>
                                        </a>
                                    <?php else : ?>
                                        <span class="underclub-order-item-name"><?php echo esc_html($product_name); ?></span>
                                    <?php endif; ?>
                                    <span class="underclub-order-item-qty"><?php echo esc_html('x' . $qty); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php

    return trim(ob_get_clean());
}

/**
 * CUSTOM CART SYSTEM (No WooCommerce)
 */

function underneat_get_cart()
{
    if (!is_user_logged_in()) {
        return [];
    }

    $user_id = get_current_user_id();
    $saved_cart = get_user_meta($user_id, '_user_cart', true);
    $cart = is_array($saved_cart) ? $saved_cart : [];

    if (session_id() && isset($_SESSION['underneat_cart']) && is_array($_SESSION['underneat_cart'])) {
        return $_SESSION['underneat_cart'];
    }

    return $cart;
}

function underneat_set_cart($cart)
{
    if (!is_user_logged_in()) {
        return;
    }

    if (!is_array($cart)) {
        $cart = [];
    }

    foreach ($cart as $k => $v) {
        $pid = absint($k);
        $qty = absint($v);
        if ($pid <= 0 || $qty <= 0) {
            unset($cart[$k]);
            continue;
        }
        if ($pid !== $k) {
            unset($cart[$k]);
            $cart[$pid] = $qty;
        }
    }

    update_user_meta(get_current_user_id(), '_user_cart', $cart);

    if (session_id()) {
        $_SESSION['underneat_cart'] = $cart;
    }
}

// 1. Initialize Session & Sync Cart
function underneat_init_session()
{
    if (!session_id()) {
        session_start();
    }

    // Only allow cart for logged-in users
    if (is_user_logged_in()) {
        $user_id = get_current_user_id();
        $saved_cart = get_user_meta($user_id, '_user_cart', true);
        $_SESSION['underneat_cart'] = is_array($saved_cart) ? $saved_cart : [];
    } else {
        // Clear session cart if guest
        $_SESSION['underneat_cart'] = [];
    }
}
add_action('init', 'underneat_init_session');

/**
 * Handle Login: Restore Cart from User Meta
 */
function underneat_after_login($user_login, $user)
{
    $saved_cart = get_user_meta($user->ID, '_user_cart', true);
    $_SESSION['underneat_cart'] = is_array($saved_cart) ? $saved_cart : [];
}
add_action('wp_login', 'underneat_after_login', 10, 2);

/**
 * Handle Logout: Clear Session Cart
 */
function underneat_after_logout()
{
    if (isset($_SESSION['underneat_cart'])) {
        $_SESSION['underneat_cart'] = [];
    }
}
add_action('wp_logout', 'underneat_after_logout');

/**
 * Helper: Sync Current Cart to User Meta
 */
function underneat_sync_cart_to_meta()
{
    if (is_user_logged_in()) {
        $user_id = get_current_user_id();
        $cart = isset($_SESSION['underneat_cart']) ? $_SESSION['underneat_cart'] : [];
        update_user_meta($user_id, '_user_cart', $cart);
    }
}

// 2. Add to Cart AJAX
function underneat_ajax_add_to_cart()
{
    if (!is_user_logged_in()) {
        wp_send_json_error([
            'message' => 'Please login first to initiate process.',
            'code' => 'auth_required'
        ]);
    }

    $product_id = intval($_POST['product_id']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    if (!$product_id)
        wp_send_json_error('Invalid Product');

    $cart = underneat_get_cart();
    if (isset($cart[$product_id])) {
        $cart[$product_id] += $quantity;
    } else {
        $cart[$product_id] = $quantity;
    }

    underneat_set_cart($cart);
    $cart_count = array_sum($cart);

    wp_send_json_success([
        'message' => 'Added to cart',
        'cart_count' => $cart_count
    ]);
}
add_action('wp_ajax_underneat_add_to_cart', 'underneat_ajax_add_to_cart');
add_action('wp_ajax_nopriv_underneat_add_to_cart', 'underneat_ajax_add_to_cart');

// 3. Get Cart Details
function underneat_ajax_get_cart_details()
{
    $cart = underneat_get_cart();
    $items = [];
    $subtotal = 0;

    foreach ($cart as $p_id => $qty) {
        $price = (float) get_post_meta($p_id, '_price', true);
        $title = get_the_title($p_id);
        $image = get_the_post_thumbnail_url($p_id, 'thumbnail') ?: 'https://placehold.co/100x100?text=Product';
        $line_total = $price * $qty;
        $subtotal += $line_total;

        $items[] = [
            'id' => $p_id,
            'title' => $title,
            'price' => $price,
            'qty' => $qty,
            'image' => $image,
            'line_total' => $line_total,
            'formatted_price' => number_format($price),
            'formatted_line_total' => number_format($line_total),
            'url' => get_permalink($p_id)
        ];
    }

    wp_send_json_success([
        'items' => $items,
        'subtotal' => $subtotal,
        'formatted_subtotal' => number_format($subtotal),
        'count' => array_sum($cart)
    ]);
}
add_action('wp_ajax_underneat_get_cart_details', 'underneat_ajax_get_cart_details');
add_action('wp_ajax_nopriv_underneat_get_cart_details', 'underneat_ajax_get_cart_details');

// 4. Update Cart Qty
function underneat_ajax_update_cart()
{
    if (!is_user_logged_in())
        wp_send_json_error('Not logged in');

    $product_id = intval($_POST['product_id']);
    $qty = intval($_POST['quantity']);

    $cart = underneat_get_cart();

    if ($qty <= 0) {
        unset($cart[$product_id]);
    } else {
        $cart[$product_id] = $qty;
    }

    underneat_set_cart($cart);
    underneat_ajax_get_cart_details(); // Return updated cart
}
add_action('wp_ajax_underneat_update_cart', 'underneat_ajax_update_cart');
add_action('wp_ajax_nopriv_underneat_update_cart', 'underneat_ajax_update_cart');

// 5. Remove from Cart
function underneat_ajax_remove_from_cart()
{
    if (!is_user_logged_in())
        wp_send_json_error('Not logged in');

    $product_id = intval($_POST['product_id']);
    $cart = underneat_get_cart();
    unset($cart[$product_id]);
    underneat_set_cart($cart);
    underneat_ajax_get_cart_details();
}
add_action('wp_ajax_underneat_remove_from_cart', 'underneat_ajax_remove_from_cart');
add_action('wp_ajax_nopriv_underneat_remove_from_cart', 'underneat_ajax_remove_from_cart');

// 6. Clear Entire Cart
function underneat_ajax_clear_cart()
{
    if (!is_user_logged_in())
        wp_send_json_error('Not logged in');

    underneat_set_cart([]);
    wp_send_json_success(['message' => 'Cart cleared', 'cart_count' => 0]);
}
add_action('wp_ajax_underneat_clear_cart', 'underneat_ajax_clear_cart');
add_action('wp_ajax_nopriv_underneat_clear_cart', 'underneat_ajax_clear_cart');
