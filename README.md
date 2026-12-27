# Inventory management system

A Laravel / Vue warehouse demo with a persistent relational stock register.

## Features
- Unique SKU registration
- Positive and negative stock movements
- Atomic conditional stock adjustment with movement log
- Low-stock display, search and movement history

## Project structure
- `routes/api.php` — validated API and stock transaction
- `database/migrations` — database schema
- `frontend/src/App.vue` — Vue UI
- `tests/Feature` — API tests

## Local setup and verification

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
# In a second terminal:
cd frontend
npm install
npm run dev
# Backend tests from the root:
composer test
```

## Quality and scope

The CI workflow executes the included tests on pushes and pull requests. See the Actions tab for actual run results. This is an AI-assisted original portfolio demonstration or learning project; it uses synthetic data and does not claim production deployment.

The public API is a local training demo without authentication. Do not expose it publicly as a production inventory service.
