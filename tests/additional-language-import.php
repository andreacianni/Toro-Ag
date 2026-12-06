<?php
/** WordPress e wpdb simulati in memoria. Nessuna connessione a un database. */
if ( PHP_SAPI !== 'cli' ) {
    return;
}

define( 'ABSPATH', __DIR__ . '/fake-wordpress/' );
define( 'DB_NAME', 'fake_db' );
define( 'WP_CLI', true );

class WP_Error {
    public function get_error_code() {
        return 'fixture_error';
    }
}

class WP_CLI {
    public static $report;
    public static function log( $json ) {
        self::$report = json_decode( $json, true );
    }
    public static function halt( $code ) {
        throw new RuntimeException( 'cli_' . $code );
    }
}

class FakeWpdb {
    public $term_taxonomy = 'wp_term_taxonomy';
    public $acquire = '42';
    public $owns = '1';
    public $queries = [];
    public $suppressed = false;

    public function suppress_errors( $value ) {
        $previous = $this->suppressed;
        $this->suppressed = $value;
        return $previous;
    }
    public function prepare( $sql, ...$args ) {
        return [ $sql, $args ];
    }
    public function get_var( $query ) {
        [ $sql, $args ] = $query;
        $this->queries[] = $query;
        if ( strpos( $sql, 'GET_LOCK' ) !== false ) {
            return $this->acquire;
        }
        if ( strpos( $sql, 'IS_USED_LOCK' ) !== false ) {
            return $this->owns;
        }
        if ( strpos( $sql, 'RELEASE_LOCK' ) !== false ) {
            return '1';
        }
        throw new LogicException( 'Query non prevista.' );
    }
}

