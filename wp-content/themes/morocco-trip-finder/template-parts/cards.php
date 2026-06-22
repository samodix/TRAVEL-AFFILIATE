<?php
/**
 * Cards grid template part.
 *
 * @package Morocco_Trip_Finder
 * @since 0.1.0
 */

$card_type = $args['type'] ?? 'destination';
?>

<div class="cards-grid cards-grid--<?php echo esc_attr($card_type); ?>">
    <div class="card">
        <img src="<?php echo esc_url(mtf_get_placeholder_image('card')); ?>" alt="" class="card__image" loading="lazy">
        <div class="card__body">
            <h3 class="card__title">Marrakech</h3>
            <p class="card__description">La ville rouge, cœur touristique du Maroc.</p>
            <a href="#" class="card__link">Découvrir →</a>
        </div>
    </div>
    <div class="card">
        <img src="<?php echo esc_url(mtf_get_placeholder_image('card')); ?>" alt="" class="card__image" loading="lazy">
        <div class="card__body">
            <h3 class="card__title">Fès</h3>
            <p class="card__description">La médina médiévale classée à l'UNESCO.</p>
            <a href="#" class="card__link">Découvrir →</a>
        </div>
    </div>
    <div class="card">
        <img src="<?php echo esc_url(mtf_get_placeholder_image('card')); ?>" alt="" class="card__image" loading="lazy">
        <div class="card__body">
            <h3 class="card__title">Chefchaouen</h3>
            <p class="card__description">La ville bleue du Rif, un enchantement.</p>
            <a href="#" class="card__link">Découvrir →</a>
        </div>
    </div>
</div>
