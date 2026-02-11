<?php
/**
 * Register Custom Post Types and Taxonomies
 */

if (!defined('ABSPATH')) {
    exit;
}

function underneat_register_post_types()
{
    // 1. Register Product Custom Post Type
    $labels = [
        'name' => _x('Products', 'Post Type General Name', 'underneat'),
        'singular_name' => _x('Product', 'Post Type Singular Name', 'underneat'),
        'menu_name' => __('Products', 'underneat'),
        'all_items' => __('All Products', 'underneat'),
        'add_new_item' => __('Add New Product', 'underneat'),
        'add_new' => __('Add New', 'underneat'),
        'new_item' => __('New Product', 'underneat'),
        'edit_item' => __('Edit Product', 'underneat'),
        'update_item' => __('Update Product', 'underneat'),
        'view_item' => __('View Product', 'underneat'),
        'search_items' => __('Search Product', 'underneat'),
        'not_found' => __('Not found', 'underneat'),
        'not_found_in_trash' => __('Not found in Trash', 'underneat'),
    ];

    $args = [
        'label' => __('Product', 'underneat'),
        'description' => __('Underneat Product Catalog', 'underneat'),
        'labels' => $labels,
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'taxonomies' => ['product_cat'],
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-tag',
        'show_in_nav_menus' => true,
        'can_export' => true,
        'has_archive' => true,
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'show_in_rest' => true, // Enable Block Editor
    ];
    register_post_type('product', $args);

    // 2. Register Custom Category Taxonomy
    $cat_labels = [
        'name' => _x('Product Categories', 'Taxonomy General Name', 'underneat'),
        'singular_name' => _x('Product Category', 'Taxonomy Singular Name', 'underneat'),
        'menu_name' => __('Categories', 'underneat'),
    ];

    $cat_args = [
        'labels' => $cat_labels,
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud' => true,
        'show_in_rest' => true,
    ];
    register_taxonomy('product_cat', ['product'], $cat_args);
}
add_action('init', 'underneat_register_post_types');
