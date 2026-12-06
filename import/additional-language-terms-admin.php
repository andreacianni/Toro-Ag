<?php
/**
 * Plugin Name: Toro AG — Import temporaneo lingue aggiuntive
 * Description: Simulazione e creazione controllata dei soli termini mancanti.
 *
 * Adattatore opzionale: copiare questo solo file in mu-plugins dopo approvazione,
 * con il servizio presente nel tema child attivo. Rimuovere il file dopo verifica.
 *
 * @package ToroAG
 */

if ( ! defined( 'ABSPATH' ) ) {
    return;
}

add_action( 'admin_menu', static function () {
    $service = get_stylesheet_directory() . '/inc/helpers/additional-language-import.php';
    if ( ! is_readable( $service ) ) {
        return;
    }
    require_once $service;

    if ( ! toroag_additional_terms_can_manage() ) {
        return;
    }

    $hook = add_management_page(
        'Import lingue aggiuntive',
        'Import lingue aggiuntive',
        'manage_options',
        'toroag-additional-language-terms',
        'toroag_terms_admin_page'
    );
    if ( $hook ) {
        add_action( 'load-' . $hook, 'nocache_headers' );
    }
} );

function toroag_terms_admin_post_field( $field ) {
    return isset( $_POST[ $field ] ) && is_string( $_POST[ $field ] ) ? wp_unslash( $_POST[ $field ] ) : '';
}

function toroag_terms_admin_request() {
    if ( ! function_exists( 'toroag_additional_terms_can_manage' ) || ! toroag_additional_terms_can_manage() ) {
        wp_die( 'Non hai il permesso di gestire le lingue aggiuntive.', '', [ 'response' => 403 ] );
        return null;
    }
    if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) !== 'POST' ) {
        return null;
    }

    $mode = toroag_terms_admin_post_field( 'toroag_mode' );
    $hash = toroag_terms_admin_post_field( 'toroag_plan_hash' );
    if ( $mode === 'plan' ) {
        $action = 'toroag_terms_plan';
    } elseif ( $mode === 'apply' && preg_match( '/\A[a-f0-9]{64}\z/', $hash )
        && toroag_terms_admin_post_field( 'toroag_confirm' ) === 'yes' ) {
        $action = 'toroag_terms_apply_' . $hash;
    } else {
        wp_die( 'Richiesta non valida. Riapri la pagina e ripeti la simulazione.', '', [ 'response' => 400 ] );
        return null;
    }
    if ( ! wp_verify_nonce( toroag_terms_admin_post_field( 'toroag_nonce' ), $action ) ) {
        wp_die( 'Verifica di sicurezza non riuscita. Riapri la pagina e ripeti la simulazione.', '', [ 'response' => 403 ] );
        return null;
    }

    return $mode === 'plan' ? toroag_simulate_additional_terms_import() : toroag_apply_additional_terms_import( $hash );
}

