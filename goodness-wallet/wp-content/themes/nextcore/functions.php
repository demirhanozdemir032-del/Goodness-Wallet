<?php
/**
 * nextcore functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package nextcore
 */

if (!defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function nextcore_setup()
{
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on nextcore, use a find and replace
	 * to change 'nextcore' to the name of your theme in all the template files.
	 */
	load_theme_textdomain('nextcore', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support('title-tag');

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__('Primary', 'nextcore'),
		)
	);

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'nextcore_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height' => 250,
			'width' => 250,
			'flex-width' => true,
			'flex-height' => true,
		)
	);

	// Add WooCommerce support
	add_theme_support('woocommerce');
}
add_action('after_setup_theme', 'nextcore_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function nextcore_content_width()
{
	$GLOBALS['content_width'] = apply_filters('nextcore_content_width', 640);
}
add_action('after_setup_theme', 'nextcore_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function nextcore_widgets_init()
{
	register_sidebar(
		array(
			'name' => esc_html__('Sidebar', 'nextcore'),
			'id' => 'sidebar-1',
			'description' => esc_html__('Add widgets here.', 'nextcore'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="widget-title">',
			'after_title' => '</h2>',
		)
	);
}
add_action('widgets_init', 'nextcore_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function nextcore_scripts()
{
	wp_enqueue_style('nextcore-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_enqueue_style('nextcore-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Outfit:wght@300;400;500;600;700;800&display=swap', array(), null);
	wp_enqueue_style('nextcore-tailwind', get_template_directory_uri() . '/assets/css/output.css', array(), file_exists(get_template_directory() . '/assets/css/output.css') ? filemtime(get_template_directory() . '/assets/css/output.css') : _S_VERSION);

	// Shop page specific styles
	if (is_shop() || is_product_taxonomy() || is_product()) {
		wp_enqueue_style('nextcore-shop-styles', get_template_directory_uri() . '/assets/css/shop-styles.css', array('nextcore-tailwind'), '1.0.0');
	}

	wp_style_add_data('nextcore-style', 'rtl', 'replace');

	wp_enqueue_script('nextcore-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);

	// Custom Cart Logic (Replaces standard wc-cart on cart page to fix reload issues)
	if (is_cart()) {
		// Remove standard WC cart script to prevent conflicts/reloads
		wp_dequeue_script('wc-cart');

		wp_enqueue_script('nextcore-custom-cart', get_template_directory_uri() . '/js/custom-cart.js', array('jquery'), _S_VERSION, true);

		wp_localize_script('nextcore-custom-cart', 'nextcore_vars', array(
			'ajax_url' => admin_url('admin-ajax.php')
		));
	}

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'nextcore_scripts');

/**
 * Custom WooCommerce Form Fields to match HTML Design (Floating Labels)
 */
function nextcore_wc_form_field_args($args, $key, $value)
{
	// Add custom classes to the container
	$args['class'][] = 'form-group';

	// Add custom class to the input
	$args['input_class'][] = 'form-input w-full px-4 rounded-xl text-slate-900';

	// Ensure placeholder is a space to trigger the CSS :placeholder-shown selector
	if (empty($args['placeholder'])) {
		$args['placeholder'] = ' ';
	}

	// Custom label class
	$args['label_class'][] = 'form-label';

	return $args;
}
add_filter('woocommerce_form_field_args', 'nextcore_wc_form_field_args', 10, 3);

/**
 * Filter the actual field HTML output to match: 
 * <div class="form-group">
 *   <input ... placeholder=" " >
 *   <label ...>Text</label>
 * </div>
 */
function nextcore_wc_form_field_html($field, $key, $args, $value)
{
	// Only apply to text, password, email, tel, number inputs for the floating label effect
	if (in_array($args['type'], ['text', 'password', 'email', 'tel', 'number'])) {

		$required = $args['required'] ? ' <abbr class="required" title="' . esc_attr__('required', 'woocommerce') . '">*</abbr>' : '';

		// Render Input
		$input = sprintf(
			'<input type="%s" class="%s" name="%s" id="%s" placeholder="%s" value="%s" %s />',
			esc_attr($args['type']),
			esc_attr(implode(' ', $args['input_class'])),
			esc_attr($key),
			esc_attr($args['id']),
			' ', // Force empty space for placeholder to support CSS floating label
			esc_attr($value),
			implode(' ', $args['custom_attributes'])
		);

		// Render Label (AFTER input for CSS adjacency selector)
		$label = sprintf(
			'<label for="%s" class="%s">%s%s</label>',
			esc_attr($args['id']),
			esc_attr(implode(' ', $args['label_class'])),
			wp_kses_post($args['label']),
			$required
		);

		return '<div class="form-group mb-4 relative">' . $input . $label . '</div>';
	}

	return $field;
}
// Note: This filter is powerful but risky if it breaks other plugins. Applying cautiously.
// Ideally usage: add_filter('woocommerce_form_field_text', 'nextcore_wc_form_field_html', 10, 4);
// Standard WC hooks for specific types:
foreach (['text', 'password', 'email', 'tel', 'number'] as $type) {
	add_filter("woocommerce_form_field_{$type}", 'nextcore_wc_form_field_html', 10, 4);
}

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/setup-academy.php';
require get_template_directory() . '/inc/setup-help-center.php';
require get_template_directory() . '/inc/setup-faq.php';
require get_template_directory() . '/inc/setup-menu.php';

/**
 * Force Classic Cart Layout
 * 
 * The new WooCommerce default uses Gutenberg Blocks for the Cart page, which ignores
 * our custom PHP templates (cart.php). This filter forces the page to render
 * the classic shortcode instead, ensuring our custom design is applied.
 */
function nextcore_force_classic_cart($content)
{
	if (is_cart() && !is_wc_endpoint_url()) {
		// return do_shortcode('[woocommerce_cart]'); // Check if loop prevents infinite
		// Better: check if block comments exist. For now, simple strict return.
		if (has_block('woocommerce/cart')) {
			return do_shortcode('[woocommerce_cart]');
		}
	}
	return $content;
}
add_filter('the_content', 'nextcore_force_classic_cart', 99);
/**
 * Custom AJAX Cart Update Handler
 * Bypasses standard WooCommerce page reload behavior.
 */
function nextcore_update_cart_ajax()
{
	// Basic check
	if (!isset($_POST['cart'])) {
		wp_send_json_error('No cart data');
	}

	$cart_totals = $_POST['cart']; // Array of cart_item_key => qty

	foreach ($cart_totals as $cart_item_key => $values) {
		if (isset($values['qty'])) {
			$quantity = (int) $values['qty'];
			WC()->cart->set_quantity($cart_item_key, $quantity, false); // False = don't refresh totals yet
		}
	}

	// Recalculate everything once
	WC()->cart->calculate_totals();
	WC()->cart->calculate_shipping();

	// Render Totals
	ob_start();
	woocommerce_cart_totals();
	$totals_html = ob_get_clean();

	// Render Cart Loop (Left Column)
	ob_start();
	?>
	<div class="lg:col-span-7 xl:col-span-8 space-y-6">
		<?php
		foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
			$_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
			$product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

			if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
				$product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
				$price_float = $_product->get_price();
				// Avoid division by zero if price is 0
				$gnc_value = ($price_float > 0) ? number_format($price_float / 3500, 1) : 0;
				?>
				<div class="product-card rounded-3xl p-6 lg:p-8 fade-up delay-100">
					<div class="flex flex-col sm:flex-row gap-6">
						<!-- Image -->
						<div class="flex-shrink-0">
							<div class="w-full sm:w-36 h-36 bg-slate-50 rounded-2xl overflow-hidden">
								<?php
								$thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image('woocommerce_thumbnail', array('class' => 'w-full h-full object-cover')), $cart_item, $cart_item_key);
								if (!$product_permalink)
									echo $thumbnail;
								else
									printf('<a href="%s">%s</a>', esc_url($product_permalink), $thumbnail);
								?>
							</div>
						</div>
						<!-- Details -->
						<div class="flex-1 min-w-0">
							<div class="flex items-start justify-between gap-4 mb-3">
								<div>
									<p class="text-xs text-gw-slate-light uppercase tracking-wider mb-1">
										<?php echo wc_get_product_category_list($product_id, ', '); ?>
									</p>
									<h3 class="font-display text-lg font-semibold text-slate-900">
										<?php
										if (!$product_permalink)
											echo wp_kses_post($_product->get_name());
										else
											echo wp_kses_post(sprintf('<a href="%s" class="text-slate-900 hover:text-gw-sky transition-colors">%s</a>', esc_url($product_permalink), $_product->get_name()));
										?>
									</h3>
									<div class="text-sm text-gw-slate-light mt-1">
										<?php echo wc_get_formatted_cart_item_data($cart_item); ?>
									</div>
								</div>
								<!-- Remove -->
								<a href="<?php echo esc_url(wc_get_cart_remove_url($cart_item_key)); ?>"
									class="text-slate-300 hover:text-red-400 transition-colors p-1" aria-label="Remove">
									<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
											d="M6 18L18 6M6 6l12 12" />
									</svg>
								</a>
							</div>
							<!-- Impact Badge -->
							<div class="gnc-badge inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full mb-4">
								<svg class="w-4 h-4 text-gw-gold" viewBox="0 0 24 24" fill="currentColor">
									<path
										d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
								</svg>
								<span class="text-sm font-medium text-gw-gold-dark">Earns
									<?php echo $gnc_value * $cart_item['quantity']; ?> GNC</span>
							</div>
							<!-- Price & Qty -->
							<div class="flex items-center justify-between">
								<div class="font-display text-2xl font-bold text-slate-900 price">
									<?php echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key); ?>
								</div>
								<div class="quantity-wrapper flex items-center gap-3 bg-slate-50 rounded-xl p-1">
									<?php
									if ($_product->is_sold_individually()) {
										printf('1 <input type="hidden" name="cart[%s][qty]" value="1" />', $cart_item_key);
									} else {
										// Custom Quantity Input with Buttons
										$input_name = "cart[{$cart_item_key}][qty]";
										$input_value = $cart_item['quantity'];
										$max_value = $_product->get_max_purchase_quantity();
										$min_value = '0';
										?>
										<div
											class="custom-quantity-input flex items-center h-10 bg-slate-50 border border-slate-200 rounded-full p-1 transition-all hover:border-gw-sky/30 hover:shadow-sm">
											<button type="button"
												class="qty-btn minus w-8 h-8 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-white rounded-full transition-all shadow-sm shadow-transparent hover:shadow"
												aria-label="Decrease quantity">
												<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
														d="M20 12H4" />
												</svg>
											</button>
											<input type="number" name="<?php echo esc_attr($input_name); ?>"
												value="<?php echo esc_attr($input_value); ?>"
												max="<?php echo esc_attr(0 < $max_value ? $max_value : ''); ?>"
												min="<?php echo esc_attr($min_value); ?>" step="1"
												class="input-text qty text w-10 p-0 text-center border-0 bg-transparent text-base font-bold text-slate-900 focus:ring-0 appearance-none remove-arrow"
												size="4" placeholder="" inputmode="numeric" autocomplete="off" />
											<button type="button"
												class="qty-btn plus w-8 h-8 flex items-center justify-center text-slate-400 hover:text-gw-sky hover:bg-white rounded-full transition-all shadow-sm shadow-transparent hover:shadow"
												aria-label="Increase quantity">
												<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
														d="M12 4v16m8-8H4" />
												</svg>
											</button>
										</div>
										<style>
											/* Chrome, Safari, Edge, Opera */
											input.remove-arrow::-webkit-outer-spin-button,
											input.remove-arrow::-webkit-inner-spin-button {
												-webkit-appearance: none;
												margin: 0;
											}

											/* Firefox */
											input.remove-arrow {
												-moz-appearance: textfield;
											}
										</style>
										<?php
									}
									?>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php
			}
		}

		// Add the hidden update button back just in case (as type=button now)
		?>
		<!-- Hidden Update Button (Neutered) -->
		<button type="button" class="button w-full hidden" name="update_cart" value="Update cart"
			style="display: none !important;">Update cart</button>
	</div>

	<?php
	$cart_html = ob_get_clean();

	// Send JSON Response
	wp_send_json_success(array(
		'cart_html' => $cart_html,
		'totals_html' => $totals_html,
		'fragments' => apply_filters('woocommerce_add_to_cart_fragments', array())
	));
}
add_action('wp_ajax_nextcore_update_cart', 'nextcore_update_cart_ajax');
add_action('wp_ajax_nopriv_nextcore_update_cart', 'nextcore_update_cart_ajax');
/**
 * Force Classic Checkout Layout
 * Similar to cart, we ensure we are using the shortcode so our form-checkout.php template is used.
 */
function nextcore_force_classic_checkout($content)
{
	if (is_checkout() && !is_wc_endpoint_url()) {
		if (has_block('woocommerce/checkout')) {
			return do_shortcode('[woocommerce_checkout]');
		}
	}
	return $content;
}
add_filter('the_content', 'nextcore_force_classic_checkout', 99);

/**
 * STRICT Floating Label HTML for WooCommerce Inputs
 * This ensures the HTML structure <input><label> is always generated correctly.
 */
function nextcore_floating_label_field_html($field, $key, $args, $value)
{
	// Skip if it's hidden or checkbox (different structure)
	if (in_array($args['type'], ['checkbox', 'radio', 'hidden'])) {
		return $field;
	}

	$field_class = implode(' ', $args['class']);
	$required = $args['required'] ? ' <span class="text-red-500">*</span>' : '';
	$label_text = $args['label'];

	// Clean inputs
	$input_classes = implode(' ', isset($args['input_class']) ? $args['input_class'] : []);

	// Add our core styling classes
	$input_classes .= ' form-input w-full px-4 pt-5 pb-2 rounded-xl text-slate-900 border-2 border-slate-200 focus:border-sky-500 transition-colors bg-white appearance-none outline-none h-[56px]';

	// Generate Input HTML based on type
	if ($args['type'] === 'textarea') {
		$input_html = sprintf(
			'<textarea name="%1$s" class="%2$s" id="%3$s" placeholder=" " rows="%4$d"%5$s>%6$s</textarea>',
			esc_attr($key),
			esc_attr($input_classes),
			esc_attr($args['id']),
			absint($args['custom_attributes']['rows'] ?? 2),
			implode(' ', $args['custom_attributes']),
			esc_textarea($value)
		);
	} elseif ($args['type'] === 'select' || $args['type'] === 'country' || $args['type'] === 'state') {
		// Select logic is complex due to options, we often let WC handle it but wrap it.
		// However, for floating labels on Selects, we need a specific structure or just a good label position.
		// For now, let's keep selects standard but wrapped, or try to inject class.
		// Returning standard field for select/country to avoid breaking options logic, 
		// BUT we will inject the label class.
		return str_replace('class="form-row ', 'class="form-row relative mb-4 ', $field);
	} else {
		$input_html = sprintf(
			'<input type="%1$s" class="%2$s" name="%3$s" id="%4$s" placeholder=" " value="%5$s" %6$s />',
			esc_attr($args['type']),
			esc_attr($input_classes),
			esc_attr($key),
			esc_attr($args['id']),
			esc_attr($value),
			implode(' ', $args['custom_attributes'])
		);
	}

	// Custom Label (Sibling)
	$label_html = sprintf(
		'<label for="%s" class="gw-floating-label absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none transition-all duration-200 z-10 origin-left">%s%s</label>',
		esc_attr($args['id']),
		wp_kses_post($label_text),
		$required
	);

	/* 
	   CSS Trick for Floating Label:
	   input:focus + label, input:not(:placeholder-shown) + label {
		  transform: translateY(-8px) scale(0.75); top: 18px; color: sky-500;
	   }
	   Note: We add inline styles or rely on the CSS in checkout.php
	*/

	$container_start = '<p class="form-row relative mb-4 ' . esc_attr($field_class) . '" id="' . esc_attr($args['id']) . '_field" data-priority="' . esc_attr($args['priority']) . '">';
	$container_end = '</p>';

	return $container_start . $input_html . $label_html . $container_end;
}

// Apply to standard types
foreach (['text', 'password', 'email', 'tel', 'number'] as $type) {
	add_filter("woocommerce_form_field_{$type}", 'nextcore_floating_label_field_html', 20, 4);
}

/**
 * Prevent "Confirm Form Resubmission" on Cart Page
 * If we somehow got here via POST (and it's not AJAX), redirect to self (GET).
 */
add_action('template_redirect', 'nextcore_prevent_cart_resubmission');
function nextcore_prevent_cart_resubmission()
{
	if (function_exists('is_cart') && is_cart() && !empty($_POST) && !wp_doing_ajax()) {
		wp_safe_redirect(wc_get_cart_url());
		exit;
	}
}



