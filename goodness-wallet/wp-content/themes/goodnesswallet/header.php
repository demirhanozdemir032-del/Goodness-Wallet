<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS CDN - Loaded FIRST -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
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
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap"
        rel="stylesheet">

    <?php wp_head(); ?>

    <style>
        /* CRITICAL: Force full-width layout */
        html,
        body {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow-x: hidden;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: #475569;
            background-color: #FFFFFF !important;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            min-height: 100vh;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Outfit', sans-serif;
        }

        /* Wallet pill gradient border */
        .wallet-pill {
            white-space: nowrap;
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.08) 0%, rgba(20, 184, 166, 0.08) 100%);
            border: 1px solid rgba(14, 165, 233, 0.2);
            transition: all 0.3s ease;
        }

        .wallet-pill:hover {
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.12) 0%, rgba(20, 184, 166, 0.12) 100%);
            border-color: rgba(14, 165, 233, 0.35);
            box-shadow: 0 4px 20px -5px rgba(14, 165, 233, 0.2);
        }

        /* Hero gradient background */
        .hero-gradient {
            background: radial-gradient(ellipse 80% 50% at 50% -20%, rgba(14, 165, 233, 0.08) 0%, transparent 50%), radial-gradient(ellipse 60% 40% at 80% 80%, rgba(20, 184, 166, 0.06) 0%, transparent 50%), linear-gradient(180deg, #F0F9FF 0%, #FFFFFF 100%);
        }

        .deco-circle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        /* Navigation link hover effect */
        .nav-link {
            position: relative;
            transition: color 0.3s ease;
            white-space: nowrap;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #0EA5E9, #14B8A6);
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* CTA Button shine effect */
        .btn-primary {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #0EA5E9 0%, #0284C7 100%);
            transition: all 0.3s ease;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px -10px rgba(14, 165, 233, 0.4);
        }

        /* Trust badge cards */
        .trust-badge {
            background: linear-gradient(135deg, #FFFFFF 0%, #F8FAFC 100%);
            border: 1px solid rgba(14, 165, 233, 0.1);
            transition: all 0.3s ease;
        }

        .trust-badge:hover {
            border-color: rgba(14, 165, 233, 0.25);
            box-shadow: 0 8px 30px -10px rgba(14, 165, 233, 0.15);
            transform: translateY(-3px);
        }

        /* Footer gradient */
        .footer-gradient {
            background: linear-gradient(180deg, #F8FAFC 0%, #F0F9FF 100%);
        }

        .mobile-menu-overlay {
            backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.95);
        }

        .rate-highlight {
            white-space: nowrap;
            background: linear-gradient(90deg, rgba(14, 165, 233, 0.1), rgba(20, 184, 166, 0.1));
            border-radius: 6px;
            padding: 2px 10px;
        }

        .newsletter-input:focus {
            outline: none;
            border-color: #0EA5E9;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }

        .icon-btn {
            transition: all 0.2s ease;
        }

        .icon-btn:hover {
            color: #0EA5E9;
            transform: scale(1.1);
        }

        /* Animations */
        .stagger-1 {
            animation-delay: 0.1s;
        }

        .stagger-2 {
            animation-delay: 0.2s;
        }

        .stagger-3 {
            animation-delay: 0.3s;
        }

        .stagger-4 {
            animation-delay: 0.4s;
        }

        /* Accessibility */
        *:focus-visible {
            outline: 2px solid #0EA5E9;
            outline-offset: 2px;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        /* GW Menu Classes - FORCE FIXED */
        .gw-nav-menu {
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            gap: 2rem !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .gw-nav-menu li {
            list-style: none !important;
            margin: 0 !important;
            white-space: nowrap !important;
        }

        .gw-nav-menu a {
            font-weight: 500;
            color: #475569;
            transition: color 0.3s;
            position: relative;
            display: block;
            padding: 0.5rem 0;
        }

        .gw-nav-menu a:hover {
            color: #0EA5E9;
        }

        .gw-nav-menu a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #0EA5E9, #14B8A6);
            transition: width 0.3s;
        }

        .gw-nav-menu a:hover::after {
            width: 100%;
        }

        /* Force Header Layout */
        .gw-header-container {
            width: 100%;
            max-width: 80rem;
            margin: 0 auto;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        @media (min-width: 640px) {
            .gw-header-container {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }

        @media (min-width: 1024px) {
            .gw-header-container {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }
    </style>
</head>

<?php
// Get plugin settings
$exchange_rate = function_exists('gw_get_option') ? gw_get_option('gw_exchange_rate', '1 GNC = 3,500 TL') : '1 GNC = 3,500 TL';
$header_logo = function_exists('gw_get_option') ? gw_get_option('gw_header_logo', '') : '';
$wallet_text = function_exists('gw_get_option') ? gw_get_option('gw_header_wallet_text', '0 GNC') : '0 GNC';
$show_search = function_exists('gw_get_option') ? gw_get_option('gw_header_show_search', '1') : '1';
$show_profile = function_exists('gw_get_option') ? gw_get_option('gw_header_show_profile', '1') : '1';
$show_cart = function_exists('gw_get_option') ? gw_get_option('gw_header_show_cart', '1') : '1';
$show_language = function_exists('gw_get_option') ? gw_get_option('gw_topbar_show_language', '1') : '1';
$help_url = function_exists('gw_get_option') ? gw_get_option('gw_topbar_help_url', '#') : '#';
$desktop_menu_id = function_exists('gw_get_option') ? gw_get_option('gw_header_desktop_menu', '') : '';
?>

<body <?php body_class('min-h-screen flex flex-col'); ?>>

    <!-- ========================================
         TOP BAR
         ======================================== -->
    <div class="bg-gw-mist/60 border-b border-gw-sky/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-10 text-sm">
                <div class="flex items-center gap-2 text-gw-slate-light">
                    <svg class="w-4 h-4 text-gw-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                    <span class="hidden sm:inline">Exchange Rate:</span>
                    <span
                        class="rate-highlight font-medium text-gw-slate"><?php echo esc_html($exchange_rate); ?></span>
                </div>
                <div class="flex items-center gap-4 sm:gap-6">
                    <?php if ($show_language === '1'): ?>
                        <div class="relative">
                            <button
                                class="flex items-center gap-1.5 text-gw-slate-light hover:text-gw-sky transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                </svg>
                                <span class="hidden sm:inline">EN</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>
                    <?php endif; ?>
                    <a href="<?php echo esc_url($help_url); ?>"
                        class="flex items-center gap-1.5 text-gw-slate-light hover:text-gw-sky transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="hidden sm:inline">Help Center</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================
         MAIN HEADER - Sticky Navigation
         ======================================== -->
    <header class="sticky top-0 z-50 bg-white shadow-soft">
        <div class="gw-header-container">
            <div class="flex items-center justify-between h-16 lg:h-20 gap-4 lg:gap-8">

                <!-- Logo -->
                <a href="<?php echo home_url('/'); ?>" class="flex items-center gap-2 group shrink-0">
                    <?php if ($header_logo): ?>
                        <img src="<?php echo esc_url($header_logo); ?>" alt="GoodnessWallet Logo"
                            class="h-10 lg:h-12 w-auto">
                    <?php else: ?>
                        <div class="relative w-9 h-9 lg:w-10 lg:h-10">
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-gw-sky to-gw-teal rounded-xl rotate-6 group-hover:rotate-12 transition-transform duration-300">
                            </div>
                            <div class="absolute inset-0 bg-white rounded-xl flex items-center justify-center shadow-sm">
                                <svg class="w-5 h-5 lg:w-6 lg:h-6 text-gw-sky" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                                </svg>
                            </div>
                        </div>
                        <span class="font-display font-semibold text-xl lg:text-2xl">
                            <span class="text-gw-slate-dark">Goodness</span><span class="text-gw-sky">Wallet</span>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-8">
                    <?php
                    if ($desktop_menu_id) {
                        wp_nav_menu(array(
                            'menu' => $desktop_menu_id,
                            'container' => false,
                            'menu_class' => 'gw-nav-menu',
                            'depth' => 1,
                            'fallback_cb' => false,
                        ));
                    } else {
                        // Fallback static menu
                        ?>
                        <a href="<?php echo home_url('/'); ?>"
                            class="nav-link font-medium text-gw-slate hover:text-gw-sky">Home</a>
                        <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>"
                            class="nav-link font-medium text-gw-slate hover:text-gw-sky">Shop</a>
                        <a href="#" class="nav-link font-medium text-gw-slate hover:text-gw-sky">Our Impact</a>
                        <a href="#" class="nav-link font-medium text-gw-slate hover:text-gw-sky">Volunteer Academy</a>
                        <?php
                    }
                    ?>
                </nav>

                <!-- Right Actions -->
                <div class="flex items-center gap-3 lg:gap-4 shrink-0">
                    <a href="#" class="wallet-pill hidden sm:flex items-center gap-2 px-4 py-2 rounded-full">
                        <div
                            class="flex items-center justify-center w-6 h-6 bg-gradient-to-br from-gw-sky to-gw-teal rounded-full">
                            <svg class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M21 18v1c0 1.1-.9 2-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h14c1.1 0 2 .9 2 2v1h-9a2 2 0 00-2 2v8a2 2 0 002 2h9zm-9-2h10V8H12v8zm4-2.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z" />
                            </svg>
                        </div>
                        <span
                            class="font-display font-semibold text-gw-slate-dark"><?php echo esc_html($wallet_text); ?></span>
                    </a>

                    <?php if ($show_search === '1'): ?>
                        <button class="icon-btn p-2 text-gw-slate-light hover:text-gw-sky" aria-label="Search">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    <?php endif; ?>

                    <?php if ($show_profile === '1'): ?>
                        <button class="icon-btn p-2 text-gw-slate-light hover:text-gw-sky" aria-label="Profile">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </button>
                    <?php endif; ?>

                    <?php if ($show_cart === '1'): ?>
                        <button class="icon-btn relative p-2 text-gw-slate-light hover:text-gw-sky" aria-label="Cart">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span
                                class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-gw-teal text-white text-xs font-medium rounded-full flex items-center justify-center">0</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>