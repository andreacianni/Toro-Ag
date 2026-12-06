# Toro.AG — backup, ripristino e isolamento

Versione: 1.0 — 06/12/2026\
Norma di progetto; nessuna operazione distruttiva o scrittura è autorizzata dalla sola lettura di questo documento.

## Fonte delle verifiche

`RESTORE-VALIDATION.md` nella root dello stack locale è il rapporto tecnico delle operazioni già svolte. I manifest, i log, gli inventari e le prove browser restano privati, fuori dal repository pubblico. Qui si definiscono regole e controlli, non si duplica il rapporto.

Il Product Owner ha validato Docker e l'allowlist statica ristretta. L'eccezione del PDF orfano preesistente è approvata: preservare gli attachment originali, senza bonifiche automatiche. Il collaudo WordPress dell'importatore multilingua resta distinto e non eseguito.

## Cosa deve coprire un backup ripristinabile

- Dump logico del DB dedicato, con struttura, dati, indici e oggetti necessari; verificare completezza e compatibilità MySQL.
- Core, plugin, media, lingue e configurazioni locali del volume sito. Non trattare un volume come se fosse già un backup.
- Repository del tema **inclusi WIP e file non tracciati**: Git da solo non salva i nove funzionali non ancora consolidati. Conservare SHA-256 e stato Git separatamente.
- Configurazione Compose, Dockerfile, script d'avvio/firewall, Apache/CSP, PHP e template di configurazione.
- Segreti e salt in archivio protetto separato, con ACL appropriate; mai in Git, log o prompt.
- Identità delle immagini, versioni, data, origine degli archivi, esclusioni applicate e risultato dei controlli d'integrità.

Creare snapshot nuovi fuori dal repository; non sovrascrivere gli archivi sorgenti. Per coerenza file/DB usare una finestra senza scritture concorrenti, con sospensione del solo web Toro.AG se autorizzata. Non fermare servizi altrui. Un semplice dump mentre continuano scritture sui file non garantisce uno snapshot coordinato.

Su Windows trasferire SQL e archivi tramite stream binari: evitare redirect che possano trasformare encoding o terminatori. Le credenziali devono essere lette dal meccanismo locale protetto, non passate in chiaro nella riga di comando.

Un backup è validato solo dopo controllo completo dell'archivio/gzip, manifest SHA-256, struttura e prova di ripristino in destinazione separata autorizzata. Non sovrascrivere l'ambiente valido per provare un backup.

## Ripristino: gate obbligatori

Un nuovo ripristino richiede incarico e destinazione espliciti. Gli script privati dell'ultima esecuzione sono evidenze, non comandi da rilanciare su volumi popolati.

1. Verificare hash, CRC completo, struttura, origine e sufficienza degli archivi. Analizzare il dump per charset/collation, engine, oggetti speciali, nomi case-sensitive e compatibilità. In caso di FAIL fermarsi; eventuali eccezioni devono essere approvate.
2. Verificare backup dell'ambiente da preservare e destinazione dedicata. XAMPP, gli altri progetti e gli archivi originali non devono essere alterati.
3. Configurare `lower_case_table_names=0` **prima** dell'inizializzazione MySQL. Non tentare di correggere un datadir già inizializzato con semantica diversa.
4. Predisporre firewall, DNS, reti e porte; provare il fail-closed e l'isolamento prima di qualsiasi bootstrap WordPress. Tenere il web sospeso durante il ripristino.
5. Estrarre direttamente nel volume Linux, con archivio read-only e senza rete. Preservare maiuscole/minuscole, verificare CRC/dimensioni, rifiutare traversal, percorsi assoluti e symlink non approvati. Nessun passaggio intermedio su filesystem Windows.
6. Escludere la copia archiviata del tema child, i file `backup*.php` nella root, copie `wp-config*.php`, `.htaccess` hosting, landing page, log, esportazioni di configurazione riservate e residui di upgrade. Non attraversare la bind del tema con estrazioni/chown ricorsivi.
7. Installare il `wp-config.php` locale indipendente dall'hosting, salt/segreti locali, `.htaccess` locale e **guardia MU di isolamento** prima del primo bootstrap. Non installare il distinto MU-plugin d'importazione delle lingue.
8. Importare tramite stream binario nel solo schema locale dedicato. Verificare numero/integrità delle tabelle, indici e nomi case-sensitive; preservare separatamente le tabelle distinte soltanto per maiuscole/minuscole.
9. Confrontare GUID, termini, assegnazioni, relazioni Pods/WPML e conteggi dei contenuti prima/dopo. Non correggere orfani o altri dati editoriali senza nuovo incarico.

