<?php
/*
Plugin Name: GMCT Portal
Description: A full-screen, professional portal with interactive elements, Blog, Podcasts, Highlights, Discover, and Tools sections on a single page, plus a gamification system.
Version: 1.6
Author: Grok
*/

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Enqueue styles and scripts
// Enqueue styles and scripts
function gmct_portal_enqueue_assets() {
    if (is_page(get_option('gmct_portal_dashboard_page_id'))) {
        wp_enqueue_style('gmct-portal-style', plugin_dir_url(__FILE__) . 'assets/style.css', array(), '1.6');
        wp_enqueue_script('gmct-portal-script', plugin_dir_url(__FILE__) . 'assets/script.js', array('jquery'), '1.6', true);
        wp_enqueue_script('gmct-podcast-frontend', plugin_dir_url(__FILE__) . 'assets/podcast-frontend.js', array('jquery'), '1.0.1', true);
        wp_enqueue_style('gmct-podcast-frontend-style', plugin_dir_url(__FILE__) . 'assets/podcast-frontend.css', array(), '1.0.1');
        wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css', array(), '5.15.4');
        wp_localize_script('gmct-portal-script', 'gmctAjax', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('gmct_checkin_nonce'),
            'load_nonce' => wp_create_nonce('gmct_load_content_nonce'),
            'logout_url' => wp_logout_url(),
        ));
    }
}
add_action('wp_enqueue_scripts', 'gmct_portal_enqueue_assets');



require_once plugin_dir_path(__FILE__) . 'post-type.php';
// Create Dashboard Page
function gmct_portal_create_dashboard_page() {
    $dashboard_page = array(
        'post_title' => 'GMCT Portal Dashboard',
        'post_content' => '[gmct_portal_dashboard]',
        'post_status' => 'publish',
        'post_type' => 'page',
        'post_author' => 1,
    );

    $page_id = wp_insert_post($dashboard_page);
    update_option('gmct_portal_dashboard_page_id', $page_id);
}
register_activation_hook(__FILE__, 'gmct_portal_create_dashboard_page');




