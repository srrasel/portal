<?php
get_header();
?>

<div class="gmct-portal">
    <div class="gmct-sidebar">
        <h2>GMCT Portal</h2>
        <ul>
            <li><a href="<?php echo get_permalink(get_option('gmct_portal_dashboard_page_id')); ?>"><span class="dashicons dashicons-dashboard"></span> Dashboard</a></li>
            <li><a href="<?php echo get_post_type_archive_link('gmct_blog'); ?>" <?php echo (get_post_type() === 'gmct_blog') ? 'class="active"' : ''; ?>><span class="dashicons dashicons-admin-post"></span> Blog</a></li>
            <li><a href="<?php echo get_post_type_archive_link('gmct_podcast'); ?>" <?php echo (get_post_type() === 'gmct_podcast') ? 'class="active"' : ''; ?>><span class="dashicons dashicons-microphone"></span> Podcasts</a></li>
            <li><a href="<?php echo get_post_type_archive_link('gmct_highlight'); ?>" <?php echo (get_post_type() === 'gmct_highlight') ? 'class="active"' : ''; ?>><span class="dashicons dashicons-video-alt3"></span> Highlights</a></li>
            <li><a href="<?php echo get_post_type_archive_link('gmct_discover'); ?>" <?php echo (get_post_type() === 'gmct_discover') ? 'class="active"' : ''; ?>><span class="dashicons dashicons-search"></span> Discover</a></li>
            <li><a href="<?php echo get_post_type_archive_link('gmct_tool'); ?>" <?php echo (get_post_type() === 'gmct_tool') ? 'class="active"' : ''; ?>><span class="dashicons dashicons-admin-tools"></span> Tools</a></li>
        </ul>
    </div>
    <div class="gmct-content">
        <h1><?php post_type_archive_title(); ?></h1>
        <?php if (get_post_type() === 'gmct_discover') : ?>
            <form method="get" action="">
                <input type="text" name="s" placeholder="Search groups (e.g. SUI yap group)" value="<?php echo get_search_query(); ?>">
                <button type="submit" class="gmct-button">Search</button>
            </form>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <ul>
                <?php while (have_posts()) : the_post(); ?>
                    <li>
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        <p><?php the_excerpt(); ?></p>
                    </li>
                <?php endwhile; ?>
            </ul>
            <?php the_posts_pagination(); ?>
        <?php else : ?>
            <p>No content found.</p>
        <?php endif; ?>
    </div>
</div>

<?php
get_footer();
?>