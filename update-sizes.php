<?php
define('WP_USE_THEMES', false);
require_once('wp-load.php');

$products = get_posts([
    'post_type' => 'product',
    'posts_per_page' => -1,
]);

$default_sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];

$updated_count = 0;
foreach ($products as $product) {
    $sizes = get_post_meta($product->ID, '_size_variants', true);
    if (empty($sizes)) {
        // Give each product a random subset of sizes to look natural
        $count = rand(3, 6);
        $random_sizes = array_slice($default_sizes, 0, $count);
        update_post_meta($product->ID, '_size_variants', $random_sizes);
        $updated_count++;
    }
}

echo "Successfully updated $updated_count products with default sizes.";
