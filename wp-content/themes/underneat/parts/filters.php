<?php
/**
 * Shared Filter Component
 */
$active_cat = isset($_GET['pcat']) ? sanitize_text_field($_GET['pcat']) : '';
$active_compression = isset($_GET['compression']) ? sanitize_text_field($_GET['compression']) : '';
$active_max_price = isset($_GET['max_price']) ? intval($_GET['max_price']) : 5000;
$active_sort = isset($_GET['sort']) ? sanitize_text_field($_GET['sort']) : 'newest';
$active_color = isset($_GET['pcolor']) ? sanitize_text_field($_GET['pcolor']) : '';
?>

<div class="filter-sidebar-inner">
    <form id="filter-form" action="<?php echo strtok($_SERVER["REQUEST_URI"], '?'); ?>" method="GET">
        <div class="filter-group">
            <h4 class="filter-title">Category <span class="toggle-icon">▼</span></h4>
            <div class="filter-content">
                <?php
                $terms = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true]);
                foreach ($terms as $term): ?>
                    <label class="filter-option">
                        <input type="radio" name="pcat" value="<?php echo $term->slug; ?>" 
                               <?php checked($active_cat, $term->slug); ?> onchange="this.form.submit()">
                        <?php echo $term->name; ?>
                    </label>
                <?php endforeach; ?>
                <?php if ($active_cat): ?>
                    <a href="<?php echo remove_query_arg('pcat'); ?>" class="clear-filter">Clear</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="filter-group">
            <h4 class="filter-title">Compression <span class="toggle-icon">▼</span></h4>
            <div class="filter-content">
                <?php foreach (['light', 'medium', 'high'] as $level): ?>
                    <label class="filter-option">
                        <input type="radio" name="compression" value="<?php echo $level; ?>"
                               <?php checked($active_compression, $level); ?> onchange="this.form.submit()">
                        <?php echo ucfirst($level); ?> 📊
                    </label>
                <?php endforeach; ?>
                <?php if ($active_compression): ?>
                    <a href="<?php echo remove_query_arg('compression'); ?>" class="clear-filter">Clear</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="filter-group">
            <h4 class="filter-title">Price Range <span class="toggle-icon">▼</span></h4>
            <div class="filter-content">
                <input type="range" name="max_price" min="0" max="5000" step="100" class="price-slider" 
                       value="<?php echo $active_max_price; ?>" onchange="this.form.submit()">
                <div class="price-values">₹0 - ₹<?php echo number_format($active_max_price); ?></div>
            </div>
        </div>

        <div class="filter-group">
            <h4 class="filter-title">Color <span class="toggle-icon">▼</span></h4>
            <div class="filter-content color-swatches">
                <?php 
                $colors = [
                    ['name' => 'Black', 'hex' => '#000000', 'slug' => 'black'],
                    ['name' => 'Nude', 'hex' => '#E5C8A8', 'slug' => 'nude'],
                    ['name' => 'Pink', 'hex' => '#ff73a6', 'slug' => 'pink'],
                ];
                foreach ($colors as $c): ?>
                    <label class="swatch-label">
                        <input type="radio" name="pcolor" value="<?php echo $c['slug']; ?>" 
                               <?php checked($active_color, $c['slug']); ?> onchange="this.form.submit()" style="display:none;">
                        <div class="swatch <?php echo $active_color === $c['slug'] ? 'active' : ''; ?>" 
                             style="background: <?php echo $c['hex']; ?>;" title="<?php echo $c['name']; ?>"></div>
                    </label>
                <?php endforeach; ?>
                <?php if ($active_color): ?>
                    <a href="<?php echo remove_query_arg('pcolor'); ?>" class="clear-filter">Clear</a>
                <?php endif; ?>
            </div>
        </div>
        
        <input type="hidden" name="sort" value="<?php echo esc_attr($active_sort); ?>">
    </form>
</div>
