jQuery(document).ready(function($) {
    let mediaUploader;

    $('#upload-image-btn').click(function(e) {
        e.preventDefault();

        if (mediaUploader) {
            mediaUploader.open();
            return;
        }

        mediaUploader = wp.media.frames.file_frame = wp.media({
            title: 'Select Image',
            button: {
                text: 'Use this image'
            },
            multiple: false
        });

        mediaUploader.on('select', function() {
            const attachment = mediaUploader.state().get('selection').first().toJSON();
            $('#seasonal_popup_image_url').val(attachment.url);
            
            // Display preview
            if (attachment.type === 'image') {
                // Remove old preview if exists
                $('#seasonal_popup_image_url').next('div').remove();
                
                const preview = '<div style="margin-top: 10px;"><img src="' + attachment.url + '" style="max-width: 200px; height: auto;" /></div>';
                $('#seasonal_popup_image_url').after(preview);
            }
        });

        mediaUploader.open();
    });
});
