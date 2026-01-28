<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package nextcore
 */

?>

<footer id="colophon" class="footer-gradient border-t border-gw-sky/10">

	<!-- Main Footer Content -->
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-8">

			<!-- Column 1: Brand & Mission -->
			<div class="lg:col-span-1">
				<!-- Logo -->
				<a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2 mb-5">
					<?php
					$footer_logo = function_exists('gw_get_option') ? gw_get_option('footer_logo_upload') : '';
					if ($footer_logo): ?>
						<img src="<?php echo esc_url($footer_logo); ?>" alt="<?php bloginfo('name'); ?>"
							class="h-10 w-auto">
					<?php elseif (has_custom_logo()): ?>
						<?php the_custom_logo(); ?>
					<?php else: ?>
						<div class="relative w-8 h-8">
							<div class="absolute inset-0 bg-gradient-to-br from-gw-sky to-gw-teal rounded-lg rotate-6">
							</div>
							<div class="absolute inset-0 bg-white rounded-lg flex items-center justify-center shadow-sm">
								<svg class="w-4 h-4 text-gw-sky" viewBox="0 0 24 24" fill="currentColor">
									<path
										d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
								</svg>
							</div>
						</div>
						<span class="font-display font-semibold text-lg">
							<span class="text-gw-slate-dark">Goodness</span><span class="text-gw-sky">Wallet</span>
						</span>
					<?php endif; ?>
				</a>

				<!-- Mission Statement -->
				<p class="text-gw-slate-light text-sm leading-relaxed mb-6">
					Radikal şeffaflığa inanıyoruz. Her GNC jetonu, her satın alma, her burs — tamamen
					izlenebilir. Birlikte, ticaret ve şefkat arasında bir köprü kuruyoruz.
				</p>

				<!-- Social Links -->
				<div class="flex items-center gap-3">
					<?php if (function_exists('gw_get_option') && $fb = gw_get_option('social_facebook', '#')): ?>
						<a href="<?php echo esc_url($fb); ?>"
							class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-gw-sky/10 text-gw-slate-light hover:text-gw-sky hover:border-gw-sky/30 hover:shadow-soft transition-all"
							aria-label="Facebook">
							<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
								<path
									d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
							</svg>
						</a>
					<?php endif; ?>

					<?php if (function_exists('gw_get_option') && $tw = gw_get_option('social_twitter', '#')): ?>
						<a href="<?php echo esc_url($tw); ?>"
							class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-gw-sky/10 text-gw-slate-light hover:text-gw-sky hover:border-gw-sky/30 hover:shadow-soft transition-all"
							aria-label="Twitter">
							<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
								<path
									d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
							</svg>
						</a>
					<?php endif; ?>

					<?php if (function_exists('gw_get_option') && $ig = gw_get_option('social_instagram', '#')): ?>
						<a href="<?php echo esc_url($ig); ?>"
							class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-gw-sky/10 text-gw-slate-light hover:text-gw-sky hover:border-gw-sky/30 hover:shadow-soft transition-all"
							aria-label="Instagram">
							<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
								<path
									d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" />
							</svg>
						</a>
					<?php endif; ?>

					<?php if (function_exists('gw_get_option') && $li = gw_get_option('social_linkedin', '#')): ?>
						<a href="<?php echo esc_url($li); ?>"
							class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-gw-sky/10 text-gw-slate-light hover:text-gw-sky hover:border-gw-sky/30 hover:shadow-soft transition-all"
							aria-label="LinkedIn">
							<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
								<path
									d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
							</svg>
						</a>
					<?php endif; ?>
				</div>
			</div>

			<!-- Column 2: Quick Links -->
			<div>
				<h4 class="font-display font-semibold text-gw-slate-dark mb-4">Hızlı Bağlantılar</h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-2',
						'menu_id' => 'footer-menu-1',
						'menu_class' => 'space-y-3',
						'container' => false,
						'fallback_cb' => false,
						'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
						'link_before' => '<span class="text-sm text-gw-slate-light hover:text-gw-sky transition-colors">',
						'link_after' => '</span>',
					)
				);
				?>
			</div>

			<!-- Column 3: Legal & Support -->
			<div>
				<h4 class="font-display font-semibold text-gw-slate-dark mb-4">Destek</h4>
				<!-- Placeholder manually for now as per mockup structure -->
				<ul class="space-y-3">
					<li><a href="<?php echo esc_url(nextcore_get_page_url_by_slug('help-center')); ?>"
							class="text-sm text-gw-slate-light hover:text-gw-sky transition-colors">Yardım Merkezi</a>
					</li>
					<li><a href="#" class="text-sm text-gw-slate-light hover:text-gw-sky transition-colors">Bize
							Ulaşın</a></li>
					<li><a href="<?php echo esc_url(nextcore_get_page_url_by_slug('faq')); ?>"
							class="text-sm text-gw-slate-light hover:text-gw-sky transition-colors">SSS</a>
					</li>
				</ul>
			</div>

			<!-- Column 4: Newsletter & Trust Badges -->
			<div>
				<h4 class="font-display font-semibold text-gw-slate-dark mb-4">İyilik Listemize Katılın</h4>
				<p class="text-sm text-gw-slate-light mb-4">Etki hikayeleri, yeni ürünler ve iyiliği yayma yolları
					hakkında güncellemeler alın.</p>

				<form class="mb-8">
					<div class="flex gap-2">
						<input type="email" placeholder="E-posta adresiniz"
							class="newsletter-input flex-1 px-4 py-3 text-sm bg-white border border-gw-sky/20 rounded-xl text-gw-slate placeholder:text-gw-slate-light/60 transition-all"
							required>
						<button type="submit"
							class="px-4 py-3 bg-gradient-to-r from-gw-sky to-gw-sky-dark text-white rounded-xl hover:shadow-soft transition-all"
							aria-label="Abone Ol">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
									d="M13 7l5 5m0 0l-5 5m5-5H6" />
							</svg>
						</button>
					</div>
				</form>
			</div>

		</div>
	</div>

	<!-- Footer Bottom Bar -->
	<div class="border-t border-gw-sky/10">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
			<div class="flex flex-col sm:flex-row items-center justify-between gap-4">
				<p class="text-sm text-gw-slate-light text-center sm:text-left">
					© <?php echo date('Y'); ?> GoodnessWallet. Daha iyi bir dünya için
					<svg class="inline w-4 h-4 text-gw-teal mx-0.5" fill="currentColor" viewBox="0 0 20 20">
						<path fill-rule="evenodd"
							d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
							clip-rule="evenodd" />
					</svg>
					ile yapıldı.
				</p>

				<!-- Legal Links -->
				<div class="flex items-center gap-4 text-sm">
					<a href="<?php echo esc_url(nextcore_get_page_url_by_slug('gizlilik-sozlesmesi')); ?>"
						class="text-gw-slate-light hover:text-gw-sky transition-colors">
						Gizlilik Sözleşmesi
					</a>
					<span class="text-gw-slate-light/50">|</span>
					<a href="<?php echo esc_url(nextcore_get_page_url_by_slug('kullanim-sartlari')); ?>"
						class="text-gw-slate-light hover:text-gw-sky transition-colors">
						Kullanım Şartları
					</a>
				</div>
			</div>
		</div>
	</div>
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>