function is_wp_error( $value ) { return $value instanceof WP_Error; }
function get_taxonomy( $name ) { return (object) [ 'cap' => (object) [ 'manage_terms' => 'manage_test_terms' ] ]; }
function taxonomy_exists( $name ) { return $name === 'lingua_aggiuntiva'; }
function current_user_can( $cap ) { return in_array( $cap, $GLOBALS['caps'], true ); }
function home_url( $path ) { return 'https://fixture.invalid' . $path; }
function wp_json_encode( $data, $flags = 0 ) { return json_encode( $data, $flags ); }
function wp_normalize_path( $path ) { return $path; }
function get_current_blog_id() { return $GLOBALS['site_id']; }
function apply_filters( $name, $value, ...$args ) { return $GLOBALS['translated']; }
function sanitize_title( $name ) { return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $name ) ), '-' ); }
function get_stylesheet_directory() { return dirname( __DIR__ ); }
function wp_unslash( $input ) { return stripslashes( $input ); }
function wp_verify_nonce( $nonce, $action ) { return $nonce === 'nonce:' . $action; }
function esc_html( $value ) { return htmlspecialchars( $value, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $value ) { return esc_html( $value ); }
function esc_url( $value ) { return esc_html( $value ); }
function admin_url( $path ) { return 'https://fixture.invalid/wp-admin/' . $path; }
function wp_nonce_field( $action, $field, $referer ) {
    echo '<input type="hidden" name="' . esc_attr( $field ) . '" value="' . esc_attr( 'nonce:' . $action ) . '">';
}
function wp_die( $message, $title, $args ) { throw new RuntimeException( 'http_' . $args['response'] ); }
function add_action( $hook, $callback, $priority = 10, $args = 1 ) { $GLOBALS['hooks'][ $hook ][] = $callback; }
function remove_action( $hook, $callback, $priority ) {
    $GLOBALS['hooks'][ $hook ] = array_filter( $GLOBALS['hooks'][ $hook ], static function ( $registered ) use ( $callback ) {
        return $registered !== $callback;
    } );
}
function add_management_page( $title, $menu, $cap, $slug, $callback ) {
    $GLOBALS['management_menu'] = [ $cap, $slug, $callback ];
    return 'tools_page_' . $slug;
}

function get_terms( $args ) {
    $GLOBALS['inventory_reads']++;
    if ( $args['hide_empty'] || $args['cache_results'] ) {
        throw new LogicException( 'Lettura inventario non completa o non fresca.' );
    }
    return array_values( $GLOBALS['terms'] );
}
function get_term( $id, $tax ) { return $GLOBALS['terms'][ $id ] ?? null; }
function wp_insert_term( $name, $tax, $args ) {
    $slug = $args['slug'];
    $GLOBALS['insert_attempts'][] = $slug;
    if ( $slug === $GLOBALS['fail_slug'] ) {
        return new WP_Error();
    }
    if ( $GLOBALS['existing_id'] ) {
        return [ 'term_id' => $GLOBALS['existing_id'] ];
    }
    $id = 999 + count( $GLOBALS['insert_attempts'] );
    $GLOBALS['terms'][ $id ] = fixture_term( $id, $slug, $name );
    foreach ( $GLOBALS['hooks']['created_term'] ?? [] as $callback ) {
        $callback( $id, $id, $tax );
    }
    return [ 'term_id' => $id ];
}

function fixture_term( $id, $slug, $name ) {
    return (object) [ 'term_id' => $id, 'slug' => $slug, 'name' => $name, 'parent' => 0, 'taxonomy' => 'lingua_aggiuntiva' ];
}
function fixture( array $missing = [ 'albanese' ] ) {
    $GLOBALS['wpdb'] = new FakeWpdb();
    $GLOBALS['caps'] = [ 'manage_options', 'manage_test_terms' ];
    $GLOBALS['site_id'] = 1;
    $GLOBALS['translated'] = false;
    $GLOBALS['terms'] = [ 999 => fixture_term( 999, 'legacy', 'Legacy' ) ];
    $GLOBALS['fail_slug'] = '';
    $GLOBALS['existing_id'] = 0;
    $GLOBALS['insert_attempts'] = [];
    $GLOBALS['inventory_reads'] = 0;
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_GET = $_POST = [];
    foreach ( toroag_get_language_registry() as $slug => $language ) {
        if ( ! in_array( $slug, $missing, true ) ) {
            $id = $language['priority'];
            $GLOBALS['terms'][ $id ] = fixture_term( $id, $slug, $language['name'] );
        }
    }
}
function expect( $expected, $actual, $title ) {
    if ( $expected !== $actual ) {
        throw new RuntimeException( $title . ': ' . var_export( $actual, true ) );
    }
    echo 'PASS ', $title, PHP_EOL;
}
function expect_http( $code, $title ) {
    try {
        toroag_terms_admin_request();
    } catch ( RuntimeException $error ) {
        expect( 'http_' . $code, $error->getMessage(), $title );
        return;
    }
    throw new RuntimeException( 'Richiesta non respinta: ' . $title );
}
function was_released() {
    $queries = $GLOBALS['wpdb']->queries;
    return $queries !== [] && strpos( end( $queries )[0], 'RELEASE_LOCK' ) !== false;
}
function render_admin() {
    ob_start();
    toroag_terms_admin_page();
    return ob_get_clean();
}

require_once __DIR__ . '/../inc/helpers/additional-language-import.php';
require_once __DIR__ . '/../import/additional-language-terms-admin.php';

fixture();
expect( [ 0, [] ], [ $inventory_reads, $wpdb->queries ], 'nessuna lettura o scrittura all’inclusione' );
$hooks['admin_menu'][0]();
expect( [ 'manage_options', 'toroag-additional-language-terms', 'toroag_terms_admin_page' ], $management_menu, 'menu nativo Strumenti' );
$plan = toroag_simulate_additional_terms_import();
expect( [ 'pronto', 1, [], [] ], [ $plan['status'], $plan['missing'], $wpdb->queries, $insert_attempts ], 'simulazione senza lock o scritture' );
$args = [ 'plan' ];
include __DIR__ . '/../import/additional-language-terms.php';
expect( $plan, WP_CLI::$report, 'CLI usa lo stesso piano' );

fixture();
$hash = toroag_simulate_additional_terms_import()['plan_hash'];
$ready = [ 'toroag_mode' => 'apply', 'toroag_plan_hash' => $hash, 'toroag_nonce' => 'nonce:toroag_terms_apply_' . $hash, 'toroag_confirm' => 'yes' ];
$_POST = $ready;
expect( null, toroag_terms_admin_request(), 'GET non esegue apply' );
$_SERVER['REQUEST_METHOD'] = 'POST';
$caps = [ 'manage_options' ];
expect_http( 403, 'admin senza capability tassonomia respinto' );
$caps = [ 'manage_test_terms' ];
expect_http( 403, 'editor senza capability amministrativa respinto' );
$caps = [ 'manage_options', 'manage_test_terms' ];
$_POST['toroag_confirm'] = '';
expect_http( 400, 'apply senza conferma respinto' );
$_POST = $ready;
$_POST['toroag_plan_hash'] = str_repeat( 'a', 64 );
expect_http( 403, 'nonce apply non valido per un altro hash' );
$_POST = [ 'toroag_mode' => 'plan' ];
$_GET['toroag_nonce'] = 'nonce:toroag_terms_plan';
expect_http( 403, 'nonce nella query invece che nel POST respinto' );
expect( [ [], [], 1 ], [ $wpdb->queries, $insert_attempts, $inventory_reads ], 'richieste rifiutate non raggiungono il servizio' );
$_POST['toroag_nonce'] = 'nonce:toroag_terms_plan';
$html = render_admin();
expect( true, strpos( $html, 'nonce:toroag_terms_apply_' . $hash ) !== false, 'simulazione amministrativa espone conferma vincolata al piano' );
$_POST = $ready;
$html = render_admin();
expect( true, strpos( $html, '<code>albanese</code>: 1000' ) !== false, 'report amministrativo mostra ID realmente creato dalla fixture' );
expect( [ [ 'albanese' ], true, false ], [ $insert_attempts, was_released(), $wpdb->suppressed ], 'apply usa e rilascia lock; stato errori ripristinato' );
expect( 'plan_changed', toroag_terms_admin_request()['error'], 'replay del piano respinto' );
expect( [ 0, [ 'albanese' ] ], [ toroag_simulate_additional_terms_import()['missing'], $insert_attempts ], 'seconda simulazione: zero mancanti e nessun doppione' );
$_POST = [ 'toroag_mode' => 'plan', 'toroag_nonce' => 'nonce:toroag_terms_plan' ];
expect( false, strpos( render_admin(), 'name="toroag_plan_hash"' ) !== false, 'piano senza mancanti non offre apply' );

fixture();
$terms[888] = fixture_term( 888, 'albanese', '<script>legacy</script>' );
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = [ 'toroag_mode' => 'plan', 'toroag_nonce' => 'nonce:toroag_terms_plan' ];
$html = render_admin();
expect( [ true, false, false ], [ strpos( $html, '&lt;script&gt;legacy&lt;/script&gt;' ) !== false, strpos( $html, '<script>legacy</script>' ) !== false, strpos( $html, 'name="toroag_plan_hash"' ) !== false ], 'piano ambiguo: output escapato e apply assente' );

fixture();
$hash = toroag_simulate_additional_terms_import()['plan_hash'];
$terms[999]->name = 'Legacy aggiornato';
expect( [ 'plan_changed', [], true ], [ toroag_apply_additional_terms_import( $hash )['error'], $insert_attempts, was_released() ], 'inventario cambiato: nessuna scrittura e lock rilasciato' );
$terms[888] = fixture_term( 888, 'sq', 'Albanian' );
expect( [ 'ambiguous_plan', [] ], [ toroag_apply_additional_terms_import( $hash )['error'], $insert_attempts ], 'ambiguità sopravvenuta blocca apply' );
$translated = true;
expect( 'translated_taxonomy', toroag_simulate_additional_terms_import()['error'], 'tassonomia WPML traducibile bloccata' );

fixture();
$hash = toroag_simulate_additional_terms_import()['plan_hash'];
$site_id = 2;
expect( [ 'plan_changed', [] ], [ toroag_apply_additional_terms_import( $hash )['error'], $insert_attempts ], 'approvazione vincolata al sito' );
$site_id = 1;
$wpdb->acquire = '0';
expect( [ 'import_running', [], false ], [ toroag_apply_additional_terms_import( $hash )['error'], $insert_attempts, was_released() ], 'concorrenza: blocco senza rilasciare lock altrui' );
$wpdb->acquire = null;
expect( [ 'lock_unavailable', [] ], [ toroag_apply_additional_terms_import( $hash )['error'], $insert_attempts ], 'lock non disponibile: fail closed' );
$wpdb->acquire = '42';
$wpdb->owns = '0';
expect( [ 'lock_lost', [] ], [ toroag_apply_additional_terms_import( $hash )['error'], $insert_attempts ], 'titolarità del lock persa: nessun inserimento' );

fixture( [ 'danese', 'albanese' ] );
$fail_slug = 'albanese';
$result = toroag_apply_additional_terms_import( toroag_simulate_additional_terms_import()['plan_hash'] );
expect( [ 'insert_failed', [ 'danese' => 1000 ], true, [] ], [ $result['error'], $result['created'], was_released(), $hooks['created_term'] ], 'errore parziale: ID creati e pulizia lock/hook' );
fixture();
$existing_id = 999;
$result = toroag_apply_additional_terms_import( toroag_simulate_additional_terms_import()['plan_hash'] );
expect( [ 'unexpected_existing_term', [], true ], [ $result['error'], $result['created'], was_released() ], 'ID esistente non registrato come nuovo' );
