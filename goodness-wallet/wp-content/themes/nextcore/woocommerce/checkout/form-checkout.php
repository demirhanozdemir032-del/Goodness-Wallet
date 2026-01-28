<?php
/**
 * Checkout Form
 *
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

if (!defined('ABSPATH')) {
    exit;
}
// Force Title to appear in browser tab if needed, but get_header() handles the visual part
get_header();
?>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Outfit:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">

<style>
    /* HIDE UNWANTED ELEMENTS */
    .woocommerce-breadcrumb,
    .page-header,
    .entry-header,
    .widget-area,
    .footer-widgets,
    #secondary,
    .sidebar-main,
    .sidebar,
    .edit-link,
    .post-edit-link,
    .entry-meta {
        display: none !important;
    }

    /* FORCE HEADER VISIBILITY */
    .site-header,
    #masthead,
    .main-header,
    .elementor-location-header {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
        z-index: 9999 !important;
        position: relative !important;
        background-color: #fff !important;
        /* Ensure bg is not transparent */
    }

    body {
        background-color: #FFFFFF;
        font-family: 'DM Sans', sans-serif;
    }

    .checkout-page-container {
        font-family: 'DM Sans', sans-serif;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-family: 'Outfit', sans-serif;
    }

    /* ==============================
       FLOATING LABELS (Native PHP Implementation)
       ============================== */
    /* ==============================
       FLOATING LABELS & LAYOUT RESET
       ============================== */
    .woocommerce-billing-fields__field-wrapper,
    .woocommerce-shipping-fields__field-wrapper,
    .woocommerce-address-fields__field-wrapper {
        display: block !important;
    }

    .form-row {
        position: relative;
        margin-bottom: 20px !important;
        /* Consistent vertical spacing */
        width: 100% !important;
        float: none;
    }

    /* Restore Standard WC Floats for Half-Width Fields */
    .form-row.form-row-first {
        width: 48% !important;
        float: left !important;
        margin-right: 4% !important;
        clear: both;
    }

    .form-row.form-row-last {
        width: 48% !important;
        float: right !important;
        margin-right: 0 !important;
        clear: right;
    }

    /* Clearfix for wrappers */
    .woocommerce-billing-fields__field-wrapper:after,
    .woocommerce-shipping-fields__field-wrapper:after,
    .woocommerce-address-fields__field-wrapper:after {
        content: "";
        display: table;
        clear: both;
    }

    /* Fix for Select2 Container */
    .select2-container {
        width: 100% !important;
        max-width: 100% !important;
    }

    /* Input Base Style */
    .form-input {
        padding-top: 24px !important;
        /* Space for label */
        padding-bottom: 8px !important;
        height: 56px !important;
    }

    /* FORCE Transparent Placeholder to prevent text overlap */
    .form-input::placeholder {
        color: transparent !important;
        opacity: 0 !important;
    }

    .form-input::-webkit-input-placeholder {
        color: transparent !important;
        opacity: 0 !important;
    }

    .form-input::-moz-placeholder {
        color: transparent !important;
        opacity: 0 !important;
    }

    .form-input:-ms-input-placeholder {
        color: transparent !important;
        opacity: 0 !important;
    }

    /* Label Base Style */
    .gw-floating-label {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        pointer-events: none;
        color: #94A3B8;
        font-size: 15px;
        line-height: 1;
        z-index: 10;
        background: transparent;
        font-weight: 400;
    }

    /* Floating State Triggered by Input State */
    /* Floating State Triggered by Input State */
    /* Focus or Non-Empty Placeholder (using :placeholder-shown trick) */
    .form-input:focus~.gw-floating-label,
    .form-input:not(:placeholder-shown)~.gw-floating-label,
    /* JS Fallback States (Crucial for Select2 & Pre-filled) */
    .field-focused .gw-floating-label,
    .field-has-value .gw-floating-label {
        top: 8px !important;
        /* Moved UP further */
        font-size: 11px !important;
        color: #0EA5E9 !important;
        font-weight: 600 !important;
        transform: none !important;
    }

    /* Fallback for Select2 (Country/State) */
    .select2-container--default .select2-selection--single {
        height: 56px !important;
        border: 2px solid #E2E8F0 !important;
        border-radius: 12px !important;
        display: flex !important;
        align-items: flex-start !important;
        padding-left: 10px !important;
    }

    .select2-selection__rendered {
        color: #334155 !important;
        font-weight: 500 !important;
        line-height: normal !important;
        padding-top: 26px !important;
        /* Pushed down drastically */
        padding-bottom: 0 !important;
        margin-top: 0 !important;
        display: block !important;
        width: 100% !important;
        height: 100% !important;
    }

    .select2-selection__arrow {
        height: 56px !important;
        top: 0 !important;
    }

    /* Force hide any duplicate labels from standard WC */
    .form-row>label:not(.gw-floating-label) {
        display: none !important;
    }

    /* Hide Default WC Section Titles (We use our own H2s) */
    .woocommerce-billing-fields>h3,
    .woocommerce-shipping-fields>h3,
    .woocommerce-additional-fields>h3 {
        display: none !important;
    }

    /* ==============================
       LAYOUT & COMPONENTS
       ============================== */
    .checkout-header {
        border-bottom: 1px solid #F1F5F9;
        height: 80px;
        display: flex;
        align-items: center;
    }

    /* Payment Methods as Cards */
    #payment ul.payment_methods {
        border: none !important;
        padding: 0 !important;
    }

    #payment li.wc_payment_method {
        background: white !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        padding: 20px !important;
        margin-bottom: 12px !important;
    }

    #payment li.wc_payment_method input[type=radio]:checked+label:before {
        color: #0EA5E9 !important;
    }

    #payment div.payment_box {
        background-color: #F8FAFC !important;
        color: #64748B !important;
        margin-top: 12px !important;
        border-radius: 8px !important;
    }

    /* Submit Button */
    #place_order {
        background: #0EA5E9 !important;
        color: white !important;
        border-radius: 8px !important;
        height: 56px !important;
        font-weight: 600 !important;
        font-size: 16px !important;
        width: 100% !important;
        margin-top: 20px !important;
    }

    #place_order:hover {
        background-color: #0284C7 !important;
    }

    /* Breadcrumbs */
    .gw-breadcrumb {
        margin-bottom: 40px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        font-weight: 500;
    }

    .gw-breadcrumb-item.active {
        color: #0f172a;
        font-weight: 600;
    }

    .gw-breadcrumb-item.muted {
        color: #64748B;
    }

    .gw-breadcrumb-separator {
        color: #CBD5E1;
    }

    /* Link Colors Override */
    a.text-gw-sky {
        color: #0EA5E9 !important;
    }

    /* Fix Header/Footer Alignment & Spacing */
    #page,
    .site-content,
    .content-area {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }

    /* Override any theme defaults pushing the page down */
    html,
    body {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }
