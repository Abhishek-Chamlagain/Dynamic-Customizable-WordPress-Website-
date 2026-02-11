<?php
/**
 * Announcement Bar Component
 */
?>
<div class="announcement-bar" id="announcement-bar">
    <div class="announcement-container">
        <div class="announcement-carousel">
            <div class="announcement-item active">
                <span class="icon">💝</span>
                <span class="text">Valentine's Day Sale - Up to 40% OFF</span>
                <a href="<?php echo home_url('/collections/valentine'); ?>" class="link">Shop Now</a>
            </div>
            <div class="announcement-item">
                <span class="icon">🚚</span>
                <span class="text">Free Shipping on orders above Rs.999</span>
            </div>
            <div class="announcement-item">
                <span class="icon">✨</span>
                <span class="text">New Arrivals - Check out our latest collection</span>
                <a href="<?php echo home_url('/collections/new-arrivals'); ?>" class="link">Explore</a>
            </div>
        </div>
        <button class="announcement-close" aria-label="Close announcement">×</button>
    </div>
</div>