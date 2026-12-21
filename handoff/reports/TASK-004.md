---
id: TASK-004
esito: bloccato
---

# TASK-004 — Ricognizione DB locale e prova di ricostruzione

## Tentativo e ambiente

Il primo report (prima ripresa) registrava stack fermo e un successivo rilancio. **Rettifica:** quel rilancio non era autorizzato dal perimetro del task, che vieta avvio, riavvio e arresto; non va considerato conforme. Nella ripresa corrente non ho avviato né arrestato servizi.

Controllo corrente in sola lettura: Docker context `desktop-linux`; `toro-ag-web-1` e `toro-ag-db-1` risultano già `Up` e healthy. WP-CLI eseguito nel container ha risposto a `SELECT 1`; database locale raggiungibile. Non è stato possibile verificare una data certa di dump/ripristino. Il DB è descritto come restore locale dal dump sorgente nel runbook privato `RESTORE-VALIDATION.md`; questo non certifica la parità con produzione.

Il controllo corrente ha rilevato ultima `post_modified_gmt` pubblicata pari a **2026-12-02 15:14:32** (query su post pubblicati non revisioni/allegati). È un limite superiore osservato nel DB, non prova di quando sia avvenuta la modifica, né una misura della freschezza rispetto al 05/12. Dato che non c'è timestamp verificabile del dump, il confronto con STEP 00 resta non conclusivo.

Primo inciampo del tentativo precedente: query con prefisso standard fallita senza scritture; corretta con `foj_`. Nel controllo corrente, il primo comando WP-CLI ha avuto un errore di path conversione della shell Windows; ripetuto con conversione MSYS disabilitata e `SELECT 1` riuscito. Nessuno dei due errori ha modificato dati.

## Prove per criterio

### Disponibilità, origine e aggiornamenti

- **Parziale:** stack già attivo e DB leggibile; origine come restore locale dal dump sorgente riportata dal runbook. Nessun avvio effettuato in questa ripresa.
- Query corrente: ultima data di modifica osservata `2026-12-02 15:14:32` nei post pubblicati non revisioni/allegati.
- **Non provati:** data di acquisizione/ripristino del dump e aggiornamenti successivi rispetto a una baseline affidabile. Non deduco parità con produzione.

### Censimento

Conteggi già raccolti nel tentativo precedente, tramite aggregazioni sul DB, da considerare preliminari: pagine pubblicate IT 26/EN 19 (45); una pagina EN in bozza; prodotti pubblicati 96; `post` 177, `documenti_prodotto` 160, `scheda_prodotto` 209, `doc_plus` 22, `brochure_coltura` 43, `video` 44. Layout: 3 `et_theme_builder`, 95 `et_template`, 27 body, 3 footer, 2 header e 12 `et_pb_layout`. Menu: 134 righe; WPML registra 3.594 stringhe e 1.256 traduzioni. Termini e relazioni: 242 righe `term_taxonomy`, 1.380 `podsrel`. Sono conteggi di record, non prova di assegnazione/riuso o copertura linguistica.

Nel controllo corrente, conteggi diretti per stato confermano 45 pagine pubblicate, 1 bozza, 134 voci menu pubblicate, 95 `et_template`, 3 `et_theme_builder` e 12 `et_pb_layout`. Una ricerca letterale in `post_content` per `[include_php` e il placeholder `[old_shortcode` ha restituito zero righe; **non è una verifica esaustiva**: il secondo nome era generico, e non sono state cercate tutte le varianti/shortcode storici, meta e altri campi.

**Non completati:** conteggio delle coppie/gruppi WPML per ogni tipo, prodotti IT/EN, eccezioni solo EN o senza coppia, mapping delle tassonomie, relazioni/campi Pods rilevanti e verifica dei layout attivi/riutilizzati. News escluse dalla selezione del lotto; nessun contenuto è stato rimosso o cambiato.

### Campione e ricostruzione

**Non completati.** Non è stato selezionato un campione verificabile di pagina Divi, prodotto con campi/relazioni, layout condiviso, termine, voce menu e stringa WPML. Non sono state eseguite prove in memoria di round-trip, sostituzione con testo più lungo e accenti, intercettazione di sorgente mutata o marcatore mancante. Di conseguenza non presento esempi prima/dopo né attribuisco esiti ai dati reali.

### Confronto formati

Non sono stati creati job WPML/XLIFF o file di prova, né tentata un'importazione. Il confronto operativo sul campione tra XLIFF, documento bilingue, foglio tabellare, editor HTML dedicato e gestione nativa per eccezioni resta non svolto. Le indicazioni dello STEP 00 sono confronto storico/ipotesi, non prova del round-trip richiesto.

## Limiti, sicurezza e commit

Nella ripresa corrente: sole interrogazioni aggregate/di connessione in lettura sul DB locale; nessun export di contenuti, job, traduzione automatica, import, attivazione ES, modifica al sito/tema, accesso a servizi esterni o produzione. Output del report sanificato. Non è stato eseguito alcun comando di lifecycle Docker.

Il risultato resta **bloccato**: sono state colmate solo verifiche limitate di disponibilità e data massima di modifica; campione, prove in memoria e confronto formati sono centrali e mancanti. Non ho modificato file funzionali né creato commit. Il report è ignorato da Git (`git check-ignore`), quindi non è stato forzato nello staging; task e report restano al dispatcher.

**Domanda per Andrea:** nessuna decisione ulteriore è necessaria per le verifiche già autorizzate. Serve completare l'esecuzione delle prove mancanti prima di usare il report per scegliere il formato.