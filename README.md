# Helpdesk

A small support desk on Laravel 13. Customers open tickets; a queue worker triages each one (guesses its priority from the text); the scheduler closes tickets nobody has touched for a week. The home page shows the tickets plus live worker, scheduler and queue status, so you can see every moving part working.

## Stack

- PHP 8.4, Laravel 13, Pest 4
- PostgreSQL 16 (app and tests)
- Redis 7 (queue and cache, through `predis`, so no PHP extension is needed)
- Vite + Tailwind CSS 4 for the front end

## Services

`compose.yaml` starts Postgres and Redis with the credentials `.env.example` expects:

```sh
docker compose up -d
```

It creates two databases owned by `helpdesk` (password `helpdesk`): `helpdesk` for the app and `helpdesk_test` for the test suite (`docker/postgres-init.sql`). If you run Postgres another way, create the same role and both databases yourself.

## Setup

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed       # sample tickets; two are queued for triage
npm install
npm run build                    # or keep `npm run dev` running instead
```

## Run

You need four processes:

```sh
php artisan serve                # http://localhost:8000
php artisan queue:work           # triages new tickets
php artisan schedule:work        # runs tickets:close-stale every minute
npm run dev                      # Vite dev server (skip if you ran npm run build)
```

`composer dev` (`php artisan dev`) starts the server, a queue listener, logs and Vite together.

What you should see at http://localhost:8000: five seeded tickets. Until the worker runs, two of them are `new` and "Queue (redis)" shows 2; once it runs they become `triaged` and "Worker" shows the last job time. Within a minute the scheduler closes the 10-day-old ticket and "Scheduler" shows its last run.

## Tests

```sh
php artisan test        # or ./vendor/bin/pest
```

The tests use the `helpdesk_test` Postgres database (see `phpunit.xml`), not SQLite, so Postgres must be running. They fake the queue and don't need Redis.
