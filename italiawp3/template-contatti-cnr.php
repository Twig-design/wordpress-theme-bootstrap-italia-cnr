<?php
/**
 * Template Name: Contatti CNR
 * Template Post Type: page
 *
 * Pagina Contatti — tavola Figma "Desktop/Contatti" (13961:84989, Liv 1).
 * Recapiti istituzionali, card URP, Strutture del CNR con accordion
 * (dipartimenti, istituti, Direzione Centrale) e contatti staff web.
 */

get_header();

$cnr_strutture = array(
  array(
    'id' => 'dipartimenti',
    'titolo' => 'I dipartimenti',
    'header' => 'Dipartimenti',
    'voci' => array(
      'Scienze del sistema terra e tecnologie per l\'ambiente',
      'Scienze bio-agroalimentari',
      'Scienze chimiche e tecnologie dei materiali',
      'Scienze fisiche e tecnologie della materia',
      'Scienze biomediche',
      'Ingegneria, ICT e tecnologie per l\'energia e i trasporti',
      'Scienze umane e sociali, patrimonio culturale',
    ),
  ),
  array(
    'id' => 'istituti',
    'titolo' => 'Gli istituti',
    'header' => 'Istituti',
    'voci' => array(
      'Istituto degli Endotipi in Oncologia, Metabolismo e Immunologia "G. Salvatore" (IEOMI)',
      'Istituto dei materiali per l\'elettronica ed il magnetismo (IMEM)',
      'Istituto di analisi dei sistemi ed informatica "Antonio Ruberti" (IASI)',
      'Istituto di Biochimica e Biologia Cellulare (IBBC)',
      'Istituto di biofisica (IBF)',
      'Istituto di Bioimmagini e Sistemi Biologici Complessi (IBSBC)',
      'Istituto di biologia e biotecnologia agraria (IBBA)',
    ),
  ),
  array(
    'id' => 'uffici',
    'titolo' => 'Direzione Centrale Servizi per la Ricerca',
    'header' => 'Uffici e Unità',
    'intro' => 'Dirigente: Annalisa Gabrielli',
    'voci' => array(
      'Ufficio Facility Management',
      'Ufficio Gare beni, servizi e lavori',
      'Ufficio Grant e Infrastrutture di Ricerca',
      'Ufficio Patrimonio Edilizio',
      'Unità Accordi e Contratti per Attività di Ricerca',
      'Unità Accordi programmatici e Partnership Istituzionali',
      'Unità Pianificazione, Programmazione e Biblioteca Centrale',
    ),
  ),
);
?>

<!-- Breadcrumb -->
<div class="container-xxl pt-5">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span class="separator" aria-hidden="true">/</span></li>
      <li class="breadcrumb-item active" aria-current="page">Contatti</li>
    </ol>
  </nav>
</div>

<!-- Recapiti -->
<section class="pt-5 pb-5" aria-labelledby="cnr-contatti-title">
  <div class="container text-center">
    <h1 id="cnr-contatti-title" class="cnr-section-title text-primary mt-0 mb-4">Contatti</h1>
    <p class="mb-4">
      Consiglio Nazionale delle Ricerche<br>
      Piazzale Aldo Moro, 7 - 00185, Roma, Italia<br>
      Tel: <a href="tel:+390649931">+39 06 49931</a> - Fax: +39 06 4461954
    </p>
    <p class="mb-0">
      Indirizzo PEC istituzionale: <a href="mailto:protocollo-ammcen@pec.cnr.it">protocollo-ammcen@pec.cnr.it</a><br>
      Partita IVA: 02118311006 - Codice Fiscale: 80054330586
    </p>
  </div>
</section>

<!-- Card URP -->
<section class="pb-5">
  <div class="container">
    <article class="it-card it-card-height-full rounded-brand-lg shadow-sm bg-dark cnr-card-orizzontale text-center">
      <h2 class="it-card-title text-white mb-3">Unità Relazionali con il Pubblici</h2>
      <p class="it-card-text text-white mt-0 mb-0">L'Unità Relazioni con il Pubblico raccoglie tutti i suggerimenti, reclami, elogi e quesiti inoltrati.</p>
      <a class="btn btn-primary mt-5" href="#">Suggerimenti, reclami, elogi, quesiti</a>
    </article>
  </div>
</section>

