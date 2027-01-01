---
id: TASK-008
esito: completato
---

# TASK-008 — Preventivo ES: censimento editoriale IT

**Base da preventivare:** 118 elementi con testo editoriale, circa **14.600 parole in occorrenza**, circa **14.100 dopo i ripetuti esatti**. Stima a nostro carico: **59 h 35 min** per preparazione, reinserimento e verifica editoriale. Il cliente fornisce la traduzione; i casi da vagliare sotto non sono inclusi nella base. Il censimento non determina il formato di consegna.

## Tentativo e prova 1 — perimetro e lingue

Ramo `feature/spanish-language`, working tree inizialmente pulito. Verificati il contesto Docker locale `desktop-linux` e i soli servizi `web` e `db` del progetto `toro-ag`, entrambi già attivi e healthy. Analisi via PHP/PDO nel container esistente, senza bootstrap WordPress: sole interrogazioni in transazioni MySQL `READ ONLY`, elaborazione in memoria e output aggregato. Una query incrociata di controllo per Aqua-Traxx non è riuscita; la verifica è stata rifatta con letture separate di regola, termine e relazioni, confrontate in memoria. Nessun avvio/arresto, scrittura sul sito, export, import, attivazione ES o accesso in produzione.

| Gruppo | IT pubblicati / termini IT | EN pubblicati / termini EN | Riscontro WPML |
|---|---:|---:|---|
| Pagine | 26 | 19 | 17 coppie pubblicate IT/EN; 9 IT senza EN pubblicata, di cui 1 con EN in bozza. 2 EN senza controparte IT, entrambe con corpo vuoto. |
| Prodotti (`prodotto`, `post_prodotto`) | 48 | 48 | 48 coppie pubblicate. Nessun prodotto pubblicato solo EN. Conferma dei 96 pubblicati di TASK-006: i privati e gli altri stati non entrano nel censimento. |
| Tipi di prodotto (`tipo_di_prodotto`) | 10 | 10 | Tutti accoppiati; 8 descrizioni IT non vuote. |
| Colture (`coltura`) | 11 | 11 | Tutte accoppiate; 11 descrizioni IT non vuote. Una coltura IT è marcata in WPML come traduzione, ma qui si misura il suo testo IT, non la versione EN. |
| Raccolte editoriali `doc_plus` | 22 | 0 | Titoli separati dai file allegati; 21 raccolte con relazioni ad allegati. |
| Layout Aqua-Traxx | 1 | — | Un corpo editoriale IT condiviso; esclusi nome interno del layout e copie dei suoi testi. |

**Altre eccezioni solo EN**, fuori dalla base: 7 schede di brochure, 2 schede prodotto documentali, 3 corpi Divi e 1 modulo di contatto, tutti pubblicati senza una controparte IT pubblicata nel gruppo WPML. Non sono fonti IT da sommare. I record storici News (134 IT e 43 EN pubblicati) non entrano nel preventivo.

## Prova 2 — campi, blocchi e parole

Per *campo* si intende un canale con testo in un elemento: titolo, corpo, estratto, descrizione, campo Pods o attributi visibili Divi/HTML. Più attributi nello stesso elemento valgono un campo ma possono generare più blocchi. Un *blocco* è un titolo, un paragrafo, una voce di lista o un valore visibile, non un modulo Divi intero. Conteggio indicativo dopo decodifica delle entità, rimozione di HTML e shortcode, esclusione dei campi tecnici e dei token puramente numerici; parole con apostrofo/trattino interno contate come unità. Nei due CPT principali non risultano estratti valorizzati. Link e relazioni sono indicatori di complessità, non parole da tradurre.

| Gruppo | Con testo | Campi valorizzati (occorrenze) | Blocchi base | Parole base | Ripetizioni eccedenti rilevate nel gruppo (blocchi / parole) |
|---|---:|---|---:|---:|---:|
| Pagine | 26 | fino a 58: 26 titoli, 17 corpi, 6 descrizioni Pods, fino a 9 insiemi di attributi visibili | 377 | 9.649 | 43 / 274 prima dello scorporo dei dubbi¹ |
| Prodotti | 48 | 62: 48 corpi e 14 titoli candidati | 206 | 2.769 | 31 / 206 |
| Tipi di prodotto | 10 | 18: 10 nomi e 8 descrizioni | 21 | 278 | 1 / 2 |
| Colture | 11 | 22: 11 nomi e 11 descrizioni | 26 | 1.569 | 0 / 0 |
| Aqua-Traxx | 1 | 2: corpo Divi e attributi visibili | 28 | 201 | 10 / 18 prima dello scorporo dei dubbi¹ |
| Raccolte `doc_plus` | 22 | 22 titoli | 22 | 116 | 4 / 22 |
| **Totale lordo di ripetuti** | **118** | **fino a 184** | **680** | **14.582** | |

