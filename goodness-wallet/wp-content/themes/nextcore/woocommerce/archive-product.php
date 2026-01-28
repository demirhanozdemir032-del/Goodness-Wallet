<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * @version 3.4.0
 */

defined('ABSPATH') || exit;

get_header();

?>

<!-- ========================================
     MAIN CONTENT - SHOP PAGE
     ======================================== -->
<main class="pb-24 bg-white min-h-screen">

    <!-- Breadcrumb -->
    <div class="border-b border-slate-100">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-12 py-4">
            <nav class="flex items-center gap-2 text-sm">
                <a href="<?php echo home_url(); ?>" class="text-gw-slate-light hover:text-gw-sky transition-colors">Ana
                    Sayfa</a>
                <span class="breadcrumb-sep">/</span>
                <span class="text-slate-900 font-medium">Mağaza</span>
            </nav>
        </div>
    </div>

    <!-- Page Header -->
    <header class="max-w-[1400px] mx-auto px-6 lg:px-12 pt-12 pb-8 lg:pt-16 lg:pb-12">
        <div class="max-w-2xl">
            <h1 class="font-display text-4xl lg:text-5xl font-semibold text-slate-900 tracking-tight mb-4">
                Koleksiyon
            </h1>
            <p class="text-lg text-gw-slate-light leading-relaxed">
                Amaç odaklı özenle seçilmiş hazineler. Her parça bir hikaye taşır — ve yenilerini yaratma gücüne
                sahiptir.
            </p>
        </div>
    </header>

    <!-- Sticky Filter Bar -->
    <div class="sticky top-0 z-40 bg-white/95 backdrop-blur-md filter-bar-shadow">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-12">
            <div class="flex items-center justify-between py-4 border-b border-slate-100">

                <!-- Left: Filter Toggle & Active Filters -->
                <div class="flex items-center gap-4 flex-wrap">
                    <!-- Mobile Filter Button -->
                    <button id="filter-toggle"
                        class="lg:hidden flex items-center gap-2 px-4 py-2.5 border border-slate-200 rounded-xl text-slate-700 hover:border-gw-sky hover:text-gw-sky transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span class="font-medium">Filtreler</span>
                    </button>

                    <!-- Results count -->
                    <span class="text-sm text-gw-slate-light">
                        <span class="font-medium text-slate-700"><?php echo $wp_query->found_posts; ?></span> /
                        <span class="font-medium text-slate-700"><?php
                        $total_products = wp_count_posts('product');
                        echo $total_products->publish;
                        ?></span> ürün gösteriliyor
                    </span>

                    <!-- Active Filter Tags -->
                    <div class="hidden lg:flex items-center gap-2 ml-4">
                        <button
                            class="active-filter-tag inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-medium text-gw-sky">
                            Bags
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                        <button
                            class="active-filter-tag inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-medium text-gw-sky">
                            Vintage
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                        <button class="text-sm text-gw-slate-light hover:text-gw-sky transition-colors ml-2">
                            Temizle
                        </button>
                    </div>
                </div>

                <!-- Right: Sort -->
                <div class="flex items-center gap-3">
                    <label class="hidden sm:inline text-sm text-gw-slate-light">Sırala</label>
                    <form class="woocommerce-ordering" method="get">
                        <select name="orderby"
                            class="sort-select text-sm font-medium text-slate-700 bg-white border border-slate-200 rounded-xl px-4 py-2.5 pr-10 cursor-pointer hover:border-gw-sky transition-colors focus:outline-none focus:ring-2 focus:ring-gw-sky/20"
                            aria-label="Shop order">
                            <option value="menu_order" <?php selected(isset($_GET['orderby']) ? $_GET['orderby'] : 'menu_order', 'menu_order'); ?>>En Yeniler</option>
                            <option value="popularity" <?php selected(isset($_GET['orderby']) ? $_GET['orderby'] : '', 'popularity'); ?>>Popüler</option>
                            <option value="price" <?php selected(isset($_GET['orderby']) ? $_GET['orderby'] : '', 'price'); ?>>Fiyat: Düşükten Yükseğe</option>
                            <option value="price-desc" <?php selected(isset($_GET['orderby']) ? $_GET['orderby'] : '', 'price-desc'); ?>>Fiyat: Yüksekten Düşüğe</option>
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

            <!-- ========================================
                 SIDEBAR FILTERS (Desktop)
                 ======================================== -->
            <aside class="hidden lg:block w-64 flex-shrink-0">
                <div class="sticky top-32">

                    <!-- Category Filter -->
                    <div class="mb-10">
                        <h3 class="font-display text-sm font-semibold text-slate-900 uppercase tracking-wider mb-5">
                            KATEGORİ
                        </h3>
                        <div class="space-y-4">
                            <?php
                            $product_categories = get_terms(array(
                                'taxonomy' => 'product_cat',
                                'hide_empty' => true,
                                'parent' => 0
                            ));
                            if ($product_categories && !is_wp_error($product_categories)):
                                foreach ($product_categories as $category):
                                    $count = $category->count;
                                    ?>
                                    <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                        <input type="checkbox" data-filter="category"
                                            value="<?php echo esc_attr($category->slug); ?>">
                                        <span class="filter-checkmark"></span>
                                        <?php echo esc_html($category->name); ?>
                                        <span class="text-gw-slate-light text-sm ml-1">(<?php echo $count; ?>)</span>
                                    </label>
                                <?php endforeach; else: ?>
                                <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                    <input type="checkbox" checked>
                                    <span class="filter-checkmark"></span>
                                    Çantalar & Cüzdanlar
                                    <span class="text-gw-slate-light text-sm ml-1">(42)</span>
                                </label>
                                <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                    <input type="checkbox">
                                    <span class="filter-checkmark"></span>
                                    Yeni Gibi
                                    <span class="text-gw-slate-light text-sm ml-1">(23)</span>
                                </label>
                                <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                    <input type="checkbox">
                                    <span class="filter-checkmark"></span>
                                    Mücevher
                                    <span class="text-gw-slate-light text-sm ml-1">(35)</span>
                                </label>
                                <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                    <input type="checkbox">
                                    <span class="filter-checkmark"></span>
                                    Aksesuarlar
                                    <span class="text-gw-slate-light text-sm ml-1">(24)</span>
                                </label>
                                <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                    <input type="checkbox">
                                    <span class="filter-checkmark"></span>
                                    Giyim
                                    <span class="text-gw-slate-light text-sm ml-1">(19)</span>
                                </label>
                                <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                    <input type="checkbox">
                                    <span class="filter-checkmark"></span>
                                    Sanat & Koleksiyon
                                    <span class="text-gw-slate-light text-sm ml-1">(8)</span>
                                </label>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Condition Filter -->
                    <div class="mb-10">
                        <h3 class="font-display text-sm font-semibold text-slate-900 uppercase tracking-wider mb-5">
                            DURUM
                        </h3>
                        <div class="space-y-4">
                            <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                <input type="checkbox" checked>
                                <span class="filter-checkmark"></span>
                                Vintage
                                <span class="text-gw-slate-light text-sm ml-1">(67)</span>
                            </label>
                            <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                <input type="checkbox">
                                <span class="filter-checkmark"></span>
                                İkinci El
                                <span class="text-gw-slate-light text-sm ml-1">(54)</span>
                            </label>
                            <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                <input type="checkbox">
                                <span class="filter-checkmark"></span>
                                Yeni Gibi
                                <span class="text-gw-slate-light text-sm ml-1">(23)</span>
                            </label>
                            <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                <input type="checkbox">
                                <span class="filter-checkmark"></span>
                                Rare
                                <span class="text-gw-slate-light text-sm ml-1">(12)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Price Range -->
                    <div class="mb-10">
                        <h3 class="font-display text-sm font-semibold text-slate-900 uppercase tracking-wider mb-5">
                            FİYAT ARALIĞI
                        </h3>
                        <div class="space-y-4">
                            <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                <input type="checkbox">
                                <span class="filter-checkmark"></span>
                                ₺5,000 Altı
                            </label>
                            <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                <input type="checkbox">
                                <span class="filter-checkmark"></span>
                                ₺5,000 - ₺15,000
                            </label>
                            <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                <input type="checkbox">
                                <span class="filter-checkmark"></span>
                                ₺15,000 - ₺50,000
                            </label>
                            <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                <input type="checkbox">
                                <span class="filter-checkmark"></span>
                                ₺50,000 Üzeri
                            </label>
                        </div>
                    </div>

                    <!-- Brand Filter -->
                    <div class="mb-10">
                        <h3 class="font-display text-sm font-semibold text-slate-900 uppercase tracking-wider mb-5">
                            MARKA
                        </h3>
                        <div class="space-y-4">
                            <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                <input type="checkbox">
                                <span class="filter-checkmark"></span>
                                Chanel
                            </label>
                            <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                <input type="checkbox">
                                <span class="filter-checkmark"></span>
                                Hermès
                            </label>
                            <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                <input type="checkbox">
                                <span class="filter-checkmark"></span>
                                Louis Vuitton
                            </label>
                            <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                <input type="checkbox">
                                <span class="filter-checkmark"></span>
                                Rolex
                            </label>
                            <label class="filter-checkbox block text-slate-600 hover:text-slate-900">
                                <input type="checkbox">
                                <span class="filter-checkmark"></span>
                                Cartier
                            </label>
                        </div>
                        <button class="mt-4 text-sm text-gw-sky hover:text-gw-sky-dark font-medium transition-colors">
                            + Daha fazla marka göster
                        </button>
                    </div>

                </div>
            </aside>

            <!-- ========================================
                 PRODUCT GRID
                 ======================================== -->
            <div class="flex-1 min-w-0">

                <?php if (have_posts()): ?>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">

                        <?php while (have_posts()):
                            the_post();
                            global $product;
                            if (empty($product) || !$product->is_visible()) {
                                continue;
                            }
                            ?>

                            <!-- Product Card -->
                            <?php
                            // Get random badge for demo (Production: use product attribute)
                            $badges = ['Vintage', 'Nadir', 'Yeni Gibi', 'İkinci El'];
                            $badge_colors = [
                                'Vintage' => 'bg-slate-700 text-white',
                                'Nadir' => 'bg-gw-sky text-white',
                                'Yeni Gibi' => 'bg-gw-teal text-white',
                                'İkinci El' => 'bg-gw-gold text-white'
                            ];
                            $current_badge = $badges[array_rand($badges)];
                            $badge_class = $badge_colors[$current_badge];

                            // Calculate GNC reward (Price / 3500)
                            $price = $product->get_price();
                            $gnc_reward = $price > 0 ? number_format($price / 3500, 1) : 0;

                            // Get brand attribute
                            $brand = $product->get_attribute('pa_brand');
                            if (!$brand) {
                                // Fallback brands for demo
                                $demo_brands = ['CHANEL', 'ROLEX', 'HERMÈS', 'LOUIS VUITTON', 'CARTIER', 'DIOR', 'GUCCI'];
                                $brand = $demo_brands[array_rand($demo_brands)];
                            }
                            ?>
                            <article class="product-card group relative p-4 pb-5 rounded-3xl border border-slate-100">
                                <div class="product-shadow"></div>

                                <!-- Image Container -->
                                <a href="<?php the_permalink(); ?>"
                                    class="block product-image-container aspect-[3/4] rounded-2xl mb-5 relative overflow-hidden">

                                    <!-- Condition Badge -->
                                    <div class="absolute top-4 left-4 z-10">
                                        <span
                                            class="px-3 py-1.5 rounded-full text-xs font-semibold tracking-wide <?php echo $badge_class; ?>">
                                            <?php echo $current_badge; ?>
                                        </span>
                                    </div>

                                    <!-- Wishlist Button -->
                                    <button
                                        class="wishlist-btn absolute top-4 right-4 z-10 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-sm hover:shadow-md transition-all"
                                        onclick="event.preventDefault(); event.stopPropagation();">
                                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </button>

                                    <!-- Product Image -->
                                    <?php
                                    $image_url = wp_get_attachment_image_url($product->get_image_id(), 'woocommerce_single');
                                    if (!$image_url) {
                                        $image_url = wc_placeholder_img_src();
                                    }
                                    ?>
                                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"
                                        class="product-image w-full h-full object-cover rounded-2xl" loading="lazy">

                                    <!-- Quick View Overlay -->
                                    <div
                                        class="quick-view-overlay absolute inset-0 rounded-2xl flex items-end justify-center pb-6">
                                        <button
                                            class="quick-view-btn px-6 py-3 bg-white/95 backdrop-blur-sm rounded-xl text-sm font-medium text-slate-800 shadow-lg hover:bg-white transition-colors"
                                            onclick="event.preventDefault(); event.stopPropagation();">
                                            Hızlı Bakış
                                        </button>
                                    </div>
                                </a>

                                <!-- Product Info -->
                                <div class="px-1">
                                    <!-- Brand -->
                                    <p class="text-xs font-medium text-gw-slate-light uppercase tracking-wider mb-1.5">
                                        <?php echo esc_html($brand); ?>
                                    </p>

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
                                            <span
                                                class="font-display font-semibold text-sm text-gw-gold-dark">+<?php echo $gnc_reward; ?>
                                                GNC</span>
                                        </div>
                                    </div>
                                </div>
                            </article>

                        <?php endwhile; ?>

                    </div>

                    <!-- Pagination -->
                    <div class="mt-16 text-center">
                        <?php
                        echo paginate_links([
                            'prev_text' => '<span class="mr-2">&larr;</span> Önceki',
                            'next_text' => 'Sonraki <span class="ml-2">&rarr;</span>',
                            'type' => 'list',
                            'class' => 'inline-flex gap-2'
                        ]);
                        ?>
                    </div>

                <?php else: ?>
                    <p class="text-center text-lg text-slate-500 py-20">Seçiminizle eşleşen ürün bulunamadı.</p>
                <?php endif; ?>

            </div>

        </div>
    </div>
