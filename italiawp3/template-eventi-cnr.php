<?php
/**
 * Template Name: Eventi CNR
 * Template Post Type: page
 *
 * Archivio Eventi — tavola Figma "Desktop/Eventi" (13610:88286, Liv 1).
 * Eventi in evidenza con carosello di card inline, filtri (data, area tematica,
 * dipartimento) e chip categoria, griglia 3 colonne, paginazione e CTA finale.
 */

get_header();

$cnr_sprite = esc_url(get_template_directory_uri()) . '/static/svg/sprites.svg';

$cnr_evidenza = array();
$cnr_eventi = array();
for ($i = 0; $i < 3; $i++) {
  $cnr_evidenza[] = array(
    'title' => 'Titolo del contenuto editoriale',
    'periodo' => 'Periodo dell’evento',
    'url' => '#',
    'text' => 'Questo è un testo breve che riassume il contenuto della pagina di destinazione in massimo tre o quattro righe, senza troncamento.',
    'date' => 'data pubblicazione',
    'cat' => 'CATEGORIA',
    'img' => 'https://picsum.photos/seed/nature/800/600',
  );
}
for ($i = 0; $i < 9; $i++) {
  $cnr_eventi[] = array(
    'title' => 'Titolo dell’evento',
    'periodo' => 'Periodo dell’evento',
    'url' => '#',
    'text' => 'Questo è un testo breve che riassume il contenuto della pagina di destinazione in massimo tre o quattro righe, senza troncamento.',
    'date' => 'data pubblicazione',
    'cat' => 'CATEGORIA',
    'img' => 'https://picsum.photos/seed/nature/800/600',
  );
}
$cnr_categorie = array('Category', 'Category', 'Category', 'Category', 'Category', 'Category', 'Category');
?>

<!-- Breadcrumb -->
<div class="container-xxl pt-5">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span class="separator" aria-hidden="true">/</span></li>
      <li class="breadcrumb-item active" aria-current="page">Eventi</li>
    </ol>
  </nav>
</div>

<!-- Eventi in evidenza -->
<section class="pt-5 pb-5" aria-labelledby="cnr-eventi-evidenza-title">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h1 id="cnr-eventi-evidenza-title" class="cnr-section-title text-primary mt-0">Eventi in evidenza</h1>
        <p class="cnr-section-summary mt-0">Plaea dictumst vestplanibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut</p>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="it-carousel-wrapper it-carousel-landscape-abstract-arrow-visible cnr-carousel-inline splide" data-bs-carousel-splide>
          <div class="splide__track">
            <ul class="splide__list">
              <?php foreach ($cnr_evidenza as $card) : ?>
                <li class="splide__slide">
                  <div class="it-single-slide-wrapper p-2">
                    <article class="it-card it-card-inline it-card-inline-rounded it-card-image shadow-sm">
                      <div class="it-card-inline-content">
                        <h2 class="it-card-title it-card-title-lg no_toc">
                          <a href="<?php echo esc_url($card['url']); ?>"><?php echo esc_html($card['title']); ?></a>
                        </h2>
                        <div class="it-card-body">
                          <p class="it-card-subtitle"><?php echo esc_html($card['periodo']); ?></p>
                          <p class="it-card-text"><?php echo esc_html($card['text']); ?></p>
                        </div>
                        <footer class="it-card-footer">
                          <div class="it-card-taxonomy">
                            <a href="#" class="it-card-category it-card-link text-info"><?php echo esc_html($card['cat']); ?></a>
                          </div>
                          <time class="it-card-date"><?php echo esc_html($card['date']); ?></time>
                        </footer>
                      </div>
                      <div class="it-card-image-wrapper">
                        <div class="ratio ratio-16x9">
                          <figure class="figure img-full">
                            <img src="<?php echo esc_url($card['img']); ?>" alt="">
                          </figure>
                        </div>
                      </div>
                    </article>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Tutti gli eventi -->
