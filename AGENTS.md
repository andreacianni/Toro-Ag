# Toro.AG — istruzioni operative di progetto

Scegli la soluzione più semplice ed efficace. Se un rischio concreto complica il lavoro, indica ad Andrea la via semplice, le conseguenze e chi ne risente, poi chiedigli di decidere. Rispetta la risposta senza riaprire la questione salvo nuovi elementi. Approfondisci su richiesta.

Il metodo comune è [AI Project Workflow 2.0.0-rc.1 con aggiornamento del 21 dicembre](https://github.com/andreacianni/ai-project-workflow/blob/d753d83e3518542ab24232c4fe4f2d0047b9f385/METODO.md); repository, ramo, versione e punto di ripresa sono in [workflow.json](workflow.json). Questo file integra i vincoli specifici, non duplica il metodo.

## Leggere solo quanto necessario all'incarico

0. [Punto di ripresa](docs/START_HERE.md): tema attuale e prossima azione.
1. [Indice normativo e classificazione](docs/README.md).
2. [Project Card](docs/active/project-card.md): ambiente e regole.
3. [Blueprint multilingua](docs/active/multilingual-documents-blueprint.md): scope, file protetti e stop, se il task riguarda questa lavorazione.
4. [Docker](docs/active/docker-operations.md), [backup/isolamento](docs/active/backup-restore-isolation.md), [workflow GitHub](docs/active/github-workflow.md) solo quando pertinenti.

Le guide storiche, `GUIDA-ADMIN.md`, vecchie Project Card, `docs/_legacy/`, `_temp/`, riferimenti e note pending non sono permessi di intervento o fonti normative concorrenti. Il prefisso `active/` non basta: usare la selezione dell'indice.

## Confini di progetto

- Docker è l'ambiente primario validato; XAMPP è fallback conservato. Non operare su produzione o altri progetti per implicazione.
- Il tema nel container è una bind read-only dello stesso repository: modificare solo gli originali host quando autorizzato; niente cloni operativi o copie del tema nel volume.
- Preservare WIP e staging; verificare gli SHA-256 dei funzionali protetti quando richiesto. Un consolidamento documentale non può inglobare WIP funzionale né autorizzare automaticamente commit/push.
- La lavorazione documentale è chiusa (STEP 10); il blueprint resta il riferimento per le regressioni. Il PASS precedente non certifica il sito in spagnolo. Nessuna attivazione, simulazione o scrittura implicita.
- Non confondere il MU-plugin d'importazione con la guardia MU di isolamento già installata.
- Nessun update, import, compilazione, attivazione, riavvio, deploy o operazione Git ad alto impatto senza scope/autorizzazione pertinenti. Non usare configurazioni LiveSync/FTP/SFTP residue come procedura corrente.
- Repository pubblico: mai segreti, dump, cookie, dati personali/commerciali, log grezzi o percorsi personali non necessari. Non forzare l'aggiunta di file ignorati.

## Consegna con dispatcher condiviso

Esegui solo il task approvato assegnato, committa i soli file di lavoro e scrivi `handoff/reports/TASK-NNN.md`; lascia al dispatcher stato, commit del report e push. In caso di decisione necessaria scrivi una sola domanda nel report e indica bloccato. Il task approvato autorizza i normali commit e push sul ramo di lavoro; merge e deploy richiedono autorizzazione esplicita. Per la produzione usa la stessa coda solo quando il task riporta la destinazione e le operazioni autorizzate da Andrea. Task e report sono pubblici: solo contenuti tecnici sanificati. Le istruzioni globali dell'agente restano applicabili; nessun vecchio workflow concorrente.
