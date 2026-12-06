# TORO AG — Documenti multilingua e lingue aggiuntive

Versione: 1.1 — consolidamento documentale 06/12/2026\
Stato: APPROVATO — STEP 03 PASS; STEP 04A PASS in isolamento; STEP 04B applicazione locale PASS; STEP 05 PASS definitivo; STEP 06 PASS definitivo, validato dal Product Owner e dalla regia; STEP 07 PASS definitivo, validato dal Product Owner e dalla regia; STEP 08 PASS definitivo, validato dal Product Owner e dalla regia (33 PASS, 0 FAIL, 2 NOT TESTED); STEP 09 PASS definitivo in produzione, validato dal Product Owner; STEP 10 completato, matrice 35/35 PASS\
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
- Nessuna nuova UI amministrativa permanente. Eccezione operativa: interfaccia temporanea di importazione dello STEP 04B, da rimuovere dopo verifica.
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
- Nuove funzionalità amministrative permanenti o non pertinenti all'import temporaneo autorizzato.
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
- Regole grafiche comuni da mantenere anche negli step successivi: nessun conteggio numerico visibile nei pulsanti (bandiere e Tutte). Il tooltip dei pulsanti usa `Lingua (n)`, ad esempio `English (2)`. Conteggi interni e nomi accessibili restano disponibili. Il tooltip del documento multilingua continua a elencare le lingue assegnate.
- Globo `#0d6efd`, tanto nel filtro Tutte quanto accanto ai documenti multilingua.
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

Stato: **Docker operativo e validato dal Product Owner; STEP 03 PASS.** XAMPP resta conservato come fallback, non come ambiente primario né come copia nuovamente allineata.

Fonti normative: [Project Card](project-card.md), [operazioni Docker](docker-operations.md), [backup/ripristino/isolamento](backup-restore-isolation.md). Fonte delle verifiche: `RESTORE-VALIDATION.md` nello stack locale esterno al repository; evidenze grezze e archivi restano privati.

Evidenze acquisite nel ripristino e nel successivo adeguamento della policy statica, non rieseguite nel presente consolidamento:

- WordPress ripristinato direttamente su storage Linux; configurazione locale indipendente dall'hosting. Versioni e procedure sono nella Project Card e nel runbook, senza duplicarle qui.
- Database dedicato MySQL con `lower_case_table_names=0` impostato prima dell'inizializzazione; integrità delle 84 tabelle, inclusi i nomi case-sensitive, verificata.
- GUID, termini, assegnazioni, relazioni Pods/WPML e conteggi dei contenuti preservati. URL locali aggiornati con simulazione preventiva e strumenti compatibili con dati serializzati, escludendo i GUID.
- Tema child montato direttamente, in sola lettura nel container, dallo stesso repository: nessun secondo working tree. Junction XAMPP conservata, senza migrazione del fallback.
- Email, webhook, cron, comunicazioni operative esterne e accessi alla produzione bloccati. Allowlist browser limitata ai CSS/JS/font necessari; font Divi serviti localmente. Nessuna apertura Internet generale per PHP, CLI o DB.
- Frontend, wp-admin autenticato, permalink e media verificati. PDF orfano preesistente: eccezione approvata; attachment non corretti né eliminati.
- Caso Tempus rappresentativo nel DB: quattro lingue assegnate al documento. Al ripristino i consumatori erano ancora monolingua; le evidenze dell'integrazione prodotto sono nello STEP 05. Documents resta nello STEP 06.
- Inglese iniziale PASS nelle pagine inglesi Documents e prodotto. La matrice finale della feature non è automaticamente promossa da questi test preliminari.
- Archivi originali e nove file funzionali verificati SHA-256; nessun import delle lingue aggiuntive, nessuna installazione del relativo MU-plugin.

**Distinzione obbligatoria:** il collaudo Docker è distinto dal collaudo dell'importatore. Per le evidenze WordPress acquisite in sola simulazione vedere STEP 04B. La guardia MU di isolamento non è il MU-plugin d'importazione.

WP-CLI resta facoltativo per l'import locale; la procedura amministrativa temporanea rimane quella prevista dal progetto. Nessuna nuova verifica di disponibilità della produzione è stata effettuata. Il punto di ripresa e le autorizzazioni separate restano invariati.

## F. Roadmap

### STEP 00 — Analisi e decisioni

Stato: PASS.

Analisi tecniche già eseguite. Decisioni funzionali approvate.

### STEP 01 — Verifica ambiente locale

Stato storico: concluso con esito UPDATE REQUIRED; requisito di allineamento ora soddisfatto dallo STEP 03 PASS.

### STEP 02 — Blueprint e coordinamento GitHub

Stato: PASS, validato da ChatGPT.

Blueprint pubblicato sul branch `feature/multilingual-documents` (`eb22615`). Junction: PASS, stesso working tree confermato da percorso risolto, volume e ID NTFS di root, `.git`, indice e file campione.

### STEP 03 — Allineamento ambiente locale

Stato: **PASS — ambiente Docker ripristinato, isolato e validato dal Product Owner.** Gli archivi sono stati consegnati e verificati; il precedente blocco del 04/12/2026 è superato senza nuovi accessi alla produzione. XAMPP conservato come fallback. Evidenze: sezione E e `RESTORE-VALIDATION.md` locale; Project Card aggiornata nel consolidamento documentale.

