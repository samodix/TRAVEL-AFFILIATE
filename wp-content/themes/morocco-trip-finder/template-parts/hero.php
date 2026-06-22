<?php
/**
 * Hero section template part.
 *
 * @package Morocco_Trip_Finder
 * @since 0.1.0
 */

$hero_title    = $args['title'] ?? __('Votre voyage au Maroc commence ici', 'morocco-trip-finder');
$hero_subtitle = $args['subtitle'] ?? __('Hébergements, activités, circuits et conseils.', 'morocco-trip-finder');
?>

<section class="hero">
    <div class="hero__overlay"></div>
    <div class="hero__content">
        <h1 class="hero__title"><?php echo esc_html($hero_title); ?></h1>
        <p class="hero__subtitle"><?php echo esc_html($hero_subtitle); ?></p>
        <?php if (!empty($args['cta_link']) && !empty($args['cta_text'])) : ?>
            <a href="<?php echo esc_url($args['cta_link']); ?>" class="btn btn-primary">
                <?php echo esc_html($args['cta_text']); ?>
            </a>
        <?php endif; ?>
    </div>
</section>
