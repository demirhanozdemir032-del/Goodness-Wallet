<?php
/**
 * Template Name: About Us
 *
 * The template for displaying the About Us page
 *
 * @package nextcore
 */

get_header();

// Fetch About Us Customizer settings
$about_hero_label = get_theme_mod('gw_about_hero_label', 'Hikayemiz');
$about_hero_subtitle = get_theme_mod('gw_about_hero_subtitle', 'Teknolojinin şefkatle buluştuğu yer. Bağış yapmayı yeniden tasarlıyoruz — şeffaf, anlık ve derinden insani.');
$about_manifesto = get_theme_mod('gw_about_manifesto', 'Sadece bir cüzdan yapmadık. İyilik ile etki arasında bir köprü kurduk.');
$about_founded = get_theme_mod('gw_about_founded', 'Kuruluş 2023');

$about_mission_title = get_theme_mod('gw_about_mission_title', 'Şeffaflığa inanıyoruz.');
$about_mission_para1 = get_theme_mod('gw_about_mission_para1', 'Geleneksel hayırseverlik bozuk. Bağışçılar veriyor ama paralarının nereye gittiğini nadiren biliyor. Raporlar belirsiz. Etki belirsiz. Güven aşınıyor.');
$about_mission_para2 = get_theme_mod('gw_about_mission_para2', 'GoodnessWallet\'ı bunu düzeltmek için kurduk. Her işlem, her GoodnessCoin, her eğitim malzemesi — takip edilebilir, doğrulanmış ve görünür.');
$about_stat1_num = get_theme_mod('gw_about_stat1_num', '%100');
$about_stat1_label = get_theme_mod('gw_about_stat1_label', 'Şeffaf');
$about_stat2_num = get_theme_mod('gw_about_stat2_num', '12,000+');
$about_stat2_label = get_theme_mod('gw_about_stat2_label', 'Öğrenciye Yardım Edildi');
$about_stat3_num = get_theme_mod('gw_about_stat3_num', '47');
$about_stat3_label = get_theme_mod('gw_about_stat3_label', 'İl');

$about_values_title = get_theme_mod('gw_about_values_title', 'Temel Değerlerimiz');
$about_value1_title = get_theme_mod('gw_about_value1_title', 'Radikal Şeffaflık');
$about_value1_desc = get_theme_mod('gw_about_value1_desc', 'Her kuruş takip edilir. Her işlem görünür. Bağışçıların iyiliklerinin tam olarak nereye ulaştığını görmeyi hak ettiğine inanıyoruz.');
$about_value2_title = get_theme_mod('gw_about_value2_title', 'Güçlendirme');
$about_value2_desc = get_theme_mod('gw_about_value2_desc', 'Sadece bağış değil, fırsat. Öğrencileri kendi geleceklerini inşa etmeleri için araçlar ve mentorlukla donatıyoruz.');
$about_value3_title = get_theme_mod('gw_about_value3_title', 'Önce Topluluk');
$about_value3_desc = get_theme_mod('gw_about_value3_desc', 'Binlerce günlük iyilik hareketiyle inşa edildi. Siz sadece bir bağışçı değilsiniz — siz GoodnessWallet\'sınız.');

$about_cta_title = get_theme_mod('gw_about_cta_title', 'Bu yolculukta bize katılın.');
$about_cta_subtitle = get_theme_mod('gw_about_cta_subtitle', 'Alışveriş yapın, gönüllü olun veya sadece hikayemizi paylaşın — daha büyük bir şeyin parçası olun. Hazır mısınız?');
$about_cta_btn_text = get_theme_mod('gw_about_cta_btn_text', 'Üye Olun');
$about_cta_btn_url = get_theme_mod('gw_about_cta_btn_url', '#');
?>