Accettazione:

- Ambiente aggiornato e funzionante.
- Tema ancora collegato al repository.
- Dipendenze pertinenti allineate.
- Caso Tempus rappresentativo.
- Filtro Inglese iniziale verificato.
- Isolamento dei servizi esterni verificato.
- Project Card aggiornata.

### STEP 04 — Infrastruttura condivisa

Stato: STEP 04A **PASS in isolamento**; STEP 04B **PASS su WordPress Docker** per applicazione locale e verifiche documentate sotto. Integrazione nei consumatori non avviata.

### STEP 04A — Infrastruttura anticipata

Sviluppo anticipato autorizzato per la parte indipendente dall'allineamento locale. Esito: PASS per i controlli isolati; integrazione non testata.

| File | Attività completata |
|---|---|
| `inc/helpers/language-registry.php` | Catalogo di 22 voci in ordine approvato; slug, codice, nome, etichetta e asset espliciti. |
| `inc/helpers/language-flag.php` | Tre firme pubbliche preservate. `img.lang-flag` mantenuto, fallback testuale per asset mancanti o non caricabili. Portogallo `pt-pt.svg`, Polonia `pl.svg`, Sudafrica `za.country.svg` per Afrikaans. |
| `inc/helpers/multilingual-document.php` | Record JSON-serializzabile per ID già risolto da WPML; liste assegnate e filtrabili separate, distinzione tra nessuna lingua, legacy e errore; ordinamento e dedup per singolo prodotto/sezione. |
| `inc/helpers/additional-language-terms.php`, `import/additional-language-terms.php` | Pianificatore conservativo e procedura WP-CLI esplicita, fuori dal bootstrap. Simulazione, blocco ambiguità, applicazione vincolata al piano approvato, report ID e verifica finale dei mancanti. |
| `tests/multilingual-documents.php` | Fixture isolate, senza bootstrap WordPress né DB. |
| `docs/active/multilingual-documents-blueprint.md` | Stato, evidenze e punto di arresto. |

- **PASS:** lint PHP dei sei file; suite PHP isolata con e senza asset WPML; ispezione visiva dei 22 SVG locali, incluso il mapping polacco; fallback browser isolato su immagine bloccata e su clone usato dai consumatori. Fixture completa: seconda pianificazione con zero mancanti, non esecuzione dell'import.
- **FAIL:** nessuno nei controlli eseguiti.
- **NOT TESTED:** simulazione e applicazione WP-CLI sul sito, configurazione e dati reali WPML/Pods, filtri e contenuti end-to-end (incluso Tempus). Raccoglitori, renderer e filtri invariati; nessuna scrittura DB, modifica di configurazione, deploy o commit funzionale.

Punto di arresto: prima della prima simulazione sull'inventario WordPress allineato e prima di collegare il contratto ai consumatori. Procedura aggiornata nello STEP 04B.

### STEP 04B — Import amministrativo e validazione WordPress

Stato: **PASS in isolamento e su WordPress Docker** per il perimetro locale. Simulazione, applicazione e verifica a zero mancanti completate. Anomalia HTTP dei rifiuti nonce accettata come non bloccante dal Product Owner e non corretta.

| File | Attività completata |
|---|---|
| `inc/helpers/additional-language-import.php` | Servizio unico: lettura inventario, impronta vincolata al sito, lock condiviso MySQL/MariaDB, verifica sotto lock, inserimento per API e report ID. Pianificatore STEP 04A invariato. |
| `import/additional-language-terms.php` | Adattatore WP-CLI facoltativo per il locale, senza duplicazione della logica. |
| `import/additional-language-terms-admin.php` | Adattatore MU-plugin temporaneo: pagina nativa Strumenti, capability `manage_options` e `manage_terms` della tassonomia, POST e nonce distinti per simulazione e applicazione. Il nonce di applicazione è legato all'impronta mostrata. |
| `tests/additional-language-import.php` | Fixture in memoria per autorizzazioni, POST, nonce, piano, concorrenza, idempotenza e report. |

- **PASS:** lint dei nove file PHP degli STEP 04A/04B, suite regressione 04A e 27 verifiche isolate 04B (inclusi replay, lock perso/occupato/non disponibile e report dopo errore parziale). Controllo statico e fixture browser offline a 390/1200 px: tabella, assenza di overflow e conferma via tastiera.
- **FAIL:** nessuno nei controlli eseguiti.
- **NOT TESTED in isolamento:** pagina nel vero wp-admin, nonce/sessione WordPress e lock su DB reale; evidenze reali riportate sotto.

#### Collaudo WordPress Docker — sola simulazione, riferimento `cffcae3`