</main>

<!-- Mobile Filter Drawer (Hidden by default, JS to toggle) -->
<div id="mobile-filter-drawer" class="fixed inset-0 z-50 lg:hidden pointer-events-none">
    <div id="mobile-filter-overlay" class="absolute inset-0 bg-slate-900/50 filter-overlay"></div>
    <div id="mobile-filter-content"
        class="absolute top-0 bottom-0 left-0 w-80 bg-white shadow-2xl filter-drawer pointer-events-auto overflow-y-auto p-6">
        <div class="flex items-center justify-between mb-8">
            <h2 class="font-display text-xl font-semibold text-slate-900">Filtreler</h2>
            <button id="close-filter-drawer" class="text-slate-400 hover:text-slate-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <!-- Mobile Sidebar Widgets -->
        <?php if (is_active_sidebar('shop-sidebar')): ?>
            <?php dynamic_sidebar('shop-sidebar'); ?>
        <?php else: ?>
            <p class="text-sm text-slate-500">'Shop Sidebar' alanına bileşen ekleyin</p>
        <?php endif; ?>
    </div>
</div>

<script>
    // Simple JS for Mobile Filter
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('filter-toggle');
        const closeBtn = document.getElementById('close-filter-drawer');
        const drawer = document.getElementById('mobile-filter-drawer');
        const content = document.getElementById('mobile-filter-content');
        const overlay = document.getElementById('mobile-filter-overlay');

        function toggleMenu() {
            drawer.classList.toggle('pointer-events-none');
            content.classList.toggle('open');
            overlay.classList.toggle('open');
            document.body.classList.toggle('overflow-hidden');
        }

        if (toggleBtn) toggleBtn.addEventListener('click', toggleMenu);
        if (closeBtn) closeBtn.addEventListener('click', toggleMenu);
        if (overlay) overlay.addEventListener('click', toggleMenu);
    });
</script>

<?php get_footer(); ?>