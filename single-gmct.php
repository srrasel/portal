<?php
get_header();
?>

<div class="gmct-portal">
    <div class="gmct-sidebar">
        <h2>GMCT Portal</h2>
        <ul>
            <li><a href="<?php echo get_permalink(get_option('gmct_portal_dashboard_page_id')); ?>"><span class="dashicons dashicons-dashboard"></span> Dashboard</a></li>
            <li><a href="<?php echo get_permalink(get_option('gmct_portal_dashboard_page_id')); ?>#blog"><span class="dashicons dashicons-admin-post"></span> Blog</a></li>
            <li><a href="<?php echo get_permalink(get_option('gmct_portal_dashboard_page_id')); ?>#podcast"><span class="dashicons dashicons-microphone"></span> Podcasts</a></li>
            <li><a href="<?php echo get_permalink(get_option('gmct_portal_dashboard_page_id')); ?>#highlight"><span class="dashicons dashicons-video-alt3"></span> Highlights</a></li>
            <li><a href="<?php echo get_permalink(get_option('gmct_portal_dashboard_page_id')); ?>#discover"><span class="dashicons dashicons-search"></span> Discover</a></li>
            <li><a href="<?php echo get_permalink(get_option('gmct_portal_dashboard_page_id')); ?>#tool"><span class="dashicons dashicons-admin-tools"></span> Tools</a></li>
        </ul>
    </div>
    <div class="gmct-content">
        <?php while (have_posts()) : the_post(); ?>
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
        <?php endwhile; ?>
    </div>
</div>

<?php
get_footer();
?>