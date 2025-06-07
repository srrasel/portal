jQuery(document).ready(function($) {
    // Ensure media uploader is available
    if (typeof wp === 'undefined' || typeof wp.media === 'undefined') {
        console.error('WordPress media uploader is not available');
        return;
    }

    // Initialize media uploader
    let mediaUploader;

    $('#gmct_upload_audio_button').on('click', function(e) {
        e.preventDefault();
        console.log('Upload audio button clicked'); // Debugging

        // If uploader exists, reopen it
        if (mediaUploader) {
            mediaUploader.open();
            return;
        }

        // Create new media uploader
        mediaUploader = wp.media({
            title: 'Select Podcast Audio',
            button: {
                text: 'Use this audio'
            },
            multiple: false,
            library: {
                type: ['audio/mpeg', 'audio/mp3', 'audio/wav']
            }
        });

        // Handle selection
        mediaUploader.on('select', function() {
            const attachment = mediaUploader.state().get('selection').first().toJSON();
            console.log('Selected audio:', attachment); // Debugging
            $('#gmct_podcast_audio_url').val(attachment.url);

            // Set file size if available
            if (attachment.filesizeInBytes) {
                const fileSizeMB = (attachment.filesizeInBytes / (1024 * 1024)).toFixed(1);
                $('#gmct_podcast_file_size').val(fileSizeMB + ' MB');
            }

            // Load audio to get duration
            const audio = new Audio(attachment.url);
            audio.addEventListener('loadedmetadata', function() {
                const duration = audio.duration;
                if (duration) {
                    const hours = Math.floor(duration / 3600);
                    const minutes = Math.floor((duration % 3600) / 60);
                    const seconds = Math.floor(duration % 60);
                    const formattedDuration = 
                        (hours < 10 ? '0' + hours : hours) + ':' +
                        (minutes < 10 ? '0' + minutes : minutes) + ':' +
                        (seconds < 10 ? '0' + seconds : seconds);
                    $('#gmct_podcast_duration').val(formattedDuration);
                    console.log('Audio duration:', formattedDuration); // Debugging
                } else {
                    console.warn('Could not retrieve audio duration');
                    $('#gmct_podcast_duration').val('');
                }
            });
            audio.addEventListener('error', function(e) {
                console.error('Error loading audio metadata:', e);
                $('#gmct_podcast_duration').val('');
            });
        });

        // Handle errors
        mediaUploader.on('error', function(error) {
            console.error('Media uploader error:', error);
        });

        // Open uploader
        mediaUploader.open();
    });

    // Validate file size format
    $('#gmct_podcast_file_size').on('input', function() {
        const fileSize = $(this).val();
        const fileSizeRegex = /^[0-9]+(\.[0-9])?\s*MB$/i;
        if (fileSize && !fileSizeRegex.test(fileSize)) {
            $(this).css('border-color', 'red');
            $(this).next('.error').remove();
            $(this).after('<p class="error" style="color: red;">Use format like "25.5 MB"</p>');
        } else {
            $(this).css('border-color', '');
            $(this).next('.error').remove();
        }
    });

    // Debugging to confirm script loaded
    console.log('Podcast admin script loaded');
});