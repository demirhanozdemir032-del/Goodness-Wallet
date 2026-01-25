<?php
/**
 * The front page template file
 *
 * This template is used ONLY for the site's homepage.
 * Other pages will use page.php template.
 *
 * @package GoodnessWallet
 */

get_header(); ?>

<!-- Page Specific Styles from homepage.html -->
<style>
    /* Process Step Card */
    .process-card {
        background: linear-gradient(135deg, #FFFFFF 0%, #F8FAFC 100%);
        border: 1px solid rgba(14, 165, 233, 0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .process-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 50px -12px rgba(14, 165, 233, 0.15);
        border-color: rgba(14, 165, 233, 0.2);
    }

    .process-card:hover .step-icon {
        transform: scale(1.1) rotate(5deg);
    }

    /* Step connector line */
    .step-connector {
        background: linear-gradient(90deg, #0EA5E9, #14B8A6);
        height: 2px;
        position: absolute;
        top: 50%;
        left: 100%;
        width: calc(100% - 2rem);
        transform: translateY(-50%);
        opacity: 0.3;
    }

    .step-connector::after {
        content: '';
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 8px;
        height: 8px;
        background: #14B8A6;
        border-radius: 50%;
    }

    /* Product Card */
    .product-card {
        background: #FFFFFF;
        border: 1px solid rgba(14, 165, 233, 0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px -15px rgba(14, 165, 233, 0.18);
        border-color: rgba(14, 165, 233, 0.15);
    }

    .product-card:hover .product-image {
        transform: scale(1.05);
    }

    .product-card:hover .add-to-cart {
        opacity: 1;
        transform: translateY(0);
    }

    /* GNC Badge */
    .gnc-badge {
        background: linear-gradient(135deg, #FCD34D 0%, #F59E0B 100%);
        box-shadow: 0 4px 15px -3px rgba(245, 158, 11, 0.4);
    }

    /* Impact Stats */
    .impact-stat {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(14, 165, 233, 0.1);
        transition: all 0.3s ease;
    }

    .impact-stat:hover {
        background: rgba(255, 255, 255, 0.9);
        transform: translateY(-4px);
        box-shadow: 0 15px 30px -10px rgba(14, 165, 233, 0.15);
    }

    /* Impact section gradient */
    .impact-gradient {
        background:
            radial-gradient(ellipse 100% 80% at 20% 100%, rgba(14, 165, 233, 0.08) 0%, transparent 50%),
            radial-gradient(ellipse 80% 60% at 80% 20%, rgba(20, 184, 166, 0.06) 0%, transparent 50%),
            linear-gradient(180deg, #E0F2FE 0%, #F0F9FF 100%);
    }

    /* Academy section image mask */
    .academy-image-container {
        position: relative;
        overflow: hidden;
    }

    .academy-image-container::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, transparent 50%);
        pointer-events: none;
    }

    /* Button styles */
    .btn-primary {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #0EA5E9 0%, #0284C7 100%);
        transition: all 0.3s ease;
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s ease;
    }

    .btn-primary:hover::before {
        left: 100%;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px -10px rgba(14, 165, 233, 0.4);
    }

    /* Section title underline */
    .section-title-line {
        position: relative;
        display: inline-block;
    }

    .section-title-line::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, #0EA5E9, #14B8A6);
        border-radius: 2px;
    }

    /* Decorative dots pattern */
    .dots-pattern {
        background-image: radial-gradient(rgba(14, 165, 233, 0.15) 1px, transparent 1px);
        background-size: 20px 20px;
    }

    /* Animations - CRITICAL for Hero Visibility */
    @keyframes slideUp {
        0% {
            opacity: 0;
            transform: translateY(20px);
        }

        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    .animate-slide-up {
        animation: slideUp 0.8s ease-out forwards;
    }

    .animate-float {
        animation: float 6s ease-in-out infinite;
    }

    .stagger-1 {
        animation-delay: 0.1s;
    }

    .stagger-2 {
        animation-delay: 0.2s;
    }

    .stagger-3 {
        animation-delay: 0.3s;
    }

    .stagger-4 {
        animation-delay: 0.4s;
    }
</style>

<main class="flex-grow">

    <!-- ========================================
         HERO SECTION
         ======================================== -->
    <?php
    $hero_bg_type = function_exists('gw_get_option') ? gw_get_option('gw_hero_bg_type', 'image') : 'image';
    $hero_media_url = function_exists('gw_get_option') ? gw_get_option('gw_hero_media_url') : '';
    $has_media = !empty($hero_media_url);
    ?>
    <section class="hero-gradient relative overflow-hidden">

        <?php if ($has_media): ?>
            <!-- Dynamic Background Media -->
            <div class="absolute inset-0 w-full h-full z-0">
                <?php if ($hero_bg_type === 'video'): ?>
                    <video autoplay loop muted playsinline class="object-cover w-full h-full opacity-30">
                        <source src="<?php echo esc_url($hero_media_url); ?>" type="video/mp4">
                    </video>
                <?php else: ?>
                    <img src="<?php echo esc_url($hero_media_url); ?>" class="object-cover w-full h-full opacity-20"
                        alt="Hero Background">
                <?php endif; ?>
                <!-- Overlay Gradient to ensure text readability -->
                <div class="absolute inset-0 bg-gradient-to-b from-white/80 via-white/40 to-white/90"></div>
            </div>
        <?php else: ?>
            <!-- Default Decorative Elements (Only if no media) -->
            <div class="deco-circle w-64 h-64 bg-gw-sky/5 -top-32 -right-32 animate-float"></div>
            <div class="deco-circle w-48 h-48 bg-gw-teal/5 bottom-20 -left-24 animate-float" style="animation-delay: 2s;">
            </div>
            <div class="deco-circle w-32 h-32 bg-gw-sage/5 top-1/3 right-1/4 animate-float" style="animation-delay: 4s;">
            </div>
        <?php endif; ?>

        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-32">
            <div class="max-w-3xl mx-auto text-center">

                <!-- Badge -->
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur-sm rounded-full shadow-soft mb-6 opacity-0 animate-slide-up stagger-1">
                    <span class="flex h-2 w-2">
                        <span
                            class="animate-ping absolute inline-flex h-2 w-2 rounded-full bg-gw-teal opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-gw-teal"></span>
                    </span>
                    <span class="text-sm font-medium text-gw-slate">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_hero_badge_text', 'Join 12,000+ changemakers') : 'Join 12,000+ changemakers'); ?>
                    </span>
                </div>

                <!-- Headline -->
                <h1
                    class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-gw-slate-dark leading-tight mb-6 opacity-0 animate-slide-up stagger-2">
                    <?php
                    $hero_title = function_exists('gw_get_option') ? gw_get_option('gw_hero_title', 'Shop for Good.<br>Fuel Education.') : 'Shop for Good.<br>Fuel Education.';
                    // Allow specific tags for the gradient effect usage if user knows HTML, otherwise it's just text
                    echo wp_kses($hero_title, array('br' => array(), 'span' => array('class' => array())));
                    ?>
                </h1>

                <!-- Subtitle -->
                <p
                    class="text-lg sm:text-xl text-gw-slate-light max-w-xl mx-auto mb-10 opacity-0 animate-slide-up stagger-3">
                    <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_hero_subtitle', 'Every purchase plants seeds of knowledge. Join our cycle of goodness and help children access quality education.') : 'Every purchase plants seeds of knowledge. Join our cycle of goodness and help children access quality education.'); ?>
                </p>

                <!-- CTA Buttons -->
                <div
                    class="flex flex-col sm:flex-row items-center justify-center gap-4 opacity-0 animate-slide-up stagger-4">
                    <a href="<?php echo esc_url(function_exists('gw_get_option') ? gw_get_option('gw_hero_cta_url', home_url('/shop/')) : home_url('/shop/')); ?>"
                        class="btn-primary inline-flex items-center gap-2 px-8 py-4 text-white font-semibold rounded-2xl">
                        <span>
                            <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_hero_cta_text', 'Start the Cycle') : 'Start the Cycle'); ?>
                        </span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                    <a href="<?php echo esc_url(function_exists('gw_get_option') ? gw_get_option('gw_hero_secondary_url', '#how-it-works') : '#how-it-works'); ?>"
                        class="inline-flex items-center gap-2 px-8 py-4 text-gw-slate font-semibold rounded-2xl border-2 border-gw-sky/20 hover:border-gw-sky/40 hover:bg-gw-cloud transition-all">
                        <svg class="w-5 h-5 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>
                            <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_hero_secondary_text', 'See How It Works') : 'See How It Works'); ?>
                        </span>
                    </a>
                </div>

                <!-- Trust Indicators (From design_mockup.html) -->
                <div class="flex flex-wrap items-center justify-center gap-6 mt-12 pt-8 border-t border-gw-sky/10 opacity-0 animate-slide-up stagger-4"
                    style="animation-delay: 0.6s;">
                    <div class="flex items-center gap-2 text-sm text-gw-slate-light">
                        <svg class="w-5 h-5 text-gw-teal" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>Secure & Trusted</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gw-slate-light">
                        <svg class="w-5 h-5 text-gw-teal" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>100% for Good</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gw-slate-light">
                        <svg class="w-5 h-5 text-gw-teal" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                            <path fill-rule="evenodd"
                                d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>Fully Transparent</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 1: HOW IT WORKS - The Goodness Cycle
         ======================================== -->
    <section id="how-it-works" class="py-20 lg:py-28 bg-white relative overflow-hidden">
        <!-- Decorative background elements -->
        <div class="absolute top-0 left-0 w-72 h-72 bg-gw-sky/5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-gw-teal/5 rounded-full translate-x-1/3 translate-y-1/3">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <!-- Section Header -->
            <div class="text-center mb-16 lg:mb-20">
                <span
                    class="inline-flex items-center gap-2 px-4 py-2 bg-gw-cloud rounded-full text-sm font-medium text-gw-sky mb-4">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z"
                            clip-rule="evenodd" />
                    </svg>
                    Simple & Transparent
                </span>
                <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-gw-slate-dark mb-4">
                    <span class="section-title-line">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_process_title', 'The Goodness Cycle') : 'The Goodness Cycle'); ?>
                    </span>
                </h2>
                <p class="text-lg text-gw-slate-light max-w-2xl mx-auto mt-8">
                    <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_process_subtitle', 'Three simple steps to transform your shopping into meaningful impact. Every purchase starts a ripple of positive change.') : 'Three simple steps to transform your shopping into meaningful impact. Every purchase starts a ripple of positive change.'); ?>
                </p>
            </div>

            <!-- Process Steps -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-6 relative">

                <!-- Step 1: Shop Unique Items -->
                <div class="relative group">
                    <div class="process-card rounded-3xl p-8 lg:p-10 text-center h-full">
                        <div
                            class="absolute -top-4 left-1/2 -translate-x-1/2 w-8 h-8 bg-gradient-to-br from-gw-sky to-gw-sky-dark rounded-full flex items-center justify-center text-white font-display font-bold text-sm shadow-soft">
                            1</div>
                        <div
                            class="step-icon w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-gw-cloud to-gw-mist rounded-2xl flex items-center justify-center transition-transform duration-300">
                            <svg class="w-10 h-10 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 15l-2 2 2 2 2-2-2-2z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-semibold text-gw-slate-dark mb-3">
                            <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_process_step1_title', 'Shop Unique Items') : 'Shop Unique Items'); ?>
                        </h3>
                        <p class="text-gw-slate-light leading-relaxed">
                            <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_process_step1_desc', 'Discover curated vintage treasures, luxury pieces, and unique finds. Each item has a story and a purpose.') : 'Discover curated vintage treasures, luxury pieces, and unique finds. Each item has a story and a purpose.'); ?>
                        </p>
                        <div class="flex flex-wrap justify-center gap-2 mt-6">
                            <span class="px-3 py-1 bg-gw-cloud text-gw-slate text-xs rounded-full">Vintage</span>
                            <span class="px-3 py-1 bg-gw-cloud text-gw-slate text-xs rounded-full">Luxury</span>
                            <span class="px-3 py-1 bg-gw-cloud text-gw-slate text-xs rounded-full">Unique</span>
                        </div>
                    </div>
                    <div class="hidden md:block step-connector"></div>
                </div>

                <!-- Step 2: Earn GoodnessCoins -->
                <div class="relative group">
                    <div class="process-card rounded-3xl p-8 lg:p-10 text-center h-full">
                        <div
                            class="absolute -top-4 left-1/2 -translate-x-1/2 w-8 h-8 bg-gradient-to-br from-gw-teal to-gw-sage rounded-full flex items-center justify-center text-white font-display font-bold text-sm shadow-soft">
                            2</div>
                        <div
                            class="step-icon w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-gw-gold-light/20 to-gw-gold/20 rounded-2xl flex items-center justify-center transition-transform duration-300">
                            <svg class="w-10 h-10 text-gw-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-semibold text-gw-slate-dark mb-3">
                            <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_process_step2_title', 'Earn GoodnessCoins') : 'Earn GoodnessCoins'); ?>
                        </h3>
                        <p class="text-gw-slate-light leading-relaxed">
                            <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_process_step2_desc', 'Get rewarded with GNC tokens for every purchase. Watch your goodness balance grow with each transaction.') : 'Get rewarded with GNC tokens for every purchase. Watch your goodness balance grow with each transaction.'); ?>
                        </p>
                        <div class="flex items-center justify-center gap-1 mt-6">
                            <div
                                class="w-8 h-8 bg-gradient-to-br from-gw-gold-light to-gw-gold rounded-full flex items-center justify-center text-white font-display font-bold text-xs shadow-gold animate-pulse-soft">
                                G</div>
                            <div class="w-8 h-8 bg-gradient-to-br from-gw-gold-light to-gw-gold rounded-full flex items-center justify-center text-white font-display font-bold text-xs shadow-gold animate-pulse-soft"
                                style="animation-delay: 0.2s;">N</div>
                            <div class="w-8 h-8 bg-gradient-to-br from-gw-gold-light to-gw-gold rounded-full flex items-center justify-center text-white font-display font-bold text-xs shadow-gold animate-pulse-soft"
                                style="animation-delay: 0.4s;">C</div>
                        </div>
                    </div>
                    <div class="hidden md:block step-connector"></div>
                </div>

                <!-- Step 3: Empower Education -->
                <div class="relative group">
                    <div class="process-card rounded-3xl p-8 lg:p-10 text-center h-full">
                        <div
                            class="absolute -top-4 left-1/2 -translate-x-1/2 w-8 h-8 bg-gradient-to-br from-gw-sage to-gw-teal rounded-full flex items-center justify-center text-white font-display font-bold text-sm shadow-soft">
                            3</div>
                        <div
                            class="step-icon w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-gw-teal-light/20 to-gw-sage/20 rounded-2xl flex items-center justify-center transition-transform duration-300">
                            <svg class="w-10 h-10 text-gw-sage" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-semibold text-gw-slate-dark mb-3">
                            <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_process_step3_title', 'Empower Education') : 'Empower Education'); ?>
                        </h3>
                        <p class="text-gw-slate-light leading-relaxed">
                            <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_process_step3_desc', 'Spend your coins to send education sets to students in need. See the direct impact of your generosity.') : 'Spend your coins to send education sets to students in need. See the direct impact of your generosity.'); ?>
                        </p>
                        <div class="flex items-center justify-center gap-2 mt-6 px-4 py-2 bg-gw-sage/10 rounded-full">
                            <svg class="w-4 h-4 text-gw-sage" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-sm font-medium text-gw-sage">100% Traceable Impact</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-14">
                <a href="<?php echo home_url('/how-it-works'); ?>"
                    class="inline-flex items-center gap-2 text-gw-sky font-medium hover:text-gw-sky-dark transition-colors group">
                    <span>Learn more about how it works</span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 2: FEATURED COLLECTIONS - Treasures for Good (Static MVP)
         ======================================== -->
    <section class="py-20 lg:py-28 bg-gw-frost relative overflow-hidden">
        <div class="absolute inset-0 dots-pattern opacity-50"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-12 lg:mb-16">
                <div>
                    <span
                        class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full text-sm font-medium text-gw-sky mb-4 shadow-soft">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        Featured Collection
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-gw-slate-dark">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_featured_title', 'Treasures for Good') : 'Treasures for Good'); ?>
                    </h2>
                    <p class="text-lg text-gw-slate-light mt-4 max-w-xl">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_featured_subtitle', 'Each purchase plants seeds of knowledge. Explore our curated selection of unique items.') : 'Each purchase plants seeds of knowledge. Explore our curated selection of unique items.'); ?>
                    </p>
                </div>
                <a href="<?php echo home_url('/shop'); ?>"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-white rounded-xl text-gw-slate font-medium shadow-soft hover:shadow-card transition-all group">
                    <span>View All Products</span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>

            <!-- Static Grid for MVP - In production this should be a WP Query -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                <!-- Product Card 1 -->
                <div class="product-card rounded-3xl overflow-hidden group">
                    <div class="relative aspect-square bg-gradient-to-br from-gw-cloud to-gw-mist overflow-hidden">
                        <div class="absolute top-4 right-4 z-10">
                            <div class="gnc-badge px-3 py-1.5 rounded-full flex items-center gap-1.5">
                                <span class="text-white font-display font-bold text-sm">+15 GNC</span>
                            </div>
                        </div>
                        <div
                            class="product-image w-full h-full flex items-center justify-center transition-transform duration-500">
                            <!-- Using a placeholder SVG or image -->
                            <span class="text-4xl">👜</span>
                        </div>
                    </div>
                    <div class="p-5">
                        <span class="text-xs font-medium text-gw-teal uppercase tracking-wide">Vintage</span>
                        <h3 class="font-display text-lg font-semibold text-gw-slate-dark mt-1 mb-2 line-clamp-1">Antique
                            Brass Compass</h3>
                        <div class="flex items-center justify-between">
                            <span class="font-display text-xl font-bold text-gw-slate-dark">₺2,450</span>
                            <span class="text-sm text-gw-slate-light">~0.7 GNC</span>
                        </div>
                    </div>
                </div>
                <!-- More cards can be added here -->
            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 3: LIVE IMPACT BOARD - Stats Section
         ======================================== -->
    <section class="py-20 lg:py-28 impact-gradient relative overflow-hidden">
        <div class="absolute top-10 left-10 w-20 h-20 border-2 border-gw-sky/10 rounded-full"></div>
        <div class="absolute bottom-20 right-20 w-32 h-32 border-2 border-gw-teal/10 rounded-full"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-14 lg:mb-20">
                <span
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur-sm rounded-full text-sm font-medium text-gw-teal mb-4 shadow-soft">
                    <span class="flex h-2 w-2">
                        <span
                            class="animate-ping absolute inline-flex h-2 w-2 rounded-full bg-gw-teal opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-gw-teal"></span>
                    </span>
                    Live Updates
                </span>
                <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-gw-slate-dark mb-4">Live Impact
                    Board</h2>
                <p class="text-lg text-gw-slate-light max-w-2xl mx-auto">Real-time transparency. Every number represents
                    a real story, a real student, a real change.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                <!-- Stat 1 -->
                <div class="impact-stat rounded-3xl p-8 lg:p-10 text-center">
                    <div
                        class="w-16 h-16 mx-auto mb-6 bg-gradient-to-br from-gw-sky/20 to-gw-sky/5 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div class="font-display text-5xl lg:text-6xl font-bold text-gw-slate-dark mb-2">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_impact_edu_sets', '12,847') : '12,847'); ?>
                    </div>
                    <p class="text-lg font-medium text-gw-slate mb-1">Education Sets Delivered</p>
                    <div class="inline-flex items-center gap-1 mt-4 px-3 py-1.5 bg-gw-sage/10 rounded-full">
                        <span class="text-sm font-medium text-gw-sage">
                            <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_trend_edu_sets', '+234 this week') : '+234 this week'); ?>
                        </span>
                    </div>
                </div>

                <!-- Stat 2 -->
                <div class="impact-stat rounded-3xl p-8 lg:p-10 text-center">
                    <div
                        class="w-16 h-16 mx-auto mb-6 bg-gradient-to-br from-gw-teal/20 to-gw-teal/5 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-gw-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="font-display text-5xl lg:text-6xl font-bold text-gw-slate-dark mb-2">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_impact_students', '8,432') : '8,432'); ?>
                    </div>
                    <p class="text-lg font-medium text-gw-slate mb-1">Students Supported</p>
                    <div class="inline-flex items-center gap-1 mt-4 px-3 py-1.5 bg-gw-sage/10 rounded-full">
                        <span class="text-sm font-medium text-gw-sage">
                            <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_trend_students', '+89 this week') : '+89 this week'); ?>
                        </span>
                    </div>
                </div>

                <!-- Stat 3 -->
                <div class="impact-stat rounded-3xl p-8 lg:p-10 text-center">
                    <div
                        class="w-16 h-16 mx-auto mb-6 bg-gradient-to-br from-gw-gold/20 to-gw-gold/5 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-gw-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="font-display text-5xl lg:text-6xl font-bold text-gw-slate-dark mb-2">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_impact_gnc_total', '47,250') : '47,250'); ?>
                    </div>
                    <p class="text-lg font-medium text-gw-slate mb-1">Goodness Generated</p>
                    <div class="inline-flex items-center gap-1 mt-4 px-3 py-1.5 bg-gw-sage/10 rounded-full">
                        <span class="text-sm font-medium text-gw-sage">
                            <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_trend_gnc_total', '+1,847 this week') : '+1,847 this week'); ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="text-center mt-14">
                <a href="<?php echo home_url('/impact'); ?>"
                    class="btn-primary inline-flex items-center gap-3 px-8 py-4 text-white font-semibold rounded-2xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span>View Full Transparency Report</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 4: ACADEMY SPOTLIGHT - Story Section
         ======================================== -->
    <section class="py-20 lg:py-28 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                <div class="relative order-2 lg:order-1">
                    <div class="academy-image-container relative rounded-3xl overflow-hidden shadow-soft-lg">
                        <div
                            class="aspect-[4/3] bg-gradient-to-br from-gw-cloud via-gw-mist to-gw-cloud flex items-center justify-center">
                            <div class="text-center p-8">
                                <p class="text-gw-slate-light text-sm">Happy students at İyilik İlkokulu (Placeholder)
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2">
                    <span
                        class="inline-flex items-center gap-2 px-4 py-2 bg-gw-cloud rounded-full text-sm font-medium text-gw-sky mb-6">
                        Academy Spotlight
                    </span>
                    <h2
                        class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-gw-slate-dark mb-6 leading-tight">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_academy_title', 'Meet the Future Leaders') : 'Meet the Future Leaders'); ?>
                    </h2>
                    <div class="space-y-4 text-lg text-gw-slate-light mb-8">
                        <?php
                        $default_story = '<p>Your purchases funded the <span class="font-semibold text-gw-slate">Science Kit</span> for <span class="font-semibold text-gw-sky">İyilik İlkokulu</span> in Ankara. 32 students now have hands-on tools to explore chemistry, physics, and biology.</p>';
                        echo wp_kses_post(function_exists('gw_get_option') ? gw_get_option('gw_academy_story', $default_story) : $default_story);
                        ?>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="<?php echo home_url('/volunteer-academy'); ?>"
                            class="btn-primary inline-flex items-center justify-center gap-2 px-8 py-4 text-white font-semibold rounded-2xl">
                            <span>Visit Volunteer Academy</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>