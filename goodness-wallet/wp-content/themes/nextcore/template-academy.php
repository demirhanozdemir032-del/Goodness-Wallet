<?php
/**
 * Template Name: Volunteer Academy
 *
 * @package nextcore
 */

get_header();

// Fetch Academy Page Customizer settings
$academy_pg_hero_badge = get_theme_mod('gw_academy_pg_hero_badge', 'Gönüllü Akademisi');
$academy_pg_hero_title = get_theme_mod('gw_academy_pg_hero_title', 'Eğitimle Güçlendirin');
$academy_pg_hero_subtitle = get_theme_mod('gw_academy_pg_hero_subtitle', 'Gönüllü mentor topluluğumuza katılın ve hayatları dönüştürün. Uzmanlığınızı paylaşın, gelecek nesle ilham verin ve kalıcı bir etki yaratın.');
$academy_pg_btn1_text = get_theme_mod('gw_academy_pg_btn1_text', 'Mentor Olarak Başvur');
$academy_pg_btn2_text = get_theme_mod('gw_academy_pg_btn2_text', 'Müfredatı Görüntüle');

$academy_pg_stat1_num = get_theme_mod('gw_academy_pg_stat1_num', '50+');
$academy_pg_stat1_label = get_theme_mod('gw_academy_pg_stat1_label', 'Aktif Mentor');
$academy_pg_stat2_num = get_theme_mod('gw_academy_pg_stat2_num', '120+');
$academy_pg_stat2_label = get_theme_mod('gw_academy_pg_stat2_label', 'Atölye');
$academy_pg_stat3_num = get_theme_mod('gw_academy_pg_stat3_num', '2,500+');
$academy_pg_stat3_label = get_theme_mod('gw_academy_pg_stat3_label', 'Öğrenci');

$academy_pg_journey_badge = get_theme_mod('gw_academy_pg_journey_badge', 'Mentor Yolculuğu');
$academy_pg_journey_title = get_theme_mod('gw_academy_pg_journey_title', '3 Adımda Mentor Olun');
$academy_pg_step1_title = get_theme_mod('gw_academy_pg_step1_title', 'Başvur');
$academy_pg_step1_desc = get_theme_mod('gw_academy_pg_step1_desc', 'Uzmanlığınızı ve uygunluğunuzu paylaşın.');
$academy_pg_step2_title = get_theme_mod('gw_academy_pg_step2_title', 'Eğitim Alın');
$academy_pg_step2_desc = get_theme_mod('gw_academy_pg_step2_desc', '2 saatlik çevrimiçi oryantasyonu tamamlayın.');
$academy_pg_step3_title = get_theme_mod('gw_academy_pg_step3_title', 'Öğret & İlham Ver');
$academy_pg_step3_desc = get_theme_mod('gw_academy_pg_step3_desc', 'Çevrimiçi veya yüz yüze dersler verin.');

$academy_pg_cta_title = get_theme_mod('gw_academy_pg_cta_title', 'Mentor Olmaya Hazır Mısınız?');
$academy_pg_cta_subtitle = get_theme_mod('gw_academy_pg_cta_subtitle', 'Binlerce öğrenci bilginizi bekliyor. Bugün başvurun.');
$academy_pg_cta_btn_text = get_theme_mod('gw_academy_pg_cta_btn_text', 'Şimdi Başvur');
$academy_pg_cta_btn_url = get_theme_mod('gw_academy_pg_cta_btn_url', '#');
?>

