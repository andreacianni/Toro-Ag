---
id: TASK-005
esito: completato
---

# TASK-005 — Preventivo ES: tema child, filtri e shortcode

## Tentativo e perimetro

Analisi statica in sola lettura del repository locale su `feature/spanish-language`; verificati branch e working tree iniziale pulito. Nessun accesso a DB, Docker, sito o produzione; nessuna modifica al codice e nessun test runtime. Seguita la matrice di `docs/active/spanish-language-assessment.md`, verificandone i rilievi sul codice corrente. Inclusi gli hook WPML del tema. Esclusi WPML/Divi in DB, contenuti editoriali, formati di export e rilascio, come da mandato.

## Prove per criterio

### 1. Caricamento, script, shortcode e riuso

- `functions.php:138-167` carica esplicitamente classi, helper e shortcode elencati. I file `inc/shortcodes/ac_video_prodotto_shortcode-filtrato.php` e `video_prodotto_shortcode-wpml-fixed.php` non risultano in questo elenco statico: non li ho contati come codice attivo. `ToroLayoutManager.php` carica ulteriori template/asset; `inc/helpers/secondary-documents.php` e gli helper collegati sono riusati da più shortcode.
- `functions.php:176` carica dinamicamente il file shortcode selezionato; `functions.php:220-236` implementa `[include_php]`, quindi i contenuti del DB possono richiamare file anche non caricati staticamente. Sono incerti i richiami effettivi: non si può classificare il codice non incluso come certamente morto senza DB.
- Shortcode registrati staticamente nei file caricati: circa 30 nomi distinti, inclusi quelli di `ToroLayoutManager`, helper e registrazioni condizionali; il conteggio non comprende i due file video alternativi non caricati, né richiami dinamici. Non sommare separatamente copie/varianti e helper. Gruppi pertinenti comprendono griglie, layout prodotto/tipo/coltura, documenti prodotto/cultura/Doc-plus/brochure, video e breadcrumb.
- Caricamento script: `functions.php:24-26, 69-109, 208-216`; script dei filtri enqueued in `inc/shortcodes/documenti-download.php:18-25` e `scheda-prodotto-dettaglio.php:15-27`, questi ultimi con localizzazione/etichette PHP. L'asset JS non contiene le traduzioni server-side.

### 2. Stringhe, text domain e logica lingua

- La ricerca statica di chiamate gettext individua circa **25–40 stringhe visibili distinte** in PHP/JS del tema per il perimetro esaminato; è un intervallo, non un catalogo definitivo, perché componenti condizionali, etichette trasmesse da PHP, duplicati e shortcode dinamici cambiano il totale. Include label, messaggi vuoti/errore, navigazione, accessibilità e CTA. Non include testi del DB né stringhe WPML registrate da moduli/layout.
- Text domain `toro-ag` è usato in varie viste e shortcode (`inc/views/documenti-download.php`, `inc/shortcodes/grid.php`, `brochure-coltura.php`), ma è anche presente `testo-dominio` in `functions.php:249-262`; alcuni testi usano `wpml_register_single_string` invece del catalogo. Non ho trovato una verifica di caricamento del catalogo del child in `functions.php`; verificare text domain e posizione/caricamento catalogo prima di stimare la sola traduzione come sufficiente. Le chiamate con domain `divi` in `functions.php:31` non sono stringhe proprie del child.
- Le condizioni binarie rilevate includono `inc/views/documenti-download.php:48` (`it` altrimenti `Documents`) e `inc/shortcodes/scheda-prodotto-dettaglio.php:22,50` (IT contro EN). Il ramo non-IT non equivale necessariamente a ES; aggiungere label ES e mantenere IT/EN. Diversi messaggi gettext dipendono da cataloghi non verificati.
- WPML è usato con `wpml_current_language`, `wpml_default_language`, `wpml_object_id`, `wpml_translate_single_string`, `wpml_register_single_string`, `wpml_is_translated_taxonomy`, `wpml_set_element_language_details`, `wpml_connect_translations` e `wpml_element_trid`. Chiamate in `inc/helpers/product-documents.php`, `inc/shortcodes/documenti-download.php`, `grid.php`, `doc-plus*.php`, video, breadcrumb e `inc/news-import-functions.php`. L'importer news è incluso (`functions.php:274`) ma le sue azioni sono funzionalità amministrative, fuori dalla modifica stimata salvo compatibilità/controllo statico.
- ID/termini: griglie e helper passano spesso la lingua corrente a `wpml_object_id`; alcuni fallback ricadono sulla lingua predefinita con `?: $id` (`product-documents.php`, `doc-plus*.php`). `breadcrumbs.php:29,68` risolve pagine ma dipende da costanti/slug e merita verifica ES. Nel codice in esame non si dimostra una gestione completa di ES per ogni tipo; catalogo dei tipi e relazioni reali restano ignoti senza DB.
- Link: i breadcrumb usano `home_url()` e risoluzione WPML; il rapporto precedente segnala URL hardcoded e fallback IT, da censire durante implementazione. Il campione statico non autorizza a concludere che ogni link dinamico risolva nella lingua corretta.

