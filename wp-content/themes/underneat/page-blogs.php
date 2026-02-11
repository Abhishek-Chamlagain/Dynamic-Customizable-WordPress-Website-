<?php
/**
 * Template Name: Hybrid Blog Page
 * Description: Lists 6 curated posts, Company Info, and Contact Form. Now supports Single View.
 */

get_header();

// 1. Load Blog Data
$all_posts = underneat_get_blog_posts();

// 2. Check for Single Post Slug (passed from functions.php)
$requested_slug = get_query_var('underneat_blog_slug');
$single_post = ($requested_slug && isset($all_posts[$requested_slug])) ? $all_posts[$requested_slug] : null;

// 3. Render Detail View or List View
if ($single_post):
    /**
     * --- SINGLE BLOG POST VIEW ---
     */
    ?>
    <main id="main" class="site-main blog-detail-page">
        <!-- DETAIL HERO -->
        <section class="blog-detail-hero">
            <div class="container text-center">
                <nav class="detail-breadcrumbs mb-30">
                    <a href="<?php echo home_url('/blogs'); ?>">← Back to All Blogs</a>
                </nav>
                <div class="post-meta mb-20">
                    <span class="post-date">📅 <?php echo $single_post['date']; ?></span>
                    <span class="meta-sep"> / </span>
                    <span class="post-cat"><?php echo $single_post['category']; ?></span>
                </div>
                <h1 class="detail-title"><?php echo $single_post['title']; ?></h1>
            </div>

            <div class="hero-image-container container">
                <img src="<?php echo $single_post['image']; ?>" alt="<?php echo esc_attr($single_post['title']); ?>"
                    class="full-width-img">
            </div>
        </section>

        <!-- POST CONTENT -->
        <article class="post-content-section section-padding">
            <div class="container container-medium">
                <div class="post-body-text typography">
                    <?php echo $single_post['content']; ?>
                </div>

                <footer class="post-footer-tags text-center mt-50">
                    <div class="post-tags">
                        <?php foreach ($single_post['tags'] as $tag): ?>
                            <span class="tag-pill"><?php echo $tag; ?></span>
                        <?php endforeach; ?>
                    </div>
                </footer>
            </div>
        </article>

        <!-- CTA / CONTACT SECTION (Shared with List View) -->
        <section class="bottom-cta section-padding" style="background: #fafafa; border-top: 1px solid #eee;">
            <div class="container text-center">
                <h2>Loved this post?</h2>
                <p>Learn more about how UnderNeat shapewear can empower your daily style.</p>
                <div class="cta-btns mt-30" style="display: flex; justify-content: center; gap: 20px; align-items: center;">
                    <a href="<?php echo home_url('/all-products'); ?>" class="btn-primary">Shop Collection</a>
                    <a href="<?php echo home_url('/blogs'); ?>#hybrid-contact-form" class="btn-outline">Ask a Question</a>
                </div>
            </div>
        </section>
    </main>

