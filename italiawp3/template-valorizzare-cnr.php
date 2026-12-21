<?php
/**
 * Template Name: Valorizzare la Ricerca CNR
 * Template Post Type: page
 *
 * Pagina Valorizzare la Ricerca — tavola Figma "Valorizzare la Ricerca" (CNR.UXD.026).
 * Hero, intro centrata, banner programmi, risultati con contatori in overlap,
 * card "Proprietà intellettuale" e sezione "Promozione e sostegno".
 */

get_header();
?>

<!-- Hero -->
<section class="it-hero-wrapper it-dark it-overlay" aria-labelledby="cnr-valorizzare-title">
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
          <h1 id="cnr-valorizzare-title" class="no_toc mb-4 mt-0">Valorizzare la Ricerca</h1>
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
      <li class="breadcrumb-item active" aria-current="page">Valorizzare la Ricerca</li>
    </ol>
  </nav>
</div>

<!-- Intro centrata -->
<section class="pt-5 pb-5">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12 text-center">
        <h2 class="cnr-section-title text-primary mt-0">Cosa significa sostenere e valorizzare?</h2>
        <p class="mx-auto" style="max-width:60rem">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
      </div>
    </div>
  </div>
</section>

<!-- Banner programmi -->
<section class="pb-5">
  <div class="container">
    <article class="it-card it-card-height-full rounded-brand-lg shadow-sm bg-dark cnr-card-orizzontale text-center">
      <h2 class="it-card-title text-white mb-0">Come si supporta una rete scientifica? Scopri i programmi</h2>
      <a class="btn btn-primary mt-5" href="#">Scopri il supporto alla rete scientifica</a>
    </article>
  </div>
</section>

<!-- I risultati della ricerca -->
<section class="cnr-section-neg-counters bg-dark pt-5 pb-5" aria-labelledby="cnr-risultati-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-risultati-title" class="cnr-section-title text-white mt-0">I risultati della ricerca</h2>
        <p class="cnr-section-summary text-white mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
      </div>
    </div>
    <div class="row hp-cards justify-content-center">
      <div class="col-12 col-xl-11">
        <div class="row hp-cards justify-content-center">
          <?php foreach (array(
            array('num' => '131.000', 'label' => 'Progetti conclusi'),
            array('num' => '24.678', 'label' => 'Sottotitolo'),
            array('num' => '24.678', 'label' => 'Sottotitolo'),
            array('num' => '87.906', 'label' => 'Sottotitolo'),
          ) as $contatore) : ?>
            <div class="col-12 col-md-6 col-lg-3 mb-3">
              <article class="it-card it-card-banner rounded shadow-sm">
                <div class="it-card-inline-content">
                  <h3 class="it-card-title it-card-title-lg text-decoration-underline text-primary"><?php echo esc_html($contatore['num']); ?></h3>
                  <div class="it-card-body"><p class="it-card-subtitle"><?php echo esc_html($contatore['label']); ?></p></div>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Proprietà intellettuale -->
<section class="pt-5 pb-5">
  <div class="container">
    <article class="it-card it-card-image it-card-height-full it-card-banner-media rounded-brand-lg shadow-sm bg-dark">
      <div class="row">
        <div class="col-12 col-md-6 col-lg-5">
          <h2 class="it-card-title text-white mb-3">Proprietà intellettuale</h2>
          <div class="it-card-body">
            <p class="it-card-text text-white mb-4">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
            <a class="btn btn-primary" href="#">Scopri procedure e documenti</a>
          </div>
        </div>
      </div>
      <img src="https://picsum.photos/seed/nature/800/600" class="tr-img" alt="">
    </article>
  </div>
</section>

<!-- Promozione e sostegno -->
<section class="pt-5 pb-5">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 class="cnr-section-title text-primary mt-0">Promozione e sostegno</h2>
        <p class="cnr-section-summary mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-12 col-xl-11">
        <div class="row hp-cards justify-content-center">
          <?php foreach (array(
            array('num' => '30', 'label' => 'spin-off'),
            array('num' => '50', 'label' => 'startup'),
            array('num' => '00', 'label' => 'Sottotitolo'),
            array('num' => '00', 'label' => 'Sottotitolo'),
          ) as $contatore) : ?>
            <div class="col-12 col-md-6 col-lg-3 mb-3">
              <article class="it-card it-card-banner rounded shadow-sm">
                <div class="it-card-inline-content">
                  <h3 class="it-card-title it-card-title-lg text-decoration-underline text-primary"><?php echo esc_html($contatore['num']); ?></h3>
                  <div class="it-card-body"><p class="it-card-subtitle"><?php echo esc_html($contatore['label']); ?></p></div>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12 text-center pt-4">
        <a class="btn btn-primary" href="#">Scopri tutte le mostre scientifiche</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
