<?php
/**
 * Dynamic content card template part.
 *
 * @package Morocco_Trip_Finder
 * @since 0.2.0
 */

$post_type = $args['post_type'] ?? get_post_type();
$excerpt   = has_excerpt() ? get_the_excerpt() : wp_trim_words(get_the_content(), 20);
?>

<article class="archive-card">
    <?php if (has_post_thumbnail()) : ?>
        <a href="<?php the_permalink(); ?>">
            <?php the_post_thumbnail('medium', array('class' => 'archive-card__image')); ?>
        </a>
    <?php endif; ?>
    <h2 class="archive-card__title">
        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h2>
    <?php if ($excerpt) : ?>
        <p class="archive-card__excerpt"><?php echo esc_html($excerpt); ?></p>
    <?php endif; ?>
    <a href="<?php the_permalink(); ?>" class="archive-card__link">
        <?php esc_html_e('En savoir plus →', 'morocco-trip-finder'); ?>
    </a>
</article>
