<?php
/**
 * Template Name: Evento CNR
 * Template Post Type: post, page
 *
 * Dettaglio Evento — tavola Figma "Desktop/Evento" (13576:32846, Liv 1).
 * Titolo, abstract, luogo e date con icone, argomenti, testo con immagine,
 * organizzatore/referente, modalità di accesso e news correlate.
 */

get_header();

$cnr_sprite = esc_url(get_template_directory_uri()) . '/static/svg/sprites.svg';
$cnr_correlate = array();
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
?>

<article class="pt-4 pb-5">
  <div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span class="separator" aria-hidden="true">/</span></li>
        <li class="breadcrumb-item"><a href="#">Eventi</a><span class="separator" aria-hidden="true">/</span></li>
        <li class="breadcrumb-item active" aria-current="page">Evento</li>
      </ol>
    </nav>

    <header class="mb-4">
      <h1 class="cnr-section-title text-primary mt-0">Titolo dell’articolo. Plaea dictumst vestplanibulum rhoncus est pellentesque elit.</h1>
      <p class="lead">Abstract del video. Plaea dictumst vestplanibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut</p>
      <p class="d-flex align-items-center gap-2 mt-4 mb-2">
        <svg class="icon icon-sm icon-primary" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-pin"></use></svg>
        Sala Marconi - Sede Centrale del CNR - Piazzale Aldo Moro, 7 - Roma
      </p>
      <p class="d-flex align-items-center gap-2 mb-4">
        <svg class="icon icon-sm icon-primary" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-calendar"></use></svg>
        Dal 23/10/2025 ore 09.00 al 09/12/2026 ore 17.00
      </p>
      <div class="fw-bold small text-uppercase mb-2">Argomenti</div>
      <div class="d-flex flex-wrap gap-2">
        <span class="chip chip-warning"><span class="chip-label">Categoria</span></span>
        <span class="chip chip-warning"><span class="chip-label">Categoria</span></span>
        <span class="chip chip-warning"><span class="chip-label">Categoria</span></span>
        <span class="chip chip-warning"><span class="chip-label">Categoria</span></span>
      </div>
    </header>

    <div class="cnr-article-body">
      <p>Plaea dictumst vestplanibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus. Platea dictumst vestibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus. Platea dictumst vestibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus.</p>

      <figure class="figure my-4 mx-auto d-block" style="max-width:36rem">
        <img src="https://picsum.photos/seed/nature/800/600" class="figure-img img-fluid w-100 cnr-img-rounded" alt="">
      </figure>

      <p>Plaea dictumst vestplanibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus. Platea dictumst vestibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus. Platea dictumst vestibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus.</p>

      <div class="row mt-4">
        <div class="col-12 col-md-6 mb-3">
          <strong>Organizzato da:</strong><br>
          Plaea dictumst<br>
          vestplanibulum rhoncus
        </div>
        <div class="col-12 col-md-6 mb-3">
          <strong>Referente organizzativo:</strong><br>
          Plaea dictumst<br>
          vestplanibulum rhoncus
        </div>
      </div>

      <p class="mt-3 mb-1"><strong>Modalità di accesso:</strong> registrazione / accredito</p>
      <p><a href="#" class="text-accent fw-bold">Iscriviti all’evento</a></p>

      <div class="small text-uppercase mt-4 mb-1">Pagina aggiornata il</div>
      <time class="it-card-date">23 ottobre 2023</time>
    </div>
  </div>
</article>

<!-- News correlate -->
<section class="cnr-section-dip-eventi pt-5 pb-5" aria-labelledby="cnr-evento-news-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-evento-news-title" class="cnr-section-title text-primary mt-0">News</h2>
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
                        <div class="it-card-taxonomy">
                          <a href="#" class="it-card-category it-card-link"><?php echo esc_html($card['cat']); ?></a>
                        </div>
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
        <a class="btn btn-primary" href="#">Scopri tutte le news</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
