# Toro.AG — Project Card

Versione: 1.0 — 06/12/2026\
Stato: scheda canonica di progetto.

## Autorità e perimetro

Questa scheda definisce **dove e con quali regole** si lavora. Il metodo comune è AI Project Workflow, dichiarato in [workflow.json](../../workflow.json). Il [punto di ripresa](../START_HERE.md) identifica la lavorazione corrente; il [blueprint multilingua](multilingual-documents-blueprint.md) conserva requisiti e verifiche della precedente feature. Le vecchie Project Card non descrivono più l'ambiente primario.

Il progetto è un tema child WordPress/Divi specifico, non una distribuzione generica. Le istruzioni editoriali e i documenti storici non autorizzano aggiornamenti, importazioni o deploy.

## Ambiente primario validato

| Voce | Baseline validata |
|---|---|
| Stack dedicato | `C:\DockerProjects\toro-ag`, progetto Compose `toro-ag` |
| URL locale | `http://localhost:8092` |
| Runtime | PHP 8.2.36, Apache 2.4.71, MySQL 8.0.46, WP-CLI 2.12.0 |
| Applicazione ripristinata | WordPress 7.1.5, Divi 4.27.8, WPML 4.9.7, String Translation 3.5.4, Pods 3.3.9.2 |
| Storage | Core, plugin, media e DB su volumi Linux dedicati |
| Tema child | `Toro-Ag`, bind diretto in sola lettura dal repository esistente |
| MySQL | `lower_case_table_names=0` fin dalla prima inizializzazione; nessuna porta host esposta |
| Esposizione HTTP | Solo loopback, porta 8092 |
| Confini | Reti, volumi, risorse e segreti separati dagli altri progetti |

Le versioni sono una baseline misurata, non un invito ad aggiornarle. Configurazioni, immagini e segreti effettivi restano nello stack privato, non vengono duplicati nel repository pubblico.

**Fonte delle verifiche:** `RESTORE-VALIDATION.md` nella root dello stack, con evidenze in `runtime/`. Il Product Owner ha validato l'ambiente e la policy statica ristretta. I test Docker non equivalgono al collaudo WordPress dell'importatore multilingua.

## Repository e collegamento

- Lavorare nel repository attuale; `<REPO_TORO>` indica la root ottenuta con `git rev-parse --show-toplevel`, non un percorso personale da pubblicare.
- Il container legge `<REPO_TORO>` in `/var/www/html/wp-content/themes/Toro-Ag`. Pi modifica gli originali sul filesystem host, non una copia nel volume.
- Non creare cloni operativi, sincronizzazioni o un secondo working tree per Docker. Un backup immutabile non è una copia operativa.
- La mount del tema resta read-only per WordPress. Non usare aggiornatori del tema o comandi di estrazione/chown ricorsivi che la attraversino.
- Il contenuto locale può includere modifiche non committate/non tracciate: GitHub non le contiene automaticamente. Verificare sempre branch, HEAD, working tree e staging prima di operazioni Git.

## XAMPP: fallback conservato

L'installazione esistente e la junction del tema sono conservate. Non sono state aggiornate o sincronizzate con Docker. Il fallback non è la fonte delle nuove evidenze e non sostituisce la baseline Docker.

Non avviare migrazioni inverse, importazioni DB, riallineamenti di plugin o ripristini XAMPP senza incarico specifico. Un cambio dell'ambiente primario richiede decisione del Product Owner; evitare prove concorrenti o scritture da entrambi gli ambienti sul tema condiviso.

## Isolamento e limiti

- Comunicazioni operative esterne, email, webhook e cron restano disabilitati; nessun accesso alla produzione implicito.
- PHP/CLI/DB non ottengono accesso Internet con l'abilitazione delle risorse statiche del browser.
- La CSP autorizza soltanto i percorsi CSS/JS/font necessari. Font Divi/FontAwesome serviti dalla copia locale; nessuna richiesta alla produzione per recuperarli.
- Le eccezioni statiche non autorizzano API, invio form esterni, tracking, update, licenze o integrazioni. reCAPTCHA resta invariato e non bloccante.
- La guardia MU di isolamento è installata; il distinto MU-plugin d'importazione delle lingue aggiuntive non è installato.

Procedure e verifiche: [backup, ripristino e isolamento](backup-restore-isolation.md). Non liberalizzare il firewall per risolvere un problema di rendering.

## Git e autorizzazioni

- Remote GitHub di riferimento: `origin`; non usare il vecchio remote `staging` come percorso operativo.
- Branch di lavoro corrente: `feature/spanish-language`, dichiarato in workflow.json. La precedentemente conclusa lavorazione documentale era su `feature/multilingual-documents`; consultare il blueprint per le regressioni pertinenti.
- Documentazione e funzionali vanno revisionati e pubblicati separatamente. Non includere WIP funzionale in un commit documentale.
- Il task approvato secondo il nuovo metodo autorizza commit e push ordinari sul ramo di lavoro per lo scope assegnato; Pi committa i file di lavoro, il dispatcher pubblica stato e report. Merge e deploy richiedono autorizzazione distinta. L'adozione documentale non autorizza modifiche funzionali.
- Per la lavorazione ES non è disponibile staging remoto né accesso SSH; l'ambiente locale ha il codice del tema aggiornato (da verificare per i dati). L'unico canale di distribuzione del tema previsto resta FTPS dopo autorizzazione; l'amministrazione WordPress è distinta dal trasferimento dei file.
- Nessun reset, stash, clean, force push, cancellazione remota o deploy implicito. Rilascio produzione soltanto dopo collaudo e approvazione separata.
- `.env.ftp` è l'unica configurazione di deploy autorizzata. Resta locale, privata ed esclusa da Git. Usare solo FTPS esplicito, con impronta SHA-256 del certificato confrontata prima dell'autenticazione con quella attendibile in FileZilla per lo stesso endpoint, e canale dati cifrato. Se il confronto non riesce, fermarsi: niente fallback in chiaro o modifica globale della fiducia TLS. Non usare profili FTP/SFTP/LiveSync obsoleti o sincronizzazioni automatiche. Pi può eseguire tramite dispatcher il trasferimento mirato autorizzato esplicitamente nel task.

## Build e attività escluse

Il sorgente SCSS è `style.scss`, con output `style.css` e `style.css.map` nella root del tema. Una build è un'attività funzionale: eseguirla soltanto quando richiesta, con lo strumento e la versione verificati in quel task; nessuna compilazione nel consolidamento documentale.

Non modificare WordPress, Divi, WPML, Pods o altri plugin, non importare cataloghi/termini e non attivare nuovi consumatori multilingua senza incarico. Nessuna riscrittura del Core generale o delle politiche globali degli agenti.

## Fonti operative

- [Indice e classificazione documentale](../README.md): cosa è normativo e cosa non lo è.
- [Operazioni Docker](docker-operations.md): comandi infrastrutturali e diagnosi.
- [Backup, ripristino e isolamento](backup-restore-isolation.md): sicurezza e recupero.
- [Workflow GitHub](github-workflow.md): relay ChatGPT → Pi/Codex e pubblicazione controllata.
- [Blueprint documentale](multilingual-documents-blueprint.md): lavorazione conclusa, riferimento di regressione.
- [Punto di ripresa](../START_HERE.md): lavorazione ES.
