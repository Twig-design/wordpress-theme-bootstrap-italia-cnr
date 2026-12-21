<?php
/*
 * Single CNR — match delle tavole Figma "Desktop/News (Articolo)" e
 * "Desktop/Evento" (Liv 1): un unico layout che copre tutte le casistiche.
 *
 * I blocchi specifici compaiono solo quando sono valorizzati i campi
 * personalizzati del post (custom field nativi di WordPress), cosi' chi
 * gestisce il sito puo' usarlo come riferimento:
 *
 *   Meta evento     : luogo_evento, data_evento        -> pin + calendario
 *   Video           : video_url                        -> player 16:9
 *   Trascrizione    : trascrizione                     -> pannello espandibile
 *   Organizzazione  : organizzato_da, referente,
 *                     modalita_accesso                 -> colonne + link
 *
 * Senza questi campi il template mostra il caso "articolo news" standard
 * (titolo, argomenti, immagine in evidenza, testo, data aggiornamento).
 */

if (is_attachment()) {
    get_header();
    get_template_part('template-parts/attachment-loop');
    get_footer();
    return;
}

get_header();

$cnr_sprite = esc_url(get_template_directory_uri()) . '/static/svg/sprites.svg';

/* Custom field: blocchi specifici dell'evento. Valorizzati nel post vincono
   sui valori dimostrativi, cosi' il template mostra sempre tutte le casistiche
   e chi gestisce il sito li sostituisce con i contenuti reali. */
$cnr_luogo_raw  = get_post_meta(get_the_ID(), 'luogo_evento', true);
$cnr_data_raw   = get_post_meta(get_the_ID(), 'data_evento', true);
$cnr_org_raw    = get_post_meta(get_the_ID(), 'organizzato_da', true);
$cnr_referente_raw = get_post_meta(get_the_ID(), 'referente', true);
$cnr_accesso_raw = get_post_meta(get_the_ID(), 'modalita_accesso', true);
$cnr_video      = get_post_meta(get_the_ID(), 'video_url', true);
$cnr_trascr     = get_post_meta(get_the_ID(), 'trascrizione', true);
$cnr_luogo      = $cnr_luogo_raw ?: 'Sala Marconi - Sede Centrale del CNR - Piazzale Aldo Moro, 7 - Roma';
$cnr_data_ev    = $cnr_data_raw ?: 'Dal 23/10/2025 ore 09.00 al 09/12/2026 ore 17.00';
$cnr_org        = $cnr_org_raw ?: "Plaea dictumst
vestplanibulum rhoncus";
$cnr_referente  = $cnr_referente_raw ?: "Plaea dictumst
vestplanibulum rhoncus";
$cnr_accesso    = $cnr_accesso_raw ?: 'registrazione / accredito';

$cnr_is_evento  = $cnr_luogo_raw || $cnr_data_raw;

// Intestazione.
$cnr_title = get_the_title() ?: 'Titolo dell’articolo. Plaea dictumst vestplanibulum rhoncus est pellentesque elit.';
$cnr_cats  = get_the_category();
$cnr_cat   = !empty($cnr_cats) ? $cnr_cats[0]->name : '';
$cnr_tags  = get_the_tags();
$cnr_terms = !empty($cnr_tags) ? array_slice($cnr_tags, 0, 4) : array();

// Notizie correlate.
$cnr_correlate = array();
$cnr_query = new WP_Query(array(
  'post_type' => 'post',
  'posts_per_page' => 6,
  'post_status' => 'publish',
  'ignore_sticky_posts' => true,
  'post__not_in' => array(get_the_ID()),
));
if ($cnr_query->have_posts()) {
  while ($cnr_query->have_posts()) {
    $cnr_query->the_post();
    $cc = get_the_category();
    $cnr_correlate[] = array(
      'title' => get_the_title(),
      'url' => get_permalink(),
      'text' => wp_trim_words(get_the_excerpt(), 25),
      'date' => get_the_date('j F Y'),
      'cat' => !empty($cc) ? $cc[0]->name : 'CATEGORIA',
      'img' => get_the_post_thumbnail_url(get_the_ID(), 'large') ?: 'https://picsum.photos/seed/nature/800/600',
    );
  }
  wp_reset_postdata();
}
if (empty($cnr_correlate)) {
  for ($i = 0; $i < 6; $i++) {
    $cnr_correlate[] = array(
      'title' => 'Titolo del contenuto editoriale',
      'url' => '#',
      'text' => 'Questo è un testo breve che riassume il contenuto della pagina di destinazione in massimo tre o quattro righe, senza troncamento.',
      'date' => 'data pubblicazione',
      'cat' => 'CATEGORIA',
      'img' => 'https://picsum.photos/seed/nature/800/600',
    );
  }
}
?>

