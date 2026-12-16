<?php
/**
 * Template Name: News CNR
 * Template Post Type: page
 *
 * Archivio News — tavola Figma "News" (CNR.UXD.026).
 * Hero, filtri chip categoria, conteggio risultati, ordinamento, griglia 3 colonne
 * di card editoriali e paginazione.
 */

get_header();

$paged = max(1, get_query_var('paged') ?: 1);
$news_query = new WP_Query(array(
  'post_type' => 'post',
  'posts_per_page' => 9,
  'paged' => $paged,
  'post_status' => 'publish',
  'ignore_sticky_posts' => true,
));
$cnr_cards = array();
if ($news_query->have_posts()) {
  while ($news_query->have_posts()) {
    $news_query->the_post();
    $cats = get_the_category();
    $cnr_cards[] = array(
      'title' => get_the_title(),
      'url' => get_permalink(),
      'text' => wp_trim_words(get_the_excerpt(), 25),
      'author' => get_the_author(),
      'date' => get_the_date('j F Y'),
      'cat' => !empty($cats) ? $cats[0]->name : 'CATEGORIA',
      'img' => get_the_post_thumbnail_url(get_the_ID(), 'large') ?: 'https://picsum.photos/seed/nature/800/600',
    );
  }
}
$total_results = $news_query->found_posts;
wp_reset_postdata();
if (empty($cnr_cards)) {
  $total_results = 305;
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
}
$cnr_categorie = array('Società', 'Salute', 'Cultura', 'Ambiente', 'Innovazione');
?>

<!-- Hero News -->
<section class="cnr-hero cnr-hero-page bg-dark pt-5 pb-5" aria-labelledby="cnr-news-page-title">
  <div class="container-xxl">
    <div class="row">
      <div class="col-12 col-lg-7">
        <p class="text-white-50 mb-2">Sezione</p>
        <h1 id="cnr-news-page-title" class="cnr-hero-title text-white mt-0">News</h1>
        <p class="cnr-hero-summary text-white mt-0">Diam adipiscing vulputate suspendisse egestas varius enim. Arcu vulputate sapien varius sociis faucibus massa orci. Pellentesque habitant in velit urna, cras consectetur sagittis facilisis.</p>
      </div>
    </div>
  </div>
  <img src="https://picsum.photos/seed/impatto/900/500" class="tr-img" alt="">
</section>

<!-- Breadcrumb -->
<div class="container-xxl pt-4">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span class="separator" aria-hidden="true">/</span></li>
      <li class="breadcrumb-item active" aria-current="page">News</li>
    </ol>
  </nav>
</div>

<!-- Filtri e risultati -->
<section class="pt-4 pb-5" aria-label="Elenco news">
  <div class="container-xxl">
    <div class="row align-items-center mb-4">
      <div class="col-12 col-lg-8 mb-3 mb-lg-0">
        <div class="d-flex flex-wrap align-items-center gap-2">
          <span class="fw-bold me-2">Categoria Argomento</span>
          <button type="button" class="chip chip-primary"><span class="chip-label">Tutte</span></button>
          <?php foreach ($cnr_categorie as $cat) : ?>
            <button type="button" class="chip"><span class="chip-label"><?php echo esc_html($cat); ?></span></button>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-12 col-lg-4 text-lg-end">
        <span class="fw-bold me-3"><?php echo esc_html($total_results); ?> Risultati</span>
        <label class="visually-hidden" for="cnr-news-sort">Ordina per</label>
        <select id="cnr-news-sort" class="form-select d-inline-block w-auto">
          <option value="date">Ordina per: Più recenti</option>
          <option value="title">Ordina per: Titolo</option>
        </select>
      </div>
    </div>

    <div class="row">
      <?php foreach ($cnr_cards as $card) : ?>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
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
      <?php endforeach; ?>
    </div>

    <nav class="d-flex justify-content-center pt-4" aria-label="Paginazione news">
      <?php
      if ($news_query->max_num_pages > 1) {
        echo paginate_links(array(
          'total' => $news_query->max_num_pages,
          'current' => $paged,
          'type' => 'list',
          'prev_text' => '<svg class="icon icon-sm" aria-hidden="true"><use href="' . esc_url(get_template_directory_uri()) . '/static/svg/sprites.svg#it-chevron-left"></use></svg><span class="visually-hidden">Precedente</span>',
          'next_text' => '<svg class="icon icon-sm" aria-hidden="true"><use href="' . esc_url(get_template_directory_uri()) . '/static/svg/sprites.svg#it-chevron-right"></use></svg><span class="visually-hidden">Successiva</span>',
        ));
      } else {
        ?>
        <ul class="pagination mb-0">
          <li class="page-item disabled"><a class="page-link" href="#" aria-label="Precedente"><svg class="icon icon-sm" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-chevron-left"></use></svg></a></li>
          <li class="page-item active"><a class="page-link" href="#" aria-current="page">1</a></li>
          <li class="page-item"><a class="page-link" href="#">2</a></li>
          <li class="page-item"><a class="page-link" href="#">3</a></li>
          <li class="page-item"><a class="page-link" href="#" aria-label="Successiva"><svg class="icon icon-sm" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-chevron-right"></use></svg></a></li>
        </ul>
        <?php
      }
      ?>
    </nav>
  </div>
</section>

<?php
get_footer();
