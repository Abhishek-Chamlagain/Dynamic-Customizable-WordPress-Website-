<?php
/**
 * Default Page Template
 */

get_header();

// Breadcrumbs helper
underneat_breadcrumbs();
?>

<main id="main" class="site-main generic-page">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php while (have_posts()):
                    the_post(); ?>
                    <header class="page-header mb-5">
                        <h1 class="page-title text-center">
                            <?php the_title(); ?>
                        </h1>
                        <div class="title-underline mx-auto"></div>
                    </header>

                    <article id="post-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
                        <div class="post-body-text">
                            <?php the_content(); ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</main>

<style>
    .generic-page {
        background-color: #fdfdfd;
    }

    .page-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1a1a2e;
    }

    .title-underline {
        width: 60px;
        height: 4px;
        background: var(--un-brand-red);
        border-radius: 2px;
        margin-top: 15px;
    }

    .page-content {
        background: #fff;
        padding: 60px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
    }

    .post-body-text {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #4b5563;
    }

    .post-body-text h2 {
        color: #1a1a2e;
        font-weight: 700;
        margin-top: 40px;
    }

    @media (max-width: 768px) {
        .page-content {
            padding: 30px 20px;
        }
    }
</style>

<?php get_footer(); ?>