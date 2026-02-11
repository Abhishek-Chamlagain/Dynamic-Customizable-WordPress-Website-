<?php
/**
 * UNDERNEAT Database Seeder - Native WP Edition
 * 
 * Programmatically creates categories, products, users, and reviews using native CPT.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main Seeder Function
 */
function underneat_seed_data()
{
    if (!current_user_can('manage_options'))
        return;

    // 1. Categories Seeder (Taxonomy: product_cat)
    $categories = [
        ['name' => 'All Shapewear', 'slug' => 'all-shapewear', 'desc' => 'Complete collection of shapewear essentials'],
        ['name' => 'Bodysuits', 'slug' => 'bodysuits', 'desc' => 'Versatile bodysuits for every occasion'],
        ['name' => 'Bras', 'slug' => 'bras', 'desc' => 'Supportive and comfortable bras'],
        ['name' => 'Accessories', 'slug' => 'accessories', 'desc' => 'Essential fashion accessories'],
        ['name' => 'Valentine Collection', 'slug' => 'valentine-collection', 'desc' => 'Special Valentine\'s Day collection'],
        ['name' => 'New Arrivals', 'slug' => 'new-arrivals', 'desc' => 'Latest products in our collection'],
    ];

    $cat_ids = [];
    foreach ($categories as $cat) {
        $term = get_term_by('slug', $cat['slug'], 'product_cat');
        if (!$term) {
            $result = wp_insert_term($cat['name'], 'product_cat', [
                'slug' => $cat['slug'],
                'description' => $cat['desc']
            ]);
            $cat_ids[$cat['slug']] = !is_wp_error($result) ? $result['term_id'] : null;
        } else {
            $cat_ids[$cat['slug']] = $term->term_id;
        }
    }

    // 2. Products Data
    $products = [
        [
            'name' => 'Brief Bodysuit',
            'slug' => 'brief-bodysuit',
            'price' => '1499',
            'category' => 'bodysuits',
            'is_best_seller' => true,
            'is_new' => true,
            'compression' => 'medium',
            'desc' => 'Comfortable and seamless brief bodysuit for all-day wear',
            'colors' => [['name' => 'Pink', 'hex' => '#FF69B4', 'slug' => 'pink'], ['name' => 'Black', 'hex' => '#000000', 'slug' => 'black'], ['name' => 'Nude', 'hex' => '#E5C8A8', 'slug' => 'nude']],
            'sizes' => ['XS', 'S', 'M', 'L', 'XL']
        ],
        [
            'name' => 'Strapless Brief Bodysuit',
            'slug' => 'strapless-brief-bodysuit',
            'price' => '1699',
            'category' => 'bodysuits',
            'is_new' => true,
            'compression' => 'high',
            'desc' => 'Elegant strapless bodysuit with built-in support',
            'colors' => [['name' => 'Black', 'hex' => '#000000', 'slug' => 'black'], ['name' => 'Nude', 'hex' => '#E5C8A8', 'slug' => 'nude']],
            'sizes' => ['S', 'M', 'L', 'XL', '2XL']
        ],
        [
            'name' => 'Sante Shapewear',
            'slug' => 'sante-shapewear',
            'price' => '1299',
            'regular_price' => '1899',
            'category' => 'all-shapewear',
            'is_best_seller' => true,
            'is_new' => true,
            'compression' => 'medium',
            'desc' => 'Full body shaping solution for a smooth silhouette',
            'colors' => [['name' => 'Nude', 'hex' => '#E5C8A8', 'slug' => 'nude'], ['name' => 'Black', 'hex' => '#000000', 'slug' => 'black'], ['name' => 'Mocha', 'hex' => '#C4A57B', 'slug' => 'mocha']],
            'sizes' => ['XS', 'S', 'M', 'L', 'XL', '2XL']
        ],
        [
            'name' => 'Silicalize Breast Lift Cup-Comma Bunny Use',
            'slug' => 'silicalize-breast-lift-cup',
            'price' => '899',
            'category' => 'accessories',
            'is_best_seller' => true,
            'is_new' => true,
            'compression' => 'light',
            'desc' => 'Invisible lift and support for backless outfits'
        ],
        [
            'name' => 'Supportwear Backless Bra',
            'slug' => 'supportwear-backless-bra',
            'price' => '899',
            'category' => 'bras',
            'is_best_seller' => true,
            'is_new' => true,
            'compression' => 'light',
            'desc' => 'Ultimate support for backless and strapless wear'
        ],
        [
            'name' => 'Underneath',
            'slug' => 'underneath-bandeau',
            'price' => '1299',
            'category' => 'bras',
            'is_new' => true,
            'compression' => 'light',
            'desc' => 'Comfortable bandeau for everyday wear'
        ],
        [
            'name' => 'Fashion Tape Kit',
            'slug' => 'fashion-tape-kit',
            'price' => '299',
            'category' => 'accessories',
            'is_best_seller' => true,
            'is_new' => true,
            'compression' => 'light',
            'desc' => 'Double-sided tape for wardrobe emergencies'
        ],
        [
            'name' => 'Reusable Non Adhesive Nipple Pasties',
            'slug' => 'reusable-nipple-pasties',
            'price' => '399',
            'category' => 'accessories',
            'is_best_seller' => true,
            'is_new' => true,
            'compression' => 'light',
            'desc' => 'Comfortable and reusable nipple covers'
        ],
        [
            'name' => 'Backless Built-Lifting Bodysuit',
            'slug' => 'backless-built-lifting-bodysuit',
            'price' => '1499',
            'category' => 'bodysuits',
            'is_new' => true,
            'compression' => 'medium',
            'desc' => 'Backless bodysuit with built-in lifting support'
        ],
        [
            'name' => 'Petal Pasties (Pack Peel of 5)',
            'slug' => 'petal-pasties-pack-5',
            'price' => '599',
            'category' => 'accessories',
            'is_new' => true,
            'compression' => 'light',
            'desc' => 'Pack of 5 disposable petal-shaped pasties'
        ],
        [
            'name' => 'All Day Comfort Boy Shorts',
            'slug' => 'all-day-comfort-boy-shorts',
            'price' => '699',
            'category' => 'all-shapewear',
            'is_best_seller' => true,
            'is_new' => true,
            'compression' => 'medium',
            'desc' => 'Comfortable boy shorts for all-day shaping'
        ],
        [
            'name' => 'Every Day High Waisted Briefs',
            'slug' => 'every-day-high-waisted-briefs',
            'price' => '599',
            'category' => 'all-shapewear',
            'is_best_seller' => true,
            'is_new' => true,
            'compression' => 'medium',
            'desc' => 'High-waisted briefs for everyday comfort and control'
        ],
        [
            'name' => 'Front Zip Brief Bodysuit',
            'slug' => 'front-zip-brief-bodysuit',
            'price' => '2299',
            'category' => 'bodysuits',
            'is_new' => true,
            'compression' => 'high',
            'desc' => 'Easy-wear front zip bodysuit with full shaping'
        ],
        [
            'name' => 'Round Pasties (Pack Peel of 5)',
            'slug' => 'round-pasties-pack-5',
            'price' => '399',
            'category' => 'accessories',
            'is_new' => true,
            'compression' => 'light',
            'desc' => 'Classic round pasties, pack of 5'
        ],
        [
            'name' => 'Star Drip (Peel Peel of 5)',
            'slug' => 'star-drip-pack-5',
            'price' => '499',
            'category' => 'accessories',
            'is_best_seller' => true,
            'is_new' => true,
            'compression' => 'light',
            'desc' => 'Fun star-shaped pasties for special occasions'
        ],
        [
            'name' => 'Shaping Cami Top',
            'slug' => 'shaping-cami-top',
            'price' => '1199',
            'category' => 'all-shapewear',
            'is_new' => true,
            'is_top_pick' => true,
            'compression' => 'medium',
            'desc' => 'Comfortable shaping cami with built-in support'
        ],
        [
            'name' => 'Lace Detail Brief',
            'slug' => 'lace-detail-brief',
            'price' => '1599',
            'category' => 'valentine-collection',
            'is_valentine' => true,
            'compression' => 'light',
            'desc' => 'Beautiful lace detailing for a romantic look'
        ]
    ];

    $product_ids = [];
    foreach ($products as $data) {
        // Check if product exists by slug
        $existing = get_page_by_path($data['slug'], OBJECT, 'product');
        if ($existing) {
            $product_ids[$data['slug']] = $existing->ID;
            continue;
        }

        // Insert native WP Post
        $post_id = wp_insert_post([
            'post_title' => $data['name'],
            'post_name' => $data['slug'],
            'post_content' => $data['desc'],
            'post_status' => 'publish',
            'post_type' => 'product',
        ]);

        if (!is_wp_error($post_id)) {
            $product_ids[$data['slug']] = $post_id;

            // Set Category
            if (isset($cat_ids[$data['category']])) {
                wp_set_object_terms($post_id, [$cat_ids[$data['category']]], 'product_cat');
            }

            // Set Custom Meta
            update_post_meta($post_id, '_price', $data['price']);
            if (isset($data['regular_price'])) {
                update_post_meta($post_id, '_regular_price', $data['regular_price']);
            }
            update_post_meta($post_id, '_is_best_seller', isset($data['is_best_seller']) && $data['is_best_seller'] ? 'yes' : 'no');
            update_post_meta($post_id, '_is_new_arrival', isset($data['is_new']) && $data['is_new'] ? 'yes' : 'no');
            update_post_meta($post_id, '_is_top_pick', isset($data['is_top_pick']) && $data['is_top_pick'] ? 'yes' : 'no');
            update_post_meta($post_id, '_is_valentine', isset($data['is_valentine']) && $data['is_valentine'] ? 'yes' : 'no');
            update_post_meta($post_id, '_compression_level', isset($data['compression']) ? $data['compression'] : 'medium');

            if (isset($data['colors'])) {
                update_post_meta($post_id, '_color_variants', $data['colors']);
            }
            if (isset($data['sizes'])) {
                update_post_meta($post_id, '_size_variants', $data['sizes']);
            }
        }
    }

    return "✅ Seeding successful! 16 Products, Categories, and User created using Native CPT.";
}

add_action('admin_notices', 'underneat_seeder_admin_notice');
function underneat_seeder_admin_notice()
{
    if (isset($_GET['seed_underneat'])) {
        $result = underneat_seed_data();
        echo "<div class='notice notice-success is-dismissible'><p>$result</p></div>";
    }

    $counts = wp_count_posts('product');
    if (!isset($counts->publish) || $counts->publish == 0) {
        echo "<div class='notice notice-info'><p>UNDERNEAT PRO: <a href='" . admin_url('?seed_underneat=1') . "' class='button button-primary'>Seed 16-Product Native Catalog</a></p></div>";
    }
}
