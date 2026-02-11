<?php
/**
 * PDP Image Gallery
 */
$p_id = get_the_ID();
$is_best_seller = get_post_meta($p_id, '_is_best_seller', true);
$is_new = get_post_meta($p_id, '_is_new_arrival', true);

// Get thumbnails (In a real pro setup, these would be gallery attachments)
// For now, we use a main image and mock thumbnails
$main_image = has_post_thumbnail() ? get_the_post_thumbnail_url($p_id, 'full') : 'https://placehold.co/600x800?text=UNDERNEAT';
?>

<div class="product-gallery">
    <div class="thumbnail-sidebar">
        <?php for ($i = 1; $i <= 4; $i++): ?>
            <div class="thumb-item <?php echo $i === 1 ? 'active' : ''; ?>" data-full="<?php echo $main_image; ?>">
                <img src="<?php echo $main_image; ?>" alt="Thumbnail <?php echo $i; ?>">
            </div>
        <?php endfor; ?>
    </div>

    <div class="main-image-viewport">
        <?php if ($is_new === 'yes'): ?>
            <span class="pdp-badge badge-new">New Arrival</span>
        <?php endif; ?>

        <?php if ($is_best_seller === 'yes'): ?>
            <span class="pdp-badge badge-best">Best Seller</span>
        <?php endif; ?>

        <div class="main-image-container">
            <img src="<?php echo $main_image; ?>" id="main-pdp-image" alt="<?php the_title(); ?>" class="zoom-image">
        </div>

        <div class="gallery-nav mobile-only">
            <div class="gallery-dots"></div>
        </div>
    </div>
</div>