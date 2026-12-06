<?php
/** Adatta al contratto comune gli ID già risolti dai consumatori secondari. */
require_once __DIR__ . '/product-documents.php';

function toroag_secondary_document($id, $url, $language) {
    if (!$id || !$url || esc_url($url) === '') {
        return null;
    }
    // Storico delle tre superfici: senza lingua ammesso solo nell'internazionale.
    return toroag_make_multilingual_document(
        (int) $id, get_the_title($id), $url, wp_get_post_terms($id, 'lingua_aggiuntiva'),
        $language === 'it' ? 'it' : 'international', $language !== 'it'
    );
}

/** Applicare allo scope locale: una card Doc-plus, una coltura o una pagina. */
function toroag_secondary_visible_documents(array $documents) {
    $documents = toroag_unique_documents_in_scope(array_filter($documents, static function ($document) {
        return $document && $document['visible'];
    }));
    $languages = [];
    foreach ($documents as $document) {
        if ($first = $document['filterable_languages'][0] ?? null) {
            $languages[$first['slug']] = $first;
        }
    }
    $order = array_flip(array_column(toroag_sort_document_languages(array_values($languages)), 'slug'));
    usort($documents, static function ($a, $b) use ($order) {
        return ($order[$a['filterable_languages'][0]['slug'] ?? ''] ?? PHP_INT_MAX)
            <=> ($order[$b['filterable_languages'][0]['slug'] ?? ''] ?? PHP_INT_MAX);
    });
    return $documents;
}

function toroag_secondary_is_multilingual($document) {
    return count($document['assigned_languages']) > 1;
}

/** Non inserire un indicatore con focus dentro un altro controllo interattivo. */
function toroag_secondary_document_badge($document, $language) {
    if (!toroag_secondary_is_multilingual($document)) {
        $single = $document['filterable_languages'][0] ?? null;
        if (!$single || $single['slug'] === 'italiano') return '';
        return $single['code'] === null ? esc_html($single['name']) : toroag_get_flag_html($single['slug']);
    }

    $root = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();
    $style = '/assets/css/product-documents.css';
    $script = '/assets/js/secondary-document-tooltip.js';
    wp_enqueue_style('toro-product-documents', $uri . $style, [], filemtime($root . $style));
    wp_enqueue_script('toro-secondary-document-tooltip', $uri . $script, [], filemtime($root . $script), true);

    $id = wp_unique_id('toro-document-languages-');
    $label = $language === 'it' ? __('Lingue del documento', 'toro-ag') : __('Document languages', 'toro-ag');
    return '<span class="toro-document-indicator d-inline-block flex-shrink-0">'
        . '<span class="toro-document-globe" data-document-globe data-secondary-document-globe tabindex="0" role="img" aria-label="' . esc_attr($label) . '" aria-describedby="' . esc_attr($id) . '">'
        . '<i class="bi bi-globe2" aria-hidden="true"></i></span>'
        . '<span class="toro-document-tooltip shadow-sm" id="' . esc_attr($id) . '" role="tooltip">'
        . esc_html(implode(', ', array_map('ta_product_document_language_label', $document['assigned_languages'])))
        . '</span></span>';
}
