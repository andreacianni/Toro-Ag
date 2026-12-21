---
id: TASK-001
titolo: "Ricognizione e confronto della baseline del tema locale con lo snapshot di produzione"
stato: approvato
creato: 2026-12-21
---

## Mandato

Prima dello sviluppo ES (pubblicazione entro il 30/04/2027), verificare l'allineamento effettivo delle due copie del child theme Toro.AG e proporre una baseline da consolidare in un incarico successivo. Non assumere che Git o la versione locale siano più corretti della copia di produzione.

Ambiente autorizzato: macchina locale Windows, profilo Pi ANDREA, ramo `feature/spanish-language`. Riferimenti: `workflow.json`, `AGENTS.md`, `docs/START_HERE.md`, Project Card e indice documentale; blueprint documenti multilingua STEP 10 per le eventuali differenze nelle funzionalità già validate; metodo al tag dichiarato.

Input (entrambi da preservare):
- Tema locale: working tree reale del repository Toro-Ag, root ottenuta con `git rev-parse --show-toplevel` (non solo i file tracciati); commit di adozione `6ca32d4`, fatti salvi i commit documentali successivi.
- Snapshot di produzione scaricato da Andrea il 21/12/2026, cartella sorella del repository denominata `2026-12-21 backup del tema`. Individuare la root effettiva del child theme (anche se annidata). Non scambiare questa copia per la produzione live. Se assente, illeggibile o ambigua, fermarsi e chiedere un solo chiarimento nel report.

### Attività

1. Verificare branch, HEAD, stato Git e staging in sola lettura (senza alterare WIP). Inventariare ricorsivamente le due root per percorso relativo, includendo file nascosti, ignorati e non tracciati, senza seguire link/junction fuori dalle root. Registrare eventuali esclusioni tecniche, errori di lettura o collisioni di maiuscole/minuscole. Escludere il database interno di `.git/` dal confronto dei contenuti ma segnalare l'eventuale presenza di metadati Git nello snapshot.
2. Confrontare dimensione e hash SHA-256, non timestamp. Classificare ogni percorso una sola volta: identico, differente, solo locale, solo snapshot produzione. Riportare conteggi riconciliati per entrambe le copie; mantenere l'inventario completo in locale. Per i file testuali differenti separare le differenze solo CRLF/LF, encoding/BOM o altre differenze non funzionali da quelle sostanziali, senza normalizzare o riscrivere gli originali.
3. Attribuire una seconda classificazione motivata: differenza attesa (documentazione, strumenti/test, sorgenti e artefatti di sviluppo, configurazioni locali ecc.), differenza funzionale, possibile residuo/duplicato, oppure da verificare. Non applicare esclusioni generiche in base al nome della cartella o all'estensione. Individuare duplicati esatti tramite hash anche a percorsi diversi, possibili copie rinominate, backup, file temporanei, log, esportazioni, strumenti non necessari e materiali eventualmente caricati per errore. Distinguere materiale utile in sviluppo da quello necessario al runtime; rilevare possibili esposizioni di file non destinati al web senza leggere o riportare valori segreti.
4. Per ogni file funzionale differente o presente da un solo lato, analizzare il contenuto effettivo e le dipendenze/riferimenti: funzioni e hook WordPress, shortcode, template, risorse CSS/JS e asset, stringhe/lingue e funzionalità IT/EN esistenti, con attenzione alle regressioni dello STEP 10 quando pertinenti. Usare diff testuali e storia Git locale pertinente per contestualizzare modifiche, non la sola data; per binari indicare la natura della differenza e le evidenze disponibili. Valutare insieme sorgenti e output (es. `style.scss`, `style.css`, `style.css.map`) senza compilare. Non dare per inutilizzato un file solo perché non si trova un riferimento statico: possono esistere richiami dinamici o dal DB/Divi/WPML; in caso di dubbio indicare la verifica futura necessaria.
5. Proporre, per ciascuna differenza funzionale, una scelta motivata: conservare locale, conservare snapshot produzione, integrare selettivamente oppure sospendere la decisione. Specificare cosa cambia realmente, impatto/rischio, motivazione, evidenza e eventuale prova da eseguire dopo l'approvazione della baseline. Motivare singolarmente o per gruppi omogenei i residui candidati alla rimozione, distinguendo duplicati esatti, file obsoleti e casi incerti. Non rimuovere nulla.
6. Concludere con una proposta ordinata di azioni per il futuro consolidamento: file da mantenere, recuperare, integrare, verificare o proporre per rimozione; indicare le decisioni richieste ad Andrea e gli eventuali limiti di completezza dello snapshot. Nessuna decisione esecutiva implicita.

### Limiti inderogabili

- Solo analisi statica in lettura delle due copie e della storia Git locale. Nessuna modifica, cancellazione, rinomina, sincronizzazione, importazione, compilazione, attivazione, cambio configurazione, esecuzione del codice del tema, avvio di ambienti o accesso al DB.
- Nessun accesso al sito live o al server (HTTP, FTP/FTPS/SFTP, SSH, API, WordPress admin ecc.); non usare automatismi o credenziali residue. Non recuperare file mancanti dal server.
- Nessun intervento di consolidamento né avvio sviluppo ES. Nessun checkout/reset/stash/clean o modifica dell'indice Git. Non alterare file funzionali o backup.
- Uniche scritture consentite dopo approvazione: inventario/diff e dettaglio privato in una cartella di analisi separata da entrambe le root; report sanificato in `handoff/reports/TASK-001.md` secondo il metodo. Nessun altro file del progetto da modificare. Il dispatcher gestisce stato, commit del report e push sul ramo di lavoro; non pubblicare l'inventario integrale, diff grezzi, segreti, dati privati o percorsi personali nel repository pubblico.
- Controllare a fine analisi che entrambe le copie siano rimaste inalterate (stato Git/staging e inventari/hash dei contenuti confrontati; eventuali variazioni esterne vanno dichiarate).