¹ Separati dal totale base: una tabella in un modulo codice di pagina (32 blocchi, 56 parole/token) e gli attributi immagini con indizi di nome di file o codice (8 blocchi/11 parole nelle pagine, 3/3 in Aqua-Traxx). Alcuni di questi blocchi possono essere già compresi nella colonna ripetizioni: non si sottraggono due volte. Il confronto esatto dopo normalizzazione di maiuscole, spazi e punteggiatura ha trovato anche 6 blocchi/14 parole in comune tra gruppi. Al netto delle ripetizioni la base indicativa è nell’intervallo **14.046–14.116 parole**. Testi simili ma non identici non sono accorpati automaticamente; i ripetuti vanno comunque controllati nei punti di reinserimento.

- **Divi e Pods.** Nelle pagine sono conteggiati corpo e attributi visibili, come titoli, testi di pulsanti, varianti per dispositivi e titoli di shortcode verificati come visibili nel codice. Esclusi etichette d’amministrazione, configurazioni, URL, etichette generiche già a carico nostro e payload tecnici. `descrizione_pagina` fornisce 6 valori con testo. Il prodotto usa il corpo WordPress e relazioni Pods; non sono emersi campi Pods editoriali prodotto valorizzati da aggiungere. Dei 48 titoli prodotto, 34 sono identici nella coppia IT/EN (69 parole), separati come probabili denominazioni neutre da conservare. `pod_descrizione_coltura` è vuoto; anche i campi descrittivi accessori dei tipi di prodotto non aggiungono testo osservato. Nelle raccolte `doc_plus` il titolo è usato dalle viste; l’eventuale meta titolo non aggiunge testo.
- **Aqua-Traxx contato una volta.** L’ID `7677` è un `et_body_layout` IT pubblicato. Un template pubblicato e abilitato lo richiama come corpo abilitato tramite `_et_body_layout_id`; la regola `_et_use_on` corrisponde al termine Aqua-Traxx di `tipo_di_prodotto`. Tre prodotti IT pubblicati sono associati a quel termine: non sono tre copie del layout, né tre traduzioni del suo testo. Nessuna inclusione diretta per ID nei `post_content` analizzati; trovati invece quattro passaggi di almeno cinque parole (51 parole distinte) riusati testualmente in 4 altri corpi IT e 2 oggetti IT di libreria, senza identità integrale del contenuto. Questi passaggi non si aggiungono alla base. I riferimenti globali Divi osservati in contenuto IT puntano a 7 oggetti distinti di libreria (39 occorrenze complessive): un riferimento o una copia incorporata non è una nuova fonte per il cliente.

### Volumi osservati ma non sommati alla base

| Gruppo da vagliare | Elementi, campi, blocchi e parole osservati | Trattamento |
|---|---|---|
| Campo storico colture | 8 termini già rappresentati sopra, 8 campi/blocchi `col_rich_desc`, 927 parole lorde | Non sono copie integrali delle descrizioni correnti. Campo non presente nella definizione Pods corrente esaminata; uso effettivo non accertato. |
| Divi residuo (Aqua-Traxx escluso) | 16 corpi IT, 12 oggetti di libreria IT, 2 footer IT e 2 header IT; in 19 oggetti lo scan ha trovato 25 campi, 215 blocchi, 1.159 parole lorde | Conteggio di candidati misti, non un carico cliente: include ripetuti, nomi, etichette e blocchi di riuso non attribuiti. Nei corpi con riferimento da template abilitato, 4 oggetti mostrano in tutto 4 blocchi distinti di prosa da ≥12 parole non identici ai blocchi Aqua-Traxx (88 parole). È evidenza testuale, non prova di pertinenza o resa. Le etichette tecniche restano fuori; non si riaprono TASK-006/007. |
| Moduli di contatto IT | 3 elementi, 6 canali, 53 blocchi, 934 parole lorde (15 blocchi/87 parole ripetuti nello screening) | Si vedono testo di form e riferimenti a privacy/consenso. Etichette operative fuori; copy e testo legale da attribuire prima di includerli. Messaggi plugin e impostazioni non stimati. |
| Titoli a corredo di documenti/video | Brochure: 36; schede: 207; documenti: 160; video: 44. Solo titolo, 447 campi/blocchi, 2.277 parole lorde (30 blocchi/145 parole ripetuti entro il tipo). | Il codice usa i titoli nelle viste, ma il record IT non prova che il titolo o il file siano italiani. Sono presenti anche codici, denominazioni e schede di allegati marcate con una lingua propria. Screening dei soli titoli visibili, non traduzione a tappeto né conteggio del contenuto PDF/video. A parte, 5 titoli/12 parole nell’area agenti non inclusi nella base pubblica. |