### 3. Filtri e comportamento ES deducibile

- `assets/js/documenti-filter.js`: costruisce le lingue dalle opzioni DOM e filtra esattamente sullo slug richiesto (`select`, righe 6-13, 69-88). Default: `inglese` per ogni lingua pagina non-IT, se disponibile; altrimenti tutte (`righe 104-105`). In ES dunque selezionerebbe EN, non ES. Adattare default ES-first se disponibile, poi regola concordata (tutte o fallback esplicito); conservare selettori IT/EN e casi senza lingua.
- `assets/js/product-documents-filter.js`: ricava opzioni dai documenti/video e filtra per slug esatto (`documentLanguages`, `select`); default speciale solo quando `currentLang === 'en'`, altrimenti la prima lingua ordinata o tutte secondo dataset (`righe 121-124`). Per ES non garantisce preselezione ES: può selezionare la prima lingua configurata. Va aggiunta preferenza ES esplicita, senza alterare EN/IT, e controllato caso ES assente. Label `allLanguages`, `documentsLabel`, `chooseLanguage` provengono da PHP, con fallback inglesi JS.
- `inc/shortcodes/documenti-download.php`: raccoglie contenuti in lingua corrente, risolve ID/termini, usa fallback lingua predefinita in alcuni percorsi; `inc/helpers/product-documents.php` risolve proprietario e documenti e include fallback. Per ES il risultato dipende da traduzioni/relazioni WPML e dalla flag di fallback usata: codice non prova disponibilità di record ES né scelta editoriale sulle risorse neutre.
- Video: `prodotto-video.php`, `video-card.php`, `tipo-prodotto-video.php` passano lingua corrente a `wpml_object_id` e usano fallback in diversi percorsi; vanno verificati ID mancanti, video condivisi e lingua del contenuto. I due file alternativi non caricati non vanno conteggiati automaticamente, ma `[include_php]` rende il loro uso dinamico incerto.
- Shortcode/documenti: griglie (`grid.php`) risolvono ID lingua corrente; `doc-plus.php`, `doc-plus-coltura.php`, `brochure-coltura.php` combinano corrente e default. In ES adattare le regole solo dove fallback/ID grezzi non corrispondono alla decisione editoriale; le risorse senza traduzione possono essere condivise o nascoste, scelta non ricavabile dal codice. Nessun comportamento WPML è stato eseguito o verificato a runtime.

## Stima

Ore-persona, tema child soltanto. Intervalli includono implementazione e controlli locali del codice; non includono traduzione linguistica, interventi DB, configurazione WPML/Divi, contenuti, rilascio, né QA integrato su sito. La traduzione a cura nostra è stimata separatamente come tempo tecnico di raccolta/revisione, non produzione di traduzioni.

