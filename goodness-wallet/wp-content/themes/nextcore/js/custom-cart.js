jQuery(function ($) {
    /**
     * NextCore Custom Cart Manager
     * Replaces standard wc-cart functionality to prevent page reloads.
     */

    // 1. AJAX Update Function
    function nextcore_trigger_cart_update() {
        var $form = $('.woocommerce-cart-form');

        // Prevent stacking requests
        if ($form.hasClass('processing')) return;

        $form.addClass('processing');
        $('.woocommerce-cart-form, .cart-collaterals').addClass('opacity-50 pointer-events-none');

        // Prepare Data
        var formData = $form.serializeArray();
        formData.push({ name: 'action', value: 'nextcore_update_cart' });

        $.ajax({
            type: 'POST',
            url: nextcore_vars.ajax_url,
            data: formData,
            success: function (response) {
                if (response.success) {
                    var data = response.data;

                    // Update Cart Table
                    var $newTable = $(data.cart_html).find('.lg\\:col-span-7');
                    if ($newTable.length) {
                        $('.woocommerce-cart-form .lg\\:col-span-7').replaceWith($newTable);
                    } else {
                        // Fallback in case wrapper structure differs in response vs DOM
                        $('.woocommerce-cart-form .lg\\:col-span-7').html($(data.cart_html).html());
                    }

                    // Update Totals
                    if (data.totals_html) {
                        $('.cart-collaterals').html(data.totals_html);
                    }

                    // Trigger Fragments (Mini-cart etc)
                    if (data.fragments) {
                        $.each(data.fragments, function (key, value) {
                            $(key).replaceWith(value);
                        });
                    }

                    $(document.body).trigger('updated_cart_totals');

                } else {
                    console.error('Cart update failed:', response);
                    // Optional: Show error
                }
            },
            error: function (e) {
                console.error('AJAX Error:', e);
            },
            complete: function () {
                $form.removeClass('processing');
                $('.woocommerce-cart-form, .cart-collaterals').removeClass('opacity-50 pointer-events-none');
            }
        });
    }

    // 2. Event Listeners

    // Custom Quantity Buttons (+/-)
    $(document.body).on('click', '.qty-btn.plus', function () {
        var $input = $(this).siblings('input.qty');
        var val = parseInt($input.val() || 0);
        var max = parseInt($input.attr('max'));

        if (isNaN(max) || val < max) {
            $input.val(val + 1).trigger('change');
        }
    });

    $(document.body).on('click', '.qty-btn.minus', function () {
        var $input = $(this).siblings('input.qty');
        var val = parseInt($input.val() || 0);
        var min = parseInt($input.attr('min') || 0);

        if (val > min) {
            $input.val(val - 1).trigger('change');
        }
    });

    // Quantity Change (Debounced)
    var timeout;
    $(document.body).on('change input', 'input.qty', function () {
        if (timeout !== undefined) clearTimeout(timeout);
        timeout = setTimeout(nextcore_trigger_cart_update, 600);
    });

    // Remove Item (Intercept standard remove links to do it via AJAX? 
    // Standard remove links usually use GET params and reload. 
    // Let's enhance them to use AJAX for a smooth experience if possible, 
    // OR just let them reload for now as user only complained about update. 
    // But for a "Perfect" app, let's keep it simple for now and focus on the Update issue.)

    // Update Button (Prevent default submit)
    $(document.body).on('click', "button[name='update_cart']", function (e) {
        e.preventDefault();
        nextcore_trigger_cart_update();
        return false;
    });

    // Prevent Form Submit on Enter
    $(document.body).on('submit', '.woocommerce-cart-form', function (e) {
        e.preventDefault();
        nextcore_trigger_cart_update();
        return false;
    });

    // 3. Carousel Navigation (Preserving existing functionality)
    $(document.body).on('click', '#scroll-left', function (e) {
        e.preventDefault();
        var container = document.getElementById('addon-carousel');
        if (container) container.scrollBy({ left: -220, behavior: 'smooth' });
    });

    $(document.body).on('click', '#scroll-right', function (e) {
        e.preventDefault();
        var container = document.getElementById('addon-carousel');
        if (container) container.scrollBy({ left: 220, behavior: 'smooth' });
    });

});
