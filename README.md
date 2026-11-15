# SproutOps

SproutOps is a multi-tenant Laravel, Inertia, Vue, TypeScript, Tailwind, and shadcn-vue command center for SproutGigs buyers. It uses only the official JSON API at `https://sproutgigs.com/api/`.

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
composer run dev
```

Run the durable webhook, screenshot, and 180-day archival work in a separate process:

```bash
php artisan queue:work --tries=3
```

Use a shared Redis or database cache in production so the global 1.05-second SproutGigs throttle coordinates every web and queue worker. Set `APP_URL` to the public HTTPS origin on port 443 before configuring SproutGigs webhooks or dynamic endpoints.

Connect an account under **SproutGigs Settings**. API secrets, webhook secrets, and Telegram bot tokens are encrypted with the application key. Regenerating a SproutGigs API secret invalidates its predecessor immediately, so update SproutOps atomically.

## Verification

```bash
vendor/bin/pint --format agent
vendor/bin/phpstan analyse
npm run types:check
php artisan test --compact
```
