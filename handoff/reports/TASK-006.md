---
id: TASK-006
esito: bloccato
---

# TASK-006 — Stima Divi Theme Builder / WPML per ES

## Tentativo e perimetro

Ricognizione in sola lettura del DB Docker locale Toro-Ag, senza avviare servizi né modificare sito, DB, tema o configurazione. Il task autorizza solo tale DB e il report. Verificati stato container e metadati WordPress con WP-CLI; query aggregate sulle tabelle `foj_posts`, `foj_postmeta` e `foj_icl_translations`. Nessun titolo, contenuto, valore di configurazione o dato personale è riportato.

## Prove per criterio

### 1. Theme Builder e assegnazioni

- Stack `toro-ag-web-1` e `toro-ag-db-1`: entrambi già `Up` e `healthy`; non sono stati avviati.
- Rilevati 95 record `et_template`: 85 con `_et_enabled=1`, 10 con `_et_enabled=0`. Tutti i 95 hanno meta-key header/body/footer enabled; 6 hanno `_et_default=1`. Rilevati 12 record `et_pb_layout`.
- `_et_use_on` compare 140 volte e `_et_exclude_from` 12 volte nei record template. Sono regole memorizzate, non prova del rendering effettivo.
- Il solo conteggio dei record non identifica template assegnati effettivi, esclusioni risolte, header/body/footer distinti o moduli globali/libreria realmente referenziati. Un conteggio diretto dei riferimenti da meta-key restituisce valori non sufficientemente interpretabili senza decodifica/normalizzazione della struttura Divi e verifica visuale. Quindi non è corretto presentare 95 come quantità di layout da tradurre, né dare conteggi certi per componenti condivisi.
- Nessuna verifica del front-end è stata autorizzata/necessaria; assegnazione nel DB e resa effettiva restano distinte.

**Verifica minima residua:** inventario normalizzato delle assegnazioni `_et_use_on`/`_et_exclude_from` e dei layout abilitati, con risoluzione dei riferimenti a ID e deduplicazione di header/body/footer/moduli, poi controllo mirato di una pagina e di un prodotto nel front-end locale. La verifica del prodotto è impossibile sul dataset osservato: non risultano record `product`.

### 2. Catena pagina/prodotto e WPML

- Tabelle WPML presenti. Conteggi di relazione osservati: `post_page` IT 26 senza lingua sorgente; EN 18 con sorgente IT e altri 2 senza sorgente; `post_et_template` IT 12; `post_et_pb_layout` IT 18. Nessuna relazione EN per template/layout nel conteggio. Nessun `post_product` rilevato.
- Per una pagina, gli indizi mostrano relazioni WPML IT/EN per una parte delle pagine, ma non una relazione dimostrabile tra una specifica assegnazione Divi e una coppia di template/layout tradotti. Non è stato attribuito un esempio nominativo: ciò evita esporre contenuti e non forzerebbe una conclusione non provata.
- Per un prodotto non è possibile seguire la catena, perché il DB locale non contiene prodotti. L’assenza di `post_product` non prova che la produzione sia uguale.
- In generale, con layout condiviso la struttura può restare unica mentre testi dinamici dipendono dal contenuto/lingua corrente; etichette statiche o stringhe hard-coded richiedono traduzione WPML o variante ES; contenuti Divi salvati come layout separato richiedono relazione/copia dedicata o gestione WPML equivalente. Per questo dataset il comportamento specifico non è verificato.

**Impatto:** cardinalità e modalità di traduzione dei layout sono la principale incertezza della stima. Verifica minima: campione anonimo di una pagina IT/EN con assegnazione risolta e confronto del front-end; per i prodotti serve dataset locale con almeno un prodotto, altrimenti il relativo pilota resta bloccato.

### 3. Stima indicativa

Stima tecnica in ore-persona, senza collaudo generale già previsto dal TASK-005. Include traduzione delle etichette tecniche a cura nostra; esclude traduzione editoriale, esportazioni, codice e attività in produzione. Dove la quantità non è misurabile, la voce è esplicitamente una riserva condizionata, non un conteggio dei 95 record.

| Voce | Quantità × unità | Una tantum | Ripetuto | Ipotesi |
|---|---:|---:|---:|---|
| Configurazione lingua ES/WPML e relazione contenuti/layout | 1 × 3–6 h | 3–6 h | — | Configurazione locale, nessun plugin/update; senza import massivo |
| Navigazione e selettore lingua | 1 set × 2–4 h | 2–4 h | — | Un set principale; menu distinti aggiuntivi fuori quantità |
| Adattamento di layout unici/shared e risoluzione dei collegamenti | 1–8 layout × 0,5–1,5 h | 0,5–12 h | — | Intervallo provvisorio finché non deduplicati i riferimenti; non 95 template |
| Traduzione/verifica etichette tecniche statiche | 10–40 stringhe × 0,1–0,25 h | — | 1–10 h | Quantità ipotetica; include verifica in contesto, esclusi testi editoriali |
| Verifica specifica WPML/Divi e regressioni dei layout ES | 1 round × 3–6 h | 3–6 h | — | Solo comportamento layout/lingua, non collaudo generale TASK-005 |
| Gestione ripetuta di nuovi layout/etichette | per aggiornamento × 0,25–1 h | — | 0,25–1 h | Solo quando contenuto/layout tecnico cambia |

**Totale una tantum stimato: 9,5–38 h** (somma delle voci con limiti riportati). **Ripetuto: 0,25–1 h per aggiornamento**, oltre alle traduzioni dei testi editoriali escluse. È un intervallo preliminare ampio: il limite superiore riflette la cardinalità ignota, non è un preventivo definitivo. Se il Theme Builder usa più di 8 layout tecnici unici o navigazioni aggiuntive, ogni layout oltre l’ipotesi aggiunge circa 0,5–1,5 h e ogni set menu circa 1–2 h. La condivisione si conta una volta, non per assegnazione.

## Esito, commit e limiti

**Esito bloccato:** la stima preliminare è fornita, ma non sono soddisfatti per intero i criteri di ricostruzione delle assegnazioni/layout condivisi e di tracciamento di un prodotto. Il dataset locale non contiene prodotti e l’analisi aggregate-only non permette di certificare la catena specifica né i conteggi dei componenti unici. Non è certificata la resa effettiva; nessuna verifica in produzione è stata fatta.

**Domanda per Andrea:** autorizzi un seguito in sola lettura sul DB locale, con verifica normalizzata delle assegnazioni e del front-end di una pagina e, se possibile, un prodotto, oppure preferisci mantenere questa stima preliminare senza ulteriore ricognizione?

Commit di lavoro: **nessuno**. Il task richiede come unica consegna questo report, che resta al dispatcher; nessun commit/push eseguito. Task e report non sono stati modificati.
