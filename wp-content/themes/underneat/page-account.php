<?php
/**
 * Template Name: My Account
 */

get_header();

$section = get_query_var('underneat_account_section', 'profile');
$current_user = wp_get_current_user();
?>

<div class="account-page-wrapper py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <!-- Content Area (Full Width Centered) -->
            <div class="col-lg-8 col-md-10">
                <div class="account-content shadow-sm p-4 p-lg-5 rounded-4 bg-white border-0">

                    <?php if ($section === 'profile'):
                        $location = get_user_meta($current_user->ID, 'user_location', true) ?: 'Not set';
                        $contact_no = get_user_meta($current_user->ID, 'user_contact_no', true) ?: 'Not set';
                        $ship_first_name = get_user_meta($current_user->ID, 'shipping_first_name', true) ?: '';
                        $ship_last_name = get_user_meta($current_user->ID, 'shipping_last_name', true) ?: '';
                        $ship_address_1 = get_user_meta($current_user->ID, 'shipping_address_1', true) ?: '';
                        $ship_address_2 = get_user_meta($current_user->ID, 'shipping_address_2', true) ?: '';
                        $ship_city = get_user_meta($current_user->ID, 'shipping_city', true) ?: '';
                        $ship_state = get_user_meta($current_user->ID, 'shipping_state', true) ?: '';
                        $ship_postcode = get_user_meta($current_user->ID, 'shipping_postcode', true) ?: '';
                        $ship_country = get_user_meta($current_user->ID, 'shipping_country', true) ?: '';
                        $ship_phone = get_user_meta($current_user->ID, 'shipping_phone', true) ?: '';
                        $pan_no = get_user_meta($current_user->ID, 'shipping_pan_no', true) ?: '';
                        ?>
                        <!-- Header Area -->
                        <div class="profile-header mb-4">
                            <h1 class="profile-title mb-0">My Profile</h1>
                            <div id="profile-msg" class="mt-3"></div>
                        </div>

                        <div class="profile-two-col" style="display:flex;gap:24px;align-items:flex-start;">
                            <?php
                            $full_name = trim($current_user->first_name . ' ' . $current_user->last_name) ?: $current_user->display_name;
                            $ship_name = trim($ship_first_name . ' ' . $ship_last_name);
                            $ship_name_display = $ship_name !== '' ? $ship_name : 'Not set';
                            $ship_phone_display = $ship_phone !== '' ? $ship_phone : 'Not set';
                            $ship_pan_display = $pan_no !== '' ? $pan_no : 'Not set';
                            $ship_line_1_display = $ship_address_1 !== '' ? $ship_address_1 : 'Not set';
                            $ship_line_2_display = $ship_address_2 !== '' ? $ship_address_2 : 'Not set';
                            $ship_city_display = $ship_city !== '' ? $ship_city : 'Not set';
                            $ship_state_display = $ship_state !== '' ? $ship_state : 'Not set';
                            $ship_postcode_display = $ship_postcode !== '' ? $ship_postcode : 'Not set';
                            $ship_country_display = $ship_country !== '' ? $ship_country : 'Not set';
                            ?>

                            <div class="profile-box" style="flex:1;border:1px solid #eee;border-radius:12px;padding:24px;">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h3 class="h5 fw-bold mb-0">User Details</h3>
                                </div>

                                <div id="user-view-mode">
                                    <div class="info-row py-3 border-bottom d-flex align-items-baseline">
                                        <div class="info-label text-muted small text-uppercase fw-bold">Full Name</div>
                                        <div class="info-value mb-0"><?php echo esc_html($full_name); ?></div>
                                    </div>
                                    <div class="info-row py-3 border-bottom d-flex align-items-baseline">
                                        <div class="info-label text-muted small text-uppercase fw-bold">Contact Number</div>
                                        <div class="info-value mb-0"><?php echo esc_html($contact_no); ?></div>
                                    </div>
                                    <div class="info-row py-3 border-bottom d-flex align-items-baseline">
                                        <div class="info-label text-muted small text-uppercase fw-bold">Location</div>
                                        <div class="info-value mb-0"><?php echo esc_html($location); ?></div>
                                    </div>
                                    <div class="info-row py-3 d-flex align-items-baseline">
                                        <div class="info-label text-muted small text-uppercase fw-bold">Email</div>
                                        <div class="info-value mb-0"><?php echo esc_html($current_user->user_email); ?></div>
                                    </div>
                                </div>

                                <div id="user-edit-mode" style="display:none;">
                                    <form class="profile-form" id="update-user-form">
                                        <div class="row g-0">
                                            <div class="col-12 mb-3">
                                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                                <input type="text" name="first_name" class="form-control" value="<?php echo esc_attr($current_user->first_name); ?>" required>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                                <input type="text" name="last_name" class="form-control" value="<?php echo esc_attr($current_user->last_name); ?>" required>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Contact Number</label>
                                                <input type="text" name="contact_no" class="form-control" value="<?php echo esc_attr($contact_no === 'Not set' ? '' : $contact_no); ?>">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                                <input type="email" name="user_email" class="form-control" value="<?php echo esc_attr($current_user->user_email); ?>" required>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Location/Address</label>
                                                <input type="text" name="location" class="form-control" value="<?php echo esc_attr($location === 'Not set' ? '' : $location); ?>">
                                            </div>
                                            <div class="col-12 d-flex gap-3 align-items-center btn-section">
                                                <button type="submit" id="save-user-btn" class="btn btn-save-changes" disabled>
                                                    <span class="btn-text">Save</span>
                                                    <span class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" id="cancel-user-edit" class="btn btn-cancel-changes">Cancel</button>
                                            </div>
                                        </div>
                                        <?php wp_nonce_field('underneat_update_profile', 'profile_nonce'); ?>
                                    </form>
                                </div>

                                <div class="mt-3" id="user-edit-btn-row">
                                    <button type="button" id="toggle-user-edit" class="btn btn-save-changes" style="padding:10px 18px;">Edit</button>
                                </div>
                            </div>

                            <div class="profile-box" style="flex:1;border:1px solid #eee;border-radius:12px;padding:24px;">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h3 class="h5 fw-bold mb-0">Shipping Address</h3>
                                </div>

                                <div id="shipping-view-mode">
                                    <div class="info-row py-3 border-bottom d-flex align-items-baseline">
                                        <div class="info-label text-muted small text-uppercase fw-bold">Name</div>
                                        <div class="info-value mb-0"><?php echo esc_html($ship_name_display); ?></div>
                                    </div>
                                    <div class="info-row py-3 border-bottom d-flex align-items-baseline">
                                        <div class="info-label text-muted small text-uppercase fw-bold">Phone</div>
                                        <div class="info-value mb-0"><?php echo esc_html($ship_phone_display); ?></div>
                                    </div>
                                    <div class="info-row py-3 border-bottom d-flex align-items-baseline">
                                        <div class="info-label text-muted small text-uppercase fw-bold">PAN No</div>
                                        <div class="info-value mb-0"><?php echo esc_html($ship_pan_display); ?></div>
                                    </div>
                                    <div class="info-row py-3 border-bottom d-flex align-items-baseline">
                                        <div class="info-label text-muted small text-uppercase fw-bold">Address 1</div>
                                        <div class="info-value mb-0"><?php echo esc_html($ship_line_1_display); ?></div>
                                    </div>
                                    <div class="info-row py-3 border-bottom d-flex align-items-baseline">
                                        <div class="info-label text-muted small text-uppercase fw-bold">Address 2</div>
                                        <div class="info-value mb-0"><?php echo esc_html($ship_line_2_display); ?></div>
                                    </div>
                                    <div class="info-row py-3 border-bottom d-flex align-items-baseline">
                                        <div class="info-label text-muted small text-uppercase fw-bold">City</div>
                                        <div class="info-value mb-0"><?php echo esc_html($ship_city_display); ?></div>
                                    </div>
                                    <div class="info-row py-3 border-bottom d-flex align-items-baseline">
                                        <div class="info-label text-muted small text-uppercase fw-bold">State</div>
                                        <div class="info-value mb-0"><?php echo esc_html($ship_state_display); ?></div>
                                    </div>
                                    <div class="info-row py-3 border-bottom d-flex align-items-baseline">
                                        <div class="info-label text-muted small text-uppercase fw-bold">Postal Code</div>
                                        <div class="info-value mb-0"><?php echo esc_html($ship_postcode_display); ?></div>
                                    </div>
                                    <div class="info-row py-3 d-flex align-items-baseline">
                                        <div class="info-label text-muted small text-uppercase fw-bold">Country</div>
                                        <div class="info-value mb-0"><?php echo esc_html($ship_country_display); ?></div>
                                    </div>
                                </div>

                                <div id="shipping-edit-mode" style="display:none;">
                                    <form class="profile-form" id="update-shipping-form">
                                        <div class="row g-0">
                                            <div class="col-12 mb-3">
                                                <label class="form-label">First Name</label>
                                                <input type="text" name="shipping_first_name" class="form-control" value="<?php echo esc_attr($ship_first_name); ?>">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Last Name</label>
                                                <input type="text" name="shipping_last_name" class="form-control" value="<?php echo esc_attr($ship_last_name); ?>">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Phone</label>
                                                <input type="text" name="shipping_phone" class="form-control" value="<?php echo esc_attr($ship_phone); ?>">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">PAN No</label>
                                                <input type="text" name="shipping_pan_no" class="form-control" value="<?php echo esc_attr($pan_no); ?>">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Address Line 1</label>
                                                <input type="text" name="shipping_address_1" class="form-control" value="<?php echo esc_attr($ship_address_1); ?>">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Address Line 2</label>
                                                <input type="text" name="shipping_address_2" class="form-control" value="<?php echo esc_attr($ship_address_2); ?>">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">City</label>
                                                <input type="text" name="shipping_city" class="form-control" value="<?php echo esc_attr($ship_city); ?>">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">State</label>
                                                <input type="text" name="shipping_state" class="form-control" value="<?php echo esc_attr($ship_state); ?>">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Postal Code</label>
                                                <input type="text" name="shipping_postcode" class="form-control" value="<?php echo esc_attr($ship_postcode); ?>">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Country</label>
                                                <input type="text" name="shipping_country" class="form-control" value="<?php echo esc_attr($ship_country); ?>">
                                            </div>
                                            <div class="col-12 d-flex gap-3 align-items-center btn-section">
                                                <button type="submit" id="save-shipping-btn" class="btn btn-save-changes" disabled>
                                                    <span class="btn-text">Save</span>
                                                    <span class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" id="cancel-shipping-edit" class="btn btn-cancel-changes">Cancel</button>
                                            </div>
                                        </div>
                                        <?php wp_nonce_field('underneat_update_shipping', 'shipping_nonce'); ?>
                                    </form>
                                </div>

                                <div class="mt-3" id="shipping-edit-btn-row">
                                    <button type="button" id="toggle-shipping-edit" class="btn btn-save-changes" style="padding:10px 18px;">Edit</button>
                                </div>
                            </div>
                        </div>

                        <style>
                            @media (max-width: 991px) {
                                .profile-two-col {
                                    flex-direction: column;
                                }
                            }
                        </style>

                        <script>
                            jQuery(document).ready(function ($) {
                                const $userForm = $('#update-user-form');
                                const $shippingForm = $('#update-shipping-form');

                                function toggleUser(edit) {
                                    if (edit) {
                                        $('#user-view-mode').hide();
                                        $('#user-edit-mode').fadeIn(200);
                                        $('#user-edit-btn-row').hide();
                                    } else {
                                        $('#user-edit-mode').hide();
                                        $('#user-view-mode').fadeIn(200);
                                        $('#user-edit-btn-row').show();
                                    }
                                }

                                function toggleShipping(edit) {
                                    if (edit) {
                                        $('#shipping-view-mode').hide();
                                        $('#shipping-edit-mode').fadeIn(200);
                                        $('#shipping-edit-btn-row').hide();
                                    } else {
                                        $('#shipping-edit-mode').hide();
                                        $('#shipping-view-mode').fadeIn(200);
                                        $('#shipping-edit-btn-row').show();
                                    }
                                }

                                $('#toggle-user-edit').on('click', function () { toggleUser(true); });
                                $('#cancel-user-edit').on('click', function () { toggleUser(false); });
                                $('#toggle-shipping-edit').on('click', function () { toggleShipping(true); });
                                $('#cancel-shipping-edit').on('click', function () { toggleShipping(false); });

                                const $saveUserBtn = $('#save-user-btn');
                                const userInitial = $userForm.serialize();
                                $userForm.on('input change', function () {
                                    $saveUserBtn.prop('disabled', $userForm.serialize() === userInitial);
                                });

                                const $saveShippingBtn = $('#save-shipping-btn');
                                const shippingInitial = $shippingForm.serialize();
                                $shippingForm.on('input change', function () {
                                    $saveShippingBtn.prop('disabled', $shippingForm.serialize() === shippingInitial);
                                });

                                $userForm.on('submit', function (e) {
                                    e.preventDefault();
                                    const $btn = $saveUserBtn;
                                    const $btnText = $btn.find('.btn-text');
                                    const $spinner = $btn.find('.spinner-border');

                                    $btn.prop('disabled', true);
                                    $btnText.text('Saving...');
                                    $spinner.removeClass('d-none');

                                    $.ajax({
                                        url: '<?php echo admin_url('admin-ajax.php'); ?>',
                                        type: 'POST',
                                        data: $(this).serialize() + '&action=underneat_update_profile',
                                        success: function (response) {
                                            if (response.success) {
                                                $('#profile-msg').html('<div class="alert alert-success py-2 px-3 m-0 rounded-pill small fw-bold">User details updated.</div>').fadeIn();
                                                toggleUser(false);
                                                setTimeout(() => { location.reload(); }, 800);
                                            } else {
                                                $('#profile-msg').html('<div class="alert alert-danger py-2 px-3 m-0 rounded-pill small fw-bold">' + response.data + '</div>').show();
                                                $btn.prop('disabled', false);
                                                $btnText.text('Save');
                                                $spinner.addClass('d-none');
                                            }
                                        }
                                    });
                                });

                                $shippingForm.on('submit', function (e) {
                                    e.preventDefault();
                                    const $btn = $saveShippingBtn;
                                    const $btnText = $btn.find('.btn-text');
                                    const $spinner = $btn.find('.spinner-border');

                                    $btn.prop('disabled', true);
                                    $btnText.text('Saving...');
                                    $spinner.removeClass('d-none');

                                    $.ajax({
                                        url: '<?php echo admin_url('admin-ajax.php'); ?>',
                                        type: 'POST',
                                        data: $(this).serialize() + '&action=underneat_update_shipping',
                                        success: function (response) {
                                            if (response.success) {
                                                $('#profile-msg').html('<div class="alert alert-success py-2 px-3 m-0 rounded-pill small fw-bold">Shipping address updated.</div>').fadeIn();
                                                toggleShipping(false);
                                                setTimeout(() => { location.reload(); }, 800);
                                            } else {
                                                $('#profile-msg').html('<div class="alert alert-danger py-2 px-3 m-0 rounded-pill small fw-bold">' + response.data + '</div>').show();
                                                $btn.prop('disabled', false);
                                                $btnText.text('Save');
                                                $spinner.addClass('d-none');
                                            }
                                        }
                                    });
                                });
                            });
                        </script>

                    <?php elseif ($section === 'orders'): ?>
                        <h2 class="h3 mb-5 fw-bold text-center">My Orders</h2>
                        <style>
                            .un-orders-wrap { display:flex; flex-direction:column; gap:16px; }
                            .un-order-card { background:#fff; border:1px solid #eee; border-radius:16px; padding:18px; box-shadow:0 6px 18px rgba(17,17,17,0.06); }
                            .un-order-head { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; flex-wrap:wrap; }
                            .un-order-title { font-weight:800; letter-spacing:-0.01em; }
                            .un-order-sub { color:#6c757d; font-size:13px; }
                            .un-order-total { font-weight:900; font-size:18px; text-align:right; }
                            .un-order-actions { display:flex; gap:10px; flex-wrap:wrap; justify-content:flex-end; }
                            .un-order-actions a { text-decoration:none; font-weight:700; font-size:13px; }
                            .un-order-actions .btn { padding:8px 12px; border-radius:999px; }
                            .un-pill-row { display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-top:10px; }
                            .un-pill { display:inline-flex; align-items:center; gap:6px; padding:6px 10px; border-radius:999px; font-weight:800; font-size:12px; letter-spacing:0.02em; background:#f6f7f9; color:#111; border:1px solid #eee; }
                            .un-pill.is-success { background:#eaf7ef; border-color:#cbead6; color:#15803d; }
                            .un-pill.is-warning { background:#fff6e8; border-color:#ffe0b5; color:#a16207; }
                            .un-pill.is-muted { background:#f3f4f6; border-color:#e5e7eb; color:#6b7280; }
                            .un-order-body { margin-top:14px; border-top:1px solid #f1f1f1; padding-top:14px; }
                            .un-item-preview { display:flex; align-items:flex-start; justify-content:space-between; gap:14px; flex-wrap:wrap; }
                            .un-item-left { display:flex; align-items:flex-start; gap:12px; min-width:0; flex:1; }
                            .un-thumb { width:56px; height:56px; border-radius:12px; object-fit:cover; border:1px solid #f1f1f1; background:#fafafa; flex:0 0 56px; }
                            .un-item-name { font-weight:900; color:#111; text-decoration:none; display:block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:520px; }
                            .un-item-meta { color:#6c757d; font-size:13px; margin-top:2px; }
                            .un-item-price { color:#111; font-weight:900; font-size:14px; }
                            .un-toggle, .un-view-item-link { display:inline-flex; align-items:center; gap:8px; font-weight:800; color:#0d6efd; cursor:pointer; user-select:none; text-decoration:none; }
                            .un-items { margin-top:12px; display:none; }
                            .un-items.is-open { display:block; }
                            .un-line { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:10px 0; border-top:1px solid #f3f3f3; }
                            .un-line:first-child { border-top:0; }
                            .un-line-left { display:flex; align-items:center; gap:10px; min-width:0; }
                            .un-line-left a { color:#111; text-decoration:none; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:420px; }
                            .un-kv { display:flex; flex-wrap:wrap; gap:10px 18px; margin-top:14px; }
                            .un-kv .un-k { font-size:11px; font-weight:900; letter-spacing:0.08em; color:#6c757d; }
                            .un-kv .un-v { font-weight:800; color:#111; }
                            .un-ship-box { margin-top:12px; padding:12px; border-radius:14px; background:#f8fafc; border:1px solid #eef2f7; }
                            @media (max-width: 575px) {
                                .un-order-card { padding:14px; }
                                .un-order-total { text-align:left; }
                                .un-item-name { max-width:100%; }
                                .un-line-left a { max-width:240px; }
                            }
                        </style>
                        <?php
                        $woocommerce_available = function_exists('wc_get_orders') && function_exists('wc_price');
                        $orders = [];
                        if ($woocommerce_available) {
                            $orders = wc_get_orders([
                                'customer_id' => get_current_user_id(),
                                'status' => ['processing', 'completed'],
                                'orderby' => 'date',
                                'order' => 'DESC',
                                'limit' => 20,
                                'return' => 'objects',
                            ]);
                        }

                        $fallback_orders = [];
                        if (!$woocommerce_available) {
                            $fallback_orders = get_user_meta(get_current_user_id(), '_underneat_previous_orders', true);
                            if (!is_array($fallback_orders)) {
                                $fallback_orders = [];
                            }
                        }
                        ?>

                        <?php if (!$woocommerce_available && empty($fallback_orders)): ?>
                            <div class="text-center py-5 border rounded-4 border-dashed bg-light">
                                <div class="mb-4 display-5">📦</div>
                                <p class="text-muted h5 mb-0">No previous orders found. Browse products and place your first order.</p>
                            </div>
                        <?php elseif (!$woocommerce_available): ?>
                            <div class="un-orders-wrap">
                                <?php foreach ($fallback_orders as $idx => $o):
                                    $order_no = $o['order_number'] ?? '';
                                    $created_ts = !empty($o['created']) ? strtotime($o['created']) : false;
                                    $total = (float) ($o['total'] ?? 0);
                                    $status = $o['status'] ?? 'processing';
                                    $items = isset($o['items']) && is_array($o['items']) ? $o['items'] : [];
                                    $first = !empty($items) ? $items[0] : [];
                                    $first_name = $first['name'] ?? '';
                                    $first_qty = (int) ($first['qty'] ?? 0);
                                    $first_url = $first['url'] ?? '';
                                    $first_img = $first['thumb'] ?? '';
                                    $first_line = (float) ($first['line_total'] ?? 0);

                                    $is_paid = in_array(strtolower((string) $status), ['completed', 'processing', 'delivered', 'paid'], true);
                                    $paid_class = $is_paid ? 'is-success' : 'is-warning';
                                    $fulfillment = strtolower((string) $status) === 'completed' ? 'Delivered' : ucfirst((string) $status);

                                    $shipping_method = $o['shipping_method'] ?? '';
                                    $payment_method = $o['payment_method'] ?? '';
                                    $ship_to = $o['shipping_to'] ?? '';
                                    $pickup_eta = $o['pickup_eta'] ?? '';

                                    $items_id = 'un-items-fb-' . (int) $idx;
                                    ?>
                                    <div class="un-order-card">
                                        <div class="un-order-head">
                                            <div>
                                                <div class="un-order-title">Order <?php echo esc_html('#' . $order_no); ?></div>
                                                <div class="un-order-sub"><?php echo $created_ts ? esc_html(date_i18n('d-m-Y H:i', $created_ts)) : ''; ?></div>
                                            </div>
                                            <div>
                                                <div class="un-order-total">₹<?php echo esc_html(number_format($total, 2)); ?></div>
                                                <div class="un-order-actions">
                                                    <?php if (!empty($first_url)): ?>
                                                        <a class="btn btn-outline-secondary" href="<?php echo esc_url($first_url); ?>">Buy again</a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="un-pill-row">
                                            <span class="un-pill <?php echo esc_attr($paid_class); ?>"><?php echo $is_paid ? 'Paid' : 'Payment pending'; ?></span>
                                            <span class="un-pill is-muted"><?php echo esc_html($fulfillment); ?></span>
                                        </div>

                                        <div class="un-order-body">
                                            <div class="un-item-preview">
                                                <div class="un-item-left">
                                                    <?php if (!empty($first_img)): ?>
                                                        <img class="un-thumb" src="<?php echo esc_url($first_img); ?>" alt="">
                                                    <?php endif; ?>
                                                    <div style="min-width:0;">
                                                        <?php if (!empty($first_url)): ?>
                                                            <a class="un-item-name" href="<?php echo esc_url($first_url); ?>"><?php echo esc_html($first_name); ?></a>
                                                        <?php else: ?>
                                                            <span class="un-item-name"><?php echo esc_html($first_name); ?></span>
                                                        <?php endif; ?>
                                                        <div class="un-item-meta"><?php echo esc_html('Qty ' . (int) $first_qty); ?></div>
                                                        <?php if (count($items) > 1): ?>
                                                            <div class="un-item-meta"><?php echo esc_html('+' . (count($items) - 1) . ' more item(s)'); ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div style="text-align:right;">
                                                    <div class="un-item-price">₹<?php echo esc_html(number_format($first_line ?: $total, 2)); ?></div>
                                                    <?php if (!empty($first_url)): ?>
                                                        <a class="un-view-item-link" href="<?php echo esc_url($first_url); ?>">View item <span aria-hidden="true">→</span></a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="un-items" id="<?php echo esc_attr($items_id); ?>">
                                                <?php foreach ($items as $it):
                                                    $pid = (int) ($it['product_id'] ?? 0);
                                                    $pname = $it['name'] ?? '';
                                                    $qty = (int) ($it['qty'] ?? 0);
                                                    $url = $it['url'] ?? '';
                                                    $img = $it['thumb'] ?? '';
                                                    $line = (float) ($it['line_total'] ?? 0);
                                                    ?>
                                                    <div class="un-line">
                                                        <div class="un-line-left">
                                                            <?php if (!empty($img)): ?>
                                                                <img class="un-thumb" src="<?php echo esc_url($img); ?>" alt="" style="width:38px;height:38px;border-radius:10px;flex:0 0 38px;">
                                                            <?php endif; ?>
                                                            <div style="min-width:0;">
                                                                <?php if (!empty($url)): ?>
                                                                    <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($pname); ?></a>
                                                                <?php else: ?>
                                                                    <span><?php echo esc_html($pname); ?></span>
                                                                <?php endif; ?>
                                                                <div class="un-order-sub"><?php echo esc_html('Qty ' . (int) $qty); ?><?php echo $pid ? esc_html(' • Ref. ' . (int) $pid) : ''; ?></div>
                                                            </div>
                                                        </div>
                                                        <div class="un-item-price">₹<?php echo esc_html(number_format($line, 2)); ?></div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>

                                            <div class="un-kv">
                                                <?php if (!empty($payment_method)): ?>
                                                    <div>
                                                        <div class="un-k">PAYMENT</div>
                                                        <div class="un-v"><?php echo esc_html($payment_method); ?></div>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if (!empty($shipping_method)): ?>
                                                    <div>
                                                        <div class="un-k">DELIVERY</div>
                                                        <div class="un-v"><?php echo esc_html($shipping_method); ?></div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <?php if (!empty($ship_to) || !empty($pickup_eta)): ?>
                                                <div class="un-ship-box">
                                                    <?php if (!empty($ship_to)): ?>
                                                        <div class="un-v"><?php echo esc_html($ship_to); ?></div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($pickup_eta)): ?>
                                                        <div class="un-order-sub" style="margin-top:6px;"><?php echo esc_html($pickup_eta); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="un-orders-wrap">
                                <?php foreach ($orders as $order):
                                    $created = $order->get_date_created();
                                    $order_id = $order->get_id();
                                    $is_paid = $order->is_paid();
                                    $paid_class = $is_paid ? 'is-success' : 'is-warning';
                                    $fulfillment = wc_get_order_status_name($order->get_status());
                                    $shipping_method = $order->get_shipping_method();
                                    $payment_method = $order->get_payment_method_title();
                                    $ship_to = trim(preg_replace('/\s+/', ' ', $order->get_formatted_shipping_address() ?: $order->get_formatted_billing_address()));
                                    $ship_type_label = '';
                                    if (!empty($shipping_method) && preg_match('/pickup/i', $shipping_method)) {
                                        $ship_type_label = 'Self Pickup';
                                    }

                                    $items = $order->get_items();
                                    $first_item = null;
                                    foreach ($items as $it) { $first_item = $it; break; }
                                    $first_product = $first_item ? $first_item->get_product() : null;
                                    $first_pid = $first_product ? $first_product->get_id() : 0;
                                    $first_name = $first_item ? $first_item->get_name() : '';
                                    $first_qty = $first_item ? (int) $first_item->get_quantity() : 0;
                                    $first_url = $first_pid ? get_permalink($first_pid) : '';
                                    $first_img = $first_pid ? get_the_post_thumbnail_url($first_pid, 'thumbnail') : '';
                                    $first_line_total = $first_item ? (float) $first_item->get_total() : 0;

                                    $items_id = 'un-items-wc-' . (int) $order_id;
                                    ?>
                                    <div class="un-order-card">
                                        <div class="un-order-head">
                                            <div>
                                                <div class="un-order-title">Order <?php echo esc_html('#' . $order->get_order_number()); ?></div>
                                                <div class="un-order-sub"><?php echo $created ? esc_html($created->date_i18n('d-m-Y H:i')) : ''; ?></div>
                                            </div>
                                            <div>
                                                <div class="un-order-total"><?php echo wp_kses_post(wc_price($order->get_total())); ?></div>
                                                <div class="un-order-actions">
                                                    <?php if ($first_pid): ?>
                                                        <a class="btn btn-outline-secondary" href="<?php echo esc_url($first_url); ?>">Buy again</a>
                                                    <?php endif; ?>
                                                    <?php if (function_exists('wc_get_account_endpoint_url')): ?>
                                                        <a class="btn btn-outline-secondary" href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>">All orders</a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="un-pill-row">
                                            <span class="un-pill <?php echo esc_attr($paid_class); ?>"><?php echo $is_paid ? 'Paid' : 'Payment pending'; ?></span>
                                            <span class="un-pill is-muted"><?php echo esc_html($fulfillment); ?></span>
                                            <?php if (!empty($ship_type_label)): ?>
                                                <span class="un-pill is-muted"><?php echo esc_html($ship_type_label); ?></span>
                                            <?php endif; ?>
                                        </div>

                                        <div class="un-order-body">
                                            <div class="un-item-preview">
                                                <div class="un-item-left">
                                                    <?php if (!empty($first_img)): ?>
                                                        <img class="un-thumb" src="<?php echo esc_url($first_img); ?>" alt="">
                                                    <?php endif; ?>
                                                    <div style="min-width:0;">
                                                        <?php if (!empty($first_url)): ?>
                                                            <a class="un-item-name" href="<?php echo esc_url($first_url); ?>"><?php echo esc_html($first_name); ?></a>
                                                        <?php else: ?>
                                                            <span class="un-item-name"><?php echo esc_html($first_name); ?></span>
                                                        <?php endif; ?>
                                                        <div class="un-item-meta"><?php echo esc_html('Qty ' . (int) $first_qty); ?></div>
                                                        <?php if (count($items) > 1): ?>
                                                            <div class="un-item-meta"><?php echo esc_html('+' . (count($items) - 1) . ' more item(s)'); ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div style="text-align:right;">
                                                    <div class="un-item-price"><?php echo wp_kses_post(wc_price($first_line_total ?: $order->get_total())); ?></div>
                                                    <?php if (!empty($first_url)): ?>
                                                        <a class="un-view-item-link" href="<?php echo esc_url($first_url); ?>">View item <span aria-hidden="true">→</span></a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="un-items" id="<?php echo esc_attr($items_id); ?>">
                                                <?php foreach ($items as $item):
                                                    $product = $item->get_product();
                                                    $product_id = $product ? $product->get_id() : 0;
                                                    $product_name = $item->get_name();
                                                    $qty = (int) $item->get_quantity();
                                                    $url = $product_id ? get_permalink($product_id) : '';
                                                    $img = $product_id ? get_the_post_thumbnail_url($product_id, 'thumbnail') : '';
                                                    ?>
                                                    <div class="un-line">
                                                        <div class="un-line-left">
                                                            <?php if (!empty($img)): ?>
                                                                <img class="un-thumb" src="<?php echo esc_url($img); ?>" alt="" style="width:38px;height:38px;border-radius:10px;flex:0 0 38px;">
                                                            <?php endif; ?>
                                                            <div style="min-width:0;">
                                                                <?php if (!empty($url)): ?>
                                                                    <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($product_name); ?></a>
                                                                <?php else: ?>
                                                                    <span><?php echo esc_html($product_name); ?></span>
                                                                <?php endif; ?>
                                                                <div class="un-order-sub"><?php echo esc_html('Qty ' . (int) $qty); ?><?php echo $product_id ? esc_html(' • Ref. ' . (int) $product_id) : ''; ?></div>
                                                            </div>
                                                        </div>
                                                        <div class="un-item-price"><?php echo wp_kses_post(wc_price($item->get_total())); ?></div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>

                                            <div class="un-kv">
                                                <?php if (!empty($payment_method)): ?>
                                                    <div>
                                                        <div class="un-k">PAYMENT</div>
                                                        <div class="un-v"><?php echo esc_html($payment_method); ?></div>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if (!empty($shipping_method)): ?>
                                                    <div>
                                                        <div class="un-k">DELIVERY</div>
                                                        <div class="un-v"><?php echo esc_html($shipping_method); ?></div>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <div class="un-k">ITEMS</div>
                                                    <div class="un-v"><?php echo esc_html($order->get_item_count()); ?></div>
                                                </div>
                                            </div>

                                            <?php if (!empty($ship_to)): ?>
                                                <div class="un-ship-box">
                                                    <div class="un-v"><?php echo wp_kses_post($order->get_formatted_shipping_address() ?: $order->get_formatted_billing_address()); ?></div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <script>
                                (function () {
                                    if (typeof window === 'undefined') return;
                                    document.addEventListener('click', function (e) {
                                        var t = e.target;
                                        if (!t) return;
                                        var toggle = t.closest ? t.closest('.un-toggle') : null;
                                        if (!toggle) return;
                                        var id = toggle.getAttribute('data-target');
                                        if (!id) return;
                                        var el = document.getElementById(id);
                                        if (!el) return;
                                        el.classList.toggle('is-open');
                                    });
                                })();
                            </script>
                        <?php endif; ?>

                    <?php elseif ($section === 'wishlist'):
                        $wishlist_ids = get_user_meta($current_user->ID, '_user_wishlist', true);
                        if (!is_array($wishlist_ids))
                            $wishlist_ids = [];
                        ?>
                            </div>

                            <?php if (empty($wishlist_ids)): ?>
                                <style>
                                    .wishlist-empty-state {
                                        display: flex;
                                        flex-direction: column;
                                        align-items: center;
                                        justify-content: center;
                                        padding: 80px 20px;
                                        text-align: center;
                                        background: #fff;
                                        border-radius: 12px;
                                        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
                                    }

                                    .empty-heart {
                                        font-size: 80px;
                                        color: #eee;
                                        margin-bottom: 24px;
                                    }

                                    .empty-title {
                                        font-size: 24px;
                                        font-weight: 700;
                                        color: #333;
                                        margin-bottom: 8px;
                                    }

                                    .empty-sub {
                                        font-size: 16px;
                                        color: #666;
                                        margin-bottom: 32px;
                                    }
                                </style>
                                <div class="wishlist-empty-state">
                                    <div class="empty-heart">❤️</div>
                                    <h2 class="empty-title">Your Wishlist is Empty</h2>
                                    <p class="empty-sub">Save your favorite items here</p>
                                    <a href="<?php echo home_url('/all-products'); ?>"
                                        class="btn-save-changes d-inline-block text-decoration-none"
                                        style="padding: 14px 40px; border-radius: 30px;">
                                        Start Shopping
                                    </a>
                                </div>
                            <?php else: ?>
                                <style>
                                    /* Precise Boutique Grid Styles */
                                    .account-page-wrapper {
                                        width: 100%;
                                        overflow-x: hidden;
                                    }

                                    .wishlist-container {
                                        max-width: 1200px;
                                        margin: 0 auto;
                                        padding: 0 15px;
                                        box-sizing: border-box;
                                    }

                                    .wishlist-grid {
                                        display: grid;
                                        grid-template-columns: repeat(3, 1fr);
                                        gap: 24px;
                                        margin-top: 40px;
                                    }

                                    .wish-card-wrapper {
                                        min-width: 0;
                                        height: 100%;
                                    }

                                    .boutique-product-card {
                                        background: #fff;
                                        border-radius: 12px;
                                        overflow: hidden;
                                        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                                        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
                                        height: 100%;
                                        display: flex;
                                        flex-direction: column;
                                        position: relative;
                                        border: none !important;
                                    }

                                    .boutique-product-card:hover {
                                        transform: translateY(-8px);
                                        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
                                    }

                                    .wish-img-container {
                                        position: relative;
                                        aspect-ratio: 3/4;
                                        overflow: hidden;
                                        background: #fdfdfd;
                                    }

                                    .wish-img-container img {
                                        width: 100%;
                                        height: 100%;
                                        object-fit: cover;
                                        transition: transform 0.5s ease;
                                        cursor: pointer;
                                    }

                                    .boutique-product-card:hover .wish-img-container img {
                                        transform: scale(1.05);
                                    }

                                    .heart-overlay-pink {
                                        position: absolute;
                                        top: 16px;
                                        left: 16px;
                                        width: 40px;
                                        height: 40px;
                                        background: rgba(255, 255, 255, 0.9);
                                        border-radius: 50%;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        font-size: 20px;
                                        z-index: 10;
                                        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
                                        line-height: 1;
                                        cursor: pointer;
                                        transition: transform 0.2s ease;
                                    }

                                    .heart-overlay-pink:hover {
                                        transform: scale(1.1);
                                    }

                                    .wish-details {
                                        padding: 20px;
                                        flex-grow: 1;
                                        display: flex;
                                        flex-direction: column;
                                        min-width: 0;
                                    }

                                    .wish-title {
                                        font-size: 18px;
                                        font-weight: 500;
                                        color: #000;
                                        margin-bottom: 12px;
                                        text-decoration: none;
                                        line-height: 1.4;
                                        height: 2.8em;
                                        overflow: hidden;
                                        display: -webkit-box;
                                        -webkit-line-clamp: 2;
                                        -webkit-box-orient: vertical;
                                        transition: color 0.2s;
                                    }

                                    .wish-title:hover {
                                        color: #ff73a6;
                                    }

                                    .wish-title a {
                                        color: inherit;
                                        text-decoration: none;
                                    }

                                    .price-group {
                                        display: flex;
                                        align-items: baseline;
                                        gap: 12px;
                                        margin-bottom: 16px;
                                    }

                                    .price-now {
                                        font-weight: 700;
                                        font-size: 24px;
                                        color: #000;
                                    }

                                    .price-was {
                                        font-size: 16px;
                                        text-decoration: line-through;
                                        color: #999;
                                    }

                                    .price-off {
                                        color: #ff73a6;
                                        font-size: 14px;
                                        font-weight: 600;
                                    }

                                    .btn-wish-add-cart {
                                        width: 100%;
                                        background: #ff73a6;
                                        color: #fff;
                                        border: none;
                                        padding: 14px 20px;
                                        border-radius: 8px;
                                        font-weight: 600;
                                        font-size: 16px;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        gap: 8px;
                                        transition: background 0.3s ease;
                                        margin-top: auto;
                                    }

                                    .btn-wish-add-cart:hover {
                                        background: #ff5a93;
                                        color: #fff;
                                    }

                                    @media (max-width: 991px) {
                                        .wishlist-grid {
                                            grid-template-columns: repeat(2, 1fr);
                                            gap: 20px;
                                        }
                                    }

                                    @media (max-width: 767px) {
                                        .wishlist-grid {
                                            grid-template-columns: 1fr;
                                            gap: 16px;
                                        }

                                        .profile-title {
                                            font-size: 32px !important;
                                        }
                                    }

                                    .removing-anim {
                                        opacity: 0;
                                        transform: scale(0.9) translateY(20px);
                                        transition: all 0.4s ease;
                                    }
                                    
                                    /* Wishlist Remove Button */
                                    .wishlist-remove-btn {
                                        position: absolute;
                                        top: 10px;
                                        right: 10px;
                                        width: 32px;
                                        height: 32px;
                                        border-radius: 50%;
                                        background: #fff;
                                        border: 1px solid #f0f0f0;
                                        color: #999;
                                        font-size: 20px;
                                        line-height: 1;
                                        cursor: pointer;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
                                        transition: all 0.2s ease;
                                        z-index: 10;
                                        padding-bottom: 2px; /* Center alignment fix */
                                    }
                                    
                                    .wishlist-remove-btn:hover {
                                        background: #ff4d4d;
                                        color: #fff;
                                        border-color: #ff4d4d;
                                        transform: scale(1.1);
                                    }
                                </style>

                                <div class="wishlist-container">
                                    <div class="wishlist-grid">
                                        <?php
                                        $args = [
                                            'post_type' => 'product',
                                            'post__in' => $wishlist_ids,
                                            'orderby' => 'post__in',
                                            'posts_per_page' => -1
                                        ];
                                        $wish_query = new WP_Query($args);
                                        if ($wish_query->have_posts()):
                                            while ($wish_query->have_posts()):
                                                $wish_query->the_post();
                                                $p_id = get_the_ID();
                                                $price = get_post_meta($p_id, '_price', true);
                                                $regular_price = get_post_meta($p_id, '_regular_price', true);
                                                $discount_pct = 0;
                                                if ($regular_price && (float) $regular_price > (float) $price) {
                                                    $discount_pct = round((((float) $regular_price - (float) $price) / (float) $regular_price) * 100);
                                                }
                                                ?>
                                                <div class="wish-card-wrapper" data-product-id="<?php echo $p_id; ?>"
                                                    data-price="<?php echo esc_attr((float) $price); ?>"
                                                    data-index="<?php echo $wish_query->current_post; ?>">
                                                    <div class="boutique-product-card">
                                                        <div class="wish-img-container">
                                                            <a href="<?php the_permalink(); ?>">
                                                                <?php if (has_post_thumbnail()):
                                                                    the_post_thumbnail('medium');
                                                                else: ?>
                                                                    <img src="https://placehold.co/600x800?text=UNDERNEAT" alt="Product">
                                                                <?php endif; ?>
                                                            </a>
                                                            <button class="wishlist-remove-btn btn-remove-item"
                                                                data-product-id="<?php echo $p_id; ?>" title="Remove from Wishlist">&times;</button>
                                                        </div>

                                                        <div class="wish-details">
                                                            <h3 class="wish-title">
                                                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                                            </h3>
                                                            <div class="price-group">
                                                                <span
                                                                    class="price-now">₹<?php echo number_format((float) $price); ?></span>
                                                                <?php if ($discount_pct > 0): ?>
                                                                    <span
                                                                        class="price-was">₹<?php echo number_format((float) $regular_price); ?></span>
                                                                    <span class="price-off"><?php echo $discount_pct; ?>% off</span>
                                                                <?php endif; ?>
                                                            </div>
                                                            <button class="btn-wish-add-cart btn-add-to-cart"
                                                                data-product-id="<?php echo $p_id; ?>">
                                                                🛒 Add to Cart
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endwhile;
                                            wp_reset_postdata();
                                        endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <script>
                                jQuery(document).ready(function ($) {
                                    // Remove from wishlist
                                    $('.btn-remove-item').on('click', function () {
                                        const $btn = $(this);
                                        const productId = $btn.data('product-id');
                                        const $card = $btn.closest('.wish-card-wrapper');

                                        if (confirm('Remove this item from your wishlist?')) {
                                            $btn.prop('disabled', true);
                                            $.ajax({
                                                url: underneat_ajax.ajax_url,
                                                type: 'POST',
                                                data: {
                                                    action: 'underneat_toggle_wishlist',
                                                    product_id: productId
                                                },
                                                success: function (response) {
                                                    if (response.success) {
                                                        $card.addClass('removing-anim');
                                                        setTimeout(() => {
                                                            $card.remove();
                                                            if ($('.wish-card-wrapper').length === 0) {
                                                                location.reload(); // Show empty state
                                                            }

                                                            // Sync Header
                                                            const count = response.data.count;
                                                            const $badges = $('.badge-wishlist');
                                                            $badges.text(count);

                                                            if (count > 0) {
                                                                $badges.show();
                                                                $('.wishlist-menu-item').addClass('has-items');
                                                                $('.wishlist-icon').text('♥');
                                                            } else {
                                                                $badges.hide();
                                                                $('.wishlist-menu-item').removeClass('has-items');
                                                                $('.wishlist-icon').text('♡');
                                                            }
                                                        }, 400);
                                                    }
                                                }
                                            });
                                        }
                                    });
                                });
                            </script>
                        <?php endif; ?>
                    </div><!-- Close wishlist-section -->

                    <style>
                        /* Fix Header Right Alignment */
                        .top-bar-inner {
                            display: flex !important;
                            justify-content: space-between !important;
                            align-items: center !important;
                            width: 100%;
                        }

                        .top-bar-right {
                            display: flex !important;
                            justify-content: flex-end !important;
                            align-items: center !important;
                            margin-left: auto !important;
                        }

                        .header-actions.header-right {
                            display: flex !important;
                            align-items: center !important;
                            gap: 20px;
                        }

                        /* UI Overhaul Styles */
                        .profile-title {
                            font-size: 32px;
                            font-weight: 700;
                            color: #333;
                            margin-bottom: 40px;
                            text-align: left;
                        }

                        .profile-main-container {
                            max-width: 800px;
                            background: #fff;
                            padding: 40px;
                            border-radius: 8px;
                            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                            margin: 0 auto 50px;
                        }

                        .profile-toggle-container {
                            margin-top: 35px;
                        }

                        /* Form Fields */
                        .profile-form .form-label {
                            display: block;
                            font-weight: 500;
                            margin-bottom: 8px;
                            color: #333;
                            font-size: 14px;
                        }

                        .profile-form .form-control {
                            width: 100%;
                            height: 45px;
                            padding: 12px 16px;
                            border: 1px solid #ddd;
                            border-radius: 4px;
                            font-size: 15px;
                            transition: border-color 0.3s ease, box-shadow 0.3s ease;
                        }

                        .profile-form .form-control:focus {
                            border-color: var(--un-color-primary-pink);
                            box-shadow: 0 0 0 3px rgba(255, 115, 166, 0.1);
                            outline: none;
                        }

                        /* Buttons */
                        .btn-section {
                            margin-top: 10px;
                        }

                        .btn-save-changes {
                            background: var(--un-color-primary-pink);
                            color: #fff;
                            padding: 14px 32px;
                            font-size: 16px;
                            font-weight: 500;
                            border: none;
                            border-radius: 25px;
                            cursor: pointer;
                            transition: all 0.3s ease;
                            box-shadow: 0 2px 8px rgba(255, 115, 166, 0.2);
                        }

                        .btn-save-changes:hover:not(:disabled) {
                            background: #ff5a93;
                            color: #fff;
                            transform: translateY(-1px);
                        }

                        .btn-save-changes:disabled {
                            opacity: 0.7;
                            cursor: not-allowed;
                        }

                        .btn-cancel-changes {
                            background: #fff;
                            color: #666;
                            padding: 14px 32px;
                            font-size: 16px;
                            border: 1px solid #ddd;
                            border-radius: 25px;
                            cursor: pointer;
                            transition: all 0.3s ease;
                        }

                        .btn-cancel-changes:hover {
                            background: #f5f5f5;
                            color: #333;
                        }

                        /* View Mode Info Styles (Keeping Tabbed Logic but within container) */
                        .info-label {
                            min-width: 140px;
                            font-size: 13px;
                            color: #888;
                            margin-right: 1.5rem;
                            margin-bottom: 8px;
                        }

                        .info-row {
                            padding-bottom: 25px !important;
                        }

                        .info-value {
                            color: #1a1a1a;
                            font-size: 1.1rem;
                            font-weight: 500;
                        }

                        /* Responsive */
                        @media (max-width: 768px) {
                            .profile-main-container {
                                padding: 24px;
                            }

                            .profile-form .form-control {
                                height: 48px;
                            }

                            .btn-section {
                                flex-direction: column;
                                gap: 12px !important;
                            }

                            .btn-save-changes,
                            .btn-cancel-changes {
                                width: 100%;
                                padding: 12px;
                            }

                            .info-row {
                                flex-direction: column;
                                align-items: flex-start !important;
                            }

                            .info-label {
                                margin-bottom: 14px;
                                margin-right: 0;
                            }
                        }
                    </style>

                </div><!-- .account-content -->
            </div><!-- .col-lg-8 -->
        </div><!-- .row -->
    </div><!-- .container -->
</div><!-- .account-page-wrapper -->

<?php get_footer(); ?>