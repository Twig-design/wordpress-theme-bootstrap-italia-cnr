<?php
/**
 * Template Name: Errore 404 CNR
 * Template Post Type: page
 *
 * Pagina di errore 404 — tavola Figma "Desktop/Errore 404/403/505..." (15096:175849, Liv 1).
 */

get_header();
?>

<section class="cnr-section-dip-eventi pt-5 pb-5" aria-labelledby="cnr-errore-title">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-8 text-center py-5 my-5">
        <h1 id="cnr-errore-title" class="cnr-section-title text-primary mt-0 mb-3">Errore</h1>
        <div class="cnr-errore-codice text-primary fw-bold mb-4" aria-hidden="true">404</div>
        <p class="mb-4">Diam adipiscing vulputate suspendisse egestas varius enim.</p>
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/')); ?>">Torna alla Home</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
