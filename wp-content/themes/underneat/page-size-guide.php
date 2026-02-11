<?php
/**
 * Template Name: Size Guide
 */

get_header();

if (function_exists('underneat_breadcrumbs')) {
    underneat_breadcrumbs();
}
?>

<main id="main" class="site-main generic-page">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <header class="page-header mb-5">
                    <h1 class="page-title text-center">Size Guide</h1>
                    <p class="subtitle text-center">Find your perfect fit with UnderNeat</p>
                    <div class="title-underline mx-auto"></div>
                </header>

                <article class="page-content">
                    <div class="post-body-text">
                        <section class="size-section mb-50">
                            <h2>How to Measure</h2>
                            <p>To ensure the best fit, please follow our measurement guide below:</p>
                            <div class="measurement-grid">
                                <div class="measure-item">
                                    <strong>1. Bust:</strong> Measure around the fullest part of your chest.
                                </div>
                                <div class="measure-item">
                                    <strong>2. Waist:</strong> Measure around your natural waistline (narrowest part).
                                </div>
                                <div class="measure-item">
                                    <strong>3. Hips:</strong> Measure around the fullest part of your hips.
                                </div>
                            </div>
                        </section>

                        <section class="size-section mb-50">
                            <h2>Shapewear Size Chart</h2>
                            <div class="table-responsive">
                                <table class="size-table">
                                    <thead>
                                        <tr>
                                            <th>Size</th>
                                            <th>Waist (Inches)</th>
                                            <th>Hips (Inches)</th>
                                            <th>Weight (kg)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>S/M</td>
                                            <td>24 - 28</td>
                                            <td>34 - 38</td>
                                            <td>45 - 60</td>
                                        </tr>
                                        <tr>
                                            <td>L/XL</td>
                                            <td>29 - 33</td>
                                            <td>39 - 43</td>
                                            <td>61 - 75</td>
                                        </tr>
                                        <tr>
                                            <td>2XL/3XL</td>
                                            <td>34 - 38</td>
                                            <td>44 - 48</td>
                                            <td>76 - 90</td>
                                        </tr>
                                        <tr>
                                            <td>4XL/5XL</td>
                                            <td>39 - 44</td>
                                            <td>49 - 54</td>
                                            <td>91 - 105</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <section class="size-section">
                            <h2>Wireless Bra Chart</h2>
                            <div class="table-responsive">
                                <table class="size-table">
                                    <thead>
                                        <tr>
                                            <th>Size</th>
                                            <th>Band Size</th>
                                            <th>Cup Size</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Small</td>
                                            <td>30 - 32</td>
                                            <td>A - B</td>
                                        </tr>
                                        <tr>
                                            <td>Medium</td>
                                            <td>34 - 36</td>
                                            <td>B - C</td>
                                        </tr>
                                        <tr>
                                            <td>Large</td>
                                            <td>38 - 40</td>
                                            <td>C - D</td>
                                        </tr>
                                        <tr>
                                            <td>XL</td>
                                            <td>42 - 44</td>
                                            <td>D - DD</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <div class="support-box mt-50">
                            <h3>Still Unsure?</h3>
                            <p>Our fit experts are here to help. Reach out to us at <a
                                    href="mailto:hello@underneat.com">hello@underneat.com</a> or via WhatsApp for
                                personalized sizing advice.</p>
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

    .subtitle {
        color: #666;
        margin-top: 10px;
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

    .post-body-text h2 {
        color: #1a1a2e;
        font-weight: 700;
        margin-top: 40px;
        margin-bottom: 20px;
        border-left: 4px solid var(--un-brand-red, #ff4d6d);
        padding-left: 15px;
    }

    .measurement-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        background: #fafafa;
        padding: 25px;
        border-radius: 12px;
        margin-bottom: 30px;
    }

    .table-responsive {
        overflow-x: auto;
        margin-bottom: 40px;
    }

    .size-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 500px;
    }

    .size-table th,
    .size-table td {
        padding: 15px;
        border: 1px solid #eee;
        text-align: center;
    }

    .size-table th {
        background: #f8f9fa;
        font-weight: 700;
        color: #1a1a2e;
    }

    .size-table tr:hover {
        background: #fffafa;
    }

    .support-box {
        border-top: 1px solid #eee;
        padding-top: 30px;
        text-align: center;
    }

    @media (max-width: 768px) {
        .page-content {
            padding: 30px 20px;
        }
    }
</style>

<?php get_footer(); ?>