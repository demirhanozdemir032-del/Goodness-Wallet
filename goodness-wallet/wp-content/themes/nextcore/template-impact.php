<?php
/**
 * Template Name: Our Impact
 *
 * The template for displaying the Impact (Our Impact) page
 *
 * @package nextcore
 */

get_header();

// Fetch Impact Customizer settings
$impact_hero_badge = get_theme_mod('gw_impact_hero_badge', 'Canlı Etki Takibi');
$impact_hero_title = get_theme_mod('gw_impact_hero_title', 'Her Alışveriş, Bir Umut Işığı');
$impact_hero_subtitle = get_theme_mod('gw_impact_hero_subtitle', 'GoodnessWallet topluluğu olarak eğitime erişimi dönüştürüyoruz. İşte yarattığımız gerçek, ölçülebilir ve şeffaf etki.');

$impact_counter1_num = get_theme_mod('gw_impact_counter1_num', '12,847');
$impact_counter1_label = get_theme_mod('gw_impact_counter1_label', 'Eğitim Seti Bağışlandı');
$impact_counter1_week = get_theme_mod('gw_impact_counter1_week', '+234 bu hafta');

$impact_counter2_num = get_theme_mod('gw_impact_counter2_num', '8,432');
$impact_counter2_label = get_theme_mod('gw_impact_counter2_label', 'Öğrenci Desteklendi');
$impact_counter2_week = get_theme_mod('gw_impact_counter2_week', '+89 bu hafta');

$impact_counter3_num = get_theme_mod('gw_impact_counter3_num', '47,250');
$impact_counter3_label = get_theme_mod('gw_impact_counter3_label', 'Toplam GNC Üretildi');
$impact_counter3_info = get_theme_mod('gw_impact_counter3_info', '≈ ₺165M değerinde');

$impact_ledger_badge = get_theme_mod('gw_impact_ledger_badge', 'Blockchain-Style Şeffaflık');
$impact_ledger_title = get_theme_mod('gw_impact_ledger_title', 'Şeffaflık Defteri');
$impact_ledger_subtitle = get_theme_mod('gw_impact_ledger_subtitle', 'Her işlem, her bağış, her etki — tamamen izlenebilir. Gerçek zamanlı şeffaflık defterimize hoş geldiniz.');

$impact_cta_title = get_theme_mod('gw_impact_cta_title', 'Bir Sonraki Dönüşüm Hikayesi Senin Olabilir');
$impact_cta_subtitle = get_theme_mod('gw_impact_cta_subtitle', 'Her alışveriş, bir çocuğun hayatında yeni bir sayfa açar. Bugün başla, yarını değiştir.');
$impact_cta_btn1_text = get_theme_mod('gw_impact_cta_btn1_text', 'Alışverişe Başla');
$impact_cta_btn2_text = get_theme_mod('gw_impact_cta_btn2_text', 'Gönüllü Ol');
?>

