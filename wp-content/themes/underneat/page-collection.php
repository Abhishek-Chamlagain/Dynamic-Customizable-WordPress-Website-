<?php
/**
 * Template Name: Collection Page
 * Description: An advanced template for product collections with real filters and sidebar.
 */

get_header();

// 1. Breadcrumbs
underneat_breadcrumbs();

// 2. Filter Extraction & Logic
$obj = get_queried_object();
$title = get_the_title(get_queried_object_id());
$page_slug = get_post_field('post_name', get_queried_object_id());

$collection_titles = [
    'kushas-top-picks' => "Underwoman's Top Picks",
    'valentine-collection' => 'Valentine Collection',
    'new-arrivals' => 'New Arrivals',
    'all-products' => 'All Shapewear',
];

$requested_slug = get_query_var('pagename');
if (!empty($requested_slug) && isset($collection_titles[$requested_slug])) {
    $page_slug = $requested_slug;
}

$uri_path = isset($_SERVER['REQUEST_URI']) ? parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
$uri_path = is_string($uri_path) ? trim($uri_path, '/') : '';

if (!empty($uri_path)) {
    foreach (array_keys($collection_titles) as $known_slug) {
        if (preg_match('~(^|/)' . preg_quote($known_slug, '~') . '(/|$)~', $uri_path)) {
            $page_slug = $known_slug;
            break;
        }
    }
}

if (!empty($page_slug) && isset($collection_titles[$page_slug])) {
    $title = $collection_titles[$page_slug];
}

// FAIL-SAFE for generic titles like "Hello world!"
if (empty($title) || strpos(strtolower($title), 'hello world') !== false || $title === 'Sample Page') {
    $title = get_the_title(get_page_by_path($page_slug));
}

// FAIL-SAFE: If this is a blog page mistakenly using the collection template, redirect or return early.
if (in_array($page_slug, ['blog', 'blogs', 'our-story'])) {
    include get_template_directory() . '/page-blogs.php';
    return;
}

// Get filter params from URL
$active_cat = isset($_GET['pcat']) ? sanitize_text_field($_GET['pcat']) : '';
$active_search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
$active_compression = isset($_GET['compression']) ? sanitize_text_field($_GET['compression']) : '';
$active_max_price = isset($_GET['max_price']) ? intval($_GET['max_price']) : 5000;
$active_sort = isset($_GET['sort']) ? sanitize_text_field($_GET['sort']) : 'newest';

$args = [
    'post_type' => 'product',
    'posts_per_page' => 12,
    'paged' => max(1, get_query_var('paged')),
    'meta_query' => [],
    'tax_query' => []
];

// Apply enhanced search logic if search query exists
// We REMOVE the posts_where filter to allow all products to be fetched and then ranked PHP-side.
if ($active_search) {
    $args['posts_per_page'] = -1; // Fetch all matching base filters to rank them all
} else {
    $args['s'] = ''; // Ensure 's' doesn't interfere if empty
}

// Base Collection Logic (Slug-based)
if (strpos($page_slug, 'valentine') !== false) {
    $args['meta_query'][] = ['key' => '_is_valentine', 'value' => 'yes'];
} elseif (strpos($page_slug, 'kushas-top-picks') !== false) {
    $args['meta_query'][] = ['key' => '_is_top_pick', 'value' => 'yes'];
} elseif (strpos($page_slug, 'new-arrivals') !== false) {
    $args['meta_query'][] = ['key' => '_is_new_arrival', 'value' => 'yes'];
} elseif ($page_slug === 'all-products') {
    // No base meta filter for All Products
}

// Dynamic Filter Application
if ($active_cat) {
    $args['tax_query'][] = [
        'taxonomy' => 'product_cat',
        'field' => 'slug',
        'terms' => $active_cat,
    ];
}

if ($active_compression) {
    $args['meta_query'][] = [
        'key' => '_compression_level',
        'value' => $active_compression,
    ];
}

if ($active_max_price < 5000) {
    $args['meta_query'][] = [
        'key' => '_price',
        'value' => $active_max_price,
        'type' => 'numeric',
        'compare' => '<=',
    ];
}

