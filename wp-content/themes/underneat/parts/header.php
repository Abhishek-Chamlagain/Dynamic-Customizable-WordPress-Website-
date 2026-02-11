<?php
/**
 * Theme Header
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="site-header-wrapper" id="site-header">
        <?php
        get_template_part('parts/header/announcement');
        get_template_part('parts/header/top-bar');
        get_template_part('parts/header/navigation');
        ?>
    </header>

    <?php

    get_template_part('parts/header/cart-drawer');
    ?>