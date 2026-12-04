# TORO AG — Documenti multilingua e lingue aggiuntive

Versione: 1.0  
Stato: APPROVATO — implementazione non avviata  
Regia: ChatGPT  
Esecutore: Pi  
Validazione: Product Owner

## A. Obiettivi

Sviluppare congiuntamente:

1. Supporto globale ai documenti associati a più lingue aggiuntive.
2. Catalogo centralizzato delle lingue aggiuntive, con precreazione dei termini mancanti.

Un solo sviluppo integrato, un solo branch, un solo rilascio finale.

## B. Specifiche funzionali approvate

### B.1 Documenti multilingua

- Conservare tutte le lingue assegnate mediante la tassonomia `lingua_aggiuntiva`.
- Un documento deve rimanere un unico record, indipendentemente dal numero delle lingue assegnate.
- Visualizzare il documento in ogni filtro corrispondente alle lingue assegnate.
- Escluderlo dai filtri delle lingue non assegnate.
- Nel filtro di una singola lingua, mostrare la bandiera della lingua selezionata.
- In “Tutte le lingue”, mostrare una sola occorrenza del documento multilingua, con icona del mondo al posto della bandiera.
- L'icona deve mostrare un tooltip con tutte le lingue effettivamente assegnate, accessibile anche da tastiera e tecnologie assistive.
- I documenti monolingua mantengono la relativa bandiera, anche in “Tutte le lingue”.
- Deduplicazione per ID del documento risolto, entro il singolo prodotto e la singola sezione.
- Non deduplicare globalmente tra prodotti diversi o sulla sola base dell'URL, del titolo o del file condiviso.

### B.2 Visibilità e filtri

- Preservare la distinzione tra sito italiano e internazionale.
- Un documento Italiano + lingue estere è disponibile in entrambi i contesti, secondo le rispettive lingue pertinenti.
- Nel sito italiano ammettere i documenti contenenti Italiano.
- Nel sito internazionale ammettere i documenti contenenti almeno una lingua non italiana.
- Conservare separatamente tutte le lingue assegnate e quelle filtrabili nel contesto corrente.
- Per i documenti senza lingua, preservare inizialmente le regole di visibilità delle singole sezioni.
- Distinguere assenza di lingua, lingua sconosciuta ed errore di recupero dei termini.
- Generare i filtri dalle lingue effettivamente presenti nei contenuti, non dall'intero catalogo.
- Conteggiare ciascun documento una sola volta per lingua e contesto.
- Preservare lo stato iniziale dei filtri esistente.
- Nelle pagine inglesi Documents e prodotto, Inglese deve essere automaticamente selezionato all'apertura.
- Stato attivo, contenuti, conteggi e navigazione devono risultare coerenti.
- Mantenere la possibilità di selezionare “Tutte le lingue”.

### B.3 Catalogo linguistico

Ordine approvato:

| Priorità | Lingua | Codice |
|---:|---|---|
| 1 | Inglese | en |
| 2 | Arabo | ar |
| 3 | Francese | fr |
| 4 | Russo | ru |
| 5 | Tedesco | de |
| 6 | Turco | tr |
| 7 | Spagnolo | es |
| 8 | Italiano | it |
| 9 | Portoghese | pt |
| 10 | Polacco | pl |
| 11 | Rumeno | ro |
| 12 | Olandese | nl |
| 13 | Greco | el |
| 14 | Ungherese | hu |
| 15 | Ceco | cs |
| 16 | Serbo | sr |
| 17 | Svedese | sv |
| 18 | Bulgaro | bg |
| 19 | Danese | da |
| 20 | Finlandese | fi |
| 21 | Albanese | sq |
| 22 | Afrikaans | af |

Preservare tutti gli ulteriori termini esistenti, ordinandoli alfabeticamente dopo il catalogo.

Non implementare il precedente catalogo ipotetico di circa 66 lingue.

### B.4 Bandiere ed etichette

- Registro centralizzato con identità linguistica, codice, slug, etichette, asset e priorità.
- Preservare gli slug esistenti.
- Riutilizzare gli asset WPML semanticamente corretti.
- Portoghese: bandiera del Portogallo.
- Afrikaans: rappresentazione sudafricana, non Afghanistan.
- Verificare anche la nota anomalia di mapping del Polacco.
- Per rappresentazioni ambigue, preservare quelle esistenti se corrette; altrimenti validare l'asset o utilizzare il fallback testuale.
- Non dedurre automaticamente l'asset dal codice lingua.
- Verificare disponibilità e correttezza degli asset.
- Fallback testuale leggibile anche in caso di errore di caricamento dell'immagine.
- Etichette localizzabili.
- Nessuna verifica HTTP ripetuta durante il rendering.

