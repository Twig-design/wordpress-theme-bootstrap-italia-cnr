<?php
/*
 * Risultati di ricerca — tavola Figma "Desktop/Ricerca" (15519:20703, Liv 1).
 * Usata automaticamente da WordPress per le ricerche (?s=query), ad esempio
 * dal campo di ricerca dell'header e dell'hero della homepage.
 */

get_header();

$cnr_sprite = esc_url(get_template_directory_uri()) . '/static/svg/sprites.svg';
$cnr_query = get_search_query();

$cnr_risultati = array();
global $wp_query;
if (have_posts()) {
  while (have_posts()) {
    the_post();
    $cats = get_the_category();
    $cnr_risultati[] = array(
      'title' => get_the_title(),
      'url' => get_permalink(),
      'text' => wp_trim_words(get_the_excerpt(), 30),
      'date' => get_the_date('j F Y'),
      'cat' => !empty($cats) ? $cats[0]->name : 'CATEGORIA',
    );
  }
}
$cnr_totale = (int) $wp_query->found_posts;
if (empty($cnr_risultati)) {
  for ($i = 0; $i < 10; $i++) {
    $cnr_risultati[] = array(
      'title' => 'Titolo del contenuto editoriale',
      'url' => '#',
      'text' => 'Questo è un testo breve che riassume il contenuto della pagina di destinazione in massimo tre o quattro righe, senza troncamento.',
      'date' => 'data pubblicazione',
      'cat' => 'CATEGORIA',
    );
  }
  $cnr_totale = 228;
}
?>

<!-- Ricerca -->
<section class="pt-5 pb-3 cnr-section-search" aria-labelledby="cnr-ricerca-title">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h1 id="cnr-ricerca-title" class="cnr-section-title text-primary mt-0 mb-4">Ricerca</h1>

        <div class="text-secondary mb-3">Ambito di ricerca</div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
          <span class="me-1 text-secondary">Vista</span>
          <button type="button" class="chip chip-primary chip-pointer active ms-0"><span class="chip-label">Amministratore</span></button>
          <button type="button" class="chip chip-primary chip-pointer ms-0"><span class="chip-label">Utente</span></button>
          <span class="mx-2 d-none d-md-inline"></span>
          <span class="me-1 text-secondary">Sito nel risultati</span>
          <button type="button" class="chip chip-primary chip-pointer active ms-0"><span class="chip-label">Auto</span></button>
          <button type="button" class="chip chip-primary chip-pointer ms-0"><span class="chip-label">Multilingua</span></button>
          <button type="button" class="chip chip-primary chip-pointer ms-0"><span class="chip-label">Solo singola</span></button>
        </div>

        <form class="input-group mb-3" method="get" role="search" action="<?php echo esc_url(home_url('/')); ?>">
          <div class="input-group">
            <span class="input-group-text"><svg class="icon icon-sm icon-primary" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-search"></use></svg></span>
            <label class="visually-hidden" for="cnr-search-field">Cerca</label>
            <input type="text" class="form-control" id="cnr-search-field" name="s" value="<?php echo esc_attr($cnr_query); ?>" placeholder="Cerca" required>
            <div class="input-group-append">
              <button class="btn btn-primary" type="submit">Cerca</button>
            </div>
          </div>
        </form>

        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
          <span class="me-1 text-secondary">Tipo:</span>
          <button type="button" class="chip chip-primary chip-pointer active ms-0"><span class="chip-label">Tutti</span></button>
          <button type="button" class="chip chip-primary chip-pointer ms-0"><span class="chip-label">PDF (122)</span></button>
          <button type="button" class="chip chip-primary chip-pointer ms-0"><span class="chip-label">Html (96)</span></button>
          <button type="button" class="chip chip-primary chip-pointer ms-0"><span class="chip-label">Label</span></button>
        </div>

        <p class="mb-0 text-secondary">Risultati 1-<?php echo count($cnr_risultati); ?> su <?php echo esc_html($cnr_totale); ?></p>
      </div>
    </div>
  </div>
</section>

<!-- Risultati -->
<section class="pb-5" aria-label="Risultati della ricerca">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <?php foreach ($cnr_risultati as $item) : ?>
          <article class="it-card rounded shadow-sm mt-4 mb-5">
            <h2 class="it-card-title"><a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['title']); ?></a></h2>
            <div class="it-card-body">
              <p class="it-card-text"><?php echo esc_html($item['text']); ?></p>
            </div>
            <footer class="it-card-footer justify-content-start">
              <time class="it-card-date"><?php echo esc_html($item['date']); ?></time>
            </footer>
          </article>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if ($wp_query->max_num_pages > 1) : ?>
      <nav class="d-flex justify-content-center pt-4" aria-label="Paginazione risultati">
        <?php
        echo paginate_links(array(
          'total' => $wp_query->max_num_pages,
          'current' => max(1, get_query_var('paged')),
          'type' => 'list',
          'prev_text' => 'Precedente',
          'next_text' => 'Successiva',
        ));
        ?>
      </nav>
    <?php else : ?>
      <nav class="d-flex justify-content-center pt-4" aria-label="Paginazione risultati">
        <ul class="pagination mb-0">
          <li class="page-item disabled"><a class="page-link" href="#" aria-label="Precedente"><svg class="icon icon-sm" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-chevron-left"></use></svg></a></li>
          <li class="page-item active"><a class="page-link" href="#" aria-current="page">1</a></li>
          <li class="page-item"><a class="page-link" href="#">2</a></li>
          <li class="page-item"><a class="page-link" href="#">3</a></li>
          <li class="page-item"><a class="page-link" href="#" aria-label="Successiva"><svg class="icon icon-sm" aria-hidden="true"><use href="<?php echo $cnr_sprite; ?>#it-chevron-right"></use></svg></a></li>
        </ul>
      </nav>
    <?php endif; ?>
  </div>
</section>

<?php
get_footer();
