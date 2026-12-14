<?php
/**
 * Header del tema — struttura Bootstrap Italia 3.x CNR.
 *
 * Tre fasce: slim (appartenenza + utility), center (logo, titolo, ricerca),
 * navbar (menu principale con megamenu/dropdown via wp_bootstrap_navwalker).
 * Il menu mobile è gestito dal plugin "navbarcollapsible" di Bootstrap Italia
 * (custom-navbar-toggler + .navbar-collapsable): il vecchio menu off-canvas
 * jPushMenu/cbp-spmenu non è più presente.
 */
?>

<!-- Inizio Fascia Appartenenza -->
<?php if ((get_option('dettagli-nome-ammin-afferente') != "") || (get_option('dettagli-logo-ammin-afferente') != "") || has_nav_menu('menu-alto') || (get_option('dettagli-url-accedi') != "")) { ?>
<div class="it-header-slim-wrapper">
    <div class="container-xxl">
        <div class="row">
            <div class="col-12">
                <div class="it-header-slim-wrapper-content">
                    <?php if ((get_option('dettagli-nome-ammin-afferente') != "") || (get_option('dettagli-logo-ammin-afferente') != "")) { ?>
                        <a class="navbar-brand"
                           href="<?php echo esc_url(get_option('dettagli-url-ammin-afferente')); ?>"
                           target="_blank"
                           aria-label="<?php echo __('Link to external site', 'italiawp3'); ?> - <?php echo esc_attr(get_option('dettagli-nome-ammin-afferente')); ?> - <?php echo __('new window', 'italiawp3'); ?>">
                            <?php if (get_option('dettagli-logo-ammin-afferente') != "") { ?>
                                <?php if (get_option('dettagli-logo-ammin-afferente-mobile') != "" && wp_is_mobile()) : ?>
                                    <img src="<?php echo esc_url(get_option('dettagli-logo-ammin-afferente-mobile')); ?>" alt="<?php echo esc_attr(get_option('dettagli-nome-ammin-afferente')); ?>" />
                                <?php else : ?>
                                    <img src="<?php echo esc_url(get_option('dettagli-logo-ammin-afferente')); ?>" alt="<?php echo esc_attr(get_option('dettagli-nome-ammin-afferente')); ?>" />
                                <?php endif; ?>
                            <?php } else { ?>
                                <?php echo esc_html(get_option('dettagli-nome-ammin-afferente')); ?>
                            <?php } ?>
                        </a>
                    <?php } ?>
                    <div class="it-header-slim-right-zone ms-auto">
                        <?php if (has_nav_menu('menu-alto')) { ?>
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'menu-alto',
                                'menu_id' => 'menu-alto',
                                'menu_class' => 'nav',
                                'container' => false,
                                'depth' => 1,
                                'fallback_cb' => false,
                            ));
                            ?>
                        <?php } ?>
                        <?php if (get_option('dettagli-url-accedi') != "") { ?>
                            <div class="it-access-top-wrapper">
                                <a class="btn btn-primary btn-xs" href="<?php echo esc_url(get_option('dettagli-url-accedi')); ?>">
                                    <?php echo __('Login', 'italiawp3'); ?>
                                </a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>
<!-- Fine Fascia Appartenenza -->

<!-- Inizio Header Center -->
<div class="it-header-center-wrapper">
    <div class="container-xxl">
        <div class="row">
            <div class="col-12">
                <div class="it-header-center-content-wrapper">
                    <div class="it-brand-wrapper">
                        <a href="<?php echo esc_url(home_url('/')); ?>" title="<?php bloginfo('name'); ?>">
                            <?php
                            $custom_logo_id = get_theme_mod('custom_logo');
                            $custom_logo = wp_get_attachment_image_src($custom_logo_id, 'full');
                            if (has_custom_logo()) {
                                $custom_logo = esc_url($custom_logo[0]);
                            } else {
                                $custom_logo = get_stylesheet_directory_uri() . '/images/stemma-default.png';
                            }
                            ?>
                            <img class="it-brand-logo" src="<?php echo $custom_logo; ?>" alt="<?php bloginfo('name'); ?>">
                            <div class="it-brand-text d-none d-md-block">
                                <div class="it-brand-title"><?php bloginfo('name'); ?></div>
                                <?php if (get_bloginfo('description') != '') { ?>
                                    <div class="it-brand-tagline"><?php bloginfo('description'); ?></div>
                                <?php } ?>
                            </div>
                        </a>
                    </div>
                    <div class="it-right-zone">
                        <div class="it-search-wrapper">
                            <span class="d-none d-md-block"><?php echo __('Search', 'italiawp3'); ?></span>
                            <?php get_search_form(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Fine Header Center -->

<!-- Inizio Navbar -->
<div class="it-header-navbar-wrapper">
    <div class="container-xxl">
        <div class="row">
            <div class="col-12">
                <nav class="navbar navbar-expand-lg" aria-label="<?php echo esc_attr__('Main menu', 'italiawp3'); ?>">
                    <button class="custom-navbar-toggler" type="button"
                            aria-controls="site-navigation" aria-expanded="false" aria-label="<?php echo esc_attr__('Toggle navigation', 'italiawp3'); ?>"
                            data-bs-toggle="navbarcollapsible" data-bs-target="#site-navigation">
                        <svg class="icon" aria-hidden="true">
                            <use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-burger"></use>
                        </svg>
                    </button>
                    <div class="navbar-collapsable" id="site-navigation" style="display: none;">
                        <div class="overlay" style="display: none;"></div>
                        <div class="close-div">
                            <button class="btn close-menu" type="button">
                                <span class="visually-hidden"><?php echo __('Hide navigation', 'italiawp3'); ?></span>
                                <svg class="icon" aria-hidden="true">
                                    <use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-close-big"></use>
                                </svg>
                            </button>
                        </div>
                        <div class="menu-wrapper">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'menu-principale',
                                'menu_id' => 'menu-principale',
                                'depth' => 4,
                                'container' => '',
                                'container_class' => '',
                                'menu_class' => 'nav navbar-nav',
                                'fallback_cb' => 'wp_bootstrap_navwalker::fallback',
                                'items_wrap' => '<ul id="%1$s" class="%2$s" data-element="menu">%3$s</ul>',
                                'walker' => new wp_bootstrap_navwalker(),
                            ));
                            ?>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Fine Navbar -->

