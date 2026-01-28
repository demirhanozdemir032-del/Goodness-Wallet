jQuery(document).ready(function ($) {
    $('.gw-upload-btn').click(function (e) {
        e.preventDefault();
        var button = $(this);
        var targetId = button.data('target');
        var custom_uploader = wp.media({
            title: 'Select Image',
            button: {
                text: 'Use this image'
            },
            multiple: false
        })
            .on('select', function () {
                var attachment = custom_uploader.state().get('selection').first().toJSON();
                $('#' + targetId).val(attachment.url);
                $('#preview_' + targetId).attr('src', attachment.url).show();
            })
            .open();
    });
});
