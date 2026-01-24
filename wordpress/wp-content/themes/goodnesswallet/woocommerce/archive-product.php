<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 */

defined('ABSPATH') || exit;

get_header(); // This includes the <html>, <head>, <body>, and the Theme Header
?>

<!-- ========================================
     MAIN CONTENT - SHOP PAGE
     ======================================== -->
<main class="pb-24">

    <!-- Breadcrumb -->
    <div class="border-b border-slate-100">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-12 py-4">
            <nav class="flex items-center gap-2 text-sm">
                <a href="<?php echo home_url('/'); ?>"
                    class="text-gw-slate-light hover:text-gw-sky transition-colors">Home</a>
                <span class="breadcrumb-sep text-slate-300">/</span>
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

    <!-- Sticky Filter Bar (Visual Only for MVP) -->
    <div class="sticky top-0 z-40 bg-white/95 backdrop-blur-md filter-bar-shadow border-b border-slate-100">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-12">
            <div class="flex items-center justify-between py-4">
                <!-- Left: Results count -->
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gw-slate-light">
                        Showing <span class="font-medium text-slate-700">
                            <?php echo wc_get_loop_prop('total'); ?>
                        </span> pieces
                    </span>
                </div>

                <!-- Right: Sort -->
                <div class="flex items-center gap-3">
                    <form class="woocommerce-ordering" method="get">
                        <select name="orderby"
                            class="sort-select px-4 py-2.5 pr-10 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 bg-white hover:border-gw-sky focus:border-gw-sky focus:ring-0 focus:outline-none transition-colors cursor-pointer"
                            onchange="this.form.submit()">
                            <option value="menu_order" <?php selected(
                                'menu_order',
                                isset($_GET['orderby']) ? $_GET['orderby'] : 'menu_order'
                            ); ?>>Default Sorting</option>
                            <option value="popularity" <?php selected('popularity', isset($_GET['orderby']) ? $_GET['orderby'] : ''); ?>>Popularity</option>
                            <option value="date" <?php selected('date', isset($_GET['orderby']) ? $_GET['orderby'] : ''); ?>>Newest Arrivals</option>
                            <option value="price" <?php selected('price', isset($_GET['orderby']) ? $_GET['orderby'] : ''); ?>>Price: Low to High</option>
                            <option value="price-desc" <?php selected('price-desc', isset($_GET['orderby']) ? $_GET['orderby'] : ''); ?>>Price: High to Low</option>
                        </select>
                        <input type="hidden" name="paged" value="1" />
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="max-w-[1400px] mx-auto px-6 lg:px-12 pt-10 lg:pt-14">
        <div class="flex gap-12 lg:gap-16">

            <!-- SIDEBAR FILTERS (Visual Placeholder for now) -->
            <aside class="hidden lg:block w-64 flex-shrink-0">
                <div class="sticky top-32">
                    <div class="mb-10">
                        <h3 class="font-display text-sm font-semibold text-slate-900 uppercase tracking-wider mb-5">
                            Categories</h3>
                        <div class="space-y-4">
                            <?php
                            $categories = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true]);
                            if (!empty($categories) && !is_wp_error($categories)) {
                                foreach ($categories as $cat) {
                                    echo '<label class="filter-checkbox block text-slate-600 hover:text-slate-900">';
                                    echo '<a href="' . get_term_link($cat) . '" class="flex items-center">';
                                    echo '<span class="filter-checkmark"></span>';
                                    echo $cat->name;
                                    echo '</a>';
                                    echo '</label>';
                                }
                            } else {
                                echo '<p class="text-sm text-slate-400">No categories found.</p>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- PRODUCT GRID -->
            <div class="flex-1 min-w-0">
                <?php if (have_posts()): ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
                        <?php while (have_posts()):
                            the_post();
                            global $product;
                            // Calculate GNC: Price * 0.0003 (Example Rate)
                            $price = $product->get_price();
                            $gnc_earned = number_format((float) $price * 0.0003, 1);
                            ?>
                            <!-- Product Card -->
                            <article class="product-card group relative">
                                <div class="product-shadow"></div>

                                <!-- Image Container -->
                                <a href="<?php the_permalink(); ?>"
                                    class="block product-image-container aspect-[3/4] rounded-2xl mb-5 relative">
                                    <?php if ($product->is_on_sale()): ?>
                                        <div class="absolute top-4 left-4 z-10">
                                            <span
                                                class="glass-badge px-3 py-1.5 rounded-full text-xs font-medium text-slate-700 tracking-wide">Sale</span>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Product Image -->
                                    <?php if (has_post_thumbnail()): ?>
                                        <?php echo get_the_post_thumbnail($post->ID, 'large', ['class' => 'product-image rounded-2xl w-full h-full object-cover']); ?>
                                    <?php else: ?>
                                        <img src="https://via.placeholder.com/600x800" alt="Placeholder"
                                            class="product-image rounded-2xl w-full h-full object-cover">
                                    <?php endif; ?>
                                </a>

                                <!-- Product Info -->
                                <div class="px-1">
                                    <!-- Category/Brand as Eyebrow -->
                                    <?php
                                    $terms = get_the_terms($post->ID, 'product_cat');
                                    if ($terms && !is_wp_error($terms)) {
                                        $cat = reset($terms);
                                        echo '<p class="text-xs font-medium text-gw-slate-light uppercase tracking-wider mb-1.5">' . esc_html($cat->name) . '</p>';
                                    }
                                    ?>

                                    <!-- Product Name -->
                                    <h3 class="font-display text-lg font-medium text-slate-900 mb-3 leading-snug">
                                        <a href="<?php the_permalink(); ?>" class="hover:text-gw-sky transition-colors">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>

                                    <!-- Price Row -->
                                    <div class="flex items-center justify-between">
                                        <span class="font-display text-xl font-semibold text-slate-900">
                                            <?php echo $product->get_price_html(); ?>
                                        </span>

                                        <!-- GNC Reward Pill -->
                                        <div class="gnc-reward-pill flex items-center gap-1.5 px-3 py-1.5 rounded-full">
                                            <svg class="w-4 h-4 text-gw-gold" viewBox="0 0 24 24" fill="currentColor">
                                                <path
                                                    d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                                            </svg>
                                            <span class="font-display font-semibold text-sm text-gw-gold-dark">+
                                                <?php echo $gnc_earned; ?> GNC
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-16 flex justify-center">
                        <?php
                        // Custom Pagination to match aesthetics
                        echo paginate_links(array(
                            'prev_text' => '<span class="text-sm">Previous</span>',
                            'next_text' => '<span class="text-sm">Next</span>',
                            'type' => 'list',
                            'class' => 'flex gap-2'
                        ));
                        ?>
                    </div>

                <?php else: ?>
                    <div class="text-center py-20">
                        <h3 class="text-xl font-medium text-gw-slate">No products found</h3>
                        <p class="text-gw-slate-light mt-2">Check back soon for new treasures.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<style>
    /* Quick custom styles for pagination if needed */
    .page-numbers {
        display: flex;
        gap: 0.5rem;
    }

    .page-numbers li {
        display: inline-block;
    }

    .page-numbers li a,
    .page-numbers li span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 0.5rem;
        border: 1px solid #E2E8F0;
        color: #475569;
        font-weight: 500;
        transition: all 0.2s;
    }

    .page-numbers li a:hover,
    .page-numbers li span.current {
        border-color: #0EA5E9;
        background-color: #F0F9FF;
        color: #0EA5E9;
    }
</style>

<?php get_footer(); ?>