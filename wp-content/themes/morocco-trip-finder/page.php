<?php
/**
 * Default page template.
 *
 * @package Morocco_Trip_Finder
 * @since 0.1.0
 */

get_header(); ?>

<div class="container">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('page-content'); ?>>
                <h1 class="page-title"><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </article>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php
get_footer();
