<?php
/**
 * Template Name: Comunicare la Ricerca CNR
 * Template Post Type: page
 *
 * Pagina Comunicare la Ricerca — tavola Figma "Desktop/Comunicare la Ricerca" (13961:24021, Liv 1).
 * Hero, intro centrata, Press room, mostre scientifiche, Edu-gaming,
 * Impatto della scienza con overlap e Newsletter.
 */

get_header();

$cnr_cards = array();
for ($i = 0; $i < 6; $i++) {
  $cnr_cards[] = array(
    'title' => 'Titolo del contenuto editoriale',
    'url' => '#',
    'text' => 'Questo è un testo breve che riassume il contenuto della pagina di destinazione in massimo tre o quattro righe, senza troncamento.',
    'date' => 'data pubblicazione',
    'cat' => 'CATEGORIA',
    'img' => 'https://picsum.photos/seed/nature/800/600',
  );
}
?>

<!-- Hero -->
<section class="it-hero-wrapper it-dark it-overlay" aria-labelledby="cnr-comunicare-title">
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
          <span class="it-category mb-4">I nostri obiettivi</span>
          <h1 id="cnr-comunicare-title" class="no_toc mb-4 mt-0">Comunicare la Ricerca</h1>
          <p class="m-0">Platea dictumst vestibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Breadcrumb -->
<div class="container-xxl pt-5">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span class="separator" aria-hidden="true">/</span></li>
      <li class="breadcrumb-item active" aria-current="page">Comunicare la Ricerca</li>
    </ol>
  </nav>
</div>

<!-- Intro centrata -->
<section class="pt-5 pb-5">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12 text-center">
        <h2 class="cnr-section-title text-primary mt-0">Cosa significa divulgare e diffondere?</h2>
        <p class="mx-auto" style="max-width:60rem">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
      </div>
    </div>
  </div>
</section>

<!-- Press room -->
<section class="pb-5">
  <div class="container">
    <article class="it-card it-card-height-full rounded-brand-lg shadow-sm bg-dark cnr-card-orizzontale text-center">
      <h2 class="it-card-title text-white mb-0">Sei un giornalista? Scopri la nostra Press room</h2>
      <a class="btn btn-primary mt-5" href="#">Vai alla Press room</a>
    </article>
  </div>
</section>

<!-- Le nostre mostre scientifiche -->
<section class="pt-5 pb-5" aria-labelledby="cnr-mostre-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-mostre-title" class="cnr-section-title text-primary mt-0">Le nostre mostre scientifiche</h2>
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
                        <div class="it-card-taxonomy">
                          <a href="#" class="it-card-category it-card-link text-info"><?php echo esc_html($card['cat']); ?></a>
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
        <a class="btn btn-primary" href="#">Scopri tutte le mostre scientifiche</a>
      </div>
    </div>
  </div>
</section>

<!-- Edu-gaming -->
<section class="cnr-banner-edu pb-5" aria-labelledby="cnr-edu-title">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10">
        <article class="it-card it-card-image it-card-height-full it-card-banner-media rounded-brand-lg shadow-sm bg-dark">
          <div class="row">
            <div class="col-12 col-md-6 col-lg-5">
              <h2 class="it-card-title text-white mb-3">Edu-gaming</h2>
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

<!-- Impatto della scienza -->
<section class="cnr-section-impact bg-dark pt-5 pb-5" aria-labelledby="cnr-impatto-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-impatto-title" class="cnr-section-title text-white mt-0">Impatto della scienza</h2>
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
            <h3 class="it-card-title it-card-title-icon">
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

<!-- Newsletter -->
<section class="cnr-banner-newsletter pt-5 pb-5" aria-labelledby="cnr-newsletter-title">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10">
        <article class="it-card it-card-image it-card-height-full it-card-banner-media rounded-brand-lg shadow-sm bg-dark">
          <div class="row">
            <div class="col-12 col-md-6 col-lg-5">
              <h2 class="it-card-title text-white mb-3">Newsletter</h2>
              <div class="it-card-body">
                <p class="it-card-text text-white mb-4">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
                <a class="btn btn-primary" href="#">Scopri le newsletter del CNR</a>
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
