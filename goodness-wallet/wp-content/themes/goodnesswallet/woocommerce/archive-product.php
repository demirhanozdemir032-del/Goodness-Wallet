<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.4.0
 */

defined('ABSPATH') || exit;

get_header('shop');

/**
 * Hook: woocommerce_before_main_content.
 */
// do_action( 'woocommerce_before_main_content' );
?>

<!-- ========================================
     MAIN CONTENT - SHOP PAGE
     ======================================== -->
<main class="pb-24 bg-white">

    <!-- Breadcrumb -->
    <div class="border-b border-slate-100">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-12 py-4">
            <nav class="flex items-center gap-2 text-sm">
                <a href="<?php echo home_url(); ?>"
                    class="text-gw-slate-light hover:text-gw-sky transition-colors">Home</a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-900 font-medium">Shop</span>
            </nav>
        </div>
    </div>

    <!-- Page Header -->
    <header class="max-w-[1400px] mx-auto px-6 lg:px-12 pt-12 pb-8 lg:pt-16 lg:pb-12">
        <div class="max-w-2xl">
            <h1 class="font-display text-4xl lg:text-5xl font-semibold text-slate-900 tracking-tight mb-4">
                The Collection
            </h1>
            <p class="text-lg text-gw-slate-light leading-relaxed">
                Curated treasures with purpose. Each piece carries a story — and the power to create new ones.
            </p>
        </div>
    </header>

    <!-- Sticky Filter Bar -->
    <div class="sticky top-0 z-40 bg-white/95 backdrop-blur-md shadow-sm border-b border-slate-100">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-12">
            <div class="flex items-center justify-between py-4">

                <!-- Left: Filter Toggle & Results Info -->
                <div class="flex items-center gap-4">
                    <button id="filter-toggle"
                        class="lg:hidden flex items-center gap-2 px-4 py-2.5 border border-slate-200 rounded-xl text-slate-700 hover:border-gw-sky hover:text-gw-sky transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span class="font-medium">Filters</span>
                    </button>

                    <span class="hidden sm:inline text-sm text-gw-slate-light">
                        <?php woocommerce_result_count(); ?>
                    </span>
                </div>

                <!-- Right: Sort -->
                <div class="flex items-center gap-3">
                    <label class="hidden sm:inline text-sm text-gw-slate-light">Sort by</label>
                    <?php woocommerce_catalog_ordering(); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="max-w-[1400px] mx-auto px-6 lg:px-12 pt-10 lg:pt-14">
        <div class="flex gap-12 lg:gap-16">

            <!-- SIDEBAR FILTERS (Desktop) -->
            <aside class="hidden lg:block w-64 flex-shrink-0">
                <div class="sticky top-32">
                    <?php if (is_active_sidebar('shop-sidebar')): ?>
                        <?php dynamic_sidebar('shop-sidebar'); ?>
                    <?php else: ?>
                        <!-- Fallback Categories -->
                        <div class="mb-10">
                            <h3 class="font-display text-sm font-semibold text-slate-900 uppercase tracking-wider mb-5">
                                Category
                            </h3>
                            <div class="space-y-4">
                                <?php
                                $categories = get_terms('product_cat', array('hide_empty' => true));
                                foreach ($categories as $cat):
                                    ?>
                                    <label
                                        class="flex items-center gap-3 text-slate-600 hover:text-slate-900 cursor-pointer group">
                                        <input type="checkbox"
                                            class="w-5 h-5 border-2 border-slate-200 rounded-md text-gw-sky focus:ring-gw-sky transition-all"
                                            onclick="window.location='<?php echo get_term_link($cat); ?>'">
                                        <span class="text-sm font-medium"><?php echo $cat->name; ?></span>
                                        <span class="text-gw-slate-light text-xs opacity-60">(<?php echo $cat->count; ?>)</span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </aside>

            <!-- PRODUCT GRID -->
            <div class="flex-1 min-w-0">

                <?php if (woocommerce_product_loop()): ?>

                    <?php
                    /**
                     * Hook: woocommerce_before_shop_loop.
                     */
                    // do_action( 'woocommerce_before_shop_loop' );
                
                    woocommerce_product_loop_start();

                    if (wc_get_loop_prop('total')) {
                        while (have_posts()) {
                            the_post();

                            global $product;

                            // Data
                            $price_html = $product->get_price_html();
                            $regular_price = $product->get_regular_price();
                            if (!$regular_price)
                                $regular_price = $product->get_price();
                            $gnc_coins = number_format(floatval($regular_price) / 3500, 1);

                            $brand = $product->get_meta('_custom_brand') ?: 'Goodness';
                            $badge = $product->get_meta('_custom_badge');
                            $image_id = $product->get_image_id();
                            $image_url = $image_id ? wp_get_attachment_url($image_id) : $product->get_meta('_custom_image_url');
                            if (!$image_url)
                                $image_url = wc_placeholder_img_src();

                            ?>
                            <article
                                class="product-card group bg-white rounded-3xl p-2 transition-all duration-500 hover:-translate-y-2">
                                <!-- Shadow Logic (CSS from design) -->
                                <div
                                    class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(14,165,233,0.1)_0%,transparent_70%)] opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-3xl -z-10 blur-xl">
                                </div>

                                <!-- Image Container -->
                                <a href="<?php the_permalink(); ?>"
                                    class="block relative aspect-[3/4] rounded-2xl overflow-hidden bg-slate-50 mb-5">
                                    <?php if ($badge): ?>
                                        <div class="absolute top-4 left-4 z-10">
                                            <span
                                                class="px-3 py-1.5 rounded-full text-xs font-medium text-slate-700 bg-white/75 backdrop-blur-md border border-white/50 shadow-sm">
                                                <?php echo esc_html($badge); ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>

                                    <button
                                        class="absolute top-4 right-4 z-10 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-sm hover:shadow-md hover:scale-110 transition-all text-slate-400 hover:text-red-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </button>

                                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"
                                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                                    <div
                                        class="absolute inset-0 flex items-end justify-center pb-6 opacity-0 group-hover:opacity-100 translate-y-4 group-hover:translate-y-0 transition-all duration-500">
                                        <div
                                            class="px-6 py-3 bg-white/95 backdrop-blur-sm rounded-xl text-sm font-medium text-slate-800 shadow-xl border border-white/20">
                                            View Details
                                        </div>
                                    </div>
                                </a>

                                <!-- Info -->
                                <div class="px-3 pb-4">
                                    <p class="text-[10px] font-bold text-gw-sky uppercase tracking-[0.1em] mb-1.5">
                                        <?php echo esc_html($brand); ?></p>
                                    <h3
                                        class="font-display text-lg font-medium text-slate-900 mb-3 leading-tight group-hover:text-gw-sky transition-colors">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h3>

                                    <div class="flex items-center justify-between">
                                        <span
                                            class="font-display text-xl font-bold text-slate-900"><?php echo $price_html; ?></span>

                                        <div
                                            class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-50 border border-amber-200/50 shadow-sm shadow-amber-100">
                                            <svg class="w-4 h-4 text-amber-500" viewBox="0 0 24 24" fill="currentColor">
                                                <path
                                                    d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                                            </svg>
                                            <span class="font-display font-bold text-sm text-amber-700">+<?php echo $gnc_coins; ?>
                                                GNC</span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            <?php
                        }
                    }

                    woocommerce_product_loop_end();

                    /**
                     * Hook: woocommerce_after_shop_loop.
                     */
                    do_action('woocommerce_after_shop_loop');
                    ?>

                <?php else: ?>

                    <div class="py-24 text-center">
                        <svg class="w-16 h-16 text-slate-200 mx-auto mb-6" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <h2 class="text-2xl font-display font-semibold text-slate-900 mb-2">Products not found</h2>
                        <p class="text-gw-slate-light">Try adjusting your filters or coming back later.</p>
                    </div>

                <?php endif; ?>

            </div>
        </div>
    </div>
</main>

<?php
get_footer('shop');