## Autorizzazione

Andrea ha approvato esplicitamente TASK-001 il 21/12/2026. Autorizzata esclusivamente l'analisi locale in lettura descritta nel mandato e la consegna del report tramite dispatcher, nel rispetto di tutti i limiti indicati. Nessun intervento di consolidamento o accesso alla produzione autorizzato.

### Rilancio autorizzato — 21/12/2026

Andrea autorizza il secondo tentativo, limitato alle attività rimaste incomplete nel [report del primo tentativo](../reports/TASK-001.md).

Riutilizzare l'inventario già salvato in `../TASK-001-private-inventory.json` e i risultati acquisiti (66 identici, 18 differenti, 249 solo locale, 1 solo snapshot); non ripetere inutilmente il censimento iniziale. Identificare e analizzare le differenze di contenuto (incluse quelle solo formali), classificare i file esclusivi e i duplicati, verificare riferimenti e dipendenze pertinenti, formulare le proposte motivate di conservazione/integrazione/rimozione candidata e completare la verifica finale di inalterazione. Considerare i nuovi commit e file di handoff generati dal workflow come differenze documentali attese, non come modifiche funzionali. Se l'inventario precedente non è utilizzabile o sono emerse variazioni negli input, dichiararlo e aggiornare soltanto le evidenze necessarie.

Aggiornare il report esistente conservando l'esito e le evidenze del primo tentativo e documentando il secondo. Non interrompere il lavoro per la sola presenza di attività ancora da svolgere: completarle; in caso di impedimento concreto, indicare il motivo specifico e, se serve una decisione, una sola domanda per Andrea. Restano invariati tutti i limiti e criteri obbligatori originari.

### Terzo tentativo — istruzioni integrative (rilancio autorizzato il 21/12/2026)

Il secondo report non identifica la causa concreta dell'arresto e il log mostra un comando fallito alle 08:09:16 seguito da altri comandi riusciti. Non ripetere una terza ricognizione iniziale: utilizzare l'inventario già presente, procedere direttamente all'analisi dei 18 file differenti (diff effettivi, una proposta per ciascuno), quindi classificare i file esclusivi e i duplicati e svolgere la verifica finale. Salvare progressivamente il dettaglio nell'area privata autorizzata; se necessario, lavorare per gruppi di file. Non dichiarare bloccato il task solo perché il lavoro non è ancora finito; continuare finché non è completato o si manifesta un impedimento concreto non risolvibile nello scope.

Nel report del successivo tentativo indicare esplicitamente, se ricostruibile dal log locale del dispatcher, cosa ha causato l'arresto precedente (incluso l'esito del comando fallito, distinguendo errore recuperato da errore bloccante). Se si verifica un nuovo arresto, documentare obbligatoriamente: ultimo passo completato, azione/comando non riuscito ed errore sanificato, causa accertata o ipotesi dichiarata, tentativi di soluzione, motivo per cui non è possibile continuare e azione necessaria per sbloccare. Se la causa non è ricostruibile, dirlo esplicitamente; non inventarla. Non esporre log grezzi, segreti o percorsi personali. Conservare il lavoro già svolto.

Andrea ha autorizzato esplicitamente il terzo tentativo il 21/12/2026, con i limiti e le istruzioni sopra indicati. Nessuna estensione del mandato.

## Criteri e prove

- [ ] Root effettive e snapshot identificati, branch/HEAD e stato iniziale documentati; eventuali limiti dichiarati.
- [ ] Inventario completo locale delle quattro classi con percorsi relativi/hash e conteggi coerenti; report pubblico con riepilogo numerico e riferimento non personale al dettaglio privato.
- [ ] Differenze attese separate da differenze funzionali e residui; spiegazione verificabile delle esclusioni e dei duplicati, inclusi file ignorati/non tracciati.
- [ ] Tutte le differenze funzionali analizzate nel merito con evidenze pertinenti e proposta motivata (locale/produzione/integrazione/da verificare). Tabella nel report con percorsi tecnici pubblicabili, natura della differenza, proposta, motivazione e incertezze; dettaglio riservato solo in locale.
- [ ] Elenco motivato dei candidati alla futura rimozione con dipendenze/verifiche mancanti; nessun file dichiarato eliminabile sulla sola base del nome o del mancato riferimento statico.
- [ ] Proposta di consolidamento disponibile per decisione di Andrea; nessuna modifica alle due copie, nessun accesso server; verifica finale documentata.
- [ ] Report consegnato tramite dispatcher. Dichiarare ciò che non è stato verificato e le eventuali decisioni da sottoporre ad Andrea; se un criterio obbligatorio non è soddisfatto, esito bloccato.

## Passo successivo (fuori scope)

Andrea esamina le proposte e decide come consolidare la baseline. Dopo la decisione, definire con un incarico distinto il formato di esportazione dei contenuti da tradurre e la modalità di acquisizione delle traduzioni, confrontando le alternative su un campione senza imporre Excel. Conservare la scadenza del 30/04/2027.
