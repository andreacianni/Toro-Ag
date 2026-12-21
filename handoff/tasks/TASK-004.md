---
id: TASK-004
titolo: "Spagnolo — ricognizione DB locale e prova di ricostruzione su campione"
stato: approvato
creato: 2026-12-21
---

## Mandato

Sul ramo feature/spanish-language, profilo ANDREA, analizza in sola lettura il DB Docker dedicato a Toro-Ag. Obiettivo per il 30/04/2027: scegliere come consegnare e riacquisire traduzioni preservando formattazione e collegamenti. Leggi AGENTS.md, docs/START_HERE.md e Project Card. Usa STEP 00 solo come confronto storico.

## Autorizzazione

Approvato da Andrea il 21/12/2026. Solo letture locali e prove in memoria o in file temporanei privati fuori Git e webroot. Se lo stack è fermo segnalalo senza avviarlo. Nessuna produzione, servizio esterno, modifica al sito, creazione di job, attivazione ES, traduzione automatica, import o export massivo. Nessuna modifica al tema. Solo report tecnico sanificato in Git oltre allo stato gestito dal dispatcher.

Andrea ha avviato Docker Desktop e autorizzato il rilancio il 21/12/2026. Verifica prima la disponibilità dello stack locale Toro-Ag. Mantieni i limiti iniziali e aggiorna il report conservando traccia del primo tentativo.

### Ripresa autorizzata da Andrea il 21/12/2026

Completa solo le verifiche mancanti del report esistente. Riusa i risultati validi. Controlla in sola lettura la disponibilità del DB locale. Nessun avvio, riavvio o arresto di servizi o container. Se lo stack è fermo, segnalalo senza intervenire.

Dai precedenza ai sei casi del campione, alle prove in memoria e al confronto dei formati. Completa anche le lacune del censimento e verifica le ultime modifiche editoriali. Aggiorna lo stesso report conservando gli esiti precedenti e rettificando la nota sull’avvio dello stack, che il mandato non autorizzava. Se una prova resta impossibile, specifica l’ostacolo concreto e completa le altre verifiche indipendenti.

## Criteri e prove

- [ ] Verifica disponibilità e origine del DB, data di ripristino se nota e ultime modifiche editoriali. Distingui evidenze e limiti. Confronta con il 05/12 senza dedurre parità con produzione.
- [ ] Conta pagine e prodotti pubblicati per lingua e gruppi WPML, eccezioni solo EN o senza coppia. Individua layout Divi attivi e riutilizzati, menu, stringhe visibili, tassonomie, campi Pods e relazioni rilevanti. Indica cosa resta incerto. Escludi lo storico news dal lotto. Cerca anche richiami ai vecchi shortcode e include_php nel DB, senza rimuovere nulla.
- [ ] Seleziona un campione minimo motivato: pagina Divi complessa con formattazione inline, link e attributi visibili, prodotto con campi e relazioni, layout condiviso, termine, voce menu e stringa WPML. Usa le coppie IT/EN per capire cosa cambia e cosa resta condiviso. Segnala casi mancanti.
- [ ] Per ciascun caso identifica sorgente, lingua, campo e segmento, contesto per il traduttore, valori protetti e percorso di rientro ipotizzato. Mostra un esempio sintetico prima/dopo. Verifica sui dati reali in memoria che il testo invariato ricostruisca l'originale e che una sostituzione fittizia più lunga con accenti e punteggiatura tocchi solo il segmento previsto. Prova a intercettare una sorgente cambiata e un marcatore mancante. Riporta esiti e limiti, senza sviluppare un importatore.
- [ ] Confronta sul campione XLIFF da job WPML, documento bilingue strutturato, foglio tabellare, editor HTML dedicato ed eventuale gestione nativa per eccezioni. Valuta semplicità per chi traduce, formattazione, copertura e lavoro di rientro. Distingui prove effettive e ipotesi, soprattutto per job e import WPML. Raccomanda il percorso più semplice e il successivo test locale necessario.

Report handoff/reports/TASK-004.md con conteggi e risultati per caso, senza contenuti reali, dati privati, dump o log grezzi.