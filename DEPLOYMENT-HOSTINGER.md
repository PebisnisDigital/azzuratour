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

## Affiliate financial safeguards
- Referral codes are immutable after creation. Magic links expire after 24 hours, are single-use, and replace the active account session.
- A transaction-duration lock is explicitly released on settlement or cancellation. A subsequent refund retains the original booking attribution but does not reopen the released lock.
- Verify concurrent payout and refund regression tests in the isolated audit branch before deploying. Transfer and refund remain manual; no automatic bank integration.
- Confirm cookie/privacy policy with the client. Test backup restore, supported PHP runtime, and admin access on Hostinger before changing DNS.

## SEO cutover verification
- Keep staging AZZURA_INDEX_PUBLIC=false. The audit runs simulated production with APP_URL=https://azzuratour.com only against isolated test data. Never index staging to test SEO.
- Verify final sitemap URLs return 200 and their canonical and robots metadata agree. Check social previews and submit sitemap via client-owned Google Search Console after domain ownership verification. Inspect actual mobile performance and indexing after launch. Do not promise rankings.

## Migration rehearsal and go/no-go
- CI rehearsal uses isolated synthetic records only; a successful result is not evidence of an actual Railway backup or Hostinger compatibility.
- Preserve the existing stable APP_KEY securely for data that depends on encryption; plan any rotation separately. Never share keys in chat or Git. Confirm exact source and target database versions/collation, PHP extensions and composer platform requirements on Hostinger.
- Freeze operational writes during final export/cutover; confirm restored counts, financial balances, media, links and policies. Keep one writable system only; rollback must reconcile any writes since cutover before switching back.
- CMS acceptance: public package CRUD is not currently implemented; client must confirm article-only CMS scope or approve a separate revision. Do not claim automatic Instagram sync or real payment integration.
- Actual encrypted production backup and restore verification, client UAT sign-off, Hostinger access/configuration, and approved DNS change are still go/no-go gates.
