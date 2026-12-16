<?php
/**
 * Template Name: Eventi CNR
 * Template Post Type: page
 *
 * Archivio Eventi — tavola Figma "Eventi" (CNR.UXD.026).
 * Hero, filtri chip, conteggio risultati, ordinamento, griglia 3 colonne di card
 * evento con categoria, data/orario, luogo e paginazione.
 */

get_header();

$cnr_eventi = array();
for ($i = 0; $i < 6; $i++) {
  $cnr_eventi[] = array(
    'tipologia' => 'Convegno',
    'quando' => '12/03/2025 10:00–12:00',
    'dove' => 'Roma, Via dei Giubbonari, 21',
    'title' => 'Titolo del contenuto editoriale',
    'url' => '#',
    'text' => 'Questo è un testo breve che riassume il contenuto della pagina di destinazione in massimo tre o quattro righe, senza troncamento.',
    'cat' => 'CATEGORIA',
    'date' => '22 aprile ' . date('Y'),
  );
}
$cnr_categorie = array('Convegni', 'Congressi', 'Mostre', 'Seminari');
?>

<!-- Hero Eventi -->
<section class="cnr-hero cnr-hero-page bg-dark pt-5 pb-5" aria-labelledby="cnr-eventi-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12 col-lg-8">
        <p class="text-white-50 mb-2">Sezione</p>
        <h1 id="cnr-eventi-title" class="cnr-hero-title text-white mt-0">Eventi</h1>
        <p class="cnr-hero-summary text-white mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
      </div>
    </div>
  </div>
</section>

<!-- Breadcrumb -->
<div class="container-xxl pt-4">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span class="separator" aria-hidden="true">/</span></li>
      <li class="breadcrumb-item active" aria-current="page">Eventi</li>
    </ol>
  </nav>
</div>

<!-- Filtri e risultati -->
<section class="pt-4 pb-5" aria-label="Elenco eventi">
  <div class="container-xxl">
    <div class="row align-items-center mb-4">
      <div class="col-12 col-lg-8 mb-3 mb-lg-0">
        <div class="d-flex flex-wrap align-items-center gap-2">
          <span class="fw-bold me-2">Categoria Argomento</span>
          <button type="button" class="chip chip-primary"><span class="chip-label">Tutte</span></button>
          <?php foreach ($cnr_categorie as $cat) : ?>
            <button type="button" class="chip"><span class="chip-label"><?php echo esc_html($cat); ?></span></button>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-12 col-lg-4 text-lg-end">
        <span class="fw-bold me-3">305 Risultati</span>
        <label class="visually-hidden" for="cnr-eventi-sort">Ordina per</label>
        <select id="cnr-eventi-sort" class="form-select d-inline-block w-auto">
          <option value="date">Ordina per: Più recenti</option>
          <option value="title">Ordina per: Titolo</option>
        </select>
      </div>
    </div>

    <div class="row">
      <?php foreach ($cnr_eventi as $ev) : ?>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <article class="it-card it-card-height-full rounded shadow-sm">
            <div class="it-card-body">
              <span class="chip chip-primary mb-3"><span class="chip-label"><?php echo esc_html($ev['tipologia']); ?></span></span>
              <p class="it-card-subtitle d-flex align-items-center gap-2 mt-0">
                <svg class="icon icon-sm icon-primary" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-calendar"></use></svg>
                <?php echo esc_html($ev['quando']); ?>
              </p>
              <p class="it-card-text d-flex align-items-center gap-2">
                <svg class="icon icon-sm icon-primary" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-pin"></use></svg>
                <?php echo esc_html($ev['dove']); ?>
              </p>
            </div>
            <h3 class="it-card-title"><a href="<?php echo esc_url($ev['url']); ?>"><?php echo esc_html($ev['title']); ?></a></h3>
            <div class="it-card-body">
              <p class="it-card-text"><?php echo esc_html($ev['text']); ?></p>
            </div>
            <footer class="it-card-footer">
              <div class="it-card-taxonomy">
                <a href="#" class="it-card-category it-card-link"><?php echo esc_html($ev['cat']); ?></a>
              </div>
              <time class="it-card-date"><?php echo esc_html($ev['date']); ?></time>
            </footer>
          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <nav class="d-flex justify-content-center pt-4" aria-label="Paginazione eventi">
      <ul class="pagination mb-0">
        <li class="page-item disabled"><a class="page-link" href="#" aria-label="Precedente"><svg class="icon icon-sm" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-chevron-left"></use></svg></a></li>
        <li class="page-item active"><a class="page-link" href="#" aria-current="page">1</a></li>
        <li class="page-item"><a class="page-link" href="#">2</a></li>
        <li class="page-item"><a class="page-link" href="#">3</a></li>
        <li class="page-item"><a class="page-link" href="#" aria-label="Successiva"><svg class="icon icon-sm" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-chevron-right"></use></svg></a></li>
      </ul>
    </nav>
  </div>
</section>

<?php
get_footer();