### B.5 Backend e termini

- Tutte le lingue richieste devono essere già disponibili nei selettori esistenti al momento della consegna.
- Creare esclusivamente i termini mancanti attraverso le API WordPress.
- Preservare termini, ID, slug, nomi, assegnazioni e collegamenti WPML esistenti.
- Nessuna rinomina o fusione automatica.
- Nessuna nuova UI amministrativa.
- Nessun nuovo campo backend.
- Nessuna attivazione di nuove lingue di navigazione WPML.
- Nessuna modifica ai plugin WPML o Pods.
- Procedura esplicita, controllata e idempotente.
- Simulazione preventiva con esiti riutilizza / crea / ambiguo / errore.
- Bloccare le scritture in presenza di ambiguità non risolte.
- Registrare gli ID effettivamente creati per ciascun ambiente.
- Una seconda simulazione deve indicare zero termini mancanti.
- Non eseguire importazioni durante il normale rendering WordPress.

## C. Perimetro

Inclusi:

- Schede prodotto.
- Documenti prodotto.
- Schede e documenti dei tipi di prodotto.
- Elenco generale Documents.
- Layout card e grid.
- Brochure, doc-plus e documenti di pagina, quando coinvolti nella classificazione mediante `lingua_aggiuntiva`.
- Filtri, conteggi, ordinamento, bandiere, navigazione e controlli di disponibilità.
- Compatibilità con i video esistenti.

Esclusi:

- Conversione dei video a un nuovo modello multilingua.
- Refactoring generale del tema.
- Modifiche ai plugin.
- Nuove funzionalità amministrative.
- Revisione generale del design.
- Bonifiche editoriali non concordate.
- Aggiornamenti generali della produzione non pertinenti allo sviluppo.
- Modifiche ai meccanismi di download e autorizzazione.

## D. Architettura tecnica

### D.1 Registro linguistico

Centralizzare la configurazione delle lingue, riutilizzando gli helper esistenti.

Preservare le firme pubbliche di:

- `toroag_get_flag_html()`
- `toroag_get_language_label()`
- `toroag_get_language_order()`

Le lingue non registrate non devono risultare automaticamente escluse dai filtri.

### D.2 Contratto documento

Un record per documento, comprendente concettualmente:

- ID risolto secondo la logica WPML esistente.
- Titolo.
- URL.
- Lista completa delle lingue assegnate.
- Lista delle lingue filtrabili nel contesto corrente.

Normalizzare e deduplicare le identità linguistiche. Gestire WP_Error.

Non unire automaticamente le lingue dei documenti originali e delle loro traduzioni.

Usare un formato PHP/JS condiviso con parsing esplicito, non confronti per sottostringa.

Preservare la compatibilità con il formato monolingua dei video.

### D.3 Rendering e filtri

- Un elemento HTML per documento nel relativo contesto.
- Metadati multilingua espliciti.
- Aggiornamento della bandiera in funzione del filtro selezionato.
- Icona multilingua e tooltip nella vista generale.
- Generazione dei pulsanti indipendente dalla prima immagine del documento.
- Stato attivo e aria-pressed coerenti.
- Aggiornamento della visibilità dei contenitori e della navigazione.
- Coordinare i gestori inline ed esterni di Documents, evitando conflitti.
- Uniformare i selettori dei layout card e grid nella misura necessaria.
- Allineare i controlli preventivi di disponibilità.

### D.4 File candidati già individuati

Base condivisa:

- `inc/helpers/language-flag.php`
- `functions.php`, solo se necessario.

Prodotto:

- `inc/shortcodes/scheda-prodotto-dettaglio.php`
- `inc/views/layouts/partials/sidebar-content.php`
- `assets/js/product-documents-filter.js`
- `inc/classes/ToroLayoutManager.php`

Documents:

- `inc/shortcodes/documenti-download.php`
- `inc/views/documenti-download.php`
- `assets/js/documenti-filter.js`

Sezioni secondarie:

- `inc/shortcodes/doc-plus.php`
- `inc/shortcodes/doc-plus-coltura.php`
- `inc/views/doc-plus-view.php`
- `inc/views/documenti-pagina-view.php`
- `inc/shortcodes/brochure-coltura.php`

Presentazione:

- `style.scss`
- `style.css`
- `style.css.map`

L'elenco è una mappa di candidati, non un'autorizzazione a modificare tutti i file.

Non modificare copie legacy degli helper. Non ripetere la discovery generale già acquisita.

