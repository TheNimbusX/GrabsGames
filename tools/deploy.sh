#!/usr/bin/env bash
# Deploy the site to the VPS from this computer (Git Bash).
#   bash tools/deploy.sh            build Nuxt here, upload backend (git HEAD) and the build, migrate, restart
#   bash tools/deploy.sh --media    also upload backend/storage/app/public (game art, videos, press kits)
#   bash tools/deploy.sh --setup    first run: server configs (nginx, php-fpm pool, systemd), .env, database
# Only committed backend code is deployed (git archive HEAD); commit before deploying.
set -euo pipefail

HOST="${DEPLOY_HOST:-grabsgames}"          # ssh alias from ~/.ssh/config
APP=/var/www/grabsgames
SITE_URL="${SITE_URL:-https://grabsgames.fun}"
MEDIA=0
SETUP=0
for arg in "$@"; do
  case "$arg" in
    --media) MEDIA=1 ;;
    --setup) SETUP=1; MEDIA=1 ;;
    *) echo "unknown option $arg"; exit 1 ;;
  esac
done

cd "$(dirname "$0")/.."

echo "== build frontend"
(cd frontend && NUXT_PUBLIC_SITE_URL="$SITE_URL" NUXT_API_ORIGIN=http://127.0.0.1:8080 npx nuxi build >/dev/null)

if [ "$SETUP" = 1 ]; then
  echo "== server configs"
  scp -q deploy/nginx-grabsgames.conf "$HOST":/etc/nginx/sites-available/grabsgames
  scp -q deploy/php-fpm-grabsgames.conf "$HOST":/etc/php/8.5/fpm/pool.d/grabsgames.conf
  scp -q deploy/grabsgames-web.service deploy/grabsgames-queue.service deploy/grabsgames-geo.service deploy/grabsgames-geo.timer "$HOST":/etc/systemd/system/
  scp -q deploy/env.production "$HOST":/tmp/grabsgames.env
  ssh "$HOST" "ln -sf /etc/nginx/sites-available/grabsgames /etc/nginx/sites-enabled/grabsgames \
    && rm -f /etc/nginx/sites-enabled/default && systemctl daemon-reload \
    && systemctl enable grabsgames-web grabsgames-queue grabsgames-geo.timer >/dev/null 2>&1 && systemctl restart php8.5-fpm"
fi

echo "== upload backend"
git archive --format=tar HEAD backend | ssh "$HOST" "tar -x -C $APP --no-same-owner"

echo "== upload frontend build"
tar -C frontend -cf - .output | ssh "$HOST" "set -e; cd $APP/frontend; rm -rf .output.new; mkdir .output.new; \
  tar -x -C .output.new --strip-components=1 --no-same-owner; rm -rf .output.old; \
  if [ -d .output ]; then mv .output .output.old; fi; mv .output.new .output"

if [ "$MEDIA" = 1 ]; then
  echo "== upload media"
  tar -C backend/storage/app/public --exclude=.gitignore --exclude=_cache -cf - . | ssh "$HOST" \
    "mkdir -p $APP/backend/storage/app/public && tar -x -C $APP/backend/storage/app/public --no-same-owner"
fi

echo "== finish on the server"
ssh "$HOST" SETUP="$SETUP" APP="$APP" 'bash -s' <<'REMOTE'
set -euo pipefail
cd "$APP/backend"
if [ "$SETUP" = 1 ] && [ ! -f .env ]; then
  mv /tmp/grabsgames.env .env
fi
rm -f /tmp/grabsgames.env
touch database/database.sqlite
chown -R grabs:grabs "$APP"
as_site() { sudo -u grabs -H "$@"; }
as_site composer install --no-dev --optimize-autoloader --no-interaction --quiet
grep -q '^APP_KEY=base64' .env || as_site php artisan key:generate --force
as_site php artisan migrate --force
if [ "$SETUP" = 1 ]; then as_site php artisan db:seed --force; fi
as_site php artisan filament:assets >/dev/null
as_site php artisan optimize >/dev/null
as_site php artisan filament:optimize >/dev/null || true
systemctl reload php8.5-fpm
systemctl restart grabsgames-web grabsgames-queue
nginx -t -q && systemctl reload nginx
echo "deployed"
REMOTE
