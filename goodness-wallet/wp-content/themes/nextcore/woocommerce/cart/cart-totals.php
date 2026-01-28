<?php
/**
 * Cart totals
 *
 * This template overrides the default WooCommerce cart-totals.php.
 * It is used to render the "Glassmorphism Summary" card on the right side of the cart.
 * Moving it here enables standard WooCommerce AJAX updates to refresh the totals automatically.
 *
 * @package nextcore
 */

defined('ABSPATH') || exit;

// Calc total impact dynamically
// Use 'edit' context to get the raw float value (unformatted)
// This fixes the issue where calculations failed because WC()->cart->total returned a string with currency symbols
$cart_total_float = (float) WC()->cart->get_total('edit');

if ($cart_total_float > 0) {
    $total_gnc = number_format($cart_total_float / 3500, 1);
    $science_kits = number_format($cart_total_float / 50000, 1);
} else {
    $total_gnc = '0.0';
    $science_kits = '0.0';
}
?>

<div class="cart_totals <?php echo (WC()->customer->has_calculated_shipping()) ? 'calculated_shipping' : ''; ?>">

    <?php do_action('woocommerce_before_cart_totals'); ?>

    <div class="glass-summary rounded-3xl p-8 sticky top-24 fade-up delay-200">

        <!-- Top Impact Section -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-medium text-slate-700">Your Impact Progress</span>
                <span class="text-sm text-gw-teal font-semibold">
                    <?php echo $total_gnc; ?> GNC
                </span>
            </div>

            <!-- Progress Bar -->
            <div class="relative h-3 bg-slate-100 rounded-full overflow-hidden mb-3">
                <div class="progress-bar progress-glow h-full rounded-full" style="width: 75%;">
                </div>
            </div>

            <!-- Badge Progress -->
            <div class="bg-gw-gold/10 border border-gw-gold/20 rounded-2xl p-4">
                <div class="flex items-center gap-3">
                    <div
                        class="w-12 h-12 bg-gradient-to-br from-gw-gold-light to-gw-gold rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-900">73 GNC away from</p>
                        <p class="text-sm font-bold text-gw-gold-dark">"Scholarship Savior" Badge!</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="h-px bg-slate-100 mb-6"></div>

        <!-- Cost Breakdown -->
        <div class="space-y-4 mb-8">
            <div class="flex items-center justify-between">
                <span class="text-gw-slate-light">Subtotal</span>
                <span class="font-display font-semibold text-slate-900 price">
                    <?php wc_cart_totals_subtotal_html(); ?>
                </span>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-gw-slate-light">Shipping</span>
                <span class="text-gw-teal font-medium">Calculated at checkout</span>
            </div>

            <?php foreach (WC()->cart->get_coupons() as $code => $coupon): ?>
                <div
                    class="flex items-center justify-between cart-discount coupon-<?php echo esc_attr(sanitize_title($code)); ?>">
                    <span class="text-gw-slate-light">
                        <?php wc_cart_totals_coupon_label($coupon); ?>
                    </span>
                    <span class="font-display font-semibold text-gw-teal price"
                        data-title="<?php echo esc_attr(wc_cart_totals_coupon_label($coupon, false)); ?>">
                        <?php wc_cart_totals_coupon_html($coupon); ?>
                    </span>
                </div>
            <?php endforeach; ?>

            <div class="flex items-center justify-between">
                <span class="text-gw-slate-light">Impact Generated</span>
                <span class="font-display font-semibold text-gw-gold-dark price">+
                    <?php echo $total_gnc; ?> GNC
                </span>
            </div>

            <!-- Divider -->
            <div class="h-px bg-slate-100"></div>

            <div class="flex items-center justify-between">
                <span class="font-display font-semibold text-slate-900">Total</span>
                <span class="font-display text-2xl font-bold text-slate-900 price">
                    <?php wc_cart_totals_order_total_html(); ?>
                </span>
            </div>
        </div>

        <!-- Primary Action -->
        <!-- Use the proceeding hook but hide its button with CSS below -->
        <div class="wc-proceed-to-checkout">
            <?php do_action('woocommerce_proceed_to_checkout'); ?>
        </div>

        <!-- Custom Checkout Button visual override -->
        <style>
            /* Ensure this is scoped properly */
            .cart_totals .wc-proceed-to-checkout .checkout-button,
            .cart_totals .wc-proceed-to-checkout .button {
                display: none !important;
            }
        </style>

        <a href="<?php echo esc_url(wc_get_checkout_url()); ?>"
            class="btn-checkout block w-full py-5 rounded-2xl text-white text-center font-display font-semibold text-lg mb-6 hover:text-white visited:text-white">
            <span class="flex items-center justify-center gap-2">
                <span class="text-white">Proceed to Checkout</span>
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </span>
        </a>

        <!-- Impact message -->
        <p class="text-center text-sm text-gw-slate-light mb-6">
            This purchase funds <span class="font-semibold text-gw-teal">
                <?php echo $science_kits; ?> Science Kits
            </span> for students
        </p>

        <!-- Trust Indicators -->
        <div class="flex items-center justify-center gap-6 pt-6 border-t border-slate-100">
            <div class="flex items-center gap-2 text-gw-slate-light">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <span class="text-xs">SSL Secure</span>
            </div>
            <div class="flex items-center gap-2 text-gw-slate-light">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span class="text-xs">Verified NGO</span>
            </div>
        </div>

    </div>

    <?php do_action('woocommerce_after_cart_totals'); ?>

</div>