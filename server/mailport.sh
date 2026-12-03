#!/bin/sh
# Ubah port dan skema SMTP di .env. Pakai: sh server/mailport.sh 587 smtp
cd "$(dirname "$0")/.."
PHP="$HOME/bin/php"; [ -x "$PHP" ] || PHP=php
sed -i "s/^MAIL_PORT=.*/MAIL_PORT=$1/;s/^MAIL_SCHEME=.*/MAIL_SCHEME=$2/" .env
$PHP artisan config:cache >/dev/null 2>&1
grep -E '^MAIL_(PORT|SCHEME)' .env
