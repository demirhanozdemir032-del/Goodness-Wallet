<?php
/**
 * Template Name: Contact
 *
 * The template for displaying the Contact page
 *
 * @package nextcore
 */

get_header();

// Fetch Contact Customizer settings
$contact_hero_title = get_theme_mod('gw_contact_hero_title', "Yardım etmek için buradayız.");
$contact_hero_subtitle = get_theme_mod('gw_contact_hero_subtitle', "Etkiniz hakkında sorularınız mı var? Mentor olmak mı istiyorsunuz? Ortaklıkları mı merak ediyorsunuz? Sizi duymak isteriz.");

$contact_card1_title = get_theme_mod('gw_contact_card1_title', 'Genel Sorular');
$contact_card1_email = get_theme_mod('gw_contact_card1_email', 'hello@goodnesswallet.com');

$contact_card2_title = get_theme_mod('gw_contact_card2_title', 'Canlı Destek');

$contact_card3_title = get_theme_mod('gw_contact_card3_title', 'Merkezimizi Ziyaret Edin');
$contact_card3_address = get_theme_mod('gw_contact_card3_address', "Levent Mahallesi\nBüyükdere Cad. No:185\n34394 İstanbul, Türkiye");

$contact_form_title = get_theme_mod('gw_contact_form_title', 'Bize mesaj gönderin');
$contact_form_subtitle = get_theme_mod('gw_contact_form_subtitle', 'Genellikle 24 saat içinde yanıt veriyoruz.');
?>