Sono inoltre fuori base navigazione/etichette, stringhe di plugin o tema, allegati e media come file, markup, shortcode tecnici e storico News. Uno slot SEO di pagina risulta valorizzato: non è stato classificato come copy da consegnare. La lettura non certifica resa frontend, titoli generati dinamicamente o pertinenza di tutti i campi ereditati. La baseline è il DB Docker locale, non una verifica di parità con produzione.

## Prova 3 — stima del lavoro editoriale

*Semplice* = testo breve o lineare, senza link, relazioni rilevanti o formattazione articolata; *complesso* = più blocchi/campi, formattazione, link, relazioni da verificare o riuso. Le relazioni di catalogo ordinarie dei termini da sole non rendono complesso un termine: contano le relazioni e il testo da controllare nell’elemento. Tutti i prodotti hanno relazioni di scheda e 43 hanno marcatura ricca; il tempo unitario resta inferiore a quello di una pagina Divi grazie alla struttura comune già documentata in TASK-006. Il controllo finale comprende completezza, formattazione, link, associazioni editoriali e occorrenze condivise, non la traduzione o il collaudo generale.

| Gruppo | Quantità semplice / complessa | Preparazione + rientro/verifica, minuti per elemento | Preparazione | Rientro/verifica | Totale |
|---|---:|---|---:|---:|---:|
| Pagine | 3 / 23 | 10 + 15 / 25 + 45 | 10 h 05 | 18 h 00 | 28 h 05 |
| Prodotti | 0 / 48 | — / 8 + 15 | 6 h 24 | 12 h 00 | 18 h 24 |
| Tipi di prodotto | 7 / 3 | 4 + 7 / 8 + 13 | 0 h 52 | 1 h 28 | 2 h 20 |
| Colture | 1 / 10 | 6 + 10 / 10 + 18 | 1 h 46 | 3 h 10 | 4 h 56 |
| Aqua-Traxx | 0 / 1 | — / 35 + 55, incluso controllo dei riusi | 0 h 35 | 0 h 55 | 1 h 30 |
| Raccolte `doc_plus` | 1 / 21 | 3 + 5 / 4 + 8 | 1 h 27 | 2 h 53 | 4 h 20 |
| **Totale** | **12 / 106** | | **21 h 09** | **38 h 26** | **59 h 35** |

Tempi ipotizzati per una consegna identificabile per elemento e campo, con traduzioni già approvate dal cliente e meccanismi di reinserimento già disponibili. Se si confermano i casi sospesi, riferimenti per il preventivo: 8 campi storici colture × (6 + 10 min) = **2 h 08**; 4 corpi Divi candidati × (10 + 15 min) = **1 h 40**; fino a 3 moduli per il solo copy/consenso × (15 + 25 min) = **2 h**. Per i titoli documenti/video: **circa 3 h 44** di screening minimo (447 × 30 s), poi **1 + 2 min** per titolo editoriale selezionato, oltre alle eccezioni relazionali. Queste voci sono separate, non autorizzazioni né quote già sommate. Restano esclusi traduzione linguistica, interventi tecnici, integrazione WPML/Divi e collaudo generale.

**Consegna:** nessun file di lavoro da committare, nessun commit/push. Solo questo report al dispatcher; task, altri report e staging invariati. Nessun testo sorgente o dato privato nel report.
