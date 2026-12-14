<?php
/**
 * Template Name: Home CNR
 * Template Post Type: page
 *
 * Homepage CNR allineata alla tavola Figma "Desktop/HomePage" (CNR.UXD.026).
 * Le sezioni usano la libreria bootstrap-italia-cnr per le card; gli sfondi
 * di sezione (hero, news, impatto, portali, banner 5x1000) sono gestiti da
 * static/css/cnr-sections.css. Contenuti editoriali da WP_Query dove possibile;
 * i testi statici di base vengono dai mockup e vanno sostituiti dai contenuti reali.
 */

get_header();

$cnr_logo = get_stylesheet_directory_uri() . '/images/stemma-default.png';
$custom_logo_id = get_theme_mod('custom_logo');
if (has_custom_logo()) {
    $src = wp_get_attachment_image_src($custom_logo_id, 'full');
    if ($src) { $cnr_logo = esc_url($src[0]); }
}

// Ultime news per il carosello progetti (variante con fallback statici).
$cnr_news = new WP_Query(array(
    'post_type' => 'post',
    'posts_per_page' => 6,
    'post_status' => 'publish',
    'ignore_sticky_posts' => true,
));
$cnr_cards = array();
if ($cnr_news->have_posts()) {
    while ($cnr_news->have_posts()) {
        $cnr_news->the_post();
        $cats = get_the_category();
        $cnr_cards[] = array(
            'title' => get_the_title(),
            'url' => get_permalink(),
            'text' => wp_trim_words(get_the_excerpt(), 25),
            'author' => get_the_author(),
            'date' => get_the_date('j F Y'),
            'cat' => !empty($cats) ? $cats[0]->name : __('News', 'italiawp3'),
            'img' => get_the_post_thumbnail_url(get_the_ID(), 'large') ?: '',
        );
    }
    wp_reset_postdata();
}
if (empty($cnr_cards)) {
    for ($i = 0; $i < 3; $i++) {
        $cnr_cards[] = array(
            'title' => 'Titolo del contenuto editoriale',
            'url' => '#',
            'text' => "Questo è un testo breve che riassume il contenuto della pagina di destinazione in massimo tre o quattro righe, senza troncamento.",
            'author' => 'Nome Cognome',
            'date' => '22 aprile ' . date('Y'),
            'cat' => 'CATEGORIA',
            'img' => 'https://picsum.photos/seed/nature/800/600',
        );
    }
}
?>

<!-- 1. Hero -->
<section class="cnr-hero" aria-labelledby="cnr-hero-title">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-8">
                <h1 id="cnr-hero-title" class="cnr-hero-title">Il portale per chi si occupa di Ricerca</h1>
                <p class="cnr-hero-summary">Cosa vuoi trovare? Cosa stai cercando?</p>
                <form class="cnr-hero-search input-group" method="get" role="search" action="<?php echo esc_url(home_url('/')); ?>">
                    <label class="visually-hidden" for="cnr-hero-search-field">Cosa stai cercando?</label>
                    <input type="text" class="form-control" id="cnr-hero-search-field" name="s" placeholder="Cosa stai cercando?" required>
                    <button class="btn btn-primary" type="submit" aria-label="Cerca">
                        <svg class="icon" aria-hidden="true"><use href="<?php echo esc_url(get_template_directory_uri()); ?>/static/svg/sprites.svg#it-search"></use></svg>
                    </button>
                </form>
                <div class="cnr-hero-ctas">
                    <a class="btn btn-primary" href="#cnr-intro">Il CNR</a>
                    <a class="btn btn-outline-light" href="#cnr-portali">Come collaborare</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Intro -->
<section id="cnr-intro" class="cnr-section-intro">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-10">
                <h2 class="cnr-section-title">Promuoviamo il progresso della conoscenza</h2>
                <p class="cnr-section-summary">
                    Promuoviamo e coordiniamo l'integrazione e la valorizzazione della ricerca scientifica e tecnologica,
                    con l'obiettivo di produrre nuova conoscenza e favorirne l'applicazione a beneficio della società,
                    dell'economia e dell'ambiente. Siamo il maggior Ente non universitario coinvolto nei dottorati di
                    ricerca degli atenei italiani, con l'obiettivo di contribuire all'alta formazione dei giovani
                    mediante percorsi caratterizzati da altissimo profilo scientifico, innovazione e qualità della ricerca.
                </p>
                <a class="btn btn-primary" href="#">Scopri i progetti di ricerca</a>
            </div>
        </div>
    </div>
</section>

