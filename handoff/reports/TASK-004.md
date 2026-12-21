---
id: TASK-004
esito: bloccato
---

# TASK-004 — Ricognizione DB locale e prova di ricostruzione

## Tentativo e ambiente

Ho letto `AGENTS.md`, `docs/START_HERE.md`, `docs/README.md`, la Project Card, le istruzioni Docker e STEP 00 come confronto storico, oltre al task. Il task autorizza solo letture locali e prove in memoria/file temporanei privati; vieta di avviare lo stack se fermo.

- Branch dichiarato: `feature/spanish-language`.
- Working tree iniziale pulito; HEAD `46c12d0` (`handoff: TASK-004 in corso`).
- Contesto Docker: `desktop-linux`.
- Il file Compose nello stack dedicato esiste, ma il controllo `docker compose --project-directory C:\DockerProjects\toro-ag ps` non ha raggiunto l'API Docker: pipe `dockerDesktopLinuxEngine` assente. Stack/daemon non disponibile per l'ispezione.
- Non ho avviato né modificato servizi, DB, WordPress o tema; non ho consultato produzione. Il controllo generico iniziale dalla root del repository non ha trovato un file Compose, quindi ho poi verificato il percorso dello stack indicato dalla Project Card.

## Prove per criterio

1. **Disponibilità, origine, data e modifiche editoriali:** bloccato. Non è stato possibile leggere DB o metadati di ripristino. STEP 00 riferisce dati da snapshot del 05/12/2026 e non costituisce evidenza sul DB corrente né prova di parità con produzione.
2. **Conteggi, gruppi WPML, layout, menu, stringhe, tassonomie, Pods, richiami shortcode/include_php:** bloccato; nessuna query o censimento del DB eseguiti. I numeri storici dello STEP 00 non sono presentati come risultati correnti.
3. **Campione minimo e coppie IT/EN:** bloccato; nessun record reale esaminato. Non è stato possibile identificare campioni o casi mancanti.
4. **Round-trip in memoria, sostituzione più lunga, sorgente cambiata e marcatore mancante:** non eseguito, perché mancavano campioni reali e relativi segmenti. Nessun importatore è stato sviluppato.
5. **Confronto formati e raccomandazione:** non valutabile sul campione. Nessuna prova effettiva di job/XLIFF WPML, documento, foglio, editor HTML o gestione nativa è stata fatta. Le indicazioni dello STEP 00 restano ipotesi storiche e non dimostrano un round-trip.

## Esito e limiti

Bloccato esclusivamente dall'indisponibilità dell'API Docker; il task vieta di avviare lo stack. I criteri di censimento e prova non hanno evidenze sufficienti per concludere. Nessuna modifica di lavoro o dato applicativo effettuata. Commit di modifiche di lavoro: nessuno. Questo report è lasciato al dispatcher, non committato.

**Domanda per Andrea:** puoi rendere disponibile lo stack Docker locale (senza che io lo avvii) e poi assegnare/riprendere la ricognizione in sola lettura? Fino ad allora restano non verificati origine e freschezza del DB, conteggi e campioni, round-trip e scelta del formato.
