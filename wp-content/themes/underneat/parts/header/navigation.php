<?php
/**
 * Main Navigation Component
 */
?>
<nav class="main-navigation" id="sticky-nav">
    <div class="container nav-inner">
        <ul class="nav-menu">
            <li id="menu-item-shapewear" class="menu-item <?php echo is_page('all-products') ? 'active' : ''; ?>">
                <a href="<?php echo home_url('/all-products'); ?>">All Shapewear <span
                        class="badge badge-curated">Curated</span></a>
            </li>
            <li id="menu-item-top-picks" class="menu-item <?php echo is_page('kushas-top-picks') ? 'active' : ''; ?>">
                <a href="<?php echo home_url('/kushas-top-picks'); ?>">Underwoman's Top Picks</a>
            </li>
            <li id="menu-item-valentine"
                class="menu-item highlight <?php echo is_page('valentine-collection') ? 'active' : ''; ?>">
                <a href="<?php echo home_url('/valentine-collection'); ?>">Valentine Collection <span
                        class="badge badge-pink">💕</span></a>
            </li>
            <li id="menu-item-new-arrivals" class="menu-item <?php echo is_page('new-arrivals') ? 'active' : ''; ?>">
                <a href="<?php echo home_url('/new-arrivals'); ?>">New Arrivals <span
                        class="badge badge-green">New</span></a>
            </li>
            <li id="menu-item-all-products" class="menu-item <?php echo is_page('all-products') ? 'active' : ''; ?>">
                <a href="<?php echo home_url('/all-products'); ?>">All Products</a>
            </li>
            <li id="menu-item-blogs"
                class="menu-item <?php echo (is_page(['blogs', 'blog', 'our-story']) || strpos($_SERVER['REQUEST_URI'], '/blogs') !== false) ? 'active' : ''; ?>">
                <a href="<?php echo home_url('/blogs'); ?>">Blog</a>
            </li>
        </ul>
    </div>
</nav>