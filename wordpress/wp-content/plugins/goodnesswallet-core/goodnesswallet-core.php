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
            <h2>Footer Branding</h2>
            <table class="form-table">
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
                            value="<?php echo esc_attr(get_option('gw_impact_edu_sets', '12847')); ?>"
                            class="regular-text"></td>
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
                            value="<?php echo esc_attr(get_option('gw_impact_students', '8432')); ?>"
                            class="regular-text"></td>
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
// 10. RENDER TAB: ADVANCED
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
