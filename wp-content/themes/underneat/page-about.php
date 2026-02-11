<?php
/**
 * Template Name: About Us
 * Description: A premium, modern about us template for UnderNeat.
 */

get_header();

// 1. Breadcrumbs
underneat_breadcrumbs();
?>

<main id="main" class="site-main about-page">
    <!-- Aesthetic Hero Section -->
    <header class="about-hero-aesthetic">
        <div class="container hero-inner">
            <span class="hero-tag animate-up">The UnderNeat Essence</span>
            <h1 class="hero-title animate-up delay-1">Confidence, <span class="accent">Redefined.</span></h1>
            <p class="hero-subtitle animate-up delay-2">We believe shapewear should be an extension of your natural
                beauty—soft, supportive, and completely effortless.</p>
        </div>
        <div class="hero-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
        </div>
    </header>

    <div class="container section-container">
        <!-- Our Story Section -->
        <section class="about-section aesthetic-section">
            <div class="section-grid">
                <div class="section-image-wrapper animate-left">
                    <div class="glass-frame">
                        <img src="https://placehold.co/800x1000/fff5f8/8b727d?text=Our+Philosophy"
                            alt="Our Story at UnderNeat">
                    </div>
                </div>
                <div class="section-content animate-right">
                    <span class="section-tag-light">Our Philosophy</span>
                    <h2 class="section-title-elegant">Beauty Without Boundaries</h2>
                    <p class="section-text-muted">UnderNeat was born in Kathmandu with a singular vision: to create
                        shapewear that feels like a second skin. We've replaced restrictive fabrics with innovative,
                        breathable textures that empower you to move freely.</p>
                    <p class="section-text-muted">Our approach is simple: high-quality Italian fabrics, meticulous
                        craftsmanship, and a deep understanding of the diverse silhouettes of modern women.</p>
                </div>
            </div>
        </section>

        <!-- Product Excellence -->
        <section class="about-section aesthetic-section reverse">
            <div class="section-grid">
                <div class="section-content animate-left">
                    <span class="section-tag-light">Craftsmanship</span>
                    <h2 class="section-title-elegant">Designed for the Everyday</h2>
                    <p class="section-text-muted">Every stitch is intentional. Our collections are engineered to provide
                        just the right amount of support where you need it most, without ever feeling like an armor.</p>
                    <div class="feature-pills">
                        <span class="pill">Seamless Finish</span>
                        <span class="pill">Luxe Fabrics</span>
                        <span class="pill">Breathable Design</span>
                    </div>
                </div>
                <div class="section-image-wrapper animate-right">
                    <div class="glass-frame">
                        <img src="https://placehold.co/800x1000/f8f9fa/555?text=Product+Excellence"
                            alt="UnderNeat Products">
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section (Glassmorphism) -->
        <section class="aesthetic-stats">
            <div class="stats-glass-grid">
                <div class="stat-card">
                    <span class="stat-val">50k+</span>
                    <span class="stat-desc">Empowered Women</span>
                </div>
                <div class="stat-card">
                    <span class="stat-val">100%</span>
                    <span class="stat-desc">Breathable Comfort</span>
                </div>
                <div class="stat-card">
                    <span class="stat-val">Nepal</span>
                    <span class="stat-desc">Born & Designed</span>
                </div>
            </div>
        </section>

        <!-- The Visionaries -->
        <section class="about-section team-aesthetic">
            <div class="section-header-centered">
                <h2 class="section-title-elegant text-center">The Minds Behind UnderNeat</h2>
                <div class="title-underline"></div>
            </div>
            <div class="team-aesthetic-grid">
                <div class="team-member-aesthetic">
                    <div class="member-photo">
                        <img src="https://placehold.co/400x500/fff5f8/8b727d?text=Sarah" alt="Sarah J.">
                    </div>
                    <h4>Sarah Jenkins</h4>
                    <p>Creative Visionary</p>
                </div>
                <div class="team-member-aesthetic">
                    <div class="member-photo">
                        <img src="https://placehold.co/400x500/f8f9fa/555?text=David" alt="David K.">
                    </div>
                    <h4>David Kumar</h4>
                    <p>Lead Engineer</p>
                </div>
                <div class="team-member-aesthetic">
                    <div class="member-photo">
                        <img src="https://placehold.co/400x500/fff5f8/8b727d?text=Elena" alt="Elena M.">
                    </div>
                    <h4>Elena Markova</h4>
                    <p>Brand Strategist</p>
                </div>
            </div>
        </section>
    </div>

    <!-- Minimalist CTA -->
    <section class="aesthetic-cta">
        <div class="container text-center">
            <h2 class="cta-title-light">Experience the UnderNeat Difference</h2>
            <div class="cta-actions">
                <a href="<?php echo home_url('/all-products'); ?>" class="btn-aesthetic">Shop the Collection</a>
            </div>
        </div>
    </section>
</main>

