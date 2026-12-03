# Kindredandco

Kathmandu is where Kindredandco put Audit Log Clinic. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Kindredandco](docs/screenshots/dashboard.svg)

Audit Log Clinic is the healthcare desk Kindredandco runs in Kathmandu, Nepal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NPR. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Kindredandco
- Admin at `/admin` with a dashboard that counts every book in NPR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KIND-0326`
- Three roles: owner, lead, and floor
- Sample rows that name Kindredandco and are not the rows of another app
- Chat on the public site
- Nepal profile: NPR, VAT 13%, timezone Asia/Kathmandu, locale ne_NP, address 426 Durbar Marg
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Kindredandco uses Audit Log Clinic to keep the day's work in Kathmandu: the main record, the people who pay, the money in NPR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KIND-0326`

This copy is seeded for Nepal (NPR, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Kindredandco only.

## Books

### Audit Log Clinic

Table `b0326_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Due** (`due_on`, date)
- **External reference** (`external_ref`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Audit Log Clinic record 1 · Amina Khan Kindredandco · Kindredandco · 1434.00
- Audit Log Clinic record 2 · Yusuf Rahman Kindredandco · Kindredandco · 1458.00
- Audit Log Clinic record 3 · Noor Khan Kindredandco · Kindredandco · 1482.00
- Audit Log Clinic record 4 · Farid Rahman Kindredandco · Kindredandco · 1506.00

### Accounts · Audit Log Clinic

Table `b0326_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Next visit** (`next_visit`, date)
- **Owner** (`owner_name`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Audit Log Clinic party 1 · Hana Khan Kindredandco · Kindredandco · 1445.00
- Audit Log Clinic party 2 · Imran Rahman Kindredandco · Kindredandco · 1469.00
- Audit Log Clinic party 3 · Sadia Khan Kindredandco · Kindredandco · 1493.00
- Audit Log Clinic party 4 · Rahim Rahman Kindredandco · Kindredandco · 1517.00

### Money · Kindredandco

Table `b0326_cash`.

- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Audit Log Clinic cash 1 · Lamia Khan Kindredandco · Kindredandco · 1456.00
- Audit Log Clinic cash 2 · Kabir Rahman Kindredandco · Kindredandco · 1480.00
- Audit Log Clinic cash 3 · Nusrat Khan Kindredandco · Kindredandco · 1504.00
- Audit Log Clinic cash 4 · Tariq Rahman Kindredandco · Kindredandco · 1528.00

### Crew · Kathmandu

Table `b0326_crew`.

- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Audit Log Clinic crew 1 · Amina Khan Kindredandco · Kindredandco · 1467.00
- Audit Log Clinic crew 2 · Yusuf Rahman Kindredandco · Kindredandco · 1491.00
- Audit Log Clinic crew 3 · Noor Khan Kindredandco · Kindredandco · 1515.00
- Audit Log Clinic crew 4 · Farid Rahman Kindredandco · Kindredandco · 1539.00

### Suppliers · Audit Log Clinic

Table `b0326_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Audit Log Clinic supply 1 · Hana Khan Kindredandco · Kindredandco · 1478.00
- Audit Log Clinic supply 2 · Imran Rahman Kindredandco · Kindredandco · 1502.00
- Audit Log Clinic supply 3 · Sadia Khan Kindredandco · Kindredandco · 1526.00
- Audit Log Clinic supply 4 · Rahim Rahman Kindredandco · Kindredandco · 1550.00

### Diary · Kindredandco

Table `b0326_diary`.

- **Witness** (`witness_name`, string)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Audit Log Clinic diary 1 · Lamia Khan Kindredandco · Kindredandco · 1489.00
- Audit Log Clinic diary 2 · Kabir Rahman Kindredandco · Kindredandco · 1513.00
- Audit Log Clinic diary 3 · Nusrat Khan Kindredandco · Kindredandco · 1537.00
- Audit Log Clinic diary 4 · Tariq Rahman Kindredandco · Kindredandco · 1561.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Kindredandco Owner | admin@example.com | password | Every book, settings, and users |
| Amina Khan Kindredandco | manager@audit-log-clinic.test | password | Money, crew, and suppliers |
| Yusuf Rahman Kindredandco | staff@audit-log-clinic.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Audit Log Clinic**. The first sample already there is “Audit Log Clinic record 1 · Amina Khan Kindredandco · Kindredandco”.
3. The lead checks **Money · Kindredandco** and marks what was paid.
4. Crew changes go on **Crew · Kathmandu**. Supplier changes go on **Suppliers · Audit Log Clinic**.
5. The day closes with a line on **Diary · Kindredandco**.
6. Settings is where the owner changes the logo, the Nepal tax, or the NPR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Kindredandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Kindredandco uses it for the desk assistant: draft a reply, summarize **Diary · Kindredandco**, or turn a healthcare note into a customer message in the language of Nepal.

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

Kindredandco uses it when a NPR document has to print in the script Kathmandu actually uses. An invoice prefix `KIND-0326`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Audit Log Clinic stay readable in the local script. A post, a knowledge article, or a record title from **Audit Log Clinic** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Kindredandco in Kathmandu
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in NPR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nepal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

