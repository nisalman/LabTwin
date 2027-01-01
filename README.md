# LabTwin

Finds laboratory instruments by their label. Scan the barcode to see the building, room and place an instrument belongs to, and record it when you move it.

Built with Laravel 13, Vue 3, Inertia 3, Tailwind CSS 4 and Material 3.

## Setup

Needs PHP 8.3 or newer, Composer and Node 22.

```bash
composer setup
```

```bash
php artisan migrate:fresh --seed
```

The second command is optional. It **erases the database** and adds sample data with two accounts, `admin@example.org` and `user@example.org`, both with the password `password`.

Start the server and Vite together:

```bash
composer dev
```

`.env.example` uses SQLite. For MySQL or MariaDB, set the `DB_` values in `.env`.

## Who can do what

| | Guest | User, Manager | Admin |
|---|---|---|---|
| Search, view and move instruments, print labels | yes | yes | yes |
| Add, edit and delete instruments and locations | | yes | yes |
| Manage users, imprint and backups | | | yes |

Give an existing account the admin role:

```bash
php artisan user:make-admin name@example.org
```

## Deploy

`vendor/`, `node_modules/` and `public/build/` are not in the repository. Build them on the server or in your pipeline:

```bash
php artisan route:clear
```

```bash
composer install --no-dev --optimize-autoloader
```

```bash
npm ci && npm run build
```

```bash
php artisan migrate --force && php artisan optimize
```

`composer install` has to run before `npm run build`, because the build reads the Laravel routes.

### Upgrading from the Laravel 9 version

1. Back up the database and `public/uploads`.
2. Check that the server runs PHP 8.3 or newer.
3. Keep your `.env`. The old one works; `CACHE_DRIVER` is now called `CACHE_STORE`.
4. Deploy as above. The migrations only add columns.
5. Make sure at least one account is an admin, see above.

Old addresses such as `/find/12` redirect to the new ones.

## Backups

Admins create and download database backups on the Backups page. From the command line:

```bash
php artisan backup:database
```

Files are saved in `storage/app/backups`. MySQL and MariaDB need `mysqldump` on the server. Photos in `public/uploads` are not included.

## Development

```bash
composer check
```

This runs the code style check, static analysis, the tests and the TypeScript check.

- **Pages** are in `resources/js/pages`, one Vue file per page. Shared controls start with `Ui` in `resources/js/components`, charts are in `components/charts`.
- **Colours** are in `resources/css/theme.css`, each with a light and a dark value. Every building gets one of the six accents and keeps it on all pages. Type, radius and shadows are in `resources/css/app.css`.
- **Links to the backend** use functions generated from the routes, for example `show.url(id)` from `@/routes/instruments`.
- **Icons** are [Phosphor](https://phosphoricons.com) icons, listed in `resources/js/lib/icons.ts`.
