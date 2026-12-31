# Andie Portfolio

A Laravel and Vue portfolio for software projects, graphic design, and IT support work.

## Stack

- Laravel 13
- Vue 3
- Vite
- Tailwind CSS

## Run locally

Requirements: PHP 8.3+, Composer, and Node.js.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm ci
npm run build
php artisan serve
```

Configure `CONTACT_TO_EMAIL` and the `MAIL_*` values in `.env` to enable contact-form email. For Gmail, use a Google App Password. Never commit `.env`.

## Deploy to Vercel

This Laravel app uses Vercel's beta Container Runtime through `Dockerfile.vercel`. Import this repository into Vercel and set the production environment variables in the Vercel project settings:

- `APP_KEY` — generate privately with `php artisan key:generate --show`
- `APP_URL` — the deployed HTTPS URL
- `MAIL_MAILER=smtp`
- `MAIL_SCHEME=smtp`
- `MAIL_HOST=smtp.gmail.com`
- `MAIL_PORT=587`
- `MAIL_USERNAME` and `MAIL_FROM_ADDRESS` — the sending Gmail address
- `MAIL_PASSWORD` — a Google App Password; keep it secret
- `CONTACT_TO_EMAIL` — the inbox that receives messages

The container config uses cookie sessions, file cache, synchronous queues, and temporary storage so this portfolio does not require a database. Test the contact form after deployment; the hosting environment may have different SMTP network rules.
