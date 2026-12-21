---
id: TASK-002
titolo: "Analisi delle 18 differenze tra tema locale e snapshot di produzione"
stato: approvato
creato: 2026-12-21
---

## Mandato

Completare una sola parte rimasta incompiuta in TASK-001: leggere e confrontare realmente i 18 file presenti in entrambe le copie con hash diversi, e proporre quale versione conservare.

Ambiente: stesso repository locale Toro-Ag, ramo `feature/spanish-language`, Pi profilo ANDREA, e snapshot già individuato nel primo incarico. Usare l'inventario già disponibile in `../TASK-001-private-inventory.json` per ricavare i 18 percorsi e le root. Il [rapporto TASK-001](../reports/TASK-001.md) contiene i risultati già acquisiti; non ricominciare il censimento.

## Attività

1. Estrarre dall'inventario i 18 percorsi differenti. Per ogni percorso confrontare subito il contenuto delle due copie: usare un diff testuale (ad esempio `git diff --no-index -- <locale> <snapshot>`, considerando exit code 1 come differenze trovate, non come errore), distinguere differenze formali quali CRLF/LF da modifiche sostanziali. Non limitarsi a nomi, hash o statistiche. Per eventuali file binari documentare natura e limiti del confronto.
2. Leggere le parti di codice effettivamente cambiate. Consultare solo i riferimenti e la storia Git locale necessari a chiarire una differenza. Per ogni file indicare cosa cambia e proporre, con motivazione, locale / snapshot produzione / integrazione / da verificare. Classificare come non funzionali le differenze che lo sono realmente. Prestare attenzione agli effetti su IT/EN e alle dipendenze tra sorgenti e output, senza eseguire il codice o compilare.
3. Scrivere immediatamente le conclusioni man mano che si completa l'analisi dei file. Se un file richiede informazioni non disponibili, indicare il dubbio motivato e proseguire con i restanti. Non interrompere tutto il lavoro perché un singolo file è incerto.
4. Consegnare nel report una tabella con una riga per ciascuno dei 18 file: percorso tecnico pubblicabile, differenza rilevata, impatto, proposta, motivazione. Riportare eventuali dettagli riservati solo in un documento locale fuori dalle due root. Se non è possibile completare il lavoro, documentare l'impedimento concreto e l'azione necessaria per superarlo.

## Limiti

Solo lettura delle due copie e della storia Git locale. Nessuna modifica, cancellazione, sincronizzazione, build, accesso DB, avvio di ambienti o accesso al server. Non modificare TASK-001, l'inventario preesistente o i file del tema. Le uniche scritture ammesse sono il dettaglio privato separato dalle due copie e `handoff/reports/TASK-002.md`; il dispatcher pubblica report e stato.

Non analizzare ora i 249 file esclusivamente locali, il file esclusivo dello snapshot o i duplicati: saranno oggetto di un altro incarico. La verifica complessiva della baseline non è un criterio di questo task.

## Autorizzazione

Predisposto il 21/12/2026 come continuazione a perimetro ridotto del TASK-001 non completato. Andrea ha approvato esplicitamente TASK-002 il 21/12/2026, nei limiti del mandato. Nessuna modifica alle copie o accesso al server autorizzati.

## Criteri e prove

- [ ] Tabella con 18 righe, basate sul confronto effettivo del contenuto e non sui soli metadati.
- [ ] Per ogni file, spiegazione concreta della differenza, proposta motivata o dubbio circostanziato.
- [ ] Report in italiano, sanificato per il repository pubblico; nessuna modifica alle copie, nessun accesso al server.
