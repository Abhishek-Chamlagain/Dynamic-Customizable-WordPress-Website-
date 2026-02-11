<?php
/**
 * Main Index Fallback
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container" style="padding: 60px 5%;">
        <?php
        if (have_posts()):
            while (have_posts()):
                the_post();
                the_content();
            endwhile;
        endif;
        ?>
    </div>
</main>

<?php get_footer(); ?>