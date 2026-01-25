<?php

function gw_scripts()
{
    // Enqueue TailwindCSS from CDN (as used in the HTML mockups)
    wp_enqueue_script('tailwindcss', 'https://cdn.tailwindcss.com', array(), '3.4.0', false);

    // Add the custom config used in the HTML files
    wp_add_inline_script('tailwindcss', "
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'gw': {
                            'sky': '#0EA5E9',
                            'sky-light': '#38BDF8',
                            'sky-dark': '#0284C7',
                            'ocean': '#0369A1',
                            'teal': '#14B8A6',
                            'teal-light': '#5EEAD4',
                            'sage': '#10B981',
                            'cloud': '#F0F9FF',
                            'mist': '#E0F2FE',
                            'frost': '#F8FAFC',
                            'slate': '#475569',
                            'slate-light': '#64748B',
                            'slate-dark': '#334155',
                            'gold': '#F59E0B',
                            'gold-light': '#FCD34D',
                            'gold-dark': '#D97706',
                            'gold-pale': '#FFFBEB',
                        }
                    },
                    fontFamily: {
                        'display': ['Outfit', 'sans-serif'],
                        'body': ['DM Sans', 'sans-serif'],
                        'serif': ['Playfair Display', 'serif'],
                    },
                    boxShadow: {
                        'soft': '0 2px 15px -3px rgba(14, 165, 233, 0.08), 0 4px 6px -4px rgba(14, 165, 233, 0.04)',
                        'soft-lg': '0 10px 40px -10px rgba(14, 165, 233, 0.15)',
                        'card': '0 4px 20px -5px rgba(14, 165, 233, 0.1)',
                        'card-hover': '0 20px 40px -15px rgba(14, 165, 233, 0.2)',
                        'gold': '0 4px 15px -3px rgba(245, 158, 11, 0.3)',
                    },
                }
            }
        }
    ");

    // Enqueue Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap', array(), null);

    // Main stylesheet
    wp_enqueue_style('gw-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'gw_scripts');

function gw_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
}
add_action('after_setup_theme', 'gw_setup');

// Custom Walker for Footer Menu
class GW_Footer_Menu_Walker extends Walker_Nav_Menu
{
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $output .= '<li><a href="' . esc_url($item->url) . '" class="text-gw-slate-light hover:text-gw-sky transition-colors">';
        $output .= esc_html($item->title);
        $output .= '</a>'; // </li> is closed by end_el or via WordPress
    }
}

// Include Shop Shortcode
require get_template_directory() . '/shortcode-shop.php';

/**
 * WooCommerce Template Override
 * Ensures WooCommerce pages use the correct templates instead of page.php or front-page.php
 */
function gw_woocommerce_template_override($template)
{
    // If this is the shop page, product archive, or product taxonomy
    if (is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy()) {
        $new_template = locate_template(array('woocommerce/archive-product.php'));
        if (!empty($new_template)) {
            return $new_template;
        }
    }

    // If this is a single product page
    if (is_product()) {
        $new_template = locate_template(array('woocommerce/single-product.php'));
        if (!empty($new_template)) {
            return $new_template;
        }
    }

    // If this is any other WooCommerce page (cart, checkout, account)
    if (function_exists('is_woocommerce') && is_woocommerce()) {
        $new_template = locate_template(array('woocommerce.php'));
        if (!empty($new_template)) {
            return $new_template;
        }
    }

    // For cart page
    if (function_exists('is_cart') && is_cart()) {
        $new_template = locate_template(array('woocommerce.php'));
        if (!empty($new_template)) {
            return $new_template;
        }
    }

    // For checkout page
    if (function_exists('is_checkout') && is_checkout()) {
        $new_template = locate_template(array('woocommerce.php'));
        if (!empty($new_template)) {
            return $new_template;
        }
    }

    // For account page
    if (function_exists('is_account_page') && is_account_page()) {
        $new_template = locate_template(array('woocommerce.php'));
        if (!empty($new_template)) {
            return $new_template;
        }
    }

    return $template;
}
add_filter('template_include', 'gw_woocommerce_template_override', 99);

/**
 * Remove default WooCommerce wrappers
 */
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);
