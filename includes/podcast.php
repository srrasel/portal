
        <?php
        $args = array(
            'post_type' => 'gmct_podcast',
            'posts_per_page' => -1,
            'post_status' => 'publish',
        );
        $query = new WP_Query($args);

        if ($query->have_posts()) :
            while ($query->have_posts()) : $query->the_post();
                $audio_url = get_post_meta(get_the_ID(), '_gmct_podcast_audio_url', true);
                $duration = get_post_meta(get_the_ID(), '_gmct_podcast_duration', true);
                $guest = get_post_meta(get_the_ID(), '_gmct_podcast_guest', true);
                $categories = get_the_terms(get_the_ID(), 'gmct_podcast_category');
                $category_name = $categories && !is_wp_error($categories) ? $categories[0]->name : 'Uncategorized';
                $post_id = get_the_ID();
                ?>
                <div class="podcast-card" data-post-id="<?php echo esc_attr($post_id); ?>">
                    <div class="podcast-image" style="background: linear-gradient(135deg, #6e8efb, #a777e3);">
                     <?php
$thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');

if (!$thumbnail_url) {
    // Fallback image if no featured image is set
    $thumbnail_url = get_template_directory_uri() . '/images/podcast-placeholder.jpg';
}
?>
<img src="<?php echo esc_url($thumbnail_url); ?>" alt="Podcast Image" class="podcast-img">
                        <div class="play-button" onclick="toggleAudio('audio-<?php echo esc_attr($post_id); ?>')">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    <div class="podcast-body">
                        <div class="podcast-category"><?php echo esc_html($category_name); ?></div>
                        <h3 class="podcast-title"><?php the_title(); ?></h3>
                        <div class="podcast-host">
                            <div class="host-avatar"><?php echo esc_html($guest ? strtoupper(substr($guest, 0, 2)) : 'NA'); ?></div>
                            <span>Hosted by <?php echo esc_html($guest ? $guest : 'Unknown Host'); ?></span>
                        </div>
                        <p class="podcast-description"><?php echo esc_html(get_the_excerpt() ?: 'No description available.'); ?></p>
                        <div class="podcast-stats">
                            <div class="podcast-stat">
                                <i class="fas fa-clock"></i>
                                <span><?php echo esc_html($duration ? $duration : '00:00'); ?></span>
                            </div>
                            <div class="podcast-stat">
                                <i class="fas fa-headphones"></i>
                                <span>1.8k</span> <!-- Placeholder -->
                            </div>
                            <div class="podcast-stat">
                                <i class="fas fa-heart"></i>
                                <span>245</span> <!-- Placeholder -->
                            </div>
                        </div>
                        <div class="podcast-actions">
                            <button class="btn-play" onclick="toggleAudio('audio-<?php echo esc_attr($post_id); ?>')">
                                <i class="fas fa-play"></i> Play Now
                            </button>
                            <button class="btn-bookmark">
                                <i class="fas fa-bookmark"></i>
                            </button>
                        </div>
                        <div class="audio-player" id="audio-<?php echo esc_attr($post_id); ?>">
                            <audio class="audio-element" src="<?php echo esc_url($audio_url); ?>"></audio>
                            <div class="audio-controls">
                                <button class="btn-secondary">
                                    <i class="fas fa-play"></i>
                                </button>
                                <span class="audio-time">0:00</span>
                                <div class="audio-progress">
                                    <div class="audio-progress-fill"></div>
                                </div>
                                <span class="audio-time"><?php echo esc_html($duration ? $duration : '00:00'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            endwhile;
            wp_reset_postdata();
        else :
            ?>
            <div class="content-placeholder">
                <i class="fas fa-podcast" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                <h3>Podcasts Coming Soon</h3>
                <p>This section will contain podcast content.</p>
            </div>
            <?php
        endif;
        ?>

  
