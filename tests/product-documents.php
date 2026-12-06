<?php
/** Fixture standalone dello STEP 05: nessun bootstrap WordPress o DB. */

require_once dirname(__DIR__) . '/inc/helpers/product-documents.php';

final class WP_Error {
    public function get_error_code() { return 'fixture_error'; }
}
function is_wp_error($value) { return $value instanceof WP_Error; }
function remove_accents($value) { return $value; }
function esc_url($value) { return $value; }
function apply_filters($name, $value, ...$args) {
    if ($name === 'wpml_current_language') return $GLOBALS['fixture_lang'];
    if ($name === 'wpml_default_language') return 'it';
    if ($name === 'wpml_object_id' && $args[0] === 'documenti_prodotto' && $args[2] === 'en' && in_array($value, [10, 11], true)) return 12;
    return $value;
}
function pods($type, $id, $args) {
    return $type === 'prodotto' ? new class {
        public function exists() { return true; }
        public function field($field) {
            return $field === 'scheda_prodotto' ? ['ID' => 12] : [10, ['ID' => 11], (object) ['ID' => 13], 14, 15, 16, 17];
        }
    } : null;
}
function get_term_meta($id, $field, $single) {
    return $field === 'documento_prodotto_tipo' ? [[12, 14, 15]] : [];
}
function get_post_type($id) { return $id >= 10 && $id <= 17 ? 'documenti_prodotto' : false; }
function get_post_meta($id, $key, $single) { return $id !== 17 ? 99 : 0; }
function wp_get_attachment_url($id) { return 'https://fixture.invalid/shared.pdf'; }
function get_the_title($id) { return "Document $id"; }
function wp_get_post_terms($id, $taxonomy) {
    return [10 => ['italiano'], 11 => ['francese'], 12 => ['inglese', 'italiano', 'francese'],
        13 => ['inglese'], 14 => [], 15 => new WP_Error(), 16 => ['legacy'], 17 => ['inglese']][$id];
}
function check($ok, $label) {
    if (!$ok) throw new RuntimeException($label);
    echo "PASS $label\n";
}

$GLOBALS['fixture_lang'] = 'en';
$en = toroag_collect_product_documents(1, 'prodotto');
check(array_column($en['documents'], 'id') === [12, 13, 16], 'Deduplica alias risolti; stesso URL non unisce ID; esclude errori, assenti e file mancanti');
check(array_column($en['sheets'], 'id') === [12], 'Non deduplica fra sezioni');
check(array_column($en['documents'][0]['filterable_languages'], 'slug') === ['inglese', 'francese'], 'Contesto internazionale: lingue esatte del record risolto');
check(count($en['documents'][0]['assigned_languages']) === 3 && $en['documents'][2]['filterable_languages'][0]['code'] === null, 'Contratto: assegnazioni complete e legacy filtrabile');
$type = toroag_collect_product_documents(2, 'tipo_di_prodotto');
check(array_column($type['documents'], 'id') === [12, 14] && $type['documents'][1]['language_status'] === 'unassigned', 'Tipo prodotto: fallback metadati e policy senza lingua, escluso errore');
$GLOBALS['fixture_lang'] = 'it';
$it = toroag_collect_product_documents(1, 'prodotto');
check(array_column($it['documents'], 'id') === [10], 'Italiano: conserva la risoluzione e non mostra documenti solo esteri');
check(array_column($it['sheets'][0]['filterable_languages'], 'slug') === ['italiano'], 'Record misto disponibile anche in IT, cache distinta per lingua');
$type_it = toroag_collect_product_documents(2, 'tipo_di_prodotto');
check(array_column($type_it['documents'], 'id') === [12, 14], 'Tipo prodotto IT: senza lingua resta disponibile');
