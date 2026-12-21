<?php
/**
 * Template Name: Home CNR
 * Template Post Type: page
 *
 * Homepage CNR allineata alla tavola Figma "Desktop/HomePage" (CNR.UXD.026).
 * Le sezioni usano la libreria bootstrap-italia-cnr per le card; gli sfondi
 * di sezione (hero, news, impatto, portali, banner 5x1000) sono gestiti da
 * static/css/cnr-sections.css. Contenuti editoriali da WP_Query dove possibile;
 * i testi statici di base vengono dai mockup e vanno sostituiti dai contenuti reali.
 */

get_header();

$cnr_logo = get_stylesheet_directory_uri() . '/images/stemma-default.png';
$custom_logo_id = get_theme_mod('custom_logo');
if (has_custom_logo()) {
  $src = wp_get_attachment_image_src($custom_logo_id, 'full');
  if ($src) { $cnr_logo = esc_url($src[0]); }
}

// Ultime news per il carosello progetti (variante con fallback statici).
$cnr_news = new WP_Query(array(
  'post_type' => 'post',
  'posts_per_page' => 6,
  'post_status' => 'publish',
  'ignore_sticky_posts' => true,
));
$cnr_cards = array();
if ($cnr_news->have_posts()) {
  while ($cnr_news->have_posts()) {
    $cnr_news->the_post();
    $cats = get_the_category();
    $cnr_cards[] = array(
      'title' => get_the_title(),
      'url' => get_permalink(),
      'text' => wp_trim_words(get_the_excerpt(), 25),
      'author' => get_the_author(),
      'date' => get_the_date('j F Y'),
      'cat' => !empty($cats) ? $cats[0]->name : __('News', 'italiawp3'),
      'img' => get_the_post_thumbnail_url(get_the_ID(), 'large') ?: '',
    );
  }
  wp_reset_postdata();
}
if (empty($cnr_cards)) {
  for ($i = 0; $i < 3; $i++) {
    $cnr_cards[] = array(
      'title' => 'Titolo del contenuto editoriale',
      'url' => '#',
      'text' => "Questo è un testo breve che riassume il contenuto della pagina di destinazione in massimo tre o quattro righe, senza troncamento.",
      'author' => 'Nome Cognome',
      'date' => '22 aprile ' . date('Y'),
      'cat' => 'CATEGORIA',
      'img' => 'https://picsum.photos/seed/nature/800/600',
    );
  }
}
?>

<!-- 1. Hero -->
<section class="cnr-hero bg-dark pt-5 pb-5" aria-labelledby="cnr-hero-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12 col-md-6">
        <h1 id="cnr-hero-title" class="cnr-hero-title text-white mt-0">Il portale per chi si occupa di Ricerca</h1>
        <p class="cnr-hero-summary text-white mt-0">Cosa vuoi trovare? Cosa stai cercando?</p>
        <form class="cnr-hero-search input-group mt-4 mb-4" method="get" role="search" action="<?php echo esc_url(home_url('/')); ?>">
          <div class="input-group">
            <span class="input-group-text"><svg class="icon icon-sm icon-secondary" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-search"></use></svg></span>
            <label class="visually-hidden" for="cnr-hero-search-field">Cosa stai cercando?</label>
            <input type="text" class="form-control" id="cnr-hero-search-field" name="s" placeholder="Cosa stai cercando?" required>
          </div>
        </form>
        <div class="cnr-hero-ctas">
          <a class="btn btn-primary" href="#cnr-intro">Il CNR</a>
          <a class="btn btn-outline-light ms-2" href="#cnr-portali">Come collaborare</a>
        </div>
      </div>
    </div>
  </div>
  <img src="/wp-content/uploads/2026/12/Header_IMG_2x.jpg" class="tr-img">
</section>

<!-- 2. Intro -->
<section id="cnr-intro" class="cnr-section-intro pt-5 pb-5">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12 text-center">
        <h2 class="cnr-section-title text-primary mt-0">Promuoviamo il progresso della conoscenza</h2>
        <p class="mt-0">Promuoviamo e coordiniamo l'integrazione e la valorizzazione della ricerca scientifica e tecnologica, con l'obiettivo di produrre nuova conoscenza e favorirne l'applicazione a beneficio della società, dell'economia e dell'ambiente. Siamo il maggior Ente non universitario coinvolto nei dottorati di ricerca degli atenei italiani, con l'obiettivo di contribuire all'alta formazione dei giovani mediante percorsi caratterizzati da altissimo profilo scientifico, innovazione e qualità della ricerca.</p>
        <a class="btn btn-primary" href="#">Scopri i progetti di ricerca</a>
      </div>
    </div>
  </div>
</section>

<!-- 3. Contatori -->
<section class="cnr-section-stats pb-5" aria-label="Numeri del CNR">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-4 col-lg-3 mb-3 mb-md-0">
        <article class="it-card it-card-banner rounded shadow-sm">
          <div class="it-card-inline-content">
            <h3 class="it-card-title it-card-title-lg text-decoration-underline text-primary">131.000</h3>
            <div class="it-card-body"><p class="it-card-subtitle">Progetti conclusi</p></div>
          </div>
        </article>
      </div>
      <div class="col-12 col-md-4 col-lg-3 mb-3 mb-md-0">
        <article class="it-card it-card-banner rounded shadow-sm">
          <div class="it-card-inline-content">
            <h3 class="it-card-title it-card-title-lg text-decoration-underline text-primary">24.678</h3>
            <div class="it-card-body"><p class="it-card-subtitle">Sottotitolo</p></div>
          </div>
        </article>
      </div>
      <div class="col-12 col-md-4 col-lg-3 mb-3 mb-md-0">
        <article class="it-card it-card-banner rounded shadow-sm">
          <div class="it-card-inline-content">
            <h3 class="it-card-title it-card-title-lg text-decoration-underline text-primary">87.906</h3>
            <div class="it-card-body"><p class="it-card-subtitle">Sottotitolo</p></div>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- 4. News + progetti -->