## URL e dati serializzati

Usare WP-CLI sulla copia locale isolata. Eseguire prima simulazioni per gli URL effettivamente inventariati, comprese varianti HTTP/HTTPS ed eventualmente JSON escaped/protocol-relative. Non sostituire indiscriminatamente ogni dominio esterno o valore testuale.

Schema di simulazione, con il segnaposto da sostituire prima dell'uso:

```powershell
$Stack = 'C:\DockerProjects\toro-ag'
docker compose --project-directory $Stack run --rm cli wp --skip-plugins --skip-themes search-replace '<URL_SORGENTE>' 'http://localhost:8092' --all-tables --skip-columns=guid --precise --recurse-objects --dry-run --format=count
```

La guardia MU resta caricata anche con `--skip-plugins`. L'applicazione senza `--dry-run` richiede approvazione del piano e backup, non deriva automaticamente da una simulazione. Escludere i GUID, verificare la validità dei valori serializzati e ricontrollare le occorrenze residue. Non attivare plugin o aggiornatori per completare la sostituzione.

Prima di aprire il frontend: configurazione locale, URL e protezioni browser devono essere già pronti. Un firewall server non impedisce al browser host di caricare URL remoti contenuti nel markup.

## Isolamento server: invarianti

- Solo HTTP su loopback; nessuna porta DB host. Reti e volumi non condivisi con altri progetti.
- Politica firewall deny-by-default installata prima del processo applicativo, con sole eccezioni interne necessarie; avvio fallito se l'installazione delle regole fallisce.
- DNS embedded Docker e IPv6 non devono diventare percorsi alternativi di uscita.
- Processo Apache/CLI senza capability applicative; niente container privilegiati, networking host o socket Docker esposto a WordPress.
- Email/PHP mail, sendmail, webhook, HTTP operativo, cron e update/licenze esterni bloccati. Guardie WordPress aggiuntive, non sostitutive del firewall.
- I download di immagini e pacchetti dal lato host sono separati dalla rete applicativa; nessuna autorizzazione alla produzione.

Non rimuovere tali invarianti per far funzionare un'integrazione o un test. Un amministratore con controllo Docker è fuori dal perimetro del sandbox applicativo.

## Risorse statiche del browser

L'allowlist CSP è definita nella configurazione Apache dello stack, non nel codice funzionale o nel DB. L'attuale policy ammette soltanto:

- CSS/JS Bootstrap 5.3.3 e Swiper sui percorsi esistenti della release 10;
- CSS e font Bootstrap Icons 1.11.1;
- CSS Google Fonts per Commissioner e file della famiglia/versione osservata;
- font Divi/FontAwesome dalla copia locale, con riscrittura del solo prefisso legacy nelle risposte HTML/CSS.

Non autorizzare interi domini CDN, wildcard Internet o un generico `https:`. Per una nuova risorsa identificare URL/path, tipo e dipendenze; autorizzare solo il minimo e ripetere prove positive/negative. La CSP seleziona i path, non i singoli query parameter; il browser di test deve inoltre limitare metodi e tipi di richieste.

Mantenere `connect-src`, `form-action` e `frame-src` limitati a self, worker/object negati e nessuna autorizzazione della produzione. Gli statici non aprono API, tracking, invio form, email o webhook. Il kit remoto FontAwesome non è una dipendenza operativa autorizzata; i glifi necessari sono locali. Nessun intervento specifico su reCAPTCHA, considerato non bloccante.

## Verifiche dopo un cambiamento autorizzato

- Health e capacità del processo applicativo; web/CLI/DB senza uscite impreviste.
- Prove TCP/SMTP/DNS/gateway su destinazioni sintetiche, mai sulla produzione per dimostrare un blocco.
- Prove browser: risorse ammesse caricate; fetch/POST esterni, webhook e script non ammessi negati. Nessun invio di cookie del sito ai CDN; nessuna richiesta alla produzione.
- Distinguere le normali richieste locali dell'applicazione dalle operazioni amministrative/test che possono scrivere dati. Revocare eventuali sessioni temporanee e rimuovere solo fixture create dal test, dopo averne provato l'assenza nell'originale.
- SHA-256 dei funzionali protetti e degli archivi quando richiesto; non dedurre integrità dal solo stato Git.
- Riportare PASS/FAIL/NOT TESTED per il perimetro reale. I vecchi tempi di risposta o i test preliminari non attestano prestazioni attuali né completamento della feature.

Per attivazione, simulazione e applicazione STEP 04B seguire esclusivamente il [blueprint](multilingual-documents-blueprint.md), con i suoi stop e le sue autorizzazioni separate.
