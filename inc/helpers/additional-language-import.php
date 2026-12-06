<?php
/**
 * Servizio WordPress condiviso dai due adattatori manuali. Nessun hook di avvio.
 *
 * @package ToroAG
 */

require_once __DIR__ . '/additional-language-terms.php';

function toroag_additional_terms_can_manage() {
    $tax = get_taxonomy( 'lingua_aggiuntiva' );

    return $tax && ! empty( $tax->cap->manage_terms )
        && current_user_can( 'manage_options' ) && current_user_can( $tax->cap->manage_terms );
}

/**
 * Inventario non memorizzato nella cache di query. Il piano non scrive termini,
 * opzioni o lock. L'hash lega approvazione, ambiente e inventario completo.
 */
function toroag_read_additional_terms_plan() {
    $taxonomy = 'lingua_aggiuntiva';
    $report = [ 'site' => home_url( '/' ), 'plan_hash' => null ];

    if ( ! taxonomy_exists( $taxonomy ) ) {
        return $report + [ 'status' => 'errore', 'error' => 'missing_taxonomy' ];
    }
    if ( apply_filters( 'wpml_is_translated_taxonomy', false, $taxonomy ) ) {
        return $report + [ 'status' => 'bloccato', 'error' => 'translated_taxonomy' ];
    }

    $plan = toroag_plan_additional_language_terms( get_terms( [
        'taxonomy'               => $taxonomy,
        'hide_empty'             => false,
        'fields'                 => 'all',
        'suppress_filter'        => true,
        'cache_results'          => false,
        'update_term_meta_cache' => false,
    ] ) );

    if ( $plan['status'] === 'pronto' ) {
        $serialized = wp_json_encode( [ wp_normalize_path( ABSPATH ), get_current_blog_id(), $report['site'], $taxonomy, $plan ] );
        if ( ! is_string( $serialized ) ) {
            return $report + [ 'status' => 'errore', 'error' => 'invalid_plan_encoding' ];
        }

        $report['plan_hash'] = hash( 'sha256', $serialized );
    }

    return $report + $plan;
}

function toroag_simulate_additional_terms_import() {
    $plan = toroag_read_additional_terms_plan();
    unset( $plan['inventory'] );

    return $plan;
}

/**
 * Lock MySQL/MariaDB di sessione, senza stato persistente né timeout arbitrari.
 * DB primario/connessione devono essere gli stessi usati per le scritture.
 */
function toroag_additional_terms_lock_query( $sql, ...$args ) {
    global $wpdb;

    $previous = $wpdb->suppress_errors( true );
    try {
        return $wpdb->get_var( $wpdb->prepare( $sql, ...$args ) );
    } finally {
        $wpdb->suppress_errors( $previous );
    }
}

