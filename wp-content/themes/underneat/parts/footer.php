<?php
/**
 * Theme Footer - Pro 4-Column Layout
 */
?>
<footer class="site-footer pro-footer">
    <div class="container footer-inner">
        <div class="footer-grid-4">
            <!-- Column 1: About -->
            <div class="footer-col about-col">
                <div class="footer-logo">
                    <span class="under">UNDER</span><span class="neat">NEAT</span>
                </div>
                <p class="company-name-bold">UnderNeat Shapewear Pvt Ltd</p>
                <ul class="contact-details-list">
                    <li><i class="icon">📍</i> Kathmandu, Nepal</li>
                    <li><i class="icon">📞</i> +977-00000000000</li>
                    <li><i class="icon">✉️</i> hello@tecobit.com</li>
                </ul>
                <div class="footer-legal-links">
                    <?php
                    $terms_page = get_page_by_path('terms');
                    $privacy_page = get_page_by_path('privacy-policy');
                    ?>
                    <a href="<?php echo $terms_page ? get_permalink($terms_page->ID) : home_url('/terms'); ?>">Terms</a>
                    |
                    <a
                        href="<?php echo $privacy_page ? get_permalink($privacy_page->ID) : home_url('/privacy-policy'); ?>">Privacy
                        Policy</a>
                </div>
            </div>

            <!-- Column 2: Products -->
            <div class="footer-col links-col">
                <h4>Products</h4>
                <ul>
                    <li><a href="<?php echo home_url('/all-products'); ?>">All Shapewear</a></li>
                    <li><a href="<?php echo home_url('/all-products?pcat=bodysuits'); ?>">Bodysuits</a></li>
                    <li><a href="<?php echo home_url('/all-products?pcat=bras'); ?>">Wireless Bras</a></li>
                    <li><a href="<?php echo home_url('/all-products?pcat=briefs'); ?>">High Waist Briefs</a></li>
                    <li><a href="<?php echo home_url('/valentine-collection'); ?>">Valentine Collection</a></li>
                    <li><a href="<?php echo home_url('/new-arrivals'); ?>">New Arrivals</a></li>
                </ul>
            </div>

            <!-- Column 3: Company -->
            <div class="footer-col links-col">
                <h4>Company</h4>
                <ul>
                    <li><a href="<?php echo home_url('/about'); ?>">About Us</a></li>
                    <li><a href="<?php echo home_url('/blogs'); ?>">Blog</a></li>
                    <li><a href="<?php echo home_url('/blogs#hybrid-contact-form'); ?>">Contact</a></li>
                </ul>
            </div>

            <!-- Column 4: Support -->
            <div class="footer-col links-col">
                <h4>Support</h4>
                <ul>
                    <?php
                    $size_page = get_page_by_path('size-guide');
                    $shipping_page = get_page_by_path('shipping-returns');
                    ?>
                    <li><a href="<?php echo $size_page ? get_permalink($size_page->ID) : home_url('/size-guide'); ?>">Size
                            Guide</a></li>
                    <li><a
                            href="<?php echo $shipping_page ? get_permalink($shipping_page->ID) : home_url('/shipping-returns'); ?>">Shipping
                            & Returns</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom-pro">
            <div class="copyright-text">
                &copy; 2025 UnderNeat Shapewear Pvt Ltd. All rights reserved.
            </div>
            <div class="social-icons-row">
                <?php
                $fallback_social_dir = trailingslashit(ABSPATH) . 'wp-content/themes/twentytwentyfive/assets/images';
                $fallback_social_uri = home_url('/wp-content/themes/twentytwentyfive/assets/images');
                ?>
                <a href="#" class="social-icon" title="Facebook" target="_blank" rel="noopener noreferrer">
                    <?php
                    $fb_rel = '/assets/images/social/facebook.jpeg';
                    $fb_url = get_template_directory_uri() . $fb_rel;
                    if (!file_exists(get_template_directory() . $fb_rel) && file_exists($fallback_social_dir . '/facebook.jpeg')) {
                        $fb_url = $fallback_social_uri . '/facebook.jpeg';
                    }
                    ?>
                    <img src="<?php echo esc_url($fb_url); ?>" alt="Facebook" width="22" height="22" loading="lazy">
                </a>
                <a href="#" class="social-icon" title="Instagram" target="_blank" rel="noopener noreferrer">
                    <?php
                    $ig_rel = '/assets/images/social/istagram.jpeg';
                    $ig_url = get_template_directory_uri() . $ig_rel;
                    if (!file_exists(get_template_directory() . $ig_rel) && file_exists($fallback_social_dir . '/istagram.jpeg')) {
                        $ig_url = $fallback_social_uri . '/istagram.jpeg';
                    }
                    ?>
                    <img src="<?php echo esc_url($ig_url); ?>" alt="Instagram" width="22" height="22" loading="lazy">
                </a>
                <a href="#" class="social-icon" title="YouTube" target="_blank" rel="noopener noreferrer">
                    <?php
                    $yt_rel = '/assets/images/social/youtube.png';
                    $yt_url = get_template_directory_uri() . $yt_rel;
                    if (!file_exists(get_template_directory() . $yt_rel) && file_exists($fallback_social_dir . '/youtube.png')) {
                        $yt_url = $fallback_social_uri . '/youtube.png';
                    }
                    ?>
                    <img src="<?php echo esc_url($yt_url); ?>" alt="YouTube" width="22" height="22" loading="lazy">
                </a>
                <a href="#" class="social-icon" title="WhatsApp" target="_blank" rel="noopener noreferrer">
                    <?php
                    $wa_rel = '/assets/images/social/whatsapp.jpeg';
                    $wa_url = get_template_directory_uri() . $wa_rel;
                    if (!file_exists(get_template_directory() . $wa_rel) && file_exists($fallback_social_dir . '/whatsapp.jpeg')) {
                        $wa_url = $fallback_social_uri . '/whatsapp.jpeg';
                    }
                    ?>
                    <img src="<?php echo esc_url($wa_url); ?>" alt="WhatsApp" width="22" height="22" loading="lazy">
                </a>
                <a href="#" class="social-icon" title="TikTok" target="_blank" rel="noopener noreferrer">
                    <?php
                    $tt_rel = '/assets/images/social/tiktok.jpeg';
                    $tt_url = get_template_directory_uri() . $tt_rel;
                    if (!file_exists(get_template_directory() . $tt_rel) && file_exists($fallback_social_dir . '/tiktok.jpeg')) {
                        $tt_url = $fallback_social_uri . '/tiktok.jpeg';
                    }
                    ?>
                    <img src="<?php echo esc_url($tt_url); ?>" alt="TikTok" width="22" height="22" loading="lazy">
                </a>
            </div>
        </div>
    </div>
</footer>

<style>
    .footer-bottom-pro .social-icons-row {
        display: flex;
        gap: 12px;
        align-items: center;
        justify-content: flex-end;
    }

    .footer-bottom-pro .social-icon {
        width: 38px;
        height: 38px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: #fff;
        border: 1px solid #eee;
        transition: transform .15s ease, background .15s ease;
    }

    .footer-bottom-pro .social-icon img {
        width: 22px;
        height: 22px;
        object-fit: contain;
        display: block;
    }

    .footer-bottom-pro .social-icon:hover {
        transform: translateY(-2px);
        background: #f8f8f8;
    }
</style>

<?php get_template_part('parts/modals/auth-required'); ?>
<?php get_template_part('parts/modals/wishlist-success'); ?>
<?php get_template_part('parts/modals/cart-success'); ?>
<?php get_template_part('parts/modals/payment-selection'); ?>
<?php wp_footer(); ?>
</body>

</html>