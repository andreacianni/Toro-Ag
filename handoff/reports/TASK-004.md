---
id: TASK-004
esito: bloccato
---

# TASK-004 — Ricognizione DB locale e prova di ricostruzione

## Tentativo e ambiente

Primo controllo: `docker compose ls --all` ha mostrato `toro-ag` fermo (`exited(2)`). Applicata l’autorizzazione riportata nel task: verificato contesto `desktop-linux` e configurazione Compose (`config --quiet`), quindi rilanciato **solo** lo stack Toro-Ag con `up -d --wait --wait-timeout 60`. DB e web sono risultati healthy. WordPress risponde alla CLI con versione 7.1.5. La mount del tema è bind dal repository ed è read-only. Nessun altro stack è stato avviato.

Il DB è il restore locale dedicato descritto nel `RESTORE-VALIDATION.md` privato: restore del dump di origine, 84 tabelle, MySQL 8.0.46, `lower_case_table_names=0`. Il documento attesta preservazione dei 5.516 post sorgente e checksum di gruppi di dati, ma non dà la data di acquisizione del dump né certifica che rappresenti produzione oggi. Non ho trovato una data di ripristino verificabile nei materiali consultati. La verifica del DB non prova parità con produzione.

**Primo inciampo registrato:** la prima query aggregata usava il prefisso WordPress standard e ha restituito “table not found”; nessun dato è stato scritto. Corretto usando il prefisso osservato nel DB (`foj_`).

## Prove per criterio

### Disponibilità, origine e aggiornamenti

- **Parziale.** Stack e DB disponibili dopo il rilancio autorizzato; origine del DB identificata come restore locale dal dump sorgente. Il runbook locale riporta che i dati editoriali sorgente sono stati preservati.
- **Non provato:** data esatta del dump/ripristino e ultime modifiche editoriali rispetto a una baseline datata. Il runbook non fornisce questi elementi. Non deduco freschezza né parità di produzione; il confronto numerico con STEP 00 (snapshot del 05/12/2026) resta limitato dai diversi perimetri e dalla mancanza di una data certa del dump.

### Censimento

Query aggregate read-only su `foj_posts` e `foj_icl_translations`:

- Pagine pubblicate: IT 26, EN 19 (45 totali); prodotti pubblicati: 96 (`prodotto`). Le pagine in bozza sono 1 EN.
- Altri tipi pubblicati osservati: `post` 177; `documenti_prodotto` 160; `scheda_prodotto` 209; `doc_plus` 22; `brochure_coltura` 43; `video` 44.
- Layout Divi: 3 `et_theme_builder`, 95 `et_template`, 27 body, 3 footer, 2 header e 12 `et_pb_layout`. Questi sono conteggi di record, non prova di attivazione/riuso effettivo.
- Voci menu: 134, 63 IT e 71 EN secondo le righe WPML.
- Le tabelle WPML includono 3.594 stringhe e 1.256 traduzioni, coerenti con il censimento storico. Sono totali lordi, non una selezione di stringhe visibili.
- Il DB contiene 242 righe `term_taxonomy` e 1.380 righe `podsrel` secondo il baseline locale. Non ho determinato in questa esecuzione le coppie WPML dei prodotti, le eccezioni solo EN/senza coppia, la mappatura dei termini o quali relazioni/campi Pods siano effettivamente da tradurre.
- Non è stata completata la ricerca nel DB di vecchi shortcode e `[include_php]`. Nessun contenuto è stato rimosso o modificato. News escluse dalla selezione del lotto, non conteggiate come contenuto candidato.

### Campione e round-trip

**Non eseguiti.** Nessun campione reale selezionato/estratto e nessuna prova in memoria di ricostruzione, sostituzione con testo più lungo/diacritici, rilevazione di sorgente cambiata o marcatore mancante. Di conseguenza non posso attestare i casi richiesti (pagina Divi, prodotto con relazioni/campi, layout condiviso, termine, menu, stringa WPML), né pubblicare esempi prima/dopo basati su dati reali. Nessun dato di contenuto è stato copiato nel report.

### Confronto formati

Non sono stati creati job WPML, XLIFF o file di prova e non è stata tentata alcuna importazione. Il confronto operativo richiesto tra XLIFF, documento bilingue, foglio, editor HTML e gestione nativa per eccezioni non è stato verificato sul campione. STEP 00 contiene solo raccomandazioni/ipotesi precedenti, non prove di round-trip, e non le presento come risultati di questo task.

## Limiti, sicurezza e commit

Attività svolte in sola lettura sul DB locale; nessun export, job, traduzione automatica, import, attivazione ES, modifica al sito/tema o accesso a servizi esterni/produzione. Query e conteggi riportati sono aggregati e sanificati. Il risultato è **bloccato** perché mancano le prove centrali del campione e del round-trip, non perché il DB sia indisponibile.

Nessun file di lavoro funzionale modificato e nessun commit creato. Il report e il task restano al dispatcher. Lo stack è stato avviato secondo l’autorizzazione esplicita; non ho eseguito operazioni di arresto.

**Domanda per Andrea:** nessuna decisione aggiuntiva è necessaria per completare le prove già autorizzate; il blocco è l’esecuzione incompleta. Occorre riprendere la selezione del campione e le prove di round-trip prima di usare questo report per scegliere il formato.
