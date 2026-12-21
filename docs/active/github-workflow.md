# Toro.AG — integrazione AI Project Workflow 2.0

Adozione: 21/12/2026. Sostituisce il flusso di relay e consegna precedente su questo ramo. Il metodo comune, i modelli di task/report e il dispatcher rimangono nel repository [AI Project Workflow](https://github.com/andreacianni/ai-project-workflow/tree/d753d83e3518542ab24232c4fe4f2d0047b9f385). Riferimenti specifici in [workflow.json](../../workflow.json), [AGENTS.md](../../AGENTS.md) e [punto di ripresa](../START_HERE.md).

## Operatività

- Andrea decide e accetta; ChatGPT è il Lead; Pi esegue in locale. GitHub è la fonte condivisa dei soli file pubblicati, non una copia del filesystem o del DB.
- Usare il dispatcher Windows condiviso già installato, non duplicarlo nel progetto. Profilo da confermare con Andrea; usare un solo dispatcher per progetto.
- Prima della prima esecuzione sincronizzare in fast-forward il ramo configurato, controllare la coda e usare AVVIA.cmd in modalità check. Nessun task approvato preesistente è presente sul ramo al momento dell'adozione. Non avviare Pi né la modalità watch per il solo controllo documentale.
- Lead scrive task e Pi scrive report secondo i modelli comuni. Il task approvato autorizza commit e push ordinari nel suo scope; il dispatcher pubblica stato e report. Il Lead verifica e Andrea accetta. Nessun task può autorizzare implicitamente produzione.
- Repository pubblico: incarichi, report e manifest solo con informazioni tecniche pubblicabili; corrispondenza, documenti commerciali, credenziali, inventari privati, file di traduzione ed evidenze grezze restano fuori Git. Utilizzare un riferimento generico a materiali locali quando necessario.
- La guida precedente resta nella storia Git. Le specifiche tecniche e i runbook di progetto restano validi nei rispettivi perimetri.

## Preparazione di una pubblicazione documentale

- Consultare l'allowlist in `.gitignore` e l'[indice](../README.md); non pubblicare l'intera directory `docs/`.
- Revisionare contenuti nuovi e diff per credenziali, cookie, dump, dati personali/commerciali, percorsi personali e dettagli operativi non necessari.
- Verificare anche i file già tracciati: `.gitignore` non li rende privati e non riscrive la cronologia.
- Non usare staging globale o forzare l'aggiunta di file ignorati. L'eventuale staging deve nominare esplicitamente solo i documenti approvati e le modifiche alla policy Git.
- Non includere file funzionali o altri WIP in un commit documentale; verificare i file protetti del blueprint quando pertinenti all'incarico.
- Controllare nomi e contenuto del diff staged; non limitarsi al numero dei file. Se staging non vuoto prima del task, non alterarlo automaticamente.
- Un task approvato autorizza commit e push ordinari sul ramo configurato nei limiti del mandato. Il permesso di push non implica merge o deploy. Per i deploy autorizzati usa la stessa coda `handoff/tasks/` indicando la destinazione e le operazioni autorizzate esplicitamente da Andrea. Nessun force push.
- Pubblicazione su GitHub e deploy WordPress sono distinti: documentazione, AGENTS/README/guide, configurazioni locali, dump, log e archivi non fanno parte del pacchetto di rilascio del tema. Trasferire solo la lista di file funzionali approvata, mai tutta la directory locale o tramite automatismi di sincronizzazione.
- Per il deploy autorizzato usare soltanto `.env.ftp`, privato ed escluso da Git. FTPS esplicito con impronta SHA-256 verificata prima dell'autenticazione contro il certificato attendibile in FileZilla per l'endpoint esatto; canale dati cifrato. Nessun fallback in chiaro o modifica globale della fiducia TLS. Credenziali, indirizzi infrastrutturali e impronte non entrano in Git, documenti o log condivisi.

Gli storici già tracciati restano tali finché il Product Owner non autorizza una scelta separata. Non cancellarli, spostarli, rimuoverli dall'indice o riscrivere la storia per applicare la nuova allowlist in automatico. Se emergono segreti già pubblicati, fermarsi e avviare un incarico di sicurezza dedicato; aggiungere una regola ignore non è una bonifica.

## Fonti per ChatGPT

Configurazione workflow.json, metodo al tag indicato, AGENTS.md, punto di ripresa. Per le attività specifiche consultare Project Card e indice. Le revisioni locali non pubblicate vanno dichiarate come tali.
