<?php
/**
 * Template Name: La ricerca CNR
 * Template Post Type: page
 *
 * Pagina La ricerca CNR — tavola Figma "Desktop/La ricerca CNR" (13961:34193, Liv 1).
 * Hero, intro, banner, progetti di ricerca, bandi e dottorati, griglia dipartimenti,
 * infrastrutture di ricerca e portali del CNR.
 */

get_header();

$cnr_theme_uri = esc_url(get_template_directory_uri());
$cnr_logo = esc_url(get_stylesheet_directory_uri()) . '/images/stemma-default.png';
if (has_custom_logo()) {
  $src = wp_get_attachment_image_src(get_theme_mod('custom_logo'), 'full');
  if ($src) { $cnr_logo = esc_url($src[0]); }
}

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
$cnr_dipartimenti = array(
  array('nome' => 'Scienze Biomediche', 'slug' => 'scienze-biomediche'),
  array('nome' => 'Terra e ambiente', 'slug' => 'terra-e-ambiente'),
  array('nome' => 'Fisica e materia', 'slug' => 'fisica-e-materia'),
  array('nome' => 'Chimica e tecnologia dei materiali', 'slug' => 'chimica-e-tecnologia-dei-materiali'),
  array('nome' => 'Ingegneria, ICT, energia e trasporti', 'slug' => 'ingegneria-ict-energia-e-trasporti'),
  array('nome' => 'Scienze umane e patrimonio culturale', 'slug' => 'scienze-umane-e-patrimonio-culturale'),
  array('nome' => 'Bio e agroalimentare', 'slug' => 'bio-e-agroalimentare'),
);
?>

<!-- Hero -->
<section class="it-hero-wrapper it-dark it-overlay" aria-labelledby="cnr-ricerca-title">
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
          <span class="it-category mb-4">Cosa vuol dire fare ricerca</span>
          <h1 id="cnr-ricerca-title" class="no_toc mb-4 mt-0">La ricerca CNR</h1>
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
      <li class="breadcrumb-item active" aria-current="page">La ricerca CNR</li>
    </ol>
  </nav>
</div>

<!-- Intro -->
<section class="pt-5 pb-5">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12 text-center">
        <h2 class="cnr-section-title text-primary mt-0">La ricerca CNR</h2>
        <p class="mx-auto">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
      </div>
    </div>
  </div>
</section>
<section class="pb-5">
  <div class="container">
    <article class="it-card it-card-height-full rounded-brand-lg shadow-sm bg-dark cnr-card-orizzontale text-center">
      <p class="it-card-text text-white mb-0 mx-auto" style="max-width:36rem">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
    </article>
  </div>
</section>

<!-- I progetti di Ricerca -->
<section class="pt-5 pb-5" aria-labelledby="cnr-progetti-title">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-progetti-title" class="cnr-section-title text-primary mt-0">I progetti di Ricerca</h2>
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
        <a class="btn btn-primary" href="#">Scopri tutti i progetti di ricerca</a>
      </div>
    </div>
  </div>
</section>

<!-- Bandi e dottorati -->
<section class="cnr-banner-bandi pb-5" aria-labelledby="cnr-bandi-title">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10">
        <article class="it-card it-card-image it-card-height-full it-card-banner-media rounded-brand-lg shadow-sm bg-dark">
          <div class="row">
            <div class="col-12 col-md-6 col-lg-5">
              <h2 class="it-card-title text-white mb-3">Bandi e dottorati</h2>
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

<!-- I nostri dipartimenti -->
<section class="cnr-section-valorizzare-risultati bg-dark pt-5 pb-5" aria-labelledby="cnr-dipartimenti-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-dipartimenti-title" class="cnr-section-title text-white mt-0">I nostri dipartimenti</h2>
      </div>
    </div>
    <div class="row hp-cards justify-content-center">
      <?php foreach ($cnr_dipartimenti as $dip) : ?>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <article class="it-card it-card-banner rounded shadow-sm it-card-height-full">
            <div class="it-card-banner-icon-wrapper">
              <img src="<?php echo $cnr_theme_uri; ?>/static/img/dipartimenti/<?php echo esc_attr($dip['slug']); ?>.png" alt="<?php echo esc_attr($dip['nome']); ?>">
            </div>
            <div class="it-card-inline-content text-center">
              <h3 class="it-card-title mb-0"><a href="#"><?php echo esc_html($dip['nome']); ?></a></h3>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Le nostre infrastrutture di ricerca -->
<section class="pt-5 pb-5" aria-labelledby="cnr-infrastrutture-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-infrastrutture-title" class="cnr-section-title text-primary mt-0">Le nostre infrastrutture di ricerca</h2>
        <p class="cnr-section-summary mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="it-carousel-wrapper it-carousel-landscape-abstract-arrow-visible cnr-carousel-inline splide" data-bs-carousel-splide>
          <div class="splide__track">
            <ul class="splide__list">
              <?php foreach (array_slice($cnr_cards, 0, 3) as $card) : ?>
                <li class="splide__slide">
                  <div class="it-single-slide-wrapper p-2">
                    <article class="it-card it-card-inline it-card-inline-rounded it-card-image shadow-sm">
                      <div class="it-card-inline-content">
                        <h3 class="it-card-title it-card-title-lg no_toc">
                          <a href="<?php echo esc_url($card['url']); ?>"><?php echo esc_html($card['title']); ?></a>
                        </h3>
                        <div class="it-card-body">
                          <p class="it-card-subtitle">di <?php echo esc_html($card['author']); ?></p>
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

<!-- I portali del CNR -->
<section class="pt-5 pb-5" aria-labelledby="cnr-portali-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-portali-title" class="cnr-section-title text-primary mt-0">I portali del CNR</h2>
        <p class="cnr-section-summary mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10 col-xl-9">
        <div class="it-carousel-wrapper splide it-carousel-landscape-abstract-three-cols-arrow-visible" data-bs-carousel-splide data-splide='{"height":"auto"}'>
          <div class="splide__track pt-0">
            <ul class="splide__list">
              <?php
              $cnr_portali = array(
                array('nome' => 'Portale IRIS', 'img' => $cnr_theme_uri . '/static/img/portali/portale-iris.png'),
                array('nome' => 'Outreach', 'img' => $cnr_theme_uri . '/static/img/portali/outreach.png'),
                array('nome' => 'Portale IRIS', 'img' => $cnr_theme_uri . '/static/img/portali/portale-iris.png'),
              );
              foreach ($cnr_portali as $portal) : ?>
                <li class="splide__slide lined_slide">
                  <div class="it-single-slide-wrapper h-100 p-2">
                    <article class="it-card it-card-banner rounded shadow-sm it-card-height-full">
                      <div class="it-card-banner-icon-wrapper">
                        <img src="<?php echo esc_url($portal['img']); ?>" alt="<?php echo esc_attr($portal['nome']); ?>">
                      </div>
                      <div class="it-card-inline-content">
                        <div class="it-card-body">
                          <h3 class="it-card-title mb-3"><a href="#"><?php echo esc_html($portal['nome']); ?></a></h3>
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

<?php
get_footer();
