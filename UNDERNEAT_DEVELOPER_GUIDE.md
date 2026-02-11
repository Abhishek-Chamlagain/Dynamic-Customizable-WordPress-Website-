# Underneat WordPress E-commerce: Developer Guide

Welcome to the **Underneat** project. This is a bespoke WordPress-based e-commerce platform designed for high performance and visual excellence, specifically tailored for the Underneat shapewear brand.

## 🚀 Key Project Highlights

### 1. Bespoke E-commerce Architecture (No WooCommerce)
Unlike many WordPress stores, this project **does not use WooCommerce**. Instead, it uses a custom-built product system for maximum flexibility and speed:
- **Custom Post Type**: `product` (Defined in `inc/post-types.php`).
- **Custom Taxonomy**: `product_cat` for product categories.
- **Custom Meta**: Prices, sizes, colors, and compression levels are stored as standard post meta (e.g., `_price`, `_size_variants`).

### 2. Custom Routing & Templates
The theme uses a "forced template" logic in `functions.php` to handle complex URLs:
- **/my-account/**: Automatically routes to `page-account.php`.
- **/blogs/**: Automatically routes to `page-blogs.php` (handles both listing and single detail views).
- **Collection Pages**: Multiple collection pages (New Arrivals, Valentine, etc.) all use the `page-collection.php` template.

### 3. Design System & Tokens
The project follows a strict design system located in `inc/design-tokens.php`:
- **Colors & Typography**: Defined as a PHP array and automatically injected as CSS variables (`:root`) in the `<head>`.
- **CSS Variables**: Use the `--un-color-*` or `--un-font-*` prefix in your stylesheets.
- **Main Styles**: Located in `assets/css/main.css`.

### 4. Database Seeder
There is a built-in seeder to quickly populate the environment with demo data:
- **File**: `inc/seeder.php`.
- **Usage**: Accessible via the WordPress admin dashboard (a notice appears if the product catalog is empty).
- **Data**: Programmatically creates 16 products with full metadata, categories, and categories.

## 📁 Theme Directory Structure (`wp-content/themes/underneat/`)

| Folder/File | Description |
| :--- | :--- |
| `inc/` | Core logic: Design tokens, Post types, Seeder, and Mock data. |
| `parts/` | Reusable template components (Header, Footer, Cart Drawer, Filters). |
| `assets/` | Compiled CSS (`main.css`) and JS (`theme-bundle.js`). |
| `front-page.php` | The main landing page template. |
| `single-product.php`| Custom Product Detail Page (PDP). |
| `page-account.php` | User dashboard (Profile, Orders, etc.). |
| `functions.php` | Main theme bridge, AJAX handlers, and routing logic. |

## 🛠️ Development & Environment

### Docker Configuration
The project is optimized for a Docker environment:
- **`wp-config-docker.php`**: Pre-configured for a Docker MySQL setup.
- **Database**: Standard MySQL (credentials usually managed via environment variables).

### AJAX Integration
All interactive features (Search, Profile Updates, Contact Form) are handled via native WordPress AJAX in `functions.php`:
- `underneat_search`
- `underneat_update_profile`
- `underneat_contact`

## 📝 Major Things to Note
- **Custom Fields**: Most product data is managed via the "Custom Fields" box in the WordPress editor or programmatically via the seeder.
- **Responsive Design**: Custom CSS is used throughout to ensure a premium mobile experience.
- **No Heavy Plugins**: The site stays fast by avoiding heavy plugins and relying on clean, native PHP/WP code.
