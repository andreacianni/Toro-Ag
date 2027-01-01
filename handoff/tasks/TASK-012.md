---
id: TASK-012
titolo: "Preventivo ES — quantificare le eccezioni nelle 48 schede prodotto"
stato: completato
creato: 2027-01-01
---

## Mandato

Usa [TASK-011](../reports/TASK-011.md) e le 48 coppie IT/EN già pubblicate per distinguere le regole comuni dalle eccezioni che richiederanno un intervento umano. L'inglese serve come confronto verificabile, non come regola commerciale per ES. Riferimenti in AGENTS.md, Project Card, guida Docker e [TASK-009](../reports/TASK-009.md).

## Autorizzazione

Approvato da Andrea il 01/01/2027. Pi, profilo ANDREA, ramo feature/spanish-language. Solo codice e DB Docker Toro-Ag già attivo, transazioni in sola lettura, elaborazione in memoria. Niente scritture sul sito, attivazione ES, job, import, accessi esterni o produzione. Solo report aggregato sanificato al dispatcher.

## Criteri e prove

- [ ] Per le 48 coppie confronta tipo prodotto, colture, origine del permalink, relazioni Pods a schede/documenti/video e scelta del form nel layout. Confronta per identità logica WPML e ordine pertinente, distinguendo ID condivisi, equivalenti tradotti, differenze e assenze. Non assumere che un campo vuoto implichi una risorsa assente.
- [ ] Simula in memoria una regola semplice per famiglia a partire da IT e confrontala con EN. Conta quante schede si ricostruiscono senza scelte individuali, quante divergono e perché. Riporta anche il totale di prodotti distinti con eccezioni, senza sommare più volte la stessa scheda. Separa le differenze linguistiche intenzionali dai dubbi. Non estrapolare una percentuale certa per ES.
- [ ] Per 2476 e 3466 spiega le lacune di TASK-011 usando configurazione, template e filtri. In particolare distingui riferimenti mancanti, fallback su IT e visibilità internazionale dei documenti. Separa i riscontri dalle ipotesi e indica cosa richiede un test ES.
- [ ] Proponi la soluzione più semplice per gestire in blocco ogni famiglia. Distingui preparazione una tantum, controlli automatici, decisioni editoriali e interventi manuali per eccezione. Indica cosa cronometrare, senza attribuire minuti ipotetici a ogni scheda.
