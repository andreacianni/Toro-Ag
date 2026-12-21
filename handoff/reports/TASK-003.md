---
id: TASK-003
esito: completato
---

# TASK-003 — Deploy SCSS e source map / verifica FTPS

## Verifiche e deploy

- Branch `feature/spanish-language`; HEAD al controllo `4cd266bc7fbbd992ad2c5a6788eabdaf383e3e3b`. Working tree iniziale pulito.
- `style.css.map` referenzia `style.scss` e `style.css`.
- Il certificato del server FTPS è stato verificato contro l'impronta SHA-256 attendibile configurata privatamente, prima dell'autenticazione. Connessione FTPS esplicita; canale dati protetto.
- Root remota identificata tramite il percorso privato configurato. Letti i tre file autorizzati. Prima del deploy, `style.css` remoto coincideva con il locale; `style.scss` e `style.css.map` corrispondevano ai file locali autorizzati o allo snapshot di riferimento.
- Trasferiti esclusivamente `style.scss` e `style.css.map`, in modalità binaria. Le copie remote precedenti dei due file sono conservate in una cartella temporanea privata.
- Riletti i tre file dopo il trasferimento: SHA-256 remoto corrispondente a quello locale per `style.scss`, `style.css.map` e `style.css`. Il CSS non è stato trasferito ed è rimasto invariato.

## SHA-256 locali verificati

- `style.scss`: `d44f198215d3d1f5090e7f3a95971a6b56457a92557c178c767d330524e8f2c0`
- `style.css.map`: `9364ed2228d0c87f335c6f018162c9f94c1ae02d540c298e6ac7c2943edf3178`
- `style.css`: `914af622b025d2dd36df36794714259d37acfd1d518d3bae23b5097e770084cb`

Nessuna build, modifica al DB, cancellazione o deploy ulteriore eseguiti. Credenziali, impronta, endpoint e percorso remoto non sono riportati qui. Nessun fallback utilizzato.