<main id="primary" class="site-main bg-white">

    <!-- ========================================
         SECTION 1: MINIMALIST HERO
         ======================================== -->
    <section class="min-h-[60vh] flex items-center relative overflow-hidden pt-20 lg:pt-28">
        <!-- Subtle gradient orb -->
        <div
            class="absolute top-0 right-0 w-[600px] h-[600px] bg-gw-teal/5 rounded-full blur-3xl -translate-y-1/3 translate-x-1/4">
        </div>
        <div
            class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-gw-sky/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/4">
        </div>

        <div class="container mx-auto px-4 lg:px-12 py-32 lg:py-40 text-center relative z-10">
            <!-- Minimal label -->
            <div class="flex items-center justify-center gap-3 mb-10 animate-fade-in-up">
                <div class="w-8 h-px bg-gw-teal"></div>
                <span class="text-gw-slate-light text-sm font-medium uppercase tracking-widest">İletişime Geçin</span>
                <div class="w-8 h-px bg-gw-teal"></div>
            </div>

            <!-- Headline -->
            <h1
                class="font-display text-5xl sm:text-6xl lg:text-7xl font-bold text-slate-900 leading-tight mb-8 animate-fade-in-up delay-100">
                <?php echo esc_html($contact_hero_title); ?>
            </h1>

            <!-- Subtext -->
            <p class="text-xl text-gw-slate-light max-w-xl mx-auto leading-relaxed animate-fade-in-up delay-200">
                <?php echo esc_html($contact_hero_subtitle); ?>
            </p>
        </div>
    </section>

    <!-- ========================================
         SECTION 2: CONTACT OPTIONS
         ======================================== -->
    <section class="py-16 lg:py-24 bg-white">
        <div class="max-w-6xl mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">

                <!-- Card 1: General Inquiries -->
                <div class="floating-card rounded-3xl p-10 text-center animate-fade-in-up delay-100 group">
                    <div
                        class="card-icon w-16 h-16 mx-auto mb-6 bg-gw-sky/10 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>

                    <h3 class="font-display text-xl font-semibold text-slate-900 mb-3">
                        <?php echo esc_html($contact_card1_title); ?>
                    </h3>
                    <p class="text-gw-slate-light text-sm mb-6 leading-relaxed">
                        Ortaklıklar, basın veya genel sorular için.
                    </p>
                    <a href="mailto:<?php echo esc_attr($contact_card1_email); ?>"
                        class="text-gw-sky font-medium hover:text-gw-sky-dark transition-colors">
                        <?php echo esc_html($contact_card1_email); ?>
                    </a>
                </div>

                <!-- Card 2: Support -->
                <div class="floating-card rounded-3xl p-10 text-center animate-fade-in-up delay-200 group">
                    <div
                        class="card-icon w-16 h-16 mx-auto mb-6 bg-gw-teal/10 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-gw-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>

                    <h3 class="font-display text-xl font-semibold text-slate-900 mb-3">
                        <?php echo esc_html($contact_card2_title); ?>
                    </h3>
                    <p class="text-gw-slate-light text-sm mb-6 leading-relaxed">
                        Hesabınız veya işlemlerinizle ilgili yardıma mı ihtiyacınız var?
                    </p>
                    <button
                        class="text-gw-teal font-medium hover:text-gw-teal/80 transition-colors flex items-center justify-center gap-2 mx-auto">
                        <span class="w-2 h-2 bg-gw-sage rounded-full animate-pulse"></span>
                        Canlı Sohbeti Başlat
                    </button>
                </div>

                <!-- Card 3: Visit Us -->
                <div class="floating-card rounded-3xl p-10 text-center animate-fade-in-up delay-300 group">
                    <div
                        class="card-icon w-16 h-16 mx-auto mb-6 bg-gw-gold/10 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-gw-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>

                    <h3 class="font-display text-xl font-semibold text-slate-900 mb-3">
                        <?php echo esc_html($contact_card3_title); ?>
                    </h3>
                    <p class="text-gw-slate-light text-sm mb-6 leading-relaxed">
                        İstanbul ofisimize gelip bir merhaba deyin.
                    </p>
                    <address class="text-slate-700 not-italic text-sm leading-relaxed">
                        <?php echo nl2br(esc_html($contact_card3_address)); ?>
                    </address>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================
         SECTION 3: THE PREMIUM FORM
         ======================================== -->
    <section class="py-24 lg:py-32 bg-slate-50/50">
        <div class="max-w-2xl mx-auto px-6 lg:px-12">
            <!-- Section Header -->
            <div class="text-center mb-16 animate-fade-in-up">
                <h2 class="font-display text-3xl lg:text-4xl font-bold text-slate-900 mb-4">
                    <?php echo esc_html($contact_form_title); ?>
                </h2>
                <p class="text-gw-slate-light">
                    <?php echo esc_html($contact_form_subtitle); ?>
                </p>
            </div>

            <!-- Form -->
            <form class="space-y-6 animate-fade-in-up delay-200" action="#" method="POST">
                <!-- Name Row -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="form-group">
                        <input type="text" id="firstName" class="form-input w-full px-5 py-4 rounded-xl text-slate-900"
                            placeholder=" " required>
                        <label for="firstName" class="form-label">Ad</label>
                    </div>
                    <div class="form-group">
                        <input type="text" id="lastName" class="form-input w-full px-5 py-4 rounded-xl text-slate-900"
                            placeholder=" " required>
                        <label for="lastName" class="form-label">Soyad</label>
                    </div>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <input type="email" id="email" class="form-input w-full px-5 py-4 rounded-xl text-slate-900"
                        placeholder=" " required>
                    <label for="email" class="form-label">E-posta Adresi</label>
                </div>

                <!-- Subject -->
                <div class="form-group">
                    <select id="subject"
                        class="form-input w-full px-5 py-4 rounded-xl text-slate-900 appearance-none cursor-pointer"
                        required>
                        <option value="" disabled selected>Bir konu seçin</option>
                        <option value="general">Genel Soru</option>
                        <option value="support">Hesap Desteği</option>
                        <option value="mentor">Mentor Olun</option>
                        <option value="partner">Ortaklık Fırsatı</option>
                        <option value="press">Basın & Medya</option>
                        <option value="other">Diğer</option>
                    </select>
                    <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none">
                        <svg class="w-5 h-5 text-gw-slate-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>

                <!-- Message -->
                <div class="form-group textarea">
                    <textarea id="message" rows="5"
                        class="form-input w-full px-5 py-4 rounded-xl text-slate-900 resize-none" placeholder=" "
                        required></textarea>
                    <label for="message" class="form-label">Mesajınız</label>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="btn-submit w-full py-5 rounded-xl text-white font-display font-semibold text-lg flex items-center justify-center gap-3">
                    <span>Mesaj Gönder</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>

                <!-- Privacy note -->
                <p class="text-center text-sm text-gw-slate-light">
                    Göndererek, şunları kabul etmiş olursunuz:
                    <a href="#" class="text-gw-sky hover:underline">Gizlilik Politikası</a>.
                </p>
            </form>
        </div>
    </section>

    <!-- ========================================
         SECTION 4: FAQ TEASER (Accordion)
         ======================================== -->
    <section class="py-24 lg:py-32 bg-white">
        <div class="max-w-3xl mx-auto px-6 lg:px-12">
            <!-- Section Header -->
            <div class="text-center mb-16 animate-fade-in-up">
                <div class="flex items-center justify-center gap-3 mb-6">
                    <div class="w-8 h-px bg-gw-teal"></div>
                    <span class="text-gw-slate-light text-sm font-medium uppercase tracking-widest">Hızlı Cevaplar</span>
                    <div class="w-8 h-px bg-gw-teal"></div>
                </div>
                <h2 class="font-display text-3xl lg:text-4xl font-bold text-slate-900">
                    Sıkça Sorulanlar
                </h2>
            </div>

            <!-- FAQ Items -->
            <div class="space-y-2 animate-fade-in-up delay-200">

                <!-- FAQ 1 -->
                <div class="faq-item py-6">
                    <button class="faq-question w-full flex items-center justify-between text-left">
                        <span class="font-display text-lg font-medium text-slate-900 pr-8">
                            GoodnessWallet şeffaflığı nasıl sağlar?
                        </span>
                        <span class="faq-icon text-gw-slate-light text-2xl font-light flex-shrink-0">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="text-gw-slate-light pt-4 pr-12 leading-relaxed">
                            Her işlem, kamuya açık şeffaflık defterimizde kaydedilir. GoodnessCoin'lerinizin nereye gittiğini — satın alma işleminden eğitim malzemelerinin teslimatına kadar — tam olarak takip edebilirsiniz. Fotoğraflar, okul detayları ve alıcı geri bildirimleriyle doğrulanmış etki raporları yayınlıyoruz.
                        </p>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item py-6">
                    <button class="faq-question w-full flex items-center justify-between text-left">
                        <span class="font-display text-lg font-medium text-slate-900 pr-8">
                            Nasıl gönüllü mentor olabilirim?
                        </span>
                        <span class="faq-icon text-gw-slate-light text-2xl font-light flex-shrink-0">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="text-gw-slate-light pt-4 pr-12 leading-relaxed">
                            Gönüllü Akademisi sayfamızı ziyaret edin ve başvuru yapın. Uzmanlığınızı inceliyor, kısa bir görüşme yapıyor ve oryantasyon eğitimi sağlıyoruz. Ardından ortak okullarda yüz yüze eğitim vermeyi veya çevrimiçi atölyeler düzenlemeyi seçebilirsiniz.
                        </p>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item py-6">
                    <button class="faq-question w-full flex items-center justify-between text-left">
                        <span class="font-display text-lg font-medium text-slate-900 pr-8">
                            GoodnessCoin (GNC) nedir?
                        </span>
                        <span class="faq-icon text-gw-slate-light text-2xl font-light flex-shrink-0">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="text-gw-slate-light pt-4 pr-12 leading-relaxed">
                            GNC bizim etki jetonumuzdur. GoodnessWallet'ta alışveriş yaptığınızda, satın alma işleminizin bir kısmı GNC üretir ve bu da doğrudan ihtiyaç sahibi öğrenciler için eğitim malzemelerini finanse eder. 1 GNC ≈ 3.500 TL değerinde eğitim etkisi yaratır.
                        </p>
                    </div>
                </div>

                <div class="faq-item py-6 border-b-0">
                    <button class="faq-question w-full flex items-center justify-between text-left">
                        <span class="font-display text-lg font-medium text-slate-900 pr-8">
                            Hangi okullar malzeme alıyor?
                        </span>
                        <span class="faq-icon text-gw-slate-light text-2xl font-light flex-shrink-0">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="text-gw-slate-light pt-4 pr-12 leading-relaxed">
                            Türkiye genelinde 47 ilde, imkanları kısıtlı bölgelerdeki devlet okullarıyla ortaklık yapıyoruz. Okullar, yerel eğitim yetkilileriyle yapılan ihtiyaç değerlendirmelerine göre seçilmektedir. Ortak okulların tam listesini Etki sayfamızda görebilirsiniz.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ========================================
         SECTION 5: GLOBAL PRESENCE (Abstract Map)
         ======================================== -->
    <section class="py-24 lg:py-32 bg-slate-50/50 overflow-hidden">
        <div class="container mx-auto px-4 lg:px-12 text-center">
            <!-- Section Header -->
            <div class="text-center mb-16 animate-fade-in-up">
                <div class="flex items-center justify-center gap-3 mb-6">
                    <div class="w-8 h-px bg-gw-teal"></div>
                    <span class="text-gw-slate-light text-sm font-medium uppercase tracking-widest">Neredeyiz</span>
                    <div class="w-8 h-px bg-gw-teal"></div>
                </div>
                <h2 class="font-display text-3xl lg:text-4xl font-bold text-slate-900 mb-4">
                    Türkiye Genelindeki Etkimiz
                </h2>
                <p class="text-gw-slate-light max-w-lg mx-auto">
                    İstanbul'dan Anadolu'ya, 47 ilde bir iyilik ağı örüyoruz.
                </p>
            </div>

            <!-- SVG Map inserted as raw SVG for easier styling/animation control -->
            <div class="relative animate-fade-in-up delay-200 w-full max-w-4xl mx-auto">
                <svg viewBox="0 0 1000 500" class="w-full h-auto" fill="none">
                    <!-- Dotted map background -->
                    <defs>
                        <pattern id="dots" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                            <circle cx="2" cy="2" r="1" fill="#CBD5E1" opacity="0.5" />
                        </pattern>
                    </defs>

                    <!-- Background dots (Canvas) -->
                    <rect width="1000" height="500" fill="url(#dots)" />

                    <!-- Simplified Turkey Map Shape -->
                    <!-- Coordinates are approximate for visual representation -->
                    <path d="M 180 200 
                             L 220 180  <!-- Edirne -->
                             L 280 170  <!-- Istanbul N -->
                             L 350 165  <!-- Black Sea West -->
                             L 500 150  <!-- Black Sea Central -->
                             L 750 145  <!-- Black Sea East -->
                             L 880 160  <!-- Artvin -->
                             L 900 200  <!-- Kars -->
                             L 920 280  <!-- Van East -->
                             L 850 350  <!-- Hakkari -->
                             L 700 340  <!-- SE Anatolia -->
                             L 600 360  <!-- Hatay -->
                             L 500 330  <!-- Mediterranean East -->
                             L 400 350  <!-- Antalya -->
                             L 250 320  <!-- Mugla -->
                             L 200 280  <!-- Izmir -->
                             L 180 250  <!-- Canakkale -->
                             Z" fill="#E0F2FE" opacity="0.6" stroke="#BAE6FD" stroke-width="2" />

                    <!-- Goodness Hub Dots (Turkish Cities) -->

                    <!-- Istanbul (HQ) -->
                    <g class="map-dot">
                        <circle cx="280" cy="190" r="12" fill="#0EA5E9" opacity="0.2">
                            <animate attributeName="r" values="12;20;12" dur="3s" repeatCount="indefinite" />
                            <animate attributeName="opacity" values="0.3;0.1;0.3" dur="3s" repeatCount="indefinite" />
                        </circle>
                        <circle cx="280" cy="190" r="6" fill="#0EA5E9" />
                        <!-- Label -->
                        <text x="280" y="170" text-anchor="middle"
                            class="text-xs fill-slate-500 font-medium md:block hidden">İstanbul</text>
                    </g>

                    <!-- Ankara (Regional) -->
                    <g class="map-dot">
                        <circle cx="450" cy="220" r="10" fill="#14B8A6" opacity="0.2">
                            <animate attributeName="r" values="10;16;10" dur="3s" repeatCount="indefinite"
                                begin="0.5s" />
                        </circle>
                        <circle cx="450" cy="220" r="4" fill="#14B8A6" />
                        <text x="450" y="200" text-anchor="middle"
                            class="text-xs fill-slate-500 font-medium md:block hidden">Ankara</text>
                    </g>

                    <!-- Izmir -->
                    <g class="map-dot">
                        <circle cx="210" cy="280" r="10" fill="#14B8A6" opacity="0.2">
                            <animate attributeName="r" values="10;16;10" dur="3s" repeatCount="indefinite" begin="1s" />
                        </circle>
                        <circle cx="210" cy="280" r="4" fill="#14B8A6" />
                        <text x="190" y="280" text-anchor="end"
                            class="text-xs fill-slate-500 font-medium md:block hidden">İzmir</text>
                    </g>

                    <!-- Antalya -->
                    <g class="map-dot">
                        <circle cx="380" cy="330" r="10" fill="#14B8A6" opacity="0.2">
                            <animate attributeName="r" values="10;16;10" dur="3s" repeatCount="indefinite"
                                begin="1.5s" />
                        </circle>
                        <circle cx="380" cy="330" r="4" fill="#14B8A6" />
                    </g>

                    <!-- Trabzon -->
                    <g class="map-dot">
                        <circle cx="700" cy="160" r="10" fill="#14B8A6" opacity="0.2">
                            <animate attributeName="r" values="10;16;10" dur="3s" repeatCount="indefinite"
                                begin="1.7s" />
                        </circle>
                        <circle cx="700" cy="160" r="4" fill="#14B8A6" />
                    </g>

                    <!-- Van/East -->
                    <g class="map-dot">
                        <circle cx="850" cy="250" r="10" fill="#14B8A6" opacity="0.2">
                            <animate attributeName="r" values="10;16;10" dur="3s" repeatCount="indefinite" begin="2s" />
                        </circle>
                        <circle cx="850" cy="250" r="4" fill="#14B8A6" />
                    </g>

                    <!-- Connection lines from Istanbul -->
                    <path d="M280 190 Q 365 205 450 220" stroke="#0EA5E9" stroke-width="1" stroke-dasharray="4 4"
                        opacity="0.3" />
                    <path d="M280 190 Q 245 235 210 280" stroke="#0EA5E9" stroke-width="1" stroke-dasharray="4 4"
                        opacity="0.3" />
                    <path d="M280 190 Q 565 175 850 250" stroke="#0EA5E9" stroke-width="1" stroke-dasharray="4 4"
                        opacity="0.3" />
                    <path d="M450 220 Q 380 330 380 330" stroke="#0EA5E9" stroke-width="1" stroke-dasharray="4 4"
                        opacity="0.3" />
                </svg>
            </div>
        </div>
    </section>

</main><!-- #main -->

<script>
    // FAQ Accordion script specific to contact page
    document.addEventListener('DOMContentLoaded', function () {
        // FAQ
        const faqButtons = document.querySelectorAll('.faq-question');
        faqButtons.forEach(button => {
            button.addEventListener('click', () => {
                const faqItem = button.parentElement;
                const isActive = faqItem.classList.contains('active');

                document.querySelectorAll('.faq-item').forEach(item => {
                    item.classList.remove('active');
                });

                if (!isActive) {
                    faqItem.classList.add('active');
                }
            });
        });

        // Form Animations (Floating Label)
        const formInputs = document.querySelectorAll('.form-input');
        formInputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.classList.add('focused');
            });
            input.addEventListener('blur', () => {
                if (!input.value) {
                    input.parentElement.classList.remove('focused');
                }
            });
        });
    });
</script>

<?php
get_footer();
