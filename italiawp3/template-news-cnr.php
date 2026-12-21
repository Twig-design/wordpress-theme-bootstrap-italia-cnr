<?php
/**
 * Template Name: News CNR
 * Template Post Type: page
 *
 * Archivio News — tavola Figma "Desktop/News" (13621:61532, Liv 1).
 * News in evidenza con carosello di card inline, filtri (data, area tematica,
 * dipartimento) e chip categoria, griglia 3 colonne, paginazione e CTA finale.
 */

get_header();

$cnr_sprite = esc_url(get_template_directory_uri()) . '/static/svg/sprites.svg';

// News in evidenza: ultimi 3 articoli.
$cnr_evidenza_query = new WP_Query(array(
  'post_type' => 'post',
  'posts_per_page' => 3,
  'post_status' => 'publish',
  'ignore_sticky_posts' => true,
));
$cnr_evidenza = array();
if ($cnr_evidenza_query->have_posts()) {
  while ($cnr_evidenza_query->have_posts()) {
    $cnr_evidenza_query->the_post();
    $cats = get_the_category();
    $cnr_evidenza[] = array(
      'title' => get_the_title(),
      'url' => get_permalink(),
      'text' => wp_trim_words(get_the_excerpt(), 25),
      'date' => get_the_date('j F Y'),
      'cat' => !empty($cats) ? $cats[0]->name : 'CATEGORIA',
      'img' => get_the_post_thumbnail_url(get_the_ID(), 'large') ?: 'https://picsum.photos/seed/nature/800/600',
    );
  }
  wp_reset_postdata();
}
if (empty($cnr_evidenza)) {
  for ($i = 0; $i < 3; $i++) {
    $cnr_evidenza[] = array(
      'title' => 'Titolo del contenuto editoriale',
      'url' => '#',
      'text' => 'Questo è un testo breve che riassume il contenuto della pagina di destinazione in massimo tre o quattro righe, senza troncamento.',
      'date' => 'data pubblicazione',
      'cat' => 'CATEGORIA',
      'img' => 'https://picsum.photos/seed/nature/800/600',
    );
  }
}

// Tutte le news: griglia paginata.
$paged = max(1, get_query_var('paged') ?: 1);
$news_query = new WP_Query(array(
  'post_type' => 'post',
  'posts_per_page' => 9,
  'paged' => $paged,
  'post_status' => 'publish',
  'ignore_sticky_posts' => true,
));
$cnr_cards = array();
if ($news_query->have_posts()) {
  while ($news_query->have_posts()) {
    $news_query->the_post();
    $cats = get_the_category();
    $cnr_cards[] = array(
      'title' => get_the_title(),
      'url' => get_permalink(),
      'text' => wp_trim_words(get_the_excerpt(), 25),
      'author' => get_the_author(),
      'date' => get_the_date('j F Y'),
      'cat' => !empty($cats) ? $cats[0]->name : 'CATEGORIA',
      'img' => get_the_post_thumbnail_url(get_the_ID(), 'large') ?: 'https://picsum.photos/seed/nature/800/600',
    );
  }
}
wp_reset_postdata();
if (empty($cnr_cards)) {
  for ($i = 0; $i < 9; $i++) {
    $cnr_cards[] = array(
      'title' => 'Titolo del contenuto editoriale',
      'url' => '#',
      'text' => 'Questo è un testo breve che riassume il contenuto della pagina di destinazione in massimo tre o quattro righe, senza troncamento.',
      'author' => 'Nome Cognome',
      'date' => 'data pubblicazione',
      'cat' => 'CATEGORIA',
      'img' => 'https://picsum.photos/seed/nature/800/600',
    );
  }
}

$cnr_categorie = array('Category', 'Category', 'Category', 'Category', 'Category', 'Category', 'Category');
?>

<!-- Breadcrumb -->
<div class="container-xxl pt-5">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span class="separator" aria-hidden="true">/</span></li>
      <li class="breadcrumb-item active" aria-current="page">News</li>
    </ol>
  </nav>
</div>

<!-- News in evidenza -->
<section class="pt-5 pb-5" aria-labelledby="cnr-news-evidenza-title">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h1 id="cnr-news-evidenza-title" class="cnr-section-title text-primary mt-0">News in evidenza</h1>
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

