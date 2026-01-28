<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined('ABSPATH') || exit;

global $product;

// Calculate GNC and Impact
$price = $product->get_price();
if (!$price)
    $price = 0;
$gnc_amount = number_format($price / 3500, 1);
$science_kits = number_format($price / 50000, 1); // Arbitrary calc specific to the design's "1.5 Science Kits" example approx.

// Gallery Images
$attachment_ids = $product->get_gallery_image_ids();
$main_image_id = $product->get_image_id();

// Collect all image HTML
$gallery_items = array();

// 1. Add Main Image
if ($main_image_id) {
    $gallery_items[] = wp_get_attachment_image($main_image_id, 'full', false, array("class" => "gallery-image w-full h-full object-cover rounded-3xl shadow-sm"));
}

// 2. Add Gallery Images
if ($attachment_ids) {
    foreach ($attachment_ids as $attachment_id) {
        $gallery_items[] = wp_get_attachment_image($attachment_id, 'full', false, array("class" => "gallery-image w-full h-full object-cover rounded-3xl shadow-sm"));
    }
}

// 3. Inject 2 Demo Images (per user request)
$demo_images = [
    'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=1200&h=1600&fit=crop',
    'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=1200&h=1600&fit=crop'
];
foreach ($demo_images as $url) {
    // Only add if we have fewer than 5 images total to avoid clutter
    if (count($gallery_items) < 5) {
        $gallery_items[] = '<img src="' . esc_url($url) . '" class="gallery-image w-full h-full object-cover rounded-3xl shadow-sm" alt="Demo Image">';
    }
}
?>

