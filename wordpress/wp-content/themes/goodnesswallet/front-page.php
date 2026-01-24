<?php get_header(); ?>

<main class="flex-grow">

    <!-- ========================================
         HERO SECTION
         ======================================== -->
    <section class="hero-gradient relative overflow-hidden">
        <!-- Decorative Elements -->
        <div class="deco-circle w-64 h-64 bg-gw-sky/5 -top-32 -right-32 animate-float"></div>
        <div class="deco-circle w-48 h-48 bg-gw-teal/5 bottom-20 -left-24 animate-float" style="animation-delay: 2s;">
        </div>
        <div class="deco-circle w-32 h-32 bg-gw-sage/5 top-1/3 right-1/4 animate-float" style="animation-delay: 4s;">
        </div>

        <!-- Content -->
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-32">
            <div class="max-w-3xl mx-auto text-center">

                <!-- Badge -->
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur-sm rounded-full shadow-soft mb-6 opacity-0 animate-slide-up stagger-1">
                    <span class="flex h-2 w-2">
                        <span
                            class="animate-ping absolute inline-flex h-2 w-2 rounded-full bg-gw-teal opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-gw-teal"></span>
                    </span>
                    <span class="text-sm font-medium text-gw-slate">Join 12,000+ changemakers</span>
                </div>

                <!-- Headline -->
                <h1
                    class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-gw-slate-dark leading-tight mb-6 opacity-0 animate-slide-up stagger-2">
                    Shop for Good.<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-gw-sky to-gw-teal">Fuel
                        Education.</span>
                </h1>

                <!-- Subtitle -->
                <p
                    class="text-lg sm:text-xl text-gw-slate-light max-w-xl mx-auto mb-10 opacity-0 animate-slide-up stagger-3">
                    Every purchase plants seeds of knowledge. Join our cycle of goodness and help children access
                    quality education.
                </p>

                <!-- CTA Buttons -->
                <div
                    class="flex flex-col sm:flex-row items-center justify-center gap-4 opacity-0 animate-slide-up stagger-4">
                    <a href="#"
                        class="btn-primary inline-flex items-center gap-2 px-8 py-4 text-white font-semibold rounded-2xl">
                        <span>Start the Cycle</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                    <a href="#"
                        class="inline-flex items-center gap-2 px-8 py-4 text-gw-slate font-semibold rounded-2xl border-2 border-gw-sky/20 hover:border-gw-sky/40 hover:bg-gw-cloud transition-all">
                        <svg class="w-5 h-5 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>See How It Works</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 1: HOW IT WORKS -->
    <section class="py-20 lg:py-28 bg-white relative overflow-hidden">
        <div class="absolute top-0 left-0 w-72 h-72 bg-gw-sky/5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16 lg:mb-20">
                <span
                    class="inline-flex items-center gap-2 px-4 py-2 bg-gw-cloud rounded-full text-sm font-medium text-gw-sky mb-4">
                    Simple & Transparent
                </span>
                <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-gw-slate-dark mb-4">The Goodness
                    Cycle</h2>
                <p class="text-lg text-gw-slate-light max-w-2xl mx-auto mt-8">
                    Three simple steps to transform your shopping into meaningful impact.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-6 relative">
                <!-- Step 1 -->
                <div class="relative group">
                    <div
                        class="process-card rounded-3xl p-8 lg:p-10 text-center h-full bg-white border border-gw-sky/10 hover:shadow-lg transition-all">
                        <div
                            class="w-16 h-16 mx-auto mb-6 bg-gw-cloud rounded-2xl flex items-center justify-center text-gw-sky">
                            1</div>
                        <h3 class="font-display text-xl font-semibold mb-3">Shop Unique Items</h3>
                        <p class="text-gw-slate-light">Discover curated vintage treasures and luxury pieces.</p>
                    </div>
                </div>
                <!-- Step 2 -->
                <div class="relative group">
                    <div
                        class="process-card rounded-3xl p-8 lg:p-10 text-center h-full bg-white border border-gw-sky/10 hover:shadow-lg transition-all">
                        <div
                            class="w-16 h-16 mx-auto mb-6 bg-gw-cloud rounded-2xl flex items-center justify-center text-gw-sky">
                            2</div>
                        <h3 class="font-display text-xl font-semibold mb-3">Earn GoodnessCoins</h3>
                        <p class="text-gw-slate-light">Get rewarded GNC tokens for every purchase.</p>
                    </div>
                </div>
                <!-- Step 3 -->
                <div class="relative group">
                    <div
                        class="process-card rounded-3xl p-8 lg:p-10 text-center h-full bg-white border border-gw-sky/10 hover:shadow-lg transition-all">
                        <div
                            class="w-16 h-16 mx-auto mb-6 bg-gw-cloud rounded-2xl flex items-center justify-center text-gw-sky">
                            3</div>
                        <h3 class="font-display text-xl font-semibold mb-3">Empower Education</h3>
                        <p class="text-gw-slate-light">Spend coins to fund science kits for students.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: LIVE IMPACT BOARD -->
    <section class="py-20 lg:py-28 bg-gw-frost relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <h2 class="font-display text-3xl font-bold text-gw-slate-dark">Live Impact Board</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Stat 1 -->
                <div class="bg-white rounded-3xl p-8 text-center shadow-soft">
                    <div class="text-4xl font-bold text-gw-sky mb-2">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_impact_edu_sets', '12,847') : '12,847'); ?>
                    </div>
                    <div class="text-gw-slate">Education Sets Delivered</div>
                    <div class="text-xs text-gw-sage mt-2 font-medium">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_trend_edu_sets', '+234 this week') : '+234 this week'); ?>
                    </div>
                </div>
                <!-- Stat 2 -->
                <div class="bg-white rounded-3xl p-8 text-center shadow-soft">
                    <div class="text-4xl font-bold text-gw-teal mb-2">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_impact_students', '8,432') : '8,432'); ?>
                    </div>
                    <div class="text-gw-slate">Students Supported</div>
                    <div class="text-xs text-gw-sage mt-2 font-medium">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_trend_students', '+89 this week') : '+89 this week'); ?>
                    </div>
                </div>
                <!-- Stat 3 -->
                <div class="bg-white rounded-3xl p-8 text-center shadow-soft">
                    <div class="text-4xl font-bold text-gw-gold mb-2">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_impact_gnc_total', '47,250') : '47,250'); ?>
                    </div>
                    <div class="text-gw-slate">Goodness Generated</div>
                    <div class="text-xs text-gw-sage mt-2 font-medium">
                        <?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('gw_trend_gnc_total', '+1,847 this week') : '+1,847 this week'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>