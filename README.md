# Marrowfield

Invoice Salon is the operating desk Marrowfield uses in Sydney for salon and wellness work: customers, stock, money, and the people on the salon.

![Dashboard of Marrowfield](docs/screenshots/dashboard.svg)

Invoice Salon is the salon and wellness desk Marrowfield runs in Sydney, Australia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AUD. Tax is seeded as GST at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Marrowfield
- Admin at `/admin` with a dashboard that counts every book in AUD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `MARR-0689`
- Three roles: owner, lead, and floor
- Sample rows that name Marrowfield and are not the rows of another app
- Chat on the public site
- Australia profile: AUD, GST 10%, timezone Australia/Sydney, locale en_AU, address 789 George Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Marrowfield uses Invoice Salon to keep the day's work in Sydney: the main record, the people who pay, the money in AUD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `MARR-0689`

This copy is seeded for Australia (AUD, GST 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Marrowfield only.

## Books

### Invoice Salon

Table `b0689_record`.

- **Service** (`service_name`, string)
- **Stylist** (`stylist_name`, string)
- **Price** (`service_price`, decimal)
- **Due** (`due_on`, date)
- **Amount** (`money_amount`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Invoice Salon record 1 · Elena Costa Marrowfield · Marrowfield · 3531.00
- Invoice Salon record 2 · Jonas Moreau Marrowfield · Marrowfield · 3555.00
- Invoice Salon record 3 · Ines Costa Marrowfield · Marrowfield · 3579.00
- Invoice Salon record 4 · Hugo Moreau Marrowfield · Marrowfield · 3603.00

### Accounts · Invoice Salon

Table `b0689_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Window end** (`window_end`, datetime)
- **External reference** (`external_ref`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Invoice Salon party 1 · Greta Costa Marrowfield · Marrowfield · 3542.00
- Invoice Salon party 2 · Luca Moreau Marrowfield · Marrowfield · 3566.00
- Invoice Salon party 3 · Freya Costa Marrowfield · Marrowfield · 3590.00
- Invoice Salon party 4 · Mateo Moreau Marrowfield · Marrowfield · 3614.00

### Money · Marrowfield

Table `b0689_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Invoice Salon cash 1 · Clara Costa Marrowfield · Marrowfield · 3553.00
- Invoice Salon cash 2 · Soren Moreau Marrowfield · Marrowfield · 3577.00
- Invoice Salon cash 3 · Petra Costa Marrowfield · Marrowfield · 3601.00
- Invoice Salon cash 4 · Nolan Moreau Marrowfield · Marrowfield · 3625.00

### Crew · Sydney

Table `b0689_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Invoice Salon crew 1 · Elena Costa Marrowfield · Marrowfield · 3564.00
- Invoice Salon crew 2 · Jonas Moreau Marrowfield · Marrowfield · 3588.00
- Invoice Salon crew 3 · Ines Costa Marrowfield · Marrowfield · 3612.00
- Invoice Salon crew 4 · Hugo Moreau Marrowfield · Marrowfield · 3636.00

### Suppliers · Invoice Salon

Table `b0689_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Invoice Salon supply 1 · Greta Costa Marrowfield · Marrowfield · 3575.00
- Invoice Salon supply 2 · Luca Moreau Marrowfield · Marrowfield · 3599.00
- Invoice Salon supply 3 · Freya Costa Marrowfield · Marrowfield · 3623.00
- Invoice Salon supply 4 · Mateo Moreau Marrowfield · Marrowfield · 3647.00

### Diary · Marrowfield

Table `b0689_diary`.

- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Invoice Salon diary 1 · Clara Costa Marrowfield · Marrowfield · 3586.00
- Invoice Salon diary 2 · Soren Moreau Marrowfield · Marrowfield · 3610.00
- Invoice Salon diary 3 · Petra Costa Marrowfield · Marrowfield · 3634.00
- Invoice Salon diary 4 · Nolan Moreau Marrowfield · Marrowfield · 3658.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Marrowfield Owner | admin@example.com | password | Every book, settings, and users |
| Elena Costa Marrowfield | manager@invoice-salon.test | password | Money, crew, and suppliers |
| Jonas Moreau Marrowfield | staff@invoice-salon.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Invoice Salon**. The first sample already there is “Invoice Salon record 1 · Elena Costa Marrowfield · Marrowfield”.
3. The lead checks **Money · Marrowfield** and marks what was paid.
4. Crew changes go on **Crew · Sydney**. Supplier changes go on **Suppliers · Invoice Salon**.
5. The day closes with a line on **Diary · Marrowfield**.
6. Settings is where the owner changes the logo, the Australia tax, or the AUD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Marrowfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Marrowfield uses it for the desk assistant: draft a reply, summarize **Diary · Marrowfield**, or turn a salon and wellness note into a customer message in the language of Australia.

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

Marrowfield uses it when a AUD document has to print in the script Sydney actually uses. An invoice prefix `MARR-0689`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Invoice Salon stay readable in the local script. A post, a knowledge article, or a record title from **Invoice Salon** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Marrowfield in Sydney
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in AUD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Australia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

