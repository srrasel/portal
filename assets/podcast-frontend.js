jQuery(document).ready(function($) {
    window.toggleAudio = function(playerId) {
        const player = $(`#${playerId}`);
        const audio = player.find('.audio-element')[0];
        const playButton = player.prev('.podcast-actions').find('.btn-play i');
        const controlButton = player.find('.btn-secondary i');

        if (!audio || !audio.src) {
            console.error('Audio element or source not found for:', playerId);
            return;
        }

        // Toggle player visibility and play/pause
        if (player.hasClass('active')) {
            audio.pause();
            player.removeClass('active');
            playButton.removeClass('fa-pause').addClass('fa-play');
            controlButton.removeClass('fa-pause').addClass('fa-play');
        } else {
            // Pause other players
            $('.audio-player.active').each(function() {
                const otherPlayer = $(this);
                const otherAudio = otherPlayer.find('.audio-element')[0];
                otherAudio.pause();
                otherPlayer.removeClass('active');
                otherPlayer.prev('.podcast-actions').find('.btn-play i').removeClass('fa-pause').addClass('fa-play');
                otherPlayer.find('.btn-secondary i').removeClass('fa-pause').addClass('fa-play');
            });

            player.addClass('active');
            audio.play().catch(error => {
                console.error('Audio play failed:', error);
            });
            playButton.removeClass('fa-play').addClass('fa-pause');
            controlButton.removeClass('fa-play').addClass('fa-pause');
        }

        // Update progress bar and time
        audio.addEventListener('timeupdate', function() {
            const currentTime = audio.currentTime;
            const duration = audio.duration || 0;
            const progressPercent = (currentTime / duration) * 100 || 0;
            player.find('.audio-progress-fill').css('width', `${progressPercent}%`);
            player.find('.audio-time').first().text(formatTime(currentTime));
        });

        // Toggle play/pause on control button click
        player.find('.btn-secondary').off('click').on('click', function() {
            if (audio.paused) {
                audio.play().catch(error => {
                    console.error('Audio play failed:', error);
                });
                controlButton.removeClass('fa-play').addClass('fa-pause');
                playButton.removeClass('fa-play').addClass('fa-pause');
            } else {
                audio.pause();
                controlButton.removeClass('fa-pause').addClass('fa-play');
                playButton.removeClass('fa-pause').addClass('fa-play');
            }
        });

        // Reset on audio end
        audio.addEventListener('ended', function() {
            player.removeClass('active');
            playButton.removeClass('fa-pause').addClass('fa-play');
            controlButton.removeClass('fa-pause').addClass('fa-play');
            player.find('.audio-progress-fill').css('width', '0');
            player.find('.audio-time').first().text('0:00');
        });
    };

    // Format time in MM:SS
    function formatTime(seconds) {
        const minutes = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${minutes}:${secs < 10 ? '0' : ''}${secs}`;
    }

    // Debugging
    console.log('Podcast frontend script loaded');
});