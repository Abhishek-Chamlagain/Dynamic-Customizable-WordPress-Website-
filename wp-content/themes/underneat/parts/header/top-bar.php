<?php
/**
 * Header Top Bar Component
 */
?>
<div class="top-bar">
    <div class="container top-bar-inner">

        <!-- Search Left -->
        <div class="top-bar-left">
            <div class="search-container">
                <i class="icon-search">🔍</i>
                <input type="text" placeholder="Search Underneat..." class="search-input" id="global-search">
                <div class="search-autocomplete" id="search-autocomplete">
                    <!-- Results via JS -->
                </div>
            </div>
        </div>

        <!-- Center Logo -->
        <div class="top-bar-center">
            <a href="<?php echo home_url(); ?>" class="site-logo" style="text-align: justify;">
                <span class="under">UNDER</span><span class="neat">NEAT</span>
            </a>
        </div>

        <!-- Right Actions -->
        <div class="top-bar-right">
            <div class="header-actions header-right">
                <div class="action-item user-action">
                    <a href="<?php echo is_user_logged_in() ? home_url('/my-account') : wp_login_url(); ?>"
                        class="action-link header-item" id="user-menu-trigger">
                        <span class="icon">👤</span>
                        <span class="text hide-mobile">My UnderClub</span>
                    </a>
                    <div class="user-dropdown login-dropdown">
                        <?php if (is_user_logged_in()):
                            $current_user = wp_get_current_user();
                            $user_name = $current_user->display_name ?: $current_user->user_login;
                            ?>
                            <div class="user-dropdown-header premium-header">
                                <div class="user-avatar">
                                    <?php echo get_avatar($current_user->ID, 36); ?>
                                </div>
                                <div class="user-info">
                                    <span class="greeting">Hello,</span>
                                    <span class="name"><?php echo esc_html($user_name); ?></span>
                                </div>
                            </div>
                            <ul class="user-menu-list consolidated-menu">
                                <li>
                                    <a href="<?php echo home_url('/my-account/profile'); ?>" class="menu-item-link">
                                        <i class="menu-icon">👤</i>
                                        <span class="menu-text">Profile</span>
                                    </a>
                                </li>
                                <li class="divider-item"></li>
                                <li>
                                    <a href="<?php echo home_url('/my-account/orders'); ?>" class="menu-item-link">
                                        <i class="menu-icon">📦</i>
                                        <span class="menu-text">Previous Orders</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo home_url('/cart'); ?>" class="menu-item-link"
                                        id="dropdown-cart-link">
                                        <i class="menu-icon">🛒</i>
                                        <span class="menu-text">Cart</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo home_url('/my-account/wishlist'); ?>" class="menu-item-link">
                                        <i class="menu-icon wishlist-icon">
                                            <?php echo underneat_get_wishlist_count() > 0 ? '♥' : '♡'; ?>
                                        </i>
                                        <span class="menu-text">Wishlist</span>
                                    </a>
                                </li>
                                <li class="divider-item"></li>
                                <li>
                                    <a href="<?php echo wp_logout_url(home_url()); ?>" class="logout-link menu-item-link">
                                        <i class="menu-icon">🚪</i>
                                        <span class="menu-text">Logout</span>
                                    </a>
                                </li>
                            </ul>
                        <?php else: ?>
                            <div class="premium-login-ui spec-layout">
                                <div class="login-header-logo">UNDERNEAT</div>
                                <h3 class="login-title">Sign in</h3>
                                <p class="login-subtitle">Sign in or create an account</p>

                                <div class="login-divider">
                                    <span>or</span>
                                </div>

                                <div class="social-login-stack">
                                    <a href="<?php echo wp_login_url(); ?>" class="btn-social btn-brand-shop">Continue with
                                        shop</a>
                                    <a href="<?php echo wp_login_url(); ?>" class="btn-social btn-google">
                                        <span class="google-icon">
                                            <svg width="20" height="20" viewBox="0 0 48 48">
                                                <path fill="#EA4335"
                                                    d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" />
                                                <path fill="#4285F4"
                                                    d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z" />
                                                <path fill="#FBBC05"
                                                    d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z" />
                                                <path fill="#34A853"
                                                    d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" />
                                                <path fill="none" d="M0 0h48v48H0z" />
                                            </svg>
                                        </span>
                                        Continue with Google
                                    </a>
                                </div>

                                <form action="<?php echo esc_url(site_url('wp-login.php', 'login_post')); ?>" method="post"
                                    class="email-login-form">
                                    <div class="input-group">
                                        <input type="email" name="log" placeholder="Email" class="login-email-input"
                                            required>
                                    </div>
                                    <button type="submit" class="btn-login-continue">Continue</button>
                                </form>

                                <div class="login-footer-links">
                                    <p>Don't have an account? <a href="<?php echo wp_registration_url(); ?>">Create an
                                            account</a></p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="action-item wishlist-action wishlist-container" id="wishlist-trigger-container">
                    <a href="<?php echo home_url('/my-account/wishlist'); ?>" class="action-link header-item"
                        id="wishlist-dropdown-trigger">
                        <div class="wishlist-icon-wrapper icon-wrapper">
                            <span
                                class="icon wishlist-icon"><?php echo underneat_get_wishlist_count() > 0 ? '♥' : '♡'; ?></span>
                            <span class="menu-badge badge-wishlist header-badge badge">
                                <?php echo underneat_get_wishlist_count(); ?>
                            </span>
                        </div>
                        <span class="text label-text hide-mobile">Wishlist</span>
                    </a>

                    <!-- Wishlist Dropdown -->
                    <div class="wishlist-dropdown" id="wishlist-dropdown">
                        <div class="wishlist-dropdown-header d-flex justify-content-between align-items-center">
                            <span class="fw-bold">My Wishlist</span>
                        </div>
                        <div class="wishlist-dropdown-body custom-scrollbar" id="wishlist-items-container">
                            <!-- Items populated by JS -->
                            <div class="wishlist-empty-state text-center p-5">
                                <div class="empty-icon mb-3" style="font-size: 48px; color: #ccc;">♡</div>
                                <p class="text-muted">Your wishlist is empty</p>
                                <a href="<?php echo home_url('/all-products'); ?>"
                                    class="btn btn-sm btn-outline-brand-pink mt-2">Start Shopping</a>
                            </div>
                        </div>
                        <div class="wishlist-dropdown-footer">
                            <a href="<?php echo home_url('/my-account/wishlist'); ?>"
                                class="btn-view-full-wishlist">View Full Wishlist</a>
                        </div>
                    </div>
                </div>

                <div class="action-item cart-action cart-container">
                    <a href="#" class="action-link header-item" id="cart-drawer-trigger">
                        <div class="cart-icon-wrapper icon-wrapper">
                            <span class="icon">🛒</span>
                            <?php
                            $cart = function_exists('underneat_get_cart') ? underneat_get_cart() : (isset($_SESSION['underneat_cart']) ? $_SESSION['underneat_cart'] : []);
                            $cart_count = is_array($cart) ? array_sum($cart) : 0;
                            ?>
                            <span class="cart-badge header-badge badge" <?php echo $cart_count > 0 ? '' : 'style="display:none;"'; ?>>
                                <?php echo $cart_count; ?>
                            </span>
                        </div>
                        <span class="text label-text hide-mobile">Cart</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('global-search');
        if (searchInput) {
            searchInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    const query = this.value.trim();
                    if (query) {
                        window.location.href = '<?php echo home_url("/all-products?s="); ?>' + encodeURIComponent(query);
                    }
                }
            });
        }

        // Also support clicking the search icon
        const searchIcon = document.querySelector('.icon-search');
        if (searchIcon && searchInput) {
            searchIcon.addEventListener('click', function () {
                const query = searchInput.value.trim();
                if (query) {
                    window.location.href = '<?php echo home_url("/all-products?s="); ?>' + encodeURIComponent(query);
                }
            });
            searchIcon.style.cursor = 'pointer';
        }
    });
</script>