if ($active_color) {
    $args['meta_query'][] = [
        'key' => '_color_variants',
        'value' => $active_color,
        'compare' => 'LIKE',
    ];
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
$display_posts = $loop->posts;

if ($active_search && !empty($display_posts)) {
    // Rank the posts using the centralized helper
    $display_posts = underneat_rank_posts_array($display_posts, $active_search, true);
}
?>

<main id="main" class="site-main collection-page">
    <header class="collection-header">
        <div class="container header-inner">
            <div class="header-left">
                <h1 class="page-title"><?php echo esc_html($title); ?></h1>
                <?php if ($page_slug === 'all-products' && empty($active_search)): ?>
                    <span class="badge badge-brand-pink rounded-pill px-3 py-1 small fw-bold mt-2 d-inline-block">NEW
                        ARRIVALS</span>
                <?php endif; ?>
                <?php if ($active_search): ?>
                    <p class="search-query-text mt-2 text-muted">Showing results for: "<strong>
                            <?php echo esc_html($active_search); ?>
                        </strong>"</p>
                <?php endif; ?>
                <p class="product-count"><?php echo count($display_posts); ?> products</p>
            </div>
            <div class="header-right">
                <div class="sort-wrapper">
                    <select name="sort" class="sort-select"
                        onchange="window.location.href = '<?php echo add_query_arg('sort', '', get_permalink()); ?>&sort=' + this.value">
                        <option value="newest" <?php selected($active_sort, 'newest'); ?>>Newest</option>
                        <option value="price-low" <?php selected($active_sort, 'price-low'); ?>>Price: Low to High
                        </option>
                        <option value="price-high" <?php selected($active_sort, 'price-high'); ?>>Price: High to Low
                        </option>
                    </select>
                </div>
                <button class="mobile-filter-trigger btn-secondary hide-desktop">
                    <span class="icon">☰</span> Filter
                </button>
            </div>
        </div>
    </header>

    <div class="container collection-body">
        <div class="collection-layout">
            <aside class="filter-sidebar hide-mobile">
                <?php include get_template_directory() . '/parts/filters.php'; ?>
            </aside>

            <div class="product-listing">
                <div class="grid-layout">
                    <?php
                    if (!empty($display_posts)):
                        foreach ($display_posts as $post_obj):
                            $post = $post_obj;
                            setup_postdata($post);
                            $p_id = get_the_ID();
                            ?>
                            <?php
                            $price = get_post_meta($p_id, '_price', true);
                            $regular_price = get_post_meta($p_id, '_regular_price', true);
                            $colors = get_post_meta($p_id, '_color_variants', true);
                            $sizes = get_post_meta($p_id, '_size_variants', true);
                            $is_best_seller = get_post_meta($p_id, '_is_best_seller', true);
                            ?>
                            <?php
                            get_template_part('parts/product-card', null, ['id' => $p_id]);
                            ?>
                        <?php endforeach;
                        wp_reset_postdata();
                    else: ?>
                        <div class="empty-state">
                            <span class="icon">🔍</span>
                            <h2>No products found</h2>
                            <p>Try adjusting your filters or search terms.</p>
                            <a href="<?php echo get_permalink(); ?>" class="btn-primary">Clear All</a>
                        </div>
                    <?php endif; ?>
                </div>

                <nav class="pagination-wrapper">
                    <?php
                    echo paginate_links([
                        'total' => $loop->max_num_pages,
                        'current' => max(1, get_query_var('paged')),
                        'prev_text' => '← Prev',
                        'next_text' => 'Next →',
                        'add_args' => array_intersect_key($_GET, array_flip(['pcat', 'compression', 'max_price', 'sort', 'pcolor']))
                    ]);
                    ?>
                </nav>
            </div>
        </div>
    </div>
</main>

<div class="mobile-filter-drawer" id="mobile-filter-drawer">
    <div class="drawer-overlay"></div>
    <div class="drawer-content">
        <div class="drawer-header">
            <h3>Filter</h3>
            <button class="close-drawer">×</button>
        </div>
        <div class="drawer-body">
            <?php include get_template_directory() . '/parts/filters.php'; ?>
        </div>
        <div class="drawer-footer">
            <a href="<?php echo get_permalink(); ?>" class="btn-secondary clear-all">Clear All</a>
            <button class="btn-primary apply-filters"
                onclick="document.querySelector('#mobile-filter-drawer #filter-form').submit()">Apply Filters</button>
        </div>
    </div>
</div>

<?php get_footer(); ?>