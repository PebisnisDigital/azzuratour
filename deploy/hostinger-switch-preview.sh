#!/usr/bin/env bash
# Only updates the already protected temporary Azzura preview.
# No schema migration or production cutover is authorized by this script.
set -euo pipefail
umask 077
sha="${1:?missing release SHA}"
[[ "$sha" =~ ^[a-f0-9]{40}$ ]]
site="$HOME/domains/rainy-lavenderblush-gazelle-28.hostingersite.com"
root="$site/azzura-private"
pub="$site/public_html"
app="$root/releases/$sha"
test -d "$pub" && test ! -L "$pub"
test -d "$app" && test ! -L "$app"
test -f "$root/preview-password" && test ! -L "$root/preview-password"
test -f "$pub/index.php" && test ! -L "$pub/index.php"
grep -Fq 'Private preview' "$pub/index.php"
grep -Fq 'Preview read-only:' "$pub/index.php"
old_sha="$(php -r '$s=file_get_contents($argv[1]); if(preg_match("~releases/([a-f0-9]{40})~",$s,$m)) echo $m[1];' "$pub/index.php")"
[[ "$old_sha" =~ ^[a-f0-9]{40}$ && "$old_sha" != "$sha" ]] || { echo 'STOP: unexpected active release or already active'; exit 2; }
old_app="$root/releases/$old_sha"
test -f "$old_app/.env" && test ! -L "$old_app/.env"
test ! -e "$app/.env" && test ! -L "$app/.env"
grep -Fxq 'AZZURA_INDEX_PUBLIC="false"' "$old_app/.env"
grep -Fxq 'APP_URL="https://rainy-lavenderblush-gazelle-28.hostingersite.com"' "$old_app/.env"
cp "$old_app/.env" "$app/.env"
chmod 600 "$app/.env"
cd "$app"
mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
work="$(mktemp -d "$root/.switch-XXXXXX")"
rollback=0
cleanup() {
  result=$?
  trap - EXIT
  if [[ "$rollback" == 1 ]]; then
    echo 'Deployment check failed; restoring previous preview files'
    rsync -a --delete --exclude='.well-known/' "$work/original/" "$pub/" || echo 'STOP: public rollback needs operator review'
  fi
  rm -rf "$work"
  exit "$result"
}
trap cleanup EXIT
php artisan migrate:status > "$work/migrations"
if grep -qi Pending "$work/migrations"; then echo 'STOP: pending migrations require backup and explicit schema approval; current preview unchanged'; exit 3; fi
php artisan view:cache
test -s public/assets/article-editor.js && test -f public/.htaccess
if find public -type l -print -quit | grep -q .; then echo 'STOP: symlink in public release'; exit 4; fi
# Retain the proven preview guard and only replace its release identifier.
sed "s/$old_sha/$sha/g" "$pub/index.php" > "$work/index.php"
grep -Fq "$sha" "$work/index.php"
php -l "$work/index.php"
mkdir "$work/original"
rsync -a --exclude='.well-known/' "$pub/" "$work/original/"
rollback=1
rsync -a --chmod=D755,F644 --delete --exclude='/.well-known/' --exclude='/index.php' --exclude='/.htaccess' "$app/public/" "$pub/"
install -m 644 "$work/index.php" "$pub/.azzura-index-$sha"
mv -f "$pub/.azzura-index-$sha" "$pub/index.php"
url=https://rainy-lavenderblush-gazelle-28.hostingersite.com
code="$(curl -sS --max-time 20 -o /dev/null -w '%{http_code}' "$url/")"
[[ "$code" == 401 ]]
printf 'user = "azzura-preview:%s"\n' "$(cat "$root/preview-password")" > "$work/curl-config"
for path in / /program /artikel /admin/login /up; do
  code="$(curl -sS --config "$work/curl-config" --max-time 25 -D "$work/headers" -o "$work/body" -w '%{http_code}' "$url$path")"
  [[ "$code" == 200 ]] || { echo "STOP: $path HTTP $code"; exit 5; }
  grep -qi '^X-Robots-Tag:.*noindex' "$work/headers"
  echo "PASS: $path HTTP 200, noindex"
done
for path in /.env /composer.json /vendor/autoload.php /azzura-private/preview-password; do
  code="$(curl -sS --config "$work/curl-config" --max-time 20 -o /dev/null -w '%{http_code}' "$url$path")"
  [[ "$code" == 403 || "$code" == 404 ]] || { echo 'STOP: unexpected sensitive path response'; exit 6; }
done
code="$(curl -sS --config "$work/curl-config" --max-time 20 -X POST -o /dev/null -w '%{http_code}' "$url/admin/checkout")"
[[ "$code" == 403 ]]
rollback=0
echo "PASS: protected preview updated to $sha; previous private release retained; database migration not run"
