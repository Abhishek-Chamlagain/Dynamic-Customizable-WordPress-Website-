<?php
/**
 * Template Name: Shipping & Returns
 */

get_header();

// Breadcrumbs helper if available
if (function_exists('underneat_breadcrumbs')) {
    underneat_breadcrumbs();
}
?>

<main id="main" class="site-main generic-page">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <header class="page-header mb-5">
                    <h1 class="page-title text-center">Returns and Exchanges</h1>
                    <div class="title-underline mx-auto"></div>
                </header>

                <article class="page-content">
                    <div class="post-body-text">
                        <h2>Return & Exchange Policy</h2>
                        <p>At Underneat, we want you to feel completely comfortable and confident with your purchase.
                            While we maintain strict hygiene standards, we also understand that sometimes, things may
                            not work out as expected.</p>

                        <h3>What’s Eligible for Return/Exchange</h3>
                        <p>We offer a no-questions-asked return/exchange on Bras, Saree Shapewear, Bodycon Dress ONLY,
                            provided that:</p>
                        <ul>
                            <li>The item is unused, unwashed, and in its original packaging</li>
                            <li>All tags and labels are intact</li>
                            <li>The return request is raised within 7 days of delivery</li>
                        </ul>

                        <div class="cta-box text-center my-40">
                            <p>You can raise a return request here:</p>
                            <a href="javascript:void(0);" class="btn-primary" id="open-return-modal">Click Here</a>
                        </div>

                        <p>Once the request is approved, we’ll arrange a home pickup for you. Please note: applicable
                            shipping charges (if any) may be deducted from your refund.</p>

                        <h3>Refund Process</h3>
                        <ul>
                            <li><strong>Cash on Delivery Orders:</strong> We’ll initiate the refund once your bank
                                account details are shared and verified within 7-10 working days post pickup.</li>
                            <li><strong>Store Credit:</strong> You can choose to receive a credit note via your
                                registered email ID, valid for future purchases.</li>
                        </ul>

                        <h3>Non-Returnable/Exchangeable Items</h3>
                        <p>Due to hygiene and safety reasons, the following products cannot be returned or exchanged:
                        </p>
                        <ul>
                            <li>All Shapewears</li>
                            <li>Bodysuits & brief bodysuits</li>
                            <li>Underwears/ shorts</li>
                            <li>Accessories</li>
                        </ul>

                        <div class="cta-box bg-light" style="margin-top: -10px;">
                            <p style="margin-bottom: 15px;">Ensure the perfect fit before you buy:</p>
                            <a href="<?php echo home_url('/size-guide'); ?>" class="btn-primary-outline">View Full Size
                                Chart</a>
                        </div>
                        <p><i>If any of these items are delivered defective or damaged, please reach out to us
                                immediately, we’ll ensure it’s resolved on priority.</i></p>

                        <div class="support-box mt-50">
                            <h3>Need Help?</h3>
                            <p>If you have any questions or concerns, our team is always happy to assist. Email us at <a
                                    href="mailto:customercare@underneat.in">customercare@underneat.in</a> – we’re
                                listeners, and we’re here to help.</p>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</main>

<style>
    .generic-page {
        background-color: #fdfdfd;
        padding-top: 40px;
    }

    .page-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1a1a2e;
    }

    .title-underline {
        width: 60px;
        height: 4px;
        background: var(--un-brand-red, #ff4d6d);
        border-radius: 2px;
        margin-top: 15px;
    }

    .page-content {
        background: #fff;
        padding: 60px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
        margin-bottom: 60px;
    }

    .post-body-text {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #4b5563;
    }

    .post-body-text h2,
    .post-body-text h3 {
        color: #1a1a2e;
        font-weight: 700;
        margin-top: 30px;
        margin-bottom: 15px;
    }

    .post-body-text ul {
        margin-bottom: 25px;
        padding-left: 20px;
    }

    .post-body-text ul li {
        margin-bottom: 10px;
    }

    .cta-box {
        background: #fff0f3;
        padding: 30px;
        border-radius: 12px;
        margin: 40px 0;
    }

    .support-box {
        border-top: 1px solid #eee;
        padding-top: 30px;
    }

    @media (max-width: 768px) {
        .page-content {
            padding: 30px 20px;
        }

        .page-header h1 {
            font-size: 2rem;
        }
    }
</style>

<?php get_template_part('parts/modals/return-request'); ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const trigger = document.getElementById('open-return-modal');
        const modal = document.getElementById('modal-return-request');
        const closeBtn = modal ? modal.querySelector('.un-modal-close') : null;
        const overlay = modal ? modal.querySelector('.un-modal-overlay') : null;

        if (trigger && modal) {
            trigger.addEventListener('click', function () {
                modal.classList.add('active');
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                modal.classList.remove('active');
            });
        }

        if (overlay) {
            overlay.addEventListener('click', function () {
                modal.classList.remove('active');
            });
        }
    });
</script>

<?php get_footer(); ?>