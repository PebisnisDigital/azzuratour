# Azzura Tour & Travel — staging to Hostinger handover

## Before cutover
- Keep Railway staging and production domain separate. No DNS change until approved.
- Confirm Hostinger PHP 8.3+, Composer, MySQL, PDO MySQL, mbstring, DOM, OpenSSL, fileinfo, and ability to set the document root to Laravel public/.
- Back up the entire MySQL database including cms_media (base64 image data), website_settings, affiliate accounts, consultation leads and financial records. Store encrypted, restrict access, and verify restore in a separate database. Never commit backups to Git.
- Export with a MySQL client using a protected credentials file or interactive password prompt, e.g. mysqldump --single-transaction --no-tablespaces --default-character-set=utf8mb4 DATABASE_NAME > azzura-backup.sql . Restore into a new database using mysql DATABASE_NAME < azzura-backup.sql .
- Install composer dependencies using composer install --no-dev --optimize-autoloader. Create writable storage/framework/cache, sessions, views, storage/logs and bootstrap/cache. Copy code and static public/images. Never expose application root or .env.
- Configure APP_ENV=production, APP_DEBUG=false, APP_URL=https://azzuratour.com, DB_CONNECTION=mysql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, SESSION_DRIVER=file, SESSION_SECURE_COOKIE=true, CACHE_STORE=file, AZZURA_ADMIN_EMAIL, AZZURA_ADMIN_PASSWORD. Use an appropriate strong APP_KEY; keep it private. Rotate temporary admin credentials. Use least-privilege DB account. Keep AZZURA_INDEX_PUBLIC=false until approved.
- Restore DB before php artisan migrate --force. Do not migrate:fresh. Use public/.htaccess for Apache routing. PHP built-in server is staging only.
- Verify HTTPS, admin authentication, program CRUD, media upload, affiliate registration and activation, referral attribution, transaction settlement and withdrawals with test records. Confirm no test balances or records enter live accounting.
- Configure regular encrypted backups and retention; verify restore. Confirm terms/privacy, legalities, commissions, refund policy and real payment/transfer process with client.
- Instagram automatic sync requires client-owned supported Meta credentials and permission review; current gallery supports approved manual uploads. YouTube embed needs a public embeddable video ID. No payments sent automatically.
- Only after acceptance and verified restore: change DNS, set APP_URL to final HTTPS domain, enable AZZURA_INDEX_PUBLIC=true, verify robots.txt, sitemap.xml, canonical and social previews. Roll back DNS if required; avoid split writes.
