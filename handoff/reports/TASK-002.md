---
id: TASK-002
esito: bloccato
---

# TASK-002 — Analisi delle differenze tra tema locale e snapshot

## Tentativo

Ho riusato l’inventario privato `../TASK-001-private-inventory.json` e la root snapshot già indicata nel TASK-001, senza rieseguire il censimento. Ho letto l’incarico, il report TASK-001 e i riferimenti d’ingresso pertinenti. Ho estratto i 18 percorsi, verificato che le copie esistono e confrontato i file con `git diff --no-index`; ho inoltre misurato byte, LF/CRLF e presenza di NUL. Nessuna copia è stata modificata. Nessun codice eseguito, build, accesso DB o server.

## Prove per criterio

- **18 percorsi:** individuati tutti dall’inventario e confrontati; tabella completa sotto.
- **Differenze effettive:** per 13 file PHP gli output del diff sono vuoti mentre gli hash inventariati e le dimensioni differiscono. I dati grezzi mostrano che la copia locale usa CRLF e lo snapshot LF, ma le dimensioni diverse indicano anche possibili cambi sostanziali: non è affidabile concludere “solo line endings” dal diff vuoto (probabile normalizzazione Git). L’analisi riga per riga normalizzata, necessaria per proposta e impatto, non è stata completata.
- **Altri file:** `.gitignore`, `README.md`, `import/news-importer.php`, `style.scss` e `style.css.map` hanno diff con contenuto. Per `.gitignore`, il locale aggiunge regole di esclusione esplicite per documenti e artefatti/riservati, mentre lo snapshot ha regole più brevi. Il README snapshot dichiara genericamente compatibilità multilingua completa e requisiti versione; il locale descrive WPML con riferimenti al blueprint e ambiente validato. `style.scss` snapshot omette regole del layout documenti e il commento di fallback `[video_pagina]`; `style.css.map` è un artefatto generato con mapping diverso. Il diff dell’importatore è ampio (420 righe), prevalentemente spaziatura nelle prime sezioni, ma non è stata esaminata integralmente ogni modifica sostanziale.
- **Codice e decisioni individuali:** criterio non soddisfatto. Le osservazioni sopra non bastano a raccomandare quale versione conservare per ciascun file né a valutare tutte le dipendenze/effetti IT-EN. Nessuna proposta di integrazione è autorizzata o applicata.
- **Immutabilità:** nessuna scrittura nelle due copie; non è stata eseguita una verifica hash finale delle root.

## Tabella dei 18 file

| Percorso | Differenza rilevata | Impatto | Proposta | Motivazione / limite |
|---|---|---|---|---|
| `.gitignore` | Regole locali estese (allowlist docs, segreti/artefatti e workflow); snapshot regole ridotte con `docs/` generale | Alto per esposizione e selezione Git | Da verificare; non sostituire il locale | Serve confronto completo e preservare la policy adottata nel repository; nessuna modifica |
| `README.md` | README locale aggiornato a fonti/ambiente e blueprint; snapshot descrive supporto WPML generico e soglie versioni | Documentale, possibile affermazione non comprovata | Locale | Coerente con fonti correnti; verificare tutto il diff prima della decisione finale |
| `import/news-importer.php` | Differenza di contenuto ampia, inclusi spazi e potenzialmente modifiche funzionali | Potenzialmente funzionale, area import | Da verificare | Diff integrale non revisionato; non eseguire importatore |
| `inc/admin-agente-elenco.php` | File differente; locale CRLF, snapshot LF; dimensioni e hash non concordano | Potenzialmente funzionale | Da verificare | Diff Git vuoto non attendibile in presenza di normalizzazione; manca confronto byte/righe normalizzato |
| `inc/admin-agente-modifica.php` | File differente; locale CRLF, snapshot LF; dimensioni diverse | Potenzialmente funzionale | Da verificare | Contenuto sostanziale non isolato |
| `inc/admin-agente-nuovo.php` | File differente; locale CRLF, snapshot LF; dimensioni diverse | Potenzialmente funzionale | Da verificare | Contenuto sostanziale non isolato |
| `inc/helpers/file-icon.php` | File differente; locale CRLF, snapshot LF; dimensioni diverse | Potenzialmente funzionale | Da verificare | Contenuto sostanziale non isolato |
| `inc/helpers/language-flag copy.php` | File differente; locale CRLF, snapshot LF; dimensioni diverse | Potenzialmente funzionale | Da verificare | Helper lingua: non dedurre equivalenza senza diff normalizzato |
| `inc/helpers/secure-download.php` | File differente; locale CRLF, snapshot LF; dimensioni diverse | Funzionale/sicurezza | Da verificare | Non scegliere una versione senza leggere modifiche sostanziali |
| `inc/helpers/view-loader.php` | File differente; locale CRLF, snapshot LF; dimensioni diverse | Potenzialmente funzionale | Da verificare | Contenuto sostanziale non isolato |
| `inc/shortcodes/documenti-cultura.php` | File differente; locale CRLF, snapshot LF; dimensioni diverse | Funzionale, output documenti | Da verificare | Potenziale impatto su IT/EN; manca analisi del contenuto |
| `inc/shortcodes/documenti-nel-prodotto.php` | File differente; locale CRLF, snapshot LF; dimensioni diverse | Funzionale, output prodotti | Da verificare | Potenziale impatto su IT/EN; manca analisi del contenuto |
| `inc/shortcodes/hero-tipidiprodotto-colture.php` | File differente; locale CRLF, snapshot LF; dimensioni diverse | Funzionale, layout/contenuto | Da verificare | Manca analisi dei cambi e dipendenze |
| `inc/shortcodes/prodotti-cultura.php` | File differente; locale CRLF, snapshot LF; dimensioni diverse | Funzionale, output prodotti | Da verificare | Manca analisi dei cambi e regressioni |
| `inc/tools/wpml-config-generator.php` | File differente; locale CRLF, snapshot LF; dimensioni diverse | Tool WPML, potenzialmente funzionale | Da verificare | Non eseguire; confrontare sorgenti e output attesi staticamente |
| `inc/views/area-cambio-password.php` | File differente; locale CRLF, snapshot LF; dimensioni diverse | Funzionale, area riservata | Da verificare | Manca analisi delle modifiche |
| `style.css.map` | Mapping Sass differente; artefatto JSON senza NUL | Non funzionale da solo, collegato all’output CSS | Da verificare | Non basta per decidere la coppia SCSS/CSS; nessuna build autorizzata |
| `style.scss` | Snapshot rimuove regole `.doc-plus-*` e commento fallback `[video_pagina]` | Funzionale CSS/layout | Locale, provvisoriamente | Regole eliminate potrebbero avere consumatori; occorre collegare il mapping/CSS e verificare lo scope |

## Esito e limite

**Bloccato:** la prova di diff per i 13 PHP non distingue le variazioni di fine riga dalle modifiche sostanziali; la sola statistica byte non le classifica. Perciò il criterio richiede un confronto normalizzato più accurato e lettura delle parti cambiate prima di formulare conclusioni affidabili. Anche l’importatore non è stato revisionato integralmente. Non attribuisco una causa esterna: è incompleto il confronto richiesto. Non ho modificato file di lavoro funzionali né effettuato commit; report e task restano al dispatcher.

**Domanda per Andrea:** nessuna decisione tecnica è richiesta ora; serve completare l’analisi dei diff normalizzati dei PHP e il diff integrale dell’importatore prima di approvare le versioni da conservare. Nessun terzo è coinvolto da questa analisi locale.
