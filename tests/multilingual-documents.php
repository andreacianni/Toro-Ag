<?php
/** Tests isolati; non carica WordPress e non usa il database. */
if ( PHP_SAPI !== 'cli' ) {
    return;
}

class WP_Error {
    public function get_error_code() {
        return 'fixture_error';
    }
}

function is_wp_error( $value ) {
    return $value instanceof WP_Error;
}

function remove_accents( $name ) {
    return strtr( $name, [ 'À' => 'A', 'é' => 'e' ] );
}

function sanitize_title( $name ) {
    return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( remove_accents( $name ) ) ), '-' );
}

function translate( $label, $domain ) {
    return $domain === 'toro-ag' && $label === 'Polish' ? 'Polski' : $label;
}

function esc_html( $value ) {
    return htmlspecialchars( $value, ENT_QUOTES, 'UTF-8' );
}

function esc_attr( $value ) {
    return esc_html( $value );
}

function esc_url( $value ) {
    return esc_html( $value );
}

function plugins_url( $asset, $file ) {
    return 'https://example.invalid/wpml/' . $asset;
}

$asset_dir = getenv( 'TOROAG_TEST_WPML_PATH' );
define( 'WPML_PLUGIN_PATH', $asset_dir ?: __DIR__ . '/missing-wpml' );

require_once __DIR__ . '/../inc/helpers/language-flag.php';
require_once __DIR__ . '/../inc/helpers/multilingual-document.php';
require_once __DIR__ . '/../inc/helpers/additional-language-terms.php';

function check( $expected, $actual, $test ) {
    if ( $expected !== $actual ) {
        throw new RuntimeException( $test . ': ' . var_export( $actual, true ) );
    }
    echo 'PASS ', $test, PHP_EOL;
}

function term( $id, $slug, $name ) {
    return (object) [ 'term_id' => $id, 'slug' => $slug, 'name' => $name, 'parent' => 0, 'taxonomy' => 'lingua_aggiuntiva' ];
}

$registry = toroag_get_language_registry();
$slugs = [ 'inglese', 'arabo', 'francese', 'russo', 'tedesco', 'turco', 'spagnolo', 'italiano', 'portoghese', 'polacco', 'rumeno', 'olandese', 'greco', 'ungherese', 'ceco', 'serbo', 'svedese', 'bulgaro', 'danese', 'finlandese', 'albanese', 'afrikaans' ];
check( explode( ' ', 'en ar fr ru de tr es it pt pl ro nl el hu cs sr sv bg da fi sq af' ), array_column( $registry, 'code' ), 'catalogo: codici e ordine' );
check( array_combine( $slugs, range( 1, 22 ) ), toroag_get_language_order(), 'helper ordine: slug e priorità' );
check( [ 'pt-pt.svg', 'pl.svg', 'za.country.svg' ], array_column( array_intersect_key( $registry, array_flip( [ 'portoghese', 'polacco', 'afrikaans' ] ) ), 'asset' ), 'mapping PT / PL / ZA' );
check( 'Polski', toroag_get_language_label( 'polacco' ), 'label gettext' );
check( '', toroag_get_flag_html( '' ), 'helper bandiera: slug vuoto' );
check( '<span class="lang-flag-label">Legacy &lt;x&gt;</span>', toroag_get_flag_html( 'legacy <x>' ), 'fallback legacy con escaping' );
if ( $asset_dir ) {
    $missing_assets = [];
    foreach ( $registry as $slug => $language ) {
        $html = toroag_get_flag_html( $slug );
        if ( strpos( $html, 'src="https://example.invalid/wpml/res/flags/' . $language['asset'] . '"' ) === false
            || strpos( $html, 'class="lang-flag"' ) === false ) {
            $missing_assets[] = $slug;
        }
    }
    check( [], $missing_assets, 'asset WPML locali: 22 img.lang-flag' );
} else {
    check( '<span class="lang-flag-label">Polski</span>', toroag_get_flag_html( 'polacco' ), 'fallback con asset assente' );
}

