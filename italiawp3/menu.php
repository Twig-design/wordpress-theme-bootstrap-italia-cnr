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
