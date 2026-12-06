<?php
/**
 * @package ToroAG
 * @subpackage Helpers.AdditionalLanguages
 */

require_once __DIR__ . '/language-registry.php';

if ( ! function_exists( 'toroag_get_flag_html' ) ) {
    /**
     * HTML della bandiera WPML o etichetta testuale. Nessun output per slug vuoto.
     */
    function toroag_get_flag_html( $lang_slug ) {
        static $readable = [];

        $slug = toroag_normalize_language_slug( $lang_slug );
        if ( $slug === '' ) {
            return '';
        }

        $label = toroag_get_language_label( $slug );
        $language = toroag_get_language_registry()[ $slug ] ?? null;

        if ( $language && ( defined( 'WPML_PLUGIN_PATH' ) || defined( 'WP_PLUGIN_DIR' ) ) ) {
            $plugin_dir = defined( 'WPML_PLUGIN_PATH' )
                ? WPML_PLUGIN_PATH
                : WP_PLUGIN_DIR . '/sitepress-multilingual-cms';
            $asset = 'res/flags/' . $language['asset'];
            $file = $plugin_dir . '/' . $asset;
            $readable[ $file ] = $readable[ $file ] ?? ( is_file( $file ) && is_readable( $file ) );

            if ( $readable[ $file ] ) {
                $url = esc_url( plugins_url( $asset, $plugin_dir . '/sitepress.php' ) );
                if ( $url !== '' ) {
                    // Mantiene img.lang-flag per i consumatori attuali, inclusi quelli che lo clonano.
                    return '<img src="' . $url . '" alt="' . esc_attr( $label ) . '" class="lang-flag" '
                        . 'onerror="this.replaceWith(document.createTextNode(this.alt))" />';
                }
            }
        }

        return '<span class="lang-flag-label">' . esc_html( $label ) . '</span>';
    }
}

if ( ! function_exists( 'toroag_get_language_label' ) ) {
    /**
     * Nome leggibile e localizzabile, con fallback sullo slug per termini legacy.
     */
    function toroag_get_language_label( $lang_slug ) {
        $slug = toroag_normalize_language_slug( $lang_slug );
        $language = toroag_get_language_registry()[ $slug ] ?? null;

        return $language ? translate( $language['label'], 'toro-ag' ) : ucfirst( $slug );
    }
}

if ( ! function_exists( 'toroag_get_language_order' ) ) {
    /**
     * @return array slug => priorità (int)
     */
    function toroag_get_language_order() {
        return array_map( static function ( $language ) {
            return $language['priority'];
        }, toroag_get_language_registry() );
    }
}
