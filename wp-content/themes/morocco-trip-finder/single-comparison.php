<?php
/**
 * Single template for Comparison.
 *
 * @package Morocco_Trip_Finder
 * @since 0.2.0
 */

get_header(); ?>

<div class="container">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('single-content'); ?>>
                <h1 class="entry-title"><?php the_title(); ?></h1>

                <div class="comparison-options">
                    <?php
                    $option_a = mtaf_get_field('comparison_option_a', get_the_ID());
                    $option_b = mtaf_get_field('comparison_option_b', get_the_ID());
                    $winner   = mtaf_get_field('comparison_winner', get_the_ID());
                    ?>
                    <div class="comparison-column">
                        <h3><?php echo esc_html($option_a ?: __('Option A', 'morocco-trip-finder')); ?></h3>
                    </div>
                    <div class="comparison-column comparison-vs">
                        <span><?php esc_html_e('VS', 'morocco-trip-finder'); ?></span>
                    </div>
                    <div class="comparison-column">
                        <h3><?php echo esc_html($option_b ?: __('Option B', 'morocco-trip-finder')); ?></h3>
                    </div>
                </div>

                <?php if ($winner) : ?>
                    <div class="comparison-winner">
                        <?php printf(__('Notre recommandation : %s', 'morocco-trip-finder'), esc_html($winner)); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

                <?php
                $cta_url = mtaf_get_affiliate_url(get_the_ID(), 'comparison_cta_url');
                if ($cta_url) :
                ?>
                    <div class="single-cta">
                        <a href="<?php echo esc_url($cta_url); ?>" class="btn btn-primary" rel="nofollow sponsored" target="_blank">
                            <?php esc_html_e('Voir les offres', 'morocco-trip-finder'); ?>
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
