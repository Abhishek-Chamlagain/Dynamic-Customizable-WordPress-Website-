<?php
/**
 * PDP Tabs Component
 */
?>

<div class="pdp-tabs-section">
    <div class="tabs-nav">
        <button class="tab-btn active" data-tab="description">Description</button>
        <button class="tab-btn" data-tab="details">Product Details</button>
        <button class="tab-btn" data-tab="sizing">Size & Fit</button>
        <button class="tab-btn" data-tab="care">Care Instructions</button>
        <button class="tab-btn" data-tab="shipping">Shipping & Returns</button>
    </div>

    <div class="tabs-content">
        <div class="tab-pane active" id="description">
            <p>
                <?php the_content(); ?>
            </p>
            <ul class="features-list">
                <li>Mid-level compression for comfortable all-day wear</li>
                <li>Seamless construction prevents visible lines</li>
                <li>Adjustable straps for perfect fit</li>
                <li>Cotton gusset for breathability</li>
                <li>Machine washable</li>
            </ul>
        </div>

        <div class="tab-pane" id="details">
            <table class="details-table">
                <tr>
                    <td>Material</td>
                    <td>90% Nylon, 10% Spandex</td>
                </tr>
                <tr>
                    <td>Fit</td>
                    <td>True to size, mid compression</td>
                </tr>
                <tr>
                    <td>Style</td>
                    <td>Brief bodysuit with adjustable straps</td>
                </tr>
                <tr>
                    <td>Occasion</td>
                    <td>Daily wear, special events</td>
                </tr>
                <tr>
                    <td>Care</td>
                    <td>Machine wash cold, hang dry</td>
                </tr>
            </table>
        </div>

        <div class="tab-pane" id="sizing">
            <div class="sizing-grid">
                <div class="model-stats">
                    <h3>Model Stats</h3>
                    <ul>
                        <li>Height: 5'8"</li>
                        <li>Bust: 34"</li>
                        <li>Waist: 26"</li>
                        <li>Hips: 36"</li>
                        <li>Wearing: XL/XXL</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="tab-pane" id="care">
            <p>To keep your UNDERNEAT pieces looking and feeling their best, follow these care instructions:</p>
            <ul>
                <li>Machine wash cold with like colors</li>
                <li>Use a laundry bag for protection</li>
                <li>Do not use bleach or fabric softener</li>
                <li>Hang or flat dry</li>
                <li>Do not iron</li>
            </ul>
        </div>

        <div class="tab-pane" id="shipping">
            <p><strong>Shipping:</strong> We offer free standard delivery on all orders above ₹999. Typical delivery
                time is 3-5 business days.</p>
            <p><strong>Returns:</strong> We have a 15-day return policy for unused items in original packaging. Please
                see our full policy for hygiene-specific items like pasties.</p>
        </div>
    </div>
</div>