# Manuale admin — Blog (Modulo, tier A)

> **Stato evidenze:** pacchetto locale, zero GitHub/rete, nessuna app reale
> aperta in questa lane. **[DA VERIFICARE]** = da provare su census del repo +
> app seed running prima di affermarlo. Nessun ruolo e nessuna funzione sono
> dichiarati esistenti finché census (route/risorse/pagine/policy/seeder),
> etichetta UI esatta e screenshot reale non li provano. Superficie non
> trovata dal census = **ASSENTE motivata** (cosa cercato, dove, esito),
> mai sostituita da prototipo/mockup. Screenshot reali: **0** finora.

- **Pubblico:** admin — stato ruolo: **redazione atteso** [DA VERIFICARE]
- **Prova richiesta per il ruolo:** risorse Filament/policy su articoli e categorie; ruoli reali da seeder/policy, mai dedotti.
- **Ambito atteso dal nome/confine [DA VERIFICARE]:** lettura guest, admin articoli/categorie, superadmin impostazioni.
- **Mount noto:** `laravel/Modules/Blog` (composizione locale; repo di destinazione
  da riverificare al landing, mai dedotto dal nome).
- **Lotto:** M-5 · **Screenshot minimi unità:** 8
  (vedi [checklist](checklist-screenshot.md))

## Census prima dei capitoli

Termini/superfici da cercare nel repo dell'unità (ricerca, non affermazione
che esistano): article/post/category/tag/author (e traduzioni IT), risorse Filament, pagine Folio/Volt, route pubbliche vs panel, policy, enum di stato pubblicazione, seeder ruoli. Registrare file:line per ogni superficie
trovata e l'esito negativo per quelle cercate e assenti. Vince il census:
capitolo senza superficie provata si cancella o diventa ASSENTE motivata.

## Capitoli condizionali (da confermare o cancellare col census)

1. Se il census prova risorse di gestione articoli: elenco, creazione, modifica, con campi e validazioni letti dalla UI reale (mai dedotti dal modello).
2. Se esistono stati di pubblicazione: transizioni ammesse, chi puo' farle, effetto visibile al guest; ogni stato citato con label tradotta, mai valore grezzo.
3. Se esistono categorie/tag: gestione tassonomia e effetto sull'elenco pubblico; se la tassonomia vive in Cms, linkare Cms e dichiarare il confine.
4. Se esistono media di copertina/allegati: rimando a Media per upload/permessi, qui solo il campo di collegamento provato dalla UI.

## Struttura obbligatoria di ogni compito (compilare da app reale)

Per ogni compito confermato dal census, in quest'ordine; finché un campo
manca resta **[DA VERIFICARE]** e il compito non conta in Verificato:

1. **Obiettivo** in una riga, con le parole dell'utente (glossario semplice).
2. **Prerequisiti:** ruolo provato, permessi, dati seed necessari.
3. **Route reale:** [DA VERIFICARE: mai dedotta; da census route/Folio/Filament]
4. **Passi numerati** con **etichette UI esatte** lette sulla schermata reale
   (traduzioni reali; enum con label tradotte, mai valori grezzi).
5. **Risultato atteso** osservabile (stato, messaggio tradotto, record creato).
6. **Errori noti e rimedio:** validazione, permesso negato, link scaduto,
   conflitto, provati su app.
7. **Screenshot:** ID [checklist](checklist-screenshot.md) + alt text
   (>=20 caratteri, ruolo+schermata+stato) + didascalia (ruolo, route,
   viewport, data, «dati demo sintetici»).

## Permessi negativi da provare

- [ ] Guest su contenuto non pubblicato (se lo stato esiste): negato/non trovato senza leak di titolo o corpo.
- [ ] Utente senza permesso editoriale su route admin diretta: negato (403/404) e voce di menu assente.
- [ ] Cancellazione articolo: chi puo', conferma richiesta, reversibilità [DA VERIFICARE].
- [ ] Ruolo senza permesso: superficie non visibile **e** route diretta
      negata (403/404 senza leak di dati altrui).
- [ ] ID di altro utente/tenant, se applicabile: negato senza leak
      [DA VERIFICARE se applicabile].

## Confini brick (linkare, non copiare)

Pagine/contenuti front generici in **Cms**, commenti in **Comment**, valutazioni in **Rating**, meta/sitemap in **Seo**, immagini/allegati in **Media**, notifiche in **Notify**: linkare il manuale proprietario, non copiarlo. Se un brick non è nella composizione, dichiararlo.

## Chiusura pagina

- [ ] Ogni [DA VERIFICARE] rimosso solo con evidenza (file:line census o
      screenshot app reale in [manifest](screenshots/README.md)).
- [ ] Ruolo senza superficie reale: questa pagina diventa **ASSENTE
      motivata** in poche righe (cosa cercato, dove, esito).
- [ ] 0 link relativi rotti; cap docs unità <=100 `.md` ricorsivi dopo il
      landing (conteggio registrato prima dello snapshot).