- **PASS — pagina/capability:** voce Strumenti presente per amministratore; sessione anonima rinviata al login e utente agente rinviato alla propria area senza esporre il form. Su WordPress reale, negazione separata di `manage_options` e `manage_categories` (capability `manage_terms` della tassonomia) blocca il controllo del servizio. Il redirect dell'agente precede la pagina import.
- **PASS — nonce:** nonce `plan` valido, nonce assente/errato respinto, nonce `apply` non accettato come `plan`. Verifica con le API WordPress della separazione delle azioni e del legame del nonce `apply` all'impronta; nessuna richiesta `apply` inviata.
- **FAIL — status HTTP nonce:** rifiuti con messaggio di sicurezza e senza piano, ma HTTP 200 anziché 403. Non corretto in questo incarico.
- **PASS — lock e connessione prevista:** prova separata (la simulazione non prende lock) con helper e chiave del servizio. Acquisizione sul `$wpdb` primario scrivibile, identità MySQLi e `CONNECTION_ID()` verificate e stabili dopo rilettura del piano. Seconda connessione allo stesso server respinta finché il lock è detenuto, poi acquisizione e rilascio riusciti. Il core `wp_insert_term()` usa lo stesso `$wpdb`; nessuna scrittura eseguita per verificarlo.
- **PASS — piano:** `pronto`, 22 righe wp-admin identiche al piano di servizio, impronta coincidente; 11 termini esistenti riutilizzati, 11 proposti, zero ambiguità/errori. Inventario e impronta nel report locale privato.
- **PASS — integrità:** SHA-256 prima/dopo invariati per tabelle termini, tassonomie, assegnazioni, termmeta e traduzioni WPML; nove funzionali 9/9 conformi al manifest. Guardia MU invariata; solo adattatore d'importazione aggiunto e lasciato installato temporaneamente. Sessioni di prova revocate.
- **NOT TESTED:** ramo di applicazione, inserimenti, perdita lock durante scritture, verifica post-applicazione a zero mancanti e integrazione nei consumatori. Nessun commit, push o deploy.

#### Tentativo di applicazione locale — STOP al backup

- **PASS parziale backup:** dump completo leggibile, trailer presente, CRC gzip e SHA-256 verificati; import del dump riuscito in un MySQL temporaneo senza rete.
- **FAIL verifica backup:** `mysqlcheck` sul ripristino temporaneo è terminato con codice non zero; causa non accertata. Istanza temporanea rimossa e ingresso web locale ripristinato. Dump conservato fuori dal repository, non dichiarato ripristinabile.
- **NON ESEGUITI:** nuova simulazione di conferma, applicazione, verifica zero mancanti e selettori. Nessun ID creato. MU-plugin temporaneo lasciato installato; guardia MU invariata.
- **PASS integrità:** snapshot di termini, tassonomie, assegnazioni, termmeta e traduzioni WPML identico al termine della simulazione precedente; nove funzionali 9/9 conformi al manifest. Nessuna correzione dell'anomalia HTTP.

#### Ripresa dal gate backup — STOP al confronto DB

- **PASS — backup esistente:** l'errore precedente era l'assenza dell'eseguibile `mysqlcheck` nell'immagine temporanea (exit 127), non un errore delle tabelle. Ripristino dello stesso dump e `CHECK TABLE`: 84/84 OK.
- **FAIL — DB invariato rispetto al backup:** confronto logico di schema e dati, normalizzando solo il timestamp finale del dump. Su 84 tabelle, solo `foj_options` differisce: due valori cambiati (`cron` e `action_scheduler_lock_async-request-runner`), nessuna opzione aggiunta o rimossa. Le altre 83 tabelle, incluse termini e assegnazioni, coincidono. Nessun valore privato riportato.
- **NON ESEGUITI:** simulazione di conferma, applicazione, verifica zero mancanti e selettori. Nessun nuovo backup e nessun ID creato. Ingresso web ripristinato, adattatore MU lasciato installato, nove funzionali 9/9 conformi al manifest.

#### Applicazione locale autorizzata — PASS

- Riutilizzato il backup validato e ricontrollato il suo SHA-256; nessun nuovo backup. Il Product Owner ha accettato come non bloccanti le due variazioni operative già rilevate in `foj_options`.
- Simulazione dal modulo di wp-admin: 11 mancanti e impronta identica al piano approvato. Un solo invio di applicazione dallo stesso modulo, via loopback interno; ingresso web dall'host temporaneamente sospeso e nessuna richiesta DB concorrente attiva rilevata prima dell'invio. Nessuna applicazione via WP-CLI.
- Report di 11 ID salvato fuori dal repository. Nuova simulazione: 22 riutilizzi, **zero mancanti**; tutti gli 11 termini nuovi disponibili nell'autocompletamento del selettore WordPress esistente.
- Invariati gli SHA-256 dei record preesistenti di termini, tassonomie, assegnazioni, termmeta e traduzioni WPML. Nove file funzionali 9/9 conformi al manifest.
- MU-plugin d'importazione rimosso dopo PASS; guardia MU invariata, ingresso locale ripristinato, sessione di prova revocata. Nessun commit, push, deploy o intervento sui consumatori.

Procedura a gate separati:

1. Con il servizio presente nel tema child attivo, installare temporaneamente **solo** `import/additional-language-terms-admin.php` in `wp-content/mu-plugins/`. Non serve attivazione via DB. Aprire **Strumenti → Import lingue aggiuntive** e simulare; verificare sito, nomi, slug, ID e impronta. Nessuna simulazione autorizza scritture da sola.
2. Per applicare, ottenere approvazione esplicita del piano e backup, poi confermare dalla stessa pagina. Il servizio blocca ambiguità, piano cambiato, concorrenza o assenza del lock. Prima del via libera, verificare che lock e scritture usino la stessa connessione al DB primario. Il lock coordina le esecuzioni della procedura, non la normale modifica da altri strumenti: usare una finestra senza editing concorrente dei termini.
3. Conservare il report degli ID per ambiente fuori dal repository, anche in caso di esito parziale. La procedura non è atomica: esaminare il report e ripianificare, senza rollback automatico. Ripetere la simulazione (zero mancanti), verificare selettori, legacy e asset sul sito. Rimuovere il MU-plugin dopo la verifica.

