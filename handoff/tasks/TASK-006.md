---
id: TASK-006
titolo: "Preventivo ES — stimare il lavoro sui template Divi e sulla configurazione WPML"
stato: approvato
creato: 2026-12-21
---

## Mandato

Ricostruisci come funziona oggi la versione inglese e stima il lavoro tecnico per aggiungere lo spagnolo mantenendo IT/EN. Siamo in fase di preventivo. Il punto di partenza è il rapporto tra assegnazioni del Theme Builder, layout effettivamente condivisi e traduzioni WPML. I 95 record template già censiti non misurano il lavoro.

## Autorizzazione

Approvato da Andrea il 21/12/2026. Profilo ANDREA, ramo feature/spanish-language. Solo lettura del DB Docker locale Toro-Ag già in esecuzione. Segui AGENTS.md, Project Card e guida Docker. Se il DB è fermo, segnalalo senza avviare servizi. Nessuna modifica a sito, DB, tema o configurazione, nessuna attivazione ES, nessun accesso alla produzione. TASK-004 resta fermo. Escludi contenuti editoriali, formati di esportazione e interventi sul codice già stimati nel TASK-005.

## Ripresa autorizzata da Andrea il 21/12/2026 — solo prodotti

In questo ciclo valgono esclusivamente i criteri seguenti. Mantieni i limiti di sola lettura del DB locale. Niente frontend, export o analisi generale di pagine e template. Aggiorna il report conservando le prove precedenti e correggendo l’errata conclusione sull’assenza di prodotti.

- [ ] Usa il CPT `prodotto` (vedi `inc/shortcodes/grid.php`), non `product`. Verifica i tipi WPML reali, in particolare `post_prodotto`. Conta pubblicati IT/EN, coppie per trid, eccezioni e record senza associazione. Confronta con i 96 record preliminari del TASK-004.
- [ ] Segui una coppia anonima IT/EN o un prodotto disponibile. Leggi e interpreta i valori delle regole di assegnazione ed esclusione Divi e i riferimenti ai layout pertinenti al prodotto. Verifica gli indizi di riuso, copia o fallback e di traduzione delle etichette tecniche tramite WPML String Translation, distinguendo dati osservati e ipotesi. La sola assenza di collegamenti EN dei template non prova l’assenza di traduzioni.
- [ ] Riporta le conseguenze per la stima dei soli prodotti ed eventuali limiti specifici. Valuta l’esito di questa ripresa solo sui prodotti. Lascia esplicitamente aperti gli altri punti del mandato iniziale.

## Criteri originali per riferimento, sospesi in questa ripresa

- [ ] Individua il Theme Builder in uso e le assegnazioni abilitate con eventuali esclusioni. Conta separatamente template assegnati, header, body, footer e moduli globali o di libreria distinti referenziati. Indica cosa è condiviso, disattivato o incerto. Distingui le assegnazioni nel DB dalla resa effettiva sul sito.
- [ ] Per una pagina e un prodotto, se presenti, segui la catena assegnazione → layout → legame WPML IT/EN. Spiega come cambia la lingua dei testi tecnici, quali elementi sono dinamici e quali richiedono una copia o una traduzione dedicata. Se la relazione è ambigua, mostra gli indizi e il limite.
- [ ] Stima per ES configurazione WPML, navigazione e selettore, adattamento dei layout unici, traduzione a cura nostra delle etichette tecniche e verifiche specifiche. Distingui lavoro una tantum e ripetuto. Riporta quantità × tempo unitario, ore min–max per voce, totale e ipotesi principali. Conta una volta gli elementi condivisi. Tieni separato il collaudo generale già previsto nel TASK-005.

Consegna solo handoff/reports/TASK-006.md con dati aggregati, esempi anonimi e riferimenti tecnici verificabili. Niente contenuti reali, dump o log grezzi. Per le incognite residue indica l'impatto sulla stima e la verifica minima utile. Stato, commit del report e push spettano al dispatcher.
