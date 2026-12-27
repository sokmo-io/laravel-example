# Laravel example for Sokmo

A small Laravel app to deploy first with [Sokmo](https://sokmo.io). It shows one page that says whether HTTPS and the database work. When this app is live, your server is ready for your own app.

## Deploy it

1. Choose **Use this template** → **Create a new repository**.
2. In Sokmo, open **Connections** → **GitHub** and allow the new repository.
3. Choose **Create a site** and pick the repository. Every field has a suggestion.
4. Choose **Deploy now** once. After that, a push to `main` goes live by itself.

The guide [Your first site](https://sokmo.io/docs/first-deploy) shows each step.

## Change it

Write another headline in `resources/views/home.blade.php`, commit and push. Reload the page once the deploy is done.

## What is in it

| | |
|---|---|
| `resources/views/home.blade.php`, `public/home.css` | The page. No frontend build |
| `database/migrations/` | Laravel's tables, and one with the greeting that the page shows |
| `/up` | The health check that Sokmo asks after each deploy |
| `bootstrap/app.php` | Trusts the web server on the same machine, so Laravel sees HTTPS |
| `.github/workflows/sokmo.yml` | Builds the app on GitHub for Sokmo |

It works with PHP 8.3 and later, and with MySQL, MariaDB, PostgreSQL or SQLite.

## On your computer

```bash
composer setup
composer dev
```

## License

MIT. It starts from the [Laravel](https://laravel.com) application skeleton, which has the same license.
