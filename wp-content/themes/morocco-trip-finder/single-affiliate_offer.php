<?php
/**
 * Single template for Affiliate Offer.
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
                    $partner  = mtaf_get_field('offer_partner_name', get_the_ID());
                    $category = mtaf_get_field('offer_category', get_the_ID());
                    $price    = mtaf_get_field('offer_price_from', get_the_ID());
                    $rating   = mtaf_get_field('offer_rating', get_the_ID());
                    ?>
                    <?php if ($partner) : ?><span class="meta-badge"><?php echo esc_html($partner); ?></span><?php endif; ?>
                    <?php if ($category) : ?><span class="meta-badge"><?php echo esc_html($category); ?></span><?php endif; ?>
                    <?php if ($price) : ?><span class="meta-badge"><?php printf(__('À partir de %s', 'morocco-trip-finder'), esc_html($price)); ?></span><?php endif; ?>
                    <?php if ($rating) : ?><span class="meta-badge"><?php printf(__('Note : %s/10', 'morocco-trip-finder'), esc_html($rating)); ?></span><?php endif; ?>
                </div>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

                <?php
                $affiliate_url = mtaf_get_affiliate_url(get_the_ID(), 'offer_affiliate_url');
                $cta_label     = mtaf_get_cta_label(get_the_ID(), 'offer_cta_label', __('Voir l\'offre', 'morocco-trip-finder'));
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
