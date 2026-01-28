<?php
/**
 * Auto-setup for FAQ Page
 */

function nextcore_setup_faq_page()
{
    // 1. Create Page If Not Exists
    $page_title = 'FAQ';
    $page_slug = 'faq';

    $existing_page = get_page_by_path($page_slug);
    if (!$existing_page) {
        $existing_page = get_page_by_path($page_slug);
    }

    $page_id = 0;

    if (!$existing_page) {
        // Create the page
        $page_id = wp_insert_post(array(
            'post_title' => $page_title,
            'post_name' => $page_slug,
            'post_content' => '',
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
        if ($current_template !== 'template-faq.php') {
            update_post_meta($page_id, '_wp_page_template', 'template-faq.php');
        }

        /* 
         * 3. Removed from Menu as per user request (User asked to remove FAQ from header menu).
         * If it exists, we will leave it for the centralized menu cleaner to handle, 
         * or we could explicitly remove it here. Let's leave it passive.
         */
    }
}
add_action('init', 'nextcore_setup_faq_page');