<article class="pt-5 pb-5">
  <div class="container-xxl">
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span class="separator" aria-hidden="true">/</span></li>
        <li class="breadcrumb-item"><a href="<?php echo $cnr_is_evento ? esc_url(home_url('/eventi/')) : esc_url(home_url('/news/')); ?>"><?php echo $cnr_is_evento ? 'Eventi' : 'News'; ?></a><span class="separator" aria-hidden="true">/</span></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo $cnr_is_evento ? 'Evento' : 'Articolo'; ?></li>
      </ol>
    </nav>
  </div>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10">
        <header class="pt-5 pb-5">
          <h1 class="cnr-section-title text-primary mt-0 mb-4"><?php echo esc_html($cnr_title); ?></h1>
          <p class="lead mt-0 mb-4"><?php echo has_excerpt() ? wp_kses_post(get_the_excerpt()) : 'Abstract del video. Plaea dictumst vestplanibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut'; ?></p>

          <?php if (true) : ?>
            <!-- Casistica evento: meta luogo e date -->
            <?php if ($cnr_luogo) : ?>
              <p class="d-flex align-items-center text-info gap-2 mt-2 mb-2">
                <svg class="icon icon-sm icon-primary" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-map-marker"></use></svg>
                <?php echo esc_html($cnr_luogo); ?>
              </p>
            <?php endif; ?>
            <?php if ($cnr_data_ev) : ?>
              <p class="d-flex align-items-center text-info gap-2 mt-2 mb-2">
                <svg class="icon icon-sm icon-primary" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-calendar"></use></svg>
                <?php echo esc_html($cnr_data_ev); ?>
              </p>
            <?php endif; ?>
          <?php endif; ?>

          <div class="fw-bold small text-uppercase mt-5 mb-3">Argomenti</div>
          <div class="d-flex flex-wrap gap-2">
            <?php if ($cnr_terms) : ?>
              <?php foreach ($cnr_terms as $t) : ?>
                <span class="chip chip-warning ms-0"><span class="chip-label"><?php echo esc_html($t->name); ?></span></span>
              <?php endforeach; ?>
            <?php else : ?>
              <span class="chip chip-warning ms-0"><span class="chip-label">Categoria</span></span>
              <span class="chip chip-warning ms-0"><span class="chip-label">Categoria</span></span>
              <span class="chip chip-warning ms-0"><span class="chip-label">Categoria</span></span>
              <span class="chip chip-warning ms-0"><span class="chip-label">Categoria</span></span>
            <?php endif; ?>
          </div>
        </header>

        <?php if ($cnr_video) : ?>
          <!-- Casistica video: player 16:9 e trascrizione -->
          <div class="ratio ratio-16x9 bg-dark rounded-top mb-0 d-flex align-items-center justify-content-center">
            <a class="btn btn-outline-light rounded-circle p-3" href="<?php echo esc_url($cnr_video); ?>" aria-label="Riproduci il video">
              <svg class="icon icon-lg" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-video"></use></svg>
            </a>
          </div>
          <?php if ($cnr_trascr) : ?>
            <div class="border rounded-bottom p-3 mb-4">
              <button class="btn btn-link text-primary fw-bold p-0 d-flex align-items-center justify-content-between w-100 text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#cnr-trascrizione" aria-expanded="false" aria-controls="cnr-trascrizione">
                <span>Trascrizione</span>
                <svg class="icon icon-sm" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-arrow-down"></use></svg>
              </button>
              <div class="collapse mt-3" id="cnr-trascrizione">
                <p class="mb-0"><?php echo esc_html($cnr_trascr); ?></p>
              </div>
            </div>
          <?php endif; ?>
        <?php elseif (has_post_thumbnail()) : ?>
          <figure class="figure ratio ratio-16x9 img-full mb-4">
            <?php the_post_thumbnail('large', array('class' => 'figure-img img-fluid w-100 rounded', 'alt' => '')); ?>
          </figure>
        <?php else : ?>
          <!-- Casistica video dimostrativa (tavola News) -->
          <div class="ratio ratio-16x9 bg-dark rounded-top mb-0 d-flex align-items-center justify-content-center">
            <span class="btn btn-outline-light rounded-circle p-3" aria-hidden="true">
              <svg class="icon icon-lg" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-video"></use></svg>
            </span>
          </div>
          <?php if ($cnr_trascr) : ?>
            <div class="border rounded-bottom p-3 mb-4">
              <button class="btn btn-link text-primary fw-bold p-0 d-flex align-items-center justify-content-between w-100 text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#cnr-trascrizione" aria-expanded="false" aria-controls="cnr-trascrizione">
                <span>Trascrizione</span>
                <svg class="icon icon-sm" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-arrow-down"></use></svg>
              </button>
              <div class="collapse mt-3" id="cnr-trascrizione">
                <p class="mb-0"><?php echo esc_html($cnr_trascr); ?></p>
              </div>
            </div>
          <?php endif; ?>
        <?php endif; ?>

        <div class="cnr-article-body">
          <?php if (get_the_content()) : ?>
            <?php the_content(); ?>
          <?php else : ?>
            <p>Plaea dictumst vestplanibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus. Platea dictumst vestibulum rhoncus est pellentesque elit ullamcorper dignissim cras.</p>
          <?php endif; ?>

          <?php if (true) : ?>
            <!-- Casistica evento: organizzazione -->
            <div class="row mt-5">
              <?php if ($cnr_org) : ?>
                <div class="col-12 col-md-6 mb-3">
                  <p class="text-secondary">
                    <strong>Organizzato da:</strong><br>
                    <?php echo nl2br(esc_html($cnr_org)); ?>
                  </p>
                </div>
              <?php endif; ?>
              <?php if ($cnr_referente) : ?>
                <div class="col-12 col-md-6 mb-3">
                  <p class="text-secondary">
                    <strong>Referente organizzativo:</strong><br>
                    <?php echo nl2br(esc_html($cnr_referente)); ?>
                  </p>
                </div>
              <?php endif; ?>
            </div>
            <?php if ($cnr_accesso) : ?>
              <p class="mt-3 mb-1 text-secondary">
                <strong>Modalità di accesso:</strong><br>
                <?php echo esc_html($cnr_accesso); ?><br>
                <a href="#" class="text-accent">Iscriviti all’evento</a>
              </p>
            <?php endif; ?>
          <?php endif; ?>

          <div class="small text-uppercase mt-5 mb-1 text-secondary">Pagina aggiornata il</div>
          <time class="it-card-date text-secondary"><?php echo get_the_modified_date('j F Y'); ?></time>
        </div>
      </div>
    </div>
  </div>