<section class="cnr-section-news pt-5 pb-5" aria-labelledby="cnr-news-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-news-title" class="cnr-section-title text-primary mt-0">News</h2>
        <p class="cnr-section-summary mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. </p>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="it-carousel-wrapper splide it-carousel-landscape-abstract-three-cols-arrow-visible" data-bs-carousel-splide data-splide='{"height":"auto"}'>
          <div class="splide__track pt-0">
            <ul class="splide__list">
              <?php foreach ($cnr_cards as $card) : ?>
                <li class="splide__slide lined_slide">
                  <div class="it-single-slide-wrapper h-100 p-2">
                    <article class="it-card it-card-image it-card-height-full rounded shadow-sm">
                      <?php if ($card['img']) : ?>
                      <div class="it-card-image-wrapper">
                        <div class="ratio ratio-16x9">
                          <figure class="figure img-full">
                            <img src="<?php echo esc_url($card['img']); ?>" alt="<?php echo esc_attr($card['title']); ?>">
                          </figure>
                        </div>
                      </div>
                      <?php endif; ?>
                      <h3 class="it-card-title"><a href="<?php echo esc_url($card['url']); ?>"><?php echo esc_html($card['title']); ?></a></h3>
                      <div class="it-card-body">
                        <p class="it-card-subtitle">di <?php echo esc_html($card['author']); ?></p>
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
        <a class="btn btn-primary" href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: '#'); ?>">Scopri tutte le news</a>
      </div>
    </div>
  </div>
</section>

<!-- 5. Impatto -->
<section class="cnr-section-impact bg-dark pt-5 pb-5" aria-labelledby="cnr-impact-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-impact-title" class="cnr-section-title text-white mt-0">Impatto del CNR</h2>
        <p class="cnr-section-summary text-white mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
      </div>
    </div>
    <div class="row hp-cards">
      <?php foreach (array('Società', 'Vita', 'Ambiente') as $area) : ?>
        <div class="col-12 col-md-4 mb-3">
          <article class="it-card it-card-image it-card-height-full rounded shadow-sm">
            <div class="it-card-image-wrapper">
              <div class="ratio ratio-16x9">
                <figure class="figure img-full">
                  <img src="https://picsum.photos/seed/<?php echo esc_attr(strtolower($area)); ?>/800/600" alt="">
                </figure>
              </div>
            </div>
            <h3 class="it-card-title it-card-title-icon ">
              <a href="#"><?php echo esc_html($area); ?>
                <div class="it-card-title-icon-wrapper">
                  <svg class="icon icon-primary" aria-hidden="true">
                    <use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-video"></use>
                  </svg>
                </div>
              </a>
            </h3>
            <div class="it-card-body">
              <p class="it-card-text">Questo è un testo breve che riassume il contenuto della galleria media in massimo tre o quattro righe, senza troncamento.</p>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. Portali -->
<section id="cnr-portali" class="cnr-section-portals pt-5 pb-5" aria-labelledby="cnr-portals-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-portals-title" class="cnr-section-title text-primary mt-0">I portali del CNR</h2>
        <p class="cnr-section-summary mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. </p>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="it-carousel-wrapper splide it-carousel-landscape-abstract-five-cols-arrow-visible" data-bs-carousel-splide data-splide='{"height":"auto"}'>
          <div class="splide__track pt-0">
            <ul class="splide__list">
              <?php foreach (array('Almanacco della scienza', 'Portale IRIS', 'Outreach', 'URP', 'Portale IRIS', 'Outreach', 'URP') as $portal) : ?>
                <li class="splide__slide lined_slide">
                  <div class="it-single-slide-wrapper h-100 p-2">
                    <article class="it-card it-card-banner rounded shadow-sm it-card-height-full">
                      <div class="it-card-banner-icon-wrapper">
                        <img src="<?php echo $cnr_logo; ?>" alt="<?php echo esc_attr($portal); ?>">
                      </div>
                      <div class="it-card-inline-content">
                        <div class="it-card-body">
                          <h3 class="it-card-title mb-3"><a href="#"><?php echo esc_html($portal); ?></a></h3>
                          <p class="it-card-subtitle mt-0 mb-3">Il catalogo delle ricerche</p>
                          <a href="#" class="it-card-link text-accent">Scopri di più</a>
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

<!-- 7. Banner 5x1000 -->
<section class="cnr-banner-5x1000 pb-5" aria-labelledby="cnr-5x1000-title">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10">
        <article class="it-card it-card-image it-card-height-full rounded-brand-lg shadow-sm bg-dark">
          <div class="row">
            <div class="col-12 col-md-6 col-lg-5">
              <h2 class="it-card-title text-white mb-3">Dona il 5x1000 alla Ricerca</h2>
              <div class="it-card-body">
                <p class="it-card-text text-white mb-4">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
                <a class="btn btn-primary" href="#">Scopri di più</a>
              </div>
            </div>
          </div>
          <img src="/wp-content/uploads/2026/12/Header_IMG_2x.jpg" class="tr-img">
        </article>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
