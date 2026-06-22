<?php
/**
 * Homepage template.
 *
 * @package Morocco_Trip_Finder
 * @since 0.1.0
 */

get_header(); ?>

<!-- Hero -->
<section class="hero">
    <div class="hero__overlay"></div>
    <div class="hero__content">
        <h1 class="hero__title"><?php esc_html_e('Votre voyage au Maroc commence ici', 'morocco-trip-finder'); ?></h1>
        <p class="hero__subtitle">
            <?php esc_html_e('Hébergements, activités, circuits et conseils — tout pour organiser votre séjour au Maroc.', 'morocco-trip-finder'); ?>
        </p>
        <div class="hero__actions">
            <a href="#" class="btn btn-primary"><?php esc_html_e('Explorer les destinations', 'morocco-trip-finder'); ?></a>
            <a href="#" class="btn btn-secondary"><?php esc_html_e('Planifier un itinéraire', 'morocco-trip-finder'); ?></a>
        </div>
    </div>
</section>

<!-- Destinations populaires -->
<section class="section section-destinations">
    <div class="container">
        <h2 class="section__title"><?php esc_html_e('Destinations populaires', 'morocco-trip-finder'); ?></h2>
        <p class="section__subtitle"><?php esc_html_e('Les villes et régions incontournables du Maroc.', 'morocco-trip-finder'); ?></p>
        <?php get_template_part('template-parts/cards', null, array('type' => 'destination')); ?>
    </div>
</section>

<!-- Expériences populaires -->
<section class="section section-experiences">
    <div class="container">
        <h2 class="section__title"><?php esc_html_e('Expériences à ne pas manquer', 'morocco-trip-finder'); ?></h2>
        <p class="section__subtitle"><?php esc_html_e('Activités, excursions et découvertes uniques.', 'morocco-trip-finder'); ?></p>
        <?php get_template_part('template-parts/cards', null, array('type' => 'activity')); ?>
    </div>
</section>

<!-- Pourquoi visiter le Maroc -->
<section class="section section-why">
    <div class="container">
        <h2 class="section__title"><?php esc_html_e('Pourquoi visiter le Maroc ?', 'morocco-trip-finder'); ?></h2>
        <div class="why-grid">
            <div class="why-item">
                <h3><?php esc_html_e('Culture et histoire', 'morocco-trip-finder'); ?></h3>
                <p><?php esc_html_e('Villes impériales, médinas classées à l\'UNESCO, mosquées et palais séculaires.', 'morocco-trip-finder'); ?></p>
            </div>
            <div class="why-item">
                <h3><?php esc_html_e('Paysages variés', 'morocco-trip-finder'); ?></h3>
                <p><?php esc_html_e('Du désert du Sahara aux sommets de l\'Atlas, en passant par les plages de l\'Atlantique.', 'morocco-trip-finder'); ?></p>
            </div>
            <div class="why-item">
                <h3><?php esc_html_e('Gastronomie', 'morocco-trip-finder'); ?></h3>
                <p><?php esc_html_e('Tajines, couscous, pâtisseries orientales et thé à la menthe légendaire.', 'morocco-trip-finder'); ?></p>
            </div>
            <div class="why-item">
                <h3><?php esc_html_e('Hospitalité légendaire', 'morocco-trip-finder'); ?></h3>
                <p><?php esc_html_e('L\'accueil marocain est reconnu dans le monde entier pour sa chaleur et sa générosité.', 'morocco-trip-finder'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- CTA itinéraire personnalisé -->
<?php get_template_part('template-parts/cta'); ?>

<?php
get_footer();