<!-- Inizio Audience Bar (Esplora come + I dipartimenti), come nell'esempio della documentazione -->
<?php
$cnr_audience_logo = get_stylesheet_directory_uri() . '/images/stemma-default.png';
$cnr_logo_id = get_theme_mod('custom_logo');
if (has_custom_logo()) {
    $src = wp_get_attachment_image_src($cnr_logo_id, 'full');
    if ($src) { $cnr_audience_logo = esc_url($src[0]); }
}
$cnr_pills = array(
    array('id' => 'cittadinanza', 'label' => 'Cittadinanza', 'icon' => 'it-user', 'items' => array(
        array('Mostre e musei scientifici', '#'),
        array('Scienza per i cittadini', '#'),
    )),
    array('id' => 'ricercatori', 'label' => 'Ricercatori', 'icon' => 'it-user', 'items' => array(
        array('Opportunità di ricerca', '#'),
        array('Infrastrutture', '#'),
    )),
    array('id' => 'universita', 'label' => 'Università ed enti di ricerca', 'icon' => 'it-pa', 'items' => array(
        array('Collaborazioni', '#'),
        array('Reti scientifiche', '#'),
    )),
    array('id' => 'imprese', 'label' => 'Imprese', 'icon' => 'it-pa', 'items' => array(
        array('Trasferimento tecnologico', '#'),
        array('Partnership', '#'),
    )),
    array('id' => 'scuole', 'label' => 'Scuole', 'icon' => 'it-user', 'items' => array(
        array('Didattica e laboratori', '#'),
        array('Percorsi per le scuole', '#'),
    )),
    array('id' => 'media', 'label' => 'Media e stampa', 'icon' => 'it-horn', 'items' => array(
        array('Ufficio stampa', '#'),
        array('Comunicati', '#'),
    )),
    array('id' => 'pa', 'label' => 'PA', 'icon' => 'it-pa', 'items' => array(
        array('Servizi per la PA', '#'),
        array('Convenzioni', '#'),
    )),
);
$cnr_dipartimenti = array(
    array('Scienze biomediche', '/scienze-biomediche'),
    array('Terra e Ambiente', '/terra-e-ambiente'),
    array('Fisica e matematica', '/fisica-e-matematica'),
    array('Bio e agroalimentare', '/bio-e-agroalimentare'),
    array('Chimica e Tecnologia materiali', '/chimkca-e-tecnologia-materiali'),
    array('Ingegneria, ICT, energia e trasporti', '/ingegneria-ict-energia-e-trasporti'),
    array('Scienze umane e patrimonio culturale', '/scienze-umane-e-patrimonio-culturale'),
);
?>
<div class="it-header-audience-wrapper">
    <div class="container-xxl">
        <div class="it-header-audience-content">
            <button class="it-header-audience-label" type="button"
                    data-bs-toggle="collapse" data-bs-target="#itHeaderAudiencePills"
                    aria-expanded="false" aria-controls="itHeaderAudiencePills">
                <span>Esplora come:</span>
                <svg class="icon" aria-hidden="true">
                    <use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-expand"></use>
                </svg>
            </button>
            <div class="it-header-audience-pills collapse" id="itHeaderAudiencePills">
                <?php foreach ($cnr_pills as $pill) : ?>
                    <div class="dropdown">
                        <button class="btn btn-primary btn-xs btn-icon" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false" id="audience-<?php echo esc_attr($pill['id']); ?>">
                            <svg class="icon icon-xs" aria-hidden="true">
                                <use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#<?php echo esc_attr($pill['icon']); ?>"></use>
                            </svg>
                            <span><?php echo esc_html($pill['label']); ?></span>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="audience-<?php echo esc_attr($pill['id']); ?>">
                            <div class="link-list-wrapper">
                                <ul class="link-list">
                                    <?php foreach ($pill['items'] as $item) : ?>
                                        <li>
                                            <a class="list-item dropdown-item" href="<?php echo esc_url($item[1]); ?>">
                                                <svg class="icon icon-sm me-2" aria-hidden="true">
                                                    <use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-arrow-right-triangle"></use>
                                                </svg>
                                                <span><?php echo esc_html($item[0]); ?></span>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="it-header-audience-extra">
                <div class="dropdown">
                    <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img class="it-header-audience-dept-logo" src="<?php echo $cnr_audience_logo; ?>" alt="" width="48" height="43" aria-hidden="true">
                        <span>I dipartimenti</span>
                        <svg class="icon" aria-hidden="true">
                            <use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-expand"></use>
                        </svg>
                    </a>
                    <div class="dropdown-menu">
                        <div class="row">
                            <?php for ($col = 0; $col < 4; $col++) : ?>
                                <div class="col-12 col-md-3">
                                    <div class="link-list-wrapper">
                                        <ul class="link-list">
                                            <?php for ($j = $col * 2; $j < min($col * 2 + 2, count($cnr_dipartimenti)); $j++) : ?>
                                                <li>
                                                    <a class="list-item dropdown-item" href="<?php echo esc_url($cnr_dipartimenti[$j][1]); ?>">
                                                        <svg class="icon icon-sm me-2" aria-hidden="true">
                                                            <use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-arrow-right-triangle"></use>
                                                        </svg>
                                                        <span><?php echo esc_html($cnr_dipartimenti[$j][0]); ?></span>
                                                    </a>
                                                </li>
                                            <?php endfor; ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Fine Audience Bar -->
