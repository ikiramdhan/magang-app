#!/usr/bin/env bash
# Diagnosa singkat lingkungan server (hanya baca).
export PATH="$HOME/bin:$PATH"
P=/opt/alt/php83/usr/bin/php
$P -v | head -1
echo "composer: $(which composer || echo tidak-ada)"; echo "git: $(which git)"
$P -m | grep -ciE '^(pdo_mysql|mbstring|gd|zip|fileinfo|openssl|xml|curl|tokenizer|ctype)$'
ls "$HOME/domains/kobennews.id"