// Dashboard Shortcode with Modern HTML Design
function gmct_portal_dashboard_shortcode() {
    if (!is_user_logged_in()) {
        $login_url = wp_login_url();
        wp_safe_redirect($login_url);
        exit;
    }

    $user_id = get_current_user_id();
    $points = get_user_meta($user_id, 'gmct_points', true) ?: 0;
    $streak = get_user_meta($user_id, 'gmct_streak', true) ?: 0;
    $multiplier = gmct_portal_calculate_multiplier($streak);
    $current_user = wp_get_current_user();
    $user_name = $current_user->display_name;

    $streak_progress = min(($streak / 30) * 100, 100);

    ob_start();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>GMCT Portal</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <?php wp_head(); ?>
    </head>
    <body>
        <div class="portal-container">
            <!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-chevron-left"></i>
                </button>
                
                <div class="logo">
                    <i class="fas fa-rocket"></i>
                    <span>GMCT Portal</span>
                </div>

                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="#dashboard" class="nav-link active" data-section="dashboard">
                            <i class="fas fa-home"></i>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#blog" class="nav-link" data-section="blog">
                            <i class="fas fa-blog"></i>
                            <span class="nav-text">Blog</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#podcast" class="nav-link" data-section="podcast">
                            <i class="fas fa-podcast"></i>
                            <span class="nav-text">Podcasts</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#highlight" class="nav-link" data-section="highlight">
                            <i class="fas fa-star"></i>
                            <span class="nav-text">Highlights</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#discover" class="nav-link" data-section="discover">
                            <i class="fas fa-compass"></i>
                            <span class="nav-text">Discover</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tool" class="nav-link" data-section="tool">
                            <i class="fas fa-tools"></i>
                            <span class="nav-text">Tools</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <!-- Header -->
                <div class="header">
                    <div class="header-left">
                        <h1 id="section-title">Dashboard</h1>
                        <p class="header-subtitle">Welcome back! Here's what's happening with your account today.</p>
                    </div>
                    <div class="header-right">
                        <button class="profile-btn" id="profileBtn">
                            <i class="fas fa-user"></i>
                            <?php echo esc_html($user_name); ?>
                        </button>
                    </div>
                </div>

                <!-- Dashboard Content -->
                <div id="dashboard-section" class="section">
                    <!-- Stats Grid -->
                    <div class="stats-grid">
                        <div class="stat-card welcome-card">
                            <div class="stat-icon">
                                <i class="fas fa-hand-wave"></i>
                            </div>
                            <div class="stat-title">Welcome Back, <?php echo esc_html($user_name); ?>!</div>
                            <div class="stat-value"><?php echo $points; ?> Points</div>
                            <div class="stat-change"><?php echo $streak; ?> Day Streak • <?php echo $multiplier; ?>x Multiplier</div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-coins"></i>
                            </div>
                            <div class="stat-title">Total Points</div>
                            <div class="stat-value"><?php echo $points; ?></div>
                            <div class="stat-change">Keep earning!</div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-fire"></i>
                            </div>
                            <div class="stat-title">Check-in Streak</div>
                            <div class="stat-value"><?php echo $streak; ?> Days</div>
                            <div class="progress-container">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo $streak_progress; ?>%;"></div>
                                </div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-times"></i>
                            </div>
                            <div class="stat-title">Current Multiplier</div>
                            <div class="stat-value"><?php echo $multiplier; ?>x</div>
                            <div class="stat-change">Keep your streak!</div>
                        </div>
                    </div>

                    <!-- Action Section -->
                    <div class="action-section">
                        <button class="checkin-btn" id="checkinBtn">
                            <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>
                            Daily Check-In
                        </button>
                    </div>

                    <!-- Recent Activity -->
                    <div class="activity-section">
                        <h2 class="activity-title">Recent Activity</h2>
                        <?php
                        $activities = get_user_meta($user_id, 'gmct_activities', true) ?: array();
                        if ($activities) {
                            foreach (array_slice($activities, 0, 5) as $activity) {
                                // Determine icon based on activity type
                                $icon = 'fas fa-check';
                                if (strpos(strtolower($activity['description']), 'read') !== false) {
                                    $icon = 'fas fa-book';
                                } elseif (strpos(strtolower($activity['description']), 'podcast') !== false) {
                                    $icon = 'fas fa-podcast';
                                } elseif (strpos(strtolower($activity['description']), 'video') !== false) {
                                    $icon = 'fas fa-video';
                                }
                                
                                // Format time (you may need to adjust based on your activity data structure)
                                $time_ago = isset($activity['timestamp']) ? human_time_diff($activity['timestamp']) . ' ago' : 'Recently';
                                
                                echo '<div class="activity-item">';
                                echo '<div class="activity-icon"><i class="' . $icon . '"></i></div>';
                                echo '<div class="activity-content">';
                                echo '<div class="activity-text">' . esc_html($activity['description']) . '</div>';
                                echo '<div class="activity-time">' . esc_html($time_ago) . '</div>';
                                echo '</div>';
                                echo '<div class="activity-points">+' . esc_html($activity['points']) . ' points</div>';
                                echo '</div>';
                            }
                        } else {
                            echo '<div class="activity-item">';
                            echo '<div class="activity-icon"><i class="fas fa-info-circle"></i></div>';
                            echo '<div class="activity-content">';
                            echo '<div class="activity-text">No recent activity</div>';
                            echo '<div class="activity-time">Start engaging to see your activities here</div>';
                            echo '</div>';
                            echo '<div class="activity-points">--</div>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Blog Section -->
                <div id="blog-section" class="section" style="display: none;">
                    <div class="content-grid">
                        <?php
                        // Get recent blog posts
                        $blog_posts = get_posts(array(
                            'numberposts' => 6,
                            'post_status' => 'publish'
                        ));
                        
                        if ($blog_posts) {
                            foreach ($blog_posts as $post) {
                                setup_postdata($post);
                                $author = get_the_author_meta('display_name', $post->post_author);
                                $author_initials = implode('', array_map(function($name) { return $name[0]; }, explode(' ', $author)));
                                $categories = get_the_category($post->ID);
                                $category_name = !empty($categories) ? $categories[0]->name : 'Uncategorized';
                                $reading_time = ceil(str_word_count(get_the_content()) / 200); // Estimated reading time
                                ?>
                                <div class="content-card">
                                    <div class="content-card-image blog-image">
                                        <?php if (has_post_thumbnail($post->ID)): ?>
                                            <?php echo get_the_post_thumbnail($post->ID, 'medium'); ?>
                                        <?php else: ?>
                                            <i class="fas fa-pen-fancy"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="content-card-body">
                                        <div class="category-tag"><?php echo esc_html($category_name); ?></div>
                                        <h3 class="content-card-title"><?php echo esc_html(get_the_title($post->ID)); ?></h3>
                                        <div class="author-info">
                                            <div class="author-avatar"><?php echo esc_html($author_initials); ?></div>
                                            <span>By <?php echo esc_html($author); ?></span>
                                        </div>
                                        <p class="content-card-excerpt">
                                            <?php echo esc_html(wp_trim_words(get_the_excerpt($post->ID), 25)); ?>
                                        </p>
                                        <div class="content-card-meta">
                                            <div class="content-card-date">
                                                <i class="fas fa-calendar"></i>
                                                <?php echo get_the_date('M j, Y', $post->ID); ?>
                                            </div>
                                            <div class="content-card-duration"><?php echo $reading_time; ?> min read</div>
                                        </div>
                                        <button class="content-card-btn" onclick="window.open('<?php echo get_permalink($post->ID); ?>', '_blank');">
                                            <i class="fas fa-book-open" style="margin-right: 0.5rem;"></i>
                                            Read Article
                                        </button>
                                    </div>
                                </div>
                                <?php
                            }
                            wp_reset_postdata();
                        } else {
                            echo '<p>No blog posts found.</p>';
                        }
                        ?>
                    </div>
                </div>

            
    <div id="podcast-section" class="podcast-section">
                 
             <?php require_once plugin_dir_path(__FILE__) . 'includes/podcast.php';?>
                    </div>

                <div id="highlight-section" class="section" style="display: none;">
                    <div class="content-placeholder">
                        <i class="fas fa-star" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                        <h3>Highlights Coming Soon</h3>
                        <p>This section will contain highlight content.</p>
                    </div>
                </div>

                <div id="discover-section" class="section" style="display: none;">
                    <div class="content-placeholder">
                        <i class="fas fa-compass" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                        <h3>Discover Coming Soon</h3>
                        <p>This section will contain discovery features.</p>
                    </div>
                </div>

                <div id="tool-section" class="section" style="display: none;">
                    <div class="content-placeholder">
                        <i class="fas fa-tools" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                        <h3>Tools Coming Soon</h3>
                        <p>This section will contain useful tools.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Modal -->
        <div id="profile-modal" class="modal" style="display: none;">
            <div class="modal-content">
                <span class="modal-close" id="modalClose">×</span>
                <h2>User Profile</h2>
                <div class="profile-info">
                    <p><strong>Name:</strong> <?php echo esc_html($user_name); ?></p>
                    <p><strong>Total Points:</strong> <?php echo $points; ?></p>
                    <p><strong>Current Streak:</strong> <?php echo $streak; ?> Days</p>
                    <p><strong>Multiplier:</strong> <?php echo $multiplier; ?>x</p>
                </div>
                <button id="logout-btn" class="logout-button" onclick="window.location.href='<?php echo wp_logout_url(); ?>';">
                    <i class="fas fa-sign-out-alt" style="margin-right: 0.5rem;"></i>
                    Logout
                </button>
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Navigation functionality
            const navLinks = document.querySelectorAll('.nav-link');
            const sections = document.querySelectorAll('.section');
            const sectionTitle = document.getElementById('section-title');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const profileBtn = document.getElementById('profileBtn');
            const profileModal = document.getElementById('profile-modal');
            const modalClose = document.getElementById('modalClose');
            const checkinBtn = document.getElementById('checkinBtn');

            // Section titles mapping
            const sectionTitles = {
                'dashboard': 'Dashboard',
                'blog': 'Blog',
                'podcast': 'Podcasts',
                'highlight': 'Highlights',
                'discover': 'Discover',
                'tool': 'Tools'
            };

            // Navigation click handler
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const sectionId = this.getAttribute('data-section');
                    
                    // Update active nav link
                    navLinks.forEach(nl => nl.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show corresponding section
                    sections.forEach(section => section.style.display = 'none');
                    const targetSection = document.getElementById(sectionId + '-section');
                    if (targetSection) {
                        targetSection.style.display = 'block';
                    }
                    
                    // Update section title
                    sectionTitle.textContent = sectionTitles[sectionId] || 'Dashboard';
                });
            });

            // Sidebar toggle
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
            });

            // Profile modal
            profileBtn.addEventListener('click', function() {
                profileModal.style.display = 'flex';
            });

            modalClose.addEventListener('click', function() {
                profileModal.style.display = 'none';
            });

            // Close modal when clicking outside
            profileModal.addEventListener('click', function(e) {
                if (e.target === profileModal) {
                    profileModal.style.display = 'none';
                }
            });

            // Daily check-in functionality
            checkinBtn.addEventListener('click', function() {
                // You can implement AJAX call here to handle check-in
                // For now, we'll just show an alert
                alert('Daily check-in feature - implement AJAX call to your check-in handler');
                
                // Example AJAX call structure:
                /*
                fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=gmct_daily_checkin&nonce=<?php echo wp_create_nonce('gmct_checkin_nonce'); ?>'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update UI with new points/streak
                        location.reload(); // Or update specific elements
                    }
                });
                */
            });
        });
        </script>

        <?php wp_footer(); ?>
    </body>
    </html>
    <?php
    $output = ob_get_clean();
    echo $output;
    exit;
}
add_shortcode('gmct_portal_dashboard', 'gmct_portal_dashboard_shortcode');



