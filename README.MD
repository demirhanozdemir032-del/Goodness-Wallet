# Goodness Cycle Dynamics - Sistem Mimarisi ve Teknik Dokumantasyon

**Versiyon:** 2.0
**Tarih:** 15 Aralik 2025
**Proje:** GoodnessWallet + Gonullu Egitim Akademisi
**Altyapi:** NextCMS v2 (Laravel 12 + Filament 3)

---

## Icindekiler

1. [Yonetici Ozeti](#yonetici-ozeti)
2. [Sistem Genel Bakis](#sistem-genel-bakis)
3. [Modul Mimarisi](#modul-mimarisi)
4. [Veri Akisi ve Entegrasyon](#veri-akisi-ve-entegrasyon)
5. [Guvenlik Mimarisi](#guvenlik-mimarisi)
6. [Yedekleme ve Felaket Kurtarma](#yedekleme-ve-felaket-kurtarma)
7. [CDN ve Performans](#cdn-ve-performans)
8. [Sunucu Mimarisi](#sunucu-mimarisi)
9. [Hetzner Maliyet Analizi](#hetzner-maliyet-analizi)
10. [Izleme ve Bakim](#izleme-ve-bakim)

---

## Yonetici Ozeti

Bu belge, **Goodness Cycle Dynamics** projesinin teknik mimarisini tanimlar. Proje iki ana sistemden olusur:

| Sistem | Lokasyon | Ana Islevler |
|--------|----------|--------------|
| **GoodnessWallet** | Dubai (BAE) | Urun satisi, bagis toplama, GoodnessCoin cuzdani, odeme isleme |
| **Gonullu Egitim Akademisi** | Turkiye | Egitim talep toplama, set hazirlama, kargo yonetimi |

Her iki sistem de **NextCMS v2** uzerine **modul** olarak insa edilecek ve tek bir sunucudan **reverse proxy** ile yayinlanacaktir.

---

## Sistem Genel Bakis

### Ust Duzey Mimari

```
                                INTERNET
                                    │
                                    ▼
                        ┌───────────────────────┐
                        │      CLOUDFLARE       │
                        │   ─────────────────   │
                        │   • CDN & Caching     │
                        │   • DDoS Korumasi     │
                        │   • WAF (Guvenlik)    │
                        │   • SSL/TLS Yonetimi  │
                        │   • Rate Limiting     │
                        └───────────┬───────────┘
                                    │
                                    ▼
                        ┌───────────────────────┐
                        │    HETZNER SUNUCU     │
                        │   ─────────────────   │
                        │                       │
                        │   ┌───────────────┐   │
                        │   │ NGINX Reverse │   │
                        │   │    Proxy      │   │
                        │   └───────┬───────┘   │
                        │           │           │
                        │   ┌───────▼───────┐   │
                        │   │   NEXTCMS v2  │   │
                        │   │   (Laravel +  │   │
                        │   │   Filament)   │   │
                        │   └───────────────┘   │
                        │                       │
                        │   ┌─────┐ ┌─────┐     │
                        │   │MySQL│ │Redis│     │
                        │   └─────┘ └─────┘     │
                        │                       │
                        └───────────────────────┘
                                    │
                        ┌───────────┴───────────┐
                        ▼                       ▼
              ┌─────────────────┐     ┌─────────────────┐
              │ HETZNER STORAGE │     │ HETZNER BACKUP  │
              │      BOX        │     │    SERVICE      │
              │  (Medya/Dosya)  │     │  (Gunluk Yedek) │
              └─────────────────┘     └─────────────────┘
```

### Domain Yapisi

| Domain | Hedef | Aciklama |
|--------|-------|----------|
| `goodnesswallet.com` | Ana site | Dubai - Urun satisi ve cuzdan |
| `gonulluegitimakadesimi.org` | Ana site | Turkiye - Egitim talepleri |
| `admin.goodnesswallet.com` | Filament Panel | Yonetim paneli |
| `api.goodnesswallet.com` | API Gateway | Mobil/3rd party entegrasyonlar |

---

## Modul Mimarisi

### NextCMS v2 Modul Yapisi

NextCMS v2, **modüler bir mimari** kullanir. Mevcut `HealthTourism` modulu orneginde oldugu gibi, yeni moduller bagimsiz olarak eklenebilir.

```
app/Modules/
│
├── HealthTourism/          # Mevcut modul (ornek)
│   ├── Config/
│   ├── Database/
│   ├── Filament/
│   ├── Http/
│   ├── Models/
│   ├── Resources/
│   ├── Routes/
│   └── ServiceProvider.php
│
├── GoodnessWallet/         # YENİ MODUL
│   ├── Config/             # Modul ayarlari
│   ├── Database/           # Migration ve Seeder
│   ├── Filament/           # Admin panel kaynaklari
│   ├── Http/               # Controller ve Middleware
│   ├── Models/             # Eloquent modelleri
│   ├── Services/           # Is mantigi servisleri
│   ├── Resources/          # View ve asset dosyalari
│   ├── Routes/             # Web ve API routelari
│   └── ServiceProvider.php # Modul kayit dosyasi
│
├── GonulluEgitim/          # YENİ MODUL
│   └── [Ayni yapi]
│
└── Geography/              # YENİ MODUL (Paylasimli)
    └── [Il/Ilce veritabani]
```

### Modul Bagimliliklari

```
┌─────────────────────────────────────────────────────────┐
│                    NEXTCMS v2 CORE                      │
│  ┌─────────┐ ┌─────────┐ ┌─────────┐ ┌─────────┐       │
│  │  Users  │ │  Media  │ │  Forms  │ │Settings │       │
│  │& Roles  │ │ Library │ │ System  │ │ System  │       │
│  └────┬────┘ └────┬────┘ └────┬────┘ └────┬────┘       │
└───────┼──────────┼──────────┼──────────┼───────────────┘
        │          │          │          │
        └──────────┼──────────┼──────────┘
                   │          │
     ┌─────────────┼──────────┼─────────────┐
     │             │          │             │
     ▼             ▼          ▼             ▼
┌─────────┐  ┌──────────┐  ┌─────────┐  ┌─────────────┐
│Geography│  │ Goodness │  │ Gonullu │  │   Payment   │
│ Module  │◄─│  Wallet  │──│ Egitim  │──│   Gateway   │
│         │  │  Module  │  │ Module  │  │   Module    │
└─────────┘  └──────────┘  └─────────┘  └─────────────┘
     ▲              │            │
     │              │            │
     └──────────────┴────────────┘
         (Her ikisi de kullanir)
```

### GoodnessWallet Modul Yapisi

**Ana Varliklar (Entities):**

| Varlik | Aciklama |
|--------|----------|
| **Product** | Satilik urunler (vintage, merchandise, bagis) |
| **ProductCategory** | Urun kategorileri |
| **Order** | Satin alma siparisleri |
| **OrderItem** | Siparis kalemleri |
| **Wallet** | Kullanici GoodnessCoin cuzdani |
| **WalletTransaction** | Cuzdan islem gecmisi |
| **Transfer** | Kullanicilar arasi coin transferi |
| **ProductDonation** | Urun bagis basvurulari |
| **Distribution** | Egitim seti dagitim talimatlari |
| **Payment** | Odeme kayitlari |

**Servisler:**

| Servis | Sorumluluk |
|--------|------------|
| **CoinCalculator** | TL → GoodnessCoin donusumu (1 GNC = 3.500 TL) |
| **WalletService** | Bakiye yonetimi, islem kaydi |
| **PaymentService** | Odeme gateway entegrasyonu |
| **TransferService** | Coin transfer islemleri |
| **DistributionService** | Dagitim talimat olusturma |

### GonulluEgitim Modul Yapisi

**Ana Varliklar:**

| Varlik | Aciklama |
|--------|----------|
| **EducationRequest** | Ogrenci/yetiskin egitim talepleri |
| **EducationSet** | Hazirlanan egitim setleri |
| **ShippingHistory** | Kargo takip gecmisi |

**Is Akisi:**

```
GoodnessWallet                      GonulluEgitim
     │                                    │
     │  1. Kullanici GoodnessCoin         │
     │     ile dagitim olusturur          │
     │                                    │
     ▼                                    │
┌──────────────┐                          │
│ Distribution │                          │
│   Talimat    │─────────────────────────►│
│  Olusturma   │  2. Talimat Akademiye    │
└──────────────┘     iletilir             │
                                          ▼
                              ┌──────────────────┐
                              │  Talep Eslestirme │
                              │  (Bolge bazli)   │
                              └────────┬─────────┘
                                       │
                                       ▼
                              ┌──────────────────┐
                              │   Set Hazirlama  │
                              │  & Kargolama     │
                              └────────┬─────────┘
                                       │
                                       ▼
                              ┌──────────────────┐
                              │  Teslim & Durum  │
                              │    Guncelleme    │
                              └──────────────────┘
```

---

## Veri Akisi ve Entegrasyon

### GoodnessCoin Hesaplama Mantigi

```
┌─────────────────────────────────────────────────────────┐
│                  GOODNESSCOIN SISTEMI                   │
├─────────────────────────────────────────────────────────┤
│                                                         │
│   SABIT KUR:  1 GoodnessCoin = 3.500 TL = 1 Egitim Seti │
│                                                         │
├─────────────────────────────────────────────────────────┤
│                                                         │
│   ORNEK HESAPLAMA:                                      │
│   ─────────────────                                     │
│   Urun Taban Fiyati:     3.500 TL                       │
│   Kullanici Odeme:      35.000 TL                       │
│   Kazanilan Coin:       10 GoodnessCoin                 │
│   Egitim Seti Karsiligi: 10 adet                        │
│                                                         │
├─────────────────────────────────────────────────────────┤
│                                                         │
│   COIN KAYNAKLARI:                                      │
│   • Urun satin alma                                     │
│   • Baskalarindan transfer alma                         │
│   • Bagislanan urun satildiginda (bagisciya)            │
│                                                         │
│   COIN KULLANIM ALANLARI:                               │
│   • Egitim seti dagitimi                                │
│   • Baskasina transfer                                  │
│   • Nakde cevrilemez!                                   │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

### Odeme Entegrasyonu

```
                    ODEME YONTEMLERI
                          │
          ┌───────────────┼───────────────┐
          │               │               │
          ▼               ▼               ▼
    ┌──────────┐    ┌──────────┐    ┌──────────┐
    │  KREDI   │    │  KRIPTO  │    │  BANKA   │
    │  KARTI   │    │   PARA   │    │ HAVALE   │
    └────┬─────┘    └────┬─────┘    └────┬─────┘
         │               │               │
         ▼               ▼               ▼
    ┌──────────┐    ┌──────────┐    ┌──────────┐
    │  Stripe  │    │ CoinGate │    │  Manuel  │
    │  iyzico  │    │  BitPay  │    │  Onay    │
    │  PayTR   │    │          │    │          │
    └────┬─────┘    └────┬─────┘    └────┬─────┘
         │               │               │
         └───────────────┼───────────────┘
                         │
                         ▼
              ┌─────────────────────┐
              │   Payment Gateway   │
              │      Service        │
              └──────────┬──────────┘
                         │
                         ▼
              ┌─────────────────────┐
              │  Odeme Dogrulandı   │
              │         │           │
              │         ▼           │
              │  Siparis Guncelle   │
              │         │           │
              │         ▼           │
              │  Coin Hesapla       │
              │         │           │
              │         ▼           │
              │  Cuzdana Ekle       │
              │         │           │
              │         ▼           │
              │  Bildirim Gonder    │
              └─────────────────────┘
```

### Kripto Odeme Destegi

| Kripto Para | Sembol | Ag | Aciklama |
|-------------|--------|-----|----------|
| Tether | USDT | ERC-20, TRC-20 | Stabil coin, 1:1 USD |
| USD Coin | USDC | ERC-20 | Stabil coin, 1:1 USD |
| Bitcoin | BTC | Bitcoin | Ana kripto para |
| Ethereum | ETH | Ethereum | Akilli sozlesme destegi |

**Kripto Odeme Akisi:**

1. Kullanici kripto ile odeme secer
2. Sistem anlık kur ile TL karsiligi hesaplar
3. CoinGate/BitPay uzerinden odeme adresi olusturulur
4. Kullanici belirtilen adrese transfer yapar
5. Blockchain dogrulama beklenir (genellikle 1-6 onay)
6. Odeme onaylaninca siparis tamamlanir
7. GoodnessCoin cuzdana eklenir

### Cografi Yonlendirme Sistemi

```
┌─────────────────────────────────────────────────────────┐
│              DAGITIM HEDEF SECIMI                       │
├─────────────────────────────────────────────────────────┤
│                                                         │
│   SECENEK 1: TURKIYE                                    │
│   ┌─────────────────────────────────────┐              │
│   │  Ulke: Turkiye                      │              │
│   │    └─► Il: [81 il listesi]          │              │
│   │         └─► Ilce: [Secilen ilin     │              │
│   │                    ilceleri]        │              │
│   └─────────────────────────────────────┘              │
│                                                         │
│   SECENEK 2: ULUSLARARASI                              │
│   ┌─────────────────────────────────────┐              │
│   │  Ulke: [Ulke listesi]               │              │
│   │    └─► Bolge: [Serbest metin]       │              │
│   └─────────────────────────────────────┘              │
│                                                         │
│   SECENEK 3: SISTEME BIRAK                             │
│   ┌─────────────────────────────────────┐              │
│   │  Sistem en cok ihtiyac olan         │              │
│   │  bolgeye yonlendirir                │              │
│   └─────────────────────────────────────┘              │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

---

## Guvenlik Mimarisi

### Katmanli Guvenlik Modeli

```
┌─────────────────────────────────────────────────────────┐
│                    KATMAN 1: EDGE                       │
│                     (CloudFlare)                        │
├─────────────────────────────────────────────────────────┤
│  • DDoS Korumasi (Layer 3, 4, 7)                        │
│  • Web Application Firewall (WAF)                       │
│  • Bot Korumasi                                         │
│  • Rate Limiting                                        │
│  • SSL/TLS Sertifika Yonetimi                          │
│  • Geo-blocking (Gerekirse)                            │
│  • IP Reputation Filtreleme                            │
└─────────────────────────────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────┐
│                   KATMAN 2: NETWORK                     │
│                   (Hetzner Firewall)                    │
├─────────────────────────────────────────────────────────┤
│  • Sadece CloudFlare IP'lerinden erisim                 │
│  • SSH sadece belirli IP'lerden                         │
│  • Gereksiz portlar kapali                              │
│  • fail2ban ile brute-force korumasi                    │
└─────────────────────────────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────┐
│                  KATMAN 3: APPLICATION                  │
│                     (Laravel)                           │
├─────────────────────────────────────────────────────────┤
│  • CSRF Token korumasi                                  │
│  • XSS Filtreleme (Blade escaping)                     │
│  • SQL Injection korumasi (Eloquent ORM)               │
│  • Input validasyonu                                    │
│  • Rate limiting (API)                                  │
│  • Session guveniligi                                   │
│  • Password hashing (bcrypt)                           │
└─────────────────────────────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────┐
│                    KATMAN 4: DATA                       │
│                    (Database)                           │
├─────────────────────────────────────────────────────────┤
│  • Sifrelenmis baglanti (SSL)                          │
│  • Hassas verilerin sifrelenmesi                       │
│  • Minimum yetki prensibi                              │
│  • Duzenli yedekleme                                   │
│  • Audit logging                                        │
└─────────────────────────────────────────────────────────┘
```

### Kimlik Dogrulama ve Yetkilendirme

```
┌─────────────────────────────────────────────────────────┐
│              KULLANICI ROLLERI                          │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  SUPER ADMIN                                            │
│  └── Tum sistem erisimi                                │
│                                                         │
│  GOODNESSWALLET ADMIN                                   │
│  ├── Urun yonetimi                                      │
│  ├── Siparis yonetimi                                   │
│  ├── Odeme yonetimi                                     │
│  ├── Cuzdan yonetimi                                    │
│  └── Dagitim yonetimi                                   │
│                                                         │
│  GONULLU EGITIM ADMIN                                   │
│  ├── Talep yonetimi                                     │
│  ├── Set hazirlama                                      │
│  └── Kargo yonetimi                                     │
│                                                         │
│  MUSTERI (Customer)                                     │
│  ├── Profil yonetimi                                    │
│  ├── Siparis verme                                      │
│  ├── Cuzdan goruntuleme                                │
│  ├── Transfer yapma                                     │
│  └── Dagitim olusturma                                 │
│                                                         │
│  MISAFIR (Guest)                                        │
│  ├── Urunleri goruntuleme                              │
│  └── Egitim talebi olusturma                           │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

### Odeme Guvenligi

| Onlem | Aciklama |
|-------|----------|
| **PCI DSS Uyumlulugu** | Kredi karti bilgileri sunucuda tutulmaz, gateway uzerinden islenir |
| **3D Secure** | Tum kredi karti odemelerinde zorunlu |
| **Tokenization** | Kart bilgileri yerine token kullanilir |
| **Fraud Detection** | Supheli islem tespiti (IP, davranis analizi) |
| **Transaction Logging** | Tum islemler kayit altinda |
| **Webhook Dogrulama** | Gateway webhook imza dogrulamasi |

### Veri Koruma (KVKK/GDPR)

| Alan | Uygulama |
|------|----------|
| **Acik Riza** | Kullanici kayit ve odeme oncesi acik riza |
| **Veri Minimizasyonu** | Sadece gerekli veriler toplanir |
| **Silinme Hakki** | Kullanici hesap silme talebi |
| **Veri Tasima** | Export fonksiyonu |
| **Sifreleme** | Hassas veriler AES-256 ile sifrelenir |
| **Erisim Kaydi** | Kim, ne zaman, neye eristi |

---

## Yedekleme ve Felaket Kurtarma

### Yedekleme Stratejisi

```
┌─────────────────────────────────────────────────────────┐
│                  YEDEKLEME PLANI                        │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  GUNLUK YEDEKLEME (Her gece 03:00)                     │
│  ├── Veritabani tam yedek (MySQL dump)                 │
│  ├── Medya dosyalari (incremental)                     │
│  └── Konfigürasyon dosyalari                           │
│                                                         │
│  HAFTALIK YEDEKLEME (Pazar 04:00)                      │
│  ├── Tam sistem yedegi                                  │
│  └── 4 haftalik saklama                                │
│                                                         │
│  AYLIK YEDEKLEME (Her ayin 1'i)                        │
│  ├── Tam arsiv                                          │
│  └── 12 aylik saklama                                  │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

### Yedekleme Hedefleri

```
┌──────────────┐     ┌──────────────┐     ┌──────────────┐
│   HETZNER    │     │   HETZNER    │     │   OFFSITE    │
│   SUNUCU     │────►│  STORAGE BOX │────►│   (S3/B2)    │
│  (Birincil)  │     │  (Ikincil)   │     │  (Ucuncul)   │
└──────────────┘     └──────────────┘     └──────────────┘
     │                     │                     │
     │                     │                     │
   Canli                 Ayni DC              Farkli
   Sistem               Kopya               Lokasyon
```

### Felaket Kurtarma Plani

| Senaryo | RTO | RPO | Aksiyon |
|---------|-----|-----|---------|
| **Uygulama Hatasi** | 15 dk | 0 | Git rollback |
| **Veritabani Bozulmasi** | 1 saat | 24 saat | Backup restore |
| **Sunucu Arızasi** | 2 saat | 24 saat | Yeni sunucu + restore |
| **DC Felaketi** | 4 saat | 24 saat | Farkli DC'de kurulum |

> **RTO:** Recovery Time Objective (Kurtarma Suresi Hedefi)
> **RPO:** Recovery Point Objective (Veri Kaybi Toleransi)

### Otomatik Yedekleme Sureci

```
┌─────────────────────────────────────────────────────────┐
│                YEDEKLEME SURECI                         │
├─────────────────────────────────────────────────────────┤
│                                                         │
│   03:00  ─►  Cron job baslar                           │
│              │                                          │
│   03:01  ─►  Veritabani kilitleme (read-only)          │
│              │                                          │
│   03:02  ─►  MySQL dump olusturma                       │
│              │                                          │
│   03:05  ─►  Veritabani kilidi acma                    │
│              │                                          │
│   03:06  ─►  Dump sıkıstırma (gzip)                    │
│              │                                          │
│   03:07  ─►  Medya dosyalari rsync                     │
│              │                                          │
│   03:30  ─►  Storage Box'a transfer                    │
│              │                                          │
│   04:00  ─►  Eski yedekleri temizle (retention)        │
│              │                                          │
│   04:05  ─►  Yedek butunluk kontrolu                   │
│              │                                          │
│   04:10  ─►  Basari/hata bildirimi gonder              │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

---

## CDN ve Performans

### CloudFlare Yapilandirmasi

```
┌─────────────────────────────────────────────────────────┐
│                 CLOUDFLARE AYARLARI                     │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  DNS KAYITLARI                                          │
│  ─────────────                                          │
│  goodnesswallet.com        A    →  Hetzner IP (Proxied)│
│  www.goodnesswallet.com    CNAME → goodnesswallet.com  │
│  api.goodnesswallet.com    A    →  Hetzner IP (Proxied)│
│  admin.goodnesswallet.com  A    →  Hetzner IP (Proxied)│
│                                                         │
│  SSL/TLS                                                │
│  ───────                                                │
│  Mode: Full (Strict)                                    │
│  Min TLS Version: 1.2                                   │
│  HSTS: Enabled (max-age=31536000)                      │
│  Always Use HTTPS: On                                   │
│                                                         │
│  CACHING                                                │
│  ───────                                                │
│  Static assets: 1 ay                                    │
│  Images: 1 hafta                                        │
│  HTML: No cache (dynamic)                               │
│  API: No cache                                          │
│                                                         │
│  PAGE RULES                                             │
│  ──────────                                             │
│  /admin/*     → Security Level: High, Cache: Bypass    │
│  /api/*       → Cache: Bypass, Security Level: High    │
│  /storage/*   → Cache Level: Standard, Edge TTL: 1 ay  │
│                                                         │
│  FIREWALL RULES                                         │
│  ──────────────                                         │
│  Block: Known bad bots                                  │
│  Challenge: Suspicious IPs                              │
│  Allow: Turkiye, BAE, trusted countries                │
│                                                         │
│  RATE LIMITING                                          │
│  ─────────────                                          │
│  /api/*: 100 req/min per IP                            │
│  /login: 10 req/min per IP                             │
│  /register: 5 req/min per IP                           │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

### Performans Optimizasyonu

```
┌─────────────────────────────────────────────────────────┐
│              PERFORMANS KATMANLARI                      │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  CLOUDFLARE (Edge)                                      │
│  ├── Static asset caching                               │
│  ├── Image optimization (Polish, Mirage)               │
│  ├── Minification (HTML, CSS, JS)                      │
│  ├── Brotli compression                                │
│  └── HTTP/3 (QUIC) support                             │
│                                                         │
│  NGINX (Server)                                         │
│  ├── Gzip compression                                   │
│  ├── Static file serving                               │
│  ├── Connection pooling                                │
│  └── Keep-alive connections                            │
│                                                         │
│  LARAVEL (Application)                                  │
│  ├── Route caching                                      │
│  ├── Config caching                                     │
│  ├── View caching                                       │
│  ├── Query caching (Redis)                             │
│  └── Session caching (Redis)                           │
│                                                         │
│  REDIS (Cache)                                          │
│  ├── Database query cache                               │
│  ├── Session storage                                    │
│  ├── Queue management                                   │
│  └── Rate limiting                                     │
│                                                         │
│  MYSQL (Database)                                       │
│  ├── Query optimization                                 │
│  ├── Index optimization                                 │
│  ├── Connection pooling                                │
│  └── Query cache                                       │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

### Beklenen Performans Metrikleri

| Metrik | Hedef | Aciklama |
|--------|-------|----------|
| **TTFB** | < 200ms | Time to First Byte |
| **FCP** | < 1.5s | First Contentful Paint |
| **LCP** | < 2.5s | Largest Contentful Paint |
| **CLS** | < 0.1 | Cumulative Layout Shift |
| **Uptime** | 99.9% | Aylik kullanilabilirlik |

---

## Sunucu Mimarisi

### Tek Sunucu Yapisi (Reverse Proxy)

```
┌─────────────────────────────────────────────────────────┐
│                    HETZNER SUNUCU                       │
│                   (CCX23 veya CCX33)                    │
├─────────────────────────────────────────────────────────┤
│                                                         │
│   ┌─────────────────────────────────────────────────┐   │
│   │                    NGINX                        │   │
│   │              (Reverse Proxy)                    │   │
│   │                                                 │   │
│   │  ┌─────────────┐  ┌─────────────┐             │   │
│   │  │    :443     │  │    :443     │             │   │
│   │  │ goodness    │  │  gonullu    │             │   │
│   │  │ wallet.com  │  │ egitim.org  │             │   │
│   │  └──────┬──────┘  └──────┬──────┘             │   │
│   │         │                │                     │   │
│   │         └───────┬────────┘                     │   │
│   │                 │                              │   │
│   │                 ▼                              │   │
│   │         ┌─────────────┐                       │   │
│   │         │   :8000     │                       │   │
│   │         │  PHP-FPM    │                       │   │
│   │         │  (Laravel)  │                       │   │
│   │         └─────────────┘                       │   │
│   │                                                │   │
│   └─────────────────────────────────────────────────┘   │
│                                                         │
│   ┌──────────────┐  ┌──────────────┐  ┌────────────┐   │
│   │    MySQL     │  │    Redis     │  │ Meilisearch│   │
│   │    :3306     │  │    :6379     │  │   :7700    │   │
│   └──────────────┘  └──────────────┘  └────────────┘   │
│                                                         │
│   ┌─────────────────────────────────────────────────┐   │
│   │              SUPERVISOR                         │   │
│   │  ├── Laravel Queue Worker (x2)                 │   │
│   │  ├── Laravel Schedule                          │   │
│   │  └── Meilisearch                               │   │
│   └─────────────────────────────────────────────────┘   │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

### Yazilim Stack

| Katman | Teknoloji | Versiyon |
|--------|-----------|----------|
| **OS** | Ubuntu Server | 24.04 LTS |
| **Web Server** | Nginx | 1.24+ |
| **PHP** | PHP-FPM | 8.3 |
| **Framework** | Laravel | 12.x |
| **Admin Panel** | Filament | 3.x |
| **Database** | MySQL | 8.0 |
| **Cache** | Redis | 7.x |
| **Search** | Meilisearch | 1.x |
| **Process Manager** | Supervisor | 4.x |
| **SSL** | Let's Encrypt | (via CloudFlare) |

---

## Hetzner Maliyet Analizi

### Onerilen Sunucu Konfigürasyonu

Projenin baslangic asamasi icin **CCX23** veya buyume sonrasi **CCX33** onerilir:

| Ozellik | CCX23 | CCX33 |
|---------|-------|-------|
| **vCPU** | 4 Dedicated | 8 Dedicated |
| **RAM** | 16 GB | 32 GB |
| **Storage** | 160 GB NVMe | 240 GB NVMe |
| **Traffic** | 20 TB | 20 TB |
| **Fiyat** | ~€35/ay | ~€65/ay |

> **Not:** Dedicated vCPU, diger kullnaniclardan etkilenmez ve tutarli performans saglar.

### Aylik Maliyet Tablosu

| Hizmet | Plan | Aylik Maliyet (EUR) |
|--------|------|---------------------|
| **Cloud Server** | CCX23 (4 vCPU, 16GB RAM) | €35.00 |
| **Storage Box** | BX21 (1 TB) | €3.81 |
| **Automated Backup** | %20 sunucu fiyati | €7.00 |
| **Snapshot** | ~50 GB x €0.011/GB | €0.55 |
| **Object Storage** | 250 GB (medya) | €4.99* |
| **Floating IP** | 1 adet (opsiyonel) | €3.57 |
| | | |
| **TOPLAM (Baslangic)** | | **~€55/ay** |
| **TOPLAM (Buyume)** | CCX33 ile | **~€85/ay** |

> *Object Storage baz fiyat 1TB icin €4.99, 250GB kullanim icin pro-rata

### CloudFlare Maliyeti

| Plan | Ozellikler | Aylik Maliyet |
|------|------------|---------------|
| **Free** | Temel CDN, DDoS, SSL | $0 |
| **Pro** | WAF, Polish, Mirage | $20 |
| **Business** | Custom WAF rules, 100% uptime SLA | $200 |

> **Oneri:** Baslangic icin **Pro Plan** ($20/ay) yeterlidir.

### Yillik Toplam Maliyet Tahmini

```
┌─────────────────────────────────────────────────────────┐
│              YILLIK MALIYET OZETI                       │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  BASLANGIC SENARYOSU (Ilk 6 ay)                        │
│  ─────────────────────────────                          │
│  Hetzner (CCX23 + Storage + Backup)    €55 x 6 = €330  │
│  CloudFlare Pro                        $20 x 6 = $120  │
│  Domain (2 adet)                                 ~€30  │
│                                        ─────────────── │
│  6 AYLIK TOPLAM                              ~€480     │
│                                              (~$520)   │
│                                                         │
│  BUYUME SENARYOSU (Sonraki 6 ay)                       │
│  ───────────────────────────────                        │
│  Hetzner (CCX33 + Storage + Backup)    €85 x 6 = €510  │
│  CloudFlare Pro                        $20 x 6 = $120  │
│                                        ─────────────── │
│  6 AYLIK TOPLAM                              ~€630     │
│                                              (~$680)   │
│                                                         │
│  ═══════════════════════════════════════════════════   │
│  YILLIK TOPLAM TAHMINI                    ~€1,100      │
│                                           (~$1,200)    │
│  ═══════════════════════════════════════════════════   │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

### Ek Maliyetler (Tek Seferlik)

| Kalem | Tahmini Maliyet |
|-------|-----------------|
| Domain kaydi (2 yil) | ~€30 |
| SSL Sertifika | €0 (CloudFlare/Let's Encrypt) |
| Kurulum ucreti | €0 (Hetzner) |

### Olceklendirme Secenekleri

Trafik veya yuk arttikca:

| Seviye | Konfigurasyon | Aylik Maliyet |
|--------|---------------|---------------|
| **Seviye 1** | CCX23 (4 vCPU, 16GB) | ~€55 |
| **Seviye 2** | CCX33 (8 vCPU, 32GB) | ~€85 |
| **Seviye 3** | CCX43 (16 vCPU, 64GB) | ~€145 |
| **Seviye 4** | CCX53 (32 vCPU, 128GB) | ~€290 |

---

## Izleme ve Bakim

### Izleme Araclari

```
┌─────────────────────────────────────────────────────────┐
│                   IZLEME KATMANLARI                     │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  UPTIME MONITORING                                      │
│  ├── UptimeRobot (Ucretsiz)                            │
│  ├── Pingdom (Alternatif)                              │
│  └── CloudFlare Analytics                              │
│                                                         │
│  APPLICATION MONITORING                                 │
│  ├── Laravel Telescope (Development)                   │
│  ├── Sentry (Error tracking)                           │
│  └── Laravel Horizon (Queue monitoring)                │
│                                                         │
│  SERVER MONITORING                                      │
│  ├── Netdata (Real-time metrics)                       │
│  ├── Hetzner Cloud Console                             │
│  └── Custom health checks                              │
│                                                         │
│  LOG MANAGEMENT                                         │
│  ├── Laravel Log (daily rotation)                      │
│  ├── Nginx access/error logs                           │
│  └── MySQL slow query log                              │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

### Bakim Takvimi

| Gorev | Siklik | Aciklama |
|-------|--------|----------|
| Guvenlik guncellemeleri | Haftalik | OS ve paket guncellemeleri |
| Yedek dogrulama | Haftalik | Yedeklerin geri yuklenebilirligi |
| Log temizligi | Aylik | Eski loglarin arsivlenmesi |
| Performans analizi | Aylik | Yavas sorgular, darbogazlar |
| SSL yenileme | Otomatik | CloudFlare yonetir |
| Veritabani optimizasyonu | 3 aylik | Index analizi, tablo optimizasyonu |

### Alarm Kurallari

| Metrik | Esik | Aksiyon |
|--------|------|---------|
| CPU Usage | > 80% (5 dk) | Email + SMS |
| Memory Usage | > 85% | Email |
| Disk Usage | > 80% | Email |
| Response Time | > 2s | Email |
| Error Rate | > 1% | Email + SMS |
| Downtime | > 1 dk | Email + SMS |

---

## Sonuc ve Oneriler

### NextCMS v2 Uygunlugu

**EVET, NextCMS v2 bu proje icin uygundur.** Mevcut modüler yapi (HealthTourism ornegi) sayesinde:

- ✅ GoodnessWallet modulu bagimsiz olarak eklenebilir
- ✅ GonulluEgitim modulu bagimsiz olarak eklenebilir
- ✅ Mevcut kullanici/rol sistemi kullanilabilir
- ✅ Medya yonetimi hazir
- ✅ Form sistemi hazir
- ✅ Coklu dil destegi mevcut

### Gelistirilmesi Gereken Alanlar

| Alan | Oncelik | Zorluk |
|------|---------|--------|
| Odeme entegrasyonu (Stripe/iyzico) | Kritik | Orta |
| Kripto odeme (CoinGate) | Kritik | Orta |
| GoodnessCoin cuzdan sistemi | Kritik | Orta |
| E-ticaret (urun/siparis) | Kritik | Yuksek |
| Turkiye il/ilce veritabani | Yuksek | Dusuk |
| Musteri paneli (frontend) | Yuksek | Orta |
| Kargo entegrasyonu | Orta | Dusuk |

### Sonraki Adimlar

1. **Faz 1:** Geography modulu ve il/ilce verisi
2. **Faz 2:** GoodnessWallet temel yapisi (urun, siparis)
3. **Faz 3:** Odeme entegrasyonu
4. **Faz 4:** Cuzdan ve coin sistemi
5. **Faz 5:** GonulluEgitim modulu
6. **Faz 6:** Musteri paneli
7. **Faz 7:** Test ve optimizasyon
8. **Faz 8:** Canli yayina alma

---

**Kaynaklar:**
- [Hetzner Cloud Pricing](https://www.hetzner.com/cloud)
- [Hetzner Storage Box](https://www.hetzner.com/storage/storage-box/)
- [CloudFlare Plans](https://www.cloudflare.com/plans/)
- [Hetzner Documentation](https://docs.hetzner.com/)

---

*Bu belge NextCMS v2 icin Goodness Cycle Dynamics projesinin teknik mimarisini tanimlar.*
*Versiyon: 2.0 | Tarih: 15 Aralik 2025*

---

## Kurulum ve Calistirma (Docker)

Bu projeyi baska bir bilgisayarda calistirmak icin asagidaki adimlari izleyebilirsiniz.

### On Gereksinimler
- Git
- Docker ve Docker Compose

### Kurulum Adimlari

1.  **Projeyi Indirin:**
    ```bash
    git clone https://github.com/demirhanozdemir032-del/Goodness-Wallet.git
    cd Goodness-Wallet
    ```

2.  **Docker ile Baslatin:**
    ```bash
    docker-compose up -d --build
    ```

3.  **Veritabanini Yukleyin:**
    Veritabani yedegini (`database_dump.sql`) Docker konteynerine yuklemek icin:
    ```bash
    docker exec -i cntr-db mysql -u wordpress -pwordpress wordpress < database_dump.sql
    ```
    *(Not: `cntr-db` konteyner adi calismiyorsa `docker ps` komutu ile calisan veritabani konteynerinin adini (orn: `goodness-wallet-db-1`) bulun ve komutu guncelleyin.)*

### Sorun Giderme
- Eger veritabani baglantisi hatasi alirsaniz, `docker-compose.yml` dosyasindaki veritabani bilgilerini kontrol edin.
- WordPress admin paneline `http://localhost:8000/wp-admin` adresinden erisebilirsiniz. User/Pass: `admin` / `password` (veya veritabanindaki mevcut sifre).
