---
id: TASK-010
titolo: "Preventivo ES — prova di traduzione in contesto e rientro in memoria"
stato: bozza
creato: 2027-01-01
---

## Mandato

Su Sub-irrigazione (3466) e Tempus Air BW (2476), prova il flusso minimo descritto sotto per misurare gli interventi manuali. Usa la [mappa verificata](../reports/TASK-009.md#pilota-e-limiti), AGENTS.md e le guide Docker e isolamento. Non costruire una piattaforma completa.

## Autorizzazione

In attesa di Andrea. Proposta per Pi, profilo ANDREA, feature/spanish-language. Solo Docker locale Toro-Ag già attivo, DB in sola lettura e browser anonimo locale come TASK-009. Consentiti script temporanei e un prototipo HTML autonomo in cartella privata locale fuori da repository e webroot. Lascia ad Andrea il prototipo e le istruzioni per ritrovarlo. Nessun contenuto, immagine o dato privato su GitHub. Solo report sanificato al dispatcher. Nessun accesso esterno, invio, modifica del sito, attivazione ES, creazione di job, import o produzione.

## Criteri e prove

- [ ] Verifica sul codice/configurazione WPML installati quali campi dei due campioni risultano predisposti per traduzione nativa o XLIFF e cosa richiede un test reale. Indica se l'editor nativo dipende da servizi esterni. Riusa eventuali strumenti già disponibili.
- [ ] Genera una prova HTML apribile offline con una sezione rappresentativa per pagina. Mostra un ritaglio locale della sezione con testo selezionato riconoscibile, originale IT e campo ES, stati bozza / da revisionare / approvato. Permetti di salvare e riaprire il lavoro tramite file locale. Nessun codice da manipolare per il cliente. Evita ricopiature manuali dei testi.
- [ ] Prova con valori fittizi il rientro dei soli approvati su copie in memoria dei campi di origine. Verifica liste, grassetti, titoli, link e struttura Divi, senza alterare shortcode, riferimenti globali, form e relazioni. Scarta una sorgente cambiata e verifica una seconda applicazione. Distingui questa prova da un import WPML reale, ancora da collaudare.
- [ ] Riporta segmenti coperti e mancanti sui due campioni, interventi manuali richiesti e motivi. Separa preparazione iniziale, tempo automatico, operazioni umane e verifica. Non inventare minuti di Andrea. Indica i passaggi da cronometrare e se l'approccio nativo può evitare lavoro su misura.
