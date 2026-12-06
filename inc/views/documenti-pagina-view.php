<?php
/** Lista italiana o card per lingua; i documenti multilingua hanno una sola riga. */
if (empty($documents)) return;

if (isset($title) && trim($title) !== '') {
    echo '<h3 class="text-start fs-4 fw-bold border-bottom ps-1 py-2 my-4">' . esc_html($title) . '</h3>';
}

$render_link = static function ($document) use ($current_lang) {
    $icon = toroag_get_icon_class($document['url']);
    echo '<div class="mb-2" data-secondary-document-id="' . esc_attr($document['id']) . '">';
    if (toroag_secondary_is_multilingual($document)) {
        echo toroag_secondary_document_badge($document, $current_lang) . ' ';
    }
    echo '<a href="' . esc_url($document['url']) . '" target="_blank" rel="noopener noreferrer" class="text-decoration-none">';
    echo esc_html($document['title']) . ' <i class="' . esc_attr($icon) . '" aria-hidden="true"></i></a></div>';
};

if ($current_lang === 'it') {
    echo '<div class="documents-list">';
    foreach ($documents as $document) $render_link($document);
    echo '</div>';
    return;
}

$groups = [];
foreach ($documents as $document) {
    $multi = toroag_secondary_is_multilingual($document);
    $language = $document['filterable_languages'][0] ?? null;
    // Prefisso separato per non confondere uno slug editoriale con un gruppo speciale.
    $key = $multi ? 'multi' : ($language ? 'lang:' . $language['slug'] : 'unassigned');
    if (!isset($groups[$key])) {
        $groups[$key] = [
            'label' => $multi ? __('Multilingual', 'toro-ag') : ($language ? ta_product_document_language_label($language) : ''),
            'flag' => !$multi && $language && $language['code'] !== null ? toroag_get_flag_html($language['slug']) : '',
            'documents' => [],
        ];
    }
    $groups[$key]['documents'][] = $document;
}

echo '<div class="row">';
foreach ($groups as $group) {
    echo '<div class="col-md-4 mb-4"><div class="card shadow-sm h-100">';
    if ($group['label'] !== '') {
        echo '<div class="card-header d-flex align-items-center">' . $group['flag'];
        echo ' <span class="ms-2 fw-bold">' . esc_html($group['label']) . '</span></div>';
    }
    echo '<div class="card-body small">';
    foreach ($group['documents'] as $document) $render_link($document);
    echo '</div></div></div>';
}
echo '</div>';
