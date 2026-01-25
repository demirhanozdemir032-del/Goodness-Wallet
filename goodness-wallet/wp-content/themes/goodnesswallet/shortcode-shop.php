<?php
/**
 * Shortcode: [goodness_shop]
 * Renders the custom Shop Page design manually via a shortcode.
 * Use this on a standard Page if archive-product.php fails to load.
 */

function gw_shop_shortcode($atts)
{
    ob_start();

    // 1. Get GNC Settings
    $exchange_rate = (float) get_option('gw_gnc_exchange_rate', 3500);
    $calc_logic = get_option('gw_gnc_calc_logic', 'floor');

    // 2. Custom Query for Products
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 12,
        'paged' => $paged,
        'status' => 'publish'
    );

    // Handle Sorting if needed (simplified for MVP)
    // $args['orderby'] = ...

    $shop_query = new WP_Query($args);
    ?>

    <div class="shop-shortcode-wrapper">
        <!-- Sticky Filter Bar (Simplified) -->
        <div class="sticky top-0 z-40 bg-white/95 backdrop-blur-md filter-bar-shadow border-b border-slate-100 mb-8">
            <div class="max-w-[1400px] mx-auto px-0 py-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gw-slate-light">
                        Showing
                        <?php echo $shop_query->post_count; ?> of
                        <?php echo $shop_query->found_posts; ?> pieces
                    </span>
                    <!-- You can add sort dropdown here later -->
                </div>
            </div>
        </div>

        <div class="flex gap-12 lg:gap-16">

            <!-- Sidebar -->
            <aside class="hidden lg:block w-64 flex-shrink-0">
                <div class="sticky top-32">
                    <div class="mb-10">
                        <h3 class="font-display text-sm font-semibold text-slate-900 uppercase tracking-wider mb-5">
                            Category
                        </h3>
                        <ul class="space-y-3 text-sm text-slate-600">
                            <?php
                            $cats = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true]);
                            if (!empty($cats) && !is_wp_error($cats)) {
                                foreach ($cats as $cat) {
                                    echo '<li><a href="' . get_term_link($cat) . '" class="hover:text-gw-sky">' . esc_html($cat->name) . '</a></li>';
                                }
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </aside>

            <!-- Product Grid -->
            <div class="flex-1 min-w-0">
                <?php if ($shop_query->have_posts()): ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
                        <?php while ($shop_query->have_posts()):
                            $shop_query->the_post();
                            global $product;
                            if (!is_object($product))
                                $product = wc_get_product(get_the_ID());

                            // GNC Calc
                            $price = $product->get_price();
                            $gnc_earned = ($exchange_rate > 0 && $price > 0) ? floor($price / $exchange_rate) : 0;
                            ?>
                            <article class="product-card group relative bg-white transition-all duration-500 hover:-translate-y-2">
                                <div
                                    class="product-shadow absolute bottom-[-20px] left-[10%] right-[10%] h-[40px] opacity-0 transition-opacity duration-500 blur-[15px] group-hover:opacity-100 bg-sky-200">
                                </div>

                                <a href="<?php the_permalink(); ?>"
                                    class="block product-image-container aspect-[3/4] rounded-2xl mb-5 relative overflow-hidden bg-slate-50">
                                    <?php if ($product->is_on_sale()): ?>
                                        <div class="absolute top-4 left-4 z-10"><span
                                                class="glass-badge px-3 py-1.5 rounded-full text-xs font-medium bg-white/80">Sale</span>
                                        </div>
                                    <?php endif; ?>
                                    <?php echo $product->get_image('woocommerce_thumbnail', ['class' => 'product-image w-full h-full object-cover transition-transform duration-700 group-hover:scale-105']); ?>
                                </a>

                                <div class="px-1">
                                    <h3 class="font-display text-lg font-medium text-slate-900 mb-3">
                                        <a href="<?php the_permalink(); ?>" class="hover:text-gw-sky">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>
                                    <div class="flex items-center justify-between">
                                        <span class="font-display text-xl font-semibold text-slate-900">
                                            <?php echo $product->get_price_html(); ?>
                                        </span>
                                        <?php if ($gnc_earned > 0): ?>
                                            <div
                                                class="gnc-reward-pill flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-50 border border-amber-200">
                                                <span class="font-display font-semibold text-sm text-amber-600">+
                                                    <?php echo $gnc_earned; ?> GNC
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-16 flex justify-center">
                        <?php
                        echo paginate_links(array(
                            'total' => $shop_query->max_num_pages,
                            'current' => $paged,
                            'prev_text' => '&larr;',
                            'next_text' => '&rarr;',
                            'type' => 'list'
                        ));
                        ?>
                    </div>
                <?php else: ?>
                    <p class="text-center py-20">No products found.</p>
                <?php endif;
                wp_reset_postdata(); ?>
            </div>
        </div>
    </div>

    <?php
    return ob_get_clean();
}
add_shortcode('goodness_shop', 'gw_shop_shortcode');
