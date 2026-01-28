<?php
/**
 * Goodness Wallet Theme Customizer
 *
 * @package nextcore
 */

if (!function_exists('gw_customize_register')) {
	function gw_customize_register($wp_customize)
	{
		// ==============================================
		// PANEL: Homepage Settings
		// ==============================================
		$wp_customize->add_panel('gw_homepage_panel', array(
			'title' => __('Anasayfa Ayarları', 'nextcore'),
			'description' => __('Anasayfa bölümlerini buradan yönetin.', 'nextcore'),
			'priority' => 20,
		));

		// ----------------------------------------------
		// SECTION: Hero Area
		// ----------------------------------------------
		$wp_customize->add_section('gw_hero_section', array(
			'title' => __('Hero Bölümü', 'nextcore'),
			'panel' => 'gw_homepage_panel',
		));

		// Hero Title
		$wp_customize->add_setting('gw_hero_title', array(
			'default' => 'Her İşlemle İyiliği Güçlendirin',
			'sanitize_callback' => 'sanitize_text_field',
		));
		$wp_customize->add_control('gw_hero_title', array(
			'label' => __('Başlık', 'nextcore'),
			'section' => 'gw_hero_section',
			'type' => 'text',
		));

		// Hero Subtitle
		$wp_customize->add_setting('gw_hero_subtitle', array(
			'default' => 'Alışverişi sosyal etkiye dönüştüren topluluğa katılın. Goodness Coin kazanın ve eğitimi destekleyin.',
			'sanitize_callback' => 'sanitize_textarea_field',
		));
		$wp_customize->add_control('gw_hero_subtitle', array(
			'label' => __('Alt Başlık', 'nextcore'),
			'section' => 'gw_hero_section',
			'type' => 'textarea',
		));

		// Hero Button Text
		$wp_customize->add_setting('gw_hero_btn_text', array(
			'default' => 'Harekete Katılın',
			'sanitize_callback' => 'sanitize_text_field',
		));
		$wp_customize->add_control('gw_hero_btn_text', array(
			'label' => __('Buton Metni', 'nextcore'),
			'section' => 'gw_hero_section',
			'type' => 'text',
		));

		// Hero Button Link
		$wp_customize->add_setting('gw_hero_btn_url', array(
			'default' => '#',
			'sanitize_callback' => 'esc_url_raw',
		));
		$wp_customize->add_control('gw_hero_btn_url', array(
			'label' => __('Buton Linki', 'nextcore'),
			'section' => 'gw_hero_section',
			'type' => 'url',
		));

		// Hero Image
		$wp_customize->add_setting('gw_hero_image', array(
			'default' => '',
			'sanitize_callback' => 'esc_url_raw',
		));
		$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'gw_hero_image', array(
			'label' => __('Hero Görseli (Sağ Taraf)', 'nextcore'),
			'section' => 'gw_hero_section',
		)));

		// ----------------------------------------------
		// SECTION: Impact Stats
		// ----------------------------------------------
		$wp_customize->add_section('gw_stats_section', array(
			'title' => __('Etki İstatistikleri', 'nextcore'),
			'panel' => 'gw_homepage_panel',
		));

		// Stat 1
		$wp_customize->add_setting('gw_stat_1_number', array('default' => '50K+', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_stat_1_number', array('label' => 'İstatistik 1 Sayı', 'section' => 'gw_stats_section', 'type' => 'text'));
		$wp_customize->add_setting('gw_stat_1_label', array('default' => 'Topluluk Üyesi', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_stat_1_label', array('label' => 'İstatistik 1 Etiket', 'section' => 'gw_stats_section', 'type' => 'text'));

		// Stat 2
		$wp_customize->add_setting('gw_stat_2_number', array('default' => '1.2M', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_stat_2_number', array('label' => 'İstatistik 2 Sayı', 'section' => 'gw_stats_section', 'type' => 'text'));
		$wp_customize->add_setting('gw_stat_2_label', array('default' => 'Eğitime Bağış', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_stat_2_label', array('label' => 'İstatistik 2 Etiket', 'section' => 'gw_stats_section', 'type' => 'text'));

		// Stat 3
		$wp_customize->add_setting('gw_stat_3_number', array('default' => '7/24', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_stat_3_number', array('label' => 'İstatistik 3 Sayı', 'section' => 'gw_stats_section', 'type' => 'text'));
		$wp_customize->add_setting('gw_stat_3_label', array('default' => 'Destek', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_stat_3_label', array('label' => 'İstatistik 3 Etiket', 'section' => 'gw_stats_section', 'type' => 'text'));

		// ----------------------------------------------
		// SECTION: How It Works (The Goodness Cycle)
		// ----------------------------------------------
		$wp_customize->add_section('gw_hiw_section', array(
			'title' => __('Nasıl Çalışır', 'nextcore'),
			'panel' => 'gw_homepage_panel',
		));

		// Section Title & Subtitle
		$wp_customize->add_setting('gw_hiw_badge', array('default' => 'Basit & Şeffaf', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_hiw_badge', array('label' => 'Rozet Metni', 'section' => 'gw_hiw_section', 'type' => 'text'));

		$wp_customize->add_setting('gw_hiw_title', array('default' => 'İyilik Döngüsü', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_hiw_title', array('label' => 'Bölüm Başlığı', 'section' => 'gw_hiw_section', 'type' => 'text'));

		$wp_customize->add_setting('gw_hiw_subtitle', array('default' => 'Alışverişinizi anlamlı bir etkiye dönüştürmek için üç basit adım. Her satın alma pozitif bir değişim dalgası başlatır.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_hiw_subtitle', array('label' => 'Bölüm Alt Başlığı', 'section' => 'gw_hiw_section', 'type' => 'textarea'));

		// Step 1
		$wp_customize->add_setting('gw_hiw_step1_title', array('default' => 'Benzersiz Ürünler Alın', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_hiw_step1_title', array('label' => '1. Adım Başlık', 'section' => 'gw_hiw_section', 'type' => 'text'));
		$wp_customize->add_setting('gw_hiw_step1_desc', array('default' => 'Özenle seçilmiş vintage hazineleri, lüks parçaları ve benzersiz buluşları keşfedin. Her ürünün bir hikayesi ve amacı vardır.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_hiw_step1_desc', array('label' => '1. Adım Açıklama', 'section' => 'gw_hiw_section', 'type' => 'textarea'));

		// Step 2
		$wp_customize->add_setting('gw_hiw_step2_title', array('default' => 'GoodnessCoin Kazanın', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_hiw_step2_title', array('label' => '2. Adım Başlık', 'section' => 'gw_hiw_section', 'type' => 'text'));
		$wp_customize->add_setting('gw_hiw_step2_desc', array('default' => 'Her satın alımda GNC jetonları ile ödüllendirin. Her işlemle iyilik bakiyenizin büyümesini izleyin.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_hiw_step2_desc', array('label' => '2. Adım Açıklama', 'section' => 'gw_hiw_section', 'type' => 'textarea'));

		// Step 3
		$wp_customize->add_setting('gw_hiw_step3_title', array('default' => 'Eğitimi Güçlendirin', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_hiw_step3_title', array('label' => '3. Adım Başlık', 'section' => 'gw_hiw_section', 'type' => 'text'));
		$wp_customize->add_setting('gw_hiw_step3_desc', array('default' => 'Jetonlarınızı ihtiyacı olan öğrencilere eğitim setleri göndermek için harcayın. Cömertliğinizin doğrudan etkisini görün.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_hiw_step3_desc', array('label' => '3. Adım Açıklama', 'section' => 'gw_hiw_section', 'type' => 'textarea'));

		// CTA Link
		$wp_customize->add_setting('gw_hiw_link_text', array('default' => 'Nasıl çalıştığı hakkında daha fazla bilgi edinin', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_hiw_link_text', array('label' => 'Link Metni', 'section' => 'gw_hiw_section', 'type' => 'text'));
		$wp_customize->add_setting('gw_hiw_link_url', array('default' => '#', 'sanitize_callback' => 'esc_url_raw'));
		$wp_customize->add_control('gw_hiw_link_url', array('label' => 'Link URL', 'section' => 'gw_hiw_section', 'type' => 'url'));

		// ----------------------------------------------
		// SECTION: Featured Collection
		// ----------------------------------------------
		$wp_customize->add_section('gw_featured_section', array(
			'title' => __('Öne Çıkan Koleksiyon', 'nextcore'),
			'panel' => 'gw_homepage_panel',
		));

		$wp_customize->add_setting('gw_featured_badge', array('default' => 'Öne Çıkan Koleksiyon', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_featured_badge', array('label' => 'Rozet Metni', 'section' => 'gw_featured_section', 'type' => 'text'));

		$wp_customize->add_setting('gw_featured_title', array('default' => 'İyilik İçin Hazineler', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_featured_title', array('label' => 'Bölüm Başlığı', 'section' => 'gw_featured_section', 'type' => 'text'));

		$wp_customize->add_setting('gw_featured_subtitle', array('default' => 'Her satın alma bilgi tohumları eker. Özenle seçilmiş benzersiz ürün seçkimizi keşfedin.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_featured_subtitle', array('label' => 'Bölüm Alt Başlığı', 'section' => 'gw_featured_section', 'type' => 'textarea'));

		$wp_customize->add_setting('gw_featured_btn_text', array('default' => 'Tüm Ürünleri Gör', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_featured_btn_text', array('label' => 'Buton Metni', 'section' => 'gw_featured_section', 'type' => 'text'));

		$wp_customize->add_setting('gw_featured_count', array('default' => 4, 'sanitize_callback' => 'absint'));
		$wp_customize->add_control('gw_featured_count', array('label' => 'Gösterilecek Ürün Sayısı', 'section' => 'gw_featured_section', 'type' => 'number', 'input_attrs' => array('min' => 1, 'max' => 12)));

		// ----------------------------------------------
		// SECTION: Live Impact Board
		// ----------------------------------------------
		$wp_customize->add_section('gw_impact_section', array(
			'title' => __('Canlı Etki Panosu', 'nextcore'),
			'panel' => 'gw_homepage_panel',
		));

		$wp_customize->add_setting('gw_impact_badge', array('default' => 'Canlı Güncellemeler', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_badge', array('label' => 'Rozet Metni', 'section' => 'gw_impact_section', 'type' => 'text'));

		$wp_customize->add_setting('gw_impact_title', array('default' => 'Canlı Etki Panosu', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_title', array('label' => 'Bölüm Başlığı', 'section' => 'gw_impact_section', 'type' => 'text'));

		$wp_customize->add_setting('gw_impact_subtitle', array('default' => 'Gerçek zamanlı şeffaflık. Her sayı gerçek bir hikayeyi, gerçek bir öğrenciyi, gerçek bir değişimi temsil eder.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_impact_subtitle', array('label' => 'Bölüm Alt Başlığı', 'section' => 'gw_impact_section', 'type' => 'textarea'));

		// Weekly stats
		$wp_customize->add_setting('gw_impact_stat1_week', array('default' => 'bu hafta +234', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_stat1_week', array('label' => 'İstatistik 1 Haftalık', 'section' => 'gw_impact_section', 'type' => 'text'));
		$wp_customize->add_setting('gw_impact_stat2_week', array('default' => 'bu hafta +89', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_stat2_week', array('label' => 'İstatistik 2 Haftalık', 'section' => 'gw_impact_section', 'type' => 'text'));
		$wp_customize->add_setting('gw_impact_stat3_week', array('default' => 'bu hafta +1,847', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_stat3_week', array('label' => 'İstatistik 3 Haftalık', 'section' => 'gw_impact_section', 'type' => 'text'));

		// CTA Button
		$wp_customize->add_setting('gw_impact_btn_text', array('default' => 'Tam Şeffaflık Raporunu Görüntüle', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_btn_text', array('label' => 'Buton Metni', 'section' => 'gw_impact_section', 'type' => 'text'));
		$wp_customize->add_setting('gw_impact_btn_url', array('default' => '#', 'sanitize_callback' => 'esc_url_raw'));
		$wp_customize->add_control('gw_impact_btn_url', array('label' => 'Buton URL', 'section' => 'gw_impact_section', 'type' => 'url'));

		// ----------------------------------------------
		// SECTION: Academy Spotlight
		// ----------------------------------------------
		$wp_customize->add_section('gw_academy_section', array(
			'title' => __('Akademi Vitrini', 'nextcore'),
			'panel' => 'gw_homepage_panel',
		));

		$wp_customize->add_setting('gw_academy_badge', array('default' => 'Akademi Vitrini', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_badge', array('label' => 'Rozet Metni', 'section' => 'gw_academy_section', 'type' => 'text'));

		$wp_customize->add_setting('gw_academy_title', array('default' => 'Geleceğin Liderleriyle Tanışın', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_title', array('label' => 'Bölüm Başlığı', 'section' => 'gw_academy_section', 'type' => 'text'));

		$wp_customize->add_setting('gw_academy_para1', array('default' => 'Satın alımlarınız Ankara\'daki İyilik İlkokulu için Bilim Seti\'ni finanse etti. 32 öğrencinin artık kimya, fizik ve biyolojiyi keşfetmek için uygulamalı araçları var.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_academy_para1', array('label' => 'Paragraf 1', 'section' => 'gw_academy_section', 'type' => 'textarea'));

		$wp_customize->add_setting('gw_academy_para2', array('default' => 'Gönüllü Eğitim Akademimiz aracılığıyla, eğitimli mentorlar bu okulları her ay ziyaret ediyor ve bağışlanan malzemeleri hayat değiştiren öğrenme deneyimlerine dönüştürüyor.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_academy_para2', array('label' => 'Paragraf 2', 'section' => 'gw_academy_section', 'type' => 'textarea'));

		// Quote
		$wp_customize->add_setting('gw_academy_quote', array('default' => 'Mikroskobu ilk gördüğümde bilim insanı olmak istediğimi anladım. Bize inandığınız için teşekkür ederim.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_academy_quote', array('label' => 'Alıntı Metni', 'section' => 'gw_academy_section', 'type' => 'textarea'));

		$wp_customize->add_setting('gw_academy_quote_name', array('default' => 'Elif, 11 Yaşında', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_quote_name', array('label' => 'Alıntı Sahibi', 'section' => 'gw_academy_section', 'type' => 'text'));

		$wp_customize->add_setting('gw_academy_quote_school', array('default' => 'İyilik İlkokulu, Ankara', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_quote_school', array('label' => 'Alıntı Okul', 'section' => 'gw_academy_section', 'type' => 'text'));

		// Buttons
		$wp_customize->add_setting('gw_academy_btn1_text', array('default' => 'Gönüllü Akademisini Ziyaret Et', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_btn1_text', array('label' => 'Buton 1 Metni', 'section' => 'gw_academy_section', 'type' => 'text'));
		$wp_customize->add_setting('gw_academy_btn1_url', array('default' => '#', 'sanitize_callback' => 'esc_url_raw'));
		$wp_customize->add_control('gw_academy_btn1_url', array('label' => 'Buton 1 URL', 'section' => 'gw_academy_section', 'type' => 'url'));

		$wp_customize->add_setting('gw_academy_btn2_text', array('default' => 'Daha Fazla Hikaye Oku', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_btn2_text', array('label' => 'Buton 2 Metni', 'section' => 'gw_academy_section', 'type' => 'text'));
		$wp_customize->add_setting('gw_academy_btn2_url', array('default' => '#', 'sanitize_callback' => 'esc_url_raw'));
		$wp_customize->add_control('gw_academy_btn2_url', array('label' => 'Buton 2 URL', 'section' => 'gw_academy_section', 'type' => 'url'));

		// ==============================================
		// PANEL: About Us Page
		// ==============================================
		$wp_customize->add_panel('gw_about_panel', array(
			'title' => __('Hakkımızda Sayfası', 'nextcore'),
			'description' => __('Hakkımızda sayfası içeriğini yönetin.', 'nextcore'),
			'priority' => 21,
		));

		// --- SECTION: About Hero ---
		$wp_customize->add_section('gw_about_hero', array('title' => __('Hero Bölümü', 'nextcore'), 'panel' => 'gw_about_panel'));

		$wp_customize->add_setting('gw_about_hero_label', array('default' => 'Hikayemiz', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_hero_label', array('label' => 'Etiket', 'section' => 'gw_about_hero', 'type' => 'text'));

		$wp_customize->add_setting('gw_about_hero_title', array('default' => 'İyilik Üzerine Kurulu, Amaçla Güçlenen', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_hero_title', array('label' => 'Başlık', 'section' => 'gw_about_hero', 'type' => 'text'));

		$wp_customize->add_setting('gw_about_hero_subtitle', array('default' => 'Her işlemin bir dönüşüme dönüştüğü yer. Basit ve derinden insani.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_about_hero_subtitle', array('label' => 'Alt Başlık', 'section' => 'gw_about_hero', 'type' => 'textarea'));

		$wp_customize->add_setting('gw_about_manifesto', array('default' => 'Sadece bir cüzdan yapmadık. İyilik ile etki arasında bir köprü kurduk.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_about_manifesto', array('label' => 'Manifesto Alıntısı', 'section' => 'gw_about_hero', 'type' => 'textarea'));

		$wp_customize->add_setting('gw_about_founded', array('default' => 'Kuruluş 2023', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_founded', array('label' => 'Kuruluş Yılı', 'section' => 'gw_about_hero', 'type' => 'text'));

		// --- SECTION: About Mission ---
		$wp_customize->add_section('gw_about_mission', array('title' => __('Misyon Bölümü', 'nextcore'), 'panel' => 'gw_about_panel'));

		$wp_customize->add_setting('gw_about_mission_title', array('default' => 'Şeffaflığa inanıyoruz.', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_mission_title', array('label' => 'Başlık', 'section' => 'gw_about_mission', 'type' => 'text'));

		$wp_customize->add_setting('gw_about_mission_para1', array('default' => 'Hayırseverlik bağışlarının genellikle kara kutularda kaybolduğu bir dünyada, biz farklı bir yol seçtik.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_about_mission_para1', array('label' => 'Paragraf 1', 'section' => 'gw_about_mission', 'type' => 'textarea'));

		$wp_customize->add_setting('gw_about_mission_para2', array('default' => 'İnsanlar paralarının tam olarak nereye gittiğini gördüklerinde, bir şeyler değişir. Daha çok verirler. Daha çok güvenirler.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_about_mission_para2', array('label' => 'Paragraf 2', 'section' => 'gw_about_mission', 'type' => 'textarea'));

		$wp_customize->add_setting('gw_about_stat1_num', array('default' => '%100', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_stat1_num', array('label' => 'İstatistik 1 Sayı', 'section' => 'gw_about_mission', 'type' => 'text'));
		$wp_customize->add_setting('gw_about_stat1_label', array('default' => 'Şeffaflık', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_stat1_label', array('label' => 'İstatistik 1 Etiket', 'section' => 'gw_about_mission', 'type' => 'text'));

		$wp_customize->add_setting('gw_about_stat2_num', array('default' => '12K+', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_stat2_num', array('label' => 'İstatistik 2 Sayı', 'section' => 'gw_about_mission', 'type' => 'text'));
		$wp_customize->add_setting('gw_about_stat2_label', array('default' => 'Öğrenci', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_stat2_label', array('label' => 'İstatistik 2 Etiket', 'section' => 'gw_about_mission', 'type' => 'text'));

		$wp_customize->add_setting('gw_about_stat3_num', array('default' => '47', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_stat3_num', array('label' => 'İstatistik 3 Sayı', 'section' => 'gw_about_mission', 'type' => 'text'));
		$wp_customize->add_setting('gw_about_stat3_label', array('default' => 'Şehir', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_stat3_label', array('label' => 'İstatistik 3 Etiket', 'section' => 'gw_about_mission', 'type' => 'text'));

		// --- SECTION: About Values ---
		$wp_customize->add_section('gw_about_values', array('title' => __('Değerler Bölümü', 'nextcore'), 'panel' => 'gw_about_panel'));

		$wp_customize->add_setting('gw_about_values_title', array('default' => 'Bizi Ne Harekete Geçirir?', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_values_title', array('label' => 'Bölüm Başlığı', 'section' => 'gw_about_values', 'type' => 'text'));

		$wp_customize->add_setting('gw_about_value1_title', array('default' => 'Radikal Şeffaflık', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_value1_title', array('label' => 'Değer 1 Başlık', 'section' => 'gw_about_values', 'type' => 'text'));
		$wp_customize->add_setting('gw_about_value1_desc', array('default' => 'Her jeton, her işlem, her etki — tamamen izlenebilir.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_about_value1_desc', array('label' => 'Değer 1 Açıklama', 'section' => 'gw_about_values', 'type' => 'textarea'));

		$wp_customize->add_setting('gw_about_value2_title', array('default' => 'Önce Eğitim', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_value2_title', array('label' => 'Değer 2 Başlık', 'section' => 'gw_about_values', 'type' => 'text'));
		$wp_customize->add_setting('gw_about_value2_desc', array('default' => 'Eğitimin değişim için en güçlü araç olduğuna inanıyoruz.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_about_value2_desc', array('label' => 'Değer 2 Açıklama', 'section' => 'gw_about_values', 'type' => 'textarea'));

		$wp_customize->add_setting('gw_about_value3_title', array('default' => 'Topluluk Gücü', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_value3_title', array('label' => 'Değer 3 Başlık', 'section' => 'gw_about_values', 'type' => 'text'));
		$wp_customize->add_setting('gw_about_value3_desc', array('default' => 'Birlikte, küçük eylemler devasa etki dalgaları yaratır.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_about_value3_desc', array('label' => 'Değer 3 Açıklama', 'section' => 'gw_about_values', 'type' => 'textarea'));

		// --- SECTION: About CTA ---
		$wp_customize->add_section('gw_about_cta', array('title' => __('CTA Bölümü', 'nextcore'), 'panel' => 'gw_about_panel'));

		$wp_customize->add_setting('gw_about_cta_title', array('default' => 'Etki Yaratmaya Hazır mı?', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_cta_title', array('label' => 'Başlık', 'section' => 'gw_about_cta', 'type' => 'text'));
		$wp_customize->add_setting('gw_about_cta_subtitle', array('default' => 'Pozitif değişim yaratan binlerce kişiye katılın.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_about_cta_subtitle', array('label' => 'Alt Başlık', 'section' => 'gw_about_cta', 'type' => 'textarea'));
		$wp_customize->add_setting('gw_about_cta_btn_text', array('default' => 'Harekete Katılın', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_about_cta_btn_text', array('label' => 'Buton Metni', 'section' => 'gw_about_cta', 'type' => 'text'));
		$wp_customize->add_setting('gw_about_cta_btn_url', array('default' => '#', 'sanitize_callback' => 'esc_url_raw'));
		$wp_customize->add_control('gw_about_cta_btn_url', array('label' => 'Buton URL', 'section' => 'gw_about_cta', 'type' => 'url'));

		// ==============================================
		// PANEL: Our Impact Page
		// ==============================================
		$wp_customize->add_panel('gw_impact_panel', array(
			'title' => __('Etkimiz Sayfası', 'nextcore'),
			'description' => __('Etkimiz sayfası içeriğini yönetin.', 'nextcore'),
			'priority' => 22,
		));

		// --- SECTION: Impact Hero ---
		$wp_customize->add_section('gw_impact_hero', array('title' => __('Hero Bölümü', 'nextcore'), 'panel' => 'gw_impact_panel'));

		$wp_customize->add_setting('gw_impact_hero_badge', array('default' => 'Canlı Etki Verileri', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_hero_badge', array('label' => 'Rozet', 'section' => 'gw_impact_hero', 'type' => 'text'));

		$wp_customize->add_setting('gw_impact_hero_title', array('default' => 'Gerçek Zamanlı Etki', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_hero_title', array('label' => 'Başlık', 'section' => 'gw_impact_hero', 'type' => 'text'));

		$wp_customize->add_setting('gw_impact_hero_subtitle', array('default' => 'GoodnessWallet topluluğu olarak eğitime erişimi dönüştürüyoruz.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_impact_hero_subtitle', array('label' => 'Alt Başlık', 'section' => 'gw_impact_hero', 'type' => 'textarea'));

		// Counter 1
		$wp_customize->add_setting('gw_impact_counter1_num', array('default' => '12,847', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_counter1_num', array('label' => 'Sayaç 1 Sayı', 'section' => 'gw_impact_hero', 'type' => 'text'));
		$wp_customize->add_setting('gw_impact_counter1_label', array('default' => 'Eğitim Seti', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_counter1_label', array('label' => 'Sayaç 1 Etiket', 'section' => 'gw_impact_hero', 'type' => 'text'));
		$wp_customize->add_setting('gw_impact_counter1_week', array('default' => 'bu hafta +234', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_counter1_week', array('label' => 'Sayaç 1 Haftalık', 'section' => 'gw_impact_hero', 'type' => 'text'));

		// Counter 2
		$wp_customize->add_setting('gw_impact_counter2_num', array('default' => '8,432', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_counter2_num', array('label' => 'Sayaç 2 Sayı', 'section' => 'gw_impact_hero', 'type' => 'text'));
		$wp_customize->add_setting('gw_impact_counter2_label', array('default' => 'Öğrenci', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_counter2_label', array('label' => 'Sayaç 2 Etiket', 'section' => 'gw_impact_hero', 'type' => 'text'));
		$wp_customize->add_setting('gw_impact_counter2_week', array('default' => 'bu hafta +89', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_counter2_week', array('label' => 'Sayaç 2 Haftalık', 'section' => 'gw_impact_hero', 'type' => 'text'));

		// Counter 3
		$wp_customize->add_setting('gw_impact_counter3_num', array('default' => '47,250,000', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_counter3_num', array('label' => 'Sayaç 3 Sayı', 'section' => 'gw_impact_hero', 'type' => 'text'));
		$wp_customize->add_setting('gw_impact_counter3_label', array('default' => 'GNC Üretildi', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_counter3_label', array('label' => 'Sayaç 3 Etiket', 'section' => 'gw_impact_hero', 'type' => 'text'));
		$wp_customize->add_setting('gw_impact_counter3_info', array('default' => '≈ ₺165M değerinde', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_counter3_info', array('label' => 'Sayaç 3 Bilgi', 'section' => 'gw_impact_hero', 'type' => 'text'));

		// --- SECTION: Impact Ledger ---
		$wp_customize->add_section('gw_impact_ledger', array('title' => __('Şeffaflık Defteri', 'nextcore'), 'panel' => 'gw_impact_panel'));

		$wp_customize->add_setting('gw_impact_ledger_badge', array('default' => 'Şeffaflık Defteri', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_ledger_badge', array('label' => 'Rozet', 'section' => 'gw_impact_ledger', 'type' => 'text'));

		$wp_customize->add_setting('gw_impact_ledger_title', array('default' => 'Her İşlem İzlenebilir', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_ledger_title', array('label' => 'Başlık', 'section' => 'gw_impact_ledger', 'type' => 'text'));

		$wp_customize->add_setting('gw_impact_ledger_subtitle', array('default' => 'Her işlem, her bağış, her etki — tamamen izlenebilir.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_impact_ledger_subtitle', array('label' => 'Alt Başlık', 'section' => 'gw_impact_ledger', 'type' => 'textarea'));

		// --- SECTION: Impact CTA ---
		$wp_customize->add_section('gw_impact_cta', array('title' => __('CTA Bölümü', 'nextcore'), 'panel' => 'gw_impact_panel'));

		$wp_customize->add_setting('gw_impact_cta_title', array('default' => 'Etkiye Katılın', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_cta_title', array('label' => 'Başlık', 'section' => 'gw_impact_cta', 'type' => 'text'));
		$wp_customize->add_setting('gw_impact_cta_subtitle', array('default' => 'Her alışveriş bir fark yaratır.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_impact_cta_subtitle', array('label' => 'Alt Başlık', 'section' => 'gw_impact_cta', 'type' => 'textarea'));
		$wp_customize->add_setting('gw_impact_cta_btn1_text', array('default' => 'Alışverişe Başla', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_cta_btn1_text', array('label' => 'Buton 1 Metni', 'section' => 'gw_impact_cta', 'type' => 'text'));
		$wp_customize->add_setting('gw_impact_cta_btn2_text', array('default' => 'Gönüllü Ol', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_impact_cta_btn2_text', array('label' => 'Buton 2 Metni', 'section' => 'gw_impact_cta', 'type' => 'text'));

		// ==============================================
		// PANEL: Contact Page
		// ==============================================
		$wp_customize->add_panel('gw_contact_panel', array(
			'title' => __('İletişim Sayfası', 'nextcore'),
			'description' => __('İletişim sayfası içeriğini yönetin.', 'nextcore'),
			'priority' => 24,
		));

		// --- SECTION: Contact Hero ---
		$wp_customize->add_section('gw_contact_hero', array('title' => __('Hero Bölümü', 'nextcore'), 'panel' => 'gw_contact_panel'));

		$wp_customize->add_setting('gw_contact_hero_title', array('default' => 'İletişime Geçin', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_contact_hero_title', array('label' => 'Başlık', 'section' => 'gw_contact_hero', 'type' => 'text'));

		$wp_customize->add_setting('gw_contact_hero_subtitle', array('default' => 'Etkiniz hakkında sorularınız mı var? Mentor olmak ister misiniz? Sizden haber almayı çok isteriz.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_contact_hero_subtitle', array('label' => 'Alt Başlık', 'section' => 'gw_contact_hero', 'type' => 'textarea'));

		// --- SECTION: Contact Cards ---
		$wp_customize->add_section('gw_contact_cards', array('title' => __('İletişim Kartları', 'nextcore'), 'panel' => 'gw_contact_panel'));

		$wp_customize->add_setting('gw_contact_card1_title', array('default' => 'Genel Sorular', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_contact_card1_title', array('label' => 'Kart 1 Başlık', 'section' => 'gw_contact_cards', 'type' => 'text'));
		$wp_customize->add_setting('gw_contact_card1_email', array('default' => 'merhaba@goodnesswallet.com', 'sanitize_callback' => 'sanitize_email'));
		$wp_customize->add_control('gw_contact_card1_email', array('label' => 'Kart 1 E-posta', 'section' => 'gw_contact_cards', 'type' => 'email'));

		$wp_customize->add_setting('gw_contact_card2_title', array('default' => '7/24 Destek', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_contact_card2_title', array('label' => 'Kart 2 Başlık', 'section' => 'gw_contact_cards', 'type' => 'text'));

		$wp_customize->add_setting('gw_contact_card3_title', array('default' => 'Bizi Ziyaret Edin', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_contact_card3_title', array('label' => 'Kart 3 Başlık', 'section' => 'gw_contact_cards', 'type' => 'text'));
		$wp_customize->add_setting('gw_contact_card3_address', array('default' => 'Levent Mahallesi, Büyükdere Cad. No:185, 34394 İstanbul, Türkiye', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_contact_card3_address', array('label' => 'Kart 3 Adres', 'section' => 'gw_contact_cards', 'type' => 'textarea'));

		// --- SECTION: Contact Form ---
		$wp_customize->add_section('gw_contact_form', array('title' => __('Form Bölümü', 'nextcore'), 'panel' => 'gw_contact_panel'));

		$wp_customize->add_setting('gw_contact_form_title', array('default' => 'Bize mesaj gönderin', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_contact_form_title', array('label' => 'Başlık', 'section' => 'gw_contact_form', 'type' => 'text'));
		$wp_customize->add_setting('gw_contact_form_subtitle', array('default' => 'Genellikle 24 saat içinde yanıt veriyoruz.', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_contact_form_subtitle', array('label' => 'Alt Başlık', 'section' => 'gw_contact_form', 'type' => 'text'));

		// ==============================================
		// PANEL: Volunteer Academy Page
		// ==============================================
		$wp_customize->add_panel('gw_academy_pg_panel', array(
			'title' => __('Gönüllü Akademisi Sayfası', 'nextcore'),
			'description' => __('Gönüllü Akademisi sayfası içeriğini yönetin.', 'nextcore'),
			'priority' => 23,
		));

		// --- SECTION: Academy Hero ---
		$wp_customize->add_section('gw_academy_pg_hero', array('title' => __('Hero Bölümü', 'nextcore'), 'panel' => 'gw_academy_pg_panel'));

		$wp_customize->add_setting('gw_academy_pg_hero_badge', array('default' => 'Gönüllü Akademisi', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_hero_badge', array('label' => 'Rozet', 'section' => 'gw_academy_pg_hero', 'type' => 'text'));

		$wp_customize->add_setting('gw_academy_pg_hero_title', array('default' => 'Bilginle Gelecek Yarat', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_hero_title', array('label' => 'Başlık', 'section' => 'gw_academy_pg_hero', 'type' => 'text'));

		$wp_customize->add_setting('gw_academy_pg_hero_subtitle', array('default' => 'Uzmanlığını paylaş, bir öğrencinin hayatını dönüştür. Türkiye genelindeki okullara mentorluk yaparak eğitime katkıda bulun.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_academy_pg_hero_subtitle', array('label' => 'Alt Başlık', 'section' => 'gw_academy_pg_hero', 'type' => 'textarea'));

		$wp_customize->add_setting('gw_academy_pg_btn1_text', array('default' => 'Başvuru Yap', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_btn1_text', array('label' => 'Buton 1 Metni', 'section' => 'gw_academy_pg_hero', 'type' => 'text'));

		$wp_customize->add_setting('gw_academy_pg_btn2_text', array('default' => 'Daha Fazla Bilgi', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_btn2_text', array('label' => 'Buton 2 Metni', 'section' => 'gw_academy_pg_hero', 'type' => 'text'));

		// Hero Stats
		$wp_customize->add_setting('gw_academy_pg_stat1_num', array('default' => '847', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_stat1_num', array('label' => 'İstatistik 1 Sayı', 'section' => 'gw_academy_pg_hero', 'type' => 'text'));
		$wp_customize->add_setting('gw_academy_pg_stat1_label', array('default' => 'Aktif Mentor', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_stat1_label', array('label' => 'İstatistik 1 Etiket', 'section' => 'gw_academy_pg_hero', 'type' => 'text'));

		$wp_customize->add_setting('gw_academy_pg_stat2_num', array('default' => '12,500+', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_stat2_num', array('label' => 'İstatistik 2 Sayı', 'section' => 'gw_academy_pg_hero', 'type' => 'text'));
		$wp_customize->add_setting('gw_academy_pg_stat2_label', array('default' => 'Ders Saati', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_stat2_label', array('label' => 'İstatistik 2 Etiket', 'section' => 'gw_academy_pg_hero', 'type' => 'text'));

		$wp_customize->add_setting('gw_academy_pg_stat3_num', array('default' => '47', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_stat3_num', array('label' => 'İstatistik 3 Sayı', 'section' => 'gw_academy_pg_hero', 'type' => 'text'));
		$wp_customize->add_setting('gw_academy_pg_stat3_label', array('default' => 'İl', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_stat3_label', array('label' => 'İstatistik 3 Etiket', 'section' => 'gw_academy_pg_hero', 'type' => 'text'));

		// --- SECTION: Academy Journey ---
		$wp_customize->add_section('gw_academy_pg_journey', array('title' => __('Yolculuk Bölümü', 'nextcore'), 'panel' => 'gw_academy_pg_panel'));

		$wp_customize->add_setting('gw_academy_pg_journey_badge', array('default' => 'Mentor Yolculuğu', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_journey_badge', array('label' => 'Rozet', 'section' => 'gw_academy_pg_journey', 'type' => 'text'));

		$wp_customize->add_setting('gw_academy_pg_journey_title', array('default' => 'Üç Adımda Mentor Ol', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_journey_title', array('label' => 'Başlık', 'section' => 'gw_academy_pg_journey', 'type' => 'text'));

		$wp_customize->add_setting('gw_academy_pg_step1_title', array('default' => 'Başvuru Yap', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_step1_title', array('label' => '1. Adım Başlık', 'section' => 'gw_academy_pg_journey', 'type' => 'text'));
		$wp_customize->add_setting('gw_academy_pg_step1_desc', array('default' => 'Uzmanlık alanını ve müsaitliğini belirt.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_academy_pg_step1_desc', array('label' => '1. Adım Açıklama', 'section' => 'gw_academy_pg_journey', 'type' => 'textarea'));

		$wp_customize->add_setting('gw_academy_pg_step2_title', array('default' => 'Eğitimi Tamamla', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_step2_title', array('label' => '2. Adım Başlık', 'section' => 'gw_academy_pg_journey', 'type' => 'text'));
		$wp_customize->add_setting('gw_academy_pg_step2_desc', array('default' => '2 saatlik online oryantasyon ve pedagoji eğitimi.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_academy_pg_step2_desc', array('label' => '2. Adım Açıklama', 'section' => 'gw_academy_pg_journey', 'type' => 'textarea'));

		$wp_customize->add_setting('gw_academy_pg_step3_title', array('default' => 'Öğret ve İlham Ver', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_step3_title', array('label' => '3. Adım Başlık', 'section' => 'gw_academy_pg_journey', 'type' => 'text'));
		$wp_customize->add_setting('gw_academy_pg_step3_desc', array('default' => 'Online veya yüz yüze dersler ver, hayat değiştir.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_academy_pg_step3_desc', array('label' => '3. Adım Açıklama', 'section' => 'gw_academy_pg_journey', 'type' => 'textarea'));

		// --- SECTION: Academy CTA ---
		$wp_customize->add_section('gw_academy_pg_cta', array('title' => __('CTA Bölümü', 'nextcore'), 'panel' => 'gw_academy_pg_panel'));

		$wp_customize->add_setting('gw_academy_pg_cta_title', array('default' => 'Mentor Olmaya Hazır mısın?', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_cta_title', array('label' => 'Başlık', 'section' => 'gw_academy_pg_cta', 'type' => 'text'));
		$wp_customize->add_setting('gw_academy_pg_cta_subtitle', array('default' => 'Binlerce öğrenci senin bilgini bekliyor. Bugün başvur, yarın öğret.', 'sanitize_callback' => 'sanitize_textarea_field'));
		$wp_customize->add_control('gw_academy_pg_cta_subtitle', array('label' => 'Alt Başlık', 'section' => 'gw_academy_pg_cta', 'type' => 'textarea'));
		$wp_customize->add_setting('gw_academy_pg_cta_btn_text', array('default' => 'Şimdi Başvur', 'sanitize_callback' => 'sanitize_text_field'));
		$wp_customize->add_control('gw_academy_pg_cta_btn_text', array('label' => 'Buton Metni', 'section' => 'gw_academy_pg_cta', 'type' => 'text'));
		$wp_customize->add_setting('gw_academy_pg_cta_btn_url', array('default' => '#', 'sanitize_callback' => 'esc_url_raw'));
		$wp_customize->add_control('gw_academy_pg_cta_btn_url', array('label' => 'Buton URL', 'section' => 'gw_academy_pg_cta', 'type' => 'url'));

	}
}
add_action('customize_register', 'gw_customize_register');
