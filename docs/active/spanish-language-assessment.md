# Toro.AG — STEP 00 · Fattibilità della lingua spagnola

## Preventivo aggiornato al 01/01/2027

Le stime dello STEP 00 riportate sotto sono storiche. Il cliente traduce e revisiona i testi editoriali. Il team gestisce tema, template, interfaccia e inserimento delle traduzioni. Storico news escluso dal primo rilascio.

Il [censimento locale TASK-008](../../handoff/reports/TASK-008.md) individua 118 elementi candidati, 680 blocchi e 14.582 parole lorde (circa 14.100 deduplicate). Le 59 h 35 min derivano da tempi unitari ipotizzati. Non usarle come misura del lavoro manuale di Andrea. Nessuna parità accertata con il sito online.

### Decisione di Andrea del 01/01/2027

Per i documenti nella versione spagnola mantenere la disponibilità internazionale. Preselezionare lo spagnolo se presente, altrimenti l’inglese se disponibile. Lasciare accessibili le altre lingue tramite i filtri. Se mancano entrambe, per la stima si assume il comportamento corrente senza preselezione. Per i video mantenere la disponibilità internazionale esistente. Decisione da implementare e collaudare, senza autorizzazione al deploy.

### Riscontri per la prima stima economica

- [TASK-009](../../handoff/reports/TASK-009.md) ha verificato il frontend IT locale. Circa 14.500 parole lorde come riferimento parziale, inclusi i consensi. Escluso il campo storico delle colture. Aqua-Traxx conta una volta nell’archivio. Restano da selezionare titoli documentali, varianti e attributi. La traduzione dei file PDF e video è fuori dalla base.
- [TASK-010](../../handoff/reports/TASK-010.md) e [TASK-011](../../handoff/reports/TASK-011.md) hanno dimostrato estrazione JSON per posizione e import WPML/XLIFF di 104 testi simulati su Sub-irrigazione e Tempus Air BW. Il corpo XLIFF incorpora markup e shortcode. Preventivare estrazione e ricomposizione dei soli testi approvati, gestione delle sorgenti cambiate e validazione sulle altre tipologie. Gli script di prova sono stati rimossi. Ipotesi per il cliente da quotare separatamente: HTML offline con anteprima della sezione, originale, traduzione, revisione e salvataggio JSON, senza tabelle dedicate. Nessuna interfaccia sviluppata.
- [TASK-012](../../handoff/reports/TASK-012.md) ha simulato le regole sulle 48 coppie IT/EN. Con slug da titolo, 44 conformi e 4 scostamenti, fino a 6 casi da esaminare includendo i riordini. Evitare di conteggiare 48 correzioni manuali. Copertura ES da verificare. Prevedere mappatura di termini, relazioni e risorse, controllo dei filtri e un form prodotto ES nel layout condiviso. Nel pilota ES mancavano categoria e form. L’assenza di righe Pods da sola non dimostra l’assenza di risorse visibili.

Nella nuova chat formulare la prima stima in ore ed euro per tema, Divi/WPML, strumento cliente, automazione, eccezioni, collaudo e pubblicazione. Separare preparazione una tantum, lavoro effettivo di Andrea, attività delegabili a Pi e attese del cliente. Esplicitare ipotesi, tariffa e margine di incertezza. I tempi umani restano da misurare. Nessun ulteriore sviluppo preliminare richiesto.

### Analisi originaria dello STEP 00


**Esito: fattibile. Raccomandazione: sviluppo tecnico in locale e gestione delle traduzioni sul database corrente di produzione, con ES nascosto fino al rilascio (strategia D).** È la soluzione che protegge meglio le modifiche editoriali da gennaio ad aprile 2027: non sostituisce il database e non richiede di riallineare due copie del sito. La raccomandazione è subordinata a un pilota locale e alla verifica che lo spagnolo resti effettivamente non pubblico prima del lancio. **Scadenza di progetto: 30/04/2027.**

