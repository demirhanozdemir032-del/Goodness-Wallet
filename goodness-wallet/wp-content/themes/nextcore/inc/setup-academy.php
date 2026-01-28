<?php
/**
 * Auto-setup for Academy Page
 * 
 * Included in functions.php to run once.
 */

function nextcore_setup_academy_page()
{
    // 1. Create Page If Not Exists
    $page_title = 'Volunteer Academy';
    $page_slug = 'volunteer-academy';

    $existing_page = get_page_by_path($page_slug);
    // Fallback check by title if slug search fails (though path is more reliable)
    if (!$existing_page) {
        $existing_page = get_page_by_path($page_slug);
    }

    $page_id = 0;

    if (!$existing_page) {
        // Create the page
        $page_id = wp_insert_post(array(
            'post_title' => $page_title,
            'post_name' => $page_slug,
            'post_content' => '', // Content is in the template
            'post_status' => 'publish',
            'post_author' => 1,
            'post_type' => 'page',
        ));
    } else {
        $page_id = $existing_page->ID;
    }

    if ($page_id) {
        // 2. Set Page Template
        $current_template = get_post_meta($page_id, '_wp_page_template', true);
        if ($current_template !== 'template-academy.php') {
            update_post_meta($page_id, '_wp_page_template', 'template-academy.php');
        }

        /* 
         * 3. Menu addition logic moved to centralized inc/setup-menu.php
         * to ensure correct ordering.
         */
        /*
        $locations = get_nav_menu_locations();
        if (isset($locations['menu-1'])) {
            $menu_id = $locations['menu-1'];

            // Check if item already exists in menu to prevent duplicates
            $menu_items = wp_get_nav_menu_items($menu_id);
            $in_menu = false;

            if ($menu_items) {
                foreach ($menu_items as $item) {
                    if ((int) $item->object_id === $page_id) {
                        $in_menu = true;
                        break;
                    }
                }
            }

            if (!$in_menu) {
                wp_update_nav_menu_item($menu_id, 0, array(
                    'menu-item-title' => 'Academy',
                    'menu-item-object-id' => $page_id,
                    'menu-item-object' => 'page',
                    'menu-item-status' => 'publish',
                    'menu-item-type' => 'post_type',
                ));
            }
        }
        */
    }
}
// Hook into admin_init or init. Using admin_init so it runs when user visits dashboard, 
// or just init to ensure it runs immediately if they visit front-end.
// We'll use a check to avoid running every time if possible, but for 'ensure' logic it's okay for now.
add_action('init', 'nextcore_setup_academy_page');
