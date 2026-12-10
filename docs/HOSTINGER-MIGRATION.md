# Azzura Tour — production migration runbook
Version: 10 December 2026. Target: client-owned Hostinger. Status: prepared; no live migration performed.

## Gate 1 — access and backup
- Confirm hosting plan, final domain, SSH/Composer 2, PHP 8.3 (production image version; composer requires ^8.2), MySQL/MariaDB compatibility, mbstring, DOM, PDO MySQL, OpenSSL, fileinfo and standard Laravel requirements. Verify the PHP CLI and web PHP versions. Confirm database quota, upload limits and SSL.
- Current Railway MySQL has no recorded native backups; native manual/scheduled backup requires Pro. Use a secure logical export from an authorized private database connection (Railway SSH/private execution or approved temporary restricted connection), not a public web endpoint. Do not expose MySQL simply to obtain a dump. Do not commit dumps or secrets to GitHub.
- Export the complete database including schema, data, migrations and cms_media; use a consistent InnoDB snapshot with MySQL client tools (mysqldump --single-transaction --quick --no-tablespaces --set-gtid-purged=OFF --hex-blob, using secure authentication; check tool/server compatibility). Encrypt backup immediately, record SHA-256, store separately under client-controlled access, and test restoring to a disposable DB before cutover. Avoid password in command arguments/history and avoid shared downloads.
- Preserve the exact existing APP_KEY via secure transfer (required for encrypted settings); preserve needed admin bootstrap and Google credentials without pasting or logging them. Never generate a replacement key during migration. Keep recovery keys separately protected.
- Inventory source revision, files and static public assets, encrypted settings and data counts. CMS uploads are stored in cms_media, not an attached app volume. The DB contains personal/financial data.

## Gate 2 — build and deploy a private preview
1. Check out the approved commit; run npm install --no-audit --no-fund and npm run build:editor, include public/assets/article-editor.js. Run scripts/build-share-thumbnail.sh in build environment with ImageMagick/fonts. Verify generated thumbnail.
2. Install production PHP dependencies from composer.lock: composer2 install --no-dev --no-interaction --prefer-dist --optimize-autoloader (or Composer 2 command supported by host). Run composer check-platform-reqs --no-dev. Do not run composer update.
3. Keep app, vendor, .env and storage outside public document root; expose ONLY Laravel public/ (or host-specific mapping with public/index.php paths adjusted). Preserve rewrite rules. Deny directory listings. Test that /.env, /composer.json, /storage/logs and /vendor cannot be accessed. Set secure ownership and writable storage/framework and bootstrap/cache; no world-writable permissions.
4. Create empty isolated target DB; restore encrypted backup after secure decryption in private storage. Check table counts and migration history. Run php artisan migrate --force only against verified destination after backup. Do not run migrate:fresh, db:wipe, or reset. Run php artisan view:cache. Avoid config:cache in this version because several runtime classes call env() directly. Use the host's supported PHP web server, not php -S.
5. Set environment with APP_ENV=production, APP_DEBUG=false, APP_URL=https://<approved-domain>, stable APP_KEY, DB_CONNECTION=mysql, actual DB_HOST/PORT/DATABASE/USERNAME/PASSWORD, SESSION_DRIVER=file, CACHE_STORE=file, SESSION_SECURE_COOKIE=true, appropriate LOG_CHANNEL. Keep AZZURA_INDEX_PUBLIC=false until signoff. Preserve needed AZZURA_ADMIN_EMAIL/PASSWORD bootstrap settings securely; evaluate legacy account retirement only after named Superadmins verified. No secrets in repository.
6. Set PHP upload_max_filesize >=3M and post_max_size greater than upload size (current image uses 3M/5M). Verify limits with actual upload tests. Confirm persistent storage for sessions, cache and logs. Ensure maintenance/retention jobs as applicable.

## Gate 3 — acceptance before DNS
- Verify homepage, packages, images, article listing, article preview/publication, editor images, SEO settings, admin roles, Duta access, WhatsApp links, cookie consent and Analytics; test without contacting real customers.
- Use disposable database for checkout, DP, duplicate payment reference, full settlement, affiliate lock, withdrawal approval, refund and reconciliation. Verify historical row counts for jamaah_transactions, jamaah_payment_entries, affiliate_accounts, commission_withdrawals, cms_items, cms_media and admin accounts against snapshot. Verify media and decryption. Do not send actual transfers.
- Compare title/meta/OG/canonical and sitemap with expected final domain; private pages remain protected/noindex. Verify HTTPS and session cookies. Record evidence and client acceptance.
- Reconfigure Google OAuth redirect URI to the final site's /admin/seo-integrations/callback, confirm Search Console property and PageSpeed API settings. Do not activate indexing until real domain is verified, client approves, and public pages pass. Test real Google integration; data may arrive later.

## Gate 4 — cutover and rollback
- Agree maintenance window, stop writes on source (including admin/affiliate transactions), take final consistent dump, restore into verified target, validate counts and ledger reconciliation. Preserve source untouched as rollback reference.
- Switch DNS after target signoff; verify HTTPS, public/admin/affiliate and redirects. Prevent split-brain: only one database accepts writes. If rollback required after target writes, reconcile/migrate those writes before enabling old source; do not blindly restore stale snapshots.
- With approval, enable AZZURA_INDEX_PUBLIC=true on final domain; verify /robots.txt and /sitemap.xml, submit sitemap via Search Console. Keep Railway temporary URL noindex or retire after confirmed cutover.
- Enable scheduled backups at target, restrict access, define retention (proposed daily + weekly), and rehearse restoration. Remove temporary unencrypted files securely. Do not cancel Railway until client approves the cutover and rollback period ends.

## Outstanding
Actual logical export, restore test, Hostinger access/plan, domain, Google API test, DNS cutover and client UAT are pending. This is a procedure, not proof that migration or backup has happened.

Reference: https://www.hostinger.com/support/5792078-how-to-use-composer-at-hostinger/ ; https://www.hostinger.com/support/1884234-how-to-upload-backups-at-hostinger/ ; https://www.hostinger.com/support/4536306-how-to-import-a-database-over-ssh-in-hostinger/
