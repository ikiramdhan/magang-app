#!/usr/bin/env bash
# Status singkat (hanya baca): bash server/status.sh
APP="$(cd "$(dirname "$0")/.." && pwd)"
echo "== git"; git -C "$APP" log --oneline | head -2
echo "== docroot"; ls -ld "$HOME/domains/kobennews.id/public_html/magang"
echo "== bin"; ls "$HOME/bin" 2>&1
echo "== vendor"; ls "$APP/vendor" 2>&1 | head -3
echo "== env"; grep -E '^(APP_ENV|APP_DEBUG|APP_URL|DB_DATABASE|DB_USERNAME)=' "$APP/.env" 2>&1
echo "== log"; tail -25 "$HOME/magang-setup.log" 2>&1
echo "== proses"; ps -u "$(id -un)" -o pid,etime,args | grep -E 'setup|composer' | grep -v grep
