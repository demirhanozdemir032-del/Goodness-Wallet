<?php
/**
 * Template Name: Gizlilik Sözleşmesi
 * Description: Gizlilik Politikası sayfası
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
                <svg class="w-5 h-5 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span class="text-sm font-medium text-gw-slate">Yasal</span>
            </div>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 mb-4">
                Gizlilik Sözleşmesi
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

                <h2 class="font-display text-2xl font-semibold text-slate-900">1. Giriş</h2>
                <p>
                    GoodnessWallet olarak, kişisel verilerinizin korunmasına büyük önem veriyoruz. Bu Gizlilik
                    Sözleşmesi,
                    web sitemizi ve hizmetlerimizi kullandığınızda kişisel bilgilerinizi nasıl topladığımızı,
                    kullandığımızı
                    ve koruduğumuzu açıklamaktadır.
                </p>
                <p>
                    Hizmetlerimizi kullanarak, bu gizlilik politikasında belirtilen uygulamaları kabul etmiş
                    sayılırsınız.
                </p>

                <h2 class="font-display text-2xl font-semibold text-slate-900">2. Toplanan Bilgiler</h2>
                <p>Aşağıdaki türde kişisel bilgileri toplayabiliriz:</p>
                <ul class="list-disc">
                    <li><strong>Kimlik Bilgileri:</strong> Ad, soyad, e-posta adresi, telefon numarası</li>
                    <li><strong>Hesap Bilgileri:</strong> Kullanıcı adı, şifre, profil bilgileri</li>
                    <li><strong>İşlem Bilgileri:</strong> Satın alma geçmişi, sipariş detayları, ödeme bilgileri</li>
                    <li><strong>Teknik Bilgiler:</strong> IP adresi, tarayıcı türü, cihaz bilgileri, çerezler</li>
                    <li><strong>Kullanım Bilgileri:</strong> Site içi davranışlar, tercihler, etkileşimler</li>
                </ul>

                <h2 class="font-display text-2xl font-semibold text-slate-900">3. Bilgilerin Kullanımı</h2>
                <p>Topladığımız bilgileri şu amaçlarla kullanıyoruz:</p>
                <ul class="list-disc">
                    <li>Hesabınızı oluşturmak ve yönetmek</li>
                    <li>Siparişlerinizi işlemek ve teslimat yapmak</li>
                    <li>Müşteri hizmetleri sağlamak</li>
                    <li>Hizmetlerimizi geliştirmek ve kişiselleştirmek</li>
                    <li>Yasal yükümlülüklerimizi yerine getirmek</li>
                    <li>Kampanya ve güncellemeler hakkında bilgilendirmek (izninizle)</li>
                </ul>

                <h2 class="font-display text-2xl font-semibold text-slate-900">4. Bilgi Paylaşımı</h2>
                <p>
                    Kişisel bilgilerinizi üçüncü taraflarla satmıyoruz. Ancak, aşağıdaki durumlarda bilgilerinizi
                    paylaşabiliriz:
                </p>
                <ul class="list-disc">
                    <li><strong>Hizmet Sağlayıcılar:</strong> Ödeme işlemcileri, kargo şirketleri gibi iş ortaklarımız
                    </li>
                    <li><strong>Yasal Gereklilikler:</strong> Mahkeme kararları veya yasal süreçler için</li>
                    <li><strong>İş Transferi:</strong> Şirket birleşme veya satın alma durumlarında</li>
                </ul>

                <h2 class="font-display text-2xl font-semibold text-slate-900">5. Çerezler (Cookies)</h2>
                <p>
                    Web sitemiz, deneyiminizi geliştirmek için çerezler kullanmaktadır. Çerezler, tarayıcınıza
                    yerleştirilen küçük metin dosyalarıdır. Çerez tercihlerinizi tarayıcı ayarlarından yönetebilirsiniz.
                </p>
                <p>Kullandığımız çerez türleri:</p>
                <ul class="list-disc">
                    <li><strong>Zorunlu Çerezler:</strong> Sitenin temel işlevleri için gerekli</li>
                    <li><strong>Analitik Çerezler:</strong> Site kullanımını anlamamıza yardımcı olur</li>
                    <li><strong>Pazarlama Çerezleri:</strong> Kişiselleştirilmiş deneyim için (isteğe bağlı)</li>
                </ul>

                <h2 class="font-display text-2xl font-semibold text-slate-900">6. Veri Güvenliği</h2>
                <p>
                    Kişisel bilgilerinizi korumak için endüstri standardı güvenlik önlemleri uyguluyoruz:
                </p>
                <ul class="list-disc">
                    <li>SSL/TLS şifreleme</li>
                    <li>Güvenli sunucu altyapısı</li>
                    <li>Düzenli güvenlik denetimleri</li>
                    <li>Erişim kontrolü ve yetkilendirme</li>
                </ul>

                <h2 class="font-display text-2xl font-semibold text-slate-900">7. Haklarınız</h2>
                <p>KVKK kapsamında aşağıdaki haklara sahipsiniz:</p>
                <ul class="list-disc">
                    <li>Kişisel verilerinizin işlenip işlenmediğini öğrenme</li>
                    <li>Kişisel verilerinize erişim talep etme</li>
                    <li>Yanlış verilerin düzeltilmesini isteme</li>
                    <li>Verilerin silinmesini veya anonim hale getirilmesini talep etme</li>
                    <li>Veri işlemeye itiraz etme</li>
                </ul>

                <h2 class="font-display text-2xl font-semibold text-slate-900">8. İletişim</h2>
                <p>
                    Gizlilik politikamız hakkında sorularınız için bizimle iletişime geçebilirsiniz:
                </p>
                <p>
                    <strong>E-posta:</strong> privacy@goodnesswallet.com<br>
                    <strong>Adres:</strong> İstanbul, Türkiye
                </p>

                <h2 class="font-display text-2xl font-semibold text-slate-900">9. Değişiklikler</h2>
                <p>
                    Bu gizlilik politikasını zaman zaman güncelleyebiliriz. Önemli değişiklikler olduğunda
                    sizi bilgilendireceğiz. Son güncelleme tarihi sayfanın üst kısmında belirtilmektedir.
                </p>

            </div>
        </div>
    </section>

</main>

<?php
get_footer();
