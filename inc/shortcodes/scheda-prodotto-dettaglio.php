<?php
/** Shortcode documenti di prodotto e tipo prodotto. */

require_once dirname(__DIR__) . '/helpers/product-documents.php';

if (!function_exists('ta_product_documents_filter_string')) {
    function ta_product_documents_filter_string($name, $default) {
        do_action('wpml_register_single_string', 'Toro Product Documents Filter', $name, $default);
        return apply_filters('wpml_translate_single_string', $default, 'Toro Product Documents Filter', $name);
    }
}

function ta_enqueue_product_documents_assets() {
    $handle = 'toro-product-documents-filter';
    if (!wp_script_is($handle, 'enqueued')) {
        $file = '/assets/js/product-documents-filter.js';
        wp_enqueue_script($handle, get_stylesheet_directory_uri() . $file, [], filemtime(get_stylesheet_directory() . $file), true);
        wp_localize_script($handle, 'toroProductDocumentsFilter', [
            'currentLang' => toroag_product_documents_language(),
            'chooseLanguage' => ta_product_documents_filter_string('Choose language', 'Choose language'),
            'allLanguages' => ta_product_documents_filter_string('All languages', 'All languages'),
            'documentsLabel' => toroag_product_documents_language() === 'it' ? __('Documenti', 'toro-ag') : __('Documents', 'toro-ag'),
            'order' => toroag_get_language_order(),
        ]);
    }
    $style = '/assets/css/product-documents.css';
    wp_enqueue_style('toro-product-documents', get_stylesheet_directory_uri() . $style, [], filemtime(get_stylesheet_directory() . $style));
}

function ta_product_documents_controls() {
    ta_enqueue_product_documents_assets();
    if (toroag_product_documents_language() === 'it') {
        return;
    }
    ?>
    <div class="toro-product-documents-filter documenti-filter mb-3" data-product-documents-filter hidden>
        <h6 class="fw-bold mb-2 small"><?php echo esc_html(ta_product_documents_filter_string('Choose language', 'Choose language')); ?></h6>
        <div class="d-flex flex-wrap gap-1" data-product-documents-filter-controls></div>
    </div>
    <?php
}

function ta_product_document_language_label($language) {
    return $language['code'] === null ? $language['name'] : toroag_get_language_label($language['slug']);
}

function ta_render_product_document_row($document) {
    $multi = count($document['assigned_languages']) > 1;
    $tooltip = $multi ? wp_unique_id('toro-document-languages-') : '';
    $label = toroag_product_documents_language() === 'it' ? __('Lingue del documento', 'toro-ag') : __('Document languages', 'toro-ag');
    $icon = function_exists('toroag_get_icon_class') ? toroag_get_icon_class($document['url']) : '';
    ?>
    <div class="row align-items-start gx-2 mb-2" data-product-document
         data-document-id="<?php echo esc_attr($document['id']); ?>"
         data-language-status="<?php echo esc_attr($document['language_status']); ?>"
         data-assigned-languages="<?php echo esc_attr(wp_json_encode($document['assigned_languages'])); ?>"
         data-filterable-languages="<?php echo esc_attr(wp_json_encode($document['filterable_languages'])); ?>">
        <?php if ($document['filterable_languages']): ?>
        <div class="col-auto toro-document-indicator">
            <?php if ($multi): ?>
                <span class="toro-document-globe" data-document-globe tabindex="0" role="img" aria-label="<?php echo esc_attr($label); ?>" aria-describedby="<?php echo esc_attr($tooltip); ?>">
                    <i class="bi bi-globe2" aria-hidden="true"></i>
                </span>
                <span class="toro-document-tooltip shadow-sm" id="<?php echo esc_attr($tooltip); ?>" role="tooltip"><?php
                    echo esc_html(implode(', ', array_map('ta_product_document_language_label', $document['assigned_languages'])));
                ?></span>
            <?php endif; ?>
            <?php foreach ($document['filterable_languages'] as $language): ?>
                <span data-document-badge="<?php echo esc_attr($language['slug']); ?>" data-label="<?php echo esc_attr(ta_product_document_language_label($language)); ?>"<?php echo $multi ? ' hidden' : ''; ?>><?php
                    echo $language['code'] === null ? esc_html($language['name']) : toroag_get_flag_html($language['slug']);
                ?></span>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="col text-break">
            <a href="<?php echo esc_url($document['url']); ?>" class="doc-link d-block" target="_blank" rel="noopener noreferrer">
                <?php if ($icon): ?><i class="bi <?php echo esc_attr($icon); ?>" aria-hidden="true"></i><?php endif; ?>
                <?php echo esc_html($document['title']); ?>
            </a>
        </div>
    </div>
    <?php
}

