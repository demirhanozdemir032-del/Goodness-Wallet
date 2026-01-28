<?php
/**
 * Template Name: FAQ
 *
 * @package nextcore
 */

get_header();
?>

<style>
    /* ==========================================
       SCOPED STYLES for FAQ
       ========================================== */
    .faq-wrapper {
        font-family: 'DM Sans', sans-serif;
        color: #1e293b;
        background-color: #F8FAFC;
    }

    .faq-wrapper h1,
    .faq-wrapper h2,
    .faq-wrapper h3,
    .faq-wrapper h4,
    .faq-wrapper h5,
    .faq-wrapper h6 {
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
        background: radial-gradient(circle at 50% 0%, rgba(99, 102, 241, 0.08) 0%, rgba(236, 72, 153, 0.05) 40%, rgba(255, 255, 255, 0) 70%);
    }

    /* FAQ Tabs / Navigation */
    .faq-nav-btn {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        color: #64748B;
        transition: all 0.3s ease;
    }

    .faq-nav-btn:hover {
        border-color: #CBD5E1;
        transform: translateY(-2px);
    }

    .faq-nav-btn.active {
        background: #0F172A;
        color: #FFFFFF;
        border-color: #0F172A;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
    }

    /* FAQ Accordion */
    details {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        margin-bottom: 24px;
        /* GAP INCREASED */
        transition: all 0.3s ease;
        overflow: hidden;
    }

    details:hover {
        border-color: #CBD5E1;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }

    details[open] {
        border-color: #6366F1;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.08);
        padding-bottom: 12px;
        /* Content spacing */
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
        color: #6366F1;
    }

    /* Gradient Text Button */
    .btn-gradient-text {
        background: white;
        position: relative;
        z-index: 1;
        transition: all 0.3s ease;
        border: 1px solid rgba(236, 72, 153, 0.2);
    }

    .btn-gradient-text span {
        background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-gradient-text:hover {
        border-color: rgba(236, 72, 153, 0.4);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(236, 72, 153, 0.15);
    }

    /* Colors */
    .text-gw-indigo {
        color: #6366F1;
    }

    .text-gw-pink {
        color: #EC4899;
    }

    .text-gw-slate {
        color: #475569;
    }

    /* Animation for filtering */
    .faq-item-hidden {
        display: none;
    }

    .faq-item-visible {
        animation: fadeIn 0.5s ease forwards;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<main class="faq-wrapper min-h-screen">

    <!-- Hero Section -->
    <section class="relative pt-24 pb-20 lg:pt-32 lg:pb-28 hero-bg overflow-hidden sticky-header-fix">
        <div class="max-w-4xl mx-auto px-6 text-center relative z-10">

            <div
                class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm mb-8 border border-slate-100 fade-up">
                <span class="w-2 h-2 rounded-full bg-pink-500 animate-pulse"></span>
                <span class="text-pink-600 font-medium text-sm">Sıkça Sorulan Sorular</span>
            </div>

            <h1 class="font-display text-4xl lg:text-6xl font-bold text-slate-900 mb-6 fade-up delay-100">
                Merak ettiklerinizi <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 to-pink-500">cevaplıyoruz.</span>
            </h1>

            <p class="text-lg text-slate-500 mb-10 max-w-2xl mx-auto fade-up delay-200">
                Platformumuz hakkında en çok sorulan soruları sizin için derledik. Gönüllülük, bağışlar ve hesap
                işlemleri hakkında bilgi edinin.
            </p>

            <!-- Navigation Tabs -->
            <div class="flex flex-wrap justify-center gap-3 fade-up delay-300" id="faq-tabs">
                <button class="faq-nav-btn active px-6 py-2.5 rounded-full font-medium text-sm"
                    data-category="all">Tümü</button>
                <button class="faq-nav-btn px-6 py-2.5 rounded-full font-medium text-sm"
                    data-category="volunteer">Gönüllülük</button>
                <button class="faq-nav-btn px-6 py-2.5 rounded-full font-medium text-sm"
                    data-category="donation">Bağışlar</button>
                <button class="faq-nav-btn px-6 py-2.5 rounded-full font-medium text-sm" data-category="account">Hesap &
                    Güvenlik</button>
            </div>

        </div>
    </section>

    <!-- FAQ List -->
    <section class="pb-24 px-6 lg:px-12 max-w-3xl mx-auto">
        <div class="flex flex-col gap-4 fade-up delay-300" id="faq-list">

            <!-- Question 1 -->
            <details class="group p-2 faq-item faq-item-visible" data-category="all" open>
                <summary class="flex justify-between items-center font-bold text-slate-900 cursor-pointer p-4 text-lg">
                    <span>GoodnessWallet nedir ve nasıl çalışır?</span>
                    <span class="summary-icon text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="text-slate-600 px-4 pb-4 leading-relaxed">
                    GoodnessWallet, sosyal sorumluluk projelerini, STK'ları ve gönüllüleri bir araya getiren dijital bir
                    platformdur. Platform üzerinden bağış yapabilir, gönüllülük projelerine katılabilir ve
                    oluşturduğunuz sosyal etkiyi doğrulanmış sertifikalarla belgeleyebilirsiniz.
                </div>
            </details>

            <!-- Question 2 -->
            <details class="group p-2 faq-item faq-item-visible" data-category="volunteer">
                <summary class="flex justify-between items-center font-bold text-slate-900 cursor-pointer p-4 text-lg">
                    <span>Gönüllü saatlerimi nasıl doğrulayabilirim?</span>
                    <span class="summary-icon text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="text-slate-600 px-4 pb-4 leading-relaxed">
                    Etkinliklere katıldığınızda, organizatör tarafından sağlanan QR kodu okutarak veya dijital check-in
                    yaparak katılımınızı teyit edebilirsiniz. Eğer etkinlikte doğrulama yapamadıysanız, 72 saat içinde
                    panelinizden manuel bildirimde bulunabilirsiniz. Ekibimiz organizatörle iletişime geçip
                    onaylayacaktır.
                </div>
            </details>

            <!-- Question 3 -->
            <details class="group p-2 faq-item faq-item-visible" data-category="donation">
                <summary class="flex justify-between items-center font-bold text-slate-900 cursor-pointer p-4 text-lg">
                    <span>Yaptığım bağışlar vergiden düşülebilir mi?</span>
                    <span class="summary-icon text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="text-slate-600 px-4 pb-4 leading-relaxed">
                    Evet, GoodnessWallet üzerinden kamu yararına çalışan statüsündeki dernek ve vakıflara yaptığınız
                    bağışlar için vergi indiriminden yararlanabilirsiniz. Bağış işleminiz tamamlandıktan sonra, resmi
                    bağış makbuzunuz otomatik olarak e-posta adresinize gönderilir.
                </div>
            </details>

            <!-- Question 4 -->
            <details class="group p-2 faq-item faq-item-visible" data-category="donation">
                <summary class="flex justify-between items-center font-bold text-slate-900 cursor-pointer p-4 text-lg">
                    <span>Düzenli bağış talimatımı nasıl iptal ederim?</span>
                    <span class="summary-icon text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="text-slate-600 px-4 pb-4 leading-relaxed">
                    Hesabım > Bağışlarım menüsünden aktif düzenli bağışlarınızı görüntüleyebilirsiniz. İptal etmek
                    istediğiniz bağışın yanındaki "Yönet" butonuna tıklayarak talimatınızı istediğiniz zaman ceza veya
                    kesinti olmaksızın sonlandırabilirsiniz.
                </div>
            </details>

            <!-- Question 5 -->
            <details class="group p-2 faq-item faq-item-visible" data-category="volunteer">
                <summary class="flex justify-between items-center font-bold text-slate-900 cursor-pointer p-4 text-lg">
                    <span>Kurumsal işbirliği için ne yapmalıyım?</span>
                    <span class="summary-icon text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="text-slate-600 px-4 pb-4 leading-relaxed">
                    Şirket çalışanlarınızın gönüllülük süreçlerini yönetmek veya kurumsal bağış projeleri oluşturmak
                    için "Kurumsal" sayfamızdaki formu doldurabilirsiniz. Ekibimiz size özel çözümler sunmak için en
                    kısa sürede iletişime geçecektir.
                </div>
            </details>

            <!-- Question 6 -->
            <details class="group p-2 faq-item faq-item-visible" data-category="account">
                <summary class="flex justify-between items-center font-bold text-slate-900 cursor-pointer p-4 text-lg">
                    <span>Hesabımı nasıl silebilirim?</span>
                    <span class="summary-icon text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="text-slate-600 px-4 pb-4 leading-relaxed">
                    Hesap Ayarları > Güvenlik sekmesinin en altında bulunan "Hesabı Sil" seçeneğini kullanabilirsiniz.
                    Dikkat: Bu işlem geri alınamaz ve tüm gönüllülük sertifikalarınız ile bağış geçmişiniz silinecektir.
                </div>
            </details>

        </div>
    </section>

    <!-- Support CTA -->
    <section class="py-20 px-6 text-center bg-white border-t border-slate-100">
        <div class="max-w-2xl mx-auto">
            <h3 class="font-display text-2xl font-bold text-slate-900 mb-3">Aradığınız cevabı bulamadınız mı?</h3>
            <p class="text-slate-500 mb-8">Ekibimiz size yardımcı olmaktan mutluluk duyacaktır.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#"
                    class="px-8 py-3 rounded-full bg-slate-900 text-white font-medium hover:bg-slate-800 transition-colors shadow-lg shadow-slate-200">
                    Bize Ulaşın
                </a>
                <a href="#" class="btn-gradient-text px-8 py-3 rounded-full font-medium shadow-sm hover:bg-slate-50/50">
                    <span>Topluluğa Sor</span>
                </a>
            </div>
        </div>
    </section>

</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('.faq-nav-btn');
        const items = document.querySelectorAll('.faq-item');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs
                tabs.forEach(t => t.classList.remove('active'));
                // Add active class to clicked tab
                tab.classList.add('active');

                const category = tab.getAttribute('data-category');

                items.forEach(item => {
                    const itemCategory = item.getAttribute('data-category');

                    // Close all details when switching tabs for cleaner look
                    item.removeAttribute('open');

                    if (category === 'all' || itemCategory === category) {
                        item.classList.remove('faq-item-hidden');
                        item.classList.add('faq-item-visible');
                    } else {
                        item.classList.remove('faq-item-visible');
                        item.classList.add('faq-item-hidden');
                    }
                });
            });
        });
    });
</script>

<?php get_footer(); ?>