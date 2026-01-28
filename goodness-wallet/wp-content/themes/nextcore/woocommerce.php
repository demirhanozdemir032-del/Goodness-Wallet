<?php
/**
 * The template for displaying WooCommerce pages
 *
 * This template handles WooCommerce page routing.
 * For product archives (shop page), we load our custom template directly.
 * For other WooCommerce pages (cart, checkout, account), we use woocommerce_content().
 *
 * @package nextcore
 */

// For product archives (shop, category, tag pages), load our custom template directly
if (is_shop() || is_product_taxonomy()) {
    get_template_part('woocommerce/archive', 'product');
} else {
    // For other WooCommerce pages (cart, checkout, my-account, single product)
    get_header();
    ?>

    <main id="primary" class="site-main w-full">
        <?php woocommerce_content(); ?>
    </main><!-- #main -->

    <?php
    get_footer();
}
