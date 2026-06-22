<?php
/**
 * Single template for Travel Guide.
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
                    $target = mtaf_get_field('guide_target_country', get_the_ID());
                    $dur    = mtaf_get_field('guide_duration', get_the_ID());
                    $style  = mtaf_get_field('guide_travel_style', get_the_ID());
                    ?>
                    <?php if ($target) : ?><span class="meta-badge"><?php printf(__('Pour : %s', 'morocco-trip-finder'), esc_html($target)); ?></span><?php endif; ?>
                    <?php if ($dur) : ?><span class="meta-badge"><?php printf(__('Durée : %s', 'morocco-trip-finder'), esc_html($dur)); ?></span><?php endif; ?>
                    <?php if ($style) : ?><span class="meta-badge"><?php printf(__('Style : %s', 'morocco-trip-finder'), esc_html($style)); ?></span><?php endif; ?>
                </div>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

                <?php
                $cta_url = mtaf_get_affiliate_url(get_the_ID(), 'guide_main_cta_url');
                if ($cta_url) :
                ?>
                    <div class="single-cta">
                        <a href="<?php echo esc_url($cta_url); ?>" class="btn btn-primary" rel="nofollow sponsored" target="_blank">
                            <?php esc_html_e('Planifier mon voyage', 'morocco-trip-finder'); ?>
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
