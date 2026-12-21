<?php
/**
 * Template Name: Target CNR
 * Template Post Type: page
 *
 * Pagina Target (es. "Il CNR per i cittadini") — tavola Figma "Desktop/Target" (13961:84786, Liv 1).
 * Hero, impatto sulla società, Mostre ed Edu-gaming, Eventi, News ed Editoria.
 */

get_header();

$cnr_cards = array();
for ($i = 0; $i < 6; $i++) {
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
?>

<!-- Hero -->
<section class="it-hero-wrapper it-dark it-overlay" aria-labelledby="cnr-target-title">
  <div class="img-responsive-wrapper">
    <div class="img-responsive">
      <div class="img-wrapper">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/static/img/hero-pagine.jpg" alt="">
      </div>
    </div>
  </div>
  <div class="container-xxl">
    <div class="row">
      <div class="col-12 col-lg-8">
        <div class="it-hero-text-wrapper">
          <span class="it-category mb-4">Cittadini</span>
          <h1 id="cnr-target-title" class="no_toc mb-4 mt-0">Il CNR per i cittadini</h1>
          <p class="m-0">Platea dictumst vestibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Breadcrumb -->
<div class="container-xxl pt-4">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span class="separator" aria-hidden="true">/</span></li>
      <li class="breadcrumb-item active" aria-current="page">Cittadini</li>
    </ol>
  </nav>
</div>

<!-- L'impatto sulla società -->
<section class="pt-4 pb-5">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12 text-center">
        <h2 class="cnr-section-title text-primary mt-0">L’impatto sulla società</h2>
        <p class="mx-auto" style="max-width:60rem">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
      </div>
    </div>
  </div>
</section>
<section class="pb-5">
  <div class="container">
    <article class="it-card it-card-height-full rounded shadow-sm bg-dark cnr-card-orizzontale text-center">
      <p class="it-card-text text-white mb-0 mx-auto" style="max-width:50rem">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
    </article>
  </div>
</section>

<!-- Mostre ed Edu-gaming -->
<section class="cnr-section-valorizzare-risultati bg-dark pt-5 pb-5" aria-labelledby="cnr-mostre-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-mostre-title" class="cnr-section-title text-white mt-0">Mostre ed Edu-gaming</h2>
        <p class="cnr-section-summary text-white mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
      </div>
    </div>
    <div class="row hp-cards">
      <div class="col-12">
        <div class="it-carousel-wrapper splide it-carousel-landscape-abstract-three-cols-arrow-visible cnr-carousel-compact" data-bs-carousel-splide data-splide='{"height":"auto"}'>
          <div class="splide__track pt-0">
            <ul class="splide__list">
              <?php foreach ($cnr_cards as $card) : ?>
                <li class="splide__slide lined_slide">
                  <div class="it-single-slide-wrapper h-100 p-2">
                    <article class="it-card it-card-inline it-card-image it-card-height-full rounded shadow-sm">
                      <div class="it-card-inline-content">
                        <h3 class="it-card-title no_toc"><a href="<?php echo esc_url($card['url']); ?>"><?php echo esc_html($card['title']); ?></a></h3>
                        <footer class="it-card-footer flex-column align-items-start">
                          <div class="it-card-taxonomy"><a href="#" class="it-card-category it-card-link"><?php echo esc_html($card['cat']); ?></a></div>
                          <time class="it-card-date"><?php echo esc_html($card['date']); ?></time>
                        </footer>
                      </div>
                      <div class="it-card-image-wrapper">
                        <div class="ratio ratio-1x1">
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

<!-- Eventi -->
<section class="pt-4 pb-5" aria-labelledby="cnr-target-eventi-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-target-eventi-title" class="cnr-section-title text-primary mt-0">Eventi</h2>
        <p class="cnr-section-summary mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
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
                    <article class="it-card it-card-height-full rounded shadow-sm">
                      <h3 class="it-card-title"><a href="<?php echo esc_url($card['url']); ?>"><?php echo esc_html($card['title']); ?></a></h3>
                      <div class="it-card-body">
                        <p class="it-card-subtitle">di <?php echo esc_html($card['author']); ?></p>
                        <p class="it-card-text"><?php echo esc_html($card['text']); ?></p>
                      </div>
                      <footer class="it-card-footer">
                        <div class="it-card-taxonomy"><a href="#" class="it-card-category it-card-link"><?php echo esc_html($card['cat']); ?></a></div>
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
    </div>
  </div>
</section>

<!-- News -->
<section class="cnr-section-dip-eventi pt-5 pb-5" aria-labelledby="cnr-target-news-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-target-news-title" class="cnr-section-title text-primary mt-0">News</h2>
        <p class="cnr-section-summary mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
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
                        <div class="it-card-taxonomy"><a href="#" class="it-card-category it-card-link"><?php echo esc_html($card['cat']); ?></a></div>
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

<!-- Editoria -->
<section class="pt-5 pb-5">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12 text-center">
        <h2 class="cnr-section-title text-primary mt-0">Editoria</h2>
        <p class="mx-auto" style="max-width:60rem">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
        <a class="btn btn-primary mt-3" href="#">Scopri tutte le pubblicazioni scientifiche</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
