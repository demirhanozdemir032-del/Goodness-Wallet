<?php
/**
 * One-time script to create legal pages
 * Access this file once via browser, then delete it
 * URL: http://localhost:8082/wp-content/themes/nextcore/create-legal-pages.php
 */

// Load WordPress
require_once($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');

// Check if user is admin
if (!current_user_can('manage_options')) {
    wp_die('Bu sayfaya erişim yetkiniz yok.');
}

$pages_created = [];
$errors = [];

// Page 1: Gizlilik Sözleşmesi
$gizlilik_page = get_page_by_path('gizlilik-sozlesmesi');
if (!$gizlilik_page) {
    $gizlilik_id = wp_insert_post([
        'post_title' => 'Gizlilik Sözleşmesi',
        'post_name' => 'gizlilik-sozlesmesi',
        'post_status' => 'publish',
        'post_type' => 'page',
        'post_content' => '',
    ]);

    if ($gizlilik_id && !is_wp_error($gizlilik_id)) {
        update_post_meta($gizlilik_id, '_wp_page_template', 'template-gizlilik.php');
        $pages_created[] = [
            'title' => 'Gizlilik Sözleşmesi',
            'url' => get_permalink($gizlilik_id)
        ];
    } else {
        $errors[] = 'Gizlilik Sözleşmesi sayfası oluşturulamadı.';
    }
} else {
    $pages_created[] = [
        'title' => 'Gizlilik Sözleşmesi (zaten mevcut)',
        'url' => get_permalink($gizlilik_page->ID)
    ];
}

// Page 2: Kullanım Şartları
$kullanim_page = get_page_by_path('kullanim-sartlari');
if (!$kullanim_page) {
    $kullanim_id = wp_insert_post([
        'post_title' => 'Kullanım Şartları',
        'post_name' => 'kullanim-sartlari',
        'post_status' => 'publish',
        'post_type' => 'page',
        'post_content' => '',
    ]);

    if ($kullanim_id && !is_wp_error($kullanim_id)) {
        update_post_meta($kullanim_id, '_wp_page_template', 'template-kullanim-sartlari.php');
        $pages_created[] = [
            'title' => 'Kullanım Şartları',
            'url' => get_permalink($kullanim_id)
        ];
    } else {
        $errors[] = 'Kullanım Şartları sayfası oluşturulamadı.';
    }
} else {
    $pages_created[] = [
        'title' => 'Kullanım Şartları (zaten mevcut)',
        'url' => get_permalink($kullanim_page->ID)
    ];
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Yasal Sayfalar Oluşturuldu</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
        }

        h1 {
            color: #0EA5E9;
        }

        .success {
            background: #D1FAE5;
            border: 1px solid #10B981;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }

        .error {
            background: #FEE2E2;
            border: 1px solid #EF4444;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }

        a {
            color: #0EA5E9;
        }

        .warning {
            background: #FEF3C7;
            border: 1px solid #F59E0B;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <h1>✅ Yasal Sayfalar</h1>

    <?php if (!empty($pages_created)): ?>
        <h2>Oluşturulan Sayfalar:</h2>
        <?php foreach ($pages_created as $page): ?>
            <div class="success">
                <strong>
                    <?php echo esc_html($page['title']); ?>
                </strong><br>
                <a href="<?php echo esc_url($page['url']); ?>" target="_blank">
                    <?php echo esc_url($page['url']); ?>
                </a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <h2>Hatalar:</h2>
        <?php foreach ($errors as $error): ?>
            <div class="error">
                <?php echo esc_html($error); ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="warning">
        <strong>⚠️ Önemli:</strong> Bu dosyayı güvenlik için silmeniz önerilir.<br>
        Dosya yolu: <code>wp-content/themes/nextcore/create-legal-pages.php</code>
    </div>

    <p><a href="<?php echo home_url(); ?>">← Ana Sayfaya Dön</a></p>
</body>

</html>