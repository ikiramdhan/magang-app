#!/usr/bin/env bash
# Cek cepat setelah setup (hanya baca, kecuali membuat link storage).
APP="$(cd "$(dirname "$0")/.." && pwd)"; cd "$APP"
export PATH="$HOME/bin:$PATH"
[ -e public/storage ] || ln -s ../storage/app/public public/storage
echo "== user"; php artisan tinker --execute='echo App\Models\User::pluck("email")->implode(", ");' 2>&1 | tail -3
echo; echo "== tabel"; php artisan migrate:status 2>&1 | grep -cE 'Ran'
echo "== http"; curl -sI https://magang.kobennews.id/masuk | head -5
echo "== log laravel"; tail -5 storage/logs/laravel.log 2>&1
