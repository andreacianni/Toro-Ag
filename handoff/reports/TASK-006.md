---
id: TASK-006
esito: bloccato
---

# TASK-006 — Stima Divi Theme Builder / WPML per ES

## Tentativo e perimetro

Ripresa limitata ai prodotti, in sola lettura sul DB Docker locale già in esecuzione. Verificati contesto Docker `desktop-linux` e i soli servizi del progetto `toro-ag`: `web` e `db` running/healthy; nessun servizio avviato. Consultato il CPT indicato da `inc/shortcodes/grid.php`: `prodotto`. Query aggregate WP-CLI/MySQL su `foj_posts`, `foj_postmeta`, `foj_icl_translations`, `foj_icl_strings` e `foj_icl_string_translations`. Nessuna modifica a sito, DB, tema o configurazione; nessun accesso alla produzione. Dati di contenuto e titoli esclusi dal report.

## Prove per i criteri della ripresa

### Conteggi CPT, lingue e associazioni

- `prodotto`: 96 pubblicati e 2 privati nel DB locale. Nessun record prodotto senza riga WPML `post_prodotto`.
- Righe WPML `post_prodotto`: IT 55 (48 pubblicati, 1 privato, gli altri stati non pubblicati); EN 50 (48 pubblicati, 1 privato, gli altri stati non pubblicati). Nessuna riga `post_product` rilevata.
- 49 `trid` hanno esattamente una riga IT e una EN; 6 prodotti IT e 1 EN sono senza controparte nell’altra lingua. I conteggi per lingua comprendono record non pubblicati, quindi non vanno confusi con coppie pubblicate.
- Il numero **96** coincide con i prodotti pubblicati osservati, non con “96 record preliminari del TASK-004” intesi come censimento dei template. Il confronto non è omogeneo: il precedente report TASK-006 riportava erroneamente assenza di `product` e non aveva verificato il CPT `prodotto`; la precedente evidenza è conservata qui sotto e corretta da questa ripresa.

Esempio anonimo di coppia: un `trid` IT/EN verificato contiene due prodotti pubblicati con due ID distinti; gli ID non vengono riportati. Questo prova una relazione WPML per quell’esempio, non la completezza o l’equivalenza dei contenuti.

### Assegnazioni Divi e traduzioni — osservato / inferito

- Nel Theme Builder è presente un template pubblicato con regola `_et_use_on` per `singular:post_type:prodotto:all`; i riferimenti registrati comprendono body, header e footer. I tre riferimenti sono condivisi nel record esaminato. La regola include tutti i prodotti, perciò è pertinente alla coppia anonima. È un’assegnazione memorizzata nel DB, non prova del rendering effettivo.
- Nel DB le traduzioni WPML `post_et_template` conteggiate in precedenza erano IT 12 e nessuna EN. Questo **non** dimostra assenza di testi tradotti: i template/layout possono essere riusati e le stringhe possono essere trattate separatamente.
- Indizio di contenuto prodotto strutturato/dinamico: per i due elementi campionati le meta-key comprendono campi Pods e impostazioni Divi; non sono stati letti né pubblicati i valori dei contenuti. Il template globale per tutti i prodotti è compatibile con riuso del layout e dati dinamici; senza render locale della coppia resta un’ipotesi sul risultato mostrato e su quale campo fornisca ciascun testo.
- WPML String Translation contiene record in entrambe le lingue (conteggi aggregati: 889 righe IT e 367 EN); il conteggio non identifica quali stringhe appartengano alle etichette tecniche del template campionato. Non è stato possibile attribuire una specifica traduzione di etichetta a quel template dai soli aggregati. Non si conclude che le etichette siano assenti o già completamente tradotte.
- Il riferimento al template/layout unico, la relazione WPML di una coppia di prodotti e la disponibilità generale di String Translation sono evidenze distinte. La lettura non prova comportamento frontend, fallback o corretto collegamento linguistico di ciascun testo.

**Limiti specifici / verifica minima utile:** per chiudere la catena del campione occorre una verifica locale mirata e non modificativa del prodotto IT/EN e del template assegnato, distinguendo dati dinamici da testo statico; per le etichette, verificare nel contesto String Translation le sole stringhe identificabili nel layout. Non eseguita in questa ripresa, che autorizza la ricognizione DB in sola lettura e non autorizza cambi o attivazioni. Nessun test in produzione.

### Conseguenze per la stima dei soli prodotti

La base quantitativa non è “zero prodotti”: si osservano 96 pubblicati, di cui 48 IT e 48 EN; 49 coppie IT/EN complessive se si includono stati non pubblicati, più 6 IT e 1 EN senza controparte. Il template prodotto globale registrato indica riuso di una struttura comune: non è giustificato stimare un layout per ciascun prodotto né moltiplicare il lavoro per i 96 record. La traduzione dei testi editoriali resta esclusa dal mandato. La stima tecnica precedente (9,5–38 ore complessive su WPML/layout/navigazione/stringhe) non è una stima isolata dei prodotti e non è stata ricalcolata: il numero di testi statici e il loro trattamento restano non misurati. Quantità e stato non certificano la resa locale né la situazione di produzione.

## Evidenze precedenti conservate — criteri originali sospesi

Questi rilievi provengono dal precedente ciclo del report e restano fuori dalla valutazione della ripresa limitata ai prodotti. Sono riportati per conservare le prove già raccolte, non come conclusione aggiornata sui prodotti.

- Stato allora osservato: servizi `toro-ag-web-1` e `toro-ag-db-1` già healthy.
- Censimento precedente: 95 record `et_template`, 85 con `_et_enabled=1`, 10 con `_et_enabled=0`, meta header/body/footer enabled presenti; 6 con `_et_default=1`; 12 record `et_pb_layout`. `_et_use_on` appariva 140 volte e `_et_exclude_from` 12 volte.
- Rilevate relazioni WPML pagina IT 26 senza lingua sorgente; EN 18 con sorgente IT e 2 senza sorgente. Nessuna relazione EN nel conteggio allora usato per `post_et_template`/`post_et_pb_layout`; non prova assenza di traduzioni di stringhe.
- Il precedente testo affermava che non risultassero prodotti e non fosse possibile seguirne una coppia. È **superato e corretto**: il controllo aveva cercato `product`, mentre il CPT effettivo è `prodotto` (`inc/shortcodes/grid.php`). Non usare quella conclusione.
- Assegnazioni Divi risolte completamente, deduplicazione di tutti i componenti condivisi, resa effettiva, catena pagina e stima generale restano criteri originali sospesi in questa ripresa.

## Esito, commit e limiti

**Esito bloccato per la ripresa prodotti:** i conteggi WPML/CPT e un’assegnazione Divi pertinente sono stati verificati, ma non è stata chiusa la verifica mirata del comportamento visibile del campione né attribuita una traduzione String Translation a una specifica etichetta statica. Non si può quindi attestare il risultato di tutti i criteri della ripresa. Nessuna operazione di scrittura o in produzione.

Commit di lavoro: **nessuno**. Report e task restano al dispatcher; nessun commit/push eseguito. `handoff/tasks/TASK-006.md` non modificato.

**Domanda per Andrea:** autorizzi una verifica locale, solo lettura, del rendering del campione anonimo e delle stringhe tecniche associate al template, oppure preferisci mantenere il limite e lasciare questa parte della stima aperta?
