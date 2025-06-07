jQuery(document).ready(function($) {
    // Handle Daily Check-In
    $('#checkinBtn').on('click', function() {
        var $btn = $(this);
        var currentPoints = parseInt($('.stat-value').eq(0).text()) || 0;
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin" style="margin-right: 0.5rem;"></i>Checking In...');

        $.ajax({
            url: gmctAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'gmct_checkin',
                nonce: gmctAjax.nonce
            },
            success: function(response) {
                $btn.prop('disabled', false).html('<i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>Daily Check-In');

                console.log('Check-In Response:', response);

                if (response.success) {
                    // Update points, streak, and multiplier in the UI
                    $('.stat-value').eq(0).text(response.data.points);
                    $('.stat-value').eq(1).text(response.data.points);
                    $('.stat-value').eq(2).text(response.data.streak + ' Days');
                    $('.stat-value').eq(3).text(response.data.multiplier + 'x');

                    // Update streak progress bar
                    var streakProgress = Math.min((response.data.streak / 30) * 100, 100);
                    $('.progress-fill').css('width', streakProgress + '%');

                    // Add new activity to recent activity section
                    var earnedPoints = response.data.earned_points || (response.data.points - currentPoints);
                    var newActivity = `
                        <div class="activity-item">
                            <div class="activity-icon"><i class="fas fa-check"></i></div>
                            <div class="activity-content">
                                <div class="activity-text">${response.data.message}</div>
                                <div class="activity-time">Just now</div>
                            </div>
                            <div class="activity-points">+${earnedPoints} points</div>
                        </div>`;
                    $('.activity-section').prepend(newActivity);

                    alert(response.data.message);
                } else {
                    alert(response.data.message);
                }
            },
            error: function(xhr, status, error) {
                $btn.prop('disabled', false).html('<i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>Daily Check-In');
                console.error('Check-In Error:', xhr, status, error);
                alert('An error occurred during check-in. Please try again.');
            }
        });
    });

    // Handle Section Navigation
    $('.nav-link').on('click', function(e) {
        e.preventDefault();
        var section = $(this).data('section');

        $('.nav-link').removeClass('active');
        $(this).addClass('active');

        $('.section').hide();
        var $sectionDiv = $('#' + section + '-section');
        $sectionDiv.show();

        // Update section title
        var sectionTitles = {
            'dashboard': 'Dashboard',
            'blog': 'Blog',
            'podcast': 'Podcasts',
            'highlight': 'Highlights',
            'discover': 'Discover',
            'tool': 'Tools'
        };
        $('#section-title').text(sectionTitles[section] || 'Dashboard');

        // Load content via AJAX if not already loaded
        if (section !== 'dashboard' && !$sectionDiv.hasClass('loaded')) {
            loadSection(section, 1, '');
        }

        // Close sidebar on mobile after clicking a nav link
        if ($(window).width() <= 768) {
            $('#sidebar').addClass('collapsed');
        }
    });

    // Toggle Sidebar on Mobile
    $('#sidebarToggle').on('click', function() {
        $('#sidebar').toggleClass('collapsed');
    });

    // Profile Modal
    $('#profileBtn').on('click', function() {
        $('#profile-modal').css('display', 'flex');
    });

    $('#modalClose').on('click', function() {
        $('#profile-modal').css('display', 'none');
    });

    $('#profile-modal').on('click', function(e) {
        if (e.target === this) {
            $(this).css('display', 'none');
        }
    });

    // Handle Pagination
    $(document).on('click', '.gmct-page-link', function(e) {
        e.preventDefault();
        var page = $(this).data('page');
        var section = $('.nav-link.active').data('section');
        var search = $('#' + section + '-section input[name="search"]').val() || '';
        loadSection(section, page, search);
    });

    // Handle Discover Search
    $(document).on('submit', '#gmct-discover-search', function(e) {
        e.preventDefault();
        var search = $(this).find('input[name="search"]').val();
        loadSection('discover', 1, search);
    });

    function loadSection(section, page, search) {
        $.ajax({
            url: gmctAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'gmct_load_section',
                section: section,
                page: page,
                search: search,
                nonce: gmctAjax.load_nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#' + section + '-section').html(response.data.content).addClass('loaded');
                } else {
                    $('#' + section + '-section').html('<p>No content found.</p>');
                }
            },
            error: function() {
                $('#' + section + '-section').html('<p>Error loading content. Please try again.</p>');
            }
        });
    }

    // Adjust layout on window resize
    $(window).resize(function() {
        if ($(window).width() > 768) {
            $('#sidebar').removeClass('collapsed');
        }
    });
});