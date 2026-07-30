# PayTrack — Deployment Notes

## Manual steps required on cPanel/server

### 1. Document root
Set the cPanel domain's document root to: `/public_html/paytrack/public`
NOT: `/public_html/paytrack/`

### 2. PHP version
Set to PHP 8.2+ in cPanel's PHP Selector (MultiPHP Manager).

### 3. php.ini values to set in cPanel's PHP Options:
```ini
upload_max_filesize = 25M
post_max_size = 30M
max_execution_time = 120
memory_limit = 256M
```

### 4. MySQL database
Create database and user in cPanel MySQL Databases panel.
Update `.env` with production credentials.

### 5. Compile assets and deployment commands:
Run locally (or on server via SSH):
```bash
npm run build
```
*(Note: `public/build` is in `.gitignore`. If deploying without SSH node/npm, build locally and upload the `public/build` directory to server's `public/`).*

Ensure `public/hot` file is NOT present on production server.

After uploading files to server, run via SSH or cPanel Terminal:
```bash
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan app:production-optimize
php artisan config:clear # (if switching between dev/prod)
```

### 6. File permissions (via SSH or cPanel File Manager):
```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

### 7. Backups (set up in cPanel Cron Jobs):
Daily MySQL backup:
```bash
mysqldump -u dbuser -pdbpassword paytrack > /home/username/backups/paytrack_$(date +%Y%m%d).sql
```

Daily storage backup:
```bash
tar -czf /home/username/backups/storage_$(date +%Y%m%d).tar.gz storage/app/
```

### 8. Mail (production)
Switch `MAIL_*` in `.env` to Brevo or Mailgun credentials.
Verify sender domain/email with chosen provider before going live.

### 9. Test before announcing go-live:
- [ ] Login works
- [ ] Employee invite email arrives in real Gmail inbox
- [ ] Invite link works and sets password correctly
- [ ] Payroll run generates PDFs correctly
- [ ] Task file upload and download work
- [ ] Cross-company data isolation confirmed

## .env values that MUST be changed for production:
> **WARNING:** The current `.env` contains development defaults! Do NOT use these in production.

- `APP_ENV=production`
- `APP_DEBUG=false` (CRITICAL — if true in production, error messages expose DB structure, file paths, credentials to anyone)
- `APP_URL=https://yourdomain.com`
- `APP_KEY=` (must be set, run `php artisan key:generate` if missing)
- All `DB_*` values (must be production DB, not local)
- All `MAIL_*` values (must be real provider, not Mailtrap or log)
