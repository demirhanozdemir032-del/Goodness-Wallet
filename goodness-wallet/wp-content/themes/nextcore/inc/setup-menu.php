<?php
/**
 * Setup Menu Structure
 * 
 * Enforces the logical order of menu items and removes unwanted items (FAQ from header).
 * Logical Order: Home > About Us > Academy > Impact > Help Center > Contact
 */

function nextcore_setup_logical_menu()
{
    // Prevent conflict with manual menu saving
    // Only run this ONCE programmatically, then let user manage it.
    if (get_option('nextcore_logical_menu_setup_v3')) {
        return;
    }
    // Define the desired structure
    // Key: slugs (or special 'home'), Value: Label
    $desired_structure = [
        'home' => 'Anasayfa',
        'shop' => 'Mağaza',
        'impact' => 'Etkimiz',
        'academy' => 'Akademi',
        'about-us' => 'Hakkımızda',
        'contact' => 'İletişim'
    ];

    $menu_name = 'Primary';
    $menu_location = 'menu-1';

    // 1. Get or Create Menu
    $menu_exists = wp_get_nav_menu_object($menu_name);
    if (!$menu_exists) {
        $menu_id = wp_create_nav_menu($menu_name);
    } else {
        $menu_id = $menu_exists->term_id;
    }

    // Set location
    $locations = get_theme_mod('nav_menu_locations');
    if (!isset($locations[$menu_location]) || $locations[$menu_location] !== $menu_id) {
        $locations[$menu_location] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);
    }

    // 2. Clear Exisiting Menu (to ensure clean slate and correct order)
    // IMPORTANT: This is a bit aggressive but ensures order.
    // To avoid clear-rebuild loop on every load, we check a simplified condition or just do it once via transient/flag, 
    // OR we can be smarter and just reorder existing items if they exist.
    // For this task, "Fixing" the menu implies we want to enforce this state.

    // Let's remove ALL items first to start fresh.
    $existing_items = wp_get_nav_menu_items($menu_id);
    if ($existing_items) {
        foreach ($existing_items as $item) {
            wp_delete_post($item->ID);
        }
    }

    // 3. Add Items in Order
    foreach ($desired_structure as $key => $label) {

        // Setup default args
        $args = [
            'menu-item-title' => $label,
            'menu-item-status' => 'publish'
        ];

        if ($key === 'home') {
            $args['menu-item-type'] = 'custom';
            $args['menu-item-url'] = home_url('/');
        } else {
            $page = null;

            // Special handling for Shop if WooCommerce is active
            if ($key === 'shop' && function_exists('wc_get_page_id')) {
                $shop_id = wc_get_page_id('shop');
                if ($shop_id > 0) {
                    $page = get_post($shop_id);
                }
            }

            // General lookup
            if (!$page) {
                // 1. Try by absolute path/slug
                $page = get_page_by_path($key);
            }

            // 2. Try by title (WP_Query replacement)
            if (!$page) {
                $query = new WP_Query([
                    'post_type' => 'page',
                    'title' => $label,
                    'post_status' => 'all',
                    'posts_per_page' => 1,
                    'no_found_rows' => true,
                    'ignore_sticky_posts' => true,
                    'update_post_term_cache' => false,
                    'update_post_meta_cache' => false,
                ]);

                if (!empty($query->posts)) {
                    $page = $query->posts[0];
                }
            }

            if ($page) {
                $args['menu-item-type'] = 'post_type';
                $args['menu-item-object'] = 'page';
                $args['menu-item-object-id'] = $page->ID;
            } else {
                continue; // Skip if page not found
            }
        }

        wp_update_nav_menu_item($menu_id, 0, $args);
    }

    // Mark as done so it doesn't conflict with manual edits later
    update_option('nextcore_logical_menu_setup_v3', true);
}



// Hook to 'init', but it will bail out early if already run.
add_action('init', 'nextcore_setup_logical_menu', 20);
