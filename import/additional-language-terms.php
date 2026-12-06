<?php
/**
 * Adattatore WP-CLI facoltativo per il locale. Non caricato dal tema.
 * wp --path=<wp> --url=<sito> eval-file <file> plan --use-include
 * wp --path=<wp> --url=<sito> --user=<admin> eval-file <file> apply <plan_hash> --use-include
 *
 * @package ToroAG
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
    return;
}

require_once dirname( __DIR__ ) . '/inc/helpers/additional-language-import.php';

$args = $args ?? [];
$mode = $args[0] ?? 'plan';
if ( ! in_array( $mode, [ 'plan', 'apply' ], true ) || count( $args ) > ( $mode === 'plan' ? 1 : 2 )
    || ( $mode === 'apply' && ! isset( $args[1] ) ) ) {
    WP_CLI::error( 'Specificare plan oppure apply <plan_hash> (usare --use-include).' );
    return;
}

$report = $mode === 'plan'
    ? toroag_simulate_additional_terms_import()
    : toroag_apply_additional_terms_import( $args[1] );

WP_CLI::log( wp_json_encode( $report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
if ( ! in_array( $report['status'], [ 'pronto', 'completato' ], true ) ) {
    WP_CLI::halt( 1 );
}
