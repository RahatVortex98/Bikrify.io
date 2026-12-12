# Deploying to cPanel

Pushing to `main` runs the tests. If they pass and deployment is switched on, GitHub Actions
builds the site and uploads it over SSH.

## Once, in cPanel

1. **SSH access** must be available on the hosting plan.
2. **PHP 8.4.1 or newer** (MultiPHP Manager). `composer.lock` requires it.
3. Create a MySQL database and user.
4. Create the app folder (for example `/home/USER/bikrify`), outside `public_html`.
5. Point the domain's **document root** to `bikrify/public`.
6. Create `bikrify/.env` on the server from `.env.example`, with `APP_ENV=production`,
   `APP_DEBUG=false`, `APP_URL=https://bikrify.xyz`, `SESSION_SECURE_COOKIE=true`, the database
   and mail settings, `ADMIN_PASSWORD`, and an `APP_KEY` (`php artisan key:generate --show`).
7. Make a deploy key on your computer (`ssh-keygen -t ed25519 -f bikrify_deploy`, no passphrase).
   Import the `.pub` file in cPanel > SSH Access and authorise it. Never commit the private key.

## In GitHub > Settings > Secrets and variables > Actions

| Secret | Value |
|---|---|
| `SSH_HOST` | server host name |
| `SSH_PORT` | SSH port (often not 22 on shared hosting) |
| `SSH_USER` | cPanel user name |
| `SSH_KEY` | contents of the private key file |
| `SSH_KNOWN_HOSTS` | output of `ssh-keyscan -p PORT HOST`; compare the fingerprint with your host's |
| `DEPLOY_PATH` | `/home/USER/bikrify` |

| Variable | Value |
|---|---|
| `DEPLOY_ENABLED` | `true` when everything above is ready |
| `PHP_BIN` | only if `php` on the server is older, e.g. `/opt/cpanel/ea-php84/root/usr/bin/php` |

## After the first deploy

Run once in the app folder: `php artisan db:seed --force` and `php artisan storage:link`.

Add cron jobs in cPanel (use the same PHP path):

    * * * * * cd /home/USER/bikrify && php artisan schedule:run >> /dev/null 2>&1
    * * * * * cd /home/USER/bikrify && php artisan queue:work --stop-when-empty --max-time=55 >> /dev/null 2>&1

The first line runs the daily billing tasks in `routes/console.php`; the second sends the demo
request and invitation emails.

## Notes

- Back up the database before a release that changes it.
- Files you delete from the repository stay on the server until removed by hand.
- If a deploy fails after the upload starts, the site stays in maintenance mode. Fix and re-run,
  or run `php artisan up` on the server.