</style>

<div class="checkout-page-container min-h-screen flex flex-col">

    <!-- CUSTOM TOP BAR (Replica from header.php) -->
    <div class="bg-gw-mist/60 border-b border-gw-sky/10">
        <!-- Layout Match: max-w-7xl to align with footer -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2">
            <div class="flex items-center justify-between text-sm">
                <!-- Exchange Rate - Left Aligned -->
                <div class="flex items-center gap-2 text-gw-slate-light">
                    <span class="inline-flex items-center justify-center p-1 bg-gw-teal/10 rounded-full">
                        <svg class="w-3.5 h-3.5 text-gw-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </span>
                    <span class="hidden sm:inline">Döviz Kuru:</span>
                    <span
                        class="rate-highlight font-medium text-gw-slate bg-gw-sky/10 px-2 py-0.5 rounded text-xs sm:text-sm">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('exchange_rate_text', '1 GNC = 3,500 TL') : '1 GNC = 3,500 TL'); ?>
                    </span>
                </div>

                <!-- Right Side: Language & Help - Right Aligned -->
                <div class="flex items-center gap-6">
                    <!-- Language Selector -->
                    <div class="flex items-center gap-1 cursor-pointer group">
                        <svg class="w-4 h-4 text-gw-slate-light group-hover:text-gw-sky transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                        </svg>
                        <span
                            class="text-gw-slate text-xs sm:text-sm font-medium group-hover:text-gw-sky transition-colors">EN</span>
                        <svg class="w-3 h-3 text-gw-slate-light group-hover:text-gw-sky transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>

                    <!-- Help Center -->
                    <a href="<?php echo esc_url(function_exists('gw_get_option') ? gw_get_option('help_center_url', '#') : '#'); ?>"
                        class="flex items-center gap-1.5 text-gw-slate-light hover:text-gw-sky transition-colors group">
                        <svg class="w-4 h-4 group-hover:text-gw-sky transition-colors" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span
                            class="hidden sm:inline text-xs sm:text-sm font-medium group-hover:text-gw-sky transition-colors">Yardım
                            Merkezi</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- CUSTOM FULL HEADER (Replica of Main Site Header) -->
    <header id="masthead" class="site-header bg-white shadow-soft sticky top-0 z-50">
        <!-- Layout Match: max-w-7xl to align with footer -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-wrap items-center justify-between gap-4">

            <!-- Left: Logo -->
            <div class="site-branding flex items-center justify-start flex-none lg:w-80">
                <?php
                $header_logo = function_exists('gw_get_option') ? gw_get_option('header_logo_upload') : '';
                if ($header_logo) {
                    ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="block">
                        <img src="<?php echo esc_url($header_logo); ?>" alt="<?php bloginfo('name'); ?>"
                            class="h-10 w-auto">
                    </a>
                    <?php
                } elseif (has_custom_logo()) {
                    the_custom_logo();
                } else {
                    ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>"
                        class="flex items-center gap-2 group decoration-0 no-underline">
                        <!-- Logo Icon -->
                        <div class="relative w-9 h-9 lg:w-10 lg:h-10">
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-gw-sky to-gw-teal rounded-xl rotate-6 group-hover:rotate-12 transition-transform duration-300">
                            </div>
                            <div class="absolute inset-0 bg-white rounded-xl flex items-center justify-center shadow-sm">
                                <svg class="w-5 h-5 lg:w-6 lg:h-6 text-gw-sky" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                                </svg>
                            </div>
                        </div>
                        <!-- Logo Text -->
                        <span class="font-display font-semibold text-xl lg:text-2xl flex">
                            <span class="text-gw-slate-dark">Goodness</span><span class="text-gw-sky">Wallet</span>
                        </span>
                    </a>
                    <?php
                }
                ?>
            </div>

            <!-- Center: Navigation -->
            <nav id="site-navigation" class="main-navigation hidden lg:flex flex-1 justify-center">
                <ul class="flex items-center gap-8 text-base font-medium text-gw-slate list-none m-0 p-0">
                    <?php
                    $header_menu_id = function_exists('gw_get_option') ? gw_get_option('header_menu_id') : '';
                    $menu_args = array(
                        'container' => false,
                        'items_wrap' => '%3$s',
                        'fallback_cb' => '__return_false',
                        'depth' => 1,
                        'echo' => true,
                    );
                    if ($header_menu_id) {
                        $menu_args['menu'] = $header_menu_id;
                    } else {
                        $menu_args['theme_location'] = 'menu-1';
                    }
                    wp_nav_menu($menu_args);
                    ?>
                </ul>
            </nav>

            <!-- Right Actions -->
            <div class="flex items-center justify-end gap-3 lg:gap-4 flex-none lg:w-80">
                <!-- Search -->
                <button class="icon-btn p-2 text-gw-slate-light hover:text-gw-sky" aria-label="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>

                <!-- User Profile -->
                <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>"
                    class="icon-btn p-2 text-gw-slate-light hover:text-gw-sky" aria-label="User profile">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </a>

                <!-- Cart -->
                <a href="<?php echo esc_url(wc_get_cart_url()); ?>"
                    class="icon-btn relative p-2 text-gw-slate-light hover:text-gw-sky" aria-label="Shopping cart">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span
                        class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-gw-teal text-white text-xs font-medium rounded-full flex items-center justify-center">
                        <?php echo WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
                    </span>
                </a>
            </div>
        </div>
    </header>

    <!-- HIDE THEME HEADER via CSS to prevent duplication -->
    <style>
        /* Hide any direct child header of body that is NOT our custom masthead */
        body>header:not(#masthead),
        /* Hide the minimal header wrapper if it exists */
        .site>header:not(#masthead) {
            display: none !important;
        }
    </style>

    <form name="checkout" method="post" class="checkout woocommerce-checkout flex-1"
        action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">

        <!-- Main Container -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 lg:py-12">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16">

                <!-- LEFT COLUMN: FORMS (Grid 7) -->
                <div class="lg:col-span-7">

                    <!-- BREADCRUMBS -->
                    <nav class="gw-breadcrumb mb-8">
                        <a href="<?php echo wc_get_cart_url(); ?>"
                            class="gw-breadcrumb-item text-gw-sky hover:underline">Sepet</a>
                        <svg class="w-4 h-4 gw-breadcrumb-separator" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="gw-breadcrumb-item active">Bilgi</span>
                        <svg class="w-4 h-4 gw-breadcrumb-separator" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="gw-breadcrumb-item muted">Ödeme</span>
                    </nav>

                    <?php if ($checkout->get_checkout_fields()): ?>

                        <?php do_action('woocommerce_checkout_before_customer_details'); ?>

                        <!-- CONTACT SECTION -->
                        <div class="mb-10">
                            <div class="flex items-center justify-between mb-5">
                                <h2 class="font-display text-lg font-bold text-slate-900">İletişim Bilgileri</h2>
                                <?php if (!is_user_logged_in()): ?>
                                    <div class="text-sm">
                                        <span class="text-slate-500">Zaten bir hesabınız var mı?</span>
                                        <a href="#" class="text-gw-sky font-medium ml-1">Giriş yap</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php do_action('woocommerce_checkout_billing'); ?>
                        </div>

                        <!-- SHIPPING SECTION -->
                        <div class="mb-10">
                            <h2 class="font-display text-lg font-bold text-slate-900 mb-5">Teslimat Adresi</h2>
                            <?php do_action('woocommerce_checkout_shipping'); ?>
                        </div>

                        <?php do_action('woocommerce_checkout_after_customer_details'); ?>

                    <?php endif; ?>

                    <!-- PAYMENT SECTION -->
                    <div class="mb-10 pt-10 border-t border-slate-100">
                        <h2 class="font-display text-lg font-bold text-slate-900 mb-5">Ödeme Yöntemi</h2>

                        <!-- Hiding standard table header since we have visual summary on right -->
                        <style>
                            .woocommerce-checkout-review-order-table {
                                display: none;
                            }
                        </style>

                        <div id="payment-wrapper">
                            <?php do_action('woocommerce_checkout_order_review'); ?>
                        </div>
                    </div>

                </div>

                <!-- RIGHT COLUMN: SUMMARY (Grid 5) -->
                <div class="lg:col-span-5">
                    <div class="bg-slate-50 rounded-2xl border border-slate-200 p-6 lg:p-8 sticky top-24">

                        <h3 class="font-display text-lg font-bold text-slate-900 mb-5 flex items-center gap-2">
                            Sipariş Özeti
                            <span
                                class="text-xs font-normal text-slate-500 bg-white border border-slate-200 rounded-full px-2 py-0.5">
                                <?php echo WC()->cart->get_cart_contents_count(); ?> ürün
                            </span>
                        </h3>

                        <!-- CART ITEMS -->
                        <div class="space-y-4 mb-8">
                            <?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                                $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                                if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_checkout_cart_item_visible', true, $cart_item, $cart_item_key)) {
                                    ?>
                                    <div class="flex items-start gap-4">
                                        <div class="relative flex-shrink-0">
                                            <div
                                                class="w-16 h-16 rounded-xl border border-slate-200 overflow-hidden bg-white p-1">
                                                <?php echo $_product->get_image('woocommerce_thumbnail', array('class' => 'w-full h-full object-cover rounded-lg')); ?>
                                            </div>
                                            <span
                                                class="absolute -top-2 -right-2 w-5 h-5 bg-slate-500 text-white text-xs font-medium rounded-full flex items-center justify-center border-2 border-slate-50">
                                                <?php echo $cart_item['quantity']; ?>
                                            </span>
                                        </div>
                                        <div class="flex-1 min-w-0 pt-1">
                                            <p class="text-slate-900 font-medium text-sm truncate">
                                                <?php echo $_product->get_name(); ?>
                                            </p>
                                            <p class="text-slate-500 text-xs mt-0.5">
                                                <?php echo wc_get_formatted_cart_item_data($cart_item); ?>
                                            </p>
                                        </div>
                                        <div class="pt-1">
                                            <p class="text-slate-900 font-semibold text-sm">
                                                <?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); ?>
                                            </p>
                                        </div>
                                    </div>
                                    <?php
                                }
                            } ?>
                        </div>

                        <!-- TOTALS -->
                        <div class="space-y-3 pt-6 border-t border-slate-200">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Ara Toplam</span>
                                <span class="text-slate-900 font-medium"><?php wc_cart_totals_subtotal_html(); ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Kargo</span>
                                <span class="text-slate-900 font-medium"><?php wc_cart_totals_shipping_html(); ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Yaratılan Etki</span>
                                <span
                                    class="text-yellow-600 font-medium">+<?php echo number_format(WC()->cart->total / 3500, 1); ?>
                                    GNC</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-6 mt-6 border-t border-slate-200">
                            <span class="text-lg font-semibold text-slate-900">Toplam</span>
                            <div class="text-right">
                                <span class="text-xs text-slate-400 block mb-1">KDV Dahil</span>
                                <span
                                    class="text-2xl font-bold text-slate-900"><?php wc_cart_totals_order_total_html(); ?></span>
                            </div>
                        </div>

                        <!-- IMPACT BOX -->
                        <div class="mt-8 bg-sky-50 rounded-xl p-4 flex gap-4 items-start">
                            <div class="text-2xl">🎉</div>
                            <div>
                                <p class="font-bold text-slate-900 text-sm mb-1">Fark Yaratıyorsunuz!</p>
                                <p class="text-slate-600 text-xs leading-relaxed">Bu siparişi tamamlayarak, ihtiyaç
                                    sahibi öğrenciler için
                                    <span class="text-sky-600 font-semibold">2 günlük eğitim</span> ve <span
                                        class="text-sky-600 font-semibold">64 bilim kiti</span> finanse ediyorsunuz.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
    jQuery(function ($) {
        // ---------------------------------------------------------
        // FLOATING LABEL LOGIC (Re-runs on standard WC events)
        // ---------------------------------------------------------
        function initFloatingLabels() {
            // Target standard form-row fields
            $('.form-row').each(function () {
                var $row = $(this);
                var $input = $row.find('.input-text, select, textarea');
                var $label = $row.find('label').not('.gw-floating-label'); // The original label

                if ($input.length && $label.length && !$row.find('.gw-floating-label').length) {
                    var labelText = $label.text().replace('*', ''); // Clean text
                    var $floatLabel = $('<span class="gw-floating-label">' + labelText + '</span>');

                    if ($row.find('.woocommerce-input-wrapper').length) {
                        $row.find('.woocommerce-input-wrapper').css('position', 'relative').append($floatLabel);
                    } else {
                        $row.append($floatLabel);
                    }

                    $input.on('focus blur input change', function () {
                        checkInputState($(this), $row);
                    });

                    checkInputState($input, $row);
                }
            });

            // Select2 specific binding
            $(document.body).on('select2:select select2:open select2:close', function (e) {
                var $target = $(e.target);
                var $row = $target.closest('.form-row');
                setTimeout(function () {
                    checkInputState($target, $row);
                }, 10);
            });
        }

        function checkInputState($input, $row) {
            var val = $input.val();
            var isActive = false;

            // 1. Check strict focus
            if ($input.is(':focus')) isActive = true;

            // 2. Check Value
            if (val && val.length > 0 && val !== '') isActive = true;

            // 3. Special Case: Select2 Rendered Text presence
            if ($input.is('select')) {
                var $select2Rendered = $row.find('.select2-selection__rendered');
                if ($select2Rendered.length) {
                    var renderedText = $select2Rendered.text().trim();
                    var placeholder = $input.attr('data-placeholder') || '';
                    if (renderedText.length > 0 && renderedText !== placeholder && renderedText.indexOf('Seçiniz') === -1) {
                        isActive = true;
                    }
                    if (val) isActive = true;
                }
            }

            if (isActive) {
                $row.addClass('field-focused field-has-value');
            } else {
                $row.removeClass('field-focused');
                if (!val || val.length === 0) {
                    $row.removeClass('field-has-value');
                }
            }
        }

        // Run on Load
        setTimeout(initFloatingLabels, 100);

        // Run on WC AJAX Update
        $(document.body).on('updated_checkout', function () {
            initFloatingLabels();
            setTimeout(function () {
                $('.form-row input, .form-row select').each(function () {
                    checkInputState($(this), $(this).closest('.form-row'));
                });
            }, 100);
        });
    });
</script>