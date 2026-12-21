---
id: TASK-001
esito: bloccato
---

# TASK-001 — Ricognizione della baseline del tema

## Tentativo e perimetro

Ricognizione statica avviata in sola lettura. Root Git locale: repository corrente; root dello snapshot: `../2026-12-21 backup del tema/Toro-Ag` (cartella annidata identificata senza ambiguità). Lo snapshot è una copia locale scaricata, non prova dello stato live. Non sono stati contattati sito o server e non è stato eseguito codice del tema.

Stato iniziale Git: ramo `feature/spanish-language`, HEAD `d9a245b2921c468b0ac1f3d18f6828695823d53b`; working tree e staging puliti (`git status --porcelain=v2` senza modifiche). Nessun commit di lavoro effettuato. Il task e gli input non sono stati modificati.

## Prove raccolte

Inventario ricorsivo calcolato per file regolari, inclusi file nascosti e ignorati, senza seguire link; `.git/` escluso dai contenuti. Nessun errore di lettura o link rilevato. Lo snapshot non contiene metadati Git. Conteggi per percorso relativo e SHA-256:

| Classe | Conteggio |
|---|---:|
| Identici | 66 |
| Differenti | 18 |
| Solo locale | 249 |
| Solo snapshot | 1 |
| **Percorsi locali totali** | **333** |
| **Percorsi snapshot totali** | **85** |

I conteggi riconciliano: 66 + 18 + 249 = 333 e 66 + 18 + 1 = 85. I 18 percorsi differenti comprendono `.gitignore`, `README.md`, `style.scss`, `style.css.map`, il file di importazione `import/news-importer.php` e 13 file in `inc/` (admin, helper, shortcode, tool e view). L’unico percorso presente solo nello snapshot è `CLEANUP_PROGRESS.md`. Le differenze non sono state ancora separate in variazioni di newline/encoding e sostanziali.

La classe solo-locale include materiale di sviluppo e documentazione, ma anche file ignorati/locali e contenuti in `_archive/`, `docs/`, `appo-form/` e `.playwright-cli/`. Inventario e hash completi sono conservati fuori dal repository pubblico in `../TASK-001-private-inventory.json`; il file contiene percorsi assoluti locali, quindi non va pubblicato o committato. Non è stato svolto un censimento completo dei duplicati esatti/copie rinominate né un controllo delle collisioni case-insensitive.

## Criteri e stato

- **Root, branch, HEAD, stato iniziale:** verificati; snapshot individuato. Nessun limite di accesso alle due root emerso.
- **Inventario e conteggi:** inventario completo secondo le regole applicate e conteggi coerenti; report pubblico ridotto. Esclusioni: `.git/` locale escluso dal confronto; link non presenti; errori di lettura zero.
- **Classificazione attesa/funzionale/residui:** incompleta. Le differenze sono elencate per area, ma non attribuite singolarmente con prove.
- **Analisi funzionale e regressioni IT/EN/STEP 10:** non completata. Non sono state esaminate in profondità tutte le differenze, dipendenze dinamiche, asset/output o storia Git pertinente.
- **Proposte di conservazione e candidati alla rimozione:** non formulate. Nessun file rimosso o dichiarato eliminabile.
- **Verifica finale d’inalterazione:** stato Git iniziale pulito; non è stata ancora eseguita una seconda scansione comparativa finale delle due copie.
- **Commit:** nessuno. Nessuna modifica di lavoro nel repository; il report è lasciato al dispatcher come richiesto dalle istruzioni di progetto.

## Motivo del blocco e prossimo passo

Il task richiede l’analisi motivata di ogni differenza funzionale e la verifica finale delle copie. Le prove raccolte non bastano a sostenere tali conclusioni: dichiarare completato il confronto sarebbe fuorviante. Prima di proporre una baseline occorre completare la revisione statica dei 18 file differenti, delle dipendenze/riferimenti e delle modifiche Git pertinenti, classificare materiali e duplicati, quindi ripetere inventario/hash e stato Git. Nessun cambiamento è raccomandato o autorizzato per implicazione.

**Domanda per Andrea:** nessuna decisione richiesta ora; il blocco è dovuto a verifiche obbligatorie non ancora concluse. Dopo il completamento dell’analisi, le proposte di baseline e le eventuali rimozioni candidate andranno sottoposte alla sua decisione.

## Limiti

Analisi limitata ai filesystem locali e alla storia Git locale disponibile; nessuna verifica di contenuti/configurazioni del database, richiami dinamici WordPress/Divi/WPML o uso sul sito. La snapshot non certifica lo stato attuale del server. Nessun segreto è stato letto o riportato.
