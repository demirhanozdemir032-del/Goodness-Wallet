<?php
/**
 * The Template for displaying all single products
 */

defined('ABSPATH') || exit;

get_header();

while (have_posts()):
    the_post();
    global $product;

    // Calculate GNC
    $price = $product->get_price();
    $gnc_earned = number_format((float) $price * 0.0003, 1); // Example rate
    $edu_kits = number_format((float) $price * 0.0003 / 25, 1); // Example: 25 GNC = 1 Kit

    // Get Gallery Images
    $attachment_ids = $product->get_gallery_image_ids();
    $main_image_id = $product->get_image_id();
    // Prepend main image to gallery for the loop
    if ($main_image_id) {
        array_unshift($attachment_ids, $main_image_id);
    }
    $attachment_ids = array_unique($attachment_ids);
    ?>

    <!-- ========================================
         MAIN PRODUCT PAGE
         ======================================== -->
    <main class="lg:flex lg:h-screen lg:overflow-hidden bg-white">

        <!-- ========================================
             LEFT: STICKY IMAGE GALLERY (55%)
             ======================================== -->
        <section class="lg:w-[55%] lg:h-screen lg:sticky lg:top-0 bg-gw-frost relative">

            <!-- Mobile: Horizontal scroll gallery (Simple Implementation for MVP) -->
            <div class="lg:hidden">
                <div class="relative aspect-[3/4] overflow-hidden">
                    <?php echo $product->get_image('large', ['class' => 'w-full h-full object-cover']); ?>

                    <!-- Mobile actions overlay -->
                    <div class="absolute top-4 right-4 flex flex-col gap-3">
                        <button
                            class="w-11 h-11 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Desktop: Vertical scroll gallery -->
            <div class="hidden lg:flex h-full">
                <!-- Image indicators (Static for design) -->
                <div class="w-16 flex flex-col items-center justify-center gap-3 bg-white/50 border-r border-slate-100">
                    <?php foreach ($attachment_ids as $index => $id): ?>
                        <div
                            class="image-indicator <?php echo $index === 0 ? 'active' : ''; ?> w-1 h-<?php echo $index === 0 ? '8' : '5'; ?> bg-slate-300 rounded-full">
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Scrollable images -->
                <div class="flex-1 gallery-scroll overflow-y-auto scroll-smooth">
                    <?php
                    if (!empty($attachment_ids)) {
                        foreach ($attachment_ids as $attachment_id) {
                            $image_url = wp_get_attachment_image_url($attachment_id, 'full');
                            echo '<div class="h-screen relative zoom-cursor">';
                            echo '<img src="' . esc_url($image_url) . '" alt="" class="gallery-image w-full h-full object-cover">';
                            echo '</div>';
                        }
                    } else {
                        echo '<div class="h-screen flex items-center justify-center bg-gray-50 text-gray-400">No images</div>';
                    }
                    ?>
                </div>
            </div>
        </section>

        <!-- ========================================
             RIGHT: NARRATIVE CONTENT (45%)
             ======================================== -->
        <section class="lg:w-[45%] lg:h-screen lg:overflow-y-auto">
            <div class="px-6 py-10 lg:px-12 xl:px-16 lg:py-16 max-w-2xl mx-auto lg:max-w-none">

                <!-- Breadcrumb -->
                <nav class="mb-8 fade-in-up">
                    <ol class="flex items-center gap-2 text-sm">
                        <li><a href="<?php echo home_url('/shop'); ?>"
                                class="text-gw-slate-light hover:text-gw-sky transition-colors">Shop</a></li>
                        <li class="text-slate-300">/</li>
                        <li class="text-slate-700">
                            <?php the_title(); ?>
                        </li>
                    </ol>
                </nav>

                <!-- HEADER -->
                <header class="mb-10">
                    <!-- Brand/Category -->
                    <?php
                    $terms = get_the_terms($post->ID, 'product_cat');
                    if ($terms && !is_wp_error($terms)) {
                        $cat = reset($terms);
                        echo '<p class="text-xs font-semibold text-gw-slate-light uppercase tracking-[0.2em] mb-3 fade-in-up delay-100">' . esc_html($cat->name) . '</p>';
                    }
                    ?>

                    <!-- Title -->
                    <h1
                        class="font-serif text-3xl lg:text-4xl xl:text-5xl font-medium text-slate-900 leading-tight mb-5 fade-in-up delay-200">
                        <?php the_title(); ?>
                    </h1>

                    <!-- Condition Badge (Static for now) -->
                    <div class="flex flex-wrap items-center gap-3 fade-in-up delay-300">
                        <span class="glass-badge inline-flex items-center gap-2 px-4 py-2 rounded-full">
                            <span class="w-2 h-2 bg-gw-sage rounded-full"></span>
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
                            <div class="relative flex-shrink-0">
                                <div
                                    class="w-24 h-24 rounded-full border-4 border-gw-gold/20 flex items-center justify-center">
                                    <div class="text-center">
                                        <span class="font-display text-2xl font-bold text-gw-gold-dark">
                                            <?php echo $gnc_earned; ?>
                                        </span>
                                        <span class="block text-xs font-medium text-gw-gold-dark/70">GNC</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex-1">
                                <p class="text-lg font-display font-semibold text-slate-900 mb-2">This purchase generates
                                </p>
                                <div
                                    class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-gw-gold-light/30 to-gw-gold/30 rounded-full border border-gw-gold/30">
                                    <span class="font-display font-bold text-gw-gold-dark text-lg">
                                        <?php echo $gnc_earned; ?> GoodnessCoins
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
                                    <p class="font-display font-semibold text-slate-900">
                                        Funds <span class="text-gw-teal">
                                            <?php echo $edu_kits; ?> Science Kits
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PRICE & ACTION -->
                <div class="mb-10 fade-in-up delay-500">
                    <div class="flex items-baseline gap-3 mb-6">
                        <span class="font-display text-4xl lg:text-5xl font-semibold text-slate-900">
                            <?php echo $product->get_price_html(); ?>
                        </span>
                    </div>

                    <div class="space-y-3">
                        <?php if ($product->is_in_stock()): ?>
                            <form class="cart"
                                action="<?php echo esc_url(apply_filters('woocommerce_add_to_cart_form_action', $product->get_permalink())); ?>"
                                method="post" enctype='multipart/form-data'>
                                <button type="submit" name="add-to-cart" value="<?php echo esc_attr($product->get_id()); ?>"
                                    class="btn-impact w-full py-4 lg:py-5 rounded-2xl text-white font-display font-semibold text-lg flex items-center justify-center gap-3 cursor-pointer hover:shadow-lg transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    <span>Add to Bag & Create Impact</span>
                                </button>
                            </form>
                        <?php endif; ?>

                        <button
                            class="btn-secondary w-full py-4 rounded-2xl bg-white border-2 border-slate-200 text-slate-700 font-display font-medium flex items-center justify-center gap-2 hover:border-gw-sky hover:text-gw-sky transition-colors">
                            <span>Make an Offer</span>
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-4 mt-6 text-sm text-gw-slate-light">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-gw-teal" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            Secure Payment
                        </span>
                        <span class="flex items-center gap-1.5"><svg class="w-4 h-4 text-gw-teal" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path
                                    d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                                <path
                                    d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1v-1h3.05a2.5 2.5 0 014.9 0H19a1 1 0 001-1v-4a.5.5 0 00-.146-.354l-3-3A.5.5 0 0016.5 6H15V5a1 1 0 00-1-1H3z" />
                            </svg> 14-Day Returns</span>
                    </div>
                </div>

                <!-- STORY ACCORDION -->
                <div class="border-t border-slate-100 pt-8 mb-10 fade-in-up delay-600">
                    <div class="border-b border-slate-100 pb-4">
                        <h3 class="font-display font-semibold text-slate-900 mb-2">About The Item</h3>
                        <div class="text-gw-slate-light leading-relaxed prose prose-sm">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>

    <!-- Custom CSS for Detail Page -->
    <style>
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

        .impact-card {
            background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 50%, #FDE68A 100%);
            border-radius: 1.5rem;
        }

        .btn-impact {
            background: linear-gradient(135deg, #0EA5E9 0%, #14B8A6 100%);
        }

        .glass-badge {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .fade-in-up {
            animation: fadeInUp 0.8s ease forwards;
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
    </style>

<?php endwhile; // end of the loop. ?>

<?php get_footer(); ?>