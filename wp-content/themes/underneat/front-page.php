<?php
/**
 * Front Page Template
 */

get_header(); ?>

<main id="main" class="site-main">

    <!-- Hero Slider Placeholder -->
    <section class="hero-section">
        <!-- Banner components would go here -->
    </section>

    <!-- New Arrivals Product Grid -->
    <section class="product-grid-section" id="products">
        <div class="section-header">
            <h2 class="section-title">
                <?php
                $curr_id = get_queried_object_id();
                $curr_title = get_the_title($curr_id);

                // Fallback for generic or missing titles
                if (empty($curr_title) || strpos(strtolower($curr_title), 'hello world') !== false || $curr_title === 'Sample Page') {
                    echo "New Arrivals";
                } else {
                    echo esc_html($curr_title);
                }
                ?>
            </h2>
            <div class="filter-sort">
                <button class="mobile-filter-trigger filter-btn"><i class="icon-filter"></i> Filter</button>
                <?php $active_sort = isset($_GET['sort']) ? sanitize_text_field($_GET['sort']) : 'newest'; ?>
                <select class="sort-dropdown"
                    onchange="window.location.href = '<?php echo add_query_arg('sort', '', home_url('/')); ?>&sort=' + this.value">
                    <option value="newest" <?php selected($active_sort, 'newest'); ?>>Newest</option>
                    <option value="price-low" <?php selected($active_sort, 'price-low'); ?>>Price: Low to High</option>
                    <option value="price-high" <?php selected($active_sort, 'price-high'); ?>>Price: High to Low
                    </option>
                </select>
            </div>
        </div>

        <div class="grid-layout">
            <?php
            // Get filter params from URL
            $active_cat = isset($_GET['pcat']) ? sanitize_text_field($_GET['pcat']) : '';
            $active_compression = isset($_GET['compression']) ? sanitize_text_field($_GET['compression']) : '';
            $active_max_price = isset($_GET['max_price']) ? intval($_GET['max_price']) : 5000;
            $active_color = isset($_GET['pcolor']) ? sanitize_text_field($_GET['pcolor']) : '';

            $args = [
                'post_type' => 'product',
                'posts_per_page' => 16,
                'meta_query' => [
                    [
                        'key' => '_is_new_arrival',
                        'value' => 'yes',
                        'compare' => '='
                    ]
                ],
                'tax_query' => []
            ];

            // Dynamic Filter Application
            if ($active_cat) {
                $args['tax_query'][] = ['taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $active_cat];
            }
            if ($active_compression) {
                $args['meta_query'][] = ['key' => '_compression_level', 'value' => $active_compression];
            }
            if ($active_max_price < 5000) {
                $args['meta_query'][] = ['key' => '_price', 'value' => $active_max_price, 'type' => 'numeric', 'compare' => '<='];
            }
            if ($active_color) {
                $args['meta_query'][] = ['key' => '_color_variants', 'value' => $active_color, 'compare' => 'LIKE'];
            }

            // Sorting logic
            switch ($active_sort) {
                case 'price-low':
                    $args['orderby'] = 'meta_value_num';
                    $args['meta_key'] = '_price';
                    $args['order'] = 'ASC';
                    break;
                case 'price-high':
                    $args['orderby'] = 'meta_value_num';
                    $args['meta_key'] = '_price';
                    $args['order'] = 'DESC';
                    break;
                default:
                    $args['orderby'] = 'date';
                    $args['order'] = 'DESC';
                    break;
            }

            $loop = new WP_Query($args);

            if ($loop->have_posts()):
                while ($loop->have_posts()):
                    $loop->the_post();
                    $p_id = get_the_ID();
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

                            <a href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()): ?>
                                    <?php the_post_thumbnail('large'); ?>
                                <?php else: ?>
                                    <img src="https://placehold.co/600x800?text=UNDERNEAT" alt="<?php the_title(); ?>">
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
                            <h3 class="product-name"><?php the_title(); ?></h3>
                            <div class="product-price">
                                <?php if ($regular_price && $regular_price > $price): ?>
                                    <span class="sale-price">₹<?php echo number_format($price); ?></span>
                                    <del class="regular-price">₹<?php echo number_format($regular_price); ?></del>
                                <?php else: ?>
                                    ₹<?php echo number_format($price ?: 0); ?>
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
                                // Ensure sizes is an array (handle case where user might have saved as comma string)
                                if (!is_array($sizes)) {
                                    $sizes = explode(',', $sizes);
                                }
                                ?>
                                <div class="size-indicators">
                                    <?php foreach (array_slice($sizes, 0, 4) as $size): ?>
                                        <span><?php echo esc_html(trim($size)); ?></span>
                                    <?php endforeach; ?>
                                    <?php if (count($sizes) > 4): ?>
                                        <span class="more">+<?php echo count($sizes) - 4; ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <div class="product-actions">
                                <button class="btn-add-to-cart-grid" data-product-id="<?php echo $p_id; ?>">Add to Cart</button>
                                <button
                                    class="btn-wishlist-pdp btn-wishlist-grid <?php echo underneat_is_in_wishlist($p_id) ? 'active' : ''; ?>"
                                    data-product-id="<?php echo $p_id; ?>">
                                    <span class="icon-heart"><?php echo underneat_is_in_wishlist($p_id) ? '♥' : '♡'; ?></span>
                                    Add to Wishlist
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php
                endwhile;
            else:
                echo '<p>No new arrivals found. Please click "Seed Full Catalog" in the admin dashboard notice.</p>';
            endif;
            wp_reset_query();
            ?>


        </div>
    </section>

</main>

<div class="mobile-filter-drawer" id="mobile-filter-drawer">
    <div class="drawer-overlay"></div>
    <div class="drawer-content">
        <div class="drawer-header">
            <h3>Filter Arrivals</h3>
            <button class="close-drawer">×</button>
        </div>
        <div class="drawer-body">
            <?php include get_template_directory() . '/parts/filters.php'; ?>
        </div>
        <div class="drawer-footer">
            <a href="<?php echo home_url('/'); ?>" class="btn-secondary clear-all">Clear All</a>
            <button class="btn-primary apply-filters"
                onclick="document.querySelector('#mobile-filter-drawer #filter-form').submit()">Apply Filters</button>
        </div>
    </div>
</div>

<?php get_footer(); ?>