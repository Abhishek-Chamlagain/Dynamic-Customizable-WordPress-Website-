# Underneat Theme: Function Reference

This document provides a detailed explanation of the core functions that power the **Underneat** e-commerce platform.

## 🔑 Core Setup & Routing

### `underneat_setup()`
*   **Location**: `functions.php`
*   **Purpose**: Initializes standard WordPress theme features.
*   **Details**:
    *   Registers support for `title-tag`, `post-thumbnails`, and `html5`.
    *   Defines three primary navigation menus: `primary` (Main Nav), `top` (Club/Cart), and `footer`.

### `underneat_force_account_template()` & `underneat_force_blog_template()`
*   **Location**: `functions.php`
*   **Purpose**: Hand-crafted routing logic for virtual pages.
*   **Details**:
    *   Intercepts requests to `/my-account/` or `/blogs/` before WordPress loads the default template.
    *   Checks for sub-path slugs (e.g., `/my-account/profile` or `/blogs/post-slug`).
    *   Injects query variables (`underneat_account_section` or `underneat_blog_slug`) and kills the execution to load specific template files (`page-account.php` or `page-blogs.php`).

---

## 🛍️ E-commerce & Catalog Logic

### `underneat_register_post_types()`
*   **Location**: `inc/post-types.php`
*   **Purpose**: Creates the `product` post type.
*   **Details**:
    *   Sets up the `product` slug.
    *   Adds support for `title`, `editor`, `thumbnail`, and `custom-fields`.
    *   Registers the `product_cat` taxonomy (Category) for organizing products.

### `underneat_seed_data()`
*   **Location**: `inc/seeder.php`
*   **Purpose**: Populates the database with demo products and categories.
*   **Details**:
    *   Loops through hardcoded arrays of categories and products.
    *   Uses `wp_insert_term` and `wp_insert_post` to create entries.
    *   Crucially sets metadata like `_price`, `_color_variants`, and `_compression_level` for each product.

---

## ⚡ AJAX & Interactive Features

### `underneat_ajax_search()`
*   **Location**: `functions.php`
*   **Action**: `wp_ajax_underneat_search`
*   **Purpose**: Powers the real-time search bar.
*   **Details**: Performs a `WP_Query` on the `product` post type and returns a JSON array containing the title, URL, and thumbnail of matching products.

### `underneat_ajax_update_profile()`
*   **Location**: `functions.php`
*   **Action**: `wp_ajax_underneat_update_profile`
*   **Purpose**: Handles user profile edits in the "My Account" section.
*   **Details**:
    *   Verifies security via `check_ajax_referer`.
    *   Updates standard WP user fields (`first_name`, `last_name`, `user_email`).
    *   Updates custom meta fields (`user_location`, `user_contact_no`).

---

## 🎨 Styling & Design

### `underneat_get_tokens()`
*   **Location**: `inc/design-tokens.php`
*   **Purpose**: Centralized source of truth for the design system.
*   **Details**: Returns a structured array containing brand colors (Coral, Nude, Charcoal), typography settings, spacing scales, and border-radius values.

### `underneat_generate_css_vars()`
*   **Location**: `inc/design-tokens.php`
*   **Purpose**: Bridges PHP tokens and CSS.
*   **Details**: Iterates through the tokens array and generates a `:root` block of CSS variables (e.g., `--un-color-primary-500`), which is then injected into the page via `wp_add_inline_style`.

---

## 🛠️ Utility Helpers

### `underneat_breadcrumbs()`
*   **Location**: `functions.php`
*   **Purpose**: Renders site navigation breadcrumbs.
*   **Details**: Logic to detect the current page level and output a "Home > Page Title" trail for better SEO and UX.
