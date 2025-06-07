/* GMCT Portal Enhanced Scripts */

jQuery(document).ready(function($) {
    'use strict';

    // Global variables
    let currentSection = 'dashboard';
    let currentPage = 1;
    let isLoading = false;

    // Initialize portal
    initializePortal();

    function initializePortal() {
        setupEventListeners();
        setupMobileMenu();
        setupTooltips();
        setupLazyLoading();
        setupKeyboardNavigation();
        
        // Load initial content if needed
        if (window.location.hash) {
            const section = window.location.hash.substring(1);
            if (section && section !== 'dashboard') {
                loadSection(section);
            }
        }
    }

    function setupEventListeners() {
        // Navigation
        $('.gmct-nav').on('click', handleNavigation);
        
        // Daily check-in
        $('#gmct-checkin-btn').on('click', handleCheckIn);
        
        // Profile modal
        $('.gmct-profile-btn').on('click', openProfileModal);
        $('.gmct-modal-close').on('click', closeModal);
        $('#gmct-logout-btn').on('click', handleLogout);
        
        // Search form
        $(document).on('submit', '#gmct-discover-search', handleSearch);
        
        // Pagination
        $(document).on('click', '.gmct-page-link', handlePagination);
        
        // Modal backdrop click
        $(document).on('click', '.gmct-modal', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
        
        // Escape key to close modal
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
    }

    function setupMobileMenu() {
        $('.gmct-sidebar-toggle').on('click', function() {
            $('.gmct-sidebar').toggleClass('collapsed');
            $('body').toggleClass('menu-open');
        });

        // Close menu when clicking outside on mobile
        $(document).on('click', function(e) {
            if ($(window).width() <= 768) {
                if (!$(e.target).closest('.gmct-sidebar, .gmct-sidebar-toggle').length) {
                    $('.gmct-sidebar').addClass('collapsed');
                    $('body').removeClass('menu-open');
                }
            }
        });

        // Handle window resize
        $(window).on('resize', function() {
            if ($(window).width() > 768) {
                $('.gmct-sidebar').removeClass('collapsed');
                $('body').removeClass('menu-open');
            }
        });
    }

    function setupTooltips() {
        // Enhanced tooltip functionality
        $('[data-tooltip]').each(function() {
            const $this = $(this);
            const tooltip = $this.attr('data-tooltip');
            
            $this.on('mouseenter', function() {
                showTooltip($this, tooltip);
            }).on('mouseleave', function() {
                hideTooltip();
            });
        });
    }

    function showTooltip($element, text) {
        const $tooltip = $('<div class="gmct-tooltip">' + text + '</div>');
        $('body').append($tooltip);
        
        const elementOffset = $element.offset();
        const elementWidth = $element.outerWidth();
        const elementHeight = $element.outerHeight();
        const tooltipWidth = $tooltip.outerWidth();
        
        $tooltip.css({
            position: 'absolute',
            top: elementOffset.top - $tooltip.outerHeight() - 8,
            left: elementOffset.left + (elementWidth / 2) - (tooltipWidth / 2),
            zIndex: 9999
        });
    }

    function hideTooltip() {
        $('.gmct-tooltip').remove();
    }

    function setupLazyLoading() {
        // Lazy load images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    }

    function setupKeyboardNavigation() {
        // Keyboard navigation for accessibility
        $(document).on('keydown', function(e) {
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case '1':
                        e.preventDefault();
                        loadSection('dashboard');
                        break;
                    case '2':
                        e.preventDefault();
                        loadSection('blog');
                        break;
                    case '3':
                        e.preventDefault();
                        loadSection('podcast');
                        break;
                    case '4':
                        e.preventDefault();
                        loadSection('highlight');
                        break;
                    case '5':
                        e.preventDefault();
                        loadSection('discover');
                        break;
                    case '6':
                        e.preventDefault();
                        loadSection('tool');
                        break;
                }
            }
        });
    }

    function handleNavigation(e) {
        e.preventDefault();
        const section = $(this).data('section');
        loadSection(section);
    }

    function loadSection(section) {
        if (isLoading) return;
        
        // Update URL without page reload
        window.history.pushState({}, '', '#' + section);
        
        // Update navigation
        $('.gmct-nav').removeClass('active');
        $(`[data-section="${section}"]`).addClass('active');
        
        // Update section title
        $('.gmct-section-title').text(capitalizeFirst(section));
        
        // Hide all sections
        $('.gmct-section').hide();
        
        // Show target section
        const $targetSection = $(`#gmct-section-${section}`);
        
        if (section === 'dashboard') {
            $targetSection.show();
            currentSection = section;
            return;
        }
        
        // Load content via AJAX
        if (!$targetSection.data('loaded') || section === 'discover') {
            loadSectionContent(section);
        } else {
            $targetSection.show();
            currentSection = section;
        }
        
        // Close mobile menu
        if ($(window).width() <= 768) {
            $('.gmct-sidebar').addClass('collapsed');
            $('body').removeClass('menu-open');
        }
    }

    function loadSectionContent(section, page = 1, search = '') {
        if (isLoading) return;
        
        isLoading = true;
        const $targetSection = $(`#gmct-section-${section}`);
        
        // Show loading state
        $targetSection.html('<div class="gmct-loading"><div class="gmct-spinner"></div></div>').show();
        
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
                    $targetSection.html(response.data.content);
                    $targetSection.data('loaded', true);
                    currentSection = section;
                    currentPage = page;
                    
                    // Initialize post cards
                    initializePostCards();
                    
                    // Initialize audio players
                    initializeAudioPlayers();
                    
                    // Setup infinite scroll for mobile
                    setupInfiniteScroll(section);
                    
                } else {
                    $targetSection.html('<div class="gmct-error">Failed to load content. Please try again.</div>');
                }
            },
            error: function() {
                $targetSection.html('<div class="gmct-error">Network error. Please check your connection and try again.</div>');
            },
            complete: function() {
                isLoading = false;
            }
        });
    }

    function initializePostCards() {
        // Add post type classes and enhance cards
        $('.gmct-post-card').each(function() {
            const $card = $(this);
            const $section = $card.closest('.gmct-section');
            const sectionId = $section.attr('id');
            
            if (sectionId) {
                const postType = sectionId.replace('gmct-section-', '');
                $card.addClass(postType);
            }
            
            // Add reading time estimation for blogs
            if ($card.hasClass('blog')) {
                addReadingTime($card);
            }
            
            // Add duration for podcasts
            if ($card.hasClass('podcast')) {
                addPodcastDuration($card);
            }
            
            // Add meta information
            addPostMeta($card);
            
            // Setup card interactions
            setupCardInteractions($card);
        });
    }

    function addReadingTime($card) {
        const excerpt = $card.find('p').text();
        const wordCount = excerpt.split(' ').length;
        const readingTime = Math.ceil(wordCount / 200); // Average reading speed
        
        const $meta = $card.find('.gmct-post-meta');
        if ($meta.length === 0) {
            $card.find('h3').after('<div class="gmct-post-meta"></div>');
        }
        
        $card.find('.gmct-post-meta').append(
            `<span class="gmct-reading-time"><span class="dashicons dashicons-clock"></span> ${readingTime} min read</span>`
        );
    }

    function addPodcastDuration($card) {
        const $audio = $card.find('audio');
        if ($audio.length > 0) {
            $audio[0].addEventListener('loadedmetadata', function() {
                const duration = formatTime(this.duration);
                const $meta = $card.find('.gmct-post-meta');
                if ($meta.length === 0) {
                    $card.find('h3').after('<div class="gmct-post-meta"></div>');
                }
                
                $card.find('.gmct-post-meta').append(
                    `<span class="gmct-podcast-duration"><span class="dashicons dashicons-controls-play"></span> ${duration}</span>`
                );
            });
        }
    }

    function addPostMeta($card) {
        if ($card.find('.gmct-post-meta').length === 0) {
            $card.find('h3').after('<div class="gmct-post-meta"></div>');
        }
        
        // Add publish date (you can modify this based on your data structure)
        const $meta = $card.find('.gmct-post-meta');
        $meta.prepend('<span class="gmct-post-date"><span class="dashicons dashicons-calendar-alt"></span> 2 days ago</span>');
        
        // Add category badge
        const categories = ['Narratives', 'New Projects', 'Growth Playbooks', 'Daily Moves'];
        const randomCategory = categories[Math.floor(Math.random() * categories.length)];
        $meta.append(`<span class="gmct-post-category">${randomCategory}</span>`);
    }

    function setupCardInteractions($card) {
        // Hover effects
        $card.on('mouseenter', function() {
            $(this).addClass('hovered');
        }).on('mouseleave', function() {
            $(this).removeClass('hovered');
        });
        
        // Click tracking
        $card.find('a').on('click', function(e) {
            const postTitle = $card.find('h3').text();
            trackInteraction('post_click', {
                title: postTitle,
                type: currentSection
            });
        });
    }

    function initializeAudioPlayers() {
        $('.gmct-audio-player').each(function() {
            const audio = this;
            const $card = $(this).closest('.gmct-post-card');
            
            // Add custom controls
            addCustomAudioControls($(audio), $card);
            
            // Track play events
            audio.addEventListener('play', function() {
                trackInteraction('podcast_play', {
                    title: $card.find('h3').text()
                });
            });
            
            // Update progress
            audio.addEventListener('timeupdate', function() {
                updateAudioProgress($(audio));
            });
        });
    }

    function addCustomAudioControls($audio, $card) {
        const $controls = $(`
            <div class="gmct-audio-controls">
                <button class="gmct-play-btn"><span class="dashicons dashicons-controls-play"></span></button>
                <div class="gmct-audio-progress">
                    <div class="gmct-audio-progress-bar"></div>
                </div>
                <span class="gmct-audio-time">0:00 / 0:00</span>
            </div>
        `);
        
        $audio.after($controls);
        
        // Play/pause functionality
        $controls.find('.gmct-play-btn').on('click', function() {
            const audio = $audio[0];
            if (audio.paused) {
                audio.play();
                $(this).html('<span class="dashicons dashicons-controls-pause"></span>');
            } else {
                audio.pause();
                $(this).html('<span class="dashicons dashicons-controls-play"></span>');
            }
        });
        
        // Progress bar click
        $controls.find('.gmct-audio-progress').on('click', function(e) {
            const audio = $audio[0];
            const rect = this.getBoundingClientRect();
            const percent = (e.clientX - rect.left) / rect.width;
            audio.currentTime = percent * audio.duration;
        });
    }

    function updateAudioProgress($audio) {
        const audio = $audio[0];
        const $controls = $audio.next('.gmct-audio-controls');
        const progress = (audio.currentTime / audio.duration) * 100;
        
        $controls.find('.gmct-audio-progress-bar').css('width', progress + '%');
        $controls.find('.gmct-audio-time').text(
            formatTime(audio.currentTime) + ' / ' + formatTime(audio.duration)
        );
    }

    function setupInfiniteScroll(section) {
        if ($(window).width() <= 768) {
            let loading = false;
            
            $(window).on('scroll.infinite', function() {
                if (loading) return;
                
                const scrollTop = $(window).scrollTop();
                const windowHeight = $(window).height();
                const docHeight = $(document).height();
                
                if (scrollTop + windowHeight >= docHeight - 100) {
                    loading = true;
                    loadMoreContent(section);
                }
            });
        }
    }

    function loadMoreContent(section) {
        const nextPage = currentPage + 1;
        
        $.ajax({
            url: gmctAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'gmct_load_section',
                section: section,
                page: nextPage,
                nonce: gmctAjax.load_nonce
            },
            success: function(response) {
                if (response.success && response.data.content) {
                    const $newContent = $(response.data.content);
                    const $newCards = $newContent.find('.gmct-post-card');
                    
                    if ($newCards.length > 0) {
                        $(`#gmct-section-${section} .gmct-section-content`).append($newCards);
                        initializePostCards();
                        currentPage = nextPage;
                    } else {
                        $(window).off('scroll.infinite');
                    }
                }
            },
            complete: function() {
                loading = false;
            }
        });
    }

    function handleCheckIn(e) {
        e.preventDefault();
        const $btn = $(this);
        const originalText = $btn.text();
        
        $btn.prop('disabled', true).text('Checking in...');
        
        $.ajax({
            url: gmctAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'gmct_checkin',
                nonce: gmctAjax.nonce
            },
            success: function(response) {
                if (response.success) {
                    showNotification(response.data.message, 'success');
                    updateDashboardStats(response.data);
                    $btn.text('Checked In!').addClass('success');
                    
                    setTimeout(() => {
                        $btn.text(originalText).removeClass('success');
                    }, 3000);
                } else {
                    showNotification(response.data.message, 'error');
                }
            },
            error: function() {
                showNotification('Network error. Please try again.', 'error');
            },
            complete: function() {
                $btn.prop('disabled', false);
                if (!$btn.hasClass('success')) {
                    $btn.text(originalText);
                }
            }
        });
    }

    function updateDashboardStats(data) {
        // Update points
        $('.gmct-stat p').eq(1).text(data.points);
        $('.gmct-stat p').eq(2).text(data.streak + ' Days');
        $('.gmct-stat p').eq(3).text(data.multiplier + 'x');
        
        // Update progress bar
        const streakProgress = Math.min((data.streak / 30) * 100, 100);
        $('.gmct-progress').css('width', streakProgress + '%');
        
        // Add animation
        $('.gmct-stat').addClass('updated');
        setTimeout(() => {
            $('.gmct-stat').removeClass('updated');
        }, 1000);
    }

    function handleSearch(e) {
        e.preventDefault();
        const search = $(this).find('input[name="search"]').val();
        loadSectionContent('discover', 1, search);
    }

    function handlePagination(e) {
        e.preventDefault();
        const page = parseInt($(this).data('page'));
        const search = $('#gmct-discover-search input[name="search"]').val() || '';
        loadSectionContent(currentSection, page, search);
        
        // Scroll to top of content
        $('html, body').animate({
            scrollTop: $('.gmct-content').offset().top - 100
        }, 500);
    }

    function openProfileModal() {
        $('#gmct-profile-modal').fadeIn(300);
        $('body').addClass('modal-open');
    }

    function closeModal() {
        $('.gmct-modal').fadeOut(300);
        $('body').removeClass('modal-open');
    }

    function handleLogout() {
        if (confirm('Are you sure you want to logout?')) {
            window.location.href = gmctAjax.logout_url;
        }
    }

    function showNotification(message, type = 'info') {
        const $notification = $(`
            <div class="gmct-notification gmct-notification-${type}">
                <span class="gmct-notification-message">${message}</span>
                <button class="gmct-notification-close">&times;</button>
            </div>
        `);
        
        $('body').append($notification);
        
        setTimeout(() => {
            $notification.addClass('show');
        }, 100);
        
        // Auto hide after 5 seconds
        setTimeout(() => {
            hideNotification($notification);
        }, 5000);
        
        // Manual close
        $notification.find('.gmct-notification-close').on('click', function() {
            hideNotification($notification);
        });
    }

    function hideNotification($notification) {
        $notification.removeClass('show');
        setTimeout(() => {
            $notification.remove();
        }, 300);
    }

    function trackInteraction(action, data = {}) {
        // Analytics tracking (implement based on your analytics provider)
        if (typeof gtag !== 'undefined') {
            gtag('event', action, {
                custom_parameter: JSON.stringify(data)
            });
        }
        
        // Custom tracking
        console.log('Interaction tracked:', action, data);
    }

    function formatTime(seconds) {
        if (isNaN(seconds)) return '0:00';
        
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return mins + ':' + (secs < 10 ? '0' : '') + secs;
    }

    function capitalizeFirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Performance optimization
    const debouncedResize = debounce(function() {
        // Handle responsive adjustments
        if ($(window).width() > 768) {
            $('.gmct-sidebar').removeClass('collapsed');
            $('body').removeClass('menu-open');
        }
    }, 250);

    $(window).on('resize', debouncedResize);

    // Service Worker registration for offline support
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js').catch(function(error) {
            console.log('ServiceWorker registration failed: ', error);
        });
    }

    // Add custom CSS for notifications
    const notificationCSS = `
        <style>
        .gmct-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--surface-color);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 1rem 1.5rem;
            box-shadow: var(--shadow-lg);
            z-index: 10000;
            transform: translateX(100%);
            transition: transform 0.3s ease;
            max-width: 400px;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .gmct-notification.show {
            transform: translateX(0);
        }
        
        .gmct-notification-success {
            border-left: 4px solid var(--success-color);
        }
        
        .gmct-notification-error {
            border-left: 4px solid var(--danger-color);
        }
        
        .gmct-notification-warning {
            border-left: 4px solid var(--warning-color);
        }
        
        .gmct-notification-message {
            flex: 1;
            font-weight: 500;
        }
        
        .gmct-notification-close {
            background: none;
            border: none;
            font-size: 1.25rem;
            cursor: pointer;
            color: var(--text-muted);
            padding: 0;
            line-height: 1;
        }
        
        .gmct-notification-close:hover {
            color: var(--text-primary);
        }
        
        .gmct-stat.updated {
            animation: pulse 0.5s ease;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        body.modal-open {
            overflow: hidden;
        }
        
        body.menu-open {
            overflow: hidden;
        }
        
        @media (max-width: 768px) {
            .gmct-notification {
                top: 80px;
                left: 20px;
                right: 20px;
                max-width: none;
            }
        }
        </style>
    `;
    
    $('head').append(notificationCSS);
});