<?php
/**
 * Setup Help Center Page
 * 
 * Automatically creates the Help Center page and adds it to the menu.
 */

function gw_setup_help_center_page()
{
    // 1. Create the page if it doesn't exist
    $page_title = 'Help Center';
    $page_slug = 'help-center';
    $page_content = ''; // Content is in the template
    $page_template = 'template-help-center.php';

    $page_check = get_page_by_path($page_slug);
    $page_id = '';

    if (!isset($page_check->ID)) {
        $page_id = wp_insert_post(array(
            'post_title' => $page_title,
            'post_name' => $page_slug,
            'post_content' => $page_content,
            'post_status' => 'publish',
            'post_type' => 'page',
            'page_template' => $page_template
        ));

        // Save the template choice specifically
        update_post_meta($page_id, '_wp_page_template', $page_template);
    } else {
        $page_id = $page_check->ID;
        // Ensure template is set even if page exists
        $current_template = get_post_meta($page_id, '_wp_page_template', true);
        if ($current_template != $page_template) {
            update_post_meta($page_id, '_wp_page_template', $page_template);
        }
    }

    /* 
     * 2. Menu addition logic moved to centralized inc/setup-menu.php
     * to ensure correct ordering.
     */
    /*
    $menu_name = 'primary'; // Theme location name
    $locations = get_nav_menu_locations();

    if (isset($locations[$menu_name])) {
        $menu_id = $locations[$menu_name];

        // Check if item already exists in menu
        $menu_items = wp_get_nav_menu_items($menu_id);
        $exists = false;

        if ($menu_items) {
            foreach ($menu_items as $item) {
                if ($item->object_id == $page_id) {
                    $exists = true;
                    break;
                }
            }
        }

        if (!$exists) {
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => $page_title,
                'menu-item-object' => 'page',
                'menu-item-object-id' => $page_id,
                'menu-item-type' => 'post_type',
                'menu-item-status' => 'publish'
            ));
        }
    }
    */
}

add_action('init', 'gw_setup_help_center_page');
