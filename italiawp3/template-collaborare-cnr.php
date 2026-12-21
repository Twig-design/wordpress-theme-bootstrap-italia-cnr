<?php
/**
 * Template Name: Collaborare con il CNR
 * Template Post Type: page
 *
 * Pagina Collaborare con il CNR — tavola Figma "Desktop/Collaborare con il CNR" (13961:28476, Liv 1).
 * Hero, intro, Attività internazionale, Accordi e partnership con overlap,
 * Bandi di gara e avvisi e Patrocini.
 */

get_header();

$cnr_theme_uri = esc_url(get_template_directory_uri());
$cnr_sprite = $cnr_theme_uri . '/static/svg/sprites.svg';
$cnr_accordi = array('Università', 'Pubblici e privati', 'Accordi stipulati');
?>

<!-- Hero -->
<section class="it-hero-wrapper it-dark it-overlay" aria-labelledby="cnr-collaborare-title">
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
          <h1 id="cnr-collaborare-title" class="no_toc mb-4 mt-0">Collaborare con il CNR</h1>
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
      <li class="breadcrumb-item active" aria-current="page">Collaborare con il CNR</li>
    </ol>
  </nav>
</div>

<!-- Intro -->
<section class="pt-4 pb-5">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12 text-center">
        <h2 class="cnr-section-title text-primary mt-0">Cosa significa collaborare con noi?</h2>
        <p class="mx-auto" style="max-width:60rem">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
      </div>
    </div>
  </div>
</section>

<!-- Attività internazionale -->
<section class="pb-5">
  <div class="container">
    <article class="it-card it-card-image it-card-height-full it-card-banner-media rounded shadow-sm bg-dark cnr-card-orizzontale">
      <div class="row">
        <div class="col-12 col-md-6 col-lg-5">
          <h2 class="it-card-title text-white mb-3">Attività internazionale</h2>
          <div class="it-card-body">
            <p class="it-card-text text-white mb-4">Il Consiglio Nazionale delle Ricerche dedica grande attenzione alla cooperazione e alle attività internazionali ed europee e rappresenta un attore chiave nella scienza e nella ricerca nel contesto internazionale.</p>
            <a class="btn btn-primary" href="#">Scopri le nostre Relazioni</a>
          </div>
        </div>
      </div>
      <img src="https://picsum.photos/seed/nature/800/600" class="tr-img" alt="">
    </article>
  </div>
</section>

<!-- Accordi e partnership -->
<section class="cnr-section-impact bg-dark pt-5 pb-5" aria-labelledby="cnr-accordi-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12">
        <h2 id="cnr-accordi-title" class="cnr-section-title text-white mt-0">Accordi e partnership</h2>
        <p class="cnr-section-summary text-white mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis. Faucibus id commodo, integer sagittis, amet id ipsum sit nunc. Sem parturient ultrices ac, quam. Malesuada nunc nunc, diam iaculis duis.</p>
      </div>
    </div>
    <div class="row hp-cards">
      <?php foreach ($cnr_accordi as $titolo) : ?>
        <div class="col-12 col-md-4 mb-3">
          <article class="it-card it-card-image it-card-height-full rounded shadow-sm">
            <div class="it-card-image-wrapper">
              <div class="ratio ratio-16x9">
                <figure class="figure img-full">
                  <img src="https://picsum.photos/seed/nature/800/600" alt="">
                </figure>
              </div>
            </div>
            <h3 class="it-card-title it-card-title-icon">
              <a href="#"><?php echo esc_html($titolo); ?>
                <div class="it-card-title-icon-wrapper">
                  <svg class="icon icon-primary" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-arrow-right-triangle"></use></svg>
                </div>
              </a>
            </h3>
            <div class="it-card-body">
              <p class="it-card-text">Questo è un testo breve che riassume il contenuto della galleria media in massimo tre o quattro righe, senza troncamento.</p>
            </div>
            <footer class="it-card-footer">
              <div class="it-card-taxonomy"><a href="#" class="it-card-category it-card-link">CATEGORIA</a></div>
              <time class="it-card-date">data pubblicazione</time>
            </footer>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Bandi di gara e avvisi -->
<section class="pt-4 pb-5">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12 text-center">
        <h2 class="cnr-section-title text-primary mt-0">Bandi di gara e avvisi</h2>
        <p class="mx-auto" style="max-width:60rem">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
        <a class="btn btn-primary mt-3" href="#">Vedi i bandi di gara e gli avvisi</a>
      </div>
    </div>
  </div>
</section>

<!-- Patrocini -->
<section class="pb-5">
  <div class="container">
    <article class="it-card it-card-image it-card-height-full it-card-banner-media rounded shadow-sm bg-dark cnr-card-orizzontale">
      <div class="row">
        <div class="col-12 col-md-6 col-lg-5">
          <h2 class="it-card-title text-white mb-3">Patrocini</h2>
          <div class="it-card-body">
            <p class="it-card-text text-white mb-4">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
            <a class="btn btn-primary" href="#">Scopri di più</a>
          </div>
        </div>
      </div>
      <img src="/wp-content/uploads/2026/12/Header_IMG_2x.jpg" class="tr-img" alt="">
    </article>
  </div>
</section>

<?php
get_footer();
