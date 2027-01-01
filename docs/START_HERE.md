# Punto di ripresa · 01/01/2027

**Tema corrente:** predisposizione della terza lingua del sito (ES). Obiettivo tecnico: mantenere IT/EN e rendere disponibile ES entro il 30/04/2027. La precedente lavorazione dei documenti multilingua è conclusa allo STEP 10; non riaprirla salvo regressioni pertinenti.

**Stato:** metodo 2.0.0-rc.1 aggiornato al commit comune d753d83e3518542ab24232c4fe4f2d0047b9f385, ramo `feature/spanish-language`, dispatcher continuo con profilo ANDREA (anche produzione se esplicitamente autorizzata; nessun rilancio automatico dei task bloccati). Ricognizione del tema conclusa tramite confronto locale/snapshot e verifiche manuali di Andrea/Lead: dei 84 file comuni, 66 identici, 13 equivalenti dopo normalizzazione CRLF/LF, uno con sole differenze di spazi a fine riga, due documentali/configurazione, due SCSS/source map. Nessuna modifica funzionale da recuperare dallo snapshot. TASK-001/002 non completati da Pi; integrazione manuale documentata nel report TASK-002. TASK-003 completato: deploy esclusivo di SCSS e source map, FTPS verificato, SHA-256 dei tre file corrispondenti, CSS invariato (report fornito localmente da Andrea, report presente su GitHub). Nessuna attivazione ES né modifica al DB.

**Baseline:** tema locale adottato come punto di partenza funzionale; non equivalenza atomica di tutti i file o del database. Ricognizione locale/snapshot: 338/85 file, 254 solo locali e uno solo snapshot (documento storico già archiviato in locale), 23 gruppi di duplicati, zero errori di lettura. Le differenze locali sono materiali di sviluppo, documentazione, archivi, strumenti e configurazioni da non trasferire per implicazione. Nessun altro file locale da rilasciare ora. Andrea ha scelto di rimuovere personalmente via FileZilla solo i quattro residui documentali `.gitignore`, `README.md`, `CLEANUP_PROGRESS.md`, `inc/views/layouts/README-MODIFICHE-TEMPLATE.md` dalla produzione (esecuzione non verificata dal Lead). Conservare le copie locali; non cancellare altri file. Vecchie varianti shortcode, helper, tool WPML e foglio news da verificare separatamente: possibili richiami dinamici attraverso `[include_php]` dai contenuti; non bloccare lo sviluppo ES.

**Prossima azione nella nuova chat** — Formulare la prima stima economica ragionata in ore ed euro, distinguendo il lavoro di Andrea dalle attività delegabili a Pi. Partire dai [riscontri e dalle decisioni aggiornati](active/spanish-language-assessment.md#preventivo-aggiornato-al-01012027). Le 59 h 35 min del primo censimento erano ipotetiche. Nessun altro pilota richiesto prima della stima.

TASK-008–012 completati. Il pilota WPML/XLIFF è riuscito sui testi di due campioni. DB locale ripristinato e verificato, ES inattivo. Andrea ha approvato la precedenza ES e poi EN per i documenti con filtri per le altre lingue e la disponibilità internazionale esistente per i video. TASK-005 completato per il codice. TASK-004/006/007 restano bloccati.

## Ambiti tecnici

1. **Child theme (codice):** adattare localmente logica linguistica, stringhe, shortcode, filtri, link e script. Verificare IT/EN/ES, poi distribuire solo i file funzionali approvati via FTPS. Nessun trasferimento completo del tema. Le stringhe registrate nel DB da WPML richiedono gestione distinta dal codice.
2. **Divi e struttura WPML (database):** verificare localmente template attivi Theme Builder, header/footer/body, moduli globali e libreria, menu, stringhe, tassonomie, relazioni, configurazione ES. I layout sono contenuti nel DB, non nel pacchetto FTPS del tema. Definire un metodo di ripetizione/trasferimento selettivo su produzione; nessuna sostituzione del DB.
3. **Contenuti editoriali (database):** pagine statiche e prodotti, escluso lo storico news dal primo rilascio. Separare i testi da markup, shortcode, campi tecnici e relazioni. Flusso da quotare: WPML/XLIFF con estrazione dei testi e proposta HTML offline/JSON per il cliente. La gestione dei contenuti sul DB corrente online con ES nascosto è l'ipotesi da collaudare, non autorizzazione a operare subito in produzione.

## Ambiente e scelte ancora da validare

- Ambiente locale Docker già predisposto; baseline del tema verificata, parità del DB con la produzione da verificare. FTPS collaudato per il deploy mirato; nessuno staging remoto o accesso SSH disponibile. Nessun accesso server implicito.
- Verificare in locale il comportamento WPML della lingua nascosta; prima di procedere online serve verifica dell'accesso anonimo (URL diretti, navigazione, ricerca, sitemap, hreflang, cache) e approvazione distinta. I contenuti in produzione non vanno sovrascritti con il DB locale.
- Verificare le traduzioni native WPML/Divi e riuso intenzionale di dati/media; niente traduzioni automatiche non concordate, import generici o aggiornamenti di plugin impliciti.
- Profilo Pi ANDREA confermato; utilizzare la coda ordinaria per i task approvati. Nessun nuovo incarico autorizzato dopo TASK-012.

## Riferimenti

- [Fattibilità ES, STEP 00](active/spanish-language-assessment.md): analisi precedente su snapshot, non misura aggiornata; strategia raccomandata da validare, formato export non vincolante, news storiche escluse dal perimetro iniziale.
- [Project Card](active/project-card.md#ambiente-primario-validato) · [Workflow GitHub](active/github-workflow.md) · [Indice delle fonti](README.md).
- [Metodo comune](https://github.com/andreacianni/ai-project-workflow/blob/d753d83e3518542ab24232c4fe4f2d0047b9f385/METODO.md).