<!-- Tutte le news -->
<section class="pt-5 pb-5" aria-labelledby="cnr-tutte-news-title">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-tutte-news-title" class="cnr-section-title text-primary mt-0">Tutte le news</h2>
      </div>
    </div>
    <form class="row g-3 mb-3" method="get" action="<?php echo esc_url(get_permalink()); ?>">
      <div class="col-12 col-md-2">
        <label class="form-label fw-bold text-info" for="cnr-news-date">Data di pubblicazione</label>
        <input type="date" class="form-control" id="cnr-news-date" name="data" placeholder="gg / mm / aa">
      </div>
      <div class="col-12 col-md-4">
        <label class="form-label fw-bold text-info" for="cnr-news-area">Aree tematiche</label>
        <select class="form-select" id="cnr-news-area" name="area">
          <option value="">Seleziona area tematica</option>
          <?php foreach (array('Società', 'Salute', 'Cultura', 'Ambiente', 'Innovazione') as $area) : ?>
            <option value="<?php echo esc_attr(strtolower($area)); ?>"><?php echo esc_html($area); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12 col-md-4">
        <label class="form-label fw-bold text-info" for="cnr-news-dip">Dipartimento</label>
        <select class="form-select" id="cnr-news-dip" name="dipartimento">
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
      <?php foreach ($cnr_cards as $card) : ?>
        <div class="col-12 col-md-6 col-lg-4 mt-4 mb-4">
          <article class="it-card it-card-image it-card-height-full rounded shadow-sm">
            <div class="it-card-image-wrapper">
              <div class="ratio ratio-16x9">
                <figure class="figure img-full">
                  <img src="<?php echo esc_url($card['img']); ?>" alt="<?php echo esc_attr($card['title']); ?>">
                </figure>
              </div>
            </div>
            <h3 class="it-card-title"><a href="<?php echo esc_url($card['url']); ?>"><?php echo esc_html($card['title']); ?></a></h3>
            <div class="it-card-body">
              <p class="it-card-text"><?php echo esc_html($card['text']); ?></p>
            </div>
            <footer class="it-card-footer">
              <div class="it-card-taxonomy">
                <a href="#" class="it-card-category it-card-link text-info"><?php echo esc_html($card['cat']); ?></a>
              </div>
              <time class="it-card-date"><?php echo esc_html($card['date']); ?></time>
            </footer>
          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <nav class="d-flex justify-content-center pt-5" aria-label="Paginazione news">
      <?php
      if ($news_query->max_num_pages > 1) {
        echo paginate_links(array(
          'total' => $news_query->max_num_pages,
          'current' => $paged,
          'type' => 'list',
          'prev_text' => '<svg class="icon icon-sm" aria-hidden="true"><use href="' . $cnr_sprite . '#it-chevron-left"></use></svg><span class="visually-hidden">Precedente</span>',
          'next_text' => '<svg class="icon icon-sm" aria-hidden="true"><use href="' . $cnr_sprite . '#it-chevron-right"></use></svg><span class="visually-hidden">Successiva</span>',
        ));
      } else {
        ?>
        <ul class="pagination mb-0">
          <li class="page-item disabled"><a class="page-link" href="#" aria-label="Precedente"><svg class="icon icon-sm" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-chevron-left"></use></svg></a></li>
          <li class="page-item active"><a class="page-link" href="#" aria-current="page">1</a></li>
          <li class="page-item"><a class="page-link" href="#">2</a></li>
          <li class="page-item"><a class="page-link" href="#">3</a></li>
          <li class="page-item"><a class="page-link" href="#" aria-label="Successiva"><svg class="icon icon-sm" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-chevron-right"></use></svg></a></li>
        </ul>
        <?php
      }
      ?>
    </nav>
  </div>
</section>

<!-- CTA condivisione news -->
<section class="cnr-section-dip-eventi pt-5 pb-5" aria-labelledby="cnr-condividi-news-title">
  <div class="container">
    <div class="row">
      <div class="col-12 text-center">
        <h2 id="cnr-condividi-news-title" class="cnr-section-title text-primary mt-0 mb-3">Hai una news da condividere?</h2>
        <p class="mx-auto mt-0 mb-0" style="max-width:60rem">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
        <a class="btn btn-primary mt-5" href="#">Vai alla pagina dedicata</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
