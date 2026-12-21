---
id: TASK-007
esito: bloccato
---

# TASK-007 — Divi e stringhe WPML per ES

## Tentativo e perimetro

Verificati branch `feature/spanish-language` e working tree inizialmente pulito. Letti il task, le fonti operative Docker/Project Card e TASK-006 per il template assegnato ai prodotti. Confermato contesto Docker locale `desktop-linux`; risultavano già attivi e healthy solo web e DB del progetto. Il mount del tema è bind read-only. Senza avviare servizi, acceduto in sola lettura ai due export autorizzati e interrogato il DB locale tramite servizio CLI usa-e-getta. Nessuna modifica a DB, sito, tema o produzione; nessun contenuto o percorso privato riprodotto.

## Prove per criterio

### Assegnazioni, layout e moduli condivisi

- L’export Divi Library contiene 12 elementi `data`; quello Theme Builder 14 template e 15 layout. Sono conteggi degli elementi esportati, **non** conteggi di assegnazioni effettive, strutture uniche o moduli distinti.
- TASK-006 documenta un template Theme Builder globale assegnato al CPT `prodotto`, con riferimenti condivisi a body, header e footer. Il nuovo export non è stato equiparato agli oggetti DB sulla base dei soli ID. Non è stato possibile dimostrare la corrispondenza strutturale e dei riferimenti richiesta, né attribuire oggetti di libreria non usati.
- Inclusioni/esclusioni, riuso, deduplicazione delle strutture e moduli condivisi restano quindi non verificati. Le quantità degli export non sostituiscono il censimento di oggetti e relazioni locali.

### Etichette statiche, stringhe WPML e corrispondenza domini

- Gli export includono contenuto Divi e campi di template/layout; non è stato prodotto un inventario sanificato e deduplicato che separi etichette tecniche statiche, campi dinamici e contenuti editoriali. Di conseguenza non è disponibile il numero di etichette da tradurre.
- Nel DB risultano 46 domini distinti `page-builder-shortcode-strings-*`, con conteggi di stringhe variabili. La sola forma del suffisso non prova che corrisponda all’ID di un oggetto reale: il confronto strutturale con template/layout e l’associazione alle stringhe registrate non sono stati chiusi.
- Non sono stati verificati per singola etichetta i record in `icl_strings` e le traduzioni EN in `icl_string_translations`. Non si può classificare alcuna etichetta come EN accertata, ambigua o assente sulla base di questo controllo. Non disponibile un esempio anonimo di etichetta del prodotto correlata con certezza.
- TASK-006 conferma l’assegnazione generale del template prodotto, ma lascia aperta l’attribuzione delle traduzioni String Translation a etichette specifiche; non colma questa lacuna.

### Stima e strategia

Non è difendibile una stima quantitativa in ore: mancano conteggi affidabili di strutture uniche da adattare e di etichette statiche ES. Non assegno tempi unitari arbitrari. Le evidenze disponibili indicano un template globale per i prodotti (compatibile con riuso), ma non bastano a scegliere tra riuso, fallback o duplicazione per tutti gli altri layout; restano da verificare la resa, le relazioni e il trattamento delle stringhe. Lavoro di codice e collaudo del TASK-005 esclusi dalla stima.

## Esito, commit e limiti

**Esito bloccato:** inventario degli export e ricognizione aggregata dei domini completati, ma non il confronto export/DB e la classificazione delle stringhe richiesti dai criteri. Quantità e stima sarebbero speculative. Le evidenze non dimostrano parità tra export e DB.

Commit di lavoro: nessuno; nessun commit/push eseguito. Report lasciato al dispatcher; task non modificato. Nessuna prova frontend o produzione.

**Domanda per Andrea:** autorizzi a completare il matching strutturale privato tra export e oggetti DB e l’estrazione mirata/sanificata delle etichette con stato EN, così da chiudere conteggi e stima? Senza questa verifica il dimensionamento resta bloccato.
