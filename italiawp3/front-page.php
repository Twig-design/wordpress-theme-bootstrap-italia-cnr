<?php
/*
 * Homepage del tema CNR: carica sempre template-home-cnr.php.
 * In WordPress front-page.php ha la precedenza su qualsiasi template pagina;
 * caricandolo direttamente non dipendiamo dal meta _wp_page_template della
 * pagina iniziale (che in Gutenberg puo' risultare bloccato o non valido).
 */
get_template_part('template-home-cnr');