| Area | Quantità/intervento | Ore min–max | Ipotesi |
|---|---|---:|---|
| Censimento finale codice attivo e chiamate dinamiche | 1 passaggio su file caricati, script e shortcode; mappa dipendenze/`include_php` | 3–5 | Analisi statica, DB non disponibile; niente indagine editoriale |
| Stringhe PHP/JS e domain | 25–40 stringhe visibili distinte; inventario, catalogo/domain e punti WPML string translation | 2–4 | Traduzioni ES fornite internamente; eventuali testi da DB esclusi |
| Logica lingua, fallback, link e breadcrumb | mapping ID/termini, link e casi IT/EN/ES nei componenti condivisi | 5–9 | Nessuna riscrittura architetturale; relazioni WPML esistenti utilizzabili |
| Filtro documenti generale | `documenti-filter.js` + label/config PHP | 2–4 | Default ES definito, asset multilingue già disponibili |
| Filtro documenti prodotto e video | `product-documents-filter.js` + dati localizzati | 2–4 | Non cambiano markup/contratto dei dati oltre quanto necessario |
| Shortcode griglie, documenti, prodotti e colture | gruppo dei shortcode caricati e helper riusati | 5–9 | Deduplicati helper e template condivisi; esclusi moduli Divi nel DB |
| Video e relativi shortcode | 4–6 percorsi attivi pertinenti e verifica varianti dinamiche | 3–6 | Nessun nuovo tipo/shortcode; incertezza sui richiami dinamici non genera implementazione aggiuntiva automatica |
| Stringhe UI, fallback e regressione funzionale codice | smoke/unit test disponibili e revisione diff | 3–5 | Nessun test WP live o browser autorizzato; test di integrazione futuri separati |
| Collaudo futuro IT/EN/ES | piano/esecuzione su pagine campione, filtri, shortcode, link e accessibilità | 8–14 | Ambiente con configurazione/contenuti ES predisposti da altro scope; collaudo futuro, non eseguito ora |
| **Totale senza sovrapposizioni** |  | **33–60** | Include sviluppo tema e QA futuro; esclusi i limiti sopra |

**Traduzione delle etichette visibili:** distinta dallo sviluppo, stima **1–3 h** per preparare/controllare il lotto tecnico di 25–40 stringhe; traduzione/revisione linguistica vera e propria da quotare col traduttore. Totale complessivo includendo questo lotto: **34–63 h**. Il limite superiore copre audit più ampio di varianti attive; non sommare di nuovo helper richiamati da più shortcode.

### Varianti che cambiano la stima

- Se i richiami DB di `[include_php]` attivano i due shortcode video alternativi o altri file non inclusi, aggiungere **2–6 h** per ogni percorso realmente mantenuto/adattato; non stimabile con certezza senza database.
- Se le stringhe generate dinamicamente o cataloghi/domain non sono già gestibili e serve registrazione/migrazione WPML aggiuntiva, **+2–5 h** di codice (oltre alle attività WPML/DB escluse).
- Se le relazioni o tassonomie ES richiedono un meccanismo nuovo, non semplice risoluzione `wpml_object_id`, **+4–10 h** per adattatore/casi specifici, da autorizzare dopo riscontro; non incluso nel totale base.
- Il collaudo futuro può ridursi di 8–14 h se quotato in un incarico QA separato; non è una riduzione del lavoro necessario prima del rilascio.

## Test da fare, non eseguiti

1. Verificare che il catalogo `toro-ag` venga caricato nel child e che le stringhe con domain incoerente siano intenzionali; controllare traduzioni ES, label, empty/error state e testi accessibili.
2. Con record ES presente/assente e IT/EN invariati, verificare default dei due filtri, opzione Tutte, badge e video; controllare dataset vuoto, lingua neutra e fallback.
3. Per pagine campione, prodotti, tipi, colture, documenti, Doc-plus e brochure, verificare ID/termini tradotti, relazioni, link interni, breadcrumb, URL e assenza di ritorni involontari a IT.
4. Verificare i percorsi video attivi e identificare tramite contenuti autorizzati eventuali `[include_php]`; non assumere attivi file alternativi non caricati.
5. Regressione IT/EN e ES su layout e script, console/accessibilità, paginazione/ancore e stato no-results. Eseguire solo in futuro con mandato e ambiente predisposto.

## Limiti

La stima non certifica l'effettivo contenuto del DB, assegnazioni Divi, stringhe WPML memorizzate, shortcode nei contenuti, mappature/relazioni tassonomiche o disponibilità di traduzioni ES. Sono esclusi configurazione e verifica di WPML/Divi, template nel DB, editoriale, media, SEO e attività di pubblicazione. Il codice statico consente di fissare un ordine di grandezza, non un consuntivo. Non sono state eseguite prove runtime.

## Commit

Nessun commit creato. Il task autorizza come consegna Git il solo report e lascia commit del report, stato e pubblicazione al dispatcher. Nessun push.