function toroag_terms_admin_page() {
    $report = toroag_terms_admin_request();
    $url = admin_url( 'tools.php?page=toroag-additional-language-terms' );
    ?>
    <div class="wrap">
        <h1>Import lingue aggiuntive</h1>
        <p>La simulazione non modifica i termini. L’applicazione crea solo quelli mancanti nel piano approvato.</p>
        <form method="post" action="<?php echo esc_url( $url ); ?>">
            <input type="hidden" name="toroag_mode" value="plan">
            <?php wp_nonce_field( 'toroag_terms_plan', 'toroag_nonce', false ); ?>
            <button type="submit" class="button button-secondary">Simula importazione</button>
        </form>
        <?php if ( $report ) : ?>
            <h2>Esito</h2>
            <p>Sito: <strong><?php echo esc_html( $report['site'] ); ?></strong></p>
            <?php if ( isset( $report['missing'] ) ) : ?>
                <p>Termini mancanti: <strong><?php echo (int) $report['missing']; ?></strong></p>
            <?php endif; ?>
            <?php if ( ! in_array( $report['status'], [ 'pronto', 'completato' ], true ) ) : ?>
                <?php
                $reasons = [
                    'ambiguous_plan'           => 'Sono emerse ambiguità nell’inventario. Ripeti la simulazione e risolvile prima di applicare.',
                    'translated_taxonomy'      => 'Tassonomia traducibile in WPML. Non applicare: rivedere la procedura.',
                    'plan_changed'             => 'Inventario o piano cambiato. Ripeti la simulazione e richiedi una nuova approvazione.',
                    'import_running'           => 'Un’altra importazione è in corso. Attendi, poi ripeti la simulazione.',
                    'lock_unavailable'         => 'Il lock del database non è disponibile. Verifica la connessione prima di riprovare.',
                    'lock_lost'                => 'Connessione o lock perso. Controlla gli ID già creati e ripeti la simulazione.',
                    'unexpected_existing_term' => 'Rilevato un termine esistente inatteso. Controlla l’inventario e ripeti la simulazione.',
                ];
                $message = $reasons[ $report['error'] ?? 'ambiguous_plan' ] ?? 'Procedura interrotta. Verifica il report prima di riprovare.';
                ?>
                <div class="notice notice-error inline">
                    <p><?php echo esc_html( $message ); ?></p>
                    <?php if ( isset( $report['error'] ) ) : ?>
                        <p>Codice: <code><?php echo esc_html( $report['error'] ); ?></code>
                        <?php if ( isset( $report['slug'] ) ) : ?>
                            — termine <code><?php echo esc_html( $report['slug'] ); ?></code>
                        <?php endif; ?></p>
                    <?php endif; ?>
                </div>
            <?php elseif ( $report['status'] === 'completato' ) : ?>
                <div class="notice notice-success inline"><p>Applicazione completata. Ripeti la simulazione per confermare zero mancanti.</p></div>
            <?php endif; ?>

            <?php if ( ! empty( $report['created'] ) ) : ?>
                <h3>ID creati</h3>
                <p>Copia il report per questo ambiente prima di lasciare la pagina.</p>
                <ul class="ul-disc">
                    <?php foreach ( $report['created'] as $slug => $id ) : ?>
                        <li><code><?php echo esc_html( $slug ); ?></code>: <?php echo (int) $id; ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if ( ! empty( $report['actions'] ) ) : ?>
                <table class="widefat striped">
                    <caption>Piano per la tassonomia lingua_aggiuntiva</caption>
                    <thead><tr><th scope="col">Lingua</th><th scope="col">Esito</th><th scope="col">Termini rilevati</th></tr></thead>
                    <tbody>
                    <?php foreach ( $report['actions'] as $slug => $entry ) : ?>
                        <tr>
                            <th scope="row"><?php echo esc_html( $entry['name'] ); ?><br><code><?php echo esc_html( $slug ); ?></code></th>
                            <td><?php echo esc_html( $entry['action'] ); ?></td>
                            <td>
                                <?php foreach ( $entry['terms'] as $term ) : ?>
                                    <div><?php echo esc_html( $term['name'] ); ?> (<code><?php echo esc_html( $term['slug'] ); ?></code>, ID <?php echo (int) $term['id']; ?>)</div>
                                <?php endforeach; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <?php if ( $report['status'] === 'pronto' && ! empty( $report['missing'] ) ) : ?>
                <h2>Applica il piano</h2>
                <p><label>Impronta del piano<br>
                    <input type="text" class="large-text code" readonly value="<?php echo esc_attr( $report['plan_hash'] ); ?>">
                </label></p>
                <form method="post" action="<?php echo esc_url( $url ); ?>">
                    <input type="hidden" name="toroag_mode" value="apply">
                    <input type="hidden" name="toroag_plan_hash" value="<?php echo esc_attr( $report['plan_hash'] ); ?>">
                    <?php wp_nonce_field( 'toroag_terms_apply_' . $report['plan_hash'], 'toroag_nonce', false ); ?>
                    <p><label><input type="checkbox" name="toroag_confirm" value="yes" required>
                        Ho verificato il piano, il backup e l’approvazione. Nessuno sta modificando questi termini.
                    </label></p>
                    <button type="submit" class="button button-primary">Crea i termini del piano</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php
}