<main id="primary" class="site-main bg-white">

    <!-- ========================================
         SECTION 1: CINEMATIC HERO
         ======================================== -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-white">
        <!-- Abstract Clean Background -->
        <div class="absolute inset-0 overflow-hidden">
            <!-- Light gradient base (Soft Blue like Map) -->
            <div class="absolute inset-0 bg-gradient-to-b from-[#F0F9FF] via-[#E0F2FE] to-white"></div>

            <!-- Animated Gradient Mesh (Adjusted for Light BG) -->
            <div
                class="absolute top-[-20%] left-[-10%] w-[50%] h-[50%] bg-gw-sky/10 rounded-full blur-[100px] animate-pulse-slow">
            </div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[60%] h-[60%] bg-gw-teal/10 rounded-full blur-[80px] animate-pulse-slow"
                style="animation-delay: 2s;"></div>
            <div class="absolute top-[40%] left-[60%] w-[30%] h-[30%] bg-gw-gold/10 rounded-full blur-[60px] animate-pulse-slow"
                style="animation-delay: 4s;"></div>

            <!-- Subtle grid pattern overlay (Darker grid for light bg) -->
            <div class="absolute inset-0 opacity-[0.03]" style="background-image: linear-gradient(#000 1px, transparent 1px), 
                 linear-gradient(90deg, #000 1px, transparent 1px); 
                 background-size: 50px 50px;">
            </div>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-12 text-center pt-24 lg:pt-32 pb-24">
            <!-- Live indicator -->
            <div
                class="inline-flex items-center gap-2 px-4 py-2 glass rounded-full mb-8 border border-gw-sky/20 shadow-sm">
                <span class="live-dot"></span>
                <span class="text-slate-700 text-sm font-medium"><?php echo esc_html($impact_hero_badge); ?></span>
            </div>

            <!-- Main headline -->
            <h1
                class="font-display text-5xl sm:text-6xl lg:text-7xl xl:text-8xl font-bold text-slate-900 mb-6 leading-tight">
                <?php echo esc_html($impact_hero_title); ?>
            </h1>

            <p class="text-xl lg:text-2xl text-gw-slate-light max-w-3xl mx-auto mb-16 leading-relaxed">
                <?php echo esc_html($impact_hero_subtitle); ?>
            </p>

            <!-- Live Counters -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 max-w-5xl mx-auto">
                <!-- Counter 1 -->
                <div class="glass counter-glow rounded-3xl p-8 lg:p-10 border border-white/50 shadow-xl">
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <span class="live-dot"></span>
                        <span class="text-slate-500 text-sm uppercase tracking-wider">Canlı</span>
                    </div>
                    <div class="font-display text-5xl lg:text-6xl font-bold text-slate-900 mb-2 stat-number"
                        id="counter-sets">
                        <?php echo esc_html($impact_counter1_num); ?>
                    </div>
                    <p class="text-gw-slate-light text-lg"><?php echo esc_html($impact_counter1_label); ?></p>
                    <div class="mt-4 flex items-center justify-center gap-1 text-gw-teal text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        <span><?php echo esc_html($impact_counter1_week); ?></span>
                    </div>
                </div>

                <!-- Counter 2 -->
                <div class="glass counter-glow rounded-3xl p-8 lg:p-10 border border-white/50 shadow-xl">
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <span class="live-dot"></span>
                        <span class="text-slate-500 text-sm uppercase tracking-wider">Canlı</span>
                    </div>
                    <div class="font-display text-5xl lg:text-6xl font-bold text-slate-900 mb-2 stat-number"
                        id="counter-students">
                        <?php echo esc_html($impact_counter2_num); ?>
                    </div>
                    <p class="text-gw-slate-light text-lg"><?php echo esc_html($impact_counter2_label); ?></p>
                    <div class="mt-4 flex items-center justify-center gap-1 text-gw-teal text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        <span><?php echo esc_html($impact_counter2_week); ?></span>
                    </div>
                </div>

                <!-- Counter 3 -->
                <div class="glass counter-glow rounded-3xl p-8 lg:p-10 border border-white/50 shadow-xl">
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <span class="live-dot"></span>
                        <span class="text-slate-500 text-sm uppercase tracking-wider">Canlı</span>
                    </div>
                    <div class="font-display text-5xl lg:text-6xl font-bold mb-2 stat-number">
                        <span class="text-gw-gold" id="counter-gnc"><?php echo esc_html($impact_counter3_num); ?></span>
                    </div>
                    <p class="text-gw-slate-light text-lg"><?php echo esc_html($impact_counter3_label); ?></p>
                    <div class="mt-4 flex items-center justify-center gap-1 text-gw-gold-dark text-sm font-medium">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                        </svg>
                        <span><?php echo esc_html($impact_counter3_info); ?></span>
                    </div>
                </div>
            </div>

            <!-- Scroll indicator -->
            <div
                class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-gw-slate-light/50">
                <span class="text-sm">Keşfet</span>
                <svg class="w-6 h-6 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 2: TRANSPARENCY LEDGER
         ======================================== -->
    <section class="py-24 lg:py-32 bg-gradient-to-b from-slate-50 to-white relative overflow-hidden">
        <!-- Background pattern -->
        <div class="absolute inset-0 opacity-30 pointer-events-none"
            style="background-image: radial-gradient(circle at 1px 1px, #CBD5E1 1px, transparent 0); background-size: 40px 40px;">
        </div>

        <div class="max-w-7xl mx-auto px-6 lg:px-12 relative">
            <!-- Section Header -->
            <div class="text-center mb-16 lg:mb-20 animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-gw-sky/10 rounded-full mb-6">
                    <svg class="w-5 h-5 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span class="text-gw-sky font-medium text-sm">Blockchain-Style Şeffaflık</span>
                </div>
                <h2 class="font-display text-4xl lg:text-5xl xl:text-6xl font-bold text-slate-900 mb-6">
                    Şeffaflık Defteri
                </h2>
                <p class="text-xl text-gw-slate-light max-w-2xl mx-auto">
                    Her işlem, her bağış, her etki — tamamen izlenebilir.
                    Gerçek zamanlı şeffaflık defterimize hoş geldiniz.
                </p>
            </div>

            <!-- Ledger Table -->
            <div class="glass-card rounded-3xl overflow-hidden animate-fade-in-up delay-200">
                <!-- Table Header -->
                <div class="bg-slate-50/80 border-b border-slate-200/50 px-6 lg:px-8 py-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="live-dot"></div>
                            <span class="font-display font-semibold text-slate-900">Canlı İşlemler</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gw-slate-light">
                            <span>Son güncelleme:</span>
                            <span class="font-medium text-slate-700" id="last-update">Şimdi</span>
                        </div>
                    </div>
                </div>

                <!-- Table Content -->
                <div class="divide-y divide-slate-100/80">
                    <!-- Transaction Row 1 - New -->
                    <div
                        class="ledger-row new-transaction px-6 lg:px-8 py-5 flex flex-col lg:flex-row lg:items-center gap-4 lg:gap-0">
                        <div class="flex items-center gap-4 lg:w-48">
                            <div class="live-dot"></div>
                            <div>
                                <p class="text-sm font-medium text-slate-900">2 saniye önce</p>
                                <p class="text-xs text-gw-slate-light">İstanbul</p>
                            </div>
                        </div>
                        <div class="lg:flex-1 lg:px-6">
                            <p class="text-sm text-slate-700">
                                <span class="font-medium">Anonim Kullanıcı #8847</span>
                                <span class="text-gw-slate-light mx-2">→</span>
                                Vintage Hermès Birkin satın aldı
                            </p>
                        </div>
                        <div class="flex items-center gap-4 lg:gap-6">
                            <div
                                class="flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r from-gw-gold/10 to-gw-gold/5 rounded-full border border-gw-gold/20">
                                <svg class="w-4 h-4 text-gw-gold" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                                </svg>
                                <span class="font-display font-semibold text-gw-gold-dark">+254.3 GNC</span>
                            </div>
                            <span class="badge-science px-3 py-1.5 rounded-full text-xs font-medium">🔬 Bilim
                                Seti</span>
                        </div>
                    </div>

                    <!-- Transaction Row 2 -->
                    <div class="ledger-row px-6 lg:px-8 py-5 flex flex-col lg:flex-row lg:items-center gap-4 lg:gap-0">
                        <div class="flex items-center gap-4 lg:w-48">
                            <div class="w-2 h-2 rounded-full bg-slate-300"></div>
                            <div>
                                <p class="text-sm font-medium text-slate-900">3 dakika önce</p>
                                <p class="text-xs text-gw-slate-light">Ankara</p>
                            </div>
                        </div>
                        <div class="lg:flex-1 lg:px-6">
                            <p class="text-sm text-slate-700">
                                <span class="font-medium">Anonim Kullanıcı #7623</span>
                                <span class="text-gw-slate-light mx-2">→</span>
                                Rolex Datejust 36mm satın aldı
                            </p>
                        </div>
                        <div class="flex items-center gap-4 lg:gap-6">
                            <div
                                class="flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r from-gw-gold/10 to-gw-gold/5 rounded-full border border-gw-gold/20">
                                <svg class="w-4 h-4 text-gw-gold" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                                </svg>
                                <span class="font-display font-semibold text-gw-gold-dark">+81.4 GNC</span>
                            </div>
                            <span class="badge-education px-3 py-1.5 rounded-full text-xs font-medium">📚 Eğitim
                                Seti</span>
                        </div>
                    </div>

                    <!-- More rows... -->
                </div>

                <!-- Table Footer -->
                <div class="bg-slate-50/50 border-t border-slate-200/50 px-6 lg:px-8 py-4">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gw-slate-light">
                            Toplam <span class="font-semibold text-slate-700">47,892</span> işlem gösteriliyor
                        </p>
                        <button
                            class="inline-flex items-center gap-2 text-gw-sky font-medium text-sm hover:text-gw-sky-dark transition-colors">
                            <span>Tüm İşlemleri Gör</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 3: INTERACTIVE IMPACT MAP
         ======================================== -->
    <section class="py-24 lg:py-32 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <!-- Section Header -->
            <div class="text-center mb-16 lg:mb-20 animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-gw-teal/10 rounded-full mb-6">
                    <svg class="w-5 h-5 text-gw-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-gw-teal font-medium text-sm">Coğrafi Etki</span>
                </div>
                <h2 class="font-display text-4xl lg:text-5xl xl:text-6xl font-bold text-slate-900 mb-6">
                    Etki Haritası
                </h2>
                <p class="text-xl text-gw-slate-light max-w-2xl mx-auto">
                    Türkiye'nin dört bir yanındaki okullara ulaşıyoruz.
                    Her parlayan nokta, yeni bir umut hikayesi.
                </p>
            </div>

            <!-- Map + Stats Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12 animate-fade-in-up delay-200">

                <!-- Map Area -->
                <div class="lg:col-span-2">
                    <div class="map-container rounded-3xl overflow-hidden aspect-[16/10] relative">
                        <!-- Simplified Turkey Map (SVG) -->
                        <div class="absolute inset-0 flex items-center justify-center bg-[#F0F9FF]">
                            <svg viewBox="0 0 800 400" class="w-full h-full" preserveAspectRatio="xMidYMid slice">
                                <!-- Map background -->
                                <rect fill="#F0F9FF" width="800" height="400" />

                                <!-- Turkey outline (simplified path) -->
                                <path
                                    d="M150 180 C180 160, 220 155, 280 160 C340 165, 400 150, 450 145 C500 140, 550 135, 600 140 C650 145, 700 150, 730 170 C750 185, 760 200, 750 220 C740 250, 700 270, 650 280 C600 290, 550 285, 500 275 C450 265, 400 260, 350 265 C300 270, 250 280, 200 275 C150 270, 120 250, 110 220 C100 190, 120 175, 150 180 Z"
                                    fill="#E0F2FE" stroke="#0EA5E9" stroke-width="2" stroke-opacity="0.3" />

                                <!-- Connection lines -->
                                <g stroke="#0EA5E9" stroke-width="1" stroke-opacity="0.2" fill="none">
                                    <path d="M400 200 Q 350 180, 280 190" stroke-dasharray="4,4" />
                                    <path d="M400 200 Q 450 190, 520 195" stroke-dasharray="4,4" />
                                    <path d="M400 200 Q 380 230, 350 250" stroke-dasharray="4,4" />
                                    <path d="M400 200 Q 430 220, 480 240" stroke-dasharray="4,4" />
                                    <path d="M400 200 Q 500 180, 580 175" stroke-dasharray="4,4" />
                                </g>
                            </svg>
                        </div>

                        <!-- Pulsing dots for cities -->
                        <!-- Istanbul -->
                        <div class="pulse-dot" style="top: 32%; left: 35%;"></div>
                        <!-- Ankara -->
                        <div class="pulse-dot" style="top: 38%; left: 50%;"></div>
                        <!-- Izmir -->
                        <div class="pulse-dot" style="top: 52%; left: 32%;"></div>
                        <!-- Antalya -->
                        <div class="pulse-dot" style="top: 62%; left: 45%;"></div>
                        <!-- Bursa -->
                        <div class="pulse-dot" style="top: 38%; left: 38%;"></div>
                        <!-- Adana -->
                        <div class="pulse-dot" style="top: 55%; left: 55%;"></div>
                        <!-- Gaziantep -->
                        <div class="pulse-dot" style="top: 52%; left: 62%;"></div>
                        <!-- Trabzon -->
                        <div class="pulse-dot" style="top: 28%; left: 68%;"></div>
                        <!-- Diyarbakır -->
                        <div class="pulse-dot" style="top: 45%; left: 70%;"></div>
                        <!-- Van -->
                        <div class="pulse-dot" style="top: 42%; left: 82%;"></div>

                        <!-- Map legend -->
                        <div class="absolute bottom-6 left-6 glass rounded-xl px-4 py-3 flex items-center gap-4">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 bg-gw-sky rounded-full"></div>
                                <span class="text-sm text-slate-600">Aktif Okul</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 bg-gw-teal rounded-full animate-pulse"></div>
                                <span class="text-sm text-slate-600">Yeni Yardım</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- City Rankings -->
                <div class="lg:col-span-1">
                    <div class="glass-card rounded-3xl p-6 lg:p-8 h-full">
                        <h3 class="font-display text-xl font-semibold text-slate-900 mb-6">
                            En Çok Yardım Alan Şehirler
                        </h3>

                        <ol class="space-y-4" style="counter-reset: city;">
                            <li class="city-rank flex items-center">
                                <div class="flex-1">
                                    <p class="font-medium text-slate-900">İstanbul</p>
                                    <p class="text-sm text-gw-slate-light">2,847 set • 156 okul</p>
                                </div>
                                <div class="w-24 h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-gw-sky to-gw-teal rounded-full"
                                        style="width: 100%;"></div>
                                </div>
                            </li>

                            <li class="city-rank flex items-center">
                                <div class="flex-1">
                                    <p class="font-medium text-slate-900">Ankara</p>
                                    <p class="text-sm text-gw-slate-light">1,923 set • 98 okul</p>
                                </div>
                                <div class="w-24 h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-gw-sky to-gw-teal rounded-full"
                                        style="width: 68%;"></div>
                                </div>
                            </li>

                            <li class="city-rank flex items-center">
                                <div class="flex-1">
                                    <p class="font-medium text-slate-900">İzmir</p>
                                    <p class="text-sm text-gw-slate-light">1,456 set • 72 okul</p>
                                </div>
                                <div class="w-24 h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-gw-sky to-gw-teal rounded-full"
                                        style="width: 51%;"></div>
                                </div>
                            </li>
                        </ol>

                        <div class="mt-8 pt-6 border-t border-slate-100">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gw-slate-light">Toplam Ulaşılan</span>
                                <span class="font-display font-bold text-slate-900">47 İl</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gw-slate-light">Aktif Okul</span>
                                <span class="font-display font-bold text-slate-900">623 Okul</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 4: BEFORE & AFTER STORY CARDS
         ======================================== -->
    <section class="py-24 lg:py-32 bg-gradient-to-b from-white to-gw-frost relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <!-- Section Header -->
            <div class="text-center mb-16 lg:mb-20 animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-gw-gold/10 rounded-full mb-6">
                    <svg class="w-5 h-5 text-gw-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                    <span class="text-gw-gold-dark font-medium text-sm">Gerçek Hikayeler</span>
                </div>
                <h2 class="font-display text-4xl lg:text-5xl xl:text-6xl font-bold text-slate-900 mb-6">
                    Dönüşüm Hikayeleri
                </h2>
                <p class="text-xl text-gw-slate-light max-w-2xl mx-auto">
                    Kartların üzerine gelerek öncesi ve sonrasını görün.
                    Her kart, doğrulanmış bir etki hikayesi.
                </p>
            </div>

            <!-- Story Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 animate-fade-in-up delay-200">

                <!-- Story Card 1 -->
                <div class="story-card h-[480px] cursor-pointer group">
                    <div class="story-card-inner w-full h-full">
                        <!-- Front (Before) -->
                        <div class="story-front bg-white shadow-xl">
                            <div class="relative h-full">
                                <img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=600&h=800&fit=crop"
                                    alt="Before" class="w-full h-full object-cover">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent">
                                </div>
                                <div
                                    class="absolute top-4 left-4 px-3 py-1.5 bg-slate-900/80 backdrop-blur-sm rounded-full">
                                    <span class="text-white text-sm font-medium">Önce</span>
                                </div>
                                <div class="absolute bottom-0 left-0 right-0 p-6">
                                    <h3 class="font-display text-xl font-semibold text-white mb-2">Yıldız İlkokulu, Van
                                    </h3>
                                    <p class="text-white/80 text-sm mb-4">Materyal eksikliği nedeniyle fen dersleri
                                        teorik işleniyordu.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Back (After) -->
                        <div class="story-back bg-white shadow-xl">
                            <div class="relative h-full">
                                <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=600&h=800&fit=crop"
                                    alt="After" class="w-full h-full object-cover">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent">
                                </div>
                                <div
                                    class="absolute top-4 left-4 px-3 py-1.5 bg-gw-sage/90 backdrop-blur-sm rounded-full">
                                    <span class="text-white text-sm font-medium">Sonra</span>
                                </div>
                                <div class="absolute bottom-0 left-0 right-0 p-6">
                                    <h3 class="font-display text-xl font-semibold text-white mb-2">Yıldız İlkokulu, Van
                                    </h3>
                                    <p class="text-white/80 text-sm mb-4">45 öğrenci artık tam donanımlı bilim
                                        setleriyle deneyler yapıyor.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Story Card 2 -->
                <div class="story-card h-[480px] cursor-pointer group">
                    <div class="story-card-inner w-full h-full">
                        <div class="story-front bg-white shadow-xl">
                            <div class="relative h-full">
                                <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=600&h=800&fit=crop"
                                    alt="Before" class="w-full h-full object-cover">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent">
                                </div>
                                <div
                                    class="absolute top-4 left-4 px-3 py-1.5 bg-slate-900/80 backdrop-blur-sm rounded-full">
                                    <span class="text-white text-sm font-medium">Önce</span>
                                </div>
                                <div class="absolute bottom-0 left-0 right-0 p-6">
                                    <h3 class="font-display text-xl font-semibold text-white mb-2">Umut Ortaokulu,
                                        Diyarbakır</h3>
                                    <p class="text-white/80 text-sm mb-4">Kütüphanede sadece 50 kitap vardı.</p>
                                </div>
                            </div>
                        </div>
                        <div class="story-back bg-white shadow-xl">
                            <div class="relative h-full">
                                <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=600&h=800&fit=crop"
                                    alt="After" class="w-full h-full object-cover">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent">
                                </div>
                                <div
                                    class="absolute top-4 left-4 px-3 py-1.5 bg-gw-sage/90 backdrop-blur-sm rounded-full">
                                    <span class="text-white text-sm font-medium">Sonra</span>
                                </div>
                                <div class="absolute bottom-0 left-0 right-0 p-6">
                                    <h3 class="font-display text-xl font-semibold text-white mb-2">Umut Ortaokulu,
                                        Diyarbakır</h3>
                                    <p class="text-white/80 text-sm mb-4">500+ yeni kitap ve okuma kulübü kuruldu.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Story Card 3 -->
                <div class="story-card h-[480px] cursor-pointer group">
                    <div class="story-card-inner w-full h-full">
                        <div class="story-front bg-white shadow-xl">
                            <div class="relative h-full">
                                <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=600&h=800&fit=crop"
                                    alt="Before" class="w-full h-full object-cover">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent">
                                </div>
                                <div
                                    class="absolute top-4 left-4 px-3 py-1.5 bg-slate-900/80 backdrop-blur-sm rounded-full">
                                    <span class="text-white text-sm font-medium">Önce</span>
                                </div>
                                <div class="absolute bottom-0 left-0 right-0 p-6">
                                    <h3 class="font-display text-xl font-semibold text-white mb-2">Atatürk İlkokulu,
                                        Gaziantep</h3>
                                    <p class="text-white/80 text-sm mb-4">Matematik dersleri somut materyal olmadan
                                        işleniyordu.</p>
                                </div>
                            </div>
                        </div>
                        <div class="story-back bg-white shadow-xl">
                            <div class="relative h-full">
                                <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=600&h=800&fit=crop"
                                    alt="After" class="w-full h-full object-cover">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent">
                                </div>
                                <div
                                    class="absolute top-4 left-4 px-3 py-1.5 bg-gw-sage/90 backdrop-blur-sm rounded-full">
                                    <span class="text-white text-sm font-medium">Sonra</span>
                                </div>
                                <div class="absolute bottom-0 left-0 right-0 p-6">
                                    <h3 class="font-display text-xl font-semibold text-white mb-2">Atatürk İlkokulu,
                                        Gaziantep</h3>
                                    <p class="text-white/80 text-sm mb-4">68 öğrenci matematik setleri ile başarı
                                        oranını %40 artırdı.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 5: CTA - JOIN THE MOVEMENT
         ======================================== -->
    <section class="cta-gradient py-24 lg:py-32 relative overflow-hidden">
        <!-- Floating particles -->
        <div class="absolute inset-0 z-0">
            <div class="particle" style="left: 10%; animation-duration: 20s;"></div>
            <div class="particle" style="left: 20%; animation-duration: 15s; animation-delay: 2s;"></div>
            <div class="particle" style="left: 60%; animation-duration: 25s; animation-delay: 5s;"></div>
            <div class="particle" style="left: 80%; animation-duration: 18s; animation-delay: 1s;"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-6 lg:px-12 text-center text-white">
            <h2 class="font-display text-4xl lg:text-6xl font-bold mb-8 leading-tight animate-fade-in-up">
                Bir Sonraki<br>
                <span class="text-gw-teal-light">Dönüşüm Hikayesi</span><br>
                Senin Olabilir
            </h2>
            <p class="text-xl text-white/70 mb-12 max-w-2xl mx-auto animate-fade-in-up delay-200">
                Her alışveriş, bir çocuğun hayatında yeni bir sayfa açar.
                Bugün başla, yarını değiştir.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-6 animate-fade-in-up delay-300">
                <a href="#"
                    class="cta-button px-10 py-5 rounded-2xl text-white font-display font-semibold text-lg inline-flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span>Alışverişe Başla</span>
                </a>
                <a href="#"
                    class="px-10 py-5 rounded-2xl text-white font-display font-medium text-lg border border-white/20 hover:bg-white/10 transition-all inline-flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Gönüllü Ol</span>
                </a>
            </div>

            <!-- Trust indicators -->
            <div
                class="flex flex-wrap items-center justify-center gap-8 text-white/50 mt-16 animate-fade-in-up delay-400">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>%100 Şeffaf</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                        <path fill-rule="evenodd"
                            d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>Doğrulanmış Etki</span>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<script>
    // JS for simple client-side interactions to match the HTML prototype
    document.addEventListener('DOMContentLoaded', function () {

        // Counter animation
        const counters = document.querySelectorAll('.stat-number');
        counters.forEach(counter => {
            const target = parseInt(counter.innerText.replace(/,/g, ''));
            let current = 0;
            const updateCount = () => {
                const increment = target / 100;
                if (current < target) {
                    current += increment;
                    counter.innerText = Math.ceil(current).toLocaleString('tr-TR');
                    setTimeout(updateCount, 20);
                } else {
                    counter.innerText = target.toLocaleString('tr-TR');
                }
            };
            updateCount();
        });

        // Intersection Observer for fade-up animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    entry.target.classList.remove('opacity-0', 'translate-y-10'); // Remove Tailwind utility classes if they conflict
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.animate-fade-in-up').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
            observer.observe(el);
        });

    });
</script>

<?php
get_footer();
