<?php
define('WP_USE_THEMES', false);
require_once('wp-load.php');

$products = get_posts([
    'post_type' => 'product',
    'posts_per_page' => -1,
]);

$brand_colors = [
    ['name' => 'Petal Pink', 'hex' => '#FFB6C1'],
    ['name' => 'Midnight Black', 'hex' => '#000000'],
    ['name' => 'Desert Sand', 'hex' => '#E5C8A8'],
    ['name' => 'Berry Red', 'hex' => '#D11B47'],
    ['name' => 'Steel Blue', 'hex' => '#4682B4'],
    ['name' => 'Ivory White', 'hex' => '#FFFFF0']
];

$updated_count = 0;
foreach ($products as $product) {
    $colors = get_post_meta($product->ID, '_color_variants', true);
    if (empty($colors)) {
        // Pick 2-4 random colors
        shuffle($brand_colors);
        $random_colors = array_slice($brand_colors, 0, rand(2, 4));
        update_post_meta($product->ID, '_color_variants', $random_colors);
        $updated_count++;
    }
}

echo "Successfully updated $updated_count products with brand color variants.";
