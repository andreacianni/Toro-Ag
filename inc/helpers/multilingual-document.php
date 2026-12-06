<?php
/**
 * Contratto condiviso, senza raccolta di post/termini né risoluzione WPML.
 *
 * @package ToroAG
 */

require_once __DIR__ . '/language-registry.php';

/**
 * Ordina per catalogo, poi per nome alfabetico (slug come spareggio).
 */
function toroag_sort_document_languages( array $languages ) {
    $registry = toroag_get_language_registry();
    usort( $languages, static function ( $a, $b ) use ( $registry ) {
        $rank = ( $registry[ $a['slug'] ]['priority'] ?? PHP_INT_MAX )
            <=> ( $registry[ $b['slug'] ]['priority'] ?? PHP_INT_MAX );

        return $rank ?: (
            strcasecmp( remove_accents( $a['name'] ), remove_accents( $b['name'] ) )
            ?: strcmp( $a['slug'], $b['slug'] )
        );
    } );

    return $languages;
}

/**
 * Normalizza WP_Term[] (o liste di slug), false (nessun termine) o WP_Error.
 * Una lingua non registrata rimane assegnata e filtrabile, con code === null.
 * Un risultato parzialmente malformato conserva le lingue leggibili ma non è affidabile.
 */
function toroag_normalize_document_languages( $terms ) {
    if ( is_wp_error( $terms ) ) {
        return [ 'status' => 'error', 'error' => (string) $terms->get_error_code(), 'languages' => [] ];
    }

    if ( $terms === false || $terms === [] ) {
        return [ 'status' => 'unassigned', 'error' => null, 'languages' => [] ];
    }

    $registry = toroag_get_language_registry();
    $languages = [];
    $error = is_array( $terms ) ? null : 'invalid_language_terms';

    foreach ( is_array( $terms ) ? $terms : [] as $term ) {
        $slug = toroag_normalize_language_slug( is_object( $term ) ? ( $term->slug ?? null ) : $term );
        if ( $slug === '' || ( is_object( $term ) && isset( $term->taxonomy ) && $term->taxonomy !== 'lingua_aggiuntiva' ) ) {
            $error = 'invalid_language_term';
            continue;
        }

        if ( isset( $languages[ $slug ] ) ) {
            continue;
        }

        $known = $registry[ $slug ] ?? null;
        $name = is_object( $term ) && isset( $term->name ) && is_string( $term->name ) ? trim( $term->name ) : '';
        $languages[ $slug ] = [
            'slug' => $slug,
            'code' => $known['code'] ?? null,
            'name' => $name !== '' ? $name : ( $known['name'] ?? ucfirst( $slug ) ),
        ];
    }

    return [
        'status'    => $error === null ? 'assigned' : 'error',
        'error'     => $error,
        'languages' => toroag_sort_document_languages( array_values( $languages ) ),
    ];
}

/**
 * Contesti espliciti: it / international. La policy senza lingua spetta alla sezione.
 */
function toroag_document_language_visibility( array $normalized, string $context, bool $show_unassigned ) {
    if ( ! in_array( $context, [ 'it', 'international' ], true ) ) {
        throw new InvalidArgumentException( 'Contesto documento non valido.' );
    }

    $filterable = [];
    if ( $normalized['status'] === 'assigned' ) {
        $filterable = array_values( array_filter( $normalized['languages'], static function ( $language ) use ( $context ) {
            return ( $language['code'] === 'it' ) === ( $context === 'it' );
        } ) );
    }

    return [
        'visible'              => $filterable !== [] || ( $normalized['status'] === 'unassigned' && $show_unassigned ),
        'filterable_languages' => $filterable,
    ];
}

/**
 * Record serializzabile in JSON: assigned_languages e filterable_languages sono
 * array di oggetti {slug, code, name}. Il chiamante passa l'ID già risolto da WPML
 * e i termini SOLO di quel record; non si uniscono originale e traduzione.
 */
function toroag_make_multilingual_document(
    int $resolved_id,
    string $title,
    string $url,
    $terms,
    string $context,
    bool $show_unassigned
) {
    if ( $resolved_id < 1 ) {
        throw new InvalidArgumentException( 'ID documento risolto non valido.' );
    }

    $normalized = toroag_normalize_document_languages( $terms );

    return [
        'id'                 => $resolved_id,
        'title'              => $title,
        'url'                => $url,
        'assigned_languages' => $normalized['languages'],
        'language_status'    => $normalized['status'],
        'language_error'     => $normalized['error'],
    ] + toroag_document_language_visibility( $normalized, $context, $show_unassigned );
}

/**
 * Deduplica i record di UN prodotto e UNA sezione; mantiene l'ordine e il primo
 * record per ID risolto. Non usare su raccolte che aggregano prodotti o sezioni.
 */
function toroag_unique_documents_in_scope( array $documents ) {
    $unique = [];

    foreach ( $documents as $document ) {
        $unique[ $document['id'] ] = $unique[ $document['id'] ] ?? $document;
    }

    return array_values( $unique );
}
