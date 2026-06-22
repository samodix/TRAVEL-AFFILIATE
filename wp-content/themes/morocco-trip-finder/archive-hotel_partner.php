<?php
/**
 * Archive template for Hotel Partners.
 *
 * @package Morocco_Trip_Finder
 * @since 0.2.0
 */

get_header(); ?>

<div class="container">
    <h1 class="archive-title"><?php _e('Hébergements', 'morocco-trip-finder'); ?></h1>

    <?php if (have_posts()) : ?>
        <div class="archive-grid">
            <?php while (have_posts()) : the_post(); ?>
                <?php get_template_part('template-parts/content-card', null, array('post_type' => 'hotel_partner')); ?>
            <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <p><?php esc_html_e('Aucun hébergement pour le moment.', 'morocco-trip-finder'); ?></p>
    <?php endif; ?>
</div>

<?php
get_footer();
