<?php
/*
 * Footer del tema — replicato dal footer di www3.cnr.it (tema CNR).
 *
 * Link esterni (PEC e social) mantenuti reali; link interni a "#"
 * finché le pagine non saranno create/sostituite nel sito.
 */
?>

    </main>

    <footer class="it-footer" id="footer">
        <div class="it-footer-main">
            <div class="container-xxl">

                <section class="pb-4">
                    <div class="row clearfix">
                        <div class="col-sm-12">
                            <div class="it-brand-wrapper">
                                <a href="<?php echo esc_url(home_url('/')); ?>" data-focus-mouse="false">
                                    <img class="it-brand-logo" src="<?php echo esc_url(get_template_directory_uri()); ?>/static/img/logo-cnr.svg" alt="CNR - Centro Nazionale delle Ricerche" width="200" height="46" loading="lazy">
                                </a>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="pt-2">
                    <div class="row">

                        <div class="col-lg-3 col-sm-6 pb-3">
                            <h4>Contatti</h4>
                            <p>
                                Consiglio Nazionale delle Ricerche<br>
                                Piazzale Aldo Moro, 7 - 00185 Roma, Italia<br>
                                Codice Fiscale 80054330586<br>
                                Partita IVA 02118311006
                            </p>
                            <div class="link-list-wrapper">
                                <ul class="footer-list link-list clearfix">
                                    <li>
                                        Indirizzo Posta Elettronica Certificata<br>
                                        (PEC) istituzionale<br>
                                        <a href="mailto:protocollo-ammcen@pec.cnr.it">protocollo-ammcen@pec.cnr.it</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 pb-3">
                            <h4>Menu</h4>
                            <?php if (is_active_sidebar('footer-colonne')) : ?>
                                <?php dynamic_sidebar('footer-colonne'); ?>
                            <?php else : ?>
                                <div class="link-list-wrapper">
                                    <ul class="footer-list link-list clearfix">
                                        <li><a class="list-item" href="#">Il CNR</a></li>
                                        <li><a class="list-item" href="#">La ricerca CNR</a></li>
                                        <li><a class="list-item" href="#">Divulgare e diffondere</a></li>
                                        <li><a class="list-item" href="#">Sostenere e valorizzare</a></li>
                                        <li><a class="list-item" href="#">Collaborare</a></li>
                                        <li><a class="list-item" href="#">News</a></li>
                                        <li><a class="list-item" href="#">Eventi</a></li>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-lg-3 col-sm-6 pb-3">
                            <h4>Dipartimenti</h4>
                            <div class="link-list-wrapper">
                                <ul class="footer-list link-list clearfix">
                                    <li><a class="list-item" href="#">Scienze biomediche</a></li>
                                    <li><a class="list-item" href="#">Terra e Ambiente</a></li>
                                    <li><a class="list-item" href="#">Fisica e matematica</a></li>
                                    <li><a class="list-item" href="#">Bio e agroalimentare</a></li>
                                    <li><a class="list-item" href="#">Chimica e Tecnologia materiali</a></li>
                                    <li><a class="list-item" href="#">Ingegneria, ICT, energia e trasporti</a></li>
                                    <li><a class="list-item" href="#">Scienze umane e patrimonio culturale</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 pb-3">
                            <h4>Social Link</h4>
                            <ul class="list-inline text-left social mb-0">
                                <li class="list-inline-item">
                                    <a class="p-2 text-white" href="https://www.facebook.com/CNRsocialFB/" target="_blank" rel="noopener" title="CNR su Facebook">
                                        <svg class="icon icon-sm icon-inverse align-top" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-facebook"></use></svg>
                                        <span class="visually-hidden">CNR su Facebook (link esterno)</span>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a class="p-2 text-white" href="https://www.instagram.com/cnrsocial/?hl=it" target="_blank" rel="noopener" title="CNR su Instagram">
                                        <svg class="icon icon-sm icon-inverse align-top" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-instagram"></use></svg>
                                        <span class="visually-hidden">CNR su Instagram (link esterno)</span>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a class="p-2 text-white" href="https://x.com/CNRsocial_" target="_blank" rel="noopener" title="CNR su X">
                                        <svg class="icon icon-sm icon-inverse align-top" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-twitter"></use></svg>
                                        <span class="visually-hidden">CNR su X (link esterno)</span>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a class="p-2 text-white" href="https://whatsapp.com/channel/0029Vb72Jod7YScvl7odof3Y" target="_blank" rel="noopener" title="Contatta il CNR su WhatsApp">
                                        <svg class="icon icon-sm icon-inverse align-top" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-whatsapp"></use></svg>
                                        <span class="visually-hidden">Contatta il CNR su WhatsApp (link esterno)</span>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a class="p-2 text-white" href="https://it.linkedin.com/company/consiglio-nazionale-delle-ricerche" target="_blank" rel="noopener" title="CNR su LinkedIn">
                                        <svg class="icon icon-sm icon-inverse align-top" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-linkedin"></use></svg>
                                        <span class="visually-hidden">CNR su LinkedIn (link esterno)</span>
                                    </a>
                                </li>
                            </ul>

                            <div class="link-list-wrapper mt-3 pt-2 border-top border-light small">
                                <ul class="footer-list link-list clearfix">
                                    <li><a class="list-item" href="#">Social Media Policy</a></li>
                                    <li><a class="list-item" href="#">Devolvi il 5x1000 al Cnr</a></li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </section>
            </div>
        </div>

        <div class="it-footer-small-prints clearfix">
            <div class="container-xxl">
                <ul class="it-footer-small-prints-list list-inline mb-0 d-flex flex-column flex-md-row">
                    <li class="list-inline-item"><a href="#">Media policy</a></li>
                    <li class="list-inline-item">
                        <a href="<?php echo get_option('dettagli-id-notelegali') != '' ? esc_url(get_permalink(get_option('dettagli-id-notelegali'))) : '#'; ?>" data-element="legal-notes-link" title="<?php echo __('Legal notices', 'italiawp3'); ?>">
                            Note Legali
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <a href="<?php echo get_option('dettagli-id-privacy') != '' ? esc_url(get_permalink(get_option('dettagli-id-privacy'))) : '#'; ?>" data-element="privacy-policy-link" title="<?php echo __('Privacy policy', 'italiawp3'); ?>">
                            Privacy Policy
                        </a>
                    </li>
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
                    <li class="list-inline-item"><a href="#">Mappa del sito</a></li>
                    <li class="list-inline-item">
                        <?php if (get_option('dettagli-link-accessibilita') != '') : ?>
                            <a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url(get_option('dettagli-link-accessibilita')); ?>" data-element="accessibility-link" title="<?php echo __('Accessibility', 'italiawp3'); ?>">
                                Dichiarazione Accessibilità
                            </a>
                        <?php else : ?>
                            <a href="#">Dichiarazione Accessibilità</a>
                        <?php endif; ?>
                    </li>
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
