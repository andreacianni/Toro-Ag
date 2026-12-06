<?php
/** Vista Documents: stessi record in card e grid; i produttori legacy restano invariati. */
if (!$terms_data): ?>
    <p class="text-center"><?php esc_html_e('Non ci sono prodotti con Schede o Documenti da visualizzare', 'toro-ag'); ?></p>
    <?php return;
endif;

// Mantiene le ancore esistenti per la prima istanza; evita collisioni nella pagina.
$instance = wp_unique_prefixed_id('toro-documents-');
$used_ids = [];
$languages = [];
$counts = [];
$total = 0;
foreach ($terms_data as &$section) {
    $base_id = ($instance === 'toro-documents-1' ? '' : $instance . '-') . 'section-' . sanitize_title($section['term_name']);
    $section['anchor'] = isset($used_ids[$base_id]) ? wp_unique_id($base_id . '-') : $base_id;
    $used_ids[$base_id] = true;
    foreach ($section['products'] as &$product) {
        foreach (['schede', 'docs'] as $field) {
            foreach ($product[$field] as &$item) {
                if (!isset($item['filterable_languages'])) {
                    // Altra Documentazione: adatta solo la presentazione monolingua esistente.
                    $normalized = toroag_normalize_document_languages($item['lang'] === 'altre' ? [] : [$item['lang']]);
                    $item['assigned_languages'] = $item['filterable_languages'] = $normalized['languages'];
                    $item['language_status'] = $normalized['status'];
                    $item['id'] = ''; // Nessuna deduzione di ID o modifica della dedup legacy.
                }
                ++$total;
                $seen = [];
                foreach ($item['filterable_languages'] as $language) {
                    $slug = $language['slug'];
                    if (isset($seen[$slug])) continue;
                    $seen[$slug] = true;
                    $languages[$slug] = $language;
                    $counts[$slug] = ($counts[$slug] ?? 0) + 1;
                }
            }
            unset($item);
        }
    }
    unset($product);
}
unset($section);
$languages = toroag_sort_document_languages(array_values($languages));
$labels = ['schede' => __('Schede', 'toro-ag'), 'docs' => __('Documenti', 'toro-ag')];
$filter_label = __('Choose language:', 'toro-ag');
$all_label = __('All languages', 'toro-ag');
$count_label = $lang === 'it' ? __('Documenti', 'toro-ag') : __('Documents', 'toro-ag');

$render_filter = static function ($classes) use ($languages, $counts, $total, $filter_label, $all_label, $count_label) {
    if (!$languages) return;
    $options = array_merge($languages, [['slug' => '', 'name' => $all_label, 'code' => null]]);
    ?>
    <div class="documenti-filter <?php echo esc_attr($classes); ?>" data-documents-filter>
        <p class="fw-bold mb-2 small"><?php echo esc_html($filter_label); ?></p>
        <div class="d-flex flex-wrap gap-1" role="group" aria-label="<?php echo esc_attr($filter_label); ?>">
            <?php foreach ($options as $language):
                $slug = $language['slug'];
                $label = $slug === '' ? $all_label : ta_product_document_language_label($language);
                $count = $slug === '' ? $total : $counts[$slug];
                $filter_caption = $label . ' — ' . $count_label . ': ' . $count;
                ?>
                <button type="button" class="filter-flag btn btn-sm btn-outline-secondary p-1<?php echo $slug === '' ? ' active' : ''; ?>"
                        data-documents-lang="<?php echo esc_attr($slug); ?>" data-document-count="<?php echo esc_attr($count); ?>"
                        aria-pressed="<?php echo $slug === '' ? 'true' : 'false'; ?>" title="<?php echo esc_attr($label . ' (' . $count . ')'); ?>"
                        aria-label="<?php echo esc_attr($filter_caption); ?>">
                    <span aria-hidden="true"><?php
                        if ($slug === '') echo '<i class="bi bi-globe2"></i>';
                        elseif ($language['code'] === null) echo esc_html($label);
                        else echo toroag_get_flag_html($slug);
                    ?></span>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
};

