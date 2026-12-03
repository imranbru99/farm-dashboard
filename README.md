# Brightpost

In Auckland, Brightpost runs Farm Dashboard as the daily book of the farm, from the first quote to the paid invoice.

![Dashboard of Brightpost](docs/screenshots/dashboard.svg)

Farm Dashboard is the agriculture desk Brightpost runs in Auckland, New Zealand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NZD. Tax is seeded as GST at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Brightpost
- Admin at `/admin` with a dashboard that counts every book in NZD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BRIG-0506`
- Three roles: owner, lead, and floor
- Sample rows that name Brightpost and are not the rows of another app
- Chat on the public site
- New Zealand profile: NZD, GST 15%, timezone Pacific/Auckland, locale en_NZ, address 606 Queen Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Brightpost uses Farm Dashboard to keep the day's work in Auckland: the main record, the people who pay, the money in NZD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BRIG-0506`

This copy is seeded for New Zealand (NZD, GST 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Brightpost only.

## Books

### Farm Dashboard

Table `b0506_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Irrigated** (`irrigated`, bool)
- **Channel** (`channel_name`, string)
- **Balance** (`balance_due`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Farm Dashboard record 1 · Elena Rossi Brightpost · Brightpost · 54.00
- Farm Dashboard record 2 · Jonas Berg Brightpost · Brightpost · 78.00
- Farm Dashboard record 3 · Ines Rossi Brightpost · Brightpost · 102.00
- Farm Dashboard record 4 · Hugo Berg Brightpost · Brightpost · 126.00

### Accounts · Farm Dashboard

Table `b0506_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Quantity** (`quantity_count`, int)
- **Window end** (`window_end`, datetime)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Farm Dashboard party 1 · Greta Rossi Brightpost · Brightpost · 65.00
- Farm Dashboard party 2 · Luca Berg Brightpost · Brightpost · 89.00
- Farm Dashboard party 3 · Freya Rossi Brightpost · Brightpost · 113.00
- Farm Dashboard party 4 · Mateo Berg Brightpost · Brightpost · 137.00

### Money · Brightpost

Table `b0506_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Farm Dashboard cash 1 · Clara Rossi Brightpost · Brightpost · 76.00
- Farm Dashboard cash 2 · Soren Berg Brightpost · Brightpost · 100.00
- Farm Dashboard cash 3 · Petra Rossi Brightpost · Brightpost · 124.00
- Farm Dashboard cash 4 · Nolan Berg Brightpost · Brightpost · 148.00

### Crew · Auckland

Table `b0506_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Farm Dashboard crew 1 · Elena Rossi Brightpost · Brightpost · 87.00
- Farm Dashboard crew 2 · Jonas Berg Brightpost · Brightpost · 111.00
- Farm Dashboard crew 3 · Ines Rossi Brightpost · Brightpost · 135.00
- Farm Dashboard crew 4 · Hugo Berg Brightpost · Brightpost · 159.00

### Suppliers · Farm Dashboard

Table `b0506_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)

Sample rows already loaded:

- Farm Dashboard supply 1 · Greta Rossi Brightpost · Brightpost · 98.00
- Farm Dashboard supply 2 · Luca Berg Brightpost · Brightpost · 122.00
- Farm Dashboard supply 3 · Freya Rossi Brightpost · Brightpost · 146.00
- Farm Dashboard supply 4 · Mateo Berg Brightpost · Brightpost · 170.00

### Diary · Brightpost

Table `b0506_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)

Sample rows already loaded:

- Farm Dashboard diary 1 · Clara Rossi Brightpost · Brightpost · 109.00
- Farm Dashboard diary 2 · Soren Berg Brightpost · Brightpost · 133.00
- Farm Dashboard diary 3 · Petra Rossi Brightpost · Brightpost · 157.00
- Farm Dashboard diary 4 · Nolan Berg Brightpost · Brightpost · 181.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Brightpost Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Brightpost | manager@farm-dashboard.test | password | Money, crew, and suppliers |
| Jonas Berg Brightpost | staff@farm-dashboard.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Farm Dashboard**. The first sample already there is “Farm Dashboard record 1 · Elena Rossi Brightpost · Brightpost”.
3. The lead checks **Money · Brightpost** and marks what was paid.
4. Crew changes go on **Crew · Auckland**. Supplier changes go on **Suppliers · Farm Dashboard**.
5. The day closes with a line on **Diary · Brightpost**.
6. Settings is where the owner changes the logo, the New Zealand tax, or the NZD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Brightpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Brightpost uses it for the desk assistant: draft a reply, summarize **Diary · Brightpost**, or turn a agriculture note into a customer message in the language of New Zealand.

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

Brightpost uses it when a NZD document has to print in the script Auckland actually uses. An invoice prefix `BRIG-0506`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Farm Dashboard stay readable in the local script. A post, a knowledge article, or a record title from **Farm Dashboard** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Brightpost in Auckland
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in NZD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for New Zealand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