## E. Ambiente operativo

- Ambiente WordPress locale funzionante su XAMPP.
- Tema child collegato al repository Git.
- WP-CLI disponibile.
- Sviluppo e collaudo in locale.
- Nessuno staging remoto necessario.
- Produzione attualmente non raggiungibile per completare l'allineamento.

Stato ambiente locale: UPDATE REQUIRED.

Verifiche già acquisite:

- WordPress locale e produzione della stessa versione secondo il report preliminare.
- Divi locale da allineare alla versione produzione.
- WPML locale da allineare alla versione produzione.
- Versione Pods produzione ancora da confermare.
- Tassonomia locale non traducibile in WPML.
- Divergenze significative nei termini e nelle assegnazioni documentali.
- Caso Tempus multilingua non ancora rappresentativo in locale.
- Filtro Inglese iniziale già verificato nelle due superfici principali.

Strategia approvata:

- Ottenere dump completo del database e archivio dei file della produzione.
- Conservare gli archivi esclusivamente fuori dal repository.
- Effettuare backup ripristinabile del sito locale.
- Aggiornare l'installazione locale preservando configurazione e collegamento del tema al repository.
- Isolare email, webhook, cron e integrazioni esterne prima di avviare la copia.
- Gestire gli URL con strumenti compatibili con i dati serializzati.
- Ripetere i test preliminari.
- Aggiornare la Project Card dopo l'effettivo allineamento.

Non iniziare lo sviluppo prima della validazione dell'ambiente.

## F. Roadmap

### STEP 00 — Analisi e decisioni

Stato: PASS.

Analisi tecniche già eseguite. Decisioni funzionali approvate.

### STEP 01 — Verifica ambiente locale

Stato: concluso con esito UPDATE REQUIRED.

### STEP 02 — Blueprint e coordinamento GitHub

Stato: IN VALIDAZIONE.

Creazione branch dedicato e pubblicazione documento operativo.

### STEP 03 — Allineamento ambiente locale

Stato: BLOCKED.

In attesa della disponibilità del backup di produzione.

Accettazione:

- Ambiente aggiornato e funzionante.
- Tema ancora collegato al repository.
- Dipendenze pertinenti allineate.
- Caso Tempus rappresentativo.
- Filtro Inglese iniziale verificato.
- Isolamento dei servizi esterni verificato.
- Project Card aggiornata.

### STEP 04 — Infrastruttura condivisa

Stato: TODO.

Registro linguistico, contratto documento, helper condivisi e procedura di creazione dei termini.

Accettazione:

- Catalogo completo.
- Termini legacy preservati.
- Asset e fallback verificati.
- Procedura idempotente validata in locale.

### STEP 05 — Prodotto e tipi prodotto

Stato: TODO.

Raccolta, rendering, filtri e disponibilità.

Accettazione:

- Caso Tempus funzionante in tutte le lingue assegnate.
- Una sola occorrenza in Tutte.
- Video senza regressioni.

### STEP 06 — Documents

Stato: TODO.

Raccoglitori, layout card/grid, conteggi, filtri e navigazione.

Accettazione:

- Risultati coerenti con pagina prodotto.
- Inglese selezionato inizialmente.
- Nessun conflitto tra gestori del filtro.
- Conteggi e contenitori coerenti.

### STEP 07 — Sezioni documentali secondarie

Stato: TODO.

Brochure, doc-plus e documenti di pagina.

Accettazione:

- Supporto multilingua nelle sezioni pertinenti.
- Nessuna regressione nelle altre sezioni.

### STEP 08 — Collaudo integrato

Stato: TODO.

Eseguire la matrice di test. Correggere esclusivamente problemi pertinenti allo scope.

### STEP 09 — Rilascio produzione

Stato: TODO.

Solo dopo PASS locale e autorizzazione esplicita del Product Owner.

### STEP 10 — Chiusura

Stato: TODO.

Merge su main, push, verifica conclusiva e aggiornamento documentazione.

## G. Matrice di accettazione

Registrare esiti PASS / FAIL / NOT TESTED con evidenze sintetiche.