// Calculate Multiplier
function gmct_portal_calculate_multiplier($streak) {
    if ($streak >= 30) {
        return 2.0;
    } elseif ($streak >= 14) {
        return 1.6;
    } elseif ($streak >= 7) {
        return 1.3;
    }
    return 1.0;
}

// Handle Daily Check-In
function gmct_portal_handle_checkin() {
    check_ajax_referer('gmct_checkin_nonce', 'nonce');

    $user_id = get_current_user_id();
    $last_checkin = get_user_meta($user_id, 'gmct_last_checkin', true);
    $streak = (int) get_user_meta($user_id, 'gmct_streak', true);
    $points = (int) get_user_meta($user_id, 'gmct_points', true);
    $activities = get_user_meta($user_id, 'gmct_activities', true) ?: array();

    $today = gmdate('Y-m-d');
    $yesterday = gmdate('Y-m-d', strtotime('-1 day'));

    error_log('GMCT Check-In: User ID=' . $user_id . ', Last Check-In=' . $last_checkin . ', Streak=' . $streak . ', Points=' . $points);

    if ($last_checkin !== $today) {
        if ($last_checkin === $yesterday) {
            $streak++;
        } elseif (!$last_checkin || $last_checkin < $yesterday) {
            $streak = 1;
        }

        $multiplier = gmct_portal_calculate_multiplier($streak);
        $earned_points = round(10 * $multiplier);

        $points += $earned_points;
        update_user_meta($user_id, 'gmct_points', $points);
        update_user_meta($user_id, 'gmct_streak', $streak);
        update_user_meta($user_id, 'gmct_last_checkin', $today);

        $activities[] = array(
            'description' => 'Daily check-in completed',
            'points' => $earned_points,
            'date' => current_time('mysql'),
            'timestamp' => current_time('timestamp')
        );
        update_user_meta($user_id, 'gmct_activities', $activities);

        error_log('GMCT Check-In Success: Earned Points=' . $earned_points . ', New Points=' . $points . ', New Streak=' . $streak);

        wp_send_json_success(array(
            'message' => 'Check-in successful! You earned ' . $earned_points . ' points.',
            'points' => $points,
            'streak' => $streak,
            'multiplier' => $multiplier,
            'earned_points' => $earned_points
        ));
    } else {
        error_log('GMCT Check-In Error: Already checked in today');
        wp_send_json_error(array('message' => 'You have already checked in today.'));
    }
}
add_action('wp_ajax_gmct_checkin', 'gmct_portal_handle_checkin');