**Base verificata:** tema su `main` a `7713201`; fonti canoniche selezionate in [`docs/README.md`](../README.md). Durante l'analisi Docker e l'endpoint locale non erano raggiungibili. Nessun servizio è stato avviato. I numeri provengono dallo **snapshot sorgente locale del 05/12/2026**, analizzato in sola lettura senza ripristino. Le **5.516 righe WordPress** coincidono con il totale documentato nel rapporto locale di ripristino. È un censimento dello snapshot, non del sito vivo né della produzione attuale.

## 1. Inventario quantitativo

| Contenuto | Record pubblicati nello snapshot | Parole IT rilevate |
|---|---:|---:|
| Pagine | 45: 26 IT, 19 EN | 9.419 |
| Articoli/news | 177: 134 IT, 43 EN | 11.919 |
| Prodotti | 96: 48 coppie IT/EN | 2.847 |
| Tipi di prodotto e colture | 10 coppie IT/EN di tipi; 11 coppie IT/EN di colture | 1.847 nei nomi e nelle descrizioni dei termini |
| Documenti prodotto, schede, brochure e Doc-plus | 434: 160 documenti, 209 schede, 43 brochure, 22 Doc-plus | 2.128 |
| Video | 44 record IT, 41 riferimenti distinti; 5 record marcati Spagnolo | 270 |
| Divi | 3 record Theme Builder, 95 record template, 32 layout header/body/footer, 12 layout di libreria | 1.329 nei layout IT, esclusi i nomi dei template tecnici |
| Menu | 17 menu: 8 coppie IT/EN e 1 solo EN; 134 voci, di cui 26 link personalizzati | 32 nelle etichette IT esplicite |

- **Parole da preventivare:** **27.912** nei titoli, corpi ed estratti dei contenuti e layout IT censiti. Altri **24 record solo EN** nei tipi censiti valgono **707 parole**: includerli solo se rientrano nel perimetro ES. Aggiungendo termini, attributi Divi visibili campionati e campi testuali extra rilevati, la base di pianificazione è **circa 30–32 mila parole prima della deduplicazione editoriale**, senza le stringhe WPML da selezionare né il testo dentro PDF e video. Il conteggio esclude markup e sintassi shortcode; non è un preventivo linguistico definitivo. Il solo archivio news pesa circa **12 mila parole IT**: è la prima scelta di perimetro che incide su costi e scadenza.
- **Tassonomie e Pods:** 18 tassonomie, 242 record di tassonomia; 15 definizioni Pods, 45 campi e 1.380 righe relazionali. Tra i campi: 20 relazioni, 13 file, 5 testi e 2 WYSIWYG. Sono presenti anche metadati storici oltre allo schema Pods; non tutto va copiato o tradotto. Le categorie IT/EN censite non risultano in coppia nei gruppi WPML: verificare la mappatura prima di creare ES, anche perché il permalink degli articoli include la categoria.
- **Divi e shortcode:** nelle pagine e nei layout pubblicati analizzati, 23 tipi di tag Divi e 1.809 occorrenze, inclusi contenitori e marcatori interni. Il tema contiene 35 nomi di shortcode registrati staticamente; 22 compaiono nel perimetro analizzato, per 120 occorrenze. I 95 record template non equivalgono a 95 layout da tradurre: assegnazioni attive e riuso sono da verificare a runtime.
- **WPML e SEO:** 3.594 stringhe registrate (589 sorgente IT, 3.005 EN) e 1.256 record di traduzione. È un inventario lordo, non una coda ES: include stringhe amministrative, plugin e duplicazioni con i contenuti. Pagine, articoli e prodotti pubblicati hanno **318 slug** IT/EN. Nei pubblicati risultano due meta description Yoast esplicite e nessun SEO title esplicito: verificare i pattern globali, oltre a slug, canonical, `hreflang`, sitemap e link interni ES.
- **Condivisione e duplicati:** 2.066 attachment: **922 record PDF per 474 percorsi** e **1.144 record immagine per 589 percorsi**. Le 448 coppie PDF e 555 coppie immagine sullo stesso percorso rappresentano condivisione IT/EN, non altrettanti file da tradurre. Nei contenuti principali e nei layout censiti risultano **20 copie eccedenti di corpo testuale normalizzato**; stesso testo non significa stessa funzione o stesso template. Il termine documentale Spagnolo è già assegnato a **83 record documentali** e ai 5 video citati. La marcatura non certifica il contenuto del file, la disponibilità di sottotitoli o la copertura di ogni prodotto. Non sono stati verificati i binari né quantificate le parole dentro PDF/video.