| ID | Test | Stato |
|---|---|---|
| T01 | Catalogo: 21 lingue richieste disponibili | TODO |
| T02 | Afrikaans e termini legacy preservati | TODO |
| T03 | Importazione idempotente | TODO |
| T04 | Bandiere semanticamente corrette | TODO |
| T05 | Fallback testuale funzionante | TODO |
| T06 | Manuale Tempus presente nei quattro filtri assegnati | TODO |
| T07 | Manuale assente dai filtri non assegnati | TODO |
| T08 | Una sola occorrenza in Tutte le lingue | TODO |
| T09 | Globo e tooltip con elenco completo delle lingue | TODO |
| T10 | Bandiera coerente con il filtro attivo | TODO |
| T11 | Documenti monolingua senza regressioni | TODO |
| T12 | Italiano + lingue estere nei rispettivi contesti | TODO |
| T13 | Documenti senza lingua: visibilità preesistente preservata | TODO |
| T14 | Documento condiviso tra prodotti distinti | TODO |
| T15 | Deduplicazione entro prodotto e sezione | TODO |
| T16 | Record distinti con titolo o URL identico preservati | TODO |
| T17 | Inglese iniziale nella pagina prodotto | TODO |
| T18 | Inglese iniziale in Documents | TODO |
| T19 | Layout card | TODO |
| T20 | Layout grid | TODO |
| T21 | Conteggi e navigazione | TODO |
| T22 | Tipi prodotto e controlli disponibilità | TODO |
| T23 | Brochure | TODO |
| T24 | Doc-plus | TODO |
| T25 | Documenti di pagina | TODO |
| T26 | Video senza regressioni | TODO |
| T27 | WPML: traduzioni e fallback | TODO |
| T28 | Pods: selezione multipla e salvataggio | TODO |
| T29 | Tastiera, tooltip e nome accessibile | TODO |
| T30 | Desktop e mobile | TODO |
| T31 | Nessun nuovo errore PHP o JS | TODO |
| T32 | URL e autorizzazioni invariati | TODO |
| T33 | Integrità dei termini e delle assegnazioni preesistenti | TODO |
| T34 | Backup e rollback verificati | TODO |
| T35 | Smoke test produzione | TODO |

Non dichiarare PASS per test non eseguiti.

## H. Strategia di rilascio

- Nessun trasferimento del database locale in produzione.
- Inventario dei termini live prima della creazione dei mancanti.
- Backup preventivo dei file e del database.
- Simulazione della procedura di creazione termini.
- Rilascio dei soli file del tema necessari tramite configurazione FTP corrente.
- Creazione controllata dei termini mancanti mediante API WordPress in produzione.
- Nessuna cancellazione automatica di file remoti.
- Invalidazione delle cache pertinenti.
- Verifica frontend e backend.
- Rollback dei file indipendente dal rollback dei termini.
- Non eliminare automaticamente termini creati che abbiano ricevuto assegnazioni editoriali.
- Non ripristinare indiscriminatamente il database sovrascrivendo attività editoriali successive.

## I. Protocollo di coordinamento

Ruoli:

- Product Owner: approvazione delle decisioni, validazione degli esiti e autorizzazione del rilascio.
- ChatGPT: regia, decisioni funzionali, revisione e incarichi.
- Pi: esecuzione locale, test, aggiornamento del blueprint e operazioni Git autorizzate.

Il presente blueprint è la fonte condivisa dello stato operativo.

A ogni step Pi aggiorna:

- Stato dello step.
- File interessati.
- Test realmente eseguiti.
- Esito.
- Anomalie e blocchi.
- Prossimo step previsto.

ChatGPT consulta il documento pubblicato su GitHub prima di predisporre l'incarico successivo.

Non considerare il prossimo step automaticamente autorizzato.

Commit funzionali soltanto dopo PASS e validazione.

Aggiornamenti documentali separati dalle modifiche funzionali quando opportuno.

Il blueprint non deve contenere credenziali, dump, dati personali, informazioni commerciali riservate o dettagli infrastrutturali non necessari. Il repository è pubblico.

## J. Stato corrente

- Analisi: PASS.
- Decisioni funzionali: APPROVATE.
- Implementazione: NON AVVIATA.
- Ambiente locale: UPDATE REQUIRED.
- Allineamento produzione: BLOCKED.
- Rilascio: NON AUTORIZZATO.

### Diario operativo

- Analisi documenti multilingua e lingue aggiuntive completate.
- Approvato sviluppo integrato.
- Approvate regole funzionali e catalogo.
- Confermato filtro Inglese iniziale.
- Verificato ambiente WordPress locale.
- Rilevata divergenza dei dati locali rispetto alla produzione.
- Approvata strategia di aggiornamento locale tramite backup completo.
- Approvato utilizzo di GitHub come fonte condivisa del blueprint.

### Prossimo step

Completare e validare la pubblicazione del blueprint.

Successivamente, attendere disponibilità degli archivi della produzione per aggiornare l'ambiente locale.

Nessuna implementazione funzionale autorizzata.
