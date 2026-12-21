# Toro.AG — indice normativo e registro documentale

Consolidamento: 06/12/2026. Struttura approvata dal Product Owner; ambiente Docker validato.

## Fonti canoniche: una responsabilità per documento

| Fonte | Responsabilità |
|---|---|
| [AI Project Workflow](https://github.com/andreacianni/ai-project-workflow/tree/v2.0.0-rc.1), [workflow.json](../workflow.json) | Metodo comune esterno e versione/ramo adottati |
| [Punto di ripresa](START_HERE.md) | Lavorazione corrente, decisioni tecniche e prossima azione |
| [Project Card](active/project-card.md) | Ambiente, baseline e regole specifiche del progetto |
| [Blueprint multilingua](active/multilingual-documents-blueprint.md) | Specifiche e prove della precedente feature documentale conclusa, riferimento di regressione |
| [Operazioni Docker](active/docker-operations.md) | Uso e diagnosi dello stack dedicato, collegamento al repository |
| [Backup, ripristino e isolamento](active/backup-restore-isolation.md) | Recupero sicuro e confini delle comunicazioni |
| [Workflow GitHub](active/github-workflow.md) | Integrazione locale del dispatcher condiviso, review e pubblicazione controllata |
| [AGENTS.md](../AGENTS.md) e [README del tema](../README.md) | Punti d'ingresso, non copie delle fonti sopra |

`RESTORE-VALIDATION.md`, nella root dello stack Docker locale, resta la fonte delle verifiche. Non viene copiato nel repository pubblico: i documenti normativi riportano solo quanto serve, con rinvio alla fonte. Log, manifest completi, inventari e screenshot grezzi restano locali.

Il prefisso `active/` da solo **non** rende normativo un documento. Prevalgono la selezione sopra, l'incarico e le approvazioni. Un vecchio documento pending non autorizza deploy o sviluppo.

## Analisi di progetto approvate per la pubblicazione

| Documento | Perimetro |
|---|---|
| [Lingua spagnola — STEP 00](active/spanish-language-assessment.md) | Censimento su snapshot locale, fattibilità, strategie e raccomandazione. Non sostituisce il blueprint documentale e non autorizza sviluppi, attivazioni o rilasci. |

## Metodo del censimento

Inventariati **125 elementi preesistenti**: 120 sotto `docs/`, i README/guida della root e dei layout, due note in `_archive/`. Inclusi file ignorati, esportazioni e screenshot; non lette o pubblicate credenziali e righe di dump. Sei elementi erano già tracciati da Git. La regola ignore precedente copriva anche documenti tracciati: ignore e tracciamento non sono equivalenti.

Verificati inoltre metadati delle configurazioni locali, istruzioni agenti/Core e vecchie Project Card esterne. Il dettaglio per file, hash e percorsi privati è conservato fuori dal repository. La classificazione non comporta cancellazioni, spostamenti, untracking o nuove approvazioni.

| Classe | Significato | Preesistenti |
|---|---|---:|
| ATTIVO | Fonte corrente, con eventuali aggiornamenti applicati nel consolidamento | 2 |
| REFERENCE | Evidenza/guida consultabile, non normativa e non necessariamente pubblicabile | 66 |
| LEGACY | Storia, analisi o versioni superate da conservare | 36 |
| OBSOLETO | Vecchia istruzione incompatibile con ambiente/workflow corrente; non applicarla | 5 |
| DUPLICATO | Copia eccedente identica byte per byte; non dedotta dal solo nome | 8 |
| DA VERIFICARE | Approvazione, attualità, riservatezza o semantica da accertare | 8 |

Il consolidamento aggiunge sei fonti/punti d'ingresso normativi (AGENTS, questo indice, Project Card e tre runbook). Il pacchetto normativo del consolidamento del 06/12 conteneva otto documenti, contando README e blueprint già presenti. Queste cifre non includono il Core o i documenti esterni.

## Registro dei materiali preesistenti

| Materiale | Classe | Decisione |
|---|---|---|
| `README.md`, `docs/active/multilingual-documents-blueprint.md` | ATTIVO | Aggiornati, senza cancellare il diario storico |
| `GUIDA-ADMIN.md` | DA VERIFICARE | Guida editoriale già tracciata; esempi, versioni e istruzioni di update non assumibili come regole operative |
| `inc/views/layouts/README-MODIFICHE-TEMPLATE.md` | REFERENCE | Riferimento tecnico, non specifica della feature corrente |
| `docs/active/product-documents-language-filter.md` | REFERENCE | Storia del filtro monolingua già realizzato; non prova il supporto multilingua nuovo |
| `docs/active/doc-plus-layout-links-pending-approval.md` | DA VERIFICARE | Approvazione/deploy da riconfermare; fuori dall'incarico multilingua |
| `docs/active/shortcode-grid-responsiveness-pending-approval.md` | DA VERIFICARE | Già tracciato; distingue approvazione dei fix da gate di deploy ancora dichiarato pending |
| `docs/active/video-tipo-prodotto-standalone-pending-approval.md` | DA VERIFICARE | Approvazione/deploy da riconfermare; nessuna attivazione implicita |
| `docs/done/shortcode-grid-responsiveness.md` | REFERENCE | Pratica storica conclusa; non coincide byte per byte col documento pending |
| `docs/references/shortcode-usage-database-discovery.md` | REFERENCE | Risultato storico di discovery; non sostituisce una verifica aggiornata del codice/dataset |
| JSON Divi/Pods, CSV, XML WPML e screenshot in `docs/references/` | REFERENCE, salvo eccezioni sotto | Riferimenti privati; non esporre in GitHub/ChatGPT per effetto della nuova policy |
| Tre dump `docs/references/debug/*.sql`, `docs/references/divi/foj_posts.json` | DA VERIFICARE | Materiale potenzialmente riservato: escluso dalla pubblicazione, nessuna ispezione dei dati necessaria al consolidamento |
| Cinque vecchie guide operative elencate sotto | OBSOLETO | Non applicare come istruzioni correnti |
| Restanti 17 elementi `docs/_legacy/` | LEGACY | KB versionate, contratti, piani e struttura storica; conservati invariati |
| 17 elementi `docs/_temp/` | LEGACY | Analisi e desiderata precedenti; decisioni normative ora nel blueprint |
| `_archive/appo brochure.md`, `_archive/CLEANUP_PROGRESS.md` | LEGACY | Note locali storiche, conservate |

Le cinque istruzioni OBSOLETE sono `BRANCH-GUIDELINE-TORO-AG.md`, `CHATGPT-ISTRUZIONI-TORO-AG.md`, `FLUSSO-LAVORO-TORO-AG.md`, `server-github.md` e `workflow-git-sicuro.md`, tutte sotto `docs/_legacy/`. Assunzioni di staging remoto, deploy via pull o `main` sempre aggiornato non costituiscono il workflow attuale.

### Duplicati esatti: sei gruppi, otto copie eccedenti

- Una coppia di export Divi con etichette linguistiche diverse e cinque gruppi di screenshot sono identici per gruppo. Il dettaglio dei file resta nel censimento privato.
- L'identità SHA-256 è verificata; nessun file viene eliminato o scelto come sostituto operativo. Le copie base restano REFERENCE/riservate, quelle eccedenti sono DUPLICATO.

## Istruzioni agenti e configurazioni: registro separato

| Elemento | Classe | Trattamento |
|---|---|---|
| Metodo AI Project Workflow 2.0 e istruzioni globali dell'agente | ATTIVO, esterno | Versione dichiarata in workflow.json; nessuna copia del metodo. Core precedente non più fonte del flusso di progetto |
| Nuovo `AGENTS.md` di progetto | ATTIVO | Gateway breve alle sole fonti canoniche; prima non esisteva una guida agente locale/antenata rilevata |
| Vecchie Project Card Toro.AG esterne | LEGACY; sezioni ambiente OBSOLETE | Descrivono assenza di locale o XAMPP primario; non caricarle accanto alla nuova scheda come fonti concorrenti |
| Core storici v6.3/v7.1 e template esterni | LEGACY / REFERENCE | Nessuna migrazione del Core; rilevate anche due copie identiche del Core v6.3 |
| `.codex` vuoto | OBSOLETO | Placeholder locale, escluso da Git; non eliminato |
| `.vscode/settings.json` JSONC | DA VERIFICARE | Contiene impostazioni LiveSync legacy; non equivalgono a permessi operativi. Nessuna modifica/connessione |
| `.vscode/sftp.json` | LEGACY / DA VERIFICARE | Configurazione privata, non usata né pubblicata |
| `.env.ftp` | DA VERIFICARE, privato | Nessun valore letto/pubblicato o connessione tentata; non prova attuale disponibilità del server |
| `.pi/` | Configurazione locale, non normativa | Nessun `mcp.json` di progetto presente; nessun override protettivo da ricreare. Configurazioni globali restano esterne |
| `_archive/.remote-compare/`, log e `.playwright-cli/` | LEGACY / REFERENCE privata | Artefatti locali ignorati; non canale di distribuzione né nuove fonti normative |
| Documenti storici esterni alla root del tema | DA VERIFICARE / LEGACY | Note e vecchie schede non migrate né modificate; non fonti attive per implicazione |
| `import/DB_News_da importare.xlsx`, già tracciato | DA VERIFICARE | Allegato non normativo, contenuti/riservatezza non revisionati qui; escluso dal pacchetto ChatGPT e dai nuovi file documentali |

XAMPP è un **fallback conservato**, non una configurazione da cancellare o da trattare come il nuovo ambiente primario. Eventuali automatismi locali residui richiedono un incarico distinto: il consolidamento non li abilita, prova o disinstalla.

## Politica Git adottata e limiti

- Default deny su `docs/`, con eccezioni **per nome esatto** solo per questo indice, il punto di ripresa `START_HERE.md`, i cinque file canonici in `docs/active/` e il report STEP 00 sulla lingua spagnola approvato per la pubblicazione.
- Nessuna apertura generica di `docs/active/*.md`, `references/`, `_temp/`, `_legacy/` o `done/`.
- Configurazioni locali, segreti, dump, archivi, log e fogli dati nuovi restano ignorati; nessun `git add -f` per aggirare la selezione.
- Root README/AGENTS sono punti d'ingresso pubblicabili dopo review. Tutti i documenti nuovi richiedono comunque controllo del contenuto: `.gitignore` non è un secret scanner.
- **Eccezione preesistente:** due documenti storici sotto `docs/`, `GUIDA-ADMIN.md`, il README dei layout e il foglio import già tracciato restano tracciati. Non vengono resi privati dalla nuova policy e non vengono automaticamente rimossi dall'indice o dalla cronologia. Una scelta di untracking/bonifica richiede incarico separato, senza cancellare gli originali locali.
- Quindi la garanzia è: **nessun nuovo materiale storico/riservato viene ammesso dalla nuova allowlist**. Non si dichiara che l'intero repository o la sua storia contengano soltanto documentazione normativa.

## Fonti consigliate per ChatGPT

Workflow.json + metodo al tag dichiarato + AGENTS.md + punto di ripresa; aggiungere Project Card e blueprint solo quando pertinenti. Usare questo indice per aggiungere solo i runbook pertinenti. Non caricare vecchie schede concorrenti, dump, screenshot grezzi, esportazioni o il rapporto locale integrale.

Collegare il branch/SHA pubblicato, senza assumere `main` o una sincronizzazione automatica. Per revisioni non pubblicate usare solo snapshot locali revisionati forniti dal Product Owner.