### STEP 05 — Prodotto e tipi prodotto

Stato: **PASS definitivo nel perimetro STEP 05**, validato da Product Owner e regia su Docker. Commit funzionale separato: `78e1694`. Non estendere questo esito a Documents, sezioni secondarie o collaudo integrato.

| File | Modifica |
|---|---|
| `inc/helpers/product-documents.php` | Raccolta comune Pods/WPML per prodotto e tipo, verifica allegato e record multilingua condiviso; dedup per ID risolto e per sezione, senza unire traduzioni. |
| `inc/classes/ToroLayoutManager.php` | Disponibilità derivata dalla stessa raccolta del renderer; inclusi prodotti con soli documenti. Esito documenti non tratto dalla cache persistente dei layout. |
| `inc/shortcodes/scheda-prodotto-dettaglio.php`, `inc/views/layouts/partials/sidebar-content.php` | Una riga per documento, metadati distinti, bandiere e globo con tooltip collegato tramite `aria-describedby`; rendering e attivazione dei controlli confinati alle due superfici. |
| `assets/js/product-documents-filter.js`, `assets/css/product-documents.css` | Filtri per slug esatti, conteggi documentali, visibilità di righe e sezioni, stato `aria-pressed` e tooltip con focus e chiusura Escape; video ancora monolingua. |
| `tests/product-documents.php` | Fixture del raccoglitore: risoluzione e dedup, stesso URL su ID distinti, separazione sezioni, contesti, legacy, errori, assenza lingua e fallback tipo prodotto. |

- **PASS — prodotto:** Tempus Air PR EN: manuale presente in EN/FR/DE/ES, bandiera corrispondente; una sola occorrenza con globo in Tutte. Tooltip con quattro lingue, raggiungibile con Tab e chiudibile con Escape. Verificato anche filtro FR a 390 px. Air PS EN: manuale escluso dal filtro Russo quando disponibile per altri documenti.
- **PASS — filtri e tipi prodotto:** conteggi pari alle righe visibili, stato attivo e sezioni vuote coerenti; Inglese iniziale su prodotto e tipo EN. Tipo Tempus Air EN: esercitati tutti i filtri e Tutte; tipo e prodotto IT mostrano i documenti del contesto IT e non espongono il filtro internazionale. I casi misti e senza lingua sono coperti dalle fixture; senza lingua nel tipo resta ammesso nella vista Tutte.
- **PASS — regressioni campionate:** scheda monolingua con bandiera, tre video Tempus Air PR con stessi URL/lingue della baseline e visibilità verificata al cambio filtro. Snapshot SHA-256 dei record preesistenti di termini, tassonomie, assegnazioni, termmeta e traduzioni WPML invariato. Lint PHP/JS e fixture (8 nuovi controlli e 27 verifiche condivise) PASS.
- **Divergenza visiva risolta:** la verifica iniziale del Product Owner era sull'ambiente locale errato, non sul Docker di riferimento. Su Docker, nuova verifica di Tempus Air PS: manuale presente in EN/FR/DE/ES con bandiere corrispondenti e globo in Tutte; RU e AL disponibili per gli altri documenti e non per il manuale; ordine EN → FR → RU → DE → ES → AL → Tutte. Nessuna correzione a codice, termini o associazioni necessaria.
- **FAIL residui nello STEP 05:** nessuno nei controlli eseguiti. In console permane `grecaptcha is not defined`, già noto dal ripristino isolato e fuori perimetro.
- **NOT TESTED:** riproduzione video esterna (isolamento), lettori di schermo reali e matrice completa su tutte le pagine. Nessuna modifica a Documents, sezioni secondarie, termini o plugin; evidenze browser conservate in locale.

### STEP 06 — Documents

Stato: **PASS definitivo su Docker**, validato dal Product Owner e dalla regia. Commit funzionale con i ritocchi condivisi STEP 05/06: `b784621`.

| File | Modifica |
|---|---|
| `inc/shortcodes/documenti-download.php`, `inc/helpers/product-documents.php` | Raccoglitore prodotto STEP 05 riusato con opzione distinta per mantenere in Tutte i documenti senza lingua nello storico Documents internazionale. Risoluzione, visibilità, ordinamento e dedup per ID risolto e sezione. La policy predefinita dello STEP 05 non cambia. |
| `inc/views/documenti-download.php`, `assets/css/documenti-download.css` | Layout card/grid con una sola riga per documento, renderer di riga/tooltip STEP 05 riusato, controlli per le sole lingue presenti, conteggi e ancore. Per le righe legacy di Altra Documentazione è adattata solo la presentazione monolingua esistente; raccolta, associazioni e dedup legacy restano invariati. |
| `assets/js/documenti-filter.js` | Unico handler per istanza Documents: selezione, bandiere, righe e sezioni, conteggio annunciato, sincronizzazione pulsanti desktop/mobile e navigazione. Rimossi gli handler inline concorrenti. |

