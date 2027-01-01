---
id: TASK-009
titolo: "Preventivo ES — verifica dei testi editoriali sul frontend italiano"
stato: completato
creato: 2027-01-01
---

## Mandato

Verifica quali testi del [TASK-008](../reports/TASK-008.md) arrivano davvero al visitatore italiano e dove. Incrocia DB, tema, template effettivi Divi e frontend locale. Riferimenti in AGENTS.md, guida Docker e [criteri del preventivo](../../docs/active/spanish-language-assessment.md#preventivo-aggiornato-al-01012027).

## Autorizzazione

Approvato da Andrea il 01/01/2027. Incarico per Pi, profilo ANDREA, ramo feature/spanish-language. Solo Docker Toro-Ag già attivo e isolato, DB in sola lettura, codice in lettura e navigazione anonima locale su localhost:8092. Mantieni le protezioni esistenti, evita richieste esterne e invii di moduli. Nessuna modifica applicativa, avvio di servizi, attivazione ES, export di testi, import o produzione. Lascia fermi i task bloccati. Solo report sanificato al dispatcher.

## Criteri e prove

- [ ] Riconcilia i 680 blocchi di partenza per gruppo. Per ogni fonte identifica oggetto, campo o attributo, percorso di resa e pagina/sezione. Verifica anche il verso inverso cercando testi editoriali visibili sfuggiti al censimento. Distingui riscontri diretti, casi dedotti e punti non verificabili. Riporta copertura reale e scostamenti.
- [ ] Controlla titoli e corpi di pagine e prodotti anche in liste e schede, descrizione_pagina, termini e descrizioni correnti rispetto a col_rich_desc, doc_plus e titoli effettivamente esposti di documenti/video. Distingui copy e consensi dei moduli dalle etichette. Escludi storico news, file allegati e aree private.
- [ ] Segui assegnazioni ed esclusioni Divi, moduli globali, shortcode e Pods. Verifica varianti desktop/tablet/mobile, schede, accordion e condizioni pertinenti. La presenza in HTML o la mancata corrispondenza letterale da sole non provano visibilità o disuso. Separa attributi accessibili e metadati. Conta il layout Aqua-Traxx 7677 una volta e verifica dove appare.
- [ ] Distingui testi cliente, interfaccia interna, invarianti, residui comprovati e dubbi. Escludi i residui solo dal conteggio. Riporta per gruppo blocchi e parole confermati, esclusioni motivate, aggiunte e dubbi separati. Distingui riuso della stessa fonte da testi uguali in campi indipendenti.
- [ ] Nel report usa riferimenti tecnici compatti per gruppi omogenei ed eccezioni, senza testi o dati privati. Indica una pagina Divi e un prodotto per il pilota con sezione, origine, link, formattazione e riusi da preservare. Quantifica le eccezioni prevedibili senza assegnare minuti teorici a ogni record. Nessuno sviluppo dello strumento in questa fase.
