# Summitloft

Amsterdam is where Summitloft put Quote Salon. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Summitloft](docs/screenshots/dashboard.svg)

Quote Salon is the salon and wellness desk Summitloft runs in Amsterdam, Netherlands. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as BTW at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Summitloft
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SUMM-0710`
- Three roles: owner, lead, and floor
- Sample rows that name Summitloft and are not the rows of another app
- Chat on the public site
- Netherlands profile: EUR, BTW 21%, timezone Europe/Amsterdam, locale nl_NL, address 810 Damrak
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Summitloft uses Quote Salon to keep the day's work in Amsterdam: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, BTW, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SUMM-0710`

This copy is seeded for Netherlands (EUR, BTW 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Summitloft only.

## Books

### Quote Salon

Table `b0710_record`.

- **Service** (`service_name`, string)
- **Stylist** (`stylist_name`, string)
- **Price** (`service_price`, decimal)
- **Retail product used** (`product_used`, bool)
- **Margin percent** (`margin_pct`, int)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Quote Salon record 1 · Elena Horvat Summitloft · Summitloft · 3930.00
- Quote Salon record 2 · Jonas Silva Summitloft · Summitloft · 3954.00
- Quote Salon record 3 · Ines Horvat Summitloft · Summitloft · 3978.00
- Quote Salon record 4 · Hugo Silva Summitloft · Summitloft · 4002.00

### Accounts · Quote Salon

Table `b0710_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)
- **Channel** (`channel_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Quote Salon party 1 · Greta Horvat Summitloft · Summitloft · 3941.00
- Quote Salon party 2 · Luca Silva Summitloft · Summitloft · 3965.00
- Quote Salon party 3 · Freya Horvat Summitloft · Summitloft · 3989.00
- Quote Salon party 4 · Mateo Silva Summitloft · Summitloft · 4013.00

### Money · Summitloft

Table `b0710_cash`.

- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Quote Salon cash 1 · Clara Horvat Summitloft · Summitloft · 3952.00
- Quote Salon cash 2 · Soren Silva Summitloft · Summitloft · 3976.00
- Quote Salon cash 3 · Petra Horvat Summitloft · Summitloft · 4000.00
- Quote Salon cash 4 · Nolan Silva Summitloft · Summitloft · 4024.00

### Crew · Amsterdam

Table `b0710_crew`.

- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Quote Salon crew 1 · Elena Horvat Summitloft · Summitloft · 3963.00
- Quote Salon crew 2 · Jonas Silva Summitloft · Summitloft · 3987.00
- Quote Salon crew 3 · Ines Horvat Summitloft · Summitloft · 4011.00
- Quote Salon crew 4 · Hugo Silva Summitloft · Summitloft · 4035.00

### Suppliers · Quote Salon

Table `b0710_supply`.

- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Quote Salon supply 1 · Greta Horvat Summitloft · Summitloft · 3974.00
- Quote Salon supply 2 · Luca Silva Summitloft · Summitloft · 3998.00
- Quote Salon supply 3 · Freya Horvat Summitloft · Summitloft · 4022.00
- Quote Salon supply 4 · Mateo Silva Summitloft · Summitloft · 4046.00

### Diary · Summitloft

Table `b0710_diary`.

- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Quote Salon diary 1 · Clara Horvat Summitloft · Summitloft · 3985.00
- Quote Salon diary 2 · Soren Silva Summitloft · Summitloft · 4009.00
- Quote Salon diary 3 · Petra Horvat Summitloft · Summitloft · 4033.00
- Quote Salon diary 4 · Nolan Silva Summitloft · Summitloft · 4057.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Summitloft Owner | admin@example.com | password | Every book, settings, and users |
| Elena Horvat Summitloft | manager@quote-salon.test | password | Money, crew, and suppliers |
| Jonas Silva Summitloft | staff@quote-salon.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Quote Salon**. The first sample already there is “Quote Salon record 1 · Elena Horvat Summitloft · Summitloft”.
3. The lead checks **Money · Summitloft** and marks what was paid.
4. Crew changes go on **Crew · Amsterdam**. Supplier changes go on **Suppliers · Quote Salon**.
5. The day closes with a line on **Diary · Summitloft**.
6. Settings is where the owner changes the logo, the Netherlands tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Summitloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Summitloft uses it for the desk assistant: draft a reply, summarize **Diary · Summitloft**, or turn a salon and wellness note into a customer message in the language of Netherlands.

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

Summitloft uses it when a EUR document has to print in the script Amsterdam actually uses. An invoice prefix `SUMM-0710`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Quote Salon stay readable in the local script. A post, a knowledge article, or a record title from **Quote Salon** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Summitloft in Amsterdam
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Netherlands and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

