<?php
/**
 * Template Name: Contact Page
 * Description: Dedicated page with a functional AJAX contact form.
 */

get_header();
?>

<main id="main" class="site-main contact-page-template">
    <!-- CONTACT HERO -->
    <header class="contact-hero section-padding"
        style="background: #fafafa; border-bottom: 1px solid #eee; padding: 100px 0;">
        <div class="container text-center">
            <h1 class="page-title" style="font-size: 3.5rem; font-weight: 800; margin-bottom: 20px;">Contact Us</h1>
            <p class="subtitle" style="font-size: 1.2rem; color: #666; max-width: 600px; margin: 0 auto;">We're here to
                help you find your perfect fit. Send us a message and our team will get back to you shortly.</p>
        </div>
    </header>

    <section class="contact-content-section section-padding" style="padding: 100px 0;">
        <div class="container">
            <div class="contact-grid-2"
                style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 80px; align-items: start;">
                <!-- INFO COLUMN -->
                <div class="contact-info-col">
                    <div class="info-block mb-40" style="margin-bottom: 40px;">
                        <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 15px;">Our Headquarters</h3>
                        <p style="line-height: 1.6; color: #555;">Kathmandu, Nepal<br>Shapewear District, UN 44600</p>
                    </div>
                    <div class="info-block mb-40" style="margin-bottom: 40px;">
                        <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 15px;">Customer Support</h3>
                        <p style="line-height: 1.6; color: #555;">Email: hello@underneat.com<br>Phone: +977-XXX-XXXXXXX
                        </p>
                    </div>
                    <div class="info-block mb-40" style="margin-bottom: 40px;">
                        <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 15px;">Operating Hours</h3>
                        <p style="line-height: 1.6; color: #555;">Sunday - Friday<br>9:00 AM - 6:00 PM NPT</p>
                    </div>
                </div>

                <!-- FORM COLUMN -->
                <div class="contact-form-col">
                    <form class="blog-contact-form" id="main-contact-form">
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Full Name *</label>
                                <input type="text" name="name" placeholder="E.g. Jane Doe" required>
                            </div>
                            <div class="form-group">
                                <label>Email Address *</label>
                                <input type="email" name="email" placeholder="jane@example.com" required>
                            </div>
                        </div>
                        <div class="form-group" style="margin-top:20px;">
                            <label>Subject</label>
                            <input type="text" name="subject" placeholder="How can we help?">
                        </div>
                        <div class="form-group full-width" style="margin-top:20px;">
                            <label>Message *</label>
                            <textarea name="message" rows="6" placeholder="Your message here..." required></textarea>
                        </div>
                        <div class="form-submit" style="margin-top:30px;">
                            <button type="submit" class="btn-primary btn-lg" style="width: 100%;">Send Message</button>
                        </div>
                        <div id="form-msg" class="text-center" style="display:none; margin-top:20px; font-weight: 700;">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const f = document.getElementById('main-contact-form');
        const m = document.getElementById('form-msg');
        if (f) {
            f.addEventListener('submit', function (e) {
                e.preventDefault();
                const btn = f.querySelector('button[type="submit"]');
                const originalText = btn.innerText;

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
                            m.innerText = data.data.message || 'Error occurred.';
                            m.style.color = 'red';
                            m.style.display = 'block';
                        }
                    })
                    .catch(err => {
                        m.innerText = 'Network error.';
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