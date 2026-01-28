<?php
/**
 * Plugin Name: GoodnessWallet Core
 * Description: Core functionality and settings for GoodnessWallet theme (Header/Footer management, custom post types, etc.)
 * Version: 1.0.0
 * Author: Goodness Wallet Team
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Define Constants
define('GW_CORE_PATH', plugin_dir_path(__FILE__));
define('GW_CORE_URL', plugin_dir_url(__FILE__));

/**
 * Register Settings Page
 */
function gw_core_register_settings()
{
    // Header Settings Group
    register_setting('gw_core_header_group', 'gw_core_settings');

    add_settings_section(
        'gw_core_header_section',
        'Header Configuration',
        'gw_core_header_section_cb',
        'gw-core-options-header'
    );

    add_settings_field(
        'header_logo_upload',
        'Header Logo',
        'gw_core_image_upload_cb',
        'gw-core-options-header',
        'gw_core_header_section',
        ['label_for' => 'header_logo_url', 'default' => '']
    );

    add_settings_field(
        'exchange_rate_text',
        'Exchange Rate Text',
        'gw_core_text_field_cb',
        'gw-core-options-header',
        'gw_core_header_section',
        ['label_for' => 'exchange_rate_text', 'default' => '1 GNC = 3,500 TL']
    );

    add_settings_field(
        'help_center_url',
        'Help Center URL',
        'gw_core_text_field_cb',
        'gw-core-options-header',
        'gw_core_header_section',
        ['label_for' => 'help_center_url', 'default' => '#']
    );

    add_settings_field(
        'header_menu_select',
        'Header Menu',
        'gw_core_menu_select_cb',
        'gw-core-options-header',
        'gw_core_header_section',
        ['label_for' => 'header_menu_id', 'default' => '']
    );

    // Footer Settings Group
    register_setting('gw_core_footer_group', 'gw_core_settings');

    add_settings_section(
        'gw_core_footer_section',
        'Footer Configuration',
        'gw_core_footer_section_cb',
        'gw-core-options-footer'
    );

    add_settings_field(
        'footer_menu_1_select',
        'Footer Menu 1 (Quick Links)',
        'gw_core_menu_select_cb',
        'gw-core-options-footer',
        'gw_core_footer_section',
        ['label_for' => 'footer_menu_1_id', 'default' => '']
    );

    add_settings_field(
        'footer_menu_2_select',
        'Footer Menu 2 (Support)',
        'gw_core_menu_select_cb',
        'gw-core-options-footer',
        'gw_core_footer_section',
        ['label_for' => 'footer_menu_2_id', 'default' => '']
    );

    add_settings_field(
        'footer_logo_upload',
        'Footer Logo',
        'gw_core_image_upload_cb',
        'gw-core-options-footer',
        'gw_core_footer_section',
        ['label_for' => 'footer_logo_url', 'default' => '']
    );


    add_settings_field(
        'social_facebook',
        'Facebook URL',
        'gw_core_text_field_cb',
        'gw-core-options-footer',
        'gw_core_footer_section',
        ['label_for' => 'social_facebook', 'default' => '#']
    );

    add_settings_field(
        'social_twitter',
        'Twitter URL',
        'gw_core_text_field_cb',
        'gw-core-options-footer',
        'gw_core_footer_section',
        ['label_for' => 'social_twitter', 'default' => '#']
    );

    add_settings_field(
        'social_instagram',
        'Instagram URL',
        'gw_core_text_field_cb',
        'gw-core-options-footer',
        'gw_core_footer_section',
        ['label_for' => 'social_instagram', 'default' => '#']
    );

    add_settings_field(
        'social_linkedin',
        'LinkedIn URL',
        'gw_core_text_field_cb',
        'gw-core-options-footer',
        'gw_core_footer_section',
        ['label_for' => 'social_linkedin', 'default' => '#']
    );
}
add_action('admin_init', 'gw_core_register_settings');

function gw_core_header_section_cb()
{
    echo '<p>Manage settings for the top header bar.</p>';
}

