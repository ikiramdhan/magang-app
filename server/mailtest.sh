#!/bin/sh
# Uji SMTP dengan PHP web (8.2) memakai beberapa kombinasi port/skema.
cd "$(dirname "$0")/.."
P=/opt/alt/php82/usr/bin/php; [ -x "$P" ] || P=php
$P -v | head -1
$P artisan config:clear >/dev/null 2>&1
T="try{Illuminate\Support\Facades\Mail::raw('tes',fn(\$m)=>\$m->to('noreply@kobennews.id')->subject('tes'));echo 'OK';}catch(Throwable \$e){echo 'GAGAL '.substr(\$e->getMessage(),0,120);}"
for c in "465 smtps" "587 smtp" "465 smtp"; do
 set -- $c
 echo "port $1 skema $2: $(MAIL_PORT=$1 MAIL_SCHEME=$2 $P artisan tinker --execute="$T" 2>&1 | tail -1)"
done
$P artisan config:cache >/dev/null 2>&1