- **PASS — su `localhost:8092`:** card dalla pagina reale; grid generata dallo stesso shortcode con WordPress Docker e caricata in una fixture browser senza modificare la pagina salvata. Entrambi a 1280 e 390 px, nessun overflow orizzontale a 390 px. Inglese iniziale: **94** righe; Tutte: **267**, identiche nei due layout. Verificati tutti i filtri, conteggi, contenitori, ancore e `aria-current` a scroll concluso. Contesto IT senza filtro internazionale.
- **PASS — Tempus Air PR/PS:** manuali una sola volta in Tutte, globo e tooltip con quattro lingue, focus da Tab e chiusura Escape. Visibili in EN/FR/DE/ES con bandiere corrispondenti; assenti negli altri filtri. Ordinamento conforme al catalogo e monolingua campionato invariato.
- **PASS — preservazione:** smoke test delle schede Tempus STEP 05 e fixture del raccoglitore (inclusa indipendenza delle due policy senza lingua); lint PHP/JS e `git diff --check`. Snapshot SHA-256 dei record preesistenti di termini, tassonomie, assegnazioni, termmeta e traduzioni WPML invariato. Nessuna modifica alle associazioni editoriali o ai raccoglitori delle sezioni secondarie.
- **FAIL residui:** nessuno nei controlli STEP 06 eseguiti. In console permane `grecaptcha is not defined`, noto dall'ambiente isolato e fuori perimetro.
- **NOT TESTED:** lettori di schermo reali e matrice integrata completa. La variante grid non è stata impostata nella pagina WordPress.

#### Ritocchi grafici trasversali — PASS

- `assets/js/product-documents-filter.js` e `inc/views/documenti-download.php`: rimossi i numeri visibili dai pulsanti; conteggi mantenuti nel tooltip nativo (`title`, es. `English (2)`), nel nome accessibile (`aria-label`) e nei dati interni.
- `assets/css/product-documents.css`: globo `#0d6efd` nei filtri e accanto ai documenti multilingua, senza modifiche alla logica.
- **PASS Docker:** prodotto Tempus Air PS, archivio Tempus Air Controllers e Documents; screenshot desktop e filtro Francese a 390 px. Conteggi EN/Tutte invariati (2/7, 4/13, 94/267); su prodotto e Documents verificati anche globo del manuale e tooltip da tastiera. L'archivio campionato non aveva documenti multilingua: verificato il globo del filtro e riusata la stessa regola per il globo documento.

### STEP 07 — Sezioni documentali secondarie

Stato: **PASS definitivo — validato dal Product Owner e dalla regia.** Commit funzionale `2e4378c`.

- Brochure, Doc-plus (pagina e coltura) e documenti di pagina utilizzano il contratto condiviso. Dedup per ID risolto nello scope locale; nessuna aggregazione per URL. I documenti misti sono ammessi in entrambi i contesti. Il legacy senza lingua resta ammesso solo nell'internazionale; gli errori della tassonomia non sono trattati come assenza di lingua.
- Globo `#0d6efd`, tooltip con tutte le assegnazioni, focus separato dal link e chiusura con `Esc`. I documenti di pagina mantengono le card per lingua in EN, con un gruppo separato per i multilingua. Nessun nuovo filtro: nessun pulsante o conteggio aggiunto. Le verifiche di disponibilità delle sezioni coltura usano gli stessi record visibili degli shortcode.
- **PASS — Docker `localhost:8092`, Edge 1280/390 px:** sezioni e link presenti nelle pagine reali IT/EN. Fixture privata generata via WP-CLI Docker, senza scritture editoriali: contesti IT/EN, assegnazioni complete vs. filtrabili, dedup (ID distinti con lo stesso URL conservati), legacy ed errore termini. Browser: brochure card/list, layout Doc-plus e documenti pagina IT/EN; verificati globo, colore, tooltip associato al focus, `Esc` e `Tab` verso il link.
- **PASS — regressione mirata STEP 05/06:** Tempus PR/PS e tipo Tempus EN con Inglese attivo; Documents EN 94 righe iniziali, 267 in Tutte, a entrambe le larghezze. Lint PHP/JS e `git diff --check` PASS. Nessuna modifica alle associazioni editoriali.
- **NOT TESTED:** multilingua secondario con assegnazioni editoriali reali (coperto da fixture non salvata), lettori di schermo reali e matrice integrata STEP 08.

URL QA sul Docker locale:

- Brochure: `/applicazioni/irrigazione-noccioleto/` e `/en/applications/greenhouse-irrigation/`.
- Doc-plus: `/en/applications/hazelnut-irrigation/` e `/en/resources/the-drips-advantages/`.
- Documenti pagina: `/approfondimenti/sub-irrigazione/` e `/en/resources/sub-surface-drip-irrigation/`.

### STEP 08 — Collaudo integrato

Stato: **PASS definitivo — validato dal Product Owner e dalla regia: 33 PASS, 0 FAIL, 2 NOT TESTED.** Collaudo su Docker `http://localhost:8092`, riferimento `ba1b69a`. T28 PASS per verifica del Product Owner. T26 e T35 non eseguiti, riservati allo STEP 09. Nessuna anomalia bloccante nei test eseguiti. Nessuna modifica funzionale, merge, deploy o accesso alla produzione.

