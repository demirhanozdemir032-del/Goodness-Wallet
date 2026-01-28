<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package nextcore
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function nextcore_body_classes($classes)
{
	// Adds a class of hfeed to non-singular pages.
	if (!is_singular()) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if (!is_active_sidebar('sidebar-1')) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter('body_class', 'nextcore_body_classes');

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function nextcore_pingback_header()
{
	if (is_singular() && pings_open()) {
		printf('<link rel="pingback" href="%s">', esc_url(get_bloginfo('pingback_url')));
	}
}

/**
 * Auto-create the "About Us" and "Contact" pages on theme setup if they don't exist.
 * Also adds them to the Primary Menu.
 */
function nextcore_create_initial_pages()
{
	$pages_to_create = array(
		'about-us' => array(
			'title' => 'Hakkımızda',
			'template' => 'template-about.php',
		),
		'contact' => array(
			'title' => 'İletişim',
			'template' => 'template-contact.php',
		),
		'impact' => array(
			'title' => 'Etkimiz',
			'template' => 'template-impact.php',
		),
	);

	$created_page_ids = array();

	foreach ($pages_to_create as $slug => $page_data) {
		$page_check = get_page_by_path($slug);
		$page_id = null;

		if (!isset($page_check->ID)) {
			$new_page = array(
				'post_type' => 'page',
				'post_title' => $page_data['title'],
				'post_name' => $slug,
				'post_status' => 'publish',
				'post_author' => 1,
				'post_content' => '',
			);
			$page_id = wp_insert_post($new_page);
		} else {
			$page_id = $page_check->ID;
		}

		if ($page_id) {
			$current_template = get_post_meta($page_id, '_wp_page_template', true);
			if ($page_data['template'] !== $current_template) {
				update_post_meta($page_id, '_wp_page_template', $page_data['template']);
			}
			$created_page_ids[$slug] = $page_id;
		}
	}

	// Add to Menu
	$menu_name = 'Primary';
	$menu_exists = wp_get_nav_menu_object($menu_name);

	// If menu doesn't exist, create it
	if (!$menu_exists) {
		$menu_id = wp_create_nav_menu($menu_name);

		// Assign to primary location
		$locations = get_theme_mod('nav_menu_locations');
		$locations['menu-1'] = $menu_id; // 'menu-1' is the location ID defined in setup
		set_theme_mod('nav_menu_locations', $locations);
	} else {
		$menu_id = $menu_exists->term_id;
	}

	/*
	 * Menu logic moved to inc/setup-menu.php
	 */
	/*
	if ($menu_id) {
		// Add Home link if not exists
		if (!nextcore_menu_item_exists($menu_id, home_url('/'))) {
			wp_update_nav_menu_item($menu_id, 0, array(
				'menu-item-title' => __('Home', 'nextcore'),
				'menu-item-url' => home_url('/'),
				'menu-item-status' => 'publish',
				'menu-item-type' => 'custom',
			));
		}

		// Add pages
		foreach ($created_page_ids as $slug => $page_id) {
			if (!nextcore_menu_item_exists_by_object($menu_id, $page_id)) {
				wp_update_nav_menu_item($menu_id, 0, array(
					'menu-item-title' => $pages_to_create[$slug]['title'],
					'menu-item-object' => 'page',
					'menu-item-object-id' => $page_id,
					'menu-item-type' => 'post_type',
					'menu-item-status' => 'publish',
				));
			}
		}
	}
	*/
}

/**
 * Check if a menu item exists by URL
 */
function nextcore_menu_item_exists($menu_id, $url)
{
	$items = wp_get_nav_menu_items($menu_id);
	if (!$items)
		return false;
	foreach ($items as $item) {
		if (rtrim($item->url, '/') == rtrim($url, '/'))
			return true;
	}
	return false;
}

/**
 * Check if a menu item exists by object ID
 */
function nextcore_menu_item_exists_by_object($menu_id, $object_id)
{
	$items = wp_get_nav_menu_items($menu_id);
	if (!$items)
		return false;
	foreach ($items as $item) {
		if ($item->object_id == $object_id)
			return true;
	}
	return false;
}

// Run this on init to ensure it checks on frontend load as well.
add_action('init', 'nextcore_create_initial_pages');

/**
 * Helper to get page URL by slug, robust against permalink settings.
 * Returns # if page not found.
 */
function nextcore_get_page_url_by_slug($slug)
{
	if (!$slug)
		return '#';

	// First try by path (most accurate)
	$page = get_page_by_path($slug);

	if ($page) {
		return get_permalink($page->ID);
	}

	// Fallback: try querying args if get_page_by_path fails for some reason
	$args = array(
		'name' => $slug,
		'post_type' => 'page',
		'post_status' => 'publish',
		'numberposts' => 1
	);
	$my_posts = get_posts($args);
	if ($my_posts) {
		return get_permalink($my_posts[0]->ID);
	}

	return '#';
}
