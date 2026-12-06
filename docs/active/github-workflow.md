# Toro.AG — workflow ChatGPT → Pi/Codex tramite GitHub

Versione: 1.0 — 06/12/2026\
Regole specifiche del progetto; il Core generale e le istruzioni globali degli agenti non sono copiati, modificati o sostituiti.

## Ruoli e fonti

- Product Owner: decide obiettivi, valida ambiente/esiti e autorizza i passaggi soggetti a gate.
- ChatGPT: regia, decisioni di prodotto, scope, criteri di verifica e incarichi differenziali.
- Pi: esecutore locale predefinito, verifica lo stato reale, applica solo lo scope autorizzato e produce evidenze sintetiche.
- Work/Codex: supporto/esecutore alternativo quando utile e autorizzato; non una dipendenza obbligatoria. Restano applicabili i vincoli globali già configurati fuori dal repository.

Il Core definisce il metodo; la [Project Card](project-card.md) definisce ambiente e regole; il [blueprint](multilingual-documents-blueprint.md) definisce la feature. Il repository reale prevale sulle ipotesi relative al codice. Gli storici e le vecchie Project Card non sono istruzioni attive.

## GitHub è la fonte condivisa, non il filesystem locale

GitHub rende consultabili soltanto commit già pubblicati sul branch/SHA indicato. Non rappresenta automaticamente modifiche locali, file ignorati o funzionali non tracciati. Un file caricato nel progetto ChatGPT è uno snapshot, non una sincronizzazione.

Per ogni incarico indicare branch, SHA di riferimento e documento autorevole. Se ChatGPT non può leggere GitHub o il branch non contiene ancora gli aggiornamenti, dichiararlo e usare il relay minimo validato dal Product Owner: non fingere che la revisione locale sia pubblicata.

Preparazione e pubblicazione documentale sono fasi separate. Verificare sempre lo SHA effettivamente pubblicato.

## Ciclo operativo specifico

1. **Regia:** ChatGPT consulta Project Card/blueprint nella revisione dichiarata e prepara un incarico con obiettivo, scope, file permessi/protetti, test, stop e output atteso.
2. **Verifica locale:** Pi confronta incarico e stato reale; rileva branch/HEAD, working tree/staging e le sole evidenze necessarie. Se esiste WIP non pubblicato, lo dichiara e lo preserva.
3. **Esecuzione:** operazioni locali limitate all'incarico. Nessuna espansione implicita a produzione, altri progetti, plugin o Core generale.
4. **Verifica:** distinguere test nuovi da evidenze precedenti e PASS ambiente da PASS feature. Documentare limiti, eccezioni e NOT TESTED.
5. **Relay:** Pi restituisce risultato breve; ChatGPT/PO valida e decide il prossimo incarico. Nessun next step automaticamente autorizzato.
6. **Pubblicazione eventuale:** soltanto su approvazione separata; commit documentale mirato, poi push del branch se autorizzato. Dopo pubblicazione comunicare SHA e link dei documenti. Mai dichiarare pubblicate modifiche solo locali.

Formato minimo incarico:

```text
Riferimento: branch + SHA + documento
Obiettivo:
File consentiti / protetti:
Vincoli e autorizzazioni:
Verifiche:
STOP:
Output:
```

Formato minimo ritorno:

```text
Branch / HEAD:
File interessati:
Test nuovi / fonti precedenti:
PASS / FAIL / NOT TESTED:
WIP preservato:
Commit / push / deploy: eseguito oppure non autorizzato
Punto di arresto:
```

## Preparazione di una pubblicazione documentale

- Consultare l'allowlist in `.gitignore` e l'[indice](../README.md); non pubblicare l'intera directory `docs/`.
- Revisionare contenuti nuovi e diff per credenziali, cookie, dump, dati personali/commerciali, percorsi personali e dettagli operativi non necessari.
- Verificare anche i file già tracciati: `.gitignore` non li rende privati e non riscrive la cronologia.
- Non usare staging globale o forzare l'aggiunta di file ignorati. L'eventuale staging deve nominare esplicitamente solo i documenti approvati e le modifiche alla policy Git.
- Non includere i nove funzionali protetti o altri WIP in un commit documentale. Verificarne SHA-256 prima/dopo secondo il blueprint e il manifest privato.
- Controllare nomi e contenuto del diff staged; non limitarsi al numero dei file. Se staging non vuoto prima del task, non alterarlo automaticamente.
- Una review positiva dei documenti non autorizza commit, push, merge o deploy. Le impostazioni di protezione di `main` non sono presunte né verificate in questo incarico.
- Pubblicazione su GitHub e deploy WordPress sono distinti: documentazione, AGENTS/README/guide, configurazioni locali, dump, log e archivi non fanno parte del pacchetto di rilascio del tema. Trasferire solo la lista di file funzionali approvata, mai tutta la directory locale o tramite automatismi di sincronizzazione.
- Per il deploy autorizzato usare soltanto `.env.ftp`, privato ed escluso da Git. FTPS esplicito con impronta SHA-256 verificata prima dell'autenticazione contro il certificato attendibile in FileZilla per l'endpoint esatto; canale dati cifrato. Nessun fallback in chiaro o modifica globale della fiducia TLS. Credenziali, indirizzi infrastrutturali e impronte non entrano in Git, documenti o log condivisi.

Gli storici già tracciati restano tali finché il Product Owner non autorizza una scelta separata. Non cancellarli, spostarli, rimuoverli dall'indice o riscrivere la storia per applicare la nuova allowlist in automatico. Se emergono segreti già pubblicati, fermarsi e avviare un incarico di sicurezza dedicato; aggiungere una regola ignore non è una bonifica.

## Fonti per il progetto ChatGPT

Caricare o collegare, nella revisione dichiarata:

1. Core generale vigente già approvato, senza duplicarlo nel repository Toro.AG.
2. [Project Card canonica](project-card.md).
3. [Blueprint multilingua](multilingual-documents-blueprint.md).
4. [Indice](../README.md) per selezionare le fonti; runbook Docker, backup/isolamento e questo workflow quando pertinenti.

Non caricare le vecchie Project Card come fonti attive concorrenti. Non trasferire dump, esportazioni, credenziali, log grezzi, configurazioni locali MCP/FTP o l'intero `RESTORE-VALIDATION.md` privato. Se serve un dettaglio delle verifiche, Pi consulta il rapporto locale e restituisce un estratto sanificato con fonte e perimetro, non un nuovo rapporto duplicato.
