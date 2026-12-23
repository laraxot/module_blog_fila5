---
title: "Blog — suite isolata e Article con soft delete"
type: story
status: done
module: Blog
issues: [244]
---

# Blog — suite isolata e Article con soft delete

## Problema

- 26 test rossi. Sette classi di test estendevano `Tests\TestCase` (root, senza transazioni): ogni run lasciava
  articoli nel DB di test (496 righe accumulate in tre giorni) e i conteggi dei test successivi saltavano.
- Il trait `DatabaseTransactions` dei TestCase di modulo ridefiniva `connectionsToTransact()` e nascondeva quello di
  `XotBaseTestCase`: le connessioni non configurate (`fixcity`) facevano fallire il setUp.
- `articles.title` era unico: due mercati o due articoli con lo stesso titolo non si potevano salvare.
- `Article` non usava `SoftDeletes` anche se la tabella ha `deleted_at` (e `Predict`, sulla stessa tabella, si').

## Soluzione

- Test di classe spostati su `Modules\Blog\Tests\TestCase` (transazioni su blog, comment, mariadb, user).
- `XotBaseTestCase::connectionsToTransact()` generico; ogni TestCase di modulo con il trait lo richiama.
- Migrazione `2026_11_18_000004_update_articles_table` toglie l'indice unico sul titolo.
- `Article` usa `SoftDeletes`.
- Righe residue del DB di test rimosse (backup prima della pulizia).
- I 6 test del front office Novita'/Eventi richiedono i blocchi del tema Sixteen: saltati con motivo se il tema attivo non li ha.

## Esito

39 passati, 6 saltati (prima: 26 falliti).
