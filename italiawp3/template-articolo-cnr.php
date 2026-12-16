<?php
/**
 * Template Name: Articolo News CNR
 * Template Post Type: post, page
 *
 * Dettaglio articolo News — tavola Figma "Articolo News" (CNR.UXD.026).
 * Breadcrumb, titolo, data e categoria, sottotitolo, testo con callout "In evidenza",
 * immagine 16:9 e sezione "Notizie correlate" con carosello.
 */

get_header();

$cnr_correlate = array();
$cnr_query = new WP_Query(array(
  'post_type' => 'post',
  'posts_per_page' => 3,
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
      'author' => get_the_author(),
      'date' => get_the_date('j F Y'),
      'cat' => !empty($cats) ? $cats[0]->name : 'CATEGORIA',
      'img' => get_the_post_thumbnail_url(get_the_ID(), 'large') ?: 'https://picsum.photos/seed/nature/800/600',
    );
  }
  wp_reset_postdata();
}
if (empty($cnr_correlate)) {
  for ($i = 0; $i < 3; $i++) {
    $cnr_correlate[] = array(
      'title' => 'Titolo del contenuto editoriale',
      'url' => '#',
      'text' => 'Questo è un testo breve che riassume il contenuto della pagina di destinazione in massimo tre o quattro righe, senza troncamento.',
      'author' => 'Nome Cognome',
      'date' => '22 aprile ' . date('Y'),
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
        <li class="breadcrumb-item"><a href="#">Comunicare la ricerca</a><span class="separator" aria-hidden="true">/</span></li>
        <li class="breadcrumb-item"><a href="#">News</a><span class="separator" aria-hidden="true">/</span></li>
        <li class="breadcrumb-item active" aria-current="page">Titolo della news</li>
      </ol>
    </nav>

    <header class="mb-4">
      <h1 class="cnr-section-title text-primary mt-0">Enel e CNR, al via i nuovi laboratori per la ricerca sulle tecnologie energetiche</h1>
      <div class="d-flex flex-wrap align-items-center gap-3">
        <time class="it-card-date">22 aprile <?php echo date('Y'); ?></time>
        <span class="chip chip-primary"><span class="chip-label">CATEGORIA</span></span>
      </div>
    </header>

    <div class="cnr-article-body">
      <h2 class="h4 text-primary">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci.</h2>
      <p>Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
      <p>Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>

      <div class="callout callout-highlight my-4">
        <div class="callout-inner">
          <div class="callout-icon">
            <svg class="icon" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-info-circle"></use></svg>
          </div>
          <div class="callout-content">
            <h3 class="callout-title">In evidenza</h3>
            <p class="mb-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
          </div>
        </div>
      </div>

      <h3 class="h5 text-primary">Diam adipiscing vulputate suspendisse egestas varius enim.</h3>
      <p>Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>

      <figure class="figure my-4">
        <div class="ratio ratio-16x9">
          <img src="https://picsum.photos/seed/nature/1280/720" class="figure-img img-fluid rounded" alt="">
        </div>
      </figure>
    </div>
  </div>
</article>

<!-- Notizie correlate -->
<section class="cnr-section-news pt-5 pb-5" aria-labelledby="cnr-correlate-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-correlate-title" class="cnr-section-title text-primary mt-0">Notizie correlate</h2>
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
                            <img src="<?php echo esc_url($card['img']); ?>" alt="<?php echo esc_attr($card['title']); ?>">
                          </figure>
                        </div>
                      </div>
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
        <a class="btn btn-primary" href="#">Scopri tutte le news</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