<!-- Strutture del CNR -->
<section class="pt-5 pb-5" aria-labelledby="cnr-strutture-title">
  <div class="container">
    <h2 id="cnr-strutture-title" class="cnr-section-title text-primary text-center mt-0 mb-3">Strutture del CNR</h2>

    <?php foreach ($cnr_strutture as $gruppo) : ?>
      <div class="mb-5">
        <h3 class="h4 text-primary text-center mb-2"><?php echo esc_html($gruppo['titolo']); ?></h3>
        <p class="text-center mb-4 mt-0">Vestibulum hendrerit ultrices nibh, sed pharetra lacus ultrices eget.</p>
        <div class="accordion" id="cnr-accordion-<?php echo esc_attr($gruppo['id']); ?>">
          <div class="accordion-item">
            <h4 class="accordion-header no_toc" id="cnr-heading-<?php echo esc_attr($gruppo['id']); ?>-0">
              <button class="accordion-button bg-primary text-white" type="button" data-bs-toggle="collapse" data-bs-target="#cnr-collapse-<?php echo esc_attr($gruppo['id']); ?>-0" aria-expanded="true" aria-controls="cnr-collapse-<?php echo esc_attr($gruppo['id']); ?>-0">
                <?php echo esc_html($gruppo['header']); ?>
              </button>
            </h4>
            <div id="cnr-collapse-<?php echo esc_attr($gruppo['id']); ?>-0" class="accordion-collapse collapse show" role="region" aria-labelledby="cnr-heading-<?php echo esc_attr($gruppo['id']); ?>-0">
              <div class="accordion-body">
                <?php if (!empty($gruppo['intro'])) : ?>
                  <p class="fw-bold"><?php echo esc_html($gruppo['intro']); ?></p>
                  <p>Informazioni<br>Piazzale Aldo Moro, 7 - 00185 Roma (RM)<br>Tel: 06 4993 2020<br>Email: <a href="mailto:direzione.ricerca@cnr.it">direzione.ricerca@cnr.it</a></p>
                <?php else : ?>
                  <p class="mb-0">Vestibulum hendrerit ultrices nibh, sed pharetra lacus ultrices eget. Morbi et ipsum et sapien dapibus facilisis. Integer eget semper nibh. Proin enim nulla, egestas ac rutrum eget, ullamcorper nec turpis.</p>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <?php foreach ($gruppo['voci'] as $idx => $voce) : ?>
            <div class="accordion-item">
              <h4 class="accordion-header no_toc" id="cnr-heading-<?php echo esc_attr($gruppo['id']); ?>-<?php echo $idx + 1; ?>">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cnr-collapse-<?php echo esc_attr($gruppo['id']); ?>-<?php echo $idx + 1; ?>" aria-expanded="false" aria-controls="cnr-collapse-<?php echo esc_attr($gruppo['id']); ?>-<?php echo $idx + 1; ?>">
                  <?php echo esc_html($voce); ?>
                </button>
              </h4>
              <div id="cnr-collapse-<?php echo esc_attr($gruppo['id']); ?>-<?php echo $idx + 1; ?>" class="accordion-collapse collapse" role="region" aria-labelledby="cnr-heading-<?php echo esc_attr($gruppo['id']); ?>-<?php echo $idx + 1; ?>">
                <div class="accordion-body">
                  <p class="mb-0">Vestibulum hendrerit ultrices nibh, sed pharetra lacus ultrices eget. Morbi et ipsum et sapien dapibus facilisis. Integer eget semper nibh. Proin enim nulla, egestas ac rutrum eget, ullamcorper nec turpis.</p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Card URP (seconda occorrenza come da tavola) -->
<section class="pb-5">
  <div class="container">
    <article class="it-card it-card-height-full rounded-brand-lg shadow-sm bg-dark cnr-card-orizzontale text-center">
      <h2 class="it-card-title text-white mb-3">Unità Relazionali con il Pubblici</h2>
      <p class="it-card-text text-white mt-0 mb-0">L'Unità Relazioni con il Pubblico raccoglie tutti i suggerimenti, reclami, elogi e quesiti inoltrati.</p>
      <a class="btn btn-primary mt-5" href="#">Suggerimenti, reclami, elogi, quesiti</a>
    </article>
  </div>
</section>

<!-- Staff web -->
<section class="pt-5 pb-5">
  <div class="container text-center">
    <h2 class="cnr-section-title text-primary mt-0">Comunicare con lo Staff di WWW.CNR.IT su cose legate al sito web</h2>
    <p class="mx-auto" style="max-width:50rem">
      <a href="mailto:comunicazioni-portale@cnr.it" class="fw-bold">comunicazioni-portale@cnr.it</a><br>
      Indirizzo e-mail da utilizzare per comunicazioni relative ai contenuti del sito web.<br><br>
      <a href="mailto:web@cnr.it" class="fw-bold">web@cnr.it</a><br>
      Indirizzo e-mail da utilizzare per comunicazioni tecniche sul funzionamento del sito.
    </p>
  </div>
</section>

<?php
get_footer();