function toroag_apply_additional_terms_import( $approved_hash ) {
    global $wpdb;
    static $running = false;

    $site = home_url( '/' );
    $created = [];
    $stop = static function ( $code, array $extra = [] ) use ( $site, &$created ) {
        return [ 'site' => $site, 'status' => 'bloccato', 'error' => $code, 'created' => $created ] + $extra;
    };

    if ( ! toroag_additional_terms_can_manage() ) {
        return $stop( 'forbidden' );
    }
    if ( ! is_string( $approved_hash ) || ! preg_match( '/\A[a-f0-9]{64}\z/', $approved_hash ) ) {
        return $stop( 'invalid_approval' );
    }
    if ( $running ) {
        return $stop( 'import_running' );
    }
    if ( ! defined( 'DB_NAME' ) || empty( $wpdb->term_taxonomy ) ) {
        return $stop( 'lock_unavailable' );
    }

    // Stesso lock per CLI e admin, anche se raggiunti con URL diversi.
    $key = hash( 'sha256', DB_NAME . ':' . $wpdb->term_taxonomy . ':toroag:lingua_aggiuntiva' );
    $owner = toroag_additional_terms_lock_query(
        'SELECT CASE GET_LOCK(%s, 0) WHEN 1 THEN CONNECTION_ID() WHEN 0 THEN 0 ELSE NULL END',
        $key
    );
    if ( $owner === null || ! ctype_digit( (string) $owner ) ) {
        return $stop( 'lock_unavailable' );
    }
    if ( (int) $owner === 0 ) {
        return $stop( 'import_running' );
    }

    $running = true;
    $owns_lock = static function () use ( $owner, $key ) {
        return (int) toroag_additional_terms_lock_query(
            'SELECT CASE WHEN CONNECTION_ID() = %d AND IS_USED_LOCK(%s) = CONNECTION_ID() THEN 1 ELSE 0 END',
            $owner,
            $key
        ) === 1;
    };

    try {
        // Ricostruzione obbligatoria sul sito corrente, sotto lock, prima delle scritture.
        $plan = toroag_read_additional_terms_plan();
        if ( $plan['status'] !== 'pronto' ) {
            return $stop( $plan['error'] ?? 'ambiguous_plan' );
        }
        if ( ! hash_equals( $plan['plan_hash'], $approved_hash ) ) {
            return $stop( 'plan_changed' );
        }

        $before = array_column( $plan['inventory'], null, 'id' );
        $taxonomy = 'lingua_aggiuntiva';
        foreach ( $plan['actions'] as $slug => $entry ) {
            if ( $entry['action'] !== 'crea' ) {
                continue;
            }

            if ( ! $owns_lock() ) {
                return $stop( 'lock_lost' );
            }

            // Il core può restituire un ID esistente in caso di collisione.
            // Registra solo ID per cui WordPress emette davvero created_term.
            $observed = [];
            $on_created = static function ( $id, $tt_id, $created_taxonomy ) use ( $taxonomy, &$observed ) {
                if ( $created_taxonomy === $taxonomy ) {
                    $observed[ (int) $id ] = true;
                }
            };
            add_action( 'created_term', $on_created, 10, 3 );
            try {
                $result = wp_insert_term( $entry['name'], $taxonomy, [ 'slug' => $slug, 'parent' => 0 ] );
            } finally {
                remove_action( 'created_term', $on_created, 10 );
            }

            if ( is_wp_error( $result ) ) {
                return $stop( 'insert_failed', [ 'slug' => $slug, 'detail' => $result->get_error_code() ] );
            }

            $id = (int) $result['term_id'];
            if ( isset( $before[ $id ] ) || ! isset( $observed[ $id ] ) ) {
                return $stop( 'unexpected_existing_term', [ 'slug' => $slug ] );
            }
            $created[ $slug ] = $id;
            $term = get_term( $id, $taxonomy );
            if ( ! $term || is_wp_error( $term ) || $term->slug !== $slug || $term->name !== $entry['name'] || (int) $term->parent !== 0 ) {
                return $stop( 'unexpected_inserted_term', [ 'slug' => $slug ] );
            }

            $before[ $id ] = [ 'id' => $id, 'slug' => $slug, 'name' => $entry['name'], 'parent' => 0 ];
        }

        $after = toroag_read_additional_terms_plan();
        if ( ! $owns_lock() ) {
            return $stop( 'lock_lost' );
        }

        ksort( $before, SORT_NUMERIC );
        if ( $after['status'] !== 'pronto' || $after['missing'] !== 0 || array_values( $before ) !== $after['inventory'] ) {
            return $stop( 'verification_failed', [ 'missing' => $after['missing'] ?? null ] );
        }

        return [ 'site' => $site, 'status' => 'completato', 'created' => $created, 'missing' => 0 ];
    } finally {
        try {
            toroag_additional_terms_lock_query(
                'SELECT CASE WHEN CONNECTION_ID() = %d THEN RELEASE_LOCK(%s) ELSE 0 END',
                $owner,
                $key
            );
        } finally {
            $running = false;
        }
    }
}
