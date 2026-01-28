<?php
/**
 * Template Name: Help Center
 *
 * @package nextcore
 */

get_header();
?>

<style>
    /* ==========================================
       SCOPED STYLES for Help Center
       ========================================== */
    .help-center-wrapper {
        font-family: 'DM Sans', sans-serif;
        color: #1e293b;
        background-color: #F8FAFC;
    }

    .help-center-wrapper h1,
    .help-center-wrapper h2,
    .help-center-wrapper h3,
    .help-center-wrapper h4,
    .help-center-wrapper h5,
    .help-center-wrapper h6 {
        font-family: 'Outfit', sans-serif;
    }

    /* Animation Classes */
    .fade-up {
        animation: fadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
        transform: translateY(20px);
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

    @keyframes fadeUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Hero Gradient */
    .hero-bg {
        background: radial-gradient(circle at 50% 0%, rgba(14, 165, 233, 0.08) 0%, rgba(20, 184, 166, 0.05) 40%, rgba(255, 255, 255, 0) 70%);
    }

    /* Glass Search Bar */
    .search-glass {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.6);
        box-shadow:
            0 4px 6px -1px rgba(0, 0, 0, 0.05),
            0 2px 4px -1px rgba(0, 0, 0, 0.03),
            0 0 0 1px rgba(255, 255, 255, 0.5) inset;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .search-glass:focus-within {
        background: rgba(255, 255, 255, 0.95);
        border-color: rgba(14, 165, 233, 0.5);
        box-shadow:
            0 0 0 4px rgba(14, 165, 233, 0.15),
            0 10px 25px -5px rgba(0, 0, 0, 0.1),
            0 8px 10px -6px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .search-icon-box {
        background: linear-gradient(135deg, #0EA5E9 0%, #6366f1 100%);
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .search-glass:focus-within .search-icon-box {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    /* Gradient Text Button */
    .btn-gradient-text {
        background: white;
        position: relative;
        z-index: 1;
        transition: all 0.3s ease;
        border: 1px solid rgba(99, 102, 241, 0.2);
    }

    .btn-gradient-text span {
        background: linear-gradient(135deg, #6366f1 0%, #0EA5E9 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-gradient-text:hover {
        border-color: rgba(99, 102, 241, 0.4);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.15);
    }

    /* Category Cards */
    .category-card {
        background: #FFFFFF;
        border: 1px solid #F1F5F9;
        transition: all 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }

    .category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.08);
        border-color: #E2E8F0;
    }

    .icon-box {
        transition: transform 0.3s ease;
    }

    .category-card:hover .icon-box {
        transform: scale(1.1);
    }

    /* FAQ Accordion */
    details {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
        overflow: hidden;
    }

    details:hover {
        border-color: #CBD5E1;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }

    details[open] {
        border-color: #0EA5E9;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.08);
    }

    summary {
        list-style: none;
        cursor: pointer;
    }

    summary::-webkit-details-marker {
        display: none;
    }

    .summary-icon {
        transition: transform 0.3s ease;
    }

    details[open] .summary-icon {
        transform: rotate(180deg);
        color: #0EA5E9;
    }

    /* Colors */
    .text-gw-sky {
        color: #0EA5E9;
    }

    .text-gw-teal {
        color: #0D9488;
    }

    .text-gw-slate {
        color: #475569;
    }

    .bg-gw-sky-10 {
        background-color: rgba(14, 165, 233, 0.1);
    }

    .bg-gw-teal-10 {
        background-color: rgba(20, 184, 166, 0.1);
    }

    .bg-gw-sage-10 {
        background-color: rgba(16, 185, 129, 0.1);
    }

    .bg-gw-gold-10 {
        background-color: rgba(245, 158, 11, 0.1);
    }
</style>

<main class="help-center-wrapper min-h-screen">

    <!-- Hero Section -->
    <section class="relative pt-24 pb-20 lg:pt-32 lg:pb-28 hero-bg overflow-hidden sticky-header-fix">
        <div class="max-w-4xl mx-auto px-6 text-center relative z-10">

            <div
                class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm mb-8 border border-slate-100 fade-up">
                <span class="w-2 h-2 rounded-full bg-gw-teal animate-pulse"></span>
                <span class="text-gw-teal font-medium text-sm">7/24 Destek Merkezi</span>
            </div>

            <h1 class="font-display text-4xl lg:text-6xl font-bold text-slate-900 mb-6 fade-up delay-100">
                Size nasıl <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-sky-500 to-teal-500">yardımcı
                    olabiliriz?</span>
            </h1>

            <p class="text-lg text-slate-500 mb-10 max-w-2xl mx-auto fade-up delay-200">
                Gönüllülük, bağışlar ve daha fazlası hakkında sorularınıza yanıt bulmak için bilgi tabanımızı arayın
                veya aşağıdaki kategorilere göz atın.
            </p>

            <!-- Search Bar -->
            <div class="max-w-xl mx-auto relative fade-up delay-300">
                <form role="search" method="get" class="flex items-center gap-3" action="<?php echo home_url('/'); ?>">
                    <button type="submit" aria-label="Search"
                        class="w-14 h-14 flex-none flex items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 to-teal-500 text-white hover:opacity-90 hover:scale-105 active:scale-95 transition-all duration-300 shadow-lg shadow-sky-500/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                    <input type="text" name="s" placeholder="Makaleler, konular arayın..."
                        class="w-full flex-1 px-6 py-4 rounded-2xl text-lg outline-none search-glass text-slate-700 placeholder-slate-400 font-medium transition-all duration-300 border border-transparent focus:border-sky-200 focus:bg-white/80">
                </form>
            </div>

        </div>
    </section>

    <!-- Categories Grid -->
    <section class="py-16 px-6 lg:px-12 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 fade-up delay-300">

            <!-- Category 1: Getting Started -->
            <a href="#" class="category-card p-8 rounded-3xl flex flex-col items-start group">
                <div
                    class="icon-box w-14 h-14 rounded-2xl bg-gw-sky-10 flex items-center justify-center text-gw-sky mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3
                    class="font-display text-xl font-bold text-slate-900 mb-2 group-hover:text-gw-sky transition-colors">
                    Başlangıç</h3>
                <p class="text-gw-slate text-sm leading-relaxed mb-4">GoodnessWallet'ta yeni misiniz? Doğrulanmış
                    etkinin nasıl çalıştığını anlayın.</p>
                <div class="mt-auto flex items-center gap-2 text-gw-sky font-medium text-sm">
                    5 makaleyi görüntüle
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>

            <!-- Category 2: For Volunteers -->
            <a href="#" class="category-card p-8 rounded-3xl flex flex-col items-start group">
                <div
                    class="icon-box w-14 h-14 rounded-2xl bg-gw-teal-10 flex items-center justify-center text-gw-teal mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h3
                    class="font-display text-xl font-bold text-slate-900 mb-2 group-hover:text-gw-teal transition-colors">
                    Gönüllülük</h3>
                <p class="text-gw-slate text-sm leading-relaxed mb-4">Öğretmenler, mentorlar ve saha gönüllüleri için
                    platform kullanım rehberleri.</p>
                <div class="mt-auto flex items-center gap-2 text-gw-teal font-medium text-sm">
                    12 makaleyi görüntüle
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>

            <!-- Category 3: Donations & Billing -->
            <a href="#" class="category-card p-8 rounded-3xl flex flex-col items-start group">
                <div
                    class="icon-box w-14 h-14 rounded-2xl bg-gw-sage-10 flex items-center justify-center text-emerald-500 mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <h3
                    class="font-display text-xl font-bold text-slate-900 mb-2 group-hover:text-emerald-500 transition-colors">
                    Bağışlar</h3>
                <p class="text-gw-slate text-sm leading-relaxed mb-4">Ödemeler, makbuzlar, düzenli bağışlar ve vergi
                    bilgileri hakkında sorular.</p>
                <div class="mt-auto flex items-center gap-2 text-emerald-500 font-medium text-sm">
                    8 makaleyi görüntüle
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>

            <!-- Category 4: Impact Tracking -->
            <a href="#" class="category-card p-8 rounded-3xl flex flex-col items-start group">
                <div
                    class="icon-box w-14 h-14 rounded-2xl bg-gw-gold-10 flex items-center justify-center text-amber-500 mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z" />
                    </svg>
                </div>
                <h3
                    class="font-display text-xl font-bold text-slate-900 mb-2 group-hover:text-amber-500 transition-colors">
                    Etki Takibi</h3>
                <p class="text-gw-slate text-sm leading-relaxed mb-4">Etkiyi nasıl doğruluyoruz, katkılarınızı takip
                    etme ve raporlara erişim.</p>
                <div class="mt-auto flex items-center gap-2 text-amber-500 font-medium text-sm">
                    6 makaleyi görüntüle
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>

            <!-- Category 5: Account Settings -->
            <a href="#" class="category-card p-8 rounded-3xl flex flex-col items-start group">
                <div
                    class="icon-box w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-600 mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h3
                    class="font-display text-xl font-bold text-slate-900 mb-2 group-hover:text-slate-700 transition-colors">
                    Hesap</h3>
                <p class="text-gw-slate text-sm leading-relaxed mb-4">Profilinizi yönetme, şifre sıfırlama ve bildirim
                    tercihleri.</p>
                <div class="mt-auto flex items-center gap-2 text-slate-600 font-medium text-sm">
                    4 makaleyi görüntüle
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>

            <!-- Category 6: Corporate -->
            <a href="#" class="category-card p-8 rounded-3xl flex flex-col items-start group">
                <div
                    class="icon-box w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-500 mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h3
                    class="font-display text-xl font-bold text-slate-900 mb-2 group-hover:text-indigo-500 transition-colors">
                    Kurumsal</h3>
                <p class="text-gw-slate text-sm leading-relaxed mb-4">Ortaklık sorguları, KSS entegrasyonu ve çalışan
                    bağış programları.</p>
                <div class="mt-auto flex items-center gap-2 text-indigo-500 font-medium text-sm">
                    3 makaleyi görüntüle
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>

        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-16 px-6 lg:px-12 bg-white rounded-t-[3rem] shadow-[0_-20px_40px_-20px_rgba(0,0,0,0.05)]">
        <div class="max-w-3xl mx-auto">
            <h2 class="font-display text-3xl font-bold text-slate-900 mb-8 text-center">Sıkça Sorulan Sorular</h2>

            <!-- Question 1 -->
            <details class="group p-2">
                <summary class="flex justify-between items-center font-bold text-slate-900 cursor-pointer p-4 text-lg">
                    <span>Gönüllülük saatlerimi nasıl doğrularım?</span>
                    <span class="summary-icon text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="text-slate-600 px-4 pb-4 leading-relaxed">
                    Çoğu etkinlikte dijital check-in vardır. Eğer kaçırdıysanız, etkinlikten sonraki 72 saat içinde
                    "Etkim" panosundan saatlerinizi manuel olarak girebilirsiniz. Ekibimiz organizatörle bunu
                    doğrulayacaktır.
                </div>
            </details>

            <!-- Question 2 -->
            <details class="group p-2">
                <summary class="flex justify-between items-center font-bold text-slate-900 cursor-pointer p-4 text-lg">
                    <span>Bağışım vergiden düşülebilir mi?</span>
                    <span class="summary-icon text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="text-slate-600 px-4 pb-4 leading-relaxed">
                    Evet! GoodnessWallet kayıtlı bir kar amacı gütmeyen kuruluştur. Her bağıştan hemen sonra Vergi
                    Kimlik Numaramızın bulunduğu otomatik bir e-posta makbuzu alacaksınız.
                </div>
            </details>

            <!-- Question 3 -->
            <details class="group p-2">
                <summary class="flex justify-between items-center font-bold text-slate-900 cursor-pointer p-4 text-lg">
                    <span>Aylık aboneliğimi nasıl iptal edebilirim?</span>
                    <span class="summary-icon text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="text-slate-600 px-4 pb-4 leading-relaxed">
                    Hesap Ayarları > Faturalandırma sayfasından istediğiniz zaman düzenli bağışlarınızı yönetebilir veya
                    iptal edebilirsiniz. Soru sorulmaz.
                </div>
            </details>

        </div>
    </section>

    <!-- Support CTA -->
    <section class="py-20 px-6 text-center bg-white">
        <div class="max-w-2xl mx-auto glass-card rounded-3xl p-10 border border-slate-100 bg-slate-50/50">
            <h3 class="font-display text-2xl font-bold text-slate-900 mb-3">Hala yardıma mı ihtiyacınız var?</h3>
            <p class="text-slate-500 mb-8">Aradığınızı bulamadınız mı? Dost canlısı ekibimiz sohbet etmek için burada.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#"
                    class="px-8 py-3 rounded-full bg-slate-900 text-white font-medium hover:bg-slate-800 transition-colors shadow-lg shadow-slate-200">
                    Destekle İletişime Geç
                </a>
                <a href="#" class="btn-gradient-text px-8 py-3 rounded-full font-medium shadow-sm hover:bg-slate-50/50">
                    <span>Topluluğa Katıl</span>
                </a>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>