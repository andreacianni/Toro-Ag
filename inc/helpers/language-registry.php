<?php
/**
 * Registro delle lingue editoriali. Codice lingua e asset WPML sono indipendenti.
 *
 * @package ToroAG
 */

function toroag_get_language_registry() {
    static $registry = [];

    if ( ! $registry ) {
        // Slug => nome del termine, codice, msgid (dominio toro-ag), asset WPML verificato.
        $catalog = [
            'inglese'    => [ 'Inglese', 'en', 'English', 'en.svg' ],
            'arabo'      => [ 'Arabo', 'ar', 'Arabic', 'ar.svg' ],
            'francese'   => [ 'Francese', 'fr', 'French', 'fr.svg' ],
            'russo'      => [ 'Russo', 'ru', 'Russian', 'ru.svg' ],
            'tedesco'    => [ 'Tedesco', 'de', 'German', 'de.svg' ],
            'turco'      => [ 'Turco', 'tr', 'Turkish', 'tr.svg' ],
            'spagnolo'   => [ 'Spagnolo', 'es', 'Spanish', 'es.svg' ],
            'italiano'   => [ 'Italiano', 'it', 'Italian', 'it.svg' ],
            'portoghese' => [ 'Portoghese', 'pt', 'Portuguese', 'pt-pt.svg' ],
            'polacco'    => [ 'Polacco', 'pl', 'Polish', 'pl.svg' ],
            'rumeno'     => [ 'Rumeno', 'ro', 'Romanian', 'ro.svg' ],
            'olandese'   => [ 'Olandese', 'nl', 'Dutch', 'nl.svg' ],
            'greco'      => [ 'Greco', 'el', 'Greek', 'el.svg' ],
            'ungherese'  => [ 'Ungherese', 'hu', 'Hungarian', 'hu.svg' ],
            'ceco'       => [ 'Ceco', 'cs', 'Czech', 'cs.svg' ],
            'serbo'      => [ 'Serbo', 'sr', 'Serbian', 'sr.svg' ],
            'svedese'    => [ 'Svedese', 'sv', 'Swedish', 'sv.svg' ],
            'bulgaro'    => [ 'Bulgaro', 'bg', 'Bulgarian', 'bg.svg' ],
            'danese'     => [ 'Danese', 'da', 'Danish', 'da.svg' ],
            'finlandese' => [ 'Finlandese', 'fi', 'Finnish', 'fi.svg' ],
            'albanese'   => [ 'Albanese', 'sq', 'Albanian', 'sq.svg' ],
            'afrikaans'  => [ 'Afrikaans', 'af', 'Afrikaans', 'za.country.svg' ],
        ];

        foreach ( $catalog as $slug => [ $name, $code, $label, $asset ] ) {
            $registry[ $slug ] = [
                'slug'     => $slug,
                'name'     => $name,
                'code'     => $code,
                'label'    => $label,
                'asset'    => $asset,
                'priority' => count( $registry ) + 1,
            ];
        }
    }

    return $registry;
}

function toroag_normalize_language_slug( $slug ) {
    // Conserva l'identità dello slug WordPress: nessuna deduzione da nomi o codici.
    return is_string( $slug ) ? strtolower( trim( $slug ) ) : '';
}
