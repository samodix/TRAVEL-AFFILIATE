<?php
/**
 * Single template for Activity.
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
                    $duration = mtaf_get_field('activity_duration', get_the_ID());
                    $price    = mtaf_get_field('activity_price_from', get_the_ID());
                    $location = mtaf_get_field('activity_location', get_the_ID());
                    $difficulty = mtaf_get_field('activity_difficulty', get_the_ID());
                    ?>
                    <?php if ($duration) : ?><span class="meta-badge"><?php printf(__('Durée : %s', 'morocco-trip-finder'), esc_html($duration)); ?></span><?php endif; ?>
                    <?php if ($price) : ?><span class="meta-badge"><?php printf(__('À partir de %s', 'morocco-trip-finder'), esc_html($price)); ?></span><?php endif; ?>
                    <?php if ($location) : ?><span class="meta-badge"><?php printf(__('Lieu : %s', 'morocco-trip-finder'), esc_html($location)); ?></span><?php endif; ?>
                    <?php if ($difficulty) : ?><span class="meta-badge"><?php printf(__('Difficulté : %s', 'morocco-trip-finder'), esc_html($difficulty)); ?></span><?php endif; ?>
                </div>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

                <?php
                $affiliate_url = mtaf_get_affiliate_url(get_the_ID(), 'activity_affiliate_url');
                $cta_label     = mtaf_get_cta_label(get_the_ID(), 'activity_cta_label', __('Réserver cette activité', 'morocco-trip-finder'));
                if ($affiliate_url) :
                ?>
                    <div class="single-cta">
                        <a href="<?php echo esc_url($affiliate_url); ?>" class="btn btn-primary" rel="nofollow sponsored" target="_blank">
                            <?php echo esc_html($cta_label); ?>
                        </a>
                    </div>
                <?php endif; ?>

                <?php get_template_part('template-parts/affiliate-disclosure'); ?>
            </article>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php
get_footer();