<!-- Inline Styles from Design -->
<style>
    /* Custom scrollbar for gallery */
    .gallery-scroll::-webkit-scrollbar {
        width: 4px;
    }

    .gallery-scroll::-webkit-scrollbar-track {
        background: #F1F5F9;
    }

    .gallery-scroll::-webkit-scrollbar-thumb {
        background: #CBD5E1;
        border-radius: 4px;
    }

    .gallery-scroll::-webkit-scrollbar-thumb:hover {
        background: #94A3B8;
    }

    /* Glass-morphism badge */
    .glass-badge {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.6);
        box-shadow: 0 4px 20px -3px rgba(0, 0, 0, 0.08);
    }

    /* Impact card gradient border */
    .impact-card {
        position: relative;
        background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 50%, #FDE68A 100%);
        border-radius: 1.5rem;
    }

    .impact-card::before {
        content: '';
        position: absolute;
        inset: 0;
        padding: 2px;
        background: linear-gradient(135deg, #FCD34D, #F59E0B, #D97706);
        border-radius: inherit;
        mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        mask-composite: exclude;
        -webkit-mask-composite: xor;
        pointer-events: none;
    }

    .impact-card-inner {
        background: linear-gradient(180deg, #FFFBEB 0%, #FEF3C7 100%);
        border-radius: calc(1.5rem - 2px);
    }

    /* Progress ring animation */
    .progress-ring-circle {
        transition: stroke-dashoffset 1s ease-out;
        transform: rotate(-90deg);
        transform-origin: 50% 50%;
    }

    /* Primary CTA button */
    .btn-impact {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #0EA5E9 0%, #14B8A6 100%);
        transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .btn-impact::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
        transition: left 0.6s ease;
    }

    .btn-impact:hover::before {
        left: 100%;
    }

    .btn-impact:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 40px -10px rgba(14, 165, 233, 0.4);
    }

    /* Secondary button */
    .btn-secondary {
        position: relative;
        overflow: hidden;
        transition: all 0.4s ease;
    }

    .btn-secondary::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .btn-secondary:hover::before {
        opacity: 1;
    }

    .btn-secondary:hover {
        border-color: #0EA5E9;
        color: #0EA5E9;
    }

    /* Accordion styles */
    .accordion-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.5s cubic-bezier(0.23, 1, 0.32, 1), padding 0.3s ease;
    }

    .accordion-content.open {
        max-height: 500px;
    }

    .accordion-icon {
        transition: transform 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .accordion-trigger.open .accordion-icon {
        transform: rotate(180deg);
    }

    /* Fade in animation */
    .fade-in-up {
        opacity: 0;
        transform: translateY(20px);
        animation: fadeInUp 0.8s ease forwards;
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

    .delay-300 {
        animation-delay: 0.3s;
    }

    .delay-400 {
        animation-delay: 0.4s;
    }

    .delay-500 {
        animation-delay: 0.5s;
    }

    .delay-600 {
        animation-delay: 0.6s;
    }

    /* Gallery image */
    .gallery-image {
        transition: transform 0.8s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .gallery-image:hover {
        transform: scale(1.01);
    }

    /* Glue code to hide default WC alerts to fit design */
    .woocommerce-error,
    .woocommerce-info,
    .woocommerce-message {
        margin: 20px;
    }
</style>

<div id="product-<?php the_ID(); ?>" <?php post_class('lg:flex bg-white'); ?>>

    <!-- ========================================
         LEFT: STICKY IMAGE GALLERY (55%)
         ======================================== -->
    <section class="lg:w-[55%] lg:h-screen lg:sticky lg:top-0 bg-gw-frost relative group">

        <!-- Mobile: Horizontal scroll gallery -->
        <div class="lg:hidden">
            <div class="relative aspect-[3/4] overflow-hidden m-4 rounded-2xl shadow-sm">
                <?php
                $post_thumbnail_id = $product->get_image_id();
                if ($post_thumbnail_id) {
                    echo wp_get_attachment_image($post_thumbnail_id, 'woocommerce_single', false, array("class" => "w-full h-full object-cover"));
                } else {
                    echo wc_placeholder_img('woocommerce_single', array("class" => "w-full h-full object-cover"));
                }
                ?>
                <!-- Mobile Actions -->
                <div class="absolute top-4 right-4 flex flex-col gap-3">
                    <button
                        class="wishlist-btn w-11 h-11 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Simple dots (static for now) -->
            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-2">
                <button class="w-2.5 h-2.5 rounded-full bg-white shadow-md"></button>
                <button class="w-2 h-2 rounded-full bg-white/60"></button>
            </div>
        </div>

        <!-- Desktop: Vertical scroll gallery -->
        <div class="hidden lg:flex h-full">
            <!-- Image indicators (Left Strip) -->
            <div class="w-16 flex flex-col items-center justify-center gap-4 bg-white/50 z-10 sticky top-0 h-screen">
                <?php foreach ($gallery_items as $index => $item): ?>
                    <div id="indicator-<?php echo $index; ?>"
                        class="image-indicator <?php echo $index === 0 ? 'active' : ''; ?> w-1 h-8 bg-slate-200 rounded-full transition-all duration-300 cursor-pointer hover:bg-gw-sky/50"
                        onclick="scrollToImage(<?php echo $index; ?>)">
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Scrollable images -->
            <div id="product-gallery-scroll" class="flex-1 gallery-scroll overflow-y-auto snap-y snap-mandatory px-8 py-12 lg:pr-12 lg:pl-8 space-y-12 pb-32">
                <?php
                if (!empty($gallery_items)) {
                    foreach ($gallery_items as $index => $html) {
                        ?>
                        <div id="gallery-image-<?php echo $index; ?>" class="min-h-[80vh] flex items-center justify-center relative zoom-cursor snap-center bg-white rounded-3xl shadow-sm border border-slate-100 p-2">
                            <?php echo $html; ?>

                            <!-- Floating actions (Only on first image) -->
                            <?php if ($index === 0): ?>
                                <div class="absolute top-6 right-6 flex flex-col gap-3 z-10">
                                    <button
                                        class="wishlist-btn w-12 h-12 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform text-slate-400 hover:text-red-500">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div class="h-screen flex items-center justify-center bg-gray-100 text-gray-400">No Image Available</div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- JS for Sticky Scroll Sync -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const scrollContainer = document.getElementById('product-gallery-scroll');
            const indicators = document.querySelectorAll('.image-indicator');
            const images = document.querySelectorAll('[id^="gallery-image-"]');

            // Click to scroll
            window.scrollToImage = function(index) {
                const target = document.getElementById('gallery-image-' + index);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            };

            // Observer to highlight active indicator
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const id = entry.target.id.replace('gallery-image-', '');
                        
                        // Reset all
                        indicators.forEach(ind => {
                            ind.classList.remove('bg-gw-sky', 'h-12', 'w-1.5'); // Active styles remove
                            ind.classList.add('bg-slate-200', 'h-8', 'w-1'); // Inactive styles add
                        });

                        // Set Active
                        const activeInd = document.getElementById('indicator-' + id);
                        if (activeInd) {
                            activeInd.classList.remove('bg-slate-200', 'h-8', 'w-1');
                            activeInd.classList.add('bg-gw-sky', 'h-12', 'w-1.5');
                        }
                    }
                });
            }, {
                root: scrollContainer,
                threshold: 0.6
            });

            images.forEach(img => observer.observe(img));
        });
    </script>


    <!-- ========================================
         RIGHT: NARRATIVE CONTENT (45%)
         ======================================== -->
    <section class="lg:w-[45%]">
        <div class="px-6 py-10 lg:px-12 xl:px-16 lg:py-16 max-w-2xl mx-auto lg:max-w-none">

            <!-- Breadcrumb -->
            <nav class="mb-8 fade-in-up">
                <?php woocommerce_breadcrumb(array('delimiter' => ' <span class="text-slate-300 px-2">/</span> ', 'wrap_before' => '<ol class="flex items-center gap-2 text-sm">', 'wrap_after' => '</ol>', 'before' => '<li>', 'after' => '</li>')); ?>
            </nav>

            <!-- Header Section -->
            <header class="mb-10">
                <p
                    class="text-xs font-semibold text-gw-slate-light uppercase tracking-[0.2em] mb-3 fade-in-up delay-100">
                    <?php echo wc_get_product_category_list($product->get_id(), ', '); ?>
                </p>

                <h1
                    class="font-serif text-3xl lg:text-4xl xl:text-5xl font-medium text-slate-900 leading-tight mb-5 fade-in-up delay-200">
                    <?php the_title(); ?>
                </h1>

                <!-- Short Description / Condition -->
                <div class="text-lg text-slate-500 font-normal mt-1 mb-6">
                    <?php echo $product->get_short_description(); ?>
                </div>

                <!-- Condition Badge (Static for Demo) -->
                <div class="flex flex-wrap items-center gap-3 fade-in-up delay-300">
                    <span class="glass-badge inline-flex items-center gap-2 px-4 py-2 rounded-full">
                        <span class="w-2 h-2 bg-gw-sage rounded-full"></span>
                        <span class="text-sm font-medium text-slate-700">Available</span>
                    </span>
                    <span class="glass-badge inline-flex items-center gap-2 px-4 py-2 rounded-full">
                        <svg class="w-4 h-4 text-gw-sky" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm font-medium text-slate-700">Authenticated</span>
                    </span>
                </div>
            </header>

            <!-- IMPACT CALCULATOR -->
            <div class="impact-card p-[2px] mb-10 fade-in-up delay-400">
                <div class="impact-card-inner p-6 lg:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-gw-gold-light to-gw-gold rounded-xl flex items-center justify-center shadow-lg">
                            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-display font-semibold text-slate-900">Your Impact</h2>
                            <p class="text-sm text-gw-slate-light">The goodness you create</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-6 mb-6">
                        <!-- Progress Ring -->
                        <div class="relative flex-shrink-0">
                            <svg class="w-24 h-24 lg:w-28 lg:h-28" viewBox="0 0 100 100">
                                <circle cx="50" cy="50" r="42" fill="none" stroke="#FEF3C7" stroke-width="8" />
                                <circle class="progress-ring-circle" cx="50" cy="50" r="42" fill="none"
                                    stroke="url(#goldGradient)" stroke-width="8" stroke-linecap="round"
                                    stroke-dasharray="264" stroke-dashoffset="66" />
                                <defs>
                                    <linearGradient id="goldGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#FCD34D" />
                                        <stop offset="100%" stop-color="#F59E0B" />
                                    </linearGradient>
                                </defs>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="font-display text-2xl lg:text-3xl font-bold text-gw-gold-dark">
                                    <?php echo $gnc_amount; ?>
                                </span>
                                <span class="text-xs font-medium text-gw-gold-dark/70">GNC</span>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-lg lg:text-xl font-display font-semibold text-slate-900 mb-2">This purchase
                                generates</p>
                            <div
                                class="gnc-hover inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-gw-gold-light/30 to-gw-gold/30 rounded-full border border-gw-gold/30 cursor-pointer">
                                <svg class="w-5 h-5 text-gw-gold" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                                </svg>
                                <span class="font-display font-bold text-gw-gold-dark text-lg">
                                    <?php echo $gnc_amount; ?> GoodnessCoins
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white/60 rounded-xl p-4 border border-gw-gold/10">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-gw-teal-light/30 to-gw-teal/30 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-gw-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gw-slate-light mb-1">Equivalency</p>
                                <p class="font-display font-semibold text-slate-900">This amount funds <span
                                        class="text-gw-teal">
                                        <?php echo $science_kits; ?> Science Kits
                                    </span> for students</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PRICE & ACTION SECTION -->
            <div class="mb-10 fade-in-up delay-500">
                <div class="flex items-baseline gap-3 mb-6">
                    <span
                        class="font-display text-4xl lg:text-5xl font-semibold text-slate-900"><?php echo $product->get_price_html(); ?></span>
                </div>

                <!-- Buttons -->
                <div class="space-y-3">
                    <?php
                    // Render the Add to Cart Form (which contains the Submit Button)
                    // We style the button inside this via CSS to match .btn-impact
                    woocommerce_template_single_add_to_cart();
                    ?>

                    <!-- Make an Offer Button -->
                    <button type="button"
                        class="btn-secondary w-full py-4 rounded-2xl bg-white border-2 border-slate-200 text-slate-700 font-display font-medium flex items-center justify-center gap-2 relative z-10 hover:border-gw-sky hover:text-gw-sky transition-colors">
                        <svg class="w-5 h-5 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                        </svg>
                        <span class="relative z-10">Make an Offer</span>
                    </button>
                </div>

                <!-- Trust badges -->
                <div class="flex flex-wrap items-center justify-center gap-4 mt-6 text-sm text-gw-slate-light">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-gw-teal" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        Secure Payment
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-gw-teal" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                            <path
                                d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1v-1h3.05a2.5 2.5 0 014.9 0H19a1 1 0 001-1v-4a.5.5 0 00-.146-.354l-3-3A.5.5 0 0016.5 6H15V5a1 1 0 00-1-1H3z" />
                        </svg>
                        Free Insured Shipping
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-gw-teal" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z"
                                clip-rule="evenodd" />
                        </svg>
                        14-Day Returns
                    </span>
                </div>
            </div>

            <!-- STORY ACCORDION -->
            <div class="border-t border-slate-100 pt-8 mb-10 fade-in-up delay-600 space-y-4">

                <!-- Accordion 1: Item's History (Product Content) -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <button
                        class="accordion-trigger w-full py-5 px-5 flex items-center justify-between text-left group hover:bg-slate-50 transition-colors"
                        onclick="toggleAccordion(this)">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-gw-cloud rounded-xl flex items-center justify-center group-hover:bg-gw-mist transition-colors">
                                <svg class="w-5 h-5 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <span class="font-display font-semibold text-slate-900">The Item's History</span>
                        </div>
                        <svg class="accordion-icon w-5 h-5 text-slate-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div class="accordion-content">
                        <div class="pb-6 pl-13 text-gw-slate-light leading-relaxed prose prose-slate">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>

                <!-- Accordion 2: Impact Transparency -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <button
                        class="accordion-trigger open w-full py-5 px-5 flex items-center justify-between text-left group hover:bg-slate-50 transition-colors"
                        onclick="toggleAccordion(this)">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-gw-gold-pale rounded-xl flex items-center justify-center group-hover:bg-gw-gold-light/30 transition-colors">
                                <svg class="w-5 h-5 text-gw-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <span class="font-display font-semibold text-slate-900">Impact Transparency</span>
                        </div>
                        <svg class="accordion-icon w-5 h-5 text-slate-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <!-- Default Open -->
                    <div class="accordion-content open" style="max-height: 500px;">
                        <div class="pb-6 px-5 pt-2">
                            <p class="text-gw-slate-light leading-relaxed mb-6">
                                Every purchase on GoodnessWallet creates transparent, traceable impact. Here's exactly
                                where your contribution goes:
                            </p>
                            <div class="space-y-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-gw-sky to-gw-teal rounded-full"
                                            style="width: 60%;"></div>
                                    </div>
                                    <span class="text-sm font-medium text-slate-700 w-12">60%</span>
                                </div>
                                <p class="text-sm text-gw-slate-light -mt-2 ml-1">→ Direct Education Funding (Science
                                    Kits, Books, Supplies)</p>

                                <div class="flex items-center gap-4">
                                    <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-gw-teal to-gw-sage rounded-full"
                                            style="width: 25%;"></div>
                                    </div>
                                    <span class="text-sm font-medium text-slate-700 w-12">25%</span>
                                </div>
                                <p class="text-sm text-gw-slate-light -mt-2 ml-1">→ Volunteer Academy Operations &
                                    Teacher Training</p>

                                <div class="flex items-center gap-4">
                                    <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                                        <div class="h-full bg-slate-400 rounded-full" style="width: 15%;"></div>
                                    </div>
                                    <span class="text-sm font-medium text-slate-700 w-12">15%</span>
                                </div>
                                <p class="text-sm text-gw-slate-light -mt-2 ml-1">→ Platform Operations & Payment
                                    Processing</p>
                            </div>
                            <a href="#"
                                class="inline-flex items-center gap-2 mt-6 text-gw-sky font-medium hover:text-gw-sky-dark transition-colors">
                                <span>View Full Impact Report</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Accordion 3: Authenticity Guarantee -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <button
                        class="accordion-trigger w-full py-5 px-5 flex items-center justify-between text-left group hover:bg-slate-50 transition-colors"
                        onclick="toggleAccordion(this)">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-gw-cloud rounded-xl flex items-center justify-center group-hover:bg-gw-mist transition-colors">
                                <svg class="w-5 h-5 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <span class="font-display font-semibold text-slate-900">Authenticity Guarantee</span>
                        </div>
                        <svg class="accordion-icon w-5 h-5 text-slate-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div class="accordion-content">
                        <div class="pb-6 px-5 pt-2 text-gw-slate-light leading-relaxed">
                            <p class="mb-4">Every item sold through GoodnessWallet undergoes rigorous authentication by
                                our team of luxury goods experts.</p>
                            <div class="flex items-center gap-3 p-4 bg-gw-frost rounded-xl">
                                <svg class="w-8 h-8 text-gw-sky" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <div>
                                    <p class="font-display font-semibold text-slate-900">Lifetime Authenticity Guarantee
                                    </p>
                                    <p class="text-sm text-gw-slate-light">Full refund if proven non-authentic</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Accordion 4: Shipping & Returns -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <button
                        class="accordion-trigger w-full py-5 px-5 flex items-center justify-between text-left group hover:bg-slate-50 transition-colors"
                        onclick="toggleAccordion(this)">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-gw-cloud rounded-xl flex items-center justify-center group-hover:bg-gw-mist transition-colors">
                                <svg class="w-5 h-5 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                            </div>
                            <span class="font-display font-semibold text-slate-900">Shipping & Returns</span>
                        </div>
                        <svg class="accordion-icon w-5 h-5 text-slate-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div class="accordion-content">
                        <div class="pb-6 px-5 pt-2 text-gw-slate-light leading-relaxed">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="p-4 bg-gw-frost rounded-xl">
                                    <p class="font-display font-semibold text-slate-900 mb-1">Free Shipping</p>
                                    <p class="text-sm">Fully insured DHL Express delivery within 3-5 business days</p>
                                </div>
                                <div class="p-4 bg-gw-frost rounded-xl">
                                    <p class="font-display font-semibold text-slate-900 mb-1">Easy Returns</p>
                                    <p class="text-sm">14-day return window with prepaid shipping label</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RELATED ITEMS -->
            <div class="border-t border-slate-100 pt-10">
                <h3 class="font-display text-xl font-semibold text-slate-900 mb-6">Complete the Look</h3>
                <?php woocommerce_upsell_display(3); ?>
            </div>

        </div>
    </section>

</div>

<script>
    function toggleAccordion(button) {
        const content = button.nextElementSibling;
        const isOpen = button.classList.contains('open');
        if (isOpen) {
            button.classList.remove('open');
            content.classList.remove('open');
            content.style.maxHeight = '0';
        } else {
            button.classList.add('open');
            content.classList.add('open');
            content.style.maxHeight = content.scrollHeight + 'px';
        }
    }
</script>
<style>
    /* Button override for WC Add to Cart */
    .single_add_to_cart_button {
        background: linear-gradient(135deg, #0EA5E9 0%, #14B8A6 100%) !important;
        color: white !important;
        width: 100%;
        padding: 1.25rem !important;
        border-radius: 1rem !important;
        font-weight: 600 !important;
        transition: all 0.3s !important;
    }

    .single_add_to_cart_button:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 40px -10px rgba(14, 165, 233, 0.4);
    }

    .quantity {
        display: none !important;
    }

    /* Hide quantity for luxury feel as per design implies logical single item */
</style>