# Das Kapital Limited website

Website and admin panel for Das Kapital Limited (daskapitalpng.com).
Laravel 13, Livewire 4, Tailwind 4 and Vite.

## Local setup

Requirements: PHP 8.3+, Composer, Node.js 20.19+ or 22.12+ (required by Vite 8).

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed     # seeds services, industries, settings and sample insights; no users
php artisan admin:create       # prompts for name, email and password
npm install
composer run dev               # app server and Vite
```

The admin panel is at `/admin`.

Run the tests with `php artisan test`. They use an in-memory SQLite database (see `phpunit.xml`), never the database in `.env`.

## Production checklist

Work through this on every new server, and check it again before each launch.

### Environment (`.env`)

Start from the commented production block at the end of `.env.example`.

- [ ] `APP_NAME="Das Kapital Limited"`
- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`. Leaving it `true` shows stack traces and environment values to visitors.
- [ ] `APP_URL=https://daskapitalpng.com`. Canonical tags and the sitemap use this host.
- [ ] `APP_KEY` generated with `php artisan key:generate`, and kept the same between deploys.
- [ ] `LOG_LEVEL=warning`. `LOG_STACK=daily` is recommended so logs rotate.
- [ ] Database credentials set (`DB_CONNECTION=mysql` and the rest).
- [ ] Mail: `MAIL_MAILER=smtp` (or a mail API), with `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME` and `MAIL_PASSWORD` set. `MAIL_FROM_ADDRESS` must be an address on daskapitalpng.com, with SPF and DKIM records for the domain. With the default `log` mailer, enquiries are saved but never emailed.
- [ ] Queue: use `QUEUE_CONNECTION=database` plus a queue worker (see below) if the host supports it. Otherwise use `QUEUE_CONNECTION=sync`. With `sync`, enquiry mail is sent during the visitor's request. Either way, if the mail fails the enquiry stays saved, the failure is logged and the visitor still sees the success message.
- [ ] `TRUSTED_PROXIES`: leave it empty unless the site sits behind Cloudflare or a load balancer. Then set it to the proxy IPs or ranges, or to `*` if the server only accepts traffic from the proxy. Without it, every visitor behind the proxy shares one IP and the enquiry rate limit (5 per 5 minutes) blocks them all.

### Deploy steps

```sh
composer install --no-dev --optimize-autoloader
php artisan migrate --force
npm ci
npm run build          # public/build is not in git; the site has no CSS or JS without this step
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart   # only with QUEUE_CONNECTION=database, so the worker loads the new code
```

- [ ] `storage/` and `bootstrap/cache/` are writable by the web server user.
- [ ] The web server's document root is `public/`.
- [ ] HTTPS is on, and `www.daskapitalpng.com` redirects to `https://daskapitalpng.com`.
- [ ] Google Analytics: add privacy wording when GA is installed.

### Admin account

- [ ] On a new database, run `php artisan admin:create` and enter the admin's name, email and a strong password (at least 12 characters). The seeder does not create users.
- [ ] On a database seeded before this change, the old admin `admin@kapitalpng.com` still has the password that was committed to git. Delete it, then create a new admin:

  ```sh
  php artisan tinker --execute="App\Models\User::where('email', 'admin@kapitalpng.com')->delete();"
  php artisan admin:create
  ```

### Queue worker (only with `QUEUE_CONNECTION=database`)

The worker sends queued enquiry mail and retries it up to 3 times. It must run all the time. Example Supervisor config (`/etc/supervisor/conf.d/kapital-worker.conf`):

```ini
[program:kapital-worker]
command=php /path/to/site/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
user=www-data
autostart=true
autorestart=true
stopwaitsecs=3600
redirect_stderr=true
stdout_logfile=/path/to/site/storage/logs/worker.log
```

If the host cannot run a long-lived process, use `QUEUE_CONNECTION=sync` instead.

- [ ] Worker running (`supervisorctl status kapital-worker`), or `QUEUE_CONNECTION=sync` set.
- [ ] Check `php artisan queue:failed` and `storage/logs` for failed enquiry mail after launch.
