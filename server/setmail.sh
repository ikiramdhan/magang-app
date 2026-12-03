#!/bin/sh
# Pasang SMTP di .env lalu uji kirim. Pakai: sh server/setmail.sh PASSWORD_MAILBOX
set -e
cd "$(dirname "$0")/.."
PHP="$HOME/bin/php"; [ -x "$PHP" ] || PHP=php
sed -i '/^MAIL_/d' .env
cat >> .env <<EOF
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_SCHEME=smtps
MAIL_USERNAME=noreply@kobennews.id
MAIL_PASSWORD="$1"
MAIL_FROM_ADDRESS=noreply@kobennews.id
MAIL_FROM_NAME="Magang DIKP"
EOF
$PHP artisan optimize:clear >/dev/null
$PHP artisan config:cache >/dev/null
echo "baris MAIL di .env: $(grep -c '^MAIL_' .env)"
$PHP artisan tinker --execute="try{Illuminate\Support\Facades\Mail::raw('Tes SMTP Magang DIKP',fn(\$m)=>\$m->to('noreply@kobennews.id')->subject('Tes SMTP'));echo 'KIRIM OK';}catch(Throwable \$e){echo 'GAGAL: '.\$e->getMessage();}" 2>&1 | tail -3
