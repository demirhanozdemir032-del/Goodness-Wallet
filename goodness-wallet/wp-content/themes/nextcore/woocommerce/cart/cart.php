<?php
/**
 * Cart Page
 *
 * This template overrides the default WooCommerce cart.php to provide a custom "Goodness Bag" design.
 *
 * @package nextcore
 */

defined('ABSPATH') || exit;

// Force Tailwind/Custom Styles specifically for this page if needed
?>

<!-- Inline Styles from Design (Scoped) -->
<style>
    /* HIDE DEFAULT THEME PAGE TITLES/HEADERS/SIDEBARS that might leak through */
    .entry-header,
    .page-header,
    .page-title,
    .entry-title {
        display: none !important;
    }

    /* Force hide sidebar areas if template override fails */
    #secondary,
    #sidebar,
    .widget-area,
    .sidebar-main {
        display: none !important;
    }

    /* ==========================================
       PRODUCT CARDS
       ========================================== */
    .product-card {
        background: white;
        border: 1px solid rgba(14, 165, 233, 0.06);
        box-shadow:
            0 4px 6px -1px rgba(0, 0, 0, 0.02),
            0 2px 4px -2px rgba(0, 0, 0, 0.02);
        transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .product-card:hover {
        box-shadow:
            0 20px 40px -12px rgba(14, 165, 233, 0.1),
            0 8px 16px -6px rgba(0, 0, 0, 0.04);
    }

    /* Hide scrollbar for carousel but keep functionality */
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    /* ==========================================
       GLASSMORPHISM SUMMARY
       ========================================== */
    .glass-summary {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow:
            0 25px 50px -12px rgba(14, 165, 233, 0.1),
            0 12px 24px -8px rgba(0, 0, 0, 0.04);
    }

    /* ==========================================
       PROGRESS BAR
       ========================================== */
    .progress-bar {
        background: linear-gradient(90deg, #0EA5E9, #14B8A6);
        transition: width 0.6s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .progress-glow {
        box-shadow: 0 0 20px rgba(14, 165, 233, 0.4);
    }

    /* ==========================================
       PRIMARY BUTTON
       ========================================== */
    .btn-checkout {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #0EA5E9 0%, #14B8A6 100%);
        transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .btn-checkout::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
        transition: left 0.6s ease;
    }

    .btn-checkout:hover::before {
        left: 100%;
    }

    .btn-checkout:hover {
        transform: translateY(-2px);
        box-shadow: 0 20px 40px -10px rgba(14, 165, 233, 0.4);
    }

    /* ==========================================
       GNC BADGE
       ========================================== */
    .gnc-badge {
        background: linear-gradient(135deg, rgba(252, 211, 77, 0.15), rgba(245, 158, 11, 0.15));
        border: 1px solid rgba(245, 158, 11, 0.2);
    }

    /* Animals */
    .fade-up {
        animation: fadeInUp 0.6s cubic-bezier(0.23, 1, 0.32, 1) forwards;
        opacity: 0;
        transform: translateY(20px);
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .delay-100 {
        animation-delay: 0.1s;
    }

    .delay-200 {
        animation-delay: 0.2s;
    }
</style>

<!-- WooCommerce Default Style Overrides (Critical for Layout) -->
<style>
    /* Force .cart_totals to take full width of its grid container 
       (Overrides standard WC rule which sets it to 48% float right) */
    .cart-collaterals .cart_totals,
    .cart-collaterals .cart_totals table {
        width: 100% !important;
        float: none !important;
        display: block !important;
    }

    /* Hide the default Purple "Proceed to checkout" / "Ödeme" button 
       that WooCommerce injects automatically. We use our own custom button. */
    .wc-proceed-to-checkout .checkout-button,
    .wc-proceed-to-checkout .button.checkout,
    .checkout-button,
    a.checkout-button {
        display: none !important;
    }
</style>

<div class="bg-gw-frost min-h-screen pb-20">

    <?php do_action('woocommerce_before_cart'); ?>

    <main class="max-w-7xl mx-auto px-6 lg:px-12 py-12 lg:py-16">

        <?php if (WC()->cart->is_empty()): ?>

            <!-- EMPTY STATE -->
            <div id="empty-state" class="max-w-lg mx-auto px-6 py-32 text-center fade-up">
                <div class="empty-illustration mb-10">
                    <!-- Icon from design -->
                    <svg class="w-48 h-48 mx-auto" viewBox="0 0 200 200" fill="none">
                        <rect x="40" y="60" width="120" height="80" rx="16" stroke="#E2E8F0" stroke-width="3"
                            fill="white" />
                        <rect x="50" y="70" width="100" height="20" rx="4" fill="#F1F5F9" />
                        <rect x="50" y="100" width="60" height="8" rx="2" fill="#E2E8F0" />
                        <rect x="50" y="115" width="40" height="8" rx="2" fill="#E2E8F0" />
                        <circle cx="150" cy="50" r="15" fill="#E0F2FE" opacity="0.8" />
                        <circle cx="50" cy="150" r="10" fill="#CCFBF1" opacity="0.8" />
                        <circle cx="165" cy="130" r="8" fill="#FEF3C7" opacity="0.8" />
                        <path
                            d="M100 45 L103 41 C106 38, 112 38, 115 41 C118 44, 118 49, 115 52 L100 65 L85 52 C82 49, 82 44, 85 41 C88 38, 94 38, 97 41 L100 45Z"
                            fill="#0EA5E9" opacity="0.3" />
                    </svg>
                </div>

                <h2 class="font-display text-2xl font-bold text-slate-900 mb-3">
                    Your Goodness Bag is Empty
                </h2>
                <p class="text-gw-slate-light mb-8 leading-relaxed">
                    Every purchase you make here creates real impact. Start exploring our collection and begin your journey
                    of giving.
                </p>

                <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"
                    class="btn-checkout inline-flex items-center justify-center gap-2 px-8 py-4 rounded-2xl text-white font-display font-semibold">
                    <span>Start Your Impact Journey</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>

        <?php else: ?>

            <form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post"
                onsubmit="return false;">

                <!-- Page Header -->
                <div class="mb-12 fade-up">
                    <h1 class="font-display text-4xl lg:text-5xl font-bold text-slate-900 mb-2">
                        Your Goodness Bag
                    </h1>
                    <p class="text-gw-slate-light">
                        <span class="font-medium text-slate-700">
                            <?php echo WC()->cart->get_cart_contents_count(); ?> items
                        </span> ready to make an impact
                    </p>
                </div>

                <!-- Two Column Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">

                    <!-- LEFT COLUMN: THE BASKET (65%) -->
                    <div class="lg:col-span-7 xl:col-span-8 space-y-6">

                        <?php
                        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                            $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                            $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

                            if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
                                $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);

                                // GNC Calculation (Consistent with single product)
                                $price_float = $_product->get_price();
                                $gnc_value = number_format($price_float / 3500, 1);
                                ?>

                                <!-- Product Card -->
                                <div class="product-card rounded-3xl p-6 lg:p-8 fade-up delay-100">
                                    <div class="flex flex-col sm:flex-row gap-6">
                                        <!-- Product Image -->
                                        <div class="flex-shrink-0">
                                            <div class="w-full sm:w-36 h-36 bg-slate-50 rounded-2xl overflow-hidden">
                                                <?php
                                                $thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image('woocommerce_thumbnail', array('class' => 'w-full h-full object-cover')), $cart_item, $cart_item_key);

                                                if (!$product_permalink) {
                                                    echo $thumbnail;
                                                } else {
                                                    printf('<a href="%s">%s</a>', esc_url($product_permalink), $thumbnail);
                                                }
                                                ?>
                                            </div>
                                        </div>

                                        <!-- Product Details -->
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-start justify-between gap-4 mb-3">
                                                <div>
                                                    <p class="text-xs text-gw-slate-light uppercase tracking-wider mb-1">
                                                        <?php echo wc_get_product_category_list($product_id, ', '); ?>
                                                    </p>
                                                    <h3 class="font-display text-lg font-semibold text-slate-900">
                                                        <?php
                                                        if (!$product_permalink) {
                                                            echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key));
                                                        } else {
                                                            echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s" class="text-slate-900 hover:text-gw-sky transition-colors">%s</a>', esc_url($product_permalink), $_product->get_name()), $cart_item, $cart_item_key));
                                                        }
                                                        ?>
                                                    </h3>
                                                    <!-- Meta data -->
                                                    <div class="text-sm text-gw-slate-light mt-1">
                                                        <?php echo wc_get_formatted_cart_item_data($cart_item); ?>
                                                    </div>
                                                </div>

                                                <!-- Remove button -->
                                                <?php
                                                echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                                    'woocommerce_cart_item_remove_link',
                                                    sprintf(
                                                        '<a href="%s" class="text-slate-300 hover:text-red-400 transition-colors p-1" aria-label="%s" data-product_id="%s" data-product_sku="%s">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                            </a>',
                                                        esc_url(wc_get_cart_remove_url($cart_item_key)),
                                                        esc_html__('Remove this item', 'woocommerce'),
                                                        esc_attr($product_id),
                                                        esc_attr($_product->get_sku())
                                                    ),
                                                    $cart_item_key
                                                );
                                                ?>
                                            </div>

                                            <!-- Impact Badge -->
                                            <div class="gnc-badge inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full mb-4">
                                                <svg class="w-4 h-4 text-gw-gold" viewBox="0 0 24 24" fill="currentColor">
                                                    <path
                                                        d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                                                </svg>
                                                <span class="text-sm font-medium text-gw-gold-dark">Earns
                                                    <?php echo $gnc_value * $cart_item['quantity']; ?> GNC
                                                </span>
                                            </div>

                                            <!-- Price & Quantity -->
                                            <div class="flex items-center justify-between">
                                                <div class="font-display text-2xl font-bold text-slate-900 price">
                                                    <?php
                                                    echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key);
                                                    ?>
                                                </div>

                                                <!-- Quantity Selector (Standard WC Input styled) -->
                                                <div class="quantity-wrapper flex items-center gap-3 bg-slate-50 rounded-xl p-1">
                                                    <?php
                                                    // Custom Quantity Input with Buttons
                                                    if ($_product->is_sold_individually()) {
                                                        printf('1 <input type="hidden" name="cart[%s][qty]" value="1" />', $cart_item_key);
                                                    } else {
                                                        $input_name = "cart[{$cart_item_key}][qty]";
                                                        $input_value = $cart_item['quantity'];
                                                        $max_value = $_product->get_max_purchase_quantity();
                                                        $min_value = '0';
                                                        ?>
                                                        <div
                                                            class="custom-quantity-input flex items-center h-9 bg-white border border-slate-200 rounded-lg">
                                                            <button type="button"
                                                                class="qty-btn minus w-8 h-full flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-l-lg transition-colors"
                                                                aria-label="Decrease quantity">
                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2" d="M20 12H4" />
                                                                </svg>
                                                            </button>
                                                            <input type="number" name="<?php echo esc_attr($input_name); ?>"
                                                                value="<?php echo esc_attr($input_value); ?>"
                                                                max="<?php echo esc_attr(0 < $max_value ? $max_value : ''); ?>"
                                                                min="<?php echo esc_attr($min_value); ?>" step="1"
                                                                class="input-text qty text w-8 p-0 text-center border-0 bg-transparent text-sm font-medium text-slate-900 focus:ring-0 appearance-none remove-arrow"
                                                                size="4" placeholder="" inputmode="numeric" autocomplete="off" />
                                                            <button type="button"
                                                                class="qty-btn plus w-8 h-full flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-r-lg transition-colors"
                                                                aria-label="Increase quantity">
                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2" d="M12 4v16m8-8H4" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                        <style>
                                                            /* Chrome, Safari, Edge, Opera */
                                                            input.remove-arrow::-webkit-outer-spin-button,
                                                            input.remove-arrow::-webkit-inner-spin-button {
                                                                -webkit-appearance: none;
                                                                margin: 0;
                                                            }

                                                            /* Firefox */
                                                            input.remove-arrow {
                                                                -moz-appearance: textfield;
                                                            }
                                                        </style>
                                                        <?php
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        ?>

                        <!-- Update Cart Button (Hidden to force auto-update) -->
                        <button type="button" class="button w-full hidden" name="update_cart"
                            value="<?php esc_attr_e('Update cart', 'woocommerce'); ?>" style="display: none !important;">
                            <?php esc_html_e('Update cart', 'woocommerce'); ?>
                        </button>

                    </div>

                    <!-- RIGHT COLUMN: THE SUMMARY (35%, Sticky) -->
                    <div class="lg:col-span-5 xl:col-span-4">
                        <div class="cart-collaterals">
                            <?php
                            /**
                             * Cart collaterals hook.
                             *
                             * @hooked woocommerce_cross_sell_display
                             * @hooked woocommerce_cart_totals - 10
                             */
                            woocommerce_cart_totals();
                            ?>
                        </div>
                    </div>

                </div>

                <?php do_action('woocommerce_cart_contents'); ?>
            </form>

            <!-- CROSS-SELL: "LAST MILE" OF GOODNESS -->
            <section class="mt-20 lg:mt-28 fade-up">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="font-display text-2xl font-bold text-slate-900 mb-1">
                            Add Extra Goodness
                        </h2>
                        <p class="text-gw-slate-light">Small add-ons, big impact</p>
                    </div>

                    <!-- Carousel nav -->
                    <div class="flex items-center gap-2">
                        <button id="scroll-left"
                            class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center text-gw-slate-light hover:text-gw-sky hover:border-gw-sky transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button id="scroll-right"
                            class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center text-gw-slate-light hover:text-gw-sky hover:border-gw-sky transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Addon Cards Grid with Carousel -->
                <div id="addon-carousel"
                    class="flex gap-4 lg:gap-6 overflow-x-auto no-scrollbar scroll-smooth snap-x snap-mandatory py-4">
                    <?php
                    $cross_sell_ids = WC()->cart->get_cross_sells();
                    if (empty($cross_sell_ids)) {
                        $args = array(
                            'limit' => 8,
                            'orderby' => 'price',
                            'order' => 'ASC',
                            'visibility' => 'visible',
                            'return' => 'ids',
                        );
                        $cross_sell_ids = wc_get_products($args);
                    }

                    if (!empty($cross_sell_ids)) {
                        foreach ($cross_sell_ids as $cross_sell_id) {
                            $p = wc_get_product($cross_sell_id);
                            if (!$p)
                                continue;
                            ?>

                            <div
                                class="addon-card min-w-[160px] w-[160px] lg:min-w-[200px] lg:w-[200px] snap-center rounded-2xl p-4 text-center bg-white border border-slate-100 hover:border-gw-sky/20 hover:shadow-lg transition-all transform hover:-translate-y-1">
                                <div
                                    class="w-16 h-16 mx-auto mb-3 bg-slate-50 rounded-2xl flex items-center justify-center overflow-hidden">
                                    <?php echo $p->get_image('woocommerce_thumbnail', array('class' => 'w-full h-full object-cover')); ?>
                                </div>
                                <h4 class="font-display font-semibold text-slate-900 text-sm mb-1 leading-tight line-clamp-1">
                                    <?php echo $p->get_name(); ?>
                                </h4>
                                <p class="text-[10px] text-gw-slate-light mb-3 uppercase tracking-wide">Add-on Item</p>
                                <div class="flex items-center justify-between mt-auto">
                                    <span class="font-display font-bold text-slate-900 price text-sm">
                                        <?php echo $p->get_price_html(); ?>
                                    </span>
                                    <a href="<?php echo esc_url($p->add_to_cart_url()); ?>"
                                        class="addon-btn w-8 h-8 rounded-lg bg-slate-50 text-gw-slate-light hover:bg-gw-sky hover:text-white flex items-center justify-center transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>
            </section>

        <?php endif; ?>

    </main>

    <?php do_action('woocommerce_after_cart'); ?>

</div>

<!-- Auto-Update Cart Script & Carousel -->
<script>
    jQuery(function ($) {
        // ---------------------------------------------------------
        // CUSTOM AJAX CART ENGINE
        // Bypasses default WooCommerce cart.js entirely
        // ---------------------------------------------------------

        // 1. Kill Standard Events (The "Nuclear" Option)
        // We remove standard WC handlers on the update button if possible, but 
        // StopImmediatePropagation on 'click' and 'submit' is the most effective way.

        $(document.body).on('click', "button[name='update_cart']", function (e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            return false;
        });

        $('.woocommerce-cart-form').on('submit', function (e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            // Just in case, update
            triggerCustomAjaxUpdate();
            return false;
        });

        // 2. Custom Input Listener
        var timeout;
        $(document.body).on('change input', 'input.qty', function () {
            if (timeout !== undefined) clearTimeout(timeout);
            timeout = setTimeout(function () {
                triggerCustomAjaxUpdate();
            }, 600);
        });

        // 3. The AJAX Caller
        function triggerCustomAjaxUpdate() {
            var $form = $('.woocommerce-cart-form');
            if ($form.hasClass('processing')) return;
            $form.addClass('processing');

            // UI Feedback
            $('.woocommerce-cart-form, .cart-collaterals').addClass('opacity-50 pointer-events-none transition-opacity');

            // Serialize
            // Note: serialize() gives us "cart[key][qty]=5" etc.
            var formData = $form.serializeArray();

            // Add action
            formData.push({ name: 'action', value: 'nextcore_update_cart' });

            $.ajax({
                type: 'POST',
                url: '/wp-admin/admin-ajax.php', // Standard WP AJAX endpoint
                data: formData,
                success: function (response) {
                    if (response.success) {
                        var data = response.data;

                        // Replace Cart Grid (Left)
                        var $leftColumn = $('.woocommerce-cart-form .lg\\:col-span-7'); // Escaped selector
                        // If direct find fails, try broader
                        if ($leftColumn.length) {
                            $leftColumn.replaceWith(data.cart_html);
                        } else {
                            // Fallback: finding the parent of product-card maybe? 
                            // Our PHP returns <div class="lg:col-span-7...">..</div> so we can replace the existing one
                            $('.lg\\:col-span-7').replaceWith(data.cart_html);
                        }

                        // Replace Totals (Right)
                        // Our PHP returns standard woocommerce_cart_totals output
                        // We put it inside .cart-collaterals
                        if (data.totals_html) {
                            $('.cart-collaterals').html(data.totals_html);
                        }

                        // Update fragments (Mini Cart etc)
                        if (data.fragments) {
                            $.each(data.fragments, function (key, value) {
                                $(key).replaceWith(value);
                            });
                            $(document.body).trigger('wc_fragments_refreshed');
                        }
                    } else {
                        console.log('Update failed', response);
                        window.location.reload(); // Safety network
                    }
                },
                complete: function () {
                    $form.removeClass('processing');
                    $('.woocommerce-cart-form, .cart-collaterals').removeClass('opacity-50 pointer-events-none');
                },
                error: function () {
                    window.location.reload();
                }
            });
        }

        // ---------------------------------------------------------
        // Carousel Nav
        // ---------------------------------------------------------
        function initCarousel() {
            const container = document.getElementById('addon-carousel');
            const leftBtn = document.getElementById('scroll-left');
            const rightBtn = document.getElementById('scroll-right');

            if (container && leftBtn && rightBtn) {
                var newLeft = leftBtn.cloneNode(true);
                var newRight = rightBtn.cloneNode(true);
                leftBtn.parentNode.replaceChild(newLeft, leftBtn);
                rightBtn.parentNode.replaceChild(newRight, rightBtn);

                newLeft.addEventListener('click', () => {
                    container.scrollBy({ left: -220, behavior: 'smooth' });
                });
                newRight.addEventListener('click', () => {
                    container.scrollBy({ left: 220, behavior: 'smooth' });
                });
            }
        }
        initCarousel();
    });
</script>
```