<!-- 3. Contatori -->
<section class="cnr-section-stats" aria-label="Numeri del CNR">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-4 mb-3 mb-md-0">
                <article class="it-card it-card-banner rounded shadow-sm">
                    <div class="it-card-inline-content">
                        <h3 class="it-card-title it-card-title-lg">131.000</h3>
                        <div class="it-card-body"><p class="it-card-text">Progetti conclusi</p></div>
                    </div>
                </article>
            </div>
            <div class="col-12 col-md-4 mb-3 mb-md-0">
                <article class="it-card it-card-banner rounded shadow-sm">
                    <div class="it-card-inline-content">
                        <h3 class="it-card-title it-card-title-lg">24.678</h3>
                        <div class="it-card-body"><p class="it-card-text">Sottotitolo</p></div>
                    </div>
                </article>
            </div>
            <div class="col-12 col-md-4 mb-3 mb-md-0">
                <article class="it-card it-card-banner rounded shadow-sm">
                    <div class="it-card-inline-content">
                        <h3 class="it-card-title it-card-title-lg">87.906</h3>
                        <div class="it-card-body"><p class="it-card-text">Sottotitolo</p></div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- 4. News + progetti -->
<section class="cnr-section-news" aria-labelledby="cnr-news-title">
    <div class="container">
        <div class="row align-items-end mb-4">
            <div class="col-12 col-lg-8">
                <h2 id="cnr-news-title" class="cnr-section-title">News</h2>
                <p class="cnr-section-summary">Diam adipiscing vulputate suspendisse egestas varius enim.</p>
            </div>
            <div class="col-12 col-lg-4 text-lg-end">
                <a class="btn btn-primary" href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: '#'); ?>">Scopri tutte le news</a>
            </div>
        </div>
        <h3 class="cnr-section-subtitle">I progetti di Ricerca</h3>
        <div class="row">
            <?php foreach ($cnr_cards as $card) : ?>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <article class="it-card it-card-image it-card-height-full rounded shadow-sm">
                        <?php if ($card['img']) : ?>
                        <div class="it-card-image-wrapper">
                            <div class="ratio ratio-16x9">
                                <figure class="figure img-full">
                                    <img src="<?php echo esc_url($card['img']); ?>" alt="<?php echo esc_attr($card['title']); ?>">
                                </figure>
                            </div>
                        </div>
                        <?php endif; ?>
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
    </div>
</section>

<!-- 5. Impatto -->
<section class="cnr-section-impact" aria-labelledby="cnr-impact-title">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h2 id="cnr-impact-title" class="cnr-section-title">Impatto del CNR</h2>
                <p class="cnr-section-summary">Diam adipiscing vulputate suspendisse egestas varius enim.</p>
            </div>
        </div>
        <div class="row">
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
                        <h3 class="it-card-title"><a href="#"><?php echo esc_html($area); ?></a></h3>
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

<!-- 6. Portali -->
<section id="cnr-portali" class="cnr-section-portals" aria-labelledby="cnr-portals-title">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h2 id="cnr-portals-title" class="cnr-section-title">I portali del CNR</h2>
                <p class="cnr-section-summary">Diam adipiscing vulputate suspendisse egestas varius enim.</p>
            </div>
        </div>
        <div class="row">
            <?php foreach (array('Almanacco della scienza', 'Portale IRIS', 'Outreach', 'URP') as $portal) : ?>
                <div class="col-12 col-md-6 col-lg-3 mb-3">
                    <article class="it-card it-card-banner rounded shadow-sm">
                        <div class="it-card-banner-icon-wrapper">
                            <img src="<?php echo $cnr_logo; ?>" alt="<?php echo esc_attr($portal); ?>">
                        </div>
                        <div class="it-card-inline-content">
                            <h3 class="it-card-title"><a href="#"><?php echo esc_html($portal); ?></a></h3>
                            <div class="it-card-body"><p class="it-card-text">Il catalogo delle ricerche</p></div>
                            <a href="#" class="it-card-link text-accent">Scopri di più</a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a class="btn btn-primary" href="#">Scopri tutti i portali</a>
        </div>
    </div>
</section>

<!-- 7. Banner 5x1000 -->
<section class="cnr-banner-5x1000" aria-labelledby="cnr-5x1000-title">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 col-lg-8">
                <h2 id="cnr-5x1000-title" class="cnr-section-title">Dona il 5x1000 alla Ricerca</h2>
                <p class="cnr-section-summary">Diam adipiscing vulputate suspendisse egestas varius enim.</p>
            </div>
            <div class="col-12 col-lg-4 text-lg-end">
                <a class="btn btn-primary" href="#">Scopri di più</a>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
