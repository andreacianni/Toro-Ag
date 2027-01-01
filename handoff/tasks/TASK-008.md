---
id: TASK-008
titolo: "Preventivo ES — censimento dei contenuti editoriali italiani"
stato: completato
creato: 2027-01-01
---

## Mandato

Quantifica i testi da affidare al cliente per lo spagnolo e il lavoro di preparazione, reinserimento e verifica a nostro carico. Il cliente fornisce le traduzioni. Il formato di consegna si decide dopo il censimento.

## Autorizzazione

Approvato da Andrea il 01/01/2027. Profilo ANDREA, ramo feature/spanish-language. Solo lettura del DB Docker locale Toro-Ag già attivo, secondo AGENTS.md e guida Docker. Nessun avvio o arresto, scrittura sul sito, accesso alla produzione, export, import o attivazione ES. Analisi in memoria. Lascia fermi i task bloccati.

## Criteri e prove

- [ ] Conta per tipo le pagine e i prodotti pubblicati in italiano (CPT prodotto, WPML post_prodotto), i termini con testi editoriali di tipi prodotto e colture e gli altri testi editoriali pertinenti. Segnala separatamente le eccezioni solo EN. Riusa i riscontri del TASK-006 senza sommare le traduzioni inglesi alle sorgenti.
- [ ] Per gruppo indica elementi con testo, campi, blocchi e parole IT indicative. Considera titoli, estratti, testi Divi anche negli attributi visibili, campi editoriali Pods e descrizioni. Includi una sola volta i testi editoriali del layout Aqua-Traxx (verifica ID 7677 e riuso). Separa testi ripetuti e casi incerti. Escludi storico news, file PDF/video, markup, shortcode tecnici, dati neutri ed etichette già a carico nostro.
- [ ] Distingui elementi semplici e complessi in base a formattazione, link, campi e relazioni. Stima le ore di preparazione e reinserimento con verifica editoriale per gruppo indicando quantità, tempi unitari ipotizzati e totale. Escludi traduzione linguistica, interventi tecnici e collaudo generale.

Consegna solo handoff/reports/TASK-008.md con dati aggregati, metodo e limiti. Nessun testo reale, dato privato o log grezzo. La parità con produzione e la scelta del formato non sono criteri di completamento. Dove un conteggio è incerto indica la parte osservata e completa le altre verifiche. Stato, commit del report e push al dispatcher.
