<?php
/**
 * Pianificazione senza scritture per il bootstrap dei termini editoriali.
 *
 * @package ToroAG
 */

require_once __DIR__ . '/language-registry.php';

/**
 * Inventario completo WP_Term[] o WP_Error. Una collisione per nome o codice con
 * slug diverso non autorizza né un duplicato né una rinomina: serve revisione.
 */
function toroag_plan_additional_language_terms( $terms ) {
    $error = static function ( $code ) {
        return [ 'status' => 'errore', 'error' => $code, 'missing' => null, 'actions' => [] ];
    };

    if ( is_wp_error( $terms ) ) {
        return $error( $terms->get_error_code() );
    }
    if ( ! is_array( $terms ) ) {
        return $error( 'invalid_inventory' );
    }

    $inventory = [];
    foreach ( $terms as $term ) {
        if ( ! is_object( $term ) || ( $term->taxonomy ?? '' ) !== 'lingua_aggiuntiva'
            || (int) ( $term->term_id ?? 0 ) < 1 || ! is_string( $term->slug ?? null ) || $term->slug === ''
            || ! is_string( $term->name ?? null ) || trim( $term->name ) === '' || ! isset( $term->parent )
            || isset( $inventory[ $term->term_id ] ) ) {
            return $error( 'invalid_inventory_term' );
        }

        $inventory[ $term->term_id ] = [
            'id'     => (int) $term->term_id,
            'slug'   => $term->slug,
            'name'   => $term->name,
            'parent' => (int) $term->parent,
        ];
    }
    ksort( $inventory, SORT_NUMERIC );

    $ambiguous = false;
    $missing = 0;
    $actions = [];

    foreach ( toroag_get_language_registry() as $slug => $language ) {
        $names = [ sanitize_title( $language['name'] ), sanitize_title( $language['label'] ) ];
        $matches = [];

        foreach ( $inventory as $term ) {
            if ( in_array( $term['slug'], [ $slug, $language['code'] ], true )
                || in_array( $term['slug'], $names, true )
                || in_array( sanitize_title( $term['name'] ), $names, true ) ) {
                $matches[] = $term;
            }
        }

        if ( ! $matches ) {
            $action = 'crea';
            $missing++;
        } elseif ( count( $matches ) === 1 && $matches[0]['slug'] === $slug
            && in_array( sanitize_title( $matches[0]['name'] ), $names, true ) ) {
            $action = 'riutilizza';
        } else {
            $action = 'ambiguo';
            $ambiguous = true;
        }

        $actions[ $slug ] = [
            'action' => $action,
            'name'   => $language['name'],
            'terms'  => $matches,
        ];
    }

    return [
        'status'    => $ambiguous ? 'bloccato' : 'pronto',
        'missing'   => $missing,
        'actions'   => $actions,
        'inventory' => array_values( $inventory ),
    ];
}
