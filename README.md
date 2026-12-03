# Nimbusdock

Nimbusdock in Santiago: For local business in Santiago, Nimbusdock uses Library Business instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Nimbusdock](docs/screenshots/dashboard.svg)

Library Business is the local business desk Nimbusdock runs in Santiago, Chile. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CLP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Nimbusdock
- Admin at `/admin` with a dashboard that counts every book in CLP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NIMB-0840`
- Three roles: owner, lead, and floor
- Sample rows that name Nimbusdock and are not the rows of another app
- Chat on the public site
- Chile profile: CLP, IVA 19%, timezone America/Santiago, locale es_CL, address 940 Avenida Providencia
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Nimbusdock uses Library Business to keep the day's work in Santiago: the main record, the people who pay, the money in CLP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NIMB-0840`

This copy is seeded for Chile (CLP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Nimbusdock only.

## Books

### Library Business

Table `b0840_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Quantity** (`qty_done`, int)
- **Handler** (`handler_name`, string)
- **Window start** (`window_start`, datetime)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Library Business record 1 · Mateo Cunha Nimbusdock · Nimbusdock · 1600.00
- Library Business record 2 · Sofia Duarte Nimbusdock · Nimbusdock · 1624.00
- Library Business record 3 · Camila Cunha Nimbusdock · Nimbusdock · 1648.00
- Library Business record 4 · Andre Duarte Nimbusdock · Nimbusdock · 1672.00

### Accounts · Library Business

Table `b0840_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Quantity** (`quantity_count`, int)
- **Window end** (`window_end`, datetime)
- **Condition** (`condition_note`, text)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Library Business party 1 · Lucia Cunha Nimbusdock · Nimbusdock · 1611.00
- Library Business party 2 · Diego Duarte Nimbusdock · Nimbusdock · 1635.00
- Library Business party 3 · Valentina Cunha Nimbusdock · Nimbusdock · 1659.00
- Library Business party 4 · Noah Duarte Nimbusdock · Nimbusdock · 1683.00

### Money · Nimbusdock

Table `b0840_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Library Business cash 1 · Isabella Cunha Nimbusdock · Nimbusdock · 1622.00
- Library Business cash 2 · Leo Duarte Nimbusdock · Nimbusdock · 1646.00
- Library Business cash 3 · Maya Cunha Nimbusdock · Nimbusdock · 1670.00
- Library Business cash 4 · Owen Duarte Nimbusdock · Nimbusdock · 1694.00

### Crew · Santiago

Table `b0840_crew`.

- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Library Business crew 1 · Mateo Cunha Nimbusdock · Nimbusdock · 1633.00
- Library Business crew 2 · Sofia Duarte Nimbusdock · Nimbusdock · 1657.00
- Library Business crew 3 · Camila Cunha Nimbusdock · Nimbusdock · 1681.00
- Library Business crew 4 · Andre Duarte Nimbusdock · Nimbusdock · 1705.00

### Suppliers · Library Business

Table `b0840_supply`.

- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)

Sample rows already loaded:

- Library Business supply 1 · Lucia Cunha Nimbusdock · Nimbusdock · 1644.00
- Library Business supply 2 · Diego Duarte Nimbusdock · Nimbusdock · 1668.00
- Library Business supply 3 · Valentina Cunha Nimbusdock · Nimbusdock · 1692.00
- Library Business supply 4 · Noah Duarte Nimbusdock · Nimbusdock · 1716.00

### Diary · Nimbusdock

Table `b0840_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Library Business diary 1 · Isabella Cunha Nimbusdock · Nimbusdock · 1655.00
- Library Business diary 2 · Leo Duarte Nimbusdock · Nimbusdock · 1679.00
- Library Business diary 3 · Maya Cunha Nimbusdock · Nimbusdock · 1703.00
- Library Business diary 4 · Owen Duarte Nimbusdock · Nimbusdock · 1727.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Nimbusdock Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Cunha Nimbusdock | manager@library-business.test | password | Money, crew, and suppliers |
| Sofia Duarte Nimbusdock | staff@library-business.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Library Business**. The first sample already there is “Library Business record 1 · Mateo Cunha Nimbusdock · Nimbusdock”.
3. The lead checks **Money · Nimbusdock** and marks what was paid.
4. Crew changes go on **Crew · Santiago**. Supplier changes go on **Suppliers · Library Business**.
5. The day closes with a line on **Diary · Nimbusdock**.
6. Settings is where the owner changes the logo, the Chile tax, or the CLP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Nimbusdock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Nimbusdock uses it for the desk assistant: draft a reply, summarize **Diary · Nimbusdock**, or turn a local business note into a customer message in the language of Chile.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Nimbusdock uses it when a CLP document has to print in the script Santiago actually uses. An invoice prefix `NIMB-0840`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Library Business stay readable in the local script. A post, a knowledge article, or a record title from **Library Business** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Nimbusdock in Santiago
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in CLP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Chile and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

