<?php
// Register Custom Post Types and Taxonomies
function my_plugin_enqueue_admin_scripts($hook) {
    // Only load on post edit screens for gmct_podcast
    global $post_type;
    if (($hook == 'post-new.php' || $hook == 'post.php') && $post_type === 'gmct_podcast') {
        wp_enqueue_media();
        wp_enqueue_script(
            'gmct-podcast-admin',
            plugin_dir_url(__FILE__) . 'assets/admin.js',
            array('jquery', 'media-upload'),
            '1.0.1',
            true
        );
        
        // Localize script with additional data if needed
        wp_localize_script('gmct-podcast-admin', 'gmctPodcast', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('gmct_podcast_upload')
        ));
    }
}
add_action('admin_enqueue_scripts', 'my_plugin_enqueue_admin_scripts');

// Register Custom Post Types and Taxonomies
function gmct_portal_register_cpt_taxonomies() {
    $sections = array(
        'blog' => array(
            'label' => 'Blog',
            'icon' => 'dashicons-admin-post',
            'description' => 'Manage blog posts and articles'
        ),
        'podcast' => array(
            'label' => 'Podcast',
            'icon' => 'dashicons-microphone',
            'description' => 'Manage podcast episodes with audio files'
        ),
        'highlight' => array(
            'label' => 'Highlight',
            'icon' => 'dashicons-star-filled',
            'description' => 'Manage highlighted content'
        ),
        'discover' => array(
            'label' => 'Discover Group',
            'icon' => 'dashicons-search',
            'description' => 'Manage discover group content'
        ),
        'tool' => array(
            'label' => 'Tool',
            'icon' => 'dashicons-admin-tools',
            'description' => 'Manage tools and resources'
        )
    );
    
    $categories = array('Narratives', 'New Projects', 'Growth Playbooks', 'Daily Moves');
    
    foreach ($sections as $slug => $config) {
        $supports = array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'author', 'revisions', 'page-attributes');
        
        // Add audio support for podcast post type
        if ($slug === 'podcast') {
            $supports[] = 'comments';
        }
        
        register_post_type('gmct_' . $slug,
            array(
                'labels' => array(
                    'name' => $config['label'] . 's',
                    'singular_name' => $config['label'],
                    'menu_name' => $config['label'] . 's',
                    'add_new' => 'Add New ' . $config['label'],
                    'add_new_item' => 'Add New ' . $config['label'],
                    'edit_item' => 'Edit ' . $config['label'],
                    'new_item' => 'New ' . $config['label'],
                    'view_item' => 'View ' . $config['label'],
                    'search_items' => 'Search ' . $config['label'] . 's',
                    'not_found' => 'No ' . strtolower($config['label']) . 's found',
                    'not_found_in_trash' => 'No ' . strtolower($config['label']) . 's found in trash'
                ),
                'public' => true,
                'publicly_queryable' => true,
                'show_ui' => true,
                'show_in_menu' => true,
                'show_in_nav_menus' => true,
                'show_in_admin_bar' => true,
                'has_archive' => true,
                'hierarchical' => false,
                'menu_position' => 5,
                'menu_icon' => $config['icon'],
                'supports' => $supports,
                'show_in_rest' => true,
                'rest_base' => 'gmct-' . $slug,
                'rest_controller_class' => 'WP_REST_Posts_Controller',
                'rewrite' => array(
                    'slug' => 'gmct-' . $slug,
                    'with_front' => false
                ),
                'capability_type' => 'post',
                'map_meta_cap' => true,
                'description' => $config['description'],
                'can_export' => true,
                'delete_with_user' => false,
                'exclude_from_search' => false,
            )
        );
        
        // Register taxonomies for specific post types (exclude discover and tool)
        if ($slug !== 'discover' && $slug !== 'tool') {
            register_taxonomy('gmct_' . $slug . '_category', 'gmct_' . $slug, array(
                'labels' => array(
                    'name' => $config['label'] . ' Categories',
                    'singular_name' => $config['label'] . ' Category',
                    'menu_name' => $config['label'] . ' Categories',
                    'all_items' => 'All ' . $config['label'] . ' Categories',
                    'edit_item' => 'Edit ' . $config['label'] . ' Category',
                    'view_item' => 'View ' . $config['label'] . ' Category',
                    'update_item' => 'Update ' . $config['label'] . ' Category',
                    'add_new_item' => 'Add New ' . $config['label'] . ' Category',
                    'new_item_name' => 'New ' . $config['label'] . ' Category Name',
                    'parent_item' => 'Parent ' . $config['label'] . ' Category',
                    'parent_item_colon' => 'Parent ' . $config['label'] . ' Category:',
                    'search_items' => 'Search ' . $config['label'] . ' Categories',
                    'popular_items' => 'Popular ' . $config['label'] . ' Categories',
                    'separate_items_with_commas' => 'Separate ' . strtolower($config['label']) . ' categories with commas',
                    'add_or_remove_items' => 'Add or remove ' . strtolower($config['label']) . ' categories',
                    'choose_from_most_used' => 'Choose from the most used ' . strtolower($config['label']) . ' categories',
                    'not_found' => 'No ' . strtolower($config['label']) . ' categories found'
                ),
                'hierarchical' => true,
                'public' => true,
                'show_ui' => true,
                'show_admin_column' => true,
                'show_in_nav_menus' => true,
                'show_tagcloud' => true,
                'show_in_rest' => true,
                'rest_base' => 'gmct-' . $slug . '-categories',
                'rest_controller_class' => 'WP_REST_Terms_Controller',
                'rewrite' => array(
                    'slug' => 'gmct-' . $slug . '-category',
                    'with_front' => false,
                    'hierarchical' => true
                ),
                'capabilities' => array(
                    'manage_terms' => 'manage_categories',
                    'edit_terms' => 'manage_categories',
                    'delete_terms' => 'manage_categories',
                    'assign_terms' => 'edit_posts'
                ),
                'meta_box_cb' => null,
                'show_in_quick_edit' => true,
                'sort' => true,
                'args' => array('orderby' => 'term_order'),
            ));
            
            // Insert default categories if they don't exist
            foreach ($categories as $category) {
                if (!term_exists($category, 'gmct_' . $slug . '_category')) {
                    wp_insert_term($category, 'gmct_' . $slug . '_category');
                }
            }
        }
    }
}
add_action('init', 'gmct_portal_register_cpt_taxonomies');