Evidenze nuove: Edge 1280/390 px e audit Docker in sola lettura. Riutilizzate le evidenze approvate per importazione, ripristino/verifica backup e grid; nessuna ripetizione di queste operazioni. Termini e assegnazioni non modificati. Evidenze dettagliate fuori dal repository.

Il `grecaptcha is not defined` di baseline e l'esito HTTP 200 del rifiuto nonce STEP 04B (rifiuto effettivo, già accettato) restano fuori perimetro.

### STEP 09 — Rilascio produzione

Stato: **PASS definitivo in produzione, validato dal Product Owner.** T26 e T35 PASS, con verifica conclusiva del sito in STEP 10.

#### STEP 09A — Preflight e trasferimento di prova

- **PASS — backup e manifest:** snapshot del tema conforme alla baseline per i 13 file da sovrascrivere; nove file nuovi assenti nelle destinazioni dello snapshot. Dump del PO ripristinato in ambiente isolato, `CHECK TABLE` 84/84 OK. Manifest: 22 file del tema e MU-plugin temporaneo separato. Nessun nuovo backup e nessun trasferimento del database Docker.
- **PASS — FTPS:** verifica SHA-256 contro il certificato attendibile in FileZilla per l'endpoint configurato, con canali di controllo e dati cifrati; destinazione del tema confermata. `dummy.txt` assente prima dell'upload, poi verificato byte per byte e lasciato sul server per il controllo del PO. Nessun altro upload, cancellazione remota o deploy funzionale.
- `.env.ftp` è l'unica configurazione autorizzata; rimane privata ed esclusa da Git. Rimossi i profili locali obsoleti e l'automazione LiveSync, preservando le altre impostazioni VS Code. Dettagli infrastrutturali e prove private fuori dal repository.

#### STEP 09B — Deploy e importazione termini

- **PASS — tema:** 22/22 file funzionali trasferiti via FTPS e verificati SHA-256. CSS e JS con versione aggiornata e hash verificati via HTTP. Il MU-plugin temporaneo è stato installato separatamente per il PO.
- **PASS — termini live, verifica PO:** 11 termini creati nella tassonomia `lingua_aggiuntiva`; simulazione finale **zero mancanti**. Dalla differenza tra registro approvato e snapshot live pre-deploy risultano: Turco (`turco`), Portoghese (`portoghese`), Rumeno (`rumeno`), Olandese (`olandese`), Greco (`greco`), Ungherese (`ungherese`), Ceco (`ceco`), Serbo (`serbo`), Bulgaro (`bulgaro`), Danese (`danese`), Finlandese (`finlandese`). Gli ID live non sono dedotti da quelli Docker.
- **PASS — collaudo PO:** riproduzione video esterna e smoke produzione, registrati in T26/T35.

### STEP 10 — Chiusura

Stato: **completato — 35/35 PASS**. Documentazione di chiusura e integrazione su `main` autorizzate dal Product Owner.

- **PASS — pulizia:** verificato l'hash del MU-plugin temporaneo, rimosso via FTPS solo `additional-language-terms-admin.php`; assenza confermata e altre voci invariate.
- **PASS — operatività post-rimozione:** Documents EN 93 righe in Inglese e 266 in Tutte; filtri prodotto, PDF HTTP 200, Doc-plus e asset documentali operativi. `wp-admin` anonimo rinvia al login. Nessun ulteriore deploy, aggiornamento plugin o modifica funzionale.
- **Residui non bloccanti:** `grecaptcha is not defined` già noto e messaggio JS `Object` non attribuito, già osservato nello smoke STEP 09B. Nessun errore HTTP sugli asset documentali nel campione.

## G. Matrice di accettazione

Registrare esiti PASS / FAIL / NOT TESTED con evidenze sintetiche.

**Nuova** = controllo STEP 08; **precedente** = evidenza validata, non rieseguita.

