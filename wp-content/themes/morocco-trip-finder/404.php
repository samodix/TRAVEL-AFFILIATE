<?php
/**
 * 404 template.
 *
 * @package Morocco_Trip_Finder
 * @since 0.1.0
 */

get_header(); ?>

<div class="container error-404">
    <h1><?php esc_html_e('Page non trouvée', 'morocco-trip-finder'); ?></h1>
    <p><?php esc_html_e('Désolé, cette page n\'existe pas. Retournez à l\'accueil pour planifier votre voyage.', 'morocco-trip-finder'); ?></p>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
        <?php esc_html_e('Retour à l\'accueil', 'morocco-trip-finder'); ?>
    </a>
</div>

<?php
get_footer();