$render_title = static function ($product) {
    $link = $product['ID'] ? get_permalink($product['ID']) : false;
    if ($link): ?>
        <a href="<?php echo esc_url($link); ?>" class="prod-link"><?php echo esc_html($product['title']); ?></a>
    <?php else:
        echo esc_html($product['title']);
    endif;
};

$render_documents = static function ($product, $field, $grid) use ($labels) {
    ?>
    <div<?php echo $grid ? ' class="toro-documents-grid-column"' : ''; ?> data-documents-group="<?php echo esc_attr($field); ?>"
         role="group" aria-label="<?php echo esc_attr($labels[$field]); ?>">
        <?php if ($product[$field]): ?>
            <p class="card-subtitle text-body-secondary mb-2<?php echo $grid ? ' d-md-none' : ''; ?>"><?php echo esc_html($labels[$field]); ?>:</p>
            <?php foreach ($product[$field] as $document) ta_render_product_document_row($document); ?>
        <?php endif; ?>
    </div>
    <?php
};
?>

<div class="row toro-documents" data-documents-root data-documents-layout="<?php echo esc_attr($layout); ?>"
     data-documents-language="<?php echo esc_attr($lang); ?>" data-documents-count-label="<?php echo esc_attr($count_label); ?>">
    <div class="col-lg-3 d-none d-lg-block">
        <div class="documenti-sidebar position-sticky" style="top: 140px;">
            <?php if ($lang !== 'it') $render_filter('mb-3'); ?>
            <nav class="documenti-nav" aria-label="<?php esc_attr_e('Navigation', 'toro-ag'); ?>" data-documents-nav>
                <p class="fw-bold mb-2 small"><?php esc_html_e('Navigation', 'toro-ag'); ?></p>
                <div class="nav-sections">
                    <?php foreach ($terms_data as $section): ?>
                        <div class="nav-section-item mb-1" data-documents-nav-item>
                            <a href="#<?php echo esc_attr($section['anchor']); ?>" class="nav-link-section text-decoration-none d-block py-1 px-2 rounded small">
                                <?php echo esc_html($section['term_name']); ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </nav>
        </div>
    </div>

    <div class="col-lg-9">
        <?php if ($lang !== 'it') $render_filter('d-lg-none mb-4'); ?>
        <p class="visually-hidden" role="status" data-documents-status></p>
        <?php foreach ($terms_data as $section): ?>
            <section id="<?php echo esc_attr($section['anchor']); ?>" class="documenti-section" data-documents-section>
                <h4 class="text-bg-white text-start ps-2 py-2 my-4 border-bottom">
                    <?php if (!empty($section['term_link'])): ?>
                        <a href="<?php echo esc_url($section['term_link']); ?>" class="text-decoration-none"><?php echo esc_html($section['term_name']); ?></a>
                    <?php else: ?>
                        <?php echo esc_html($section['term_name']); ?>
                    <?php endif; ?>
                </h4>
                <?php if ($layout === 'card'): ?>
                    <div class="row g-3 mb-5 documenti-download-grid">
                        <?php foreach ($section['products'] as $product): ?>
                            <div class="col-12 col-md-6 col-xl-4 product-item" data-documents-product>
                                <div class="card h-100 shadow-sm">
                                    <div class="card-header"><p class="card-title mb-0 fw-bold text-start"><?php $render_title($product); ?></p></div>
                                    <div class="card-body small">
                                        <?php if ($product['schede']) $render_documents($product, 'schede', false); ?>
                                        <?php if ($product['docs']) $render_documents($product, 'docs', false); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="documenti-download-list mb-5">
                        <div class="toro-documents-grid list-group-item list-group-item-dark fw-bold d-none d-md-grid" aria-hidden="true">
                            <span><?php esc_html_e('Prodotti', 'toro-ag'); ?></span>
                            <span><?php echo esc_html($labels['schede']); ?></span>
                            <span><?php echo esc_html($labels['docs']); ?></span>
                        </div>
                        <ul class="list-group ps-0">
                            <?php foreach ($section['products'] as $product): ?>
                                <li class="list-group-item toro-documents-grid" data-documents-product>
                                    <p class="fw-bold mb-0 text-break"><?php $render_title($product); ?></p>
                                    <?php $render_documents($product, 'schede', true); ?>
                                    <?php $render_documents($product, 'docs', true); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    </div>
</div>
