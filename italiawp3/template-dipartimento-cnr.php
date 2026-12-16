<?php
/**
 * Template Name: Dipartimento CNR
 * Template Post Type: page
 *
 * Pagina Dipartimento — tavola Figma "Scienze Bio-Mediche" (CNR.UXD.026).
 * Hero viola, breadcrumb, presentazione con logo CNR, carosello progetti con overlap,
 * card "Accordi e partnership" e carosello eventi su fondo chiaro.
 */

get_header();

$cnr_logo = get_stylesheet_directory_uri() . '/static/img/logo-cnr.svg';
$cnr_cards = array();
for ($i = 0; $i < 6; $i++) {
  $cnr_cards[] = array(
    'title' => 'Titolo del contenuto editoriale',
    'url' => '#',
    'text' => 'Questo è un testo breve che riassume il contenuto della pagina di destinazione in massimo tre o quattro righe, senza troncamento.',
    'author' => 'Nome Cognome',
    'date' => '22 aprile ' . date('Y'),
    'cat' => 'CATEGORIA',
    'img' => 'https://picsum.photos/seed/nature/800/600',
  );
}
?>

<!-- Hero Dipartimento -->
<section class="cnr-hero-dipartimento bg-dark pt-5 pb-5" aria-labelledby="cnr-dip-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12 col-lg-8">
        <p class="text-white-50 mb-2">Dipartimenti:</p>
        <h1 id="cnr-dip-title" class="cnr-hero-title text-white mt-0">Scienze Bio-Mediche</h1>
        <p class="cnr-hero-summary text-white mt-0">Platea dictumst vestibulum rhoncus est pellentesque elit ullamcorper dignissim cras. Dictum sit amet justo donec enim diam vulputate ut. Eu nisl nunc mi ipsum faucibus.</p>
        <div class="mt-4">
          <a class="btn btn-primary" href="#cnr-progetti">Scopri i progetti</a>
          <a class="btn btn-outline-light ms-2" href="#cnr-eventi">Scopri gli eventi</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Breadcrumb -->
<div class="container-xxl pt-4">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Scienze biomediche</li>
    </ol>
  </nav>
</div>

<!-- Presentazione -->
<section class="pt-4 pb-5">
  <div class="container text-center">
    <div class="d-flex justify-content-center align-items-center gap-3 mb-4">
      <img src="<?php echo esc_url($cnr_logo); ?>" alt="CNR" width="120" height="60" style="object-fit:contain">
      <div class="border-start border-secondary ps-3 text-start">
        <div class="text-secondary fs-5">Dipartimento</div>
        <div class="text-secondary fw-bold fs-4">Scienze Biomediche</div>
      </div>
    </div>
    <div class="mx-auto" style="max-width:60rem">
      <p>L'attività di ricerca nei settori della biologia, medicina e salute è guidata dal Dipartimento di scienze bioMediche (Dsb). Orientata ad offrire tecnologie e servizi in ambito pubblico e privato, l'intento è promuovere la conoscenza sui meccanismi fondamentali che regolano gli aspetti fisiologici e patologici degli organismi viventi, dalla ricerca di base nelle scienze della vita fino allo studio delle malattie umane e agli interventi terapeutici innovativi, con lo scopo ultimo di scoprire nuove opportunità per migliorare la salute dell'uomo.</p>
      <p>Le principali attività riguardano oncologia, patologie neurodegenerative, malattie cardiovascolari e polmonari, immunologia e malattie infettive, medicina molecolare, epidemiologia e health care research, biologia e biotecnologia. In questi ambiti sono state sviluppate tecnologie che hanno trovato ampio utilizzo nei diversi settori di riferimento: proteomica, farmacogenomica, calcolo avanzato in ambito bioinformatico e di system biology, sistemi robotici di riabilitazione degli arti, diagnostica molecolare e per immagini.</p>
    </div>
    <a class="btn btn-primary mt-3" href="#">Vedi l'anagrafica del dipartimento</a>
  </div>
</section>

<!-- I progetti -->
<section id="cnr-progetti" class="cnr-section-dip-progetti bg-dark pt-5 pb-5" aria-labelledby="cnr-progetti-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-progetti-title" class="cnr-section-title text-white mt-0">I progetti</h2>
        <p class="cnr-section-summary text-white mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
      </div>
    </div>
    <div class="row hp-cards">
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
        <a class="btn btn-primary" href="#">Scopri tutti i progetti</a>
      </div>
    </div>
  </div>
</section>

<!-- Accordi e partnership -->
<section class="pb-5">
  <div class="container">
    <article class="it-card it-card-image it-card-height-full rounded shadow-sm bg-dark cnr-card-orizzontale">
      <div class="row">
        <div class="col-12 col-md-6 col-lg-5">
          <h2 class="it-card-title text-white mb-3">Accordi e partnership</h2>
          <div class="it-card-body">
            <p class="it-card-text text-white mb-4">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
            <a class="btn btn-primary" href="#">Scopri con chi collaboriamo</a>
          </div>
        </div>
      </div>
      <img src="https://picsum.photos/seed/nature/800/600" class="tr-img" alt="">
    </article>
  </div>
</section>

<!-- Gli eventi -->
<section id="cnr-eventi" class="cnr-section-dip-eventi pt-5 pb-5" aria-labelledby="cnr-dip-eventi-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-dip-eventi-title" class="cnr-section-title text-primary mt-0">Gli eventi</h2>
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
        <a class="btn btn-primary" href="#">Scopri tutti gli eventi</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
