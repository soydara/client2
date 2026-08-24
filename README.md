# client2

Independent Laravel 13 editorial frontend for Client 2. Editors use the central [Core Website portal](https://github.com/soydara/core_website), while this repository owns Client 2's newspaper-inspired presentation source.

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve --host=127.0.0.1 --port=8102
```

Keep the central portal/API running at `http://localhost:8000`. Open this site at `http://localhost:8102`.

```dotenv
CMS_API_URL=http://localhost:8000/api/v1
CMS_SITE_DOMAIN=client2.com
```

Only published content is rendered. Successful API responses are cached briefly with a bounded stale fallback.

## Quality checks

```bash
php artisan test
vendor/bin/pint --test
composer audit --locked
```

Production must use HTTPS, `APP_DEBUG=false`, and a unique `APP_KEY`. Never commit `.env`.
