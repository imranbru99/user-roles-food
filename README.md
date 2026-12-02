# Nimbusdesk

User Roles Food at Nimbusdesk is how a Mumbai kitchen opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Nimbusdesk](docs/screenshots/dashboard.svg)

User Roles Food is the restaurant desk Nimbusdesk runs in Mumbai, India. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in INR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Nimbusdesk
- Admin at `/admin` with a dashboard that counts every book in INR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NIMB-0140`
- Three roles: owner, lead, and floor
- Sample rows that name Nimbusdesk and are not the rows of another app
- Chat on the public site
- India profile: INR, GST 18%, timezone Asia/Kolkata, locale en_IN, address 240 Linking Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Nimbusdesk uses User Roles Food to keep the day's work in Mumbai: the main record, the people who pay, the money in INR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NIMB-0140`

This copy is seeded for India (INR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Nimbusdesk only.

## Books

### User Roles Food

Table `b0140_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Course** (`course_name`, string)
- **Bill** (`bill_total`, decimal)
- **Reference** (`reference_code`, string)
- **Owner** (`owner_name`, string)

Sample rows already loaded:

- User Roles Food record 1 · Amina Ali Nimbusdesk · Nimbusdesk · 2700.00
- User Roles Food record 2 · Yusuf Akter Nimbusdesk · Nimbusdesk · 2724.00
- User Roles Food record 3 · Noor Ali Nimbusdesk · Nimbusdesk · 2748.00
- User Roles Food record 4 · Farid Akter Nimbusdesk · Nimbusdesk · 2772.00

### Accounts · User Roles Food

Table `b0140_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Account** (`account_name`, string)
- **Window start** (`window_start`, datetime)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- User Roles Food party 1 · Hana Ali Nimbusdesk · Nimbusdesk · 2711.00
- User Roles Food party 2 · Imran Akter Nimbusdesk · Nimbusdesk · 2735.00
- User Roles Food party 3 · Sadia Ali Nimbusdesk · Nimbusdesk · 2759.00
- User Roles Food party 4 · Rahim Akter Nimbusdesk · Nimbusdesk · 2783.00

### Money · Nimbusdesk

Table `b0140_cash`.

- **Money record** (`money_title`, string)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- User Roles Food cash 1 · Lamia Ali Nimbusdesk · Nimbusdesk · 2722.00
- User Roles Food cash 2 · Kabir Akter Nimbusdesk · Nimbusdesk · 2746.00
- User Roles Food cash 3 · Nusrat Ali Nimbusdesk · Nimbusdesk · 2770.00
- User Roles Food cash 4 · Tariq Akter Nimbusdesk · Nimbusdesk · 2794.00

### Crew · Mumbai

Table `b0140_crew`.

- **Person** (`crew_name`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- User Roles Food crew 1 · Amina Ali Nimbusdesk · Nimbusdesk · 2733.00
- User Roles Food crew 2 · Yusuf Akter Nimbusdesk · Nimbusdesk · 2757.00
- User Roles Food crew 3 · Noor Ali Nimbusdesk · Nimbusdesk · 2781.00
- User Roles Food crew 4 · Farid Akter Nimbusdesk · Nimbusdesk · 2805.00

### Suppliers · User Roles Food

Table `b0140_supply`.

- **Supplier** (`supplier_name`, string)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- User Roles Food supply 1 · Hana Ali Nimbusdesk · Nimbusdesk · 2744.00
- User Roles Food supply 2 · Imran Akter Nimbusdesk · Nimbusdesk · 2768.00
- User Roles Food supply 3 · Sadia Ali Nimbusdesk · Nimbusdesk · 2792.00
- User Roles Food supply 4 · Rahim Akter Nimbusdesk · Nimbusdesk · 2816.00

### Diary · Nimbusdesk

Table `b0140_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Cost impact** (`cost_impact`, decimal)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- User Roles Food diary 1 · Lamia Ali Nimbusdesk · Nimbusdesk · 2755.00
- User Roles Food diary 2 · Kabir Akter Nimbusdesk · Nimbusdesk · 2779.00
- User Roles Food diary 3 · Nusrat Ali Nimbusdesk · Nimbusdesk · 2803.00
- User Roles Food diary 4 · Tariq Akter Nimbusdesk · Nimbusdesk · 2827.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Nimbusdesk Owner | admin@example.com | password | Every book, settings, and users |
| Amina Ali Nimbusdesk | manager@user-roles-food.test | password | Money, crew, and suppliers |
| Yusuf Akter Nimbusdesk | staff@user-roles-food.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **User Roles Food**. The first sample already there is “User Roles Food record 1 · Amina Ali Nimbusdesk · Nimbusdesk”.
3. The lead checks **Money · Nimbusdesk** and marks what was paid.
4. Crew changes go on **Crew · Mumbai**. Supplier changes go on **Suppliers · User Roles Food**.
5. The day closes with a line on **Diary · Nimbusdesk**.
6. Settings is where the owner changes the logo, the India tax, or the INR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Nimbusdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Nimbusdesk uses it for the desk assistant: draft a reply, summarize **Diary · Nimbusdesk**, or turn a restaurant note into a customer message in the language of India.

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

Nimbusdesk uses it when a INR document has to print in the script Mumbai actually uses. An invoice prefix `NIMB-0140`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for User Roles Food stay readable in the local script. A post, a knowledge article, or a record title from **User Roles Food** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Nimbusdesk in Mumbai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in INR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for India and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

