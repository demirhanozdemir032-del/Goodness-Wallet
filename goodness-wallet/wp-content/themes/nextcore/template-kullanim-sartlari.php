<?php
/**
 * Template Name: Kullanım Şartları
 * Description: Kullanım Şartları ve Koşulları sayfası
 *
 * @package nextcore
 */

get_header();
?>

<style>
    .legal-page {
        font-family: 'DM Sans', sans-serif;
        color: #1e293b;
    }

    .legal-page h1,
    .legal-page h2,
    .legal-page h3 {
        font-family: 'Outfit', sans-serif;
    }

    .legal-content h2 {
        margin-top: 2.5rem;
        margin-bottom: 1rem;
    }

    .legal-content p {
        margin-bottom: 1rem;
        line-height: 1.8;
    }

    .legal-content ul {
        margin-bottom: 1rem;
        padding-left: 1.5rem;
    }

    .legal-content li {
        margin-bottom: 0.5rem;
        line-height: 1.7;
    }
</style>

<main id="primary" class="site-main legal-page bg-white">

    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-slate-50 via-white to-gw-frost py-16 lg:py-24">
        <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center">
            <div
                class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm border border-gw-sky/10 mb-6">
                <svg class="w-5 h-5 text-gw-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="text-sm font-medium text-gw-slate">Yasal</span>
            </div>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 mb-4">
                Kullanım Şartları
            </h1>
            <p class="text-lg text-gw-slate-light">
                Son güncelleme:
                <?php echo date('d.m.Y'); ?>
            </p>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-16 lg:py-24">
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <div class="legal-content prose prose-lg max-w-none text-gw-slate">

                <h2 class="font-display text-2xl font-semibold text-slate-900">1. Kabul ve Onay</h2>
                <p>
                    GoodnessWallet web sitesine erişerek ve hizmetlerimizi kullanarak, bu Kullanım Şartları'nı
                    okuduğunuzu, anladığınızı ve kabul ettiğinizi beyan edersiniz. Bu şartları kabul etmiyorsanız,
                    lütfen sitemizi kullanmayın.
                </p>

                <h2 class="font-display text-2xl font-semibold text-slate-900">2. Hizmet Tanımı</h2>
                <p>
                    GoodnessWallet, sürdürülebilir moda ürünleri satışı yapan ve sosyal etki odaklı bir e-ticaret
                    platformudur. Platformumuz aşağıdaki hizmetleri sunmaktadır:
                </p>
                <ul class="list-disc">
                    <li>İkinci el ve vintage moda ürünleri satışı</li>
                    <li>GNC (Goodness Coin) sadakat programı</li>
                    <li>Gönüllü Akademisi eğitim programları</li>
                    <li>Sosyal etki projeleri ve bağış programları</li>
                </ul>

                <h2 class="font-display text-2xl font-semibold text-slate-900">3. Hesap Oluşturma</h2>
                <p>Hizmetlerimizin tamamından yararlanmak için hesap oluşturmanız gerekebilir.</p>
                <ul class="list-disc">
                    <li>18 yaşından büyük olmalısınız veya yasal vasinizin onayı olmalıdır</li>
                    <li>Doğru ve güncel bilgiler sağlamalısınız</li>
                    <li>Hesap güvenliğinizden siz sorumlusunuz</li>
                    <li>Hesabınızı başkalarıyla paylaşmamalısınız</li>
                </ul>

                <h2 class="font-display text-2xl font-semibold text-slate-900">4. Satın Alma ve Ödeme</h2>
                <p>Satın alma işlemlerinizle ilgili:</p>
                <ul class="list-disc">
                    <li>Tüm fiyatlar Türk Lirası (TL) cinsindendir ve KDV dahildir</li>
                    <li>Ödeme, sipariş onayından önce alınır</li>
                    <li>Kabul edilen ödeme yöntemleri: Kredi kartı, banka kartı, havale/EFT</li>
                    <li>Stok durumuna göre siparişler iptal edilebilir</li>
                </ul>

                <h2 class="font-display text-2xl font-semibold text-slate-900">5. Teslimat</h2>
                <p>
                    Siparişleriniz, ödeme onayından sonra 1-5 iş günü içinde kargoya verilir. Teslimat süreleri
                    bölgeye göre değişebilir. Kargo ücreti ve teslimat koşulları sipariş aşamasında belirtilir.
                </p>

                <h2 class="font-display text-2xl font-semibold text-slate-900">6. İade ve Değişim</h2>
                <p>Tüketici haklarınız kapsamında:</p>
                <ul class="list-disc">
                    <li>Ürünü teslim aldığınız tarihten itibaren 14 gün içinde cayma hakkınız bulunmaktadır</li>
                    <li>Ürün kullanılmamış ve orijinal ambalajında olmalıdır</li>
                    <li>Kişiye özel hazırlanan ürünler iade kapsamı dışındadır</li>
                    <li>İade kargo ücreti alıcıya aittir (hatalı ürün hariç)</li>
                </ul>

                <h2 class="font-display text-2xl font-semibold text-slate-900">7. GNC (Goodness Coin) Programı</h2>
                <p>GNC sadakat programımız hakkında:</p>
                <ul class="list-disc">
                    <li>GNC puanları gerçek para değildir ve nakde çevrilemez</li>
                    <li>Puanlar yalnızca GoodnessWallet platformunda kullanılabilir</li>
                    <li>Kazanılan puanların geçerlilik süresi 12 aydır</li>
                    <li>Program koşulları önceden haber verilerek değiştirilebilir</li>
                </ul>

                <h2 class="font-display text-2xl font-semibold text-slate-900">8. Kullanıcı Sorumlulukları</h2>
                <p>Platformumuzu kullanırken aşağıdaki kurallara uymalısınız:</p>
                <ul class="list-disc">
                    <li>Yasalara ve bu şartlara uygun davranmak</li>
                    <li>Başkalarının haklarına saygı göstermek</li>
                    <li>Yanıltıcı veya sahte bilgi vermemek</li>
                    <li>Sisteme zarar verecek eylemlerden kaçınmak</li>
                    <li>Spam veya istenmeyen içerik göndermemek</li>
                </ul>

                <h2 class="font-display text-2xl font-semibold text-slate-900">9. Fikri Mülkiyet</h2>
                <p>
                    GoodnessWallet markası, logosu, tasarımları ve içerikleri fikri mülkiyet haklarımız
                    kapsamında korunmaktadır. İzinsiz kullanım, kopyalama veya dağıtım yasaktır.
                </p>

                <h2 class="font-display text-2xl font-semibold text-slate-900">10. Sorumluluk Sınırlaması</h2>
                <p>
                    Yasal olarak izin verilen azami ölçüde, GoodnessWallet hizmetlerin kullanımından kaynaklanan
                    dolaylı, arızi veya sonuç olarak ortaya çıkan zararlardan sorumlu tutulamaz. Platformumuz
                    "olduğu gibi" sunulmaktadır.
                </p>

                <h2 class="font-display text-2xl font-semibold text-slate-900">11. Değişiklikler</h2>
                <p>
                    Bu kullanım şartlarını herhangi bir zamanda güncelleme hakkımızı saklı tutarız. Önemli
                    değişiklikler web sitemizde duyurulacaktır. Değişiklik sonrası hizmetlerimizi kullanmaya
                    devam etmeniz, yeni şartları kabul ettiğiniz anlamına gelir.
                </p>

                <h2 class="font-display text-2xl font-semibold text-slate-900">12. Uygulanacak Hukuk</h2>
                <p>
                    Bu şartlar Türkiye Cumhuriyeti kanunlarına tabidir. Uyuşmazlıklarda İstanbul Mahkemeleri
                    ve İcra Daireleri yetkilidir.
                </p>

                <h2 class="font-display text-2xl font-semibold text-slate-900">13. İletişim</h2>
                <p>
                    Bu kullanım şartları hakkında sorularınız için:
                </p>
                <p>
                    <strong>E-posta:</strong> legal@goodnesswallet.com<br>
                    <strong>Adres:</strong> İstanbul, Türkiye
                </p>

            </div>
        </div>
    </section>

</main>

<?php
get_footer();
