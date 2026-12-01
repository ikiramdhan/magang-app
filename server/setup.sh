#!/usr/bin/env bash
# Setup awal di server: bash server/setup.sh DB_NAME DB_USER DB_PASS
set -e
APP="$(cd "$(dirname "$0")/.." && pwd)"
cd "$APP"
# docroot subdomain: public_html/magang -> magang-app/public (app tetap di luar public_html)
LINK="$HOME/domains/kobennews.id/public_html/magang"
[ -L "$LINK" ] || { [ -d "$LINK" ] && mv "$LINK" "$LINK.bak-$(date +%s)"; ln -s "$APP/public" "$LINK"; }
mkdir -p "$HOME/bin"; ln -sf /opt/alt/php83/usr/bin/php "$HOME/bin/php"
export PATH="$HOME/bin:$PATH"
if ! command -v composer >/dev/null; then
  curl -sS https://getcomposer.org/installer | php -- --install-dir="$HOME/bin" --filename=composer
fi
[ -f .env ] || cp .env.example .env
setenv() { sed -i "s|^$1=.*|$1=$2|" .env; }
setenv APP_ENV production; setenv APP_DEBUG false; setenv APP_URL https://magang.kobennews.id
setenv DB_HOST 127.0.0.1; setenv DB_PORT 3306; setenv DB_DATABASE "$1"; setenv DB_USERNAME "$2"; setenv DB_PASSWORD "$3"
composer install --no-dev --optimize-autoloader --no-interaction
grep -q '^APP_KEY=base64' .env || php artisan key:generate --force
php artisan migrate --force --seed
[ -e public/storage ] || ln -s ../storage/app/public public/storage
php artisan optimize
echo "Setup selesai."