</article>

<!-- Notizie correlate -->
<section class="cnr-section-dip-eventi pt-5 pb-5" aria-labelledby="cnr-correlate-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-correlate-title" class="cnr-section-title text-primary mt-0">News</h2>
        <p class="cnr-section-summary mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="it-carousel-wrapper splide it-carousel-landscape-abstract-three-cols-arrow-visible" data-bs-carousel-splide data-splide='{"height":"auto"}'>
          <div class="splide__track pt-0">
            <ul class="splide__list">
              <?php foreach ($cnr_correlate as $card) : ?>
                <li class="splide__slide lined_slide">
                  <div class="it-single-slide-wrapper h-100 p-2">
                    <article class="it-card it-card-image it-card-height-full rounded shadow-sm">
                      <div class="it-card-image-wrapper">
                        <div class="ratio ratio-16x9">
                          <figure class="figure img-full">
                            <img src="<?php echo esc_url($card['img']); ?>" alt="">
                          </figure>
                        </div>
                      </div>
                      <h3 class="it-card-title"><a href="<?php echo esc_url($card['url']); ?>"><?php echo esc_html($card['title']); ?></a></h3>
                      <div class="it-card-body">
                        <p class="it-card-text"><?php echo esc_html($card['text']); ?></p>
                      </div>
                      <footer class="it-card-footer">
                        <div class="it-card-taxonomy"><a href="#" class="it-card-category it-card-link text-info"><?php echo esc_html($card['cat']); ?></a></div>
                        <time class="it-card-date"><?php echo esc_html($card['date']); ?></time>
                      </footer>
                    </article>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-12 text-center pt-4">
        <a class="btn btn-primary" href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/news/')); ?>">Scopri tutte le news</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