| ID | Test | Stato | Evidenza |
|---|---|---|---|
| T01 | Catalogo: 21 lingue richieste disponibili | PASS | Nuova: 22/22 slug del registro presenti. Precedente 04B: autocompletamento degli 11 nuovi. |
| T02 | Afrikaans e termini legacy preservati | PASS | Nuova: Afrikaans mantiene ID 207; inventario 04B e hash dei record originali coincidono. |
| T03 | Importazione idempotente | PASS | Nuova: piano in lettura con 22 riusi, 0 mancanti e suite replay. Precedente 04B: applicazione singola e simulazione successiva a zero mancanti. |
| T04 | Bandiere semanticamente corrette | PASS | Precedente 04A: ispezione 22 SVG. Nuova: 22 asset risolti su Docker, fixture mapping PT/PL/ZA PASS. |
| T05 | Fallback testuale funzionante | PASS | Nuova: blocco di `en.svg` in Edge, testo `English` su riga e pulsante clonato; fixture aggiuntive per asset assente e lingua legacy. |
| T06 | Manuale Tempus presente nei quattro filtri assegnati | PASS | Nuova: PR/PS in EN, FR, DE, ES, sia prodotto sia Documents. |
| T07 | Manuale assente dai filtri non assegnati | PASS | Nuova: PS assente in RU/AL; entrambi assenti anche negli altri filtri non assegnati di Documents. |
| T08 | Una sola occorrenza in Tutte le lingue | PASS | Nuova: una riga per ciascun manuale in Documents e nel rispettivo prodotto. |
| T09 | Globo e tooltip con elenco completo delle lingue | PASS | Nuova: globo `#0d6efd`, elenco EN/FR/DE/ES nei tre casi provati (PR, PS, Documents). |
| T10 | Bandiera coerente con il filtro attivo | PASS | Nuova: SVG EN/FR/DE/ES corretti per entrambi i manuali; globo in Tutte. |
| T11 | Documenti monolingua senza regressioni | PASS | Nuova: riga 6563 in Documents conserva `en.svg` in Tutte; precedente 05/06: campioni monolingua. |
| T12 | Italiano + lingue estere nei rispettivi contesti | PASS | Nuova: fixture PHP e fixture WordPress Docker senza scritture, record misto in IT/EN con liste filtrabili distinte. |
| T13 | Documenti senza lingua: visibilità preesistente preservata | PASS | Nuova: fixture prodotto/tipo/Documents e secondarie (internazionale ammesso dove previsto, esclusione dagli altri filtri). |
| T14 | Documento condiviso tra prodotti distinti | PASS | Nuova: 17 ID in più schede prodotto distinte in Documents, non deduplicati globalmente. |
| T15 | Deduplicazione entro prodotto e sezione | PASS | Nuova: fixture alias WPML risolti allo stesso ID; sezioni indipendenti; riscontro sui manuali reali. |
| T16 | Record distinti con titolo o URL identico preservati | PASS | Nuova: fixture condivise e secondarie con ID distinti e titolo/URL uguale non fusi. |
| T17 | Inglese iniziale nella pagina prodotto | PASS | Nuova: PR e PS EN con Inglese attivo al caricamento. |
| T18 | Inglese iniziale in Documents | PASS | Nuova: Inglese attivo al caricamento, 94 righe. |
| T19 | Layout card | PASS | Nuova: pagina reale Documents, tutti i filtri esercitati. |
| T20 | Layout grid | PASS | Precedente 06: shortcode Docker in fixture, 1280/390 px e parità 94/267; file del layout e filtri invariati. Layout salvato nella pagina non testato. |
| T21 | Conteggi e navigazione | PASS | Nuova: conteggi corrispondenti alle righe in ogni filtro, titolo/nome accessibile e ancora desktop con `aria-current`; sidebar nascosta come previsto a 390 px. Precedente 06: grid. |
| T22 | Tipi prodotto e controlli disponibilità | PASS | Nuova: tipo Tempus EN 4/13 (EN/Tutte), archivio IT HTTP 200; fixture per fallback, sola presenza di documenti e visibilità. Precedente 05: tutti i filtri e contenitori. |
| T23 | Brochure | PASS | Precedente 07 validato dal PO: pagine IT/EN e fixture card/list. Nuova: pagine HTTP 200 e fixture ricalcolata senza assegnazioni reali. |
| T24 | Doc-plus | PASS | Precedente 07 validato dal PO: layout, pagina/coltura. Nuova: pagina coltura HTTP 200 e fixture Docker rigenerata. |
| T25 | Documenti di pagina | PASS | Precedente 07 validato dal PO: lista IT e card EN. Nuova: coppia IT/EN HTTP 200, fallback WPML e fixture Docker IT/EN. |
| T26 | Video senza regressioni | PASS | STEP 09: riproduzione esterna validata dal Product Owner. STEP 08: sorgenti e visibilità per lingua verificate sul Docker. |
| T27 | WPML: traduzioni e fallback | PASS | Nuova: corrispondenze IT↔EN per prodotto e pagina, Sub-Surface EN senza meta documenti propria e documenti dal fallback IT; fixture risoluzione e dedup. |
| T28 | Pods: selezione multipla e salvataggio | PASS | Verifica del Product Owner: salvataggio e persistenza delle associazioni multilingua Pods confermati. |
| T29 | Tastiera, tooltip e nome accessibile | PASS | Nuova: Tab, `Esc`, `aria-describedby`, nome nell'albero accessibile; precedente 07 su superfici secondarie. Lettore di schermo reale non provato. |
| T30 | Desktop e mobile | PASS | Nuova: Edge 1280/390 px, card Documents senza overflow a 390 px, filtri e tooltip. Precedenti 05/06/07: prodotto, grid e secondarie alle stesse larghezze. |
| T31 | Nessun nuovo errore PHP o JS | PASS | Nuova: nessun nuovo errore PHP nei log campionati o errore asset documentale; solo `grecaptcha is not defined` già noto in JS. |
| T32 | URL e autorizzazioni invariati | PASS | Nuova: URL PDF Tempus identici tra prodotto e Documents, entrambi 200 `application/pdf`; modifica anonima rinviata al login. Precedente 04B: capability e rifiuti effettivi. |
| T33 | Integrità dei termini e delle assegnazioni preesistenti | PASS | Nuova: 5/5 hash dei record pre-import identici, escluse solo le 11 aggiunte approvate; inventario 04B identico, snapshot prima/dopo STEP 08 invariato. |
| T34 | Backup e rollback verificati | PASS | Precedente 04B: stesso backup con hash verificato, ripristino offline e 84/84 `CHECK TABLE` OK. Nessun nuovo backup, rollback su ambiente attivo o prova in produzione. |
| T35 | Smoke test produzione | PASS | STEP 09: collaudo produzione validato dal Product Owner. STEP 10: frontend operativo dopo la rimozione del MU-plugin; accesso anonimo a `wp-admin` rinviato al login. |

