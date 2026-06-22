<?php
/**
 * Single template for Destination.
 *
 * @package Morocco_Trip_Finder
 * @since 0.2.0
 */

get_header(); ?>

<div class="container">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('single-content'); ?>>
                <?php if (has_post_thumbnail()) : ?>
                    <div class="single-thumbnail"><?php the_post_thumbnail('large'); ?></div>
                <?php endif; ?>

                <h1 class="entry-title"><?php the_title(); ?></h1>

                <div class="single-meta">
                    <?php
                    $best_time = mtaf_get_field('destination_best_time', get_the_ID());
                    $budget    = mtaf_get_field('destination_average_budget', get_the_ID());
                    ?>
                    <?php if ($best_time) : ?>
                        <span class="meta-badge"><?php printf(__('Meilleure période : %s', 'morocco-trip-finder'), esc_html($best_time)); ?></span>
                    <?php endif; ?>
                    <?php if ($budget) : ?>
                        <span class="meta-badge"><?php printf(__('Budget moyen : %s', 'morocco-trip-finder'), esc_html($budget)); ?></span>
                    <?php endif; ?>
                </div>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

                <?php get_template_part('template-parts/affiliate-disclosure'); ?>
            </article>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php
get_footer();
