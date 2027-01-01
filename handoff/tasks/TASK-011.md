---
id: TASK-011
titolo: "Preventivo ES — prova locale di esportazione e importazione WPML/XLIFF"
stato: completato
creato: 2027-01-01
---

## Mandato

Verifica sui soli Sub-irrigazione (3466) e Tempus Air BW (2476) se WPML permette di reinserire in blocco i testi approvati e quali interventi manuali rimangono. Usa [TASK-010](../reports/TASK-010.md), [TASK-009](../reports/TASK-009.md), AGENTS.md, Project Card e guide Docker e isolamento. Nessuna interfaccia cliente.

## Autorizzazione

Approvato da Andrea il 01/01/2027. Incarico per Pi, profilo ANDREA, ramo feature/spanish-language. Esclusivamente Docker locale Toro-Ag isolato, in una finestra senza altre modifiche locali. Prima delle scritture verifica il backup locale pertinente e crea un dump privato verificato del DB corrente. Solo per questa prova abilita ES nascosto in WPML locale, crea due job manuali IT→ES, esporta e reimporta gli XLIFF di prova tramite WPML locale. Al termine anche in caso di errore ripristina il solo DB locale dal dump appena creato se ci sono state scritture e non ci sono modifiche concorrenti. Se rilevi modifiche estranee non sovrascriverle, segnala ad Andrea. Nessun altro ripristino.

Niente produzione, accessi esterni, invii, traduzione automatica, crediti, interventi su tema, plugin o protezioni. Non sovrascrivere traduzioni o job esistenti. Se serve un servizio esterno o un accesso mancante, indica il passaggio esatto. Mantieni script, XLIFF e dati fuori da repository e webroot. Solo report sanificato al dispatcher.

## Criteri e prove

- [ ] Rileva lo stato iniziale di lingue, job, contenuti IT/EN e relazioni dei campioni. Verifica che il flusso sia locale e manuale prima di attivare ES.
- [ ] Mappa le unità dei due XLIFF reali sui testi del TASK-010 per contenuto e posizione. Distingui campi isolati, raggruppati, tecnici e assenti. Controlla in particolare le 6 occorrenze di titoli negli shortcode e le varianti responsive. Non pretendere una unità per nodo HTML.
- [ ] Inserisci automaticamente testi fittizi di diversa lunghezza nei target dei due job mantenendo ID, markup, link e parametri tecnici. Verifica se è possibile presentare solo il testo al traduttore. Importa tramite WPML senza scritture SQL dirette sui contenuti. Segnala le lacune senza sviluppare un importatore alternativo.
- [ ] Prima del ripristino confronta IT/EN e verifica la resa ES locale autorizzata a 1366, 820 e 390 px, inclusi titoli, liste, grassetti, link, card, riferimenti e form separati. Distingui i fallback attesi da perdite di testo. Non inviare moduli.
- [ ] Per ciascun campione riporta copertura, eccezioni, passaggi manuali una tantum e ricorrenti, tempi automatici e operazioni umane da cronometrare. Verifica il ripristino di lingue, job, contenuti e relazioni iniziali. Indica eventuali residui o impedimenti.
