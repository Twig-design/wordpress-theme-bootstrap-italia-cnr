<?php
/*
 * Footer del tema — allineato all'esempio completo della documentazione
 * ("Componenti > Footer > Completo").
 *
 * Struttura: brand (logo + titolo), sezione a 4 colonne (Contatti, Menu widget,
 * Dipartimenti, Seguici su) e fascia inferiore small-prints con i link legali.
 */
$footer_logo = get_stylesheet_directory_uri() . '/images/stemma-default.png';
$footer_logo_id = get_theme_mod('custom_logo');
if (has_custom_logo()) {
    $src = wp_get_attachment_image_src($footer_logo_id, 'full');
    if ($src) { $footer_logo = esc_url($src[0]); }
}

$footer_dipartimenti = array(
    array('Scienze biomediche', '/scienze-biomediche'),
    array('Terra e Ambiente', '/terra-e-ambiente'),
    array('Fisica e matematica', '/fisica-e-matematica'),
    array('Bio e agroalimentare', '/bio-e-agroalimentare'),
    array('Chimica e Tecnologia materiali', '/chimkca-e-tecnologia-materiali'),
    array('Ingegneria, ICT, energia e trasporti', '/ingegneria-ict-energia-e-trasporti'),
    array('Scienze umane e patrimonio culturale', '/scienze-umane-e-patrimonio-culturale'),
);
?>

    </main>

    <footer class="it-footer" id="footer">
        <div class="it-footer-main">
            <div class="container">
                <section class="pb-4">
                    <div class="row clearfix">
                        <div class="col-sm-12">
                            <div class="it-brand-wrapper">
                                <a href="<?php echo esc_url(home_url('/')); ?>" title="<?php bloginfo('name'); ?>">
                                    <img class="it-brand-logo" src="<?php echo $footer_logo; ?>" alt="<?php bloginfo('name'); ?>">
                                    <div class="it-brand-text d-none d-md-block">
                                        <div class="it-brand-title"><?php bloginfo('name'); ?></div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="pt-4 border-white border-top">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 pb-3">
                            <h4><?php echo __('Contacts', 'italiawp3'); ?></h4>
                            <p class="mb-3">
                                <?php bloginfo('name'); ?><br>
                                <?php echo esc_html(get_option('dettagli-indirizzo')); ?><br>
                                <?php echo esc_html(get_option('dettagli-cap')); ?> <?php echo esc_html(get_option('dettagli-citta')); ?><br>
                                <?php if (get_option('dettagli-cfpiva') != '') { ?>
                                    <?php echo esc_html(get_option('dettagli-cfpiva')); ?><br>
                                <?php } ?>
                                <?php if (get_option('dettagli-telefono') != '') { ?>
                                    <?php echo __('Phone', 'italiawp3'); ?>:
                                    <a href="tel:+39<?php echo esc_attr(get_option('dettagli-telefono')); ?>">
                                        (+39) <?php echo esc_html(get_option('dettagli-telefono')); ?>
                                    </a><br>
                                <?php } ?>
                            </p>
                            <?php if (get_option('dettagli-pec') != '') { ?>
                                <p class="mb-0">
                                    <?php echo __('PEC', 'italiawp3'); ?><br>
                                    <a href="mailto:<?php echo esc_attr(get_option('dettagli-pec')); ?>">
                                        <?php echo esc_html(get_option('dettagli-pec')); ?>
                                    </a>
                                </p>
                            <?php } ?>
                            <?php if (get_option('dettagli-email') != '') { ?>
                                <p class="mb-0 mt-2">
                                    <a href="mailto:<?php echo esc_attr(get_option('dettagli-email')); ?>">
                                        <?php echo esc_html(get_option('dettagli-email')); ?>
                                    </a>
                                </p>
                            <?php } ?>
                        </div>

                        <div class="col-lg-3 col-md-6 pb-3">
                            <h4><?php echo __('Menu', 'italiawp3'); ?></h4>
                            <?php if (is_active_sidebar('footer-colonne')) { dynamic_sidebar('footer-colonne'); } ?>
                        </div>

                        <div class="col-lg-3 col-md-6 pb-3">
                            <h4><?php echo __('Dipartimenti', 'italiawp3'); ?></h4>
                            <div class="link-list-wrapper">
                                <ul class="footer-list link-list clearfix">
                                    <?php foreach ($footer_dipartimenti as $dep) : ?>
                                        <li><a class="list-item" href="<?php echo esc_url($dep[1]); ?>"><?php echo esc_html($dep[0]); ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 pb-3">
                            <h4><?php echo __('Seguici su', 'italiawp3'); ?></h4>
                            <?php get_template_part('template-parts/social-links', null, array(
                                'ul_class' => 'list-inline text-left social mb-3',
                            )); ?>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <div class="it-footer-small-prints clearfix">
            <div class="container">
                <ul class="it-footer-small-prints-list list-inline mb-0 d-flex flex-column flex-md-row">
                    <?php if (get_option('dettagli-id-notelegali') != '') : ?>
                        <li class="list-inline-item">
                            <a href="<?php echo esc_url(get_permalink(get_option('dettagli-id-notelegali'))); ?>" data-element="legal-notes-link" title="<?php echo __('Legal notices', 'italiawp3'); ?>">
                                <?php echo __('Legal notices', 'italiawp3'); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (get_option('dettagli-id-privacy') != '') : ?>
                        <li class="list-inline-item">
                            <a href="<?php echo esc_url(get_permalink(get_option('dettagli-id-privacy'))); ?>" data-element="privacy-policy-link" title="<?php echo __('Privacy policy', 'italiawp3'); ?>">
                                <?php echo __('Privacy policy', 'italiawp3'); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (get_option('dettagli-id-cookie') != '') : ?>
                        <li class="list-inline-item">
                            <a href="<?php echo esc_url(get_permalink(get_option('dettagli-id-cookie'))); ?>" data-element="cookie-policy-link" title="<?php echo __('Cookie policy', 'italiawp3'); ?>">
                                <?php echo __('Cookie policy', 'italiawp3'); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (get_option('dettagli-id-contatti') != '') : ?>
                        <li class="list-inline-item">
                            <a href="<?php echo esc_url(get_permalink(get_option('dettagli-id-contatti'))); ?>" data-element="contacts-link" title="<?php echo __('Contacts', 'italiawp3'); ?>">
                                <?php echo __('Contacts', 'italiawp3'); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (get_option('dettagli-link-accessibilita') != '') : ?>
                        <li class="list-inline-item">
                            <a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url(get_option('dettagli-link-accessibilita')); ?>" data-element="accessibility-link" title="<?php echo __('Accessibility', 'italiawp3'); ?>">
                                <?php echo __('Accessibility', 'italiawp3'); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (is_active_sidebar('credits')) : ?>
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
