---
id: TASK-010
titolo: "Preventivo ES — prova tecnica JSON e reinserimento in memoria"
stato: bozza
creato: 2027-01-01
---

## Mandato

Verifica su Sub-irrigazione (3466) e Tempus Air BW (2476) quanto si può automatizzare senza ricopiare i testi. Usa la [mappa verificata](../reports/TASK-009.md#pilota-e-limiti), AGENTS.md e le guide Docker e isolamento. Nessuna interfaccia HTML o sviluppo dello strumento cliente.

## Autorizzazione

Andrea ha confermato la separazione delle prove. Esecuzione della bozza in attesa di approvazione. Pi, profilo ANDREA, ramo feature/spanish-language. Solo Docker locale Toro-Ag già attivo, DB in sola lettura. Script temporanei e JSON in memoria o in cartella privata locale fuori da repository e webroot. Solo report sanificato al dispatcher, senza testi o dati privati. Nessun accesso esterno, modifica del sito, attivazione ES, creazione di job, import reale o produzione.

## Criteri e prove

- [ ] Verifica nel codice e nella configurazione WPML installati quali campi dei due campioni sono predisposti per traduzione nativa o XLIFF. Distingui riscontri, lacune e verifiche che richiedono un job reale. Riusa gli strumenti disponibili.
- [ ] Estrai automaticamente in JSON i testi editoriali dei due corpi, collegando ogni segmento a oggetto, campo e posizione. Distingui eventuali fonti esterne al corpo, inclusi moduli condivisi, form e titoli documentali. Segnala quanto resta fuori.
- [ ] Rileggi il JSON e verifica che senza modifiche i due corpi siano identici agli originali. Simula traduzioni di lunghezza diversa in entrambi i campioni, anche su testo formattato e collegato. Ricostruisci solo in memoria applicando i valori approvati. Controlla che cambino esclusivamente i testi previsti e restino integri liste, grassetti, titoli, URL, shortcode Divi, riferimenti e relazioni. Prova anche una sorgente cambiata da scartare e una seconda applicazione senza duplicazioni.
- [ ] Per campione riporta segmenti coperti, eccezioni, esito dei confronti e operazioni manuali residue. Separa preparazione iniziale, tempo automatico misurato e verifiche umane da cronometrare. Indica cosa può fare WPML e cosa richiederebbe codice dedicato. La ricostruzione in memoria non certifica l'import WPML.
