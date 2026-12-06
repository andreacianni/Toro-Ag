<?php
/** Shortcode [brochure_coltura_dettaglio layout="card" titolo="…"]. */
require_once dirname(__DIR__) . '/helpers/secondary-documents.php';

/** Raccolta unica per visualizzazione e disponibilità del layout coltura. */
function toroag_collect_brochure_coltura($owner_id) {
    static $results = [];
    $current = toroag_product_documents_language();
    $key = "$owner_id:$current";
    if (isset($results[$key])) return $results[$key];

    $default = apply_filters('wpml_default_language', null);
    $term_id = apply_filters('wpml_object_id', $owner_id, 'coltura', true, $current) ?: $owner_id;
    $pod = pods('coltura', $term_id, ['lang' => $current]);
    $items = ($pod && $pod->exists()) ? $pod->field('brochure_coltura') : [];
    if (empty($items)) {
        $fallback = apply_filters('wpml_object_id', $owner_id, 'coltura', true, $default) ?: $owner_id;
        $items = get_term_meta($fallback, 'brochure_coltura', false);
    }

    $records = [];
    foreach (toroag_product_document_relation_ids($items) as $id) {
        $id = apply_filters('wpml_object_id', $id, 'brochure_coltura', true, $current) ?: $id;
        $file = get_post_meta($id, 'brochure-file', true);
        $record = toroag_secondary_document($id, $file ? wp_get_attachment_url($file) : '', $current);
        if (!$record || !$record['visible']) continue;
        $cover = get_post_meta($id, 'brochure-img', true);
        $record['image_url'] = $cover ? wp_get_attachment_url($cover) : '';
        $records[] = $record;
    }
    return $results[$key] = toroag_secondary_visible_documents($records);
}

function ta_render_brochure_coltura_view($brochure_data, $layout = 'card') {
    if (!$brochure_data) return '';
    $current = toroag_product_documents_language();
    ob_start(); ?>
    <div class="coltura-brochure">
        <?php if ($layout === 'card'): ?>
            <h5 class="fw-bold border-bottom px-3 py-2 mb-4"><?php esc_html_e('Scarica la Brochure', 'toro-ag'); ?></h5>
        <?php endif; ?>
        <?php foreach ($brochure_data as $item):
            $badge = toroag_secondary_document_badge($item, $current);
            $multi = toroag_secondary_is_multilingual($item);
            $icon = toroag_get_icon_class($item['url']);
            $url = esc_url($item['url']);
            if ($layout === 'card'): ?>
                <div class="card h-100 brochure-card shadow-sm mb-4" data-secondary-document-id="<?php echo esc_attr($item['id']); ?>">
                    <?php if (!empty($item['image_url'])): ?>
                        <?php if (!$multi): ?><a href="<?php echo $url; ?>" target="_blank" rel="noopener noreferrer" class="d-block h-100"><?php endif; ?>
                        <img src="<?php echo esc_url($item['image_url']); ?>" class="card-img-top h-100" alt="<?php echo esc_attr($item['title']); ?>" style="object-fit: cover; object-position: center;">
                        <?php if (!$multi): ?></a><?php endif; ?>
                    <?php else: ?>
                        <div class="card-img-top d-flex align-items-center justify-content-center bg-light h-100">
                            <i class="bi <?php echo esc_attr($icon); ?> display-4 text-muted" aria-hidden="true"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body text-center border-top">
                        <?php if ($multi): ?><span class="position-relative z-2"><?php echo $badge; ?></span><?php endif; ?>
                        <a href="<?php echo $url; ?>" class="text-decoration-none<?php echo $multi ? ' stretched-link' : ''; ?>" target="_blank" rel="noopener noreferrer">
                            <?php if (!$multi) echo $badge . ' '; ?>
                            <?php echo esc_html($item['title']); ?> <i class="bi <?php echo esc_attr($icon); ?>" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="row align-items-start mb-2" data-secondary-document-id="<?php echo esc_attr($item['id']); ?>">
                    <?php if ($badge !== ''): ?><div class="col-auto"><?php echo $badge; ?></div><?php endif; ?>
                    <div class="col">
                        <a href="<?php echo $url; ?>" class="doc-link d-block mb-1" target="_blank" rel="noopener noreferrer">
                            <?php echo esc_html($item['title']); ?> <i class="bi <?php echo esc_attr($icon); ?>" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <?php return ob_get_clean();
}

add_action('init', static function () {
    add_shortcode('brochure_coltura_dettaglio', 'ta_brochure_coltura_dettaglio_shortcode');
});

function ta_brochure_coltura_dettaglio_shortcode($atts) {
    $term = is_tax('coltura') ? get_queried_object() : null;
    if (!$term || empty($term->term_id)) return '';
    $atts = shortcode_atts(['layout' => 'card', 'titolo' => ''], $atts, 'brochure_coltura_dettaglio');
    $documents = toroag_collect_brochure_coltura($term->term_id);
    if (!$documents) return '';
    $title = sanitize_text_field($atts['titolo']);
    $heading = $title !== '' ? '<h3 class="text-start fs-4 fw-bold border-bottom ps-1 py-2 my-4">' . esc_html($title) . '</h3>' : '';
    return $heading . ta_render_brochure_coltura_view($documents, $atts['layout'] === 'list' ? 'list' : 'card');
}
