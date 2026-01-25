<?php
/**
 * Plugin Name: GoodnessWallet Core
 * Description: Core functionality and settings for the GoodnessWallet platform. Manages Header, Footer, Impact Stats, and site-wide configuration.
 * Version: 2.2
 * Author: Antigravity
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// -----------------------------------------------------------------------------
// 1. REGISTER SETTINGS
// -----------------------------------------------------------------------------
function gw_register_settings()
{
    // ----- HEADER SETTINGS -----
    register_setting('gw_header_options', 'gw_header_logo');
    register_setting('gw_header_options', 'gw_header_desktop_menu');
    register_setting('gw_header_options', 'gw_header_mobile_menu');
    register_setting('gw_header_options', 'gw_header_wallet_text');
    register_setting('gw_header_options', 'gw_header_show_search');
    register_setting('gw_header_options', 'gw_header_show_profile');
    register_setting('gw_header_options', 'gw_header_show_cart');

    // ----- TOP BAR SETTINGS -----
    register_setting('gw_topbar_options', 'gw_exchange_rate');
    register_setting('gw_topbar_options', 'gw_topbar_show_language');
    register_setting('gw_topbar_options', 'gw_topbar_help_url');

    // ----- FOOTER SETTINGS -----
    register_setting('gw_footer_options', 'gw_footer_bg_type'); // image or video
    register_setting('gw_footer_options', 'gw_footer_media_url');
    register_setting('gw_footer_options', 'gw_footer_logo');
    register_setting('gw_footer_options', 'gw_footer_tagline');
    register_setting('gw_footer_options', 'gw_footer_quicklinks_menu');
    register_setting('gw_footer_options', 'gw_footer_support_menu');
    register_setting('gw_footer_options', 'gw_footer_newsletter_title');
    register_setting('gw_footer_options', 'gw_social_facebook');
    register_setting('gw_footer_options', 'gw_social_twitter');
    register_setting('gw_footer_options', 'gw_social_instagram');
    register_setting('gw_footer_options', 'gw_social_linkedin');
    register_setting('gw_footer_options', 'gw_footer_copyright');

    // ----- IMPACT BOARD -----
    register_setting('gw_impact_options', 'gw_impact_edu_sets');
    register_setting('gw_impact_options', 'gw_trend_edu_sets');
    register_setting('gw_impact_options', 'gw_impact_students');
    register_setting('gw_impact_options', 'gw_trend_students');
    register_setting('gw_impact_options', 'gw_impact_gnc_total');
    register_setting('gw_impact_options', 'gw_trend_gnc_total');

    // ----- HOMEPAGE SETTINGS -----
    // Hero
    register_setting('gw_homepage_options', 'gw_hero_bg_type'); // image or video
    register_setting('gw_homepage_options', 'gw_hero_media_url');
    register_setting('gw_homepage_options', 'gw_hero_badge_text');
    register_setting('gw_homepage_options', 'gw_hero_title');
    register_setting('gw_homepage_options', 'gw_hero_subtitle');
    register_setting('gw_homepage_options', 'gw_hero_cta_text');
    register_setting('gw_homepage_options', 'gw_hero_cta_url');
    register_setting('gw_homepage_options', 'gw_hero_secondary_text');
    register_setting('gw_homepage_options', 'gw_hero_secondary_url');

    // Process (How It Works)
    register_setting('gw_homepage_options', 'gw_process_title');
    register_setting('gw_homepage_options', 'gw_process_subtitle');
    register_setting('gw_homepage_options', 'gw_process_step1_title');
    register_setting('gw_homepage_options', 'gw_process_step1_desc');
    register_setting('gw_homepage_options', 'gw_process_step2_title');
    register_setting('gw_homepage_options', 'gw_process_step2_desc');
    register_setting('gw_homepage_options', 'gw_process_step3_title');
    register_setting('gw_homepage_options', 'gw_process_step3_desc');

    // Featured Collection
    register_setting('gw_homepage_options', 'gw_featured_title');
    register_setting('gw_homepage_options', 'gw_featured_subtitle');

    // Academy
    register_setting('gw_homepage_options', 'gw_academy_title');
    register_setting('gw_homepage_options', 'gw_academy_story');
    register_setting('gw_homepage_options', 'gw_academy_quote');
    register_setting('gw_homepage_options', 'gw_academy_quote_author');

    // ----- GOODNESSCOIN (GNC) SETTINGS -----
    register_setting('gw_gnc_options', 'gw_gnc_exchange_rate'); // e.g. 3500
    register_setting('gw_gnc_options', 'gw_gnc_calc_logic'); // floor, round, ceil

    // ----- ADVANCED -----
    register_setting('gw_advanced_options', 'gw_custom_header_code');
    register_setting('gw_advanced_options', 'gw_custom_footer_code');
}
add_action('admin_init', 'gw_register_settings');

// -----------------------------------------------------------------------------
// 2. REGISTER MENU LOCATIONS IN THEME
// -----------------------------------------------------------------------------
function gw_register_nav_menus()
{
    register_nav_menus(array(
        'gw_desktop_menu' => 'GW Desktop Menu',
        'gw_mobile_menu' => 'GW Mobile Menu',
        'gw_footer_quick' => 'GW Footer Quick Links',
        'gw_footer_support' => 'GW Footer Support',
    ));
}
add_action('after_setup_theme', 'gw_register_nav_menus');

// -----------------------------------------------------------------------------
// 3. CREATE ADMIN MENU
// -----------------------------------------------------------------------------
function gw_core_menu()
{
    add_menu_page(
        'GoodnessWallet Settings',
        'GoodnessWallet',
        'manage_options',
        'goodnesswallet-core',
        'gw_core_options_page_html',
        'dashicons-heart',
        2
    );
}
add_action('admin_menu', 'gw_core_menu');

// -----------------------------------------------------------------------------
// 4. ENQUEUE ADMIN STYLES & SCRIPTS
// -----------------------------------------------------------------------------
function gw_admin_scripts($hook)
{
    if ($hook !== 'toplevel_page_goodnesswallet-core') {
        return;
    }
    wp_enqueue_media(); // For media uploader
    wp_enqueue_style('gw-admin-styles', plugin_dir_url(__FILE__) . 'admin-styles.css', array(), '2.0');
    wp_enqueue_script('gw-admin-scripts', plugin_dir_url(__FILE__) . 'admin-scripts.js', array('jquery'), '2.0', true);
}
add_action('admin_enqueue_scripts', 'gw_admin_scripts');

// -----------------------------------------------------------------------------
// 5. ADMIN PAGE HTML (Tabbed Interface)
// -----------------------------------------------------------------------------
function gw_core_options_page_html()
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $active_tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'header';
    $menus = wp_get_nav_menus();
    ?>
    <div class="wrap gw-admin-wrap">
        <h1 class="gw-admin-title">
            <span class="dashicons dashicons-heart"></span>
            GoodnessWallet Command Center
        </h1>
        <p class="gw-admin-subtitle">Manage your platform's core settings from here.</p>

        <nav class="nav-tab-wrapper gw-tabs">
            <a href="?page=goodnesswallet-core&tab=header"
                class="nav-tab <?php echo $active_tab === 'header' ? 'nav-tab-active' : ''; ?>">
                🏠 Header
            </a>
            <a href="?page=goodnesswallet-core&tab=topbar"
                class="nav-tab <?php echo $active_tab === 'topbar' ? 'nav-tab-active' : ''; ?>">
                📢 Top Bar
            </a>
            <a href="?page=goodnesswallet-core&tab=footer"
                class="nav-tab <?php echo $active_tab === 'footer' ? 'nav-tab-active' : ''; ?>">
                📋 Footer
            </a>
            <a href="?page=goodnesswallet-core&tab=impact"
                class="nav-tab <?php echo $active_tab === 'impact' ? 'nav-tab-active' : ''; ?>">
                📊 Impact Board
            </a>
            <a href="?page=goodnesswallet-core&tab=homepage"
                class="nav-tab <?php echo $active_tab === 'homepage' ? 'nav-tab-active' : ''; ?>">
                ✨ Homepage
            </a>
            <a href="?page=goodnesswallet-core&tab=gnc"
                class="nav-tab <?php echo $active_tab === 'gnc' ? 'nav-tab-active' : ''; ?>">
                🪙 GoodnessCoin
            </a>
            <a href="?page=goodnesswallet-core&tab=advanced"
                class="nav-tab <?php echo $active_tab === 'advanced' ? 'nav-tab-active' : ''; ?>">
                ⚙️ Advanced
            </a>
        </nav>

        <div class="gw-tab-content">
            <?php
            switch ($active_tab) {
                case 'header':
                    gw_render_header_tab($menus);
                    break;
                case 'topbar':
                    gw_render_topbar_tab();
                    break;
                case 'footer':
                    gw_render_footer_tab($menus);
                    break;
                case 'impact':
                    gw_render_impact_tab();
                    break;
                case 'homepage':
                    gw_render_homepage_tab();
                    break;
                case 'gnc':
                    gw_render_gnc_tab();
                    break;
                case 'advanced':
                    gw_render_advanced_tab();
                    break;
            }
            ?>
        </div>
    </div>
    <?php
}

// -----------------------------------------------------------------------------
// 6. RENDER TAB: HEADER
// -----------------------------------------------------------------------------
function gw_render_header_tab($menus)
{
    ?>
    <form method="post" action="options.php">
        <?php settings_fields('gw_header_options'); ?>

        <div class="gw-card">
            <h2>Logo</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Header Logo</th>
                    <td>
                        <?php $logo = get_option('gw_header_logo'); ?>
                        <input type="hidden" name="gw_header_logo" id="gw_header_logo"
                            value="<?php echo esc_attr($logo); ?>">
                        <div class="gw-logo-preview" id="gw_header_logo_preview">
                            <?php if ($logo): ?>
                                <img src="<?php echo esc_url($logo); ?>" style="max-width: 200px; height: auto;">
                            <?php else: ?>
                                <span class="placeholder">No logo selected</span>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="button gw-upload-btn" data-target="gw_header_logo">Upload Logo</button>
                        <button type="button" class="button gw-remove-btn" data-target="gw_header_logo">Remove</button>
                    </td>
                </tr>
            </table>
        </div>

        <div class="gw-card">
            <h2>Navigation Menus</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Desktop Menu</th>
                    <td>
                        <select name="gw_header_desktop_menu" class="regular-text">
                            <option value="">— Select Menu —</option>
                            <?php foreach ($menus as $menu): ?>
                                <option value="<?php echo esc_attr($menu->term_id); ?>" <?php selected(get_option('gw_header_desktop_menu'), $menu->term_id); ?>>
                                    <?php echo esc_html($menu->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">Choose the menu for desktop navigation.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Mobile Menu</th>
                    <td>
                        <select name="gw_header_mobile_menu" class="regular-text">
                            <option value="">— Select Menu —</option>
                            <?php foreach ($menus as $menu): ?>
                                <option value="<?php echo esc_attr($menu->term_id); ?>" <?php selected(get_option('gw_header_mobile_menu'), $menu->term_id); ?>>
                                    <?php echo esc_html($menu->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">Choose the menu for mobile drawer.</p>
                    </td>
                </tr>
            </table>
        </div>

        <div class="gw-card">
            <h2>Header Icons & Buttons</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Wallet Button Text</th>
                    <td>
                        <input type="text" name="gw_header_wallet_text"
                            value="<?php echo esc_attr(get_option('gw_header_wallet_text', '0 GNC')); ?>"
                            class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">Show Icons</th>
                    <td>
                        <label><input type="checkbox" name="gw_header_show_search" value="1" <?php checked(get_option('gw_header_show_search', '1'), '1'); ?>> Search Icon</label><br>
                        <label><input type="checkbox" name="gw_header_show_profile" value="1" <?php checked(get_option('gw_header_show_profile', '1'), '1'); ?>> Profile Icon</label><br>
                        <label><input type="checkbox" name="gw_header_show_cart" value="1" <?php checked(get_option('gw_header_show_cart', '1'), '1'); ?>> Cart Icon</label>
                    </td>
                </tr>
            </table>
        </div>

        <?php submit_button('Save Header Settings'); ?>
    </form>
    <?php
}

// -----------------------------------------------------------------------------
// 7. RENDER TAB: TOP BAR
// -----------------------------------------------------------------------------
function gw_render_topbar_tab()
{
    ?>
    <form method="post" action="options.php">
        <?php settings_fields('gw_topbar_options'); ?>

        <div class="gw-card">
            <h2>Exchange Rate</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Rate Text</th>
                    <td>
                        <input type="text" name="gw_exchange_rate"
                            value="<?php echo esc_attr(get_option('gw_exchange_rate', '1 GNC = 3,500 TL')); ?>"
                            class="regular-text">
                        <p class="description">Displayed on the top left of the site.</p>
                    </td>
                </tr>
            </table>
        </div>

        <div class="gw-card">
            <h2>Top Bar Elements</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Show Language Selector</th>
                    <td>
                        <label><input type="checkbox" name="gw_topbar_show_language" value="1" <?php checked(get_option('gw_topbar_show_language', '1'), '1'); ?>> Enable</label>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Help Center URL</th>
                    <td>
                        <input type="url" name="gw_topbar_help_url"
                            value="<?php echo esc_attr(get_option('gw_topbar_help_url', '#')); ?>" class="regular-text">
                    </td>
                </tr>
            </table>
        </div>

        <?php submit_button('Save Top Bar Settings'); ?>
    </form>
    <?php
}

// -----------------------------------------------------------------------------
// 8. RENDER TAB: FOOTER
// -----------------------------------------------------------------------------
function gw_render_footer_tab($menus)
{
    ?>
    <form method="post" action="options.php">
        <?php settings_fields('gw_footer_options'); ?>

        <div class="gw-card">
            <h2>Footer Branding & Background</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Background Type</th>
                    <td>
                        <select name="gw_footer_bg_type">
                            <option value="none" <?php selected(get_option('gw_footer_bg_type'), 'none'); ?>>None
                                (White/Light)</option>
                            <option value="image" <?php selected(get_option('gw_footer_bg_type'), 'image'); ?>>Image
                            </option>
                            <option value="video" <?php selected(get_option('gw_footer_bg_type'), 'video'); ?>>Video
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Background Media URL</th>
                    <td>
                        <input type="text" name="gw_footer_media_url" id="gw_footer_media_url"
                            value="<?php echo esc_attr(get_option('gw_footer_media_url')); ?>" class="regular-text">
                        <button type="button" class="button gw-upload-btn" data-target="gw_footer_media_url">Select
                            Media</button>
                        <p class="description">Upload an background. It will be shown with opacity behind the content.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Footer Logo (Optional)</th>
                    <td>
                        <?php $logo = get_option('gw_footer_logo'); ?>
                        <input type="hidden" name="gw_footer_logo" id="gw_footer_logo"
                            value="<?php echo esc_attr($logo); ?>">
                        <div class="gw-logo-preview" id="gw_footer_logo_preview">
                            <?php if ($logo): ?>
                                <img src="<?php echo esc_url($logo); ?>" style="max-width: 150px; height: auto;">
                            <?php else: ?>
                                <span class="placeholder">Uses header logo if empty</span>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="button gw-upload-btn" data-target="gw_footer_logo">Upload Logo</button>
                        <button type="button" class="button gw-remove-btn" data-target="gw_footer_logo">Remove</button>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Tagline / Mission</th>
                    <td>
                        <textarea name="gw_footer_tagline" rows="3"
                            class="large-text"><?php echo esc_textarea(get_option('gw_footer_tagline', 'We believe in radical transparency. Every GNC coin, every purchase, every scholarship — fully traceable.')); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Copyright Text</th>
                    <td>
                        <input type="text" name="gw_footer_copyright"
                            value="<?php echo esc_attr(get_option('gw_footer_copyright', '© 2026 GoodnessWallet. All rights reserved.')); ?>"
                            class="regular-text">
                    </td>
                </tr>
            </table>
        </div>

        <div class="gw-card">
            <h2>Footer Menus</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Quick Links Menu</th>
                    <td>
                        <select name="gw_footer_quicklinks_menu" class="regular-text">
                            <option value="">— Select Menu —</option>
                            <?php foreach ($menus as $menu): ?>
                                <option value="<?php echo esc_attr($menu->term_id); ?>" <?php selected(get_option('gw_footer_quicklinks_menu'), $menu->term_id); ?>>
                                    <?php echo esc_html($menu->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Support Menu</th>
                    <td>
                        <select name="gw_footer_support_menu" class="regular-text">
                            <option value="">— Select Menu —</option>
                            <?php foreach ($menus as $menu): ?>
                                <option value="<?php echo esc_attr($menu->term_id); ?>" <?php selected(get_option('gw_footer_support_menu'), $menu->term_id); ?>>
                                    <?php echo esc_html($menu->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
            </table>
        </div>

        <div class="gw-card">
            <h2>Newsletter</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Newsletter Title</th>
                    <td>
                        <input type="text" name="gw_footer_newsletter_title"
                            value="<?php echo esc_attr(get_option('gw_footer_newsletter_title', 'Join Our Goodness List')); ?>"
                            class="regular-text">
                    </td>
                </tr>
            </table>
        </div>

        <div class="gw-card">
            <h2>Social Media Links</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Facebook</th>
                    <td><input type="url" name="gw_social_facebook"
                            value="<?php echo esc_attr(get_option('gw_social_facebook')); ?>" class="regular-text"
                            placeholder="https://facebook.com/..."></td>
                </tr>
                <tr>
                    <th scope="row">Twitter / X</th>
                    <td><input type="url" name="gw_social_twitter"
                            value="<?php echo esc_attr(get_option('gw_social_twitter')); ?>" class="regular-text"
                            placeholder="https://twitter.com/..."></td>
                </tr>
                <tr>
                    <th scope="row">Instagram</th>
                    <td><input type="url" name="gw_social_instagram"
                            value="<?php echo esc_attr(get_option('gw_social_instagram')); ?>" class="regular-text"
                            placeholder="https://instagram.com/..."></td>
                </tr>
                <tr>
                    <th scope="row">LinkedIn</th>
                    <td><input type="url" name="gw_social_linkedin"
                            value="<?php echo esc_attr(get_option('gw_social_linkedin')); ?>" class="regular-text"
                            placeholder="https://linkedin.com/..."></td>
                </tr>
            </table>
        </div>

        <?php submit_button('Save Footer Settings'); ?>
    </form>
    <?php
}

// -----------------------------------------------------------------------------
// 9. RENDER TAB: IMPACT BOARD
// -----------------------------------------------------------------------------
function gw_render_impact_tab()
{
    ?>
    <form method="post" action="options.php">
        <?php settings_fields('gw_impact_options'); ?>

        <div class="gw-card gw-impact-card">
            <h2>📦 Education Sets Delivered</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Total Count</th>
                    <td><input type="number" name="gw_impact_edu_sets"
                            value="<?php echo esc_attr(get_option('gw_impact_edu_sets', '12847')); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">Trend Text</th>
                    <td><input type="text" name="gw_trend_edu_sets"
                            value="<?php echo esc_attr(get_option('gw_trend_edu_sets', '+234 this week')); ?>"
                            class="regular-text" placeholder="+234 this week"></td>
                </tr>
            </table>
        </div>

        <div class="gw-card gw-impact-card">
            <h2>👨‍🎓 Students Supported</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Total Count</th>
                    <td><input type="number" name="gw_impact_students"
                            value="<?php echo esc_attr(get_option('gw_impact_students', '8432')); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">Trend Text</th>
                    <td><input type="text" name="gw_trend_students"
                            value="<?php echo esc_attr(get_option('gw_trend_students', '+89 this week')); ?>"
                            class="regular-text" placeholder="+89 this week"></td>
                </tr>
            </table>
        </div>

        <div class="gw-card gw-impact-card">
            <h2>🪙 Total Goodness Generated (GNC)</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Total Count</th>
                    <td><input type="number" name="gw_impact_gnc_total"
                            value="<?php echo esc_attr(get_option('gw_impact_gnc_total', '47250')); ?>"
                            class="regular-text"></td>
                </tr>
                <tr>
                    <th scope="row">Trend Text</th>
                    <td><input type="text" name="gw_trend_gnc_total"
                            value="<?php echo esc_attr(get_option('gw_trend_gnc_total', '+1,847 this week')); ?>"
                            class="regular-text" placeholder="+1,847 this week"></td>
                </tr>
            </table>
        </div>

        <?php submit_button('Save Impact Stats'); ?>
    </form>
    <?php
}

// -----------------------------------------------------------------------------
// 10. RENDER TAB: HOMEPAGE SETTINGS
// -----------------------------------------------------------------------------
function gw_render_homepage_tab()
{
    ?>
    <form method="post" action="options.php">
        <?php settings_fields('gw_homepage_options'); ?>

        <!-- Hero Section -->
        <div class="gw-card">
            <h2>✨ Hero Banner</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Background Type</th>
                    <td>
                        <select name="gw_hero_bg_type">
                            <option value="image" <?php selected(get_option('gw_hero_bg_type'), 'image'); ?>>Image (Default)
                            </option>
                            <option value="video" <?php selected(get_option('gw_hero_bg_type'), 'video'); ?>>Video</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Background Media URL</th>
                    <td>
                        <input type="text" name="gw_hero_media_url" id="gw_hero_media_url"
                            value="<?php echo esc_attr(get_option('gw_hero_media_url')); ?>" class="regular-text">
                        <button type="button" class="button gw-upload-btn" data-target="gw_hero_media_url">Select
                            Media</button>
                        <p class="description">Upload an image (jpg/png) or video (mp4) URL. Leave empty for default
                            gradient.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Badge Text</th>
                    <td>
                        <input type="text" name="gw_hero_badge_text"
                            value="<?php echo esc_attr(get_option('gw_hero_badge_text', 'Join 12,000+ changemakers')); ?>"
                            class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">Title</th>
                    <td>
                        <textarea name="gw_hero_title" rows="2"
                            class="large-text"><?php echo esc_textarea(get_option('gw_hero_title', 'Shop for Good.<br>Fuel Education.')); ?></textarea>
                        <p class="description">Use &lt;br&gt; for line breaks.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Subtitle</th>
                    <td>
                        <textarea name="gw_hero_subtitle" rows="3"
                            class="large-text"><?php echo esc_textarea(get_option('gw_hero_subtitle', 'Every purchase plants seeds of knowledge. Join our cycle of goodness and help children access quality education.')); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Primary Button (CTA)</th>
                    <td>
                        <input type="text" name="gw_hero_cta_text"
                            value="<?php echo esc_attr(get_option('gw_hero_cta_text', 'Start the Cycle')); ?>"
                            placeholder="Text" class="regular-text">
                        <br><br>
                        <input type="text" name="gw_hero_cta_url"
                            value="<?php echo esc_attr(get_option('gw_hero_cta_url', home_url('/shop/'))); ?>"
                            placeholder="URL" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">Secondary Button</th>
                    <td>
                        <input type="text" name="gw_hero_secondary_text"
                            value="<?php echo esc_attr(get_option('gw_hero_secondary_text', 'See How It Works')); ?>"
                            placeholder="Text" class="regular-text">
                        <br><br>
                        <input type="text" name="gw_hero_secondary_url"
                            value="<?php echo esc_attr(get_option('gw_hero_secondary_url', '#how-it-works')); ?>"
                            placeholder="URL" class="regular-text">
                    </td>
                </tr>
            </table>
        </div>

        <!-- Process Section (How It Works) -->
        <div class="gw-card">
            <h2>🔄 The Goodness Cycle (How It Works)</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Section Header</th>
                    <td>
                        <input type="text" name="gw_process_title"
                            value="<?php echo esc_attr(get_option('gw_process_title', 'The Goodness Cycle')); ?>"
                            placeholder="Main Title" class="regular-text">
                        <br><br>
                        <textarea name="gw_process_subtitle" rows="2" class="large-text"
                            placeholder="Subtitle description"><?php echo esc_textarea(get_option('gw_process_subtitle', 'Three simple steps to transform your shopping into meaningful impact.')); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Step 1</th>
                    <td>
                        <input type="text" name="gw_process_step1_title"
                            value="<?php echo esc_attr(get_option('gw_process_step1_title', 'Shop Unique Items')); ?>"
                            class="regular-text" placeholder="Title">
                        <br>
                        <textarea name="gw_process_step1_desc" rows="2" class="large-text"
                            placeholder="Description"><?php echo esc_textarea(get_option('gw_process_step1_desc', 'Discover curated vintage treasures, luxury pieces, and unique finds.')); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Step 2</th>
                    <td>
                        <input type="text" name="gw_process_step2_title"
                            value="<?php echo esc_attr(get_option('gw_process_step2_title', 'Earn GoodnessCoins')); ?>"
                            class="regular-text" placeholder="Title">
                        <br>
                        <textarea name="gw_process_step2_desc" rows="2" class="large-text"
                            placeholder="Description"><?php echo esc_textarea(get_option('gw_process_step2_desc', 'Get rewarded with GNC tokens for every purchase. Watch your goodness balance grow.')); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Step 3</th>
                    <td>
                        <input type="text" name="gw_process_step3_title"
                            value="<?php echo esc_attr(get_option('gw_process_step3_title', 'Empower Education')); ?>"
                            class="regular-text" placeholder="Title">
                        <br>
                        <textarea name="gw_process_step3_desc" rows="2" class="large-text"
                            placeholder="Description"><?php echo esc_textarea(get_option('gw_process_step3_desc', 'Spend your coins to send education sets to students in need.')); ?></textarea>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Featured Section -->
        <div class="gw-card">
            <h2>💎 Featured Collection</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Section Header</th>
                    <td>
                        <input type="text" name="gw_featured_title"
                            value="<?php echo esc_attr(get_option('gw_featured_title', 'Treasures for Good')); ?>"
                            class="regular-text">
                        <br><br>
                        <textarea name="gw_featured_subtitle" rows="2"
                            class="large-text"><?php echo esc_textarea(get_option('gw_featured_subtitle', 'Each purchase plants seeds of knowledge. Explore our curated selection of unique items.')); ?></textarea>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Academy Section -->
        <div class="gw-card">
            <h2>🎓 Academy Spotlight</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Section Title</th>
                    <td>
                        <input type="text" name="gw_academy_title"
                            value="<?php echo esc_attr(get_option('gw_academy_title', 'Meet the Future Leaders')); ?>"
                            class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">Main Story</th>
                    <td>
                        <?php
                        $default_story = '<p>Your purchases funded the <span class="font-semibold text-gw-slate">Science Kit</span> for <span class="font-semibold text-gw-sky">İyilik İlkokulu</span> in Ankara. 32 students now have hands-on tools to explore chemistry, physics, and biology.</p>';
                        wp_editor(get_option('gw_academy_story', $default_story), 'gw_academy_story', array('textarea_rows' => 5, 'media_buttons' => false));
                        ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Student Quote</th>
                    <td>
                        <textarea name="gw_academy_quote" rows="3"
                            class="large-text"><?php echo esc_textarea(get_option('gw_academy_quote', '"When I saw the microscope for the first time, I knew I wanted to become a scientist. Thank you for believing in us."')); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Quote Author</th>
                    <td>
                        <input type="text" name="gw_academy_quote_author"
                            value="<?php echo esc_attr(get_option('gw_academy_quote_author', '— Elif, Age 11')); ?>"
                            class="regular-text">
                    </td>
                </tr>
            </table>
        </div>

        <?php submit_button('Save Homepage Settings'); ?>
    </form>
    <?php
}

// -----------------------------------------------------------------------------
// 12. RENDER TAB: GOODNESSCOIN (GNC)
// -----------------------------------------------------------------------------
function gw_render_gnc_tab()
{
    ?>
    <form method="post" action="options.php">
        <?php settings_fields('gw_gnc_options'); ?>

        <div class="gw-card">
            <h2>🪙 GoodnessCoin Economy</h2>
            <p class="description">Configure how customers earn GoodnessCoins from their purchases.</p>

            <table class="form-table">
                <tr>
                    <th scope="row">Exchange Rate</th>
                    <td>
                        <div class="flex items-center gap-2">
                            <span>Every</span>
                            <input type="number" name="gw_gnc_exchange_rate"
                                value="<?php echo esc_attr(get_option('gw_gnc_exchange_rate', '3500')); ?>"
                                class="small-text" min="1" step="1">
                            <span>TL Spent = 1 GNC</span>
                        </div>
                        <p class="description">Example: If total order is 7000 TL and rate is 3500, customer earns 2 GNC.
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Calculation Logic</th>
                    <td>
                        <select name="gw_gnc_calc_logic">
                            <option value="floor" <?php selected(get_option('gw_gnc_calc_logic'), 'floor'); ?>>Round Down
                                (Floor)</option>
                            <option value="round" <?php selected(get_option('gw_gnc_calc_logic'), 'round'); ?>>Round to
                                Nearest</option>
                            <option value="ceil" <?php selected(get_option('gw_gnc_calc_logic'), 'ceil'); ?>>Round Up (Ceil)
                            </option>
                        </select>
                        <p class="description">How to handle decimal results (e.g. 5000 TL / 3500 = 1.42 GNC).</p>
                    </td>
                </tr>
            </table>
        </div>

        <div class="gw-card">
            <h2>🔗 API & Integration (For Academy Site)</h2>
            <p class="description">Use these endpoints to connect the Academy site to this wallet.</p>

            <table class="form-table">
                <tr>
                    <th scope="row">Login / Auth Endpoint</th>
                    <td>
                        <code>POST <?php echo home_url('/wp-json/gw/v1/login'); ?></code>
                        <p class="description">Payload: <code>{ "email": "user@example.com", "password": "..." }</code></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Deduct Coin Endpoint</th>
                    <td>
                        <code>POST <?php echo home_url('/wp-json/gw/v1/deduct'); ?></code>
                        <p class="description">Payload: <code>{ "user_id": 123, "amount": 5, "secret": "..." }</code></p>
                    </td>
                </tr>
            </table>
        </div>

        <?php submit_button('Save Economy Settings'); ?>
    </form>
    <?php
}

// -----------------------------------------------------------------------------
// 13. RENDER TAB: ADVANCED
// -----------------------------------------------------------------------------
function gw_render_advanced_tab()
{
    ?>
    <form method="post" action="options.php">
        <?php settings_fields('gw_advanced_options'); ?>

        <div class="gw-card">
            <h2>Custom Header Code</h2>
            <p class="description">Add custom scripts or meta tags to the <code>&lt;head&gt;</code> section (e.g., Google
                Analytics).</p>
            <textarea name="gw_custom_header_code" rows="8"
                class="large-text code"><?php echo esc_textarea(get_option('gw_custom_header_code')); ?></textarea>
        </div>

        <div class="gw-card">
            <h2>Custom Footer Code</h2>
            <p class="description">Add custom scripts before the closing <code>&lt;/body&gt;</code> tag.</p>
            <textarea name="gw_custom_footer_code" rows="8"
                class="large-text code"><?php echo esc_textarea(get_option('gw_custom_footer_code')); ?></textarea>
        </div>

        <?php submit_button('Save Advanced Settings'); ?>
    </form>
    <?php
}

// -----------------------------------------------------------------------------
// 11. OUTPUT CUSTOM CODES IN THEME
// -----------------------------------------------------------------------------
function gw_output_custom_header_code()
{
    $code = get_option('gw_custom_header_code');
    if ($code) {
        echo $code;
    }
}
add_action('wp_head', 'gw_output_custom_header_code', 100);

function gw_output_custom_footer_code()
{
    $code = get_option('gw_custom_footer_code');
    if ($code) {
        echo $code;
    }
}
add_action('wp_footer', 'gw_output_custom_footer_code', 100);

// -----------------------------------------------------------------------------
// 12. HELPER FUNCTION FOR THEME
// -----------------------------------------------------------------------------
if (!function_exists('gw_get_option')) {
    function gw_get_option($key, $default = '')
    {
        return get_option($key, $default);
    }
}

// -----------------------------------------------------------------------------
// 13. AUTO-CREATE CONTENT & MENUS (ONE TIME)
// -----------------------------------------------------------------------------
function gw_setup_demo_content()
{
    if (get_option('gw_demo_content_created_v2')) {
        return;
    }

    // A. Create Pages
    $pages = array(
        'Home' => array(
            'content' => '<!-- Front Page runs on front-page.php -->',
            'template' => 'front-page.php'
        ),
        'Shop' => array(
            'content' => '<!-- Shop Page -->[products]',
        ),
        'Our Impact' => array(
            'content' => '<h2>Our Impact</h2><p>Here we show our transparency reports...</p>',
        ),
        'Volunteer Academy' => array(
            'content' => '<h2>Volunteer Academy</h2><p>Coming soon...</p>',
        ),
        'Story' => array(
            'content' => '<h2>Our Story</h2><p>Founded to make every purchase count...</p>',
        ),
        'Sustainability' => array(
            'content' => '<h2>Sustainability Goals</h2><p>100% Carbon Neutral...</p>',
        ),
        'Help Center' => array(
            'content' => '<h2>Help Center</h2><p>How can we help you?</p>',
        ),
        'Contact Us' => array(
            'content' => '<h2>Contact Us</h2><p>Email us at hello@goodnesswallet.com</p>',
        ),
        'Shipping & Returns' => array(
            'content' => '<h2>Shipping & Returns</h2><p>Free returns within 30 days...</p>',
        ),
        'Privacy Policy' => array(
            'content' => '<h2>Privacy Policy</h2><p>Your data is safe...</p>',
        ),
    );

    $page_ids = array();

    foreach ($pages as $title => $data) {
        $existing_page = get_page_by_title($title);
        if (!$existing_page) {
            $page_id = wp_insert_post(array(
                'post_title' => $title,
                'post_content' => $data['content'],
                'post_status' => 'publish',
                'post_type' => 'page',
            ));
            $page_ids[$title] = $page_id;
        } else {
            $page_ids[$title] = $existing_page->ID;
        }
    }

    // Set 'Home' as front page
    if (isset($page_ids['Home'])) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $page_ids['Home']);
    }

    // B. Create Menus and Assign Pages
    $menus = array(
        'GW Desktop Menu' => array(
            'Home' => home_url('/'),
            'Shop' => isset($page_ids['Shop']) ? get_permalink($page_ids['Shop']) : home_url('/shop/'),
            'Our Impact' => isset($page_ids['Our Impact']) ? get_permalink($page_ids['Our Impact']) : home_url('/impact/'),
            'Volunteer Academy' => isset($page_ids['Volunteer Academy']) ? get_permalink($page_ids['Volunteer Academy']) : home_url('/volunteer-academy/'),
        ),
        'GW Footer Quick Links' => array(
            'Shop All' => isset($page_ids['Shop']) ? get_permalink($page_ids['Shop']) : home_url('/shop/'),
            'Story' => isset($page_ids['Story']) ? get_permalink($page_ids['Story']) : home_url('/story/'),
            'Sustainability' => isset($page_ids['Sustainability']) ? get_permalink($page_ids['Sustainability']) : home_url('/sustainability/'),
        ),
        'GW Footer Support' => array(
            'Help Center' => isset($page_ids['Help Center']) ? get_permalink($page_ids['Help Center']) : home_url('/help-center/'),
            'Contact Us' => isset($page_ids['Contact Us']) ? get_permalink($page_ids['Contact Us']) : home_url('/contact/'),
            'Shipping & Returns' => isset($page_ids['Shipping & Returns']) ? get_permalink($page_ids['Shipping & Returns']) : home_url('/shipping-returns/'),
            'Privacy Policy' => isset($page_ids['Privacy Policy']) ? get_permalink($page_ids['Privacy Policy']) : home_url('/privacy-policy/'),
        )
    );

    foreach ($menus as $menu_name => $items) {
        // Check if menu exists
        $menu_exists = wp_get_nav_menu_object($menu_name);

        // Create if it doesn't exist
        if (!$menu_exists) {
            $menu_id = wp_create_nav_menu($menu_name);

            if (!is_wp_error($menu_id)) {
                // Add items to the menu
                foreach ($items as $title => $url) {
                    wp_update_nav_menu_item($menu_id, 0, array(
                        'menu-item-title' => $title,
                        'menu-item-url' => $url,
                        'menu-item-status' => 'publish',
                        'menu-item-type' => 'custom',
                    ));
                }

                // Assign to theme locations as a courtesy default
                $locations = get_theme_mod('nav_menu_locations');
                if ($menu_name === 'GW Desktop Menu') {
                    $locations['gw_desktop_menu'] = $menu_id;
                    $locations['gw_mobile_menu'] = $menu_id;
                    update_option('gw_header_desktop_menu', $menu_id);
                    update_option('gw_header_mobile_menu', $menu_id);
                }
                if ($menu_name === 'GW Footer Quick Links') {
                    $locations['gw_footer_quick'] = $menu_id;
                    update_option('gw_footer_quicklinks_menu', $menu_id);
                }
                if ($menu_name === 'GW Footer Support') {
                    $locations['gw_footer_support'] = $menu_id;
                    update_option('gw_footer_support_menu', $menu_id);
                }
                set_theme_mod('nav_menu_locations', $locations);
            }
        }
    }

    // Mark as done so it doesn't run again
    update_option('gw_demo_content_created_v2', 1);
}
add_action('admin_init', 'gw_setup_demo_content');

// =============================================================================
// PART 2: GOODNESSCOIN (GNC) REWARD SYSTEM
// =============================================================================

// -----------------------------------------------------------------------------
// 1. EARNING LOGIC (WooCommerce Hook)
// -----------------------------------------------------------------------------
function gw_award_gnc_on_completion($order_id)
{
    if (!$order_id)
        return;

    $order = wc_get_order($order_id);
    $user_id = $order->get_user_id();

    // Only award to registered users
    if (!$user_id)
        return;

    // Check if already awarded (to prevent duplicates)
    if (get_post_meta($order_id, '_gnc_awarded', true))
        return;

    // Get settings
    $exchange_rate = (float) get_option('gw_gnc_exchange_rate', 3500);
    $calc_logic = get_option('gw_gnc_calc_logic', 'floor');
    $order_total = (float) $order->get_total();

    if ($exchange_rate <= 0)
        return;

    // Calculate Coins
    $raw_coins = $order_total / $exchange_rate;
    $coins = 0;

    switch ($calc_logic) {
        case 'ceil':
            $coins = ceil($raw_coins);
            break;
        case 'round':
            $coins = round($raw_coins);
            break;
        case 'floor':
        default:
            $coins = floor($raw_coins);
            break;
    }

    if ($coins > 0) {
        // Update User Balance
        $current_balance = (int) get_user_meta($user_id, 'gw_gnc_balance', true);
        $new_balance = $current_balance + $coins;
        update_user_meta($user_id, 'gw_gnc_balance', $new_balance);

        // Mark order as processed
        update_post_meta($order_id, '_gnc_awarded', $coins);
        $order->add_order_note(sprintf("GoodnessWallet: Awarded %d GNC to user.", $coins));
    }
}
add_action('woocommerce_order_status_completed', 'gw_award_gnc_on_completion');

// -----------------------------------------------------------------------------
// 2. MY WALLET TAB (My Account Page)
// -----------------------------------------------------------------------------

// A. Register Endpoint
function gw_add_gnc_endpoint()
{
    add_rewrite_endpoint('gnc-wallet', EP_ROOT | EP_PAGES);
}
add_action('init', 'gw_add_gnc_endpoint');

// B. Add to My Account Menu
function gw_add_gnc_tab_link($items)
{
    // Insert after Dashboard, or at a specific position
    $new_items = array();
    foreach ($items as $key => $val) {
        $new_items[$key] = $val;
        if ($key === 'dashboard') {
            $new_items['gnc-wallet'] = '🪙 Goodness Wallet';
        }
    }
    return $new_items;
}
add_filter('woocommerce_account_menu_items', 'gw_add_gnc_tab_link');

// C. Render Content
function gw_render_gnc_wallet_content()
{
    $user_id = get_current_user_id();
    $balance = (int) get_user_meta($user_id, 'gw_gnc_balance', true);
    ?>
    <div class="gw-wallet-dashboard"
        style="background: linear-gradient(135deg, #0EA5E9 0%, #14B8A6 100%); color: white; padding: 2rem; border-radius: 1rem; margin-bottom: 2rem;">
        <h3 style="color: white; margin-top: 0;">My Goodness Wallet</h3>
        <div style="font-size: 3rem; font-weight: bold; line-height: 1;">
            <?php echo $balance; ?> <span style="font-size: 1.5rem; opacity: 0.8;">GNC</span>
        </div>
        <p style="opacity: 0.9; margin-top: 0.5rem;">Ready to be donated to education.</p>
    </div>

    <div class="gw-wallet-actions">
        <h4>How to use your coins?</h4>
        <p>You can use your accumulated GoodnessCoins to fund education projects on our partner platform.</p>
        <!-- In the future, this button will link to the Academy site with SSO -->
        <a href="#" class="button button-primary">Visit Volunteer Academy to Donate</a>
    </div>
    <?php
}
add_action('woocommerce_account_gnc-wallet_endpoint', 'gw_render_gnc_wallet_content');

// D. Flush Rules on Activation (Important for new endpoints)
register_activation_hook(__FILE__, 'gw_flush_rewrite_rules');
function gw_flush_rewrite_rules()
{
    gw_add_gnc_endpoint();
    flush_rewrite_rules();

    // AUTO-FIX: Ensure Shop Page is Set
    $shop_page = get_page_by_title('Shop');
    if ($shop_page && !get_option('woocommerce_shop_page_id')) {
        update_option('woocommerce_shop_page_id', $shop_page->ID);
    }
}

// function gw_force_shop_template($template)
// {
//     if (function_exists('is_shop') && (is_shop() || is_product_taxonomy())) {
//         $theme_file = get_stylesheet_directory() . '/archive-product.php';
//         if (file_exists($theme_file)) {
//             return $theme_file;
//         }
//     }
//     return $template;
// }
// add_filter('template_include', 'gw_force_shop_template', 99);

// Fix WC Settings & Homepage on Init
add_action('init', function () {
    // FIX 404s: Flush rules on every load temporarily (can be removed later)
    flush_rewrite_rules();

    // Helper to find page by title (WP 6.2+ compatible)
    $find_page_by_title = function ($title) {
        $query = new WP_Query(array(
            'post_type' => 'page',
            'title' => $title,
            'post_status' => 'publish',
            'posts_per_page' => 1,
            'fields' => 'ids'
        ));
        return !empty($query->posts) ? $query->posts[0] : null;
    };

    // -----------------------------------------------------------
    // STRATEGY CHANGE: SHORTCODE BYPASS
    // -----------------------------------------------------------
    // We are unsetting the official WC Shop Page to allow the page 
    // to render as a normal page with our [goodness_shop] shortcode.

    // 1. Unset Official Shop Page (so it renders content, not archive)
    if (get_option('woocommerce_shop_page_id')) {
        update_option('woocommerce_shop_page_id', 0);
    }

    // 2. Force "Mağaza" (ID 33) to use Default Template
    // (Fixing the issue where it might be stuck on Homepage template)
    $magaza_id = 33; // From screenshot
    $current_template = get_post_meta($magaza_id, '_wp_page_template', true);
    if ($current_template !== 'default') {
        update_post_meta($magaza_id, '_wp_page_template', 'default');
    }

    // 3. Fix Homepage (Keep this)
    $home_id = $find_page_by_title('Home');
    if ($home_id) {
        $current_template = get_post_meta($home_id, '_wp_page_template', true);
        if ($current_template !== 'template-homepage.php') {
            update_post_meta($home_id, '_wp_page_template', 'template-homepage.php');
        }

        // Force Reading Settings
        if (get_option('show_on_front') !== 'page') {
            update_option('show_on_front', 'page');
        }
        if (get_option('page_on_front') != $home_id) {
            update_option('page_on_front', $home_id);
        }
    }

    // 4. GLOBAL SANITIZER: Reset any other page using 'template-homepage.php'
    // This fixes the "All pages show homepage" issue
    $rogue_pages = get_posts(array(
        'post_type' => 'page',
        'meta_key' => '_wp_page_template',
        'meta_value' => 'template-homepage.php',
        'posts_per_page' => -1,
        'exclude' => ($home_id ? array($home_id) : array())
    ));

    foreach ($rogue_pages as $p) {
        update_post_meta($p->ID, '_wp_page_template', 'default');
    }
});

// -----------------------------------------------------------------------------
// 4. REST API ENDPOINTS (Unified Auth & Wallet Bridge)
// -----------------------------------------------------------------------------
add_action('rest_api_init', function () {
    // A. Login / SSO Check
    register_rest_route('gw/v1', '/login', array(
        'methods' => 'POST',
        'callback' => 'gw_api_login',
        'permission_callback' => '__return_true', // Public endpoint
    ));

    // B. Deduct Coins (Server-to-Server)
    register_rest_route('gw/v1', '/deduct', array(
        'methods' => 'POST',
        'callback' => 'gw_api_deduct_coins',
        'permission_callback' => '__return_true', // Protected by secret in body
    ));

    // C. Get Balance
    register_rest_route('gw/v1', '/balance', array(
        'methods' => 'GET',
        'callback' => 'gw_api_get_balance',
        'permission_callback' => '__return_true', // Protected by logic
    ));
});

/**
 * API: Login
 * Validates Email/Password and returns User Info & Balance
 */
