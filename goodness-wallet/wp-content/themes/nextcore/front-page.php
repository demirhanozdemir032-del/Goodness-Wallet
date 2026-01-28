<?php
/**
 * The template for displaying the front page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nextcore
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- ========================================
     HERO SECTION (From Customizer)
     ======================================== -->
    <?php
    $hero_title = get_theme_mod('gw_hero_title', 'Her İşlemle İyiliği Güçlendirin');
    $hero_subtitle = get_theme_mod('gw_hero_subtitle', 'Alışverişi sosyal etkiye dönüştüren topluluğa katılın. Goodness Coin kazanın ve eğitimi destekleyin.');
    $hero_btn_text = get_theme_mod('gw_hero_btn_text', 'Harekete Katılın');
    $hero_btn_url = get_theme_mod('gw_hero_btn_url', '#');
    $hero_image = get_theme_mod('gw_hero_image', '');
    ?>
    <section class="relative pt-20 pb-32 overflow-hidden bg-gradient-to-b from-white to-gw-mist/30">
        <!-- Background Decorations -->
        <div
            class="absolute top-0 right-0 -translate-y-12 translate-x-1/4 w-96 h-96 bg-gw-sky/10 rounded-full blur-3xl">
        </div>
        <div
            class="absolute bottom-0 left-0 translate-y-1/3 -translate-x-1/4 w-[500px] h-[500px] bg-gw-teal/5 rounded-full blur-3xl">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">

                <!-- Content -->
                <div class="text-center lg:text-left space-y-8">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gw-sky/10 border border-gw-sky/20 text-gw-sky text-sm font-medium animate-fade-in-up">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-gw-sky opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-gw-sky"></span>
                        </span>
                        Bağış Yapmanın Yeni Yolu
                    </div>

                    <h1
                        class="text-5xl lg:text-7xl font-display font-bold text-gw-slate-dark leading-tight animate-fade-in-up delay-100">
                        <?php echo nl2br(esc_html($hero_title)); ?>
                    </h1>

                    <p
                        class="text-xl text-gw-slate-light leading-relaxed max-w-2xl mx-auto lg:mx-0 animate-fade-in-up delay-200">
                        <?php echo nl2br(esc_html($hero_subtitle)); ?>
                    </p>

                    <div
                        class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start animate-fade-in-up delay-300">
                        <a href="<?php echo esc_url($hero_btn_url); ?>"
                            class="btn btn-primary w-full sm:w-auto text-lg px-8 py-4 shadow-lg shadow-gw-sky/20 hover:shadow-gw-sky/30 hover:-translate-y-1 transition-all">
                            <?php echo esc_html($hero_btn_text); ?>
                        </a>
                        <a href="#" class="btn btn-outline w-full sm:w-auto text-lg px-8 py-4">
                            Nasıl Çalışır
                        </a>
                    </div>
                </div>

                <!-- Image / Visuals -->
                <div class="relative lg:h-[600px] flex items-center justify-center animate-fade-in-up delay-200">
                    <?php if ($hero_image): ?>
                        <img src="<?php echo esc_url($hero_image); ?>" alt="Hero Visual"
                            class="relative z-10 w-full max-w-lg mx-auto drop-shadow-2xl rounded-2xl">
                    <?php else: ?>
                        <!-- Fallback / Placeholder Visual using CSS/SVG -->
                        <div class="relative w-full max-w-lg aspect-square">
                            <div
                                class="absolute inset-0 bg-gradient-to-tr from-gw-sky via-gw-teal to-gw-mint rounded-[2rem] rotate-6 opacity-20 animate-pulse-slow">
                            </div>
                            <div
                                class="absolute inset-0 bg-white rounded-[2rem] shadow-2xl border border-gw-mist/50 flex items-center justify-center overflow-hidden">
                                <div class="text-center p-8">
                                    <div
                                        class="w-24 h-24 bg-gw-sky/10 flex items-center justify-center mx-auto mb-6 rounded-full">
                                        <svg class="w-12 h-12 text-gw-sky" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-2xl font-bold text-gw-slate-dark mb-2">350 GNC</h3>
                                    <p class="text-gw-slate-light">Bu ay kazanılan</p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 1: HOW IT WORKS - The Goodness Cycle
         ======================================== -->
    <?php
    $hiw_badge = get_theme_mod('gw_hiw_badge', 'Basit & Şeffaf');
    $hiw_title = get_theme_mod('gw_hiw_title', 'İyilik Döngüsü');
    $hiw_subtitle = get_theme_mod('gw_hiw_subtitle', 'Alışverişinizi anlamlı bir etkiye dönüştürmek için üç basit adım. Her satın alma pozitif bir değişim dalgası başlatır.');
    $hiw_step1_title = get_theme_mod('gw_hiw_step1_title', 'Benzersiz Ürünler Alın');
    $hiw_step1_desc = get_theme_mod('gw_hiw_step1_desc', 'Özenle seçilmiş vintage hazineleri, lüks parçaları ve benzersiz buluşları keşfedin. Her ürünün bir hikayesi ve amacı vardır.');
    $hiw_step2_title = get_theme_mod('gw_hiw_step2_title', 'GoodnessCoin Kazanın');
    $hiw_step2_desc = get_theme_mod('gw_hiw_step2_desc', 'Her satın alımda GNC jetonları ile ödüllendirin. Her işlemle iyilik bakiyenizin büyümesini izleyin.');
    $hiw_step3_title = get_theme_mod('gw_hiw_step3_title', 'Eğitimi Güçlendirin');
    $hiw_step3_desc = get_theme_mod('gw_hiw_step3_desc', 'Jetonlarınızı ihtiyacı olan öğrencilere eğitim setleri göndermek için harcayın. Cömertliğinizin doğrudan etkisini görün.');
    $hiw_link_text = get_theme_mod('gw_hiw_link_text', 'Nasıl çalıştığı hakkında daha fazla bilgi edinin');
    $hiw_link_url = get_theme_mod('gw_hiw_link_url', '#');
    ?>
    <section class="py-20 lg:py-28 bg-white relative overflow-hidden">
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
                    <?php echo esc_html($hiw_badge); ?>
                </span>
                <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-gw-slate-dark mb-4">
                    <span
                        class="section-title-line relative after:absolute after:bottom-[-8px] after:left-1/2 after:-translate-x-1/2 after:w-[60px] after:h-[4px] after:bg-gradient-to-r after:from-gw-sky after:to-gw-teal after:rounded-sm"><?php echo esc_html($hiw_title); ?></span>
                </h2>
                <p class="text-lg text-gw-slate-light max-w-2xl mx-auto mt-8">
                    <?php echo esc_html($hiw_subtitle); ?>
                </p>
            </div>

            <!-- Process Steps -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-6 relative">

                <!-- Step 1 -->
                <div class="relative group">
                    <div
                        class="process-card bg-white border border-gw-sky/10 rounded-3xl p-8 lg:p-10 text-center h-full hover:-translate-y-2 hover:shadow-xl transition-all duration-300">
                        <div
                            class="absolute -top-4 left-1/2 -translate-x-1/2 w-8 h-8 bg-gradient-to-br from-gw-sky to-gw-sky-dark rounded-full flex items-center justify-center text-white font-display font-bold text-sm shadow-soft">
                            1
                        </div>
                        <div
                            class="step-icon w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-gw-cloud to-gw-mist rounded-2xl flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                            <svg class="w-10 h-10 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-semibold text-gw-slate-dark mb-3">
                            <?php echo esc_html($hiw_step1_title); ?>
                        </h3>
                        <p class="text-gw-slate-light leading-relaxed">
                            <?php echo esc_html($hiw_step1_desc); ?>
                        </p>
                    </div>
                    <div
                        class="hidden md:block absolute top-1/2 left-full w-full h-[2px] bg-gradient-to-r from-gw-sky to-gw-teal opacity-30 -translate-y-1/2 z-0">
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative group">
                    <div
                        class="process-card bg-white border border-gw-sky/10 rounded-3xl p-8 lg:p-10 text-center h-full hover:-translate-y-2 hover:shadow-xl transition-all duration-300">
                        <div
                            class="absolute -top-4 left-1/2 -translate-x-1/2 w-8 h-8 bg-gradient-to-br from-gw-teal to-gw-sage rounded-full flex items-center justify-center text-white font-display font-bold text-sm shadow-soft">
                            2
                        </div>
                        <div
                            class="step-icon w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-gw-gold-light/20 to-gw-gold/20 rounded-2xl flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                            <svg class="w-10 h-10 text-gw-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-semibold text-gw-slate-dark mb-3">
                            <?php echo esc_html($hiw_step2_title); ?>
                        </h3>
                        <p class="text-gw-slate-light leading-relaxed">
                            <?php echo esc_html($hiw_step2_desc); ?>
                        </p>
                    </div>
                    <div
                        class="hidden md:block absolute top-1/2 left-full w-full h-[2px] bg-gradient-to-r from-gw-teal to-gw-sage opacity-30 -translate-y-1/2 z-0">
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative group">
                    <div
                        class="process-card bg-white border border-gw-sky/10 rounded-3xl p-8 lg:p-10 text-center h-full hover:-translate-y-2 hover:shadow-xl transition-all duration-300">
                        <div
                            class="absolute -top-4 left-1/2 -translate-x-1/2 w-8 h-8 bg-gradient-to-br from-gw-sage to-gw-teal rounded-full flex items-center justify-center text-white font-display font-bold text-sm shadow-soft">
                            3
                        </div>
                        <div
                            class="step-icon w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-gw-teal-light/20 to-gw-sage/20 rounded-2xl flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                            <svg class="w-10 h-10 text-gw-sage" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-semibold text-gw-slate-dark mb-3">
                            <?php echo esc_html($hiw_step3_title); ?>
                        </h3>
                        <p class="text-gw-slate-light leading-relaxed">
                            <?php echo esc_html($hiw_step3_desc); ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Bottom CTA -->
            <div class="text-center mt-14">
                <a href="<?php echo esc_url($hiw_link_url); ?>"
                    class="inline-flex items-center gap-2 text-gw-sky font-medium hover:text-gw-sky-dark transition-colors group">
                    <span><?php echo esc_html($hiw_link_text); ?></span>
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
         SECTION 2: FEATURED COLLECTIONS - Treasures for Good
         ======================================== -->
    <?php
    $featured_badge = get_theme_mod('gw_featured_badge', 'Öne Çıkan Koleksiyon');
    $featured_title = get_theme_mod('gw_featured_title', 'İyilik İçin Hazineler');
    $featured_subtitle = get_theme_mod('gw_featured_subtitle', 'Her satın alma bilgi tohumları eker. Özenle seçilmiş benzersiz ürün seçkimizi keşfedin.');
    $featured_btn_text = get_theme_mod('gw_featured_btn_text', 'Tüm Ürünleri Gör');
    $featured_count = get_theme_mod('gw_featured_count', 4);
    ?>
    <section class="py-20 lg:py-28 bg-gw-frost relative overflow-hidden">
        <div
            class="absolute inset-0 opacity-50 bg-[radial-gradient(rgba(14,165,233,0.15)_1px,transparent_1px)] bg-[size:20px_20px]">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-12 lg:mb-16">
                <div>
                    <span
                        class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full text-sm font-medium text-gw-sky mb-4 shadow-soft">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <?php echo esc_html($featured_badge); ?>
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-gw-slate-dark">
                        <?php echo esc_html($featured_title); ?>
                    </h2>
                    <p class="text-lg text-gw-slate-light mt-4 max-w-xl">
                        <?php echo esc_html($featured_subtitle); ?>
                    </p>
                </div>
                <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-white rounded-xl text-gw-slate font-medium shadow-soft hover:shadow-card transition-all group">
                    <span><?php echo esc_html($featured_btn_text); ?></span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                <?php
                $args = array(
                    'post_type' => 'product',
                    'posts_per_page' => $featured_count,
                    'orderby' => 'menu_order',
                    'order' => 'ASC',
                );
                $loop = new WP_Query($args);
                if ($loop->have_posts()) {
                    while ($loop->have_posts()):
                        $loop->the_post();
                        global $product;
                        ?>
                        <div
                            class="product-card bg-white border border-gw-sky/10 rounded-3xl overflow-hidden group hover:-translate-y-2 hover:shadow-xl transition-all duration-300">
                            <div
                                class="relative aspect-square bg-gradient-to-br from-gw-cloud to-gw-mist overflow-hidden group">
                                <!-- GNC Badge (Fake Calculation: Price / 3500) -->
                                <div class="absolute top-4 right-4 z-10">
                                    <div
                                        class="bg-gradient-to-br from-gw-gold-light to-gw-gold shadow-gold px-3 py-1.5 rounded-full flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor">
                                            <path
                                                d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                                        </svg>
                                        <span
                                            class="text-white font-display font-bold text-sm">+<?php echo number_format($product->get_price() / 3500, 1); ?>
                                            GNC</span>
                                    </div>
                                </div>

                                <div class="w-full h-full flex items-center justify-center p-4">
                                    <?php echo $product->get_image('woocommerce_thumbnail', array('class' => 'object-cover w-full h-full rounded-xl transform group-hover:scale-105 transition-transform duration-500')); ?>
                                </div>

                                <!-- Quick Add -->
                                <div
                                    class="absolute bottom-4 left-4 right-4 opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all duration-300">
                                    <a href="?add-to-cart=<?php echo $product->get_id(); ?>"
                                        class="block w-full py-3 bg-white/95 backdrop-blur-sm rounded-xl text-gw-slate-dark font-medium hover:bg-white transition-colors text-center shadow-lg">
                                        Hızlı Ekle
                                    </a>
                                </div>
                            </div>

                            <div class="p-5">
                                <span class="text-xs font-medium text-gw-teal uppercase tracking-wide">
                                    <?php echo wc_get_product_category_list($product->get_id(), ', ', '', ''); ?>
                                </span>
                                <h3 class="font-display text-lg font-semibold text-gw-slate-dark mt-1 mb-2 line-clamp-1">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <div class="flex items-center justify-between">
                                    <span
                                        class="font-display text-xl font-bold text-gw-slate-dark"><?php echo $product->get_price_html(); ?></span>
                                </div>
                            </div>
                        </div>
                        <?php
                    endwhile;
                } else {
                    echo '<p class="text-center col-span-4 text-gw-slate-light">Ürün bulunamadı. WooCommerce\'e ürün ekleyin!</p>';
                }
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 3: LIVE IMPACT BOARD
         ======================================== -->
    <?php
    $stat1_num = get_theme_mod('gw_stat_1_number', '12,847');
    $stat1_lbl = get_theme_mod('gw_stat_1_label', 'Eğitim Seti Teslim Edildi');
    $stat2_num = get_theme_mod('gw_stat_2_number', '8,432');
    $stat2_lbl = get_theme_mod('gw_stat_2_label', 'Öğrenci Desteklendi');
    $stat3_num = get_theme_mod('gw_stat_3_number', '47,250');
    $stat3_lbl = get_theme_mod('gw_stat_3_label', 'Toplam İyilik Üretildi');
    $impact_badge = get_theme_mod('gw_impact_badge', 'Canlı Güncellemeler');
    $impact_title = get_theme_mod('gw_impact_title', 'Canlı Etki Panosu');
    $impact_subtitle = get_theme_mod('gw_impact_subtitle', 'Gerçek zamanlı şeffaflık. Her sayı gerçek bir hikayeyi, gerçek bir öğrenciyi, gerçek bir değişimi temsil eder.');
    $impact_stat1_week = get_theme_mod('gw_impact_stat1_week', 'bu hafta +234');
    $impact_stat2_week = get_theme_mod('gw_impact_stat2_week', 'bu hafta +89');
    $impact_stat3_week = get_theme_mod('gw_impact_stat3_week', 'bu hafta +1,847');
    $impact_btn_text = get_theme_mod('gw_impact_btn_text', 'Tam Şeffaflık Raporunu Görüntüle');
    $impact_btn_url = get_theme_mod('gw_impact_btn_url', '#');
    ?>
    <section class="py-20 lg:py-28 relative overflow-hidden bg-gradient-to-b from-gw-mist/30 to-gw-cloud/50">
        <div class="absolute top-10 left-10 w-20 h-20 border-2 border-gw-sky/10 rounded-full"></div>
        <div class="absolute bottom-20 right-20 w-32 h-32 border-2 border-gw-teal/10 rounded-full"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-14 lg:mb-20">
                <span
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur-sm rounded-full text-sm font-medium text-gw-teal mb-4 shadow-soft">
                    <span class="flex h-2 w-2 relative">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-gw-teal opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-gw-teal"></span>
                    </span>
                    <?php echo esc_html($impact_badge); ?>
                </span>
                <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-gw-slate-dark mb-4">
                    <?php echo esc_html($impact_title); ?>
                </h2>
                <p class="text-lg text-gw-slate-light max-w-2xl mx-auto">
                    <?php echo esc_html($impact_subtitle); ?>
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">

                <!-- Stat 1 -->
                <div
                    class="bg-white/70 backdrop-blur-md border border-gw-sky/10 rounded-3xl p-8 lg:p-10 text-center hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
                    <div
                        class="w-16 h-16 mx-auto mb-6 bg-gradient-to-br from-gw-sky/20 to-gw-sky/5 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div class="font-display text-5xl lg:text-6xl font-bold text-gw-slate-dark mb-2">
                        <?php echo esc_html($stat1_num); ?>
                    </div>
                    <p class="text-lg font-medium text-gw-slate mb-1"><?php echo esc_html($stat1_lbl); ?></p>
                    <div class="inline-flex items-center gap-1 mt-4 px-3 py-1.5 bg-gw-sage/10 rounded-full">
                        <span
                            class="text-sm font-medium text-gw-sage"><?php echo esc_html($impact_stat1_week); ?></span>
                    </div>
                </div>

                <!-- Stat 2 -->
                <div
                    class="bg-white/70 backdrop-blur-md border border-gw-teal/10 rounded-3xl p-8 lg:p-10 text-center hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
                    <div
                        class="w-16 h-16 mx-auto mb-6 bg-gradient-to-br from-gw-teal/20 to-gw-teal/5 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-gw-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="font-display text-5xl lg:text-6xl font-bold text-gw-slate-dark mb-2">
                        <?php echo esc_html($stat2_num); ?>
                    </div>
                    <p class="text-lg font-medium text-gw-slate mb-1"><?php echo esc_html($stat2_lbl); ?></p>
                    <div class="inline-flex items-center gap-1 mt-4 px-3 py-1.5 bg-gw-sage/10 rounded-full">
                        <span
                            class="text-sm font-medium text-gw-sage"><?php echo esc_html($impact_stat2_week); ?></span>
                    </div>
                </div>

                <!-- Stat 3 -->
                <div
                    class="bg-white/70 backdrop-blur-md border border-gw-gold/10 rounded-3xl p-8 lg:p-10 text-center hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
                    <div
                        class="w-16 h-16 mx-auto mb-6 bg-gradient-to-br from-gw-gold/20 to-gw-gold/5 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-gw-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="font-display text-5xl lg:text-6xl font-bold text-gw-slate-dark mb-2">
                        <?php echo esc_html($stat3_num); ?>
                    </div>
                    <p class="text-lg font-medium text-gw-slate mb-1"><?php echo esc_html($stat3_lbl); ?></p>
                    <div class="inline-flex items-center gap-1 mt-4 px-3 py-1.5 bg-gw-sage/10 rounded-full">
                        <span
                            class="text-sm font-medium text-gw-sage"><?php echo esc_html($impact_stat3_week); ?></span>
                    </div>
                </div>

            </div>

            <!-- Transparency CTA -->
            <div class="text-center mt-14">
                <a href="<?php echo esc_url($impact_btn_url); ?>"
                    class="btn btn-primary inline-flex items-center gap-3 px-8 py-4 text-white font-semibold rounded-2xl shadow-lg hover:-translate-y-1 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span><?php echo esc_html($impact_btn_text); ?></span>
                </a>
            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 4: ACADEMY SPOTLIGHT
         ======================================== -->
    <?php
    $academy_badge = get_theme_mod('gw_academy_badge', 'Akademi Vitrini');
    $academy_title = get_theme_mod('gw_academy_title', 'Geleceğin Liderleriyle Tanışın');
    $academy_para1 = get_theme_mod('gw_academy_para1', 'Satın alımlarınız Ankara\'daki İyilik İlkokulu için Bilim Seti\'ni finanse etti. 32 öğrencinin artık kimya, fizik ve biyolojiyi keşfetmek için uygulamalı araçları var.');
    $academy_para2 = get_theme_mod('gw_academy_para2', 'Gönüllü Eğitim Akademimiz aracılığıyla, eğitimli mentorlar bu okulları her ay ziyaret ediyor ve bağışlanan malzemeleri hayat değiştiren öğrenme deneyimlerine dönüştürüyor.');
    $academy_quote = get_theme_mod('gw_academy_quote', 'Mikroskobu ilk gördüğümde bilim insanı olmak istediğimi anladım. Bize inandığınız için teşekkür ederim.');
    $academy_quote_name = get_theme_mod('gw_academy_quote_name', 'Elif, 11 Yaşında');
    $academy_quote_school = get_theme_mod('gw_academy_quote_school', 'İyilik İlkokulu, Ankara');
    $academy_btn1_text = get_theme_mod('gw_academy_btn1_text', 'Gönüllü Akademisini Ziyaret Et');
    $academy_btn1_url = get_theme_mod('gw_academy_btn1_url', '#');
    $academy_btn2_text = get_theme_mod('gw_academy_btn2_text', 'Daha Fazla Hikaye Oku');
    $academy_btn2_url = get_theme_mod('gw_academy_btn2_url', '#');
    ?>
    <section class="py-20 lg:py-28 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

                <!-- Image Side -->
                <div class="relative order-2 lg:order-1">
                    <div class="relative rounded-3xl overflow-hidden shadow-soft-lg">
                        <div
                            class="aspect-[4/3] bg-gradient-to-br from-gw-cloud via-gw-mist to-gw-cloud flex items-center justify-center">
                            <div class="text-center p-8">
                                <div
                                    class="w-32 h-32 mx-auto mb-6 bg-white/50 rounded-full flex items-center justify-center">
                                    <svg class="w-16 h-16 text-gw-sky/40" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <p class="text-gw-slate-light text-sm">İyilik İlkokulu'ndaki mutlu öğrenciler</p>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Impact Card -->
                    <div
                        class="absolute -bottom-6 -right-6 lg:bottom-8 lg:-right-8 bg-white rounded-2xl shadow-card p-5 max-w-[200px]">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="w-10 h-10 bg-gradient-to-br from-gw-sage to-gw-teal rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-display font-bold text-gw-slate-dark">Bilim Seti</p>
                                <p class="text-xs text-gw-slate-light">Teslim Edildi</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1 text-xs text-gw-sage">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>Sizin gibi alışveriş yapanlar tarafından finanse edildi</span>
                        </div>
                    </div>
                </div>

                <!-- Content Side -->
                <div class="order-1 lg:order-2">
                    <span
                        class="inline-flex items-center gap-2 px-4 py-2 bg-gw-cloud rounded-full text-sm font-medium text-gw-sky mb-6">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z" />
                        </svg>
                        <?php echo esc_html($academy_badge); ?>
                    </span>

                    <h2
                        class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-gw-slate-dark mb-6 leading-tight">
                        <?php echo esc_html($academy_title); ?>
                    </h2>

                    <div class="space-y-4 text-lg text-gw-slate-light mb-8">
                        <p><?php echo esc_html($academy_para1); ?></p>
                        <p><?php echo esc_html($academy_para2); ?></p>
                    </div>

                    <blockquote class="relative pl-6 border-l-4 border-gw-teal mb-10">
                        <p class="text-gw-slate italic">
                            "<?php echo esc_html($academy_quote); ?>"
                        </p>
                        <footer class="mt-3">
                            <p class="font-medium text-gw-slate-dark">— <?php echo esc_html($academy_quote_name); ?></p>
                            <p class="text-sm text-gw-slate-light"><?php echo esc_html($academy_quote_school); ?></p>
                        </footer>
                    </blockquote>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="<?php echo esc_url($academy_btn1_url); ?>"
                            class="btn btn-primary inline-flex items-center justify-center gap-2 px-8 py-4 text-white font-semibold rounded-2xl shadow-lg hover:-translate-y-1 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <span><?php echo esc_html($academy_btn1_text); ?></span>
                        </a>
                        <a href="<?php echo esc_url($academy_btn2_url); ?>"
                            class="inline-flex items-center justify-center gap-2 px-8 py-4 text-gw-slate font-semibold rounded-2xl border-2 border-gw-sky/20 hover:border-gw-sky/40 hover:bg-gw-cloud transition-all">
                            <svg class="w-5 h-5 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span><?php echo esc_html($academy_btn2_text); ?></span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
