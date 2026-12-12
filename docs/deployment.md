# Deploying to cPanel

Pushing to `main` runs the tests. The production host is connected to GitHub through cPanel
Git Version Control because the hosting firewall blocks GitHub-hosted runner IPs on SSH.
The cPanel deployment task builds the release and updates the application safely.

## Once, in cPanel

1. **SSH access** must be available on the hosting plan. For Bikrify, the SSH host is
   `srv.cloudswebserver.com` on port `2977`.
2. **PHP 8.4.1 or newer** (MultiPHP Manager). `composer.lock` requires it.
3. Create a MySQL database and user.
4. The production app folder is `/home/techstringit/bikrify.xyz`, outside `public_html`.
5. Point the domain's **document root** to `bikrify/public`.
6. Create `bikrify/.env` on the server from `.env.example`, with `APP_ENV=production`,
   `APP_DEBUG=false`, `APP_URL=https://bikrify.xyz`, `SESSION_SECURE_COOKIE=true`, the database
   and mail settings, `ADMIN_PASSWORD`, and an `APP_KEY` (`php artisan key:generate --show`).
7. Make a deploy key on your computer (`ssh-keygen -t ed25519 -f bikrify_deploy`, no passphrase).
   Import the `.pub` file in cPanel > SSH Access and authorise it. Never commit the private key.

## In GitHub > Settings > Secrets and variables > Actions

| Secret | Value |
|---|---|
| `SSH_HOST` | `srv.cloudswebserver.com` |
| `SSH_PORT` | `2977` |
| `SSH_USER` | `techstringit` |
| `SSH_KEY` | contents of the private key file |
| `SSH_KNOWN_HOSTS` | output of `ssh-keyscan -p 2977 srv.cloudswebserver.com`; compare the fingerprint with your host's |
| `DEPLOY_PATH` | `/home/techstringit/bikrify.xyz` |

| Variable | Value |
|---|---|
| `DEPLOY_ENABLED` | reserved for the SSH workflow |
| `DEPLOY_SSH_ENABLED` | `true` only after the host allows GitHub runner IPs |
| `PHP_BIN` | `/opt/alt/php84/usr/bin/php` |

## cPanel Git Version Control deployment

The repository is registered in cPanel as `Bikrify production` at
`/home/techstringit/repositories/Bikrify.io`. To deploy a new commit:

1. Open cPanel > Git Version Control > Manage `Bikrify production`.
2. Select **Pull or Deploy**, click **Update from Remote**, and wait for the pull to finish.
3. Click **Deploy HEAD Commit**. The repository's `.cpanel.yml` runs the safe release script.

The script preserves the production `.env`, storage, and hosting-level files. It installs
production Composer dependencies, builds Vite assets, runs additive migrations, refreshes
Laravel caches, restarts the queue workers, and brings the site out of maintenance mode even
if a deployment command fails.

## After the first deploy

Run once in the app folder: `/opt/alt/php84/usr/bin/php artisan db:seed --force` and
`/opt/alt/php84/usr/bin/php artisan storage:link`.

Add cron jobs in cPanel (use the same PHP path):

    * * * * * /bin/flock -n /home/techstringit/bikrify-deploy/queue.lock /opt/alt/php84/usr/bin/php /home/techstringit/bikrify.xyz/artisan queue:work --stop-when-empty --max-time=50 --timeout=45 --tries=3 >> /home/techstringit/bikrify-deploy/queue.log 2>&1
    * * * * * /bin/flock -n /home/techstringit/bikrify-deploy/schedule.lock /opt/alt/php84/usr/bin/php /home/techstringit/bikrify.xyz/artisan schedule:run >> /home/techstringit/bikrify-deploy/schedule.log 2>&1

The first line runs the daily billing tasks in `routes/console.php`; the second sends the demo
request and invitation emails.

## Notes

- Back up the database before a release that changes it.
- Files you delete from the repository stay on the server until removed by hand. The release
  upload intentionally preserves the server `.env`, storage, and hosting-level files.
- If a deploy fails after the upload starts, the site stays in maintenance mode. Fix and re-run,
  or run `php artisan up` on the server.