// AJAX Handler for Loading Sections
function gmct_portal_load_section() {
    check_ajax_referer('gmct_load_content_nonce', 'nonce');

    $section = isset($_POST['section']) ? sanitize_text_field($_POST['section']) : 'blog';
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $search = isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '';

    $args = array(
        'post_type' => 'gmct_' . $section,
        'posts_per_page' => 10,
        'paged' => $page,
    );

    if ($search && $section === 'discover') {
        $args['s'] = $search;
    }

    $query = new WP_Query($args);
    ob_start();

    if ($query->have_posts()) {
        echo '<h1>' . ucfirst($section) . 's</h1>';
        if ($section === 'discover') {
            ?>
            <form id="gmct-discover-search" class="gmct-search-form">
                <input type="text" name="search" placeholder="Search groups (e.g. SUI yap group)" value="<?php echo esc_attr($search); ?>">
                <button type="submit" class="gmct-button">Search</button>
            </form>
            <?php
        }
        echo '<div class="gmct-section-content">';
        while ($query->have_posts()) {
            $query->the_post();
            $thumbnail = get_the_post_thumbnail_url() ? get_the_post_thumbnail_url() : '';
            $excerpt = get_the_excerpt();
            $audio_url = ($section === 'podcast') ? get_post_meta(get_the_ID(), '_gmct_audio_url', true) : '';
            ?>
            <div class="gmct-post-card">
                <?php if ($thumbnail) : ?>
                    <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php the_title(); ?>" class="gmct-post-thumbnail">
                <?php endif; ?>
                <h3><a href="<?php the_permalink(); ?>" target="_blank"><?php the_title(); ?></a></h3>
                <?php if ($excerpt) : ?>
                    <p><?php echo esc_html($excerpt); ?></p>
                <?php endif; ?>
                <?php if ($section === 'podcast' && $audio_url) : ?>
                    <audio controls class="gmct-audio-player">
                        <source src="<?php echo esc_url($audio_url); ?>" type="audio/mpeg">
                        Your browser does not support the audio element.
                    </audio>
                <?php endif; ?>
                <a href="<?php the_permalink(); ?>" target="_blank" class="gmct-read-more">Read More</a>
            </div>
            <?php
        }
        echo '</div>';

        $total_pages = $query->max_num_pages;
        if ($total_pages > 1) {
            echo '<div class="gmct-pagination">';
            if ($page > 1) {
                echo '<a href="#" class="gmct-page-link" data-page="' . ($page - 1) . '">Previous</a>';
            }
            for ($i = 1; $i <= $total_pages; $i++) {
                echo '<a href="#" class="gmct-page-link ' . ($i === $page ? 'active' : '') . '" data-page="' . $i . '">' . $i . '</a>';
            }
            if ($page < $total_pages) {
                echo '<a href="#" class="gmct-page-link" data-page="' . ($page + 1) . '">Next</a>';
            }
            echo '</div>';
        }
    } else {
        echo '<p>No content found.</p>';
    }

    wp_reset_postdata();
    $content = ob_get_clean();
    wp_send_json_success(array('content' => $content));
}
add_action('wp_ajax_gmct_load_section', 'gmct_portal_load_section');
add_action('wp_ajax_nopriv_gmct_load_section', 'gmct_portal_load_section');