<style>
    /* AESTHETIC LIGHT THEME STYLES */
    :root {
        --aesthetic-bg: #fcfcfc;
        --aesthetic-pink-light: #fff0f5;
        --aesthetic-pink-soft: #ffb6c1;
        --aesthetic-pink-dark: #db7093;
        --aesthetic-text: #4a4a4a;
        --aesthetic-text-light: #888;
        --aesthetic-glass: rgba(255, 255, 255, 0.7);
    }

    .about-page {
        background: var(--aesthetic-bg);
        color: var(--aesthetic-text);
        font-family: 'Inter', sans-serif;
    }

    /* Hero Aesthetic */
    .about-hero-aesthetic {
        padding: 140px 0 100px;
        background: radial-gradient(circle at top right, #fff0f5, #fcfcfc);
        position: relative;
        overflow: hidden;
        text-align: center;
    }

    .hero-tag {
        display: inline-block;
        color: var(--aesthetic-pink-dark);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 0.85rem;
        margin-bottom: 20px;
    }

    .hero-title {
        font-size: clamp(3rem, 6vw, 5rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 30px;
        color: #333;
    }

    .hero-title .accent {
        color: var(--aesthetic-pink-soft);
        font-style: italic;
        font-weight: 400;
    }

    .hero-subtitle {
        font-size: 1.25rem;
        color: var(--aesthetic-text-light);
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .hero-shapes .shape {
        position: absolute;
        filter: blur(80px);
        z-index: 0;
        opacity: 0.5;
        border-radius: 50%;
    }

    .shape-1 {
        width: 400px;
        height: 400px;
        background: #ffb6c1;
        top: -100px;
        right: -100px;
    }

    .shape-2 {
        width: 300px;
        height: 300px;
        background: #e6e6fa;
        bottom: -50px;
        left: -50px;
    }

    /* Section Styling */
    .aesthetic-section {
        padding: 100px 0;
    }

    .section-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 100px;
        align-items: center;
    }

    .section-image-wrapper {
        position: relative;
    }

    .glass-frame {
        background: var(--aesthetic-glass);
        backdrop-filter: blur(10px);
        padding: 20px;
        border-radius: 30px;
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 40px 80px rgba(0, 0, 0, 0.03);
    }

    .glass-frame img {
        width: 100%;
        border-radius: 20px;
    }

    .section-tag-light {
        color: var(--aesthetic-pink-soft);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: block;
        margin-bottom: 15px;
    }

    .section-title-elegant {
        font-size: clamp(2rem, 3.5vw, 3rem);
        font-weight: 700;
        color: #222;
        margin-bottom: 30px;
    }

    .section-text-muted {
        line-height: 1.8;
        color: #666;
        font-size: 1.1rem;
        margin-bottom: 25px;
    }

    .feature-pills {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }

    .pill {
        background: #fff;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 500;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.02);
        border: 1px solid #f0f0f0;
    }

    /* Stats Glass */
    .aesthetic-stats {
        padding: 60px 0;
    }

    .stats-glass-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        text-align: center;
    }

    .stat-card {
        background: var(--aesthetic-glass);
        backdrop-filter: blur(10px);
        padding: 50px 30px;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.5);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-val {
        display: block;
        font-size: 2.5rem;
        font-weight: 800;
        color: #333;
        margin-bottom: 10px;
    }

    .stat-desc {
        color: var(--aesthetic-text-light);
        font-size: 0.95rem;
        font-weight: 500;
    }

    /* Team Aesthetic */
    .team-aesthetic-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 40px;
        margin-top: 60px;
    }

    .team-member-aesthetic {
        text-align: center;
    }

    .member-photo {
        width: 100%;
        margin-bottom: 25px;
        border-radius: 30px;
        overflow: hidden;
        background: #fdf2f8;
    }

    .member-photo img {
        width: 100%;
        transition: transform 0.5s ease;
    }

    .team-member-aesthetic:hover .member-photo img {
        transform: scale(1.05);
    }

    .team-member-aesthetic h4 {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .team-member-aesthetic p {
        color: var(--aesthetic-text-light);
        font-size: 0.95rem;
    }

    /* CTA */
    .aesthetic-cta {
        padding: 120px 0;
        background: #fdf2f8;
        margin-top: 100px;
        border-radius: 60px 60px 0 0;
    }

    .cta-title-light {
        font-size: clamp(2.5rem, 4vw, 3.5rem);
        font-weight: 700;
        margin-bottom: 40px;
        color: #333;
    }

    .btn-aesthetic {
        display: inline-block;
        padding: 18px 45px;
        background: #222;
        color: #fff;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-aesthetic:hover {
        background: var(--aesthetic-pink-dark);
        transform: scale(1.05);
    }

    @media (max-width: 992px) {
        .section-grid {}

        .reverse .section-image {
            order: 1;
        }

        .reverse .section-content {
            order: 2;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .team-grid {
            grid-template-columns: 1fr;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }
    }
</style>

<?php get_footer(); ?>