## 2. Matrice degli interventi

| Area | A · Codice | B · Amministrazione WordPress |
|---|---|---|
| Lingua e navigazione | **Riutilizzabile:** mapping dinamico WPML in griglie e più shortcode. **Da adeguare:** breadcrumb ancorati a slug IT, fallback che possono riportare a IT, URL hardcoded e link interni generati dal tema. | Configurare ES, formato URL, selettore, home e menu. Collegare pagine, prodotti e termini alle traduzioni esistenti, evitando gruppi WPML separati per errore. |
| Documenti e video | **Riutilizzabile:** il registro documentale conosce già `es` e i raccoglitori gestiscono più lingue dei file. **Da adeguare:** `documenti-filter.js` privilegia EN fuori da IT; `product-documents-filter.js` ha una preferenza esplicita solo per EN. Diversi shortcode video distinguono IT dal resto, non ES. | Approvare una regola: **ES iniziale se disponibile, altrimenti Tutte**, senza cambiare IT/EN; decidere quali asset internazionali condividere o sostituire. La lingua del file non attiva la lingua del sito. |
| Tema, Divi e stringhe | **Riutilizzabili:** hook di traduzione e layout dinamici già presenti. **Da adeguare:** etichette PHP/JS hardcoded, ternari IT/EN, CTA, stati vuoti e accessibilità. Verificare che il text domain del child carichi il catalogo dalla posizione corretta. | Tradurre stringhe pubbliche, moduli Divi, template assegnati, form e messaggi. Non duplicare automaticamente layout condivisi. Collaudare header, footer, ricerca, form e percorsi prodotto/documenti. |
| Pods, relazioni e SEO | Risolvere gli ID mediante la lingua corrente dove necessario; distinguere il fallback editoriale dal riuso intenzionale. Non copiare ID grezzi da un ambiente all'altro. | Definire campo per campo **Traduci / Copia / Copia una volta / Ignora**. Verificare relazioni ordinate, termini, media, slug e metadati SEO. Codici prodotto, valori tecnici e file neutrali restano condivisi dove appropriato. |

Il [blueprint documentale](multilingual-documents-blueprint.md) è **chiuso allo STEP 10**. Il suo collaudo non certifica il frontend ES e il vecchio importatore dei termini non è un importatore di traduzioni del sito.

## 3. Strategie di lavoro e rilascio

Le ore sono **stime preliminari di lavoro tecnico e amministrativo**: adeguamenti tema, configurazione, pilota, caricamento con strumenti nativi, QA e rilascio. Escludono traduzione/revisione linguistica, produzione di PDF/video, sviluppo di un importatore Excel e attese per approvazioni o accessi.

