<?php
/**
 * Template Name: Cart Page
 *
 * Specific template for the Cart page (slug: cart) to ensure
 * no sidebar is loaded and full-width layout is used.
 *
 * @package nextcore
 */

get_header();
?>

<main id="primary" class="site-main w-full">

    <?php
    while (have_posts()):
        the_post();

        // Output content (contains the [woocommerce_cart] shortcode)
        the_content();

    endwhile;
    ?>

</main><!-- #main -->

<?php
// Explicitly NOT calling get_sidebar();
get_footer();
