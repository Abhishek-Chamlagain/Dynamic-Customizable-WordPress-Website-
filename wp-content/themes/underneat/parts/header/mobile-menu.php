<?php
/**
 * Mobile Menu Component
 */
?>
<div class="mobile-menu-drawer" id="mobile-menu-drawer">
    <div class="mobile-menu-overlay"></div>
    <div class="mobile-menu-content">
        <div class="mobile-menu-header">
            <div class="mobile-logo">
                <span class="under">UNDER</span><span class="neat">NEAT</span>
            </div>
            <button class="menu-close" id="mobile-menu-close">×</button>
        </div>

        <div class="mobile-search">
            <div class="search-container">
                <i class="icon-search">🔍</i>
                <input type="text" placeholder="Search products..." class="mobile-search-input">
            </div>
        </div>

        <nav class="mobile-nav">
            <ul class="mobile-menu-items">
                <li class="has-submenu">
                    <div class="item-link">All Shapewear <span>›</span></div>
                    <ul class="submenu">
                        <li><a href="#">Bodysuits</a></li>
                        <li><a href="#">Briefs</a></li>
                        <li><a href="#">Biker Shorts</a></li>
                    </ul>
                </li>
                <li><a href="<?php echo home_url('/kushas-top-picks'); ?>">Top Picks</a></li>
                <li class="highlight"><a href="<?php echo home_url('/valentine-collection'); ?>">Valentine Collection
                        💖</a></li>
                <li><a href="<?php echo home_url('/new-arrivals'); ?>">New Arrivals</a></li>
                <li><a href="<?php echo home_url('/all-products'); ?>">All Products</a></li>
                <li class="mobile-wishlist-item">
                    <a href="<?php echo home_url('/my-account/wishlist'); ?>"
                        class="d-flex justify-content-between align-items-center">
                        <span>Wishlist <span
                                class="wishlist-icon"><?php echo underneat_get_wishlist_count() > 0 ? '♥' : '♡'; ?></span></span>
                        <span class="badge-wishlist badge bg-brand-pink text-white rounded-pill" <?php echo underneat_get_wishlist_count() === 0 ? 'style="display:none;"' : ''; ?>>
                            <?php echo underneat_get_wishlist_count(); ?>
                        </span>
                    </a>
                </li>
                <li><a href="<?php echo home_url('/blogs'); ?>">Blog</a></li>
            </ul>
        </nav>

        <div class="mobile-menu-footer">
            <button class="btn-login-mobile">Login / Sign Up</button>
            <div class="mobile-socials">
                <!-- Social links -->
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mobileSearchInput = document.querySelector('.mobile-search-input');
        if (mobileSearchInput) {
            mobileSearchInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    const query = this.value.trim();
                    if (query) {
                        window.location.href = '<?php echo home_url("/all-products?s="); ?>' + encodeURIComponent(query);
                    }
                }
            });
        }
    });
</script>