Non dichiarare PASS per test non eseguiti.

## H. Strategia di rilascio

- Nessun trasferimento del database locale in produzione.
- Inventario dei termini live prima della creazione dei mancanti.
- Backup preventivo dei file e del database.
- Simulazione e creazione controllata dei termini mancanti via Strumenti WordPress, senza WP-CLI in produzione, secondo lo STEP 04B.
- Rilascio dei soli file del tema nel manifest approvato. Usare esclusivamente `.env.ftp`, privato ed escluso da Git: FTPS esplicito con impronta SHA-256 confrontata prima dell'autenticazione con quella attendibile in FileZilla per l'endpoint esatto e canale dati cifrato. Se la verifica fallisce, fermarsi. Nessun fallback in chiaro, modifica globale della fiducia TLS o automatismo FTP/SFTP/LiveSync.
- Previa autorizzazione, trasferire separatamente il singolo MU-plugin temporaneo. Rimuoverlo dopo verifica.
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
- Implementazione: STEP 05, STEP 06 e STEP 07 PASS definitivi; STEP 08 validato.
- Ambiente locale primario: Docker operativo e validato dal Product Owner; XAMPP fallback conservato.
- STEP 03: PASS, allineamento locale agli archivi consegnati completato.
- STEP 04A: PASS in isolamento. STEP 04B: applicazione locale PASS; catalogo a zero mancanti e MU-plugin temporaneo rimosso. Anomalia HTTP nota, accettata e invariata.
- Produzione: rilascio STEP 09 PASS definitivo; catalogo a zero mancanti, MU-plugin temporaneo rimosso, operatività confermata.
- Rilascio: completato. Nessun ulteriore deploy o aggiornamento plugin autorizzato.

### Diario operativo

- Analisi documenti multilingua e lingue aggiuntive completate.
- Approvato sviluppo integrato.
- Approvate regole funzionali e catalogo.
- Confermato filtro Inglese iniziale.
- Verificato ambiente WordPress locale.
- Rilevata divergenza dei dati locali rispetto alla produzione.
- Approvata strategia di aggiornamento locale tramite backup completo.
- Approvato utilizzo di GitHub come fonte condivisa del blueprint.
- STEP 02 validato da ChatGPT; junction verificata in sola lettura (stesso working tree).
- Autorizzato e completato lo STEP 04A in isolamento, senza eseguire la procedura WP-CLI.
- WP-CLI assente in produzione: predisposto adattatore amministrativo temporaneo STEP 04B su servizio condiviso, senza installarlo né eseguirlo su WordPress.

### Chiusura sessione — 04/12/2026

- **PASS:** STEP 02 e junction (stesso working tree, confermato in chiusura); STEP 04A e 04B in isolamento. Rieseguiti lint di 9 PHP, 26 verifiche STEP 04A per modalità con/senza asset WPML, 27 verifiche STEP 04B e `git diff --check`. Evidenze visive e fixture browser riportate negli step. Nessun FAIL nei test isolati.
- **BLOCKED:** STEP 03, timeout HTTP e FTP. Nessun aggiornamento locale e nessun rilascio.
- **NOT TESTED:** pagina, capability e nonce nel vero wp-admin; lock su connessioni DB reali; simulazione e idempotenza con inventario rappresentativo; compatibilità WPML/Pods, selettori e caso Tempus; integrazione e regressioni dei filtri. La matrice funzionale resta invariata.
- **Working tree funzionale preservato:** `inc/helpers/language-flag.php` modificato e tracciato. Otto file nuovi non tracciati, elencati sotto. Tutti e nove copiati fuori dal repository e verificati byte per byte tramite manifest SHA-256. Nessun file funzionale nel commit di chiusura.

File nuovi non tracciati:

- `inc/helpers/language-registry.php`
- `inc/helpers/multilingual-document.php`
- `inc/helpers/additional-language-terms.php`
- `inc/helpers/additional-language-import.php`
- `import/additional-language-terms.php`
- `import/additional-language-terms-admin.php`
- `tests/multilingual-documents.php`
- `tests/additional-language-import.php`

### Consolidamento documentale — 06/12/2026

- Product Owner: ambiente Docker validato; STEP 03 PASS recepito senza nuovi test, bootstrap o operazioni sui servizi.
- STEP 04A/04B restano PASS in isolamento; collaudo WordPress specifico ancora da eseguire. Nessun nuovo PASS d'integrazione dedotto dai test di ripristino.
- Aggiornati indice normativo, Project Card, runbook e workflow GitHub; documentazione storica conservata, Core generale invariato. In quella fase: preparazione locale senza commit/push; pubblicazione autorizzata separatamente.
- Nove file funzionali preservati e verificati SHA-256 prima/dopo; manifest e censimento dettagliato conservati fuori dal repository.

### Punto di arresto e sequenza di ripresa

Stop corrente: **progetto completato, STEP 10 chiuso, matrice 35/35 PASS**. `dummy.txt` rimosso in precedenza dal PO. Nessuna attività residua di rilascio; ogni nuovo intervento richiede un incarico separato.

STEP 06 resta validato dal Product Owner e dalla regia (commit funzionale `b784621`); STEP 05 resta validato (`78e1694`). Non ripetere ripristino o importazione STEP 04B.
