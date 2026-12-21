---
id: TASK-007
titolo: "Preventivo ES — incrociare esportazioni Divi e traduzioni WPML"
stato: bozza
creato: 2026-12-21
---

## Mandato

Stima quante strutture Divi e quante etichette tecniche richiedono lavoro per lo spagnolo. Parti dal template assegnato a tutti i prodotti nel report TASK-006 e confronta le esportazioni con il DB locale. Evita di ripetere il censimento prodotti.

## Autorizzazione

In attesa di Andrea. Profilo ANDREA, ramo feature/spanish-language. Dopo approvazione, sola lettura del DB Docker Toro-Ag già attivo e dei due file privati indicati da Andrea. Dalla radice del repository del tema usa i percorsi relativi:

- `../Analisi ES/Divi-Library/Layout vari di Divi Builder.json`
- `../Analisi ES/Divi-Theme-Builder/Divi-Theme-Builder-Templates.json`

Segui AGENTS.md e la guida Docker. Nessun avvio o arresto, import, modifica, accesso frontend o produzione. Analizza in memoria. Mantieni privati JSON, percorsi assoluti, testi e dati grezzi. TASK-006 resta fermo.

## Criteri e prove

- [ ] Distingui assegnazioni, layout unici e moduli condivisi, separando gli elementi di libreria senza uso riscontrato. Verifica inclusioni ed esclusioni. Confronta struttura e riferimenti prima di equiparare gli ID dei JSON a quelli locali.
- [ ] Per il template prodotto e gli altri layout identificabili, separa etichette tecniche statiche, campi dinamici e contenuti editoriali. Incrocia le etichette con icl_strings e icl_string_translations. Verifica se i suffissi dei domini page-builder-shortcode-strings-* corrispondono agli oggetti reali. Distingui traduzioni EN accertate nel DB, riscontri ambigui e assenti. Documenta un esempio anonimo per il prodotto se disponibile.
- [ ] Riporta quantità deduplicate, tempo unitario e ore min–max per adattare i layout e tradurre le etichette ES. Evita sovrapposizioni con codice e collaudo del TASK-005. Indica se i dati sostengono il riuso, il fallback o la duplicazione e cosa resta da verificare. Non presumere parità fra DB ed export.

Consegna solo handoff/reports/TASK-007.md sanificato. La resa a schermo non è un criterio di completamento. Dove i riscontri sono incerti, documenta il limite e l’impatto sulla stima. Stato, commit del report e push al dispatcher.
