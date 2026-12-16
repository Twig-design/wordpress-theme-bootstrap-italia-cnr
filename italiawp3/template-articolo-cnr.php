<?php
/**
 * Template Name: Articolo News CNR
 * Template Post Type: post, page
 *
 * Dettaglio articolo News — tavola Figma "Desktop/News (Articolo)" (13646:6881, Liv 1).
 * Breadcrumb, titolo, abstract, argomenti, video 16:9 con trascrizione espandibile,
 * corpo dell'articolo, data aggiornamento e news correlate.
 */

get_header();

$cnr_sprite = esc_url(get_template_directory_uri()) . '/static/svg/sprites.svg';
$cnr_correlate = array();
$cnr_query = new WP_Query(array(
  'post_type' => 'post',
  'posts_per_page' => 6,
  'post_status' => 'publish',
  'ignore_sticky_posts' => true,
));
if ($cnr_query->have_posts()) {
  while ($cnr_query->have_posts()) {
    $cnr_query->the_post();
    $cats = get_the_category();
    $cnr_correlate[] = array(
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

<article class="pt-4 pb-5">
  <div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span class="separator" aria-hidden="true">/</span></li>
        <li class="breadcrumb-item"><a href="#">News</a><span class="separator" aria-hidden="true">/</span></li>
        <li class="breadcrumb-item active" aria-current="page">Articolo</li>
      </ol>
    </nav>

    <header class="mb-4">
      <h1 class="cnr-section-title text-primary mt-0">Titolo dell’articolo. Plaea dictumst vestplanibulum rhoncus est pellentesque elit.</h1>
      <p class="lead">Abstract del video. Plaea dictumst vestplanibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut</p>
      <div class="fw-bold small text-uppercase mt-4 mb-2">Argomenti</div>
      <div class="d-flex flex-wrap gap-2">
        <span class="chip chip-warning"><span class="chip-label">Categoria</span></span>
        <span class="chip chip-warning"><span class="chip-label">Categoria</span></span>
        <span class="chip chip-warning"><span class="chip-label">Categoria</span></span>
        <span class="chip chip-warning"><span class="chip-label">Categoria</span></span>
      </div>
    </header>

    <div class="ratio ratio-16x9 bg-dark rounded-top mb-0 d-flex align-items-center justify-content-center">
      <button type="button" class="btn btn-outline-light rounded-circle p-3" aria-label="Riproduci il video">
        <svg class="icon icon-lg" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-video"></use></svg>
      </button>
    </div>

    <div class="border rounded-bottom p-3 mb-4">
      <button class="btn btn-link text-primary fw-bold p-0 d-flex align-items-center justify-content-between w-100 text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#cnr-trascrizione" aria-expanded="false" aria-controls="cnr-trascrizione">
        <span>Trascrizione</span>
        <svg class="icon icon-sm" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-arrow-down"></use></svg>
      </button>
      <div class="collapse mt-3" id="cnr-trascrizione">
        <p class="mb-0">Vestibulum hendrerit ultrices nibh, sed pharetra lacus ultrices eget. Morbi et ipsum et sapien dapibus facilisis. Integer eget semper nibh. Proin enim nulla, egestas ac rutrum eget.</p>
      </div>
    </div>

    <div class="cnr-article-body">
      <p>Plaea dictumst vestplanibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus. Platea dictumst vestibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus. Platea dictumst vestibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus.</p>
      <p>Plaea dictumst vestplanibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus. Platea dictumst vestibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus.</p>

      <div class="small text-uppercase mt-4 mb-1">Pagina aggiornata il</div>
      <time class="it-card-date">23 ottobre 2023</time>
    </div>
  </div>
</article>

<!-- News correlate -->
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
