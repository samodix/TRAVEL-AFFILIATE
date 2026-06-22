<?php
/**
 * Single template for Tour.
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
                    $days     = mtaf_get_field('tour_duration_days', get_the_ID());
                    $start    = mtaf_get_field('tour_start_city', get_the_ID());
                    $end      = mtaf_get_field('tour_end_city', get_the_ID());
                    $price    = mtaf_get_field('tour_price_from', get_the_ID());
                    ?>
                    <?php if ($days) : ?><span class="meta-badge"><?php printf(__('%d jours', 'morocco-trip-finder'), (int) $days); ?></span><?php endif; ?>
                    <?php if ($start) : ?><span class="meta-badge"><?php printf(__('Départ : %s', 'morocco-trip-finder'), esc_html($start)); ?></span><?php endif; ?>
                    <?php if ($end) : ?><span class="meta-badge"><?php printf(__('Arrivée : %s', 'morocco-trip-finder'), esc_html($end)); ?></span><?php endif; ?>
                    <?php if ($price) : ?><span class="meta-badge"><?php printf(__('À partir de %s', 'morocco-trip-finder'), esc_html($price)); ?></span><?php endif; ?>
                </div>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

                <?php
                $affiliate_url = mtaf_get_affiliate_url(get_the_ID(), 'tour_affiliate_url');
                $cta_label     = mtaf_get_cta_label(get_the_ID(), 'tour_cta_label', __('Réserver ce circuit', 'morocco-trip-finder'));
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