<style>
    /* ==========================================
       SCOPED STYLES
       ========================================== */
    .academy-wrapper {
        font-family: 'DM Sans', sans-serif;
        color: #1e293b;
        background-color: #FFFFFF;
    }

    .academy-wrapper h1,
    .academy-wrapper h2,
    .academy-wrapper h3,
    .academy-wrapper h4,
    .academy-wrapper h5,
    .academy-wrapper h6 {
        font-family: 'Outfit', sans-serif;
    }

    /* Custom Badges - Force Override */
    .academy-wrapper .badge-sage {
        background-color: rgba(16, 185, 129, 0.1) !important;
        color: #059669 !important;
    }

    .academy-wrapper .badge-sky {
        background-color: rgba(14, 165, 233, 0.1) !important;
        color: #0284C7 !important;
    }

    .academy-wrapper .badge-teal {
        background-color: rgba(20, 184, 166, 0.1) !important;
        color: #0D9488 !important;
    }

    .academy-wrapper .badge-gold {
        background-color: rgba(245, 158, 11, 0.1) !important;
        color: #D97706 !important;
    }

    /* Timeline Custom Colors */
    .academy-wrapper .border-sky-20 {
        border-color: rgba(14, 165, 233, 0.2) !important;
    }

    .academy-wrapper .bg-sky-10 {
        background-color: rgba(14, 165, 233, 0.1) !important;
    }

    .academy-wrapper .border-teal-20 {
        border-color: rgba(20, 184, 166, 0.2) !important;
    }

    .academy-wrapper .bg-teal-10 {
        background-color: rgba(20, 184, 166, 0.1) !important;
    }

    .academy-wrapper .border-sage-20 {
        border-color: rgba(16, 185, 129, 0.2) !important;
    }

    .academy-wrapper .bg-sage-10 {
        background-color: rgba(16, 185, 129, 0.1) !important;
    }

    .academy-wrapper .border-gold-20 {
        border-color: rgba(245, 158, 11, 0.2) !important;
    }

    .academy-wrapper .bg-gold-10 {
        background-color: rgba(245, 158, 11, 0.1) !important;
    }

    /* ==========================================
       HERO SECTION
       ========================================== */
    .hero-gradient {
        background:
            linear-gradient(135deg, rgba(255, 255, 255, 0.97) 0%, rgba(240, 249, 255, 0.95) 100%);
    }

    .hero-image-overlay {
        background: linear-gradient(90deg, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0.8) 30%, rgba(255, 255, 255, 0) 60%);
    }

    .gradient-text {
        background: linear-gradient(135deg, #0EA5E9 0%, #14B8A6 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* ==========================================
           GLASS EFFECTS
           ========================================== */
    .glass-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow:
            0 4px 30px rgba(14, 165, 233, 0.08),
            0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .glass-card-hover {
        transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .glass-card-hover:hover {
        background: rgba(255, 255, 255, 0.95);
        transform: translateY(-6px);
        box-shadow:
            0 20px 50px rgba(14, 165, 233, 0.12),
            0 8px 20px rgba(0, 0, 0, 0.06);
    }

    /* ==========================================
           BUTTONS
           ========================================== */
    .btn-primary {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #0EA5E9 0%, #14B8A6 100%);
        transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
        transition: left 0.6s ease;
    }

    .btn-primary:hover::before {
        left: 100%;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(14, 165, 233, 0.3);
    }

    .btn-secondary {
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        background-color: rgba(14, 165, 233, 0.05);
        border-color: #0EA5E9;
        color: #0EA5E9;
    }

    /* ==========================================
           COURSE CARDS
           ========================================== */
    .course-card {
        transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .course-card:hover {
        transform: translateY(-8px);
    }

    .course-card:hover .course-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .course-card:hover .course-arrow {
        transform: translateX(4px);
        opacity: 1;
    }

    .course-icon {
        transition: transform 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .course-arrow {
        opacity: 0;
        transition: all 0.4s ease;
    }

    /* ==========================================
           TIMELINE
           ========================================== */
    .timeline-line {
        background: linear-gradient(180deg, #0EA5E9, #14B8A6);
    }

    .timeline-dot {
        position: relative;
    }

    .timeline-dot::before {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.2), rgba(20, 184, 166, 0.2));
        animation: pulse-ring 2s ease-out infinite;
    }

    @keyframes pulse-ring {
        0% {
            transform: scale(1);
            opacity: 1;
        }

        100% {
            transform: scale(1.5);
            opacity: 0;
        }
    }

    .timeline-step {
        transition: all 0.4s ease;
    }

    .timeline-step:hover {
        transform: translateX(10px);
    }

    .timeline-step:hover .timeline-number {
        background: linear-gradient(135deg, #0EA5E9, #14B8A6);
        color: white;
        transform: scale(1.1);
    }

    .timeline-number {
        transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    }

    /* ==========================================
           TESTIMONIAL
           ========================================== */
    .quote-mark {
        font-family: Georgia, serif;
        font-size: 120px;
        line-height: 1;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15), rgba(20, 184, 166, 0.15));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .mentor-image {
        position: relative;
    }

    .mentor-image::before {
        content: '';
        position: absolute;
        inset: -8px;
        background: linear-gradient(135deg, #0EA5E9, #14B8A6);
        border-radius: 50%;
        z-index: -1;
        opacity: 0.2;
    }

    /* ==========================================
           CTA SECTION
           ========================================== */
    .cta-gradient {
        background:
            radial-gradient(ellipse 80% 50% at 20% 100%, rgba(14, 165, 233, 0.08) 0%, transparent 50%),
            radial-gradient(ellipse 60% 40% at 80% 0%, rgba(20, 184, 166, 0.08) 0%, transparent 50%),
            linear-gradient(180deg, #E0F2FE 0%, #FFFFFF 100%);
    }

    /* ==========================================
           ANIMATIONS
           ========================================== */
    .fade-up {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.8s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .fade-up.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .delay-100 {
        transition-delay: 0.1s;
    }

    .delay-200 {
        transition-delay: 0.2s;
    }

    .delay-300 {
        transition-delay: 0.3s;
    }

    .delay-400 {
        transition-delay: 0.4s;
    }

    .delay-500 {
        transition-delay: 0.5s;
    }

    /* Floating animation */
    .float {
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-15px);
        }
    }

    /* Verified badge shimmer */
    .verified-badge {
        position: relative;
        overflow: hidden;
    }

    .verified-badge::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% {
            left: -100%;
        }

        50%,
        100% {
            left: 100%;
        }
    }

    /* Stats counter */
    .stat-value {
        font-variant-numeric: tabular-nums;
    }

    /* Decorative dots pattern */
    .dots-pattern {
        background-image: radial-gradient(rgba(14, 165, 233, 0.1) 1px, transparent 1px);
        background-size: 24px 24px;
    }

    /* Section divider */
    .section-divider {
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(14, 165, 233, 0.15), transparent);
    }
</style>
<main id="primary" class="site-main bg-white academy-wrapper">

    <!-- ========================================
         SECTION 1: HERO - Clean & Simple
         ======================================== -->
    <section class="relative overflow-hidden bg-gradient-to-br from-slate-50 via-white to-gw-frost">
        <!-- Subtle Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 right-10 w-96 h-96 bg-gw-sky/5 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-80 h-80 bg-gw-teal/5 rounded-full blur-3xl"></div>
            <div
                class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gradient-to-br from-gw-sky/3 to-gw-teal/3 rounded-full blur-3xl">
            </div>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-5xl mx-auto px-6 lg:px-12 py-24 lg:py-32 text-center">
            <!-- Badge -->
            <div
                class="inline-flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur-sm rounded-full shadow-sm border border-gw-sky/10 mb-8 fade-up">
                <div class="w-2 h-2 bg-gw-teal rounded-full animate-pulse"></div>
                <span class="text-sm font-medium text-gw-slate"><?php echo esc_html($academy_pg_hero_badge); ?></span>
            </div>

            <!-- Heading -->
            <h1
                class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-slate-900 leading-tight mb-6 fade-up delay-100">
                <?php echo esc_html($academy_pg_hero_title); ?>
            </h1>

            <!-- Subtext -->
            <p class="text-lg lg:text-xl text-gw-slate-light leading-relaxed mb-10 max-w-2xl mx-auto fade-up delay-200">
                <?php echo esc_html($academy_pg_hero_subtitle); ?>
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row justify-center gap-4 fade-up delay-300">
                <a href="#apply"
                    class="btn-primary inline-flex items-center justify-center gap-3 px-8 py-4 rounded-2xl text-white font-display font-semibold text-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    <span><?php echo esc_html($academy_pg_btn1_text); ?></span>
                </a>
                <a href="#curriculum"
                    class="inline-flex items-center justify-center gap-3 px-8 py-4 rounded-2xl border-2 border-slate-200 text-slate-700 font-display font-medium text-lg bg-white hover:border-gw-sky hover:text-gw-sky transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span><?php echo esc_html($academy_pg_btn2_text); ?></span>
                </a>
            </div>

            <!-- Trust badges -->
            <div
                class="flex flex-wrap justify-center items-center gap-6 mt-12 text-sm text-gw-slate-light fade-up delay-400">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-gw-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span><?php echo esc_html($academy_pg_stat1_num); ?>
                        <?php echo esc_html($academy_pg_stat1_label); ?></span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span><?php echo esc_html($academy_pg_stat2_num); ?>
                        <?php echo esc_html($academy_pg_stat2_label); ?></span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-gw-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                    </svg>
                    <span><?php echo esc_html($academy_pg_stat3_num); ?>
                        <?php echo esc_html($academy_pg_stat3_label); ?></span>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 2: ACADEMY NUMBERS (Stats Bar)
         ======================================== -->
    <section class="relative mt-12 z-20 px-6 lg:px-12">
        <div class="max-w-5xl mx-auto">
            <div class="glass-card rounded-3xl p-8 lg:p-10 fade-up">
                <div class="flex flex-col md:flex-row divide-y md:divide-y-0 md:divide-x divide-slate-200">
                    <!-- Stat 1 -->
                    <div class="flex-1 px-4 py-4 md:py-0 flex flex-col items-center justify-center text-center">
                        <div class="w-14 h-14 mb-4 badge-sky rounded-2xl flex items-center justify-center">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div class="font-display text-4xl lg:text-5xl font-bold text-slate-900 mb-1 stat-value">50+
                        </div>
                        <p class="text-gw-slate-light font-medium">Aktif Mentor</p>
                    </div>

                    <!-- Stat 2 -->
                    <div class="flex-1 px-4 py-4 md:py-0 flex flex-col items-center justify-center text-center">
                        <div class="w-14 h-14 mb-4 badge-teal rounded-2xl flex items-center justify-center">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <div class="font-display text-4xl lg:text-5xl font-bold text-slate-900 mb-1 stat-value">120+
                        </div>
                        <p class="text-gw-slate-light font-medium">Düzenlenen Atölyeler</p>
                    </div>

                    <!-- Stat 3 -->
                    <div class="flex-1 px-4 py-4 md:py-0 flex flex-col items-center justify-center text-center">
                        <div class="w-14 h-14 mb-4 badge-gold rounded-2xl flex items-center justify-center">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div class="font-display text-4xl lg:text-5xl font-bold text-slate-900 mb-1 stat-value">
                            2,500+
                        </div>
                        <p class="text-gw-slate-light font-medium">İlham Alan Öğrenciler</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 3: OUR CURRICULUM (Course Grid)
         ======================================== -->
    <section id="curriculum" class="py-24 lg:py-32 bg-white relative overflow-hidden">
        <!-- Background pattern -->
        <div class="absolute inset-0 dots-pattern opacity-50"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-12 relative">
            <!-- Section Header -->
            <div class="text-center mb-16 lg:mb-20 fade-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-gw-sky/10 rounded-full mb-6">
                    <svg class="w-5 h-5 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span class="text-gw-sky font-medium text-sm">Programlarımız</span>
                </div>
                <h2 class="font-display text-4xl lg:text-5xl xl:text-6xl font-bold text-slate-900 mb-6">
                    Sizin Tarafınızdan Finanse Edilen Atölyeler
                </h2>
                <p class="text-xl text-gw-slate-light max-w-2xl mx-auto">
                    Çeşitli müfredatımız, uzmanlıklarını gönüllü olarak sunan sektör profesyonelleri tarafından
                    öğretilen temel 21. yüzyıl becerilerini kapsar.
                </p>
            </div>

            <!-- Course Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 fade-up delay-200">

                <!-- Course Card 1: Robotics & Coding -->
                <div class="course-card rounded-3xl p-8 cursor-pointer group">
                    <!-- Tag -->
                    <div class="flex items-center justify-between mb-6">
                        <span class="px-3 py-1.5 badge-sky text-sm font-medium rounded-full">Teknoloji</span>
                        <div
                            class="verified-badge flex items-center gap-1.5 px-3 py-1.5 badge-sage text-xs font-medium rounded-full">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>Verified Impact</span>
                        </div>
                    </div>

                    <!-- Icon -->
                    <div
                        class="course-icon w-16 h-16 mb-6 bg-gradient-to-br from-gw-sky/10 to-gw-teal/10 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                        </svg>
                    </div>

                    <!-- Content -->
                    <h3 class="font-display text-2xl font-semibold text-slate-900 mb-3">
                        Robotik & Kodlama
                    </h3>
                    <p class="text-gw-slate-light mb-6 leading-relaxed">
                        Programlama temellerine giriş, Arduino temelleri ve basit robotlar yapımı. Öğrenciler bilişimsel
                        düşünmeyi öğrenir.
                    </p>

                    <!-- Stats -->
                    <div class="flex items-center gap-4 text-sm text-gw-slate-light mb-6">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            8 Hafta
                        </span>
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            420 Öğrenci
                        </span>
                    </div>

                    <!-- Link -->
                    <div class="flex items-center gap-2 text-gw-sky font-medium">
                        <span>Daha fazla bilgi</span>
                        <svg class="course-arrow w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </div>
                </div>

                <!-- Course Card 2: Sustainable Arts -->
                <div class="course-card rounded-3xl p-8 cursor-pointer group">
                    <div class="flex items-center justify-between mb-6">
                        <span
                            class="px-3 py-1.5 bg-gw-teal/10 text-gw-teal text-sm font-medium rounded-full">Yaratıcılık</span>
                        <div
                            class="verified-badge flex items-center gap-1.5 px-3 py-1.5 badge-sage text-xs font-medium rounded-full">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>Verified Impact</span>
                        </div>
                    </div>

                    <div
                        class="course-icon w-16 h-16 mb-6 bg-gradient-to-br from-gw-teal/10 to-gw-sage/10 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-gw-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                        </svg>
                    </div>

                    <h3 class="font-display text-2xl font-semibold text-slate-900 mb-3">
                        Sürdürülebilir Sanatlar
                    </h3>
                    <p class="text-gw-slate-light mb-6 leading-relaxed">
                        Çevre sürdürülebilirliği hakkında öğrenirken geri dönüştürülmüş malzemelerden sanat yaratmak.
                        Yaratıcılığı çevre bilinciyle birleştirir.
                    </p>

                    <div class="flex items-center gap-4 text-sm text-gw-slate-light mb-6">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            6 Hafta
                        </span>
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            380 Öğrenci
                        </span>
                    </div>

                    <div class="flex items-center gap-2 text-gw-teal font-medium">
                        <span>Daha fazla bilgi</span>
                        <svg class="course-arrow w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </div>
                </div>

                <!-- Course Card 3: Financial Literacy -->
                <div class="course-card rounded-3xl p-8 cursor-pointer group">
                    <div class="flex items-center justify-between mb-6">
                        <span class="px-3 py-1.5 bg-gw-gold/10 text-gw-gold-dark text-sm font-medium rounded-full">Yaşam
                            Becerileri</span>
                        <div
                            class="verified-badge flex items-center gap-1.5 px-3 py-1.5 badge-sage text-xs font-medium rounded-full">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>Verified Impact</span>
                        </div>
                    </div>

                    <div
                        class="course-icon w-16 h-16 mb-6 bg-gradient-to-br from-gw-gold/10 to-gw-gold-light/10 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-gw-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <h3 class="font-display text-2xl font-semibold text-slate-900 mb-3">
                        Finansal Okuryazarlık
                    </h3>
                    <p class="text-gw-slate-light mb-6 leading-relaxed">
                        Temel bütçeleme, tasarruf kavramları ve paranın değerini anlama. Öğrencileri sorumlu finansal
                        geleceklere hazırlama.
                    </p>

                    <div class="flex items-center gap-4 text-sm text-gw-slate-light mb-6">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            4 Hafta
                        </span>
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            290 Öğrenci
                        </span>
                    </div>

                    <div class="flex items-center gap-2 text-gw-gold-dark font-medium">
                        <span>Learn more</span>
                        <svg class="course-arrow w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </div>
                </div>

            </div>

            <!-- View all link -->
            <div class="text-center mt-12 fade-up delay-300">
                <a href="#"
                    class="inline-flex items-center gap-2 text-gw-sky font-medium hover:text-gw-sky-dark transition-colors group">
                    <span>Tüm 12 programı gör</span>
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
         SECTION 4: VOLUNTEER JOURNEY (Timeline)
         ======================================== -->
    <section class="py-24 lg:py-32 bg-gw-frost relative overflow-hidden">
        <!-- Decorative gradient -->
        <div class="absolute top-0 left-0 w-96 h-96 bg-gw-sky/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 bg-gw-teal/5 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-12 relative">
            <!-- Section Header -->
            <div class="text-center mb-16 lg:mb-20 fade-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm mb-6">
                    <svg class="w-5 h-5 text-gw-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span class="text-gw-teal font-medium text-sm">Yolculuğunuz</span>
                </div>
                <h2 class="font-display text-4xl lg:text-5xl xl:text-6xl font-bold text-slate-900 mb-6">
                    Nasıl Çalışır
                </h2>
                <p class="text-xl text-gw-slate-light max-w-2xl mx-auto">
                    Başvurudan etkiye — dört basit adımda GoodnessWallet mentoru olarak yolculuğunuz.
                </p>
            </div>

            <!-- Timeline - Clean Vertical Layout -->
            <div class="max-w-5xl mx-auto fade-up delay-200">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">

                    <!-- Step 1: Apply -->
                    <div class="relative text-center group">
                        <!-- Number Badge -->
                        <div
                            class="absolute -top-3 left-1/2 -translate-x-1/2 w-12 h-12 bg-gradient-to-br from-gw-sky to-gw-teal rounded-full flex items-center justify-center shadow-lg z-10">
                            <span class="font-display text-lg font-bold text-white">1</span>
                        </div>

                        <!-- Card -->
                        <div class="glass-card glass-card-hover rounded-2xl pt-10 pb-8 px-6 mt-4">
                            <!-- Icon -->
                            <div
                                class="w-16 h-16 mx-auto mb-5 bg-gw-sky/10 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>

                            <h3 class="font-display text-xl font-semibold text-slate-900 mb-3">Başvuru</h3>
                            <p class="text-gw-slate-light text-sm leading-relaxed">
                                Uzmanlığınızı ve uygunluğunuzu iletin. Bize becerilerinizden, ilgi alanlarınızdan ve
                                nasıl katkıda bulunmak istediğinizden bahsedin.
                            </p>
                        </div>

                        <!-- Connector Arrow (hidden on mobile) -->
                        <div
                            class="hidden md:block absolute top-1/2 -right-6 lg:-right-8 transform -translate-y-1/2 text-gw-sky/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>

                    <!-- Step 2: Onboard -->
                    <div class="relative text-center group">
                        <!-- Number Badge -->
                        <div
                            class="absolute -top-3 left-1/2 -translate-x-1/2 w-12 h-12 bg-gradient-to-br from-gw-teal to-gw-sage rounded-full flex items-center justify-center shadow-lg z-10">
                            <span class="font-display text-lg font-bold text-white">2</span>
                        </div>

                        <!-- Card -->
                        <div class="glass-card glass-card-hover rounded-2xl pt-10 pb-8 px-6 mt-4">
                            <!-- Icon -->
                            <div
                                class="w-16 h-16 mx-auto mb-5 bg-gw-teal/10 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-gw-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>

                            <h3 class="font-display text-xl font-semibold text-slate-900 mb-3">Katılım</h3>
                            <p class="text-gw-slate-light text-sm leading-relaxed">
                                GoodnessNetwork'e katılın. Mentor eğitimimizi tamamlayın, ekiple tanışın ve öğretim
                                kaynaklarıyla donanın.
                            </p>
                        </div>

                        <!-- Connector Arrow (hidden on mobile) -->
                        <div
                            class="hidden md:block absolute top-1/2 -right-6 lg:-right-8 transform -translate-y-1/2 text-gw-teal/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>

                    <!-- Step 3: Deploy -->
                    <div class="relative text-center group">
                        <!-- Number Badge -->
                        <div
                            class="absolute -top-3 left-1/2 -translate-x-1/2 w-12 h-12 bg-gradient-to-br from-gw-sage to-gw-gold rounded-full flex items-center justify-center shadow-lg z-10">
                            <span class="font-display text-lg font-bold text-white">3</span>
                        </div>

                        <!-- Card -->
                        <div class="glass-card glass-card-hover rounded-2xl pt-10 pb-8 px-6 mt-4">
                            <!-- Icon -->
                            <div
                                class="w-16 h-16 mx-auto mb-5 bg-gw-sage/10 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-gw-sage" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>

                            <h3 class="font-display text-xl font-semibold text-slate-900 mb-3">Harekete Geç</h3>
                            <p class="text-gw-slate-light text-sm leading-relaxed">
                                Partner okulları ziyaret edin veya çevrimiçi öğretin. Yüz yüze ziyaretleri veya sanal
                                atölyeleri seçin — ikisi de gerçek etki yaratır.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 5: MENTOR SPOTLIGHT (Testimonial)
         ======================================== -->
    <section class="py-24 lg:py-32 bg-white relative overflow-hidden">
        <div class="max-w-6xl mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center fade-up">

                <!-- Image Side -->
                <div class="relative">
                    <div class="mentor-image relative">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600&h=700&fit=crop&crop=face"
                            alt="Dr. Sarah J. - Volunteer Mentor" class="w-full h-auto rounded-3xl shadow-2xl">
                    </div>

                    <!-- Floating badge -->
                    <div
                        class="absolute -bottom-6 -right-6 lg:bottom-8 lg:-right-8 glass-card rounded-2xl p-5 shadow-xl max-w-[200px]">
                        <div class="flex items-center gap-3 mb-2">
                            <div
                                class="w-10 h-10 bg-gradient-to-br from-gw-gold to-gw-gold-light rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-display font-bold text-slate-900">En İyi Mentor</p>
                                <p class="text-xs text-gw-slate-light">2024 Ödülü</p>
                            </div>
                        </div>
                        <p class="text-sm text-gw-slate-light">24 atölye tamamlandı</p>
                    </div>

                    <!-- Decorative elements -->
                    <div class="absolute -top-6 -left-6 w-24 h-24 bg-gw-sky/10 rounded-full -z-10"></div>
                    <div class="absolute top-1/3 -left-10 w-16 h-16 bg-gw-teal/10 rounded-full -z-10"></div>
                </div>

                <!-- Content Side -->
                <div>
                    <!-- Quote mark -->
                    <div class="quote-mark -mb-8">"</div>

                    <!-- Quote text -->
                    <blockquote
                        class="font-display text-2xl lg:text-3xl xl:text-4xl font-medium text-slate-900 leading-relaxed mb-8">
                        Bu çocuklara öğretmek sadece karşılık vermek değildi;
                        <span class="gradient-text">kendi amacımı yeniden tanımladı.</span>
                        Her atölye bana bilime neden aşık olduğumu hatırlatıyor.
                    </blockquote>

                    <!-- Author -->
                    <div class="flex items-center gap-4">
                        <div>
                            <p class="font-display text-xl font-semibold text-slate-900">Dr. Sarah Johnson</p>
                            <p class="text-gw-slate-light">Yazılım Mühendisi, Google • 2022'den beri Gönüllü Mentor
                            </p>
                        </div>
                    </div>

                    <!-- Credentials -->
                    <div class="flex flex-wrap gap-3 mt-6">
                        <span class="px-4 py-2 bg-gw-frost rounded-full text-sm text-gw-slate">Robotik Uzmanı</span>
                        <span class="px-4 py-2 bg-gw-frost rounded-full text-sm text-gw-slate">Bilgisayar Bilimlerinde
                            Doktora</span>
                        <span class="px-4 py-2 bg-gw-frost rounded-full text-sm text-gw-slate">TEDx Konuşmacısı</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 6: CTA / APPLICATION
         ======================================== -->
    <section id="apply" class="cta-gradient py-24 lg:py-32 relative overflow-hidden">
        <!-- Decorative orbs -->
        <div class="absolute top-20 left-20 w-64 h-64 bg-gw-sky/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-20 w-48 h-48 bg-gw-teal/10 rounded-full blur-3xl"></div>

        <div class="max-w-4xl mx-auto px-6 lg:px-12 text-center relative z-10">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm mb-8 fade-up">
                <svg class="w-5 h-5 text-gw-gold" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                        clip-rule="evenodd" />
                </svg>
                <span class="text-gw-slate font-medium text-sm">Topluluğumuza Katılın</span>
            </div>

            <!-- Heading -->
            <h2 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-slate-900 mb-6 fade-up delay-100">
                Bilgeliğinizi Paylaşmaya<br>
                <span class="gradient-text">Hazır Mısınız?</span>
            </h2>

            <!-- Subtext -->
            <p class="text-xl text-gw-slate-light max-w-2xl mx-auto mb-12 fade-up delay-200">
                Uzmanlığınız hayatları değiştirebilir. Ülke genelindeki sınıflarda fark yaratan 50+ mentora katılın.
                Gelecek nesil sizi bekliyor.
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 fade-up delay-300">
                <a href="#"
                    class="btn-primary inline-flex items-center justify-center gap-3 px-10 py-5 rounded-2xl text-white font-display font-semibold text-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Başvuruyu Başlat</span>
                </a>
                <a href="#"
                    class="btn-secondary inline-flex items-center justify-center gap-3 px-10 py-5 rounded-2xl border-2 border-slate-200 text-slate-700 font-display font-medium text-lg bg-white relative z-10">
                    <svg class="w-6 h-6 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <span class="relative z-10">Bir Mentorla Konuş</span>
                </a>
            </div>

            <!-- Trust indicators -->
            <div class="flex flex-wrap items-center justify-center gap-8 mt-16 fade-up delay-400">
                <div class="flex items-center gap-2 text-gw-slate-light">
                    <svg class="w-5 h-5 text-gw-teal" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>Katılım Ücretsiz</span>
                </div>
                <div class="flex items-center gap-2 text-gw-slate-light">
                    <svg class="w-5 h-5 text-gw-teal" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>Esnek Program</span>
                </div>
                <div class="flex items-center gap-2 text-gw-slate-light">
                    <svg class="w-5 h-5 text-gw-teal" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>Eğitim Sağlanır</span>
                </div>
                <div class="flex items-center gap-2 text-gw-slate-light">
                    <svg class="w-5 h-5 text-gw-teal" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>Gerçek Etki</span>
                </div>
            </div>
        </div>
    </section>

    <!-- JavaScript -->
    <script>
        // Intersection Observer for fade-up animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-up').forEach(el => {
            observer.observe(el);
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Parallax effect for hero decorative elements
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const floatElements = document.querySelectorAll('.float');

            floatElements.forEach((el, index) => {
                const speed = 0.05 * (index + 1);
                el.style.transform = `translateY(${Math.sin(scrolled * speed) * 15}px)`;
            });
        });
    </script>

</main>
<?php get_footer(); ?>