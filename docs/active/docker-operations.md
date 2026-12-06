# Toro.AG — operazioni Docker

Versione: 1.0 — 06/12/2026\
Documento normativo di progetto. Non autorizza esecuzioni fuori dall'incarico corrente.

## Fonti e responsabilità

Ambiente e baseline: [Project Card](project-card.md). Sicurezza, backup e ripristino: [runbook dedicato](backup-restore-isolation.md). Per le verifiche già eseguite consultare `RESTORE-VALIDATION.md` nello stack locale: non replicare qui il rapporto o i log privati.

La configurazione eseguibile è `compose.yaml` sotto `C:\DockerProjects\toro-ag`; Dockerfile, script d'avvio, configurazione Apache/PHP e template locali sono in `docker/`. Non crearne copie concorrenti nel repository del tema.

## Prima di operare

1. Confermare ambiente target, scope e autorizzazioni. Non dedurre un permesso di scrittura dalla disponibilità di WP-CLI.
2. Verificare che il contesto Docker sia quello locale atteso; nessun Docker context remoto.
3. Controllare soltanto il progetto Compose `toro-ag`. Non avviare/arrestare Docker Desktop, WSL, XAMPP o altri progetti come effetto collaterale.
4. Per operazioni di ripristino, rebuild o scrittura: verificare backup e segreti prima del comando; fermarsi in caso di ambiguità.
5. In Git Bash impostare `MSYS_NO_PATHCONV=1` quando si passano percorsi del container; PowerShell evita tale conversione automatica.

## Controlli infrastrutturali senza bootstrap WordPress

Esempi PowerShell, da eseguire soltanto se compresi nell'incarico:

```powershell
$Stack = 'C:\DockerProjects\toro-ag'
docker context show
docker compose --project-directory $Stack config --quiet
docker compose --project-directory $Stack ps
docker inspect toro-ag-web-1 --format '{{.State.Health.Status}}'
docker inspect toro-ag-db-1 --format '{{.State.Health.Status}}'
docker compose --project-directory $Stack run --rm cli wp --info
```

`config --quiet` valida senza stampare la configurazione risolta. Non stampare environment, file di segreti o output SQL. Il health endpoint `http://localhost:8092/__stack_health` prova il servizio HTTP, **non** il funzionamento di WordPress o dell'importatore.

I servizi persistenti sono `web` e `db`; `cli` è su richiesta. L'immagine PHP contiene client MySQL compatibile, estensioni e WP-CLI. Per operazioni applicative usare il servizio CLI previsto, senza aggiungere networking host o privilegi.

## Ciclo di vita controllato

Solo se autorizzato nel task:

```powershell
docker compose --project-directory $Stack up -d --wait --wait-timeout 60
docker compose --project-directory $Stack stop web db
```

Uno stop non elimina i volumi. Non usare cancellazioni dei volumi o prune globali come pulizia ordinaria. Non rilanciare il ripristino su un volume già popolato.

Per una modifica infrastrutturale approvata: backup dei file interessati, `config --quiet`, build del solo servizio necessario, aggiornamento dello stack dedicato, controllo health e ripetizione dei test di isolamento. Mai disabilitare il firewall per far superare l'healthcheck. I download di immagini/pacchetti dal lato host sono distinti dall'egress applicativo: nessun accesso alla produzione.

## Verifica del tema condiviso

Da root del repository, senza modificare mount o file:

```powershell
$Repo = (git rev-parse --show-toplevel).Trim()
$Container = (docker inspect toro-ag-web-1 | ConvertFrom-Json)[0]
$ThemeMount = $Container.Mounts | Where-Object {
    $_.Destination -eq '/var/www/html/wp-content/themes/Toro-Ag'
}
$Expected = ($Repo -replace '\\', '/').TrimEnd('/')
$Actual = ($ThemeMount.Source -replace '\\', '/').TrimEnd('/')
if ($ThemeMount.Type -ne 'bind' -or $ThemeMount.RW -or $Actual -ine $Expected) {
    throw 'Mount tema non conforme: fermarsi senza correggere automaticamente.'
}
```

La sola presenza della cartella nel container non dimostra l'identità della sorgente. Il tema non va estratto dall'archivio nello stesso percorso e non va aggiornato tramite wp-admin. I volumi Linux contengono core/plugin/media e DB, non un altro clone del tema.

## Diagnosi minima

- **Health KO:** stato del solo servizio e coda dei suoi log; filtrare credenziali, query, cookie, dati personali e percorsi privati prima di condividere output.
- **Errore di bootstrap:** verificare versioni e dipendenze rispetto alla Project Card; niente aggiornamenti automatici o attivazioni di plugin per tentativi.
- **Asset mancanti:** consultare console e CSP, URL, tipo di risorsa e stato HTTP; distinguere statici autorizzati da API/integrations bloccate. Non aprire interi domini per un solo font.
- **Falso problema di rete locale:** nei test HTTP misurati preferire IPv4 per evitare di includere il fallback IPv6 di `localhost` nel TTFB.
- **Benchmark:** poche richieste sequenziali, niente carico aggressivo. Dichiarare quali cache sono fredde; un riavvio web non svuota cache OS e DB.
- **Fallback XAMPP:** conservarlo; cambiare target di test o allinearlo richiede una decisione esplicita, non una correzione automatica.

Lo script storico `/opt/toro/verify-stack.php` contiene asserzioni di sito vuoto e non è il controllo corretto dopo il ripristino. Le verifiche post-ripristino e le evidenze private sono indicate dal `RESTORE-VALIDATION.md` locale. Un nuovo collaudo va progettato per lo stato reale, senza riutilizzare ciecamente script che scrivono fixture o assumono un DB vuoto.

## Chiusura

Registrare servizi effettivamente coinvolti, file modificati, comandi/test eseguiti e limiti. Un PASS dell'infrastruttura non vale come PASS della feature multilingua: ripresa e stop restano nel [blueprint](multilingual-documents-blueprint.md).
