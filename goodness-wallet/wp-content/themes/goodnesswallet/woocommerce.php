<?php
/**
 * WooCommerce Template Wrapper
 *
 * This file is the main wrapper for all WooCommerce pages.
 * It ensures WooCommerce templates are used instead of page.php or front-page.php.
 *
 * @package GoodnessWallet
 */

defined('ABSPATH') || exit;

// For shop/archive and single product pages, use our custom templates
if (is_shop() || is_product_category() || is_product_tag()) {
    // Load custom archive-product template
    get_template_part('woocommerce/archive', 'product');
} elseif (is_product()) {
    // Load custom single-product template
    get_template_part('woocommerce/single', 'product');
} else {
    // For other WooCommerce pages (cart, checkout, account), use default wrapper
    get_header('shop');
    ?>
    <main class="woocommerce-main bg-white min-h-screen py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php woocommerce_content(); ?>
        </div>
    </main>
    <?php
    get_footer('shop');
}
