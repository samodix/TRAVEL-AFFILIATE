<?php
/**
 * Single template for Hotel Partner.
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
                    $city      = mtaf_get_field('hotel_city', get_the_ID());
                    $price     = mtaf_get_field('hotel_price_from', get_the_ID());
                    $stars     = mtaf_get_field('hotel_stars', get_the_ID());
                    $best_for  = mtaf_get_field('hotel_best_for', get_the_ID());
                    ?>
                    <?php if ($city) : ?><span class="meta-badge"><?php echo esc_html($city); ?></span><?php endif; ?>
                    <?php if ($price) : ?><span class="meta-badge"><?php printf(__('À partir de %s', 'morocco-trip-finder'), esc_html($price)); ?></span><?php endif; ?>
                    <?php if ($stars) : ?><span class="meta-badge"><?php echo esc_html(str_repeat('★', (int) $stars)); ?></span><?php endif; ?>
                    <?php if ($best_for) : ?><span class="meta-badge"><?php printf(__('Idéal pour : %s', 'morocco-trip-finder'), esc_html($best_for)); ?></span><?php endif; ?>
                </div>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

                <?php
                $booking_url = mtaf_get_affiliate_url(get_the_ID(), 'hotel_booking_url');
                $cta_label   = mtaf_get_cta_label(get_the_ID(), 'hotel_cta_label', __('Voir l\'offre', 'morocco-trip-finder'));
                if ($booking_url) :
                ?>
                    <div class="single-cta">
                        <a href="<?php echo esc_url($booking_url); ?>" class="btn btn-primary" rel="nofollow sponsored" target="_blank">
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