<?php else:
    /**
     * --- BLOG LIST VIEW (Original Hybrid Layout) ---
     */
    ?>
    <main id="main" class="site-main blog-list-page">
        <!-- PAGE HEADER -->
        <header class="blog-list-header section-padding">
            <div class="container text-center">
                <h1 class="page-title">The Blog</h1>
                <p class="subtitle text-center">Discover fashion tips, styling guides, shapewear care tutorials, and
                    inspiring content to help you feel confident and beautiful in your UnderNeat collection</p>
            </div>
        </header>

        <!-- BLOG POST LAYOUT (List View) -->
        <section class="blog-posts-list section-padding">
            <div class="container">
                <div class="posts-vertical-list">
                    <?php foreach ($all_posts as $post): ?>
                        <article class="blog-card-list">
                            <div class="post-image">
                                <a href="<?php echo home_url('/blogs/' . $post['slug']); ?>">
                                    <img src="<?php echo $post['image']; ?>" alt="<?php echo esc_attr($post['title']); ?>"
                                        class="card-img">
                                </a>
                            </div>
                            <div class="post-info">
                                <div class="meta-row">
                                    <span class="post-date">📅 <?php echo $post['date']; ?></span>
                                    <span class="post-cat"><?php echo $post['category']; ?></span>
                                </div>
                                <h2 class="post-title-large">
                                    <a href="<?php echo home_url('/blogs/' . $post['slug']); ?>"
                                        style="text-decoration:none; color:inherit;">
                                        <?php echo $post['title']; ?>
                                    </a>
                                </h2>
                                <p class="post-excerpt"><?php echo $post['excerpt']; ?></p>
                                <div class="post-tags">
                                    <?php foreach ($post['tags'] as $tag): ?>
                                        <span class="tag-pill"><?php echo $tag; ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="pagination-footer">
                    <a href="#" class="btn-older-posts">Older posts &gt;</a>
                </div>
            </div>
        </section>

        <!-- COMPANY INFO SECTION -->
        <section class="company-brand-story section-padding"
            style="background: #fafafa; border-top: 1px solid #eee; border-bottom: 1px solid #eee;">
            <div class="container text-center">
                <h2 class="section-title">About UnderNeat</h2>
                <div class="story-content"
                    style="max-width: 800px; margin: 0 auto; line-height: 1.8; font-size: 1.1rem; color: #444; text-align: justify;">
                    <p>
                        UnderNeat is a premium shapewear brand dedicated to empowering women with confidence and comfort.
                        We specialize in high-quality, innovative shapewear solutions including bodysuits, wireless bras,
                        high waist briefs, and butt-lifting garments. Our Valentine Collection features carefully curated
                        pieces designed to make you feel beautiful and confident. Using SENSIL fabric technology,
                        we ensure maximum comfort, support, and durability in every product.
                    </p>
                </div>
            </div>
        </section>

        <!-- CONTACT FORM SECTION -->
        <section class="contact-form-section section-padding">
            <div class="container text-center">
                <div class="mb-50">
                    <h2 class="section-title">Contact Us</h2>
                    <p>Have questions? We'd love to hear from you.</p>
                </div>

                <form class="blog-contact-form" id="hybrid-contact-form">
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Name *</label>
                            <input type="text" name="name" placeholder="Full name" required>
                        </div>
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" placeholder="Email address" required>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" placeholder="Optional">
                        </div>
                        <div class="form-group">
                            <label>Subject</label>
                            <input type="text" name="subject" placeholder="Regarding...">
                        </div>
                        <div class="form-group full-width">
                            <label>Message *</label>
                            <textarea name="message" rows="5" placeholder="How can we help?" required></textarea>
                        </div>
                    </div>
                    <div class="form-submit text-center" style="margin-top:30px;">
                        <button type="submit" class="btn-primary btn-lg">Submit Message</button>
                    </div>
                    <div id="form-msg" style="display:none; margin-top:20px; font-weight: 700;"
                        class="text-center"></div>
                </form>
            </div>
        </section>
    </main>
<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const f = document.getElementById('hybrid-contact-form');
        const m = document.getElementById('form-msg');
        if (f) {
            f.addEventListener('submit', function (e) {
                e.preventDefault();
                const btn = f.querySelector('button[type="submit"]');
                const originalText = btn.innerText;

                // Loading state
                btn.innerText = 'Sending...';
                btn.disabled = true;
                f.style.opacity = '0.7';

                const formData = new FormData(f);
                formData.append('action', 'underneat_contact');

                fetch(underneat_ajax.ajax_url, {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            f.reset();
                            m.innerText = data.data.message;
                            m.style.color = 'green';
                            m.style.display = 'block';
                        } else {
                            m.innerText = data.data.message || 'Error sending message.';
                            m.style.color = 'red';
                            m.style.display = 'block';
                        }
                    })
                    .catch(err => {
                        m.innerText = 'Connection error. Please try again.';
                        m.style.color = 'red';
                        m.style.display = 'block';
                    })
                    .finally(() => {
                        btn.innerText = originalText;
                        btn.disabled = false;
                        f.style.opacity = '1';
                    });
            });
        }
    });
</script>

<?php get_footer(); ?>