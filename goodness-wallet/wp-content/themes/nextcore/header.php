<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package nextcore
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<div id="page" class="site">
		<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'nextcore'); ?></a>

		<?php if (is_checkout()): ?>
			<!-- ==========================================
		 MINIMAL HEADER (Checkout)
		 ========================================== -->
			<header class="bg-white border-b border-slate-100">
				<div class="max-w-7xl mx-auto px-6 lg:px-12 py-5">
					<div class="flex items-center justify-between">
						<!-- Logo -->
						<a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-3">
							<div
								class="w-10 h-10 bg-gradient-to-br from-gw-sky to-gw-teal rounded-xl flex items-center justify-center">
								<svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
										d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
								</svg>
							</div>
							<span
								class="font-display font-semibold text-slate-900 hidden sm:block"><?php bloginfo('name'); ?></span>
						</a>

						<!-- Secure Badge -->
						<div class="flex items-center gap-2 text-gw-slate-light">
							<svg class="w-5 h-5 text-gw-sage" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
									d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
							</svg>
							<span class="text-sm font-medium">Güvenli Ödeme</span>
						</div>
					</div>
				</div>
			</header>
		<?php else: ?>
			<!-- ========================================
		 TOP BAR - Exchange Rate, Language, Help
		 ======================================== -->
			<div class="bg-gw-mist/60 border-b border-gw-sky/10">
				<!-- Used 'max-w-7xl' to match the footer alignment EXACTLY -->
				<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2">
					<div class="flex items-center justify-between text-sm">
						<!-- Exchange Rate - Left Aligned -->
						<div class="flex items-center gap-2 text-gw-slate-light">
							<span class="inline-flex items-center justify-center p-1 bg-gw-teal/10 rounded-full">
								<svg class="w-3.5 h-3.5 text-gw-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
										d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
								</svg>
							</span>
							<span class="hidden sm:inline">Döviz Kuru:</span>
							<span
								class="rate-highlight font-medium text-gw-slate bg-gw-sky/10 px-2 py-0.5 rounded text-xs sm:text-sm">
								<?php echo esc_html(function_exists('gw_get_option') ? gw_get_option('exchange_rate_text', '1 GNC = 3,500 TL') : '1 GNC = 3,500 TL'); ?>
							</span>
						</div>

						<!-- Right Side: Language & Help - Right Aligned -->
						<div class="flex items-center gap-6">
							<!-- Language Selector -->
							<div class="flex items-center gap-1 cursor-pointer group">
								<svg class="w-4 h-4 text-gw-slate-light group-hover:text-gw-sky transition-colors"
									fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
										d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
								</svg>
								<span
									class="text-gw-slate text-xs sm:text-sm font-medium group-hover:text-gw-sky transition-colors">TR</span>
								<svg class="w-3 h-3 text-gw-slate-light group-hover:text-gw-sky transition-colors"
									fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
										d="M19 9l-7 7-7-7" />
								</svg>
							</div>

							<!-- Help Center -->
							<a href="<?php echo esc_url(nextcore_get_page_url_by_slug('help-center')); ?>"
								class="flex items-center gap-1.5 text-gw-slate-light hover:text-gw-sky transition-colors group">
								<svg class="w-4 h-4 group-hover:text-gw-sky transition-colors" fill="none"
									stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
										d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
								</svg>
								<span
									class="hidden sm:inline text-xs sm:text-sm font-medium group-hover:text-gw-sky transition-colors">Help
									Center</span>
							</a>
						</div>
					</div>
				</div>
			</div>

			<!-- ========================================
		 MAIN HEADER - Sticky Navigation
		 ======================================== -->
			<header id="masthead" class="site-header bg-white shadow-soft sticky top-0 z-50">
				<!-- Symmetrical Layout: Fixed width wings ensure the center is truly centered -->
				<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">

					<!-- Left: Logo (Fixed Width for Symmetry) -->
					<div class="site-branding flex items-center justify-start flex-shrink-0">
						<?php
						$header_logo = function_exists('gw_get_option') ? gw_get_option('header_logo_upload') : '';
						if ($header_logo) {
							?>
							<a href="<?php echo esc_url(home_url('/')); ?>" class="block">
								<img src="<?php echo esc_url($header_logo); ?>" alt="<?php bloginfo('name'); ?>"
									class="h-10 w-auto">
							</a>
							<?php
						} elseif (has_custom_logo()) {
							the_custom_logo();
						} else {
							?>
							<a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2 group">
								<!-- Logo Icon -->
								<div class="relative w-9 h-9 lg:w-10 lg:h-10">
									<div
										class="absolute inset-0 bg-gradient-to-br from-gw-sky to-gw-teal rounded-xl rotate-6 group-hover:rotate-12 transition-transform duration-300">
									</div>
									<div
										class="absolute inset-0 bg-white rounded-xl flex items-center justify-center shadow-sm">
										<svg class="w-5 h-5 lg:w-6 lg:h-6 text-gw-sky" viewBox="0 0 24 24" fill="currentColor">
											<path
												d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
										</svg>
									</div>
								</div>
								<!-- Logo Text -->
								<span class="font-display font-semibold text-xl lg:text-2xl">
									<span class="text-gw-slate-dark">Goodness</span><span class="text-gw-sky">Wallet</span>
								</span>
							</a>
							<?php
						}
						?>
					</div><!-- .site-branding -->

					<!-- Center: Navigation -->
					<nav id="site-navigation" class="main-navigation hidden lg:flex flex-1 justify-center">
						<ul class="flex items-center gap-6 xl:gap-10 text-sm font-medium text-gw-slate list-none m-0 p-0">
							<?php
							$header_menu_id = function_exists('gw_get_option') ? gw_get_option('header_menu_id') : '';
							$menu_args = array(
								'container' => false,
								'items_wrap' => '%3$s', // Return only LI items
								'fallback_cb' => '__return_false',
								'depth' => 1,
								'echo' => true,
							);

							if ($header_menu_id) {
								$menu_args['menu'] = $header_menu_id;
							} else {
								$menu_args['theme_location'] = 'menu-1';
							}

							wp_nav_menu($menu_args);
							?>
						</ul>
					</nav><!-- #site-navigation -->

					<!-- Right Actions -->
					<div class="flex items-center justify-end gap-2 lg:gap-4 flex-shrink-0">

						<!-- GNC Balance Pill -->
						<div
							class="hidden md:flex items-center bg-gw-sky/10 rounded-full px-4 py-2 border border-gw-sky/20">
							<div class="flex items-center gap-2">
								<div class="w-5 h-5 rounded-full bg-gw-sky flex items-center justify-center text-white">
									<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
											d="M13 10V3L4 14h7v7l9-11h-7z" />
									</svg>
								</div>
								<span class="font-bold text-gw-slate-dark text-sm">0 GNC</span>
								<svg class="w-4 h-4 text-gw-slate-light" fill="none" stroke="currentColor"
									viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
										d="M19 9l-7 7-7-7" />
								</svg>
							</div>
						</div>

						<!-- Search -->
						<button class="icon-btn p-2 text-gw-slate-light hover:text-gw-sky" aria-label="Arama">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
									d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
							</svg>
						</button>

						<!-- User Profile -->
						<a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>"
							class="icon-btn p-2 text-gw-slate-light hover:text-gw-sky" aria-label="Kullanıcı Profili">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
									d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
							</svg>
						</a>

						<!-- Cart -->
						<a href="<?php echo esc_url(wc_get_cart_url()); ?>"
							class="icon-btn relative p-2 text-gw-slate-light hover:text-gw-sky" aria-label="Sepet">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
									d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
							</svg>
							<!-- Cart badge -->
							<span
								class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-gw-teal text-white text-xs font-medium rounded-full flex items-center justify-center">
								<?php echo WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
							</span>
						</a>

						<!-- Mobile Menu Toggle -->
						<button id="mobile-menu-btn" class="lg:hidden icon-btn p-2 text-gw-slate-light hover:text-gw-sky"
							aria-controls="primary-menu" aria-expanded="false">
							<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
									d="M4 6h16M4 12h16M4 18h16" />
							</svg>
						</button>
					</div>
				</div>
			</header><!-- #masthead -->
		<?php endif; ?>