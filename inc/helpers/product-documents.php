<?php
/** Raccolta comune per shortcode e disponibilità di prodotto/tipo prodotto. */

require_once __DIR__ . '/multilingual-document.php';

function toroag_product_documents_language() {
    return defined('ICL_LANGUAGE_CODE') ? ICL_LANGUAGE_CODE : (apply_filters('wpml_current_language', null) ?: 'it');
}

/** Le relazioni Pods possono arrivare come ID, post o lista di righe. */
function toroag_product_document_relation_ids($value) {
    if (is_object($value)) {
        return toroag_product_document_relation_ids($value->ID ?? null);
    }
    if (is_array($value)) {
        if (isset($value['ID'])) {
            return toroag_product_document_relation_ids($value['ID']);
        }
        $ids = [];
        if (array_is_list($value)) {
            foreach ($value as $item) {
                foreach (toroag_product_document_relation_ids($item) as $id) {
                    $ids[] = $id;
                }
            }
        }
        return $ids;
    }
    return (is_int($value) || (is_string($value) && ctype_digit($value))) && (int) $value > 0 ? [(int) $value] : [];
}

/** Un risultato per contesto/richiesta, condiviso tra layout e renderer. */
function toroag_collect_product_documents($owner_id, $owner_type, bool $include_unassigned = false) {
    static $results = [];
    $is_type = $owner_type === 'tipo_di_prodotto';
    $current = toroag_product_documents_language();
    $default = apply_filters('wpml_default_language', null) ?: $current;
    // La policy storica di Documents non cambia quella della scheda prodotto.
    $show_unassigned = $is_type || $include_unassigned;
    $key = "$owner_type:$owner_id:$current:$default:" . (int) $show_unassigned;
    if (isset($results[$key])) {
        return $results[$key];
    }

    $context = $current === 'it' ? 'it' : 'international';
    $resolved_owner = apply_filters('wpml_object_id', $owner_id, $owner_type, true, $current) ?: $owner_id;
    $fallback_owner = apply_filters('wpml_object_id', $owner_id, $owner_type, true, $default) ?: $owner_id;
    $pod = function_exists('pods') ? pods($owner_type, $resolved_owner, ['lang' => $current]) : null;
    $has_pod = $pod && $pod->exists();
    $sections = [];
    foreach (['sheets' => ['scheda_prodotto', 'scheda-prodotto'], 'documents' => ['documento_prodotto', 'documento-prodotto']] as $section => [$field, $attachment_key]) {
        $field .= $is_type ? '_tipo' : '';
        $ids = toroag_product_document_relation_ids($has_pod ? $pod->field($field) : null);
        if (!$ids) {
            $raw = $is_type ? get_term_meta($fallback_owner, $field, false) : get_post_meta($fallback_owner, $field, false);
            $ids = toroag_product_document_relation_ids($raw);
        }

        $records = [];
        foreach (array_unique($ids) as $id) {
            $document_type = get_post_type($id);
            if (!$document_type) {
                continue;
            }
            $resolved = (int) (apply_filters('wpml_object_id', $id, $document_type, true, $current) ?: $id);
            $attachment = get_post_meta($resolved, $attachment_key, true);
            $url = $attachment ? wp_get_attachment_url($attachment) : false;
            if (!$url || esc_url($url) === '') {
                continue;
            }
            $record = toroag_make_multilingual_document(
                $resolved, get_the_title($resolved), $url,
                wp_get_post_terms($resolved, 'lingua_aggiuntiva'), $context, $show_unassigned
            );
            if ($record['visible']) {
                $records[] = $record;
            }
        }
        $records = toroag_unique_documents_in_scope($records);
        $languages = [];
        foreach ($records as $record) {
            $first = $record['filterable_languages'][0] ?? null;
            if ($first) {
                $languages[$first['slug']] = $first;
            }
        }
        $order = array_flip(array_column(toroag_sort_document_languages(array_values($languages)), 'slug'));
        usort($records, static function ($a, $b) use ($order) {
            return ($order[$a['filterable_languages'][0]['slug'] ?? ''] ?? PHP_INT_MAX)
                <=> ($order[$b['filterable_languages'][0]['slug'] ?? ''] ?? PHP_INT_MAX);
        });
        $sections[$section] = $records;
    }
    return $results[$key] = $sections;
}
