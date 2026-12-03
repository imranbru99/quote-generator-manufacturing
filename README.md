# Keelhouse

Keelhouse keeps Quote Generator Manufacturing on one screen so a manufacturing team in Karachi can see jobs, stock, and cash together.

![Dashboard of Keelhouse](docs/screenshots/dashboard.svg)

Quote Generator Manufacturing is the manufacturing desk Keelhouse runs in Karachi, Pakistan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PKR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Keelhouse
- Admin at `/admin` with a dashboard that counts every book in PKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KEEL-0187`
- Three roles: owner, lead, and floor
- Sample rows that name Keelhouse and are not the rows of another app
- Chat on the public site
- Pakistan profile: PKR, GST 18%, timezone Asia/Karachi, locale en_PK, address 287 Shahrah-e-Faisal
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Keelhouse uses Quote Generator Manufacturing to keep the day's work in Karachi: the main record, the people who pay, the money in PKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KEEL-0187`

This copy is seeded for Pakistan (PKR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Keelhouse only.

## Books

### Quote Generator Manufacturing

Table `b0187_record`.

- **Quote number** (`quote_no`, string)
- **Prospect** (`prospect_name`, string)
- **Valid until** (`valid_until`, date)
- **Good quantity** (`qty_good`, int)
- **Scrap** (`qty_scrap`, int)
- **Due** (`due_on`, date)

Sample rows already loaded:

- Quote Generator Manufacturing record 1 · Amina Sultana Keelhouse · Keelhouse · 3593.00
- Quote Generator Manufacturing record 2 · Yusuf Hossain Keelhouse · Keelhouse · 3617.00
- Quote Generator Manufacturing record 3 · Noor Sultana Keelhouse · Keelhouse · 3641.00
- Quote Generator Manufacturing record 4 · Farid Hossain Keelhouse · Keelhouse · 3665.00

### Accounts · Quote Generator Manufacturing

Table `b0187_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Reference** (`reference_code`, string)
- **Amount** (`money_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Quote Generator Manufacturing party 1 · Hana Sultana Keelhouse · Keelhouse · 3604.00
- Quote Generator Manufacturing party 2 · Imran Hossain Keelhouse · Keelhouse · 3628.00
- Quote Generator Manufacturing party 3 · Sadia Sultana Keelhouse · Keelhouse · 3652.00
- Quote Generator Manufacturing party 4 · Rahim Hossain Keelhouse · Keelhouse · 3676.00

### Money · Keelhouse

Table `b0187_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)

Sample rows already loaded:

- Quote Generator Manufacturing cash 1 · Lamia Sultana Keelhouse · Keelhouse · 3615.00
- Quote Generator Manufacturing cash 2 · Kabir Hossain Keelhouse · Keelhouse · 3639.00
- Quote Generator Manufacturing cash 3 · Nusrat Sultana Keelhouse · Keelhouse · 3663.00
- Quote Generator Manufacturing cash 4 · Tariq Hossain Keelhouse · Keelhouse · 3687.00

### Crew · Karachi

Table `b0187_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Quote Generator Manufacturing crew 1 · Amina Sultana Keelhouse · Keelhouse · 3626.00
- Quote Generator Manufacturing crew 2 · Yusuf Hossain Keelhouse · Keelhouse · 3650.00
- Quote Generator Manufacturing crew 3 · Noor Sultana Keelhouse · Keelhouse · 3674.00
- Quote Generator Manufacturing crew 4 · Farid Hossain Keelhouse · Keelhouse · 3698.00

### Suppliers · Quote Generator Manufacturing

Table `b0187_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Quote Generator Manufacturing supply 1 · Hana Sultana Keelhouse · Keelhouse · 3637.00
- Quote Generator Manufacturing supply 2 · Imran Hossain Keelhouse · Keelhouse · 3661.00
- Quote Generator Manufacturing supply 3 · Sadia Sultana Keelhouse · Keelhouse · 3685.00
- Quote Generator Manufacturing supply 4 · Rahim Hossain Keelhouse · Keelhouse · 3709.00

### Diary · Keelhouse

Table `b0187_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Quote Generator Manufacturing diary 1 · Lamia Sultana Keelhouse · Keelhouse · 3648.00
- Quote Generator Manufacturing diary 2 · Kabir Hossain Keelhouse · Keelhouse · 3672.00
- Quote Generator Manufacturing diary 3 · Nusrat Sultana Keelhouse · Keelhouse · 3696.00
- Quote Generator Manufacturing diary 4 · Tariq Hossain Keelhouse · Keelhouse · 3720.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Keelhouse Owner | admin@example.com | password | Every book, settings, and users |
| Amina Sultana Keelhouse | manager@quote-generator-manufacturing.test | password | Money, crew, and suppliers |
| Yusuf Hossain Keelhouse | staff@quote-generator-manufacturing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Quote Generator Manufacturing**. The first sample already there is “Quote Generator Manufacturing record 1 · Amina Sultana Keelhouse · Keelhouse”.
3. The lead checks **Money · Keelhouse** and marks what was paid.
4. Crew changes go on **Crew · Karachi**. Supplier changes go on **Suppliers · Quote Generator Manufacturing**.
5. The day closes with a line on **Diary · Keelhouse**.
6. Settings is where the owner changes the logo, the Pakistan tax, or the PKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Keelhouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Keelhouse uses it for the desk assistant: draft a reply, summarize **Diary · Keelhouse**, or turn a manufacturing note into a customer message in the language of Pakistan.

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

Keelhouse uses it when a PKR document has to print in the script Karachi actually uses. An invoice prefix `KEEL-0187`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Quote Generator Manufacturing stay readable in the local script. A post, a knowledge article, or a record title from **Quote Generator Manufacturing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Keelhouse in Karachi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in PKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Pakistan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

