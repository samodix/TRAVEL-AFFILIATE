<?php
/**
 * Main template — fallback for all views.
 *
 * @package Morocco_Trip_Finder
 * @since 0.1.0
 */

get_header(); ?>

<div class="container">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <?php the_excerpt(); ?>
            </article>
        <?php endwhile; ?>
        <?php the_posts_navigation(); ?>
    <?php else : ?>
        <p><?php esc_html_e('Aucun contenu trouvé.', 'morocco-trip-finder'); ?></p>
    <?php endif; ?>
</div>

<?php
get_footer();
