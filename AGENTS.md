# Toro.AG — istruzioni operative di progetto

Questo file è un gateway alle fonti canoniche, non una copia del Core generale o delle politiche globali degli agenti.

## Leggere solo quanto necessario all'incarico

1. [Indice normativo e classificazione](docs/README.md).
2. [Project Card](docs/active/project-card.md): ambiente e regole.
3. [Blueprint multilingua](docs/active/multilingual-documents-blueprint.md): scope, file protetti e stop, se il task riguarda questa lavorazione.
4. [Docker](docs/active/docker-operations.md), [backup/isolamento](docs/active/backup-restore-isolation.md), [workflow GitHub](docs/active/github-workflow.md) solo quando pertinenti.

Le guide storiche, `GUIDA-ADMIN.md`, vecchie Project Card, `docs/_legacy/`, `_temp/`, riferimenti e note pending non sono permessi di intervento o fonti normative concorrenti. Il prefisso `active/` non basta: usare la selezione dell'indice.

## Confini di progetto

- Docker è l'ambiente primario validato; XAMPP è fallback conservato. Non operare su produzione o altri progetti per implicazione.
- Il tema nel container è una bind read-only dello stesso repository: modificare solo gli originali host quando autorizzato; niente cloni operativi o copie del tema nel volume.
- Preservare WIP e staging; verificare gli SHA-256 dei funzionali protetti quando richiesto. Un consolidamento documentale non può inglobare WIP funzionale né autorizzare automaticamente commit/push.
- Il PASS Docker non certifica l'importatore multilingua. Leggere dal blueprint il punto di ripresa e gli stop correnti; nessuna attivazione, simulazione o scrittura implicita.
- Non confondere il MU-plugin d'importazione con la guardia MU di isolamento già installata.
- Nessun update, import, compilazione, attivazione, riavvio, deploy o operazione Git ad alto impatto senza scope/autorizzazione pertinenti. Non usare configurazioni LiveSync/FTP/SFTP residue come procedura corrente.
- Repository pubblico: mai segreti, dump, cookie, dati personali/commerciali, log grezzi o percorsi personali non necessari. Non forzare l'aggiunta di file ignorati.

Restano applicabili il Core generale vigente e le istruzioni globali caricate dall'agente. In caso di conflitto o evidenze mancanti, fermarsi sul solo passaggio ambiguo e chiedere chiarimento, senza riscrivere il Core.