function gw_core_footer_section_cb()
{
    echo '<p>Manage settings for the footer area.</p>';
}

function gw_core_text_field_cb($args)
{
    $options = get_option('gw_core_settings');
    $val = isset($options[$args['label_for']]) ? $options[$args['label_for']] : $args['default'];
    ?>
    <input type="text" name="gw_core_settings[<?php echo esc_attr($args['label_for']); ?>]"
        value="<?php echo esc_attr($val); ?>" class="regular-text">
    <?php
}

/**
 * Add Menu Item
 */
function gw_core_add_admin_menu()
{
    add_menu_page(
        'GoodnessWallet Settings',
        'GW Settings',
        'manage_options',
        'gw-core-options',
        'gw_core_options_page_html',
        'dashicons-heart', // Icon
        60
    );
}
add_action('admin_menu', 'gw_core_add_admin_menu');

function gw_core_options_page_html()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <?php
        $active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'header';
        ?>
        <h2 class="nav-tab-wrapper">
            <a href="?page=gw-core-options&tab=header"
                class="nav-tab <?php echo $active_tab == 'header' ? 'nav-tab-active' : ''; ?>">Header Settings</a>
            <a href="?page=gw-core-options&tab=footer"
                class="nav-tab <?php echo $active_tab == 'footer' ? 'nav-tab-active' : ''; ?>">Footer Settings</a>
        </h2>

        <form action="options.php" method="post">
            <?php
            if ($active_tab == 'header') {
                settings_fields('gw_core_header_group');
                do_settings_sections('gw-core-options-header');
            } else {
                settings_fields('gw_core_footer_group');
                do_settings_sections('gw-core-options-footer');
            }
            submit_button('Save Settings');
            ?>
        </form>
    </div>
    <?php
}

function gw_core_enqueue_media_uploader($hook)
{
    if ('toplevel_page_gw-core-options' !== $hook) {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_script('gw_core_admin_script', plugin_dir_url(__FILE__) . 'admin.js', array('jquery'), '1.0', true);
}
add_action('admin_enqueue_scripts', 'gw_core_enqueue_media_uploader');

function gw_core_image_upload_cb($args)
{
    $options = get_option('gw_core_settings');
    $val = isset($options[$args['label_for']]) ? $options[$args['label_for']] : $args['default'];
    ?>
    <div>
        <input type="text" name="gw_core_settings[<?php echo esc_attr($args['label_for']); ?>]"
            id="<?php echo esc_attr($args['label_for']); ?>" value="<?php echo esc_attr($val); ?>" class="regular-text">
        <input type="button" class="button-primary gw-upload-btn" value="Upload Image"
            data-target="<?php echo esc_attr($args['label_for']); ?>">
    </div>
    <div style="margin-top: 10px;">
        <img src="<?php echo esc_attr($val); ?>" id="preview_<?php echo esc_attr($args['label_for']); ?>"
            style="max-width: 150px; display: <?php echo $val ? 'block' : 'none'; ?>;">
    </div>
    <?php
}

function gw_core_menu_select_cb($args)
{
    $options = get_option('gw_core_settings');
    $val = isset($options[$args['label_for']]) ? $options[$args['label_for']] : $args['default'];

    $menus = wp_get_nav_menus();
    ?>
        <select name="gw_core_settings[<?php echo esc_attr($args['label_for']); ?>]">
            <option value=""><?php _e('&mdash; Select a Menu &mdash;', 'textdomain'); ?></option>
            <?php foreach ($menus as $menu): ?>
                    <option value="<?php echo esc_attr($menu->term_id); ?>" <?php selected($val, $menu->term_id); ?>>
                        <?php echo esc_html($menu->name); ?>
                    </option>
            <?php endforeach; ?>
        </select>
        <?php
}

/**
 * Helper function to specific option
 */
function gw_get_option($key, $default = '')
{
    $options = get_option('gw_core_settings');
    return isset($options[$key]) ? $options[$key] : $default;
}