// Add meta boxes for podcast post type
function gmct_add_podcast_meta_boxes() {
    add_meta_box(
        'gmct_podcast_audio',
        'Podcast Audio Settings',
        'gmct_podcast_audio_callback',
        'gmct_podcast',
        'normal',
        'high'
    );
    
    add_meta_box(
        'gmct_podcast_details',
        'Podcast Episode Details',
        'gmct_podcast_details_callback',
        'gmct_podcast',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'gmct_add_podcast_meta_boxes');

// Podcast audio meta box callback
function gmct_podcast_audio_callback($post) {
    wp_nonce_field('gmct_podcast_meta_box', 'gmct_podcast_meta_box_nonce');
    
    $audio_url = get_post_meta($post->ID, '_gmct_podcast_audio_url', true);
    $audio_duration = get_post_meta($post->ID, '_gmct_podcast_duration', true);
    $audio_file_size = get_post_meta($post->ID, '_gmct_podcast_file_size', true);
    
    ?>
    <table class="form-table">
        <tr>
            <th><label for="gmct_podcast_audio_url">Audio URL:</label></th>
            <td>
                <input type="url" id="gmct_podcast_audio_url" name="gmct_podcast_audio_url" value="<?php echo esc_attr($audio_url); ?>" size="50" />
                <button type="button" class="button" id="gmct_upload_audio_button">Upload Audio</button>
                <?php if ($audio_url): ?>
                    <div style="margin-top: 10px;">
                        <audio controls src="<?php echo esc_url($audio_url); ?>" style="max-width: 100%;"></audio>
                    </div>
                <?php endif; ?>
                <p class="description">Upload an audio file or enter the URL of the podcast audio file (MP3, WAV).</p>
            </td>
        </tr>
        <tr>
            <th><label for="gmct_podcast_duration">Duration:</label></th>
            <td>
                <input type="text" id="gmct_podcast_duration" name="gmct_podcast_duration" value="<?php echo esc_attr($audio_duration); ?>" placeholder="00:00:00" />
                <p class="description">Episode duration in HH:MM:SS format.</p>
            </td>
        </tr>
        <tr>
            <th><label for="gmct_podcast_file_size">File Size:</label></th>
            <td>
                <input type="text" id="gmct_podcast_file_size" name="gmct_podcast_file_size" value="<?php echo esc_attr($audio_file_size); ?>" placeholder="25.5 MB" />
                <p class="description">Audio file size (e.g., 25.5 MB).</p>
            </td>
        </tr>
    </table>
    <?php
}

// Podcast details meta box callback
function gmct_podcast_details_callback($post) {
    $episode_number = get_post_meta($post->ID, '_gmct_podcast_episode_number', true);
    $season_number = get_post_meta($post->ID, '_gmct_podcast_season', true);
    $explicit = get_post_meta($post->ID, '_gmct_podcast_explicit', true);
    $guest_name = get_post_meta($post->ID, '_gmct_podcast_guest', true);
    
    ?>
    <p>
        <label for="gmct_podcast_episode_number"><strong>Episode Number:</strong></label><br>
        <input type="number" id="gmct_podcast_episode_number" name="gmct_podcast_episode_number" value="<?php echo esc_attr($episode_number); ?>" min="1" />
    </p>
    <p>
        <label for="gmct_podcast_season"><strong>Season:</strong></label><br>
        <input type="number" id="gmct_podcast_season" name="gmct_podcast_season" value="<?php echo esc_attr($season_number); ?>" min="1" />
    </p>
    <p>
        <label for="gmct_podcast_guest"><strong>Guest Name:</strong></label><br>
        <input type="text" id="gmct_podcast_guest" name="gmct_podcast_guest" value="<?php echo esc_attr($guest_name); ?>" />
    </p>
    <p>
        <label for="gmct_podcast_explicit">
            <input type="checkbox" id="gmct_podcast_explicit" name="gmct_podcast_explicit" value="1" <?php checked(1, $explicit); ?> />
            Explicit Content
        </label>
    </p>
    <?php
}

// Save podcast meta data
function gmct_save_podcast_meta_data($post_id) {
    // Check if nonce is valid
    if (!isset($_POST['gmct_podcast_meta_box_nonce']) || !wp_verify_nonce($_POST['gmct_podcast_meta_box_nonce'], 'gmct_podcast_meta_box')) {
        return;
    }
    
    // Check if user has permissions to save data
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Check if not an autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Save audio URL
    if (isset($_POST['gmct_podcast_audio_url'])) {
        $audio_url = esc_url_raw($_POST['gmct_podcast_audio_url']);
        if ($audio_url) {
            update_post_meta($post_id, '_gmct_podcast_audio_url', $audio_url);
        } else {
            delete_post_meta($post_id, '_gmct_podcast_audio_url');
        }
    }
    
    // Save duration
    if (isset($_POST['gmct_podcast_duration'])) {
        $duration = sanitize_text_field($_POST['gmct_podcast_duration']);
        if (preg_match('/^([0-9]{2}):([0-5][0-9]):([0-5][0-9])$/', $duration)) {
            update_post_meta($post_id, '_gmct_podcast_duration', $duration);
        } else {
            update_post_meta($post_id, '_gmct_podcast_duration', '');
        }
    }
    
    // Save file size
    if (isset($_POST['gmct_podcast_file_size'])) {
        $file_size = sanitize_text_field($_POST['gmct_podcast_file_size']);
        if (preg_match('/^[0-9]+(\.[0-9])?\s*MB$/i', $file_size)) {
            update_post_meta($post_id, '_gmct_podcast_file_size', $file_size);
        } else {
            update_post_meta($post_id, '_gmct_podcast_file_size', '');
        }
    }
    
    // Save episode number
    if (isset($_POST['gmct_podcast_episode_number'])) {
        $episode_number = intval($_POST['gmct_podcast_episode_number']);
        if ($episode_number > 0) {
            update_post_meta($post_id, '_gmct_podcast_episode_number', $episode_number);
        } else {
            delete_post_meta($post_id, '_gmct_podcast_episode_number');
        }
    }
    
    // Save season
    if (isset($_POST['gmct_podcast_season'])) {
        $season = intval($_POST['gmct_podcast_season']);
        if ($season > 0) {
            update_post_meta($post_id, '_gmct_podcast_season', $season);
        } else {
            delete_post_meta($post_id, '_gmct_podcast_season');
        }
    }
    
    // Save guest name
    if (isset($_POST['gmct_podcast_guest'])) {
        $guest = sanitize_text_field($_POST['gmct_podcast_guest']);
        if ($guest) {
            update_post_meta($post_id, '_gmct_podcast_guest', $guest);
        } else {
            delete_post_meta($post_id, '_gmct_podcast_guest');
        }
    }
    
    // Save explicit flag
    if (isset($_POST['gmct_podcast_explicit'])) {
        update_post_meta($post_id, '_gmct_podcast_explicit', 1);
    } else {
        delete_post_meta($post_id, '_gmct_podcast_explicit');
    }
}
add_action('save_post', 'gmct_save_podcast_meta_data');

// Add custom columns to podcast post type
function gmct_podcast_columns($columns) {
    $new_columns = array();
    $new_columns['cb'] = $columns['cb'];
    $new_columns['title'] = $columns['title'];
    $new_columns['episode_number'] = 'Episode #';
    $new_columns['duration'] = 'Duration';
    $new_columns['audio_file'] = 'Audio';
    $new_columns['gmct_podcast_category'] = 'Category';
    $new_columns['date'] = $columns['date'];
    
    return $new_columns;
}
add_filter('manage_gmct_podcast_posts_columns', 'gmct_podcast_columns');

// Populate custom columns
function gmct_podcast_column_content($column, $post_id) {
    switch ($column) {
        case 'episode_number':
            $episode = get_post_meta($post_id, '_gmct_podcast_episode_number', true);
            $season = get_post_meta($post_id, '_gmct_podcast_season', true);
            if ($season && $episode) {
                echo 'S' . esc_html($season) . 'E' . esc_html($episode);
            } elseif ($episode) {
                echo '#' . esc_html($episode);
            } else {
                echo '—';
            }
            break;
            
        case 'duration':
            $duration = get_post_meta($post_id, '_gmct_podcast_duration', true);
            echo $duration ? esc_html($duration) : '—';
            break;
            
        case 'audio_file':
            $audio_url = get_post_meta($post_id, '_gmct_podcast_audio_url', true);
            if ($audio_url) {
                echo '<a href="' . esc_url($audio_url) . '" target="_blank" title="Play Audio">🎵</a>';
            } else {
                echo '—';
            }
            break;
    }
}
add_action('manage_gmct_podcast_posts_custom_column', 'gmct_podcast_column_content', 10, 2);

// Add REST API fields for podcast
function gmct_register_podcast_rest_fields() {
    register_rest_field('gmct_podcast', 'podcast_meta', array(
        'get_callback' => 'gmct_get_podcast_meta',
        'update_callback' => null,
        'schema' => array(
            'description' => 'Podcast metadata',
            'type' => 'object',
            'properties' => array(
                'audio_url' => array('type' => 'string'),
                'duration' => array('type' => 'string'),
                'file_size' => array('type' => 'string'),
                'episode_number' => array('type' => 'integer'),
                'season' => array('type' => 'integer'),
                'guest' => array('type' => 'string'),
                'explicit' => array('type' => 'boolean'),
           

 )
        ),
    ));
}
add_action('rest_api_init', 'gmct_register_podcast_rest_fields');

function gmct_get_podcast_meta($object, $field_name, $request) {
    return array(
        'audio_url' => get_post_meta($object['id'], '_gmct_podcast_audio_url', true),
        'duration' => get_post_meta($object['id'], '_gmct_podcast_duration', true),
        'file_size' => get_post_meta($object['id'], '_gmct_podcast_file_size', true),
        'episode_number' => get_post_meta($object['id'], '_gmct_podcast_episode_number', true),
        'season' => get_post_meta($object['id'], '_gmct_podcast_season', true),
        'guest' => get_post_meta($object['id'], '_gmct_podcast_guest', true),
        'explicit' => (bool) get_post_meta($object['id'], '_gmct_podcast_explicit', true),
    );
}
?>