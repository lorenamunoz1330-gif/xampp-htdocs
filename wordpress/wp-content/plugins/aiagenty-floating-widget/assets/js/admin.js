jQuery(document).ready(function ($) {

    let mediaUploader;

    $('#aiagenty_upload_icon').on('click', function (e) {
        e.preventDefault();

        if (mediaUploader) {
            mediaUploader.open();
            return;
        }

        mediaUploader = wp.media({
            title: 'Seleccionar icono',
            button: {
                text: 'Usar este icono'
            },
            multiple: false
        });

        mediaUploader.on('select', function () {
            const attachment = mediaUploader.state().get('selection').first().toJSON();

            $('#aiagenty_icon_image').val(attachment.url);
            $('#aiagenty_icon_preview').attr('src', attachment.url);
        });

        mediaUploader.open();
    });

    $('#aiagenty_remove_icon').on('click', function () {
        $('#aiagenty_icon_image').val('');
        $('#aiagenty_icon_preview').attr('src', '');
    });

});
