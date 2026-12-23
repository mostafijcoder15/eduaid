# Eduaid

**Live site:** https://eduaid.net/

Eduaid is a web platform for an education and migration consultancy. It has a public marketing website, a student portal, an expert area, and a full admin CRM for leads, clients, invoices, accounts, and appointments.

Built with **Laravel 5.5** (PHP), MySQL, Blade, and Laravel Mix (Webpack/Sass).

---

## Features

### Public website (`resources/views/site`, `App\Http\Controllers\Site`)
- Home, about, contact, FAQ, blog and news pages
- Courses, course groups, universities and countries
- Migration information pages (skilled migration, business migration, etc.)
- Case studies, gallery, knowledge base and occupation pages
- Experts directory and expert profiles
- "Ask an Agent" question form
- Appointment booking form (offices and counsellors)
- SEO fields per page, sitemap generation

### Student portal (`/webstudent`)
- Separate login and registration for students (`webstudent` guard)
- Packages and plans, ask-an-agent answers
- Document chat with agents (real-time via Pusher / `nahid/talk`)
- Payment with PayPal or Stripe

### Expert area
- Expert login, registration and password reset (`expert` guard)

### Admin CRM (`/crm`, `App\Http\Controllers\Admin`)
- Authentication with roles and permissions (`zizaco/entrust`)
- Leads, lead sources, lead statuses, lead documents and follow-ups
- Clients, documents, document lists and offices
- Appointments and calendar
- Invoices, invoice items, PDF invoice generation (`barryvdh/laravel-dompdf`)
- Accounts: account heads, expenses, journals, currencies, FCA
- Courses, course groups, local universities, countries
- CMS: pages, SEO, blogs, news, sliders, galleries, FAQs, notices, newsletters
- Activity log, notifications, email and mail templates
- File manager and rich text editor (`unisharp/laravel-filemanager`, CKEditor)

### Payments
- PayPal REST API (`paypal/rest-api-sdk-php`)
- Stripe via `cartalyst/stripe-laravel`
- Keys are read from environment variables (see `.env.example`)

### Search and integrations
- Algolia search via Laravel Scout
- Facebook Graph SDK and page feed
- reCAPTCHA (`anhskohbo/no-captcha`)
- SMS gateway (configured in `config/sms.php`)

---

## Tech stack

| Layer | Tools |
|---|---|
| Backend | PHP 7.x, Laravel 5.5 |
| Database | MySQL (19 migrations, plus extra SQL files in `sql/`) |
| Frontend | Blade, Bootstrap, jQuery, Vue, Laravel Mix |
| Auth | Multi-guard (`web`, `webstudent`, `expert`, `webcustomer`, `api`), Entrust roles |
| Payments | PayPal REST SDK, Stripe |
| Search | Algolia (Laravel Scout) |
| Realtime | Pusher, `nahid/talk` chat |
| PDF | dompdf |
| Images | Intervention Image |

PHP 8 is not supported by Laravel 5.5. Use PHP 7.0–7.4 (recommended 7.4) with Composer 1 or 2.

---

## Project structure

```
app/
  Console/Commands/      Custom artisan commands (sitemap)
  Handlers/              File manager config handler
  Helpers/               Global helper functions
  Http/Controllers/
    Admin/               CRM: leads, clients, invoices, accounts, CMS
    Site/                Public website controllers
    Web/                 Shared website modules (courses, blogs, experts...)
    Auth/, WebAuth/      Admin and web user authentication
    WebstudentAuth/      Student authentication
    ExpertAuth/          Expert authentication
    ApiController.php    Public JSON API
    AddMoneyController.php  PayPal and Stripe payments
  Mail/, Notifications/  Mailables and notifications
  Model/                 Eloquent models (Admin/ contains CRM models)
  User.php, Expert.php, Webstudent.php, Webcustomer.php  Auth models
config/                  Laravel and package config
database/migrations/     Database migrations
resources/views/         Blade templates (admin, site, auth, emails)
routes/                  Route files
sql/                     Extra SQL files
```

---

## Auth guards

| Guard | Model | Area |
|---|---|---|
| `web` | `App\User` | Admin CRM (`/crm`) |
| `webstudent` | `App\Webstudent` | Student portal (`/webstudent`) |
| `expert` | `App\Expert` | Expert area |
| `webcustomer` | `App\Webcustomer` | Web customers |
| `api` | `App\User` | Token API |

Admin permissions use roles and permissions from `zizaco/entrust`.

---

## Notes

- The repository tracks `vendor/` and `public/web`. Keep this in mind during updates.
- `app/Http/Controllers/agent_list.php` and `routes/web1.php` are legacy files.
- The `.env` file is ignored by git. Never commit real credentials to `.env.example` or code.
- The live site URL is https://eduaid.net/ (`APP_URL` in `.env`).

---

## License

This project is for the Eduaid platform. All rights reserved.