<main id="primary" class="site-main bg-white">

    <!-- ========================================
         SECTION 1: HERO
         ======================================== -->
    <section class="min-h-screen flex items-center relative overflow-hidden pt-20 lg:pt-28">
        <!-- Subtle gradient mesh background -->
        <div class="absolute inset-0 z-0">
            <div
                class="absolute top-0 right-0 w-[800px] h-[800px] bg-gw-mist/40 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3">
            </div>
            <div
                class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-gw-cloud/60 rounded-full blur-3xl translate-y-1/2 -translate-x-1/3">
            </div>
        </div>

        <div class="container mx-auto px-4 lg:px-12 py-32 lg:py-40 w-full relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 lg:gap-32 items-center">

                <!-- Left: Typography -->
                <div class="max-w-xl">
                    <!-- Minimal label -->
                    <div class="flex items-center gap-3 mb-10 animate-fade-in-up">
                        <div class="w-8 h-px bg-gw-teal"></div>
                        <span
                            class="text-gw-slate-light text-sm font-medium uppercase tracking-widest"><?php echo esc_html($about_hero_label); ?></span>
                    </div>

                    <!-- Clean headline -->
                    <h1
                        class="font-display text-5xl sm:text-6xl lg:text-7xl font-bold text-slate-900 leading-[1.1] tracking-tight mb-8 animate-fade-in-up delay-100">
                        <span class="gradient-text">GoodnessWallet</span><br>
                        Hikayesi
                    </h1>

                    <!-- Refined subtext -->
                    <p class="text-lg text-gw-slate-light leading-relaxed animate-fade-in-up delay-200">
                        <?php echo esc_html($about_hero_subtitle); ?>
                    </p>
                </div>

                <!-- Right: Manifesto Card -->
                <div class="animate-fade-in-up delay-300">
                    <div class="manifesto-card rounded-3xl p-10 lg:p-12 float-subtle">
                        <!-- Quote mark -->
                        <div class="text-gw-sky/20 text-8xl font-serif leading-none mb-4">"</div>

                        <!-- Quote text -->
                        <p class="font-display text-2xl lg:text-3xl font-medium text-slate-800 leading-relaxed mb-8">
                            <?php echo esc_html($about_manifesto); ?>
                        </p>

                        <!-- Attribution -->
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-gw-sky to-gw-teal rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-display font-semibold text-slate-900">Kurucu Ekip</p>
                                <p class="text-sm text-gw-slate-light"><?php echo esc_html($about_founded); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Scroll hint -->
        <div class="absolute bottom-12 left-1/2 -translate-x-1/2">
            <div class="w-6 h-10 border-2 border-slate-300 rounded-full flex justify-center pt-2">
                <div class="w-1 h-2 bg-slate-400 rounded-full animate-bounce"></div>
            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 2: OUR MISSION
         ======================================== -->
    <section class="py-32 lg:py-48 bg-white">
        <div class="container mx-auto px-4 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 lg:gap-32 items-start">

                <!-- Left: Statement -->
                <div class="lg:sticky lg:top-32 animate-fade-in-up">
                    <h2 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-slate-900 leading-[1.15]">
                        <?php echo esc_html($about_mission_title); ?>
                    </h2>
                </div>

                <!-- Right: Vision Text -->
                <div class="space-y-8 animate-fade-in-up delay-200">
                    <p class="text-xl text-gw-slate leading-relaxed">
                        <?php echo esc_html($about_mission_para1); ?>
                    </p>

                    <p class="text-xl text-gw-slate leading-relaxed">
                        <?php echo esc_html($about_mission_para2); ?>
                    </p>

                    <!-- Simple stats -->
                    <div class="flex flex-wrap gap-12 pt-8">
                        <div>
                            <p class="font-display text-4xl font-bold text-slate-900">
                                <?php echo esc_html($about_stat1_num); ?>
                            </p>
                            <p class="text-gw-slate-light mt-1"><?php echo esc_html($about_stat1_label); ?></p>
                        </div>
                        <div>
                            <p class="font-display text-4xl font-bold text-slate-900">
                                <?php echo esc_html($about_stat2_num); ?>
                            </p>
                            <p class="text-gw-slate-light mt-1"><?php echo esc_html($about_stat2_label); ?></p>
                        </div>
                        <div>
                            <p class="font-display text-4xl font-bold text-slate-900">
                                <?php echo esc_html($about_stat3_num); ?>
                            </p>
                            <p class="text-gw-slate-light mt-1"><?php echo esc_html($about_stat3_label); ?></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 3: CORE VALUES
         ======================================== -->
    <section class="py-32 lg:py-48 bg-slate-50/50">
        <div class="container mx-auto px-4 lg:px-12">
            <!-- Section Header -->
            <div class="text-center mb-20 lg:mb-28">
                <div class="flex items-center justify-center gap-3 mb-8 animate-fade-in-up">
                    <div class="w-8 h-px bg-gw-teal"></div>
                    <span class="text-gw-slate-light text-sm font-medium uppercase tracking-widest">Savunduğumuz
                        Şeyler</span>
                    <div class="w-8 h-px bg-gw-teal"></div>
                </div>
                <h2 class="font-display text-4xl lg:text-5xl font-bold text-slate-900 animate-fade-in-up delay-100">
                    <?php echo esc_html($about_values_title); ?>
                </h2>
            </div>

            <!-- Value Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 lg:gap-14">

                <!-- Card 1 -->
                <div class="floating-card rounded-3xl p-10 lg:p-12 animate-fade-in-up delay-100">
                    <div class="w-14 h-14 mb-8 flex items-center justify-center">
                        <svg class="w-10 h-10 text-gw-ocean" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="1.25">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </div>
                    <h3 class="font-display text-2xl font-semibold text-slate-900 mb-4">
                        <?php echo esc_html($about_value1_title); ?>
                    </h3>
                    <p class="text-gw-slate-light leading-relaxed">
                        <?php echo esc_html($about_value1_desc); ?>
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="floating-card rounded-3xl p-10 lg:p-12 animate-fade-in-up delay-200">
                    <div class="w-14 h-14 mb-8 flex items-center justify-center">
                        <svg class="w-10 h-10 text-gw-ocean" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="1.25">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="font-display text-2xl font-semibold text-slate-900 mb-4">
                        <?php echo esc_html($about_value2_title); ?>
                    </h3>
                    <p class="text-gw-slate-light leading-relaxed">
                        <?php echo esc_html($about_value2_desc); ?>
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="floating-card rounded-3xl p-10 lg:p-12 animate-fade-in-up delay-300">
                    <div class="w-14 h-14 mb-8 flex items-center justify-center">
                        <svg class="w-10 h-10 text-gw-ocean" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="1.25">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="font-display text-2xl font-semibold text-slate-900 mb-4">
                        <?php echo esc_html($about_value3_title); ?>
                    </h3>
                    <p class="text-gw-slate-light leading-relaxed">
                        <?php echo esc_html($about_value3_desc); ?>
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 4: TEAM (Clean Portrait Grid)
         ======================================== -->
    <section class="py-32 lg:py-48 bg-white">
        <div class="max-w-6xl mx-auto px-6 lg:px-12">
            <!-- Section Header -->
            <div class="text-center mb-20 lg:mb-28">
                <div class="flex items-center justify-center gap-3 mb-8 animate-fade-in-up">
                    <div class="w-8 h-px bg-gw-teal"></div>
                    <span class="text-gw-slate-light text-sm font-medium uppercase tracking-widest">Ekibimiz</span>
                    <div class="w-8 h-px bg-gw-teal"></div>
                </div>
                <h2 class="font-display text-4xl lg:text-5xl font-bold text-slate-900 animate-fade-in-up delay-100">
                    Ekibimizle Tanışın
                </h2>
            </div>

            <!-- Team Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">

                <!-- Team Member 1 -->
                <div class="team-photo text-center animate-fade-in-up delay-100">
                    <div class="aspect-[3/4] rounded-2xl overflow-hidden bg-slate-100 mb-6">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&h=533&fit=crop&crop=face"
                            alt="Emre Yilmaz" class="w-full h-full object-cover">
                    </div>
                    <h4 class="font-display text-lg font-semibold text-slate-900">Emre Yilmaz</h4>
                    <p class="text-gw-slate-light text-sm mt-1">Kurucu & CEO</p>
                </div>

                <!-- Team Member 2 -->
                <div class="team-photo text-center animate-fade-in-up delay-200">
                    <div class="aspect-[3/4] rounded-2xl overflow-hidden bg-slate-100 mb-6">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&h=533&fit=crop&crop=face"
                            alt="Ayse Demir" class="w-full h-full object-cover">
                    </div>
                    <h4 class="font-display text-lg font-semibold text-slate-900">Ayse Demir</h4>
                    <p class="text-gw-slate-light text-sm mt-1">Kurucu Ortak & CTO</p>
                </div>

                <!-- Team Member 3 -->
                <div class="team-photo text-center animate-fade-in-up delay-300">
                    <div class="aspect-[3/4] rounded-2xl overflow-hidden bg-slate-100 mb-6">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=533&fit=crop&crop=face"
                            alt="Mehmet Kaya" class="w-full h-full object-cover">
                    </div>
                    <h4 class="font-display text-lg font-semibold text-slate-900">Mehmet Kaya</h4>
                    <p class="text-gw-slate-light text-sm mt-1">Etki Yöneticisi</p>
                </div>

                <!-- Team Member 4 -->
                <div class="team-photo text-center animate-fade-in-up delay-400">
                    <div class="aspect-[3/4] rounded-2xl overflow-hidden bg-slate-100 mb-6">
                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&h=533&fit=crop&crop=face"
                            alt="Zeynep Ozturk" class="w-full h-full object-cover">
                    </div>
                    <h4 class="font-display text-lg font-semibold text-slate-900">Zeynep Ozturk</h4>
                    <p class="text-gw-slate-light text-sm mt-1">Topluluk Yöneticisi</p>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 5: JOURNEY TIMELINE (Vertical & Simple)
         ======================================== -->
    <section class="py-32 lg:py-48 bg-slate-50/50">
        <div class="max-w-3xl mx-auto px-6 lg:px-12">
            <!-- Section Header -->
            <div class="text-center mb-20 lg:mb-28">
                <div class="flex items-center justify-center gap-3 mb-8 animate-fade-in-up">
                    <div class="w-8 h-px bg-gw-teal"></div>
                    <span class="text-gw-slate-light text-sm font-medium uppercase tracking-widest">Dönüm
                        Noktaları</span>
                    <div class="w-8 h-px bg-gw-teal"></div>
                </div>
                <h2 class="font-display text-4xl lg:text-5xl font-bold text-slate-900 animate-fade-in-up delay-100">
                    Yolculuğumuz
                </h2>
            </div>

            <!-- Timeline -->
            <div class="relative">
                <!-- Vertical Line -->
                <div class="absolute left-4 lg:left-1/2 top-0 bottom-0 w-px timeline-line lg:-translate-x-1/2"></div>

                <!-- Timeline Items -->
                <div class="space-y-28 lg:space-y-36">

                    <!-- 2023 -->
                    <div class="relative flex items-start gap-10 lg:gap-16 animate-fade-in-up">
                        <!-- Dot -->
                        <div
                            class="absolute left-4 lg:left-1/2 top-2 w-3 h-3 bg-gw-teal rounded-full -translate-x-1/2 timeline-dot">
                        </div>

                        <!-- Content -->
                        <div class="pl-12 lg:pl-0 lg:w-1/2 lg:pr-16 lg:text-right">
                            <span
                                class="text-gw-teal font-display font-semibold text-sm uppercase tracking-wider">2023</span>
                            <h3 class="font-display text-2xl font-bold text-slate-900 mt-2 mb-3">Kıvılcım</h3>
                            <p class="text-gw-slate-light leading-relaxed">
                                Basit bir soru: "Bağışım gerçekten nereye gidiyor?" GoodnessWallet fikri,
                                bağışta radikal şeffaflık arzusundan doğdu.
                            </p>
                        </div>
                    </div>

                    <!-- 2024 Q1 -->
                    <div class="relative flex items-start gap-10 lg:gap-16 animate-fade-in-up">
                        <div
                            class="absolute left-4 lg:left-1/2 top-2 w-3 h-3 bg-gw-teal rounded-full -translate-x-1/2 timeline-dot">
                        </div>

                        <div class="pl-12 lg:pl-0 lg:w-1/2 lg:ml-auto lg:pl-16">
                            <span class="text-gw-sky font-display font-semibold text-sm uppercase tracking-wider">2024
                                Ç1</span>
                            <h3 class="font-display text-2xl font-bold text-slate-900 mt-2 mb-3">İlk GNC Üretildi</h3>
                            <p class="text-gw-slate-light leading-relaxed">
                                İlk GoodnessCoin'imiz oluşturuldu. Şeffaflık defteri yayına girdi. Her işlem
                                kalıcı olarak hesap verebilir hale geldi.
                            </p>
                        </div>
                    </div>

                    <!-- 2024 Q3 -->
                    <div class="relative flex items-start gap-10 lg:gap-16 animate-fade-in-up">
                        <div
                            class="absolute left-4 lg:left-1/2 top-2 w-3 h-3 bg-gw-teal rounded-full -translate-x-1/2 timeline-dot">
                        </div>

                        <div class="pl-12 lg:pl-0 lg:w-1/2 lg:pr-16 lg:text-right">
                            <span class="text-gw-sage font-display font-semibold text-sm uppercase tracking-wider">2024
                                Ç3</span>
                            <h3 class="font-display text-2xl font-bold text-slate-900 mt-2 mb-3">1,000 Öğrenci</h3>
                            <p class="text-gw-slate-light leading-relaxed">
                                İlk büyük dönüm noktamız. 15 ilde 1,000 öğrenci,
                                tamamen GNC ile finanse edilen eğitim malzemeleri aldı.
                            </p>
                        </div>
                    </div>

                    <!-- 2025 (Active) -->
                    <div class="relative flex items-start gap-10 lg:gap-16 animate-fade-in-up">
                        <div
                            class="absolute left-4 lg:left-1/2 top-2 w-4 h-4 -ml-0.5 lg:-ml-0 bg-gw-gold rounded-full -translate-x-1/2 timeline-dot active">
                        </div>

                        <div class="pl-12 lg:pl-0 lg:w-1/2 lg:ml-auto lg:pl-16">
                            <span class="text-gw-gold font-display font-semibold text-sm uppercase tracking-wider">2025
                                — Şimdi</span>
                            <h3 class="font-display text-2xl font-bold text-slate-900 mt-2 mb-3">Küresel Genişleme</h3>
                            <p class="text-gw-slate-light leading-relaxed">
                                8,000+ öğrenci. 600+ okul. 47 il. Gönüllü Akademisi açılışı. Hareket sınırları aşıyor.
                            </p>
                        </div>
                    </div>

                    <!-- Future -->
                    <div class="relative flex items-start gap-10 lg:gap-16 animate-fade-in-up">
                        <div
                            class="absolute left-4 lg:left-1/2 top-2 w-3 h-3 bg-slate-200 rounded-full -translate-x-1/2 border-2 border-dashed border-slate-300 timeline-dot">
                        </div>

                        <div class="pl-12 lg:pl-0 lg:w-1/2 lg:pr-16 lg:text-right">
                            <span
                                class="text-slate-400 font-display font-semibold text-sm uppercase tracking-wider">2026+</span>
                            <h3 class="font-display text-2xl font-bold text-slate-900 mt-2 mb-3">Vizyon</h3>
                            <p class="text-gw-slate-light leading-relaxed">
                                Dünya çapında 1 milyon öğrenci. Hayırseverlikte şeffaf, doğrulanabilir etki için
                                yeni bir küresel standart.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 6: FOOTER CTA
         ======================================== -->
    <section class="py-32 lg:py-40 bg-gw-cloud relative overflow-hidden">
        <!-- Subtle decorative elements -->
        <div
            class="absolute top-0 right-0 w-[500px] h-[500px] bg-white/60 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3">
        </div>
        <div
            class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-gw-mist/40 rounded-full blur-3xl translate-y-1/2 -translate-x-1/3">
        </div>

        <div class="max-w-3xl mx-auto px-6 lg:px-12 text-center relative z-10">
            <!-- Headline -->
            <h2
                class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-slate-900 leading-tight mb-8 animate-fade-in-up">
                <?php echo esc_html($about_cta_title); ?>
            </h2>

            <!-- Subtext -->
            <p class="text-xl text-gw-slate-light max-w-xl mx-auto mb-12 animate-fade-in-up delay-100">
                <?php echo esc_html($about_cta_subtitle); ?>
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-in-up delay-200">
                <a href="<?php echo esc_url($about_cta_btn_url); ?>"
                    class="btn btn-primary inline-flex items-center justify-center gap-3 px-10 py-5 rounded-2xl text-white font-display font-semibold text-lg shadow-lg hover:-translate-y-1 transition-transform">
                    <span><?php echo esc_html($about_cta_btn_text); ?></span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
                <a href="#"
                    class="inline-flex items-center justify-center gap-2 px-10 py-5 rounded-2xl text-gw-slate font-display font-medium text-lg hover:text-gw-sky transition-colors">
                    <span>Etki Raporunu Görüntüle</span>
                </a>
            </div>

            <!-- Trust indicators -->
            <div
                class="flex flex-wrap items-center justify-center gap-8 mt-16 text-gw-slate-light animate-fade-in-up delay-300">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-gw-teal" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>%100 Şeffaf</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-gw-teal" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>Doğrulanmış Etki</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-gw-teal" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>12,000+ Topluluk</span>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<script>
    // Simple Intersectin Observer replacement with CSS Animation classes
    // We rely on Tailwind 'animate-fade-in-up' classes added to the HTML directly now.
</script>

<?php
get_footer();
