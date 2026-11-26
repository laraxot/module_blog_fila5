---
title: "Blog"
type: module-readme
status: active
created: 2026-12-05
updated: 2026-12-05
tags: [blog, articles, categories, editorial, laravel-module]
---

<div align="center">

# Blog

**Articoli, categorie e contenuto editoriale per applicazioni Laravel**

[![PHP](https://img.shields.io/badge/PHP-%5E8.1-777BB4.svg)](https://php.net)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20.svg)](https://laravel.com)
[![Filament](https://img.shields.io/badge/Filament-5.x-FFAB00.svg)](https://filamentphp.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](#contribuire)

<img src="https://raw.githubusercontent.com/laraxot/module_blog_fila5/dev/docs/img/page_list.jpg" alt="Elenco pagine nel pannello Filament" width="880">

</div>

Modulo Laravel per la gestione di **blog, articoli, categorie e contenuti editoriali**: modelli, pannello Filament, blocchi per il front office e feed RSS.

È un package standalone: l'applicazione ospite decide branding, tema, ruoli e configurazione. Le dipendenze dichiarate in `module.json` sono `Xot`, `UI`, `Lang` e `Cms`.

## Cosa fa

- **Modelli editoriali**: `Article`, `Category`, `Banner`, `TextWidget`, `Tag`, `Profile` e correlati
- **Pannello Filament** con risorse per articoli, banner, categorie e widget testuali
- **Blocchi front office** (card articolo, liste, banner, ricerca) componibili nel tema ospite
- **Feed RSS** tramite `spatie/laravel-feed` e albero categorie con `staudenmeir/laravel-adjacency-list`
- **Percorsi sitemap** per gli articoli pubblicati via `Seo\Contracts\SitemapPathsContract`
- Azioni di formattazione, traduzione e import in `app/Actions/`

## Documentazione

| Risorsa | Link |
|---|---|
| Indice operativo | [docs/00-index.md](docs/00-index.md) |
| Ingresso del modulo | [docs/README.md](docs/README.md) |
| Mappa documentazione | [docs/index.md](docs/index.md) |
| Decisioni architetturali (ADR) | [docs/adr/](docs/adr/) |
| Contratti | [docs/contracts/](docs/contracts/) |
| Changelog | [CHANGELOG.md](CHANGELOG.md) |
| Leggi del repository | [.github/README.md](.github/README.md) |

## Sviluppo

- Branch di lavoro: `dev` (mai creare branch aggiuntivi)
- Stack: PHP ^8.1, Laravel 13, Filament 5
- PHPStan con la configurazione dell'applicazione ospite; i test girano nel contesto Laravel host
- Documentazione in `docs/`: massimo 100 file `.md`, nomi in kebab-case senza date nel filename

## Contribuire

1. Apri una issue su [GitHub](https://github.com/laraxot/module_blog_fila5/issues) per proporre modifiche
2. Commit con [Conventional Commits](https://www.conventionalcommits.org/) citando l'issue: `docs(readme): ... (#N)`
3. I test vengono eseguiti nell'applicazione Laravel ospite
4. Le decisioni architetturali vanno registrate in `docs/adr/`; i contratti in `docs/contracts/`

---

**Modulo** `blog` · **Laraxot ecosystem** · MIT
