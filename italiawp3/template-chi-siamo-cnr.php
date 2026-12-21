<?php
/**
 * Template Name: Chi siamo CNR
 * Template Post Type: page
 *
 * Pagina Chi siamo — tavola Figma "Desktop/Chi siamo" (13576:4127).
 * Breadcrumb, testo istituzionale, mission con contatori in overlap,
 * card "Le sedi CNR" e blocco centrato "Il nostro statuto".
 */

get_header();

$cnr_contatori = array(
  array('num' => '131.000', 'label' => 'Progetti conclusi'),
  array('num' => '24.678', 'label' => 'Sottotitolo'),
  array('num' => '24.678', 'label' => 'Sottotitolo'),
  array('num' => '87.906', 'label' => 'Sottotitolo'),
);
?>

<!-- Breadcrumb -->
<div class="container-xxl pt-5">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span class="separator" aria-hidden="true">/</span></li>
      <li class="breadcrumb-item active" aria-current="page">Il CNR</li>
    </ol>
  </nav>
</div>

<!-- Chi siamo -->
<section class="pt-5 pb-5" aria-labelledby="cnr-chi-siamo-title">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h1 id="cnr-chi-siamo-title" class="cnr-section-title text-primary mt-0 mb-4">Chi siamo</h1>
        <p>Il Consiglio Nazionale delle Ricerche (CNR) è un Ente pubblico di ricerca nazionale con competenze multidisciplinari, vigilato dal Ministero dell'Università e della Ricerca (MUR). Fondato nel 1923, ha il compito di realizzare progetti di ricerca scientifica nei principali settori della conoscenza e di applicarne i risultati per lo sviluppo del Paese, promuovendo l'innovazione, l'internazionalizzazione del "sistema ricerca" e favorendo la competitività del sistema industriale.</p>
        <p>Ogni giorno, il CNR affronta le sfide del nostro tempo in molteplici settori: salute dell'uomo e del pianeta, ambiente ed energia, alimentazione e agricoltura sostenibile, trasporti e sistemi di produzione, ICT, nuovi materiali, sensori e aerospazio. Ma anche scienze umane e tutela del patrimonio culturale, scienze sociali, bioetica, scienze e tecnologie quantistiche, intelligenza artificiale, tecnologie abilitanti.</p>
        <p>Le attività vengono svolte attraverso un patrimonio di risorse umane di oltre 9.000 dipendenti operanti su tutto il territorio nazionale, di cui circa 7.000 impegnati in ricerca e attività di supporto alla ricerca. La rete scientifica è costituita da 88 Istituti di ricerca e da sette Dipartimenti per aree macro-tematiche. Un contributo importante arriva dalle collaborazioni, anche internazionali, con i ricercatori delle Università e delle imprese.</p>
        <p class="mb-0">Il CNR, inoltre, è il maggior Ente non universitario coinvolto nei dottorati di ricerca degli atenei italiani, con l'obiettivo di contribuire all'alta formazione dei giovani mediante percorsi caratterizzati da altissimo profilo scientifico, innovazione e qualità della ricerca.</p>
      </div>
    </div>
  </div>
</section>

<!-- La nostra mission -->
<section class="cnr-section-valorizzare-risultati bg-dark pt-5 pb-5" aria-labelledby="cnr-mission-title">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-mission-title" class="cnr-section-title text-white mt-0">La nostra mission</h2>
        <p class="cnr-section-summary text-white mt-0">Promuoviamo e coordiniamo l'integrazione e la valorizzazione della ricerca scientifica e tecnologica, con l'obiettivo di produrre nuova conoscenza e favorirne l'applicazione a beneficio della società, dell'economia e dell'ambiente. Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
      </div>
    </div>
    <div class="row hp-cards justify-content-center">
      <div class="col-12 col-xl-10">
        <div class="row hp-cards justify-content-center">
          <?php foreach ($cnr_contatori as $contatore) : ?>
            <div class="col-12 col-md-6 col-lg-3 mb-3">
              <article class="it-card it-card-banner it-card-height-full rounded shadow-sm">
                <div class="it-card-inline-content">
                  <h3 class="it-card-title it-card-title-lg text-decoration-underline text-primary"><?php echo esc_html($contatore['num']); ?></h3>
                  <div class="it-card-body"><p class="it-card-subtitle"><?php echo esc_html($contatore['label']); ?></p></div>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Le sedi CNR -->
<section class="cnr-banner-sedi pt-5 pb-5" aria-labelledby="cnr-sedi-title">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-11">
        <article class="it-card it-card-image it-card-height-full it-card-banner-media rounded-brand-lg shadow-sm bg-dark">
          <div class="row">
            <div class="col-12 col-md-6 col-lg-5">
              <h2 class="it-card-title text-white mb-3">Le sedi CNR</h2>
              <div class="it-card-body">
                <p class="it-card-text text-white mb-4">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
                <a class="btn btn-primary" href="#">Scopri le nostre sedi</a>
              </div>
            </div>
          </div>
          <img src="/wp-content/uploads/2026/12/Header_IMG_2x.jpg" class="tr-img">
        </article>
      </div>
    </div>
  </div>
</section>

<!-- Il nostro statuto -->
<section class="pb-5" aria-labelledby="cnr-statuto-title">
  <div class="container">
    <div class="row">
      <div class="col-12 text-center">
        <h2 id="cnr-statuto-title" class="cnr-section-title text-primary mt-0">Il nostro statuto</h2>
        <p class="mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
        <a class="btn btn-primary mt-3" href="#">Vai allo statuto completo</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
