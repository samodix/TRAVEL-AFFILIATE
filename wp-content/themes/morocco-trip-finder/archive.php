<?php
/**
 * Archive template.
 *
 * @package Morocco_Trip_Finder
 * @since 0.1.0
 */

get_header(); ?>

<div class="container">
    <h1 class="archive-title">
        <?php
        if (is_category()) {
            single_cat_title();
        } elseif (is_tag()) {
            single_tag_title();
        } elseif (is_author()) {
            the_post();
            printf(__('Auteur : %s', 'morocco-trip-finder'), get_the_author());
            rewind_posts();
        } elseif (is_day()) {
            printf(__('Jour : %s', 'morocco-trip-finder'), get_the_date());
        } elseif (is_month()) {
            printf(__('Mois : %s', 'morocco-trip-finder'), get_the_date('F Y'));
        } elseif (is_year()) {
            printf(__('Année : %s', 'morocco-trip-finder'), get_the_date('Y'));
        } else {
            _e('Archives', 'morocco-trip-finder');
        }
        ?>
    </h1>

    <?php if (have_posts()) : ?>
        <div class="archive-grid">
            <?php while (have_posts()) : the_post(); ?>
                <article <?php post_class('archive-card'); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                    <?php endif; ?>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <?php the_excerpt(); ?>
                </article>
            <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <p><?php esc_html_e('Aucun contenu trouvé.', 'morocco-trip-finder'); ?></p>
    <?php endif; ?>
</div>

<?php
get_footer();
