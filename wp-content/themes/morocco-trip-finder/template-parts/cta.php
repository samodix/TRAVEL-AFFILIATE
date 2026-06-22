<?php
/**
 * Call-to-action section template part.
 *
 * @package Morocco_Trip_Finder
 * @since 0.1.0
 */

$cta_title    = $args['title'] ?? __('Prêt à planifier votre voyage ?', 'morocco-trip-finder');
$cta_text     = $args['text'] ?? __('Répondre à quelques questions pour un itinéraire personnalisé.', 'morocco-trip-finder');
$cta_btn_text = $args['btn_text'] ?? __('Créer mon itinéraire', 'morocco-trip-finder');
$cta_btn_link = $args['btn_link'] ?? '#';
?>

<section class="section cta-section">
    <div class="container cta-section__inner">
        <h2 class="cta-section__title"><?php echo esc_html($cta_title); ?></h2>
        <p class="cta-section__text"><?php echo esc_html($cta_text); ?></p>
        <a href="<?php echo esc_url($cta_btn_link); ?>" class="btn btn-primary btn-lg">
            <?php echo esc_html($cta_btn_text); ?>
        </a>
    </div>
</section>