| Strategia | Fattibilità, vantaggi e prerequisiti | Rischio per le modifiche gennaio–aprile | Stima |
|---|---|---|---:|
| **A · Sostituzione integrale** | Tecnicamente fattibile. Consente di collaudare un insieme coerente; richiede copia fresca, prova di ripristino, finestra di blocco editoriale e piano di rollback per DB e media. | **Alto.** Il DB locale sovrascrive le modifiche successive alla copia. Un breve freeze al lancio non recupera i mesi precedenti: serve riallineare i delta prima dello switch. | **105–170 h**, circa 3–5 settimane operative |
| **B · Trasferimento selettivo** | Fattibile dopo pilota. Niente sostituzione del DB; richiede un pacchetto applicato via strumenti o API supportati, mappatura degli oggetti e confronto con le sorgenti aggiornate. | **Medio.** Si preserva il resto del sito, ma si possono importare traduzioni obsolete o rompere riferimenti WPML/Pods/Divi. No trasferimento di righe SQL per ID. | **110–185 h**, 3–6 settimane |
| **C · Staging online riservato** | Fattibile se disponibile: utile per revisione remota e test vicini all'hosting. Richiede accesso ristretto, isolamento di invii e integrazioni, backup e parità di versioni. Il rilascio finale deve comunque essere selettivo o eseguito sul DB corrente. | **Medio** con passaggio selettivo; **alto** se si promuove tutto il DB. Lo staging facilita il collaudo, ma non risolve la divergenza editoriale. | **115–190 h**, 4–6 settimane, con rilascio selettivo |
| **D · Tecnica locale, traduzioni in produzione con ES nascosto** | **Raccomandata.** Gli editor lavorano sulle sorgenti correnti e mantengono le relazioni native. Richiede pilota locale, ruoli stretti, backup e verifica anonima prima di caricare contenuti reali. | **Basso per sovrascrittura**, ma resta il rischio di esposizione anticipata via URL diretto, ricerca, selettore, sitemap, `hreflang` o cache. Nascondere ES solo dal menu non basta. | **85–140 h**, 3–5 settimane |

Per le **30–32 mila parole preliminari**, usare come ordine di grandezza separato **120–200 ore di traduzione e revisione**, da ricalibrare sul campione. Per il **30/04/2027**: approvare perimetro e glossario entro febbraio, completare pilota e avviare i lotti in marzo, terminare i contenuti prioritari entro metà aprile e riservare il resto del mese a delta editoriali e collaudo. In D, il rollback ordinario deve poter **nascondere di nuovo ES e ripristinare il solo codice distribuito**, senza ripristinare tutto il DB sopra le modifiche degli editor. Se non si può dimostrare la non esposizione di ES, passare a **C con rilascio selettivo**.

## 4. Automazione Excel e XLIFF

**Export `.xlsx`: fattibile. Reimport Excel: fattibile per campi definiti e validati, non come import generico del sito.** Il foglio può avere le colonne **ID, tipologia, campo, italiano, spagnolo, stato revisione e note**, più un manifest tecnico con chiave stabile della sorgente, lingua effettiva, identificatore del segmento e hash/versione del testo. Per le sorgenti solo EN, indicare la lingua reale: non presentarle come italiano.

- **Percorso consigliato:** usare Excel per revisione e **XLIFF dei job WPML** per il rientro dove il round-trip del campo è dimostrato. Rigenerare solo i segmenti tradotti, senza alterare tag, placeholder o ID del job. Usare l'amministrazione nativa per menu e configurazioni strutturali; adottare un adattatore mirato solo per lacune dimostrate dal pilota. Un importatore generico non garantisce il mantenimento delle relazioni.
- **Protezione dei dati:** tradurre testo e attributi dichiarati, non shortcode completi, HTML strutturale, valori serializzati o ID di relazione. Se cambia la sorgente dopo l'export, marcare la riga **da riallineare** e bloccare l'applicazione fino a revisione: non sovrascrivere una traduzione già aggiornata.
- **Gate prima di importare:** simulazione senza scritture, verifica di sorgenti cambiate, duplicati, placeholder, markup, URL e riferimenti; anteprima delle sole differenze. Pilota su pagina Divi, news, prodotto, tipo, coltura, Doc-plus, SEO e media. Verificare una seconda applicazione senza duplicazioni e l'invarianza di IT/EN. Stima aggiuntiva: **12–24 h** per pilota e ponte Excel/XLIFF; **40–80 h** se serve anche un adattatore custom con simulazione, tracciamento e gestione degli errori. Nessun round-trip è stato eseguito in questo STEP.

## STOP

Consegna del report e attesa di approvazione per il lavoro successivo. Lo STEP 00 non ha modificato codice o dati, attivato ES, simulato importazioni o consultato la produzione. La pubblicazione del report non autorizza ulteriori interventi. Il prossimo gate è confermare il censimento sul Docker disponibile e approvare il perimetro editoriale, soprattutto news storiche e asset PDF/video.