$case = [ term( 902, 'zeta', 'Zeta' ), ' Inglese ', 'spagnolo', 'tedesco', 'francese', 'inglese', 'italiano', term( 901, 'alfa-legacy', 'Àlfa' ) ];
$it = toroag_make_multilingual_document( 7103, 'Manuale', '/manuale.pdf', $case, 'it', false );
$en = toroag_make_multilingual_document( 7103, 'Manuale', '/manuale.pdf', $case, 'international', false );
check( $it['assigned_languages'], $en['assigned_languages'], 'lingue assegnate indipendenti dal contesto' );
check( [ 'inglese', 'francese', 'tedesco', 'spagnolo', 'italiano', 'alfa-legacy', 'zeta' ], array_column( $en['assigned_languages'], 'slug' ), 'dedup e ordine catalogo + legacy alfabetico' );
check( [ 'italiano' ], array_column( $it['filterable_languages'], 'slug' ), 'contesto IT' );
check( [ 'inglese', 'francese', 'tedesco', 'spagnolo', 'alfa-legacy', 'zeta' ], array_column( $en['filterable_languages'], 'slug' ), 'contesto internazionale' );
check( [ true, true, 'assigned', null ], [ $it['visible'], $en['visible'], $en['language_status'], $en['filterable_languages'][4]['code'] ], 'misto visibile; legacy filtrabile con codice nullo' );
check( $en, json_decode( json_encode( $en ), true ), 'contratto JSON senza perdita' );
$visible = static function ( $terms, $context, $policy = false ) {
    return toroag_document_language_visibility( toroag_normalize_document_languages( $terms ), $context, $policy )['visible'];
};
check( [ false, false ], [ $visible( [ 'italiano' ], 'international', true ), $visible( [ 'francese' ], 'it', true ) ], 'esclusione fuori contesto' );
check( [ false, true ], [ $visible( false, 'it' ), $visible( [], 'international', true ) ], 'senza lingua: policy esplicita' );
check( [ 'status' => 'error', 'error' => 'fixture_error', 'languages' => [] ], toroag_normalize_document_languages( new WP_Error() ), 'WP_Error non equivale a nessuna lingua' );
check( [ 'error', false ], [ toroag_normalize_document_languages( [ 'inglese', null ] )['status'], $visible( [ 'inglese', null ], 'international', true ) ], 'termini malformati: errore, non fallback' );
$distinct = toroag_make_multilingual_document( 2445, $en['title'], $en['url'], [ 'inglese' ], 'international', false );
check( [ 7103, 2445 ], array_column( toroag_unique_documents_in_scope( [ $en, $en, $distinct ] ), 'id' ), 'dedup per ID, non per titolo o URL' );
check( [ $en ], toroag_unique_documents_in_scope( [ $en ] ), 'altro prodotto/sezione: nessuno stato condiviso' );

$legacy = term( 215, 'legacy', 'Legacy' );
$partial = toroag_plan_additional_language_terms( [ $legacy, term( 184, 'inglese', 'English' ), term( 207, 'afrikaans', 'Afrikaans' ) ] );
check( [ 'pronto', 20, 'riutilizza', 184, 'crea' ], [ $partial['status'], $partial['missing'], $partial['actions']['inglese']['action'], $partial['actions']['inglese']['terms'][0]['id'], $partial['actions']['albanese']['action'] ], 'simulazione: riusa ID e individua mancanti' );
$collision = toroag_plan_additional_language_terms( [ term( 184, 'inglese', 'Inglese' ), term( 216, 'en', 'Lingua inglese' ) ] );
check( [ 'bloccato', 'ambiguo' ], [ $collision['status'], $collision['actions']['inglese']['action'] ], 'simulazione: slug alternativo ambiguo blocca' );
$wrong_name = toroag_plan_additional_language_terms( [ term( 184, 'inglese', 'Francese' ) ] );
check( [ 'ambiguo', 'ambiguo' ], [ $wrong_name['actions']['inglese']['action'], $wrong_name['actions']['francese']['action'] ], 'simulazione: collisione nome/slug' );
check( 'errore', toroag_plan_additional_language_terms( new WP_Error() )['status'], 'simulazione: errore lettura' );
check( 'errore', toroag_plan_additional_language_terms( [ $legacy, $legacy ] )['status'], 'simulazione: inventario non valido' );
$complete = [ $legacy ];
foreach ( $registry as $language ) {
    $complete[] = term( 1000 + $language['priority'], $language['slug'], $language['name'] );
}
$plan = toroag_plan_additional_language_terms( $complete );
check( [ 'pronto', 0, 23, [ 'riutilizza' ] ], [ $plan['status'], $plan['missing'], count( $plan['inventory'] ), array_values( array_unique( array_column( $plan['actions'], 'action' ) ) ) ], 'fixture completa: zero mancanti, legacy preservato' );
check( $plan, toroag_plan_additional_language_terms( array_reverse( $complete ) ), 'simulazione stabile a inventario riordinato' );
