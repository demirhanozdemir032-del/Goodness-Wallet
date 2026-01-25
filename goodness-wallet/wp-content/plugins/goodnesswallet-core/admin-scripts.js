/**
 * GoodnessWallet Admin Scripts
 * Handles media uploader for logo fields
 */
jQuery(document).ready(function ($) {

    // Media Uploader for Logo Fields
    $('.gw-upload-btn').on('click', function (e) {
        e.preventDefault();

        var targetInput = $(this).data('target');
        var $input = $('#' + targetInput);
        var $preview = $('#' + targetInput + '_preview');

        var mediaUploader = wp.media({
            title: 'Select Logo',
            button: {
                text: 'Use This Image'
            },
            multiple: false
        });

        mediaUploader.on('select', function () {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $input.val(attachment.url);
            $preview.html('<img src="' + attachment.url + '" style="max-width: 200px; height: auto;">');
        });

        mediaUploader.open();
    });

    // Remove Logo
    $('.gw-remove-btn').on('click', function (e) {
        e.preventDefault();

        var targetInput = $(this).data('target');
        var $input = $('#' + targetInput);
        var $preview = $('#' + targetInput + '_preview');

        $input.val('');
        $preview.html('<span class="placeholder">No logo selected</span>');
    });

});