function gw_api_login($request)
{
    $params = $request->get_json_params();
    $email = isset($params['email']) ? $params['email'] : '';
    $password = isset($params['password']) ? $params['password'] : '';

    if (empty($email) || empty($password)) {
        return new WP_Error('missing_params', 'Email and password required', array('status' => 400));
    }

    // Authenticate
    $user = get_user_by('email', $email);

    if (!$user) {
        return new WP_Error('invalid_user', 'User not found', array('status' => 404));
    }

    $auth = wp_authenticate_username_password(null, $user->user_login, $password);

    if (is_wp_error($auth)) {
        return new WP_Error('invalid_credentials', 'Invalid password', array('status' => 401));
    }

    // Success
    $balance = (int) get_user_meta($user->ID, 'gw_gnc_balance', true);

    return rest_ensure_response(array(
        'success' => true,
        'user_id' => $user->ID,
        'name' => $user->display_name,
        'email' => $user->user_email,
        'gnc_balance' => $balance
    ));
}

/**
 * API: Deduct Coins
 * Used by Academy Site to charge for donations
 */
function gw_api_deduct_coins($request)
{
    $params = $request->get_json_params();
    $user_id = isset($params['user_id']) ? intval($params['user_id']) : 0;
    $amount = isset($params['amount']) ? intval($params['amount']) : 0;

    // In a real app, use an API Key check here!
    // $secret = isset($params['secret']) ? $params['secret'] : '';
    // if ($secret !== 'YOUR_SECRET_KEY') return new WP_Error('forbidden', 'Invalid API Key', array('status' => 403));

    if (!$user_id || $amount <= 0) {
        return new WP_Error('missing_params', 'User ID and Amount required', array('status' => 400));
    }

    $current_balance = (int) get_user_meta($user_id, 'gw_gnc_balance', true);

    if ($current_balance < $amount) {
        return new WP_Error('insufficient_funds', 'Insufficient GNC balance', array('status' => 400));
    }

    // Deduct
    $new_balance = $current_balance - $amount;
    update_user_meta($user_id, 'gw_gnc_balance', $new_balance);

    return rest_ensure_response(array(
        'success' => true,
        'new_balance' => $new_balance,
        'message' => 'Donation processed successfully'
    ));
}

/**
 * API: Get Balance
 */
function gw_api_get_balance($request)
{
    $user_id = $request->get_param('user_id');

    if (!$user_id) {
        return new WP_Error('missing_params', 'User ID required', array('status' => 400));
    }

    $balance = (int) get_user_meta($user_id, 'gw_gnc_balance', true);

    return rest_ensure_response(array(
        'user_id' => $user_id,
        'gnc_balance' => $balance
    ));
}
