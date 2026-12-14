<?php
/*
 * Footer del tema — struttura Bootstrap Italia 3.x.
 *
 * - it-footer-main: brand (logo + titolo), widget delle colonne, recapiti, social
 * - it-footer-small-prints: link legali (privacy, cookie, note legali, ecc.)
 *
 * I recapiti e gli url vanno impostati nella pagina "Dettagli" del backend;
 * le 4 colonne di link sono gestite con i widget nell'area "footer-colonne".
 */
?>

    </main>

    <footer class="it-footer" id="footer">
        <div class="it-footer-main">
            <div class="container">
                <section>
                    <div class="row">
                        <div class="col-12 it-footer-brand it-brand-wrapper">
                            <a href="<?php echo esc_url(home_url('/')); ?>" title="<?php bloginfo('name'); ?>">
                                <?php
                                $custom_logo_id = get_theme_mod('custom_logo');
                                $custom_logo = wp_get_attachment_image_src($custom_logo_id, 'full');
                                if (has_custom_logo()) {
                                    $custom_logo = esc_url($custom_logo[0]);
                                } else {
                                    $custom_logo = get_stylesheet_directory_uri() . '/images/stemma-default.png';
                                } ?>
                                <img class="it-brand-logo" alt="<?php bloginfo('name'); ?>" src="<?php echo $custom_logo; ?>">
                                <div class="it-brand-text d-none d-md-block">
                                    <div class="it-brand-title"><?php bloginfo('name'); ?></div>
                                </div>
                            </a>
                        </div>
                    </div>
                </section>
                <section>
                    <div class="row">
                        <?php if (is_active_sidebar('footer-colonne')) { dynamic_sidebar('footer-colonne'); } ?>
                    </div>
                </section>
                <section>
                    <div class="row">

                        <div class="col-12 col-md-6 col-lg-3">
                            <h4><?php echo __('Contacts', 'italiawp3'); ?></h4>
                            <ul class="footer-list clearfix">
                                <li>
                                    <svg class="icon" aria-hidden="true" focusable="false"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-pa"></use></svg>
                                    <?php echo __('Address', 'italiawp3'); ?>
                                    <br>
                                    <span><?php echo esc_html(get_option('dettagli-indirizzo')); ?><br>
                                    <?php echo esc_html(get_option('dettagli-cap')); ?>, <?php echo esc_html(get_option('dettagli-citta')); ?></span>
                                </li>
                                <li>
                                    <svg class="icon" aria-hidden="true" focusable="false"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-telephone"></use></svg>
                                    <?php echo __('Phone', 'italiawp3'); ?><br>
                                    <a href="tel:+39<?php echo esc_attr(get_option('dettagli-telefono')); ?>" title="<?php echo __('Phone', 'italiawp3'); ?>">
                                        (+39) <?php echo esc_html(get_option('dettagli-telefono')); ?>
                                    </a>
                                </li>
                                <?php if (get_option('dettagli-fax') != ""): ?>
                                <li>
                                    <svg class="icon" aria-hidden="true" focusable="false"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-print"></use></svg>
                                    <?php echo __('Fax', 'italiawp3'); ?><br>
                                    <a href="tel:+39<?php echo esc_attr(get_option('dettagli-fax')); ?>" title="<?php echo __('Fax', 'italiawp3'); ?>">
                                        (+39) <?php echo esc_html(get_option('dettagli-fax')); ?>
                                    </a>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3">
                            <h4><?php echo __('Information', 'italiawp3'); ?></h4>
                            <ul class="footer-list clearfix">
                                <li>
                                    <svg class="icon" aria-hidden="true" focusable="false"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-check-circle"></use></svg>
                                    <?php echo __('Tax code / VAT number', 'italiawp3'); ?><br>
                                    <span><?php echo esc_html(get_option('dettagli-cfpiva')); ?></span>
                                </li>
                                <?php if (get_option('dettagli-codunivoco') != ""): ?>
                                <li>
                                    <svg class="icon" aria-hidden="true" focusable="false"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-exchange-circle"></use></svg>
                                    <?php echo __('Unique Code', 'italiawp3'); ?><br>
                                    <span><?php echo esc_html(get_option('dettagli-codunivoco')); ?></span>
                                </li>
                                <?php endif; ?>
                                <?php if (get_option('dettagli-iban') != ""): ?>
                                <li>
                                    <svg class="icon" aria-hidden="true" focusable="false"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-card"></use></svg>
                                    <?php echo __('IBAN', 'italiawp3'); ?><br>
                                    <span><?php echo esc_html(get_option('dettagli-iban')); ?></span>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3">
                            <h4><?php echo __('Email contacts', 'italiawp3'); ?></h4>
                            <ul class="footer-list clearfix">
                                <li>
                                    <svg class="icon" aria-hidden="true" focusable="false"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-mail"></use></svg>
                                    <?php echo __('PEC', 'italiawp3'); ?><br>
                                    <a href="mailto:<?php echo esc_attr(get_option('dettagli-pec')); ?>" title="<?php echo __('Certified mail', 'italiawp3'); ?>">
                                        <?php echo esc_html(get_option('dettagli-pec')); ?>
                                    </a>
                                </li>
                                <?php if (get_option('dettagli-email') != ""): ?>
                                <li>
                                    <svg class="icon" aria-hidden="true" focusable="false"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-mail"></use></svg>
                                    <?php echo __('Email', 'italiawp3'); ?><br>
                                    <a href="mailto:<?php echo esc_attr(get_option('dettagli-email')); ?>" title="<?php echo __('Email', 'italiawp3'); ?>">
                                        <?php echo esc_html(get_option('dettagli-email')); ?>
                                    </a>
                                </li>
                                <?php endif; ?>
                                <?php if (get_option('dettagli-email2') != ""): ?>
                                <li>
                                    <svg class="icon" aria-hidden="true" focusable="false"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-mail"></use></svg>
                                    <?php echo __('Email', 'italiawp3'); ?><br>
                                    <a href="mailto:<?php echo esc_attr(get_option('dettagli-email2')); ?>" title="<?php echo __('Email', 'italiawp3'); ?>">
                                        <?php echo esc_html(get_option('dettagli-email2')); ?>
                                    </a>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3">
                            <h4><?php echo __('Follow us on', 'italiawp3'); ?></h4>
                            <?php get_template_part('template-parts/social-links', null, array(
                                'ul_class' => 'list-inline social',
                            )); ?>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <div class="it-footer-small-prints">
            <div class="container">
                <ul class="it-footer-small-prints-list list-inline">
                    <li class="visually-hidden"><?php echo __('Useful Links Section', 'italiawp3'); ?></li>
                    <?php if (get_option('dettagli-id-privacy') != ""): ?>
                        <li class="list-inline-item"><a href="<?php echo esc_url(get_permalink(get_option('dettagli-id-privacy'))); ?>" data-element="privacy-policy-link" title="<?php echo __('Privacy policy', 'italiawp3'); ?>"><?php echo __('Privacy', 'italiawp3'); ?></a></li>
                    <?php endif; ?>
                    <?php if (get_option('dettagli-id-cookie') != ""): ?>
                        <li class="list-inline-item"><a href="<?php echo esc_url(get_permalink(get_option('dettagli-id-cookie'))); ?>" data-element="cookie-policy-link" title="<?php echo __('Cookie policy', 'italiawp3'); ?>"><?php echo __('Cookie policy', 'italiawp3'); ?></a></li>
                    <?php endif; ?>
                    <?php if (get_option('dettagli-id-notelegali') != ""): ?>
                        <li class="list-inline-item"><a href="<?php echo esc_url(get_permalink(get_option('dettagli-id-notelegali'))); ?>" data-element="legal-notes-link" title="<?php echo __('Legal notices', 'italiawp3'); ?>"><?php echo __('Legal notices', 'italiawp3'); ?></a></li>
                    <?php endif; ?>
                    <?php if (get_option('dettagli-id-contatti') != ""): ?>
                        <li class="list-inline-item"><a href="<?php echo esc_url(get_permalink(get_option('dettagli-id-contatti'))); ?>" data-element="contacts-link" title="<?php echo __('Contacts', 'italiawp3'); ?>"><?php echo __('Contacts', 'italiawp3'); ?></a></li>
                    <?php endif; ?>
                    <?php if (get_option('dettagli-link-accessibilita') != ""): ?>
                        <li class="list-inline-item"><a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url(get_option('dettagli-link-accessibilita')); ?>" data-element="accessibility-link" title="<?php echo __('Accessibility', 'italiawp3'); ?>"><?php echo __('Accessibility', 'italiawp3'); ?></a></li>
                    <?php endif; ?>
                    <li class="list-inline-item"><?php echo __('Made with', 'italiawp3'); ?> <a target="_blank" rel="noopener noreferrer" href="https://it.wordpress.org">WordPress</a></li>
                    <li class="list-inline-item">
                        <?php $main_theme = wp_get_theme(get_template()); ?>
                        <?php echo __('Graphic theme', 'italiawp3'); ?> <a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url($main_theme->get('ThemeURI')); ?>"><?php echo esc_html($main_theme->get('Name')); ?></a>
                    </li>
                    <li class="list-inline-item"><?php echo __('Based on the', 'italiawp3'); ?> <a target="_blank" rel="noopener noreferrer" href="https://italia.github.io/design-comuni-prototipi/"><?php echo __('AgID Prototype for PA sites', 'italiawp3'); ?></a></li>
                    <?php if (is_active_sidebar('credits')): ?>
                        <li class="list-inline-item"><?php dynamic_sidebar('credits'); ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </footer>

</div>

<?php
/*
 * Torna all'inizio pagina. Resta fuori dall'ordine di tabulazione finche' e'
 * nascosto: #topcontrol e' visibility:hidden fino alla classe .visualizza (tema.css).
 */
?>
<button type="button" id="topcontrol" class="topcontrol">
  <svg class="icon" aria-hidden="true" focusable="false">
    <use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-collapse"></use>
  </svg>
  <span class="visually-hidden"><?php echo __('Go up', 'italiawp3'); ?></span>
</button>

<?php wp_footer(); ?>

</body>
</html>