// Award Points for Content Interaction
function gmct_portal_award_points($post_id) {
    if (is_singular(array('gmct_blog', 'gmct_podcast', 'gmct_highlight'))) {
        $user_id = get_current_user_id();
        if (!$user_id) return;

        $viewed_posts = get_user_meta($user_id, 'gmct_viewed_posts', true) ?: array();
        if (in_array($post_id, $viewed_posts)) return;

        $points = (int) get_user_meta($user_id, 'gmct_points', true);
        $activities = get_user_meta($user_id, 'gmct_activities', true) ?: array();

        $earned_points = 5;
        $points += $earned_points;
        update_user_meta($user_id, 'gmct_points', $points);

        $post_title = get_the_title($post_id);
        $activities[] = array(
            'description' => 'Read "' . $post_title . '"',
            'points' => $earned_points,
            'date' => current_time('mysql')
        );
        update_user_meta($user_id, 'gmct_activities', $activities);

        $viewed_posts[] = $post_id;
        update_user_meta($user_id, 'gmct_viewed_posts', $viewed_posts);
    }
}
add_action('wp', function() {
    if (is_singular(array('gmct_blog', 'gmct_podcast', 'gmct_highlight'))) {
        gmct_portal_award_points(get_the_ID());
    }
});

// Display Related Content
function gmct_portal_related_content($post) {
    $post_type = get_post_type($post);
    $related_type = ($post_type === 'gmct_podcast' || $post_type === 'gmct_highlight') ? 'gmct_blog' : $post_type;
    $taxonomy = 'gmct_' . str_replace('gmct_', '', $post_type) . '_category';
    $terms = wp_get_post_terms($post->ID, $taxonomy, array('fields' => 'ids'));

    $args = array(
        'post_type' => $related_type,
        'posts_per_page' => 3,
        'post__not_in' => array($post->ID),
        'tax_query' => array(
            array(
                'taxonomy' => $taxonomy,
                'field' => 'id',
                'terms' => $terms
            )
        )
    );

    $related_posts = new WP_Query($args);
    if ($related_posts->have_posts()) {
        echo '<div class="gmct-related-content">';
        echo '<h2>Related ' . ($related_type === 'gmct_blog' ? 'Blogs' : 'Content') . '</h2>';
        echo '<ul>';
        while ($related_posts->have_posts()) {
            $related_posts->the_post();
            echo '<li><a href="' . get_permalink() . '" target="_blank">' . get_the_title() . '</a></li>';
        }
        echo '</ul>';
        echo '</div>';
    }
    wp_reset_postdata();
}
add_action('the_content', function($content) {
    if (is_singular(array('gmct_blog', 'gmct_podcast', 'gmct_highlight'))) {
        ob_start();
        gmct_portal_related_content(get_post());
        $content .= ob_get_clean();
    }
    return $content;
});

// Create necessary directories and files on plugin activation
function gmct_portal_create_files() {
    $upload_dir = wp_upload_dir();
    $gmct_dir = $upload_dir['basedir'] . '/gmct-portal';
    if (!file_exists($gmct_dir)) {
        wp_mkdir_p($gmct_dir);
    }

    $files = array(
        'assets/style.css' => "/* GMCT Portal Styles */\n" . file_get_contents(__DIR__ . '/assets/style.css'),
        'assets/script.js' => "/* GMCT Portal Scripts */\n" . file_get_contents(__DIR__ . '/assets/script.js'),
    );

    foreach ($files as $file => $content) {
        $file_path = $gmct_dir . '/' . $file;
        $dir = dirname($file_path);
        if (!file_exists($dir)) {
            wp_mkdir_p($dir);
        }
        file_put_contents($file_path, $content);
    }
}
register_activation_hook(__FILE__, 'gmct_portal_create_files');

?>