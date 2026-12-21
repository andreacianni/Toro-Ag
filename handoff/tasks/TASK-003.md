---
id: TASK-003
titolo: "Deploy mirato dei sorgenti SCSS e source map e verifica accesso FTPS"
stato: completato
creato: 2026-12-21
---

## Mandato

Andrea ha richiesto il deploy dei due file già confrontati per allineare i sorgenti del tema in produzione e verificare l'accesso al server. Esegui tramite dispatcher condiviso aggiornato, con Pi profilo ANDREA.

Repository Toro-Ag, ramo `feature/spanish-language`. Leggere AGENTS.md, workflow.json, Project Card e il runbook GitHub/FTPS nelle sole parti pertinenti. Riferimento: [revisione manuale TASK-002](../reports/TASK-002.md).

**Unici file autorizzati al trasferimento in produzione**, dalla root del child theme locale alla corrispondente root del child theme sul server:

- `style.scss`
- `style.css.map`

`style.css` è già identico secondo l'inventario iniziale e deve restare intatto. Non eseguire build, upload CSS, trasferimenti ricorsivi, sincronizzazioni, cancellazioni, modifiche al DB o altro deploy.

## Autorizzazione

Andrea il 21/12/2026 ha richiesto espressamente il deploy di SCSS e CSS source map e la verifica dell'accesso al server. Autorizzati soltanto i due file sopra, con verifiche di lettura correlate e consegna del report. Andrea ha autorizzato l’esecuzione nella coda ordinaria del dispatcher.

## Attività e criteri osservabili

- [ ] Verificare che il ramo e i sorgenti locali corrispondano alla versione revisionata e che la source map referenzi `style.scss` e `style.css`. Calcolare i tre hash locali (`style.scss`, `style.css.map`, `style.css`). Non modificare i file né compilare.
- [ ] Usare esclusivamente il canale FTPS esplicito con configurazione privata `.env.ftp`, come previsto dalla Project Card e dal runbook. Prima dell'autenticazione verificare l'impronta SHA-256 del certificato contro quella attendibile nell'ambiente locale FileZilla per l'endpoint esatto; canale dati cifrato. Se la verifica non è possibile o non coincide, fermarsi, spiegare il motivo e chiedere ad Andrea quanto manca. Nessuna credenziale, impronta, indirizzo infrastrutturale, configurazione o log grezzo in Git, chat o report; niente fallback FTP in chiaro/SSH/SFTP o disabilitazione TLS.
- [ ] Identificare senza ambiguità la root del child theme remoto e leggere in una cartella temporanea privata le tre copie remote (i due file da sostituire e `style.css`). Se il CSS remoto non coincide con il locale, o i due file remoti non corrispondono allo snapshot già scaricato né alla versione locale, fermarsi e riportare la differenza; non sovrascrivere cambiamenti imprevisti. Conservare le due copie remote pre-deploy come backup privato.
- [ ] Caricare esclusivamente `style.scss` e `style.css.map` (modalità binaria per preservare i byte). Se già identici, non ritrasferirli. Verificare subito il risultato rileggendo i due file remoti e confrontando SHA-256 con quelli locali. Verificare che `style.css` sia rimasto invariato. In caso di trasferimento parziale o verifica fallita, fermarsi e documentare lo stato effettivo, conservando il backup; non estendere lo scope o tentare rollback non autorizzato.
- [ ] Consegnare un rapporto sanificato in `handoff/reports/TASK-003.md`: esito della verifica FTPS, nomi dei soli file trasferiti, equivalenza degli hash prima/dopo, CSS invariato o anomalie, eventuale impedimento concreto. Non dichiarare successo se le prove obbligatorie mancano. Non modificare altri file del repository. Lascia al dispatcher la pubblicazione del report e dello stato. Nessun commit applicativo.

Nessun intervento di consolidamento ulteriore, nessun accesso al DB, nessuna cancellazione, nessun rilascio della versione ES.

## Chiusura del Lead — 21/12/2026

Andrea ha comunicato l'esecuzione conclusa e fornito il rapporto locale con esito completato. Verifiche dichiarate da Pi: certificato FTPS verificato prima dell'autenticazione, trasferimento dei soli `style.scss` e `style.css.map`, rilettura remota e SHA-256 corrispondenti ai tre file locali, `style.css` invariato. Nessun altro intervento. Il Lead ha revisionato il rapporto fornito in chat; le prove server sono state raccolte da Pi, non ripetute dal Lead.

Il task è chiuso come completato su richiesta di Andrea e non deve essere rilanciato dal dispatcher. Il rapporto dettagliato `handoff/reports/TASK-003.md` è stato prodotto in locale; al momento della chiusura non risultava ancora pubblicato su GitHub. Pubblicarlo separatamente, senza ripetere il deploy.