function ta_render_documenti_prodotto_view(array $sections, bool $is_type, bool $inside_sidebar = false) {
    if (!$sections['sheets'] && !$sections['documents']) {
        return '';
    }
    ta_enqueue_product_documents_assets();
    $titles = [
        'sheets' => $is_type ? _n('Scheda Prodotto', 'Schede Prodotto', count($sections['sheets']), 'toro-ag') : ta_product_documents_filter_string('Schede', 'Schede'),
        'documents' => $is_type ? _n('Documento Prodotto', 'Documenti Prodotto', count($sections['documents']), 'toro-ag') : ta_product_documents_filter_string('Documenti', 'Documenti'),
    ];
    ob_start();
    if (!$inside_sidebar): ?>
        <div class="toro-product-documents-standalone" data-product-documents-sidebar<?php echo $is_type ? ' data-product-documents-default="all"' : ''; ?>>
            <?php ta_product_documents_controls(); ?>
    <?php endif; ?>
    <div class="product-documents<?php echo $is_type ? '' : ' card shadow-sm mb-4'; ?>" data-product-documents-card>
        <?php if (!$is_type): ?>
            <div class="card-header"><strong><?php echo esc_html(ta_product_documents_filter_string('Download', 'Download')); ?></strong></div>
            <div class="card-body small">
        <?php endif; ?>
        <?php foreach ($sections as $section => $documents): ?>
            <?php if (!$documents) continue; ?>
            <section class="product-documents-section<?php echo $is_type ? ' card shadow-sm mb-3' : ''; ?>" data-product-documents-section="<?php echo esc_attr($section); ?>">
                <?php if ($is_type): ?>
                    <div class="card-header"><strong><?php echo esc_html($titles[$section]); ?></strong></div>
                    <div class="card-body small">
                <?php else: ?>
                    <div class="card-subtitle text-body-secondary mb-2<?php echo $section === 'documents' && $sections['sheets'] ? ' mt-3' : ''; ?>"><?php echo esc_html($titles[$section]); ?>:</div>
                <?php endif; ?>
                <?php foreach ($documents as $document) ta_render_product_document_row($document); ?>
                <?php if ($is_type): ?></div><?php endif; ?>
            </section>
        <?php endforeach; ?>
        <?php if (!$is_type): ?></div><?php endif; ?>
    </div>
    <?php if (!$inside_sidebar): ?></div><?php endif; ?>
    <?php return ob_get_clean();
}

function ta_scheda_prodotto_dettaglio_shortcode($atts) {
    global $post;
    if (!$post || get_post_type($post) !== 'prodotto') {
        return '';
    }
    return ta_render_documenti_prodotto_view(
        toroag_collect_product_documents($post->ID, 'prodotto'), false, ($atts['sidebar'] ?? '') === '1'
    );
}

function ta_scheda_prodotto_tipo_shortcode() {
    $term = is_tax('tipo_di_prodotto') ? get_queried_object() : null;
    if (!$term || empty($term->term_id)) {
        return '';
    }
    return ta_render_documenti_prodotto_view(toroag_collect_product_documents($term->term_id, 'tipo_di_prodotto'), true);
}

add_action('init', static function () {
    add_shortcode('scheda_prodotto_dettaglio', 'ta_scheda_prodotto_dettaglio_shortcode');
    add_shortcode('scheda_prodotto_tipo_dettaglio', 'ta_scheda_prodotto_tipo_shortcode');
});
