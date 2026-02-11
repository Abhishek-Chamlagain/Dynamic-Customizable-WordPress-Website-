/**
 * UNDERNEAT Theme Interactions
 */

jQuery(document).ready(function ($) {
    console.log('UNDERNEAT Professional Theme Loaded');

    window.underneat_cart_checkout = false;

    function underneatSetPaymentSelectionMsg(type, text) {
        const $wrap = $('#modal-payment-selection .un-modal-content');
        if (!$wrap.length) return;
        $wrap.find('.underneat-payment-msg').remove();
        if (!text) return;
        const cls = type === 'error' ? 'alert-danger' : 'alert-success';
        $wrap.prepend('<div class="underneat-payment-msg alert ' + cls + '" style="margin:0 0 14px;border-radius:12px;">' + text + '</div>');
    }

    function underneatOpenCheckoutShippingModal() {
        const $modal = $('#underneat-checkout-shipping-modal');
        if (!$modal.length) {
            window.location.href = underneat_ajax.checkout_url;
            return;
        }
        $('#underneat-checkout-shipping-msg').html('');
        $modal.fadeIn(150);
        $('body').css('overflow', 'hidden');
        $('input[name="underneat_shipping_mode"][value="default"]').prop('checked', true).trigger('change');
    }

    function underneatCloseCheckoutShippingModal() {
        const $modal = $('#underneat-checkout-shipping-modal');
        $modal.fadeOut(150);
        $('body').css('overflow', '');
    }

    function underneatValidateCustomShipping($form) {
        const addr1 = ($form.find('[name="shipping_address_1"]').val() || '').trim();
        const city = ($form.find('[name="shipping_city"]').val() || '').trim();
        const postcode = ($form.find('[name="shipping_postcode"]').val() || '').trim();
        const phone = ($form.find('[name="shipping_phone"]').val() || '').trim();
        if (!addr1 || !city || !postcode || !phone) {
            return 'Please fill Address Line 1, City, Postal Code and Phone.';
        }
        return '';
    }

    $(document).on('click', '.btn-cart-checkout', function (e) {
        e.preventDefault();
        if (!underneat_ajax || underneat_ajax.is_logged_in !== '1') {
            window.location.href = underneat_ajax.home_url;
            return;
        }
        underneatOpenCheckoutShippingModal();
    });

    $(document).on('click', '#underneat-checkout-shipping-modal .underneat-modal-close, #underneat-checkout-shipping-modal .underneat-modal-cancel, #underneat-checkout-shipping-modal .underneat-modal-overlay', function () {
        underneatCloseCheckoutShippingModal();
    });

    $(document).on('change', 'input[name="underneat_shipping_mode"]', function () {
        const mode = $('input[name="underneat_shipping_mode"]:checked').val();
        if (mode === 'custom') {
            $('#underneat-checkout-shipping-form').slideDown(150);
        } else {
            $('#underneat-checkout-shipping-form').slideUp(150);
        }
    });

    $(document).on('click', '#underneat-checkout-shipping-modal .underneat-modal-continue', function () {
        const mode = $('input[name="underneat_shipping_mode"]:checked').val() || 'default';
        const $form = $('#underneat-checkout-shipping-form');

        if (mode === 'custom') {
            const err = underneatValidateCustomShipping($form);
            if (err) {
                $('#underneat-checkout-shipping-msg').html('<div class="alert alert-danger py-2 px-3 m-0 rounded-3 small fw-bold">' + err + '</div>');
                return;
            }
        }

        const data = {
            action: 'underneat_set_checkout_shipping',
            nonce: underneat_ajax.checkout_shipping_nonce,
            mode: mode
        };

        if (mode === 'custom') {
            $form.serializeArray().forEach(function (kv) {
                data[kv.name] = kv.value;
            });
        }

        $.ajax({
            url: underneat_ajax.ajax_url,
            type: 'POST',
            data: data,
            success: function (res) {
                if (res && res.success) {
                    underneatCloseCheckoutShippingModal();
                    window.underneat_cart_checkout = true;
                    if ($('#modal-payment-selection').length) {
                        $('#modal-payment-selection').addClass('active');
                    } else {
                        window.location.href = underneat_ajax.checkout_url;
                    }
                    return;
                }
                const msg = res && res.data && res.data.message ? res.data.message : 'Unable to continue to checkout.';
                $('#underneat-checkout-shipping-msg').html('<div class="alert alert-danger py-2 px-3 m-0 rounded-3 small fw-bold">' + msg + '</div>');
            },
            error: function () {
                $('#underneat-checkout-shipping-msg').html('<div class="alert alert-danger py-2 px-3 m-0 rounded-3 small fw-bold">Unable to continue to checkout.</div>');
            }
        });
    });

    $(document).on('click', '.payment-option-btn', function (e) {
        if (!window.underneat_cart_checkout) return;
        e.preventDefault();
        e.stopImmediatePropagation();

        const method = $(this).data('payment');
        underneatSetPaymentSelectionMsg('', '');
        const getSelectedIds = function () {
            const ids = [];

            if ($('.cart-item-card').length) {
                $('.cart-item-card').each(function () {
                    const $card = $(this);
                    const $cb = $card.find('.cart-item-check');
                    if ($cb.length && $cb.is(':checked')) {
                        const id = parseInt($cb.data('id'));
                        if (id) ids.push(id);
                    }
                });
                return ids;
            }

            if ($('#cart-drawer').length) {
                $('#cart-drawer .cart-item').each(function () {
                    const $row = $(this);
                    const $cb = $row.find('.drawer-item-check');
                    if ($cb.length && $cb.is(':checked')) {
                        const id = parseInt($cb.data('id'));
                        if (id) ids.push(id);
                    }
                });
            }

            return ids;
        };

        if (method === 'cod') {
            const selectedIds = getSelectedIds();
            if (!selectedIds.length) {
                underneatSetPaymentSelectionMsg('error', 'Please select at least one item in your cart.');
                return;
            }

            const $btn = $(this);
            $btn.prop('disabled', true).css('opacity', '0.7');

            $.ajax({
                url: underneat_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'underneat_cod_place_order',
                    nonce: underneat_ajax.cod_place_order_nonce,
                    product_ids: selectedIds
                },
                success: function (res) {
                    $btn.prop('disabled', false).css('opacity', '');
                    if (res && res.success) {
                        $('.un-modal').removeClass('active');
                        window.underneat_cart_checkout = false;

                        if (typeof underneatRefreshCartUI === 'function') {
                            underneatRefreshCartUI();
                        }

                        const orderNo = res.data && res.data.order_number ? res.data.order_number : '';
                        if (orderNo) {
                            $('#underneat-success-sub').text('Your order #' + orderNo + ' has been placed successfully.');
                        }
                        $('#underneat-payment-success-modal').fadeIn(150);
                        $('body').css('overflow', 'hidden');
                        return;
                    }

                    const msg = res && res.data && res.data.message ? res.data.message : 'Unable to place COD order.';
                    underneatSetPaymentSelectionMsg('error', msg);
                },
                error: function () {
                    $btn.prop('disabled', false).css('opacity', '');
                    underneatSetPaymentSelectionMsg('error', 'Unable to place COD order. Please try again.');
                }
            });

            return;
        }

        $('.un-modal').removeClass('active');
        window.underneat_cart_checkout = false;
        window.location.href = underneat_ajax.checkout_url;
    });

    $(document).on('click', '#underneat-payment-success-modal .underneat-success-overlay', function (e) {
        e.preventDefault();
        $('#underneat-payment-success-modal').fadeOut(150);
        $('body').css('overflow', '');
    });

    $(document).on('click', '#underneat-payment-success-modal .underneat-success-continue, #underneat-payment-success-modal .underneat-success-orders', function () {
        $('body').css('overflow', '');
    });

    function underneatRefreshCartUI() {
        $.post(underneat_ajax.ajax_url, { action: 'underneat_get_cart_details' }, function (res) {
            if (!res || !res.success || !res.data) return;

            const data = res.data;
            const $drawer = $('#cart-drawer');
            const $itemsWrap = $drawer.find('.cart-items');

            if (!$drawer.length || !$itemsWrap.length) return;

            const count = parseInt(data.count || 0);
            const subtotal = data.formatted_subtotal || '0';

            // Update header badge
            const $badge = $('.cart-badge');
            if ($badge.length) {
                if (count > 0) {
                    $badge.text(count).show();
                    $('.badge-cart').text(count).show();
                } else {
                    $badge.hide();
                    $('.badge-cart').hide();
                }
            }

            // Update subtotal (only)
            $drawer.find('.drawer-subtotal-val').text(subtotal);

            // Render items list
            if (count <= 0) {
                $itemsWrap.html('<div class="text-center p-5"><div style="font-size: 2.5rem; margin-bottom: 15px;">🛒</div><p class="text-muted">Your cart is empty</p></div>');
                return;
            }

            let html = '';
            (data.items || []).forEach(function (item) {
                html += '' +
                    '<div class="cart-item" data-id="' + item.id + '">' +
                    '  <div class="cart-item-check" style="display:flex;align-items:center;justify-content:center;">' +
                    '    <input class="drawer-item-check" type="checkbox" data-id="' + item.id + '">' +
                    '  </div>' +
                    '  <div class="cart-item-img">' +
                    '    <img src="' + item.image + '" alt="">' +
                    '  </div>' +
                    '  <div class="cart-item-info">' +
                    '    <h4 class="name">' + item.title + '</h4>' +
                    '    <div class="price-qty">' +
                    '      <span class="price">₹' + (item.formatted_price || item.price) + '</span>' +
                    '      <div class="qty-control">' +
                    '        <button class="drawer-qty-minus" type="button">-</button>' +
                    '        <span class="val">' + item.qty + '</span>' +
                    '        <button class="drawer-qty-plus" type="button">+</button>' +
                    '      </div>' +
                    '    </div>' +
                    '  </div>' +
                    '  <button class="remove-item drawer-remove-item" type="button">×</button>' +
                    '</div>';
            });
            $itemsWrap.html(html);

            underneatUpdateDrawerTotalsFromSelection();
        });
    }

    function underneatUpdateDrawerTotalsFromSelection() {
        const $drawer = $('#cart-drawer');
        if (!$drawer.length) return;

        let subtotal = 0;
        $drawer.find('.cart-item').each(function () {
            const $item = $(this);
            const checked = $item.find('.drawer-item-check').is(':checked');
            if (!checked) return;
            const qty = parseInt($item.find('.val').text()) || 0;
            const rawPrice = $item.find('.price').text().replace(/[^0-9.]/g, '');
            const price = parseFloat(rawPrice) || 0;
            subtotal += price * qty;
        });

        const shipping = (subtotal > 0 && subtotal < 999) ? 100 : 0;
        const total = subtotal + shipping;

        const formattedSubtotal = subtotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const formattedTotal = total.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        $drawer.find('.drawer-subtotal-val').text(formattedSubtotal);
        $drawer.find('.drawer-shipping-val').text('₹' + shipping.toLocaleString('en-IN'));
        $drawer.find('.drawer-total-val').text(formattedTotal);
    }

    // --- GLOBAL HEADER SYSTEM ---

    // 1. Sticky Header & Logo Scaling
    const $header = $('#site-header');
    $(window).scroll(function () {
        if ($(this).scrollTop() > 60) {
            $header.addClass('sticky');
        } else {
            $header.removeClass('sticky');
        }
    });

    // 2. Announcement Carousel
    let currentAnn = 0;
    const $annItems = $('.announcement-item');
    if ($annItems.length > 1) {
        setInterval(function () {
            $annItems.eq(currentAnn).removeClass('active');
            currentAnn = (currentAnn + 1) % $annItems.length;
            $annItems.eq(currentAnn).addClass('active');
        }, 5000);
    }

    $('.announcement-close').on('click', function () {
        $('#announcement-bar').slideUp();
    });

    // 3. Mobile Menu Toggle
    $('#mobile-menu-trigger').on('click', function () {
        $('#mobile-menu-drawer').addClass('active');
        $('body').css('overflow', 'hidden');
    });

    $('#mobile-menu-close, .mobile-menu-overlay').on('click', function () {
        $('#mobile-menu-drawer').removeClass('active');
        $('body').css('overflow', '');
    });

    // 4. Cart Drawer Toggle
    $('#cart-drawer-trigger').on('click', function (e) {
        e.preventDefault();
        $('#cart-drawer').addClass('active');
        $('body').css('overflow', 'hidden');

        underneatRefreshCartUI();
    });

    $('#cart-drawer-close, .cart-drawer-overlay').on('click', function () {
        $('#cart-drawer').removeClass('active');
        $('body').css('overflow', '');
    });

    // Cart Drawer: Quantity +/-
    $(document).on('click', '.drawer-qty-plus', function (e) {
        e.preventDefault();
        const $item = $(this).closest('.cart-item');
        const id = $item.data('id');
        let val = parseInt($item.find('.val').text());
        $.post(underneat_ajax.ajax_url, { action: 'underneat_update_cart', product_id: id, quantity: val + 1 }, function (res) {
            if (res && res.success) {
                underneatRefreshCartUI();
            }
        });
    });

    $(document).on('click', '.drawer-qty-minus', function (e) {
        e.preventDefault();
        const $item = $(this).closest('.cart-item');
        const id = $item.data('id');
        let val = parseInt($item.find('.val').text());
        if (val > 1) {
            $.post(underneat_ajax.ajax_url, { action: 'underneat_update_cart', product_id: id, quantity: val - 1 }, function (res) {
                if (res && res.success) {
                    underneatRefreshCartUI();
                }
            });
        }
    });

    $(document).on('change', '.drawer-item-check', function () {
        underneatUpdateDrawerTotalsFromSelection();
    });

    // Cart Drawer: Remove Item
    $(document).on('click', '.drawer-remove-item', function (e) {
        e.preventDefault();
        const $item = $(this).closest('.cart-item');
        const id = $item.data('id');
        $.post(underneat_ajax.ajax_url, { action: 'underneat_remove_from_cart', product_id: id }, function (res) {
            if (res && res.success) {
                underneatRefreshCartUI();
            }
        });
    });

    // 4.5 User Dropdown Interactions (Consolidated Spec)
    const $userAction = $('.user-action');
    const $userDropdown = $('.user-dropdown');
    let isMenuLocked = false;

    function closeUserDropdown() {
        isMenuLocked = false;
        $userDropdown.stop(true, true).fadeOut(200).removeClass('active');
        $('#user-menu-trigger').removeClass('menu-active');
    }

    $('#user-menu-trigger').on('click', function (e) {
        e.preventDefault();
        e.stopPropagation();

        isMenuLocked = !isMenuLocked;

        if (isMenuLocked) {
            $userDropdown.stop(true, true).fadeIn(200).addClass('active');
            $(this).addClass('menu-active');
        } else {
            closeUserDropdown();
        }
    });

    // Close when clicking any menu item
    $('.user-menu-list a').on('click', function () {
        closeUserDropdown();
    });

    // Close on click outside
    $(document).on('click', function (e) {
        if (!$(e.target).closest('.user-action').length) {
            closeUserDropdown();
        }
    });

    // Close on ESC key
    $(document).on('keydown', function (e) {
        if (e.key === "Escape") {
            closeUserDropdown();
        }
    });

    // Cart link inside dropdown
    $('#dropdown-cart-link').on('click', function (e) {
        e.preventDefault();
        isMenuClicked = false;
        $userDropdown.stop(true, true).fadeOut(200);
        $('#cart-drawer').addClass('active');
        $('body').css('overflow', 'hidden');
    });

    // 5. Mobile Submenu Toggle
    $('.mobile-nav .has-submenu > .item-link').on('click', function () {
        $(this).next('.submenu').slideToggle();
        $(this).toggleClass('open');
    });

    // --- GLOBAL ACTIONS ---

    // 1. Quick View AJAX Mockup
    $('.btn-quick-view').on('click', function (e) {
        e.preventDefault();
        const productId = $(this).data('product-id');
        alert('Quick View for Product ID: ' + productId + '\n(Professional Modal would appear here with AJAX content)');
    });

    // 2. Add to Cart AJAX (Global)
    $(document).on('click', '.btn-add-to-cart', function (e) {
        e.preventDefault();
        const $btn = $(this);
        const productId = $btn.data('product-id');

        if (!productId) return;

        $btn.text('Adding...').prop('disabled', true);

        $.ajax({
            url: underneat_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'underneat_add_to_cart',
                product_id: productId,
                quantity: 1
            },
            success: function (response) {
                if (response.success) {
                    $btn.text('Added!').addClass('success');

                    // Update Cart Badge
                    const count = response.data.cart_count;
                    $('.cart-badge').text(count).show();
                    $('.badge-cart').text(count).show();
                    $('.cart-count').text(count); // For mobile or other places

                    setTimeout(function () {
                        $btn.text('Add to Cart').removeClass('success').prop('disabled', false);
                    }, 2000);
                    if (typeof underneatRefreshCartUI === 'function') {
                        underneatRefreshCartUI();
                    }
                } else {
                    $btn.text('Add to Cart').prop('disabled', false);
                }
            },
            error: function () {
                $btn.text('Add to Cart').prop('disabled', false);
            }
        });
    });

    // --- PDP SPECIFIC ACTIONS ---

    // 4. Gallery Switcher
    $('.thumb-item').on('click', function () {
        const fullUrl = $(this).data('full');
        $('.thumb-item').removeClass('active');
        $(this).addClass('active');
        $('#main-pdp-image').attr('src', fullUrl);
    });

    // 5. Color Swatch Selector
    $('.swatch').on('click', function () {
        $('.swatch').removeClass('selected');
        $(this).addClass('selected');
        $('#selected-color-name').text($(this).data('name'));
    });

    // 6. Size Chip Selector
    $('.size-chip').on('click', function () {
        $('.size-chip').removeClass('selected');
        $(this).addClass('selected');
    });

    // 7. Quantity Control
    $('.q-plus').on('click', function () {
        let val = parseInt($('.q-val').text());
        $('.q-val').text(val + 1);
    });
    $('.q-minus').on('click', function () {
        let val = parseInt($('.q-val').text());
        if (val > 1) $('.q-val').text(val - 1);
    });

    // 8. Tabs Toggling
    $('.tab-btn').on('click', function () {
        const tabId = $(this).data('tab');
        $('.tab-btn').removeClass('active');
        $('.tab-pane').removeClass('active');

        $(this).addClass('active');
        $(`#${tabId}`).addClass('active');
    });

    function underneatShowAuthRequired() {
        const message = 'Please login first to initiate process.';
        if (!$('.un-toast-container').length) {
            $('body').append('<div class="un-toast-container"></div>');
        }
        const $toast = $(`<div class="un-toast error">${message}</div>`);
        $('.un-toast-container').append($toast);
        setTimeout(() => $toast.addClass('active'), 10);
        setTimeout(() => {
            $toast.removeClass('active');
            setTimeout(() => $toast.remove(), 300);
        }, 3000);
    }

    // 9. PDP Add to Cart Animation & Logic
    $('.btn-add-to-cart-pdp').not('.btn-wishlist-pdp').on('click', function () {
        if (!underneat_ajax || underneat_ajax.is_logged_in !== '1') {
            underneatShowAuthRequired();
            return;
        }
        const $btn = $(this);
        const productId = $btn.data('product-id') || $('input[name="product_id"]').val();
        const quantity = parseInt($('.q-val').text()) || 1;

        const originalText = $btn.text();
        $btn.text('Adding...');
        $btn.css('opacity', '0.7').prop('disabled', true);

        $.ajax({
            url: underneat_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'underneat_add_to_cart',
                product_id: productId,
                quantity: quantity
            },
            success: function (response) {
                if (response.success) {
                    $btn.text('✓ Added!');
                    $btn.css('opacity', '1');

                    // Update Cart Badge
                    const count = response.data.cart_count;
                    $('.cart-badge').text(count).show();
                    $('.badge-cart').text(count).show();

                    // Show Cart Success Modal
                    $('#modal-cart-success').addClass('active');

                    setTimeout(() => {
                        $btn.text(originalText);
                        $btn.css('background', '').prop('disabled', false);
                    }, 2000);
                    if (typeof underneatRefreshCartUI === 'function') {
                        underneatRefreshCartUI();
                    }
                } else {
                    if (response && response.data && response.data.code === 'auth_required') {
                        underneatShowAuthRequired();
                    } else if (response && response.data && response.data.message) {
                        alert(response.data.message);
                    }
                    $btn.text(originalText);
                    $btn.css('opacity', '1').prop('disabled', false);
                }
            },
            error: function () {
                $btn.text(originalText);
                $btn.css('opacity', '1').prop('disabled', false);
            }
        });
    });

    // 10. Functional Wishlist System
    const wishlistManager = {
        isLoggedIn: underneat_ajax.is_logged_in === '1',

        init: function () {
            this.bindEvents();
            this.createToastContainer();
            if (this.isLoggedIn) {
                this.syncGuestWishlist();
            } else {
                // Clear guest wishlist on page load for logged-out users only
                localStorage.removeItem('un_guest_wishlist');
            }
            this.refreshDropdown(); // Load initial state
        },

        syncGuestWishlist: function () {
            const self = this;
            const guestItems = this.getGuestItems();
            if (guestItems.length > 0) {
                $.ajax({
                    url: underneat_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'underneat_sync_wishlist',
                        product_ids: guestItems
                    },
                    success: function (response) {
                        if (response.success) {
                            localStorage.removeItem('un_guest_wishlist');
                            self.refreshDropdown();
                            self.showToast('Wishlist synced!', 'success');
                        }
                    }
                });
            }
        },

        createToastContainer: function () {
            if (!$('.un-toast-container').length) {
                $('body').append('<div class="un-toast-container"></div>');
            }
        },

        showToast: function (message, type = 'success') {
            const $toast = $(`<div class="un-toast ${type}">${message}</div>`);
            $('.un-toast-container').append($toast);

            setTimeout(() => $toast.addClass('active'), 10);

            setTimeout(() => {
                $toast.removeClass('active');
                setTimeout(() => $toast.remove(), 300);
            }, 3000);
        },

        getGuestItems: function () {
            const items = localStorage.getItem('un_guest_wishlist');
            return items ? JSON.parse(items) : [];
        },

        setGuestItems: function (items) {
            localStorage.setItem('un_guest_wishlist', JSON.stringify(items));
            this.refreshDropdown();
        },

        refreshDropdown: function () {
            const self = this;
            const $container = $('#wishlist-items-container');
            const $badge = $('.badge-wishlist');
            const $totalCountText = $('.wishlist-total-count');

            if (this.isLoggedIn) {
                // Logged-in: fetch from server
                $.ajax({
                    url: underneat_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'underneat_get_wishlist_details',
                        product_ids: []
                    },
                    success: function (response) {
                        if (response.success) {
                            const items = response.data;
                            $badge.text(items.length);
                            $totalCountText.text(items.length + ' items');
                            if (items.length > 0) {
                                $('.wishlist-icon').text('♥');
                                $('.wishlist-action').addClass('has-items');
                            } else {
                                $('.wishlist-icon').text('♡');
                                $('.wishlist-action').removeClass('has-items');
                            }
                            self.renderItems(items);
                        }
                    }
                });
            } else {
                // Guest: use localStorage (clears on page load)
                const itemIds = this.getGuestItems();
                const count = itemIds.length;
                $badge.text(count);
                $totalCountText.text(count + ' items');

                if (count > 0) {
                    $('.wishlist-icon').text('♥');
                    $('.wishlist-action').addClass('has-items');
                } else {
                    $('.wishlist-icon').text('♡');
                    $('.wishlist-action').removeClass('has-items');
                    $container.html(`
                        <div class="wishlist-empty-state text-center p-5">
                            <div class="empty-icon mb-3" style="font-size: 48px; color: #ccc;">♡</div>
                            <p class="text-muted text-center w-100">Your wishlist is empty</p>
                            <a href="${underneat_ajax.home_url}/all-products" class="btn btn-sm btn-outline-brand-pink mt-2">Start Shopping</a>
                        </div>
                    `);
                    return;
                }

                // Guest: fetch product details for each item
                const promises = itemIds.map(id => 
                    $.ajax({
                        url: underneat_ajax.ajax_url,
                        type: 'POST',
                        data: { action: 'underneat_get_wishlist_details', product_ids: [id] }
                    }).then(r => r.success && r.data && r.data[0] ? r.data[0] : null)
                );

                Promise.all(promises).then(results => {
                    const items = results.filter(Boolean);
                    self.renderItems(items);
                });
            }
        },

        renderItems: function (items) {
            const $container = $('#wishlist-items-container');
            let html = '';
            items.forEach(item => {
                html += `
                    <div class="wishlist-dropdown-item" data-id="${item.id}">
                        <div class="item-main">
                            <a href="${item.url}"><img src="${item.image}" class="item-img" alt="${item.title}"></a>
                            <div class="item-details">
                                <a href="${item.url}" class="text-decoration-none"><h4 class="item-name">${item.title}</h4></a>
                                <p class="item-meta">${item.variant || ''}</p>
                                <p class="item-price">₹${item.price}</p>
                                <p class="item-stock ${item.stock_class || ''}">${item.stock_status || ''}</p>
                            </div>
                            <span class="item-remove" data-id="${item.id}">×</span>
                        </div>
                        <button class="btn-add-to-cart-dropdown" data-id="${item.id}">Add to Cart</button>
                    </div>
                `;
            });
            $container.html(html);
        },

        bindEvents: function () {
            const self = this;

            // Toggle Dropdown
            $('#wishlist-dropdown-trigger').on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                $('#wishlist-dropdown').toggleClass('active');
            });

            // Close on outside click
            $(document).on('click', function (e) {
                if (!$(e.target).closest('#wishlist-trigger-container').length) {
                    $('#wishlist-dropdown').removeClass('active');
                }
            });

            // Close on ESC
            $(document).on('keydown', function (e) {
                if (e.key === "Escape") $('#wishlist-dropdown').removeClass('active');
            });

            // Dual Action Grid Buttons
            $(document).on('click', '.btn-add-to-cart-grid', function (e) {
                e.preventDefault();
                const $btn = $(this);
                const productId = parseInt($btn.data('product-id'));
                if (!productId) return;

                const originalText = $btn.text();
                $btn.text('Adding...').prop('disabled', true);

                $.ajax({
                    url: underneat_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'underneat_add_to_cart',
                        product_id: productId,
                        quantity: 1
                    },
                    success: function (response) {
                        if (response && response.success) {
                            const count = response.data.cart_count;
                            $('.cart-badge').text(count).show();
                            $('.badge-cart').text(count).show();
                            $btn.text('✓ Added').addClass('added');
                            self.showToast('Added to Cart!', 'success');
                            if (typeof underneatRefreshCartUI === 'function') {
                                underneatRefreshCartUI();
                            }
                            setTimeout(() => {
                                $btn.text(originalText).removeClass('added').prop('disabled', false);
                            }, 1500);
                        } else {
                            $btn.text(originalText).prop('disabled', false);
                            const msg = response && response.data && response.data.message ? response.data.message : 'Unable to add to cart.';
                            self.showToast(msg, 'info');
                        }
                    },
                    error: function () {
                        $btn.text(originalText).prop('disabled', false);
                        self.showToast('Unable to add to cart.', 'info');
                    }
                });
            });

            // Dropdown Add to Cart
            $(document).on('click', '.btn-add-to-cart-dropdown', function (e) {
                e.preventDefault();
                const $btn = $(this);
                const productId = parseInt($btn.data('id'));
                if (!productId) return;
                const originalText = $btn.text();
                $btn.html('<span class="spinner-border spinner-border-sm"></span> Adding...').prop('disabled', true);

                $.ajax({
                    url: underneat_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'underneat_add_to_cart',
                        product_id: productId,
                        quantity: 1
                    },
                    success: function (response) {
                        if (response && response.success) {
                            const count = response.data.cart_count;
                            $('.cart-badge').text(count).show();
                            $('.badge-cart').text(count).show();
                            self.showToast('Added to Cart!', 'success');
                            $btn.text('✓ Added').css('background', '#51CF66');
                            if (typeof underneatRefreshCartUI === 'function') {
                                underneatRefreshCartUI();
                            }

                            setTimeout(() => {
                                $btn.text(originalText).css('background', '').prop('disabled', false);
                            }, 1500);
                        } else {
                            $btn.text(originalText).css('background', '').prop('disabled', false);
                            const msg = response && response.data && response.data.message ? response.data.message : 'Unable to add to cart.';
                            self.showToast(msg, 'info');
                        }
                    },
                    error: function () {
                        $btn.text(originalText).css('background', '').prop('disabled', false);
                        self.showToast('Unable to add to cart.', 'info');
                    }
                });
            });

            // Global Wishlist Toggle (Main Logic)
            $(document).on('click', '.wishlist-btn, .btn-wishlist-pdp, .btn-wishlist-grid', function (e) {
                e.preventDefault();
                const $btn = $(this);
                const productId = parseInt($btn.data('product-id'));

                if (!productId) return;

                if (self.isLoggedIn) {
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
                                const added = response.data.added;
                                if (added) {
                                    $btn.addClass('active').find('.icon-heart').text('Added to Wishlist');
                                    if ($btn.hasClass('btn-wishlist-grid')) $btn.html('<span class="icon-heart">Added to Wishlist</span>');
                                    $('#modal-wishlist-success').addClass('active');
                                    self.showToast('Added to Wishlist!', 'success');
                                } else {
                                    $btn.removeClass('active').find('.icon-heart').text('Add to Wishlist');
                                    if ($btn.hasClass('btn-wishlist-grid')) $btn.html('<span class="icon-heart">Add to Wishlist</span>');
                                    self.showToast('Removed from Wishlist', 'info');
                                }
                                self.refreshDropdown();
                            } else {
                                if (response.data.code === 'auth_required') {
                                    self.showToast(response.data.message, 'info');
                                    $('#modal-auth-required').addClass('active');
                                }
                            }
                        },
                        complete: function () { $btn.prop('disabled', false); }
                    });
                } else {
                    // Guest Logic (localStorage)
                    let items = self.getGuestItems();
                    const index = items.indexOf(productId);

                    if (index === -1) {
                        items.unshift(productId); // Add to top
                        $btn.addClass('active');
                        // Change text to 'Added to Wishlist' for guests
                        $btn.find('.icon-heart').text('Added to Wishlist');
                        if ($btn.hasClass('btn-wishlist-grid')) $btn.html('<span class="icon-heart">Added to Wishlist</span>');
                        $('#modal-wishlist-success').addClass('active');
                        self.showToast('Added to Wishlist!', 'success');
                    } else {
                        items.splice(index, 1);
                        $btn.removeClass('active');
                        // Revert text to original for guests
                        $btn.find('.icon-heart').text('Add to Wishlist');
                        if ($btn.hasClass('btn-wishlist-grid')) $btn.html('<span class="icon-heart">Add to Wishlist</span>');
                        self.showToast('Removed from Wishlist', 'info');
                    }
                    self.setGuestItems(items);
                    self.refreshDropdown(); // Ensure wishlist dropdown updates for guests
                }
            });

            // Remove from inside dropdown
            $(document).on('click', '.item-remove', function () {
                const id = parseInt($(this).data('id'));
                const $row = $(this).closest('.wishlist-dropdown-item');

                $row.css('transform', 'translateX(100%)').css('opacity', '0');

                setTimeout(() => {
                    if (self.isLoggedIn) {
                        $.post(underneat_ajax.ajax_url, { action: 'underneat_toggle_wishlist', product_id: id }, () => self.refreshDropdown());
                    } else {
                        let items = self.getGuestItems();
                        items = items.filter(item => item !== id);
                        self.setGuestItems(items);
                    }
                }, 300);
            });

            // Move to Wishlist (Cart Page)
            $(document).on('click', '.btn-wishlist-cart', function (e) {
                e.preventDefault();
                const $btn = $(this);
                const productId = $btn.data('product-id');

                if (!productId) return;

                // 1. Toggle Wishlist
                if (self.isLoggedIn) {
                    $.ajax({
                        url: underneat_ajax.ajax_url,
                        type: 'POST',
                        data: {
                            action: 'underneat_toggle_wishlist',
                            product_id: productId
                        },
                        success: function (response) {
                            // 2. Remove from Cart
                            $.post(underneat_ajax.ajax_url, {
                                action: 'underneat_remove_from_cart',
                                product_id: productId
                            }, function (res) {
                                if (res.success) {
                                    location.reload();
                                }
                            });
                        }
                    });
                } else {
                    // Guest Logic
                    let items = self.getGuestItems();
                    if (!items.includes(productId)) {
                        items.unshift(productId);
                        self.setGuestItems(items);
                    }

                    // Remove from cart
                    $.post(underneat_ajax.ajax_url, {
                        action: 'underneat_remove_from_cart',
                        product_id: productId
                    }, function (res) {
                        if (res.success) {
                            location.reload();
                        }
                    });
                }
            });
        }
    };

    wishlistManager.init();

    // Auto-sync guest wishlist when login state changes (AJAX login or periodic check)
    let lastLoginState = underneat_ajax.is_logged_in;
    setInterval(() => {
        const currentLoginState = underneat_ajax.is_logged_in;
        if (lastLoginState !== currentLoginState) {
            lastLoginState = currentLoginState;
            if (currentLoginState === '1') {
                wishlistManager.syncGuestWishlist();
            }
        }
    }, 1000);

    // If any AJAX login occurs, try to detect and sync
    $(document).ajaxSuccess(function(event, xhr, settings) {
        if (settings.url && settings.url.indexOf('admin-ajax.php') !== -1) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response && response.data && response.data.loggedIn) {
                    wishlistManager.syncGuestWishlist();
                }
            } catch (e) {}
        }
    });

    // 11. Buy It Now System
    const buyNowManager = {
        context: {
            productId: null,
            quantity: 1
        },

        init: function () {
            this.bindEvents();
        },

        bindEvents: function () {
            const self = this;

            // Open Modal
            $(document).on('click', '.btn-buy-now', function (e) {
                e.preventDefault();
                if (!underneat_ajax || underneat_ajax.is_logged_in !== '1') {
                    underneatShowAuthRequired();
                    return;
                }
                const $btn = $(this);

                // Determine details based on context (PDP vs Grid)
                let productId, quantity = 1;

                if ($btn.closest('.product-info-panel').length) {
                    // We are on PDP
                    productId = $btn.data('product-id') || $('input[name="product_id"]').val();
                    quantity = parseInt($('.q-val').text()) || 1;
                    // Note: In a full implementation, we'd validate size/color selection here
                } else {
                    // Grid / Card
                    productId = $btn.data('product-id');
                }

                if (!productId) {
                    // Fallback try to find sibling add to cart
                    productId = $btn.siblings('.btn-add-to-cart-pdp').data('product-id');
                }

                if (!productId) return;

                self.context.productId = productId;
                self.context.quantity = quantity;

                $('#modal-payment-selection').addClass('active');
            });

            // Handle Payment Selection
            $(document).on('click', '.payment-option-btn', function (e) {
                if (window.underneat_cart_checkout) {
                    return;
                }
                const paymentMethod = $(this).data('payment'); // cod, card, esewa, khalti
                self.processBuyNow(paymentMethod);
            });
        },

        processBuyNow: function (paymentMethod) {
            const self = this;
            const $modalContent = $('#modal-payment-selection .un-modal-content');
            const originalContent = $modalContent.html();

            // Show loading state
            $modalContent.html('<div class="text-center p-5"><h3>Processing...</h3><div class="spinner-border text-brand-pink" role="status"></div></div>');

            $.ajax({
                url: underneat_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'underneat_add_to_cart',
                    product_id: self.context.productId,
                    quantity: self.context.quantity
                },
                success: function (response) {
                    if (response.success) {
                        // COD from PDP: place COD order immediately (adds to previous orders) and show success modal.
                        if (paymentMethod === 'cod') {
                            if (!underneat_ajax || underneat_ajax.is_logged_in !== '1') {
                                alert('Please login to place a Cash on Delivery order.');
                                window.location.href = underneat_ajax && underneat_ajax.home_url ? underneat_ajax.home_url : '/';
                                return;
                            }

                            $.ajax({
                                url: underneat_ajax.ajax_url,
                                type: 'POST',
                                data: {
                                    action: 'underneat_cod_place_order',
                                    nonce: underneat_ajax.cod_place_order_nonce,
                                    product_ids: [parseInt(self.context.productId)]
                                },
                                success: function (res) {
                                    if (res && res.success) {
                                        $('.un-modal').removeClass('active');

                                        if (typeof underneatRefreshCartUI === 'function') {
                                            underneatRefreshCartUI();
                                        }

                                        const orderNo = res.data && res.data.order_number ? res.data.order_number : '';
                                        if (orderNo) {
                                            $('#underneat-success-sub').text('Your order #' + orderNo + ' has been placed successfully.');
                                        }
                                        $('#underneat-payment-success-modal').fadeIn(150);
                                        $('body').css('overflow', 'hidden');
                                        return;
                                    }

                                    const msg = res && res.data && res.data.message ? res.data.message : 'Unable to place COD order.';
                                    alert(msg);
                                    $modalContent.html(originalContent);
                                },
                                error: function () {
                                    alert('Unable to place COD order. Please try again.');
                                    $modalContent.html(originalContent);
                                }
                            });

                            return;
                        }

                        // Other methods: redirect to checkout
                        window.location.href = underneat_ajax.checkout_url || '/checkout';
                    } else {
                        if (response && response.data && response.data.code === 'auth_required') {
                            underneatShowAuthRequired();
                        } else {
                            alert('Could not add to cart. Please try again.');
                        }
                        $modalContent.html(originalContent);
                    }
                },
                error: function () {
                    alert('Error processing request.');
                    $modalContent.html(originalContent);
                }
            });
        }
    };

    buyNowManager.init();

    // Modal Close Events
    $('.un-modal-close, .un-modal-overlay').on('click', function () {
        $('.un-modal').removeClass('active');
    });

    // --- SEARCH SYSTEM ---

    const $searchInput = $('#global-search');
    const $searchAutocomplete = $('#search-autocomplete');
    let searchTimeout;

    $searchInput.on('keydown', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            return false;
        }
    });

    $searchInput.on('input', function () {
        const query = $(this).val();

        clearTimeout(searchTimeout);

        if (query.length < 2) {
            $searchAutocomplete.removeClass('active').empty();
            return;
        }

        searchTimeout = setTimeout(function () {
            // 1. Update Autocomplete
            $.ajax({
                url: underneat_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'underneat_search',
                    query: query
                },
                success: function (response) {
                    if (response.success && response.data.length > 0) {
                        let html = '';
                        response.data.forEach(function (item) {
                            html += `
                                <a href="${item.url}" class="autocomplete-item">
                                    <img src="${item.thumb || 'https://placehold.co/50x50'}" alt="${item.title}">
                                    <div class="item-info">
                                        <span class="title">${item.title}</span>
                                    </div>
                                </a>
                            `;
                        });
                        $searchAutocomplete.addClass('active').html(html);
                    } else {
                        $searchAutocomplete.addClass('active').html('<div class="no-results">No products found</div>');
                    }
                }
            });

            // 2. Update Live Grid (if on collection page)
            const $gridLayout = $('.grid-layout');
            if ($gridLayout.length > 0) {
                $.ajax({
                    url: underneat_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'underneat_search_grid',
                        query: query
                    },
                    beforeSend: function () {
                        //$gridLayout.css('opacity', '0.5'); // Optional visual feedback
                    },
                    success: function (html) {
                        $gridLayout.html(html);
                        $gridLayout.css('opacity', '1');
                    }
                });
            }
        }, 300);
    });

    // Hide autocomplete on click outside
    $(document).on('click', function (e) {
        if (!$(e.target).closest('.search-container').length) {
            $searchAutocomplete.removeClass('active');
        }
    });

    // --- COLLECTION PAGE INTERACTIONS ---

    // Toggle Mobile Filter Drawer
    $('.mobile-filter-trigger').on('click', function () {
        $('#mobile-filter-drawer').addClass('active');
        $('body').css('overflow', 'hidden');
    });

    $('.close-drawer, .drawer-overlay').on('click', function () {
        $('#mobile-filter-drawer').removeClass('active');
        $('body').css('overflow', '');
    });

    // Collapsible Filter Groups
    $('.filter-title').on('click', function () {
        const $group = $(this).parent();
        $group.find('.filter-content').slideToggle();
        $(this).find('.toggle-icon').toggleClass('collapsed');
    });

    // Price Slider Value Display
    $('.price-slider').on('input', function () {
        const val = $(this).val();
        $(this).next('.price-values').text(`₹0 - ₹${parseInt(val).toLocaleString()}`);
    });

    // Instant Active State Switching
    $('.nav-menu .menu-item a').on('click', function () {
        $('.nav-menu .menu-item').removeClass('active');
        $(this).parent('.menu-item').addClass('active');
    });
});
