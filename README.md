
# 🧱 Toro-AG – WordPress Theme (Child) Personalizzato

> ⚠️ **Attenzione:** Questo repository è pubblico **solo per trasparenza e tracciabilità del lavoro**.  
> **Non è un tema WordPress pensato per essere riutilizzato o distribuito** pubblicamente. Il codice è fortemente legato al contesto specifico del sito [www.toro-ag.it](https://www.toro-ag.it).

---

## 📌 Descrizione

Tema child WordPress basato su Divi, sviluppato per la ricostruzione completa del sito web **[https://www.toro-ag.it](https://www.toro-ag.it)**.

Include funzionalità specifiche per:

- Gestione di **agenti** con PODS (campi personalizzati, territori, stato attivo/disattivo)
- Area riservata frontend con accesso controllato
- Sistema di **download sicuro** per documenti PDF
- Layout responsive con Bootstrap 5
- Compatibilità con **WPML**; lo sviluppo integrato dei documenti multilingua segue il [blueprint](docs/active/multilingual-documents-blueprint.md), è stato completato e validato allo STEP 10

---

## 🛠️ Stack tecnico

- Ambiente primario: Docker locale validato; XAMPP conservato come fallback
- WordPress + Divi (Child Theme); baseline verificata e regole nella [Project Card](docs/active/project-card.md)
- Dipendenze applicative: Pods, WPML Multilingual CMS, String Translation e CMS Nav; versioni validate nella Project Card
- Bootstrap 5 (CDN)
- Codice PHP, SCSS, JavaScript custom

---

## 🚫 Limitazioni

Questo tema non è stato progettato per:
- L’uso plug-and-play su altri progetti
- La compatibilità universale con altri ambienti WordPress
- La distribuzione via WordPress.org

Non è documentato né supportato al di fuori del contesto di sviluppo originale.

---

## 📂 File principali

- `functions.php`
- `/inc/shortcodes/` → shortcode personalizzati
- `/inc/helpers/` → funzioni logiche
- `/assets/js/ricerca-agenti.js`
- `docs/README.md` → indice normativo, classificazione e fonti
- `docs/_legacy/DOCUMENTAZIONE-STRUTTURA.txt` → riferimento storico, non istruzione operativa

---

## 📄 Altre risorse

- [Indice normativo e registro documentale](docs/README.md)
- [Project Card canonica](docs/active/project-card.md)
- [Blueprint multilingua](docs/active/multilingual-documents-blueprint.md)
- [Istruzioni agenti di progetto](AGENTS.md)

Metodo: [AI Project Workflow v2.0.0-rc.1](https://github.com/andreacianni/ai-project-workflow/tree/v2.0.0-rc.1), configurato in [workflow.json](workflow.json). Per riprendere il lavoro consultare [docs/START_HERE.md](docs/START_HERE.md). Le istruzioni in `docs/_legacy/` e le vecchie Project Card non descrivono il workflow corrente. GitHub e i file caricati in ChatGPT non si sincronizzano automaticamente.

