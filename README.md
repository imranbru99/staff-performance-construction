# Riveryard

Open Riveryard when the site in Lagos needs Staff Performance Construction handled beside payroll, vendors, and the week's cash.

![Dashboard of Riveryard](docs/screenshots/dashboard.svg)

Staff Performance Construction is the construction desk Riveryard runs in Lagos, Nigeria. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NGN. Tax is seeded as VAT at 7.5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Riveryard
- Admin at `/admin` with a dashboard that counts every book in NGN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIVE-0261`
- Three roles: owner, lead, and floor
- Sample rows that name Riveryard and are not the rows of another app
- Chat on the public site
- Nigeria profile: NGN, VAT 7.5%, timezone Africa/Lagos, locale en_NG, address 361 Adeola Odeku
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Riveryard uses Staff Performance Construction to keep the day's work in Lagos: the main record, the people who pay, the money in NGN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIVE-0261`

This copy is seeded for Nigeria (NGN, VAT 7.5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Riveryard only.

## Books

### Staff Performance Construction

Table `b0261_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Cost to date** (`cost_to_date`, decimal)
- **Report date** (`report_on`, date)
- **Due** (`due_on`, date)
- **Channel** (`channel_name`, string)

Sample rows already loaded:

- Staff Performance Construction record 1 · Amara Okeke Riveryard · Riveryard · 199.00
- Staff Performance Construction record 2 · Chika Mwangi Riveryard · Riveryard · 223.00
- Staff Performance Construction record 3 · Kwame Okeke Riveryard · Riveryard · 247.00
- Staff Performance Construction record 4 · Amina Mwangi Riveryard · Riveryard · 271.00

### Accounts · Staff Performance Construction

Table `b0261_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Customer since** (`since_on`, date)
- **Condition** (`condition_note`, text)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Staff Performance Construction party 1 · Jelani Okeke Riveryard · Riveryard · 210.00
- Staff Performance Construction party 2 · Zuri Mwangi Riveryard · Riveryard · 234.00
- Staff Performance Construction party 3 · Kofi Okeke Riveryard · Riveryard · 258.00
- Staff Performance Construction party 4 · Ayo Mwangi Riveryard · Riveryard · 282.00

### Money · Riveryard

Table `b0261_cash`.

- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Staff Performance Construction cash 1 · Imani Okeke Riveryard · Riveryard · 221.00
- Staff Performance Construction cash 2 · Thabo Mwangi Riveryard · Riveryard · 245.00
- Staff Performance Construction cash 3 · Nia Okeke Riveryard · Riveryard · 269.00
- Staff Performance Construction cash 4 · Sefu Mwangi Riveryard · Riveryard · 293.00

### Crew · Lagos

Table `b0261_crew`.

- **Role title** (`role_title`, string)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Staff Performance Construction crew 1 · Amara Okeke Riveryard · Riveryard · 232.00
- Staff Performance Construction crew 2 · Chika Mwangi Riveryard · Riveryard · 256.00
- Staff Performance Construction crew 3 · Kwame Okeke Riveryard · Riveryard · 280.00
- Staff Performance Construction crew 4 · Amina Mwangi Riveryard · Riveryard · 304.00

### Suppliers · Staff Performance Construction

Table `b0261_supply`.

- **Item** (`item_name`, string)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Staff Performance Construction supply 1 · Jelani Okeke Riveryard · Riveryard · 243.00
- Staff Performance Construction supply 2 · Zuri Mwangi Riveryard · Riveryard · 267.00
- Staff Performance Construction supply 3 · Kofi Okeke Riveryard · Riveryard · 291.00
- Staff Performance Construction supply 4 · Ayo Mwangi Riveryard · Riveryard · 315.00

### Diary · Riveryard

Table `b0261_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Staff Performance Construction diary 1 · Imani Okeke Riveryard · Riveryard · 254.00
- Staff Performance Construction diary 2 · Thabo Mwangi Riveryard · Riveryard · 278.00
- Staff Performance Construction diary 3 · Nia Okeke Riveryard · Riveryard · 302.00
- Staff Performance Construction diary 4 · Sefu Mwangi Riveryard · Riveryard · 326.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Riveryard Owner | admin@example.com | password | Every book, settings, and users |
| Amara Okeke Riveryard | manager@staff-performance-construction.test | password | Money, crew, and suppliers |
| Chika Mwangi Riveryard | staff@staff-performance-construction.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Staff Performance Construction**. The first sample already there is “Staff Performance Construction record 1 · Amara Okeke Riveryard · Riveryard”.
3. The lead checks **Money · Riveryard** and marks what was paid.
4. Crew changes go on **Crew · Lagos**. Supplier changes go on **Suppliers · Staff Performance Construction**.
5. The day closes with a line on **Diary · Riveryard**.
6. Settings is where the owner changes the logo, the Nigeria tax, or the NGN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Riveryard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Riveryard uses it for the desk assistant: draft a reply, summarize **Diary · Riveryard**, or turn a construction note into a customer message in the language of Nigeria.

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

Riveryard uses it when a NGN document has to print in the script Lagos actually uses. An invoice prefix `RIVE-0261`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Staff Performance Construction stay readable in the local script. A post, a knowledge article, or a record title from **Staff Performance Construction** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Riveryard in Lagos
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in NGN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nigeria and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

