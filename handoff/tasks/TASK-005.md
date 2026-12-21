---
id: TASK-005
titolo: "Preventivo ES — stimare gli interventi sul tema figlio, filtri e shortcode"
stato: completato
creato: 2026-12-21
---

## Mandato

Stima le ore di lavoro necessarie per aggiungere lo spagnolo al tema figlio mantenendo IT/EN. Siamo in fase di preventivo. Esamina il codice locale sul ramo feature/spanish-language, profilo ANDREA. Segui AGENTS.md. La priorità decisa da Andrea supera la prossima azione di docs/START_HERE.md. TASK-004 resta fermo. Usa la matrice di docs/active/spanish-language-assessment.md come traccia da verificare sul codice attuale.

## Autorizzazione

Andrea ha approvato il 21/12/2026 la sola analisi statica del tema. Unica consegna consentita a Pi in Git è handoff/reports/TASK-005.md, sanificato. Stato, commit del report e push spettano al dispatcher. Nessuna modifica al codice o al sito, nessun accesso a DB, Docker o produzione. Escludi configurazione WPML, template Divi nel DB, contenuti editoriali, formati di esportazione e rilascio. Includi le chiamate a WPML presenti nel tema.

## Criteri e prove

- [ ] Parti dai file caricati dal tema, dagli script inclusi e dagli shortcode registrati. Distingui codice attivo, componenti riutilizzabili e richiami dinamici incerti. Evita doppi conteggi di copie, archivi e file generati.
- [ ] Separa le stringhe visibili PHP/JS da tradurre a cura nostra dalle modifiche alla logica. Quantifica le stringhe distinte o fornisci un intervallo motivato. Verifica cataloghi, text domain, condizioni IT/EN, fallback, link, breadcrumb e risoluzione di ID e termini.
- [ ] Per filtri documenti, prodotti, video e shortcode pertinenti indica il comportamento deducibile oggi per ES, cosa va adattato e quali scelte restano aperte. Verifica in particolare documenti-filter.js e product-documents-filter.js. Cita file e funzione o riga per i rilievi principali.
- [ ] Consegna una tabella con area, quantità, intervento, ore min–max e ipotesi. Separa traduzione delle etichette, sviluppo e collaudo futuro IT/EN/ES. Somma le ore senza sovrapposizioni e segnala a parte le eventuali varianti che cambiano la stima. Indica i test da fare senza eseguirli.

Le incertezze che richiedono il DB vanno indicate come limiti della stima. Non occorre risolverle per completare questa analisi.