<section class="pt-5 pb-5" aria-labelledby="cnr-tutti-eventi-title">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-tutti-eventi-title" class="cnr-section-title text-primary mt-0">Tutti gli eventi</h2>
      </div>
    </div>
    <form class="row g-3 mb-3" method="get" action="<?php echo esc_url(get_permalink()); ?>">
      <div class="col-12 col-md-2">
        <label class="form-label fw-bold text-info" for="cnr-eventi-date">Data dell’evento</label>
        <input type="date" class="form-control" id="cnr-eventi-date" name="data" placeholder="gg / mm / aa">
      </div>
      <div class="col-12 col-md-4">
        <label class="form-label fw-bold text-info" for="cnr-eventi-area">Aree tematiche</label>
        <select class="form-select" id="cnr-eventi-area" name="area">
          <option value="">Seleziona area tematica</option>
          <?php foreach (array('Società', 'Salute', 'Cultura', 'Ambiente', 'Innovazione') as $area) : ?>
            <option value="<?php echo esc_attr(strtolower($area)); ?>"><?php echo esc_html($area); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12 col-md-4">
        <label class="form-label fw-bold text-info" for="cnr-eventi-dip">Dipartimento</label>
        <select class="form-select" id="cnr-eventi-dip" name="dipartimento">
          <option value="">Seleziona dipartimento</option>
          <?php foreach (array('Scienze biomediche', 'Terra e Ambiente', 'Fisica e matematica', 'Bio e agroalimentare') as $dip) : ?>
            <option value="<?php echo esc_attr(sanitize_title($dip)); ?>"><?php echo esc_html($dip); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </form>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
      <button type="button" class="chip chip-primary chip-pointer active ms-0"><span class="chip-label">Tutte</span></button>
      <?php foreach ($cnr_categorie as $cat) : ?>
        <button type="button" class="chip chip-primary chip-pointer ms-0"><span class="chip-label"><?php echo esc_html($cat); ?></span></button>
      <?php endforeach; ?>
    </div>

    <div class="row">
      <?php foreach ($cnr_eventi as $ev) : ?>
        <div class="col-12 col-md-6 col-lg-4 mt-4 mb-4">
          <article class="it-card it-card-image it-card-height-full rounded shadow-sm">
            <div class="it-card-image-wrapper">
              <div class="ratio ratio-16x9">
                <figure class="figure img-full">
                  <img src="<?php echo esc_url($ev['img']); ?>" alt="<?php echo esc_attr($ev['title']); ?>">
                </figure>
              </div>
            </div>
            <h3 class="it-card-title"><a href="<?php echo esc_url($ev['url']); ?>"><?php echo esc_html($ev['title']); ?></a></h3>
            <div class="it-card-body">
              <p class="it-card-subtitle"><?php echo esc_html($ev['periodo']); ?></p>
              <p class="it-card-text"><?php echo esc_html($ev['text']); ?></p>
            </div>
            <footer class="it-card-footer">
              <div class="it-card-taxonomy">
                <a href="#" class="it-card-category it-card-link text-info"><?php echo esc_html($ev['cat']); ?></a>
              </div>
              <time class="it-card-date"><?php echo esc_html($ev['date']); ?></time>
            </footer>
          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <nav class="d-flex justify-content-center pt-5" aria-label="Paginazione eventi">
      <ul class="pagination mb-0">
        <li class="page-item disabled"><a class="page-link" href="#" aria-label="Precedente"><svg class="icon icon-sm" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-chevron-left"></use></svg></a></li>
        <li class="page-item active"><a class="page-link" href="#" aria-current="page">1</a></li>
        <li class="page-item"><a class="page-link" href="#">2</a></li>
        <li class="page-item"><a class="page-link" href="#">3</a></li>
        <li class="page-item"><a class="page-link" href="#" aria-label="Successiva"><svg class="icon icon-sm" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-chevron-right"></use></svg></a></li>
      </ul>
    </nav>
  </div>
</section>

<!-- CTA condivisione evento -->
<section class="cnr-section-dip-eventi pt-5 pb-5" aria-labelledby="cnr-condividi-evento-title">
  <div class="container">
    <div class="row">
      <div class="col-12 text-center">
        <h2 id="cnr-condividi-evento-title" class="cnr-section-title text-primary mt-0 mb-3">Hai un evento da condividere?</h2>
        <p class="mx-auto mt-0 mb-0" style="max-width:60rem">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
        <a class="btn btn-primary mt-5" href="#">Vai alla pagina dedicata</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
