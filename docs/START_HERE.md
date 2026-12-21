# Punto di ripresa · 21/12/2026

**Tema corrente:** predisposizione della terza lingua del sito (ES). Obiettivo tecnico: mantenere IT/EN e rendere disponibile ES entro il 30/04/2027. La precedente lavorazione dei documenti multilingua è conclusa allo STEP 10; non riaprirla salvo regressioni pertinenti.

**Stato:** adozione del metodo 2.0.0-rc.1 sul ramo feature/spanish-language. Baseline Git locale dichiarata pulita e allineata a f5db8cd prima dell'adozione. Nessuna modifica applicativa, attivazione ES, esportazione o deploy autorizzati con il solo aggancio del metodo.

**Prossima azione:** definire e approvare il primo incarico di ricognizione/pilota locale, per verificare lo stato reale del DB, individuare i contenuti da esportare e collaudare un campione di conversione che preservi formattazione e riferimenti. Aggiornare le stime solo dopo il confronto con l'analisi precedente. Nessun task eseguibile ancora approvato.

## Ambiti tecnici

1. **Child theme (codice):** adattare localmente logica linguistica, stringhe, shortcode, filtri, link e script. Verificare IT/EN/ES, poi distribuire solo i file funzionali approvati via FTPS. Nessun trasferimento completo del tema. Le stringhe registrate nel DB da WPML richiedono gestione distinta dal codice.
2. **Divi e struttura WPML (database):** verificare localmente template attivi Theme Builder, header/footer/body, moduli globali e libreria, menu, stringhe, tassonomie, relazioni, configurazione ES. I layout sono contenuti nel DB, non nel pacchetto FTPS del tema. Definire un pilota di traduzione e un metodo di ripetizione/trasferimento selettivo su produzione; nessuna sostituzione del DB.
3. **Contenuti editoriali (database):** pagine statiche e prodotti, escluso lo storico news dal primo rilascio. Separare i testi da markup, shortcode, campi tecnici e relazioni. Formato di consegna ancora da scegliere (Excel, XLIFF, documento strutturato o altra soluzione dopo confronto su campione): priorità fedeltà della formattazione e rientro affidabile. La gestione dei contenuti sul DB corrente online con ES nascosto è l'ipotesi da collaudare, non autorizzazione a operare subito in produzione.

## Ambiente e scelte ancora da validare

- Ambiente locale Docker già predisposto; aggiornamento del codice del tema dichiarato, freschezza e disponibilità del DB da verificare. Nessuno staging remoto o accesso SSH disponibile. Nessun accesso server implicito.
- Verificare in locale il comportamento WPML della lingua nascosta; prima di procedere online serve verifica dell'accesso anonimo (URL diretti, navigazione, ricerca, sitemap, hreflang, cache) e approvazione distinta. I contenuti in produzione non vanno sovrascritti con il DB locale.
- Verificare le traduzioni native WPML/Divi e riuso intenzionale di dati/media; niente traduzioni automatiche non concordate, import generici o aggiornamenti di plugin impliciti.
- Confermare profilo Pi e primo piccolo task; il dispatcher non va avviato automaticamente in questa fase.

## Riferimenti

- [Fattibilità ES, STEP 00](active/spanish-language-assessment.md): analisi precedente su snapshot, non misura aggiornata; strategia raccomandata da validare, formato export non vincolante, news storiche escluse dal perimetro iniziale.
- [Project Card](active/project-card.md#ambiente-primario-validato) · [Workflow GitHub](active/github-workflow.md) · [Indice delle fonti](README.md).
- [Metodo comune](https://github.com/andreacianni/ai-project-workflow/blob/d753d83e3518542ab24232c4fe4f2d0047b9f385/METODO.md).
